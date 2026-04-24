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

$idRecogida = $_POST["idRecogida"];
$tipo = $_POST["tipo"];


if($tipo == 'recogida')
{
    $consulta="SELECT DATE_FORMAT(a.fecha, '%d/%m/%Y'), (SELECT DATE_FORMAT(fecha, '%d/%m/%Y %H:%i') FROM seguimientoestados se WHERE se.serviciocompleto=a.serviciocompleto AND estado='3'), a.serviciocompleto, a.referencia 
    FROM albaranes a 
    WHERE a.serviciocompleto = (SELECT serviciocompleto FROM solicituddevolucion WHERE idRecogida='$idRecogida')";
    $result = mysqli_query($link,$consulta);
    if ($pos = mysqli_fetch_array($result))
    {	
        ?>
        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:5px; width:100%; font-size:16px;">Datos envío</div>
        
        
        <div style="float:left; width:100%; margin-bottom:5px;"><strong>Envío original: </strong><?php echo $pos[2];?></div>
        
        <div style="float:left; width:100%; margin-bottom:5px;"><strong>Referencia: </strong><?php echo $pos[3];?></div>
        
        <div style="float:left; width:100%; margin-bottom:5px;"><strong>Fecha envío: </strong><?php echo $pos[0];?></div>
        
        <div style="float:left; width:100%; margin-bottom:5px;"><strong>Fecha entrega: </strong><?php echo $pos[1];?></div>
        
        
        
        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:10px;"></div>
        
        <?php
    }
}


if($tipo == 'recogida')
{
    $consulta="SELECT r.idRecogida, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, r.direccionOrigen, r.telefonoOrigen, r.emailOrigen, DATE_FORMAT(r.fecha, '%d/%m/%Y'), DATE_FORMAT(r.fechaSolicitud, '%d/%m/%Y'), 
    s.nombre   
    FROM recogidas r 
    LEFT JOIN servicios s ON s.idServicio=r.servicio 
    WHERE r.idRecogida='$idRecogida'";
}
elseif($tipo == 'albaran')
{
    $consulta="SELECT a.serviciocompleto, a.remitente, a.codigoPostalOrigen, a.poblacionOrigen, a.direccionOrigen, a.telefonoOrigen, a.emailOrigen, DATE_FORMAT(a.fecha, '%d/%m/%Y'), DATE_FORMAT(a.fecha, '%d/%m/%Y'), 
    s.nombre   
    FROM albaranes a 
    LEFT JOIN servicios s ON s.idServicio=a.servicio 
    WHERE a.serviciocompleto='$idRecogida'";
}

$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
    ?>
    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:5px; width:100%; font-size:16px;">Datos devolución</div>
    
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Fecha solicitud: </strong><?php echo $pos[8];?></div>
            
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Fecha recogida: </strong><?php echo $pos[7];?></div>
    
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Devolución: </strong><?php echo $pos[0];?></div>
    
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Recoger en: </strong><?php echo $pos[1];?></div>
    
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Población recogida: </strong><?php echo $pos[2].", ".$pos[3];?></div>

    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Dirección recogida: </strong><?php echo $pos[4];?></div>
    
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Teléfono: </strong><?php echo $pos[5];?></div>
    
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Email: </strong><?php echo $pos[6];?></div>
    
    
    <div style="float:left; width:100%; margin-bottom:5px;"><strong>Servicio: </strong><?php echo $pos[9];?></div>
    <?php
}

?>