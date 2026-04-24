<?php

include('connect.php');
$response = [];
$response1 = [];
$response2 = [];
$response3 = [];


$consulta = "select CONCAT(desde, ' - ', hasta),
                desde
            from `traficotipohorarios`
            where idtraficotipo = 'DIRECTO' and
                  activo = 1 order by desde";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($response, $pos[0]);
    array_push($response1, $pos[1]);
}

$consulta = "select CONCAT(desde, ' - ', hasta),
                desde
            from `traficotipohorarios`
            where idtraficotipo = 'DIRECTO' and
                  activohoy = 1 order by desde";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($response2, $pos[0]);
    array_push($response3, $pos[1]);
}


$consulta = "select DATE_FORMAT(NOW(), '%h'),DATE_FORMAT(NOW(), '%i');";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $hora = intval($pos[0]);
    $min =  intval($pos[1]);
}


$tt = array(
    "horarios" => $response2,
    "control" => $response3
);

$t = array(
    "horarios" => $response,
    "control" => $response1,
    "hoy" => $tt,
    "hora" =>$hora,
    "minutos" =>$min
);

echo json_encode($t);
