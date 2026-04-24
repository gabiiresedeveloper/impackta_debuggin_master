<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$nombreUsuario = $_SESSION["nombreUsuario"];

$recogida = $_POST["recogida"];

$respuesta = array();
$borrar=false;
$estado="";

//CAPTURO EL ULTIMO ESTADO DE LA RECOGIDA
$consulta="SELECT estado FROM recogidasseguimiento WHERE idRecogida='$recogida' ORDER by fecha DESC";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($resultDir))
{
	$estado=$pos['estado'];
}


if($estado=="R0")
{
	$actualizarWidget="UPDATE recogidas SET anulado='1', usuarioAnulado='$nombreUsuario', fechaAnulado=CURRENT_TIME() WHERE idRecogida='$recogida'";
	$result = mysqli_query($link,$actualizarWidget);
	
	$borrar=true;
}
elseif($estado=="PROCESADA" || $estado=="TRAMITADA")
{
	$fechaEstado = date("Y/m/d H:i:s");

	$consulta="INSERT INTO recogidasseguimiento(idRecogida,estado,fecha) VALUES('$recogida','POR ANULAR','$fechaEstado')";
	$result = mysqli_query($link,$consulta);
	
	$borrar=true;
}


array_push($respuesta, $borrar);


echo json_encode($respuesta);
?>