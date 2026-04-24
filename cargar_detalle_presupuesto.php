<?php

include('connect.php');

$id = $_GET["id"];

//consultamos si tenemos que enseñar el precio o no
//IGDI-113 (directos) cambiamos query
$consulta = "SELECT precio_km, unidades_km, IFNULL((precio_km/unidades_km),0), "
        . "precio_parada, unidades_parada, IFNULL((precio_parada/unidades_parada),0), "
        . "precio_tiempo, unidades_tiempo, IFNULL((precio_tiempo/unidades_tiempo),0), "
        . "cobrar_zona_0, precio_zona_0, "
        . "cobrar_zona_1, precio_zona_1, "
        . "cobrar_zona_2, precio_zona_2, "
        . "cobrar_alta_densidad, precio_alta_densidad, "
        . "aplica_descuento, precio_descuento,"
        . "IFNULL(precio_minimo_aplicado,0),
        total_carburante,
        total_seguro_valor_portes,
        precio_ayudante,
        precio_auxiliar_ayudante,
        precio_paletizar,
        precio_despaletizar,
        precio_embalar,
        precio_desembalar
        
        FROM directo_importes_detalle WHERE id = '$id';";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $precio_km = $pos[0];
    $unidades_km = $pos[1];
    $precio_km_unidades = $pos[2];

    $precio_parada = $pos[3];
    $unidades_parada = $pos[4];
    $precio_parada_unidades = $pos[5];

    $precio_tiempo = $pos[6];
    $unidades_tiempo = $pos[7];
    $precio_tiempo_unidades = $pos[8];

    $cobrar_zona_0 = $pos[9];
    $precio_zona_0 = $pos[10];

    $cobrar_zona_1 = $pos[11];
    $precio_zona_1 = $pos[12];

    $cobrar_zona_2 = $pos[13];
    $precio_zona_2 = $pos[14];

    $cobrar_alta_densidad = $pos[15];
    $precio_alta_densidad = $pos[16];

    $aplica_descuento = $pos[17];
    $precio_descuento = $pos[18];

    $precio_minimo_aplicado = $pos[19];
    $precio_carburante = $pos[20];
    $precio_seguro_valor = $pos[21];

    //IGDI-113 (directos)
    $precio_ayudante = $pos[22];
    $precio_auxiliar_ayudante = $pos[23];
    $precio_paletizar = $pos[24];
    $precio_despaletizar = $pos[25];
    $precio_embalar = $pos[26];
    $precio_desembalar = $pos[27];

}

$response = [
    "precio_km" => $precio_km,
    "unidades_km" => $unidades_km,
    "precio_km_unidades" => $precio_km_unidades,
    "precio_parada" => $precio_parada,
    "unidades_parada" => $unidades_parada,
    "precio_parada_unidades" => $precio_parada_unidades,
    "precio_tiempo" => $precio_tiempo,
    "unidades_tiempo" => $unidades_tiempo,
    "precio_tiempo_unidades" => $precio_tiempo_unidades,
    "cobrar_zona_0" => $cobrar_zona_0,
    "precio_zona_0" => $precio_zona_0,
    "cobrar_zona_1" => $cobrar_zona_1,
    "precio_zona_1" => $precio_zona_1,
    "cobrar_zona_2" => $cobrar_zona_2,
    "precio_zona_2" => $precio_zona_2,
    "cobrar_alta_densidad" => $cobrar_alta_densidad,
    "precio_alta_densidad" => $precio_alta_densidad,
    "aplica_descuento" => $aplica_descuento,
    "precio_descuento" => $precio_descuento,
    "precio_minimo_aplicado" => $precio_minimo_aplicado,
    "precio_carburante" => $precio_carburante,
    "precio_seguro_valor" => $precio_seguro_valor,
    "precio_ayudante" => $precio_ayudante,
    "precio_auxiliar_ayudante" => $precio_auxiliar_ayudante,
    "precio_paletizar" => $precio_paletizar,
    "precio_despaletizar" => $precio_despaletizar,
    "precio_embalar" => $precio_embalar,
    "precio_desembalar" => $precio_desembalar
];
echo json_encode($response);

