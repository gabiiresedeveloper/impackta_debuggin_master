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
	$('#tabla_usuarios_ver_permiso').DataTable({
		paging: false,
		scrollX: false,
		scrollY: "230px",
		"order": [[ 0, "desc" ]]
	});
});
</script>
<style>
#tabla_usuarios_ver_permiso_filter{
	display:none;
}
</style>
<?php

$limite = $_POST["limite"];
$tipo = $_POST["tipo"];
$id = $_POST["id"];

?>
<table id="tabla_usuarios_ver_permiso" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
            <th style="min-width:258px;" id="tabla_usuarios_ver_permiso_codigo">Código</th>
            <th style="min-width:170px;" id="tabla_usuarios_ver_permiso_nombre">Nombre</th>
        </tr>
    </thead>
  	<tbody>
  
<?php

$consulta="SELECT cu.idUsuario, cu.codigo, cu.nombre, cu.apellidos FROM clientesusuarios cu JOIN logisticamaterialespermisos lmp ON lmp.idUsuario=cu.idUsuario WHERE lmp.limite='$limite' AND lmp.tipo='$tipo' AND lmp.identificadorBulto='$id'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{			
	
	?>
	<tr style="border-bottom: 1px solid #949599;">
        <td><?php echo $pos[1];?></td>
        <td><?php echo $pos[2]." ".$pos[3];?></td>          
	</tr>
	<?php
}
?>
</tbody>
</table>
