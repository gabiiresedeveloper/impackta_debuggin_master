<?php

include('connect.php');


$id = $_POST["id"];
$estado = "";
$idDirecto = "";
$contador = "";
//Consultamos en que estado se encuentra la linea
$consulta = "SELECT 
                `estado` 
            FROM directolineasestado 
            WHERE iddirectolinea = $id
            ORDER BY fecha DESC 
            LIMIT 1";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $estado = $pos[0];
}

$consulta = "SELECT iddirecto FROM directolineas WHERE id = '$id';";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idDirecto = $pos[0];
}

$consulta = "select count(*) from `directolineas` dl where dl.`iddirecto`='$idDirecto' and dl.`prioridad` <> 0;";
//$consulta = "select count(*) from directolineas dl
//                    join directo d on dl.`iddirecto`  = d.`id`
//                    where dl.`id` = $id and CONCAT(d.`fecha_inicio`, ' ', d.`hora_min`) > now();";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $contador = intval($pos[0]);
}

if ($contador > 1) {
    if ($estado == 100 || $estado == "100" || $estado == "0" || $estado == 0) {

        $consulta = "SELECT iddirecto FROM directolineas WHERE id = '$id';";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $idDirecto = $pos[0];
        }

        $consulta = "UPDATE 
                `directolineas` 
                SET anulado = '1'
                WHERE `id` = $id; ";
        if (mysqli_query($link, $consulta)) {
            $response = ["status" => "OK", "iddirecto" => $idDirecto];
        } else {
            $response = ["error" => "Error interno.\nConsulte con su gestora en Impackta."];
        }
    } else {
        $response = ["error" => "El directo se encuentra en un estado no anulable."];
    }
} else {
    $response = ["error" => "No se puede borrar la ultima parada de un directo."];
}


echo json_encode($response);
