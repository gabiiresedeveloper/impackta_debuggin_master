<?php

$key = "impackta";
$pass = "1524";

$envio = array();
$URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
if (isset($_GET["info"])) {
    echo 'PARAMETROS: 

<p style="font-weight:900">PARAMETROS</p>
<ul>
<li>key</li>
<li>pass</li>
<li>uid</li>
<li>albaran</li>
</ul>';
} else {

    //seguridad
    (isset($_GET["key"])) ? $envio["key"] = $_GET["key"] : $envio["key"] = 0;
    (isset($_GET["pass"])) ? $envio["pass"] = $_GET["pass"] : $envio["pass"] = 0;


    if ($envio["key"] == $key && $envio["pass"] == $pass) {

        if (condiciones() === true) {
            $XML = '<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:asm="http://www.asmred.com/">
                    <soap:Header/>
                        <soap:Body>
                            <asm:Anula>
                                <asm:docIn>
                                    <Servicios uidcliente="' . $envio["uid"] . '">
                                        <Envio referencia="' . $envio["albaran"] . '" />
                                    </Servicios>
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
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
            $arr = $xml->xpath("//asm:AnulaResponse/asm:AnulaResult");
            $ret = $arr[0]->xpath("//Servicios/Envio/Resultado/@return");
            echo $ret[0];
            $valor = $ret[0];

//            switch ($valor) {
//                case '-1':
//                    echo ";No existe el envio";
//                    break;
//            }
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
        //    echo "Si existe asigno el valor a envios<br>";
    } else {
        $envio["$nombre"] = "";
        //    echo "Si no existe lo pongo en blanco<br>";
    }
    //echo "Compruebo la variable de envio 2nd<br>";
    //var_dump($envio)."<br>";
}

function valor($nombre) {
    global $envio;
    //echo "Compruebo la variable de envio 3nd<br>";
    //var_dump($envio)."<br>";
    if (isset($envio["$nombre"])) {
        return $envio["$nombre"];
    }
}

function condiciones() {
    $resultado = "";
    //seguridad
    comprueba("uid");
    valor("uid") == "" ? $resultado .= "<p>Falta indicar el uid</p>" : $resultado = $resultado;

    comprueba("albaran");
    valor("albaran") == "" ? $resultado .= "<p>Falta indicar el numero de albaran</p>" : $resultado = $resultado;

  
    if ($resultado == "") {
        $resultado = true;
    }

    return $resultado;
}

?>