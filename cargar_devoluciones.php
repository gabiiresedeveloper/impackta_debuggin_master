<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$desde = $_POST["desde"];
$hasta = $_POST["hasta"];

//IACI-16 limite fecha consultas.
if(!testDate($desde, $hasta, false, "/")){
	$desde = date("d/m/Y");
	$hasta = date("d/m/Y");
}

$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);

$desde = $ano . "/" . $mes . "/" . $dia;


$ano = $ano - 1;
$desdeEstado = $ano . "/" . $mes . "/" . $dia;


$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);

$hasta = $ano . "/" . $mes . "/" . $dia;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<!--********************************************************
*           FRANC APLI 07/04/22
***********************************************************-->

<style>
	.etiqueta_apli{
		border: 1px solid #666;
		width: calc(50% - 2px);
		height: 120px;
		text-align: center;
		float: left;
		font-size: 50px;
		cursor:pointer;
		padding-top: 56px;
	}
</style>


<script type="text/javascript" charset="utf-8">
$(document).ready(function() {
	$('#tabla_devoluciones').DataTable({
		paging: false,
		scrollX: true,
		scrollCollapse: true,
		fixedColumns: {
			leftColumns: 0,
			rightColumns: 1
		},
		"order": [[ 7, "desc" ]], //ordena la busqueda por la fecha
		 columnDefs: [
		 	{type: 'dd-mm-yyyy', targets: 7},
			{type: 'dd-mm-yyyy', targets: 8},
			{ targets: 12, "orderable": false } 
		 ] 
	});
	
	
	
	
	
	$(document).click(function (e) {		
		if(document.getElementById('menu_individual_devolucion').style.display == "none")
		{
		}
		else
		{
			if(e.target.id != 'boton_mostrar_menu_individual_devolucion' && e.target.id != 'menu_individual_devolucion' && e.target.id != 'menu_individual_devolucion_opciones' && e.target.id != 'menu_individual_devolucion_editar' && e.target.id != 'menu_individual_devolucion_eliminar')
			{
				$('#menu_individual_devolucion').fadeOut();
				devolucionOld = -1;
			}
		}
	});
	
	$(document).scroll(function (e) {		
		if(document.getElementById('menu_individual_devolucion').style.display == "none")
		{
		}
		else
		{
			$('#menu_individual_devolucion').fadeOut();
			devolucionOld = -1;
		}
	});
	
	$('.dataTables_scrollBody').scroll(function (e) {		
		if(document.getElementById('menu_individual_devolucion').style.display == "none")
		{
		}
		else
		{
			$('#menu_individual_devolucion').fadeOut();
			devolucionOld = -1;
		}
	});
});


/**************************************************************
*							MENU DIRECCION
***************************************************************/

var devolucionOld = -1

