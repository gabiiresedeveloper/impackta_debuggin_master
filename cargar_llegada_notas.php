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

$(document).ready(function() {
	$('#tabla_notas').DataTable({
		paging: false,
		scrollX: false,
		scrollY: "315px",
		"order": [[ 0, "desc" ]],
		columnDefs: [
			{type: 'dd-mm-yyyy', targets: 1}
		 ] 
	});
});



</script>

<style>

#tabla_notas_filter{
	width: 300px;
	margin-bottom:10px;
}

</style>



<?php
$albaran = $_POST["albaran"];
$tipo = $_POST["tipo"];
?>




<table id="tabla_notas" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
        	<th style="min-width:80px;" id="tabla_notas_fecha">Fecha</th>
        	<th style="min-width:310px;" id="tabla_notas_nota">Nota</th>
            <th style="min-width:100px;" id="tabla_notas_usuario">Usuario</th>
        </tr>
    </thead>
  	<tbody>
  
<?php



$consulta="SELECT ln.fechaRegistro, ln.descripcion, cu.nombre FROM llegadasnotas ln LEFT JOIN clientesusuarios cu ON cu.idUsuario=ln.idUsuario WHERE ";

if($tipo=='envio')
	$consulta = $consulta."ln.serviciocompleto='$albaran'";
else
	$consulta = $consulta."ln.idRecogida='$albaran'";
	
	
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$dia = substr($pos[0],8,2);
	$mes = substr($pos[0],5,2);
	$ano = substr($pos[0],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;
	
	
	?>
	<tr style="border-bottom: 1px solid #949599;">
        <td><?php echo $fecha;?></td>
        <td><?php echo $pos[1];?></td>  
        <td><?php echo $pos[2];?></td>              
	</tr>
	<?php
}
?>
</tbody>
</table>