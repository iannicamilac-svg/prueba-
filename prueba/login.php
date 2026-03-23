<?php
session_start();
require 'conexion.php';

$mensaje = '';

// Lógica de Registro
if (isset($_POST['registro'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = 2; // Por defecto usuario común

    $sql = "INSERT INTO usuarios (nombre, email, password, rol_id) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([$nombre, $email, $password, $rol]);
        $mensaje = "Usuario registrado. ¡Ahora puedes iniciar sesión!";
    } catch(PDOException $e) {
        $mensaje = "Error: El email ya existe.";
    }
}

// Lógica de Login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Evitar fijación de sesión
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['nombre'] = $user['nombre'];
        $_SESSION['rol_id'] = (int)$user['rol_id'];
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Credenciales incorrectas.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login / Registro</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos extra simples para el formulario centrados */
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: var(--bg-color); }
        .auth-container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 10px; }
        button { width: 100%; padding: 10px; background-color: var(--accent-purple); color: white; border: none; border-radius: 10px; cursor: pointer; }
        .toggle-btn { background: none; color: var(--text-light); margin-top: 10px; }
    </style>
</head>
<body>
    <div class="auth-container">
        <h2>Bienvenido</h2>
        <?php if($mensaje): ?><p style="color: var(--btn-red);"><?= $mensaje ?></p><?php endif; ?>
        
        <form id="login-form" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" name="login">Iniciar Sesión</button>
            <button type="button" class="toggle-btn" onclick="toggleAuth()">¿No tienes cuenta? Regístrate</button>
        </form>

        <form id="register-form" method="POST" style="display:none;">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" name="registro">Registrarse</button>
            <button type="button" class="toggle-btn" onclick="toggleAuth()">¿Ya tienes cuenta? Inicia sesión</button>
        </form>
    </div>

    <script>
        function toggleAuth() {
            var login = document.getElementById('login-form');
            var reg = document.getElementById('register-form');
            if (login.style.display === 'none') {
                login.style.display = 'block';
                reg.style.display = 'none';
            } else {
                login.style.display = 'none';
                reg.style.display = 'block';
            }
        }
    </script>
</body>
</html>