function mostrar_menu_devolucion(recogida, envio, impresion_etiqueta, albaranRecogida, top, left){	
	if(recogida!=devolucionOld)
	{
		var html = '';
		var tipo = 'recogida';

		if(recogida=='')
		{
			tipo = 'albaran';
			recogida = envio;
		}
		

		html = html +'<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
		html = html +'<div id="menu_individual_devolucion_opciones" style="float:left; width:100%; background:transparent">';	
		
		html = html +'<div onclick="abrir_devolucion(\''+ tipo +'\', \''+ recogida +'\')" id="menu_individual_devolucion_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 11px; width:30px;"><img src="img/ver.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px;">Ver devolución</div></div>';
		
		html = html +'<div onclick="abrir_editar_albaran(\''+ envio +'\')" id="menu_individual_devolucion_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 11px; width:30px;"><img src="img/ver.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px;">Ver albarán</div></div>';
		
		html = html +'<div onclick="abrir_ventana_seguimiento(\''+ tipo +'\', \''+ recogida +'\')" id="menu_individual_devolucion_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 11px; width:30px;"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px;">Seguimiento</div></div>';

		if(impresion_etiqueta == true)
		{
			html = html + '<div onclick="etiqueta_termica('+ albaranRecogida +');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra</div></div>';
			html = html + '<div onclick="etiqueta_pdf('+ albaranRecogida +');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en PDF</div></div>';
			html = html + '<div onclick="etiqueta_apli('+ albaranRecogida +');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)</div></div>';
		}
		
		//html = html +'<div onclick="ver_pod_recogida(\''+ recogida +'\')" id="menu_individual_devolucion_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 9px; width:30px;"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px;">Ver POD Recogida</div></div>';
		
		html = html +'<div onclick="ver_pod_entrega(\''+ recogida +'\')" id="menu_individual_devolucion_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 9px; width:30px;"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px;">Ver POD Entrega</div></div>';	
		
		html = html +'</div>';

	
		
		top = top + 15;
		left = left - 165;
		
		
		document.getElementById('menu_individual_devolucion').innerHTML = html;
		document.getElementById('menu_individual_devolucion').style.top = top+"px";
		document.getElementById('menu_individual_devolucion').style.left = left+"px";
		
		$('#menu_individual_devolucion').fadeOut(0);
		$('#menu_individual_devolucion').fadeIn();
		
		devolucionOld = recogida;
	}
	else
	{
		$('#menu_individual_devolucion').fadeOut();
		devolucionOld = -1;
	}
}
	
	
	
	
/******************************************************** *
 *                    ETIQUETA TERMICA
 * *******************************************************/
	
function etiqueta_termica(albaranRecogida){
	if(albaranRecogida == '')
	{
		Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
	}
	else
	{
		window.open('etiqueta_recogida_termica.php?recogida=' + albaranRecogida);
	}
}
	

/******************************************************** *
 *                    ETIQUETA PDF
 * *******************************************************/
function etiqueta_pdf(albaranRecogida){
	if(albaranRecogida == '')
	{
		Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
	}
	else
	{
		window.open('etiqueta_recogida_pdf.php?recogida=' + albaranRecogida);
	}
}


/******************************************************** *
 *                    ETIQUETA APLI
 * *******************************************************/

var albaranApli = '';

function etiqueta_apli(albaranRecogida){

	albaranApli = albaranRecogida;

	if(albaranRecogida == '')
	{
		Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
	}
	else
	{
		$('#sombra').fadeIn(100);
		$('#ventana_apli').delay(100);
		$('#ventana_apli').fadeIn(300);
	}
 }


 function generar_etiqueta_apli(inicio){
	window.open('etiqueta_recogida_apli.php?albaranes=' + albaranApli + "&inicio=" + inicio);

	$('#ventana_apli').fadeOut(300);
	$('#sombra').delay(300);
	$('#sombra').fadeOut(100);            
 }




/**************************************************************
*						SEGUIMIENTO RECOGIDA
***************************************************************/

function abrir_ventana_seguimiento(tipo, albaran) {
	$('#sombra').fadeIn(100);


	if(tipo=='recogida')
	{
		var parametros = {"recogida": albaran};
		
		$.ajax({
			data: parametros,
			url: 'cargar_seguimiento-recogidas.php',
			type: 'post',
			success: function (response) {
		
				$("#mostrar_seguimiento").html(response);
				
				$('#ventana_seguimiento').delay(100);
				$('#ventana_seguimiento').fadeIn(300);				
			}
		});
	}
	else if(tipo=='albaran')
	{
		var parametros = {"albaran": albaran};
		
		$.ajax({
			data: parametros,
			url: 'cargar_seguimiento.php',
			type: 'post',
			success: function (response) {
		
				$("#mostrar_seguimiento").html(response);
				
				$('#ventana_seguimiento').delay(100);
				$('#ventana_seguimiento').fadeIn(300);				
			}
		});
	}
}




           


	
	
	
	
/**************************************************************
*							POD RECOGIDA
***************************************************************/

function ver_pod_recogida(recogida){
	var parametros = {"recogida": recogida};
	
	$.ajax({
		data:  parametros,
		url:   'ver_pod_recogida.php',
		type:  'post',
		success:  function (response) {		
			$("#result").html(response);
		}
	});
}


