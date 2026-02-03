<?php
session_start();

// Inicializamos el array de usuarios si no existe aún
if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [];
}

// Inicializar mensaje
$mensaje = $_SESSION['mensaje'] ?? "";
$tipo = $_SESSION['tipo'] ?? "";
unset($_SESSION['mensaje'], $_SESSION['tipo']);

// Procesar registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario'], $_POST['contraseña'])) {
    $usuario = trim($_POST['usuario']);
    $contraseña = trim($_POST['contraseña']);

    if ($usuario === "" || $contraseña === "") {
        $_SESSION['mensaje'] = "Por favor, completa todos los campos.";
        $_SESSION['tipo'] = "error";
    } else {
        // Verificar si un usuario ya existe
        $existe = false;
        foreach ($_SESSION['usuarios'] as $user) {
            if ($user['usuario'] === $usuario) {
                $existe = true;
                break;
            }
        }

        if ($existe) {
            $_SESSION['mensaje'] = "¡El usuario ya está registrado!";
            $_SESSION['tipo'] = "warning";
        } else {
            // Guardar usuario con contraseña encriptada
            $_SESSION['usuarios'][] = [
                'usuario' => $usuario,
                'contraseña' => password_hash($contraseña, PASSWORD_DEFAULT)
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
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<?php if ($mensaje): ?>
    <div class="message <?= htmlspecialchars($tipo) ?>">
        <?= htmlspecialchars($mensaje) ?>
    </div>
<?php endif; ?>
    <h1>Registro de usuario</h1>
    <form method="POST" action="">
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" required><br><br>
        <label for="contraseña">Contraseña:</label>
        <input type="password" id="contraseña" name="contraseña" required><br><br>
        <input type="submit" value="Registrar">
    </form>
    <p>¿Ya tienes cuenta? <a href="login_usuario.php">Inicia sesión aquí</a></p>
</div>
</body>
</html>
