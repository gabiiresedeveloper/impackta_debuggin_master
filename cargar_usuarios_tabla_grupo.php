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
	$('#tabla_usuarios').DataTable({
		paging: false,
		scrollX: false,
		scrollY: "305px",
		"order": [[ 0, "desc" ]]
	});
});
</script>
<style>
#tabla_usuarios_filter{
	display:none;
}
</style>

<?php
$idCliente = $_SESSION["idCliente"];
$idGrupo = $_POST["idGrupo"];
?>





<table id="tabla_usuarios" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
            <th style="min-width:300px;" id="tabla_usuarios_codigo">Código</th>
            <th style="min-width:282px;" id="tabla_usuarios_nombre">Nombre</th>
        </tr>
    </thead>
  	<tbody>
  
<?php



$consulta="SELECT cu.idUsuario, cu.codigo, cu.nombre, cu.apellidos FROM clientesusuarios cu WHERE cu.idCliente='$idCliente' AND cu.tipo='Usuario' AND cu.idUsuario NOT IN (SELECT cug.idUsuario FROM clientesusuariosgrupos cug)";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	?>
	<tr style="border-bottom: 1px solid #949599; cursor:pointer;" id="<?php echo 'tabla_usuarios_fila_'.$pos[0];?>" onclick="seleccionar_usuario('<?php echo $pos[0];?>');">
        <td><?php echo $pos[1];?></td>
        <td><?php echo $pos[2]." ".$pos[3];?></td>          
	</tr>
	<?php
}
?>
</tbody>
</table>