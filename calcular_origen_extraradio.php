<?php

include('connect.php');

$lat = $_POST["origenLat"];
$lon = $_POST["origenLon"];
$proveedor = $_POST["proveedor"];
if(isset($_POST["servicio"])){
    $servicio = $_POST["servicio"];
}
//$servicio = $_POST["servicio"];

//obtenemos la el punto 0 del proveedor
$consulta = "select punto0_lat, punto0_lon from `proveedores` where idproveedor = '$proveedor';";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $latPro = $pos[0];
    $lonPro = $pos[1];
}

//calculamos la distancio geometrica desde el punto 0 al origen
$point1_lat = $lat;
$point1_lon = $lon;
//var_dump($point1_lat);
//var_dump($point1_lon);
//el punto 2 sera el origen del directo
$point2_lat = $latPro;
$point2_lon = $lonPro;

$degrees = rad2deg(acos((sin(deg2rad($point1_lat)) * sin(deg2rad($point2_lat))) + (cos(deg2rad($point1_lat)) * cos(deg2rad($point2_lat)) * cos(deg2rad($point1_lon - $point2_lon)))));
$unit = "km";
// Conversión de la distancia en grados a la unidad escogida (kilómetros, millas o millas naúticas)
switch ($unit) {
    case 'km':
        $distance = $degrees * 111.13384; // 1 grado = 111.13384 km, basándose en el diametro promedio de la Tierra (12.735 km)
        break;
    case 'mi':
        $distance = $degrees * 69.05482; // 1 grado = 69.05482 millas, basándose en el diametro promedio de la Tierra (7.913,1 millas)
        break;
    case 'nmi':
        $distance = $degrees * 59.97662; // 1 grado = 59.97662 millas naúticas, basándose en el diametro promedio de la Tierra (6,876.3 millas naúticas)
}

$distancia = round($distance, 5);

$consulta = "select MAX(km)
            from `directo_proveedor_servicio_zona` d
            where d.`id_directo_proveedor` = '$proveedor' and
                  id_directo_servicio = (select id from `directo_servicio` where servicio = '$servicio') and
                  id_directo_zona =
                  (
                    select MAX(id) - 1
                    from directo_zona
                  )";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $distanciaRadio = $pos[0];
}

if (floatval($distancia) > floatval($distanciaRadio)) {
    $respuesta = 1;
} else {
    $respuesta = 0;
}

$response = [
    "es_extraradio" => $respuesta,
    "radio" => $distanciaRadio,
    "latP"  => $latPro,
    "lonP" => $lonPro
];
echo json_encode($response);
