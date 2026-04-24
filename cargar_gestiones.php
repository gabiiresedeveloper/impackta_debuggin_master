<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"])) {
	exit();
}

//cogemos parametros de entrada, para hacer la query
$mirarFecha = $_POST["mirarFecha"];
$mirarRevisar = $_POST["mirarRevisar"]; //no hacemos nada con este.
$mirarResponder = $_POST["mirarResponder"]; //no hacemos nada con este.
$mirarArchivados = $_POST["mirarArchivados"];
$desde = $_POST["desde"];
$hasta = $_POST["hasta"];

$idUsuario = $_SESSION["idUsuario"];
$gestiones = array();
$fecha = date('Y-m-j');
$nuevafecha = strtotime('+1 day', strtotime($fecha));
$fechaAyer = date('d/m/Y', $nuevafecha);
$fechaHoy = date('d/m/Y');
$guidAnterior;
$primeraVez = true;
//consulto los mensajes
//FIX AC-109 agregamos query para saber si existen registros de ATC

// NEW QUERY 

$consulta = "SELECT gi.idMensaje , gi.serviciocompleto, gi.idrecogida,
(SELECT fecha_registro FROM gestion_incidencias WHERE serviciocompleto=gi.serviciocompleto ORDER BY fecha_registro DESC LIMIT 1) as fecha_registro, 
if((SELECT fecha_lectura from gestion_incidencias where serviciocompleto = gi.serviciocompleto and tipo = 'ATC' order by idMensaje desc limit 1) is not null, 'S', IF((SELECT COUNT(*) FROM gestion_incidencias WHERE serviciocompleto = gi.serviciocompleto AND tipo='ATC')=0,'S', 'N')) as leido,
(SELECT archivado FROM gestion_incidencias WHERE serviciocompleto=gi.serviciocompleto ORDER BY fecha_registro DESC LIMIT 1) as archivado, 
(SELECT tipo FROM gestion_incidencias WHERE serviciocompleto=gi.serviciocompleto ORDER BY fecha_registro DESC LIMIT 1) as tipo,
a.referencia, a.destinatario, a.codigopostaldestino, a.poblaciondestino, a.direcciondestino, a.telefonodestino, a.movildestino, a.emaildestino, a.remitente, a.codigopostalorigen, a.poblacionorigen, a.direccionorigen, a.telefonoorigen, null, a.emailorigen, a.fecha,
e.nombreParaCliente,
e.color
from gestion_incidencias gi 
JOIN albaranes a ON a.serviciocompleto=gi.serviciocompleto
JOIN estados e ON e.idEstado=a.ultimoEstado
WHERE (gi.idUsuario = '$idUsuario' OR a.serviciocompleto IN (
(SELECT al.serviciocompleto FROM albaranes al JOIN gestion_incidencias gin ON al.serviciocompleto=gin.serviciocompleto 
WHERE al.idCliente='" . $_SESSION["idCliente"] . "' AND al.serviciocompleto NOT IN (SELECT serviciocompleto FROM gestion_incidencias WHERE serviciocompleto=al.serviciocompleto AND tipo='CLIENTE')))
)";

if ($mirarFecha != "false") {
	$fechaDesde = explode("/", $desde)[2] . "-" . explode("/", $desde)[1] . "-" . explode("/", $desde)[0];
	$fechaHasta = explode("/", $hasta)[2] . "-" . explode("/", $hasta)[1] . "-" . explode("/", $hasta)[0];
	$consulta .= " AND a.fecha BETWEEN '$fechaDesde' AND '$fechaHasta' ";
}

if ($mirarArchivados == "false") {
	$consulta .= " AND archivado = 0 ";
} else {
	$consulta .= " AND archivado = 1 ";
}

$consulta .= " AND gi.idrecogida IS NULL ";

$consulta .= "GROUP by gi.serviciocompleto";



$consulta .= " UNION

