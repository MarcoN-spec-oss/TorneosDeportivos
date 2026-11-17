# Anexo D. Plan del 30% Restante del Proyecto

| Funcionalidad pendiente | Peso | Prioridad | Fecha estimada | Descripción técnica de implementación |
| :--- | :---: | :---: | :---: | :--- |
| **1. Registro de resultados de partidos y cálculo automático de puntos** | 15% | **Alta** | Semana 14 (26/11/2026) | Formulario en el módulo Organizador para ingresar goles/puntos de cada partido programado, cambiando su estado a `Finalizado` y sumando automáticamente `pj`, `pg`, `pe`, `pp` y `puntos` (+3 victoria, +1 empate) en la tabla `equipos`. |
| **2. Generación automática de cruces (Fixture) por torneo** | 10% | **Alta** | Semana 15 (03/12/2026) | Botón de acción en el panel del Organizador que tome todos los equipos inscritos en un torneo y genere automáticamente los enfrentamientos en la tabla `partidos` asignando cancha y horario inicial. |
| **3. Edición y baja de equipos/torneos + exportación de reporte** | 5% | **Media** | Semana 16 (10/12/2026) | Opciones CRUD complementarias para editar datos de un torneo o dar de baja un equipo inscrito antes del inicio de la competencia, más vista imprimible de la tabla de posiciones final. |
