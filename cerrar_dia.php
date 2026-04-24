<?php

include 'connect.php';


if ($_SESSION["idUsuario"] == false) {

    header("Location: index.php");
}


$idTrafico = $_POST["idTrafico"];
$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];


$cerrar = "INSERT INTO cierre_diario(idCliente, idUsuario) VALUES ('$idCliente', '$idUsuario')";
$result3 = mysqli_query($link, $cerrar);



$consulta = "SELECT MAR.ALBRUTA ,a.referencia, a.serviciocompleto, DATE_FORMAT(a.fecha, '%d/%m/%Y'), 
rs.horario, rs.mapeo, a.servicio, a.bultos, a.peso, 
a.destinatario, a.codigoPostalDestino, a.poblacionDestino, a.direccionDestino, a.telefonoDestino, a.movilDestino, a.emailDestino, a.observaciones, 
a.rembolso, a.retorno, 
a.remitente, a.codigoPostalOrigen, a.poblacionOrigen, a.direccionOrigen, a.telefonoOrigen, a.emailOrigen,  
a.albaranCliente, a.sabado, a.valor,
a.idZona, A.PAISORIGEN ,A.PAISDESTINO, A.TIPOSEGURO, A.DESCRIPCIONMERCANCIA, a.acargo, c.uidasmgls, c.`526uidasmgsl`  
FROM albaranes a 
JOIN clientes c ON c.idCliente=a.idCliente 
JOIN rutasservicios rs ON rs.idServicio=a.servicio AND rs.idRuta=a.ruta
JOIN MATCHINGALBRUTA MAR ON A.SERVICIOCOMPLETO=MAR.ALBMYIMPACKTA 
JOIN traficolineas tl ON tl.albaran=a.albaran AND tl.subAlbaran=a.subAlbaran 
JOIN trafico t ON t.idTrafico=tl.idTrafico 
WHERE t.idTrafico='$idTrafico' AND a.idCliente='$idCliente' AND a.anulado='0' ";

if ($idCliente != '34292') {
    $consulta .= " and a.inactivo='0' ";
}

