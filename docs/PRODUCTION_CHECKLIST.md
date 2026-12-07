# Lista de producción de KIMY

Estado: **pendiente de aceptación operativa y comprobación del hosting SiteGround**. El propietario confirmó las reglas comerciales existentes; MariaDB y los escenarios concretos de concurrencia se verificaron localmente. Las pruebas SQLite no demuestran bloqueos MySQL.

## Comprobado localmente

- En MariaDB 10.4.32 se aplicaron las 23 migraciones a `kimy_paquetes_test`, nueva, con `utf8mb4`; no se encontraron tablas de impresión. Las migraciones históricas transforman pagos y comisiones y deben revisarse antes de cualquier base poblada.
- Cuatro procesos simultáneos recibieron paquetes con códigos distintos. Dos procesos de pago produjeron un evento; dos de entrega produjeron una entrega y rechazaron el token usado; dos de liquidación produjeron un ítem. Se rechazó una entrega desde otra empresa. Son escenarios puntuales con datos ficticios, no una prueba de carga ni garantía de ausencia de carreras.
- Un recorrido HTTP ficticio en MariaDB pasó con 31 aserciones: verificó vendedor, categoría, paquete, QR, PNG, consulta sin entrega, pago, entrega confirmada mediante QR y entrega manual, evento de entrega, comisión, reportes y permisos básicos de admin y operador. Falta la aceptación visual y en dispositivos.
- Se instaló Composer desde `composer.lock` en una copia auxiliar independiente y se verificaron los requisitos de plataforma; allí pasaron 348 pruebas PHP con 1.394 aserciones en SQLite en memoria. `npm ci`, las 11 pruebas JavaScript y `npm run build` también pasaron en esa copia; la copia de entrega no contiene dependencias instaladas.
- El servidor local devolvió un error de checksum Aria al crear la cuenta de pruebas; la base de prueba se usó mediante la cuenta local existente. Laravel `db:show` también informó que falta `performance_schema.session_status`. Un administrador debe diagnosticar el servidor sin afectar otras bases; no se intentó reparar sus tablas.

Las comprobaciones repetibles están en `tests/Integration/MariaDbConcurrency.php` y `tests/Integration/MariaDbFlowTest.php`, fuera de la suite SQLite predeterminada. Exigen `APP_ENV=testing`, `DB_CONNECTION=mysql`, `DB_DATABASE=kimy_paquetes_test`, `DB_URL` vacío, credenciales locales y una clave de prueba independiente en el entorno. Crean registros ficticios persistentes: ejecutarlas únicamente sobre esa base de pruebas autorizada, nunca sobre una base operativa. Sin caché de configuración y desde la raíz del proyecto:

```bash
php tests/Integration/MariaDbConcurrency.php
php vendor/bin/phpunit --configuration phpunit.xml tests/Integration/MariaDbFlowTest.php
```
- Hay protecciones de demostración por entorno y conexión; no instalar dependencias de desarrollo ni incluir cuentas de demostración en producción. El seeder inicial no configura tarifas.
- La prueba aislada de apertura de edición de paquete tomó 7,11 s incluyendo el arranque y preparación; no reprodujo 30 segundos. Medir con datos y MySQL representativos.
- El logo QR predeterminado es `public/images/kimy-logo.png`; el fallback es el nombre comercial. Confirmar lectura física del PNG con dispositivos reales antes de aceptar.

## Pendiente antes de abrir el servicio

