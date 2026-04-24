<?php

include('connect.php');



if (!isset($_GET["idSalida"]) || !isset($_GET["idUsuario"]) || !isset($_GET["idCliente"]))

{

	header("Location: https://impackta.com");

}





require('mailing/MailinV3.php');



$idSalida = $_GET["idSalida"];

$idUsuario = $_GET["idUsuario"];

$idClienteMd5 = $_GET["idCliente"];



?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<link rel="stylesheet" type="text/css" href="css/styles.css?ver=<?php echo rand();?>">





<style>

#encabezado{

	background:#00C0F3;

	padding-left:20px;

	padding-top:10px;

	padding-bottom:10px;

}



#central{

	padding:10px;

	position:fixed;

	background:#f1f1f1;

	width:300px;

	top:50%;

	left:50%;

	margin-left:-160px;

	margin-top:-100px;

	font-size: 24px;

	padding-bottom: 20px;

}

</style>



</head>

<body>



<div id="encabezado">

<img src="img/logo.png" width="148" height="30" style="cursor:pointer" onclick="window.open('https://www.impackta.com');"/>

</div>



<?php

//COMPRUEBO SI EL CODIGO DE USUARIO PERTENECE AL CLIENTE ENVIADO POR MD4

$consulta="SELECT idCliente FROM clientesusuarios WHERE idUsuario='".$idUsuario."'";

$resultDir = mysqli_query($link,$consulta);

if ($pos = mysqli_fetch_row($resultDir))

{

	$idCliente = md5($pos[0]);

			

	if($idClienteMd5==$idCliente)

	{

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

			

			?>           

             <div id="central">

             	<div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>

             	<div style="margin-top:20px; text-align:center;">El pedido: <?php echo $idSalida;?> fue <?php echo $estado;?> el <?php echo $fecha;?></div>

             </div>

            <?php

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

			$consulta4="SELECT idUsuario, codigo, nombre, avisoLogisticaEmail FROM clientesusuarios WHERE avisoAprobacion='1' AND idUsuario='$idUsuario'";

			$result4 = mysqli_query($link,$consulta4);

			if ($pos4 = mysqli_fetch_array($result4))

			{

				$email = $pos4[1];

				$nombreUsuario = $pos4[2];

				

				$textoPlano = "Te informamos que tu pedido ".$idSalida." bloqueado por exceso de pedidos semanales, ha sido aprobado por el administrador.<br/>";

				$textoPlano = $textoPlano."Gracias";

				

				$consulta5="INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Logística', 'Pedido aprobado', '$textoPlano', '$idUsuario')";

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

			}

			

			?>

            <div id="central">

            	<div style="width:100%; text-align:center;"><img src="img/spam_no.png" width="71" height="66" /></div>

            	<div style="margin-top:20px; text-align:center;">El pedido: <?php echo $idSalida;?> ha sido aprobado correctamente</div>

            </div>

            <?php

		}

	}

	else

	{

		?>   

        <div id="central">

        	<div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>

          	<div style="margin-top:20px; text-align:center;">Los datos facilitados para denegar el pedido son incorrectos</div>

        </div>

        <?php

	}

}

else

{

	?>   

    <div id="central">

    	<div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>

      	<div style="margin-top:20px; text-align:center;">Los datos facilitados para denegar el pedido son incorrectos</div>

    </div>

    <?php

}

?>

</body>

</html>





