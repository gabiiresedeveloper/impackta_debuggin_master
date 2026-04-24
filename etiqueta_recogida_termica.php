<?php

include('connect.php');


$albaranRecogida = $_GET["recogida"];
$idRecogida = $_GET["idrecogida"];

//PRFP-35
//para poder imprimr etiquetas del WS
$procedencia = "normal";
$masivo = false;

if (isset($_GET["masivo"])) {
    $masivo = true;
}

if (isset($_GET["procedencia"])) {
    $procedencia = $_GET["procedencia"];
}

//solo cuando viene de una impresion masiva
if ($masivo == true) {
    //convertimos el string en array.
    $arrayRecogidas = json_decode($albaranRecogida);
    $resultado = "";
    for ($i = 0; $i < count($arrayRecogidas); $i++) {
        //IACI-28 (etiquetas ruta 5)
        //Por defecto ponermos ruta 6, que es lo mas normal de momento.
        $idRuta = 6;
        //vemos que ruta pertenece la recogida
        $sql = "SELECT r.ruta from recogidas r where r.albaranRecogida = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $arrayRecogidas[$i]);
        $sentencia->execute();
        $sentencia->bind_result($idRuta);
        $sentencia->fetch();
        $sentencia->close();

        //IACI-28
        //No exisitia para la ruta 4, PALLETWAYS
        if (intval($idRuta) == 4) {

            $sql = "select
                    r.destinatario,
                    r.direccionDestino,
                    r.codigoPostalDestino,
                    r.poblacionDestino,
                    r.telefonoDestino,
                    r.fecha,
                    r.remitente,
                    r.direccionOrigen,
                    r.codigoPostalOrigen,
                    r.poblacionOrigen,
                    r.idCliente,
                    r.observacionesRecogida,
                    r.bultos,
                    r.idRecogida
                from
                    recogidas r
                    where r.albaranRecogida = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $arrayRecogidas[$i]);
            $sentencia->execute();
            $sentencia->bind_result($destinatario, $direccionDestino, $codigoPostalDestino, $poblacionDestino, $telefonoDestino, $fechaAlbaran, $remitente, $direccionOrigen, $codigoPostalOrigen, $poblacionOrigen, $idCliente, $observaciones, $bultos);
            $sentencia->fetch();
            $sentencia->close();

            for ($a = 1; $a <= $bultos; $a++) {
                $texto = "^XA^BY3" . "\r\n";
                $texto .= "^CI28" . "\r\n";
                $texto .= "^LL900" . "\r\n";
                $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
                $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 40) . "^FS" . "\r\n";
                $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 40, strlen($direccionDestino)) . "^FS" . "\r\n";
                $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
                $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
                $texto .= "^FO10,160^AQN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
                $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
                $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
                $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";

                if (strlen($observaciones) > 43) {
                    $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";

                    if (strlen($observaciones) > 86) {
                        $texto .= "^FO300,430^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                    } else {
                        $texto .= "^FO300,450^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                    }
                } else {
                    $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
                }

                $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO40,685^AUN,150,100^FDNACIONAL PALET^FS" . "\r\n";
                $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
                $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO10,905^ADN,1,1^FD Recogida^FS" . "\r\n";
                $texto .= "^FO125,895^ASN,1,1^FD" . $idRecogida . "^FS" . "\r\n";
                $texto .= "^XZ" . "\r\n";
                $resultado .= $texto;
            }
        } else if (intval($idRuta) == 5) {
            //Para la ruta 5 MAILBOXES

            $sql = "select
                    r.destinatario,
                    r.direccionDestino,
                    r.codigoPostalDestino,
                    r.poblacionDestino,
                    r.telefonoDestino,
                    r.fecha,
                    r.remitente,
                    r.direccionOrigen,
                    r.codigoPostalOrigen,
                    r.poblacionOrigen,
                    r.idCliente,
                    r.observacionesRecogida,
                    r.bultos,
                    r.idRecogida
                from
                    recogidas r
                    where r.albaranRecogida = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $arrayRecogidas[$i]);
            $sentencia->execute();
            $sentencia->bind_result($destinatario, $direccionDestino, $codigoPostalDestino, $poblacionDestino, $telefonoDestino, $fechaAlbaran, $remitente, $direccionOrigen, $codigoPostalOrigen, $poblacionOrigen, $idCliente, $observaciones, $bultos, $idRecogida);
            $sentencia->fetch();
            $sentencia->close();

            for ($a = 1; $a <= $bultos; $a++) {
                $texto = "^XA^BY3" . "\r\n";
                $texto .= "^CI28" . "\r\n";
                $texto .= "^LL900" . "\r\n";
                $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
                $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
                $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 40) . "^FS" . "\r\n";
                $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 40, strlen($direccionDestino)) . "^FS" . "\r\n";
                $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
                $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
                $texto .= "^FO10,160^AQN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
                $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
                $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
                $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";

                if (strlen($observaciones) > 43) {
                    $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";

                    if (strlen($observaciones) > 86) {
                        $texto .= "^FO300,430^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                    } else {
                        $texto .= "^FO300,450^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                    }
                } else {
                    $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
                }
                $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO40,685^AUN,150,100^FDGLOBAL INT.^FS" . "\r\n";
                $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
                $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO10,905^ADN,1,1^FD Recogida^FS" . "\r\n";
                $texto .= "^FO125,895^ASN,1,1^FD" . $idRecogida . "^FS" . "\r\n";
                $texto .= "^XZ" . "\r\n";
                $resultado .= $texto;
            }
        } else if (intval($idRuta) == 6) {
            $textoEtiquetas = "";

            if ($procedencia == "ecommerce") {
                //calculamos la idrecogida de gls.
                $sql = "SELECT r.albaranRecogida from recogidas_ecommerce re join recogidas r on re.idRecogida = r.idRecogida  where re.idEcommerce = ?";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('s', $albaranRecogida[$i]);
                $sentencia->execute();
                $sentencia->bind_result($idRecogidaGLS);
                $sentencia->fetch();
                $sentencia->close();
            }

            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
            $XML = '<?xml version="1.0" encoding="utf-8"?>
                        <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                        <soap12:Body>
                        <EtiquetaEnvio xmlns="http://www.asmred.com/">
                        <codigo>' . $idRecogidaGLS . '</codigo>
                        <tipoEtiqueta>EPL</tipoEtiqueta>
                        </EtiquetaEnvio>
                        </soap12:Body>
                        </soap12:Envelope>';

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
            curl_setopt($ch, CURLOPT_URL, $URL);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

            $postResult = curl_exec($ch);
            $result = strpos($postResult, '<base64Binary>');

            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

            //acumulamos las etiquetas.   
            $textoEtiquetas =  $arr[0] . "\n";
            $resultado .= base64_decode($textoEtiquetas);
        }
    }
    $nombre = date("YmdHis");
    header("Content-Disposition: attachment; filename=\"$nombre.tle\"");
} else {
    $idRuta = "";
    //IACI-28 (etiquetas ruta 5)
    //Por defecto ponermos ruta 6, que es lo mas normal de momento.
    $idRuta = 6;
    //vemos que ruta pertenece la recogida
    $sql = "SELECT r.ruta from recogidas r where r.albaranRecogida = ?";
    $sentencia = $link->prepare($sql);
    $sentencia->bind_param('s', $albaranRecogida);
    $sentencia->execute();
    $sentencia->bind_result($ruta);
    $idRuta = $ruta;
    if ($idRuta == null) {
        $idRuta = 6;
    }
    $sentencia->fetch();
    $sentencia->close();

    //IACI-28
    //No exisitia para la ruta 4, PALLETWAYS
    if (intval($idRuta) == 4) {
        $resultado = "";

        $sql = "select
                    r.destinatario,
                    r.direccionDestino,
                    r.codigoPostalDestino,
                    r.poblacionDestino,
                    r.telefonoDestino,
                    r.fecha,
                    r.remitente,
                    r.direccionOrigen,
                    r.codigoPostalOrigen,
                    r.poblacionOrigen,
                    r.idCliente,
                    r.observacionesRecogida,
                    r.bultos,
                    r.idRecogida
                from
                    recogidas r
                    where r.albaranRecogida = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaranRecogida);
        $sentencia->execute();
        $sentencia->bind_result($destinatario, $direccionDestino, $codigoPostalDestino, $poblacionDestino, $telefonoDestino, $fechaAlbaran, $remitente, $direccionOrigen, $codigoPostalOrigen, $poblacionOrigen, $idCliente, $observaciones, $bultos, $idRecogida);
        $sentencia->fetch();
        $sentencia->close();

        for ($a = 1; $a <= $bultos; $a++) {
            $texto = "^XA^BY3" . "\r\n";
            $texto .= "^CI28" . "\r\n";
            $texto .= "^LL900" . "\r\n";
            $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
            $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
            $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
            $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 40) . "^FS" . "\r\n";
            $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 40, strlen($direccionDestino)) . "^FS" . "\r\n";
            $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
            $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
            $texto .= "^FO10,160^AQN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
            $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
            $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
            $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
            $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
            $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
            $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";

            if (strlen($observaciones) > 43) {
                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";

                if (strlen($observaciones) > 86) {
                    $texto .= "^FO300,430^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                } else {
                    $texto .= "^FO300,450^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                }
            } else {
                $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
            }

            $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO40,685^AUN,150,100^FDNACIONAL PALET^FS" . "\r\n";
            $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
            $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO10,905^ADN,1,1^FD Recogida^FS" . "\r\n";
            $texto .= "^FO125,895^ASN,1,1^FD" . $idRecogida . "^FS" . "\r\n";
            $texto .= "^XZ" . "\r\n";
            $resultado .= $texto;
        }
        if ($resultado != "" && $resultado != NULL) {
            header("Content-Disposition: attachment; filename=\"$albaranRecogida.tle\"");
            echo $resultado;
        } else {
            header("Content-Disposition: attachment; filename=\"sin albaran.txt\"");
            echo "Etiqueta aun no disponible.";
        }
    } else if (intval($idRuta) == 5) {
        //Para la ruta 5 MAILBOXES
        $resultado = "";

        $sql = "select
                    r.destinatario,
                    r.direccionDestino,
                    r.codigoPostalDestino,
                    r.poblacionDestino,
                    r.telefonoDestino,
                    r.fecha,
                    r.remitente,
                    r.direccionOrigen,
                    r.codigoPostalOrigen,
                    r.poblacionOrigen,
                    r.idCliente,
                    r.observacionesRecogida,
                    r.bultos,
                    r.idRecogida
                from
                    recogidas r
                    where r.albaranRecogida = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaranRecogida);
        $sentencia->execute();
        $sentencia->bind_result($destinatario, $direccionDestino, $codigoPostalDestino, $poblacionDestino, $telefonoDestino, $fechaAlbaran, $remitente, $direccionOrigen, $codigoPostalOrigen, $poblacionOrigen, $idCliente, $observaciones, $bultos, $idRecogida);
        $sentencia->fetch();
        $sentencia->close();

        for ($a = 1; $a <= $bultos; $a++) {
            $texto = "^XA^BY3" . "\r\n";
            $texto .= "^CI28" . "\r\n";
            $texto .= "^LL900" . "\r\n";
            $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
            $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
            $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
            $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 40) . "^FS" . "\r\n";
            $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 40, strlen($direccionDestino)) . "^FS" . "\r\n";
            $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
            $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
            $texto .= "^FO10,160^AQN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
            $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
            $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
            $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
            $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
            $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
            $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";

            if (strlen($observaciones) > 43) {
                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";

                if (strlen($observaciones) > 86) {
                    $texto .= "^FO300,430^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                } else {
                    $texto .= "^FO300,450^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                }
            } else {
                $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
            }
            $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO40,685^AUN,150,100^FDGLOBAL INT.^FS" . "\r\n";
            $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
            $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
            $texto .= "^FO10,905^ADN,1,1^FD Recogida^FS" . "\r\n";
            $texto .= "^FO125,895^ASN,1,1^FD" . $idRecogida . "^FS" . "\r\n";
            $texto .= "^XZ" . "\r\n";
            $resultado .= $texto;
        }
        if ($resultado != "" && $resultado != NULL) {
            header("Content-Disposition: attachment; filename=\"$albaranRecogida.tle\"");
            echo $resultado;
        } else {
            header("Content-Disposition: attachment; filename=\"sin albaran.txt\"");
            echo "Etiqueta aun no disponible.";
        }
    } else if (intval($idRuta) == 6) {
        //Para la ruta 6 GLS (Webservice de GLS)
        if ($procedencia == "ecommerce") {
            //calculamos la idrecogida de gls.
            $sql = "SELECT r.albaranRecogida from recogidas_ecommerce re join recogidas r on re.idRecogida = r.idRecogida  where re.idEcommerce = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $albaranRecogida);
            $sentencia->execute();
            $sentencia->bind_result($albaranRecogida);
            $sentencia->fetch();
            $sentencia->close();
            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

            $XML = '<?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                    <EtiquetaEnvio xmlns="http://www.asmred.com/">
                    <codigo>' . $albaranRecogida . '</codigo>
                    <tipoEtiqueta>EPL</tipoEtiqueta>
                    </EtiquetaEnvio>
                    </soap12:Body>
                    </soap12:Envelope>';

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
            curl_setopt($ch, CURLOPT_URL, $URL);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

            $postResult = curl_exec($ch);
            $result = strpos($postResult, '<base64Binary>');

            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

            if ($arr != "" && $arr != NULL) {
                header("Content-Disposition: attachment; filename=\"$albaranRecogida.tle\"");
                echo base64_decode($arr[0]);
            }
        } else {
            $sql = "SELECT r.idempresa, date_format(r.fecha, '%d/%m/%Y'), idCliente, poblacionorigen, poblaciondestino, destinatario from recogidas r where r.albaranRecogida = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $albaranRecogida);
            $sentencia->execute();
            $sentencia->bind_result($idEmpresa, $fecha, $idCliente, $poblacionOrigen, $poblacionDestino, $destinatario);
            $sentencia->fetch();
            $sentencia->close();

            //metodo ya existente, pero en zpl para mirar si los datos coinciden.
            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

            $XML = '<?xml version="1.0" encoding="utf-8"?>
        <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
        <soap12:Body>
        <EtiquetaEnvio xmlns="http://www.asmred.com/">
        <codigo>' . $albaranRecogida . '</codigo>
        <tipoEtiqueta>ZPL</tipoEtiqueta>
        </EtiquetaEnvio>
        </soap12:Body>
        </soap12:Envelope>';

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
            curl_setopt($ch, CURLOPT_URL, $URL);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

            $postResult = curl_exec($ch);

            $result = strpos($postResult, '<base64Binary>');

            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

            if ($arr != "" && $arr != NULL) {
                $datosComparacion = base64_decode($arr[0]);
                $pos1 = strpos($datosComparacion, $idCliente);
                $pos2 = strpos($datosComparacion, $poblacionDestino);
                $pos3 = strpos($datosComparacion, $poblacionOrigen);
                $pos4 = strpos($datosComparacion, $destinatario);

                if ($pos1 !== false && $pos2 !== false && $pos3 !== false && $pos4 !== false) {
                    //obtenemos la etiqueta en zpl
                    $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                    $XML = '<?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                <soap12:Body>
                <EtiquetaEnvio xmlns="http://www.asmred.com/">
                <codigo>' . $albaranRecogida . '</codigo>
                <tipoEtiqueta>ZPL</tipoEtiqueta>
                </EtiquetaEnvio>
                </soap12:Body>
                </soap12:Envelope>';

                    $ch = curl_init();

                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                    curl_setopt($ch, CURLOPT_HEADER, FALSE);
                    curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
                    curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
                    curl_setopt($ch, CURLOPT_URL, $URL);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

                    $postResult = curl_exec($ch);

                    $result = strpos($postResult, '<base64Binary>');

                    $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                    $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                    $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");
                    if ($arr != "" && $arr != NULL) {
                        header("Content-Disposition: attachment; filename=\"$albaranRecogida.tle\"");
                        echo base64_decode($arr[0]);
                    }
                } else {
                    //algo no cuadra con el resultado, buscamos por otra via.
                    getEnvio($albaranRecogida);
                }
            } else {
                getEnvio($albaranRecogida);
            }
        }
    } else if (intval($idRuta) == 4) {
        //etiqueta palete
    }
}

