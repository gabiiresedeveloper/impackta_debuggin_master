<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_SESSION["idUsuario"];
$aviso = $_POST["aviso"];
$estado = $_POST["estado"];


$consulta="UPDATE clientesusuarios SET ".$aviso."='".$estado."' WHERE idUsuario='$idUsuario'";
if (isset($_SESSION[$aviso])){
	$_SESSION[$aviso] = $estado;
}

$result = mysqli_query($link,$consulta);
?>