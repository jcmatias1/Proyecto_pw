<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Datos de la tabla Persona
    $nombre_real = trim($_POST['nombre_real']);
    $apellido    = trim($_POST['apellido']);
    $cedula      = trim($_POST['cedula']);
    
    // Datos de la tabla Usuario
    $username    = trim($_POST['username']);
    $correo      = trim($_POST['correo']);
    $contrasena  = $_POST['contrasena'];
    $idRol       = intval($_POST['idRol']);
    
    // Encriptamos la contraseña
    $password_encriptada = password_hash($contrasena, PASSWORD_BCRYPT);

    try {
        // Iniciamos una transacción para asegurar que se guarden ambas tablas o ninguna
        $pdo->beginTransaction();

        // PASO 1: Insertar en la tabla 'persona'
        $sqlPersona = "INSERT INTO persona (nombre, apellido, cedula) VALUES (?, ?, ?)";
        $stmtPersona = $pdo->prepare($sqlPersona);
        $stmtPersona->execute([$nombre_real, $apellido, $cedula]);

        // PASO 2: Obtener el idPersona que se acaba de generar automáticamente
        $idPersonaGenerado = $pdo->lastInsertId();

        // PASO 3: Insertar en la tabla 'usuario' vinculando el idPersona de arriba
        $sqlUsuario = "INSERT INTO usuario (username, correo, contraseña, estado, idRol, idPersona) 
                       VALUES (?, ?, ?, 'activo', ?, ?)";
        $stmtUsuario = $pdo->prepare($sqlUsuario);
        $stmtUsuario->execute([$username, $correo, $password_encriptada, $idRol, $idPersonaGenerado]);

        // Si los dos inserts funcionaron sin errores, guardamos los cambios definitivamente
        $pdo->commit();
        
        echo "<h3>¡Registro exitoso! La persona y su cuenta de usuario han sido creadas.</h3>";
        echo "<a href='.../frontend/registro.html'>Volver al formulario</a>";

    } catch (PDOException $e) {
        // Si algo falló en cualquier paso, deshacemos todos los cambios
        $pdo->rollBack();

        // Evaluamos si el error es por campos duplicados (UNIQUE) como cédula, correo o username
        if ($e->getCode() == 23000) {
            echo "<h3>Error: La cédula, el nombre de usuario o el correo ya existen en el sistema.</h3>";
        } else {
            echo "<h3>Error al guardar los datos:</h3> " . $e->getMessage();
        }
        echo "<a href='../frontend/registro.html'>Intentarlo de nuevo</a>";
    }

} else {
    // Cambia los enlaces HTML de error o éxito dentro de guardar.php:
	echo "<a href='../frontend/registro.html'>Volver al formulario</a>";

	// Y cambia la redirección del final del archivo:
	header('Location: ../frontend/registro.html');
    exit;
}
?>