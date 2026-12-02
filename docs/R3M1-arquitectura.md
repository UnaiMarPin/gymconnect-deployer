# Documentació d'Arquitectura R3M1 - GymConnect (Laravel)

## 1. Comparativa del Stack Triat (Laravel)
Per a la reconstrucció del projecte **GymConnect** en el Repte 3 s'ha escollit **Laravel** (sobre PHP 8.3) enfront d'altres opcions com Symfony, Django o NestJS pels següents motius tècnics:

* **Continuïtat de llenguatge i corba d'aprenentatge:** Permet aprofitar la base de coneixement de PHP 8.3 adquirida en R2 (tipat estricte, gestió de peticions HTTP, PDO) fent el salt cap a una arquitectura MVC professional sense canviar d'ecosistema.
* **Ecosistema complet (*Batteries-included*):** Incorpora de sèrie tot el que exigeix el repte: sistema d'enrutament (`routes/web.php`), motor de plantilles **Blade** per a renderitzat en servidor (SSR), **Eloquent ORM**, migracions d'esquema, *seeders*, validació mitjançant *Form Requests* i sistema de *Middlewares* d'autenticació.
* **Seguretat nativa:** Protecció CSRF automàtica als formularis Blade, escapament XSS per defecte (`{{ }}`), xifrat de sessions i gestió segura de contrasenyes amb Bcrypt/Argon2.
* **Comparativa breu amb alternatives:**
  * *Enfront de PHP pur (R2):* Elimina el codi espagueti, l'enrutament per fitxers físics i les connexions PDO manuals.
  * *Enfront de NestJS (Node.js):* Laravel ofereix una solució molt més directa per a vistes renderitzades en servidor (SSR amb Blade) sense necessitat de configurar motors de plantilles externs.
  * *Enfront de Symfony / Django:* Proporciona una configuració inicial més àgil i una sintaxi més expressiva per a projectes web de mida mitjana amb persistència relacional.

---

## 2. Esquema Abans (R2 PHP Pur) vs Després (R3 Laravel MVC)

Aquest esquema resumeix com es reorganitzen les responsabilitats de l'aplicació en passar de scripts solts en PHP a una arquitectura estructurada en capes dins de `gymconnect-r3/`:

```text
[ R2: PHP PUR ]
Petició HTTP ──► Fitxer físic (src/reserva.php)
                  ├── Comprovació manual de $_SESSION
                  ├── Validació manual de $_POST i$_FILES
                  ├── Lògica de negoci incrustada (decidir_estat_reserva)
                  ├── Connexió manual PDO + SQL pla (INSERT INTO reserves...)
                  └── Renderitzat HTML directe barrejat amb PHP

[ R3: LARAVEL MVC ]
Petició HTTP ──► Front Controller (public/index.php)
                  ├── Router (routes/web.php) + Middlewares (auth, web, csrf)
                  ├── Controlador (app/Http/Controllers/*Controller.php)
                  │     ├── Validació declarativa (FormRequest / Validator)
                  │     └── Capa de Domini / Model (app/Models/Reserva.php - Eloquent)
                  └── Vista Blade (resources/views/*.blade.php) ──► Resposta HTML