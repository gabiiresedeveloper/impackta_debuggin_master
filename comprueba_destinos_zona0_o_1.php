<?php

$datos_paradas = json_decode($_POST["destinos"]);
$lat = $_POST["latP"];
$lon = $_POST["lonP"];
$radio = $_POST["radio"];
$distancias = [];

//calculamos distancias desde destino X a origen de zona 0
for ($i = 0; $i < count($datos_paradas); $i++) {
    // Cálculo de la distancia en grados con la ley de Haversine
    //punto 1 sera el destino x del directo
    $temp_pos = preg_split("/,/", $datos_paradas[$i][14]);

    $point1_lat = preg_split("/:/", $temp_pos[0])[1];
    $point1_lon = preg_split("/:/", $temp_pos[1])[1];
    //quitamos el ultimo carcter de lon
    $point1_lon = substr($point1_lon, 0, -1);

    //el punto 2 sera el origen de la zona 0
    $point2_lat = $lat;
    $point2_lon = $lon;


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
    array_push($distancias, round($distance, 5));
}

//me quedo la distancia mas pequeña
//ahora me quedo con la distancia mas pequeña
$diferencia = 99999999999.99;
$indice = -1;
for ($i = 0; $i < count($distancias); $i++) {
    if (floatval($distancias[$i]) < floatval($diferencia)) {
        $diferencia = $distancias[$i];
    }
}
//var_dump($distancias);
//var_dump($diferencia);

//comparo esta distancia con el radio maximo
if (floatval($diferencia) < floatval($radio)) {
    //no hay destinos en zona 0 ni 1
    $val = 1;
    $error = "";
} else {
    $val = 0;
    $error = "Para poder continuar, debe crear almenos un destino dentro de la zona 1 o 0.";
}

$response = [
   "ok" => $val,
   "error" => $error
];
//Modificacion P.O. de Susana 07/005/2021 directo madrid-madrid
// $response = [
//     "ok" => 1,
//     "error" => ""
// ];
echo json_encode($response);
