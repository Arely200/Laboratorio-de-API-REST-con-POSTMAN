# Laboratorio API REST + JWT — UTP
**Desarrollo de Software VII | Ing. Irina Fong**

---

## Estructura del Proyecto

```
EJEMPLOTOKENS/
├── .env                  ← SECRETO (no subir a GitHub)
├── .gitignore            ← Protege .env y vendor/
├── composer.json         ← Dependencias del proyecto
├── config.php            ← Carga .env + conexión BD
├── laboratorio_jwt.sql   ← Script para crear la BD
├── register.php          ← Crear usuario admin (BCRYPT)
├── login.php             ← Login → devuelve JWT
├── index.php             ← Front Controller (switch)
├── src/
│   └── AuthService.php   ← Generación/validación JWT
└── api/
    └── products.php      ← CRUD protegido
```

---

## Instalación Paso a Paso

### 1. Copiar el proyecto a WAMP
Coloca la carpeta `EJEMPLOTOKENS` en:
```
C:\wamp64\www\EJEMPLOTOKENS\
```

### 2. Crear la base de datos
Abre **phpMyAdmin** → importa `laboratorio_jwt.sql`  
o ejecuta en la terminal MySQL:
```sql
source C:/wamp64/www/EJEMPLOTOKENS/laboratorio_jwt.sql
```

### 3. Configurar credenciales (`.env`)
Edita el archivo `.env` con tus datos reales:
```
JWT_SECRET_KEY=tu_clave_super_secreta_aqui
DB_HOST=localhost
DB_NAME=laboratorio_jwt
DB_USER=root
DB_PASS=           ← tu contraseña de MySQL
```

### 4. Instalar dependencias con Composer
Abre terminal en la carpeta raíz:
```bash
composer install
```
Esto descarga `firebase/php-jwt` a la carpeta `vendor/`.

### 5. Crear usuario admin
Abre en el navegador:
```
http://localhost/EJEMPLOTOKENS/register.php
```
Ingresa un usuario y contraseña. La contraseña se guarda con **BCRYPT**.

---

##  Pruebas con Postman (Actividad 5)

### Escenario Negativo — Sin token (debe responder 401)
```
GET http://localhost/EJEMPLOTOKENS/index.php
Headers: (ninguno)
```
**Respuesta esperada:**
```json
{ "error": "No autorizado", "mensaje": "Token JWT requerido..." }
```

---

### Escenario Positivo — Con token

**Paso 1: Obtener el token**
```
POST http://localhost/EJEMPLOTOKENS/login.php
Content-Type: application/json

{
  "username": "admin",
  "password": "tu_contraseña"
}
```
Copia el `token` de la respuesta.

---

**Paso 2: Usar el token en cada petición**
En Postman → tab **Authorization** → Type: **Bearer Token** → pega el token.

---

###  GET — Listar todos los productos
```
GET http://localhost/EJEMPLOTOKENS/index.php
Authorization: Bearer <tu_token>
```

### GET — Obtener producto por ID
```
GET http://localhost/EJEMPLOTOKENS/index.php?id=1
Authorization: Bearer <tu_token>
```

###  POST — Crear producto
```
POST http://localhost/EJEMPLOTOKENS/index.php
Authorization: Bearer <tu_token>
Content-Type: application/json

{
  "codigo": "A005",
  "producto": "Webcam HD",
  "precio": 35.00,
  "cantidad": 12
}
```
**Respuesta:** `201 Created`

### PUT — Actualizar producto
```
PUT http://localhost/EJEMPLOTOKENS/index.php
Authorization: Bearer <tu_token>
Content-Type: application/json

{
  "id": 1,
  "precio": 12.99,
  "cantidad": 20
}
```

### DELETE — Eliminar producto
```
DELETE http://localhost/EJEMPLOTOKENS/index.php
Authorization: Bearer <tu_token>
Content-Type: application/json

{ "id": 1 }
```

---

##  Actividades Completadas

| Actividad | Descripción | Archivo |
|-----------|-------------|---------|
| 0 | Blindaje de credenciales (.env + .gitignore) | `.env`, `.gitignore` |
| 1 | Clase AuthService con firebase/php-jwt | `src/AuthService.php` |
| 2 | BCRYPT: password_hash + password_verify + interfaz | `register.php`, `login.php` |
| 3 | Front Controller con switch centralizado | `index.php` |
| 4 | CRUD completo protegido por JWT | `api/products.php` |
| 5 | Pruebas Postman (escenario +/-) | Ver sección de pruebas |
