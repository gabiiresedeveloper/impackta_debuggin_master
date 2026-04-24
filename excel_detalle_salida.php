<?php include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


require_once 'Classes/PHPExcel.php';


$idCliente=$_SESSION["idCliente"];
$idSalida = $_GET["idSalida"];


$salida = array();


$consulta="SELECT lsl.identificadorBulto, lsl.cantidad, ''
FROM logisticasalidas ls 
JOIN logisticasalidaslineas lsl ON ls.idLogisticaSalida=lsl.idLogisticaSalida 
WHERE ls.idCliente='$idCliente' AND ls.idLogisticaSalida='$idSalida' AND lsl.idPack is NULL";

$resultMani = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($resultMani))
{
	array_push($salida, $pos);
}




$consulta="SELECT '', (SELECT ROUND((lsl.cantidad / cantidad),0) FROM logisticapackslineas lpl WHERE lpl.idPack=lp.idPack AND lpl.identificadorBulto=lsl.identificadorBulto), lp.idPack 
FROM logisticasalidaslineas lsl 
JOIN logisticapacks lp ON lp.idPack = lsl.idPack 
WHERE lsl.idLogisticaSalida = '$idSalida' AND lsl.idPack is NOT NULL 
GROUP BY lsl.idPack";

$resultMani = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($resultMani))
{
	array_push($salida, $pos);
}



if(count($salida) == 0)
{
	$consulta="SELECT lel.identificadorBulto, COUNT(*), ''
	FROM logisticasalidas ls 
	JOIN logisticaentradaslineas lel ON ls.idLogisticaSalida=lel.idLogisticaSalida 
	WHERE ls.idCliente='$idCliente' AND ls.idLogisticaSalida='$idSalida' AND lel.idPack is NULL
	GROUP BY lel.identificadorBulto, lel.idPack";
	
	$resultMani = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($resultMani))
	{
		array_push($salida, $pos);
	}
	
	
	
	
	$consulta="SELECT '', ROUND((tot.total / tot.unidades)), tot.idPack
	FROM 
		(SELECT lp.idPack, COUNT(*) as total, (SELECT cantidad FROM logisticapackslineas lpl WHERE lpl.idPack = lp.idPack AND lpl.identificadorBulto = lel.identificadorBulto) as unidades
		FROM logisticaentradaslineas lel 
		JOIN logisticapacks lp ON lp.idPack = lel.idPack 
		WHERE lel.idLogisticaSalida = '$idSalida' AND lel.idPack is NOT NULL 
		GROUP BY lel.idPack, lel.identificadorBulto) as tot 
	GROUP BY tot.idPack";
	
	$resultMani = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($resultMani))
	{
		array_push($salida, $pos);
	}
}



if(count($salida) > 0)
{
	// Crea un nuevo objeto PHPExcel
	$objPHPExcel = new PHPExcel();


	
	// Establecer propiedades
	$objPHPExcel->getProperties()
	->setCreator("Impackta")
	->setLastModifiedBy("Impackta")
	->setTitle("Pedido ".$idSalida)
	->setSubject("Pedido ".$idSalida)
	->setDescription("")
	->setKeywords("")
	->setCategory("");
	
	
	
	// Agregar Informacion
	
	$hoja = 0;
	$linea = 2;
	
	$objPHPExcel->setActiveSheetIndex($hoja)
	->setCellValue('A1', 'CODIGO')
	->setCellValue('B1', 'NOMBRE')
	->setCellValue('C1', 'UNIDADES')
	->setCellValue('D1', 'PACK');
	
	
	
	
	
	for($i=0;$i<count($salida);$i++)
	{
		$identificadorBulto = $salida[$i][0];
		$unidades = $salida[$i][1];
		$idPack = $salida[$i][2];
		
		
		$codigo = "";
		$nombre = "";
		$pack = "";
		
								
		
		if(empty($idPack))
		{
			$consulta="SELECT lm.codigo, lm.nombre FROM logisticamateriales lm WHERE lm.identificadorBulto='$identificadorBulto'";		
			$resultMani = mysqli_query($link,$consulta);
			if ($pos = mysqli_fetch_array($resultMani))
			{
				$codigo = $pos[0];
				$nombre = $pos[1];
			}
		}
		else
		{
			$pack = "Si";
			
			$consulta="SELECT lp.codigo, lp.nombre FROM logisticapacks lp WHERE lp.idPack='$idPack'";
		
			$resultMani = mysqli_query($link,$consulta);
			if ($pos = mysqli_fetch_array($resultMani))
			{
				$codigo = $pos[0];
				$nombre = $pos[1];
			}
		}
		
		
		$objPHPExcel->setActiveSheetIndex($hoja)
				
		->setCellValue('A'.$linea, $codigo)
		->setCellValue('B'.$linea, $nombre)
		->setCellValue('C'.$linea, $unidades)
		->setCellValue('D'.$linea, $pack);	
		
		
		$linea = $linea + 1;
	}
	
	
	
	
	// Renombrar Hoja
	$objPHPExcel->getActiveSheet()->setTitle('Pedido');
	
	
	
	
	
	for($i=0;$i<count($salida);$i++)
	{
		$unidades = $salida[$i][1];
		$idPack = $salida[$i][2];
		
		
		if(!empty($idPack))
		{
			$hoja = $hoja + 1;
			$nombreHoja = "";
			$linea = 2;
			
			$objWorkSheet = $objPHPExcel->createSheet($hoja);
									
			$objPHPExcel->setActiveSheetIndex($hoja)
			->setCellValue('A1', 'CODIGO')
			->setCellValue('B1', 'NOMBRE')
			->setCellValue('C1', 'UNIDADES')
			->setCellValue('D1', 'TOTAL');
			
			
			
			
			$consulta="SELECT lp.codigo, lp.nombre FROM logisticapacks lp WHERE lp.idPack='$idPack'";		
			$resultMani = mysqli_query($link,$consulta);
			if ($pos = mysqli_fetch_array($resultMani))
			{
				$nombreHoja = $pos[0];
				
			}
			
			
			
			$consulta="SELECT lm.codigo, lm.nombre, lpl.cantidad FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto=lm.identificadorBulto WHERE lpl.idPack='$idPack'";		
			$resultMani = mysqli_query($link,$consulta);
			while ($pos = mysqli_fetch_array($resultMani))
			{
				$codigo = $pos[0];
				$nombre = $pos[1];
				$cantidad = $pos[2];
				
				$total = $cantidad * $unidades;
				
				$objPHPExcel->setActiveSheetIndex($hoja)
				
				->setCellValue('A'.$linea, $codigo)
				->setCellValue('B'.$linea, $nombre)
				->setCellValue('C'.$linea, $cantidad)
				->setCellValue('D'.$linea, $total);	
				
				$linea = $linea + 1;
			}
			
			
			
			// Renombrar Hoja
			$objPHPExcel->getActiveSheet()->setTitle($nombreHoja);
		}
	}
	


	
	// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
	$objPHPExcel->setActiveSheetIndex(0);
	
	$fechaFichero = date("d/m/Y_H.m.s");
	$nombreFichero = "PEDIDO_".$idSalida."_".$idCliente."_".$fechaFichero.".xls";

	
	// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
	header('Content-Disposition: attachment;filename='.$nombreFichero);
	header('Cache-Control: max-age=0');
	$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
	$objWriter->save('php://output');
	exit;
}
?> 