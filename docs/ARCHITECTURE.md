# Arquitectura de KIMY Paquetes

KIMY es una aplicación Laravel independiente desarrollada por Capibara Solution. Los controladores reciben las solicitudes y coordinan Form Requests, Actions, Policies y Eloquent según corresponda. Las operaciones críticas existentes usan transacciones y bloqueos; no se introduce una capa genérica de repositorios.

La interfaz utiliza Blade, Tailwind CSS, Alpine.js y JavaScript. Las rutas web aplican autenticación, usuario activo y protección de respuestas sensibles. El sistema de diseño KIMY centraliza tokens CSS y utilidades en `tailwind.config.js` y `resources/css/app.css` (primario `#43216D`, secundario `#8251A1`, acento `#D875AD`, fondo `#F9F5FC`, superficies `#FFFFFF`, texto `#241B30`, estados operativos semánticos diferenciados y soporte para `prefers-reduced-motion`), con componentes Blade reutilizables y diseño responsive (móvil con tarjetas y escritorio con sidebar fijo y tablas con desplazamiento horizontal controlado). No existe módulo de impresión ni API de agente de impresión.

Los modelos principales son `Company`, `Branch`, `User`, `Seller`, `PackageCategory`, `Package`, `PackagePickupToken`, `PackageEvent`, `SellerCommissionSettlement` y `SellerCommissionItem`. Las consultas y autorizaciones deben mantener el aislamiento por empresa. Las entidades que lo implementan exponen ULID en rutas.

La recepción crea el paquete y después genera el token mediante acciones con transacciones separadas; no se garantiza atomicidad global entre ambas. El QR se valida mediante hash SHA-256; se mantiene una copia cifrada oculta para renderizado y compartición digital. El escaneo consulta y audita; la entrega requiere confirmación y consume el token.

El almacenaje usa días calendario inclusivos de `America/La_Paz`. `extra = intdiv(max(0, días - 1), intervalo_en_semanas * 7)` y `total = base + extra * incremento`. El paquete conserva valores de categoría; al cambiar de categoría se actualizan. Al entregar se congela el total. Consultar [reglas de negocio](BUSINESS_RULES.md) para límites y decisiones pendientes.

DomPDF se conserva porque `GenerateShareablePickupQrImageAction` usa sus fuentes DejaVu para generar el PNG; Endroid genera QR y ZXing apoya el escaneo. La configuración comercial reside en `config/kimy.php`. Ver [contexto](PROJECT_CONTEXT.md), [decisiones](DECISIONS.md) y [despliegue](DEPLOYMENT.md).
