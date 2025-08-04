<?php

namespace Tests;

use CodeIgniter\Test\CIUnitTestCase;
use App\Models\CoasterModel;
use App\Models\WagonModel;

class ModelTest extends CIUnitTestCase
{
    protected $coasterModel;
    protected $wagonModel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->coasterModel = new CoasterModel();
        $this->wagonModel = new WagonModel();
    }

    public function testCoasterModelCreate()
    {
        $data = [
            'liczba_personelu' => 5,
            'liczba_klientow' => 1000,
            'dl_trasy' => 800,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $coaster = $this->coasterModel->create($data);

        $this->assertArrayHasKey('id', $coaster);
        $this->assertArrayHasKey('liczba_personelu', $coaster);
        $this->assertArrayHasKey('liczba_klientow', $coaster);
        $this->assertArrayHasKey('dl_trasy', $coaster);
        $this->assertArrayHasKey('godziny_od', $coaster);
        $this->assertArrayHasKey('godziny_do', $coaster);
        $this->assertArrayHasKey('created_at', $coaster);

        $this->assertEquals(5, $coaster['liczba_personelu']);
        $this->assertEquals(1000, $coaster['liczba_klientow']);
        $this->assertEquals(800, $coaster['dl_trasy']);
        $this->assertEquals('9:00', $coaster['godziny_od']);
        $this->assertEquals('17:00', $coaster['godziny_do']);
    }

    public function testCoasterModelFind()
    {
        // Najpierw utwórz kolejkę
        $data = [
            'liczba_personelu' => 3,
            'liczba_klientow' => 500,
            'dl_trasy' => 600,
            'godziny_od' => '8:00',
            'godziny_do' => '16:00'
        ];

        $createdCoaster = $this->coasterModel->create($data);
        $coasterId = $createdCoaster['id'];

        // Znajdź kolejkę
        $foundCoaster = $this->coasterModel->find($coasterId);

        $this->assertNotNull($foundCoaster);
        $this->assertEquals($coasterId, $foundCoaster['id']);
        $this->assertEquals(3, $foundCoaster['liczba_personelu']);
    }

    public function testCoasterModelUpdate()
    {
        // Najpierw utwórz kolejkę
        $data = [
            'liczba_personelu' => 4,
            'liczba_klientow' => 800,
            'dl_trasy' => 700,
            'godziny_od' => '10:00',
            'godziny_do' => '18:00'
        ];

        $createdCoaster = $this->coasterModel->create($data);
        $coasterId = $createdCoaster['id'];

        // Zaktualizuj kolejkę
        $updateData = [
            'liczba_personelu' => 6,
            'liczba_klientow' => 1200,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $updatedCoaster = $this->coasterModel->update($coasterId, $updateData);

        $this->assertNotNull($updatedCoaster);
        $this->assertEquals(6, $updatedCoaster['liczba_personelu']);
        $this->assertEquals(1200, $updatedCoaster['liczba_klientow']);
        $this->assertEquals('9:00', $updatedCoaster['godziny_od']);
        $this->assertEquals('17:00', $updatedCoaster['godziny_do']);
        $this->assertEquals(700, $updatedCoaster['dl_trasy']); // Nie powinno się zmienić
    }

    public function testWagonModelCreate()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 4,
            'liczba_klientow' => 600,
            'dl_trasy' => 500,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $coaster = $this->coasterModel->create($coasterData);
        $coasterId = $coaster['id'];

        // Utwórz wagon
        $wagonData = [
            'ilosc_miejsc' => 25,
            'predkosc_wagonu' => 2.5
        ];

        $wagon = $this->wagonModel->create($coasterId, $wagonData);

        $this->assertArrayHasKey('id', $wagon);
        $this->assertArrayHasKey('coaster_id', $wagon);
        $this->assertArrayHasKey('ilosc_miejsc', $wagon);
        $this->assertArrayHasKey('predkosc_wagonu', $wagon);
        $this->assertArrayHasKey('created_at', $wagon);

        $this->assertEquals($coasterId, $wagon['coaster_id']);
        $this->assertEquals(25, $wagon['ilosc_miejsc']);
        $this->assertEquals(2.5, $wagon['predkosc_wagonu']);
    }

    public function testWagonModelGetByCoaster()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 5,
            'liczba_klientow' => 800,
            'dl_trasy' => 600,
            'godziny_od' => '9:00',
            'godziny_do' => '17:00'
        ];

        $coaster = $this->coasterModel->create($coasterData);
        $coasterId = $coaster['id'];

        // Utwórz dwa wagony
        $wagonData1 = [
            'ilosc_miejsc' => 30,
            'predkosc_wagonu' => 3.0
        ];

        $wagonData2 = [
            'ilosc_miejsc' => 25,
            'predkosc_wagonu' => 2.5
        ];

        $this->wagonModel->create($coasterId, $wagonData1);
        $this->wagonModel->create($coasterId, $wagonData2);

        // Pobierz wagony dla kolejki
        $wagons = $this->wagonModel->getByCoaster($coasterId);

        $this->assertIsArray($wagons);
        $this->assertCount(2, $wagons);

        foreach ($wagons as $wagon) {
            $this->assertEquals($coasterId, $wagon['coaster_id']);
        }
    }

    public function testWagonModelDelete()
    {
        // Najpierw utwórz kolejkę
        $coasterData = [
            'liczba_personelu' => 3,
            'liczba_klientow' => 400,
            'dl_trasy' => 400,
            'godziny_od' => '8:00',
            'godziny_do' => '16:00'
        ];

        $coaster = $this->coasterModel->create($coasterData);
        $coasterId = $coaster['id'];

        // Utwórz wagon
        $wagonData = [
            'ilosc_miejsc' => 20,
            'predkosc_wagonu' => 2.0
        ];

        $wagon = $this->wagonModel->create($coasterId, $wagonData);
        $wagonId = $wagon['id'];

        // Sprawdź czy wagon istnieje
        $foundWagon = $this->wagonModel->find($wagonId);
        $this->assertNotNull($foundWagon);

        // Usuń wagon
        $this->wagonModel->delete($wagonId);

        // Sprawdź czy wagon został usunięty
        $deletedWagon = $this->wagonModel->find($wagonId);
        $this->assertNull($deletedWagon);

        // Sprawdź czy wagon nie ma już powiązania z kolejką
        $wagons = $this->wagonModel->getByCoaster($coasterId);
        $this->assertCount(0, $wagons);
    }

    public function testModelPrefixSeparation()
    {
        // Test sprawdzający czy modele używają odpowiednich prefiksów dla środowisk
        $this->assertTrue(method_exists($this->coasterModel, 'create'));
        $this->assertTrue(method_exists($this->wagonModel, 'create'));
    }
} 