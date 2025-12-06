<?php
include 'includes/header.php';
include 'includes/db_mysql.php';
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = trim($_POST['dni'] ?? '');
    $num_socio = trim($_POST['num_socio'] ?? '');
    $certificado = trim($_POST['certificado'] ?? '');
    if ($dni === '' || $num_socio === '' || $certificado === '') {
        $error = 'Faltan datos obligatorios';
    } else {
        $conn = conectar();
        $sql = "SELECT * FROM socios WHERE dni = '$dni'";
        $res = $conn->query($sql);
        if ($res && $res->num_rows > 0) {
            $error = 'El DNI ya está registrado';
        } else {
            $stmt = $conn->prepare("INSERT INTO socios (dni, num_socio, activo) VALUES (?, ?, 1)");
            $stmt->bind_param('ss', $dni, $num_socio);
            $stmt->execute();
            $message = 'Socio registrado correctamente. Espere la validación de la bibliotecaria.';
        }
        $conn->close();
    }
}
?>
<h2>Registro de Socio</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
    <label for="dni">DNI:</label>
    <input type="text" name="dni" id="dni" maxlength="8" required>
    <label for="num_socio">Número de Socio:</label>
    <input type="text" name="num_socio" id="num_socio" required>
    <label for="certificado">Certificado de alumno regular:</label>
    <input type="text" name="certificado" id="certificado" required>
    <button type="submit">Registrarse</button>
</form>
<a href="index.php">Volver al inicio</a>
<?php
include 'includes/footer.php';
?>
