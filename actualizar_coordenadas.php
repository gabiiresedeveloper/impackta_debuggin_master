<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

//recibimos los datos y los guardamos en las variables.
$lat = $_POST["lat"];
$lon = $_POST["lon"];
$poblacion = $_POST["poblacion"];
$cp = $_POST["cp"];
$direccion = $_POST["direccion"];

//actulizamos todas las direcciones que coincidan completamente, tanto de origen como de destiono.
$consulta = "UPDATE direccioneshabitualesorigen SET latitud = '" . $lat . "', longitud = '" . $lon . "' WHERE codigoPostal='" . $cp . "' AND poblacion='" . $poblacion . "' AND direccion='" . $direccion . "'";
$resultDir = mysqli_query($link, $consulta);

$consulta = "UPDATE direccioneshabituales SET latitud = '" . $lat . "', longitud = '" . $lon . "' WHERE codigoPostal='" . $cp . "' AND poblacion='" . $poblacion . "' AND direccion='" . $direccion . "'";
$resultDir = mysqli_query($link, $consulta);
