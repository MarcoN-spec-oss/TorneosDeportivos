# TorneosDeportivos - Plataforma de Gestión de Competencias

Aplicación web para la organización de torneos deportivos (fútbol amateur, eSports y tenis), generación de fixtures, registro de equipos y seguimiento de tablas de posiciones en tiempo real.

## Credenciales de Prueba

Para recrear los usuarios de prueba, ejecutar `php artisan migrate:fresh --seed`:

| Tipo de Usuario | Correo Electrónico | Contraseña |
| :--- | :--- | :--- |
| **Organizador** | `organizador@udh.edu.pe` | `prueba1234` |
| **Participante** | `participante@udh.edu.pe` | `prueba1234` |

## Matriz de Navegación por Tipo de Usuario

| Ruta (URI) | Nombre de Ruta | Controlador y Método | Invitado | Organizador | Participante |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `/` | `bienvenida` | Vista `welcome` | Permitido | Permitido | Permitido |
| `/login` | `login` | `AuthenticatedSessionController@create` | Permitido | Redirige | Redirige |
| `/register` | `register` | `RegisteredUserController@create` | Permitido | Redirige | Redirige |
| `/organizador/dashboard` | `organizador.dashboard` | `OrganizadorController@dashboard` | Redirige a `/login` | Permitido | Error 403 |
| `/organizador/torneos` | `organizador.torneos.tabla` | `OrganizadorController@tablaTorneos` | Redirige a `/login` | Permitido | Error 403 |
| `/organizador/torneos/nuevo` | `organizador.torneos.formulario` | `OrganizadorController@formularioTorneo` | Redirige a `/login` | Permitido | Error 403 |
| `/participante/dashboard` | `participante.dashboard` | `ParticipanteController@dashboard` | Redirige a `/login` | Error 403 | Permitido |
| `/participante/fixture` | `participante.fixture.tabla` | `ParticipanteController@tablaFixture` | Redirige a `/login` | Error 403 | Permitido |
| `/participante/inscripcion` | `participante.inscripcion.formulario` | `ParticipanteController@formularioInscripcion` | Redirige a `/login` | Error 403 | Permitido |