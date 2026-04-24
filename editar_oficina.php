<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_SESSION["idUsuario"];

$destinatario = $_POST["destinatario"];
$cp = $_POST["cp"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$email = $_POST["email"];
$observaciones = $_POST["observaciones"];



$_SESSION["forzarRecogidaRemitente"] = $destinatario;
$_SESSION["forzarRecogidaCodigoPostal"] = $cp;
$_SESSION["forzarRecogidaPoblacion"] = $poblacion;
$_SESSION["forzarRecogidaDireccion"] = $direccion;
$_SESSION["forzarRecogidaTelefono"] = $telefono;
$_SESSION["forzarRecogidaEmail"] = $email;
$_SESSION["forzarRecogidaObservaciones"] = $observaciones;



$destinatario = str_replace("'", "''", $destinatario);
$poblacion = str_replace("'", "''", $poblacion);
$direccion = str_replace("'", "''", $direccion);
$observaciones = str_replace("'", "''", $observaciones);


$consulta="UPDATE clientesusuarios SET recogidaRemitente='$destinatario', recogidaCodigoPostal='$cp', recogidaPoblacion='$poblacion', recogidaDireccion='$direccion', recogidaTelefono='$telefono', recogidaEmail='$email', recogidaObservaciones='$observaciones' WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link,$consulta);
?>