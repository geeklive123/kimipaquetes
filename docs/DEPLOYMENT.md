# Despliegue

## Actualización de seguridad sobre una instalación existente

Después de publicar el commit de seguridad y autorizar el despliegue, crear primero un respaldo restaurable de base de datos, `.env` y archivos persistentes fuera de la raíz pública. Confirmar el repositorio, la rama y la ausencia de cambios locales en el servidor. Desde el directorio de la aplicación, actualizar únicamente si el historial puede avanzar sin divergencias:

```bash
git status --short --branch
git fetch origin main
git log -1 --oneline origin/main
git merge --ff-only origin/main
composer install --no-dev --optimize-autoloader --no-interaction
composer check-platform-reqs --no-dev
composer audit --no-dev
npm ci --include=dev --engine-strict
npm audit
npm run build
test ! -e public/hot
php artisan optimize
php artisan route:list
```

Confirmar que `origin/main` es el commit de seguridad aprobado antes de ejecutar `git merge`. Ejecutar Node 22.23.5 o una versión compatible con todos los requisitos de `package-lock.json`; en la verificación local se usó npm 10.9.9. Si Node no está disponible en el servidor, compilar desde el mismo commit en un entorno confiable y transferir `public/build` con su manifest. Reiniciar trabajadores de cola solo si se usan y están configurados. Comprobar acceso HTTPS, sesión, recepción, QR, cobro, entrega y permisos antes de abrir el servicio.

Esta actualización no necesita regenerar `APP_KEY`, ejecutar seeders ni modificar el esquema. No sustituir el archivo `.env` existente. La reversión de código debe coordinarse con el respaldo y no resuelve por sí sola un cambio de datos.

## Zona horaria

Configurar la siguiente variable en el archivo `.env` de producción:

```dotenv
APP_TIMEZONE=America/La_Paz
```

Después de cada cambio de configuración o despliegue, regenerar la caché de Laravel:

```bash
php artisan config:clear
php artisan config:cache
```

No modificar manualmente timestamps históricos de la base de datos al aplicar esta configuración.

KIMY no utiliza impresión física, tickets ni agente Windows; el QR se comparte digitalmente.

KIMY Paquetes es desarrollado por Capibara Solution. Antes de inicializar, configurar KIMY_OWNER_NAME, KIMY_OWNER_EMAIL y KIMY_OWNER_PASSWORD (al menos 12 caracteres). Configurar KIMY_ADDRESS y KIMY_PHONE con datos confirmados. Las categorías, precios, incrementos y comisiones se configuran expresamente; el seeder no los crea. `KIMY_TRACKING_PREFIX` admite entre uno y tres caracteres alfanuméricos en mayúsculas. El logo predeterminado es `public/images/kimy-logo.png`; `KIMY_QR_LOGO_PATH` admite una ruta relativa al proyecto o absoluta. Si no se puede leer, se usa el nombre comercial.

## Preparación de MySQL/MariaDB

Validación local: las 23 migraciones terminaron en MariaDB 10.4.32 sobre una base nueva `kimy_paquetes_test` con `utf8mb4`. Las tablas críticas inspeccionadas usan InnoDB, claves foráneas, ULID únicos, seguimiento único, hash QR único y un único ítem de comisión por paquete; los importes inspeccionados son decimales. Los escenarios concurrentes y el recorrido HTTP ficticio están resumidos en [la lista de producción](PRODUCTION_CHECKLIST.md). Esto no sustituye pruebas en el servidor de destino.

El servidor local de XAMPP devolvió un error de checksum Aria al intentar crear una cuenta limitada y Laravel `db:show` detectó una tabla ausente de `performance_schema`. Es una incidencia de infraestructura local; no se repararon tablas de sistema compartidas. En SiteGround verificar por separado la creación y los privilegios de un usuario limitado a la base de KIMY.

La propuesta de producción es una base nueva `kimy_paquetes` con `utf8mb4` y una cuenta exclusiva `kimy_app` con privilegios limitados a esa base. La conexión de producción todavía no está verificada; acordar con el administrador el host de autenticación, contraseña y permisos de migración. No registrar contraseñas en este archivo ni reutilizar credenciales de otro proyecto.