function getEnvio($albaranRecogida)
{
    global $link;

    $idEmpresa = "";
    $fecha = "";
    $idCliente = "";
    $codigoPostalOrigen = "";
    $remitente = "";
    $destinatario = "";

    //primero miramos si podemos obtener el codigo de barras con el getenvio.
    $sql = "SELECT r.idempresa, r.fecha, idCliente, codigoPostalOrigen, remitente, destinatario from recogidas r where r.albaranRecogida = ?";
    $sentencia = $link->prepare($sql);
    $sentencia->bind_param('s', $albaranRecogida);
    $sentencia->execute();
    $sentencia->bind_result($idEmpresa, $fecha, $idCliente, $codigoPostalOrigen, $remitente, $destinatario);
    $sentencia->fetch();
    $sentencia->close();

    $fecha_objeto = DateTime::createFromFormat('Y-m-d', $fecha);
    $fecha_anterior = $fecha_objeto->modify('-0 day');
    $fecha_anterior_formateada = $fecha_anterior->format('d-m-Y');
    $fecha_posterior = $fecha_objeto->modify('+1 days');
    $fecha_posterior_formateada = $fecha_posterior->format('d-m-Y');

    $URL = "https://wsclientes.asmred.com/integra.asmx?wsdl";
    $cuenta = "B10D22C0-5EFA-4799-B59F-027F462ACDC1";
    $usuario = "Test_739";
    $password = "test739-x";
    $plaza = "739";

    if ($idEmpresa == "SAB") {
        $cuenta = "5111002C-0317-401B-9C99-B7BA11ACD276";
        $usuario = "Test_526";
        $password = "r2KFjyty";
        $plaza = "526";
    }

    $XML = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:asm="http://www.asmred.com/">';
    $XML .= '<soapenv:Header/>';
    $XML .= '<soapenv:Body>';
    $XML .= '<asm:GetEnvio>';
    $XML .= '<asm:cuenta>' . $cuenta . '</asm:cuenta>';
    $XML .= '<asm:usuario>' . $usuario . '</asm:usuario>';
    $XML .= '<asm:password>' . $password . '</asm:password>';
    $XML .= '<asm:codigo>' . $albaranRecogida . '</asm:codigo>';
    $XML .= '</asm:GetEnvio>';
    $XML .= '</soapenv:Body>';
    $XML .= '</soapenv:Envelope>';
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
    curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
    curl_setopt($ch, CURLOPT_URL, $URL);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));
    $postResult = curl_exec($ch);
    curl_close($ch);

    $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
    $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');

    $arr = $xml->xpath("//asm:GetEnvioResponse/asm:GetEnvioResult");
    $max = count($arr[0]->expediciones);
    $i = 0;
    $found = false;
    while ($i < $max && !$found) {
        if (
            $arr[0]->expediciones[$i]->exp->codcli == $idCliente &&
            $arr[0]->expediciones[$i]->exp->cp_org == $codigoPostalOrigen &&
            $arr[0]->expediciones[$i]->exp->nombre_org == $remitente &&
            $arr[0]->expediciones[$i]->exp->nombre_dst == $destinatario
        ) {
            $found = true;
        }
        $i++;
    }
    $i--;
    $codigoBarras = "";
    if ($found) {
        $codigoBarras = $arr[0]->expediciones[$i]->exp->codbar;
    }

    if ($codigoBarras != "" && $codigoBarras != null) {
        //buscamos la etiqueta con el codigo de barras
        $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
        $XML = '<?xml version="1.0" encoding="utf-8"?>
        <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
        <soap12:Body>
        <EtiquetaEnvio xmlns="http://www.asmred.com/">
        <codigo>' . $codigoBarras . '</codigo>
        <tipoEtiqueta>ZPL</tipoEtiqueta>
        </EtiquetaEnvio>
        </soap12:Body>
        </soap12:Envelope>';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

        $postResult = curl_exec($ch);
        $result = strpos($postResult, '<base64Binary>');
        $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
        $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
        $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

        if ($arr != "" && $arr != NULL) {
            header("Content-Disposition: attachment; filename=\"$albaranRecogida.tle\"");
            echo base64_decode($arr[0]);
        } else {

            $sql = "select m.guid from recogidas r join albaranes a on r.albaran = a.albaran and r.subAlbaran = a.subAlbaran  join matchingalbruta m on m.albmyimpackta = a.serviciocompleto  where idRecogida = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $idRecogida);
            $sentencia->execute();
            $sentencia->bind_result($guid);
            $sentencia->fetch();
            $sentencia->close();

            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
            $XML = '<?xml version="1.0" encoding="utf-8"?>
            <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
            <soap12:Body>
            <EtiquetaEnvio xmlns="http://www.asmred.com/">
            <codigo>' . $guid . '</codigo>
            <tipoEtiqueta>EPL</tipoEtiqueta>
            </EtiquetaEnvio>
            </soap12:Body>
            </soap12:Envelope>';

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
            curl_setopt($ch, CURLOPT_URL, $URL);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

            $postResult = curl_exec($ch);
            $result = strpos($postResult, '<base64Binary>');
            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

            if ($arr != "" && $arr != NULL) {
                header("Content-Disposition: attachment; filename=\"$albaranRecogida.tle\"");
                echo base64_decode($arr[0]);
            } else {
                header("Content-Disposition: attachment; filename=\"$albaranRecogida.txt\"");
                echo "Etiqueta no disponible. Si la recogida a sido entregada, la etiqueta ya no puede ser generada.";
            }
        }
    } else {
        //no se a encontrado nada, buscamos en getenvios
        $URL = "https://wsclientes.asmred.com/integra.asmx?wsdl";


        $cuenta = "B10D22C0-5EFA-4799-B59F-027F462ACDC1";
        $usuario = "Test_739";
        $password = "test739-x";
        $plaza = "739";

        if ($idEmpresa == "SAB") {
            $cuenta = "5111002C-0317-401B-9C99-B7BA11ACD276";
            $usuario = "Test_526";
            $password = "r2KFjyty";
            $plaza = "526";
        }

        $XML = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:asm="http://www.asmred.com/">
            <soapenv:Header/>
            <soapenv:Body>
            <asm:GetEnvios>
            <asm:docIn>';
        $XML .= '<RequestEnvios cuenta="' . $cuenta . '" usuario="' . $usuario . '" password="' . $password . '">';
        $XML .= '<FechaDesde>' . $fecha_anterior_formateada . '</FechaDesde>';
        $XML .= '<FechaHasta>' . $fecha_posterior_formateada . '</FechaHasta>';
        $XML .= '<CodigoPlazaPaga>' . $plaza . '</CodigoPlazaPaga>';
        $XML .= '</RequestEnvios>
            </asm:docIn>
            </asm:GetEnvios>
            </soapenv:Body>
            </soapenv:Envelope>';
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
        curl_setopt($ch, CURLOPT_URL, $URL);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));


        $postResult = curl_exec($ch);
        curl_close($ch);

        $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
        $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
        $arr = $xml->xpath("//asm:GetEnviosResponse/asm:GetEnviosResult");
        $max = count($arr[0]->Servicios->Envios->Envio);
        $i = 0;
        $found = false;
        while ($i < $max && !$found) {

            if (
                $arr[0]->Servicios->Envios->Envio[$i]->codcli == $idCliente &&
                $arr[0]->Servicios->Envios->Envio[$i]->cp_org == $codigoPostalOrigen &&
                $arr[0]->Servicios->Envios->Envio[$i]->nombre_org == $remitente &&
                $arr[0]->Servicios->Envios->Envio[$i]->nombre_dst == $destinatario
            ) {
                $found = true;
            }
            $i++;
        }
        $i--;
        $codigoBarras = "";
        if ($found) {
            $codigoBarras = $arr[0]->Servicios->Envios->Envio[$i]->codbar;
        }

        if ($codigoBarras != "") {
            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
            $XML = '<?xml version="1.0" encoding="utf-8"?>
            <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
            <soap12:Body>
            <EtiquetaEnvio xmlns="http://www.asmred.com/">
            <codigo>' . $codigoBarras . '</codigo>
            <tipoEtiqueta>ZPL</tipoEtiqueta>
            </EtiquetaEnvio>
            </soap12:Body>
            </soap12:Envelope>';

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
            curl_setopt($ch, CURLOPT_URL, $URL);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

            $postResult = curl_exec($ch);
            $result = strpos($postResult, '<base64Binary>');
            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

            if ($arr != "" && $arr != NULL) {
                header("Content-Disposition: attachment; filename=\"$albaranRecogida.tle\"");
                echo base64_decode($arr[0]);
            } else {
                header("Content-Disposition: attachment; filename=\"$albaranRecogida.txt\"");
                echo "Etiqueta no disponible. Si la recogida a sido entregada, la etiqueta ya no puede ser generada.";
            }
        } else {
            header("Content-Disposition: attachment; filename=\"$albaranRecogida.txt\"");
            echo "Etiqueta no disponible. Si la recogida a sido entregada, la etiqueta ya no puede ser generada.";
        }
    }
}
