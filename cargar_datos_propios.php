<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

$idCliente = $_SESSION["idCliente"];

$array = [];
$consulta = "select codigopostal, poblacion, nombre from clientes where idcliente = '$idCliente'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $cp = $pos[0];
    $poblacion = $pos[1];
    $nom = $pos[2];
}

array_push($array, $cp);
array_push($array, $poblacion);
array_push($array, $nom);


echo json_encode($array);