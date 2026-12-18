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

---

# Tema 3: Agencia de Viajes - Viajes Horizonte

En esta actividad se ha desarrollado una página web para una agencia de viajes ficticia llamada Viajes Horizonte, utilizando Laravel 12, Blade, HTML y CSS.

## Contenidos trabajados

- Creación de una plantilla común con Blade.
- Creación de parciales para la barra de navegación y el pie de página.
- Creación de componentes Blade anónimos y reutilizables.
- Diseño de tarjetas para mostrar destinos turísticos.
- Creación de las páginas Inicio, Servicios y Contacto.
- Configuración de rutas.
- Aplicación de estilos CSS.
- Diseño responsive para adaptar la web a móviles y tabletas.

## Destinos turísticos

- París.
- Roma.
- Londres.

## Estructura de las vistas

```text
resources/views/
├── layouts/
│   └── app.blade.php
├── partials/
│   ├── navbar.blade.php
│   └── footer.blade.php
├── components/
│   └── card.blade.php
├── home.blade.php
├── services.blade.php
└── contact.blade.php
```

## Rutas configuradas

- `/` — Página de inicio.
- `/services` — Página de servicios.
- `/contact` — Página de contacto.

## Estilos

Se ha creado una hoja de estilos CSS propia para mejorar el diseño visual de la web y adaptarla a diferentes tamaños de pantalla.