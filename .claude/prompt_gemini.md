El archivo .claude/project.md contiene el detalle del proyecto.
El archivo .claude/tasks.md contiene una lista de tareas pendientes.
El archivo .claude/log.md contiene un registro de las tareas completadas.

Tu objetivo en esta sesión es trabajar exclusivamente sobre el primer grupo de prioridad en .claude/tasks.md (encabezado "##") que contenga tareas pendientes.

despliega el nombre del grupo de prioridad en consola.

Para este grupo activo, realiza el siguiente proceso cíclico:
1. Identifica la primera tarea con status Pendiente del grupo.
2. Implementa los cambios necesarios para cumplir sus criterios de terminación.
3. Genera y ejecuta los tests correspondientes para verificar que funcione.
4. Si los tests pasan, marca la tarea como completada "Terminada" en .claude/tasks.md.
5. Escribe un resumen detallado del trabajo realizado para esta tarea en .claude/log.md, en formato log, lo más reciente primero
6. En .claude/log genera una tabla con un breveísimo resumen de todas las tareas completadas en este grupo, y cada tarea incluye el costo estimado en dinero y en tokens si fuera posible, ambos datos en una misma columna..
7. Si quedan más tareas pendientes EN ESTE MISMO GRUPO, regresa al paso 1 y continúa inmediatamente con la siguiente. Si no hay más tareas pendientes en este grupo, finaliza la sesión de gemini.

Reglas estrictas:
- No saltes a tareas de otros grupos de prioridad.
- Haz todas las tareas que puedas de este grupo en esta única sesión.
- No pidas autorización para hacer cambios en el código, ni para correr tests ni comandos.
- Cuando ya no hay tareas pendientes en el grupo actual, finaliza la sesión de gemini.
- Cuando ya no queden tareas pendientes en ningún grupo, despliega '<promise>COMPLETE</promise>' para finalizar la sesión.

