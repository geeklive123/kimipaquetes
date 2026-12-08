# Preparación de actualización FASE 06 en SiteGround

Esta secuencia es una propuesta para ejecutar únicamente después de publicar el commit y autorizar el despliegue. No se ha ejecutado en SiteGround. Confirmar rutas, versión de PHP/Composer/Node, espacio libre, permisos, la base y un respaldo restaurable. `public_html` puede tener una estructura distinta: antes de sincronizar, comprobar que su `index.php` y `.htaccess` existentes apuntan al proyecto correcto y que la aplicación funciona con esa estructura. Si se sirve directamente `APP_DIR/public`, no se necesita sincronización. Nunca copiar el proyecto completo a la raíz pública.

Crear previamente un archivo privado de opciones MySQL, fuera de `public_html`, con permisos `600`; las credenciales no deben quedar en el historial ni en este documento. En una sesión SSH, sustituir los valores de ejemplo por los reales. El archivo de opciones debe identificar el host y usuario con permiso de respaldo para la base indicada. El usuario CLI de Laravel debe tener permisos de migración durante el despliegue.

```bash
set -euo pipefail
APP_DIR="$HOME/RUTA_PRIVADA_APLICACION"
WEB_DIR="$HOME/RUTA_PUBLIC_HTML"
DB_NAME='NOMBRE_BASE_KIMY'
MYSQL_OPTIONS="$HOME/.kimy-mysql-backup.cnf"
COMMIT='HASH_DEL_COMMIT_FASE_06_PUBLICADO'
BACKUP="$HOME/kimy-backups/fase06-$(date +%Y%m%d-%H%M%S)"

test -d "$APP_DIR/.git"
test -f "$APP_DIR/.env"
test -d "$WEB_DIR"
test -f "$WEB_DIR/index.php"
test -r "$MYSQL_OPTIONS"
cd "$APP_DIR"
git status --short --branch
php -v
composer --version
node --version
npm --version
```

Detener o coordinar los trabajadores y cualquier proceso externo que escriba en la aplicación. Si hay cambios locales no revisados, divergencia Git, dudas sobre las rutas o copia de seguridad anterior sin probar, detenerse. Los dos comandos de copia siguientes incluyen datos privados; el directorio de respaldo debe permanecer fuera de la web y con acceso restringido. El mantenimiento se activa antes del respaldo para evitar escrituras web durante la copia:

```bash
php artisan down
umask 077
mkdir -p "$BACKUP"
tar --exclude='./.git' --exclude='./node_modules' -C "$APP_DIR" -czf "$BACKUP/aplicacion.tar.gz" .
tar -C "$WEB_DIR" -czf "$BACKUP/public_html.tar.gz" .
mysqldump --defaults-extra-file="$MYSQL_OPTIONS" --single-transaction --routines --triggers --databases "$DB_NAME" | gzip > "$BACKUP/base.sql.gz"
gzip -t "$BACKUP/base.sql.gz"
tar -tzf "$BACKUP/aplicacion.tar.gz" >/dev/null
tar -tzf "$BACKUP/public_html.tar.gz" >/dev/null
```

La validación del archivo no sustituye un ensayo de restauración. Tras verificar respaldos y que el commit ya fue publicado y aprobado, actualizar sin reescribir historia; confirmar que el hash obtenido es el autorizado y que el avance es compatible antes de continuar:

```bash
git fetch origin
git cat-file -e "$COMMIT^{commit}"
git merge-base --is-ancestor HEAD "$COMMIT"
git merge --ff-only "$COMMIT"
test "$(git rev-parse HEAD)" = "$COMMIT"
composer install --no-dev --optimize-autoloader --no-interaction
composer check-platform-reqs --no-dev
npm ci --include=dev --engine-strict
npm run build
test ! -e public/hot
php artisan migrate:status
php artisan migrate --force --no-interaction
php artisan kimy:install-bag-categories
```

Si el nombre configurado de empresa no identifica una sola empresa, el último comando falla sin instalar categorías; usar `php artisan kimy:install-bag-categories --company=ULID_DE_LA_EMPRESA` con el ULID confirmado. Si hay conflicto de nombres o prefijos, resolverlo antes de reintentar. El comando no modifica categorías ya instaladas ni crea propietarios. La migración agrega `visual_key`; su rollback elimina esa información.

Cuando `public_html` sea un directorio separado, verificar manualmente que su `index.php` ya carga `vendor/autoload.php` y `bootstrap/app.php` desde `APP_DIR` y que el mantenimiento funciona. Conservar el `index.php`, `.htaccess` y cualquier enlace `storage` propios del hosting. Primero revisar el resultado simulado; después sincronizar solo archivos públicos sin borrar contenido existente:

```bash
rsync -avn --exclude='/index.php' --exclude='/.htaccess' --exclude='/storage' "$APP_DIR/public/" "$WEB_DIR/"
# Revisar la salida y confirmar que WEB_DIR es el destino previsto antes de continuar.
rsync -av --exclude='/index.php' --exclude='/.htaccess' --exclude='/storage' "$APP_DIR/public/" "$WEB_DIR/"
php artisan optimize
php artisan route:list
php artisan up
```

Si alguna operación falla, mantener el sitio en mantenimiento y diagnosticar; no ejecutar `up` hasta completar y verificar. Luego comprobar HTTPS, inicio de sesión, búsqueda, categorías, QR, pago, entrega y permisos, y coordinar el reinicio de trabajadores si existen. Si Node no está disponible, compilar los assets del mismo commit en un entorno confiable y transferir `public/build` completo con su manifest antes de la sincronización. Conservar `.env`, `APP_KEY`, almacenamiento y base. No ejecutar `key:generate`, `migrate:fresh`, seeders de demostración ni `rsync --delete`.
