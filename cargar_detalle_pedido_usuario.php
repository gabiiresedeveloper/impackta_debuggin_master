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





<?php



$idLogisticaSalida = $_POST["salida"];





$consulta="SELECT ls.estado, ls.fecha, ls.destinatario, ls.direccion, ls.codigoPostal, ls.poblacion, ls.telefono, ls.movil, ls.email, ls.observaciones, ls.referencia, 
(SELECT nombre FROM servicios WHERE idServicio=ls.servicio) as servi, 
a.ultimoEstado, e.nombreParaCliente, e.color, s.nombre, a.destinatario, a.poblacionDestino, a.codigoPostalDestino, a.direccionDestino, a.telefonoDestino, a.movilDestino, 
a.emailDestino, ls.albaran, ls.subAlbaran, ls.adjunto   
FROM logisticasalidas ls 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
LEFT JOIN servicios s ON s.idServicio=a.servicio 
WHERE idLogisticaSalida='$idLogisticaSalida'";

$result = mysqli_query($link,$consulta);

if ($pos = mysqli_fetch_array($result))

{	

	$destinatario = $pos[2];
	$poblacion = $pos[5];
	$cp = $pos[4];
	$direccion = $pos[3];
	$telefono = $pos[6];
	$movil = $pos[7];
	$email = $pos[8];
	
	$servicio = $pos[11];
	
	$adjunto = $pos[25];
	
	
	$dia = substr($pos[1],8,2);

	$mes = substr($pos[1],5,2);

	$ano = substr($pos[1],0,4);

	$albaran = $pos[23].$pos[24];

	$fecha= $dia."/".$mes."/".$ano;

	
	$estado=$pos[0];
	$color = "#ffc900";

	

	if($estado=="PREPARADA")
		$color = "#9EDEF7";
	elseif($estado=="REALIZADA")
		$color = "#b4d143";
	elseif($estado=="Denegado")
         $color = "#EA7777";	

	
	
	if($pos[12]!='100' && !empty($pos[13]))
	{
		$estado = $pos[13];
		$color = $pos[14];
		
		$destinatario = $pos[16];
		$poblacion = $pos[17];
		$cp = $pos[18];
		$direccion = $pos[19];
		$telefono = $pos[20];
		$movil = $pos[21];
		$email = $pos[22];
	
		$servicio = $pos[15];
	}
	
	
	$estado = ucwords(strtolower($estado));
	

	?>

    

    <div style="float:left; width:100%; margin-bottom:20px;">

    	<div style="border: 1px solid <?php echo $color;?>; padding:7px; float:left; margin-right:38px; margin-top: 4px; color:<?php echo $color;?>">

        	<div style="float:left; display:inline;"><?php echo $estado;?></div>

        </div>

        

        <div style="float:left; width:350px;">

	    	<div class="ventana_titulo" style="width:100%; margin-bottom:0px;">Salida <?php echo $idLogisticaSalida; if(!empty($albaran)){ echo " | Albarán ".$albaran; }?></div>

    	    <div style="float:left; font-size-adjust:12px; margin-top:3px;"><?php echo $fecha;?></div>

        </div>

        

        <div class="ventana_close" onclick="$('#ventana_detalle_pedido').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>

    </div>

	

	    

        

	<div style="float:left; margin-top:15px; width:20px; text-align:center;"><img src="img/resumen_destino.png" width="19" height="15" /></div>

	<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:470px; overflow:hidden; height:17px; margin-top:15px;"><?php echo $destinatario;?></div>

	

	<div style="float:left; margin-top:12px; width:20px; text-align:center;"><img src="img/punto_mapa.png" width="12" height="17" /></div>

	<div style="float:left; margin-left:10px; width:470px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $direccion.". ".$cp.", ".$poblacion;?></div>

	

	<div style="float:left; margin-top:12px; width:20px; text-align:center;"><img src="img/telefono2.png" width="19" height="19" /></div>

	<div style="float:left; margin-left:10px; width:470px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $telefono." | ".$movil;?></div>

	

	<div style="float:left; margin-top:15px; width:20px; text-align:center; margin-bottom:10px;"><img src="img/email2.png" width="20" height="12" /></div>

	<div style="float:left; margin-left:10px; width:470px; overflow:hidden; height:17px; margin-top:12px; margin-bottom:10px;"><?php echo $email;?></div>

	

	

	

	<div style="float:left; margin-top:14px; width:20px; text-align:center;"><img src="img/resumen_servicio.png" width="19" height="15" /></div>

	<div style="float:left; margin-left:10px; width:470px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $servicio;?></div>

    

	<div style="float:left; width:100%; overflow:hidden; height:17px; margin-top:12px;">Referencia: <?php echo $pos[10];?></div>

    <div style="float:left; width:100%; overflow:hidden; height:17px; margin-top:12px;">Observaciones: <?php echo $pos[9];?></div>

	

	<div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>	

	<?php

}





