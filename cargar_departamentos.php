<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

//AC-22/AC-68
$mode = "";
if(isset($_POST["mode"])){
$mode = $_POST["mode"];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script type="text/javascript" charset="utf-8">
$(document).ready(function() {
	$('#tabla_departamentos').DataTable({
		paging: false,
		scrollX: true,
		scrollY: "195px",
	});
});


//AC-22/AC-68
var mode = "<?=$mode?>";
function seleccionar_departamento_listado(origen, num){	
	seleccionar_departamento(num, origen);	
	
	$('#ventana_departamentos').fadeOut(300);
	
	//AC-22/AC-68
	//para evitar quitar la sombra.
	if(mode == ""){
		$('#sombra').delay(300);
		$('#sombra').fadeOut(100);
	}
}
</script>

<style>
#tabla_departamentos_filter{
	width:calc(100% - 20px);
	margin-bottom:20px;
}
</style>	

<?php
$idCliente = $_SESSION["idCliente"];

$origen = $_POST["origen"];
?>


<table id="tabla_departamentos" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
            <th style="min-width:60px;" id="tabla_departamentos_codigo">Código</th>
            <th style="min-width:120px;" id="tabla_departamentos_nombre">Destinatario</th>
            <th style="min-width:120px;" id="tabla_departamentos_direccion">Dirección</th>
            <th style="min-width:80px;" id="tabla_departamentos_poblacion">Población</th>
            <th style="min-width:40px;" id="tabla_departamentos_cp">C.P.</th>
        </tr>
    </thead>
  	<tbody>
  
<?php

$departamentos = $_SESSION["departamentos"];

for($i=0;$i<count($departamentos);$i++)
{			
	?>
	<tr bgcolor="#f0f0f1" style="border-bottom: 1px solid #949599; cursor:pointer" onclick="seleccionar_departamento_listado('<?php echo $origen;?>', <?php echo $i;?>)">
		<td><?php echo $departamentos[$i][1];?></td>
		<td><?php echo $departamentos[$i][2];?></td>  
		<td><?php echo $departamentos[$i][3];?></td>        
		<td><?php echo $departamentos[$i][4];?></td>
		<td><?php echo $departamentos[$i][5];?></td>
	</tr>
	<?php
}
?>
</tbody>
</table>
