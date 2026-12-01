# Crystal Studio

**Web de un estudio de belleza con catálogo, galería y reservas online.**

Proyecto de Frank Melgar · FMdevs, desarrollado con PHP, PDO y MySQL. Incluye una web pública y un panel privado para consultar y gestionar citas.

![Identidad visual de Crystal Studio](assets/images/brand/crystal-studio-banner.jpeg)

## Funcionalidades

- Catálogo de servicios, precios y duración.
- Galería de trabajos con imágenes y vídeos.
- Consulta de horarios disponibles y formulario de reserva.
- Validación de datos y comprobación del horario al guardar la cita.
- Panel administrativo con acceso por contraseña y protección CSRF.
- Enlace a WhatsApp como parte del recorrido de reserva; no utiliza una API de envío automático.

## Capturas reales

![Web pública de Crystal Studio](docs/screenshots/inicio.jpg)
![Formulario de reservas](docs/screenshots/reservar.jpg)
![Panel de administración con reservas ficticias](docs/screenshots/administracion.jpg)

Las capturas del panel utilizan nombres y teléfonos ficticios, creados en una instalación de demostración separada.

## Stack

PHP · PDO · MySQL/MariaDB · JavaScript · HTML · CSS

## Instalación local

Requisitos: PHP 8.0 o posterior con `pdo_mysql` y `mbstring`, MySQL/MariaDB y Apache con soporte de `.htaccess`. La sintaxis requiere PHP 8; las comprobaciones de publicación se realizaron con PHP 8.2.

1. Clona el repositorio dentro de `htdocs`:

   ```sh
   git clone https://github.com/frankmelgar/crystal-studio.git
   ```

2. Crea una base de datos vacía e importa `database/schema.sql`. Incluye los servicios de ejemplo y la estructura de reservas, sin citas ni cuentas reales.
3. Copia `config/database.local.example.php` como `config/database.local.php` y configura tu conexión. También puedes utilizar `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASSWORD` como variables de entorno.
4. Copia `config/admin.local.example.php` como `config/admin.local.php`. Genera un hash con `php scripts/generar-hash.php "una-contraseña-propia"` en una consola privada y guárdalo en `password_hash`; configura también `username`. El acceso administrativo no funciona hasta configurar un hash válido.
5. Revisa el número de negocio en `config/app.php` y los horarios en `config/schedule.php` antes de reutilizar la aplicación.
6. Inicia Apache y MySQL y abre `http://localhost/crystal-studio/`. El panel está en `admin/login.php`.

Los archivos `*.local.php` se excluyen de Git. Esta copia de publicación no contiene la contraseña ni el hash del acceso de la instalación original.

## Estructura

| Ruta | Contenido |
| --- | --- |
| `index.php`, `servicios.php`, `galeria.php` | Web pública |
| `reservar.php`, `disponibilidad.php`, `guardar_reserva.php` | Recorrido de reservas |
| `admin/` | Acceso y gestión de citas |
| `config/` | Conexión, acceso administrativo, horario y configuración |
| `database/` | Esquema inicial y migración heredada |
| `assets/` | Estilos, JavaScript y recursos visuales |

`database/migration_drop_usuarios_admin.sql` es una migración heredada que elimina una tabla. No forma parte de la instalación inicial; el panel actual utiliza la configuración privada descrita arriba.

## Alcance

La disponibilidad utiliza franjas horarias configuradas. No incluye cobros online ni una integración con la API de WhatsApp Business. La publicación del código no despliega una nueva web ni copia reservas de la instalación original.

## Autor

[Frank Melgar · FMdevs](https://fmdevs.es/) · [GitHub](https://github.com/frankmelgar)
