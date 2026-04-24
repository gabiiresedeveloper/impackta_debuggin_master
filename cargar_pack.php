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

$id = $_POST["id"];

$consulta="SELECT lp.idPack, lp.codigo, lp.nombre, lp.imagen, lp.descripcion, SUM(lm.bloqueado) FROM logisticapacks lp JOIN logisticapackslineas lpl ON lpl.idPack=lp.idPack JOIN logisticamateriales lm ON lpl.identificadorBulto=lm.identificadorBulto WHERE lp.idPack='$id' GROUP by lp.idPack";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	
	$bloqueado = $pos[5];
	
	?>
    <div style="float:left; width:100%"><div class="ventana_titulo"><?php echo $pos[2];?></div><div class="ventana_close" onclick="$('#ventana_detalle_pack').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    
	<div style="float:left; width:390px"><?php echo $pos[1];?></div>
    
    
    
    <div style="float:left; width:390px; height:240px; margin-bottom:10px; margin-top:15px;">
    	<div style="float:left; width:390px; font-family:'negrita', 'negritaIE'; margin-bottom:10px;">Descripción</div>
        
		<div style="float:left; width:100%; height:120px; overflow:auto; margin-bottom:20px;"><?php echo $pos[4];?></div>
        
        <div style="float:left; width: 390px; height:60px; overflow:auto;">
    
			<?php
            $consulta2="SELECT ce.nombre, ce.color FROM logisticapacksetiquetas lpe JOIN clientesetiquetas ce ON ce.idEtiqueta=lpe.idEtiqueta WHERE lpe.idPack='$id'";
            $result2 = mysqli_query($link,$consulta2);
            while ($pos2 = mysqli_fetch_array($result2))
            {
                ?><div class="etiqueta" style="background:#<?php echo $pos2[1];?>; cursor:default"><div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos2[0];?></div></div><?php
            }		
            ?>
        
        </div>
    </div>
        	        	   
    <div style="float:left; width:240px; height:240px; margin-left:20px; margin-bottom:10px; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-color:#FFF; <?php if(!empty($pos[3])){?> background-image:url(https://www.impackta.com/myImpackta/img/packs/<?php echo $pos[3];?>); <?php }else{ ?> background-image:url(img/sin_imagen.png) <?php }?>"></div>
    
    
    

	<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:20px;">Contiene</div>
	
	<div style="float:left; width:100%; height:120px; overflow:auto;">
        <?php
		$consulta2="SELECT lm.nombre, lm.imagen, lpl.cantidad,  
		
		(SELECT (SELECT COUNT(*) FROM logisticaentradaslineas lel WHERE lel.identificadorBulto=lm.identificadorBulto AND lel.fechaEntrada is NOT NULL AND lel.idLogisticaSalida IS NULL) - (SELECT IFNULL((SELECT SUM(lsl.cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON ls.idLogisticaSalida=lsl.idLogisticaSalida WHERE ls.estado<>'Denegado' AND lsl.identificadorBulto=lm.identificadorBulto),0))) as stock 
		
		FROM logisticamateriales lm 
		JOIN logisticapackslineas lpl ON lpl.identificadorBulto=lm.identificadorBulto 
		WHERE lpl.idPack='$id'";
				
		$result2 = mysqli_query($link,$consulta2);
		while ($pos2 = mysqli_fetch_array($result2))
		{
			?>
            <div style="float:left; width:137px; margin-right:20px; margin-top:20px;">
                <div style="float:left; width:137px; height:80px; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-color:#FFF; <?php if(!empty($pos2[1])){?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos2[1];?>);  <?php }else{?> background-image:url(img/sin_imagen.png) <?php }?>"></div>
                
                <div style="float:left; width:137px; font-size:12px; margin-top:5px;">
                	<div style="float:left; width:25px; font-family:'negrita', 'negritaIE'; height:15px;"><?php echo $pos2[2];?></div>
                    <div style="float:left; width:110px; overflow:hidden; height:15px;"><?php echo $pos2[0];?></div>
                </div>  
                
                <div style="float:left; width:137px; font-size:12px; margin-top:5px;">Stock: <?php echo $pos2[3];?></div>             
            </div>
            <?php
		}		
		?>    
    </div>
    
    
    <div style="float:left; width:100%; margin-top:30px;">
    	<?php
		if($_SESSION["tipoUsuario"]=="Administrador")
		{
			?>
			<div style="float:left; cursor:pointer; margin-top: 10px;" onclick="abrir_editar_pack(<?php echo $id;?>);">
				<div style="float:left;"><img src="img/editar2.png" width="19" height="19" /></div>
				<div style="float:left; margin-left:10px; text-decoration:underline; color:#1ac1f0; margin-top:2px;">Editar pack</div>
			</div>
            <?php
		}
		?>
        
        
        <button class="boton" style="float:right; margin-left:20px; margin-bottom:10px;" onclick="$('#ventana_detalle_pack').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);">Cancelar</button>
        
        <?php
        if($bloqueado==0)
		{
			?>
            <button class="boton" style="float:right; margin-left:20px; margin-bottom:10px;" onclick="anadir_material(document.getElementById('nuevo_pedido_detalle_pack_unidades_<?php echo $id;?>').value, '<?php echo $id;?>', 'pack'); $('#ventana_detalle_pack').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);">Añadir</button>
        	<input class="input solo_numeros" type="number" name="nuevo_pedido_detalle_pack_unidades_<?php echo $id;?>" id="nuevo_pedido_detalle_pack_unidades_<?php echo $id;?>" min="1" style="width:60px; float:right; margin-top: 5px;" value="1"/>
            <?php
		}
		else
		{
			?>
			<div style="width:380px; height:50px; float:left;">
				El pack está compuesto por algún articulo bloqueado
			 </div>
             <?php
		}
    	?>
    
	    
        
    </div>
    
    
    <div style="background:#ffc900; float:left; width:680px; color:#FFF; margin-left:-15px; margin-top: 6px; padding-bottom:15px;">
    	<div style="float:left; margin-left:15px; margin-top:10px;"><img src="img/alerta.png" width="20" height="20" /></div>
    	<div style="float:left; margin-left:15px; margin-top:12px;">El stock de este pack está condicionado por el stock y el límite de salida de los productos que<br />contiene</div>
    </div>
    
    <?php
}
?>
