<?php
/**
 * register.php
 * Actividad 2: Registro de usuario admin con password_hash (BCRYPT)
 * Las contraseñas NUNCA se guardan en texto plano.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

$mensaje = '';
$tipo    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $mensaje = 'El usuario y la contraseña son obligatorios.';
        $tipo    = 'error';
    } elseif (strlen($password) < 6) {
        $mensaje = 'La contraseña debe tener al menos 6 caracteres.';
        $tipo    = 'error';
    } else {
        try {
            $pdo = getDBConnection();

            // Verificar si el usuario ya existe
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $mensaje = "El usuario '$username' ya existe.";
                $tipo    = 'error';
            } else {
                // Actividad 2: Hash de contraseña con BCRYPT
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $pdo->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
                $stmt->execute([$username, $passwordHash]);

                $mensaje = "¡Usuario '$username' registrado correctamente!";
                $tipo    = 'exito';
            }
        } catch (Exception $e) {
            $mensaje = 'Error: ' . $e->getMessage();
            $tipo    = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Admin - API JWT</title>
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<div class="card">
    <h1>Registrar Admin</h1>
    <p class="subtitulo">Laboratorio API REST con JWT — UTP</p>
    <span class="badge-bcrypt">Contraseña protegida con BCRYPT</span>

    <form method="POST">
        <label for="username">Usuario</label>
        <input type="text" id="username" name="username"
               placeholder="Ej: admin" required
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password"
               placeholder="Mínimo 6 caracteres" required>

        <button type="submit">Registrar Usuario</button>
    </form>

    <?php if ($mensaje): ?>
        <div class="alerta <?= $tipo ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="link">
        ¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a>
    </div>
</div>
</body>
</html>