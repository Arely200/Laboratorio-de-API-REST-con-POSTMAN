<?php
/**
 * api/products.php
 * Actividad 4: CRUD Seguro — GET, POST, PUT, DELETE
 * 
 * Solo se llega aquí si index.php ya validó el token JWT.
 * Tabla: productos (id, codigo, producto, precio, cantidad)
 */

require_once __DIR__ . '/../config.php';

// ─── GET: Obtener todos los productos (o uno por ID) ─────────────────────────
function obtenerProductos(): void {
    try {
        $pdo = getDBConnection();

        // Si viene ?id=X, devolver solo ese producto
        if (isset($_GET['id'])) {
            $id   = (int) $_GET['id'];
            $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            $producto = $stmt->fetch();

            if (!$producto) {
                http_response_code(404);
                echo json_encode(['error' => "Producto con id=$id no encontrado"]);
                return;
            }

            http_response_code(200);
            echo json_encode(['data' => $producto]);
            return;
        }

        // Sin parámetros → traer todos
        $stmt     = $pdo->query("SELECT * FROM productos ORDER BY id ASC");
        $productos = $stmt->fetchAll();

        http_response_code(200);
        echo json_encode([
            'total' => count($productos),
            'data'  => $productos
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al obtener productos: ' . $e->getMessage()]);
    }
}

// ─── POST: Crear un nuevo producto ───────────────────────────────────────────
function crearProducto(): void {
    try {
        $body = json_decode(file_get_contents('php://input'), true);

        // Validar campos requeridos
        $campos = ['codigo', 'producto', 'precio', 'cantidad'];
        foreach ($campos as $campo) {
            if (!isset($body[$campo]) || $body[$campo] === '') {
                http_response_code(400);
                echo json_encode(['error' => "El campo '$campo' es requerido"]);
                return;
            }
        }

        $pdo = getDBConnection();

        // Verificar que el código no esté duplicado
        $stmt = $pdo->prepare("SELECT id FROM productos WHERE codigo = ?");
        $stmt->execute([$body['codigo']]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => "El código '{$body['codigo']}' ya existe"]);
            return;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO productos (codigo, producto, precio, cantidad) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            trim($body['codigo']),
            trim($body['producto']),
            (float) $body['precio'],
            (int)   $body['cantidad'],
        ]);

        $nuevoId = (int) $pdo->lastInsertId();

        http_response_code(201); // 201 Created la Api responde con el nuevo recurso creado
        echo json_encode([
            'mensaje' => 'Producto creado exitosamente',
            'id'      => $nuevoId,
            'data'    => [
                'id'       => $nuevoId,
                'codigo'   => $body['codigo'],
                'producto' => $body['producto'],
                'precio'   => (float) $body['precio'],
                'cantidad' => (int)   $body['cantidad'],
            ]
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al crear producto: ' . $e->getMessage()]);
    }
}

// ─── PUT: Actualizar un producto existente ────────────────────────────────────
function actualizarProducto(): void {
    try {
        $body = json_decode(file_get_contents('php://input'), true);

        if (!isset($body['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'El campo "id" es requerido para actualizar']);
            return;
        }

        $id  = (int) $body['id'];
        $pdo = getDBConnection();

        // Verificar que el producto existe
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        $productoActual = $stmt->fetch();

        if (!$productoActual) {
            http_response_code(404);
            echo json_encode(['error' => "Producto con id=$id no encontrado"]);
            return;
        }

        // Campos actualizables (mantener valor actual si no se envía)
        $codigo   = $body['codigo']   ?? $productoActual['codigo'];
        $producto = $body['producto'] ?? $productoActual['producto'];
        $precio   = $body['precio']   ?? $productoActual['precio'];
        $cantidad = $body['cantidad'] ?? $productoActual['cantidad'];

        $stmt = $pdo->prepare(
            "UPDATE productos SET codigo=?, producto=?, precio=?, cantidad=? WHERE id=?"
        );
        $stmt->execute([
            trim($codigo),
            trim($producto),
            (float) $precio,
            (int)   $cantidad,
            $id,
        ]);

        http_response_code(200);
        echo json_encode([
            'mensaje' => 'Producto actualizado correctamente',
            'data'    => [
                'id'       => $id,
                'codigo'   => $codigo,
                'producto' => $producto,
                'precio'   => (float) $precio,
                'cantidad' => (int)   $cantidad,
            ]
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al actualizar producto: ' . $e->getMessage()]);
    }
}

// ─── DELETE: Eliminar un producto por ID ─────────────────────────────────────
function eliminarProducto(): void {
    try {
        $body = json_decode(file_get_contents('php://input'), true);

        // Aceptar ID del body o de query string
        $id = (int) ($body['id'] ?? $_GET['id'] ?? 0);

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'El campo "id" es requerido para eliminar']);
            return;
        }

        $pdo = getDBConnection();

        // Verificar que existe
        $stmt = $pdo->prepare("SELECT id, producto FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        $producto = $stmt->fetch();

        if (!$producto) {
            http_response_code(404);
            echo json_encode(['error' => "Producto con id=$id no encontrado"]);
            return;
        }

        $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);

        http_response_code(200);
        echo json_encode([
            'mensaje'  => "Producto '{$producto['producto']}' eliminado correctamente",
            'id_eliminado' => $id
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error al eliminar producto: ' . $e->getMessage()]);
    }
}
