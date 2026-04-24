<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$albaran=$_POST['albaran'];
	
$alb = substr($albaran,0,7);
$subalb = substr($albaran,7,3);

$existe = false;

$respuesta = array();

$consulta="SELECT estado, fecha, hora, longitud, latitud FROM movilidad WHERE albaran='$alb' AND subAlbaran='$subalb' ORDER by fecha, hora";
$resulta = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($resulta))
{
	if($existe==false)
	{
		$existe = true;
		array_push($respuesta, $existe);
	}
	
	$dia = substr($pos[1],8,2);
	$mes = substr($pos[1],5,2);
	$ano = substr($pos[1],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;
	
	$movilidad = array();
	array_push($movilidad, $pos[0]);
	array_push($movilidad, $fecha);
	array_push($movilidad, $pos[2]);
	array_push($movilidad, $pos[3]);
	array_push($movilidad, $pos[4]);
	
	array_push($respuesta, $movilidad);
}

if($existe==false)
{
	array_push($respuesta, $existe);
}

echo json_encode($respuesta);
?>