$consulta .= "  AND a.SUBALBARAN<>'000' AND a.ruta='6' 
AND A.SERVICIO NOT IN ('3700','3800','3500','3600','3701','3702','3801','3802') AND A.GRABACION NOT IN ('IFZ', 'IFZ1','WSIN','ALRE') AND a.portes='P' 
group by a.serviciocompleto ";

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {

    $aCargo = $pos[33];

    $uid = $pos[34];

    if ($aCargo == "X27") {
        $uid = $pos[35];
    }


    $fecha = $pos[3];

    $remitente = $pos[19];
    $direccion_origen = $pos[22];
    $poblacion_origen = $pos[21];
    $cp_origen = $pos[20];
    $telefono_origen = $pos[23];
    $email_origen = $pos[24];

    $codigo_barras = $pos[0];

    $servicio_impackta = $pos[6];
    $servicio = $pos[5];
    $horario = $pos[4];


    $destinatario = $pos[9];
    $direccion_destino = $pos[12];
    $poblacion_destino = $pos[11];
    $cp_destino = $pos[10];
    $telefono_destino = $pos[13];
    $movil_destino = $pos[14];
    $email_destino = $pos[15];


    $zona = $pos[28];


    $pais_origen = $pos[29];
    $pais_destino = $pos[30];

    $sabado = $pos[26];

    $albaran_cliente = $pos[25];
    $reembolso = $pos[17];

    $referencia = $pos[2];
    $referencia_cliente = $pos[1];

    $observaciones = $pos[16];

    $retorno = $pos[18];

    $bultos = $pos[7];
    $peso = $pos[8];


    $tipo_seguro = $pos[31];
    $descripcion_mercancia = $pos[32];
    $importe_seguro = $pos[27];




    if (strtoupper($pais_origen) == "ESPAÑA") {
        $pais_origen = "34";
    } else if (strtoupper($pais_origen) == "PORTUGAL") {
        $pais_origen = "351";
    } else if (strtoupper($pais_origen) == "ANDORRA") {
        $pais_origen = "9738";
    }




    if (strtoupper($pais_destino) == "ESPAÑA") {
        $pais_destino = "34";
    } else if (strtoupper($pais_destino) == "PORTUGAL") {
        $pais_destino = "351";
    } else if (strtoupper($pais_destino) == "ANDORRA") {
        $pais_destino = "9738";
    }



    if (strtoupper($zona) == "BAL" || strtoupper($zona) == "BAF" || strtoupper($zona) == "BAM") {
        $servicio = "1";
        $horario = "3";
    }


    if ($sabado == "S") {
        $horario = "5";
    }



    $remitente = str_replace("&", "-", $remitente);
    $direccion_origen = str_replace("&", "-", $direccion_origen);
    $destinatario = str_replace("&", "-", $destinatario);
    $direccion_destino = str_replace("&", "-", $direccion_destino);

    $remitente = str_replace("<", " ", $remitente);
    $direccion_origen = str_replace("<", " ", $direccion_origen);
    $destinatario = str_replace("<", " ", $destinatario);
    $direccion_destino = str_replace("<", " ", $direccion_destino);

    $remitente = str_replace(">", " ", $remitente);
    $direccion_origen = str_replace(">", " ", $direccion_origen);
    $destinatario = str_replace(">", " ", $destinatario);
    $direccion_destino = str_replace(">", " ", $direccion_destino);

    $remitente = str_replace("#", " ", $remitente);
    $direccion_origen = str_replace("#", " ", $direccion_origen);
    $destinatario = str_replace("#", " ", $destinatario);
    $direccion_destino = str_replace("#", " ", $direccion_destino);


    $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";



    $XML = '<?xml version="1.0" encoding="utf-8"?>
    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
    <soap12:Body>
    <GrabaServicios  xmlns="http://www.asmred.com/">
    <docIn>
    <Servicios uidcliente="' . $uid . '" xmlns="http://www.asmred.com/">
    <Envio codbarras="' . $codigo_barras . '">

    <Fecha>' . $fecha . '</Fecha>
    <Servicio>' . $servicio . '</Servicio>
    <Horario>' . $horario . '</Horario>
    <Bultos>' . $bultos . '</Bultos>
    <Peso>' . $peso . '</Peso>
    <Portes>P</Portes>
    <Retorno>' . $retorno . '</Retorno>
    <Pod>' . $albaran_cliente . '</Pod>

    <Importes>
    <Reembolso>' . $reembolso . '</Reembolso>
    <Debidos></Debidos>
    </Importes>



    <Remite>
    <Nombre>' . $remitente . '</Nombre>
    <Direccion>' . $direccion_origen . '</Direccion>
    <Poblacion>' . $poblacion_origen . '</Poblacion>
    <Pais>' . $pais_origen . '</Pais>
    <CP>' . $cp_origen . '</CP>
    <Telefono>' . $telefono_origen . '</Telefono>
    <Email>' . $email_origen . '</Email>
    <Departamento></Departamento>
    </Remite>

    <Destinatario>
    <Nombre>' . $destinatario . '</Nombre>
    <Direccion>' . $direccion_destino . '</Direccion>
    <Poblacion>' . $poblacion_destino . '</Poblacion>
    <Pais>' . $pais_destino . '</Pais>
    <CP>' . $cp_destino . '</CP>
    <Telefono>' . $telefono_destino . '</Telefono>
    <Movil>' . $movil_destino . '</Movil> 
    <Email>' . $email_destino . '</Email>
    <ATT></ATT>
    <Departamento></Departamento>
    <Observaciones>' . $observaciones . '</Observaciones>
    </Destinatario>

    <Referencias>
    <Referencia tipo="C">' . $referencia_cliente . '</Referencia>
    <Referencia tipo="0">' . $referencia . '</Referencia>
    </Referencias>

    <Seguro tipo="' . $tipo_seguro . '">
    <Descripcion>' . $descripcion_mercancia . '</Descripcion>
    <Importe>' . $importe_seguro . '</Importe>
    </Seguro>

    </Envio>
    </Servicios>
    </docIn>
    </GrabaServicios>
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
    curl_close($ch);

    try {
        $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
        $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
        $arr = $xml->xpath("//asm:GrabaServiciosResponse/asm:GrabaServiciosResult");
        $ret = $arr[0]->xpath("//Servicios/Envio");
        $return = $ret[0]->xpath("//Servicios/Envio/PlazaDestino/Nemonico");
        $rrrr = $return;
        //echo 'nemonico: ' . $return[0];

        $return = $ret[0]->xpath("//Servicios/Envio/Resultado/@return");
        echo ';Return: ' . $return[0];
        $valor = $return[0];
        $return = $ret[0]->xpath("//Servicios/Envio/Referencias/Referencia[@tipo='0']");
        echo ';Referencia: ' . $return[0];

        $cb = $ret[0]->xpath("//Servicios/Envio/@codbarras");
        echo ';Codigo barras: ' . $cb[0]["codbarras"];
        $ccbb = $cb[0]["codbarras"];

        $codExp = $ret[0]->xpath("//Servicios/Envio/@codexp");
        echo ';codexp: ' . $codExp[0]["codexp"];

        $uid = $ret[0]->xpath("//Servicios/Envio/@uid");
        echo ';uid: ' . $uid[0]["uid"];
        $uuid = $uid[0]["uid"];

        var_dump($arr);
        echo "<br/><br/>";

        $transmitir = "UPDATE albaranes SET transmitido = 'S' WHERE serviciocompleto = '$referencia'";
        $result2 = mysqli_query($link, $transmitir);

        $albruta = "UPDATE matchingalbruta SET guid = '$uuid' WHERE albmyimpackta = '$referencia'";
        $result2 = mysqli_query($link, $albruta);
    } catch (\Throwable $th) {
        $ahora = $referencia;
        $nombre_archivo = "log/" . $ahora . ".txt";

        if (file_exists($nombre_archivo)) {
            $mensaje = "El Archivo TX POR CIERRE $nombre_archivo se ha modificado";
        } else {
            $mensaje = "El Archivo TX POR CIERRE $nombre_archivo se ha creado";
        }

        if ($archivo = fopen($nombre_archivo, "a")) {
            fwrite($archivo, date("d m Y H:i:s") . " " . $mensaje . "\n" . $XML . "\n");
            fclose($archivo);
        }
    }
}
