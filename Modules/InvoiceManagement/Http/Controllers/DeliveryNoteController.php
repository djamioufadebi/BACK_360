<?php

namespace Modules\InvoiceManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\InvoiceManagement\Entities\DeliveryNote;
use Modules\InvoiceManagement\Entities\Invoice;
use Modules\InvoiceManagement\Http\Requests\DeliveryNoteRequest;
use Modules\InvoiceManagement\Services\DeliveryNoteService;
use Modules\InvoiceManagement\Transformers\DeliveryNoteResource;

/**
 * @group Gestion Bordereaux de livraison - Admin
 *
 * Ces points de terminaisons permettent de gérer les bordereaux de livraison du côté des admins.
 */
class DeliveryNoteController extends Controller
{
    public function __construct(protected DeliveryNoteService $delivery_note_service) {}

    /**
     * Obtenir toutes les bordereaux
     *
     * Ce point de terminaison permet d'accéder à la liste des bordereaux.
     *
     * @authenticated
     */
    public function index(Request $request)
    {
        $delivery_notes = $this->delivery_note_service->getAllDeliveryNotes($request);
        return successResponse('Liste des borderaux de livraison', DeliveryNoteResource::collection($delivery_notes));
    }

    /**
     * Créer un bordereau de livraison
     *
     * Ce point de terminaison permet au client de générer un bordereau de livraison.
     *
     */
    public function store(DeliveryNoteRequest $request)
    {
        $delivery_note = $this->delivery_note_service->createDeliveryNote($request->validated());
        return createdResponse('Bordereau de livraison enregistré avec succès', new DeliveryNoteResource($delivery_note));
    }

    /**
     * Obtenir le détail d'un bordereau de livraison
     *
     * Ce point de terminaison permet d'avoir le détail d'un bordereau de livraison.
     *
     * @authenticated
     *
     */
    public function show(DeliveryNote $delivery_note)
    {
        $delivery_note->loadMissing(['client', 'order', 'creator']);
        return successResponse('Détail bordereau de livraison', new DeliveryNoteResource($delivery_note));
    }


    /**
     * Obtenir la mise à jour d'un bordereau de livraison
     *
     * Ce point de terminaison permet d'obtenir la mise à jour d'un bordereau de livraison.
     *     
     */
    public function update(DeliveryNoteRequest $request, DeliveryNote $delivery_note)
    {
        $delivery_note = $this->delivery_note_service->updateDeliveryNote($delivery_note, $request->validated());
        return successResponse('Bordereau de livraison mis à jour avec succès', new DeliveryNoteResource($delivery_note));
    }

    /**
     * Obtenir la suppression d'un bordereau de livraison
     *
     * Ce point de terminaison permet de supprimer un bordereau de livraison.
     *
     * @authenticated
     */
    public function destroy(DeliveryNote $delivery_note)
    {
        $this->delivery_note_service->deleteDeliveryNote($delivery_note);
        return successResponse('Bordereau de livraison supprimé avec succès');
    }

    /**
     * Générer un bordereau de livraison à partir d'une facture
     *
     * Ce point de terminaison permet de générer un bordereau de livraison à partir d'une facture
     *
     * @authenticated
     */
    public function createFromInvoice(Invoice $invoice)
    {
        $delivery_note = $this->delivery_note_service->createDeliveryNoteFromInvoice($invoice);
        return createdResponse('Bordereau de livraison généré avec succès', new DeliveryNoteResource($delivery_note));
    }
}
