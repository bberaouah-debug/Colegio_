<?php
include "db.php";

// Crear
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $curso = $_POST['curso'];

    mysqli_query($conexion, "INSERT INTO alumnos (nombre, apellidos, curso) 
    VALUES ('$nombre','$apellidos','$curso')");
}

// Borrar lógico
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    mysqli_query($conexion, "UPDATE alumnos SET borrado=1 WHERE id=$id");
}

// Buscar
$filtro = "";
if (isset($_GET['buscar'])) {
    $texto = $_GET['buscar'];
    $filtro = "AND (nombre LIKE '%$texto%' OR apellidos LIKE '%$texto%')";
}

$alumnos = mysqli_query($conexion, "SELECT * FROM alumnos WHERE borrado=0 $filtro");
?>

<h2>Alumnos</h2>

<form method="POST">
    Nombre: <input name="nombre">
    Apellidos: <input name="apellidos">
    Curso: <input name="curso">
    <button name="crear">Crear</button>
</form>

<form method="GET">
    Buscar: <input name="buscar">
    <button>Filtrar</button>
</form>

<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Apellidos</th><th>Curso</th><th>Acciones</th></tr>

<?php while ($a = mysqli_fetch_assoc($alumnos)) { ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= $a['nombre'] ?></td>
    <td><?= $a['apellidos'] ?></td>
    <td><?= $a['curso'] ?></td>
    <td><a href="?borrar=<?= $a['id'] ?>">Borrar</a></td>
</tr>
<?php } ?>
</table>

