<?php

namespace Tests;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class CoasterAPITest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testCreateCoaster()
    {
        $data = [
            'liczba_personelu' => 5,
            'liczba_klientow' => 1000,
            'dl_trasy' => 800,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $result = $this->post('/api/coasters', $data);

        $result->assertStatus(200);
        $result->assertJSONFragment(['message' => 'Kolejka górska została utworzona']);
        $result->assertJSONHasKey('coaster');
        $result->assertJSONHasKey('analysis');
    }

    public function testCreateCoasterValidationError()
    {
        $data = [
            'liczba_personelu' => -5,
            'liczba_klientow' => 0,
            'dl_trasy' => 0,
            'godziny_od' => '25:00',
            'godziny_do' => 'invalid'
        ];

        $result = $this->post('/api/coasters', $data);

        $result->assertStatus(400);
        $result->assertJSONHasKey('messages');
    }

    public function testGetAllCoasters()
    {
        $result = $this->get('/api/coasters');

        $result->assertStatus(200);
        $result->assertJSONHasKey('coaster_');
    }

    public function testGetCoasterById()
    {
        // Najpierw utwórz kolejkę
        $createData = [
            'liczba_personelu' => 3,
            'liczba_klientow' => 500,
            'dl_trasy' => 600,
            'godziny_od' => '8:00',
            'godziny_do' => '16:00'
        ];

        $createResult = $this->post('/api/coasters', $createData);
        $createResult->assertStatus(200);
        
        $responseData = json_decode($createResult->response()->getBody(), true);
        $coasterId = $responseData['coaster']['id'];

        // Pobierz kolejkę po ID
        $result = $this->get("/api/coasters/{$coasterId}");

        $result->assertStatus(200);
        $result->assertJSONHasKey('coaster');
        $result->assertJSONHasKey('analysis');
    }

    public function testGetNonExistentCoaster()
    {
        $result = $this->get('/api/coasters/nieistniejaca_kolejka');

        $result->assertStatus(404);
        $result->assertJSONFragment(['error' => 'Kolejka górska nie została znaleziona']);
    }

    public function testUpdateCoaster()
    {
        // Najpierw utwórz kolejkę
        $createData = [
            'liczba_personelu' => 4,
            'liczba_klientow' => 800,
            'dl_trasy' => 700,
            'godziny_od' => '10:00',
            'godziny_do' => '18:00'
        ];

        $createResult = $this->post('/api/coasters', $createData);
        $createResult->assertStatus(200);
        
        $responseData = json_decode($createResult->response()->getBody(), true);
        $coasterId = $responseData['coaster']['id'];

        // Zaktualizuj kolejkę
        $updateData = [
            'liczba_personelu' => 6,
            'liczba_klientow' => 1200,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $result = $this->put("/api/coasters/{$coasterId}", $updateData);

        $result->assertStatus(200);
        $result->assertJSONFragment(['message' => 'Kolejka górska została zaktualizowana']);
        $result->assertJSONHasKey('coaster');
        $result->assertJSONHasKey('analysis');
    }

    public function testUpdateNonExistentCoaster()
    {
        $updateData = [
            'liczba_personelu' => 6,
            'liczba_klientow' => 1200,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $result = $this->put('/api/coasters/nieistniejaca_kolejka', $updateData);

        $result->assertStatus(404);
        $result->assertJSONFragment(['error' => 'Kolejka górska nie została znaleziona']);
    }
} 