<?php

include('connect.php');
require('mailing/MailinV3.php');
$idCliente = $_SESSION["idCliente"];
$asunto = "";
$cuerpo = "";
$asunto = "Atencion! Incoterm del cliente ". $idCliente . " " . date("d-m-Y H:i:s");
$cuerpo = '<h3>Buenos Dias!</h3><p>El cliente: ' . $idCliente . ' ha intendo grabar un envio con INCOTERM</p>';

$mailin = new Mailin();
//$destinatarios["susana.llorente@impackta.com"] = "Susana Llorente";
//$destinatarios["paleteria@impackta.com"] = "Paleteria";
$destinatarios["cliente@impackta.com"] = "Clientes";

$data = array("to" => $destinatarios,
    "from" => array("informacion@impackta.net", $asunto),
    "subject" => $asunto,
    "text" => $cuerpo,
    "html" => $cuerpo,
    "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => $asunto),
);
$mailin->send_email($data);
