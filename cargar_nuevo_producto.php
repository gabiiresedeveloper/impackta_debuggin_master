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

$id = $_POST["identificadorBulto"];


$consulta="SELECT lel.identificadorBulto, lm.codigo, lm.nombre, lm.minimoStock, lm.maximoStock, lm.imagen, lm.descripcion, (COUNT(*) -
       (
                         SELECT IFNULL((
                                         SELECT SUM(lsl.cantidad)
                                         FROM logisticasalidaslineas lsl
                                              JOIN logisticasalidas ls ON
                                               ls.idLogisticaSalida =
                                                lsl.idLogisticaSalida
                                         WHERE ls.estado <> 'Denegado' AND
                                               lsl.identificadorBulto =
                                                lel.identificadorBulto
                                ), 0)
                       )) as stock, lm.adjunto, lm.unidadesLogisticas FROM logisticaentradaslineas lel JOIN logisticamateriales lm ON lel.identificadorBulto = lm.identificadorBulto ";


$consulta = $consulta." WHERE lm.identificadorBulto='$id' AND lel.fechaEntrada is not NULL AND lel.idLogisticaSalida is NULL ";


$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$nombre = $pos[2];
	$nombre = str_replace("'", "\'", $nombre);
	$imagen = $pos[5];
	
	
	$stock = $pos[7];
	$minimo = $pos[3];
	$maximo = $pos[4];		
	
	
	?>
    <div style="float:left; width:100%"><div class="ventana_titulo"><?php echo $pos[2];?></div><div class="ventana_close" onclick="$('#ventana_alerta_nuevo_producto').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    
    
    <div style="float:left; width:390px">
    	<div style="float:left;"><?php echo $pos[1];?></div>
        <?php
		if($pos[9]>1)
		{
			?><div style="float:left; margin-left:10px; background:#1ac1f0; color:#FFF; padding-left:3px; padding-right:3px;"><?php echo "Cajas de ".$pos[9]." un";?></div><?php
		}
		?>
    </div>
    
    
    <div style="float:left; width:390px; height:261px; margin-top:15px;">
		
        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:10px;">Descripción</div>
                
		<div style="float:left; width:100%; height:90px; overflow:auto">			
			<div style="float:left; width:100%;"><?php echo $pos[6];?></div>
        </div>
    
    	<div style="float:left; width:100%; margin-top:10px; margin-bottom:20px;">
            <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:16px;"><?php echo $pos[7];?>un</div>
            <?php
            if($pos[4]>0)
            {                
																
                $largo = ($stock * 390) / $maximo;

                $color = "#1AC1F0";
                
                if($stock <= $minimo)
                    $color = "#EA7777";
                elseif($stock > $maximo)
                {
                    $color = "#784a9a";
                    $largo = 390;
                }
                elseif($stock == $maximo)
                    $color = "#b4d143";
					
				
				
				if($color == "#1AC1F0")
				{
					$media = ($stock * 100) / $maximo;
				
					if($media<25)
						$color = "#ffc900";
				}
                
                ?>
                <div style="float:left; width:390px; background:#C8C9CB; height:10px; margin-top: 5px; margin-bottom:5px;">
                    <div style="float:left; height:10px; width:<?php echo $largo;?>px; background:<?php echo $color;?>"></div>
                </div>
                
                <div style="float:left; width:50%">Stock Mínimo: <?php echo $minimo;?></div>
                <div style="float:left; width:50%; text-align:right">Stock Máximo: <?php echo $maximo;?></div>
                <?php
            }
            ?>
        </div>
        
        <div style="float:left; width: 390px; height:60px; overflow:auto;">
        
        <?php
		$consulta2="SELECT ce.nombre, ce.color FROM logisticamaterialesetiquetas lme JOIN clientesetiquetas ce ON ce.idEtiqueta=lme.idEtiqueta WHERE lme.identificadorBulto='$id'";
		$result2 = mysqli_query($link,$consulta2);
		while ($pos2 = mysqli_fetch_array($result2))
		{
			?><div class="etiqueta" style="background:#<?php echo $pos2[1];?>; cursor:default"><div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos2[0];?></div></div><?php
		}		
		?>
        
        </div>
    </div>
    
    <div style="background:#FFF; float:left; width:240px; height:240px; margin-left:20px; background-repeat: no-repeat; background-size: contain; background-position: 50%; <?php if(!empty($pos[5])){?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos[5];?>); <?php } else { ?> background-image:url(img/sin_imagen.png) <?php }?>">
    
    <?php
	if(!empty($pos[10]))
	{
		?>
		<div style="float:right; margin-top:10px; margin-right:10px; cursor:pointer;" onMouseMove="mostrar_title('Descargar adjunto', event.pageY, event.pageX)" onMouseOut="ocultar_title();" onclick="window.open('https://impackta.com/myImpackta/adjunto/producto/<?php echo $pos[9];?>')"><img src="img/adjunto2.png" width="18" height="20" /></div>
        <?php
	}
	?>
    
    </div>
<?php
}
?>
