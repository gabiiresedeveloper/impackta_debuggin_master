<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
	exit();
}

$idFollowUp = $_POST["idFollowUp"]; 

$idCliente = $_SESSION["idCliente"]; 

$array = [];


	
	$array_meses = ["","Ene", "Feb", "Mar", "Abr","May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
	
	$fecha =  date("d-m-Y");
	$fechaF =  date("d-m-Y");
	
	
	$consulta = "SELECT sn.evento,
COUNT(sn.evento),
DATE_FORMAT(sn.fecha, '%Y-%m-%d'),
(
   SELECT CONCAT(MIN(DATE_FORMAT(a.fecha, '%Y-%m-%d')), ';', DATE_FORMAT(NOW(), '%Y-%m-%d'))
   FROM albaranes a 
   WHERE a.fecha >= DATE_FORMAT((SELECT f.fechaRegistro FROM followup f WHERE f.idFollowUp='$idFollowUp'), '%Y-%m-%d')
 ) AS rango
FROM seguimientonotificaciones sn
WHERE sn.idFollowUp = '$idFollowUp' AND
      (sn.`evento` = 'Abierto' or
      sn.`evento` = 'Click') 
      GROUP BY 3,
         1;";
		 
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{
		$fecha = explode(";", $pos[3])[0];
		$fechaF = explode(";", $pos[3])[1];
		$arr = [];
		array_push($arr, $pos[0]); //EVENTO
		array_push($arr, $pos[1]); //TOTAL
		array_push($arr, $pos[2]); //FECHA
		array_push($array, $arr);
	}
	array_push($array, $fecha);
	array_push($array, $fechaF);

	echo json_encode($array);
	
	?>