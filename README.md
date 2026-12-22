# 3 plantillas web Bootstrap 5 profesionales y gratis

Tres sitios completos hechos con **Bootstrap 5.3**: una **empresa de servicios**, un **restaurante** y
un **portafolio profesional**. Cada uno tiene dos páginas, diseño adaptable y SEO básico. Úsalos como
**HTML estático** (carpeta `html/`) o dentro del proyecto **Laravel 13** incluido.

![3 plantillas web Bootstrap 5 gratis](docs/img/portada-plantillas-web-bootstrap-5.png)

## Características

- **Tres diseños distintos**, no uno con colores cambiados: cada plantilla tiene su tipografía, su paleta y su estructura.
- **HTML listo para subir** a cualquier hosting, sin compilar nada.
- **Sin jQuery** y sin imágenes de terceros: las ilustraciones son SVG propios que puedes modificar.
- **SEO básico**: título y descripción por página, canonical, Open Graph, datos estructurados JSON-LD, sitemap y robots.
- **Enlaces externos seguros**: todos llevan `rel="noopener noreferrer"`, y un componente añade `sponsored`, `ugc` o `nofollow` cuando corresponde.
- **Accesible**: enlace para saltar al contenido, etiquetas en los formularios y menú manejable con teclado.
- **Formulario de contacto** que funciona en Laravel, con validación, límite de envíos y campo trampa contra bots.
- **Exportador a HTML** con tu dominio: `php artisan plantillas:exportar`.
- 23 pruebas con PHPUnit.

## Las plantillas

### 1. Empresa de servicios

Para asesorías, consultoras y negocios B2B. Incluye portada, servicios, proceso, planes con precios, preguntas frecuentes y contacto.

| Escritorio | Página de servicios | Móvil |
|---|---|---|
| <img src="docs/img/plantilla-empresa-escritorio.png" alt="Plantilla web Bootstrap 5 para empresa, vista de escritorio" width="380"> | <img src="docs/img/plantilla-empresa-servicios.png" alt="Página de servicios y precios de la plantilla de empresa" width="380"> | <img src="docs/img/plantilla-empresa-movil.png" alt="Plantilla de empresa en el móvil" width="150"> |

### 2. Restaurante

Para restaurantes, cafeterías y bares. Incluye platos destacados, carta con precios y alérgenos, horario y reservas.

| Escritorio | Página de la carta | Móvil |
|---|---|---|
| <img src="docs/img/plantilla-restaurante-escritorio.png" alt="Plantilla web Bootstrap 5 para restaurante, vista de escritorio" width="380"> | <img src="docs/img/plantilla-restaurante-carta.png" alt="Carta con precios de la plantilla de restaurante" width="380"> | <img src="docs/img/plantilla-restaurante-movil.png" alt="Plantilla de restaurante en el móvil" width="150"> |

### 3. Portafolio profesional

Para diseñadores, programadores y freelancers. Incluye trabajos, caso de estudio, contacto y tema claro u oscuro.

| Escritorio | Caso de estudio | Móvil |
|---|---|---|
| <img src="docs/img/plantilla-portafolio-escritorio.png" alt="Plantilla web Bootstrap 5 de portafolio, vista de escritorio" width="380"> | <img src="docs/img/plantilla-portafolio-proyecto.png" alt="Caso de estudio de la plantilla de portafolio" width="380"> | <img src="docs/img/plantilla-portafolio-movil.png" alt="Plantilla de portafolio en el móvil" width="150"> |

## Requisitos

- **HTML estático:** un navegador. Bootstrap y sus iconos se cargan desde un CDN.
- **Laravel:** PHP 8.3 o superior con `pdo_sqlite` y `mbstring`, y Composer.

## Instalación

**Opción A: solo HTML.** Descomprime el ZIP, entra en `html/empresa`, `html/restaurante` o `html/portafolio` y abre `index.html`. Para publicarla, sube el contenido de esa carpeta a tu hosting.

**Opción B: con Laravel.**

1. Clona el repositorio:
   ```bash
   git clone https://github.com/Baulcode/plantillas-web-bootstrap-5.git
   ```
2. Entra en la carpeta:
   ```bash
   cd plantillas-web-bootstrap-5
   ```
3. Instala las dependencias:
   ```bash
   composer install
   ```
4. Crea el archivo de entorno:
   ```bash
   cp .env.example .env
   ```
5. Genera la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```
6. Crea la base de datos SQLite (si no existe):
   ```bash
   touch database/database.sqlite
   ```
7. Ejecuta las migraciones y carga los mensajes de ejemplo:
   ```bash
   php artisan migrate --seed
   ```
8. Arranca el servidor:
   ```bash
   php artisan serve
   ```
9. Abre http://127.0.0.1:8000 en el navegador. No hace falta usuario.

## Uso

### Cambiar los datos

Marca, teléfono, correo, redes, títulos y descripciones están en `config/plantillas.php`. Los textos de cada página, en `resources/views/plantillas/{plantilla}`. Los colores, al inicio de `public/plantillas/{plantilla}/estilos.css`.

Los nombres, precios, teléfonos y casos son **de ejemplo**: sustitúyelos por los tuyos antes de publicar.

### Exportar a HTML con tu dominio

```bash
php artisan plantillas:exportar restaurante --url=https://tudominio.com
```

Con `--url` se añaden el canonical, las etiquetas Open Graph, `sitemap.xml` y `robots.txt`. Sin ella, esas URL se omiten.

### Enlaces externos

```blade
<x-enlace-externo href="https://example.com">Fuente</x-enlace-externo>
<x-enlace-externo href="https://example.com" tipo="patrocinado">Anunciante</x-enlace-externo>
```

| `tipo` | `rel` resultante |
|---|---|
| (sin tipo) | `noopener noreferrer` |
| `patrocinado` | `noopener noreferrer sponsored` |
| `usuario` | `noopener noreferrer ugc` |
| `sin-aval` | `noopener noreferrer nofollow` |

### Formulario

En Laravel, los mensajes se guardan en la base de datos. Míralos con:

```bash
php artisan mensajes:listar
```

En el HTML estático, pon la dirección de tu servicio en `action` y quita `data-sin-conectar` del formulario.

### Pruebas

```bash
php artisan test
```

## Artículos relacionados

| Artículo | Enlace |
|---|---|
| Login Form usando Bootstrap5: Descarga gratis | <a href="https://www.baulphp.com/blog/login-form-usando-bootstrap5-descarga-gratis/" rel="noopener">Leer artículo</a> |
| Menú responsive HTML y CSS Flex | <a href="https://www.baulphp.com/blog/menu-responsive-html-y-css-flex/" rel="noopener">Leer artículo</a> |
| Dividir en dos columnas Bootstrap: Solución | <a href="https://www.baulphp.com/blog/dividir-en-dos-columnas-bootstrap-solucion/" rel="noopener">Leer artículo</a> |
| Cómo hacer SEO en Laravel 11 paso a paso | <a href="https://www.baulphp.com/blog/seo-en-laravel-11-paso-a-paso/" rel="noopener">Leer artículo</a> |

## Licencia

Código abierto bajo la licencia <a href="https://opensource.org/licenses/MIT" rel="noopener noreferrer license">MIT</a>: puedes usar las plantillas en proyectos personales y comerciales.
