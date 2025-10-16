<?php
// filepath: c:\xampp\htdocs\sistema-optometria\controllers\registro_usuario.php
require_once('../config/config.php');
require_once('../config/db_config.php');
require_once('../models/Usuario.php');

// Headers CORS
header('Access-Control-Allow-Origin: http://localhost:4200');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Max-Age: 3600');

// Siempre responder en JSON
header('Content-Type: application/json');

// Permitir método OPTIONS para CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener datos del usuario desde el cuerpo de la petición
    $data = json_decode(file_get_contents('php://input'), true);
    $nombre = $data['nombre'] ?? '';
    $email = $data['email'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $password = $data['password'] ?? '';

    // Validar datos básicos
    if (empty($nombre) || empty($email) || empty($telefono) || empty($password)) {
        http_response_code(400);
        echo json_encode(['error' => 'Todos los campos son obligatorios.']);
        exit;
    }

    // Crear usuario
    $usuario = new Usuario($nombre, $email, $telefono, $password);

    // Verificar si el email ya existe
    $check_stmt = $conn->prepare('SELECT id FROM usuarios WHERE email = ?');
    $check_stmt->bind_param('s', $usuario->email);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(409); // Conflict
        echo json_encode(['error' => 'El email ya está registrado.']);
        $check_stmt->close();
        $conn->close();
        exit;
    }
    $check_stmt->close();

    // Insertar en la base de datos
    try {
        $stmt = $conn->prepare('INSERT INTO usuarios (nombre, email, telefono, password) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
            throw new Exception("Error preparando la consulta: " . $conn->error);
        }
        
        $stmt->bind_param('ssss', $usuario->nombre, $usuario->email, $usuario->telefono, $usuario->password);
        if (!$stmt->execute()) {
            throw new Exception("Error ejecutando la consulta: " . $stmt->error);
        }
        
        http_response_code(201);
        echo json_encode([
            'mensaje' => 'Usuario registrado exitosamente.',
            'usuario' => [
                'id' => $stmt->insert_id,
                'nombre' => $usuario->nombre,
                'email' => $usuario->email,
                'telefono' => $usuario->telefono
            ]
        ]);
        
        $stmt->close();
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    } finally {
        $conn->close();
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido.']);
}
?>
