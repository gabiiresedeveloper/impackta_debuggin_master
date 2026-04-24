<?php
include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
	exit();
}


$idCliente = $_SESSION["idCliente"];

$recogida = $_POST["recogida"];


$respuesta = array();


$consulta="SELECT c.nombre, c.email, r.destinatario, r.emailDestino, r.transmitido, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, r.direccionOrigen, r.codigoPostalDestino, r.poblacionDestino, r.direccionDestino, r.paisOrigen, r.paisDestino, 
r.telefonoOrigen, r.observacionesRecogida, r.emailOrigen, r.personaContacto, r.telefonoDestino, r.movilDestino, r.observacionesEnvio, r.emailDestino, 
r.referencia, r.codigoDepartamento, r.servicio, r.peso, r.bultos, 
r.rembolso, r.retorno, r.sabado, r.albaranCliente, 
r.avisoSMS, r.avisoEmailDestino, r.avisoEmailOrigen, 
r.centrocoste, r.aOrigen, r.aDestino   
FROM clientes c 
JOIN recogidas r ON c.idCliente=r.idCliente 
WHERE idRecogida='$recogida'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{			
	array_push($respuesta, $pos[0]);
	array_push($respuesta, $pos[1]);
	
	array_push($respuesta, $pos[2]); //destinatario
	array_push($respuesta, $pos[3]); //email destino
	array_push($respuesta, $pos[4]); //transmitido
	array_push($respuesta, $pos[5]); //remitente
	array_push($respuesta, $pos[6]); //cp origen
	array_push($respuesta, $pos[7]); //poblacion origen
	array_push($respuesta, $pos[8]); //direccion origen
	array_push($respuesta, $pos[9]); //cp destino
	array_push($respuesta, $pos[10]); //poblacion destino
	array_push($respuesta, $pos[11]); //direccion destino
	
	array_push($respuesta, $pos[12]); //pais origen
	array_push($respuesta, $pos[13]); //pais destino
	
	
	array_push($respuesta, $pos[14]); //telefono origen
	array_push($respuesta, $pos[15]); //observaciones recogida
	array_push($respuesta, $pos[16]); //email origen
	array_push($respuesta, $pos[17]); //persona contacto
	
	
	array_push($respuesta, $pos[18]); //telefono destino
	array_push($respuesta, $pos[19]); //movil destino
	array_push($respuesta, $pos[20]); //observaciones envio
	array_push($respuesta, $pos[21]); //email destino
	
	
	array_push($respuesta, $pos[22]); //referencia
	array_push($respuesta, $pos[23]); //departamento
	array_push($respuesta, $pos[24]); //servicio
	array_push($respuesta, $pos[25]); //peso
	array_push($respuesta, $pos[26]); //bultos
	
	
	array_push($respuesta, $pos[27]); //reembolso
	array_push($respuesta, $pos[28]); //retorno
	array_push($respuesta, $pos[29]); //sabado
	array_push($respuesta, $pos[30]); //albaran cliente
	
	array_push($respuesta, $pos[31]); //aviso sms
	array_push($respuesta, $pos[32]); //aviso email destino
	array_push($respuesta, $pos[33]); //aviso email origen

	
	array_push($respuesta, $pos[34]); //centro de coste
		
	
	$tags = array();
	
	$consulta="SELECT rt.idEtiqueta, ce.nombre, ce.color FROM recogidastags rt JOIN clientesetiquetas ce ON ce.idEtiqueta=rt.idEtiqueta WHERE rt.idRecogida='$recogida'";
	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{	
		$tag = array();
		
		array_push($tag, $pos[0]);
		array_push($tag, $pos[1]);
		array_push($tag, $pos[2]);
		
		array_push($tags, $tag);
	}
	
	
	array_push($respuesta, $tags); //tags
	
	
	
	
}


echo json_encode($respuesta);
?>