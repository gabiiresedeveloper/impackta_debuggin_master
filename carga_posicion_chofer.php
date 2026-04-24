<?php

include('connect.php');

if (strlen(session_id()) < 1) {
    session_start();
}
$link1 = "";
$link1 = new mysqli($ip_demo, $user_demo, $pass_demo, "localizacionmensajeros", $port_demo);
$link1->set_charset("utf8") or die();


$id = $_POST["id"];
$idChofer = "";
$horaInicio = "";
$horaFin = "";

//El mensajero y hora inicio
$consulta = "SELECT idmensajero, horainiciomensajero FROM directo WHERE id = $id;";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idChofer = $pos[0];
    $horaInicio = $pos[1];
}

//Hora final
$consulta = "SELECT horafinalizado FROM `directolineas` WHERE iddirecto = '$id' ORDER BY prioridad DESC LIMIT 1";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $horaFin = $pos[0];
}

//Donde esta el chofer ahora (icono)
$consulta = "SELECT longitud, latitud FROM mensajeros WHERE codigo = $idChofer;";
//$consulta = "SELECT longitud, latitud FROM mensajeros WHERE codigo = 190;";

$result = mysqli_query($link1, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $longitud = $pos[0];
    $latitud = $pos[1];
}

//Ruta trazada por el chofer
if ($horaFin == "" || $horaFin == NULL) {
    $consulta = "SELECT now()";
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $horaFin = $pos[0];
    }
}
$coor = [];

//si da null, es por que no tiene el directo iniciado
if (is_null($horaInicio)) {
    
} else {
    $consulta = "SELECT longitud, latitud FROM localizacion WHERE codigo = $idChofer AND horamovilidad BETWEEN '$horaInicio' AND '$horaFin' order by horamovilidad ASC;";
    //var_dump($consulta);
//$consulta = "SELECT longitud, latitud FROM localizacion WHERE codigo = 190 AND horamovilidad BETWEEN '2019-11-25 00:00:00' AND '2019-11-27 12:25:25' ;";
    $result = mysqli_query($link1, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $longitud = $pos[0];
        $latitud = $pos[1];
        $temp = [];
        array_push($temp, $longitud);
        array_push($temp, $latitud);
        array_push($coor, $temp);
    }
    $geometry = [
        "coordinates" => $coor,
        "type" => "LineString"
    ];
}
$response = [
    "idChofer" => $idChofer,
    "latitud" => $latitud,
    "longitud" => $longitud,
    "geometry" => $geometry
];
echo json_encode($response);
