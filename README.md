# Actividades Laravel

## Descripción

Proyecto realizado como parte de las actividades del curso. Consiste en la instalación y configuración de un entorno de desarrollo con Docker y Laravel 12.

Se han creado varias páginas web utilizando el sistema de rutas y las vistas Blade de Laravel.

## Tecnologías utilizadas

- Laravel 12
- PHP
- Docker
- MySQL
- Nginx
- Visual Studio Code

## Estructura del proyecto

El proyecto está organizado en dos partes principales:

- `src/`: contiene la aplicación Laravel.
- `docker/`: contiene los archivos de configuración relacionados con Docker.

También se encuentran en la carpeta principal los archivos `Dockerfile` y `docker-compose.yml`.

## Páginas creadas

Se han desarrollado las siguientes páginas:

- **Inicio:** `/`
- **Sobre nosotros:** `/about`
- **Contacto:** `/contact`

## Rutas de Laravel

Las rutas se han definido en el archivo `src/routes/web.php` utilizando `Route::view()` para mostrar las diferentes vistas Blade.

## Comprobación

Se ha comprobado el funcionamiento de las tres páginas desde el navegador:

- http://localhost:8080
- http://localhost:8080/about
- http://localhost:8080/contact

## Estado del proyecto

Primera versión de la actividad completada. El proyecto continuará ampliándose con nuevas funcionalidades.

## Autoría

Proyecto académico realizado como parte de las actividades de Laravel.