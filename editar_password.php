<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_SESSION["idUsuario"];
$password = $_POST["password"];

$_SESSION["password"] = $password;

$password = str_replace("'", "''", $password);

$consulta="UPDATE clientesusuarios SET password='$password', fechaModificacion=CURRENT_TIMESTAMP() WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link,$consulta);
?>