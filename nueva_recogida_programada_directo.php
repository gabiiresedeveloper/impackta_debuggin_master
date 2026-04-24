<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];
$horario = $_POST["horario"];
$observaciones = $_POST["observaciones"];
$idDireccionOrigen = $_POST["idOrigen"];
$respuesta = array();
$resp = false;
$error = "";
$horas = explode("-", $horario);
$fecha = date("Y/m/d");

$consulta = "SELECT idTrafico FROM trafico WHERE idTraficoTipo='DIRECTO' AND idOrigen='$idDireccionOrigen' AND fecha='$fecha' AND (estado='Sin Asignar' || estado='Asignado' || estado='Incidencia')";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $error = "Ya tiene una recogida creada para el origen seleccionado";
} else {
    $consulta = 'SELECT DATE_FORMAT(NOW(), "%H")';
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $horaActual = $pos[0];
        $horaPeticion = explode(":", $horas[1]);

        if ($horaActual < $horaPeticion[0]) {
            $idTrafico = 1;

            $consulta = "SELECT MAX(idTrafico) FROM trafico";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $idTrafico = $pos[0];
                $idTrafico = $idTrafico + 1;
            }

            $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen) VALUES('$idTrafico', 'DIRECTO', '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$horas[1]', '$horas[2]', '$idDireccionOrigen')";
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
?>