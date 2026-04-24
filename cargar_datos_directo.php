<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$id = intval($_POST["id"]);

$consulta = "select count(*),
       (
         select count(*)
         from `directolineas` dll
              join `directolineasestado` dle on dll.id = dle.iddirectolinea
         where dll.iddirecto = $id and
               dle.estado = 'D3'
       ) as entregados
from `directolineas` dl
where dl.`iddirecto` = $id AND dl.`prioridad` > 0 AND dl.`anulado` = '0'";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {

    $numeroEnvios = $pos[0] + 1;
    $enviosEntregados = $pos[1];
    $porcentage = 0;
    if (intval($enviosEntregados) == 0) {
        $porcentage = 0;
    } else {
        $porcentage = ($enviosEntregados / $numeroEnvios) * 100;
    }
}

$consulta = "select tipo from directo where id = $id";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $tipo = $pos[0];
}

//si es fijo capturo el tiempo segun finalizacion de las lineas.
if (strtoupper($tipo) == "FIJO") {
    $arrayId = [];
    $consulta = "select  `dl`.`longitud`, dl.`latitud` from `directolineas` dl where dl.`iddirecto` = $id and prioridad = 0";
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $t = ["lon" => $pos[0], "lat" => $pos[1]];
        array_push($arrayId, $t);
    } 
    
    $consulta = "select  `dl`.`longitud`, dl.`latitud` from `directolineas` dl join `directolineasestado` dle on dl.`id` = dle.`iddirectolinea`  where dl.`iddirecto` = $id and dle.`estado` = 'D3' order by dle.`fecha` ASC";
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $t = ["lon" => $pos[0], "lat" => $pos[1]];
        array_push($arrayId, $t);
    } 
}else{
    $arrayId = [];
}

$response = ["id" => $id, "num" => $numeroEnvios, "porcentaje" => $porcentage, "idCompletados" => json_encode($arrayId)];
echo json_encode($response);
