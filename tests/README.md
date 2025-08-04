# Testy - System Kolejek Górskich

Dokumentacja testów dla systemu kolejek górskich.

## Struktura testów

```
tests/
├── CoasterAPITest.php           # Testy endpointów API kolejek
├── WagonAPITest.php             # Testy endpointów API wagonów
├── CoasterAnalysisServiceTest.php # Testy serwisu analizy
├── ModelTest.php                # Testy modeli danych
├── phpunit.xml                  # Konfiguracja PHPUnit
└── README.md                    # Ta dokumentacja
```

## Uruchamianie testów

### Wszystkie testy
```bash
./vendor/bin/phpunit
```

### Konkretny test
```bash
./vendor/bin/phpunit tests/CoasterAPITest.php
```

### Konkretna metoda testowa
```bash
./vendor/bin/phpunit --filter testCreateCoaster tests/CoasterAPITest.php
```

## Rodzaje testów

### 1. CoasterAPITest.php
Testy endpointów API dla kolejek górskich:
- `testCreateCoaster()` - tworzenie kolejki
- `testCreateCoasterValidationError()` - walidacja błędów
- `testGetAllCoasters()` - pobieranie wszystkich kolejek
- `testGetCoasterById()` - pobieranie konkretnej kolejki
- `testGetNonExistentCoaster()` - obsługa nieistniejącej kolejki
- `testUpdateCoaster()` - aktualizacja kolejki
- `testUpdateNonExistentCoaster()` - aktualizacja nieistniejącej kolejki

### 2. WagonAPITest.php
Testy endpointów API dla wagonów:
- `testCreateWagon()` - dodawanie wagonu
- `testCreateWagonValidationError()` - walidacja wagonu
- `testCreateWagonForNonExistentCoaster()` - wagon dla nieistniejącej kolejki
- `testGetWagonsForCoaster()` - pobieranie wagonów kolejki
- `testGetWagonsForNonExistentCoaster()` - wagony nieistniejącej kolejki
- `testDeleteWagon()` - usuwanie wagonu
- `testDeleteNonExistentWagon()` - usuwanie nieistniejącego wagonu

### 3. CoasterAnalysisServiceTest.php
Testy logiki biznesowej:
- `testAnalyzeCoasterWithOptimalConfiguration()` - optymalna konfiguracja
- `testAnalyzeCoasterWithExcessPersonnel()` - nadmiar personelu
- `testAnalyzeCoasterWithInsufficientCapacity()` - niewystarczająca pojemność
- `testAnalyzeCoasterWithNoWagons()` - brak wagonów
- `testAnalyzeCoasterWithLongTripTime()` - długi czas trasy
- `testAnalyzeCoasterWithShortOperatingHours()` - krótkie godziny pracy

### 4. ModelTest.php
Testy modeli danych:
- `testCoasterModelCreate()` - tworzenie kolejki w modelu
- `testCoasterModelFind()` - znajdowanie kolejki
- `testCoasterModelUpdate()` - aktualizacja kolejki
- `testWagonModelCreate()` - tworzenie wagonu
- `testWagonModelGetByCoaster()` - pobieranie wagonów kolejki
- `testWagonModelDelete()` - usuwanie wagonu
- `testModelPrefixSeparation()` - separacja środowisk

## Wymagania

- PHP 8.0+
- PHPUnit
- Redis (dla testów integracyjnych)
- CodeIgniter 4

## Uwagi

- Testy używają środowiska testowego
- Dane testowe są izolowane od danych produkcyjnych
- Testy API sprawdzają zarówno pozytywne jak i negatywne scenariusze
- Testy modeli sprawdzają operacje CRUD
- Testy serwisu sprawdzają logikę biznesową 