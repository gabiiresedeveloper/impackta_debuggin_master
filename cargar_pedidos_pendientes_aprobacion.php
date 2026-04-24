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

	$('#tabla_pendientes_aprobacion').DataTable({

		paging: true,

		scrollX: true,

		"order": [[ 0, "asc" ]], //ordena la busqueda por la fecha

		 columnDefs: [

			{ type: 'dd-mm-yyyy', targets: 4 },

			{ targets: 5, "orderable": false, }

		 ] 

	});

});









function cargar_pedido_pendiente_aprobacion(id){

	$('#sombra').fadeIn(100);

	

	var parametros = {"idSalida": id};

	

	$.ajax({

		data:  parametros,

		url:   'cargar_pedido_pendiente_aprobacion.php',

		type:  'post',

		success:  function (response) {		

			

			$("#mostar_pedido_pendiente_probacion").html(response);

			

			$('#pedido_pendiente_probacion').delay(100);

			$('#pedido_pendiente_probacion').fadeIn(300);

		}

	});

}







function aprobar_pedido(id){
	var parametros = {"idSalida": id};
		
	$.ajax({
		data:  parametros,
		url:   'aprobar_pedido2.php',
		type:  'post',
		success:  function (response) {
			if(response[0]==false)
			{
				Swal.fire({
  text: response[1]});
			}
			
			cargar_pendientes_aprobacion();
			cargar_salidas();
			
		}, dataType: "json"
	});
}




function denegar_pedido(id){
	var parametros = {"idSalida": id};
		
	$.ajax({
		data:  parametros,
		url:   'denegar_pedido2.php',
		type:  'post',
		success:  function (response) {
			if(response[0]==false)
			{
				Swal.fire({
  text: response[1]});
			}
			
			cargar_pendientes_aprobacion();
			cargar_salidas();
			
		}, dataType: "json"
	});
}

</script>





<?php

$idCliente = $_SESSION["idCliente"];



?>



<!-- DETALLE PEDIDO PENDIENTE APROBAR -->

<div class="ventana" id="pedido_pendiente_probacion" style="width:500px; margin-left:-250px; margin-top:-260px; padding:15px; position: absolute;">  

		<div style="float:left; width:100%"><div class="ventana_titulo">Pedido pendiente aprobación</div><div class="ventana_close" onClick="$('#pedido_pendiente_probacion').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>  

   <div id="mostar_pedido_pendiente_probacion" style="float:left; width:100%;"></div>

</div>





<table id="tabla_pendientes_aprobacion" cellspacing="0" cellpadding="0" width="100%">

	<thead>

        <tr class="header" style="text-align:left">

            <th id="tabla_pendientes_aprobacion_salida">Salida</th>

            <th id="tabla_pendientes_aprobacion_referencia">Referencia</th>

            <th id="tabla_pendientes_aprobacion_usuario">Usuario</th>

            <th id="tabla_pendientes_aprobacion_fecha">Fecha</th>

            <th id="tabla_pendientes_aprobacion_productos">Productos</th>

            <th id="tabla_pendientes_aprobacion_menu">&nbsp;</th>

        </tr>

    </thead>

  	<tbody>

  

<?php



$num = 0;



$consulta="SELECT ls.idLogisticaSalida, ls.referencia, cu.nombre, ls.fecha, ls.idUsuario FROM logisticasalidas ls JOIN clientesusuarios cu ON cu.idUsuario=ls.idUsuario WHERE ls.estado='Autorizando' AND ls.idCliente='$idCliente'";

$result = mysqli_query($link,$consulta);

while ($pos = mysqli_fetch_array($result))

