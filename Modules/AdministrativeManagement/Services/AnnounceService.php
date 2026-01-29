<?php

namespace Modules\AdministrativeManagement\Services;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Modules\AdministrativeManagement\Entities\Announce;
use Modules\AdministrativeManagement\Emails\AnnounceMail;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\AnnounceRepository;
use Modules\HRManagement\Entities\Employee;

class AnnounceService
{

    public function __construct(protected AnnounceRepository $repository) {}

    public function getAllAnnounces(Request $request): AnonymousResourceCollection
    {
        return $this->repository->all($request);
    }

    public function getRecentAnnounces(Request $request) : AnonymousResourceCollection
    {
        return $this->repository->getRecentAnnounces($request);
    }

    public function sendNotification(Announce $announce, string $action)
    {
        $employeesData = Employee::whereIn('id', $this->getAllEmployeeIds())->get();
        foreach ($employeesData as $employee) {
            $emailData = [
                'announce_title' => $announce->title,
                'content' => $announce->content,
                'action' => $action,
                'url' => config('bp.frontend_url') . 'announces/detail/' . $announce->uuid,
                'employee_name' => trim("{$employee->first_name} {$employee->last_name}"),
                'document_path' => $announce->document_path,
                'published_at' => $action === 'published' && $announce->published_at ? $announce->published_at->format('d/m/Y H:i') : null,
                'expiration_date' =>  $action === 'published' && $announce->expiration_date ? $announce->expiration_date->format('d/m/Y H:i') : null,
                'observation' => $action === 'cancelled' && $announce->observation ? $announce->observation : null
            ];

            if($employee->email) {
                Mail::to($employee->email)->send(new AnnounceMail($announce, $emailData));
            }
        }
    }

    protected function getAllEmployeeIds(): array
    {
        return Employee::all()->pluck('id')->toArray();
    }

    public function createAnnounce(array $data): Announce
    {
        $data['slug'] = Str::slug($data['title']);
        return $this->repository->create($data);
    }

    public function findById($id): Announce
    {
        return $this->repository->findById($id);
    }

    public function updateAnnounce(Announce $announce, array $data): Announce
    {
        if (isset($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $announce->update($data);
        return $announce;
    }

    public function deleteAnnounce(Announce $announce): bool
    {
        return $announce->delete();
    }

    public function publishAnnounce(Announce $announce)
    {
            $announce->update([
                'published_by' => auth()->id(),
                'is_published' => true,
                'is_active' => true,
                'publish_at' => now(),
                'status' => 'published'
            ]);

        $this->sendNotification($announce, 'published');

        return $announce;
    }


    public function cancelAnnounce(Announce $announce, array $data)
    {
        $data['observation'] = $data['observation'] ?? null;
        $announce->update([
            'is_published' => false,
            'publish_at' => null,
            'expiration_date' => null,
            'is_cancelled' => true,
            'cancelled_at' => now(),
            'status' => 'cancelled',
            'observation' => $data['observation']
        ]);

        $this->sendNotification($announce, 'cancelled');
        return $announce;
    }

    public function disableAnnounce(Announce $announce)
    {
        if ($announce->is_active) {
            $announce->update([
                'is_active' => false,
                'status' => 'disabled'
            ]);
        }
        else {
            $announce->update([
                'is_active' => true,
                'status' => 'enabled'
            ]);
        }

        return $announce;
    }

    public function archiveAnnounce(Announce $announce)
    {
        $announce->update([
            'is_archived' => true,
            'archived_by' => auth()->id(),
            'archived_at' => now(),
            'is_active' => false,
            'is_published' => false,
            'status' => 'archived'
        ]);
        return $announce;
    }
}
