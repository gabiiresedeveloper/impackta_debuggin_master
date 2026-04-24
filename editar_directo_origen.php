<?php

include('connect.php');
$id = $_POST["id"];
$editarDirectoOrigen = $_POST["editarDirectoOrigen"];
$editarDirectoCpOrigen = $_POST["editarDirectoCpOrigen"];
$editarDirectoPoblacionOrigen = $_POST["editarDirectoPoblacionOrigen"];
$editarDirectoDireccionOrigen = $_POST["editarDirectoDireccionOrigen"];
$editarDirectoTelefonoOrigen = $_POST["editarDirectoTelefonoOrigen"];
$editarDirectoEmailOrigen = $_POST["editarDirectoEmailOrigen"];
$latitud = $_POST["latitud"];
$longitud = $_POST["longitud"];

$consulta = "UPDATE 
                `directo`
            SET 
                `remitente` = '$editarDirectoOrigen', 
                `codigopostal` = '$editarDirectoCpOrigen', 
                `poblacion` = '$editarDirectoPoblacionOrigen', 
                `direccion` = '$editarDirectoDireccionOrigen', 
                `telefono` = '$editarDirectoTelefonoOrigen', 
                `email` = '$editarDirectoEmailOrigen',
                `latitud` = '$latitud',
                `longitud` = '$longitud'
            WHERE
                `id` = $id;";
$result = mysqli_query($link, $consulta);

$resultadoJSON = [];
//Hago una consulta, para saber cual son todas las paradas, las devuelvo y el JS hara un array y calculara todos lo necesario (localizacion, kms, horas etc...)
$consulta = "UPDATE 
                `directolineas`
            SET 
                `destinatario` = '$editarDirectoOrigen', 
                `codigopostal` = '$editarDirectoCpOrigen', 
                `poblacion` = '$editarDirectoPoblacionOrigen', 
                `direccion` = '$editarDirectoDireccionOrigen', 
                `telefono` = '$editarDirectoTelefonoOrigen', 
                `movil` = '$editarDirectoTelefonoOrigen', 
                `email` = '$editarDirectoEmailOrigen',
                `latitud` = '$latitud',
                `longitud` = '$longitud'
            WHERE
                `iddirecto` = $id AND prioridad = 0;";
$result = mysqli_query($link, $consulta);

$consulta = "SELECT dl.`id`,
                    dl.`destinatario`,
                    dl.`codigopostal`,
                    dl.`poblacion`,
                    dl.`direccion`,
                    dl.`telefono`,
                    dl.`movil`,
                    dl.`email`,
                    dl.`observaciones`,
                    (SELECT nombre FROM paises WHERE idpais = dl.`idpaisdestino`),
                    dl.`followup`,
                    dl.`sms`,
                    dl.`id`,
                    dl.`persona_contacto`,
                    CONCAT('{\"lat\":', dl.latitud, ',\"lon\":', dl.longitud,'}'),
                    'BD',
                    dl.`bultos`,
                    dl.`descripcion_mercancia`,
                    'KMS',
                    'SEG',
                    d.fecha_inicio,
                    d.hora_min
            FROM `directolineas` dl
            JOIN `directo` d on dl.iddirecto = d.id
            WHERE dl.`iddirecto` =  $id
            ORDER BY dl.`prioridad` ASC";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $temp = [$pos[0], $pos[1], $pos[2], $pos[3], $pos[4], $pos[5], $pos[6], $pos[7], $pos[8], $pos[9], $pos[10], $pos[11], $pos[12], $pos[13], $pos[14], $pos[15], $pos[16], $pos[17], $pos[18], $pos[19], $pos[20], $pos[21]];
    array_push($resultadoJSON, $temp);
}
echo json_encode($resultadoJSON);
