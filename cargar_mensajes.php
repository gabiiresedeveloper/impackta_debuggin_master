<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

$idUsuario = $_SESSION["idUsuario"];
$limite = $_POST["limite"];


$fecha = date('Y-m-j');
$nuevafecha = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$fechaAyer = date ( 'd/m/Y' , $nuevafecha );
$fechaHoy = date('d/m/Y');



$mensajes = array();

$consulta="SELECT idMensaje, remitente, asunto, cuerpo, fechaRegistro, leido FROM mensajes WHERE idUsuario='".$idUsuario."' ORDER BY fechaRegistro DESC ".$limite;
// $consulta = "SELECT idMensaje, remitente, asunto, cuerpo, fechaRegistro, leido 
// FROM mensajes 
// WHERE idUsuario = '".$idUsuario."' 
// and leido = ''
// ORDER BY fechaRegistro DESC 
// LIMIT 1500";


$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	$men = array();
	
	$dia = substr($pos[4],8,2);
	$mes = substr($pos[4],5,2);
	$ano = substr($pos[4],0,4);
	$hora = substr($pos[4],11,5);
	
	$fecha = $dia."/".$mes."/".$ano;
	
	if($fecha==$fechaHoy)
	{
		$fecha = $hora." h";
	}
	elseif($fecha==$fechaAyer)
	{
		$fecha = "Ayer";
	}
	
	array_push($men, $pos[0]);
	array_push($men, $pos[1]);
	array_push($men, $pos[2]);
	array_push($men, $pos[3]);
	array_push($men, $fecha);
	array_push($men, $pos[5]);
		
	
	array_push($mensajes, $men);
}

echo json_encode($mensajes);
?>
