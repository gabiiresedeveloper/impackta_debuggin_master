<?php

include('connect.php');

$codigoPostal = $_GET["cp"];
$fecha = $_GET["fecha"];
$respuesta = [];

$sql = "SELECT count(*) FROM festivos WHERE codigopostal = ? AND fecha = ? group by fecha";

$sentencia = $link->prepare($sql);
$sentencia->bind_param('ss', $codigoPostal, $fecha);
$sentencia->execute();
$sentencia->bind_result($totalDias);

while ($sentencia->fetch()) {

    $tempArray = array('data' => $totalDias);
    array_push($respuesta, $tempArray);
}

echo json_encode($respuesta);
