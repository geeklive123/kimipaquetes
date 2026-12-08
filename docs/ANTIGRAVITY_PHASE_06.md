# Contrato de integración: FASE 06

## Categorías de bolsas

La columna `package_categories.visual_key` identifica la ilustración independientemente del nombre editable. Su valor es único por empresa y puede ser `null` en categorías anteriores o creadas manualmente. No inferir la imagen desde el nombre, el color, los códigos de ubicación ni el ULID.

| Clave visual | Nombre inicial |
| --- | --- |
| `small-pink-bag` | Bolsa pequeña rosada |
| `kraft-bag` | Bolsa kraft |
| `medium-black-bag` | Bolsa negra mediana |
| `large-green-bag` | Bolsa grande verde |
| `extra-large-black-bag` | Bolsa negra extra grande |

El formulario de recepción entrega la clave en `data-category-visual-key` de cada etiqueta de categoría; la edición la incluye en cada opción. Una clave vacía o desconocida debe usar una ilustración genérica. Los campos `code_prefix`, `code_start` y `code_end` son códigos de identificación existentes, no medidas. El precio, recargo, intervalo, nombre y estado pueden cambiar por administración; no asumir los valores iniciales en el frontend. El identificador enviado al registrar sigue siendo `package_category_id`, validado y aislado por empresa en el servidor.

## Instalación operativa

Tras desplegar el código y ejecutar la migración de forma autorizada, desde el directorio de la aplicación:

```bash
php artisan kimy:install-bag-categories
```

El comando selecciona exactamente una empresa cuyo nombre coincide con `KIMY_COMPANY_NAME`. Si no es única, usar `php artisan kimy:install-bag-categories --company=ULID_DE_LA_EMPRESA`. La primera ejecución crea solo categorías que no existen por clave; las siguientes no modifican registros, aunque se hayan renombrado o sus tarifas o estado hayan cambiado. Si un nombre inicial o prefijo ya está ocupado por una categoría sin la clave correspondiente, la operación completa se revierte y comunica el conflicto; resolverlo manualmente antes de reintentar. Los prefijos y rango 1–9999 satisfacen el esquema de códigos existente, no describen dimensiones. No crea propietario ni datos de demostración.

La migración agrega una columna nullable y un índice único por empresa. No ejecutar su rollback sobre datos que deban conservar las claves: lo eliminaría.

## Tarifas y búsqueda

Las categorías recién instaladas empiezan activas, con Bs 2 de base, Bs 2 por incremento y frecuencia de una semana. El servidor calcula los períodos completos desde la hora exacta de recepción: 168 horas por semana; el precio se toma de la instantánea del paquete. El pago y la entrega siguen las reglas existentes. Presentar fechas y horas en `America/La_Paz`.

La lista de paquetes conserva `GET /packages` mediante la ruta nombrada `packages.index`; acepta `search` y `status`, mantiene autorización y alcance por empresa y devuelve resultados paginados. El formulario HTML usa `data-package-search-form` y el contenedor reemplazable `data-package-results`; se consulta desde el primer carácter, se descartan respuestas obsoletas y el envío normal funciona como respaldo. No usar esta búsqueda como API pública.

## QR y entrega

El QR SVG de vista previa y el PNG compartible se generan con el mecanismo existente. El logo superior pertenece a la tarjeta PNG, fuera del patrón QR. El botón de WhatsApp comparte o descarga el PNG mediante la ruta autorizada existente; no construir un QR nuevo ni exponer el token. El escaneo consulta y la entrega requiere confirmación explícita.
