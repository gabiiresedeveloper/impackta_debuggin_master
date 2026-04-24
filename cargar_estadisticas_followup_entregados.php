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
	$('#tabla_estadisticas').DataTable({
		paging: true,
		scrollX: false,
		scrollY: "470px",
		"order": [[ 3, "desc" ]], //ordena la busqueda por la fecha
		 columnDefs: [
			{ type: 'dd-mm-yyyy', targets: 3}
		 ] 
	});
});
	
</script>
<?php
$idFollowUp = $_POST["idFollowUp"];
?>





<table id="tabla_estadisticas" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
        	<th style="min-width:80px;" id="tabla_estadisticas_albaran">Albarán</th>
            <th style="min-width:160px;" id="tabla_estadisticas_destinatario">Destinatario</th>
            <th style="min-width:200px;" id="tabla_estadisticas_email">Email</th>
            <th style="min-width:80px;" id="tabla_estadisticas_fecha">Fecha</th>
            <th style="min-width:80px;" id="tabla_estadisticas_hora">Hora</th>
        </tr>
    </thead>
  	<tbody>
  
<?php



$consulta="SELECT sn.albaran, sn.subAlbaran, a.destinatario, a.emailDestino, sn.fecha 
FROM seguimientonotificaciones sn 
JOIN albaranes a ON a.serviciocompleto=sn.serviciocompleto
WHERE sn.evento='Entregado' AND sn.idFollowup='$idFollowUp'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{		
	$dia = substr($pos[4],8,2);
	$mes = substr($pos[4],5,2);
	$ano = substr($pos[4],0,4);
	$hora = substr($pos[4],11,5);
	
	$fecha= $dia."-".$mes."-".$ano;
		
	?>
	<tr style="border-bottom: 1px solid #949599;">
        <td><?php echo $pos[0].$pos[1];?></td>
        <td><?php echo $pos[2];?></td>  
        <td><?php echo $pos[3];?></td>
        <td><?php echo $fecha;?></td>
        <td><?php echo $hora;?></td>
	</tr>
	<?php
}
?>
</tbody>
</table>