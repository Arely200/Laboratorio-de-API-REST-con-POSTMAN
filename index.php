<?php
/**
 * index.php
 * Actividad 3: Punto de Entrada Único (Front Controller)
 * - Centraliza todas las peticiones a la API en este archivo
 * - Valida el token JWT ANTES de derivar la petición
 * - Usa switch para centralizar el enrutamiento por método HTTP
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use App\AuthService;

// Cabeceras comunes para JSON y CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Actividad 3: Validación del token ANTES de cualquier 
$authService = new AuthService(JWT_SECRET_KEY);

// ESCENARIO NEGATIVO: si no hay token → 401 automáticamente (dentro de validarToken)
// ESCENARIO POSITIVO: token válido 
$tokenPayload = $authService->validarToken();

$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        require_once __DIR__ . '/api/products.php';
        obtenerProductos();
        break;

    case 'POST':
        require_once __DIR__ . '/api/products.php';
        crearProducto();
        break;

    case 'PUT':
        require_once __DIR__ . '/api/products.php';
        actualizarProducto();
        break;

    case 'DELETE':
        require_once __DIR__ . '/api/products.php';
        eliminarProducto();
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método HTTP no permitido: ' . $metodo]);
        break;
}
