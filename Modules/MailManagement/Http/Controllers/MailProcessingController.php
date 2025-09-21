<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Services\MailProcessingService;
use Modules\MailManagement\Http\Requests\MailProcessing\StoreCommentRequest;

class MailProcessingController extends Controller
{

    public function __construct(protected MailProcessingService $processing_service) {}

    public function startProcessing(MailAssignment $assignment)
    {
        $this->processing_service->startProcessing($assignment);
        return successResponse('Le traitement du courrier a commencé.');
    }

    public function completeProcessing(MailAssignment $assignment)
    {
        $this->processing_service->completeProcessing($assignment);
        return successResponse('Le courrier a été marqué comme traité.');
    }

    public function addComment(StoreCommentRequest $request, MailAssignment $assignment)
    {
        $this->processing_service->addComment($assignment, $request->validated()['comment']);
        return successResponse('Commentaire ajouté avec succès.');
    }
    
}
