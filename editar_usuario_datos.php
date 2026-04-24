<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_SESSION["idUsuario"];
$nombre = $_POST["nombre"];
$apellidos = $_POST["apellidos"];
$telefono = $_POST["telefono"];
$departamento = $_POST["departamento"];
$cargo = $_POST["cargo"];
$email = $_POST["email"];

$nombre = str_replace("'", "''", $nombre);
$apellidos = str_replace("'", "''", $apellidos);
$departamento = str_replace("'", "''", $departamento);
$cargo = str_replace("'", "''", $cargo);

$actualizar = true;


$consulta="SELECT idUsuario FROM clientesusuarios WHERE idUsuario<>'$idUsuario' AND codigo='$email'";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
	$actualizar = false;
}

$respuesta = array();

if($actualizar==true)
{
	$consulta="UPDATE clientesusuarios SET codigo='$email', nombre='$nombre', apellidos='$apellidos', telefono='$telefono', departamento='$departamento', cargo='$cargo', fechaModificacion=CURRENT_TIMESTAMP() WHERE idUsuario='$idUsuario'";
	$result = mysqli_query($link,$consulta);
	
	$_SESSION["codigo"] = $email;
	$_SESSION["nombreUsuario"] = $nombre;
	$_SESSION["apellidos"] = $apellidos;
	$_SESSION["usuarioTelefono"] = $telefono;
	$_SESSION["departamento"] = $departamento;
	$_SESSION["cargo"] = $cargo;
}

array_push($respuesta, $actualizar);

echo json_encode($respuesta);
?>