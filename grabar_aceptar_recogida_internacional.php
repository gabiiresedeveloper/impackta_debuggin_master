<?php

include('connect.php');
require('mailing/MailinV3.php');

if (!isset($_POST["fecha"]) || !isset($_POST["horaDesde"]) || !isset($_POST["minutoDesde"]) || !isset($_POST["horaHasta"]) || !isset($_POST["minutoHasta"]) || !isset($_POST["cotizacion"]) || !isset($_POST["recogida"])) {
    $respuesta = array();
    $actualizado = false;
    array_push($respuesta, $actualizado);
    echo json_encode($respuesta);
} else {
    $fecha = $_POST["fecha"];
    $horaDesde = $_POST["horaDesde"];
    $minutoDesde = $_POST["minutoDesde"];
    $horaHasta = $_POST["horaHasta"];
    $minutoHasta = $_POST["minutoHasta"];
    $cotizacion = $_POST["cotizacion"];
    $recogida = $_POST["recogida"];
    $ruta = $_POST["ruta"];
    $dia = substr($fecha, 0, 2);
    $mes = substr($fecha, 3, 2);
    $ano = substr($fecha, 6, 4);
    $fecha = $ano . "/" . $mes . "/" . $dia;
    $desde = $horaDesde . ":" . $minutoDesde;
    $hasta = $horaHasta . ":" . $minutoHasta;
    $respuesta = array();
    $actualizado = false;

    $aOrigen = "PLWYS";
    $aDestino = "PLWYS";

    if ($ruta == "7") {
        $aOrigen = "RAPID";
        $aDestino = "RAPID";
    } else if ($ruta == "5") {
        $aOrigen = "MBXES";
        $aDestino = "MBXES";
    }

    $consulta5 = "UPDATE recogidas SET anulado = '0', inactivo = '0', fecha='$fecha', fechaRegistro = NOW(), fechaSolicitud=NOW(), horaMinima='$desde', horaMaxima='$hasta', ruta='$ruta', aOrigen='$aOrigen', aDestino='$aDestino' WHERE idRecogida='$recogida'";
    $resultDir5 = mysqli_query($link, $consulta5);

    $email = "cliente@impackta.com";
    $destinatario = "Cliente impackta";

    $mailin = new Mailin();

    $data = array(
        "to" => array($email => $destinatario),
        "from" => array("informacion@impackta.net", "Impackta"),
        "subject" => "Nueva recogida internacional " . $recogida,
        "text" => "El departamento comercial ha aceptado una recogida internacional, recuerda grabar el envio en impackta y la recogida en el proveedor.<br/>Recogida: " . $recogida . "<br/>Cotizacion: " . $cotizacion . "€<br/>Ruta: " . $ruta,
        "html" => "El departamento comercial ha aceptado una recogida internacional, recuerda grabar el envio en impackta y la recogida en el proveedor.<br/>Recogida: " . $recogida . "<br/>Cotizacion: " . $cotizacion . "€<br/>Ruta: " . $ruta,
        "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "recogida_aprobacion_int"),
    );

    $mailin->send_email($data);
    $actualizado = true;
    array_push($respuesta, $actualizado);
    echo json_encode($respuesta);
}
