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

Cuando la aplicación esté lista, aquí vamos a agregar los pasos de MySQL, las cuentas de prueba por rol y cómo ejecutar la tarea programada y la cola de trabajos.

## Reparto

Las tareas de cada integrante están en [REPARTO.md](REPARTO.md).
