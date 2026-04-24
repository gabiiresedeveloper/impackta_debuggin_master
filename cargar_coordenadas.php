<?php

include('connect.php');

//Si no hay sesion iniciada, redirigimos.
if(!isset($_SESSION["idUsuario"])) {
	header("Location: index.php");
}

if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$remitente = $_POST["remitente"];
$cpOrigen = $_POST["cpOrigen"];
$poblacionOrigen = $_POST["poblacionOrigen"];
$direccionOrigen = $_POST["direccionOrigen"];
$destinatario = $_POST["destinatario"];
$cpDestino = $_POST["cpDestino"];
$poblacionDestino = $_POST["poblacionDestino"];
$direccionDestino = $_POST["direccionDestino"];

$remitente = str_replace("'", "''", $remitente);
$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
$direccionOrigen = str_replace("'", "''", $direccionOrigen);
$destinatario = str_replace("'", "''", $destinatario);
$poblacionDestino = str_replace("'", "''", $poblacionDestino);
$direccionDestino = str_replace("'", "''", $direccionDestino);

$coordenadas = array();

$cordOrigen = capturar_coordenadas_origen($idCliente, $remitente, $cpOrigen, $poblacionOrigen, $direccionOrigen);

if ($cordOrigen[0] == false){
	$cordOrigen = capturar_coordenadas_destino($idCliente, $remitente, $cpOrigen, $poblacionOrigen, $direccionOrigen);
}

$cordDestino = capturar_coordenadas_origen($idCliente, $destinatario, $cpDestino, $poblacionDestino, $direccionDestino);

if ($cordDestino[0] == false){
	$cordDestino = capturar_coordenadas_destino($idCliente, $destinatario, $cpDestino, $poblacionDestino, $direccionDestino);
}

array_push($coordenadas, $cordOrigen);
array_push($coordenadas, $cordDestino);

echo json_encode($coordenadas);

function capturar_coordenadas_origen($cliente, $rem, $cp, $pob, $dir)
{

	include('connect.php');

	$consulta = "SELECT latitud, longitud FROM direccioneshabitualesorigen WHERE idCliente='$cliente' AND remitente='$rem' AND codigoPostal='$cp' AND poblacion='$pob' AND direccion='$dir'";
	$resultDir = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_row($resultDir)) {
		$cord = array();

		if ($pos[0] == "" || $pos[1] == "") {
			array_push($cord, false);
			array_push($cord, true);//si esta true actuliza coordenadas
		} else {
			array_push($cord, true);
			array_push($cord, $pos[0]);
			array_push($cord, $pos[1]);
			array_push($cord, "ROOFTOP");
		}
	} else {
		$cord = array();
		array_push($cord, false);
		array_push($cord, false); //si esta false no actuliza coordenadas
	}

	return $cord;
}

function capturar_coordenadas_destino($cliente, $des, $cp, $pob, $dir)
{
	include('connect.php');

	$consulta = "SELECT latitud, longitud FROM direccioneshabituales WHERE idCliente='$cliente' AND destinatario='$des' AND codigoPostal='$cp' AND poblacion='$pob' AND direccion='$dir'";
	$resultDir = mysqli_query($link, $consulta);

	if ($pos = mysqli_fetch_row($resultDir)) {
		$cord = array();

		if ($pos[0] == "" || $pos[1] == "") {
			array_push($cord, false);
			array_push($cord, true);//si esta true actuliza coordenadas
		} else {
			array_push($cord, true);
			array_push($cord, $pos[0]);
			array_push($cord, $pos[1]);
			array_push($cord, "ROOFTOP");
		}
	} else {
		$cord = array();
		array_push($cord, false);
		array_push($cord, false); //si esta false no actuliza coordenadas
	}
	return $cord;
}
