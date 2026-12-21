<div align="center">

<img src="docs/assets/nurse-logo-stacked.svg" alt="NurseSimulator Official Stacked Brand Logo" width="280" />

# DESIGN.md — Identidad Visual del Ecosistema NurseSimulator

**NurseSimulator · Clinical Mint (`#60D3A8`) & Deep Pine-Teal (`#114F4E`)**  
M0616 — Proyecto Intermodular · DAW 2 · STUCOM Pelai (2026/27)

---

</div>

## 1. Identidad Compartida entre Repositorios

**NurseSimulator** unifica su identidad visual entre el backend ([`Nurse-Simulator`](README.md)) y el cliente web ([`Nurse-Simulator-Frontend`](https://github.com/Ignaciobrenas/Nurse-Simulator-Frontend)) mediante activos **100% vectoriales `.svg`** basados en nuestra mascota oficial Pokémon Enfermera:

| Activo Oficial en Backend | Vista Previa | Ruta |
| :--- | :---: | :--- |
| **Emblema Circular** | <img src="docs/assets/nurse-logo.svg" width="84" alt="Emblema NurseSimulator" /> | [`docs/assets/nurse-logo.svg`](docs/assets/nurse-logo.svg) |
| **Wordmark Horizontal** | <img src="docs/assets/nurse-logo-wordmark.svg" width="290" alt="Wordmark NurseSimulator" /> | [`docs/assets/nurse-logo-wordmark.svg`](docs/assets/nurse-logo-wordmark.svg) |
| **Lockup Vertical** | <img src="docs/assets/nurse-logo-stacked.svg" width="165" alt="Stacked NurseSimulator" /> | [`docs/assets/nurse-logo-stacked.svg`](docs/assets/nurse-logo-stacked.svg) |

## 2. Correspondencia entre Códigos HTTP de la API y Estados Visuales del Frontend

La API REST de Symfony expone códigos HTTP semánticos que el cliente Angular traduce directamente a iconos e ilustraciones SVG de la mascota:

| Código HTTP / Estado | Endpoints Principales | Representación Visual en Frontend (`Nurse-Simulator-Frontend/DESIGN.md`) |
| :--- | :--- | :--- |
| **`200 OK` / `201 Created`** | `POST /nurse`, `PUT /nurse/{id}`, `POST /nurse/login` | Banner menta `--ns-success-*` + icono `icons/alert-success.svg` |
| **`204 No Content`** | `PUT /nurse/{id}` (sin cambios) | Aviso informativo `--ns-info-*` + icono `icons/notification-bell.svg` |
| **`400` / `422 Unprocessable`** | Validación de nombre, email o contraseña | Alerta coral `--ns-danger-*` + icono `icons/alert-urgent.svg` |
| **`401 Unauthorized`** | `POST /nurse/login` o sesión ausente | Alerta / página `/error/401` (`illustrations/error-401.svg`) |
| **`403` / Bloqueo de intentos** | Seguridad de acceso por rol | Alerta ámbar / página `/error/403` (`illustrations/error-403.svg`) |
| **`404 Not Found`** | `GET /nurse/{id}`, `GET /nurse/name/{name}`, rutas SPA | Estado vacío (`illustrations/empty-state.svg`) y `/error/404` (`illustrations/error-404.svg`) |
| **`409 Conflict`** | Email duplicado en `POST /nurse` o `PUT /nurse/{id}` | Alerta ámbar `--ns-amber-*` + icono `icons/alert-warning.svg` |
| **`500 Internal Server Error`** | Excepción de servidor o base de datos | Página diagnóstica `/error/500` (`illustrations/error-500.svg`) |

> Consulta el catálogo visual completo con los **30 iconos SVG**, tokens CSS `--ns-*` y vistas detalladas en el archivo `DESIGN.md` del repositorio **`Nurse-Simulator-Frontend`**.
