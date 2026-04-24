<?php
require('mailing/MailinV3.php');
$albaran = $_GET["albaran"];
$mailin = new Mailin();
$data = array("to" => array("cliente@impackta.com" => "cliente"),
    "from" => array("informacion@impackta.net", "Impackta envio ruta 5 ANULADO"),
    "subject" => "Envio ruta 5 ANULADO",
    "text" => "Hola el ALBARAN<br/>" . $albaran . "</br> es de ruta 5 y a sido ANULADO por el cliente.",
    "html" => "Hola el ALBARAN<br/>" . $albaran . "</br> es de ruta 5 y a sido ANULADO por el cliente.",
    "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "Envio ruta 5 anulado"),
);
$mailin->send_email($data);