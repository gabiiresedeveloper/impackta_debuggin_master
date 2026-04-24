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


$mesEstado = $mes - 1;
$anoEstado = $ano;

if($mesEstado == 0)
{
    $mesEstado = 12;
    $anoEstado = $anoEstado - 1;
}

$desdeEstado = $anoEstado . "/" . $mesEstado . "/" . $dia;


$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);

$hasta = $ano . "/" . $mes . "/" . $dia;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script type="text/javascript" charset="utf-8">
$(document).ready(function() {
	$('#tabla_llegadas').DataTable({
		paging: false,
		scrollX: true,
		scrollCollapse: true,
		fixedColumns: {
			leftColumns: 0,
			rightColumns: 1
		},
		"order": [[ 3, "desc" ]], //ordena la busqueda por la fecha
		 columnDefs: [
		 	{type: 'dd-mm-yyyy', targets: 3},
			{ targets: 10, "orderable": false } 
		 ] 
	});
	
	
	
	
	
	$(document).click(function (e) {		
		if(document.getElementById('menu_individual_llegada').style.display == "none")
		{
		}
		else
		{
			if(e.target.id != 'boton_mostrar_menu_individual_llegada' && e.target.id != 'menu_individual_llegada' && e.target.id != 'menu_individual_llegada_opciones' && e.target.id != 'menu_individual_llegada_editar' && e.target.id != 'menu_individual_llegada_eliminar')
			{
				$('#menu_individual_llegada').fadeOut();
				llegadaOld = -1;
			}
		}
	});
	
	$(document).scroll(function (e) {		
		if(document.getElementById('menu_individual_llegada').style.display == "none")
		{
		}
		else
		{
			$('#menu_individual_llegada').fadeOut();
			llegadaOld = -1;
		}
	});
	
	$('.dataTables_scrollBody').scroll(function (e) {		
		if(document.getElementById('menu_individual_llegada').style.display == "none")
		{
		}
		else
		{
			$('#menu_individual_llegada').fadeOut();
			llegadaOld = -1;
		}
	});
});


/**************************************************************
*							MENU DIRECCION
***************************************************************/

var llegadaOld = -1

function mostrar_menu_llegada(llegada, tipo, top, left){	
	if(llegada!=llegadaOld)
	{
		var html = '';
		
		if(tipo=='envio')
		{
			html = html +'<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
			html = html +'<div id="menu_individual_llegada_opciones" style="float:left; width:100%; background:transparent">';	
			html = html +'<div onclick="abrir_ventana_notas(\''+ llegada +'\', \''+ tipo +'\')" id="menu_individual_llegada_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 9px; width:30px;"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px;">Notas</div></div>';		
			html = html +'<div onclick="abrir_ventana_seguimiento(\''+ llegada +'\')" id="menu_individual_llegada_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 11px; width:30px;"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px;">Seguimiento</div></div>';
			html = html +'<div onclick="ver_pod(\''+ llegada +'\')" id="menu_individual_llegada_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 9px; width:30px;"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px;">Ver POD</div></div>';		
			html = html +'</div>';
		}
		else
		{
			html = html +'<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
			html = html +'<div id="menu_individual_llegada_opciones" style="float:left; width:100%; background:transparent">';	
			
			
			html = html +'<div onclick="abrir_ventana_notas(\''+ llegada +'\', \''+ tipo +'\')" id="menu_individual_llegada_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:9px; margin-top: 9px; width:30px;"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px;">Notas</div></div>';		
			html = html +'<div onclick="abrir_ventana_seguimiento_recogida(\''+ llegada +'\')" id="menu_individual_recogida_enviar_seguimiento"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px;">Seguimiento</div></div>';
		//html = html +'<div onclick="ver_pod_recogida(\''+ llegada +'\')" id="menu_individual_recogida_pod_recogida"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px;">Ver POD recogida</div></div>';
		html = html +'<div onclick="ver_pod_entrega(\''+ llegada +'\')" id="menu_individual_recogida_pod_entrega"style="float:left; width:100%; height:40px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/albaran_cliente.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px;">Ver POD</div>';
			
			
			html = html +'</div>';
		}
	
		
		top = top + 15;
		left = left - 165;
		
		
		document.getElementById('menu_individual_llegada').innerHTML = html;
		document.getElementById('menu_individual_llegada').style.top = top+"px";
		document.getElementById('menu_individual_llegada').style.left = left+"px";
		
		$('#menu_individual_llegada').fadeOut(0);
		$('#menu_individual_llegada').fadeIn();
		
		llegadaOld = llegada;
	}
	else
	{
		$('#menu_individual_llegada').fadeOut();
		llegadaOld = -1;
	}
}
	
	
	
	
	


