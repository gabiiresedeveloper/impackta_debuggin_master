<?php

include 'connect_ws_gls.php';
$key = "impackta";
$pass = "1524";

$envio = array();
$URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
if (isset($_GET["info"])) {
    echo 'PARAMETROS: 

<p style="font-weight:900">SEGURIDAD</p>
<ul>
<li>key</li>
<li>pass</li>
</ul>
<p style="font-weight:900">IDENTIFICACION</p>
<ul>
<li>codBarras</li>
<li>uidExp</li>
<li>referencia</li>
</ul>';
} else {

    //seguridad
    (isset($_GET["key"])) ? $envio["key"] = $_GET["key"] : $envio["key"] = 0;
    (isset($_GET["pass"])) ? $envio["pass"] = $_GET["pass"] : $envio["pass"] = 0;


    if ($envio["key"] == $key && $envio["pass"] == $pass) {

        if (condiciones()[0] === true) {
            $XML = '<?xml version="1.0" encoding="utf-8"?>
            <soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:asm="http://www.asmred.com/">
            <soap:Header/>
                <soap:Body>
                    <asm:Anula>
                        <asm:docIn>
                            <Servicios uidcliente="' . $uidCliente . '">';
            if (condiciones()[1] == "codBarras") {
                $XML .= '<Envio codbarras="' . valor(condiciones()[1]) . '" />';
            } else if (condiciones()[1] == "uidExp") {
                $XML .= '<<Envio codigo="' . valor(condiciones()[1]) . '" />';
            } else if (condiciones()[1] == "referencia") {
                $XML .= '<Envio referencia="' . valor(condiciones()[1]) . '" />';
            }
            $XML .=         '</Servicios>
                        </asm:docIn>
                    </asm:Anula>
                </soap:Body>
            </soap:Envelope>';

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
            curl_close($ch);


            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
            var_dump($xml);
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
            var_dump($xml);

            $arr = $xml->xpath("//asm:AnulaResponse/asm:AnulaResult");
            var_dump($arr);

            $ret = $arr[0]->xpath("//Servicios/Envio");
            var_dump($ret);

            $return = $ret[0]->xpath("//Servicios/Envio/Resultado/@return");
            echo 'Return: ' . $return[0];
        } else {
            echo condiciones();
        }
    } else {
        echo 'Key o Pass incorrectos.';
    }
}

function comprueba($nombre) {
    global $envio;

    if (isset($_GET["$nombre"])) {
        $envio["$nombre"] = $_GET["$nombre"];
    } else {
        $envio["$nombre"] = "";
    }
}

function valor($nombre) {
    global $envio;
    if (isset($envio["$nombre"])) {
        return $envio["$nombre"];
    }
}

function condiciones() {
    $resultado = "";

    //General
    comprueba("codBarras");
    comprueba("uidExp");
    comprueba("referencia");

    if (valor("codBarras") == "" && valor("uidExp") == "" && valor("referencia") == "") {
        $resultado .= "<p>Falta indicar, por lo menos: un campo (codBarras,uidExp,referencia)</p>";
    }

    $arr = [];

    //hacemos un array con true y el nombre del campo referencia
    if ($resultado == "") {
        $resultado = true;
        array_push($arr, $resultado);
        if (valor("codBarras") != "") {
            array_push($arr, "codBarras");
        } else if (valor("uidExp") != "") {
            array_push($arr, "codBarras");
        } else if (valor("referencia") != "") {
            array_push($arr, "referencia");
        }
    } else {
        $arr = $resultado;
    }


    return $arr;
}

?>