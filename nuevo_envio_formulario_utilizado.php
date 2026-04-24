<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}


$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];
$tipo = $_POST["tipo"];


$consulta="INSERT INTO formulario_envio(idCliente, idUsuario, tipo) VALUES('$idCliente', '$idUsuario', '$tipo')";
$result = mysqli_query($link,$consulta);
?>