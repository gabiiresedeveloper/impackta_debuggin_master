<?php

include('connect.php');

$fechaActual = date("d/m/Y");
$horaActual = date("H:i:s");
$idCliente = $_SESSION["idCliente"];
$paradas = $_POST["paradas"];
$totalKm = $_POST["totalKm"];
$totalTiempo = $_POST["totalTiempo"];
if(isset($_POST["precio"])){
    $precio = $_POST["precio"];
}

$idParada = $paradas[0][0];

if(isset($_POST["servicio"])){
    $servicio = $_POST["servicio"];
}


if(isset($_POST["foren"])){
    $foren = $_POST["foren"];
}

$idDirecto = "";

//consultamos el id del directo.
$consulta = "SELECT iddirecto FROM directolineas WHERE id = '$idParada';";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idDirecto = $pos[0];
}

//Update de datos del directo.
$consulta = "UPDATE 
                `directo`
            SET
                `totalKMS` = '$totalKm',`totalTiempo` = '$totalTiempo',`precio_presupuesto` = '$precio' , `idservicio`='$servicio'
            WHERE `id` =  '$idDirecto';";
$result = mysqli_query($link, $consulta);

//Update en la base de datos las lineas del DIRECTO
for ($i = 1; $i < count($paradas); $i++) {
    $coord = $paradas[$i][14];
    $coord = json_decode($coord, true);

    if ($paradas[$i][10] == "S") {
        $paradas[$i][10] = 1;
    } else {
        $paradas[$i][10] = 0;
    }

    if ($paradas[$i][11] == "S") {
        $paradas[$i][11] = 1;
    } else {
        $paradas[$i][11] = 0;
    }

    // $consulta = "UPDATE 
    //                 `directolineas`
    //             SET
    //                 `km` = '" . $paradas[$i][18] . "',
    //                 `tiempo` = '" . $paradas[$i][19] . "',
    //                 `idpaisdestino` = (SELECT idpais FROM paises WHERE nombre = '" . $paradas[$i][9] . "' ),
    //                 `destinatario` = '" . $paradas[$i][1] . "',
    //                 `persona_contacto` = '" . $paradas[$i][13] . "',
    //                 `codigopostal` = '" . $paradas[$i][11] . "',
    //                 `poblacion` = '" . $paradas[$i][2] . "',
    //                 `direccion` = '" . $paradas[$i][4] . "',
    //                 `telefono` = '" . $paradas[$i][5] . "',
    //                 `movil` = '" . $paradas[$i][6] . "',
    //                 `email` = '" . $paradas[$i][7] . "',
    //                 `observaciones` = '" . $paradas[$i][8] . "',
    //                 `bultos` = '" . $paradas[$i][16] . "',
    //                 `descripcion_mercancia` = '" . $paradas[$i][17] . "',
    //                 `sms` = '" . $paradas[$i][11] . "',
    //                 `followup` = '" . $paradas[$i][10] . "',
    //                 `latitud` = '" . $coord[lat] . "',
    //                 `longitud` = '" . $coord[lon] . "' 
    //             WHERE 
    //                 id = $paradas[$i][0];";
    $consulta = "UPDATE 
                    `directolineas`
                SET
                    `km` = '" . $paradas[$i][18] . "',
                    `tiempo` = '" . $paradas[$i][19] . "',
                    `latitud` = '" . $coord['lat'] . "',
                    `longitud` = '" . $coord['lon'] . "',
                    `prioridad` = '" . $i . "' 
                WHERE 
                    id = " . $paradas[$i][0] . ";";
    $result = mysqli_query($link, $consulta);
}

//todos los directos presuspuestados con ese id a null
$consulta = "UPDATE 
                    `directo_importes_detalle`
                SET
                    `id_directo` = NULL 
                WHERE 
                    id_directo = " . $idDirecto . ";";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);

$consulta = "COMMIT;";
$result = mysqli_query($link, $consulta);

//ahora el del foren lo pongo con el id que toca
$consulta = "UPDATE 
                    `directo_importes_detalle`
                SET
                    `id_directo` = " . $idDirecto . "
                WHERE 
                    id = " . $foren . ";";
//var_dump($consulta);

$result = mysqli_query($link, $consulta);

$response = ["id" => $idDirecto];
echo json_encode($response);