?>

<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:10px; margin-bottom:5px;">
    <div style="float:left">Contenido</div>
    <div style="float:right; cursor:pointer;" onclick="window.open('excel_detalle_salida.php?idSalida=<?php echo $idLogisticaSalida;?>');" onmousemove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" width="15" height="15" /></div>
    
    <?php
	if(!empty($adjunto))
	{
		?>
	    <div style="float:right; cursor:pointer; margin-right: 10px;" onclick="window.open('../myImpackta/salidas/<?php echo $adjunto;?>');" onmousemove="mostrar_title('Descargar adjunto', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/adjunto2.png" width="15" height="17" /></div>
        <?php
	}
	?>

</div>



<div style="float:left; width:100%; height:270px; overflow:auto;">

<?php





$consulta="SELECT idLogisticaSalida FROM logisticasalidaslineas WHERE idLogisticaSalida='$idLogisticaSalida' LIMIT 1";

$result = mysqli_query($link,$consulta);

if ($pos = mysqli_fetch_array($result))

{

	//PRODUCTOS NORMALES

	$consulta3="SELECT lm.nombre, lsl.cantidad, lm.imagen, lm.codigo  
        FROM logisticasalidaslineas lsl 
        JOIN logisticamateriales lm ON lm.identificadorBulto=lsl.identificadorBulto 
        WHERE idLogisticaSalida='$idLogisticaSalida' AND idPack is NULL";

        
	$result3 = mysqli_query($link,$consulta3);

	while ($pos3 = mysqli_fetch_array($result3))

	{	

		?>

		<div style="float:left; width:100%; margin-top:15px;">

        	<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-color:#FFF; <?php if(!empty($pos3[2])){?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos3[2];?>) <?php }?>"></div>
                    <div style="float:left; margin-left:20px; width:calc(100% - 160px); margin-top:9px;">
                        <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%;"><?php echo $pos3[0];?></div>
                        <div style="float:left; width:100%;">Ref. <?php echo $pos3[3];?></div>
                    </div>
                    
                    
			
                        

			<div style="float:left; margin-top:15px;">x <?php echo $pos3[1];?></div>

		</div>

		<?php

	}

	

	//PACKS

	$consulta3="SELECT lp.idPack, lp.nombre, 
        (SELECT ROUND((lsl.cantidad / cantidad),0) FROM logisticapackslineas lpl WHERE lpl.idPack=lp.idPack AND lpl.identificadorBulto=lsl.identificadorBulto), lp.imagen, lp.codigo  
        FROM logisticasalidaslineas lsl 
        JOIN logisticapacks lp ON lp.idPack = lsl.idPack 
        WHERE lsl.idLogisticaSalida = '$idLogisticaSalida' AND lsl.idPack is NOT NULL 
        GROUP BY lsl.idPack";

	$result3 = mysqli_query($link,$consulta3);

	while ($pos3 = mysqli_fetch_array($result3))

	{	

		$idPack = $pos3[0];

		

		?>

		<div style="float:left; width:100%; margin-top:15px;">

        	<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-color:#FFF; <?php if(!empty($pos3[3])){?>  background-image:url(https://www.impackta.com/myImpackta/img/packs/<?php echo $pos3[3];?>) <?php }?>"></div>

			<div style="float:left; margin-left:20px; width:calc(100% - 160px); margin-top:9px;">
                        <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%;"><?php echo $pos3[1];?></div>
                        <div style="float:left; width:100%;">Ref. <?php echo $pos3[4];?></div>
                    </div>

			<div style="float:left; margin-top:15px;">x <?php echo $pos3[2];?></div>

		</div>

		<?php

		

		$consulta4="SELECT lm.nombre, lpl.cantidad FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";

		$result4 = mysqli_query($link,$consulta4);

		while ($pos4 = mysqli_fetch_array($result4))

		{

			?>

			<div style="float:left; width:100%; font-size:12px; margin-top:10px;">

				<div style="float:left; margin-left:115px; width:calc(100% - 180px);"><?php echo $pos4[0];?></div>

				<div style="float:left;"><?php echo $pos4[1];?> x pack</div>

			</div>

			<?php

		}

	}

}

