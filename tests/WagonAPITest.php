<?php

namespace Tests;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class WagonAPITest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testCreateWagon()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 4,
            'liczba_klientow' => 600,
            'dl_trasy' => 500,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $coasterResult = $this->post('/api/coasters', $coasterData);
        $coasterResult->assertStatus(200);
        
        $coasterResponse = json_decode($coasterResult->response()->getBody(), true);
        $coasterId = $coasterResponse['coaster']['id'];

        // Dodaj wagon
        $wagonData = [
            'ilosc_miejsc' => 25,
            'predkosc_wagonu' => 2.5
        ];

        $result = $this->post("/api/coasters/{$coasterId}/wagons", $wagonData);

        $result->assertStatus(200);
        $result->assertJSONFragment(['message' => 'Wagon został dodany do kolejki']);
        $result->assertJSONHasKey('wagon');
        $result->assertJSONHasKey('analysis');
    }

    public function testCreateWagonValidationError()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 3,
            'liczba_klientow' => 400,
            'dl_trasy' => 400,
            'godziny_od' => '8:00',
            'godziny_do' => '16:00'
        ];

        $coasterResult = $this->post('/api/coasters', $coasterData);
        $coasterResult->assertStatus(200);
        
        $coasterResponse = json_decode($coasterResult->response()->getBody(), true);
        $coasterId = $coasterResponse['coaster']['id'];

        // Próba dodania wagonu z nieprawidłowymi danymi
        $wagonData = [
            'ilosc_miejsc' => -10,
            'predkosc_wagonu' => 0
        ];

        $result = $this->post("/api/coasters/{$coasterId}/wagons", $wagonData);

        $result->assertStatus(400);
        $result->assertJSONHasKey('messages');
    }

    public function testCreateWagonForNonExistentCoaster()
    {
        $wagonData = [
            'ilosc_miejsc' => 20,
            'predkosc_wagonu' => 2.0
        ];

        $result = $this->post('/api/coasters/nieistniejaca_kolejka/wagons', $wagonData);

        $result->assertStatus(404);
        $result->assertJSONFragment(['error' => 'Kolejka górska nie została znaleziona']);
    }

    public function testGetWagonsForCoaster()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 5,
            'liczba_klientow' => 800,
            'dl_trasy' => 600,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $coasterResult = $this->post('/api/coasters', $coasterData);
        $coasterResult->assertStatus(200);
        
        $coasterResponse = json_decode($coasterResult->response()->getBody(), true);
        $coasterId = $coasterResponse['coaster']['id'];

        // Dodaj wagon
        $wagonData = [
            'ilosc_miejsc' => 30,
            'predkosc_wagonu' => 3.0
        ];

        $this->post("/api/coasters/{$coasterId}/wagons", $wagonData);

        // Pobierz wagony
        $result = $this->get("/api/coasters/{$coasterId}/wagons");

        $result->assertStatus(200);
        $result->assertJSONHasKey('coaster');
        $result->assertJSONHasKey('wagons');
    }

    public function testGetWagonsForNonExistentCoaster()
    {
        $result = $this->get('/api/coasters/nieistniejaca_kolejka/wagons');

        $result->assertStatus(404);
        $result->assertJSONFragment(['error' => 'Kolejka górska nie została znaleziona']);
    }

    public function testDeleteWagon()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 4,
            'liczba_klientow' => 500,
            'dl_trasy' => 400,
            'godziny_od' => '8:00',
            'godziny_do' => '16:00'
        ];

        $coasterResult = $this->post('/api/coasters', $coasterData);
        $coasterResult->assertStatus(200);
        
        $coasterResponse = json_decode($coasterResult->response()->getBody(), true);
        $coasterId = $coasterResponse['coaster']['id'];

        // Dodaj wagon
        $wagonData = [
            'ilosc_miejsc' => 20,
            'predkosc_wagonu' => 2.0
        ];

        $wagonResult = $this->post("/api/coasters/{$coasterId}/wagons", $wagonData);
        $wagonResult->assertStatus(200);
        
        $wagonResponse = json_decode($wagonResult->response()->getBody(), true);
        $wagonId = $wagonResponse['wagon']['id'];

        // Usuń wagon
        $result = $this->delete("/api/coasters/{$coasterId}/wagons/{$wagonId}");

        $result->assertStatus(200);
        $result->assertJSONFragment(['message' => 'Wagon został usunięty z kolejki']);
        $result->assertJSONHasKey('analysis');
    }

    public function testDeleteNonExistentWagon()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 3,
            'liczba_klientow' => 300,
            'dl_trasy' => 300,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $coasterResult = $this->post('/api/coasters', $coasterData);
        $coasterResult->assertStatus(200);
        
        $coasterResponse = json_decode($coasterResult->response()->getBody(), true);
        $coasterId = $coasterResponse['coaster']['id'];

        // Próba usunięcia nieistniejącego wagonu
        $result = $this->delete("/api/coasters/{$coasterId}/wagons/nieistniejacy_wagon");

        $result->assertStatus(404);
        $result->assertJSONFragment(['error' => 'Wagon nie został znaleziony']);
    }
} 