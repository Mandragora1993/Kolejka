# System Kolejek Górskich

API do zarządzania systemem kolejek górskich z analizą wydajności i monitorowaniem w czasie rzeczywistym.

## Wymagania

- PHP 8.0+
- Redis
- Composer
- Docker & Docker Compose (dla wersji produkcyjnej)

## Instalacja

### Wersja deweloperska

1. Sklonuj repozytorium
2. Zainstaluj zależności:
```bash
composer install
```

3. Skopiuj plik konfiguracyjny:
```bash
cp env .env
```

4. Uruchom Redis:
```bash
redis-server
```

5. Uruchom serwer deweloperski:
```bash
php spark serve
```

### Wersja produkcyjna (Docker)

1. Uruchom aplikację za pomocą Docker Compose:
```bash
cd docker
docker-compose up -d
```

2. Aplikacja będzie dostępna pod adresem: http://localhost:8081

## API Endpoints

### Kolejki górskie

- `POST /api/coasters` - Utwórz nową kolejkę górską
- `GET /api/coasters` - Pobierz wszystkie kolejki
- `GET /api/coasters/:id` - Pobierz konkretną kolejkę
- `PUT /api/coasters/:id` - Zaktualizuj kolejkę górską

### Wagony

- `POST /api/coasters/:coasterId/wagons` - Dodaj wagon do kolejki
- `GET /api/coasters/:coasterId/wagons` - Pobierz wagony kolejki
- `DELETE /api/coasters/:coasterId/wagons/:wagonId` - Usuń wagon

## Przykłady użycia API

### Utworzenie kolejki górskiej

```bash
curl -X POST http://localhost:8081/api/coasters \
  -H "Content-Type: application/json" \
  -d '{
    "liczba_personelu": 16,
    "liczba_klientow": 60000,
    "dl_trasy": 1800,
    "godziny_od": "8:00",
    "godziny_do": "16:00"
  }'
```

### Dodanie wagonu

```bash
curl -X POST http://localhost:8081/api/coasters/coaster_123/wagons \
  -H "Content-Type: application/json" \
  -d '{
    "ilosc_miejsc": 32,
    "predkosc_wagonu": 1.2
  }'
```

## Serwis monitorujący

Uruchom asynchroniczny serwis monitorujący:

```bash
php spark coaster:monitor
```

Serwis wyświetla:
- Statystyki ogólne systemu
- Szczegółowe informacje o każdej kolejce
- Wykryte problemy z personelem, klientami i wagonami
- Logi problemów w pliku `writable/logs/coaster_problems.log`

## Logowanie

- **Wersja deweloperska**: Wszystkie typy logów
- **Wersja produkcyjna**: Tylko warning i error

## Testy

System zawiera kompleksowe testy jednostkowe i integracyjne:

### Uruchamianie testów

```bash
# Wszystkie testy
./vendor/bin/phpunit

# Konkretny plik testowy
./vendor/bin/phpunit tests/ModelTest.php

# Konkretna metoda testowa
./vendor/bin/phpunit --filter testCreateCoaster tests/CoasterAPITest.php
```

### Rodzaje testów

- **CoasterAPITest.php** - Testy endpointów API kolejek (14 testów)
- **WagonAPITest.php** - Testy endpointów API wagonów (7 testów)
- **CoasterAnalysisServiceTest.php** - Testy serwisu analizy (7 testów)
- **ModelTest.php** - Testy modeli danych (7 testów)

### Pokrycie testów

Testy sprawdzają:
- Operacje CRUD na kolejkach i wagonach
- Walidację danych wejściowych
- Logikę biznesową analizy wydajności
- Obsługę błędów i przypadków brzegowych
- Integrację z Redis

### Dokumentacja testów

Szczegółowa dokumentacja testów znajduje się w `tests/README.md`

## Struktura projektu

```
app/
├── Commands/          # Komendy CLI
├── Controllers/       # Kontrolery API
├── Models/           # Modele danych
├── Services/         # Serwisy biznesowe
└── Config/           # Konfiguracja

tests/                # Testy jednostkowe i integracyjne
├── CoasterAPITest.php
├── WagonAPITest.php
├── CoasterAnalysisServiceTest.php
├── ModelTest.php
└── README.md

docker/               # Konfiguracja Docker
├── nginx/           # Konfiguracja Nginx
└── php/             # Konfiguracja PHP
```

## Technologie

- **Framework**: CodeIgniter 4
- **Baza danych**: Redis
- **Asynchroniczność**: ReactPHP
- **Produkcja**: Docker, PHP-FPM, Nginx