else

{

	//PRODUCTOS NORMALES

	$consulta3="SELECT lm.nombre, COUNT(*), lm.imagen, lm.codigo  
        FROM logisticaentradaslineas lel 
        JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
        WHERE idLogisticaSalida='$idLogisticaSalida' AND idPack is NULL GROUP BY lel.identificadorBulto";

	$result3 = mysqli_query($link,$consulta3);

	while ($pos3 = mysqli_fetch_array($result3))

	{	

		?>

		<div style="float:left; width:100%; margin-top:15px;">

        	<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; <?php if(!empty($pos3[2])){?>  background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos3[2];?>) <?php }?>"></div>

			<div style="float:left; margin-left:20px; width:calc(100% - 160px); margin-top:9px;">
                        <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%;"><?php echo $pos3[0];?></div>
                        <div style="float:left; width:100%;">Ref. <?php echo $pos3[3];?></div>
                    </div>

			<div style="float:left;">x <?php echo $pos3[1];?></div>

		</div>

		<?php

	}

	

	

	//PACKS

	$consulta3="SELECT tot.idPack, tot.nombre, ROUND((tot.total / tot.unidades)), tot.imagen, tot.codigo   
        FROM (SELECT lp.idPack, lp.nombre, COUNT(*) as total, 
        (SELECT cantidad FROM logisticapackslineas lpl WHERE lpl.idPack = lp.idPack AND lpl.identificadorBulto = lel.identificadorBulto) as unidades, lp.imagen, lp.codigo  
        FROM logisticaentradaslineas lel 
        JOIN logisticapacks lp ON lp.idPack = lel.idPack 
        WHERE lel.idLogisticaSalida = '$idLogisticaSalida' AND lel.idPack is NOT NULL 
        GROUP BY lel.idPack, lel.identificadorBulto) as tot 
        GROUP BY tot.idPack";

	$result3 = mysqli_query($link,$consulta3);

	while ($pos3 = mysqli_fetch_array($result3))

	{	

		$idPack = $pos3[0];

		

		?>

		<div style="float:left; width:100%; margin-top:15px;">

        	<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; <?php if(!empty($pos3[3])){?>  background-image:url(https://www.impackta.com/myImpackta/img/packs/<?php echo $pos3[3];?>) <?php }?>"></div>
                        <div style="float:left; margin-left:20px; width:calc(100% - 160px); margin-top:9px;">
                        <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%;"><?php echo $pos3[1];?></div>
                        <div style="float:left; width:100%;">Ref. <?php echo $pos3[4];?></div>
                    </div>
                

			<div style="float:left;">x <?php echo $pos3[2];?></div>

		</div>

		<?php

		

		$consulta4="SELECT lm.nombre, lpl.cantidad FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";

		$result4 = mysqli_query($link,$consulta4);

		while ($pos4 = mysqli_fetch_array($result4))

		{

			?>

			<div style="float:left; width:100%; font-size:12px; margin-top:10px;">

				<div style="float:left; margin-left:115px; width:calc(100% - 180px);"><?php echo $pos4[0];?></div>

				<div style="float:left;"><?php echo $pos4[1];?> x pack</div>

			</div>

			<?php

		}

	}

}

?>

</div>

