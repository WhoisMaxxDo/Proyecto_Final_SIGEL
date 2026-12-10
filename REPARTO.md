# Reparto de trabajo — SIGEL v2

## Donald Miranda — Préstamos y calendario

- Migrar el registro de préstamos, los cambios de estado y la devolución de equipos.
- Mantener la regla individual del Proyecto 1: quien registra un préstamo no puede aprobarlo, esto basandonos en el proyecto de Donald Miranda y su regla asignada.
- Hacer el calendario semanal de disponibilidad. Desde un día libre se debe poder abrir el formulario con el equipo y la fecha ya seleccionados.
- Registrar los cambios de los préstamos en la auditoría mediante eventos.
- Encargarse de la tarea programada y de la cola de trabajos.
- Desarrollar su módulo propio una vez que se confirme el alcance.

## Alejandro Sandí — Administración y reportes

- Migrar el inicio de sesión, «Recordarme», los permisos y la gestión de usuarios.
- Migrar la gestión de categorías, equipos e imágenes privadas.
- Hacer la gestión de proveedores.
- Mantener el reporte anterior y agregar los reportes de equipos con más solicitudes y equipos reservados por usuario. Los nuevos reportes deben poder filtrarse, paginarse, imprimirse y descargarse como CSV.
- Integrar su regla individual del Proyecto 1 y desarrollar su módulo propio una vez que se confirme el alcance.

## Cómo vamos a trabajar en Git

Cada tarea se trabaja en su propia rama. Por ejemplo, Donald puede usar `feature/prestamos` y Alejandro, `feature/usuarios`. Cada uno hace sus propios commits conforme completa avances reales y trabaja en al menos dos capas de la aplicación. Antes de unir una rama a `main`, los dos revisamos el cambio en GitHub.
