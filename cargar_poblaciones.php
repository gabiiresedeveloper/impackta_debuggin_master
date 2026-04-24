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
	$('#tabla_poblaciones').DataTable({
		paging: false,
		scrollX: true,
		scrollY: "290px",
	});
});



function seleccionar_poblacion_listado(origen, num){
	var encontrado = false;
	var i = 0;
	
	while(encontrado == false && i<poblaciones.length)
	{
		if(poblaciones[i][0]==num)
		{
			encontrado = true
			num = i;
		}
		
		i = i + 1;
	}
	

	seleccionar_poblacion(num, origen);	
	
	$('#ventana_poblaciones').fadeOut(300);
	$('#sombra2').delay(300);
	$('#sombra2').fadeOut(100);
}
</script>

<style>
#tabla_poblaciones_filter{
	display:none;
}
</style>	

<?php
$idCliente = $_SESSION["idCliente"];

$origen = $_POST["origen"];
$buscar = $_POST["buscar"];
$pais = $_POST["pais"];
$largo = 0;

if(strtoupper($pais) == "ESPAÑA"){
	$largo = 5;
}else if(strtoupper($pais) == "PORTUGAL"){
	$largo = 4;
}

?>


<table id="tabla_poblaciones" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
            <th style="min-width:390px;" id="tabla_poblaciones_poblacion">Población</th>
            <th style="min-width:40px;" id="tabla_poblaciones_cp">C.P.</th>
        </tr>
    </thead>
  	<tbody>
  
<?php

$consulta="SELECT p.idPoblacion, p.nombre, p.codigoPostal, c.kms FROM poblaciones p JOIN canalizaciones c ON p.idPoblacion=c.idPoblacion WHERE (p.nombre LIKE '%$buscar%' OR p.codigoPostal like '$buscar%') AND p.codigoPostal<>'00000' AND c.idRuta='6' and length(p.codigoPostal) = $largo";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{			
	
	?>
	<tr bgcolor="#f0f0f1" style="border-bottom: 1px solid #949599; cursor:pointer" onclick="seleccionar_poblacion_listado('<?php echo $origen;?>', <?php echo $pos[0];?>)">
		<td><?php echo $pos[1];?></td>
		<td><?php echo $pos[2];?></td>  
	</tr>
	<?php
}
?>
</tbody>
</table>
