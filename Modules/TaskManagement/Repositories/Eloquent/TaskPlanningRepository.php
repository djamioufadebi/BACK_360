<?php

namespace Modules\TaskManagement\Repositories\Eloquent;

use Illuminate\Http\Request;
use App\Traits\DynamicQueryTrait;
use Modules\HRManagement\Entities\Employee;
use Modules\HRManagement\Entities\Department;
use Modules\TaskManagement\Entities\TaskPlanning;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\TaskManagement\Transformers\TaskPlanningListResource;
use Modules\TaskManagement\Repositories\Contracts\TaskPlanningInterface;

class TaskPlanningRepository implements TaskPlanningInterface
{
    use DynamicQueryTrait;
    public function all(Request $request) : AnonymousResourceCollection
    {
        $query = TaskPlanning::with('sections', 'sections.tasks', 'sections.tasks.comments', 'sections.tasks.parent', 
            'sections.tasks.assignees', 
            'sections.tasks.subtasks', 
            'sections.tasks.blockingTasks', 
            'sections.tasks.blockedTasks', 
            'sections.tasks.comments', 
            'sections.tasks.taskTags');

        $searchableColumns = [
            'name',
            'description',
            'owner_id',
            'department_id',
            'parent_id',
        ];

        $query = $this->applyDynamicSearch($query, $request, $searchableColumns);

        $query = $this->applyDynamicPagination($query, $request, $searchableColumns);

        return TaskPlanningListResource::collection($query);
       
    }

    public function findByUuid(string $uuid): ?TaskPlanning
    {
        $planning = TaskPlanning::where('uuid', $uuid)->first();
        if(!$planning){
            throw new ModelNotFoundException('Planning non trouvé');
        }
        return $planning->fresh([
            'owner', 
            'creator', 
            'editor', 
            'department', 
            'sections', 
            'sections.tasks', 
            'sections.tasks.comments', 
            'sections.tasks.parent', 
            'sections.tasks.assignees', 
            'sections.tasks.subtasks', 
            'sections.tasks.blockingTasks', 
            'sections.tasks.blockedTasks', 
            'sections.tasks.comments', 
            'sections.tasks.taskTags'
        ]);
    }

    public function findById(int $id): ?TaskPlanning
    {
        $planning = TaskPlanning::where('id', $id)->first();
        if(!$planning){
            throw new ModelNotFoundException('Planning non trouvé');
        }
        return $planning->fresh(['owner', 
            'creator', 
            'editor', 
            'department', 
            'sections',
            'sections.tasks', 
            'sections.tasks.comments', 
            'sections.tasks.parent', 
            'sections.tasks.assignees', 
            'sections.tasks.subtasks', 
            'sections.tasks.blockingTasks', 
            'sections.tasks.blockedTasks', 
            'sections.tasks.comments', 
            'sections.tasks.taskTags'
        ]);
    }

    public function getDepartmentById(int $id): ?Department
    {
        $department = Department::where('id', $id)->first();
        if(!$department){
            throw new ModelNotFoundException('Departement non trouvé');
        }
        return $department;
    }

    public function getEmployeeById(int $id): ?Employee
    {
        $employee = Employee::where('id', $id)->first();
        if(!$employee){
            throw new ModelNotFoundException('Employé non trouvé');
        }
        return $employee;
    }

    public function create(array $data): TaskPlanning
    {
        $planning = TaskPlanning::create($data);

        return $planning;
    }

    public function update(TaskPlanning $planning, array $data): TaskPlanning
    {
        $planning->update($data);
        return $planning;
    }

    public function delete(TaskPlanning $planning): bool
    {
        $planning->delete();
        return true;
    }
}