# Diagrama Entidad-Relación (ER)

## Modelo Conceptual

```
┌─────────────────────────────────────────────────────────────┐
│                    SISTEMA DE PRÉSTAMOS                      │
└─────────────────────────────────────────────────────────────┘

┌──────────────────────┐
│      CLIENTES         │
├──────────────────────┤
│ PK │ id              │
│    │ dni (UNIQUE)    │
│    │ nombre          │
│    │ apellido        │
│    │ telefono        │
│    │ email           │
│    │ direccion       │
│    │ fecha_registro  │
│    │ estado          │
└──────────────────────┘
         │
         │ 1
         │
         │ tiene
         │
         │ N
         ▼
┌──────────────────────┐
│     PRÉSTAMOS         │
├──────────────────────┤
│ PK │ id              │
│ FK │ cliente_id      │──┐
│    │ monto           │  │
│    │ tasa_interes    │  │
│    │ plazo_meses     │  │
│    │ fecha_prestamo  │  │
│    │ fecha_vencimiento│ │
│    │ estado          │  │
│    │ descripcion     │  │
│    │ fecha_registro  │  │
└──────────────────────┘  │
         │                │
         │ 1              │
         │                │
         │ tiene          │
         │                │
         │ N              │
         ▼                │
┌──────────────────────┐ │
│       PAGOS           │ │
├──────────────────────┤ │
│ PK │ id              │ │
│ FK │ prestamo_id     │◄┘
│    │ monto_pago      │
│    │ fecha_pago      │
│    │ tipo_pago       │
│    │ numero_cuota    │
│    │ observaciones   │
│    │ fecha_registro  │
└──────────────────────┘
```

## Descripción de Relaciones

### Relación: CLIENTES → PRÉSTAMOS
- **Tipo**: Uno a Muchos (1:N)
- **Cardinalidad**: Un cliente puede tener múltiples préstamos
- **Restricción**: `ON DELETE RESTRICT` - No se puede eliminar un cliente que tenga préstamos asociados
- **Justificación**: Mantiene la integridad referencial y el historial de préstamos

### Relación: PRÉSTAMOS → PAGOS
- **Tipo**: Uno a Muchos (1:N)
- **Cardinalidad**: Un préstamo puede tener múltiples pagos
- **Restricción**: `ON DELETE CASCADE` - Si se elimina un préstamo, se eliminan automáticamente sus pagos
- **Justificación**: Los pagos no tienen sentido sin el préstamo asociado

## Atributos Clave

### Clientes
- **Clave Primaria**: `id` (AUTO_INCREMENT)
- **Clave Única**: `dni` (Documento Nacional de Identidad)
- **Índices**: 
  - `idx_dni`: Búsqueda rápida por DNI
  - `idx_nombre`: Búsqueda por nombre y apellido

### Préstamos
- **Clave Primaria**: `id` (AUTO_INCREMENT)
- **Clave Foránea**: `cliente_id` → `clientes.id`
- **Índices**:
  - `idx_cliente`: Búsqueda de préstamos por cliente
  - `idx_estado`: Filtrado por estado
  - `idx_fecha_vencimiento`: Búsqueda de préstamos próximos a vencer

### Pagos
- **Clave Primaria**: `id` (AUTO_INCREMENT)
- **Clave Foránea**: `prestamo_id` → `prestamos.id`
- **Índices**:
  - `idx_prestamo`: Búsqueda de pagos por préstamo
  - `idx_fecha_pago`: Ordenamiento por fecha de pago

## Tipos de Datos y Restricciones

### Estados Enum

**clientes.estado**:
- `activo`: Cliente activo en el sistema
- `inactivo`: Cliente desactivado (no se pueden crear nuevos préstamos)

**prestamos.estado**:
- `pendiente`: Préstamo aprobado pero aún no desembolsado
- `vigente`: Préstamo activo y en proceso de pago
- `pagado`: Préstamo completamente pagado
- `vencido`: Préstamo con fecha de vencimiento pasada y saldo pendiente
- `cancelado`: Préstamo cancelado antes de su vencimiento

**pagos.tipo_pago**:
- `cuota`: Pago de cuota regular
- `abono`: Pago parcial adicional
- `pago_total`: Pago completo del préstamo

## Integridad Referencial

1. **Restricción de Cliente**: No se puede crear un préstamo sin un cliente válido
2. **Restricción de Eliminación de Cliente**: No se puede eliminar un cliente con préstamos activos
3. **Cascada de Pagos**: Al eliminar un préstamo, se eliminan automáticamente todos sus pagos
4. **Valores Únicos**: El DNI de cada cliente debe ser único en el sistema

## Consultas Importantes

### Cálculo de Saldo Pendiente
```sql
SELECT 
    p.id,
    p.monto,
    COALESCE(SUM(pa.monto_pago), 0) as monto_pagado,
    (p.monto - COALESCE(SUM(pa.monto_pago), 0)) as saldo_pendiente
FROM prestamos p
LEFT JOIN pagos pa ON p.id = pa.prestamo_id
GROUP BY p.id;
```

### Préstamos por Cliente
```sql
SELECT 
    c.nombre,
    c.apellido,
    COUNT(p.id) as total_prestamos,
    SUM(p.monto) as monto_total
FROM clientes c
LEFT JOIN prestamos p ON c.id = p.cliente_id
GROUP BY c.id;
```

### Historial de Pagos de un Préstamo
```sql
SELECT 
    pa.*,
    p.monto as monto_prestamo
FROM pagos pa
INNER JOIN prestamos p ON pa.prestamo_id = p.id
WHERE pa.prestamo_id = ?
ORDER BY pa.fecha_pago DESC;
```

