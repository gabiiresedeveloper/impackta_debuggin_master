<?php
include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
	exit();
}


$idCliente = $_SESSION["idCliente"];

$traficosfijos = array();

$consulta="SELECT tf.idTraficoFijo, tf.idDireccionHabitual, tf.lunes, tf.martes, tf.miercoles, tf.jueves, tf.viernes, tf.horaDesde, tf.horaLimite FROM traficofijos tf WHERE tf.idCliente='$idCliente' AND tf.activo='1' AND tf.idDireccionHabitual is not NULL";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$trafico = array();
	
	array_push($trafico, true);
	array_push($trafico, $pos[0]);
	array_push($trafico, $pos[1]);
	array_push($trafico, $pos[2]);
	array_push($trafico, $pos[3]);
	array_push($trafico, $pos[4]);
	array_push($trafico, $pos[5]);
	array_push($trafico, $pos[6]);
	array_push($trafico, $pos[7]);
	array_push($trafico, $pos[8]);
	
	array_push($traficosfijos, $trafico);
}


$consulta="SELECT tf.idTraficoFijo, tf.idDireccionHabitual, tf.lunes, tf.martes, tf.miercoles, tf.jueves, tf.viernes, tf.horaDesde, tf.horaLimite FROM traficofijostmp tf WHERE tf.idCliente='$idCliente'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$trafico = array();
	
	array_push($trafico, false);
	array_push($trafico, $pos[0]);
	array_push($trafico, $pos[1]);
	array_push($trafico, $pos[2]);
	array_push($trafico, $pos[3]);
	array_push($trafico, $pos[4]);
	array_push($trafico, $pos[5]);
	array_push($trafico, $pos[6]);
	array_push($trafico, $pos[7]);
	array_push($trafico, $pos[8]);
	
	array_push($traficosfijos, $trafico);
}

echo json_encode($traficosfijos);
?>