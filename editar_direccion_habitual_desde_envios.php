<?php
include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
    exit();
}

$idCliente = $_SESSION["idCliente"];


$idDireccionHabitual = $_POST["idDireccionHabitualSeleccionada"];

$destinatario = $_POST["destinatario"];
$cp = $_POST["cp"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$movil = $_POST["movil"];
$email = $_POST["email"];
$observaciones = $_POST["observaciones"];
$pais = $_POST["pais"];


$consulta="SELECT direccion, codigoPostal, poblacion FROM direccioneshabituales WHERE idCliente='$idCliente' AND idDireccionHabitual='$idDireccionHabitual'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$borrar_coordenadas = "";


	if($pos[0]!=$direccion || $pos[1]!=$cp || $pos[2]!=$poblacion)
	{
		$borrar_coordenadas = " ,latitud=NULL, longitud=NULL ";
	}
			
	
	$destinatario = str_replace("'", "''", $destinatario);
	$poblacion = str_replace("'", "''", $poblacion);
	$direccion = str_replace("'", "''", $direccion);
	$observaciones = str_replace("'", "''", $observaciones);
	
	
	
	$consulta="UPDATE direccioneshabituales SET destinatario='$destinatario', codigoPostal='$cp', poblacion='$poblacion', direccion='$direccion', telefono='$telefono', email='$email', movil='$movil', observaciones='$observaciones', pais='$pais', fechaModificacion=CURRENT_TIMESTAMP()";
	$consulta=$consulta.$borrar_coordenadas." WHERE idDireccionHabitual='$idDireccionHabitual'";	
	$result = mysqli_query($link,$consulta);
}
?>