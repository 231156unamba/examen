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
<h2>Registrar Libro Donado</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
    <label for="titulo">Título del libro:</label>
    <input type="text" name="titulo" id="titulo" required>
    <label for="categoria">Categoría:</label>
    <select name="categoria" id="categoria" required>
        <option value="">Seleccione...</option>
        <?php foreach ($categorias as $cat) {
            echo "<option value='$cat'>$cat</option>";
        } ?>
    </select>
    <label for="donante">Nombre del donante (opcional):</label>
    <input type="text" name="donante" id="donante">
    <button type="submit">Registrar Donación</button>
</form>
<a href="index.php">Volver al inicio</a>
<?php
$conn->close();
include 'includes/footer.php';
?>
