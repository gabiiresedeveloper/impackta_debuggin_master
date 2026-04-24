<?php

include('connect.php');

$id = $_POST["id"];
$resultadoJSON = [];
$destino = $_POST["destino"];

//consultamos las direcciones que tiene.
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

//Insertamos la nueva direccion.
$coord = $destino[14];
$coord = json_decode($coord, true);

if ($destino[10] == "S") {
    $destino[10] = 1;
} else {
    $destino[10] = 0;
}

if ($destino[11] == "S") {
    $destino[11] = 1;
} else {
    $destino[11] = 0;
}

$consulta = "INSERT INTO `directolineas`
                (`iddirecto`,`prioridad`,`km`,`tiempo`,`idpaisdestino`,`destinatario`,`persona_contacto`,`codigopostal`,`poblacion`,`direccion`,`telefono`,`movil`,`email`,`observaciones`,`peso`,`bultos`,`reembolso`,`cantidadreembolso`,`anticipo`,`cantidadanticipo`,`valorasegurado`,`cantidadvalorasegurado`,`descripcion_mercancia`,`retorno`,`sabado`,`portesdebidos`,`sms`,`followup`,`emailorigen`,`albarancliente`,`gestionorigen`,`gestiondestino`,`latitud`,`longitud`) 
            VALUE 
                ('" . $id . "','" . (count($resultadoJSON) + 1) . "','" . $destino[18] . "','" . $destino[19] . "', (SELECT idpais FROM paises WHERE nombre = '" . $destino[9] . "' ),'" . $destino[1] . "','" . $destino[13] . "','" . $destino[2] . "','" . $destino[3] . "','" . $destino[4] . "','" . $destino[5] . "','" . $destino[6] . "','" . $destino[7] . "','" . $destino[8] . "',1,'" . $destino[16] . "',0,0,0,0,0,0,'" . $destino[17] . "',0,0,0,'" . $destino[10] . "','" . $destino[11] . "',0,0,0,0,'" . $coord[lat] . "','" . $coord[lon] . "');";
$result = mysqli_query($link, $consulta);
echo json_encode($resultadoJSON);
