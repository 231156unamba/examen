<?php
session_start();
include 'includes/header.php';
include 'includes/db_mysql.php';
if (!isset($_SESSION['usuario']) || !in_array($_SESSION['rol'], ['bibliotecario','administrador'])) {
    echo '<div class="error">Acceso denegado. Debe iniciar sesión como bibliotecario o administrador.</div>';
    echo '<a href="login.php">Ir a login</a>';
    include 'includes/footer.php';
    exit;
}
$conn = conectar();
$message = '';
$error = '';
$socio = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = trim($_POST['dni'] ?? '');
    $sql = "SELECT * FROM socios WHERE dni = '$dni'";
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        $socio = $res->fetch_assoc();
        if ($socio['sancion_hasta'] && $socio['sancion_hasta'] >= date('Y-m-d')) {
            $message = 'El socio está sancionado hasta ' . $socio['sancion_hasta'];
        } else {
            $message = 'El socio no tiene sanciones activas.';
        }
    } else {
        $error = 'Socio no encontrado.';
    }
}
?>
<h2>Consultar Sanciones de Socio</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
    <label for="dni">DNI del Socio:</label>
    <input type="text" name="dni" id="dni" maxlength="8" required>
    <button type="submit">Consultar</button>
</form>
<a href="index.php">Volver al inicio</a>
<?php
$conn->close();
include 'includes/footer.php';
?>
