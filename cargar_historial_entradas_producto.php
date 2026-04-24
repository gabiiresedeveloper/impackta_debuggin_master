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

	$('#tabla_historial_entradas').DataTable({

		paging: true,

		scrollX: true,

		"order": [[ 2, "desc" ]], //ordena la busqueda por la fecha

		 columnDefs: [

			{ type: 'dd-mm-yyyy', targets: 2 }

		 ] 

	});

});








/**************************************************************
*				DETALLE ENTRADA
***************************************************************/

function abrir_detalle_entrada(entrada){
	$('#sombra').fadeIn(100);
	
	var parametros = {"entrada": entrada};
	
	$.ajax({
		data:  parametros,
		url:   'cargar_detalle_entrada.php',
		type:  'post',
		success:  function (response) {		
			
			$("#mostar_detalle_entrada").html(response);
			
			$('#ventana_detalle_entrada').delay(100);
			$('#ventana_detalle_entrada').fadeIn(300);
		}
	});
}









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

<!-- DETALLE PEDIDO -->
<div class="ventana" id="ventana_detalle_entrada" style="width:500px; height:540px; margin-left:-250px; margin-top:-270px; padding:15px;"> 
    
	<div id="mostar_detalle_entrada" style="float:left; width:100%; height:458px;"></div>
</div>



<table id="tabla_historial_entradas" cellspacing="0" cellpadding="0" width="100%">

	<thead>

        <tr class="header" style="text-align:left">

            <th id="tabla_historial_entradas_estado">Estado</th>

            <th id="tabla_historial_entradas_entrada">Entrada</th>   

            <th id="tabla_historial_entradas_fecha">Fecha de entrada</th>             

            <th id="tabla_historial_entradas_entrada">Albarán</th>

            <th id="tabla_historial_entradas_unidades">Unidades entradas</th>

        

  

<?php



$num = 0;



$consulta="SELECT le.estado, le.fecha, le.idLogisticaEntrada, le.albaranCliente, COUNT(*), lel.codigoUnico, lel.lote, lel.fechaCaducidad, lm.unico, lm.fifo FROM logisticaentradas le JOIN logisticaentradaslineas lel ON le.idLogisticaEntrada=lel.idLogisticaEntrada JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto WHERE le.fecha between '$desde' AND '$hasta' AND le.idCliente='$idCliente' AND lel.identificadorBulto='$identificadorBulto' GROUP BY lel.idLogisticaEntrada, lel.identificadorBulto, lel.codigoUnico, lel.lote, lel.fechaCaducidad";



$result = mysqli_query($link,$consulta);

while ($pos = mysqli_fetch_array($result))

{		

	if($num==0)
	{
		if($pos[8]=="1")
		{
			?>
            <th id="tabla_historial_entradas_unico">Código Unico</th>
            <?php
		}
		
		if($pos[9]=="1")
		{
			?>
            <th id="tabla_historial_entradas_lote">Lote</th>
            <th id="tabla_historial_entradas_caducidad">Caducidad</th>
            <?php
		}
		
		?>
        </tr>

        </thead>
    
        <tbody>
        <?php
	}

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
        
        
        
        <?php
		if($pos[8]=="1")
		{
			?>
             <td style="white-space:nowrap;"><?php echo $pos[5];?></td>
            <?php
		}
		
		if($pos[9]=="1")
		{
			
			$dia = substr($pos[7],8,2);

			$mes = substr($pos[7],5,2);
		
			$ano = substr($pos[7],0,4);
							
			$fecha= $dia."-".$mes."-".$ano;
			?>
            <td style="white-space:nowrap;"><?php echo $pos[6];?></td>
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