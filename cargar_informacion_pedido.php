<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}



$idLogisticaSalida = $_POST["idLogisticaSalida"];

$respuesta = array();


$consulta="SELECT idLogisticaSalida FROM logisticasalidaslineas WHERE idLogisticaSalida='$idLogisticaSalida' LIMIT 1";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	
	
	//PRODUCTOS NORMALES
	$consulta3="SELECT lm.nombre, lsl.cantidad, lm.imagen, lm.identificadorBulto, lm.codigo FROM logisticasalidaslineas lsl JOIN logisticamateriales lm ON lm.identificadorBulto=lsl.identificadorBulto WHERE idLogisticaSalida='$idLogisticaSalida' AND idPack is NULL";
	$result3 = mysqli_query($link,$consulta3);
	while ($pos3 = mysqli_fetch_array($result3))
	{	
		$producto = array();
		
		array_push($producto, "producto");
		array_push($producto, $pos3[3]);
		array_push($producto, $pos3[4]);
		array_push($producto, $pos3[0]);
		array_push($producto, intval($pos3[1]));
		array_push($producto, $pos3[2]);
		
		
		array_push($respuesta, $producto);
	}
	
	//PACKS
	$consulta3="SELECT lp.idPack, lp.nombre, (SELECT ROUND((lsl.cantidad / cantidad),0) FROM logisticapackslineas lpl WHERE lpl.idPack=lp.idPack AND lpl.identificadorBulto=lsl.identificadorBulto), lp.codigo, lp.imagen FROM logisticasalidaslineas lsl JOIN logisticapacks lp ON lp.idPack = lsl.idPack WHERE lsl.idLogisticaSalida = '$idLogisticaSalida' AND lsl.idPack is NOT NULL GROUP BY lsl.idPack";
	$result3 = mysqli_query($link,$consulta3);
	while ($pos3 = mysqli_fetch_array($result3))
	{	
		$idPack = $pos3[0];
		
		$producto = array();
		
		array_push($producto, "pack");
		array_push($producto, $pos3[0]);
		array_push($producto, $pos3[3]);
		array_push($producto, $pos3[1]);
		array_push($producto, intval($pos3[2]));
		array_push($producto, $pos3[4]);
		
		
		
		$consulta4="SELECT lm.identificadorBulto, lm.codigo, lm.nombre, lpl.cantidad, lm.imagen FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$detallePack = array();
			
			array_push($detallePack, $pos4[0]);
			array_push($detallePack, $pos4[1]);
			array_push($detallePack, $pos4[2]);
			array_push($detallePack, intval($pos4[3]));
			array_push($detallePack, $pos4[4]);
				
			array_push($producto, $detallePack);
		}
		
		array_push($respuesta, $producto);
	}
}
else
{	
	//PRODUCTOS NORMALES
	$consulta3="SELECT lm.nombre, COUNT(*), lm.imagen, lm.identificadorBulto, lm.codigo FROM logisticaentradaslineas lel JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto WHERE idLogisticaSalida='$idLogisticaSalida' AND idPack is NULL GROUP BY lel.identificadorBulto";
	$result3 = mysqli_query($link,$consulta3);
	while ($pos3 = mysqli_fetch_array($result3))
	{	
		$producto = array();
		
		array_push($producto, "producto");
		array_push($producto, $pos3[3]);
		array_push($producto, $pos3[4]);
		array_push($producto, $pos3[0]);
		array_push($producto, intval($pos3[1]));
		array_push($producto, $pos3[2]);
		
		array_push($respuesta, $producto);
	}
	
	
	//PACKS
	$consulta3="SELECT tot.idPack, tot.nombre, ROUND((tot.total / tot.unidades)), tot.codigo, tot.imagen  FROM (SELECT lp.idPack, lp.nombre, COUNT(*) as total, (SELECT cantidad FROM logisticapackslineas lpl WHERE lpl.idPack = lp.idPack AND lpl.identificadorBulto = lel.identificadorBulto) as unidades, lp.codigo, lp.imagen FROM logisticaentradaslineas lel JOIN logisticapacks lp ON lp.idPack = lel.idPack WHERE lel.idLogisticaSalida = '$idLogisticaSalida' AND lel.idPack is NOT NULL GROUP BY lel.idPack, lel.identificadorBulto) as tot GROUP BY tot.idPack";
	
	$result3 = mysqli_query($link,$consulta3);
	while ($pos3 = mysqli_fetch_array($result3))
	{	
		$idPack = $pos3[0];
		
		$producto = array();
		
		array_push($producto, "pack");
		array_push($producto, $pos3[0]);
		array_push($producto, $pos3[3]);
		array_push($producto, $pos3[1]);
		array_push($producto, intval($pos3[2]));
		array_push($producto, $pos3[4]);
		
		
		
		$packs = array();
		
		
		
		$consulta4="SELECT lm.identificadorBulto, lm.codigo, lm.nombre, lpl.cantidad, lm.imagen FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";
	
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$detallePack = array();
			
			array_push($detallePack, $pos4[0]);
			array_push($detallePack, $pos4[1]);
			array_push($detallePack, $pos4[2]);
			array_push($detallePack, intval($pos4[3]));
			array_push($detallePack, $pos4[4]);
												
			array_push($packs, $detallePack);
			
		}
		
		
		array_push($producto, $packs);
		
		array_push($respuesta, $producto);
	}
}



echo json_encode($respuesta);
?>