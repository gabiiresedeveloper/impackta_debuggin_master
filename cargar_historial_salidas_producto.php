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

	$('#tabla_historial_salidas').DataTable({

		paging: true,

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
$identificadorBulto = $_POST["id"];


$dia = substr($desde,0,2);

$mes = substr($desde,3,2);

$ano = substr($desde,6,4);



$desde=$ano."/".$mes."/".$dia;



$dia = substr($hasta,0,2);

$mes = substr($hasta,3,2);

$ano = substr($hasta,6,4);



$hasta=$ano."/".$mes."/".$dia;


?>



<table id="tabla_historial_salidas" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
            <th id="tabla_historial_salidas_estado">Estado</th>
            <th id="tabla_historial_salidas_entrada">Salida</th>   
            <th id="tabla_historial_salidas_fecha">Fecha</th>             
            <th id="tabla_historial_salidas_albaran_cliente">Albarán Cliente</th>          
            <th id="tabla_historial_salidas_referencia">Referencia</th>           
            <th id="tabla_historial_salidas_usuario">Usuario</th>           
            <th id="tabla_historial_salidas_albaran">Albarán</th>            
            <th id="tabla_historial_salidas_servicio">Servicio</th>            
            <th id="tabla_historial_salidas_destinatario">Destinatario</th>            
            <th id="tabla_historial_salidas_poblacion">Poblaciones</th>
            <th id="tabla_historial_salidas_unidades">Unidades</th>

<?php



$num = 0;



$consulta="SELECT ls.estado, ls.referencia, ls.idLogisticaSalida, ls.fecha, (SELECT nombre FROM servicios WHERE idServicio=ls.servicio) as servi, ls.destinatario, ls.poblacion, cu.nombre, ls.albaranCliente, ls.albaran, ls.subAlbaran, a.ultimoEstado, e.nombreParaCliente, e.color, s.nombre, a.destinatario, a.poblacionDestino, COUNT(*), lel.codigoUnico, lel.lote, lel.fechaCaducidad, lm.unico, lm.fifo 
FROM logisticasalidas ls 
JOIN logisticaentradaslineas lel ON lel.idLogisticaSalida=ls.idLogisticaSalida 
JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
LEFT JOIN clientesusuarios cu ON cu.idUsuario=ls.idUsuario 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
LEFT JOIN servicios s ON s.idServicio=a.servicio 
WHERE ls.idCliente='$idCliente' AND ls.fecha between '$desde 00:00:00' AND '$hasta 23:59:59' AND ls.interna='0' AND lel.identificadorBulto='$identificadorBulto'
GROUP BY lel.idLogisticaSalida, lel.identificadorBulto, lel.codigoUnico, lel.lote, lel.fechaCaducidad";



$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		

	$destinatario = $pos[5];
	$poblacion = $pos[6];
	$servicio = $pos[4];
	
	
	$dia = substr($pos[3],8,2);
	$mes = substr($pos[3],5,2);
	$ano = substr($pos[3],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;
	
	$estado = $pos[0];
	$color = "#ffc900";
	
	$albaran = $pos[9].$pos[10];
	
	if($estado=="PREPARADA")
		$color = "#9EDEF7";
	elseif($estado=="REALIZADA")
		$color = "#b4d143";
	elseif($estado=="Denegado")
		$color = "#EA7777";	
		
		
	if($pos[11]!='100' && !empty($pos[12]))
	{
		$estado = $pos[12];
		$color = $pos[13];
		
		$destinatario = $pos[15];
		$poblacion = $pos[16];
		$servicio = $pos[14];
	}
	
	
	$estado = ucwords(strtolower($estado));

	
	
	
	
	if($num==0)
	{
		if($pos[21]=="1")
		{
			?>
            <th id="tabla_historial_salidas_unico">Código Unico</th>
            <?php
		}
		
		if($pos[22]=="1")
		{
			?>
            <th id="tabla_historial_salidas_lote">Lote</th>
            <th id="tabla_historial_salidas_caducidad">Caducidad</th>
            <?php
		}
		
		?>
        </tr>

        </thead>
    
        <tbody>
        <?php
	}



	?>

	<tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;">

        <td style="white-space:nowrap;"><div style="border: 1px solid <?php echo $color;?>; color:<?php echo $color;?>; padding:7px; float:left;"><div style="float:left; white-space:nowrap;"><?php echo $estado;?></div></div></td>    
        <td style="white-space:nowrap;"><?php echo $pos[2];?></td>
        <td style="white-space:nowrap;"><?php echo $fecha;?></td>
        <td style="white-space:nowrap;"><?php echo $pos[8];?></td> 
        <td style="white-space:nowrap;"><?php echo $pos[1];?></td>                       
        <td style="white-space:nowrap;"><?php echo $pos[7];?></td>
        <td style="white-space:nowrap;"><?php echo $albaran;?></td>
        <td style="white-space:nowrap;"><?php echo $servicio;?></td>
        <td style="white-space:nowrap;"><?php echo $destinatario;?></td>
        <td style="white-space:nowrap;"><?php echo $poblacion;?></td>
        <td style="white-space:nowrap;"><?php echo $pos[17];?></td>
        
        
        
        <?php
		if($pos[21]=="1")
		{
			?>
             <td style="white-space:nowrap;"><?php echo $pos[18];?></td>
            <?php
		}
		
		if($pos[22]=="1")
		{
			
			$dia = substr($pos[20],8,2);

			$mes = substr($pos[20],5,2);
		
			$ano = substr($pos[20],0,4);
							
			$fecha= $dia."-".$mes."-".$ano;
			?>
            <td style="white-space:nowrap;"><?php echo $pos[19];?></td>
            <td style="white-space:nowrap;"><?php echo $fecha;?></td>
            <?php
		}
		?>           

	</tr>

	<?php
	
	$num = $num + 1;

}


if($num==0)
{
	?>
    </tr>

    </thead>

    <tbody>
	<?php
}
?>

</tbody>

</table>