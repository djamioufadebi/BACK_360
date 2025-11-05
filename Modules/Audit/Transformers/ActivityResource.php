<?php

namespace Modules\Audit\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\AccessManagement\Transformers\UserResource;
use Modules\Audit\Enums\LogActions;

class ActivityResource extends JsonResource
{
    public function toArray($request)
    {
        $p = (array) ($this->properties ?? []);
        $causer = $this->whenLoaded('causer', fn() => new UserResource($this->causer));


        return [
            'id'        => $this->id,
            'log_name'  => $this->log_name,        // ex: "auth"
            'action'    => LogActions::getLabel($this->event),           // "login" | "logout" | "login_failed"...
            'description' => $this->description,   // ex: "User logged in" / "User logged out"

            'occurred_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'actor' => $causer,

            // utile en auth
            'ip'         => $p['ip'] ?? null,
            'user_agent' => $p['user_agent'] ?? null,
            'guard'      => $p['guard'] ?? null,

            // sujets (pour login/logout, le subject est l’utilisateur lui-même)
            'subject' => [
                'type' => $this->getSubjectTypeLabel($this->subject_type),
                'id'   => $this->subject_id,
            ],

        ];
    }


    protected function getSubjectTypeLabel(?string $fqcn): ?string
    {
        if (!$fqcn) {
            return null;
        }

        // 1. On isole juste le nom de classe ("Product")
        $base = class_basename($fqcn); // helper Laravel

        // 2. On mappe vers un libellé humain
        $map = [
            'Product' => 'Produit',
            'MailItem' => 'Courrier',
            'Basket' => 'Bannette',
            'Task' => 'Tâche',
            'ServiceNote' => 'Note de service',
            'Event' => 'Événement',
            'Announce' => 'Annonce',
            'Discussion' => 'Discussion',
            'MessageAttachment' => 'Pièce jointe',
            'PlanningTask' => 'Planning',
            'Folder' => 'Dossier',
            'File' => 'Fichier',
            'User'    => 'Utilisateur',
            'Order'   => 'Commande',
            'Client'  => 'Client',
            'Visitor' => 'Visiteur',
            'Appointment' => 'Rendez-vous',
            'Banner' => 'Bannière',
            'Message' => 'Message',
            'Content' => 'Contenu',
            'Prospecting' => 'Prospection',
            'Segment' => 'Segment',
            'Testimonial' => 'Témoignage',
            'Ticket' => 'Ticket',
            'Wallet' => 'Portefeuille',
            'CriteriaEvaluation' => 'Critères d\'évaluation',
            'Department' => 'Département',
            'Employee' => 'Employé',
            'EmployeeEvaluation' => 'Évaluation d\'employé',
            'EvaluationPeriod' => 'Période d\'évaluation',
            'Evaluation' => 'Évaluation',
            'CashBox' => 'Caisse',
            'CashBoxOperation' => 'Opération de caisse',
            'DeliveryNote' => 'Bon de livraison',
            'Invoice' => 'Facture',
            'OperationCategory' => 'Catégorie d\'opération',
            'Payment' => 'Paiement',
            'Proforma' => 'Proforma',
            'Comment' => 'Commentaire',
            'TemporaryCustom' => 'Personnalisation temporaire',
            'Document' => 'Document',
            'StockAdjustment' => 'Ajustement de stock',
            'StockRemoval' => 'Sortie de stock',
            'Store' => 'Magasin',
            'Supply' => 'Approvisionnement',
            'SupplyRequest' => 'Demande d\'approvisionnement',
            'Tag' => 'Etiquette',
            'Role' => 'Rôle',
            'Permission' => 'Permission'            
        ];

        return $map[$base] ?? $base; 
    }
}
