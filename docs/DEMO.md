# Entorno de demostración aislado

`DemoSystemSeeder` crea ejemplos ficticios con las acciones existentes: empresa y sucursal, dos usuarios, vendedores, categorías, paquetes en distintos estados, QR, pagos, recargos, eventos y una liquidación de comisión. No forma parte de `DatabaseSeeder` ni contiene una contraseña predeterminada. Sus importes y datos son exclusivamente de demostración.

El seeder solo admite SQLite en memoria durante pruebas o el archivo local exacto `database/kimy_paquetes_demo.sqlite`; rechaza producción, otras conexiones, bases con datos y contraseñas de menos de 6 caracteres o más de 72 bytes UTF-8. El archivo SQLite está ignorado por Git. Los requisitos de producción no cambian.

## Preparación de la base

Antes de crear o inicializar la base persistente, obtener autorización específica. Nunca aplicar estas instrucciones sobre una base existente, operativa o del proyecto anterior. No hay que modificar `.env` ni `APP_KEY`.

En PowerShell, desde `C:\Dev\kimy-paquetes`, comprobar que no existe `bootstrap/cache/config.php`, y que el archivo de demostración no existe. El siguiente bloque **solo debe ejecutarse después de la autorización**; se detiene si el archivo ya existe:

```powershell
Set-Location -LiteralPath 'C:\Dev\kimy-paquetes'
$env:PATH = (Join-Path (Get-Location) 'storage/app/private/toolchain/php84') + ';' + $env:PATH
if (Test-Path -LiteralPath 'bootstrap/cache/config.php') { throw 'Existe configuración cacheada; revisar antes de continuar.' }
$demoDatabase = Join-Path (Get-Location).Path 'database\kimy_paquetes_demo.sqlite'
if (Test-Path -LiteralPath $demoDatabase) { throw 'La base de demostración ya existe; no se sobrescribirá.' }
$securePassword = Read-Host 'Contraseña temporal de demostración (mínimo 6 caracteres y máximo 72 bytes UTF-8)' -AsSecureString
$passwordPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($securePassword)
try { $env:KIMY_DEMO_PASSWORD = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($passwordPointer) }
finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($passwordPointer) }
$characterCount = [regex]::Matches($env:KIMY_DEMO_PASSWORD, '(?s)[\uD800-\uDBFF][\uDC00-\uDFFF]|.').Count
if ($characterCount -lt 6 -or [Text.Encoding]::UTF8.GetByteCount($env:KIMY_DEMO_PASSWORD) -gt 72) { Remove-Item Env:KIMY_DEMO_PASSWORD; throw 'Contraseña fuera de los límites.' }
New-Item -ItemType File -Path $demoDatabase | Out-Null
$env:APP_ENV = 'local'
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = $demoDatabase
$env:DB_URL = 'null'
try {
    php artisan migrate --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Fallaron las migraciones de la base de demostración.' }
    php artisan db:seed --class=DemoSystemSeeder --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Falló la carga de datos ficticios.' }
}
finally { Remove-Item Env:KIMY_DEMO_PASSWORD -ErrorAction SilentlyContinue }
```

Si ocurre un error, no repetir automáticamente el bloque ni borrar el archivo: revisar el destino y su contenido. No utilizar `migrate:fresh`. La variable de contraseña se elimina de la sesión al finalizar; el usuario que la introdujo debe conservarla de forma segura. No compartirla en chats ni registrarla en Git.

## Inicio y acceso

Si la base autorizada ya existe y sus migraciones se ejecutaron, pero aún no se cargó el seeder, el usuario puede introducir la contraseña localmente sin compartirla por chat. El seeder se niega a cargar sobre datos existentes:

