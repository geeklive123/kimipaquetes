# Fase 06-A: preparación de backend

## Estado revisado

La revisión comenzó con 231 entradas en Git y ningún remoto configurado. Las dependencias y toolchains locales, `.env` y los archivos SQLite de demostración están ignorados. Una búsqueda de patrones de secretos en los archivos nuevos y modificados no encontró coincidencias, pero no sustituye una auditoría integral del historial.

Hay siete imágenes antiguas ya rastreadas en `public/images` que no se encontraron referenciadas por el código. Incluyen marca del proyecto anterior, material comercial de terceros y una imagen con información bancaria personal. No se reproducen aquí sus datos. No se eliminaron durante esta revisión. Eliminar esos archivos en un commit posterior no elimina sus versiones del historial: decidir la limpieza y cómo crear un repositorio remoto independiente antes de publicarlo.

Propuesta de mensaje para un commit base, sujeto a revisión, limpieza de datos y autorización: `chore: consolidate KIMY phases 01-05`. Un commit sobre la rama actual preservaría su historial; no se ejecutó ninguno.

## Base de datos y migraciones

Se detectaron los ejecutables de MariaDB 10.4.32 de XAMPP. En la revisión no había proceso ni servicio MySQL/MariaDB identificado ni escucha en el puerto 3306. No se inició ni modificó XAMPP. Se propone crear una base independiente `kimy_paquetes` con `utf8mb4` y una cuenta `kimy_app` limitada a esa base, con credenciales provistas de forma privada. La creación, permisos y migraciones requieren autorización específica y credenciales administrativas; no se realizaron.

Se revisaron 23 migraciones: existen claves foráneas e índices, unicidad del seguimiento y hash QR y unicidad del paquete en los ítems de comisión; no se crean tablas exclusivas de impresión. Las referencias por empresa se comprueban principalmente en la aplicación: las claves foráneas individuales no prueban por sí solas el aislamiento entre empresas. Las migraciones de comisiones y pagos contienen transformaciones de datos existentes. En particular, la primera asigna importes por nombre de categoría: no aplicarla a una base poblada sin revisar sus consecuencias. La compatibilidad real y concurrencia en MariaDB/MySQL todavía no se verificaron.

## Demostración y pruebas

El seeder independiente y su procedimiento están en [DEMO.md](DEMO.md). Tras la autorización, se creó la base SQLite persistente aislada y se aplicaron 23 migraciones. El seeder solo se ha ejecutado en memoria: la contraseña debe introducirse localmente antes de poblar la base persistente. Se inició un servidor local y el login respondió HTTP 200, pero todavía no existen usuarios de demostración ni se ha verificado una sesión autenticada en esta base.

La suite PHP completa pasó con 327 pruebas y 1.275 assertions en SQLite en memoria; seis pruebas adicionales cubren el seeder y una secuencia HTTP de login, registro, QR, pago y entrega. Se ejecutó Pint sobre los archivos PHP de esta tarea. SQLite no valida los bloqueos de fila de MySQL. La ruta adicional de Boost se registra en entorno local, pero el proveedor no se ejecuta durante las pruebas unitarias; por eso se observan 66 rutas locales y 65 en testing.

Cuando exista una base de pruebas MySQL separada y autorizada, cubrir consecutivos, pagos y entregas simultáneos, reutilización del token, liquidaciones simultáneas y aislamiento por empresa, con conexiones concurrentes independientes. No usar la base operativa.

## Cuestiones comerciales sin resolver

- **Pago anticipado y recargos:** si se cobran Bs 10 al recibir y el total calculado llega a Bs 12, `paid_amount` permanece en 10 y el estado sigue pagado; la entrega comprueba el estado, no la diferencia. Alternativas: cobrar diferencia, congelar precio al pago o definir otra política con KIMY.
- **Cambio de categoría después del pago:** una categoría de Bs 10 puede cambiarse a otra de Bs 15 y actualizar el precio del paquete sin recalcular automáticamente el pago. Alternativas: impedir el cambio o registrar un ajuste explícito.
- **Comisiones históricas:** el cálculo consulta la tarifa actual de categoría antes de liquidar; si cambia entre entrega y liquidación, cambia el cálculo. Alternativas: fijar la tarifa al recibir, al entregar o al liquidar, según decisión comercial.
- **QR:** se revocan tokens anteriores al regenerar y se rechazan usados, revocados o vencidos, pero la generación actual no establece vencimiento. Se requiere decidir si habrá plazo y cómo gestionar QR caducados.
- **Entregas simultáneas:** la entrega bloquea paquete y token dentro de una transacción y verifica estado y uso. La protección bajo concurrencia real debe comprobarse con MySQL/MariaDB; SQLite en memoria no demuestra ese comportamiento.

