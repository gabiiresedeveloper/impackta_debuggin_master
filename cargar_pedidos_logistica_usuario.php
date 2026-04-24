<?php

include('connect.php');



if ($_SESSION["idUsuario"] == false)

{

	header("Location: index.php");

}



?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />



<script type="text/javascript" charset="utf-8">

function abrir_detalle_pedido(salida){

	$('#sombra').fadeIn(100);

	

	var parametros = {"salida": salida};

	

	$.ajax({

		data:  parametros,

		url:   'cargar_detalle_pedido_usuario.php',

		type:  'post',

		success:  function (response) {		

			

			$("#mostar_detalle_pedido").html(response);

			

			$('#ventana_detalle_pedido').delay(100);

			$('#ventana_detalle_pedido').fadeIn(300);

		}

	});

}

</script>







<!-- DETALLE PEDIDO -->

<div class="ventana" id="ventana_detalle_pedido" style="width:500px; height:600px; margin-left:-250px; margin-top:-300px; padding:15px;">    

   <div id="mostar_detalle_pedido" style="float:left; width:100%; height:458px;"></div>

</div>





<?php

$idUsuario = $_SESSION["idUsuario"];

$num = 0;



$consulta="SELECT ls.idLogisticaSalida, ls.fecha, ls.destinatario, ls.estado, a.ultimoEstado, e.nombreParaCliente, e.color, a.destinatario 
FROM logisticasalidas ls 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
WHERE ls.idUsuario='$idUsuario' ORDER BY ls.fecha DESC LIMIT 10";

$result = mysqli_query($link,$consulta);

while ($pos = mysqli_fetch_array($result))