Antes de crear o migrar una base persistente, obtener autorización específica y confirmar que el servidor y la base no contienen datos ajenos. No utilizar `migrate:fresh`. Las migraciones existentes incluyen transformaciones de pagos y asignaciones históricas de comisión por nombre de categoría: no ejecutarlas sobre una base poblada sin revisar sus consecuencias. La compatibilidad y los bloqueos deben probarse en un MySQL/MariaDB independiente antes de operar.

La alternativa local para aceptación visual es la base SQLite aislada descrita en [DEMO.md](DEMO.md); su inicialización también requiere autorización previa.

### Creación propuesta, aún no ejecutada

Confirmar servidor, versión, host de acceso y una base nueva vacía. Solo tras autorización, un administrador puede crear la base y las cuentas. Ejemplo orientativo para conexiones locales; adaptar el host y establecer las contraseñas únicas mediante el mecanismo privado del proveedor, evitando historial de consola y archivos compartidos:

```sql
CREATE DATABASE `kimy_paquetes` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kimy_migrate'@'localhost' IDENTIFIED BY '<contraseña única de migración>';
CREATE USER 'kimy_app'@'localhost' IDENTIFIED BY '<contraseña única de aplicación>';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES ON `kimy_paquetes`.* TO 'kimy_migrate'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `kimy_paquetes`.* TO 'kimy_app'@'localhost';
```

Las contraseñas entre signos `<...>` son marcadores, no valores utilizables; sustituirlos mediante el mecanismo seguro del proveedor, teniendo en cuenta que SQL con contraseñas literales puede quedar en historiales o registros. El administrador debe verificar los permisos efectivos y ajustar privilegios a la versión y al proveedor. Usar la cuenta de migración solo durante el despliegue y la cuenta de aplicación en operación. En el `.env` privado configurar `DB_CONNECTION=mysql` (o `mariadb`), `DB_HOST`, `DB_PORT`, `DB_DATABASE=kimy_paquetes`, `DB_USERNAME` y `DB_PASSWORD`; dejar `DB_URL` ausente o vacío para que no prevalezca sobre esos valores. Para conexiones remotas configurar TLS y verificar el certificado según el proveedor. No almacenar ni mostrar secretos en comandos, repositorio o registros.

