<?php
session_start();
include 'includes/header.php';
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];
?>
<h2>Bienvenido, <?= htmlspecialchars($usuario) ?> (<?= $rol ?>)</h2>
<?php if ($rol === 'administrador') { ?>
    <ul>
        <li><a href="admin_usuarios.php">Administrar usuarios</a></li>
        <li><a href="socios.php">Registrar socios</a></li>
        <li><a href="prestamos.php">Registrar préstamos</a></li>
        <li><a href="devoluciones.php">Registrar devoluciones</a></li>
        <li><a href="donaciones.php">Registrar donaciones</a></li>
        <li><a href="sanciones.php">Gestionar sanciones</a></li>
    </ul>
<?php } elseif ($rol === 'bibliotecario') { ?>
    <ul>
        <li><a href="socios.php">Registrar socios</a></li>
        <li><a href="prestamos.php">Registrar préstamos</a></li>
        <li><a href="devoluciones.php">Registrar devoluciones</a></li>
        <li><a href="donaciones.php">Registrar donaciones</a></li>
        <li><a href="sanciones.php">Gestionar sanciones</a></li>
    </ul>
<?php } else { ?>
    <ul>
        <li><a href="prestamos.php">Solicitar préstamo</a></li>
        <li><a href="devoluciones.php">Registrar devolución</a></li>
        <li><a href="sanciones.php">Consultar sanciones</a></li>
    </ul>
<?php } ?>
<form method="post" action="logout.php">
    <button type="submit">Cerrar sesión</button>
</form>
<?php
include 'includes/footer.php';
?>
