<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

$idCliente = $_SESSION["idCliente"];
$centros_de_coste = array();

$consulta = "SELECT idCentrocoste, codigo, nombre, direccion, poblacion, codigoPostal, telefono, email, pais FROM `centroscoste` WHERE idCliente='" . $idCliente . "' AND estado='A'";
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir)) {
    array_push($centros_de_coste, $pos);
}

echo json_encode($centros_de_coste);
