<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];

$etiquetas = array();



$consulta = "SELECT ce.idEtiqueta, ce.nombre, ce.color 
FROM clientesetiquetas ce 
JOIN logisticausuarioetiquetas lue ON lue.idEtiqueta = ce.idEtiqueta 
WHERE idUsuario='" . $idUsuario . "'";
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
    array_push($etiquetas, $pos);
}


if (count($etiquetas) == 0)
{
    $consulta = "SELECT idEtiqueta, nombre, color 
FROM clientesetiquetas 
WHERE idCliente='" . $idCliente . "'";
    $resultDir = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_row($resultDir))
    {
        array_push($etiquetas, $pos);
    }
}




echo json_encode($etiquetas);
?>