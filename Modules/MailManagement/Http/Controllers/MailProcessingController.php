<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\MailManagement\Entities\MailTreatment;
use Modules\MailManagement\Entities\MailAssignment;
use Modules\MailManagement\Services\MailProcessingService;
use Modules\MailManagement\Http\Requests\StoreTreatmentRequest;
use Modules\MailManagement\Http\Requests\MailProcessing\StoreCommentRequest;

/**
 * @group Administrative Management - Traitement des Courriers
 * @subgroup Mail Management
 *
 * Endpoints pour gérer les actions de traitement sur un courrier affecté.
 * Ces actions sont typiquement effectuées par l'utilisateur à qui le courrier a été assigné.
 */
class MailProcessingController extends Controller
{

    
    
    
}
