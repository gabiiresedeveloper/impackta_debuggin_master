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
<style>
#tabla_actividad_reciente_filter{
	display:none;
}

#tabla_actividad_reciente_length{
	display:none;
}

#tabla_actividad_reciente_info{
	display:none;
}

#tabla_actividad_reciente_paginate{
	display:none;
}
</style>

<script type="text/javascript" charset="utf-8">
$(document).ready(function() {
	$('#tabla_actividad_reciente').DataTable({
		paging: true,
		scrollX: true,
		scrollY: "380px",
        "pageLength": 10,
		"order": [[ 1, "desc" ]], //ordena la busqueda por la fecha
		 columnDefs: [
			{ type: 'dd-mm-yyyy', targets: 1 },
			{ targets: 0, "orderable": false },
			{ targets: 1, "orderable": false },
			{ targets: 2, "orderable": false },
			{ targets: 3, "orderable": false } 
		 ] 
	});
});
</script>


<?php

$idCliente = $_SESSION["idCliente"];
$idUsuario = $_POST["idUsuario"];


$consulta="SELECT *
FROM (
       SELECT 'Envío',
              fecha,
              CONCAT(albaran, subAlbaran),
              referencia
       FROM albaranes
       WHERE idUsuario = '$idUsuario'
       UNION
       SELECT 'Recogida',
              fecha,
              idRecogida,
              referencia
       FROM recogidas
       WHERE idUsuario = '$idUsuario'
       
     ) as tot
     ORDER BY fecha DESC
LIMIT 10";



$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	?>
	<table id="tabla_actividad_reciente" cellspacing="0" cellpadding="0" width="100%">
	<thead>
		<tr class="header" style="text-align:left">
			<th id="tabla_actividad_reciente_servicio">Servicio</th>
			<th id="tabla_actividad_reciente_fecha">Fecha</th>
			<th id="tabla_actividad_reciente_albaran">Albarán</th>
		  <th id="tabla_actividad_reciente_referencia">Referencia</th>
		</tr>
	</thead>
	<tbody>
	  
	<?php
	
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{			
		$dia = substr($pos[1],8,2);
		$mes = substr($pos[1],5,2);
		$ano = substr($pos[1],0,4);
		
		$fecha= $dia."-".$mes."-".$ano;
		?>
		<tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599; height: 38px;" id="<?php echo 'tabla_actividad_reciente_fila_'.$pos[0];?>">
			<td><?php echo $pos[0];?></td>
			<td><?php echo $fecha;?></td>
			<td><?php echo $pos[2];?></td>
			<td><?php echo $pos[3];?></td>        
		</tr>
		<?php
	}
	
	?>
	
	</tbody>
	</table>
	
	
	
	<?php
}
if($_SESSION["tipoUsuario"]=="Administrador")
{
    ?>
    <div style="float:right; margin-top:10px; cursor:pointer;" onclick="window.location.href = 'perfil_actividad.php'"><div style="float:right"><img src="img/flecha3.png" width="20" height="16" /></div><div style="float:right; text-decoration:underline; margin-right:10px;">Ver más</div></div>	
<?php
}
else
{
	?>
	<div style='float:left; width:100%; margin-top:100px; text-align:center'><img src='img/alerta3.png' width='79' height='79' /></div>
	<div style='float:left; width:100%; margin-top:25px; margin-bottom:10px; text-align:center; font-family:"negrita", "negritaIE"; font-size: 18px'>Este usuario aún no tiene actividad</div>
	<div style='float:left; width:100%; text-align:center;'>Cuando empiece a trabajar con el area cliente</div>
	<div style='float:left; width:100%; text-align:center; margin-top:5px;'>se mostrará su actividad en esta tabla</div>
	<?php
}
?>