No se modificaron estas reglas comerciales.

## Fase 06-B: revisión puntual

Medición posterior: la prueba HTTP aislada `test_owner_can_open_edit_form_with_inactive_current_options_and_paid_package` pasó en SQLite en memoria; PHPUnit informó 5,770 s y el proceso completo 7,11 s. Esto incluye preparación de prueba y no es una medición de respuesta en producción. La demora de 30 segundos no se reprodujo en ese escenario; faltan tiempos con datos representativos y MySQL.

- La carga de ítems del detalle de liquidación recibía una relación `HasMany` y estaba declarada como `Builder`; se corrigió y se añadió cobertura HTTP de ítems y paquetes.
- En edición de paquetes se consultan categorías y vendedores de la empresa en consultas separadas, sin una consulta por cada opción en el controlador o la vista. Ambos catálogos se cargan completos: su tamaño puede afectar memoria y tiempo de respuesta. No hay mediciones representativas ni perfil de MySQL que permitan declarar resuelta la incidencia; medir tiempos, cantidad de filas y plan de consulta antes de elegir una solución compatible con la interfaz.
- Las salvaguardas de las herramientas de demostración restringen su ejecución a SQLite local específica o memoria en pruebas, y rechazan producción. La prueba real en MySQL/MariaDB, la validación de concurrencia y la aprobación del despliegue siguen pendientes. Ver [despliegue](DEPLOYMENT.md).

## Preparar un repositorio con historial limpio

No publicar ni conectar el historial heredado. La copia de trabajo y su Git actual deben conservarse intactos hasta que se revise y autorice una publicación independiente. Se identificaron `.env`, la base `database/kimy_paquetes_demo.sqlite` y posibles copias, claves, sesiones y registros locales como datos a excluir; no inspeccionar ni reproducir su contenido. También deben excluirse `.git`, `vendor`, `node_modules`, herramientas locales, caches y builds generados salvo el artefacto expresamente aprobado para despliegue. `.env.example` es una plantilla y requiere revisión para confirmar que no contiene secretos reales.

Las siete imágenes heredadas rastreadas en `public/images/` son `07912591-6c52-43cf-9ed1-4ef4b54b83c6.webp`, `IMG-20251120-WA0014.jpg`, `IMG-20251120-WA0018.jpg`, `IMG-20251205-WA0032.jpg`, `a873f531-ce52-406e-8b17-74ed7ccf80fa.jpg`, `c0a8ba82-81f5-4376-8c8c-2c52b87e61c9.jpg` y `f45cece6-5224-4394-b173-4a966a967286.jpg`. No se encontraron referencias por nombre en código y configuración revisados; una referencia dinámica o externa aún debe descartarse. Incluyen material anterior y datos sensibles según la revisión 06-A. Estaban presentes al comenzar la revisión 06-B y luego aparecieron como eliminadas en Git por un cambio externo; se conservó ese estado sin restaurarlas ni eliminar archivos desde esta revisión. Siguen existiendo en el historial y requieren revisión antes de publicar.

1. Preparar en un directorio independiente una exportación de los archivos KIMY aprobados, incluyendo los cambios de trabajo que correspondan, sin copiar `.git` ni los archivos sensibles o imágenes heredadas que se decida excluir. Revisar dependencias, rutas dinámicas, configuración de logo y derechos sobre cada imagen antes de excluirla.
2. Revisar el contenido exportado, imágenes y metadatos; buscar secretos y datos personales también en archivos binarios y documentación. Una búsqueda por patrones por sí sola no demuestra ausencia de secretos. Comprobar que el proyecto exportado funciona en SQLite en memoria con dependencias instaladas por separado.
3. Solo después de aprobar el contenido, inicializar Git **en el directorio nuevo**, revisar archivos a incorporar y crear allí un primer commit. Confirmar que ese commit no tiene padres ni objetos del historial anterior. No reescribir ni reinicializar el Git del proyecto actual.
4. Tras autorización específica de publicación, comprobar que el remoto elegido sea el correcto y no contenga trabajo conflictivo. Vincular exclusivamente el repositorio nuevo y subir su rama principal sin forzar. Verificar que el remoto tenga solo el historial nuevo y que no se hayan publicado secretos o archivos excluidos.
