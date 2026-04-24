<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"]; 
$usuarios = json_decode($_POST["usuarios"], true);

$respuesta = array();

$periodo = $_POST["periodo"];

$fechaDesde = date('Y-m-01');
$fechaHasta = date('Y-m-d');

$diaMax = date('d');

if($periodo=="mesanterior")
{
	$fecha = date('Y-m-j');
	$nuevafecha = strtotime ( '-1 month' , strtotime ( $fecha ) ) ;
	$fechaDesde = date ( 'Y-m-01' , $nuevafecha );
	$fechaHasta = date ( 'Y-m-31' , $nuevafecha );	
	$mes = date ( 'm' , $nuevafecha );
	$ano = date ( 'Y' , $nuevafecha );
	$diasMes = array("", 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
	
	$diaMax = $diasMes[intval($mes)];
	
	if (intval($mes) == 2 && (((intval($ano) % 4 == 0) && (intval($ano) % 100 != 0)) || (intval($ano) % 400 == 0)))
	   $diaMax = 29;  
}


$dia = 1;


$consulta = "SELECT COUNT(*), cu.nombre FROM recogidas r JOIN clientesusuarios cu ON r.idUsuario=cu.idUsuario WHERE r.idCliente = '$idCliente' AND r.fecha between '$fechaDesde' AND '$fechaHasta' AND r.anulado='0' AND (";

for($i=0;$i<count($usuarios);$i++)
{
	if($i==0)
		$consulta .= " r.idUsuario='".$usuarios[$i]."' ";
	else
		$consulta .= " OR r.idUsuario='".$usuarios[$i]."' ";
}

$consulta .= ") GROUP by r.idUsuario";
	
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{	
	$r = array();
	
	array_push($r, $pos[0]);
	array_push($r, $pos[1]);
	
	array_push($respuesta, $r);		
}


echo json_encode($respuesta);
?>