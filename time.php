<?php

include('connect.php');

$consulta = "select DATE_FORMAT(NOW(), '%H'), DATE_FORMAT(NOW(), '%i')";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $hora = $pos[0];
    $min = $pos[1];
}

$objeto = array(
    "hora" => $hora,
    "minuto" => $min
);
echo json_encode($objeto);
