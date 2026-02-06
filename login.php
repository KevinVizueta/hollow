<?php

declare(strict_types=1);

session_start();

$config = require __DIR__ . '/includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['user'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($user === 'admin' && $password === 'admin123') {
        $_SESSION['user'] = [
            'name' => 'Administrador',
            'role' => 'Supervisor',
        ];
        header('Location: index.php');
        exit;
    }

    $error = 'Credenciales incorrectas. Usa admin / admin123.';
}

?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($config['app']['name']) ?> | Login</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="login">
<div class="login__panel">
    <div class="login__brand">
        <span>GA</span>
        <div>
            <h1>Gestion Admin</h1>
            <p>Acceso al sistema de mantenimiento</p>
        </div>
    </div>
    <h2>Bienvenido</h2>
    <p class="muted">Ingresa para administrar inventario, mantenimiento y ventas.</p>
    <?php if ($error): ?>
        <div class="alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" class="form">
        <label>
            <span>Usuario</span>
            <input type="text" name="user" placeholder="admin" required>
        </label>
        <label>
            <span>Contrasena</span>
            <input type="password" name="password" placeholder="admin123" required>
        </label>
        <button type="submit" class="pill pill--primary">Ingresar</button>
    </form>
    <div class="login__footer">
        <span>Demo: admin / admin123</span>
    </div>
</div>
</body>
</html>