La revisión estática de las 23 migraciones encontró claves foráneas, índices, `after`, cambios de columnas y actualizaciones de datos; no demuestra que se ejecuten en la versión elegida. Laravel 13 admite MySQL 5.7+ y MariaDB 10.3+ según su [documentación](https://laravel.com/docs/13.x/database), pero se debe escoger una versión mantenida y probar todas las migraciones en una base temporal independiente autorizada. Verificar motor InnoDB, `utf8mb4`, límites de índices, claves foráneas, `change()`, orden de columnas y los backfills históricos de comisiones y pagos; ensayar concurrencia con conexiones separadas. No ejecutar migraciones ni seeders en una base existente sin autorización y copia restaurable.

## Lista previa a producción

- Configurar `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` con dominio HTTPS real y zona `America/La_Paz`. Generar una `APP_KEY` propia en el entorno nuevo, conservarla y respaldarla de forma segura; cambiarla después invalida datos cifrados y sesiones. No copiar la clave de Tik Shop ni la de demostración.
- Servir únicamente `public/`, forzar HTTPS y configurar proxies de confianza solo para las direcciones reales del proveedor. Verificar URLs generadas, certificados y redirecciones; no exponer `.env`, Git, archivos privados ni almacenamiento de aplicación por el servidor web.
- Configurar sesiones de base de datos, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax` y dominio apropiado. Comprobar cookies, CSRF, cierre de sesión y límite de intentos detrás del proxy real.
- Configurar SMTP, remitente y credenciales reales mediante el proveedor; comprobar TLS, entrega y recuperación de contraseña sin revelar secretos. Definir almacenamiento privado, respaldo cifrado y restauración; publicar archivos solo cuando se requiera y sean seguros. Dar escritura mínima al proceso web para `storage/` y `bootstrap/cache/`.
- Instalar dependencias bloqueadas sin paquetes de desarrollo y con autoload optimizado (`composer install --no-dev --optimize-autoloader`); compilar assets con las versiones bloqueadas en el entorno de construcción y publicar `public/build`. Laravel Boost figura en `require-dev`: no instalarlo ni exponer sus rutas en producción. Comprobar rutas efectivas y `/up` en el despliegue; no publicar servidores ni herramientas de desarrollo.
- Tras configurar el entorno, generar cachés de configuración, rutas y vistas con `php artisan optimize` y reiniciar procesos de larga duración cuando corresponda. Tras cambios de entorno, regenerar la caché de configuración; `optimize:clear` también borra entradas de la caché predeterminada y no debe ejecutarse sin evaluar su impacto. Consultar [despliegue de Laravel](https://laravel.com/docs/13.x/deployment).
- `DemoSystemSeeder` y `demo:verify-access` rechazan producción y exigen SQLite local aislada o SQLite en memoria para pruebas. No incluir `KIMY_DEMO_PASSWORD` en producción ni ejecutar estas herramientas allí. El seeder inicial normal requiere autorización y credenciales independientes; no ejecutarlo automáticamente. Verificar también permisos y acceso de CLI del servidor.

Antes de abrir el servicio: confirmar migraciones y pruebas en MySQL/MariaDB separado, respaldo y restauración, tareas de cola si se usan, monitoreo, configuración de correo, aceptación integral de QR/pagos/permisos y autorización del despliegue. El propietario confirmó conservar las reglas comerciales existentes; sus riesgos permanecen documentados en [reglas de negocio](BUSINESS_RULES.md).

## Secuencia de publicación autorizada

El repositorio de GitHub será público. Crear un repositorio vacío `kimy-paquetes`, confirmar los derechos de publicación del código reutilizado y los recursos, y obtener la URL definitiva y la autorización expresa de publicación. El historial local se prepara por separado; después de esa autorización:

```bash
git remote add origin <URL-PUBLICA-GITHUB>
git push -u origin main
```

En SiteGround, después de verificar acceso SSH, PHP 8.4, Composer y la raíz web, clonar fuera de la raíz pública y configurar el dominio para servir exclusivamente `public`:

```bash
git clone <URL-PUBLICA-GITHUB> kimy-paquetes
cd kimy-paquetes
composer install --no-dev --optimize-autoloader --no-interaction
composer check-platform-reqs --no-dev
cp .env.example .env
```

Editar `.env` privadamente con dominio HTTPS, datos MySQL, SMTP y propietario. Para una instalación **nueva** sin datos cifrados ejecutar una sola vez, tras comprobar la conexión y la base autorizada:

```bash
php artisan key:generate --no-interaction
php artisan migrate --force --no-interaction
php artisan db:seed --class=InitialSystemSeeder --force --no-interaction
```

Retirar luego las credenciales iniciales del entorno, generar cachés, y limitar la escritura de `storage` y `bootstrap/cache` al usuario y grupo del servidor. Por ejemplo, si el grupo efectivo del servidor web ya es el grupo propietario de esos directorios:

```bash
chmod -R u=rwX,g=rwX,o= storage bootstrap/cache
php artisan optimize
php artisan route:list
```

El grupo y los permisos efectivos dependen de SiteGround: comprobarlos antes de aplicar. No usar 777. Compilar desde el mismo commit mediante `npm ci && npm run build` en un entorno con Node, o transferir `public/build` completo con su manifest. Comprobar `test ! -e public/hot`, el certificado y respuesta con `curl -I https://<DOMINIO-AUTORIZADO>/login`, además de redirección HTTP a HTTPS. Verificar que el listado de rutas en producción no incluya rutas de desarrollo y que Laravel Boost no esté instalado. No configurar contraseñas demo ni ejecutar sus seeders; verificar en el entorno aislado que las protecciones de demostración rechazan producción. Probar recuperación SMTP solo mediante un envío autorizado.
