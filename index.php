<?php

declare(strict_types=1);

session_start();

$config = require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';

init_demo_data();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$modules = get_modules();
$moduleKey = $_GET['module'] ?? 'dashboard';
$activeModule = $modules[$moduleKey] ?? null;

if ($activeModule && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $primaryKey = $activeModule['primary_key'];
    $records = get_records($moduleKey);

    if ($action === 'create') {
        $newId = get_next_id($moduleKey, $primaryKey);
        $record = [$primaryKey => $newId];
        foreach ($activeModule['fields'] as $field => $meta) {
            $record[$field] = $_POST[$field] ?? '';
        }
        $records[] = $record;
        save_records($moduleKey, $records);
    }

    if ($action === 'update') {
        $id = (int) ($_POST[$primaryKey] ?? 0);
        foreach ($records as &$record) {
            if ((int) $record[$primaryKey] === $id) {
                foreach ($activeModule['fields'] as $field => $meta) {
                    $record[$field] = $_POST[$field] ?? '';
                }
            }
        }
        unset($record);
        save_records($moduleKey, $records);
    }

    if ($action === 'delete') {
        $id = (int) ($_POST[$primaryKey] ?? 0);
        $records = array_filter(
            $records,
            static fn (array $record): bool => (int) $record[$primaryKey] !== $id
        );
        save_records($moduleKey, $records);
    }

    header('Location: index.php?module=' . urlencode($moduleKey));
    exit;
}

$editId = $activeModule ? (int) ($_GET['edit'] ?? 0) : 0;
$editRecord = null;
if ($activeModule && $editId) {
    foreach (get_records($moduleKey) as $record) {
        if ((int) $record[$activeModule['primary_key']] === $editId) {
            $editRecord = $record;
            break;
        }
    }
}

function format_value(string $moduleKey, string $field, array $meta, $value): string
{
    if ($meta['type'] === 'relation') {
        return map_relation_label($meta['relation'], $meta['display'], $value !== '' ? (int) $value : null);
    }

    if ($meta['type'] === 'number' && $value !== '') {
        return number_format((float) $value, 2, '.', ',');
    }

    return (string) $value;
}

$stats = [
    'equipos' => count(get_records('productos')),
    'mantenimientos' => count(get_records('mantenimiento_equipos')),
    'stock' => array_sum(array_column(get_records('stock'), 'cantidad')),
    'ventas' => count(get_records('ventas')),
];

