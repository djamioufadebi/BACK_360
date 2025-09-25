<?php

namespace Modules\MailManagement\Repositories\Contracts;

use Illuminate\Http\Request;

use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Entities\MailAssignment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MailTreatmentInterface
{
    public function all(Request $request, MailAssignment $assignment): AnonymousResourceCollection;
    public function findById(int $id): ?MailTreatment;
    public function create(array $data): MailTreatment;
    public function update(MailTreatment $mailTreatment, array $data): MailTreatment;
    public function destroy(MailTreatment $mailTreatment): bool;
    public function findByMailId(int $mailId): ?MailTreatment;
    public function findByMailAssignmentId(int $mailAssignmentId): ?MailTreatment;
}
