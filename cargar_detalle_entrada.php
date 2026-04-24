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


<?php

$idLogisticaEntrada = $_POST["entrada"];


$consulta="SELECT estado, fecha, observaciones FROM logisticaentradas WHERE idLogisticaEntrada='$idLogisticaEntrada'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{	
	$dia = substr($pos[1],8,2);
	$mes = substr($pos[1],5,2);
	$ano = substr($pos[1],0,4);

	$fecha= $dia."/".$mes."/".$ano;
	
	$color = "#ffc900";
	
	if($pos[0]=="PROCESANDO")
		$color = "#9EDEF7";
	elseif($pos[0]=="FINALIZADA")
		$color = "#b4d143";
	
	?>
    
    <div style="float:left; width:100%; margin-bottom:20px;">
    	<div style="border: 1px solid <?php echo $color;?>; padding:7px; float:left; margin-right:38px; margin-top: 4px; color:<?php echo $color;?>">
        	<div style="float:left; display:inline;"><?php echo $pos[0];?></div>
        </div>
        
        <div style="float:left; width:300px;">
	    	<div class="ventana_titulo" style="width:100%; margin-bottom:0px;">Entrada <?php echo $idLogisticaEntrada;?></div>
    	    <div style="float:left; font-size-adjust:12px; margin-top:3px;"><?php echo $fecha;?></div>
        </div>
        
        <div class="ventana_close" onclick="$('#ventana_detalle_entrada').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
    </div>
	<?php
}



?>

<div style="float:left; width:100%; margin-top:15px; height:70px; overflow:auto;">Observaciones: <?php echo $pos[2];?></div>


<div style="float:left; width:100%; margin-top:15px; height:380px; overflow:auto;">
<?php


//PRODUCTOS NORMALES
$consulta3="SELECT lm.nombre, COUNT(*), lm.imagen FROM logisticaentradaslineas lel JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto WHERE idLogisticaEntrada='$idLogisticaEntrada' GROUP BY lel.identificadorBulto";
$result3 = mysqli_query($link,$consulta3);
while ($pos3 = mysqli_fetch_array($result3))
{	
	?>
	<div style="float:left; width:100%; margin-top:15px;">
		<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; <?php if(!empty($pos3[2])){?>  background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos3[2];?>) <?php }?>"></div>
		<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:20px; width:calc(100% - 160px); margin-top:17px;"><?php echo $pos3[0];?></div>
		<div style="float:left; margin-top:17px;">x <?php echo $pos3[1];?></div>
	</div>
	<?php
}
?>
</div>