<?php
include "db.php";

// Crear
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    mysqli_query($conexion, "INSERT INTO asignaturas (nombre, descripcion)
    VALUES ('$nombre', '$descripcion')");
}

// Borrar lógico
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    mysqli_query($conexion, "UPDATE asignaturas SET borrado=1 WHERE id=$id");
}

// Buscar
$filtro = "";
if (isset($_GET['buscar'])) {
    $texto = $_GET['buscar'];
    $filtro = "AND (nombre LIKE '%$texto%' OR descripcion LIKE '%$texto%')";
}

$asignaturas = mysqli_query($conexion, "SELECT * FROM asignaturas WHERE borrado=0 $filtro");
?>

<h2>Asignaturas</h2>

<form method="POST">
    Nombre: <input name="nombre">
    Descripción: <input name="descripcion">
    <button name="crear">Crear</button>
</form>

<form method="GET">
    Buscar: <input name="buscar">
    <button>Filtrar</button>
</form>

<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr>

<?php while ($a = mysqli_fetch_assoc($asignaturas)) { ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= $a['nombre'] ?></td>
    <td><?= $a['descripcion'] ?></td>
    <td><a href="?borrar=<?= $a['id'] ?>">Borrar</a></td>
</tr>
<?php } ?>
</table>

