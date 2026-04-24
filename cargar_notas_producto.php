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
		scrollY: "400px",
		"order": [[ 0, "desc" ]],
		columnDefs: [
			{ targets: 3, "orderable": false } 
		 ] 
	});
});



/**************************************************************

*						BORRAR NOTA

***************************************************************/



function borrar_nota(nota){

	if (confirm("¿Seguro que desea eliminar la nota?"))
    {
		var parametros = {"idNota": nota};

		$.ajax({
			data:  parametros,
			url:   'borrar_nota.php',
			type:  'post',
			success:  function (response) {		
				cargar_notas();
			}
		});
	}
}



</script>

<style>

#tabla_notas_filter{
	width: 300px;
	margin-bottom:10px;
}

</style>



<?php

$idCliente = $_SESSION["idCliente"];
$id = $_POST["id"];

?>




<table id="tabla_notas" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
        	<th style="min-width:200px;" id="tabla_notas_fecha">Fecha</th>
        	<th style="min-width:80px;" id="tabla_notas_nota">Nota</th>
            <th style="min-width:80px;" id="tabla_notas_usuario">Usuario</th>            
            <th style="min-width:50px;" id="tabla_notas_borrar"></th>
        </tr>
    </thead>
  	<tbody>
  
<?php



$consulta="SELECT lmn.idNota, lmn.fechaRegistro, lmn.nota, cu.nombre FROM logisticamaterialesnotas lmn LEFT JOIN clientesusuarios cu ON cu.idUsuario=lmn.idUsuario WHERE lmn.identificadorBulto='$id'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$dia = substr($pos[1],8,2);
	$mes = substr($pos[1],5,2);
	$ano = substr($pos[1],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;
	
	
	?>
	<tr style="border-bottom: 1px solid #949599;">
        <td><?php echo $fecha;?></td>
        <td><?php echo $pos[2];?></td>  
        <td><?php echo $pos[3];?></td>        
        <td>
        	<div style="cursor: pointer; float:right;" onclick="borrar_nota('<?php echo $pos[0];?>');" onmousemove="mostrar_title('Eliminar nota', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/eliminar2.png" width="20" height="20"></div>
        </td>        
	</tr>
	<?php
}
?>
</tbody>
</table>