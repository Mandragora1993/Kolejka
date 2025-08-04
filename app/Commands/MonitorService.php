<?php

namespace App\Commands;

use App\Services\CoasterAnalysisService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use React\EventLoop\Loop;
use React\EventLoop\TimerInterface;

class MonitorService extends BaseCommand
{
    protected $group       = 'Coaster';
    protected $name        = 'coaster:monitor';
    protected $description = 'Asynchroniczny serwis monitorujący system kolejek górskich';

    private CoasterAnalysisService $analysisService;
    private TimerInterface $timer;

    public function run(array $params)
    {
        $this->analysisService = new CoasterAnalysisService();
        
        CLI::write('🚠 Serwis monitorujący system kolejek górskich', 'green');
        CLI::write('Naciśnij Ctrl+C aby zatrzymać', 'yellow');
        CLI::newLine();

        // Uruchom pętlę asynchroniczną
        $loop = Loop::get();
        
        // Timer co 5 sekund
        $this->timer = $loop->addPeriodicTimer(5.0, function () {
            $this->displayStatistics();
        });

        // Obsługa sygnału SIGINT (Ctrl+C)
        $loop->addSignal(SIGINT, function () use ($loop) {
            CLI::write('Zatrzymywanie serwisu monitorującego...', 'yellow');
            $loop->cancelTimer($this->timer);
            $loop->stop();
        });

        $loop->run();
    }

    private function displayStatistics(): void
    {
        try {
            $stats = $this->analysisService->getAllStatistics();
            
            // Wyczyść ekran
            CLI::clearScreen();
            
            // Wyświetl czas
            CLI::write('[' . date('Y-m-d H:i:s') . ']', 'cyan');
            CLI::newLine();
            
            // Statystyki ogólne
            CLI::write('📊 STATYSTYKI OGÓLNE:', 'green');
            CLI::write("Liczba kolejek: {$stats['total_coasters']}", 'white');
            CLI::write("Liczba wagonów: {$stats['total_wagons']}", 'white');
            CLI::write("Liczba pracowników: {$stats['total_personnel']}", 'white');
            CLI::write("Liczba klientów: {$stats['total_customers']}", 'white');
            CLI::newLine();
            
            // Szczegółowe statystyki kolejek
            $coasters = $this->analysisService->getAllCoastersAnalysis();
            if (!empty($coasters)) {
                CLI::write('🎢 SZCZEGÓŁOWE STATYSTYKI KOLEJEK:', 'green');
                
                foreach ($coasters as $coasterId => $analysis) {
                    if (isset($analysis['coaster'])) {
                        $coaster = $analysis['coaster'];
                        $wagons = $analysis['wagons'] ?? [];
                        
                        CLI::write("[{$coasterId}]", 'cyan');
                        CLI::write("  Godziny działania: {$coaster['godziny_od']} - {$coaster['godziny_do']}", 'white');
                        CLI::write("  Liczba wagonów: " . count($wagons) . "/" . count($wagons), 'white');
                        CLI::write("  Dostępny personel: {$coaster['liczba_personelu']}/{$coaster['liczba_personelu']}", 'white');
                        CLI::write("  Klienci dziennie: {$coaster['liczba_klientow']}", 'white');
                        
                        // Status
                        if (isset($analysis['analysis'])) {
                            $personnelStatus = $analysis['analysis']['personnel_status'];
                            $customerStatus = $analysis['analysis']['customer_status'];
                            $wagonStatus = $analysis['analysis']['wagon_status'];
                            
                            $hasProblems = $personnelStatus['status'] !== 'optimal' || 
                                          $customerStatus['status'] !== 'optimal' || 
                                          $wagonStatus['status'] !== 'optimal';
                            
                            if ($hasProblems) {
                                CLI::write("  Status: PROBLEM", 'red');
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
                                
                                CLI::write("  Problem: " . implode(', ', $issues), 'red');
                                
                                // Zapisz problem do loga
                                $this->logProblem($coasterId, implode(', ', $issues));
                            } else {
                                CLI::write("  Status: OK", 'green');
                            }
                        }
                        
                        CLI::newLine();
                    }
                }
            }
            
            // Problemy
            if (!empty($stats['problems'])) {
                CLI::write('⚠️  WYKRYTE PROBLEMY:', 'red');
                foreach ($stats['problems'] as $problem) {
                    CLI::write("  - {$problem}", 'red');
                }
                CLI::newLine();
            }
            
        } catch (\Exception $e) {
            CLI::error('Błąd podczas pobierania statystyk: ' . $e->getMessage());
            log_message('error', 'Błąd w serwisie monitorującym: ' . $e->getMessage());
        }
    }

    private function logProblem(string $coasterId, string $problem): void
    {
        $logMessage = '[' . date('Y-m-d H:i:s') . '] ' . $coasterId . ' - Problem: ' . $problem;
        $logFile = WRITEPATH . 'logs/coaster_problems.log';
        
        // Utwórz katalog logów jeśli nie istnieje
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logFile, $logMessage . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
} 