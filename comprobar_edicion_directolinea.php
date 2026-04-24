<?php

include('connect.php');
$id = $_POST["directo"];
$num_regs = 0;
$estado = 0;
//primero consultamos si estamos en hora.
//$consulta = "select  count(*) from directolineas dl
//join directo d on dl.`iddirecto`  = d.`id`
// where dl.`id` = $id and CONCAT(d.`fecha_inicio`, ' ', d.`hora_min`) > now();";
$consulta = "select  count(*) from directolineas dl
join directo d on dl.`iddirecto`  = d.`id`
 where dl.`id` = $id";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $num_regs = $pos[0];
}

$consulta = "select iddirecto from directolineas dl
 where dl.`id` = $id";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $iddirecto = $pos[0];
}

$consulta = "select CONCAT(d.`fecha_inicio`, ' ', d.`hora_min`) from directo d where d.`id` = $iddirecto;";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $fecha = $pos[0];
}

$startTime = new DateTime($fecha);
$startTime->modify('+5 minutes');
$consulta = "select '" . $startTime->format('Y-m-d H:i:s') . "' > NOW();";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    if ($pos[0] == "1") {
        $update = 1;
    } else {
        $update = 0;
    }
}

//Si estamos, consultamos el estado
if ($num_regs > 0) {
    $consulta = "select estado from `directolineasestado` d where d.`iddirectolinea` = '$id' order by d.`fecha` DESC limit 1";
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $estado = $pos[0];
    }
} else {
    $estado = -1;
}

$consulta = "select prioridad from directolineas d where d.`id` = '$id'";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    if ($pos[0] == "0") {
        $origen = "1";
    } else {
        $origen = "0";
    }
}


$response = ["id" => $id, "estado" => $estado, "iddirecto" => $iddirecto, "origen" => $origen, "update"=>$update];
echo json_encode($response);