/**************************************************************
*							POD ENTREGA
***************************************************************/

function ver_pod_entrega(recogida){
	$('#cargando').fadeIn(100);

	var parametros = {"recogida": recogida};
	
	$.ajax({
		data:  parametros,
		url:   'ver_pod_entrega.php',
		type:  'post',
		success:  function (response) {		
			$('#cargando').fadeOut(100);
                        
			if(response.length == 0)
			{
				Swal.fire({
					//text: "El envío no ha sido entregado todavía o no tiene POD"
					text: "POD no disponible"
				});
			}
			else
			{
				for(i=0;i<response.length;i++)
				{
					window.open(response[i]); 
				}
			}

		}, dataType: "json"
	});
}
	
	
</script>

<?php
$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];

$tipo = $_POST["tipo"];
?>


<!-- SEGUIMIENTO -->
<div class="ventana" id="ventana_seguimiento" style="width:750px; height:650px; margin-left:-375px; margin-top:-380px; padding:15px;">
    <div style="float:left; width:100%"><div class="ventana_titulo">Seguimiento</div><div class="ventana_close" onclick="$('#ventana_seguimiento').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    <div id="mostrar_seguimiento" style="float:left; width:100%;"></div>

    <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>
    <button id="btn_cerrar_seg" class="boton" style="float:right; margin-top: 30px; margin-right:20px; width: 200px;" onclick="$('#ventana_seguimiento').fadeOut(300);$('#sombra').delay(300);$('#sombra').fadeOut(100);">Cerrar</button>
</div>




<!-- DEVOLUCION -->
<div class="ventana" id="ventana_devolucion" style="width:500px; height:385px; margin-left:-250px; margin-top:-200px; padding:15px;">
    <div style="float:left; width:100%"><div class="ventana_titulo">Devolución</div><div class="ventana_close" onclick="$('#ventana_devolucion').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    <div id="mostrar_devolucion" style="float:left; width:100%;"></div>    
</div>





<!-- VER ALBARAN -->
<div class="ventana" id="ventana_ver_albaran" style="width:750px; margin-left:-375px; margin-top:-380px; padding:15px; position: absolute;">
    <div style="float:left; width:100%"><div class="ventana_titulo">&nbsp;</div><div class="ventana_close" onclick="$('#ventana_ver_albaran').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    <div id="datos_ver_albaran" style="float:left; width:100%"></div>
</div>



