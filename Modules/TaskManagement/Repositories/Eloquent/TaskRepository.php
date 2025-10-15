<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\TaskManagement\Entities\Task;
use Modules\TaskManagement\Entities\Section;
use Modules\TaskManagement\Transformers\TaskResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\TaskManagement\Transformers\TaskListResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface 
{
    public function create(array $data, Section $section): Task
    {
        return DB::transaction(function () use ($data, $section) {

            $data['section_id'] = $section->id;

            $data['parent_id'] = $data['parent_id'] ?? null;

            $task = Task::create($data);
        
            if (isset($data['assignee_id']) && !empty($data['assignee_id']) ) {
                $task->assignees()->sync($data['assignee_id']);
            }
                

            $task->update([
                'status' => 'assigned',
            ]);
            return $task;
        });
    }

    public function update(Task $task, array $data, Section $section): Task
    {
        $data['section_id'] = $section->id;
        $task->update($data);

        if (isset($data['assignee_id']) && !empty($data['assignee_id']) ) {
            $task->assignees()->sync($data['assignee_id']);
        }
        $task->update([
            'status' => 'assigned',
        ]);
        return $task;
    }

    public function delete(Task $task, Section $section): bool
    {
        return $task->delete();
    }

    public function findByUuid( Section $section, string $uuid): Task
    {
        $task = Task::with(['creator', 'editor', 'section', 'assignees', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereUuid($uuid)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function findById( Section $section, int $id): Task
    {
        $task = Task::with(['creator', 'editor', 'section', 'assignees', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags'])->whereId($id)->first();
        if(!$task){
           throw new ModelNotFoundException('Tâche non trouvée');
        }
        return $task;
    }

    public function getAll(Request $request, Section $section): AnonymousResourceCollection
    {
        $user_id = Auth::id();

        $tasks = Task::query()
            ->whereNull('parent_id')
            ->where(function ($query) use ($user_id, $section) {
                $query->where('created_by', $user_id)
                      ->orWhereHas('assignees', function ($subQuery) use ($user_id) {
                          $subQuery->where('users.id', $user_id);
                      });
            })->where('section_id', $section->id)->with(['assignees', 'creator'])->latest()->paginate($request->input('per_page', 15));
            
        return TaskListResource::collection($tasks);
    }

    public function assigneeTask(Task $task, array $data): Task
    {
        if (isset($data['assignee_id']) && !empty($data['assignee_id']) ) {
            $task->assignees()->sync($data['assignee_id']);
        }

        $task->update([
            'status' => 'assigned',
        ]);

        return $task->load('assignees');
    }

    public function completeTask(Task $task): Task
    {

        $completed = $task->is_completed;
        if(!$completed) {
            $task->update([
                'is_completed' => true,
                'completed_at' => now(),
                'status' => 'completed',
            ]);
        }
        else {
            $task->update([
                'is_completed' => false,
                'completed_at' => null,
                'status' => 'assigned',
            ]);
        }
        return $task;
    }

    public function archiveTask(Task $task): Task
    {
        $archived = $task->is_archived;
        if(!$archived) {
            $task->update([
                'is_archived' => true,
                'archived_at' => now(),
            ]);
        }
        else {
            $task->update([
                'is_archived' => false,
                'archived_at' => null,
            ]);
        }
        return $task;
    }

    public function myTasks(Request $request): AnonymousResourceCollection
    {
        $user_id = Auth::id();

        $tasks = Task::query()
            ->whereNull('parent_id')
            ->where(function ($query) use ($user_id) {
                $query->where('created_by', $user_id)
                      ->orWhereHas('assignees', function ($subQuery) use ($user_id) {
                          $subQuery->where('users.id', $user_id);
                      });
            })->with(['assignees', 'creator', 'section', 'parent', 'subtasks', 'blockingTasks', 'blockedTasks', 'comments', 'taskTags', 'section.planning', ])->orderBy('created_at', 'desc')->paginate($request->input('per_page', 15));
            
        return TaskListResource::collection($tasks);
    }

}