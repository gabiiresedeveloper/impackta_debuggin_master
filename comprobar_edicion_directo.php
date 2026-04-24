<?php

include('connect.php');
$id = $_POST["directo"];
$num_regs = 0;
$estado = 0;
$update = 0;
//primero consultamos si estamos en hora.
$consulta = "select CONCAT(d.`fecha_inicio`, ' ', d.`hora_min`) from directo d where d.`id` = $id;";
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
//if ($num_regs > 0) {
$consulta = "select d.`estado` from `directoestado` d where d.`iddirecto` = $id order by d.`fecha` DESC limit 1";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $estado = $pos[0];
}

$consulta = "select d.`anulado` from `directo` d where d.`id` = $id";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $anulado = $pos[0];
}
//} else {
//    $estado = -1;
//}

$response = ["id" => $id, "estado" => $estado, "anulado" => $anulado, "update" => $update];
echo json_encode($response);
