<?php

namespace Modules\ClientManagement\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\ClientManagement\Entities\Client;

class PublicClientStatsService 
{
    /**
     * Récupère toutes les statistiques d'un client.
     */
    public function getStats(Client $client)
    {
        return [
            'orders_per_month' => $this->getOrdersPerMonth($client),
            'pending_orders' => $this->getPendingOrdersCount($client),
            'in_treatment_orders' => $this->getInTreatmentOrdersCount($client),
            'in_delivering_orders' => $this->getInDeliveringOrdersCount($client),
            'total_amount' => $this->getTotalAmount($client),
            'total_due_amount' => $this->getTotalDueAmount($client)
        ];
    }

    /**
     * Calcule le nombre de commandes par mois pour l'année en cours.
     */
    private function getOrdersPerMonth(Client $client): array
    {
        $current_year = Carbon::now()->year;

        $monthly_orders = DB::table('orders')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))
            ->where('client_id', $client->id)
            ->whereYear('order_date', $current_year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        $orders_by_month = array_fill(1, 12, 0);
        foreach ($monthly_orders as $order) {
            $orders_by_month[$order->month] = $order->count;
        }

        return array_values($orders_by_month);
    }
    
    /**
     * Calcule le nombre de commandes en attente pour un client.
     */
    private function getPendingOrdersCount(Client $client): int
    {
        return $client->orders()->where('status', 'PENDING')->count();
    }

     /**
     * Calcule le nombre de commandes en traitement pour un client.
     */
    private function getInTreatmentOrdersCount(Client $client): int
    {
        return $client->orders()->where('status', 'IN_TREATMENT')->count();
    }

     /**
     * Calcule le nombre de commandes en livraison pour un client.
     */
    private function getInDeliveringOrdersCount(Client $client): int
    {
        return $client->orders()->where('status', 'IN_DELIVERING')->count();
    }
    
    /**
     * Calcule le montant total des commandes pour un client.
     */
    private function getTotalAmount(Client $client)
    {
        return $client->orders()->sum('total_amount_ttc');
    }

    /**
     * Calcule le montant total dû des commandes pour un client.
     */
    private function getTotalAmountPaid(Client $client)
    {
        return $client->orders()->sum('amount_paid');
    }

    private function getTotalDueAmount(Client $client){
        return $this->getTotalAmount($client) - $this->getTotalAmountPaid($client);
    }
}