<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];

$idTrafico = $_POST["idTrafico"];

$respuesta = array();
$totalLineas = 0;


$consulta2="SELECT COUNT(*) FROM traficolineas WHERE idTrafico='$idTrafico'";
$result2 = mysqli_query($link,$consulta2);
if ($pos2 = mysqli_fetch_array($result2))
{
	$totalLineas = $pos2[0];
}


$consulta2="SELECT COUNT(*) FROM trafico WHERE idTrafico='$idTrafico' AND estado<>'Sin Asignar'";
$result2 = mysqli_query($link,$consulta2);
if ($pos2 = mysqli_fetch_array($result2))
{
	$totalLineas = $totalLineas + $pos2[0];
}


if($totalLineas==0)
{
	$actualizarWidget="UPDATE trafico SET estado='Anulado', fechaModificacion=CURRENT_TIMESTAMP() WHERE idTrafico='$idTrafico'";
	$result = mysqli_query($link,$actualizarWidget);
	
	if($idEmpresa=="SAB")
	{
		$destinatario = "801sabino@tourlineexpress.com,801attcliente@tourlineexpress.com,801attcliente2@tourlineexpress.com"; 
		$asunto = "Llamada anulada"; 
		$cuerpo = 'El cliente: '.$idCliente." ha anulado la llamada"; 
		
		//para el envío en formato HTML 
		$headers = "MIME-Version: 1.0\r\n"; 
		$headers .= "Content-type: text/html; charset=iso-8859-1\r\n"; 
		
		//dirección del remitente 
		$headers .= "From: Impackta <info@impackta.com>\r\n"; 
												
		mail($destinatario,$asunto,$cuerpo,$headers);
	}
	
	array_push($respuesta, true);
}
else
{
	array_push($respuesta, false);
}


echo json_encode($respuesta);
?>