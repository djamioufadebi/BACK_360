<?php

use Illuminate\Support\Facades\Route;
use Modules\InvoiceManagement\Http\Controllers\CashBoxController;
use Modules\InvoiceManagement\Http\Controllers\CashBoxOperationController;
use Modules\InvoiceManagement\Http\Controllers\DeliveryNoteController;
use Modules\InvoiceManagement\Http\Controllers\InvoiceManagementController;
use Modules\InvoiceManagement\Http\Controllers\OperationCategoryController;
use Modules\InvoiceManagement\Http\Controllers\ProformaController;
use Modules\InvoiceManagement\Http\Controllers\Public\PublicProformaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1/admin')->middleware('auth:api')->group(function () {

    // Routes pour les Factures 
    Route::apiResource('invoices', InvoiceManagementController::class)
        ->only(['index', 'store', 'show', 'destroy']);
    Route::post('invoices/{invoice}/normalize', [InvoiceManagementController::class, 'normalize']);
    Route::post('invoices/{invoice}/credit-invoice', [InvoiceManagementController::class, 'generateAndNormalizeCreditInvoice']);
    Route::post('invoices/{invoice}/delivery-note', [DeliveryNoteController::class, 'createFromInvoice']);
    Route::post('invoices/{invoice}/payment', [InvoiceManagementController::class, 'invoicePayment']);
    Route::get('invoices/{invoice}/payments', [InvoiceManagementController::class, 'getInvoicePayments']);

    // Routes pour les Bordereaux de Livraison (Delivery Notes)
    Route::apiResource('delivery-notes', DeliveryNoteController::class);
    Route::post('delivery-notes/{delivery_note}/generate-invoice', [InvoiceManagementController::class, 'createInvoiceFromDeliveryNote']);

    // Routes pour les Proformas
    Route::apiResource('proformas', ProformaController::class);
    Route::post('proformas/{proforma}/generate-invoice', [InvoiceManagementController::class, 'createInvoiceFromProforma']);


    // Routes pour les Caisses (CashBoxes)
    Route::apiResource('cash-boxes', CashBoxController::class);
    Route::get('cash-boxes/{cash_box}/invoices', [InvoiceManagementController::class, 'getInvoicesByCashBox']);

    // Routes pour les Opérations de Caisse (CashBoxOperations)
    Route::post('cash-boxes/{cash_box}/operations', [CashBoxOperationController::class, 'store']);
    Route::get('cash-boxes/{cash_box}/operations', [CashBoxOperationController::class, 'index']);
    Route::delete('cash-boxes/{cash_box}/operations/{cash_box_operation}', [CashBoxOperationController::class, 'destroy']);

    // Routes pour les Catégories d'Opération
    Route::apiResource('operation-categories', OperationCategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Routes pour les Paiements (Paiements)
    Route::delete('payments/{payment}', [InvoiceManagementController::class, 'cancelPayment']);

    Route::get('payment-methods', [InvoiceManagementController::class, 'paymentMethods']);

    
});


Route::prefix('v1/public')->group(function () {
    // Reprendre une proforma
    Route::get('proformas/resume/{token}', [PublicProformaController::class, 'resumeProforma'])->name('proformas.resume');

    Route::apiResource('proformas', PublicProformaController::class)
        ->names([
            'index' => 'public.proformas.index',
            'store' => 'public.proformas.store',
            'update' => 'public.proformas.update',
            'destroy' => 'public.proformas.destroy',
        ]);
});