- En la versión real del servidor de destino, repetir migraciones y pruebas de concurrencia en una base aislada, validar respaldos y restauración; no usar `migrate:fresh` sobre bases persistentes.
- Configurar categorías, precios, intervalos y comisiones con los valores reales proporcionados por KIMY. Las reglas existentes de pagos, recargos, comisiones y QR están confirmadas; conservar los riesgos documentados en [reglas de negocio](BUSINESS_RULES.md).
- Validar en navegador y dispositivos el flujo completo, roles, edición, QR y recuperación de contraseña; ensayar respaldos y restauración. La instalación real de SiteGround y el SMTP requieren sus propios datos y verificación.
- Confirmar con SiteGround PHP 8.4 web y CLI, Composer, GD, PDO MySQL, OpenSSL, mbstring, fileinfo, SSH, versión y motor de base, límites, HTTPS, tareas programadas y procesos de cola. Verificar allí la creación de un usuario MySQL limitado a la base de KIMY. Revisar `php -v`, `php -m`, `composer --version` y `composer check-platform-reqs --no-dev`. El proyecto configura cola `database`; acordar cómo mantener un worker si se usan trabajos en cola. Revisar tareas reales antes de configurar cron.
- Establecer raíz web en el directorio `public` de Laravel. Si el plan no permite cambiarla, solicitar al proveedor una configuración que sirva exclusivamente el contenido de `public` y mantenga el resto fuera del árbol público; no copiar todo el proyecto bajo `public_html` ni confiar solo en reglas de bloqueo.
- Definir dominio HTTPS, conexión MySQL, remitente y SMTP, identidad del propietario, contraseña fuerte independiente, contacto comercial y respaldo privado. No registrar secretos en Git, informes o comandos visibles.

## Instalación autorizada

En un directorio privado de aplicación, con `public` como raíz web y base nueva confirmada, configurar `.env` desde `.env.example`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, `APP_LOCALE=es`, `APP_FALLBACK_LOCALE=es`, `APP_TIMEZONE=America/La_Paz`, `DB_CONNECTION=mysql`, credenciales propias y `SESSION_SECURE_COOKIE=true`. Mantener `DB_URL` vacío. Crear una APP_KEY exclusivamente en la primera instalación, antes de generar datos cifrados; nunca reemplazar una clave existente.

```bash
composer install --no-dev --optimize-autoloader --no-interaction
composer check-platform-reqs --no-dev
php artisan key:generate --no-interaction
php artisan migrate --force --no-interaction
php artisan db:seed --class=InitialSystemSeeder --force --no-interaction
php artisan optimize
php artisan route:list
```

Los comandos de clave y seeder son solo para inicialización autorizada, no se repiten en cada despliegue. El seeder requiere variables `KIMY_OWNER_NAME`, `KIMY_OWNER_EMAIL`, `KIMY_OWNER_PASSWORD`; retirarlas del entorno y regenerar la configuración cacheada después de inicializar. Verificar antes que el correo no pertenece a otro usuario existente; `firstOrCreate` no corrige una cuenta preexistente. Configurar las tarifas reales mediante la aplicación. Respaldar `.env` y APP_KEY fuera del directorio público.

Compilar en un entorno confiable con las versiones bloqueadas:

```bash
npm ci
npm run build
```

Si el servidor no tiene Node, transferir `public/build` completo con su manifest desde la compilación de la misma revisión. No publicar `public/hot`. Permitir escritura al usuario web solamente en `storage` y `bootstrap/cache`, con propietario/grupo apropiados; evitar `777`. Probar rutas, vistas y configuración cacheadas con el entorno definitivo. Revisar que el servidor no sirva `.env`, `.git`, `vendor`, configuración, logs ni storage privado.

## Respaldo y recuperación

Crear respaldos cifrados de MySQL con herramientas y credenciales privadas del proveedor, incluyendo un volcado coherente de InnoDB; conservar aparte APP_KEY, configuración y archivos persistentes necesarios, fuera de la raíz pública y con acceso restringido. Ensayar una restauración en otra base aislada y verificar integridad y descifrado. Antes de desplegar, respaldar y registrar versión del código; ante fallo, detener escrituras, restaurar la versión y, si cambió el esquema o datos, restaurar la copia compatible. No asumir que revertir código revierte migraciones o datos. Nunca reemplazar APP_KEY de una instalación con QR cifrados.

## Repositorio independiente

El repositorio de GitHub será público. La copia limpia excluye el historial heredado, `.env` privado, claves, bases, backups, logs, cachés, toolchain, `vendor`, `node_modules` y recursos heredados; conserva código, locks, pruebas y activos oficiales. Antes del push, confirmar autorización para publicar el código reutilizado y los recursos, y recibir la URL definitiva y la autorización expresa de publicación. Desde el historial independiente ya preparado:

```bash
git remote add origin <URL-PUBLICA-DE-KIMY-PAQUETES>
git push -u origin main
```

Crear primero el repositorio público vacío `kimy-paquetes` en GitHub. Revisar el contenido y la URL antes del push; nunca conectar el historial heredado.
