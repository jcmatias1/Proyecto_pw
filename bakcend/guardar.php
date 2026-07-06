<?php
// Indicamos al navegador que este archivo responderá estrictamente en formato JSON
header('Content-Type: application/json; charset=utf-8');

require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nombre_real = trim($_POST['nombre_real'] ?? '');
    $apellido    = trim($_POST['apellido'] ?? '');
    $cedula      = trim($_POST['cedula'] ?? '');
    
    $username    = trim($_POST['username'] ?? '');
    $correo      = trim($_POST['correo'] ?? '');
    $contrasena  = $_POST['contrasena'] ?? '';
    $idRol       = intval($_POST['idRol'] ?? 0);
    
    if (empty($nombre_real) || empty($username) || empty($correo) || empty($contrasena)) {
        echo json_encode(['status' => 'error', 'message' => 'Por favor, llena todos los campos requeridos.']);
        exit;
    }

    $password_encriptada = password_hash($contrasena, PASSWORD_BCRYPT);

    try {
        $pdo->beginTransaction();

        // PASO 1: Insertar en persona
        $sqlPersona = "INSERT INTO persona (nombre, apellido, cedula) VALUES (?, ?, ?)";
        $stmtPersona = $pdo->prepare($sqlPersona);
        $stmtPersona->execute([$nombre_real, $apellido, $cedula]);

        // PASO 2: Obtener el ID generado
        $idPersonaGenerado = $pdo->lastInsertId();

        // PASO 3: Insertar en usuario
        $sqlUsuario = "INSERT INTO usuario (username, correo, contraseña, estado, idRol, idPersona) 
                       VALUES (?, ?, ?, 'activo', ?, ?)";
        $stmtUsuario = $pdo->prepare($sqlUsuario);
        $stmtUsuario->execute([$username, $correo, $password_encriptada, $idRol, $idPersonaGenerado]);

        $pdo->commit();
        
        // Enviamos respuesta de éxito en JSON
        echo json_encode([
            'status' => 'success', 
            'message' => '¡Registro exitoso! Los datos se guardaron correctamente.'
        ]);

    } catch (PDOException $e) {
        $pdo->rollBack();

        if ($e->getCode() == 23000) {
            echo json_encode([
                'status' => 'error', 
                'message' => 'La cédula, el nombre de usuario o el correo ya están registrados.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Error interno en la base de datos: ' . $e->getMessage()
            ]);
        }
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
}
exit;
?>