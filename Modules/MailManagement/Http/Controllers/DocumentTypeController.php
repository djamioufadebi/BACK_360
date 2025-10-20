<?php

namespace Modules\MailManagement\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\MailManagement\Support\DocumentTypes;

class DocumentTypeController extends Controller
{
   public function index(Request $request)
   {
      $flat = filter_var($request->get('flat', false), FILTER_VALIDATE_BOOLEAN);

        if ($flat) {
            return successResponse('Types (plats)', DocumentTypes::flat());
        }

        return successResponse('Types (groupés)', DocumentTypes::normalized());
   }
}
