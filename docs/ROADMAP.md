# Roadmap

Para el cierre y los bloqueos reales de SiteGround y MySQL consultar [la lista de producción](PRODUCTION_CHECKLIST.md).

| Fase | Estado y criterio de aceptación |
| --- | --- |
| 01 Auditoría inicial | Completada según el contexto aportado; inventario y línea base identificados. |
| 01.1 Entorno | Completada: dependencias y compilación reproducibles; SQLite y MariaDB local verificados. |
| 02 Retiro de impresión | Completada: agente, rutas y esquema exclusivos retirados; flujo digital conservado y probado. |
| 03 Identidad | Completada: configuración KIMY, QR digital y prefijo KIM; 316 pruebas PHP y seis JS aprobadas en la última verificación de esa fase. Datos y logo definitivos pendientes. |
| 04 Agentes y documentación | Entrada de Antigravity creada; pendientes la verificación de su carga y la importación real en Claude Code; ver [auditoría](PHASE_04_AUDIT.md). |
| Rediseño visual | Fase 05 implementada: sistema de diseño KIMY (`#43216D`, `#8251A1`, `#D875AD`, `#F9F5FC`, `#FFFFFF`, `#241B30`), componentes reutilizables, layouts, vistas operativas y administrativas, pruebas de logo QR y compilación; 321 pruebas PHP y 6 JS aprobadas. Pendiente validación visual en navegador con sesión autenticada y logo oficial. |
| 06 Categorías y búsqueda | Implementada y verificada: cinco bolsas, recargo cada 168 horas, búsqueda incremental y tarjeta QR; 357 pruebas PHP y 16 JavaScript aprobadas, con validación MariaDB aislada. Despliegue pendiente de autorización. |
| Reglas comerciales | El propietario confirmó conservar las reglas existentes; los riesgos conocidos siguen documentados. Configurar los valores reales suministrados por KIMY. |
| MySQL/MariaDB | Verificadas 23 migraciones y escenarios de concurrencia en MariaDB 10.4.32 aislada. Aria es una incidencia de infraestructura local; comprobar usuario limitado y entorno en SiteGround. |
| Pruebas integrales | Flujo HTTP ficticio en MariaDB aprobado; pendientes aceptación visual, dispositivos reales y verificación del hosting. |
| Repositorio remoto independiente | Será público; pendiente URL definitiva, autorización de publicación y confirmación de derechos sobre código y recursos. |
| Despliegue | Destino SiteGround; pendientes configuración, respaldos, aceptación y autorización de despliegue. |

El orden de fases futuras requiere autorización; las dependencias indicadas no se consideran resueltas por este documento.
