<?php
session_start();

// Inicializa un array de usuarios en la sesión si no existe
if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [];
}

// Inicializar mensaje
$mensaje = $_SESSION['mensaje'] ?? "";
$tipo = $_SESSION['tipo'] ?? "";
unset($_SESSION['mensaje'], $_SESSION['tipo']);

// Procesar registro
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if ($nombre === '' || $correo === '' || $contrasena === '') {
        $_SESSION['mensaje'] = "Todos los campos son obligatorios.";
        $_SESSION['tipo'] = "warning";
    } else {
        // Verificar si el correo ya está registrado
        $correoExiste = false;
        foreach ($_SESSION['usuarios'] as $user) {
            if ($user['correo'] === $correo) {
                $correoExiste = true;
                break;
            }
        }

        if ($correoExiste) {
            $_SESSION['mensaje'] = "¡El correo ya está registrado!";
            $_SESSION['tipo'] = "warning";
        } else {
            // Guardar usuario con contraseña encriptada
            $_SESSION['usuarios'][] = [
                'nombre' => $nombre,
                'correo' => $correo,
                'contrasena' => password_hash($contrasena, PASSWORD_DEFAULT)
            ];
            $_SESSION['mensaje'] = "¡Registro exitoso! Ahora puedes iniciar sesión.";
            $_SESSION['tipo'] = "success";
        }
    }

    // Redirigir para limpiar POST (PRG)
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario con Correo</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <h1>Formulario de Registro con correo</h1>

    <?php if ($mensaje): ?>
        <div class="message <?= htmlspecialchars($tipo) ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Correo:</label><br>
        <input type="email" name="correo" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="contrasena" required><br><br>

        <input type="submit" value="Registrarse">
    </form>
</div>
</body>
</html>
