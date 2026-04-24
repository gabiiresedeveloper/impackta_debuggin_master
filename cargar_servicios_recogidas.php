<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


?>
<script>
function editar_servicio_recogida_predeterminado(idServicio, id, predeterminado){
	document.getElementById(id).classList.remove('boton_redondeado2');
	document.getElementById(id).classList.add('boton_redondeado2_activado');
		
	if (document.getElementById(predeterminado))
	{
		document.getElementById(predeterminado).classList.remove('boton_redondeado2_activado');
		document.getElementById(predeterminado).classList.add('boton_redondeado2');
	}

	var parametros = {"idServicio": idServicio}
		
	$.ajax({
		data:  parametros,
		url:   'editar_servicio_recogida_predeterminado.php',
		type:  'post',
		success:  function (response) {			
			cargar_servicios_recogidas();			
		}
	});
}
</script>
<?php


if($_SESSION["permisoRecogidas"]=="N")
{
	?>
                    
        <div style="width:100%; float:left; text-align:center; margin-top:30px;"><img src="img/alerta3.png" width="79" height="79" /></div>
        <div style="width:100%; float:left; text-align:center; margin-top:25px; font-family:'negrita', 'negritaIE'; font-size: 18px">No tiene permisos para acceder a esta sección</div>
    
    <?php
}
else
{

	$idCliente = $_SESSION["idCliente"];
	$servicioPredeterminado = $_SESSION["servicioRecogidaPredeterminado"];
	
	$consulta="SELECT s.idServicio, s.nombre, s.descripcionweb FROM servicios s JOIN clientesserviciosrecogidas cs ON s.idServicio=cs.idServicio WHERE cs.idCliente = '$idCliente'";
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{			
		if($pos[0]==$servicioPredeterminado)
		{
			?>
			<div id="<?php echo 'servicio_recogida_predeterminado_'.$pos[0];?>" class="boton_redondeado2_activado">
				<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;"><?php echo $pos[1];?></div>
				<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0];?>').style.display = 'none'; document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0].'_descripcion';?>').style.display = 'block';">&nbsp;</div>
			</div>
			
			
			<div id="<?php echo 'servicio_recogida_predeterminado_'.$pos[0].'_descripcion';?>" class="boton_redondeado2_activado_descripcion" style="cursor:pointer">
				<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;"><?php echo $pos[1];?></div>
				<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0].'_descripcion';?>').style.display = 'none'; document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0];?>').style.display = 'block';"><img src="img/eliminar.png" width="20" height="20" /></div>
				<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;"><?php echo $pos[2];?></div>
			</div>
			<?php
		}
		else
		{
			?>
			<div id="<?php echo 'servicio_recogida_predeterminado_'.$pos[0];?>" class="boton_redondeado2">
				<div onclick="editar_servicio_recogida_predeterminado('<?php echo $pos[0];?>', '<?php echo 'servicio_recogida_predeterminado_'.$pos[0];?>', '<?php echo 'servicio_recogida_predeterminado_'.$servicioPredeterminado;?>')" style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left; text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;"><?php echo $pos[1];?></div>
				<div style="float:right; width: 20px; padding-top:9px;padding-bottom: 9px; margin-right: 5px;" onclick="document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0];?>').style.display = 'none'; document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0].'_descripcion';?>').style.display = 'block';">&nbsp;</div>
			</div>
			
			
			<div id="<?php echo 'servicio_recogida_predeterminado_'.$pos[0].'_descripcion';?>" class="boton_redondeado2_descripcion">
				<div style="width:159px; padding-top:9px;padding-bottom: 9px; padding-left:20px; float:left;  text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;"><?php echo $pos[1];?></div>
				<div style="float:right; width: 20px; padding-top:7px; padding-bottom: 9px; margin-right: 5px; cursor:pointer" onclick="document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0].'_descripcion';?>').style.display = 'none'; document.getElementById('<?php echo 'servicio_recogida_predeterminado_'.$pos[0];?>').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>
				<div style="float: left; width: 185px; margin-left: 20px; font-size: 11px; margin-bottom:10px;"><?php echo $pos[2];?></div>
			</div>
			<?php
		}
		
	}
}
?>
