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
            <th id="tabla_historial_articulos_entrada">Salida</th>   
            <th id="tabla_historial_articulos_fecha">Fecha de salida</th>             
            <th id="tabla_historial_articulos_entrada">Albarán</th>       
            <th id="tabla_historial_articulos_producto">Código</th>
            <th id="tabla_historial_articulos_categorias">Nombre</th>
            <th id="tabla_historial_articulos_unidades">Unidades salidas</th>     
        </tr>
    </thead>
  	<tbody>
  
<?php



$consulta="SELECT ls.estado, ls.idLogisticaSalida, ls.fecha, CONCAT(ls.albaran, ls.subAlbaran), lm.codigo, lm.nombre, COUNT(*), a.ultimoEstado, e.nombreParaCliente, e.color  
FROM logisticasalidas ls 
JOIN logisticaentradaslineas lel ON lel.idLogisticaSalida=ls.idLogisticaSalida 
JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
WHERE ls.idCliente='$idCliente' AND ls.fecha between '$desde 00:00:00' AND '$hasta 23:59:59' AND ls.interna='0' 
GROUP BY ls.idLogisticaSalida, lel.identificadorBulto";


$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$dia = substr($pos[2],8,2);
	$mes = substr($pos[2],5,2);
	$ano = substr($pos[2],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;
	
        $estado = $pos[0];
	
	$color = "#ffc900";
	
	if($estado=="PREPARADA")
		$color = "#9EDEF7";
	elseif($estado=="REALIZADA")
		$color = "#b4d143";
        
        
        if($pos[7]!='100' && !empty($pos[8]))
	{
		$estado = $pos[8];
		$color = $pos[9];
	}
	
	
	$estado = ucwords(strtolower($estado));
	
	?>
	<tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;">
        <td style="white-space:nowrap;"><div style="border: 1px solid <?php echo $color;?>; padding:7px; float:left; margin-right:38px; margin-top: 4px; color:<?php echo $color;?>"><div style="float:left; display:inline;"><?php echo $estado;?></div></div></td> 		
        <td style="white-space:nowrap;"><div style="float:left; text-decoration:underline; color:#1ac1f0; cursor:pointer;" onclick="abrir_detalle_pedido('<?php echo $pos[1];?>')"><?php echo $pos[1];?></div></td>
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