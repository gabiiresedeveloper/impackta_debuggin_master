<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

?>
<style>
.div_material_1{
	margin-right:20px;
}

.div_material_2{
	margin-right:20px;
}

.div_material_3{
	margin-right:0px;
}

.div_material_4{
	margin-right:20px;
}

.div_material_5{
	margin-right:20px;
}

.div_material_6{
	margin-right:0px;
}


.contenido_nombre_producto{
	width:calc(100% - 460px);
}


@media screen and (max-width: 1615px){			
	.div_material_2{
		margin-right:0px;
	}
	
	.div_material_3{
		margin-right:20px;
	}
	
	.div_material_4{
		margin-right:0px;
	}
		
	.div_material_6{
		margin-right:0px;
	}
}


@media screen and (max-width: 1210px){		
	.div_material_1{
		margin-right:0px;
	}
			
	.div_material_5{
		margin-right:0px;
	}
	
	.contenido_nombre_producto{
		width:calc(100% - 110px);
	}
}
</style>
<?php
$idCliente = $_SESSION["idCliente"];

$num = 1;

$consulta="SELECT m.idMaterial, m.descripcion, m.imagen, cm.cobrar, cm.importe, m.unidades, cm.alquiler, cm.por_dto
FROM material m 
JOIN clientesmaterial cm ON m.idMaterial=cm.idMaterial 
WHERE cm.idCliente='$idCliente' AND m.estado='A' ";


if(($_SESSION["codigo"] != '17170' && $_SESSION["codigo"] !='almacenimpackta@widex.com') && $_SESSION["idCliente"] == '17170')
{
	$consulta.=" AND m.idMaterial IN ('24', '38', '40', '45') ";
}


$consulta.=" ORDER BY m.descripcion DESC ";

$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{			
	?>
	<div class="div_material_<?php echo $num;?>" style="float:left; width:367px; margin-bottom:40px; position:relative;">
    	<div style="float:left; width:100%; height:245px;"><img width="367" src="https://www.impackta.com/myImpackta/img/material/<?php echo $pos[2]. "?ver=" . rand();?>"/></div>
    	
        <div style="float:left; width:237px; font-family:'negrita','negritaIE'; margin-top:27px; margin-left:10px;"><?php echo $pos[1];?></div>
		<?php 
			if ($pos[7] == 0 && $pos[0] != 29 && $pos[6] != 0){
				?>
				<div style="float:left; width:110px; font-size:22px; margin-top:21px; text-align:right; margin-right: 10px; "><?php if($pos[3]=="S") { echo $pos[4]."€"; } else{ echo "Gratuito"; } ?></div>
				<?php
			}
			else if ($pos[0] == 29 && $pos[6] == 0){
				?>
				<div style="float:left; width:110px; font-size:22px; margin-top:21px; text-align:right; margin-right: 10px; ">A consultar</div>
				<?php
			}else{
				$precioSinDescuento = $pos[4];
				$descuento = $pos[7];
				$precioDescuento = ($descuento/100)*$precioSinDescuento;
				$precioDescuento = $precioSinDescuento - $precioDescuento;
				?>
				<div style="position: absolute; right: 0; bottom: 60px;">
				<div style="width:90px; font-size:22px; margin-top:21px; text-align:right; margin-right: 10px;"><?php if($pos[3]=="S") { echo $precioDescuento."€"; } else{ echo "Gratuito"; } ?></div>
				<div style="width:90px; font-size:17px; text-align:right; margin-right: 10px; text-decoration: line-through;color:red;"><?php if($pos[3]=="S") { echo $pos[4]."€"; } else{ echo "Gratuito"; } ?></div>
				</div>
				<?php
			}
			?>
        <div style="float:left; width:340px; margin-left:10px; font-size:12px; height:15px;"><?php if($pos[5]>1) { ?>Pack <?php echo $pos[5];?> unidades <?php } if($pos[6]==1){ ?><strong>ALQUILER mensual</strong><?php }?></div>
         
        
		<?php
		if ($pos[0] == 29 && $pos[6] == 0){
		}
		else
		{
			?><button class="boton" style="float:right; margin-top: 27px; margin-left:20px; margin-right:10px;" onclick="anadir_material('<?php echo $pos[0];?>', '<?php echo $pos[1];?>', '<?php echo $pos[2];?>', '<?php echo $pos[3];?>', '<?php echo $pos[4];?>', document.getElementById('nuevo_pedido_unidades_<?php echo $pos[0].$pos[6];?>').value, '<?php echo $pos[6];?>', '<?php echo $pos[7];?>');">Añadir</button>
			<input class="input solo_numeros" type="number" name="nuevo_pedido_unidades_<?php echo $pos[0].$pos[6];?>" id="nuevo_pedido_unidades_<?php echo $pos[0].$pos[6];?>" min="1" style="width:60px; float:right; margin-top: 32px;" value="1"/><?php
		}       
	/*	 
		 if($pos[0]=="23")
		 {
			 ?>
             <div style="float:right; width:100px; height:20px; background:#d41c28; color:#FFF; font-family:'negrita','negritaIE'; font-size:16px; padding-left:25px; padding-top:10px; padding-bottom:10px; margin-top:25px;">Sin Stock</div>
             <?php
		 }
		 else
		 {
			 ?>
			<button class="boton" style="float:right; margin-top: 27px; margin-left:20px; margin-right:10px;" onclick="anadir_material('<?php echo $pos[0];?>', '<?php echo $pos[1];?>', '<?php echo $pos[2];?>', '<?php echo $pos[3];?>', '<?php echo $pos[4];?>', document.getElementById('nuevo_pedido_unidades_<?php echo $pos[0].$pos[6];?>').value, '<?php echo $pos[6];?>');">Añadir</button>
			<input class="input solo_numeros" type="number" name="nuevo_pedido_unidades_<?php echo $pos[0].$pos[6];?>" id="nuevo_pedido_unidades_<?php echo $pos[0].$pos[6];?>" min="1" style="width:60px; float:right; margin-top: 32px;" value="1"/>
			<?php
		 }
		 */
		 ?>
    </div>
    <?php
	
	$num = $num + 1;
	
	if($num == 7)
		$num = 1;
}
?>
