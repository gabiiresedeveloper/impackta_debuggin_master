<?php

include('connect.php');
$tipo = $_GET["t"];
$alb = $_GET["a"];

if($tipo == "e"){
    $consulta = "UPDATE albaranes SET ruta = '2' WHERE serviciocompleto = '$alb'";
}else{
    $consulta = "UPDATE recogidas SET ruta = '2' WHERE idrecogida = '$alb'";
}
$resultDir = mysqli_query($link, $consulta);
echo "Proceso terminado con exito, puede cerrar esta pagina";
