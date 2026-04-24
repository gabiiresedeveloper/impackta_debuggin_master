<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}



require('mailing/MailinV3.php');

$idRecogida = $_POST["idRecogida"];

$respuesta = array();
$aprobado = false;
$error = "";




//COMPRUEBO SI EL PEDIDO YA HA SIDO DENEGADO O APROBADO
$consulta2="SELECT anulado FROM recogidas WHERE inactivo='0' AND idRecogida='$idRecogida'";
$resultDir2 = mysqli_query($link,$consulta2);
if ($pos2 = mysqli_fetch_row($resultDir2))
{
	if($pos2[0]=="0")
	{
		$error = "La recogida ".$idRecogida." ya ha sido aprobada anteriomente";
	}
	else
	{
		$error = "La recogida ".$idRecogida." ya ha sido denegada anteriomente";
	}
}	
else
{
	
	$consulta5="SELECT idUsuario FROM recogidas WHERE inactivo='1' and anulado='0' AND idRecogida='$idRecogida'";
	$resultDir5 = mysqli_query($link,$consulta5);
	if ($pos5 = mysqli_fetch_row($resultDir5))
	{
		$idUsuario = $pos5[0];
		
		
		
		
		$consulta3="UPDATE recogidas SET inactivo='0', fechaSolicitud=now() WHERE idRecogida='$idRecogida'";
		$resultDir3 = mysqli_query($link,$consulta3);
								
		//COMPRUEBO SI EL CLIENTE TIENE ACTIVO LA ALERTA DE APROBACIONES
		$consulta4="SELECT idUsuario, codigo, nombre, avisoRecogidasPendientesEmail FROM clientesusuarios WHERE avisoRecogidasPendientes='1' AND idUsuario='$idUsuario'";
		$result4 = mysqli_query($link,$consulta4);
		if ($pos4 = mysqli_fetch_array($result4))
		{
			$email = $pos4[1];
			$nombreUsuario = $pos4[2];
			
			$textoPlano = "Te informamos que tu recogida ".$idRecogida." bloqueada por el tipo de servicio, ha sido aprobado por el administrador.<br/>";
			$textoPlano = $textoPlano."Gracias";
			
			$consulta5="INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Recogidas', 'Recogida aprobada', '$textoPlano', '$idUsuario')";
			$result5 = mysqli_query($link,$consulta5);
			
			
			//SI TIENE LA ALERTA ACTIVA POR EMAIL LO MANDO
			if($pos4[3]=="1")
			{
								
				$mailin = new Mailin();												
				
				$data = array( "to" => array($email=>$nombreUsuario),
					"from" => array("informacion@impackta.net", "Impackta recogida aprobada"),
					"subject" => "Recogida aprobada",
					"text" => "Hola $nombreUsuario<br/>".$textoPlano,
					"html" => "Hola $nombreUsuario<br/>".$textoPlano,
					"headers" => array("Content-Type"=> "text/html; charset=iso-8859-1", "X-Mailin-custom"=>"my custom value", "X-Mailin-IP"=> "153.92.228.10", "X-Mailin-Tag" => "Recogida aprobada"),
				);
			
				
				$mailin->send_email($data);
			}				
		}
		
		
		$aprobado = true;
	}
	else
	{
		$error = "La recogida ".$idRecogida." ha sido eliminada antes de ser revisada por un administrador";
	}
}


array_push($respuesta, $aprobado);
array_push($respuesta, $error);


echo json_encode($respuesta);
?>