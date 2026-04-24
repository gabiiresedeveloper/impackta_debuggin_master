<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$id = $_POST["id"];
$limite = $_POST["limite"];
$tipo = $_POST["tipo"];
$idUsuario = $_POST["idUsuario"];

$limite_anterior = $_POST["limite_anterior"];
$tipo_anterior = $_POST["tipo_anterior"];


$consulta="UPDATE logisticamaterialespermisos SET limite='$limite', tipo='$tipo' WHERE limite='$limite_anterior' AND tipo='$tipo_anterior' AND idUsuario='$idUsuario' AND identificadorBulto='$id'";
$result = mysqli_query($link,$consulta);

?>