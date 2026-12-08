# Decisiones técnicas

Las decisiones siguientes reflejan instrucciones del proyecto y evidencia disponible; no se atribuyen a una fecha o autor no documentados.

## Confirmadas

- Reutilizar la base Laravel de paquetería en un repositorio independiente; no modificar el proyecto original.
- Retirar el módulo de impresión, tickets físicos y agente Windows; conservar QR digital.
- Usar Actions para lógica de negocio y controladores ligeros, con Form Requests, Policies y Eloquent según el caso.
- Mantener Blade, Tailwind CSS, Alpine.js y JavaScript; no introducir otros frameworks sin autorización.
- Centralizar configuración comercial en `config/kimy.php`; no inventar datos comerciales.
- Validar QR con hash SHA-256 y conservar copia cifrada oculta para renderizado posterior; confirmar entrega manualmente y auditar.
- Conservar DomPDF mientras el PNG QR dependa de sus fuentes DejaVu; conservar Endroid y ZXing.
- Usar SQLite en memoria aislado para pruebas automatizadas; escenarios de concurrencia se verificaron también en MariaDB local aislada.
- Conservar las reglas comerciales existentes de Tik Shop Paquetes, con la modificación confirmada para FASE 06: recargos de paquetes en custodia por períodos exactos de 168 horas y cinco categorías iniciales de bolsas. Los riesgos conocidos están en [reglas de negocio](BUSINESS_RULES.md).
- Publicar KIMY en un repositorio GitHub público con historial independiente, tras confirmar los derechos, la URL y la autorización expresa del push.
- Usar SiteGround como destino de hosting, sujeto a las verificaciones y autorización del despliegue.
- Usar la toolchain PHP local en `storage/app/private/toolchain/php84` sin modificar XAMPP ni el PATH global.

## Pendientes

Quedan por configurar los valores comerciales reales, verificar el hosting y completar la aceptación de cliente. La incidencia Aria pertenece a la infraestructura MariaDB local; debe verificarse un usuario limitado en SiteGround.
