<?php

include('connect.php');
if (isset($_POST["cp"])) {
    $cp = $_POST["cp"];
}

if (isset($_POST["pais"])) {
    $pais = $_POST["pais"];
}

$resultado = "exisite";
$num;

if (isset($_POST["cp"]) && isset($_POST["pais"])) {
    $consulta = "SELECT count(*) FROM restricciones_coronavirus WHERE pais = '$pais' AND cp = '$cp'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $num = $pos[0];
    }
    if($num > 0) {
        $resultado = "exisite";
    } else {
        $resultado = "0";
    }   
}
echo $resultado;

