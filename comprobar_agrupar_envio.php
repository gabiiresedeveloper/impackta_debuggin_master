<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$destinatario = $_POST["destinatario"];
$cpDestino = $_POST["cpDestino"];
$poblacionDestino = $_POST["poblacionDestino"];
$direccionDestino = $_POST["direccionDestino"];
$fecha = $_POST["fecha"];
$servicio = $_POST["servicio"];
$idRuta = $_POST["ruta"];

//IACI-53 Comprobar direccion de origen para poder agrupar.
//Direccion de origen.
$idDireccionOrigen = $_POST["idDireccionOrigen"];

//replace de comillas
$destinatario = str_replace("'", "''", $destinatario);
$poblacionDestino = str_replace("'", "''", $poblacionDestino);
$direccionDestino = str_replace("'", "''", $direccionDestino);


//MODIFICO LA FECHA
$dia = substr($fecha, 0, 2);
$mes = substr($fecha, 3, 2);
$ano = substr($fecha, 6, 4);
$fecha = $ano . "/" . $mes . "/" . $dia;

$respuesta = array();
$num = 0;
$serviciocompleto = "";
$albaran = "";
$subalbaran = "";

$consulta = "SELECT 
				a.albaran, 
				a.subalbaran 
			FROM albaranes a
			JOIN traficolineas tl ON tl.albaran = a.albaran AND tl.subalbaran = a.subalbaran
			JOIN trafico t ON t.idtrafico = tl.idTrafico
			WHERE a.ruta='$idRuta' AND 
				a.anulado='0' AND 
				a.fecha='$fecha' AND 
				a.servicio='$servicio' AND 
				a.destinatario='$destinatario' AND 
				a.codigoPostalDestino='$cpDestino' AND 
				a.poblacionDestino='$poblacionDestino' AND 
				a.direccionDestino='$direccionDestino' AND
				t.idOrigen = $idDireccionOrigen";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
	$albaran = $pos[0];
	$subalbaran = $pos[1];
	$serviciocompleto = $albaran . $subalbaran;
	array_push($respuesta, true);
	array_push($respuesta, $serviciocompleto);
	$num = $num + 1;
}

if ($num != 1) {
	$respuesta = array();
	array_push($respuesta, false);
}

echo json_encode($respuesta);
