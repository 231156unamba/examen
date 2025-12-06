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
// ...existing code...
?>
<h2>Registrar Devolución de Libro</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
    <label for="prestamo_id">Préstamo activo:</label>
    <select name="prestamo_id" id="prestamo_id" required>
        <option value="">Seleccione...</option>
        <?php foreach ($prestamos as $p) {
            echo "<option value='{$p['id']}'>Socio: {$p['dni']} | Libro: {$p['titulo']} | Vence: {$p['fecha_max']}</option>";
        } ?>
    </select>
    <button type="submit">Registrar Devolución</button>
</form>
<a href="index.php">Volver al inicio</a>
<?php
$conn->close();
include 'includes/footer.php';
?>
