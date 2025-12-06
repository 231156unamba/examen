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
$message = '';
$error = '';
$conn = conectar();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = trim($_POST['dni'] ?? '');
    $num_socio = trim($_POST['num_socio'] ?? '');
    if ($dni === '' || $num_socio === '') {
        $error = 'Faltan datos obligatorios';
    } else {
        $sql = "SELECT * FROM socios WHERE dni = '$dni'";
        $res = $conn->query($sql);
        if ($res && $res->num_rows > 0) {
            $error = 'El DNI ya está registrado';
        } else {
            $stmt = $conn->prepare("INSERT INTO socios (dni, num_socio, activo) VALUES (?, ?, 1)");
            $stmt->bind_param('ss', $dni, $num_socio);
            $stmt->execute();
            $message = 'Socio registrado correctamente';
        }
    }
}
?>
<h2>Registrar Nuevo Socio</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
    <label for="dni">DNI:</label>
    <input type="text" name="dni" id="dni" maxlength="8" required>
    <label for="num_socio">Número de Socio:</label>
    <input type="text" name="num_socio" id="num_socio" required>
    <button type="submit">Registrar</button>
</form>
<a href="index.php">Volver al inicio</a>
<?php
$conn->close();
include 'includes/footer.php';
?>