{

	$num = $num + 1;

	

	$dia = substr($pos[3],8,2);

	$mes = substr($pos[3],5,2);

	$ano = substr($pos[3],0,4);

	

	$fecha= $dia."-".$mes."-".$ano;

	

	$idSalida = $pos[0];

	$idUsuario = $pos[4];

	

	

	//CAPTURO SI EL USUARIO PERTENECE A ALGUN LIMITE

	$idGrupo = 0;

	

	$consulta4="SELECT idGrupo FROM clientesusuariosgrupos WHERE idUsuario='$idUsuario'";

	$result4 = mysqli_query($link,$consulta4);

	if ($pos4 = mysqli_fetch_array($result4))

	{

		$idGrupo = $pos4[0];

	}

	

	?>

    <tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;">

        <td><div style="color:#1ac1f0; cursor:pointer; text-decoration:underline;" onclick="cargar_pedido_pendiente_aprobacion('<?php echo $idSalida;?>');"><?php echo $pos[0];?></div></td>

        <td><?php echo $pos[1];?></td>  

        <td><?php echo $pos[2];?></td>        

        <td><?php echo $fecha;?></td>

        <td>

			<?php

			if($idGrupo==0)

            	$consulta2="SELECT lsl.identificadorBulto, lmp.limite, lmp.tipo, lm.codigo, lm.nombre FROM logisticasalidaslineas lsl JOIN logisticamaterialespermisos lmp ON lsl.identificadorBulto=lmp.identificadorBulto JOIN logisticamateriales lm ON lm.identificadorBulto=lsl.identificadorBulto WHERE lmp.idUsuario='$idUsuario' AND lsl.idLogisticaSalida='$idSalida'";

			else

				$consulta2="SELECT lsl.identificadorBulto, lmp.limite, lmp.tipo, lm.codigo, lm.nombre FROM logisticasalidaslineas lsl JOIN logisticamaterialespermisosgrupo lmp ON lsl.identificadorBulto=lmp.identificadorBulto JOIN logisticamateriales lm ON lm.identificadorBulto=lsl.identificadorBulto WHERE lmp.idGrupo='$idGrupo' AND lsl.idLogisticaSalida='$idSalida'";

				

				

			$result2 = mysqli_query($link,$consulta2);

			while ($pos2 = mysqli_fetch_array($result2))

			{

				$identificadorBulto=$pos2[0];

				$cantidadLimite = $pos2[1];

				$tipoLimite = $pos2[2];

				

				$fechaHasta = $ano."/".$mes."/".$dia;

				$cantidadSalidas = 0;

				

				if($tipoLimite=="Diario")

				{

					$fechaDesde = $ano."/".$mes."/".$dia;

									

				}

				elseif($tipoLimite=="Semanal")

				{

					$fecha = $ano."/".$mes."/".$dia;

					$nuevafecha = strtotime ( '-7 day' , strtotime ( $fecha ) ) ;

					$fechaDesde = date ( 'Y/m/d' , $nuevafecha );										

				}

				elseif($tipoLimite=="Mensual")

				{

					$fecha = $ano."/".$mes."/".$dia;

					$nuevafecha = strtotime ( '-1 month' , strtotime ( $fecha ) ) ;

					$fechaDesde = date ( 'Y/m/d' , $nuevafecha );										

				}
				elseif($tipoLimite=="Anual")

				{

					$fecha = $ano."/".$mes."/".$dia;

					$nuevafecha = strtotime ( '-1 year' , strtotime ( $fecha ) ) ;

					$fechaDesde = date ( 'Y/m/d' , $nuevafecha );										

				}

				

				

				

				$consulta3="SELECT COUNT(*) FROM logisticaentradaslineas lel JOIN logisticasalidas ls ON ls.idLogisticaSalida=lel.idLogisticaSalida WHERE lel.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado'";

				$result3 = mysqli_query($link,$consulta3);

				if ($pos3 = mysqli_fetch_array($result3))

				{

					$cantidadSalidas = $cantidadSalidas + $pos3[0];

				}

				

				

				$consulta4="SELECT SUM(cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON lsl.idLogisticaSalida=ls.idLogisticaSalida WHERE lsl.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado'";

				$result4 = mysqli_query($link,$consulta4);

				if ($pos4 = mysqli_fetch_array($result4))

				{

					$cantidadSalidas = $cantidadSalidas + $pos4[0];

				}

				

				

				

				if($cantidadSalidas > $cantidadLimite)

				{

					?>
                    <div style="float:left; width: 100%">
                    <div style="float:left;"><?php echo $pos2[3]." - ".$pos2[4]?></div>

                    <div style="float:left;">&nbsp;&nbsp;|&nbsp;&nbsp;Limite: <?php echo $cantidadLimite." ".$tipoLimite;?></div>
                    </div>

                    <?php

				}

			}

            ?>

        </td>

        <td>        	

  			<button class="boton_rojo" style="float:right; margin-left:20px; height: 30px; width: 115px;" onclick="denegar_pedido('<?php echo $idSalida;?>');">Denegar</button>

            <button class="boton" style="float:right; height: 30px; width: 115px;" onclick="aprobar_pedido('<?php echo $idSalida;?>');">Aprobar</button>

        </td>			

    </tr>

    <?php

}

?>

</tbody>

</table>









<?php

if($num == 0)

{

	?>

    <script>

	document.getElementById('div_pendientes_aprobacion').style.display= "none";	

	</script>

    <?php

}

else

{

	?>

    <script>

	document.getElementById('div_pendientes_aprobacion').style.display= "block";	

	</script>

    <?php

}

?>

