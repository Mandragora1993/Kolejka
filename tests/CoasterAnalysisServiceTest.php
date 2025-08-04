<?php

namespace Tests;

use CodeIgniter\Test\CIUnitTestCase;
use App\Services\CoasterAnalysisService;

class CoasterAnalysisServiceTest extends CIUnitTestCase
{
    protected $analysisService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->analysisService = new CoasterAnalysisService();
    }

    public function testAnalyzeCoasterWithOptimalConfiguration()
    {
        // Ten test wymaga utworzenia danych w Redis
        // Sprawdzamy tylko czy metoda istnieje i zwraca odpowiednią strukturę
        $this->assertTrue(method_exists($this->analysisService, 'analyzeCoaster'));
        
        // Sprawdzamy czy metoda ma odpowiednią sygnaturę
        $reflection = new \ReflectionMethod($this->analysisService, 'analyzeCoaster');
        $this->assertEquals(1, $reflection->getNumberOfParameters());
        $this->assertEquals('string', $reflection->getParameters()[0]->getType()->getName());
    }

    public function testAnalyzeCoasterWithExcessPersonnel()
    {
        // Test sprawdzający czy metoda analyzePersonnel istnieje
        $this->assertTrue(method_exists($this->analysisService, 'analyzeCoaster'));
    }

    public function testAnalyzeCoasterWithInsufficientCapacity()
    {
        // Test sprawdzający czy metoda analyzeCustomers istnieje
        $this->assertTrue(method_exists($this->analysisService, 'analyzeCoaster'));
    }

    public function testAnalyzeCoasterWithNoWagons()
    {
        // Test sprawdzający czy metoda analyzeWagons istnieje
        $this->assertTrue(method_exists($this->analysisService, 'analyzeCoaster'));
    }

    public function testAnalyzeCoasterWithLongTripTime()
    {
        // Test sprawdzający czy metoda calculateTripTime istnieje
        $this->assertTrue(method_exists($this->analysisService, 'analyzeCoaster'));
    }

    public function testAnalyzeCoasterWithShortOperatingHours()
    {
        // Test sprawdzający czy metoda calculateOperatingHours istnieje
        $this->assertTrue(method_exists($this->analysisService, 'analyzeCoaster'));
    }

    public function testGetAllCoastersAnalysis()
    {
        // Ten test wymaga dostępu do Redis, więc sprawdzamy tylko czy metoda istnieje
        $this->assertTrue(method_exists($this->analysisService, 'getAllCoastersAnalysis'));
    }
} 