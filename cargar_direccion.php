<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false){
	header("Location: index.php");
}

$idDireccion = $_POST["idDireccion"];
$direccion = array();

$consulta = "SELECT 
				dh.destinatario, 
				dh.codigo, 
				dh.codigoPostal, 
				dh.poblacion, 
				dh.direccion, 
				dh.telefono, 
				dh.movil, 
				dh.email, 
				dh.observaciones, 
				dh.avisoSMS, 
				dh.avisoEmail, 
				dh.personaContacto, 
				dh.pais 
			FROM direccionesHabituales dh 
			WHERE dh.idDireccionHabitual='".$idDireccion."'";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_row($resultDir)){
	array_push($direccion, $pos[0]);
	array_push($direccion, $pos[1]);
	array_push($direccion, $pos[2]);
	array_push($direccion, $pos[3]);
	array_push($direccion, $pos[4]);
	array_push($direccion, $pos[5]);
	array_push($direccion, $pos[6]);
	array_push($direccion, $pos[7]);
	array_push($direccion, $pos[8]);
	array_push($direccion, $pos[9]);
	array_push($direccion, $pos[10]);
	array_push($direccion, $pos[11]);
	
	$etiquetas = array();
	
	$consulta2="SELECT ce.idEtiqueta, ce.nombre, ce.color FROM clientesetiquetas ce JOIN direccioneshabitualesetiquetas dhe ON ce.idEtiqueta=dhe.idEtiqueta WHERE dhe.idDireccionHabitual='".$idDireccion."'";
	$resultDir2 = mysqli_query($link,$consulta2);
	while ($pos2 = mysqli_fetch_row($resultDir2)){
		$eti = array();
		array_push($eti, $pos2[0]);
		array_push($eti, $pos2[1]);
		array_push($eti, $pos2[2]);	
		array_push($etiquetas, $eti);
	}
	array_push($direccion, $etiquetas);
	array_push($direccion, $pos[12]);
}
echo json_encode($direccion);
?>