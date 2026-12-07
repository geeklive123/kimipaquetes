# KIMY Paquetes — instrucciones para agentes

KIMY Paquetes es una aplicación independiente de Paquetería KIMY, desarrollada por Capibara Solution. Usa Laravel 13, PHP 8.4, Blade, Tailwind CSS, Alpine.js y JavaScript; MySQL/MariaDB es el destino operativo y SQLite en memoria se usa para pruebas. No hay impresión física ni agente Windows.

## Antes de cambiar

1. Comprender el pedido; inspeccionar la implementación, archivos vecinos, dependencias y riesgos. Mantener el alcance autorizado y preservar cambios existentes.
2. Leer [índice de reglas](.ai/rules/index.md), los archivos aplicables y buscar términos del tema en `.ai/rules`. Activar las skills pertinentes disponibles. Confirmar versiones instaladas antes de depender de APIs.
3. Consultar [contexto](docs/PROJECT_CONTEXT.md), [reglas de negocio](docs/BUSINESS_RULES.md) y [decisiones](docs/DECISIONS.md). Si una decisión comercial es ambigua, documentar alternativas y consultar antes de cambiar lógica.

## Normas

- Mantener controladores ligeros y preferir Controller → Form Request → Action → Eloquent, Policies y Enums. Seguir las convenciones del área; no introducir capas o frameworks sin autorización.
- Usar los generadores `php artisan make:` apropiados con `--no-interaction` para archivos Laravel nuevos; revisar sus opciones y los archivos vecinos. Usar rutas con nombre para enlaces y factories del proyecto en pruebas.
- Aislar datos por empresa, validar entradas, usar claves foráneas e índices y proteger secretos. Preservar ULID públicos, transacciones y bloqueos. No ejecutar migraciones destructivas ni seeders sobre bases persistentes sin autorización.
- El QR usa token aleatorio, hash SHA-256 y copia cifrada oculta. Escanear no entrega: exigir confirmación, invalidar después de entregar y conservar auditoría.
- No modificar el proyecto original, APP_KEY, dependencias o reglas comerciales fuera del alcance. No crear commits ni hacer push sin indicación expresa. No añadir secretos, dependencias ni toolchains a Git.
- Mantener la interfaz en español, accesible y adaptable. No introducir React, Vue, Livewire u otro framework sin autorización.

## Implementación y validación

Agregar o actualizar pruebas significativas de cambios y fallos relevantes; no debilitar assertions. Antes de pruebas confirmar que `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` y `DB_URL` está vacío en el proceso y que no hay configuración cacheada apuntando a una base persistente. Ejecutar las pruebas afectadas y `php artisan test` para finalizar; las pruebas SQLite no prueban bloqueos MySQL. Ejecutar `npm.cmd run test:js` y `npm.cmd run build` cuando corresponda. Tras cambiar PHP ejecutar `php vendor/bin/pint --dirty --format agent` y formatear también archivos nuevos sin seguimiento.

En PowerShell usar PHP local sin modificar el PATH global:

```powershell
$env:PATH = (Join-Path (Get-Location) 'storage/app/private/toolchain/php84') + ';' + $env:PATH
$env:APP_ENV = 'testing'
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = ':memory:'
$env:DB_URL = ''
php artisan test --compact
npm.cmd run test:js
```

Preferir herramientas Laravel Boost disponibles; usar `search-docs` antes de cambios dependientes de APIs y `record-rule` para registrar reglas duraderas. Usar las herramientas de esquema y consultas de Boost para inspección de base de datos, y `get-absolute-url` antes de compartir URLs del proyecto. Si Boost no está disponible, informar la limitación. Para rutas usar `php artisan route:list`. Al finalizar actualizar documentación afectada e informar cambios, pruebas, riesgos y bloqueos. Ver [README](README.md), [arquitectura](docs/ARCHITECTURE.md), [despliegue](docs/DEPLOYMENT.md), [roadmap](docs/ROADMAP.md) e [historial](docs/CHANGELOG.md).