<!-- APLI -->
<div class="ventana" id="ventana_apli" style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
	<div style="float:left; width:100%"><div class="ventana_titulo">Etiqueta A4 (4etiq)</div><div class="ventana_close" onclick="$('#ventana_apli').fadeOut(300);
			$('#sombra').delay(300);
			$('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>


	<div style="float: left; width: 100%">Selecciona donde empezará a imprimir las etiquetas</div>

	<div style="float: left; width: 100%; height: 355px; background: #FFF; margin-top: 20px;">
		<div class="etiqueta_apli" onclick="generar_etiqueta_apli(1);">1</div>
		<div class="etiqueta_apli" onclick="generar_etiqueta_apli(2);">2</div>
		<div class="etiqueta_apli" onclick="generar_etiqueta_apli(3);">3</div>
		<div class="etiqueta_apli" onclick="generar_etiqueta_apli(4);">4</div>
	</div>
</div>



<table id="tabla_devoluciones" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
        	<th>Estado</th>
            <th>Fecha Estado</th>
            <th>Devolución</th>
            <th>Albarán</th>
            <th>Referencia</th>
			<th>Exp. GLS</th>
            <th>Parcel Number</th>
			<th>Fecha</th>
            <th>Solicitud</th>           
            <th>Remitente</th>
            <th>Población</th>
            <th>C.P.</th>
            <th>&nbsp;</th>
        </tr>
    </thead>
  	<tbody>
  
<?php


$consulta = "SELECT 
(SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','90','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1),
r.idRecogida, 
d.serviciocompleto, 
DATE_FORMAT(r.fecha, '%d-%m-%Y'), 
r.remitente, 
r.poblacionOrigen, 
r.codigoPostalOrigen, 
r.referencia, 
DATE_FORMAT(r.fechaSolicitud, '%d-%m-%Y'), 
r.paisOrigen,
r.paisDestino,
CONCAT(r.albaranRecogida, r.subAlbaranRecogida),
SUBSTRING(mar.albruta, 1, 14),
mar.parcelNumber
FROM recogidas r 
JOIN solicituddevolucion d ON r.idRecogida=d.idRecogida 
LEFT JOIN matchingalbruta mar ON mar.albmyimpackta = CONCAT(r.albaran, r.subAlbaran) 
WHERE $tipo between '$desde' AND '$hasta' AND r.idCliente='$idCliente' AND r.anulado='0' 

UNION

SELECT 
envio_ultimo_estado_web(a.serviciocompleto),
'', 
a.serviciocompleto, 
DATE_FORMAT(a.fecha, '%d-%m-%Y'), 
a.remitente, 
a.poblacionOrigen, 
a.codigoPostalOrigen, 
a.referencia, 
DATE_FORMAT(a.fecha, '%d-%m-%Y'), 
a.paisOrigen,
a.paisDestino,
'',
SUBSTRING(mar.albruta, 1, 14),
mar.parcelNumber
FROM albaranes a 
JOIN matchingalbruta mar ON mar.albmyimpackta = a.serviciocompleto 
WHERE a.fecha between '$desde' AND '$hasta' AND a.idCliente='$idCliente' AND a.anulado='0' AND a.servicio in ('3404', '26R')";



$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{						
	$color = "#FFC900";
	$estado = $pos[0];
		
	
	if(!empty($pos[0]))
	{					
		$datos = explode(";", $pos[0]);
												
		$estado = $datos[0];
		$fechaEstado = $datos[1];
		$color = $datos[2];
		
		if($estado=="Anulado")
		{
			$estado="No realizada";
			$color="#ea7777";
		}
	}
	else
	{
		$estado = "";
		$fechaEstado = "";
		$color = "";
	}


	$impresion_etiqueta = "false";

	if(strtoupper($pos[10]) == 'ESPAÑA' && strtoupper($pos[9]) == 'ESPAÑA')
	{
		$impresion_etiqueta = "true";
	}
	
	
	?>
	<tr style="border-bottom: 1px solid #949599;" id="<?php echo 'tabla_devoluciones_fila_'.$pos[0];?>">
        <td style="white-space:nowrap;"><?php if (!empty($pos[0])) { ?><div style="border: 1px solid <?php echo $color; ?>; color:<?php echo $color; ?>; padding:7px; float:left;"><div style="float:left; white-space:nowrap;"><?php echo ucwords(strtolower($estado)); ?></div></div><?php } ?></td>
        <td style="white-space:nowrap;"><?php echo $fechaEstado; ?></td>
        <td style="white-space:nowrap;"><?php echo $pos[1];?></td>
        <td style="white-space:nowrap;"><?php echo $pos[2];?></td>					
        <td style="white-space:nowrap;"><?php echo $pos[7];?></td>
		

		<td style="white-space:nowrap;"><?php echo $pos[12];?></td>  
		<td style="white-space:nowrap;"><?php echo $pos[13];?></td>  
		

        <td style="white-space:nowrap;"><?php echo $pos[3];?></td>  
        
        <td style="white-space:nowrap;"><?php echo $pos[8];?></td>  
         
        <td style="white-space:nowrap;"><?php echo $pos[4];?></td>  
        <td style="white-space:nowrap;"><?php echo $pos[5];?></td>  
        <td style="white-space:nowrap;"><?php echo $pos[6];?></td>               
        <td bgcolor="#FFFFFF" align="right"><img id="boton_mostrar_menu_individual_devolucion" style="cursor:pointer;" onclick="mostrar_menu_devolucion('<?php echo $pos[1];?>', '<?php echo $pos[2];?>', <?php echo $impresion_etiqueta; ?>, '<?php echo $pos[11];?>', event.pageY, event.pageX);" src="img/menu2.png" width="5" height="20" /></td>
	</tr>
	<?php
}
?>
</tbody>
</table>


<div id="menu_individual_devolucion" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none; z-index:40"></div>


<script>
function abrir_editar_albaran(albaran) {
	$('#menu_individual_devolucion').fadeOut();
	$('#sombra').fadeIn(100);
	$("html, body").animate({scrollTop: 0}, 600);

	var parametros = {"albaran": albaran};
	$.ajax({
		data: parametros,
		url: 'comprobar_albaran.php',
		type: 'post',
		success: function (response) {
			var editar = true;
			if (response[0] == "S" || response[5] == false)
				editar = false;
			else if (response[2].length == "4" && response[4] > 0)
				editar = false;
			else if (response[1] != null)
				editar = false;
			else if ("<?php echo $_SESSION["permisoNuevoAlbaran"]; ?>" == "N")
				editar = false;

			if (editar == false) {
				var parametros = {"remitente": response[10], "cpOrigen": response[11], "poblacionOrigen": response[12], "direccionOrigen": response[13], "destinatario": response[8], "cpDestino": response[2], "poblacionDestino": response[14], "direccionDestino": response[15], "idOrigen": response[16]};
				//nuevo mapa FCO                    
				var cporigen = response[11];
				var poblacionOrigen = response[12];
				var direccionOrigen = response[13];

				var cpdestino = response[2];
				var poblacionDestino = response[14];
				var direccionDestino = response[15];

				//fin nuevo mapa FCO
				$.ajax({
					data: parametros,
					url: 'cargar_coordenadas.php',
					type: 'post',
					success: function (response) {
						var coordenadas = response;
						var parametros = {"albaran": albaran};
						$.ajax({
							data: parametros,
							url: 'cargar_albaran_ver.php',
							type: 'post',
							success: function (response) {
								$("#datos_ver_albaran").html(response);
								$('body').animate({scrollTop: 0}, 300);
								$('#ventana_ver_albaran').delay(100);
								$('#ventana_ver_albaran').fadeIn(300);
								setTimeout(function () {
									if (coordenadas[0][0] == true) {
										var latitud = parseFloat(coordenadas[0][1]);
										var longitud = parseFloat(coordenadas[0][2]);
										var dir = {lat: latitud, lng: longitud};

										//nuevo mapas FCO
										mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

										var map = new mapboxgl.Map({
											container: 'mapa_origen_ver',
											style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
											center: [longitud, latitud],
											zoom: 17,
											interactive: true
										});

										// create the popup
//                                                    var popup = new mapboxgl.Popup({offset: 25})
//                                                            .setText('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[i][0] + '</div><div>' + response[i][1] + ' | ' + response[i][2] + 'h</div>');

										var geojson = {
											type: 'FeatureCollection',
											features: [{
													type: 'Feature',
													geometry: {
														type: 'Point',
														coordinates: [longitud, latitud]
													},
													properties: {
														title: 'Origen',
														description: 'Origen del envio'
													}
												}]
										};


//                                                    var map = new google.maps.Map(document.getElementById('mapa_origen_ver'), {
//                                                        zoom: 17,
//                                                        center: dir
//                                                    });

										if (coordenadas[0][3] == "ROOFTOP" || coordenadas[0][3] == "RANGE_INTERPOLATED") {
											document.getElementById('mapa_origen_ver').style.height = "190px";
											document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
											//nuevo mapas FCO
											// add markers to map
											geojson.features.forEach(function (marker) {

												// create a HTML element for each feature
												var el = document.createElement('div');
												el.className = 'marker';

												// make a marker for each feature and add to the map
												new mapboxgl.Marker(el)
														.setLngLat(marker.geometry.coordinates)
														.addTo(map);
											});
											//fin nuevo mapas FCO
										} else {
											document.getElementById('mapa_origen_ver').style.height = "145px";
											document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "block";
										}
									} else {
										//nuevo mapa FCO
										//segundo intento de coordenadas origen
										var actualizarCoordenada = coordenadas[0][1];
										direccionOrigen = direccionOrigen.replace(/[\/]+/g, "-");
										$.ajax({
											url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cporigen + ',' + poblacionOrigen + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
											success: function (response) {
												var coordenadas2 = response;
												//recorro el array
												var exit = false;
												var fallo = false;
												if (coordenadas2.features.length == 0) {
													fallo = true;
													exit = true;
												}
												var j = 0;
												while (!exit) {
													//si la precision es mayor al 70% ya me vale
													if (parseFloat(coordenadas2.features[j].relevance) > 0.7) {
														//cojo los valores de longitud y latitud
														latitud = coordenadas2.features[j].geometry.coordinates[1];
														longitud = coordenadas2.features[j].geometry.coordinates[0];
														mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

														var map = new mapboxgl.Map({
															container: 'mapa_origen_ver',
															style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
															center: [longitud, latitud],
															zoom: 17,
															interactive: true
														});

														var geojson = {
															type: 'FeatureCollection',
															features: [{
																	type: 'Feature',
																	geometry: {
																		type: 'Point',
																		coordinates: [longitud, latitud]
																	},
																	properties: {
																		title: 'Origen',
																		description: 'Origen del envio'
																	}
																}]
														};

														// add markers to map
														geojson.features.forEach(function (marker) {

															// create a HTML element for each feature
															var el = document.createElement('div');
															el.className = 'marker';

															// make a marker for each feature and add to the map
															new mapboxgl.Marker(el)
																	.setLngLat(marker.geometry.coordinates)
																	.addTo(map);
														});
														exit = true;
														if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
															guardarCoordenadas(direccionOrigen, cporigen, poblacionOrigen, longitud, latitud);ç
														}
													} else {
														if (j >= coordenadas2.features.length - 1) {
															fallo = true;
															exit = true;
														} else {
															j++;
														}
													}

													//si no se encontro ninguna loaclizacion valida.
													if (fallo) {
														document.getElementById('mapa_origen_ver').style.height = "190px";
														document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
														var html = "";
														html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
														html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
														document.getElementById('mapa_origen_ver').innerHTML = html;
													}
												}
												if (fallo) {
													document.getElementById('mapa_origen_ver').style.height = "190px";
													document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
													var html = "";
													html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
													html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
													document.getElementById('mapa_origen_ver').innerHTML = html;
												}
											}, dataType: "json"
										});
									}

									if (coordenadas[1][0] == true) {
										var latitud = parseFloat(coordenadas[1][1]);
										var longitud = parseFloat(coordenadas[1][2]);
										var dir = {lat: latitud, lng: longitud};

										//nuevo mapas FCO
										mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

										var map = new mapboxgl.Map({
											container: 'mapa_destino_ver',
											style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
											center: [longitud, latitud],
											zoom: 17,
											interactive: true
										});

										// create the popup
//                                                    var popup = new mapboxgl.Popup({offset: 25})
//                                                            .setText('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[i][0] + '</div><div>' + response[i][1] + ' | ' + response[i][2] + 'h</div>');

										var geojson = {
											type: 'FeatureCollection',
											features: [{
													type: 'Feature',
													geometry: {
														type: 'Point',
														coordinates: [longitud, latitud]
													},
													properties: {
														title: 'Origen',
														description: 'Origen del envio'
													}
												}]
										};

//                                                    var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
//                                                        zoom: 17,
//                                                        center: dir
//                                                    });

										if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
											document.getElementById('mapa_destino_ver').style.height = "190px";
											document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                          //nuevo mapas FCO
											// add markers to map
											geojson.features.forEach(function (marker) {

												// create a HTML element for each feature
												var el = document.createElement('div');
												el.className = 'marker';

												// make a marker for each feature and add to the map
												new mapboxgl.Marker(el)
														.setLngLat(marker.geometry.coordinates)
														.addTo(map);
											});
											//fin nuevo mapas FCO
//                                                        var marker = new google.maps.Marker({
//                                                            map: map,
//                                                            icon: 'http://impackta.com/areaCliente/img/mapa_marcador.png',
//                                                            position: dir
//                                                        });
										} else {
											document.getElementById('mapa_destino_ver').style.height = "145px";
											document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
										}
									} else {
										//nuevo mapa FCO
										//segundo intento de coordenadas destino
										var actualizarCoordenada = coordenadas[1][1];
										direccionDestino = direccionDestino.replace(/[\/]+/g, "-");

										$.ajax({
											url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionDestino + ',' + cpdestino + ',' + poblacionDestino + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
											success: function (response) {
												var coordenadas2 = response;
												//recorro el array
												var exit = false;
												var fallo = false;
												if (coordenadas2.features.length == 0) {
													fallo = true;
													exit = true;
												}
												var j = 0;
												while (!exit) {
													//si la precision es mayor al 70% ya me vale
													if (parseFloat(coordenadas2.features[j].relevance) > 0.7) {
														//cojo los valores de longitud y latitud
														latitud = coordenadas2.features[j].geometry.coordinates[1];
														longitud = coordenadas2.features[j].geometry.coordinates[0];
														mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

														var map = new mapboxgl.Map({
															container: 'mapa_destino_ver',
															style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
															center: [longitud, latitud],
															zoom: 17,
															interactive: true
														});

														var geojson = {
															type: 'FeatureCollection',
															features: [{
																	type: 'Feature',
																	geometry: {
																		type: 'Point',
																		coordinates: [longitud, latitud]
																	},
																	properties: {
																		title: 'Origen',
																		description: 'Origen del envio'
																	}
																}]
														};

														// add markers to map
														geojson.features.forEach(function (marker) {

															// create a HTML element for each feature
															var el = document.createElement('div');
															el.className = 'marker';

															// make a marker for each feature and add to the map
															new mapboxgl.Marker(el)
																	.setLngLat(marker.geometry.coordinates)
																	.addTo(map);
														});
														exit = true;
														if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
															guardarCoordenadas(direccionDestino, cpdestino, poblacionDestino, longitud, latitud);
														}
													} else {
														if (j >= coordenadas2.features.length - 1) {
															fallo = true;
															exit = true;
														} else {
															j++;
														}
													}

													//si no se encontro ninguna loaclizacion valida.
													if (fallo) {
														document.getElementById('mapa_destino_ver').style.height = "190px";
														document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
														var html = "";
														html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
														html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
														document.getElementById('mapa_destino_ver').innerHTML = html;
													}
												}
												if (fallo) {
													document.getElementById('mapa_destino_ver').style.height = "190px";
													document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
													var html = "";
													html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
													html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
													document.getElementById('mapa_destino_ver').innerHTML = html;
												}
											}, dataType: "json"
										});
									}
								}, 100);
							}
						});
					}, dataType: "json"
				});
			} else {
				var parametros = {"albaran": albaran};
				$.ajax({
					data: parametros,
					url: 'cargar_albaran_editar.php',
					type: 'post',
					success: function (response) {
						$("#datos_editar_albaran").html(response);
						$('body').animate({scrollTop: 0}, 300);
						$('#ventana_editar_albaran').delay(100);
						$('#ventana_editar_albaran').fadeIn(300);
					}
				});
			}
		}, dataType: "json"
	});
}









function abrir_devolucion(tipo, recogida){
	$('#sombra').fadeIn(100);
	
	var parametros = {"tipo": tipo, "idRecogida": recogida};
	
	$.ajax({
		data: parametros,
		url: 'cargar_devolucion.php',
		type: 'post',
		success: function (response) {
	
			$("#mostrar_devolucion").html(response);
			
			$('#ventana_devolucion').delay(100);
			$('#ventana_devolucion').fadeIn(300);				
		}
	});
}
</script>
