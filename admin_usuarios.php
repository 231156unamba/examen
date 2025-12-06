<?php
session_start();
include 'includes/header.php';
include 'includes/db_mysql.php';
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'administrador') {
    echo '<div class="error">Acceso denegado. Debe iniciar sesión como administrador.</div>';
    echo '<a href="login.php">Ir a login</a>';
    include 'includes/footer.php';
    exit;
}
$conn = conectar();
$message = '';
$error = '';
// ...existing code...
?>
<h2>Administración de Usuarios</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<h3>Crear nuevo usuario</h3>
<form method="post">
    <label for="usuario">Usuario:</label>
    <input type="text" name="usuario" id="usuario" required>
    <label for="clave">Clave:</label>
    <input type="password" name="clave" id="clave" required>
    <label for="rol">Rol:</label>
    <select name="rol" id="rol" required>
        <option value="">Seleccione...</option>
        <option value="administrador">Administrador</option>
        <option value="bibliotecario">Bibliotecario</option>
    </select>
    <button type="submit" name="crear">Crear usuario</button>
</form>
<h3>Lista de usuarios</h3>
<table border="1" cellpadding="5">
    <tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Activo</th><th>Acción</th></tr>
    <?php foreach ($usuarios as $u) { ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['usuario']) ?></td>
        <td><?= $u['rol'] ?></td>
        <td><?= $u['activo'] ? 'Sí' : 'No' ?></td>
        <td>
            <form method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <input type="hidden" name="nuevo_estado" value="<?= $u['activo'] ? 0 : 1 ?>">
                <button type="submit" name="cambiar_estado">
                    <?= $u['activo'] ? 'Deshabilitar' : 'Habilitar' ?>
                </button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<a href="index.php">Volver al inicio</a>
<?php
$conn->close();
include 'includes/footer.php';
?>
