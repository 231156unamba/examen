<?php
include 'includes/header.php';
include 'includes/db_mysql.php';
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = trim($_POST['clave'] ?? '');
    $conn = conectar();
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param('s', $usuario);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if ($user['activo'] && password_verify($clave, $user['clave'])) {
            session_start();
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['rol'] = $user['rol'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Usuario deshabilitado o clave incorrecta.';
        }
    } else {
        $error = 'Usuario no encontrado.';
    }
    $conn->close();
}
?>
<h2>Iniciar sesión</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
    <label for="usuario">Usuario:</label>
    <input type="text" name="usuario" id="usuario" required>
    <label for="clave">Clave:</label>
    <input type="password" name="clave" id="clave" required>
    <button type="submit">Ingresar</button>
</form>
<a href="index.php">Volver al inicio</a>
<?php
include 'includes/footer.php';
?>
