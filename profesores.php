<?php
include "db.php";

// Crear
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $especialidad = $_POST['especialidad'];

    mysqli_query($conexion, "INSERT INTO profesores (nombre, apellidos, especialidad)
    VALUES ('$nombre','$apellidos','$especialidad')");
}

// Borrar lógico
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    mysqli_query($conexion, "UPDATE profesores SET borrado=1 WHERE id=$id");
}

// Buscar
$filtro = "";
if (isset($_GET['buscar'])) {
    $texto = $_GET['buscar'];
    $filtro = "AND (nombre LIKE '%$texto%' OR apellidos LIKE '%$texto%' OR especialidad LIKE '%$texto%')";
}

$profesores = mysqli_query($conexion, "SELECT * FROM profesores WHERE borrado=0 $filtro");
?>

<h2>Profesores</h2>

<form method="POST">
    Nombre: <input name="nombre">
    Apellidos: <input name="apellidos">
    Especialidad: <input name="especialidad">
    <button name="crear">Crear</button>
</form>

<form method="GET">
    Buscar: <input name="buscar">
    <button>Filtrar</button>
</form>

<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Especialidad</th><th>Acciones</th></tr>

<?php while ($p = mysqli_fetch_assoc($profesores)) { ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= $p['nombre'] ?></td>
    <td><?= $p['apellidos'] ?></td>
    <td><?= $p['especialidad'] ?></td>
    <td><a href="?borrar=<?= $p['id'] ?>">Borrar</a></td>
</tr>
<?php } ?>
</table>

