<?php

declare(strict_types=1);

function init_demo_data(): void
{
    if (isset($_SESSION['data'])) {
        return;
    }

    $_SESSION['data'] = [
        'categorias' => [
            ['categoria_id' => 1, 'nombre' => 'Equipos Industriales'],
            ['categoria_id' => 2, 'nombre' => 'Herramientas'],
            ['categoria_id' => 3, 'nombre' => 'Tecnologia'],
        ],
        'productos' => [
            ['producto_id' => 1, 'nombre' => 'Compresor Atlas', 'categoria_id' => 1, 'precio' => 1850.00],
            ['producto_id' => 2, 'nombre' => 'Taladro Pro', 'categoria_id' => 2, 'precio' => 120.50],
            ['producto_id' => 3, 'nombre' => 'Sensor IoT', 'categoria_id' => 3, 'precio' => 320.00],
        ],
        'almacenes' => [
            ['almacen_id' => 1, 'nombre' => 'Central'],
            ['almacen_id' => 2, 'nombre' => 'Zona Norte'],
        ],
        'stock' => [
            ['stock_id' => 1, 'producto_id' => 1, 'almacen_id' => 1, 'cantidad' => 15],
            ['stock_id' => 2, 'producto_id' => 2, 'almacen_id' => 2, 'cantidad' => 42],
        ],
        'clientes' => [
            ['cliente_id' => 1, 'nombre' => 'Inversiones Lima', 'telefono' => '999-111-222'],
            ['cliente_id' => 2, 'nombre' => 'Comercial Norte', 'telefono' => '999-444-555'],
        ],
        'empleados' => [
            ['empleado_id' => 1, 'nombre' => 'Ana Perez', 'cargo' => 'Supervisor'],
            ['empleado_id' => 2, 'nombre' => 'Luis Torres', 'cargo' => 'Tecnico'],
        ],
        'ventas' => [
            ['venta_id' => 1, 'cliente_id' => 1, 'empleado_id' => 1, 'fecha' => '2024-07-20'],
            ['venta_id' => 2, 'cliente_id' => 2, 'empleado_id' => 2, 'fecha' => '2024-07-21'],
        ],
        'detalle_ventas' => [
            ['detalle_id' => 1, 'venta_id' => 1, 'producto_id' => 1, 'cantidad' => 1],
            ['detalle_id' => 2, 'venta_id' => 2, 'producto_id' => 2, 'cantidad' => 3],
        ],
        'pagos' => [
            ['pago_id' => 1, 'venta_id' => 1, 'monto' => 1850.00, 'metodo' => 'Transferencia'],
            ['pago_id' => 2, 'venta_id' => 2, 'monto' => 361.50, 'metodo' => 'Tarjeta'],
        ],
        'mantenimiento_equipos' => [
            ['mantenimiento_id' => 1, 'producto_id' => 1, 'fecha' => '2024-08-01', 'descripcion' => 'Cambio de filtros y revision general.'],
            ['mantenimiento_id' => 2, 'producto_id' => 3, 'fecha' => '2024-08-02', 'descripcion' => 'Actualizacion de firmware y calibracion.'],
        ],
        'proveedores' => [
            ['proveedor_id' => 1, 'nombre' => 'Suministros Global'],
            ['proveedor_id' => 2, 'nombre' => 'TechParts Peru'],
        ],
        'compras' => [
            ['compra_id' => 1, 'proveedor_id' => 1, 'fecha' => '2024-07-15'],
            ['compra_id' => 2, 'proveedor_id' => 2, 'fecha' => '2024-07-18'],
        ],
    ];
}

