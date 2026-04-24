<?php

include 'global.php';
//var_dump($ip);

$link1 = new mysqli($ip_demo, $user_demo, $pass_demo, "localizacionmensajeros", $port_demo); //INTERNO //ponber 3307 para produccion
$link1->set_charset("utf8") or die();

$id = $_POST["id"];

$consulta = "SELECT latitud, longitud FROM mensajeros WHERE codigo = $id;";
//var_dump($consulta);
$result = mysqli_query($link1, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $lat = $pos[0];
    $lon = $pos[1];
}

$response = [
    "latitud" => $lat,
    "longitud" => $lon
];

echo json_encode($response);
