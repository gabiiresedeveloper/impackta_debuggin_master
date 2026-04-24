<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$cp = $_POST["cp"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$latitudDirecto = $_POST["origenLatitud"];
$longitudDirecto = $_POST["origenLongitud"];
$paradas = [];
if(isset($_POST["datos"])){
    $paradas = json_decode($_POST["datos"]);
}
$array_aux = [];
$distanciasMax = [];

//buscamos que proveedor usaremos!
$consulta = "SELECT dp.`idproveedor`,
                dp.`nombre`,
                dp.`punto0_lat`,
                dp.`punto0_lon`
            FROM `proveedores` dp
            group by 1";
$result = mysqli_query($link, $consulta);
//var_dump($consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idProveedor = $pos[0];
    $nombreProveedor = $pos[1];
    $latitud = $pos[2];
    $longitud = $pos[3];
    $array_temp = array(
        "idProveedor" => "$idProveedor",
        "nombreProveedor" => $nombreProveedor,
        "latitud" => $latitud,
        "longitud" => $longitud
    );
    array_push($array_aux, $array_temp);
}
//var_dump($array_aux);

$distancias = [];
//calculamos todas las distancias con los diferentes puntos0
for ($i = 0; $i < count($array_aux); $i++) {
    // Cálculo de la distancia en grados con la ley de Haversine <--wikipedia!!!
    //punto 1 sera el origen de la zona0.
    $point1_lat = $array_aux[$i]["latitud"];
    $point1_lon = $array_aux[$i]["longitud"];
    //var_dump($point1_lat);
    //var_dump($point1_lon);
    //el punto 2 sera el origen del directo
    $point2_lat = $latitudDirecto;
    $point2_lon = $longitudDirecto;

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
//var_dump($distancias);
//ahora me quedo con la distancia mas pequeña
$diferencia = 99999999999.99;
$indice = -1;
for ($i = 0; $i < count($distancias); $i++) {
    if (floatval($distancias[$i]) < floatval($diferencia)) {
        $diferencia = $distancias[$i];
        $indice = $i;
    }
}

$idProveedor = $array_aux[$indice]["idProveedor"];
$latPro = $array_aux[$indice]["latitud"];
$lonPro = $array_aux[$indice]["longitud"];

//ahora las distancias entre los destinos y el punto 0, esto determina los servicios que ponemos usar.
for ($i = 0; $i < count($paradas); $i++) {
    // Cálculo de la distancia en grados con la ley de Haversine <--wikipedia!!!
    //punto 1 sera el origen de la zona0.
    $temp_pos = preg_split("/,/", $paradas[$i][14]);

    $point1_lat = preg_split("/:/", $temp_pos[0])[1];
    $point1_lon = preg_split("/:/", $temp_pos[1])[1];
    //quitamos el ultimo carcter de lon
    $point1_lon = substr($point1_lon, 0, -1);

    //el punto 2 sera el origen de la zona 0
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
    $distancias_test = round($distance, 5);
    array_push($distanciasMax, $distancias_test);
}

//ahora me quedo con la distancia mas grande
$diferenciaMax = 0.01;

for ($i = 0; $i < count($distanciasMax); $i++) {
    if (floatval($distanciasMax[$i]) > floatval($diferenciaMax)) {
        $diferenciaMax = $distanciasMax[$i];
    }
}

$temp = array();
$consulta = "SELECT ds.servicio,
       ds.nombre,
       ds.medidas,
       ds.peso,
       ds.capacidad,
       ds.carga,
       ds.descripcion
FROM `directo_servicio` ds
JOIN `directo_proveedor_servicio_zona` dpsz ON ds.id = dpsz.`id_directo_servicio`
WHERE dpsz.id_directo_proveedor = '$idProveedor' AND 
ds.activo = 1 AND dpsz.km >= $diferenciaMax group by 1";
//var_dump($consulta);
$resultDir = mysqli_query($link, $consulta);

while ($pos = mysqli_fetch_row($resultDir)) {
    array_push($temp, $pos);
}
$arr_res = array(
    "servicios" => $temp,
    "proveedor" => $idProveedor,
    "lat_pro" => $latPro,
    "lon_pro" => $lonPro
);
echo json_encode($arr_res);
