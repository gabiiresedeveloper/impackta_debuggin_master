<?php

include('connect.php');
$id = $_POST["id"];
$destinatario = $_POST["destinatario"];
$cp = $_POST["cp"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$movil = $_POST["movil"];
$email = $_POST["email"];
$observaciones = $_POST["observaciones"];
$aviso_email = $_POST["aviso_email"];
$aviso_sms = $_POST["aviso_sms"];
$contacto = $_POST["contacto"];
$pais = $_POST["pais"];
$bultos = $_POST["bultos"];
$descripcionMercancia = $_POST["descripcionMercancia"];

$consulta = "SELECT idpais FROM paises WHERE nombre = '$pais';";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idPais = $pos[0];
}

if ($aviso_email == "true" || $aviso_email == true) {
    $aviso_email = "S";
} else {
    $aviso_email = "N";
}


if ($aviso_sms == "true" || $aviso_sms == true) {
    $aviso_sms = "S";
} else {
    $aviso_sms = "N";
}

//Hago un update parcial.
$consulta = "UPDATE 
            `directolineas`
                SET 
            `idpaisdestino` = $idPais, 
            `destinatario` = '$destinatario', 
            `persona_contacto` = '$contacto', 
            `codigopostal` = '$cp', 
            `poblacion` = '$poblacion', 
            `direccion` = '$direccion',
            `telefono` = '$telefono',
            `movil` = '$movil',
            `email` = '$email',
            `observaciones` = '$observaciones',
            `bultos` = '$bultos',
            `sms` = '$aviso_sms',
            `followup` = '$aviso_email'
            WHERE
            id = $id;";
$result = mysqli_query($link, $consulta);

$resultadoJSON = [];
//Hago una consulta, para saber cual son todas las paradas, las devuelvo y el JS hara un array y calculara todos lo necesario (localizacion, kms, horas etc...)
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
                    '{\'lat\':41.00, \'lon\': 2.17}',
                    'BD',
                    dl.`bultos`,
                    dl.`descripcion_mercancia`,
                    'KMS',
                    'SEG',
                    d.fecha_inicio,
                    d.hora_min
            FROM `directolineas` dl
            JOIN `directo` d on dl.iddirecto = d.id
            WHERE dl.`iddirecto` = (SELECT iddirecto FROM directolineas WHERE id = $id)
            ORDER BY dl.`prioridad` ASC";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $temp = [$pos[0], $pos[1], $pos[2], $pos[3], $pos[4], $pos[5], $pos[6], $pos[7], $pos[8], $pos[9], $pos[10], $pos[11], $pos[12], $pos[13], $pos[14], $pos[15], $pos[16], $pos[17], $pos[18], $pos[19], $pos[20],$pos[21]];
    array_push($resultadoJSON, $temp);
}
echo json_encode($resultadoJSON);
