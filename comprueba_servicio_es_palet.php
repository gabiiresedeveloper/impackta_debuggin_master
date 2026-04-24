<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$servicio = $_GET["servicio"];

$result = 0;

$consulta = "select tipo from `serviciosinternacional` si where si.`idServicio` = '$servicio'";

$resultSQL = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultSQL)) {
    $response = $pos[0];

    if ($response == "paleteria") {
        $result = true;
    } else {
        $result = 0;
    }
}

echo $result;
