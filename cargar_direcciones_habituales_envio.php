<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script type="text/javascript" charset="utf-8">
$(document).ready(function() {
	$('#tabla_direcciones').DataTable({
		paging: true,
		scrollX: true,
		scrollY: "430px",
		"order": [[ 0, "desc" ]]
	});
});
</script>
<style>
#tabla_direcciones_length{
    display:none;
}

#tabla_direcciones_filter{
    width:474px;
}
</style>
<?php
$idCliente = $_SESSION["idCliente"];

$origen = $_POST["origen"];
?>



<table id="tabla_direcciones" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
            <th id="tabla_direcciones_codigo">Código</th>
            <th id="tabla_direcciones_destinatario">Destinatario</th>
            <th id="tabla_direcciones_direccion">Dirección</th>
            <th id="tabla_direcciones_poblacion">Población</th>
            <th id="tabla_direcciones_cp">Código postal</th>
            <th id="tabla_direcciones_telefono">Teléfono</th>
            <th id="tabla_direcciones_etiquetas">Tags</th>
        </tr>
    </thead>
  	<tbody>
  
<?php


$consulta="SELECT dh.idDireccionHabitual, dh.codigo, dh.destinatario, dh.direccion, dh.poblacion, dh.codigoPostal, dh.telefono, dhe.idEtiqueta FROM direccioneshabituales dh ";


if($_SESSION["contactosUsuarios"]=="1")
	$consulta = $consulta." JOIN direccioneshabitualesusuarios dhu ON dhu.idDireccionHabitual=dh.idDireccionHabitual ";
	
	
$consulta = $consulta." LEFT JOIN direccioneshabitualesetiquetas dhe ON dh.idDireccionHabitual=dhe.idDireccionHabitual ";

$consulta = $consulta." WHERE dh.idCliente = '$idCliente' AND dh.anulado = '0' ";


if($_SESSION["contactosUsuarios"]=="1")
    $consulta = $consulta." AND dhu.idUsuario='".$_SESSION["idUsuario"]."' ";   


$consulta = $consulta." GROUP BY dh.idDireccionHabitual ORDER BY dh.idDireccionHabitual";

$num = 0;

$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		

	?>
	<tr style="border-bottom: 1px solid #949599; cursor:pointer;" onclick="seleccionar_remitente('<?php echo $num;?>', '<?php echo $origen;?>'); $('#ventana_direcciones_habituales').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);">
		<td><?php echo $pos[1];?></td>
		<td><?php echo $pos[2];?></td>  
		<td><?php echo $pos[3];?></td>        
		<td><?php echo $pos[4];?></td>
		<td><?php echo $pos[5];?></td>
		<td><?php echo $pos[6];?></td>
		<td>
		
		<?php
		if($pos[7]!="")
		{
			$idDireccionHabitual=$pos[0];
			
			$consulta2="SELECT ce.nombre, ce.color FROM clientesetiquetas ce JOIN direccioneshabitualesetiquetas dhe ON ce.idEtiqueta=dhe.idEtiqueta WHERE dhe.idDireccionHabitual='$idDireccionHabitual' ORDER BY ce.idEtiqueta";
			$result2 = mysqli_query($link,$consulta2);
			while ($eti = mysqli_fetch_array($result2))
			{
				?>
				<div class="etiqueta" style="cursor:default; background:#<?php echo $eti[1];?>">
				<div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $eti[0];?></div>
				</div>
				<?php
			}
		}
		else
		{
			?>&nbsp;<?php
		}
		?>
		
		</td>
	</tr>
	<?php
	
	$num = $num + 1;
}
?>
</tbody>
</table>
