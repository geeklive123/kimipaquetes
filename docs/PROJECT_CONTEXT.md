# Contexto del proyecto

## Resumen y objetivo

KIMY Paquetes es un sistema independiente para Paquetería KIMY, desarrollado por Capibara Solution, que reutiliza una base Laravel de paquetería para recibir, custodiar, cobrar y entregar paquetes mediante QR digital.

## Tecnología y arquitectura

Laravel 13.30.1, PHP 8.4.28, Composer 2.11.3, Blade, Tailwind CSS, Alpine.js y JavaScript. La operación prevista usa MySQL/MariaDB; se verifican pruebas con SQLite en memoria. Ver [arquitectura](ARCHITECTURE.md).

## Implementaciones existentes

Autenticación y usuarios; empresas y sucursales; vendedores y categorías; recepción, edición, búsqueda, cancelación y eventos de paquetes; QR, descarga y compartición por WhatsApp; escaneo y entrega con confirmación o vía manual; cálculo de almacenaje y registro de pagos; cálculo y liquidación de comisiones; reportes de paquetes, vendedores, cancelaciones y comisiones. Las rutas y pruebas verifican estas funciones en entornos aislados SQLite y MariaDB; la aceptación en el hosting real sigue pendiente.

Al registrar, el operador elige vendedor y categoría; el sistema usa la sucursal activa principal configurada, genera seguimiento y token QR. El destinatario presenta el QR; un operador revisa la consulta y confirma la entrega. Un paquete puede quedar `received`, `ready_for_pickup`, `delivered` o `cancelled`. El token aleatorio se valida por hash, se guarda también cifrado para poder compartirlo y se invalida tras entrega o revocación.

El almacenaje usa fecha inclusiva, precio base, incremento e intervalo; el pago captura el importe calculado al pagarse. La comisión usa la tarifa de categoría vigente al calcular y conserva datos al liquidar. El propietario confirmó conservar estas reglas; sus riesgos están en [reglas de negocio](BUSINESS_RULES.md).

Los roles son `owner`, `admin` y `operator`. El modelo vincula empresa con sucursales, usuarios, vendedores, categorías, paquetes y liquidaciones; paquete vincula tokens, eventos, vendedor y categoría; liquidación contiene ítems de paquetes. Las Policies y consultas limitan acceso por empresa.

## Configuración y estado

`config/kimy.php` centraliza nombre comercial y sistema, sucursal, contacto, prefijo, propietario inicial y logo QR. El seeder no crea categorías ni tarifas. La última verificación de fase 03 registró 316 pruebas PHP y seis JavaScript aprobadas, 66 rutas y compilación correcta. La fase 04 documenta y estandariza; ver [historial](CHANGELOG.md) y [roadmap](ROADMAP.md).

## Exclusiones, riesgos y pendientes

No hay impresión física ni agente Windows. Se verificaron migraciones, flujo HTTP y escenarios de concurrencia en MariaDB local; quedan pendientes la aceptación del cliente, valores comerciales reales y comprobaciones en SiteGround. El PHP local está bajo `storage/app/private/toolchain/php84`; no forma parte del repositorio.
