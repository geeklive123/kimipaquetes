# KIMY Paquetes

Sistema independiente de recepción, almacenaje, cobro y entrega de paquetes mediante QR para Paquetería KIMY, desarrollado por Capibara Solution. No utiliza impresoras ni agente Windows.

## Tecnologías y requisitos

Laravel 13, PHP 8.4 con extensiones requeridas por Composer, Composer 2, Node.js/npm, Blade, Tailwind CSS, Alpine.js y JavaScript. MySQL/MariaDB es el destino operativo; las pruebas usan SQLite en memoria. Las versiones exactas de dependencias están en los archivos lock.

## Instalación local segura

1. Trabajar en la copia independiente `C:\Dev\kimy-paquetes`. La herramienta PHP local actual está en `storage/app/private/toolchain/php84`. Para la sesión PowerShell actual, sin cambiar el PATH global:

   ```powershell
   $env:PATH = (Join-Path (Get-Location) 'storage/app/private/toolchain/php84') + ';' + $env:PATH
   php --version
   php storage/app/private/toolchain/composer.phar --version
   ```

   La ubicación de Composer indicada corresponde a la toolchain local actual; si se usa otra instalación, comprobarla primero.
2. Instalar dependencias, si faltan, con `php storage/app/private/toolchain/composer.phar install` y `npm.cmd ci --ignore-scripts`, usando los lockfiles. No actualizar versiones sin autorización.
3. Solo si `.env` no existe, copiar `.env.example`. Generar `APP_KEY` únicamente en una instalación nueva que aún no tenga clave ni datos cifrados; nunca reemplazar la clave existente. Configurar conexión y credenciales localmente, sin compartirlas.
4. Configurar `APP_NAME`, `APP_URL` y las variables de `config/kimy.php`. `KIMY_OWNER_NAME`, `KIMY_OWNER_EMAIL` y `KIMY_OWNER_PASSWORD` son necesarios para el seeder; la contraseña debe tener al menos 12 caracteres. Dirección, teléfono y logo son opcionales hasta disponer de datos confirmados. Categorías y tarifas deben configurarse explícitamente.
5. Antes de migrar o ejecutar seeders, verificar el destino y disponer de autorización y respaldo cuando haya datos. MySQL aún no ha sido configurado ni validado para este proyecto. Nunca ejecutar `migrate:fresh` sobre una base persistente. Evitar `composer setup` en instalaciones existentes: genera una clave y ejecuta migraciones.
6. Compilar con `npm.cmd run build`; para desarrollo usar `npm.cmd run dev`. Consultar [despliegue](docs/DEPLOYMENT.md) antes de inicializar un entorno.

## Pruebas

Verificar que no haya configuración cacheada apuntando a una base persistente y fijar el entorno en la sesión que ejecuta pruebas:

```powershell
$env:APP_ENV = 'testing'
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = ':memory:'
$env:DB_URL = ''
php artisan test --compact
npm.cmd run test:js
```

`phpunit.xml` define SQLite en memoria, pero variables de proceso pueden prevalecer. Las pruebas de bloqueos y concurrencia requieren validación adicional en MySQL/MariaDB. No ejecutar seeders de pruebas contra bases persistentes.

## Documentación y agentes

- [Instrucciones para agentes](AGENTS.md) y [reglas compartidas](.ai/rules/index.md).
- [Contexto](docs/PROJECT_CONTEXT.md), [reglas de negocio](docs/BUSINESS_RULES.md), [arquitectura](docs/ARCHITECTURE.md) y [decisiones](docs/DECISIONS.md).
- [Despliegue](docs/DEPLOYMENT.md), [roadmap](docs/ROADMAP.md), [historial](docs/CHANGELOG.md) y [auditoría de cierre de Fase 04](docs/PHASE_04_AUDIT.md).
- [Preparación del entorno de demostración](docs/DEMO.md) y [estado de preparación del backend](docs/BACKEND_READINESS.md).
- [Lista de producción y recuperación](docs/PRODUCTION_CHECKLIST.md).

Codex descubre `AGENTS.md`. Para Claude Code, `CLAUDE.md` importa el mismo archivo mediante la sintaxis [documentada por Claude](https://code.claude.com/docs/en/memory#import-additional-files); su carga real en este equipo aún no se ha probado. Google documenta reglas de espacio de trabajo en [`.agents/rules/`](https://codelabs.developers.google.com/getting-started-agy-ide). La creación de la entrada y su prueba en Antigravity siguen pendientes: `.agents` es de solo lectura en este entorno. Consultar el [procedimiento manual y de verificación](docs/PHASE_04_AUDIT.md#procedimiento-manual-para-antigravity). Mientras tanto, indicar expresamente a Antigravity que lea `AGENTS.md` y `.ai/rules/index.md`.

No publicar `.env`, credenciales, datos sensibles, `vendor`, `node_modules` ni la toolchain local. No hacer commit ni push automáticamente.