{			

	$idLogisticaSalida = $pos[0];

	$destinatario = $pos[2];

	$num = $num + 1;

	

	$dia = substr($pos[1],8,2);

	$mes = substr($pos[1],5,2);

	$ano = substr($pos[1],0,4);

	$hora = substr($pos[1],11,5);



	

	$fecha= $dia."-".$mes."-".$ano." ".$hora."h";

	

	$estado = $pos[3];

	$color = "#ffc900";

	

	if($estado=="PREPARADA")

		$color = "#9EDEF7";

	elseif($estado=="REALIZADA")

		$color = "#b4d143";

	elseif($estado=="Denegado")

		$color = "#EA7777";




	if($pos[4]!='100' && !empty($pos[5]))
	{
		$estado = $pos[5];
		$color = $pos[6];
		
		$destinatario = $pos[7];
	}
	
	
	$estado = ucwords(strtolower($estado));

	?>

	<div style="float:left; width:100%; background:<?php echo $color;?>; padding-bottom:10px;">

    	<div style="float:left; color:#FFF; width:100%;">

            <div style="float:left; margin-left:10px; margin-top: 13px;"><img src="img/reloj_2.png" width="20" height="20" /></div>

        	<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 15px;"><?php echo $fecha;?></div>

            <div style="float:right; margin-top: 9px; margin-right:8px; border: 1px solid #FFF; padding:5px;"><?php echo $estado;?></div>

        </div>

        

        <div style="float:left; color:#FFF; width:100%;">

        	<div style="float:left; margin-left:14px; margin-top: 13px;"><img src="img/ubicacion.png" width="12" height="17" /></div>

            <div style="float:left; margin-left:13px; margin-top: 15px;"><?php echo $destinatario;?></div>

        </div>

    </div>

    

    <div style="float:left; width:100%; background:#F0F0F1; margin-bottom:20px;">

    	<?php

		//SI LA SALIDA YA A SIDO PROCESADA POR ALMACEN LEO DIRECTAMENTE EN LAS LINEAS DE ENTRADA SINO EN LAS LINEAS PENDIENTES DE SALIDA

		

		$consulta2="SELECT idLogisticaSalida FROM logisticaentradaslineas WHERE idLogisticaSalida='$idLogisticaSalida' LIMIT 1";

		$result2 = mysqli_query($link,$consulta2);

		if ($pos2 = mysqli_fetch_array($result2))

		{	

			//PRODUCTOS NORMALES

			$consulta3="SELECT lm.nombre, COUNT(*) FROM logisticaentradaslineas lel JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto WHERE idLogisticaSalida='$idLogisticaSalida' AND idPack is NULL GROUP BY lel.identificadorBulto";

			$result3 = mysqli_query($link,$consulta3);

			while ($pos3 = mysqli_fetch_array($result3))

			{	

				?>

                <div style="float:left; width:100%; font-size:12px; margin-top:15px;">

                	<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:20px; width:calc(100% - 90px);"><?php echo $pos3[0];?></div>

                	<div style="float:left;">x <?php echo $pos3[1];?></div>

                </div>

                <?php

			}

			

			

			//PACKS

			$consulta3="SELECT tot.idPack, tot.nombre, ROUND((tot.total / tot.unidades)) FROM (SELECT lp.idPack, lp.nombre, COUNT(*) as total, (SELECT cantidad FROM logisticapackslineas lpl WHERE lpl.idPack = lp.idPack AND lpl.identificadorBulto = lel.identificadorBulto) as unidades FROM logisticaentradaslineas lel JOIN logisticapacks lp ON lp.idPack = lel.idPack WHERE lel.idLogisticaSalida = '$idLogisticaSalida' AND lel.idPack is NOT NULL GROUP BY lel.idPack, lel.identificadorBulto) as tot GROUP BY tot.idPack";

			$result3 = mysqli_query($link,$consulta3);

			while ($pos3 = mysqli_fetch_array($result3))

			{	

				$idPack = $pos3[0];

				

				?>

                <div style="float:left; width:100%; font-size:12px; margin-top:15px;">

                	<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:20px; width:calc(100% - 90px);">Pack: <?php echo $pos3[1];?></div>

                	<div style="float:left;">x <?php echo $pos3[2];?></div>

                </div>

                <?php

				

				$consulta4="SELECT lm.nombre, lpl.cantidad FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";

				$result4 = mysqli_query($link,$consulta4);

				while ($pos4 = mysqli_fetch_array($result4))

				{

					?>

                    <div style="float:left; width:100%; font-size:12px; margin-top:10px;">

                        <div style="float:left; margin-left:40px; width:calc(100% - 110px);"><?php echo $pos4[0];?></div>

                        <div style="float:left;"><?php echo $pos4[1];?> x pack</div>

                    </div>

                    <?php

				}

			}

		}

		else

		{

			//PRODUCTOS NORMALES

			$consulta3="SELECT lm.nombre, lsl.cantidad FROM logisticasalidaslineas lsl JOIN logisticamateriales lm ON lm.identificadorBulto=lsl.identificadorBulto WHERE idLogisticaSalida='$idLogisticaSalida' AND idPack is NULL";

			$result3 = mysqli_query($link,$consulta3);

			while ($pos3 = mysqli_fetch_array($result3))

			{	

				?>

                <div style="float:left; width:100%; font-size:12px; margin-top:15px;">

                	<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:20px; width:calc(100% - 90px);"><?php echo $pos3[0];?></div>

                	<div style="float:left;">x <?php echo $pos3[1];?></div>

                </div>

                <?php

			}

			

			//PACKS

			$consulta3="SELECT lp.idPack, lp.nombre, (SELECT ROUND((lsl.cantidad / cantidad),0) FROM logisticapackslineas lpl WHERE lpl.idPack=lp.idPack AND lpl.identificadorBulto=lsl.identificadorBulto) FROM logisticasalidaslineas lsl JOIN logisticapacks lp ON lp.idPack = lsl.idPack WHERE lsl.idLogisticaSalida = '$idLogisticaSalida' AND lsl.idPack is NOT NULL GROUP BY lsl.idPack";

			$result3 = mysqli_query($link,$consulta3);

			while ($pos3 = mysqli_fetch_array($result3))

			{	

				$idPack = $pos3[0];

				

				?>

                <div style="float:left; width:100%; font-size:12px; margin-top:15px;">

                	<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:20px; width:calc(100% - 90px);">Pack: <?php echo $pos3[1];?></div>

                	<div style="float:left;">x <?php echo $pos3[2];?></div>

                </div>

                <?php

				

				$consulta4="SELECT lm.nombre, lpl.cantidad FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";

				$result4 = mysqli_query($link,$consulta4);

				while ($pos4 = mysqli_fetch_array($result4))

				{

					?>

                    <div style="float:left; width:100%; font-size:12px; margin-top:10px;">

                        <div style="float:left; margin-left:40px; width:calc(100% - 110px);"><?php echo $pos4[0];?></div>

                        <div style="float:left;"><?php echo $pos4[1];?> x pack</div>

                    </div>

                    <?php

				}

			}

		}

		?>

        

        <button class="boton" style="float:right; margin-right:10px; margin-top:30px; margin-bottom:10px;" onclick="abrir_detalle_pedido(<?php echo $idLogisticaSalida;?>);">Ver más detalles</button>

    </div>

    <?php

}







if($num==0)

{

	?>

	<div style='float:left; width:100%; margin-top:125px; text-align:center'><img src='img/alerta3.png' width='79' height='79' /></div>

    <div style='float:left; width:100%; margin-top:25px; margin-bottom:10px; text-align:center; font-family:"negrita", "negritaIE"; font-size: 18px'>Aún no has realizado<br />ningún pedido</div>

    <?php

}

?>

