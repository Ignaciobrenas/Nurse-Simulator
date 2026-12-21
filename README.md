<div align="center">

<img src="docs/assets/nurse-logo-stacked.svg" alt="NurseSimulator Official Stacked Brand Logo" width="290" />

# Nurse Simulator — Backend REST API

<sub><em>API REST Backend en Symfony 7.4, Doctrine ORM y PostgreSQL 15 para la Gestión Hospitalaria de Personal de Enfermería</em></sub>

<br />

[![Symfony](https://img.shields.io/badge/Symfony-7.4-000000?style=for-the-badge&logo=symfony&logoColor=white)](https://symfony.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-15-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![Supabase](https://img.shields.io/badge/Supabase-Cloud%20DB-3ECF8E?style=for-the-badge&logo=supabase&logoColor=white)](https://supabase.com/)
[![PHPUnit](https://img.shields.io/badge/PHPUnit_11-82%20Tests%20%7C%20246%20Assertions-378839?style=for-the-badge&logo=php&logoColor=white)](tests/)
[![Newman](https://img.shields.io/badge/Postman-Newman%20E2E-FF6C37?style=for-the-badge&logo=postman&logoColor=white)](docs/postman/)
[![PSR-12](https://img.shields.io/badge/Code_Quality-PSR--12-4B0082?style=for-the-badge&logo=githubactions&logoColor=white)](.php-cs-fixer.dist.php)
[![GitHub Actions](https://img.shields.io/badge/GitHub_Actions-4%20CI%20Pipelines-2088FF?style=for-the-badge&logo=githubactions&logoColor=white)](.github/workflows/)
[![STUCOM](<https://img.shields.io/badge/STUCOM-Pelai%20(Barcelona)-E2001A?style=for-the-badge>)](https://www.stucom.com/)
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](LICENSE)

<p align="center">
  <strong>Production-Grade Symfony 7.4 REST API with Full CRUD, Bcrypt Authentication, Partial Name Search, CORS &amp; Automated CI/CD</strong><br />
  <sub><em>API REST en Symfony 7.4 con CRUD completo, autenticación Bcrypt, búsqueda parcial por nombre, CORS y CI/CD automatizado · M0616 Proyecto Intermodular</em></sub>
</p>

[Full Documentation (EN)](docs/general/DOCUMENTATION_EN.md) • [Documentación Completa (ES)](docs/general/DOCUMENTACION_ES.md) • [Brand Identity (`DESIGN.md`)](DESIGN.md) • [AI Guidelines (`AGENTS.md`)](AGENTS.md) • [Postman Collection](docs/postman/nurse-api.postman_collection.json) • [Frontend SPA (`Nurse-Simulator-Frontend`)](https://github.com/Ignaciobrenas/Nurse-Simulator-Frontend)

---

</div>

## Table of Contents

<sub><em>Índice de contenidos</em></sub>

1. [Project Overview & Multi-Repo Ecosystem](#1-project-overview--multi-repo-ecosystem)
2. [Brand Identity, Official Logo Suite & Design Decisions](#2-brand-identity-official-logo-suite--design-decisions)
3. [REST API Specification & Security Contract](#3-rest-api-specification--security-contract)
4. [Architecture, UML & Sequence Maps](#4-architecture-uml--sequence-maps)
5. [Testing, Postman E2E, CORS & CI/CD Pipelines](#5-testing-postman-e2e-cors--cicd-pipelines)
6. [Quickstart, Migrations & cURL Verification Playbook](#6-quickstart-migrations--curl-verification-playbook)
7. [Repository Structure Map](#7-repository-structure-map)

---

## 1. Project Overview & Multi-Repo Ecosystem

<sub><em>1. Resumen del proyecto y ecosistema multi-repositorio</em></sub>

**Nurse Simulator — Backend** is a modular REST API built with **PHP 8.2+**, **Symfony 7.4**, and **Doctrine ORM 3.7**, backed by **PostgreSQL 15** (**Supabase** in shared/cloud environments and ephemeral PostgreSQL 15 containers in GitHub Actions CI). It powers all nursing staff registration, authentication, search, roster management, and account lifecycle operations consumed by [`Nurse-Simulator-Frontend`](https://github.com/Ignaciobrenas/Nurse-Simulator-Frontend).

<sub><em><strong>Nurse Simulator — Backend</strong> es la API REST modular construida con <strong>PHP 8.2+, Symfony 7.4 y Doctrine ORM 3.7</strong> sobre <strong>PostgreSQL 15 / Supabase</strong>, encargada del registro, autenticación, búsqueda y gestión CRUD completa consumida por el cliente Angular.</em></sub>

### Full-Stack Ecosystem Map

<sub><em>Mapa del ecosistema Full-Stack</em></sub>

```mermaid
flowchart LR
    Client["Nurse-Simulator-Frontend<br>Angular 22 SPA · Signals · authGuard<br>http://localhost:4200"] -- "HTTP JSON<br>Dev Proxy /api or CORS" --> API["Nurse-Simulator (This Repo)<br>Symfony 7.4 · NurseController (8 Endpoints)<br>http://127.0.0.1:8000"]
    API -- "nelmio/cors-bundle<br>CORS_ALLOW_ORIGIN" --> Client
    API -- "Doctrine ORM 3.7<br>NurseRepository · Bcrypt" --> PG[("PostgreSQL 15 / Supabase<br>nurse table · 101,006+ rows tested")]
    API -. "Backup Seed" .-> Seed["data/nurses.json<br>1,000-nurse fixture dataset"]
```

### Development Team & Ownership (PR03 – PR07)

<sub><em>Equipo de desarrollo y reparto de responsabilidades</em></sub>

| Member | Role & Key Backend Contributions | GitHub |
| :--- | :--- | :--- |
| **Ignacio Breñas Muñoz** | **Project Manager & Tech Lead**<br>• Project governance ([Project #8](https://github.com/users/Ignaciobrenas/projects/8)), branching strategy, PR reviews & releases (`v0.3.0`, `v0.4.0`).<br>• Symfony 7.4 bootstrap, `DELETE /nurse/{id}` (`#57`), `1-crud-phpunit.yml` CI pipeline (`#58`), bilingual technical docs (`#6`, `#44`, `#62`), shared `AGENTS.md`, and cross-repo SVG Brand Identity integration (`#23`). | [@Ignaciobrenas](https://github.com/Ignaciobrenas) |
| **Christopher Roger Tito** | **Full-Stack Developer**<br>• `GET /nurse/index` (file & DB), `3-code-quality.yml` PSR-12 CI pipeline (`#60`), `nelmio/cors-bundle` Angular CORS integration & security patch updates (`#81`), and Postman verification. | [@RogerTito455](https://github.com/RogerTito455) |
| **Gorka Ramirez** | **Full-Stack Developer**<br>• `POST /nurse/login` (file & DB), `POST /nurse` create endpoint (`#54`), `GET /nurse/search?q=` partial search & sanitized login/list responses omitting passwords (`#82`), and PHPUnit test suites. | [@gorkarmz](https://github.com/gorkarmz) |
| **Zehao Yin** | **Full-Stack Developer**<br>• `GET /nurse/name/{name}` (file & DB), `GET /nurse/{id}` (`#55`), `PUT /nurse/{id}` (`#56`), `2-api-postman.yml` Newman E2E & `4-security-audit.yml` CI pipelines (`#59`, `#61`), and 1,000-nurse seed dataset. | [@zyin-08](https://github.com/zyin-08) |

---

## 2. Brand Identity, Official Logo Suite & Design Decisions

<sub><em>2. Identidad visual compartida, familia completa de logotipos y decisiones de diseño</em></sub>

Both **Nurse Simulator** repositories share a unified **100% vector `.svg` brand identity** stored locally under [`docs/assets/`](docs/assets/) and documented in [`DESIGN.md`](DESIGN.md). Every HTTP status code returned by Symfony maps deterministically to a semantic color token, custom Nurse Pokémon icon, or diagnostic error scene in the Angular client.

<sub><em>Ambos repositorios comparten la misma identidad <strong>100 % vectorial (.svg)</strong> almacenada en <code>docs/assets/</code>: cada código HTTP devuelto por la API se traduce de forma semántica en iconos e ilustraciones de la mascota en el Frontend.</em></sub>

### 2.1. Official Logos, Wordmarks, Favicon & Avatars (`docs/assets/`)

<sub><em>Todos los logotipos, wordmarks, favicon y avatares oficiales del ecosistema</em></sub>

| Brand Asset | Preview | Repository Path | Purpose |
| :--- | :---: | :--- | :--- |
| **Stacked Vertical Lockup** | <img src="docs/assets/nurse-logo-stacked.svg" alt="NurseSimulator Stacked Logo" width="145" /> | [`docs/assets/nurse-logo-stacked.svg`](docs/assets/nurse-logo-stacked.svg) | Primary cover lockup for repositories, technical PDFs, and presentations. |
| **Horizontal Wordmark (Light)** | <img src="docs/assets/nurse-logo-wordmark.svg" alt="NurseSimulator Wordmark Light" width="240" /> | [`docs/assets/nurse-logo-wordmark.svg`](docs/assets/nurse-logo-wordmark.svg) | Custom curve-traced lettering with ECG pulse for light surfaces and docs. |
| **Horizontal Wordmark (Dark)** | <img src="docs/assets/nurse-logo-wordmark-dark.svg" alt="NurseSimulator Wordmark Dark" width="240" /> | [`docs/assets/nurse-logo-wordmark-dark.svg`](docs/assets/nurse-logo-wordmark-dark.svg) | High-contrast dark-header variant used on `#114F4E` pine-emerald banners. |
| **Official Circular Emblem** | <img src="docs/assets/nurse-logo.svg" alt="NurseSimulator Circular Emblem" width="76" /> | [`docs/assets/nurse-logo.svg`](docs/assets/nurse-logo.svg) | Compact isotipo for mobile headers, footers, and compact documentation badges. |
| **Vector Favicon** | <img src="docs/assets/favicon.svg" alt="NurseSimulator Favicon" width="48" /> | [`docs/assets/favicon.svg`](docs/assets/favicon.svg) | Reinforced-stroke micro-emblem optimized for `16×16`–`32×32` browser tabs. |
| **Roster Banner Mascot** | <img src="docs/assets/nurse-list.svg" alt="Nurse List Banner" width="76" /> | [`docs/assets/nurse-list.svg`](docs/assets/nurse-list.svg) | Directory header mascot paired with `GET /nurse/index` roster management. |
| **Nurse Profile Avatar** | <img src="docs/assets/nurse-silhouette.svg" alt="Nurse Silhouette Avatar" width="68" /> | [`docs/assets/nurse-silhouette.svg`](docs/assets/nurse-silhouette.svg) | Default deterministic profile avatar representing `Nurse` entity records. |
| **Staff Login Avatar** | <img src="docs/assets/user-avatar.svg" alt="Staff Access Avatar" width="68" /> | [`docs/assets/user-avatar.svg`](docs/assets/user-avatar.svg) | Authentication portal avatar paired with `POST /nurse/login`. |

### 2.2. Backend Engineering & Brand Design Decisions

<sub><em>Decisiones clave de ingeniería Backend y coherencia visual</em></sub>

| Decision | Rationale & Implementation Detail | Benefit |
| :--- | :--- | :--- |
| **Strict HTTP Semantics & Zero-Password Serialization** | `NurseController` never returns `password` hashes in `POST /nurse`, `GET /nurse/index`, `GET /nurse/{id}`, `GET /nurse/search`, `PUT /nurse/{id}`, or `POST /nurse/login`; `PUT` returns `204 No Content` when no fields changed. | Zero credential leakage (verified on **101,006 live rows**) and crystal-clear client state handling. |
| **Bcrypt Password Hashing + Legacy Compatibility** | New registrations and password updates hash via `password_hash($pw, PASSWORD_BCRYPT)`; `login()` validates with `password_verify()` (with fallback for pre-hashed seed fixtures). | Industry-standard password protection without breaking seeded academic datasets. |
| **Explicit Validation & Route Ordering** | `/nurse/search` is declared **before** `/nurse/{id}` so `search` is never captured as `{id}`; `{id}` omits Symfony route regex constraints intentionally so `/nurse/abc` returns `400 Bad Request` instead of generic `404`/`405`. | Predictable REST contract covered by 82 PHPUnit tests & Postman assertions. |
| **Dedicated CORS Configuration (`#81`)** | `nelmio/cors-bundle` (`config/packages/nelmio_cors.yaml`) answers `OPTIONS` preflight requests for `CORS_ALLOW_ORIGIN` (`^http://localhost:4200$`) across `GET`, `POST`, `PUT`, `DELETE`, `OPTIONS`. | Enables direct Angular production builds (`ng build`) alongside local dev proxy. |
| **Shared 100% Vector Brand System (`#23`)** | Mirrors all 44 SVG brand assets (`#114F4E` Deep Pine, `#147A63` Emerald, `#60D3A8` Clinical Mint, WCAG 2.1 AA/AAA) across Backend and Frontend. | Unified executive presentation linking every API HTTP status code to its UI visual state. |

### 2.3. HTTP Status to Visual State Mapping (`docs/assets/illustrations/`)

<sub><em>Correspondencia entre códigos HTTP de la API y escenas vectoriales del ecosistema</em></sub>

| `404 Not Found` (`GET /nurse/{id}`, `/name`) | `401 Unauthorized` (`POST /nurse/login`) | `403 Restricted / Lockout` |
| :---: | :---: | :---: |
| <img src="docs/assets/illustrations/error-404.svg" width="225" alt="HTTP 404" /><br><sub>Unknown ID / route fallback</sub> | <img src="docs/assets/illustrations/error-401.svg" width="225" alt="HTTP 401" /><br><sub>Invalid credentials or missing session</sub> | <img src="docs/assets/illustrations/error-403.svg" width="225" alt="HTTP 403" /><br><sub>Restricted access / UI lockout</sub> |

| `500 Internal Server Error` | `Network Offline` (`status 0`) | `Empty Result Set` (`200 []`) |
| :---: | :---: | :---: |
| <img src="docs/assets/illustrations/error-500.svg" width="225" alt="HTTP 500" /><br><sub>DB/ORM fault (sanitized JSON error)</sub> | <img src="docs/assets/illustrations/error-offline.svg" width="225" alt="Offline" /><br><sub>Unreachable Symfony server</sub> | <img src="docs/assets/illustrations/empty-state.svg" width="225" alt="Empty State" /><br><sub>Zero matches in `/nurse/search`</sub> |

### 2.4. Complete 30-Icon Nurse Pokémon Visual Catalog (`docs/assets/icons/`)

<sub><em>Catálogo completo de los 30 iconos SVG del ecosistema Nurse Simulator</em></sub>

| CRUD & Inspection (6) | | | | | |
| :---: | :---: | :---: | :---: | :---: | :---: |
| <img src="docs/assets/icons/crud-create.svg" width="46" alt="POST /nurse" /><br><sub>`crud-create`</sub> | <img src="docs/assets/icons/crud-search.svg" width="46" alt="GET /nurse/search" /><br><sub>`crud-search`</sub> | <img src="docs/assets/icons/inspect-detail.svg" width="46" alt="GET /nurse/{id}" /><br><sub>`inspect-detail`</sub> | <img src="docs/assets/icons/crud-update.svg" width="46" alt="PUT /nurse/{id}" /><br><sub>`crud-update`</sub> | <img src="docs/assets/icons/crud-delete-doc.svg" width="46" alt="Discard" /><br><sub>`crud-delete-doc`</sub> | <img src="docs/assets/icons/crud-delete.svg" width="46" alt="DELETE /nurse/{id}" /><br><sub>`crud-delete`</sub> |

| Alerts, Notices & Status (8) | | | | | | | |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| <img src="docs/assets/icons/notification-bell.svg" width="42" alt="Bell" /><br><sub>`notification-bell`</sub> | <img src="docs/assets/icons/alert-success.svg" width="42" alt="200/201" /><br><sub>`alert-success`</sub> | <img src="docs/assets/icons/alert-warning.svg" width="42" alt="409 Conflict" /><br><sub>`alert-warning`</sub> | <img src="docs/assets/icons/alert-urgent.svg" width="42" alt="400/422/500" /><br><sub>`alert-urgent`</sub> | <img src="docs/assets/icons/alert-megaphone.svg" width="42" alt="Megaphone" /><br><sub>`alert-megaphone`</sub> | <img src="docs/assets/icons/broadcast-notice.svg" width="42" alt="Broadcast" /><br><sub>`broadcast-notice`</sub> | <img src="docs/assets/icons/notices-hub.svg" width="42" alt="Notices Hub" /><br><sub>`notices-hub`</sub> | <img src="docs/assets/icons/help-empty.svg" width="42" alt="Empty" /><br><sub>`help-empty`</sub> |

| Security, Profiles, Clinical Operations & Support (16) | | | | | | | |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| <img src="docs/assets/icons/auth-security.svg" width="42" alt="Auth" /><br><sub>`auth-security`</sub> | <img src="docs/assets/icons/nurse-profile.svg" width="42" alt="Profile" /><br><sub>`nurse-profile`</sub> | <img src="docs/assets/icons/profile-photo.svg" width="42" alt="Photo" /><br><sub>`profile-photo`</sub> | <img src="docs/assets/icons/contact-email.svg" width="42" alt="Email" /><br><sub>`contact-email`</sub> | <img src="docs/assets/icons/ward-metrics.svg" width="42" alt="Metrics" /><br><sub>`ward-metrics`</sub> | <img src="docs/assets/icons/ward-location.svg" width="42" alt="Location" /><br><sub>`ward-location`</sub> | <img src="docs/assets/icons/shift-schedule.svg" width="42" alt="Schedule" /><br><sub>`shift-schedule`</sub> | <img src="docs/assets/icons/shift-calendar.svg" width="42" alt="Calendar" /><br><sub>`shift-calendar`</sub> |
| <img src="docs/assets/icons/staff-chat.svg" width="42" alt="Chat" /><br><sub>`staff-chat`</sub> | <img src="docs/assets/icons/handover-notes.svg" width="42" alt="Handover" /><br><sub>`handover-notes`</sub> | <img src="docs/assets/icons/record-add.svg" width="42" alt="Add Record" /><br><sub>`record-add`</sub> | <img src="docs/assets/icons/settings-config.svg" width="42" alt="Settings" /><br><sub>`settings-config`</sub> | <img src="docs/assets/icons/files-download.svg" width="42" alt="Download" /><br><sub>`files-download`</sub> | <img src="docs/assets/icons/medical-supplies.svg" width="42" alt="Supplies" /><br><sub>`medical-supplies`</sub> | <img src="docs/assets/icons/pharmacy-discard.svg" width="42" alt="Pharmacy" /><br><sub>`pharmacy-discard`</sub> | <img src="docs/assets/icons/system-support.svg" width="42" alt="Support" /><br><sub>`system-support`</sub> |

---

## 3. REST API Specification & Security Contract

<sub><em>3. Especificación completa de los 8 endpoints REST y contrato de seguridad</em></sub>

All endpoints live in [`src/Controller/NurseController.php`](src/Controller/NurseController.php), persist via Doctrine ORM ([`src/Entity/Nurse.php`](src/Entity/Nurse.php), [`src/Repository/NurseRepository.php`](src/Repository/NurseRepository.php)), and strictly omit password hashes from every response payload.

| Method | Route | Parameters / JSON Body | HTTP Status Codes | Behavior |
| :---: | :--- | :--- | :---: | :--- |
| `POST` | `/nurse` | JSON: `name`, `email`, `password` (`>=8` chars, letters + digits) | `201`, `400`, `409`, `422`, `500` | Registers a new nurse with Bcrypt-hashed password and unique normalized email. |
| `GET` | `/nurse/index` | *None* | `200`, `500` | Returns all registered nurses (`id`, `name`, `email`, never `password`). |
| `GET` | `/nurse/{id}` | Path: `{id}` (positive integer `>= 1`) | `200`, `400`, `404`, `500` | Fetches a single nurse by primary key without exposing `password`. |
| `GET` | `/nurse/name/{name}` | Path: `{name}` | `200`, `404` | Finds a single nurse by exact name (case-insensitive). |
| `GET` | `/nurse/search` | Query: `?q=<partial_name>` (non-empty) | `200`, `400`, `500` | Case-insensitive partial name search returning matching nurses (`#82`). |
| `PUT` | `/nurse/{id}` | Path: `{id}` · JSON: `name`, `email`, `password` *(optional)* | `200`, `204`, `400`, `404`, `409`, `422`, `500` | Updates nurse details; returns `204 No Content` if payload matches existing record. |
| `DELETE` | `/nurse/{id}` | Path: `{id}` (positive integer `>= 1`) | `200`, `400`, `404`, `409`, `500` | Deletes a nurse by ID while guarding against foreign-key constraint violations (`409`). |
| `POST` | `/nurse/login` | JSON: `username` (name or email), `password` | `200`, `400`, `401` | Verifies credentials via Bcrypt and returns `{ success: true, id, name, email }`. |

### CORS Policy (`config/packages/nelmio_cors.yaml`, Issue `#81`)

<sub><em>Configuración de cabeceras CORS para el cliente Angular</em></sub>

- **Allowed Origin:** `CORS_ALLOW_ORIGIN` env variable (default in `.env.example`: `^http://localhost:4200$`).
- **Allowed Methods:** `GET`, `POST`, `PUT`, `DELETE`, `OPTIONS`.
- **Allowed Headers:** `Content-Type`, `Accept`, `Authorization`.
- **Evidence:** [`docs/cors/`](docs/cors/) (`corsPreflightOK.png`, `corsCrossOriginRequests.png`, `corsPhpUnitTests.png`).

---

## 4. Architecture, UML & Sequence Maps

<sub><em>4. Diagramas UML de clases, flujo de enrutamiento y secuencias Doctrine/PostgreSQL</em></sub>

### 4.1. UML Class Diagram

<sub><em>Diagrama de clases UML del backend Symfony + Doctrine ORM</em></sub>

```mermaid
classDiagram
    direction TB
    class Kernel {
        <<MicroKernelTrait>>
        +boot()
        +registerBundles()
    }

    class AbstractController {
        <<Symfony Framework>>
        +json(data, status, headers, context) JsonResponse
    }

    class NurseController {
        +create(request, entityManager) JsonResponse
        +getAll(nurseRepository) JsonResponse
        +getById(id, nurseRepository) JsonResponse
        +findByName(name, nurseRepository) JsonResponse
        +search(request, nurseRepository) JsonResponse
        +update(id, request, nurseRepository, entityManager) JsonResponse
        +delete(id, nurseRepository, entityManager) JsonResponse
        +login(request, nurseRepository) JsonResponse
    }

    class NurseRepository {
        <<ServiceEntityRepository>>
        +find(id) ?Nurse
        +findAll() Nurse[]
        +findByName(name) ?Nurse
        +findByUsername(username) ?Nurse
        +searchByName(query) Nurse[]
    }

    class Nurse {
        <<Doctrine Entity · PostgreSQL>>
        -?int id
        -string name
        -string email
        -string password
        +toArray() array
        +jsonSerialize() array
    }

    AbstractController <|-- NurseController
    Kernel ..> NurseController : routes HTTP requests
    NurseController ..> NurseRepository : queries
    NurseController ..> Nurse : creates & mutates
    NurseRepository ..> Nurse : persists via Doctrine ORM
```

### 4.2. Sequence Diagrams (PostgreSQL 15 & Doctrine ORM)

<sub><em>Diagramas de secuencia de autenticación (`POST /nurse/login`) y alta (`POST /nurse`)</em></sub>

```mermaid
sequenceDiagram
    autonumber
    actor Client as Angular SPA / Postman
    participant CORS as NelmioCorsBundle
    participant Ctrl as NurseController
    participant Repo as NurseRepository
    participant DB as PostgreSQL 15 / Supabase

    Client->>CORS: POST /nurse/login { username, password }
    CORS->>Ctrl: Forward request + Access-Control-Allow-* headers
    alt Missing username or password
        Ctrl-->>Client: 400 Bad Request { success: false, message }
    else Valid payload
        Ctrl->>Repo: findByUsername(trim(username))
        Repo->>DB: SELECT * FROM nurse WHERE email/name matches
        DB-->>Repo: Nurse entity or null
        alt Password matches (password_verify)
            Ctrl-->>Client: 200 OK { success: true, id, name, email }
        else Not found or wrong password
            Ctrl-->>Client: 401 Unauthorized { success: false }
        end
    end
```

### 4.3. HTTP Request & Error Decision Map

<sub><em>Mapa de decisión de peticiones HTTP y códigos de estado</em></sub>

```mermaid
flowchart TD
    Start(["Incoming HTTP Request"]) --> CorsCheck{"Origin allowed<br>(CORS_ALLOW_ORIGIN)?"}
    CorsCheck -- "OPTIONS Preflight" --> Preflight["204/200 CORS Headers"]
    CorsCheck -- "API Call" --> Router{"Route Matched?"}
    Router -- "No" --> R404["404 Route Not Found"]
    Router -- "POST /nurse" --> ValCreate{"Valid JSON, email<br>& strong password?"}
    ValCreate -- "Malformed / Missing" --> R400["400 Bad Request"]
    ValCreate -- "Invalid Format" --> R422["422 Unprocessable Entity"]
    ValCreate -- "Duplicate Email" --> R409["409 Conflict"]
    ValCreate -- "Valid" --> R201["201 Created (Bcrypt, no password returned)"]
    Router -- "GET /nurse/index & /search" --> QueryDB["Doctrine Query -> Omit Password"] --> R200["200 OK JSON"]
    Router -- "PUT / DELETE /nurse/{id}" --> ValidId{"id is positive int?"}
    ValidId -- "No" --> R400
    ValidId -- "Not found" --> R404N["404 Nurse not found"]
    ValidId -- "No changes (PUT)" --> R204["204 No Content"]
    ValidId -- "Applied" --> R200
```

---

## 5. Testing, Postman E2E, CORS & CI/CD Pipelines

<sub><em>5. Pruebas unitarias PHPUnit, colección Postman/Newman y pipelines de GitHub Actions</em></sub>

Every `push` and `pull_request` towards `staging` or `main` must pass all **4 automated GitHub Actions pipelines** in [`.github/workflows/`](.github/workflows/):

```mermaid
flowchart LR
    Issue["GitHub Issue"] --> Branch["Feature Branch<br>(from staging)"]
    Branch --> PR["Pull Request -> staging"]
    PR --> CI1["1 - PHPUnit<br>82 tests · 246 assertions"]
    PR --> CI2["2 - Newman E2E<br>PostgreSQL 15 Container"]
    PR --> CI3["3 - Code Quality<br>php -l · lint:yaml · PSR-12"]
    PR --> CI4["4 - Security Audit<br>composer audit · .env check"]
    CI1 & CI2 & CI3 & CI4 --> Gate{"All 4 Green?"}
    Gate -- "Yes" --> Staging["staging"]
    Staging --> Main["main (Stable Releases)"]
```

| Pipeline | File | Verification Scope & Evidence |
| :--- | :--- | :--- |
| **1 - CRUD PHPUnit Tests** | [`1-crud-phpunit.yml`](.github/workflows/1-crud-phpunit.yml) | Runs **82 tests / 246 assertions** on PHP 8.2 (`tests/Controller/NurseControllerTest.php`, `tests/Cors/CorsHeadersTest.php`). Evidence: [`docs/ci/phpUnit/`](docs/ci/phpUnit/). |
| **2 - API Postman Newman E2E** | [`2-api-postman.yml`](.github/workflows/2-api-postman.yml) | Spins up PostgreSQL 15 service container, executes Doctrine migrations, and runs full CRUD suite via [`nurse-api.postman_collection.json`](docs/postman/nurse-api.postman_collection.json). Evidence: [`docs/ci/apiPostman/`](docs/ci/apiPostman/) & [`docs/postman/`](docs/postman/). |
| **3 - Code Quality & PSR-12** | [`3-code-quality.yml`](.github/workflows/3-code-quality.yml) | PHP lint (`php -l`), Symfony YAML & DI container lint, and strict `@PSR12` formatting (`php-cs-fixer --dry-run`). Evidence: [`docs/ci/codeQuality/`](docs/ci/codeQuality/). |
| **4 - Security Audit** | [`4-security-audit.yml`](.github/workflows/4-security-audit.yml) | `composer validate --strict`, `composer audit --locked`, and `.env` credential leak prevention. Evidence: [`docs/ci/securityAudit/`](docs/ci/securityAudit/). |

---

## 6. Quickstart, Migrations & cURL Verification Playbook

<sub><em>6. Instrucciones de instalación rápida, migraciones y comprobación con cURL</em></sub>

### Prerequisites

<sub><em>Requisitos previos</em></sub>

- **PHP `>= 8.2`** (`pdo`, `pdo_pgsql`, `mbstring`, `json`, `ctype`, `intl`)
- **Composer `2.x`**
- **PostgreSQL `15`** (local or [Supabase](https://supabase.com/))
- *(Optional)* **Symfony CLI**

### Local Setup & Quality Verification

<sub><em>Puesta en marcha local y comandos obligatorios de verificación</em></sub>

```bash
# 1. Clone and install dependencies
git clone https://github.com/Ignaciobrenas/Nurse-Simulator.git
cd Nurse-Simulator
composer install

# 2. Configure environment (set DATABASE_URL & CORS_ALLOW_ORIGIN in .env or .env.local)
cp .env.example .env

# 3. Run Doctrine database migrations
php bin/console doctrine:migrations:migrate --no-interaction

# 4. Start local API server (http://127.0.0.1:8000)
php -S 127.0.0.1:8000 -t public
# or: symfony server:start --no-tls --port=8000

# 5. Run full quality & test checks before any Pull Request
php bin/console lint:yaml config/
php bin/console lint:container
vendor/bin/php-cs-fixer fix --dry-run --diff --using-cache=no
php bin/phpunit
composer validate --strict --no-check-publish
composer audit --locked --no-interaction
```

### API cURL Verification Playbook

<sub><em>Comandos cURL para verificar los 8 endpoints REST</em></sub>

```bash
# 1. Register a nurse (POST /nurse -> 201 Created)
curl -i -X POST http://127.0.0.1:8000/nurse \
  -H "Content-Type: application/json" \
  -d '{"name":"Marta Garcia","email":"marta.garcia@hospital.com","password":"Password123"}'

# 2. List all nurses (GET /nurse/index -> 200 OK, no passwords)
curl -i http://127.0.0.1:8000/nurse/index

# 3. Search nurses by partial name (GET /nurse/search?q= -> 200 OK)
curl -i "http://127.0.0.1:8000/nurse/search?q=Garcia"

# 4. Fetch nurse by exact name (GET /nurse/name/{name} -> 200 OK)
curl -i http://127.0.0.1:8000/nurse/name/Marta%20Garcia

# 5. Fetch nurse by ID (GET /nurse/{id} -> 200 OK)
curl -i http://127.0.0.1:8000/nurse/1

# 6. Update nurse (PUT /nurse/{id} -> 200 OK / 204 No Content)
curl -i -X PUT http://127.0.0.1:8000/nurse/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"Marta G. Updated","email":"marta.updated@hospital.com"}'

# 7. Authenticate nurse (POST /nurse/login -> 200 OK with public session data)
curl -i -X POST http://127.0.0.1:8000/nurse/login \
  -H "Content-Type: application/json" \
  -d '{"username":"marta.updated@hospital.com","password":"Password123"}'

# 8. Delete nurse (DELETE /nurse/{id} -> 200 OK)
curl -i -X DELETE http://127.0.0.1:8000/nurse/1
```

---

## 7. Repository Structure Map

<sub><em>7. Mapa de estructura del repositorio</em></sub>

```text
Nurse-Simulator/
├── .github/
│   ├── workflows/                      # 1-crud-phpunit, 2-api-postman, 3-code-quality, 4-security-audit
│   └── pull_request_template.md        # Official Pull Request checklist
├── bin/console                         # Symfony CLI entrypoint
├── config/
│   └── packages/nelmio_cors.yaml       # CORS headers for Angular frontend (#81)
├── data/nurses.json                    # 1,000-nurse JSON backup fixture dataset
├── docs/
│   ├── assets/                         # Full 44-SVG official brand identity suite (#23)
│   │   ├── nurse-logo{,-wordmark,-wordmark-dark,-stacked}.svg
│   │   ├── favicon.svg, nurse-list.svg, nurse-silhouette.svg, user-avatar.svg
│   │   ├── icons/                      # 30 custom Nurse Pokémon SVG icons
│   │   └── illustrations/              # 6 scenic HTTP error & empty-state SVG illustrations
│   ├── ci/                             # Green/Red CI evidences (phpUnit, apiPostman, codeQuality, securityAudit)
│   ├── cors/                           # CORS preflight & cross-origin verification screenshots (#81)
│   ├── general/                        # Bilingual reports (DOCUMENTACION_ES.md, DOCUMENTATION_EN.md) & PDFs
│   └── postman/                        # Postman collection + endpoint screenshot suites
├── migrations/                         # Doctrine PostgreSQL schema migrations
├── public/index.php                    # Symfony Front Controller
├── src/
│   ├── Controller/NurseController.php  # 8 REST endpoints (CRUD + search + login)
│   ├── Entity/Nurse.php                # Doctrine Nurse entity (id, name, email, password)
│   ├── Repository/NurseRepository.php  # Custom lookup & partial search queries
│   └── Kernel.php
├── tests/
│   ├── Controller/NurseControllerTest.php
│   └── Cors/CorsHeadersTest.php        # 82 tests, 246 assertions total
├── .env.example                        # Safe environment variable template
├── .php-cs-fixer.dist.php              # PSR-12 formatter configuration
├── AGENTS.md                           # Shared multi-repo engineering & AI rules
├── DESIGN.md                           # Brand identity & HTTP-to-visual mapping guide
├── composer.json
├── LICENSE
└── README.md
```

---

<div align="center">
  <img src="docs/assets/nurse-logo-wordmark.svg" alt="NurseSimulator Wordmark" width="220" /><br />
  <sub><strong>Nurse Simulator Ecosystem</strong> · Developed by Ignacio Breñas, Christopher Roger Tito, Gorka Ramirez &amp; Zehao Yin · STUCOM Pelai (Barcelona) · DAW 2 (2026/27)</sub><br />
  <sub><em>Ecosistema Nurse Simulator · Desarrollado por el equipo de 2º DAW · STUCOM Pelai (Barcelona) · Curso 2026/27</em></sub>
</div>
