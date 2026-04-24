<?php

include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
    exit();
}


$horarios = array();


$consulta='SELECT DATE_FORMAT(NOW(), "%H")';
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{

	$horaActual = $pos[0];

	$primeraHora = "";

	$consulta="SELECT idTraficoTipo, desde, hasta FROM traficotipohorarios WHERE idTraficoTipo='NOR' AND fijo = '0' ORDER BY desde, hasta";
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{
		$horario = array();
		
		$desde = explode(":", $pos[1]);		

		if($desde[0] > $horaActual && ($primeraHora == "" || $primeraHora == $desde[0]))
		{
			if(count($horarios) == 0)
				$primeraHora = $desde[0];
			
			
			array_push($horario, $pos[0]);
			array_push($horario, $pos[1]);
			array_push($horario, $pos[2]);

			array_push($horarios, $horario);
		}
	}

	$reversed = array_reverse($horarios);
	
	
	$consulta="SELECT idTraficoTipo, desde, hasta FROM traficotipohorarios WHERE idTraficoTipo='NOR' AND fijo = '1' ORDER BY desde, hasta";
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{
		$horario = array();

		$desde = explode(":", $pos[1]);

		if($desde[0] > $horaActual)
		{						
			array_push($horario, $pos[0]);
			array_push($horario, $pos[1]);
			array_push($horario, $pos[2]);
			
			array_push($reversed, $horario);
		}
	}
}


echo json_encode($reversed);

?>