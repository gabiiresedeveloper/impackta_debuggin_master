<?php

include('connect.php');

$id = $_GET["id"];
$code = $_GET["code"];
$precio = $_GET["precio"];

$consulta = "INSERT INTO 
  `directo_aceptacion_cargo`
(
  `idcliente`,
  `idusuario`,
  `iddirecto`) 
VALUE (
  " . $_SESSION["idCliente"] . ",
  " . $_SESSION["idUsuario"] . ",
  " . $id . ");";
$result = mysqli_query($link, $consulta);

if ($code == "-100") {
    //anulacion con el servicio ya iniciado
    $campo = "precio_anulacion_servicio_iniciado";
} else if ($code == "-200") {
    //anulacion de reserva en plazo
    $campo = "precio_anulacion_reserva";
} else if ($code == "-300") {
    //anulacion de directo en el dia
    $campo = "precio_anulacion_mismo_dia";
}

$consulta = "UPDATE directo_importes_detalle set $campo = $precio WHERE id_directo = $id";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
echo 1;