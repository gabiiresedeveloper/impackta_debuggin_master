<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

$idUsuario = $_SESSION["idUsuario"];


$mensajes = array();


$fecha = date('Y-m-j');
$nuevafecha = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$fechaAyer = date ( 'd/m/Y' , $nuevafecha );
$fechaHoy = date('d/m/Y');



$consulta="SELECT idNovedad, asunto, mensaje, fechaRegistro, fechaLeido FROM novedades WHERE idUsuario='".$idUsuario."' ORDER BY fechaRegistro DESC ";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	$men = array();
	
	$dia = substr($pos[3],8,2);
	$mes = substr($pos[3],5,2);
	$ano = substr($pos[3],0,4);
	$hora = substr($pos[3],11,5);
	
	$fecha = $dia."/".$mes."/".$ano;
	
	if($fecha==$fechaHoy)
	{
		$fecha = $hora." h";
	}
	elseif($fecha==$fechaAyer)
	{
		$fecha = "Ayer";
	}
	
	$leido="S";
	
	if(empty($pos[4]))
		$leido = "N";
	
	array_push($men, $pos[0]);
	array_push($men, $pos[1]);
	array_push($men, $pos[2]);
	array_push($men, $fecha);
	array_push($men, $leido);
		
	
	array_push($mensajes, $men);
}

echo json_encode($mensajes);
?>