```powershell
Set-Location -LiteralPath 'C:\Dev\kimy-paquetes'
$env:PATH = (Join-Path (Get-Location) 'storage/app/private/toolchain/php84') + ';' + $env:PATH
if (Test-Path -LiteralPath 'bootstrap/cache/config.php') { throw 'Existe configuración cacheada; revisar antes de continuar.' }
$env:APP_ENV = 'local'
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = Join-Path (Get-Location).Path 'database\kimy_paquetes_demo.sqlite'
$env:DB_URL = 'null'
if (-not (Test-Path -LiteralPath $env:DB_DATABASE)) { throw 'No existe la base de demostración.' }
$securePassword = Read-Host 'Contraseña temporal de demostración (mínimo 6 caracteres y máximo 72 bytes UTF-8)' -AsSecureString
$passwordPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($securePassword)
try { $env:KIMY_DEMO_PASSWORD = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($passwordPointer) }
finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($passwordPointer) }
try {
    $characterCount = [regex]::Matches($env:KIMY_DEMO_PASSWORD, '(?s)[\uD800-\uDBFF][\uDC00-\uDFFF]|.').Count
    if ($characterCount -lt 6 -or [Text.Encoding]::UTF8.GetByteCount($env:KIMY_DEMO_PASSWORD) -gt 72) { throw 'Contraseña fuera de los límites.' }
    php artisan db:seed --class=DemoSystemSeeder --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Falló la carga de datos ficticios.' }
}
finally { Remove-Item Env:KIMY_DEMO_PASSWORD -ErrorAction SilentlyContinue }
```

Para volver a iniciar el servidor en una sesión PowerShell nueva:

```powershell
Set-Location -LiteralPath 'C:\Dev\kimy-paquetes'
$env:PATH = (Join-Path (Get-Location) 'storage/app/private/toolchain/php84') + ';' + $env:PATH
if (Test-Path -LiteralPath 'bootstrap/cache/config.php') { throw 'Existe configuración cacheada; revisar antes de continuar.' }
$env:APP_ENV = 'local'
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = Join-Path (Get-Location).Path 'database\kimy_paquetes_demo.sqlite'
$env:DB_URL = 'null'
if (-not (Test-Path -LiteralPath $env:DB_DATABASE)) { throw 'No existe la base de demostración.' }
php artisan serve --host=127.0.0.1 --port=8000 --no-interaction
```

Usar las cuentas ficticias `admin.demo@example.test` y `operador.demo@example.test` con la contraseña temporal introducida al inicializar. El servidor queda disponible solo en la interfaz local. Comprobar que la aplicación sigue usando la base de demostración antes de escribir datos y detener el servidor al terminar. La contraseña no se almacena en texto plano en el repositorio.

### Comprobar o restablecer el acceso de demostración

Con el servidor de demostración iniciado y las variables SQLite anteriores configuradas en PowerShell, ejecutar:

```powershell
php artisan demo:verify-access --http-port=8000
```

El comando pide la contraseña actual con entrada oculta y comprueba ambas cuentas. Si alguna no coincide, ofrece restablecer las dos únicamente después de confirmación local e introducción y confirmación ocultas de una contraseña nueva de al menos 6 caracteres y como máximo 72 bytes UTF-8. Las dos cuentas reciben la misma contraseña, almacenada como hash. No se deben enviar contraseñas ni hashes por chat. El restablecimiento solo se permite en la base SQLite de demostración, con cuentas activas de la misma empresa y roles esperados; no ejecuta el seeder ni elimina datos.

En PowerShell 5.1, ejecutar el comando directamente en una consola interactiva, sin canalizar ni redirigir la entrada. No aparecen caracteres al escribir la contraseña; introducirla completa y pulsar Enter. La versión instalada de Symfony utiliza `vendor/symfony/console/Resources/bin/hiddeninput.exe` para ocultarla en una consola interactiva de Windows. Esa ruta no se ha verificado con una entrada interactiva real en esta revisión; si falla, comprobar que el archivo existe y que PHP puede ejecutar procesos, y probar una consola local normal. Para descartar diferencias de codificación o espacios finales, se puede escoger una contraseña temporal de seis o más caracteres ASCII y volver a introducirla exactamente igual. No repetir intentos HTTP de forma continuada: el límite de autenticación sigue activo.

Con `--http-port=8000` o `--http-port=8001`, el comando comprueba primero que la sesión HTTP pertenece a la base de demostración; solo entonces envía las credenciales al servidor local y verifica dashboard y acceso a reportes por rol. Si muestra un error HTTP, no se debe asumir que el acceso quedó comprobado, aunque el restablecimiento de contraseña haya terminado.

## Estado

La base persistente autorizada ya existe y tiene 23 migraciones aplicadas. El seeder se probó con SQLite en memoria, pero la carga persistente está pendiente de que el usuario introduzca una contraseña localmente. La aceptación visual autenticada sigue pendiente. MySQL/MariaDB permanece pendiente y no se debe usar la base operativa para pruebas de concurrencia.
