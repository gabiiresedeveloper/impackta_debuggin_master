<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <script type="text/javascript" src="js/jquery-3.1.1.min.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Impackta - +Info</title>
</head>

<style>
    tbody tr:hover {
        background-color: #29C1F0;
        color: white
    }

    thead tr th {
        text-align: left;
        font-weight: 900 !important;
    }
</style>

<?php

include 'menu_izquierda.php';
include 'menu_superior.php';
require_once 'connect.php';

//hacemos una tabla para poder ver los resultado de los CP's restringidos
echo "<div class='contenido'>";
echo "<div class='xl'>";
echo "<div class='titulo_menu'>Estado de la actividad por los efectos de la DANA</div>";
echo "<div>Estimado cliente,<br><br>
 La situación de las carreteras en toda España se ha visto gravemente afectada por los efectos de la DANA. 
 En la red GLS, la seguridad de nuestro equipo y la integridad de nuestras operaciones son nuestra máxima prioridad. 
 <br>Por este motivo, durante estos días <b>quedan restringidos algunos códigos postales de la zona 0</b> y no se podrán grabar recogidas ni envíos 
 online para estos destinos. 
<br><br>En el resto de las zonas de la región, estamos intentando <b>repartir de manera progresiva en función de la situación de cada área.</b>
<br><br><b>Los códigos postales restringidos son:</b><br><br>";
echo "</div>";
echo "<div style='width: 50%;'>";
echo "<table id='tablaDana'>";
echo "<thead>";
echo "<tr>";
echo "<th>Nombre</th>";
echo "<th>Codigo Postal</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";

$sql = "select p.nombre, p.codigoPostal from restricciones_coronavirus rc join poblaciones p on rc.cp = p.codigoPostal ";
$sentencia = $link->prepare($sql);
$sentencia->execute();
$sentencia->bind_result($nombre, $cp);
while ($sentencia->fetch()) {
    echo "<tr>";
    echo "<td>" . $nombre . "</td>";
    echo "<td>" . $cp . "</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";
echo "</div>";
echo "</div>";

include 'footer.php';
?>
<script>
    $(document).ready(function() {
        $('#tablaDana').DataTable({
            paging: false,
            scrollCollapse: true,
            dom: 't'
        });
    });
</script>