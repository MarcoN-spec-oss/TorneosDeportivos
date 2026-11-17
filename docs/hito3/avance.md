# Anexo A. Tabla de Avance del Proyecto (Hito 3 - 75% Completado)

**Proyecto:** TorneosDeportivos - Plataforma de Gestión de Competencias Deportivas  
**Estudiante:** Marco Niccolo Espinoza Delgado  
**Docente:** Mg. Omar Sulca Correa  

| Funcionalidad | Peso | Cumplimiento | Aporte | Justificación / Estado actual | Commit o PR |
| :--- | :---: | :---: | :---: | :--- | :---: |
| **1. Registro, inicio de sesión y control de roles (Middleware)** | 15% | 100% | **15%** | Funcional de extremo a extremo con Laravel Breeze, redirección por rol (`organizador` / `participante`) y bloqueo HTTP 403 en rutas restringidas. | `c92492f` / PR #1 |
| **2. Arquitectura de BD MySQL, Migraciones, Modelos y Seeders** | 15% | 100% | **15%** | Esquema relacional en MySQL (`users`, `torneos`, `equipos`, `partidos`), llaves foráneas con borrado en cascada, `TorneoSeeder` y `database/script.sql`. | `e130680` / PR #1 |
| **3. Módulo del Participante: Inscripción de equipos con validación** | 15% | 100% | **15%** | Formulario conectado a MySQL, validación de campos obligatorios, correo válido, prevención de duplicados por torneo y alerta flash de éxito. | `6bf501c` / PR #2 |
| **4. Módulo del Participante: Fixture y Tabla de Posiciones en vivo** | 15% | 100% | **15%** | Consulta Eloquent ordenada dinámicamente por puntos (`orderByDesc('puntos')`) y calendario de partidos desde base de datos. | `6bf501c` / PR #2 |
| **5. Módulo del Organizador: Creación y listado de torneos + Dashboard** | 10% | 100% | **10%** | Panel estadístico con conteos en tiempo real (`count()`) y formulario de creación de torneos con persistencia en MySQL. | `c92492f` / PR #2 |
| **6. Interfaz Visual (UI), Branding de 3 colores y buscador JS** | 5% | 100% | **5%** | Hoja de estilos `public/css/estilos.css` con paleta corporativa (`#0F172A`, `#10B981`, `#F8FAFC`), tarjetas deportivas y filtro en vivo (`app-ui.js`). | `feature/visualizacion-ui` |
| **7. Registro de resultados de partidos y actualización de puntos** | 15% | 0% | **0%** | Pendiente para el 30% final: formulario para que el organizador registre marcadores y sume automáticamente `+3`, `+1` o `0` puntos en `equipos`. | Pendiente Hito Final |
| **8. Generación automática de cruces (Fixture) y gestión de bajas** | 10% | 0% | **0%** | Pendiente para el 30% final: algoritmo de emparejamiento automático de equipos inscritos y edición/eliminación de registros. | Pendiente Hito Final |
| **Total** | **100%** | — | **Avance: 75%** | Supera el mínimo requerido del 70% con funcionalidades verificables en MySQL. | — |
