## Registre R3M1 - Arrencada del nou projecte (Laravel)
- **Data:** 2026-11-12
- **Eina:** Gemini
- **Objectiu:** Inicialització del projecte `gymconnect-r3` amb Laravel, configuració de `docker-compose.yml` i `.env.example`, implementació de `HomeController`, `HealthService` i vistes Blade (`welcome-gym` i `health`).
- **Verificació:** Arrencada real dels contenidors `gymconnect_r3_app` i `gymconnect_r3_db`, comprovació de connexió PDO a MySQL des de `HealthService`, verificació de respostes `HTTP/1.1 200 OK` a `/` i `/health`, i revisió de `.gitignore` perquè no s'incloga el `.env` local.
