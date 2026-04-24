<?php

include('connect.php');
$albaran = $_POST["albaran"];

$consulta = "SELECT paisdestino from albaranes where serviciocompleto = '$albaran'";
$resultImpr = mysqli_query($link, $consulta);
if ($roweti = mysqli_fetch_array($resultImpr)) {
    $pais = $roweti['paisdestino'];
}

$valor = 0;

if (mb_strtoupper($pais, "UTF-8") == "ESPAÑA" || mb_strtoupper($pais, "UTF-8") == "PORTUGAL") {
    $valor = 1;
} else {
    $valor = 0;
}
echo $valor;
