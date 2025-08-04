<?php

namespace App\Controllers;

use App\Models\CoasterModel;
use App\Models\WagonModel;
use App\Services\CoasterAnalysisService;
use CodeIgniter\RESTful\ResourceController;

class Wagons extends ResourceController
{
    protected $format = 'json';
    private CoasterModel $coasterModel;
    private WagonModel $wagonModel;
    private CoasterAnalysisService $analysisService;

    public function __construct()
    {
        $this->coasterModel = new CoasterModel();
        $this->wagonModel = new WagonModel();
        $this->analysisService = new CoasterAnalysisService();
    }

    // POST /api/coasters/:coasterId/wagons
    public function create($coasterId = null)
    {
        if (!$coasterId) {
            return $this->failNotFound('ID kolejki jest wymagane');
        }

        // Sprawdź czy kolejka istnieje
        $coaster = $this->coasterModel->find($coasterId);
        if (!$coaster) {
            return $this->failNotFound('Kolejka górska nie została znaleziona');
        }

        $data = $this->request->getJSON(true);
        
        // Walidacja danych
        $validation = \Config\Services::validation();
        $validation->setRules([
            'ilosc_miejsc' => 'required|integer|greater_than[0]',
            'predkosc_wagonu' => 'required|numeric|greater_than[0]'
        ]);

        if (!$validation->run($data)) {
            return $this->failValidationErrors($validation->getErrors());
        }

        try {
            $wagon = $this->wagonModel->create($coasterId, $data);
            
            // Analiza kolejki po dodaniu wagonu
            $analysis = $this->analysisService->analyzeCoaster($coasterId);
            
            return $this->respondCreated([
                'message' => 'Wagon został dodany do kolejki',
                'wagon' => $wagon,
                'analysis' => $analysis
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Błąd podczas dodawania wagonu: ' . $e->getMessage());
            return $this->failServerError('Błąd podczas dodawania wagonu');
        }
    }

    // DELETE /api/coasters/:coasterId/wagons/:wagonId
    public function delete($coasterId = null, $wagonId = null)
    {
        if (!$coasterId || !$wagonId) {
            return $this->failNotFound('ID kolejki i ID wagonu są wymagane');
        }

        // Sprawdź czy kolejka istnieje
        $coaster = $this->coasterModel->find($coasterId);
        if (!$coaster) {
            return $this->failNotFound('Kolejka górska nie została znaleziona');
        }

        // Sprawdź czy wagon istnieje i należy do tej kolejki
        $wagon = $this->wagonModel->find($wagonId);
        if (!$wagon || $wagon['coaster_id'] !== $coasterId) {
            return $this->failNotFound('Wagon nie został znaleziony w tej kolejce');
        }

        try {
            $deleted = $this->wagonModel->delete($wagonId);
            
            if (!$deleted) {
                return $this->failServerError('Błąd podczas usuwania wagonu');
            }

            // Analiza kolejki po usunięciu wagonu
            $analysis = $this->analysisService->analyzeCoaster($coasterId);
            
            return $this->respond([
                'message' => 'Wagon został usunięty z kolejki',
                'analysis' => $analysis
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Błąd podczas usuwania wagonu: ' . $e->getMessage());
            return $this->failServerError('Błąd podczas usuwania wagonu');
        }
    }

    // GET /api/coasters/:coasterId/wagons
    public function index($coasterId = null)
    {
        if (!$coasterId) {
            return $this->failNotFound('ID kolejki jest wymagane');
        }

        // Sprawdź czy kolejka istnieje
        $coaster = $this->coasterModel->find($coasterId);
        if (!$coaster) {
            return $this->failNotFound('Kolejka górska nie została znaleziona');
        }

        try {
            $wagons = $this->wagonModel->getByCoaster($coasterId);
            
            return $this->respond([
                'coaster' => $coaster,
                'wagons' => $wagons
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Błąd podczas pobierania wagonów: ' . $e->getMessage());
            return $this->failServerError('Błąd podczas pobierania wagonów');
        }
    }
} 