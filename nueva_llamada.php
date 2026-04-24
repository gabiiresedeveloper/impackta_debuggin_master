<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"])) {
    exit();
}

$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];
$horario = $_POST["horario"];
$observaciones = $_POST["observaciones"];
$servicio = $_POST["servicio"];
$fecha = $_POST["fecha"];
$dia = substr($fecha, 0, 2);
$mes = substr($fecha, 3, 2);
$ano = substr($fecha, 6, 4);
$fecha = $ano . "/" . $mes . "/" . $dia;
$fechaActual = date("Y/m/d");
$int = $_POST["internacional"];
$idDireccionOrigen = $_POST["idOrigen"];
$respuesta = array();
$resp = false;
$error = "";

//prevenimos envios con fechas anteriores a hoy
if ($fechaActual > $fecha) {
    $fecha = $fechaActual;
}

if ($idDireccionOrigen != 0) {
    $consulta = 'SELECT DATE_FORMAT(NOW(), "%H"), DATE_FORMAT(NOW(), "%d/%m/%Y")';
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $horaActual = $pos[0];
        $diaActual = substr($pos[1], 0, 2);
        $mesActual = substr($pos[1], 3, 2);
        $anoActual = substr($pos[1], 6, 4);
        $fechaActual = $anoActual . "/" . $mesActual . "/" . $diaActual;
        $horas = explode(" ", $horario);
        $horaPeticion = explode(":", $horas[0]);

        if (($horaActual < $horaPeticion[0] && $fecha == $fechaActual) || (($ano > $anoActual) || ($ano == $anoActual && $mes > $mesActual) || ($ano == $anoActual && $mes == $mesActual && $dia > $diaActual))) {
            $idTrafico = 1;

            $consulta = "SELECT MAX(idTrafico) FROM trafico";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $idTrafico = $pos[0];
                $idTrafico = $idTrafico + 1;
            }

            if ($int == "true") {
                $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen) VALUES('$idTrafico', (SELECT idTraficoTipo FROM serviciosinternacional WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$horas[0]', '$horas[1]', '$idDireccionOrigen')";
            } else {
                $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen) VALUES('$idTrafico', (SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$horas[0]', '$horas[1]', '$idDireccionOrigen')";
            }

            $result = mysqli_query($link, $consulta);
            $resp = true;
        } else {
            $error = "La hora indicada es anterior a la actual";
        }
    } else {
        $error = "Error comprobando hora de recogida";
    }
}


array_push($respuesta, $resp);
array_push($respuesta, $error);

echo json_encode($respuesta);
