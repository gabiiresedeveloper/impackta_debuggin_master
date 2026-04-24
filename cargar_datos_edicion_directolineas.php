<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$id = $_POST["id"];
$lineas = [];

$consulta = "SELECT dl.`id`,
                    dl.`destinatario`,
                    dl.`direccion`,
                    dl.`codigopostal`,
                    dl.`poblacion`,
                    (SELECT concat(e.`nombre`, '|', e.`color`, '|', dle.`fecha` ,'|' ,ifnull(i.`nombre`,''), '|' ,dle.`textolibre`) FROM `directolineasestado` dle JOIN `estados` e ON dle.`estado` = e.`idEstado` LEFT JOIN `incidencias` i ON i.idincidencia = dle.incidencia WHERE dle.`iddirectolinea` = dl.`id` ORDER BY dle.`fecha` DESC LIMIT 1) as estado,
                    dl.`bultos`,
                    dl.`latitud`,
                    dl.`longitud`,
                    dl.`persona_contacto`,
                    dl.`telefono`,
                    dl.`movil`,
                    dl.`email`,
                    dl.`observaciones`,
                    dl.`descripcion_mercancia`,
                    dl.`iddirecto`,
                    dl.`followup`,
                    dl.`sms`
            FROM `directolineas` dl
            WHERE dl.`id` = '$id' AND
            dl.`prioridad` > 0 AND 
            anulado = '0'
            ORDER by dl.`prioridad` ASC";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $color = explode("|", $pos[5])[1];
    $estado = explode("|", $pos[5])[0];
    $fecha = explode("|", $pos[5])[2];
    $incidencia = explode("|", $pos[5])[3];
    $textolibre = explode("|", $pos[5])[4];

    $temp = [
        "id" => $pos[0],
        "destinatario" => $pos[1],
        "direccion" => $pos[2],
        "codigopostal" => $pos[3],
        "poblacion" => $pos[4],
        "color" => $color,
        "estado" => $estado,
        "fecha" => $fecha,
        "bultos" => $pos[6],
        "incidencia" => $incidencia,
        "textolibre" => $textolibre,
        "latitud" => $pos[7],
        "longitud" => $pos[8],
        "persona_contacto" => $pos[9],
        "telefono" => $pos[10],
        "movil" => $pos[11],
        "email" => $pos[12],
        "observaciones" => $pos[13],
        "descripcion_mercancia" => $pos[14],
        "iddirecto" => $pos[15],
        "followup" => $pos[16],
        "sms" => $pos[17]
    ];
    array_push($lineas, $temp);
}

$response = [];
array_push($response, $lineas);

echo json_encode($response);