?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($config['app']['name']) ?> | Panel</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <span class="brand__logo">GA</span>
            <div>
                <h1>Gestion Admin</h1>
                <p>Sistema de mantenimiento</p>
            </div>
        </div>
        <nav class="menu">
            <a class="menu__link <?= $moduleKey === 'dashboard' ? 'active' : '' ?>" href="index.php">
                <span>Dashboard</span>
            </a>
            <?php foreach ($modules as $key => $module): ?>
                <a class="menu__link <?= $moduleKey === $key ? 'active' : '' ?>" href="index.php?module=<?= urlencode($key) ?>">
                    <span><?= htmlspecialchars($module['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar__footer">
            <p>Usuario: <?= htmlspecialchars($_SESSION['user']['name']) ?></p>
            <a class="logout" href="logout.php">Cerrar sesion</a>
        </div>
    </aside>
    <main class="main">
        <header class="header">
            <div>
                <h2><?= $moduleKey === 'dashboard' ? 'Panel general' : htmlspecialchars($activeModule['label']) ?></h2>
                <p>Seguimiento de operaciones y mantenimiento.</p>
            </div>
            <div class="header__actions">
                <button class="pill">Estado: Operativo</button>
                <button class="pill pill--primary">Alerta: 2 pendientes</button>
            </div>
        </header>

        <?php if ($moduleKey === 'dashboard'): ?>
            <section class="grid cards">
                <article class="card">
                    <h3>Equipos registrados</h3>
                    <p class="metric"><?= $stats['equipos'] ?></p>
                    <span>Activos en inventario</span>
                </article>
                <article class="card">
                    <h3>Mantenimientos</h3>
                    <p class="metric"><?= $stats['mantenimientos'] ?></p>
                    <span>Programados este mes</span>
                </article>
                <article class="card">
                    <h3>Stock total</h3>
                    <p class="metric"><?= $stats['stock'] ?></p>
                    <span>Unidades disponibles</span>
                </article>
                <article class="card">
                    <h3>Ventas</h3>
                    <p class="metric"><?= $stats['ventas'] ?></p>
                    <span>Operaciones recientes</span>
                </article>
            </section>

            <section class="grid analytics">
                <article class="panel">
                    <header>
                        <h3>Inventario por categoria</h3>
                        <span class="muted">Actualizado hoy</span>
                    </header>
                    <div class="chart">
                        <div class="chart__ring"></div>
                        <ul>
                            <?php foreach (get_records('categorias') as $categoria): ?>
                                <li>
                                    <span><?= htmlspecialchars($categoria['nombre']) ?></span>
                                    <strong><?= rand(10, 40) ?>%</strong>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>
                <article class="panel">
                    <header>
                        <h3>Ordenes de mantenimiento</h3>
                        <span class="muted">Ultimos 7 dias</span>
                    </header>
                    <div class="timeline">
                        <?php foreach (get_records('mantenimiento_equipos') as $registro): ?>
                            <div class="timeline__item">
                                <div>
                                    <strong><?= map_relation_label('productos', 'nombre', (int) $registro['producto_id']) ?></strong>
                                    <p><?= htmlspecialchars($registro['descripcion']) ?></p>
                                </div>
                                <span><?= htmlspecialchars($registro['fecha']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </article>
                <article class="panel">
                    <header>
                        <h3>Actividad por modulo</h3>
                        <span class="muted">Semanal</span>
                    </header>
                    <div class="bars">
                        <?php foreach ($modules as $key => $module): ?>
                            <div class="bars__item">
                                <span><?= htmlspecialchars($module['label']) ?></span>
                                <div class="bars__track">
                                    <div class="bars__fill" style="width: <?= rand(20, 90) ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </article>
            </section>
        <?php elseif ($activeModule): ?>
            <section class="grid form-section">
                <article class="panel">
                    <header>
                        <h3><?= $editRecord ? 'Editar registro' : 'Nuevo registro' ?></h3>
                        <span class="muted">Modulo <?= htmlspecialchars($activeModule['label']) ?></span>
                    </header>
                    <form method="post" class="form">
                        <input type="hidden" name="action" value="<?= $editRecord ? 'update' : 'create' ?>">
                        <input type="hidden" name="<?= htmlspecialchars($activeModule['primary_key']) ?>" value="<?= $editRecord[$activeModule['primary_key']] ?? '' ?>">
                        <?php foreach ($activeModule['fields'] as $field => $meta): ?>
                            <label>
                                <span><?= htmlspecialchars($meta['label']) ?></span>
                                <?php if ($meta['type'] === 'textarea'): ?>
                                    <textarea name="<?= htmlspecialchars($field) ?>" rows="3" required><?= htmlspecialchars($editRecord[$field] ?? '') ?></textarea>
                                <?php elseif ($meta['type'] === 'relation'): ?>
                                    <select name="<?= htmlspecialchars($field) ?>" required>
                                        <option value="">Selecciona</option>
                                        <?php foreach (get_relation_options($meta['relation'], $meta['display']) as $optionId => $label): ?>
                                            <option value="<?= htmlspecialchars((string) $optionId) ?>" <?= ($editRecord[$field] ?? '') == $optionId ? 'selected' : '' ?>>
                                                <?= htmlspecialchars((string) $label) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php else: ?>
                                    <input
                                        type="<?= htmlspecialchars($meta['type']) ?>"
                                        name="<?= htmlspecialchars($field) ?>"
                                        step="<?= htmlspecialchars($meta['step'] ?? '1') ?>"
                                        value="<?= htmlspecialchars($editRecord[$field] ?? '') ?>"
                                        required
                                    >
                                <?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                        <div class="form__actions">
                            <button class="pill pill--primary" type="submit"><?= $editRecord ? 'Actualizar' : 'Guardar' ?></button>
                            <?php if ($editRecord): ?>
                                <a class="pill" href="index.php?module=<?= urlencode($moduleKey) ?>">Cancelar</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </article>
                <article class="panel">
                    <header>
                        <h3>Registros</h3>
                        <span class="muted">Total: <?= count(get_records($moduleKey)) ?></span>
                    </header>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                            <tr>
                                <th><?= htmlspecialchars($activeModule['primary_key']) ?></th>
                                <?php foreach ($activeModule['fields'] as $field => $meta): ?>
                                    <th><?= htmlspecialchars($meta['label']) ?></th>
                                <?php endforeach; ?>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach (get_records($moduleKey) as $record): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string) $record[$activeModule['primary_key']]) ?></td>
                                    <?php foreach ($activeModule['fields'] as $field => $meta): ?>
                                        <td><?= htmlspecialchars(format_value($moduleKey, $field, $meta, $record[$field] ?? '')) ?></td>
                                    <?php endforeach; ?>
                                    <td>
                                        <div class="table__actions">
                                            <a class="pill" href="index.php?module=<?= urlencode($moduleKey) ?>&edit=<?= (int) $record[$activeModule['primary_key']] ?>">Editar</a>
                                            <form method="post" onsubmit="return confirm('Eliminar registro?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="<?= htmlspecialchars($activeModule['primary_key']) ?>" value="<?= htmlspecialchars((string) $record[$activeModule['primary_key']]) ?>">
                                                <button type="submit" class="pill pill--danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>
        <?php else: ?>
            <section class="panel empty">
                <h3>Modulo no encontrado</h3>
            </section>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
