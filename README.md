# SIGEL v2 MVC - Proyecto 2

**Integrantes:** Donald Miranda - Alejandro Sandí

**Curso:** Programación en Ambiente Web I

## Objetivo:

SIGEL es un sistema para gestionar préstamos de equipos de laboratorio. En este proyecto vamos a pasar lo que hicimos en el Proyecto 1 a Laravel usando MVC. Vamos a mantener la gestión de usuarios, equipos y préstamos, y agregar el calendario de disponibilidad, la gestión de proveedores, los nuevos reportes, los eventos, la tarea programada y los módulos propios como lo dice el doc.

## Tecnologias

- **PHP y Laravel:** para hacer la aplicación.
- **Blade:** para mostrar las páginas y los formularios.
- **MySQL:** para guardar los datos del proyecto.
- **Git y GitHub:** para trabajar entre los dos y guardar el historial de cambios.

## Arquitectura MVC

- **Modelo:** representa los datos, como usuarios, equipos y préstamos.
- **Vista:** muestra las páginas y formularios. No hace consultas a la base de datos.
- **Controlador:** recibe la petición y devuelve una página o redirige a otra.
- **Servicio:** aplica las reglas del sistema. Por ejemplo, verifica que quien registró un préstamo no sea quien lo apruebe.

Las páginas se generan en el servidor. La idea es que las acciones principales funcionen con enlaces y formularios normales.

## Cómo abrir la base del proyecto

Por ahora está subida la instalación base de Laravel 13. Para abrirla después de clonar el repositorio, se necesita PHP 8.3 o superior y Composer.

Dentro de la carpeta del proyecto, ejecutar:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Abrir `http://127.0.0.1:8000` en el navegador. Estos pasos usan SQLite solo para probar la instalación base.

## Base de datos

Para desarrollar el sistema vamos a usar MySQL. Cada uno podrá probar en local y vamos a usar una base en línea con datos de prueba cuando tengamos que probar juntos. El archivo `.env` se queda en la computadora de cada uno; al repositorio subimos `.env.example`, sin credenciales reales.

## Tarea programada y cola

Todos los días a las 8:00 a. m. de Costa Rica se manda a la cola un trabajo
que cuenta los préstamos entregados que ya pasaron su fecha de devolución.
El resultado se escribe en `storage/logs/laravel.log`.

Primero hay que tener la base de datos configurada y las migraciones aplicadas.
Para correrlo en local, abrir dos terminales en la carpeta del proyecto.

En la primera, arrancar la tarea programada:

```bash
php artisan schedule:work
```

En la segunda, arrancar el trabajador de la cola:

```bash
php artisan queue:work database
```

Para revisar que la tarea esté registrada:

```bash
php artisan schedule:list
```

Si la lista muestra `14:00` en UTC, corresponde a las `08:00` de Costa Rica.

## Reparto

Las tareas de cada integrante están en [REPARTO.md](REPARTO.md).

## Acuerdo entre acceso, inventario y préstamos (SINCRONIZACION - LOGIN)

### Inicio de sesión y usuarios

- Usamos la tabla `users` y el modelo `User` que ya trae Laravel.
- Alejandro crea una pantalla de inicio de sesión con una ruta GET llamada `login`.
  Las páginas de préstamos usan `auth`, así que Laravel puede mandar ahí a quien
  todavía no inició sesión.
- Alejandro se encarga de la sesión, «Recordarme» y los permisos. Antes de conectar
  los módulos, acordamos cómo consultar el rol y si una cuenta está activa.
- El préstamo guarda por separado a quien recibe los equipos (`usuario_id`),
  a quien lo registra (`operador_id`) y a quien lo aprueba (`aprobado_por`).
  La persona que registra o aprueba se toma de la sesión, no del formulario.

### Equipos y categorías

- Alejandro crea la tabla `equipos` con una llave principal `id` usando `$table->id()`.
- Para préstamos y calendario usamos `codigo`, `nombre`, `estado`, `categoria_id`
  y `eliminado_en`. Conservamos los estados `disponible`, `mantenimiento` y `baja`.
- La tabla `categorias` conserva `dias_max_prestamo` y `eliminado_en` para que
  préstamos pueda revisar el plazo permitido y si la categoría sigue activa.
- Donald crea `prestamo_detalle` para relacionar cada solicitud con uno o varios
  equipos. La migración de `equipos` tiene que ejecutarse primero.
