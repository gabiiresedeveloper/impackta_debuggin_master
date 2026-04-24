<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}



$idLogisticaSalida = $_POST["idLogisticaSalida"];
$followup = "";

$sql = "SELECT followup FROM logisticasalidas WHERE idLogisticaSalida='".$idLogisticaSalida."'";
$res = mysqli_query($link,$sql);
if ($pos = mysqli_fetch_array($res))
{
	$followup = $pos[0];
}


$fechaActualSemana = date('N');

if($fechaActualSemana == 0)
{
	$fechaActual = date('d/m/Y', strtotime("+2 day"));
}
elseif($fechaActualSemana == 6 || $fechaActualSemana == 5)
{
	$fechaActual = date('d/m/Y', strtotime("+3 day"));
}
else
{
	$fechaActual = date('d/m/Y', strtotime("+1 day"));
}



$servicioPredeterminado = $_SESSION["servicioPredeterminado"];
$servicios = $_SESSION["servicios"];


$departamentoCodigo = "";


if($_SESSION["idDepartamento"]!='')
{	
	$consulta4="SELECT codigo, nombre FROM departamentos WHERE idDepartamento='".$_SESSION["idDepartamento"]."'";
	$result4 = mysqli_query($link,$consulta4);
	if ($pos4 = mysqli_fetch_array($result4))
	{
		?>
        <script>
		document.getElementById('nuevo_pedido_departamento_nombre').value = '<?php echo $pos4[1];?>';		
		nuevoPedidoDepartamento = '<?php echo $pos4[0];?>';
		</script>
        <?php
	}
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script>


var nuevoPedidoDepartamento = "";
var idLogisticaSalida = "<?php echo $idLogisticaSalida;?>";
var pedido = new Array();



$(function () {

	$("#nueva_salida_fecha").datepicker({
		closeText: 'Cerrar',
		prevText: '&#x3c;Ant',
		nextText: 'Sig&#x3e;',
		currentText: 'Hoy',
		monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
		'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
		monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
		'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
		dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
		dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
		dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
		weekHeader: 'Sm',
		dateFormat: 'dd/mm/yy',
		firstDay: 1,
		minDate: 0,
		isRTL: false,
		showMonthAfterYear: false,
		yearSuffix: '',
		beforeShowDay: noExcursion

	});

});



function noExcursion(date){ 
var day = date.getDay();
// aqui indicamos el numero correspondiente a los dias que ha de bloquearse (el 0 es Domingo, 1 Lunes, etc...) en el ejemplo bloqueo todos menos los lunes y jueves.
return [(day != 0), ''];
};





function calcular_fecha_prevista(){
	var fecha = document.getElementById('nueva_salida_fecha').value;
	var res = fecha.split("/");
	var meses = ["", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
		
	var mes = parseInt(res[1]);
			
	var servicio = document.getElementById('nuevo_pedido_servicio').value;
	
	var horaDesde = document.getElementById('nuevo_pedido_hora_desde').value;
	var minutoDesde = document.getElementById('nuevo_pedido_minuto_desde').value;
	
	var horaHasta = document.getElementById('nuevo_pedido_hora_hasta').value;
	var minutoHasta = document.getElementById('nuevo_pedido_minuto_hasta').value;
	
	
	var html = '';
	
	
	if(document.getElementById('div_tipo_de_servicio').style.display=='block')
	{
		if(servicio == '48C')
		{
			var fecha1 = new Date(res[1] + '/' + res[0] + '/' + res[2]);
						
			if(fecha1.getUTCDay()==4)
				fecha1.setDate(fecha1.getDate() + 4);
			else
				fecha1.setDate(fecha1.getDate() + 2);
			
			html = 'La fecha prevista de entrega es del  ' + res[0] + ' de ' + meses[mes] + ' al ' + fecha1.getDate() + ' de ' + meses[(fecha1.getMonth() + 1)] + ' de 09:00 a 19:00';
		}
		else if(servicio == '3800')
		{
			var fecha1 = new Date(res[1] + '/' + res[0] + '/' + res[2]);
			fecha1.setDate(fecha1.getDate() + 1);
			
			html = 'La fecha prevista de entrega es del  ' + res[0] + ' de ' + meses[mes] + ' al ' + fecha1.getDate() + ' de ' + meses[(fecha1.getMonth() + 1)] + ' de 09:00 a 19:00';
		}
		else if(servicio == '008' || servicio == '63S')
		{
			html = 'Podra pasar a recoger el paquete a partir del ' + res[0] + ' de ' + meses[mes] + '. De 09:00 a 14:00 y de 16:00 a 19:00';
		}
		else if(servicio == '010' || servicio == '10S')
		{
			html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 08:00 a 10:00';
		}
		else if(servicio == '014' || servicio == '14S')
		{
			html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 08:00 a 14:00';
		}
		else if(servicio == '016' || servicio == '66S')
		{
			html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 16:00 a 19:00';
		}
		else if(servicio == '019' || servicio == '19S' || servicio == '3700')
		{
			html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 09:00 a 19:00';
		}
	}
	else
	{
		html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de '+ horaDesde +':'+ minutoDesde +' a '+ horaHasta +':'+ minutoHasta +'';
	}
		
	document.getElementById('fecha_prevista_entrega').innerHTML = html;
}







/**************************************************************
*				DEPARTAMENTOS
***************************************************************/

function buscar_departamento(buscar, origen){	
	var n = buscar.trim().length;
	
	var html = "";
	
	if(departamentos.length > 0)
	{
		if(n > 0)
		{
			for(i=0; i<departamentos.length; i++)
			{							
				if(departamentos[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || departamentos[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
				{					
					html =  html + "<div class='seleccion_lista' onclick=\"seleccionar_departamento("+ i +", '"+ origen +"')\">" + departamentos[i][1] + " - " + departamentos[i][2] + "</div>"
				}
			}
		}
		else
		{
			document.getElementById(origen).style.display="none";
		}
		
		
		
		if(html=="")
		{
			document.getElementById(origen).style.display="none";
		}
		else
		{
			document.getElementById(origen).style.display="block";
			document.getElementById(origen).innerHTML = html;
		}
	}
}





function seleccionar_departamento(num, origen){
	var codigo = departamentos[num][1];
	var nombre = departamentos[num][2];
	
	document.getElementById('nuevo_pedido_departamento_nombre').value = nombre;
		
	nuevoPedidoDepartamento = codigo;
	
	buscar_departamento("", origen);
}





function abrir_departamentos(origen){
	$('#sombra2').fadeIn(100);
	
	var parametros = {"origen": origen}
	
	$.ajax({
		data:  parametros,
		url:   'cargar_departamentos.php',
		type:  'post',
		success:  function (response) {
			$("#mostrar_departamentos").html(response);	
			
			$('#ventana_departamentos').delay(100);
			$('#ventana_departamentos').fadeIn(300);
		}
	});
}






/**************************************************************
*				BUSQUEDA DESTINATARIOS
***************************************************************/


function buscar_destinatario(buscar, origen){
	var n = buscar.trim().length;
	
	var html = "";
	
	if(direccionesHabituales.length > 0)
	{
		if(n > 1)
		{
			for(i=0; i<direccionesHabituales.length; i++)
			{							
				if(direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
				{
					var codigo = direccionesHabituales[i][1];
					var nombre = direccionesHabituales[i][2];
					var direccion = direccionesHabituales[i][3];
					
					html =  html + "<div class='seleccion_lista' onclick=\"seleccionar_destinatario('" + i + "', '"+ origen +"')\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ")</div></div>"
				}
			}			
		}
		else
		{
			document.getElementById(origen).style.display="none";
		}
		
		
		
		if(html=="")
		{
			document.getElementById(origen).style.display="none";
		}
		else
		{
			document.getElementById(origen).style.display="block";
			document.getElementById(origen).innerHTML = html;
		}
	}
}



function seleccionar_destinatario(num, origen){
	
	var codigo = direccionesHabituales[num][1];
	var destinatario = direccionesHabituales[num][2];
	var direccion = direccionesHabituales[num][3];
	var poblacion = direccionesHabituales[num][4];
	var codigoPostal = direccionesHabituales[num][5];
	var telefono = direccionesHabituales[num][6];
	var email = direccionesHabituales[num][7];
	var movil = direccionesHabituales[num][8];

	
	document.getElementById('nuevo_pedido_buscar_destinatario').value = destinatario;
	document.getElementById('nuevo_pedido_cp_destino').value = codigoPostal;
	document.getElementById('nuevo_pedido_poblacion_destino').value = poblacion;
	document.getElementById('nuevo_pedido_direccion_destino').value = direccion;
	document.getElementById('nuevo_pedido_telefono_destino').value = telefono;
	document.getElementById('nuevo_pedido_movil_destino').value = movil;
	document.getElementById('nuevo_pedido_email_destino').value = email;
	
	buscar_destinatario("", origen);
}




/**************************************************************
*				BUSQUEDA POBLACIONES
***************************************************************/

function buscar_poblacion_nuevo_envio(buscar, origen){	
	var n = buscar.trim().length;
	
	var html = "";
		
	if(n > 3)
	{
		for(i=0; i<poblaciones.length; i++)
		{							
			if(origen=="listado_buscar_seleccion_poblacion" || origen=="listado_consolidar_buscar_origen" || origen=="listado_consolidar_buscar_destino" || origen=="listado_editar_albaran_buscar_origen" || origen=="listado_editar_albaran_buscar_destino")
			{
				if(poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0 || poblaciones[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
				{								
					html =  html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion("+ i +", '"+ origen +"')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
				}
			}
			else
			{
				if(poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0)
				{								
					html =  html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion("+ i +", '"+ origen +"')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
				}
			}
		}
	}
	else
	{
		document.getElementById(origen).style.display="none";
	}
	
	
	
	if(html=="")
	{
		document.getElementById(origen).style.display="none";
	}
	else
	{
		document.getElementById(origen).style.display="block";
		document.getElementById(origen).innerHTML = html;
	}
}


function seleccionar_poblacion(num, origen){
	var codigo = poblaciones[num][2];
	var nombre = poblaciones[num][1];
	
	if(origen=="listado_formulario_buscar_codigo_postal_destino")
	{
		document.getElementById('nuevo_pedido_cp_destino').value = codigo;
		document.getElementById('nuevo_pedido_poblacion_destino').value = nombre;
	
		document.getElementById('nuevo_pedido_direccion_destino').focus();
	}
	else if(origen=="listado_oficina_buscar_destino")
	{
		document.getElementById('editar_oficina_cp').value = codigo;
		document.getElementById('editar_oficina_poblacion').value = nombre;
	
		document.getElementById('editar_oficina_direccion').focus();
	}
	
	buscar_poblacion_nuevo_envio("", origen);
}


function seleccionar_poblacion_intro(buscar, origen){
	var n = buscar.trim().length;
		
	if(n > 3)
	{
		var resultados = 0;
		var i = 0;
		
		var num = "";
		
		while(i<poblaciones.length && resultados <=1)
		{
			if(poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0)
			{
				num = i;
				
				resultados = resultados + 1
			}
			
			i = i + 1;
		}
		
		
		if(resultados == 1)
		{
			seleccionar_poblacion(num, origen);
		}
	}
}



/**************************************************************
*						ABRIR VENTANA POBLACIONES
***************************************************************/

function abrir_poblaciones(origen){
	document.getElementById('buscar_poblacion_listado').value = ""
	document.getElementById('mostrar_poblaciones').innerHTML = "";
	
	document.getElementById('buscar_poblacion_listado_origen').value = origen;
	
	$('#sombra2').fadeIn(100);

	$('#ventana_poblaciones').delay(100);
	$('#ventana_poblaciones').fadeIn(300);
}



function buscar_poblaciones_listado(origen, buscar){
	if(buscar.trim().length == 0)
	{
		Swal.fire({
  text: "Indique qué población o código postal desea buscar"});
	}
	else
	{
		var parametros = {"origen": origen, "buscar": buscar}
		
		$.ajax({
			data:  parametros,
			url:   'cargar_poblaciones.php',
			type:  'post',
			success:  function (response) {
				$("#mostrar_poblaciones").html(response);	
			}
		});
	}
}











/**************************************************************
*						NUEVO PEDIDO
***************************************************************/


function cargar_informacion_pedido(){
	$('#sombra').fadeIn(100);
	
	
	var parametros = {"idLogisticaSalida": idLogisticaSalida};

	$.ajax({
		data: parametros,
		url: 'cargar_informacion_pedido.php',
		type: 'post',
		success: function (response) {
			
			pedido = response;
			dibujar_resumen();
			
			console.log(pedido);
			
		}, dataType: "json"
	});
}




function editar_cantidad(cantidad, id, tipo, num){
	
	var valor_inicial = document.getElementById('nuevo_pedido_unidades_resumen_' + num).getAttribute("valor_inicial");
	
	if(cantidad != valor_inicial)
	{
		cantidad = cantidad - valor_inicial;
		
		
		$('#cargando').fadeIn(100);
		
		var parametros = {"id": id, "cantidad": cantidad, "tipo": tipo, "pedido": JSON.stringify(pedido)};
		
		$.ajax({
			data:  parametros,
			url:   'comprobar_stock.php',
			type:  'post',
			success:  function (response) {
							
				if(response[0]==false)
				{
					Swal.fire({
  text: "No hay stock suficiente"});					
					document.getElementById('nuevo_pedido_unidades_resumen_' + num).value = valor_inicial;				
				}
				else
				{									
					document.getElementById('nuevo_pedido_unidades_resumen_' + num).setAttribute("valor_inicial", parseInt(cantidad) + parseInt(valor_inicial));
					
					
					var i = 0;
					var encontrado = false;
					
					while(i < pedido.length && encontrado == false)
					{					
						if(pedido[i][1]==id && pedido[i][0]==tipo)
						{
							encontrado = true;
								
							cantidad = parseInt(pedido[i][4]) + parseInt(cantidad);
							
							pedido[i][4] = cantidad;
						}
						
						i = i + 1;
					}
					
					if(encontrado==false)
					{
						var nuevo = new Array();
						
						if(tipo=="producto")
						{
							nuevo.push(tipo);
							nuevo.push(id);
							nuevo.push(response[1]);
							nuevo.push(response[2]);
							nuevo.push(parseInt(cantidad));
							nuevo.push(response[3]);
						}
						else
						{
							nuevo.push(tipo);
							nuevo.push(id);
							nuevo.push(response[1]);
							nuevo.push(response[2]);
							nuevo.push(parseInt(cantidad));
							nuevo.push(response[3]);
							
							var packs = response[4];
							var p = new Array();
							
							
							for(i=0;i<packs.length;i++)
							{					
								var nuevo2 = packs[i];
								var resultado = new Array();
															
								resultado.push(nuevo2[0]);
								resultado.push(nuevo2[1]);
								resultado.push(nuevo2[2]);
								resultado.push(parseInt(nuevo2[3]));
								resultado.push(nuevo2[4]);
															
								p.push(resultado);
							}
							
							nuevo.push(p);
						}
															
						pedido.push(nuevo);
					}		
				}
							
				$('#cargando').fadeOut(100);
			}, dataType: "json"
		});
	}
}




function eliminar_material(i){
	pedido.splice(i,1);	
	
	dibujar_resumen();
	
	if(document.getElementById('div_confirmar_carrito').style.display == "block" && pedido.length == 0)
	{
		document.getElementById('div_stock').style.display = 'block';
		document.getElementById('div_confirmar_carrito').style.display = 'none';
	}
}






function dibujar_resumen(){
	var html = '<div style="float:left; width:100%; font-family:\'negrita\', \'negritaIE\'; margin-top:30px; margin-bottom:10px;">Contenido</div>';
	
	html = html + '<div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>';
		
	for(i=0;i<pedido.length;i++)
	{
		html = html + '<div style="width:100%; float:left;">';
		
		
		html = html + '<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; ';
		
		if(pedido[i][5]!="")
		{
			if(pedido[i][0]=="producto")
				html = html + 'background-image:url(https://www.impackta.com/myImpackta/img/producto/'+ pedido[i][5] +')';
			else
				html = html + 'background-image:url(https://www.impackta.com/myImpackta/img/packs/'+ pedido[i][5] +')';
		}
				
		html = html + '"></div>';
		
		
		
		html = html + '<div style="width:calc(100% - 220px); float:left; margin-left:10px;">';
		
		if(pedido[i][0]=="producto")
			html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 17px;">' + pedido[i][3] + '</div>';
		else
			html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 17px;">Pack: ' + pedido[i][3] + '</div>';
		
		
		html = html + '<div style="float:left; margin-top: 17px; margin-left:30px;">' + pedido[i][2] + '</div>';
		
		html = html + '</div>';
		
		
		html = html + '<input class="input solo_numeros" type="number" name="nuevo_pedido_unidades_resumen_'+ i +'" id="nuevo_pedido_unidades_resumen_'+ i +'" valor_inicial="'+ pedido[i][4] +'" onblur="editar_cantidad(this.value, \'' + pedido[i][1] + '\', \'' + pedido[i][0] + '\', '+ i +');" min="1" style="width:60px; float:left; margin-top: 10px;" value="'+ pedido[i][4] +'"/>';
		html = html + '<div style="float:left; margin-top:15px; cursor:pointer; margin-left:20px;" onclick="eliminar_material('+ i +')"><img src="img/eliminar2.png" width="20" height="20" /></div>';
						
		html = html + '</div>';
		
		
		if(pedido[i][0]=="pack")
		{
			var packs = pedido[i][6];
			
			for(x=0;x<packs.length;x++)
			{
				html = html + '<div style="width:calc(100% - 240px); float:left; margin-left:110px; margin-top:5px;">';
				
				html = html + '<div style="float:left; font-size:12px;">' + packs[x][2] + '</div>';
				html = html + '<div style="float:left; font-size:12px; margin-left: 30px;">' + packs[x][1] + '</div>';
								
				html = html + '</div>';
				
				html = html + '<div style="width:50px; float:left; font-size:12px; margin-top:5px;">' + packs[x][3] + ' x pack</div>';
			}
		}
		
		
		html = html + '<div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>';
	}
	
	document.getElementById('confirmar_carrito_contenido').innerHTML = html;
}













function grabar_pedido(destinatario, codigoPostal, poblacion, direccion, telefono, movil, email, servicio, observaciones, referencia, tipo, fecha, observaciones_pedido, hora_desde, minuto_desde, hora_hasta, minuto_hasta, followup){
	
	var errores = "";
	
	
	if(tipo==false && (destinatario.trim().length == 0 || codigoPostal.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0))
	{
		errores = "Indique un destinatario, un código postal y una dirección de destino\n";
	}
	else if(departamentoObligatorio==1 && nuevoPedidoDepartamento=='')
	{
		errores = errores + "Debe indicar un departamento obligatoriamente.\n";
	}
	else if(document.getElementById('div_horario_especifico').style.display == 'block')
	{
		if(hora_desde.trim().length == 0 || minuto_desde.trim().length == 0 || hora_hasta.trim().length == 0 || minuto_hasta.trim().length == 0)
		{
			errores = errores + 'Debe indicar un horario para su entrega con horario especifico\n';
		}
		else
		{
			hora_desde = parseInt(hora_desde);
			minuto_desde = parseInt(minuto_desde);
			hora_hasta = parseInt(hora_hasta);
			minuto_hasta = parseInt(minuto_hasta);
			
			if(isNaN(hora_desde) || isNaN(minuto_desde) || isNaN(hora_hasta) || isNaN(minuto_hasta) || minuto_desde > 59 || minuto_hasta > 59)
			{
				errores = errores + "El horario indicado es incorrecto\n";
			}
			else
			{
				if((hora_hasta - hora_desde < 2) || (hora_hasta - hora_desde == 2 && minuto_desde > minuto_hasta))
				{
					errores = errores + "Debe dejar un margen mínimo de 2 horas\n";
				}
				else
				{
					if((hora_desde < 9 || hora_hasta > 19) || (hora_hasta == 19 && minuto_hasta > 0))
					{
						errores = errores + "El horario especifico debe estar comprendido entre las 09:00 y las 19:00\n";
					}						
				}
			}
		}
	}
	else
	{
		hora_desde = '';
		minuto_desde = '';
		hora_hasta = '';
		minuto_hasta = '';
	}
	
	
	if(errores=="")
	{
		$('#cargando').fadeIn(100);
		
		var parametros = {"destinatario": destinatario, "codigoPostal": codigoPostal, "poblacion": poblacion, "direccion": direccion, "telefono": telefono, "movil": movil, "email": email, "servicio": servicio, "observaciones": observaciones, "referencia": referencia, "tipo": tipo, "fecha": fecha, "pedido": JSON.stringify(pedido), "observaciones_pedido": observaciones_pedido, "hora_desde": hora_desde, "minuto_desde": minuto_desde, "hora_hasta": hora_hasta, "minuto_hasta": minuto_hasta, "departamento": nuevoPedidoDepartamento, "followup": followup}
		
		$.ajax({
			data:  parametros,
			url:   'nueva_salida.php',
			type:  'post',
			success:  function (response) {
								
				if(response[0]==true)
				{
					cargar_salidas();
					$('#ventana_repetir_pedido').fadeOut(300);
					$('#sombra').delay(300);
					$('#sombra').fadeOut(100);
				}
				else
				{
					Swal.fire({
  text: response[1]});
				}
				
				$('#cargando').fadeOut(100);
				
			}, dataType: "json"
		});
	}
	else
	{
		Swal.fire({
  text: errores});
	}
}
</script>








<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">¿Donde enviamos el pedido?</div>
<div style="float:left; width:100%; margin-top:20px;">
    <div style="float:left"><input type="radio" id="nuevo_pedido_mi_oficina" name="nuevo_pedido_destino" value="oficina" checked><label for="nuevo_pedido_mi_oficina" onClick="document.getElementById('entrega_otro_destino').style.display='none'; document.getElementById('entrega_mi_oficina').style.display='block';">Mi oficina</label></div>
           
    <div style="float:left; margin-left:40px;"><input type="radio" id="nuevo_pedido_otro_destino" name="nuevo_pedido_destino" value="otro"><label for="nuevo_pedido_otro_destino" onClick="document.getElementById('entrega_mi_oficina').style.display='none'; document.getElementById('entrega_otro_destino').style.display='block';">Otro destino</label></div>
</div>


<div style="float:left; width:100%; margin-top:20px;">
    <input class="input_buscar" type="text" name="nuevo_pedido_departamento_nombre" id="nuevo_pedido_departamento_nombre" placeholder="Departamento" <?php if($_SESSION["idDepartamento"]!=''){ ?> disabled="disabled" <?php } ?> style="width:521px; float:left;" onKeyDown="if(event.keyCode == 9){ document.getElementById('listado_buscar_departamento').style.display='none'; }" onKeyUp="if(event.keyCode == 8){ nuevoPedidoDepartamento = ''; buscar_departamento(this.value, 'listado_buscar_departamento'); } else { buscar_departamento(this.value, 'listado_buscar_departamento') }" onBlur="if(nuevoPedidoDepartamento==''){ document.getElementById('nuevo_pedido_departamento_nombre').value='';}"/>
    <div onMouseMove="mostrar_title('Departamentos', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:8px; margin-left:10px; cursor:pointer;" onClick="if(departamentoLigado==''){ abrir_departamentos('listado_buscar_departamento'); }"><img src="img/listado.png" width="15" height="13" /></div>
    <div id="listado_buscar_departamento" class="listado_busquedas" style="float:left; width: 541px; margin-top: 30px; max-height: 298px; overflow: auto;"></div>
</div>


<div id="entrega_mi_oficina" style="float:left; width:100%;">
    <div style="float:left; width:100%; margin-top:20px;" id="info_oficina_destinatario"><strong>Destinatario:</strong> <?php echo $_SESSION["forzarRecogidaRemitente"];?></div>
    <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_poblacion"><strong>Población:</strong> <?php echo $_SESSION["forzarRecogidaCodigoPostal"].", ".$_SESSION["forzarRecogidaPoblacion"];?></div>
    <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_direccion"><strong>Dirección:</strong> <?php echo $_SESSION["forzarRecogidaDireccion"];?></div>
    <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_telefono"><strong>Teléfono:</strong> <?php echo $_SESSION["forzarRecogidaTelefono"]." <strong>| Email:</strong> ".$_SESSION["forzarRecogidaEmail"];?></div>
    <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_observaciones"><strong>Observaciones:</strong> <?php echo $_SESSION["forzarRecogidaObservaciones"];?></div>
</div>



<div id="entrega_otro_destino" style="float:left; width:100%; display:none">


    <div style="float:left; width:574px; margin-top:20px;">        
        <input class="input_buscar" type="text" name="nuevo_pedido_buscar_destinatario" id="nuevo_pedido_buscar_destinatario" placeholder="Destinatario" style="width:552px; float:left;" onKeyDown="if(event.keyCode == 9){ document.getElementById('listado_buscar_destinatario').style.display='none'; }" onKeyUp="if(event.keyCode == 13){ document.getElementById('nuevo_pedido_cp_destino').focus(); buscar_destinatario('', 'listado_buscar_destinatario') }else{ buscar_destinatario(this.value, 'listado_buscar_destinatario') }" />
        <div id="listado_buscar_destinatario" class="listado_busquedas" style="float:left; width: 572px; margin-top:30px; max-height: 256px; overflow: auto;"></div>
        
        <input class="input_buscar" type="text" name="nuevo_pedido_cp_destino" id="nuevo_pedido_cp_destino" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyDown="if(event.keyCode == 9){ document.getElementById('listado_formulario_buscar_codigo_postal_destino').style.display='none'; }" onKeyUp="if(event.keyCode == 8){ document.getElementById('nuevo_pedido_poblacion_destino').value = ''; buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_destino') } else if(event.keyCode == 13){ seleccionar_poblacion_intro(this.value, 'listado_formulario_buscar_codigo_postal_destino') }else { buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_destino') }" onBlur="if(document.getElementById('nuevo_pedido_cp_destino').value==''){ document.getElementById('nuevo_pedido_poblacio_destino').value='' }"/>
        <input class="input" type="text" name="nuevo_pedido_poblacion_destino" id="nuevo_pedido_poblacion_destino" placeholder="Población" style="width:368px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly"/>
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="abrir_poblaciones('listado_formulario_buscar_codigo_postal_destino')"><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_formulario_buscar_codigo_postal_destino" class="listado_busquedas" style="float:left; width: 540px; margin-top: 80px; max-height: 204px; overflow: auto;"></div>
        
        <input class="input" type="text" name="nuevo_pedido_direccion_destino" id="nuevo_pedido_direccion_destino" placeholder="Dirección" style="width:552px; float:left; margin-top:20px;" onKeyUp="if(event.keyCode == 13){ document.getElementById('nuevo_pedido_telefono_destino').focus(); }"/>
        
        <input class="input" type="text" name="nuevo_pedido_telefono_destino" id="nuevo_pedido_telefono_destino" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if(event.keyCode == 13){ document.getElementById('nuevo_pedido_movil_destino').focus(); }"/>
        <input class="input" type="text" name="nuevo_pedido_movil_destino" id="nuevo_pedido_movil_destino" placeholder="Móvil" style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if(event.keyCode == 13){ document.getElementById('nuevo_pedido_email_destino').focus(); }"/>
        
        <input class="input" type="text" name="nuevo_pedido_email_destino" id="nuevo_pedido_email_destino" placeholder="Email" style="width:248px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if(event.keyCode == 13){ document.getElementById('nuevo_pedido_observaciones').focus(); }"/>
                            
        <input class="input" type="text" name="nuevo_pedido_observaciones" id="nuevo_pedido_observaciones" placeholder="Observaciones" style="width:552px; float:left; margin-top:20px;"/>
        
    </div>      	
</div>


<div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:20px;">Entrega</div>
    
<div style="float:left; width:100%; margin-top:20px;">  
    <input class="input" type="text" name="nuevo_pedido_referencia" id="nuevo_pedido_referencia" placeholder="Referencia" style="width:253px; float:left;"/>
    
    <div style="float:left; margin-top: 7px; margin-left:20px;"><strong>Fecha de entrega: </strong></div>                                             
    <input class="input_fecha" type="text" name="nueva_salida_fecha" id="nueva_salida_fecha" style="width:100px; float:left; margin-left:10px; margin-bottom: 1px;" value="<?php echo $fechaActual; ?>" onChange="calcular_fecha_prevista();"/>
</div> 

<div style="float:left; width:307px; margin-top: 20px;"><input type="checkbox" name="nueva_salida_followup" id="nueva_salida_followup" autocomplete="nope" <?php if ($followup == 1){ echo "checked"; }?>><label class="label" style="width: 85px; color: rgb(99, 99, 101); display: block;" for="nueva_salida_followup">Follow up</label></div>


<div style="float:left; width:100%; margin-top:20px;">              	                
    <div id="div_tipo_de_servicio" style="float:left; display:block;">
        <select class="select" name="nuevo_pedido_servicio"  id="nuevo_pedido_servicio" style="float:left; width:176px;" onChange="calcular_fecha_prevista();">
            <?php
            for($i=0;$i<count($servicios);$i++)
            {
                ?><option <?php if($servicioPredeterminado==$servicios[$i][0]){?> selected="selected" <?php }?> style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0];?>"><?php echo $servicios[$i][1];?></option><?php
            }
            ?>
        </select> 
    </div>
    
    
    
    
    
    
    <div id="div_horario_especifico" style="float:left; display:none">
        <div style="float:left; border:1px solid #c8c9cb;">
            <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15"></div>
            <input class="solo_numeros" type="text" name="nuevo_pedido_hora_desde" id="nuevo_pedido_hora_desde" maxlength="2" placeholder="HH" onKeyUp="if(this.value.length==2){ document.getElementById('nuevo_pedido_minuto_desde').focus(); }" style="width:19px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
            <div style="float:left; margin-top: 5px;">:</div>
            <input class="solo_numeros" type="text" name="nuevo_pedido_minuto_desde" id="nuevo_pedido_minuto_desde" maxlength="2" placeholder="mm" onKeyUp="if(this.value.length==2){ document.getElementById('nuevo_pedido_hora_hasta').focus(); }" style="width:23px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
        </div>
        
        <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
            
        <div style="float:left; border:1px solid #c8c9cb;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15"></div>
                <input class="solo_numeros" type="text" name="nuevo_pedido_hora_hasta" id="nuevo_pedido_hora_hasta" maxlength="2" placeholder="HH" onKeyUp="if(this.value.length==2){ document.getElementById('nuevo_pedido_minuto_hasta').focus(); }" style="width:19px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
                <div style="float:left; margin-top: 5px;">:</div>
                <input class="solo_numeros" type="text" name="nuevo_pedido_minuto_hasta" id="nuevo_pedido_minuto_hasta" maxlength="2" placeholder="mm" style="width:23px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
         </div>
    </div>
    
    
    
    
    
    
    <div id="boton_horario_especifico" style="float:left; width: 170px; color: rgb(26, 193, 240); margin-top: 7px; cursor:pointer; margin-left:20px;" onClick="document.getElementById('div_tipo_de_servicio').style.display='none'; document.getElementById('boton_horario_especifico').style.display='none'; document.getElementById('div_horario_especifico').style.display='block'; document.getElementById('boton_tipo_servicio').style.display='block'; calcular_fecha_prevista();">Indicar horario especifico</div>
    
    
    <div id="boton_tipo_servicio" style="float:left; width: 170px; color: rgb(26, 193, 240); margin-top: 7px; cursor:pointer; margin-left:20px; display:none" onClick=" document.getElementById('div_horario_especifico').style.display='none'; document.getElementById('boton_tipo_servicio').style.display='none'; document.getElementById('div_tipo_de_servicio').style.display='block'; document.getElementById('boton_horario_especifico').style.display='block'; calcular_fecha_prevista();">Seleccionar tipo de servicio</div>
</div>







<div id="fecha_prevista_entrega" style="float:left; width:100%; margin-top:20px; font-weight:bold; height:16px;"></div>







<div style="float:left; width:100%; margin-top:20px;">          
    <textarea class="input" name="nuevo_pedido_observaciones_pedido" id="nuevo_pedido_observaciones_pedido" style="width:514px; height:50px;" placeholder="Observaciones pedido"></textarea>   
</div> 
            
            
            
            
<div id="confirmar_carrito_contenido" style="float:left; width:100%;"></div>


<button id="boton_nuevo_pedido_finalizar" class="boton" style="float:right; margin-top: 20px; margin-left:20px;" onclick="grabar_pedido(document.getElementById('nuevo_pedido_buscar_destinatario').value, document.getElementById('nuevo_pedido_cp_destino').value, document.getElementById('nuevo_pedido_poblacion_destino').value, document.getElementById('nuevo_pedido_direccion_destino').value, document.getElementById('nuevo_pedido_telefono_destino').value, document.getElementById('nuevo_pedido_movil_destino').value, document.getElementById('nuevo_pedido_email_destino').value, document.getElementById('nuevo_pedido_servicio').value, document.getElementById('nuevo_pedido_observaciones').value, document.getElementById('nuevo_pedido_referencia').value, document.getElementById('nuevo_pedido_mi_oficina').checked, document.getElementById('nueva_salida_fecha').value, document.getElementById('nuevo_pedido_observaciones_pedido').value, document.getElementById('nuevo_pedido_hora_desde').value, document.getElementById('nuevo_pedido_minuto_desde').value, document.getElementById('nuevo_pedido_hora_hasta').value, document.getElementById('nuevo_pedido_minuto_hasta').value, document.getElementById('nueva_salida_followup').checked)">Finalizar pedido</button>

<script>
calcular_fecha_prevista();
cargar_informacion_pedido();
</script>