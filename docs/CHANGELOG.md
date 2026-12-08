# Historial de cambios

## FASE 06

- Se incorporan cinco categorías de bolsas con claves visuales estables y carga idempotente por empresa; el recargo de paquetes en custodia usa períodos exactos de 168 horas.
- Se amplió el logo superior en la imagen QR compartible; la búsqueda incremental ofrece coincidencias, resaltado y navegación por teclado, respetando el estado seleccionado.
- Se creó la entrada de reglas para Antigravity; su descubrimiento automático aún requiere verificación en la aplicación.
- Validación integrada: 357 pruebas PHP, 16 JavaScript, compilación, Pint y auditorías aprobadas. En MariaDB aislado se verificaron la migración, tarifas, idempotencia, flujo HTTP y escenarios de concurrencia. La aceptación del hosting y de dispositivos reales permanece pendiente.

## Actualización de seguridad de dependencias

- Se actualizan Laravel dentro de la rama 13, CommonMark y los componentes Symfony afectados, sin modificar reglas comerciales.
- Se actualizan Vite, concurrently y dependencias transitivas afectadas. El adaptador `@zxing/browser` se fija en 0.1.5 con `@zxing/library` 0.21.3 para mantener los requisitos de Node 22; las pruebas cubren decodificación QR y consulta sin envío duplicado.
- La instalación, las pruebas JavaScript y la compilación se verifican con Node 22.23.5 y npm 10.9.9. Consultar los [avisos y versiones](SECURITY_DEPENDENCIES.md) y el procedimiento en [despliegue](DEPLOYMENT.md).

## Cierre de preparación

- El logo oficial se resuelve por defecto con ruta portable y mantiene su proporción en el PNG QR, con respaldo textual si falta.
- Los indicadores de vendedores cuentan toda la empresa incluso al buscar o paginar; se permite el envío explícito mientras el buscador de recepción tiene el foco.
- La preparación y las verificaciones pendientes de producción se recogen en [la lista de producción](PRODUCTION_CHECKLIST.md).

Sin fechas ni autores atribuidos: el registro se basa en la evidencia compartida en la conversación y el estado verificable del repositorio, no en commits de estas fases.

## Fase 01 — Auditoría

Se identificaron rutas, dependencias y módulo de impresión; se estableció una línea base de pruebas según el informe aportado. El informe original no se encontró entre los archivos accesibles durante la fase 02.

## Fase 01.1 — Entorno

Se prepararon PHP y Composer locales sin modificar XAMPP, dependencias y frontend; SQLite en memoria quedó disponible para pruebas. MySQL permaneció pendiente.

## Fase 02 — Retiro de impresión

Se retiraron agente Windows, dominio, vistas, rutas y migraciones exclusivas de impresión; se preservaron QR digital y fuentes necesarias de DomPDF. La ejecución previa registró 307 de 310 pruebas PHP aprobadas, con tres errores conocidos del seeder, y seis pruebas JavaScript aprobadas.

## Fase 03 — Identidad KIMY

Se centralizó configuración comercial, se sustituyó la identidad visible, se adaptó el prefijo de seguimiento, se retiraron valores comerciales heredados y se corrigieron pruebas del seeder. La verificación reportó 316 pruebas PHP y seis JavaScript aprobadas, 66 rutas y compilación correcta. MySQL y datos comerciales quedaron pendientes.

## Fase 04 — Agentes y documentación

Se consolidaron instrucciones compartidas, la entrada de Claude y documentación técnica y comercial. La validación en SQLite en memoria obtuvo 316 pruebas PHP y seis JavaScript aprobadas. El archivo de entrada de Antigravity y la prueba de carga real de agentes quedan pendientes por las limitaciones del entorno; ver [roadmap](ROADMAP.md).

En la revisión de cierre se clasificaron los 178 cambios acumulados y se repitieron las 316 pruebas PHP, seis JavaScript y la compilación frontend, con resultado satisfactorio. Se documentaron en [la auditoría](PHASE_04_AUDIT.md) la falta de cobertura directa del logo configurable del QR y el bloqueo para crear la entrada y verificar ambos agentes.

El cierre documental añadió a la auditoría un procedimiento manual de PowerShell y pasos para verificar la carga de Antigravity. Su ejecución y la importación real en Claude Code permanecen pendientes; también las pruebas reales de MySQL, concurrencia, logo QR configurable y WebP animado.

## Fase 05 — Rediseño visual integral

Se implementó el sistema de diseño KIMY en `tailwind.config.js` y `resources/css/app.css` con tokens reutilizables (`#43216D`, `#8251A1`, `#D875AD`, `#F9F5FC`, `#FFFFFF`, `#241B30`, radios, sombras, transiciones y `prefers-reduced-motion`), retirando por completo las clases heredadas `tik-*` de las vistas. Se actualizaron los componentes Blade existentes, se añadieron `select-input`, `textarea-input`, `card`, `alert`, `page-header` y `empty-state`, y se rediseñaron el login (con mostrar/ocultar contraseña y estado de envío), layouts, dashboard, flujo de paquetes, escáner QR, confirmación de entrega y módulos administrativos. Se añadieron 5 pruebas unitarias directas para `ResolvePickupQrLogoAction` (incluyendo archivos inválidos y WebP animado). Verificación en SQLite en memoria: 321 pruebas PHP (1.238 assertions), 6 pruebas JavaScript, compilación Vite, Pint y `composer check-platform-reqs` aprobados; queda pendiente la aceptación visual en navegador con sesión autenticada y el logo oficial definitivo.
