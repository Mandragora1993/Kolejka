# Docker - System Kolejek Górskich

Instrukcje uruchamiania aplikacji w środowisku Docker.

## Struktura plików

```
docker/
├── Dockerfile              # Obraz PHP-FPM
├── docker-compose.yml      # Konfiguracja kontenerów
├── .dockerignore          # Pliki wykluczone z budowania
├── nginx/                 # Konfiguracja Nginx
│   ├── default.conf
│   └── nginx.conf
└── php/                   # Konfiguracja PHP
    └── php.ini
```

## Uruchamianie

### Wersja produkcyjna

1. Uruchom wszystkie kontenery:
```bash
docker-compose up -d
```

2. Aplikacja będzie dostępna pod adresem: http://localhost:8080

### Zatrzymanie

```bash
docker-compose down
```

### Przebudowanie obrazów

```bash
docker-compose build --no-cache
docker-compose up -d
```

## Kontenery

- **redis**: Baza danych Redis
- **php-fpm**: Serwer PHP-FPM z aplikacją
- **nginx**: Serwer web Nginx

## Porty

- **8080**: Nginx (HTTP)
- **6379**: Redis

## Wolumeny

- **redis_data**: Dane Redis
- **./..**: Kod aplikacji
- **./nginx/**: Konfiguracja Nginx
- **./php/**: Konfiguracja PHP 