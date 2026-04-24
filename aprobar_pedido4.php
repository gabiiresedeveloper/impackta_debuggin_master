<?php

include('connect.php');



if ($_SESSION["idUsuario"] == false)

{

	header("Location: index.php");

}





require('mailing/MailinV3.php');



$idSalida = $_POST["idSalida"];



$respuesta = array();

$aprobado = false;

$error = "";





//COMPRUEBO SI EL PEDIDO YA HA SIDO DENEGADO O APROBADO

$consulta2="SELECT estado, fecha FROM logisticasalidasseguimiento WHERE (estado='Denegado' OR estado='Aprobado') AND idLogisticaSalida='$idSalida'";

$resultDir2 = mysqli_query($link,$consulta2);

if ($pos2 = mysqli_fetch_row($resultDir2))

{

	$estado = $pos2[0];

	

	$dia = substr($pos2[1],8,2);

	$mes = substr($pos2[1],5,2);

	$ano = substr($pos2[1],0,4);

	$hora = substr($pos2[1],11,5);

		

	$fecha= $dia."-".$mes."-".$ano." ".$hora."h";

	

	

	$error = "El pedido: ".$idSalida." fue ".$estado." el ".$fecha;

}	

else

{

	$consulta2="UPDATE logisticasalidas SET estado='PENDIENTE', fechaEstado=CURRENT_TIMESTAMP() WHERE idLogisticaSalida='$idSalida'";

	$resultDir2 = mysqli_query($link,$consulta2);

	

	$consulta3="INSERT INTO logisticasalidasseguimiento(idLogisticaSalida, estado) VALUES('$idSalida', 'Aprobado')";

	$result3 = mysqli_query($link,$consulta3);

	

	$consulta3="INSERT INTO logisticasalidasseguimiento(idLogisticaSalida, estado) VALUES('$idSalida', 'PENDIENTE')";

	$result3 = mysqli_query($link,$consulta3);

	

	//COMPRUEBO SI EL CLIENTE TIENE ACTIVO LA ALERTA DE APROBACIONES

	$consulta4="SELECT cu.idUsuario, cu.codigo, cu.nombre, cu.avisoLogisticaEmail FROM clientesusuarios cu JOIN logisticasalidas ls ON ls.idUsuario=cu.idUsuario WHERE cu.avisoAprobacion='1'";

	$result4 = mysqli_query($link,$consulta4);

	if ($pos4 = mysqli_fetch_array($result4))

	{

		$idUsuarioPedido = $pos4[0];

		$email = $pos4[1];

		$nombreUsuario = $pos4[2];

		

		$textoPlano = "Te informamos que tu pedido ".$idSalida." bloqueado por exceso de pedidos semanales, ha sido aprobado por el administrador.<br/>";

		$textoPlano = $textoPlano."Gracias";

		

		$consulta5="INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Logística', 'Pedido aprobado', '$textoPlano', '$idUsuarioPedido')";

		$result5 = mysqli_query($link,$consulta5);

		

		

		//SI TIENE LA ALERTA ACTIVA POR EMAIL LO MANDO

		if($pos4[3]=="1")

		{

							

			$mailin = new Mailin();												

			

			$data = array( "to" => array($email=>$nombreUsuario),

				"from" => array("informacion@impackta.net", "Impackta pedido aprobado"),

				"subject" => "Pedido aprobado",

				"text" => "Hola $nombreUsuario<br/>".$textoPlano,

				"html" => "Hola $nombreUsuario<br/>".$textoPlano,

				"headers" => array("Content-Type"=> "text/html; charset=iso-8859-1", "X-Mailin-custom"=>"my custom value", "X-Mailin-IP"=> "153.92.228.10", "X-Mailin-Tag" => "Pedido aprobado"),

			);

			

			

			$mailin->send_email($data);

		}	
		
		
		
		if(isset($_POST["idMensaje"]))
		{
			$consulta5="DELETE FROM mensajes WHERE idMensaje='".$_POST["idMensaje"]."'";
			$result5 = mysqli_query($link,$consulta5);
		}

	}

	

	$aprobado = true;

}



array_push($respuesta, $aprobado);

array_push($respuesta, $error);



echo json_encode($respuesta);



?>