SELECT gi.idMensaje , gi.serviciocompleto, gi.idrecogida,
(SELECT fecha_registro FROM gestion_incidencias WHERE idRecogida=gi.idRecogida ORDER BY fecha_registro DESC LIMIT 1) as fecha_registro, 
if((SELECT fecha_lectura from gestion_incidencias where idRecogida=gi.idRecogida and tipo = 'ATC' order by idMensaje desc limit 1) is not null, 'S', IF((SELECT COUNT(*) FROM gestion_incidencias WHERE idrecogida = gi.idrecogida AND tipo='ATC')=0,'S', 'N')) as leido,
(SELECT archivado FROM gestion_incidencias WHERE idRecogida=gi.idRecogida ORDER BY fecha_registro DESC LIMIT 1) as archivado,
(SELECT tipo FROM gestion_incidencias WHERE idRecogida=gi.idRecogida ORDER BY fecha_registro DESC LIMIT 1) as tipo,
r.referencia, r.remitente, r.codigopostalorigen, r.poblacionorigen, r.direccionorigen, r.telefonoorigen, null, r.emailorigen, r.destinatario, r.codigopostaldestino, r.poblaciondestino, r.direcciondestino, r.telefonodestino, r.movildestino, r.emaildestino, r.fecha,
'Solicitada',
'#ea7777'
from gestion_incidencias gi 
JOIN recogidas r ON r.idRecogida=gi.idRecogida
WHERE (gi.idUsuario = '$idUsuario' OR r.idRecogida IN (
(SELECT re.idRecogida FROM recogidas re JOIN gestion_incidencias gin ON re.idRecogida=gin.idRecogida
WHERE re.idCliente='" . $_SESSION["idCliente"] . "' AND re.idRecogida NOT IN (SELECT idRecogida FROM gestion_incidencias WHERE idRecogida=re.idRecogida AND tipo='CLIENTE')))
)";

if ($mirarFecha != "false") {
	$fechaDesde = explode("/", $desde)[2] . "-" . explode("/", $desde)[1] . "-" . explode("/", $desde)[0];
	$fechaHasta = explode("/", $hasta)[2] . "-" . explode("/", $hasta)[1] . "-" . explode("/", $hasta)[0];
	$consulta .= " AND r.fecha BETWEEN '$fechaDesde' AND '$fechaHasta' ";
}

if ($mirarArchivados == "false") {
	$consulta .= " AND archivado = 0 ";
} else {
	$consulta .= " AND archivado = 1 ";
}

$consulta .= "GROUP by r.idRecogida ORDER BY fecha_registro DESC";

//echo json_encode($consulta); die;
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir)) {

	//creacion nuevo array
	$gestion = array();

	$guid = $pos[1];
	$tipoGestion = "ALB";

	if ($guid == NULL || $guid == "") {
		$guid = $pos[2];
		$tipoGestion = "REC";
	} else {
		// Si obtenemos un envío que tiene tambien idRecogida lo mostraremos como recogida.
		if ($pos[2] != null) {
			$guid = $pos[2];
			$tipoGestion = "REC";
		}
	}

	$dia = substr($pos[3], 8, 2);
	$mes = substr($pos[3], 5, 2);
	$ano = substr($pos[3], 0, 4);
	$hora = explode(" ", $pos[3])[1];

	$fecha = $dia . "/" . $mes . "/" . $ano;
	$archivado = $pos[5];
	$ultimoTipo = $pos[6];

	if ($fecha == $fechaHoy) {
		$fecha = "";
		$hora = $hora . " h";
	} elseif ($fecha == $fechaAyer) {
		$fecha = "Ayer";
	}
	$leido = $pos[4];
	$referencia = $pos[7];
	$destRem = $pos[8];
	$cp = $pos[9];
	$poblacion = $pos[10];
	$direccion = $pos[11];
	$telefono = $pos[12];
	$movil = $pos[13];
	$email = $pos[14];

	$remDest = $pos[15];
	$cpRemDest = $pos[16];
	$poblacionRemDest = $pos[17];
	$direccionRemDest = $pos[18];
	$telefonoRemDest = $pos[19];
	$movilRemDest = $pos[20];
	$emailRemDest = $pos[21];
	$fechaSalida = $pos[22];
	$estadoParaCliente = $pos[23];
	$color = $pos[24];


	$datos = array("fecha" => $fecha . " " . $hora, "leido" => $leido, "guid" => $guid, "tipo" => $tipoGestion, "referencia" => $referencia, "destRem" => $destRem, "cp" => $cp, "poblacion" => $poblacion, "archivado" => $archivado, "direccion" => $direccion, "telefono" => $telefono, "email" => $email, "ultimoTipo" => $ultimoTipo, "movil" => $movil, "remDest" => $remDest, "cpRemDest" => $cpRemDest, "poblacionRemDest" => $poblacionRemDest, "direccionRemDest" => $direccionRemDest, "telefonoRemDest" => $telefonoRemDest, "movilRemDest" => $movilRemDest, "emailRemDest" => $emailRemDest, "fechaSalida" => $fechaSalida, "estadoParaCliente" => $estadoParaCliente, "color" => $color);


	//FIX AC-109 agregamos nuevo parametro
	array_push($gestiones, $datos);
}

echo json_encode($gestiones);
