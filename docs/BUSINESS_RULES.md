# Reglas de negocio observadas

El propietario confirmó que KIMY conservará las reglas comerciales existentes de Tik Shop Paquetes, incluidos pagos, recargos, comisiones y vigencia del QR. No es necesario volver a solicitar esas decisiones. Este documento describe el comportamiento observado en KIMY; conserva los riesgos conocidos para su seguimiento.

## Recepción y seguimiento

`CreatePackageAction` resuelve la sucursal activa por empresa y nombre configurado; exige vendedor y categoría de la empresa activos, copia contacto del vendedor y valores de almacenaje de categoría, crea el paquete y audita. El consecutivo diario es global, bloqueado y limitado a 9999; su prefijo configurable admite 1–3 caracteres alfanuméricos mayúsculos y por defecto produce `KIM-YYMMDD-NNNN`. La zona horaria de aplicación es configurable y debe configurarse para Bolivia. Crear paquete y generar QR son acciones con transacciones separadas.

## QR, entrega y cancelación

Se genera un token aleatorio de 64 caracteres, con hash SHA-256 para validación y copia cifrada oculta para compartir. Al regenerar se revocan tokens anteriores; se valida empresa, uso, revocación y vencimiento si existe. La generación actual no fija vencimiento. El escaneo registra auditoría y no entrega. La entrega requiere confirmación y estado listo; el pago `pending` la bloquea, pero el estado histórico distinto de `pending` no la bloquea. La entrega manual puede operar sin token activo. La entrega fija el total y marca usado el token correspondiente. La cancelación rechaza paquetes entregados o ya cancelados, guarda motivo, revoca tokens y audita.

## Almacenaje y pagos

Para paquetes en custodia, el recargo se calcula por períodos completos de 168 horas desde la fecha y hora de recepción: `extra = intdiv(segundos_transcurridos, intervalo_en_semanas * 604800)` y `total = base + extra * incremento`. Las fechas se presentan en `America/La_Paz`; los días mostrados son fechas calendario inclusivas y no determinan el recargo. El valor final se congela al entregar; los registros históricos entregados sin importe congelado conservan el cálculo anterior. Un paquete cancelado no acumula recargo. Registrar pago pendiente fija el importe calculado en ese momento; repetir la operación es idempotente. Un cambio permitido de categoría actualiza valores de almacenaje aun si el paquete está pagado, sin recalcular automáticamente el pago.

## Comisiones y roles

El cálculo considera paquetes entregados en el período, por vendedor, sin ítem de comisión; toma la tarifa vigente de la categoría. Sin tarifa, el paquete no se liquida. La liquidación registra instantáneas y evita duplicados mediante transacción y unicidad.

Owner, admin y operator pueden consultar, crear, compartir, cobrar y entregar paquetes de su empresa; owner y admin editan, anulan y regeneran QR. Los tres pueden consultar y crear vendedores; editar y calcular o liquidar comisiones requiere owner/admin. Reportes y administración de categorías requieren owner/admin. Owner gestiona todos los roles; admin no gestiona owner. Las políticas y validaciones concretas prevalecen para cada acción.

## Riesgos conocidos de las reglas confirmadas

Estas reglas pueden causar cobros incompletos o comisiones distintas a las esperadas: un pago anticipado permanece pagado aunque aumente el importe, y cambiar la categoría de un paquete pagado no ajusta el cobro. Una tarifa de comisión modificada antes de liquidar cambia el cálculo. El QR generado actualmente no tiene vencimiento fijo.

Las cinco categorías iniciales de bolsas tienen precio base Bs 2, incremento Bs 2 e intervalo de una semana. Su instalación es explícita y no asigna comisión. Los nombres, tarifas y estados se pueden editar posteriormente; la clave visual no cambia con el nombre. El seeder inicial de propietario no instala estas categorías.

Fuentes de implementación: `app/Actions/Packages`, `app/Actions/SellerCommissions`, `app/Policies` y `app/Enums`. No modificar estas reglas sin autorización.
