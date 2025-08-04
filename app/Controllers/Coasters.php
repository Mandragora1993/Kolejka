<?php

namespace App\Controllers;

use App\Models\CoasterModel;
use App\Models\WagonModel;
use App\Services\CoasterAnalysisService;
use CodeIgniter\RESTful\ResourceController;

class Coasters extends ResourceController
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

    // POST /api/coasters
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        // Walidacja danych
        $validation = \Config\Services::validation();
        $validation->setRules([
            'liczba_personelu' => 'required|integer|greater_than[0]',
            'liczba_klientow' => 'required|integer|greater_than[0]',
            'dl_trasy' => 'required|integer|greater_than[0]',
            'godziny_od' => 'required|regex_match[/^\d{1,2}:\d{2}$/]',
            'godziny_do' => 'required|regex_match[/^\d{1,2}:\d{2}$/]'
        ]);

        if (!$validation->run($data)) {
            return $this->failValidationErrors($validation->getErrors());
        }

        try {
            $coaster = $this->coasterModel->create($data);
            
            // Analiza nowej kolejki
            $analysis = $this->analysisService->analyzeCoaster($coaster['id']);
            
            return $this->respondCreated([
                'message' => 'Kolejka górska została utworzona',
                'coaster' => $coaster,
                'analysis' => $analysis
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Błąd podczas tworzenia kolejki: ' . $e->getMessage());
            return $this->failServerError('Błąd podczas tworzenia kolejki górskiej');
        }
    }

    // PUT /api/coasters/:coasterId
    public function update($coasterId = null)
    {
        if (!$coasterId) {
            return $this->failNotFound('ID kolejki jest wymagane');
        }

        $data = $this->request->getJSON(true);
        
        // Walidacja danych
        $validation = \Config\Services::validation();
        $validation->setRules([
            'liczba_personelu' => 'required|integer|greater_than[0]',
            'liczba_klientow' => 'required|integer|greater_than[0]',
            'godziny_od' => 'required|regex_match[/^\d{1,2}:\d{2}$/]',
            'godziny_do' => 'required|regex_match[/^\d{1,2}:\d{2}$/]'
        ]);

        if (!$validation->run($data)) {
            return $this->failValidationErrors($validation->getErrors());
        }

        try {
            $coaster = $this->coasterModel->update($coasterId, $data);
            
            if (!$coaster) {
                return $this->failNotFound('Kolejka górska nie została znaleziona');
            }

            // Analiza zaktualizowanej kolejki
            $analysis = $this->analysisService->analyzeCoaster($coasterId);
            
            return $this->respond([
                'message' => 'Kolejka górska została zaktualizowana',
                'coaster' => $coaster,
                'analysis' => $analysis
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Błąd podczas aktualizacji kolejki: ' . $e->getMessage());
            return $this->failServerError('Błąd podczas aktualizacji kolejki górskiej');
        }
    }

    // GET /api/coasters
    public function index()
    {
        try {
            $coasters = $this->coasterModel->getAll();
            $result = [];
            
            foreach ($coasters as $coasterId => $coaster) {
                $analysis = $this->analysisService->analyzeCoaster($coasterId);
                $result[$coasterId] = [
                    'coaster' => $coaster,
                    'analysis' => $analysis
                ];
            }
            
            return $this->respond($result);
        } catch (\Exception $e) {
            log_message('error', 'Błąd podczas pobierania kolejek: ' . $e->getMessage());
            return $this->failServerError('Błąd podczas pobierania kolejek górskich');
        }
    }

    // GET /api/coasters/:coasterId
    public function show($coasterId = null)
    {
        if (!$coasterId) {
            return $this->failNotFound('ID kolejki jest wymagane');
        }

        try {
            $coaster = $this->coasterModel->find($coasterId);
            
            if (!$coaster) {
                return $this->failNotFound('Kolejka górska nie została znaleziona');
            }

            $analysis = $this->analysisService->analyzeCoaster($coasterId);
            
            return $this->respond([
                'coaster' => $coaster,
                'analysis' => $analysis
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Błąd podczas pobierania kolejki: ' . $e->getMessage());
            return $this->failServerError('Błąd podczas pobierania kolejki górskiej');
        }
    }
} 