function get_modules(): array
{
    return [
        'categorias' => [
            'label' => 'Categorias',
            'primary_key' => 'categoria_id',
            'fields' => [
                'nombre' => ['label' => 'Nombre', 'type' => 'text'],
            ],
        ],
        'productos' => [
            'label' => 'Productos',
            'primary_key' => 'producto_id',
            'fields' => [
                'nombre' => ['label' => 'Nombre', 'type' => 'text'],
                'categoria_id' => ['label' => 'Categoria', 'type' => 'relation', 'relation' => 'categorias', 'display' => 'nombre'],
                'precio' => ['label' => 'Precio', 'type' => 'number', 'step' => '0.01'],
            ],
        ],
        'almacenes' => [
            'label' => 'Almacenes',
            'primary_key' => 'almacen_id',
            'fields' => [
                'nombre' => ['label' => 'Nombre', 'type' => 'text'],
            ],
        ],
        'stock' => [
            'label' => 'Stock',
            'primary_key' => 'stock_id',
            'fields' => [
                'producto_id' => ['label' => 'Producto', 'type' => 'relation', 'relation' => 'productos', 'display' => 'nombre'],
                'almacen_id' => ['label' => 'Almacen', 'type' => 'relation', 'relation' => 'almacenes', 'display' => 'nombre'],
                'cantidad' => ['label' => 'Cantidad', 'type' => 'number'],
            ],
        ],
        'clientes' => [
            'label' => 'Clientes',
            'primary_key' => 'cliente_id',
            'fields' => [
                'nombre' => ['label' => 'Nombre', 'type' => 'text'],
                'telefono' => ['label' => 'Telefono', 'type' => 'text'],
            ],
        ],
        'empleados' => [
            'label' => 'Empleados',
            'primary_key' => 'empleado_id',
            'fields' => [
                'nombre' => ['label' => 'Nombre', 'type' => 'text'],
                'cargo' => ['label' => 'Cargo', 'type' => 'text'],
            ],
        ],
        'ventas' => [
            'label' => 'Ventas',
            'primary_key' => 'venta_id',
            'fields' => [
                'cliente_id' => ['label' => 'Cliente', 'type' => 'relation', 'relation' => 'clientes', 'display' => 'nombre'],
                'empleado_id' => ['label' => 'Empleado', 'type' => 'relation', 'relation' => 'empleados', 'display' => 'nombre'],
                'fecha' => ['label' => 'Fecha', 'type' => 'date'],
            ],
        ],
        'detalle_ventas' => [
            'label' => 'Detalle de ventas',
            'primary_key' => 'detalle_id',
            'fields' => [
                'venta_id' => ['label' => 'Venta', 'type' => 'relation', 'relation' => 'ventas', 'display' => 'venta_id'],
                'producto_id' => ['label' => 'Producto', 'type' => 'relation', 'relation' => 'productos', 'display' => 'nombre'],
                'cantidad' => ['label' => 'Cantidad', 'type' => 'number'],
            ],
        ],
        'pagos' => [
            'label' => 'Pagos',
            'primary_key' => 'pago_id',
            'fields' => [
                'venta_id' => ['label' => 'Venta', 'type' => 'relation', 'relation' => 'ventas', 'display' => 'venta_id'],
                'monto' => ['label' => 'Monto', 'type' => 'number', 'step' => '0.01'],
                'metodo' => ['label' => 'Metodo', 'type' => 'text'],
            ],
        ],
        'mantenimiento_equipos' => [
            'label' => 'Mantenimiento',
            'primary_key' => 'mantenimiento_id',
            'fields' => [
                'producto_id' => ['label' => 'Producto', 'type' => 'relation', 'relation' => 'productos', 'display' => 'nombre'],
                'fecha' => ['label' => 'Fecha', 'type' => 'date'],
                'descripcion' => ['label' => 'Descripcion', 'type' => 'textarea'],
            ],
        ],
        'proveedores' => [
            'label' => 'Proveedores',
            'primary_key' => 'proveedor_id',
            'fields' => [
                'nombre' => ['label' => 'Nombre', 'type' => 'text'],
            ],
        ],
        'compras' => [
            'label' => 'Compras',
            'primary_key' => 'compra_id',
            'fields' => [
                'proveedor_id' => ['label' => 'Proveedor', 'type' => 'relation', 'relation' => 'proveedores', 'display' => 'nombre'],
                'fecha' => ['label' => 'Fecha', 'type' => 'date'],
            ],
        ],
    ];
}

function get_records(string $module): array
{
    return $_SESSION['data'][$module] ?? [];
}

function save_records(string $module, array $records): void
{
    $_SESSION['data'][$module] = array_values($records);
}

function get_next_id(string $module, string $primaryKey): int
{
    $records = get_records($module);
    $ids = array_column($records, $primaryKey);
    return empty($ids) ? 1 : (max($ids) + 1);
}

function get_relation_options(string $relation, string $displayField): array
{
    $options = [];
    foreach (get_records($relation) as $record) {
        $options[$record[array_key_first($record)]] = $record[$displayField] ?? 'N/A';
    }
    return $options;
}

function map_relation_label(string $relation, string $displayField, ?int $id): string
{
    if ($id === null) {
        return 'Sin asignar';
    }

    foreach (get_records($relation) as $record) {
        $primaryKey = array_key_first($record);
        if ((int) $record[$primaryKey] === $id) {
            return $record[$displayField] ?? (string) $id;
        }
    }

    return (string) $id;
}
