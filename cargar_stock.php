<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];

$seleccionPack = "false";

if(isset($_POST["seleccionPack"]))
	$seleccionPack = $_POST["seleccionPack"];

$stock = array();

$consulta="SELECT lm.codigo, lm.nombre, (COUNT(*) - (SELECT IFNULL((SELECT SUM(lsl.cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON ls.idLogisticaSalida=lsl.idLogisticaSalida WHERE ls.estado<>'Denegado' AND lsl.identificadorBulto=lel.identificadorBulto),0))) FROM logisticaentradaslineas lel JOIN logisticamateriales lm ON lel.identificadorBulto = lm.identificadorBulto WHERE lm.idCliente = '$idCliente' AND lel.fechaEntrada is not NULL AND lel.idLogisticaSalida is NULL GROUP BY lel.identificadorBulto ";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{			
	$s = array();
	
	array_push($s, "producto");
	array_push($s, $pos[0]);
	array_push($s, $pos[1]);
	
	array_push($stock, $s);
}


if($seleccionPack=="false")
{
	$consulta = "SELECT lp.codigo, lp.nombre FROM logisticapacks lp WHERE lp.anulado='0' AND idCliente='".$idCliente."'";
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{
		$s = array();
		
		array_push($s, "pack");
		array_push($s, $pos[0]);
		array_push($s, $pos[1]);
		
		array_push($stock, $s);
	}
}


echo json_encode($stock);
?>