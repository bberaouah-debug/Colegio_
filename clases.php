<?php
include "db.php";

// Crear clase
if (isset($_POST['crear'])) {

    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $alumno = $_POST['alumno'];
    $asignatura = $_POST['asignatura'];

    // 1. Comprobar que el alumno no tiene clase a esa hora
    $c1 = mysqli_query($conexion, "SELECT * FROM clases 
        WHERE fecha='$fecha' AND hora='$hora' AND alumno_id=$alumno");

    if (mysqli_num_rows($c1) > 0) {
        echo "El alumno ya tiene clase a esa hora";
    } else {

        // 2. Buscar profesor que imparta esa asignatura y esté libre
        $prof = mysqli_query($conexion, "
            SELECT p.id FROM profesores p
            WHERE p.borrado=0
            AND p.id NOT IN (
                SELECT profesor_id FROM clases 
                WHERE fecha='$fecha' AND hora='$hora'
            )
            LIMIT 1
        ");

        if (mysqli_num_rows($prof) == 0) {
            echo "No hay profesor disponible";
        } else {
            $profesor = mysqli_fetch_assoc($prof)['id'];

            // 3. Buscar aula libre
            $aula = mysqli_query($conexion, "
                SELECT id FROM aulas 
                WHERE borrado=0
                AND id NOT IN (
                    SELECT aula_id FROM clases 
                    WHERE fecha='$fecha' AND hora='$hora'
                )
                LIMIT 1
            ");

            if (mysqli_num_rows($aula) == 0) {
                echo "No hay aula disponible";
            } else {
                $aula_id = mysqli_fetch_assoc($aula)['id'];

                // 4. Insertar clase
                mysqli_query($conexion, "
                    INSERT INTO clases (fecha, hora, alumno_id, profesor_id, aula_id, asignatura_id)
                    VALUES ('$fecha','$hora',$alumno,$profesor,$aula_id,$asignatura)
                ");

                echo "Clase creada correctamente";
            }
        }
    }
}

// Listado
$clases = mysqli_query($conexion, "
    SELECT c.id, c.fecha, c.hora,
           a.nombre AS alumno,
           p.nombre AS profesor,
           au.numero AS aula,
           s.nombre AS asignatura
    FROM clases c
    JOIN alumnos a ON c.alumno_id=a.id
    JOIN profesores p ON c.profesor_id=p.id
    JOIN aulas au ON c.aula_id=au.id
    JOIN asignaturas s ON c.asignatura_id=s.id
");
?>

<h2>Clases</h2>

<form method="POST">
    Fecha: <input type="date" name="fecha">
    Hora: <input type="time" name="hora" min="08:00" max="14:00">

    Alumno:
    <select name="alumno">
        <?php
        $al = mysqli_query($conexion, "SELECT * FROM alumnos WHERE borrado=0");
        while ($x = mysqli_fetch_assoc($al)) {
            echo "<option value='".$x['id']."'>".$x['nombre']."</option>";
        }
        ?>
    </select>

    Asignatura:
    <select name="asignatura">
        <?php
        $as = mysqli_query($conexion, "SELECT * FROM asignaturas WHERE borrado=0");
        while ($x = mysqli_fetch_assoc($as)) {
            echo "<option value='".$x['id']."'>".$x['nombre']."</option>";
        }
        ?>
    </select>

    <button name="crear">Crear clase</button>
</form>

<table border="1">
<tr>
<th>ID</th><th>Fecha</th><th>Hora</th><th>Alumno</th><th>Profesor</th><th>Aula</th><th>Asignatura</th>
</tr>

<?php while ($c = mysqli_fetch_assoc($clases)) { ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= $c['fecha'] ?></td>
    <td><?= $c['hora'] ?></td>
    <td><?= $c['alumno'] ?></td>
    <td><?= $c['profesor'] ?></td>
    <td><?= $c['aula'] ?></td>
    <td><?= $c['asignatura'] ?></td>
</tr>
<?php } ?>
</table>

