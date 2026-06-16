<?php
/**
 * src/AuthService.php
 * Actividad 1: Construcción del Guardián
 * Centraliza la generación y validación de tokens JWT
 * usando la librería firebase/php-jwt.
 */

namespace App;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class AuthService {

    private string $secretKey;
    private string $algorithm = 'HS256';
    private int    $expiracion = 3600; // 1 hora en segundos

    public function __construct(string $secretKey) {
        $this->secretKey = $secretKey;
    }

    /**
     * Genera un token JWT para el usuario autenticado.
     *
     * @param int    $userId   ID del usuario
     * @param string $username Nombre del usuario
     * @return string          Token JWT firmado
     */
    public function generarToken(int $userId, string $username): string {
        $ahora   = time();
        $payload = [
            'iat'      => $ahora,                       // Emitido en este momento   
            'exp'      => $ahora + $this->expiracion,   // Expira en
            'sub'      => $userId,                      // Sujeto (ID usuario)
            'username' => $username,
        ];

        return JWT::encode($payload, $this->secretKey, $this->algorithm);
    }

    /**
     * Valida el token JWT recibido en el header Authorization.
     * Si es inválido o falta, responde 401 y detiene la ejecución.
     *
     * @return object Payload decodificado del token
     */
    public function validarToken(): object {
        $headers = getallheaders();

        // Buscar el header Authorization (case-insensitive)
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;

        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            http_response_code(401);
            echo json_encode([
                'error'   => 'No autorizado',
                'mensaje' => 'Token JWT requerido. Incluya: Authorization: Bearer <token>'
            ]);
            exit;
        }

        // Extraer solo el token (quitar "Bearer ")
        $token = substr($authHeader, 7);

        try {
            $decoded = JWT::decode($token, new Key($this->secretKey, $this->algorithm));
            return $decoded;
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode([
                'mensaje' => 'Token JWT requerido. Incluya: Authorization: Bearer <token>'
               
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}
