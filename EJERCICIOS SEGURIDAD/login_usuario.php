<?php
session_start();

// Inicializar mensaje
$mensaje = $_SESSION['mensaje'] ?? "";
$tipo = $_SESSION['tipo'] ?? "";
unset($_SESSION['mensaje'], $_SESSION['tipo']);

// Procesar inicio de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user'], $_POST['password'])) {
    $usuario = trim($_POST['user']);
    $contraseña = trim($_POST['password']);

    if ($usuario === "" || $contraseña === "") {
        $_SESSION['mensaje'] = "Por favor completa todos los campos.";
        $_SESSION['tipo'] = "error";
    } else {
        $encontrado = false;
        $usuarioExiste = false;

        // Verificar si hay usuarios registrados
        if (isset($_SESSION['usuarios'])) {
            foreach ($_SESSION['usuarios'] as $user) {
                if ($user['usuario'] === $usuario) {
                    $usuarioExiste = true;
                    if (password_verify($contraseña, $user['contraseña'])) {
                        $encontrado = true;
                    }
                    break;
                }
            }
        }

        if ($encontrado) {
            $_SESSION['mensaje'] = "¡Sesión iniciada correctamente! ¡Hola, $usuario!";
            $_SESSION['tipo'] = "success";
        } elseif ($usuarioExiste) {
            $_SESSION['mensaje'] = "Contraseña incorrecta.";
            $_SESSION['tipo'] = "error";
        } else {
            $_SESSION['mensaje'] = "Usuario no registrado.";
            $_SESSION['tipo'] = "warning";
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
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<?php if ($mensaje): ?>
    <div class="message <?= htmlspecialchars($tipo) ?>">
        <?= htmlspecialchars($mensaje) ?>
    </div>
<?php endif; ?>

    <h1>Inicio de sesión</h1>
    <form method="POST" action="">
        <label for="user">Usuario:</label>
        <input type="text" id="user" name="user" required><br><br>
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Iniciar Sesión">
    </form>
    <p>¿No tienes cuenta? <a href="registro_usuario.php">Regístrate aquí</a></p>
</div>
</body>
</html>
