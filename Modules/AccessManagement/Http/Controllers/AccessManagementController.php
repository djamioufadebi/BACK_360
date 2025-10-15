<?php

namespace Modules\AccessManagement\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AccessManagementController extends Controller
{
   

    //exemple de generatePdf
    public function generatePdf()
    {
        $pdf = Pdf::loadView('pdf.Layout.exemple');
        return $pdf->stream();
    }

}
