# Casos de Prueba Manuales - Módulo del Cliente (Hito 2)

Inscribir equipo con campos vacíos -- 
1. Ingresar a /participante/inscripcion.
2. Dejar el nombre del equipo en blanco.
3. Hacer clic en "Registrar Equipo".
Esperado: Muestra error de validación en rojo.
Obtenido: Mostró el mensaje de advertencia y detuvo el registro sin afectar la BD.

Inscribir equipo válido en MySQL
1. Ingresar a /participante/inscripcion.
2. Llenar nombre "Leones de Amarilis", seleccionar torneo y completar datos.
3. Enviar formulario.
Esperado: Guarda en MySQL y redirige al fixture.
Obtenido: Registro insertado con éxito y visible en la tabla y en la base de datos.

Validar nombre de equipo duplicado
1. Intentar registrar un equipo con el nombre "Real Sistemas FC" que ya existe en la BD.
Esperado: Validador unique rechaza el registro.
Obtenido: El sistema denegó el guardado e informó que el nombre ya está registrado