/**************************************************************
*							SEGUIMIENTO
***************************************************************/

function abrir_ventana_seguimiento(albaran) {
	$('#sombra').fadeIn(100);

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










/**************************************************************
*						SEGUIMIENTO RECOGIDA
***************************************************************/

function abrir_ventana_seguimiento_recogida(albaran) {
	$('#sombra').fadeIn(100);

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




           







/**************************************************************
 *							POD
 ***************************************************************/

function ver_pod(albaran) {
	var parametros = {"albaran": albaran};

	$.ajax({
		data: parametros,
		url: 'ver_pod.php',
		type: 'post',
		success: function (response) {
			$("#result").html(response);
		}
	});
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
	
	
	
	
	
	
	
/**************************************************************
*							NOTAS
***************************************************************/

function abrir_ventana_notas(albaran, tipo) {
	$('#sombra').fadeIn(100);

	var parametros = {"albaran": albaran, "tipo": tipo};
	
	$.ajax({
		data: parametros,
		url: 'cargar_llegada_notas.php',
		type: 'post',
		success: function (response) {
	
			$("#mostrar_notas").html(response);
	
			$('#ventana_notas').delay(100);
			$('#ventana_notas').fadeIn(300);
			
			document.getElementById('nueva_nota_albaran').value = albaran;
			document.getElementById('nueva_nota_tipo').value = tipo;
		}
	});
}




function abrir_nueva_nota(){
	$('#sombra2').fadeIn(100);
	$('#ventana_nueva_nota').delay(100);
	$('#ventana_nueva_nota').fadeIn(300);
}





function nueva_nota(nota, albaran, tipo){
	if(nota.trim().length == 0)
	{
		Swal.fire({
  text: "Debe indicar una nota"});
	}
	else
	{
		var parametros = {"albaran": albaran, "nota": nota, "tipo": tipo}
		
		$.ajax({
			data:  parametros,
			url:   'nueva_llegada_nota.php',
			type:  'post',
			success:  function (response) {
				abrir_ventana_notas(albaran, tipo);
				
				$('#ventana_nueva_nota').fadeOut(300);
				$('#sombra2').delay(300);
				$('#sombra2').fadeOut(100);
				
				document.getElementById('nueva_nota').value = '';
				document.getElementById('nueva_nota_albaran').value = '';
				document.getElementById('nueva_nota_tipo').value = '';
			}
		});
	}
}
</script>

<?php
$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];
?>


<!-- SEGUIMIENTO -->

<div class="ventana" id="ventana_seguimiento" style="width:750px; height:550px; margin-left:-375px; margin-top:-215px; padding:15px;"><div style="float:left; width:100%"><div class="ventana_titulo">Seguimiento</div><div class="ventana_close" onclick="$('#ventana_seguimiento').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

    <div id="mostrar_seguimiento" style="float:left; width:100%;"></div>
</div>






<!-- NOTA -->

<div class="ventana" id="ventana_notas" style="width:600px; height:480px; margin-left:-300px; margin-top:-290px; padding:15px;"><div style="float:left; width:100%"><div class="ventana_titulo">Notas</div><div class="ventana_close" onclick="$('#ventana_notas').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
           
        
    <div id="mostrar_notas" style="float:left; width:100%; height:425px;"></div>
    <button class="boton" style="position: absolute; margin-left: -190px; margin-top: 30px;" onclick="abrir_nueva_nota();">Nueva nota</button>
          
</div>





<!-- NOTAS PRODUCTO -->
<div class="ventana" id="ventana_nueva_nota" style="width:390px; height:193px; margin-left:-195px; margin-top:-97px; padding:15px; z-index:5">
    <div style="float:left; width:100%"><div class="ventana_titulo">Nueva nota</div><div class="ventana_close" onClick="$('#ventana_nueva_nota').fadeOut(300); $('#sombra2').delay(300); $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    
    <textarea class="input" name="nueva_nota" id="nueva_nota" style="width:368px; height:70px;" placeholder="Notas"></textarea>
    <input type="hidden" name="nueva_nota_albaran" id="nueva_nota_albaran"/>
    <input type="hidden" name="nueva_nota_tipo" id="nueva_nota_tipo"/>
   
    <button class="boton" style="float:right; margin-top: 20px; margin-left:20px;" onClick="$('#ventana_nueva_nota').fadeOut(300); $('#sombra2').delay(300); $('#sombra2').fadeOut(100);">Cancelar</button>
    <button class="boton" style="float:right; margin-top: 20px;" onClick="nueva_nota(document.getElementById('nueva_nota').value, document.getElementById('nueva_nota_albaran').value, document.getElementById('nueva_nota_tipo').value);">Aceptar</button>
</div>   




<table id="tabla_llegadas" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
        	<th>Estado</th>
            <th>Referencia</th>
            <th>Albarán</th>
            <th>Fecha Prevista Entrega</th>
            <th>Departamento</th>
            <th>Servicio</th>
            <th>Bultos</th>
            <th>Peso</th>
            <th>Remitente</th>
            <th>Población</th>            
            <th>&nbsp;</th>
        </tr>
    </thead>
  	<tbody>
  
<?php



if($_SESSION["idCliente"] == '17170' && $_SESSION["codigo"] == '17170')
{     
    $consulta="SELECT 
    envio_ultimo_estado_web(a.serviciocompleto),
    a.referencia, IF(s.idTraficoTipo='022', a.referencia, a.serviciocompleto), DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoDepartamento, s.nombre, a.bultos, a.peso, a.remitente, a.codigoPostalOrigen, 
    a.poblacionOrigen, 'envio', 
    (SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fpe.fechaRegistro DESC LIMIT 1) as fechaPrevista, 
    (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fpe.fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
    FROM albaranes a
    JOIN servicios s ON s.idServicio=a.servicio
    WHERE a.anulado = '0' AND a.inactivo='0' AND (a.tipo IN ('E','Y') OR (a.tipo = 'R' AND a.servicio IN ('VB2', 'VB3', 'VB5', 'VU2', 'VU3', 'VU5', '934', '948', '67D')))
    AND (a.destinatario LIKE '%WIDEX%' OR a.destinatario LIKE '%AURAL%') AND a.codigoPostalDestino IN ('08305', '08017')
    having fechaPrevista between '$desde' AND '$hasta'
        

    UNION
    
    
    SELECT 
    (SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','13','12') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1) estado_recogida, 
    r.referencia, r.idRecogida, DATE_FORMAT(r.fecha, '%d-%m-%Y'), 
    r.codigoDepartamento, s.nombre, r.bultos, r.peso, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, 'recogida',  
	(SELECT fper.fechaPrevista FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevista, 
	(SELECT DATE_FORMAT(fper.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar      
    FROM recogidas r 
    JOIN servicios s ON s.idServicio=r.servicio 
    WHERE r.anulado='0' AND r.inactivo='0' 
    AND (r.destinatario LIKE '%WIDEX%' OR r.destinatario LIKE '%AURAL%' OR r.destinatario LIKE '%COSELGI%') AND r.codigoPostalDestino IN ('08305', '08017')     
    having fechaPrevista between '$desde' AND '$hasta'";    
}
else
{
           
    if(empty($_SESSION["idDireccionHabitual"]))
    {        
            $consulta = "SELECT 
            (SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1), 
            r.referencia, r.idRecogida, DATE_FORMAT(r.fecha, '%d-%m-%Y'), 
            r.codigoDepartamento, s.nombre, r.bultos, r.peso, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, 'recogida', 
			(SELECT fper.fechaPrevista FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevista, 
			(SELECT DATE_FORMAT(fper.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar      
            FROM recogidas r 
            JOIN servicios s ON s.idServicio=r.servicio             
            WHERE r.idCliente='$idCliente' AND r.anulado='0' AND r.inactivo='0' AND 
            CONCAT(r.destinatario, r.codigoPostalDestino, r.poblacionDestino, r.direccionDestino) IN (SELECT CONCAT(remitente,codigoPostal,poblacion,direccion) FROM direccioneshabitualesorigen WHERE idCliente='$idCliente')             
            having fechaPrevista between '$desde' AND '$hasta' 
            
            UNION 
            
            

            SELECT 
            envio_ultimo_estado_web(a.serviciocompleto),
            a.referencia, IF(s.idTraficoTipo='022', a.referencia, a.serviciocompleto), DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoDepartamento, s.nombre, a.bultos, a.peso, a.remitente, a.codigoPostalOrigen, 
            a.poblacionOrigen, 'envio', 
            (SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevista, 
            (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
            FROM albaranes a
            JOIN servicios s ON s.idServicio=a.servicio
            WHERE a.idCliente='$idCliente' AND a.anulado = '0' AND a.inactivo='0' AND (a.tipo = 'R' AND a.servicio IN ('VB2', 'VB3', 'VB5', 'VU2', 'VU3', 'VU5', '934', '948', '67D'))
            having fechaPrevista between '$desde' AND '$hasta' ";
    }
    else
    {
            $consulta="SELECT 

			envio_ultimo_estado_web(a.serviciocompleto),
            a.referencia, IF(s.idTraficoTipo='022', a.referencia, a.serviciocompleto), DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoDepartamento, s.nombre, a.bultos, a.peso, a.remitente, a.codigoPostalOrigen, 
            a.poblacionOrigen, 'envio', 
            (SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevista, 
            (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
            FROM albaranes a
            JOIN servicios s ON s.idServicio=a.servicio
            WHERE a.idCliente='$idCliente' AND a.anulado = '0' AND a.inactivo='0' AND (a.tipo IN ('E','Y') OR (a.tipo = 'R' AND a.servicio IN ('VB2', 'VB3', 'VB5', 'VU2', 'VU3', 'VU5', '934', '948', '67D'))) "; 

            if(!empty($_SESSION["idDireccionHabitual"]))
            {
                    $consulta = $consulta." AND a.idDireccionHabitual = '".$_SESSION["idDireccionHabitual"]."'";
            }
            else
            {
                    $consulta = $consulta." AND a.idDireccionHabitual = (SELECT idDireccionHabitual FROM clientesusuarios WHERE idCliente='$idCliente' AND idDireccionHabitual is not NULL LIMIT 1)";
            }
            
            
            $consulta = $consulta." having fechaPrevista between '$desde' AND '$hasta' ";


            $consulta = $consulta." UNION ";



            $consulta = $consulta."SELECT 

            (SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1), 
            r.referencia, r.idRecogida, DATE_FORMAT(r.fecha, '%d-%m-%Y'), r.codigoDepartamento, 
            s.nombre, r.bultos, r.peso, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, 'recogida', 
			(SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevista, 
            (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
            FROM recogidas r 
            JOIN servicios s ON s.idServicio=r.servicio 
            WHERE r.idCliente='$idCliente' AND r.anulado='0' AND r.inactivo='0' ";



            if(!empty($_SESSION["idDireccionHabitual"]))
            {
                    $consulta = $consulta." AND r.idDireccionHabitualDestino = '".$_SESSION["idDireccionHabitual"]."'";
            }
            else
            {
                    $consulta = $consulta." AND r.idDireccionHabitualDestino = (SELECT idDireccionHabitual FROM clientesusuarios WHERE idCliente='$idCliente' AND idDireccionHabitual is not NULL LIMIT 1)";
            }
            
            $consulta = $consulta." having fechaPrevista between '$desde' AND '$hasta'";
    }
}


$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{			
	if(!empty($pos[0]))
	{					
		$datos = explode(";", $pos[0]);
												
		$estado = $datos[0];
		$color = $datos[2];
	}
	else
	{
		$estado = "";
		$color = "";
	}
	
	if($estado != "No realizada")
	{	
		?>
		<tr style="border-bottom: 1px solid #949599;" id="<?php echo 'tabla_llegadas_fila_'.$pos[0];?>">
			<td style="white-space:nowrap;"><?php if (!empty($estado)) { ?><div style="border: 1px solid <?php echo $color; ?>; color:<?php echo $color; ?>; padding:7px; float:left;"><div style="float:left; white-space:nowrap;"><?php echo ucwords(strtolower($estado)); ?></div></div><?php } ?></td>        
			<td style="white-space:nowrap;"><?php echo $pos[1];?></td>
			<td style="white-space:nowrap;"><?php echo $pos[2];?></td>  
			<td style="white-space:nowrap;"><?php echo $pos[13];?></td>   
			<td style="white-space:nowrap;"><?php echo $pos[4];?></td>  
			<td style="white-space:nowrap;"><?php echo $pos[5];?></td>  
			<td style="white-space:nowrap;"><?php echo $pos[6];?></td>  
			<td style="white-space:nowrap;"><?php echo $pos[7];?></td>  
			<td style="white-space:nowrap;"><?php echo $pos[8];?></td>  
			<td style="white-space:nowrap;"><?php echo $pos[10];?></td>          
			<td align="right" style="background: #FFF;"><img id="boton_mostrar_menu_individual_llegada" style="cursor:pointer;" onclick="mostrar_menu_llegada(<?php echo $pos[2];?>, '<?php echo $pos[11];?>', event.pageY, event.pageX);" src="img/menu2.png" width="5" height="20" /></td>
		</tr>
		<?php
	}
}
?>
</tbody>
</table>


<div id="menu_individual_llegada" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none; z-index:40"></div>
<input type="text" name="portapapeles" id="portapapeles" style="border-width:0px; color:#FFF;"/>