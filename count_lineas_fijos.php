<?php

include('connect.php');
$fecha = $_GET["fecha"];
$response = [];
$temp = [];
$consulta = "select count(d.id), `d`.id from directo d where d.`fecha_inicio` = '" . $fecha . "' and d.`tipo` = 'FIJO' and d.anulado = 0";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
       $t = [
        "total" => $pos[0],
        "id" => $pos[1]
    ];
    array_push($response, $t);
}

echo json_encode($response);

