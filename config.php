<?php
/**
 * config.php
 * Actividad 0: Carga de credenciales desde .env
 * NUNCA exponer este archivo públicamente.
 */

// Ruta al archivo .env (un nivel arriba si estuviera en subcarpeta)
$envFile = __DIR__ . '/.env';

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Ignorar comentarios
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Constantes de configuración
define('JWT_SECRET_KEY', $_ENV['JWT_SECRET_KEY'] ?? 'clave_fallback_insegura');
define('DB_HOST',        $_ENV['DB_HOST']        ?? 'localhost');
define('DB_NAME',        $_ENV['DB_NAME']        ?? 'laboratorio_jwt');
define('DB_USER',        $_ENV['DB_USER']        ?? 'root');
define('DB_PASS',        $_ENV['DB_PASS']        ?? '');

/**
 * Retorna una conexión PDO a la base de datos.
 */
function getDBConnection(): PDO {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error de conexión a la base de datos: ' . $e->getMessage()]);
        exit;
    }
}
