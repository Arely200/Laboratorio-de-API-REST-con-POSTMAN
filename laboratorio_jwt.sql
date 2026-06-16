

CREATE DATABASE IF NOT EXISTS laboratorio_jwt
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE laboratorio_jwt;

-- Tabla de usuarios (para login con JWT)
CREATE TABLE IF NOT EXISTS usuarios (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL COMMENT 'Hash BCRYPT — nunca texto plano',
    creado_en  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla de productos (recurso protegido por JWT)
CREATE TABLE IF NOT EXISTS productos (
    id        INT            AUTO_INCREMENT PRIMARY KEY,
    codigo    VARCHAR(20)    NOT NULL UNIQUE,
    producto  VARCHAR(100)   NOT NULL,
    precio    DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    cantidad  INT            NOT NULL DEFAULT 0,
    creado_en TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Datos de prueba (productos de ejemplo)
INSERT INTO productos (codigo, producto, precio, cantidad) VALUES
    ('A001', 'Mouse óptico',       10.50,  5),
    ('A002', 'Teclado USB',        25.99, 10),
    ('A003', 'Monitor 24"',       199.00,  3),
    ('A004', 'Auriculares Gamer',  45.00,  8);