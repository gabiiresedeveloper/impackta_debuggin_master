<?php

include('connect.php');


$alb = $_GET["alb"];


$consultaUID = "SELECT m.guid FROM `matchingalbruta` m WHERE m.`albmyimpackta` = '" . $alb . "';";
$result = mysqli_query($link, $consultaUID);
if ($pos = mysqli_fetch_array($result)) {
    $guid = $pos[0];
}

$consultaImpr = "select imprimirpdf from clientes where idcliente = (select idcliente from albaranes where serviciocompleto = '" . $alb . "');";
$result = mysqli_query($link, $consultaImpr);
if ($pos = mysqli_fetch_array($result)) {
    $impresora = $pos[0];
}

if ($impresora == "S") {
    $tipo = "PDF";
} else {
    $tipo = "EPL";
}

//AC-23/AC-38
if(isset($_GET["mode"])){
    $tipo = $_GET["mode"];
}

$URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

$XML = '<?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                <soap12:Body>
                <EtiquetaEnvio xmlns="http://www.asmred.com/">
                <codigo>' . $guid . '</codigo>
                <tipoEtiqueta>' . $tipo . '</tipoEtiqueta>
                </EtiquetaEnvio>
                </soap12:Body>
                </soap12:Envelope>';
//var_dump($XML);

$ch = curl_init();

curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
curl_setopt($ch, CURLOPT_HEADER, FALSE);
curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
curl_setopt($ch, CURLOPT_URL, $URL);
curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
curl_setopt($ch, CURLOPT_HTTPHEADER, Array("Content-Type: text/xml; charset=UTF-8"));


$postResult = curl_exec($ch);
//var_dump($postResult);

$result = strpos($postResult, '<base64Binary>');
//var_dump($result);


$xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
$xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
$arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

//header("Content-type: application/octet");  
if($tipo == "EPL"){
    header("Content-Disposition: attachment; filename=\"$alb.tle\"");

}else{
  header("Content-Disposition: attachment; filename=\"$alb.pdf\""); 
}

echo base64_decode($arr[0]);
?>
 