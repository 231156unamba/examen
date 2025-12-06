<?php
include 'includes/header.php';
$conn = null;
include 'includes/db_mysql.php';
$message = '';
$error = '';
// Obtener socios activos y libros disponibles
$conn = conectar();
$socios = [];
$libros = [];
$res = $conn->query("SELECT * FROM socios WHERE activo = 1");
while ($row = $res->fetch_assoc()) {
    $socios[] = $row;
}
$res2 = $conn->query("SELECT * FROM libros WHERE estado = 'Disponible'");
while ($row2 = $res2->fetch_assoc()) {
    $libros[] = $row2;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = trim($_POST['dni'] ?? '');
    $libro_id = intval($_POST['libro_id'] ?? 0);
    $fecha_inicio = date('Y-m-d');
    $fecha_max = date('Y-m-d', strtotime('+7 days'));
    if ($dni === '' || $libro_id === 0) {
        $error = 'Faltan datos obligatorios';
    } else {
        // Buscar socio
        $res_socio = $conn->query("SELECT id FROM socios WHERE dni = '$dni' AND activo = 1");
        if ($res_socio && $res_socio->num_rows > 0) {
            $socio = $res_socio->fetch_assoc();
            $socio_id = $socio['id'];
            // Contar préstamos activos
            $res_prestamos = $conn->query("SELECT COUNT(*) as total FROM prestamos WHERE socio_id = $socio_id AND devuelto = 0");
            $row_prestamos = $res_prestamos->fetch_assoc();
            if ($row_prestamos['total'] >= 3) {
                $error = 'El socio ha superado el límite de préstamos';
            } else {
                // Verificar libro disponible
                $res_libro = $conn->query("SELECT * FROM libros WHERE id = $libro_id AND estado = 'Disponible'");
                if ($res_libro && $res_libro->num_rows > 0) {
                    // Registrar préstamo
                    $stmt = $conn->prepare("INSERT INTO prestamos (socio_id, libro_id, fecha_inicio, fecha_max, devuelto) VALUES (?, ?, ?, ?, 0)");
                    $stmt->bind_param('iiss', $socio_id, $libro_id, $fecha_inicio, $fecha_max);
                    $stmt->execute();
                    // Marcar libro como prestado
                    $conn->query("UPDATE libros SET estado = 'Prestado' WHERE id = $libro_id");
                    $message = 'Préstamo registrado correctamente';
                } else {
                    $error = 'El libro no está disponible para préstamo';
                }
            }
        } else {
            $error = 'Socio no válido o sancionado.';
        }
    }
}
?>
<h2>Registrar Préstamo de Libro</h2>
<?php if ($message) echo "<div class='message'>$message</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<form method="post">
    <label for="dni">DNI del Socio:</label>
    <select name="dni" id="dni" required>
        <option value="">Seleccione...</option>
        <?php foreach ($socios as $s) {
            if ($s['activo']) {
                echo "<option value='{$s['dni']}'>{$s['dni']} - Socio {$s['num_socio']}</option>";
            }
        } ?>
    </select>
    <label for="libro_id">Libro:</label>
    <select name="libro_id" id="libro_id" required>
        <option value="">Seleccione...</option>
        <?php foreach ($libros as $l) {
            if ($l['estado'] === 'Disponible') {
                echo "<option value='{$l['id']}'>{$l['titulo']}</option>";
            }
        } ?>
    </select>
    <button type="submit">Registrar Préstamo</button>
</form>
<a href="index.php">Volver al inicio</a>
<?php
$conn->close();
include 'includes/footer.php';
?>
