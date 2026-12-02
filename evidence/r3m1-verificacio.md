# Evidència de Verificació - R3M1

## 1. Configuració d'entorn (`.env.example`)
El fitxer `gymconnect-r3/.env.example` defineix la connexió a MySQL (`DB_CONNECTION=mysql`, `DB_HOST=db`, `DB_DATABASE=gymconnect_r3`) i els drivers de sessió/caché en fitxer (`SESSION_DRIVER=file`) sense cap secret versionat.

## 2. Configuració Docker (`gymconnect-r3/docker-compose.yml`)
Defineix els serveis `app` (`php:8.3-cli` servint `-t public public/index.php` al port `8000`) i `db` (`mysql:8.0` al port `3307:3306`).

## 3. Prova reproduïble d'arrancada i resposta HTTP
Comandes executades per verificar el funcionament:

```bash
cd gymconnect-r3
docker compose up -d
curl -I http://localhost:8000
curl -I http://localhost:8000/health
