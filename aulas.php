<?php
include "db.php";

// Crear
if (isset($_POST['crear'])) {
    $numero = $_POST['numero'];
    $capacidad = $_POST['capacidad'];
    $edificio = $_POST['edificio'];

    mysqli_query($conexion, "INSERT INTO aulas (numero, capacidad, edificio)
    VALUES ('$numero', $capacidad, '$edificio')");
}

// Borrar lógico
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    mysqli_query($conexion, "UPDATE aulas SET borrado=1 WHERE id=$id");
}

// Buscar
$filtro = "";
if (isset($_GET['buscar'])) {
    $texto = $_GET['buscar'];
    $filtro = "AND (numero LIKE '%$texto%' OR edificio LIKE '%$texto%')";
}

$aulas = mysqli_query($conexion, "SELECT * FROM aulas WHERE borrado=0 $filtro");
?>

<h2>Aulas</h2>

<form method="POST">
    Número: <input name="numero">
    Capacidad: <input name="capacidad" type="number">
    Edificio: <input name="edificio">
    <button name="crear">Crear</button>
</form>

<form method="GET">
    Buscar: <input name="buscar">
    <button>Filtrar</button>
</form>

<table border="1">
<tr><th>ID</th><th>Número</th><th>Capacidad</th><th>Edificio</th><th>Acciones</th></tr>

<?php while ($a = mysqli_fetch_assoc($aulas)) { ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= $a['numero'] ?></td>
    <td><?= $a['capacidad'] ?></td>
    <td><?= $a['edificio'] ?></td>
    <td><a href="?borrar=<?= $a['id'] ?>">Borrar</a></td>
</tr>
<?php } ?>
</table>

