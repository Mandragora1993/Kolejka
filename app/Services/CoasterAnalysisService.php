<?php

namespace App\Services;

use App\Models\CoasterModel;
use App\Models\WagonModel;

class CoasterAnalysisService
{
    private CoasterModel $coasterModel;
    private WagonModel $wagonModel;

    public function __construct()
    {
        $this->coasterModel = new CoasterModel();
        $this->wagonModel = new WagonModel();
    }

    public function analyzeCoaster(string $coasterId): array
    {
        $coaster = $this->coasterModel->find($coasterId);
        if (!$coaster) {
            return ['error' => 'Kolejka nie została znaleziona'];
        }

        $wagons = $this->wagonModel->getByCoaster($coasterId);
        
        // Obliczenia czasowe
        $operatingHours = $this->calculateOperatingHours($coaster['godziny_od'], $coaster['godziny_do']);
        $tripTime = $this->calculateTripTime($coaster['dl_trasy'], $wagons);
        $breakTime = 5; // 5 minut przerwy
        $totalTripTime = $tripTime + $breakTime;
        
        // Maksymalna liczba kursów dziennie
        $maxTripsPerDay = floor(($operatingHours * 60) / $totalTripTime);
        
        // Całkowita pojemność wagonów
        $totalCapacity = array_sum(array_column($wagons, 'ilosc_miejsc'));
        
        // Maksymalna liczba klientów dziennie
        $maxCustomersPerDay = $maxTripsPerDay * $totalCapacity;
        
        // Analiza personelu
        $requiredPersonnel = 1 + (count($wagons) * 2); // 1 dla kolejki + 2 na wagon
        $personnelStatus = $this->analyzePersonnel($coaster['liczba_personelu'], $requiredPersonnel);
        
        // Analiza klientów
        $customerStatus = $this->analyzeCustomers($coaster['liczba_klientow'], $maxCustomersPerDay);
        
        // Analiza wagonów
        $wagonStatus = $this->analyzeWagons($coaster['liczba_klientow'], $maxTripsPerDay, $totalCapacity);
        
        return [
            'coaster' => $coaster,
            'wagons' => $wagons,
            'analysis' => [
                'operating_hours' => $operatingHours,
                'trip_time' => $tripTime,
                'total_trip_time' => $totalTripTime,
                'max_trips_per_day' => $maxTripsPerDay,
                'total_capacity' => $totalCapacity,
                'max_customers_per_day' => $maxCustomersPerDay,
                'personnel_status' => $personnelStatus,
                'customer_status' => $customerStatus,
                'wagon_status' => $wagonStatus
            ]
        ];
    }

    private function calculateOperatingHours(string $from, string $to): float
    {
        $fromTime = strtotime($from);
        $toTime = strtotime($to);
        return ($toTime - $fromTime) / 3600;
    }

    private function calculateTripTime(int $trackLength, array $wagons): float
    {
        if (empty($wagons)) {
            return 0;
        }
        
        // Używamy najwolniejszego wagonu do obliczenia czasu trasy
        $slowestSpeed = min(array_column($wagons, 'predkosc_wagonu'));
        return $trackLength / $slowestSpeed;
    }

    private function analyzePersonnel(int $available, int $required): array
    {
        $difference = $available - $required;
        
        if ($difference < 0) {
            return [
                'status' => 'insufficient',
                'message' => "Brakuje {$difference} pracowników",
                'difference' => abs($difference)
            ];
        } elseif ($difference > 0) {
            return [
                'status' => 'excess',
                'message' => "Nadmiar {$difference} pracowników",
                'difference' => $difference
            ];
        } else {
            return [
                'status' => 'optimal',
                'message' => 'Optymalna liczba pracowników',
                'difference' => 0
            ];
        }
    }

    private function analyzeCustomers(int $expected, int $maxCapacity): array
    {
        if ($maxCapacity < $expected) {
            $shortage = $expected - $maxCapacity;
            return [
                'status' => 'insufficient',
                'message' => "Nie można obsłużyć {$shortage} klientów",
                'shortage' => $shortage
            ];
        } elseif ($maxCapacity > $expected * 2) {
            $excess = $maxCapacity - $expected;
            return [
                'status' => 'excess',
                'message' => "Nadmiarowa pojemność: {$excess} klientów",
                'excess' => $excess
            ];
        } else {
            return [
                'status' => 'optimal',
                'message' => 'Optymalna pojemność',
                'shortage' => 0,
                'excess' => 0
            ];
        }
    }

    private function analyzeWagons(int $expectedCustomers, int $maxTrips, int $totalCapacity): array
    {
        if ($maxTrips <= 0) {
            return [
                'status' => 'insufficient',
                'message' => 'Brak możliwości kursów dziennie',
                'difference' => $expectedCustomers
            ];
        }
        
        $requiredCapacity = ceil($expectedCustomers / $maxTrips);
        $difference = $totalCapacity - $requiredCapacity;
        
        if ($difference < 0) {
            return [
                'status' => 'insufficient',
                'message' => "Brakuje pojemności na " . abs($difference) . " miejsc",
                'difference' => abs($difference)
            ];
        } elseif ($difference > $requiredCapacity) {
            return [
                'status' => 'excess',
                'message' => "Nadmiar pojemności: {$difference} miejsc",
                'difference' => $difference
            ];
        } else {
            return [
                'status' => 'optimal',
                'message' => 'Optymalna liczba wagonów',
                'difference' => 0
            ];
        }
    }

    public function getAllStatistics(): array
    {
        $coasters = $this->coasterModel->getAll();
        $wagons = $this->wagonModel->getAll();
        
        $totalCoasters = count($coasters);
        $totalWagons = count($wagons);
        $totalPersonnel = array_sum(array_column($coasters, 'liczba_personelu'));
        $totalCustomers = array_sum(array_column($coasters, 'liczba_klientow'));
        
        $problems = [];
        
        foreach ($coasters as $coasterId => $coaster) {
            $analysis = $this->analyzeCoaster($coasterId);
            
            if (isset($analysis['analysis'])) {
                $personnelStatus = $analysis['analysis']['personnel_status'];
                $customerStatus = $analysis['analysis']['customer_status'];
                $wagonStatus = $analysis['analysis']['wagon_status'];
                
                if ($personnelStatus['status'] !== 'optimal' || 
                    $customerStatus['status'] !== 'optimal' || 
                    $wagonStatus['status'] !== 'optimal') {
                    
                    $problem = "Kolejka {$coasterId} - ";
                    $issues = [];
                    
                    if ($personnelStatus['status'] !== 'optimal') {
                        $issues[] = $personnelStatus['message'];
                    }
                    if ($customerStatus['status'] !== 'optimal') {
                        $issues[] = $customerStatus['message'];
                    }
                    if ($wagonStatus['status'] !== 'optimal') {
                        $issues[] = $wagonStatus['message'];
                    }
                    
                    $problem .= implode(', ', $issues);
                    $problems[] = $problem;
                }
            }
        }
        
        return [
            'total_coasters' => $totalCoasters,
            'total_wagons' => $totalWagons,
            'total_personnel' => $totalPersonnel,
            'total_customers' => $totalCustomers,
            'problems' => $problems
        ];
    }

    public function getAllCoastersAnalysis(): array
    {
        $coasters = $this->coasterModel->getAll();
        $result = [];
        
        foreach ($coasters as $coasterId => $coaster) {
            $result[$coasterId] = $this->analyzeCoaster($coasterId);
        }
        
        return $result;
    }
} 