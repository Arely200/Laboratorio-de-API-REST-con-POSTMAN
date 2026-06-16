<?php
/**
 * login.php
 * Actividad 2: Login con password_verify() + bcrypt
 * Retorna un token JWT si las credenciales son válidas.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use App\AuthService;

header('Content-Type: application/json');

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si es GET, mostrar la interfaz HTML de login
    header('Content-Type: text/html; charset=utf-8');
    mostrarInterfazLogin();
    exit;
}

// Leer JSON del body
$body    = json_decode(file_get_contents('php://input'), true);
$username = trim($body['username'] ?? '');
$password = trim($body['password'] ?? '');

// Validar campos
if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuario y contraseña son requeridos']);
    exit;
}

try {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, username, password FROM usuarios WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Actividad 2: password_verify() contra el hash BCRYPT
    if (!$user || !password_verify($password, $user['password'])) { // comparación de contraseña
        http_response_code(401);
        echo json_encode(['error' => 'Credenciales incorrectas']);
        exit;
    }

    // Generar JWT
    $authService = new AuthService(JWT_SECRET_KEY);
    $token       = $authService->generarToken((int) $user['id'], $user['username']);

    http_response_code(200);
    echo json_encode([
        'mensaje'  => 'Login exitoso',
        'token'    => $token,
        'username' => $user['username'],
        'expira'   => '1 hora'
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno: ' . $e->getMessage()]);
}

function mostrarInterfazLogin() { ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - API JWT</title>
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<div class="card card-login">
    <h1>Iniciar Sesión</h1>
    <p class="subtitulo">Laboratorio API REST con JWT — UTP</p>

    <div class="nota">
        <strong>Tip Postman:</strong> Usa <code>POST /login.php</code> con body JSON
        para obtener el token. Luego úsalo como <code>Bearer Token</code>.
    </div>

    <label for="username">Usuario</label>
    <input type="text" id="username" placeholder="admin">

    <label for="password">Contraseña</label>
    <input type="password" id="password" placeholder="••••••">

    <button id="btnLogin" onclick="login()">Iniciar Sesión</button>

    <div id="resultado"></div>

    <div class="link">
        ¿No tienes cuenta? <a href="register.php">Registrarse</a>
    </div>
</div>

<script>
async function login() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const btn = document.getElementById('btnLogin');
    const resultado = document.getElementById('resultado');

    if (!username || !password) {
        mostrar('error', 'Completa todos los campos.');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Verificando...';

    try {
        const resp = await fetch('login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        });

        const data = await resp.json();

        if (resp.ok) {
            mostrar('exito', `
                 ${data.mensaje} — Bienvenido, <strong>${data.username}</strong><br>
                <small>Token válido por: ${data.expira}</small>
                <div class="token-box">${data.token}</div>
                <small style="color:#666;margin-top:6px;display:block">
                    Copia este token → úsalo en Postman como Authorization: Bearer &lt;token&gt;
                </small>
            `);
        } else {
            mostrar('error', ` ${data.error}`);
        }
    } catch (e) {
        mostrar('error', ' Error de red: ' + e.message);
    }

    btn.disabled = false;
    btn.textContent = 'Iniciar Sesión';
}

function mostrar(tipo, html) {
    const el = document.getElementById('resultado');
    el.className = tipo;
    el.innerHTML = html;
    el.style.display = 'block';
}

// Enter para hacer login
document.addEventListener('keydown', e => {
    if (e.key === 'Enter') login();
});
</script>
</body>
</html>
<?php }