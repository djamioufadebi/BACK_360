<?php

namespace Modules\AdministrativeManagement\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\AdministrativeManagement\Repositories\Eloquent\EventReportRepository;
use Modules\AdministrativeManagement\Transformers\EventReport\EventReportResource;

class EventReportService
{
    protected EventReportRepository $repository;

    public function __construct(EventReportRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Récupérer tous les rapports d’un événement par son UUID.
     *
     * @param string $eventUuid L'UUID de l'événement
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     * @throws \Exception
     */
    public function getAllReports(string $eventUuid): AnonymousResourceCollection
    {
        try {
            $reports = $this->repository->getAllReports($eventUuid);
            return EventReportResource::collection($reports); // Transformation ici
        } catch (Exception $e) {
            Log::error('Erreur lors de la récupération des rapports pour l\'événement ' . $eventUuid . ': ' . $e->getMessage());
            throw new Exception('Impossible de récupérer les rapports.');
        }
    }

    /**
     * Récupérer un rapport par son ID.
     *
     * @param int $id L'ID du rapport
     * @return \Modules\AdministrativeManagement\Entities\EventReport
     * @throws \Exception
     */
    public function findReportById(int $id)
    {
        try {
            $report = $this->repository->findReportById($id);
            if (!$report) {
                throw new Exception('Rapport non trouvé.');
            }
            return $report;
        } catch (Exception $e) {
            Log::error('Erreur lors de la recherche du rapport ' . $id . ': ' . $e->getMessage());
            throw new Exception('Rapport non trouvé.');
        }
    }

    /**
     * Mettre à jour un rapport.
     *
     * @param int $id L'ID du rapport
     * @param array $data Les données à mettre à jour
     * @return \Modules\AdministrativeManagement\Entities\EventReport
     * @throws \Exception
     */
    public function updateReport(int $id, array $data)
    {
        try {
            $report = $this->findReportById($id);

            // Validation légère des données (ex. champs JSON)
            $validatedData = $this->validateReportData($data);
            $report->update($validatedData);

            return $report->load('event'); // Charge la relation event si nécessaire
        } catch (Exception $e) {
            Log::error('Erreur lors de la mise à jour du rapport ' . $id . ': ' . $e->getMessage());
            throw new Exception('Impossible de mettre à jour le rapport.');
        }
    }

    /**
     * Valider un rapport d'événement.
     *
     * @param array $data
     * @return array
     * @throws \Exception
     */
    /**
     * Valider un rapport d'événement par son ID.
     *
     * @param string $eventUuid
     * @param int $reportId
     * @return \Modules\AdministrativeManagement\Entities\EventReport
     * @throws \Exception
     */
    public function validateReport(string $eventUuid, int $reportId)
    {
        try {
            $report = $this->repository->findReportById($reportId);

            if (!$report || $report->event_uuid !== $eventUuid) {
                throw new Exception('Rapport non trouvé pour cet événement.');
            }

            // Exemple de validation : on marque le rapport comme validé
            $report->update([
                'validated' => true,
                'validated_at' => now(),
                'validated_by' => auth()->id(),
                'status' => 'validated'
            ]);

            return $report->load('event');
        } catch (Exception $e) {
            Log::error('Erreur lors de la validation du rapport ' . $reportId . ': ' . $e->getMessage());
            throw new Exception('Impossible de valider le rapport.');
        }
    }

    /**
     * Supprimer un rapport.
     *
     * @param int $id L'ID du rapport
     * @return bool
     * @throws \Exception
     */
    public function deleteReport(int $id)
    {
        try {
            $report = $this->findReportById($id);
            return $report->delete();
        } catch (Exception $e) {
            Log::error('Erreur lors de la suppression du rapport ' . $id . ': ' . $e->getMessage());
            throw new Exception('Impossible de supprimer le rapport.');
        }
    }

    /**
     * Valider les données avant la mise à jour.
     *
     * @param array $data
     * @return array
     */
    protected function validateReportData(array $data): array
    {
        $validated = [];
        if (isset($data['agenda_items']) && !is_array($data['agenda_items'])) {
            throw new Exception('Les points de l\'ordre du jour doivent être un tableau.');
        }
        if (isset($data['satisfaction_rating']) && ($data['satisfaction_rating'] < 1 || $data['satisfaction_rating'] > 5)) {
            throw new Exception('La note de satisfaction doit être entre 1 et 5.');
        }

        return array_filter($data);
    }

}
