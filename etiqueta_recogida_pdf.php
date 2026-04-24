<?php

include('connect.php');

$albaranRecogida = $_GET["recogida"];
$idRecogida = $_GET["idrecogida"];

//PRFP-35
//para poder imprimr etiquetas del WS
$procedencia = "normal";

if (isset($_GET["procedencia"])) {
    $procedencia = $_GET["procedencia"];
}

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
            <tipoEtiqueta>PDF</tipoEtiqueta>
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
        header("Content-Disposition: attachment; filename=\"$albaranRecogida.pdf\"");
        echo base64_decode($arr[0]);
    }
} else {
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
            r.idRecogida,
            r.ruta,
            s.nombre,
            r.referencia
        from
            recogidas r join servicios s on r.servicio = s.idservicio
        where r.albaranRecogida = ?";
    $sentencia = $link->prepare($sql);
    $sentencia->bind_param('s', $albaranRecogida);
    $sentencia->execute();
    $sentencia->bind_result(
        $destinatario,
        $direccionDestino,
        $codigoPostalDestino,
        $poblacionDestino,
        $telefonoDestino,
        $fechaAlbaran,
        $remitente,
        $direccionOrigen,
        $codigoPostalOrigen,
        $poblacionOrigen,
        $idCliente,
        $observaciones,
        $bultos,
        $idRecogida,
        $ruta,
        $nomServ,
        $referencia
    );
    $sentencia->fetch();
    $sentencia->close();


    if ($ruta == "") {
        $ruta = "6";
    }


    if ($ruta == "6") {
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
            $pos2 = strpos($datosComparacion, trim($poblacionDestino));
            $pos3 = strpos($datosComparacion, trim($poblacionOrigen));
            $pos4 = strpos($datosComparacion, trim($destinatario));

            if ($pos1 !== false && $pos2 !== false && $pos3 !== false && $pos4 !== false) {
                //obtenemos la etiqueta en pdf
                $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                $XML = '<?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                <soap12:Body>
                <EtiquetaEnvio xmlns="http://www.asmred.com/">
                <codigo>' . $albaranRecogida . '</codigo>
                <tipoEtiqueta>PDF</tipoEtiqueta>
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
                    header("Content-Disposition: attachment; filename=\"$albaranRecogida.pdf\"");
                    echo base64_decode($arr[0]);
                }
            } else {
                //algo no cuadra con el resultado, buscamos por otra via.
                getEnvio($albaranRecogida);
            }
        } else {
            getEnvio($albaranRecogida);
        }
    } else if ($ruta == "4") {
        require('code128.php');
        //$pdf = new PDF_Code128('L', 'mm', array(100, 150));
        $pdf = new PDF_Code128('P', 'mm', array(100, 147));
        for ($a = 1; $a <= $bultos; $a++) {
            $pdf->AddPage('P');
            //FUENTE FONDOS BLANCOS
            $pdf->SetFont('Courier', 'B', 20);
            //$pdf->Image('./img/gls_logo_bw_small.png', 3, 3, -300);
            $pdf->Rotate(90, 20, 33);
            $pdf->SetFont('Courier', 'B', 7);
            $pdf->Text(22, 33, 'DESTINATARIO');
            $pdf->Rotate(0);
            $pdf->Rect(20, 12, 80, 0.2, 'F');
            $pdf->SetFont('Courier', 'B', 8);
            $pdf->Text(21, 15, $destinatario);
            $pdf->Text(21, 19, $direccionDestino);
            $pdf->Text(21, 23, $codigoPostalDestino);
            $pdf->Text(31, 23, $poblacionDestino);
            //$pdf->Text(21, 27, $nombreProvincia);
            $pdf->Text(71, 27, $telefonoDestino);
            $pdf->SetFont('Courier', 'B', 7);
            $pdf->Text(5, 25, $fechaAlbaran);
            $pdf->Rotate(90, 39, 80);
            $pdf->i25(40, 35, $idRecogida . str_pad($a, 4, "0", STR_PAD_LEFT));
            $pdf->SetFont('Courier', 'B', 8);
            $pdf->Text(45, 67, $idRecogida);
            $pdf->Rotate(0);
            $pdf->Rect(35, 32, 65, 0.2, 'F');
            $pdf->Rect(35, 47, 65, 0.2, 'F');
            $pdf->Rect(35, 68, 65, 0.2, 'F');
            $pdf->Rotate(90, 36, 70);
            $pdf->Text(60, 70, 'REMITENTE');
            $pdf->Text(39, 70, 'OBSERVACIONES');
            $pdf->Rotate(0);
            $pdf->SetFont('Courier', '', 8);
            $pdf->Text(38, 35, $remitente);
            $pdf->Text(38, 38, $direccionOrigen);
            $pdf->Text(38, 41, $codigoPostalOrigen);
            $pdf->Text(48, 41, $poblacionOrigen);
            $pdf->Text(80, 45, '' . $idCliente);
            if (strlen($observaciones) > 43) {
                $pdf->Text(38, 50, substr($observaciones, 0, 43));
                if (strlen($observaciones) > 86) {
                    $pdf->Text(38, 50, substr($observaciones, 43, 43));
                    $pdf->Text(38, 53, substr($observaciones, 43, strlen($observaciones) - 43));
                }
            } else {
                $pdf->Text(38, 50, $observaciones);
            }
            $pdf->SetFont('Helvetica', 'B', 20);
            $pdf->Text(36, 75, $nomServ);
            $pdf->SetFont('Helvetica', 'B', 20);
            $pdf->Text(36, 81, '');
            $pdf->SetFont('Helvetica', 'B', 72);
            $pdf->Text(10, 100, 'PALET');
            $pdf->SetFont('Helvetica', 'B', 17);
            $pdf->Text(36, 106, '');
            $pdf->Text(36, 111, $codigoPostalDestino);
            $pdf->Text(72, 111, $a);
            $pdf->Text(76, 111, '/');
            $pdf->Text(79, 111, $bultos);
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Text(5, 115, 'Alb. Cli.:');
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->Text(20, 115, $idRecogida . str_pad($a, 4, "0", STR_PAD_LEFT));
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Text(5, 120, 'Ref. Cli.:');
            $pdf->Text(20, 120, $referencia);
        }
        $nomm = rand(1000, 999999);
        $pdf->Output("etiquetasMasivas/" . $idCliente . $nomm . ".pdf", "F");
?>
        <script>
            window.open('<?php echo "etiquetasMasivas/" . $idCliente . $nomm . ".pdf" ?>');
        </script>
<?php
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
            $arr[0]->expediciones[$i]->exp->nombre_org == trim($remitente) &&
            $arr[0]->expediciones[$i]->exp->nombre_dst == trim($destinatario)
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
        <tipoEtiqueta>PDF</tipoEtiqueta>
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
            header("Content-Disposition: attachment; filename=\"$albaranRecogida.pdf\"");
            echo base64_decode($arr[0]);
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
                $arr[0]->Servicios->Envios->Envio[$i]->nombre_org == trim($remitente) &&
                $arr[0]->Servicios->Envios->Envio[$i]->nombre_dst == trim($destinatario)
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
            <tipoEtiqueta>PDF</tipoEtiqueta>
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
                header("Content-Disposition: attachment; filename=\"$albaranRecogida.pdf\"");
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
