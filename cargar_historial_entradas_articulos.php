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
	$('#tabla_historial_articulos').DataTable({
		paging: false,
		scrollX: true,
		"order": [[ 2, "desc" ]], //ordena la busqueda por la fecha
		 columnDefs: [
			{ type: 'dd-mm-yyyy', targets: 2 }
		 ] 
	});
});




</script>


<?php
$idCliente = $_SESSION["idCliente"];

$desde = $_POST["desde"];
$hasta = $_POST["hasta"];

//IACI-16 limite fecha consultas.
if(!testDate($desde, $hasta, false, "/")){
	$desde = date("d/m/Y");
	$hasta = date("d/m/Y");
}

$dia = substr($desde,0,2);
$mes = substr($desde,3,2);
$ano = substr($desde,6,4);

$desde=$ano."/".$mes."/".$dia;

$dia = substr($hasta,0,2);
$mes = substr($hasta,3,2);
$ano = substr($hasta,6,4);

$hasta=$ano."/".$mes."/".$dia;
?>

<table id="tabla_historial_articulos" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
            <th id="tabla_historial_articulos_estado">Estado</th>
            <th id="tabla_historial_articulos_entrada">Entrada</th>   
            <th id="tabla_historial_articulos_fecha">Fecha de entrada</th>             
            <th id="tabla_historial_articulos_entrada">Albarán</th>       
            <th id="tabla_historial_articulos_producto">Código</th>
            <th id="tabla_historial_articulos_categorias">Nombre</th>
            <th id="tabla_historial_articulos_unidades">Unidades entradas</th>                              
        </tr>
    </thead>
  	<tbody>
  
<?php



$consulta="SELECT le.estado, le.fecha, le.idLogisticaEntrada, le.albaranCliente, lm.codigo, lm.nombre, COUNT(*) FROM logisticaentradas le JOIN logisticaentradaslineas lel ON le.idLogisticaEntrada=lel.idLogisticaEntrada JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto WHERE le.fecha between '$desde' AND '$hasta' AND le.idCliente='$idCliente' GROUP BY lel.idLogisticaEntrada, lel.identificadorBulto";

$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$dia = substr($pos[1],8,2);
	$mes = substr($pos[1],5,2);
	$ano = substr($pos[1],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;
	
	
	$color = "#ffc900";
	
	if($pos[0]=="PROCESANDO")
		$color = "#9EDEF7";
	elseif($pos[0]=="FINALIZADA")
		$color = "#b4d143";
	
	?>
	<tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;">
        <td style="white-space:nowrap;"><div style="border: 1px solid <?php echo $color;?>; padding:7px; float:left; margin-right:38px; margin-top: 4px; color:<?php echo $color;?>"><div style="float:left; display:inline;"><?php echo $pos[0];?></div></div></td> 		
        <td style="white-space:nowrap;"><div style="float:left; text-decoration:underline; color:#1ac1f0; cursor:pointer;" onclick="abrir_detalle_entrada('<?php echo $pos[2];?>')"><?php echo $pos[2];?></div></td>
        <td style="white-space:nowrap;"><?php echo $fecha;?></td>
        <td style="white-space:nowrap;"><?php echo $pos[3];?></td>
        <td style="white-space:nowrap;"><?php echo $pos[4];?></td>  
        <td style="white-space:nowrap;"><?php echo $pos[5];?></td>  
        <td style="white-space:nowrap;"><?php echo $pos[6];?></td>              
	</tr>
	<?php
}
?>
</tbody>
</table>