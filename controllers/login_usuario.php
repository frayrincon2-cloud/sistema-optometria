<?php
// filepath: c:\xampp\htdocs\sistema-optometria\controllers\login_usuario.php
require_once('../config/config.php');
require_once('../config/db_config.php');
require_once('../models/Usuario.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['error' => 'Email y contraseña son obligatorios.']);
        exit;
    }

    $stmt = $conn->prepare('SELECT id, nombre, email, telefono, password FROM usuarios WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();
        if (password_verify($password, $usuario['password'])) {
            unset($usuario['password']); // No enviar la contraseña
            http_response_code(200);
            echo json_encode(['usuario' => $usuario, 'mensaje' => 'Inicio de sesión exitoso.']);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Contraseña incorrecta.']);
        }
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Usuario no encontrado.']);
    }
    $stmt->close();
    $conn->close();
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido.']);
}
?>
