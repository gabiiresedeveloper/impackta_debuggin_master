<?php
include('../connect.php');


//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_GET["uid"]) && isset($_GET["id_order"])) {
    $uid = $_GET["uid"];
    $id_order = $_GET["id_order"];


    if (!empty($uid) && !empty($id_order)) {

        $orders = explode(";", $id_order);


        header("Content-type: application/octet");
        header("Content-Disposition: attachment; filename=\"" . $orders[0] . ".tle\"");


        for ($b = 0; $b <= count($orders) - 1; $b++) {

            //COMPRUEBO QUE EL UID SEA EL CORRECTO
            $sql = "SELECT ap.serviciocompleto, c.idCliente   
            FROM clientes c 
            JOIN albaranes_ecommerce ap ON ap.idCliente=c.idCliente 
            WHERE (c.uidasmgls = ? OR c.`526uidasmgsl` = ?) AND ap.idEcommerce = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('sss', $uid, $uid, $orders[$b]);
            $sentencia->execute();

            $sentencia->bind_result($serviciocompleto, $idCliente);

            if ($sentencia->fetch()) {
                $sentencia->close();

                $alb = substr($serviciocompleto, 0, 7);
                $subalb = substr($serviciocompleto, 7, 3);


                $sql = "SELECT a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, 
                a.poblacionDestino, a.servicio, a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, 
                a.telefonoDestino, a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.aCargo, a.aOrigen, a.idProvincia, a.paisDestino, velocidad_ruta(a.serviciocompleto), tipo 
                FROM albaranes a  
                JOIN agencias ag ON a.aDestino=ag.idAgencia 
                WHERE a.albaran = ? AND a.subAlbaran = ? AND a.idCliente = ?";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('sss', $alb, $subalb, $idCliente);
                $sentencia->execute();

                $sentencia->bind_result(
                    $remitente,
                    $direccionOrigen,
                    $poblacionOrigen,
                    $observaciones,
                    $referencia,
                    $destinatario,
                    $direccionDestino,
                    $poblacionDestino,
                    $servicio,
                    $aDestino,
                    $codigoPostalDestino,
                    $sabado,
                    $retorno,
                    $fechaAlbaran,
                    $portes,
                    $importePortes,
                    $rembolso,
                    $bultos,
                    $peso,
                    $aDestinoNombre,
                    $telefonoDestino,
                    $codigoPostalOrigen,
                    $telefonoOrigen,
                    $albaranCliente,
                    $aCargo,
                    $aOrigen,
                    $idProvincia,
                    $paisDestino,
                    $velocidad_ruta,
                    $tipo
                );

                if ($sentencia->fetch()) {
                    $sentencia->close();

                    $dia = substr($fechaAlbaran, 8, 2);
                    $mes = substr($fechaAlbaran, 5, 2);
                    $ano = substr($fechaAlbaran, 2, 2);
                    $fechaAlbaran = $dia . "/" . $mes . "/" . $ano;


                    if ($tipo == "Y" || strtolower($paisDestino) == 'portugal') {
                        //INTERNACIONAL                    
                        $tipo_etiqueta = "EPL";


                        $sql = "SELECT guid FROM matchingalbruta  WHERE albmyimpackta = ?";
                        $sentencia = $link->prepare($sql);
                        $sentencia->bind_param('s', $serviciocompleto);
                        $sentencia->execute();

                        $sentencia->bind_result($guid);


                        if ($sentencia->fetch()) {
                            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                            $XML = '<?xml version="1.0" encoding="utf-8"?>
                            <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                            <soap12:Body>
                            <EtiquetaEnvio xmlns="http://www.asmred.com/">
                            <codigo>' . $guid . '</codigo>
                            <tipoEtiqueta>' . $tipo_etiqueta . '</tipoEtiqueta>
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
                            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));


                            $postResult = curl_exec($ch);
                            //var_dump($postResult);

                            $result = strpos($postResult, '<base64Binary>');
                            //var_dump($result);


                            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");


                            echo base64_decode($arr[0]);
                        }

                        $sentencia->close();
                    } else {
                        //NACIONAL
                        $sql = "SELECT nombre FROM provincias WHERE idprovincia = ?";
                        $sentencia = $link->prepare($sql);
                        $sentencia->bind_param('s', $idProvincia);
                        $sentencia->execute();

                        $sentencia->bind_result($nombreProvincia);

                        if ($sentencia->fetch()) {
                            $sentencia->close();

                            $sql = "SELECT mapeo, siglas, siglas2, horario FROM rutasservicios WHERE idServicio = ? AND idRuta='6'";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('s', $servicio);
                            $sentencia->execute();

                            $sentencia->bind_result($servicio, $nomServ, $nomHorario, $horario);

                            if ($sentencia->fetch()) {
                                $sentencia->close();

                                $sql = "SELECT albruta, bulto FROM matchingalbruta WHERE albmyimpackta = ?";
                                $sentencia = $link->prepare($sql);
                                $sentencia->bind_param('s', $serviciocompleto);
                                $sentencia->execute();

                                $sentencia->bind_result($albruta, $bulto);


                                while ($sentencia->fetch()) {
                                    $texto = "^XA^BY3" . "\r\n";
                                    $texto .= "^CI28" . "\r\n";
                                    $texto .= "^LL900" . "\r\n";
                                    $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
                                    $texto .= "^FO600,50^AUN,50,50^FD" .  $velocidad_ruta . "^FS" . "\r\n";
                                    $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";

                                    $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                                    $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                                    $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 43) . "^FS" . "\r\n";
                                    $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 43, strlen($direccionDestino)) . "^FS" . "\r\n";
                                    $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
                                    $texto .= "^FO200,220^ARN,1,1^FD" . $nombreProvincia . "^FS" . "\r\n";
                                    $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";

                                    $texto .= "^FO10,160^ARN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
                                    //Borrar para poner en produccion!
                                    $ip = "10.2.232.17";
                                    $texto .= "^FO10,220^AVN,1,1^FD  " . file_get_contents("http://" . $ip . "/portugalFuera/TSP.php?key=impackta&pass=1524&CPOrg=" . $codigoPostalOrigen . "&CPDst=" . $codigoPostalDestino . "&codServicio=" . $servicio . "&codHorario=" . $horario) . "^FS" . "\r\n";

                                    $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";

                                    $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                                    $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                                    $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
                                    $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
                                    $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                                    $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";

                                    $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";
                                    $texto .= "^FO300,400^ARN,1,1^FD" . substr($observaciones, 0, 33) . "^FS" . "\r\n";
                                    $texto .= "^FO300,430^ARN,1,1^FD" . substr($observaciones, 33, 33) . "^FS" . "\r\n";
                                    $texto .= "^FO300,460^ARN,1,1^FD" . substr($observaciones, 66, 34) . "^FS" . "\r\n";

                                    if ($rembolso > 0) {
                                        $texto .= "^FO300,500^ATN,10,10^FDREEMBOLSO^FS" . "\r\n";
                                    }


                                    $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                                    $texto .= "^FO300,545^ATN,10,10^FD" . $nomServ . "^FS" . "\r\n";

                                    if ($portes == "D") {
                                        $texto .= "^FO600,545^ATN,10,10^FDP.DEBIDOS^FS" . "\r\n";
                                    }


                                    $texto .= "^FO300,580^ATN,10,10^FD" . $nomHorario . "^FS" . "\r\n";
                                    $texto .= "^FO300,600^AVN,200,200^FD" . $aDestino . "^FS" . "\r\n";
                                    $texto .= "^FO300,780^AUN,50,50^FD" . $aDestinoNombre . "^FS" . "\r\n";
                                    $texto .= "^FO300,840^AUN,50,50^FD" . $codigoPostalDestino . "^FS" . "\r\n";
                                    $texto .= "^FO600,840^AUN,50,50^FD" . $bulto . '/' . $bultos . "^FS" . "\r\n";
                                    $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";

                                    $albruta = substr($albruta, 0, 17);
                                    $texto .= "^BY4,2,20^FO10,310^B2B,200,Y,N,Y^FD" . $albruta . "^FS" . "\r\n";

                                    $texto .= "^FO10,905^ADN,1,1^FD  Alb.Cli.^FS" . "\r\n";
                                    $texto .= "^FO130,895^ASN,1,1^FD" . $alb . $subalb . "^FS" . "\r\n";
                                    $texto .= "^FO10,945^ADN,1,1^FD  Ref.Cli. ^FS" . "\r\n";
                                    $texto .= "^FO130,935^ASN,1,1^FD" . $referencia . "^FS" . "\r\n";
                                    $texto .= "^^FT40,1100^BY3^A0N,100,30 ^BC,90,N,N,N,A^FD" . $referencia . "^FS" . "\r\n";

                                    if ($idCliente == "70091") {
                                        $texto .= "^FO30,1100^GFA,2622,2622,38,U01F,T01FFE,T0JFC,S03JFE,S07KF,R01LF8,R03LF8,R07LFC,R0MFC,Q01MFE,Q03IFEIFE,Q07FFE03FFE,P01IFC01FFEK08I01K08,P07IF801FFEJ0FF801FFI0FF807FF803FE001IF07FF807FFE0FFEI0FE00F8,P0JF801FFEI03FFC03FF803FFC07FFE03FFC03IF0IFC07FFE0IF800FE01F8,O03JFI0FFEI07FFC0IFC07FFC07IF07FFE03IF0IFE0IFC1IF801FE01F,N01KF001FFEI07FFE0IFC0IFE0JF07IF03FFE0JF0IFC1IFC01FE01F,M01LF001FFEI0FC7E1F8FC0FC7E0F83F07IF07FFE0F87F0FC001F0FC03FE01F,M03LF001FFC001F87E1F07C1F83E0F81F07C1F07C001F83F0F8001F07C03FE01F,M03KFE001FFC001F03E3E07C1F03E0F81F07C1F07C001F01F0F8003F07C03FC03F,M07KFE001FFC001F07E3E07C1F07E1F81F0F81F07C001F01F1F8003E07C07FC03E,M07KFE003FFC001F07C3E0FC3F07C1F01F0F81F07C001F03F1FI03E07C07BC03E,M0LFE003FFC003F07C3E0F83F07C1F01F0F83F0FC001F03E1FI03E07C0FBC03E,M0IFDFFC003FF8003EI07E0F83E07C1F03F0F83E0F8003F03E1FI03E0FC0F3C07E,L01IF1FFCN03EI07C0F83E07C1F03E1F83E0F8003E07E3FI07E0F80F3C07C,L01FF81FFCN03EI07C0F83E0FC3F07E1F03E0FFE03E07C3FFC07C0F81F3C07C,L03F803FFCN03EI07C1F87E0F83IFC1F03E1FFE03IFC3FFC07C0F81E3C07C,L02I03FFCN07EI0FC1F07C0F83IFC1F07E1FFE07IF83FFC07C1F83E3C07C,P07FF8N07CI0F81F07C0F83IF81F07C1FFE07IF03FFC0FC1F03C3C0FC,O03IF8N07CI0F81F07C1F87FFE03F07C1FFE07FFE07FF80F81F07C7C0F8,N01JF8N07CI0F83F0FC1F07FF003E07C1FI07FF007CI0F81F07C7C0F8,N0KF8N0FCI0F83F0F81F07CI03E0FC3FI07CI07CI0F81F0787C0F8,L03LFO0F81F1F83E0F81F07CI03E0F83EI0FCI07CI0F83F0IFC1F8,K07MFO0F83F1F03E0F81F07CI07E0F83EI0F8I0FC001F83E0IFC1F,K07MFO0F83F1F03E0F83F0FCI07C0F83EI0F8I0F8001F03E1IFC1F,K0NFO0F83E1F07E1F83E0F8I07C0F87EI0F8I0F8001F03E1IFC1F,J01NFN01F83E3F07C1F03E0F8I07C1F07C001F8I0F8001F07C1F07C1F,J03MFEN01F87E3F07C1F07E0F8I07C1F07C001FJ0F8003F07C3E07C3F,J03MFEN01F87C3F0FC1F87C1F8I0FC7E07C001FI01F8003F1FC3E07C3F,J07JF9FFEN01IFC3IF81IFC1FJ0IFE07FFE1FI01IFC3IF87C07C3IF,J0JF81FFEO0IF81IF00IF81FJ0IFC0IFE1FI01IF83IF07C07C3FFE,I01FFE001FFCO0IF01FFE00IF01FJ0IF80IFC3FI01IF83FFE07C07C7FFE,O01FFCO07FC007FC007FC01FI01FFE00IFC3EI03IF87FF80F807C7FFE,O03FFCP0EI01CJ0E,O0IFC007FF8,M01JFC007FF8,003800LF8007FF,007OF8007FF,01PF800IF,03PF800IF,07PFI0FFEhU038,0QFI0FFEhU038,3QFI0FFEhU078,7QF001FFEhU078,0MF8IF001FFCI03F0C3E0C70E31F07C0E3FCFC3F1F860E007E3CE7FC3B1F87F1F87,001IFC00IF003FFCI0331C771C71E3198CE1E3F9EE3F1FC60F00FF1DE7FE7F3FCFF3FC7,O0IF003FFCI07318E398F1E7308C41E061863018C61F01C71FC79E7E71CE339C7,O0IF807FF8I07318C018F3C73C0E0360E3003039CE1B01DF0F870E787FCF83E07,O0IFE3IFJ07E19C018DAC61F0F8370C31E7E3F8C3303FF0F070E70FFC7E3F86,O07MFJ06319C018DEC60781C670C31E703F0C3303C01F8F1E70F003F0FC,O07LFEJ06318C318DCC62190C7F0C30660330C7F03C73F8F1EF0F1DCF73CE,O07LFCJ06338E738DCC67198CE30C38E60330C6381FE7B8FFCE07FDFF7F9E,O03LF8J0FE307E3989CE3F1FCC31C1FC7E318CC381FCF3CFF8E03F8FE3F9E,O03LFO018M0C07L07K0808I03J0E6J0C0380C04,O01KFEhI01E,P0KFChI01C,P03JFhJ01C,Q0IF8,Q01FC,^FS" . "\r\n";
                                    }

                                    $texto .= "^XZ" . "\r\n";

                                    echo $texto;
                                }

                                $sentencia->close();
                            } else {
                                $sentencia->close();
                                echo "No se ha encontrado el tipo de servicio";
                            }
                        } else {
                            $sentencia->close();
                            echo "No se ha encontrado la provincia";
                        }
                    }
                } else {
                    $sentencia->close();
                }
            } else {
                $sentencia->close();

                //PRFP-35
                //No esta en envios_ecommerce, miramos en recogidas_ecommerce.
                //calculamos la idrecogida de gls.
                $resultado = "";

                $sql = "SELECT r.albaranRecogida from recogidas_ecommerce re join recogidas r on re.idRecogida = r.idRecogida  where re.idEcommerce = ?";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('s', $orders[$b]);
                $sentencia->execute();
                $sentencia->bind_result($albaranRecogida);
                if ($sentencia->fetch()) {
                    $sentencia->close();

                    //vemos que tipo de impresion saldra.
                    $valorImpresion = $_SESSION["tipoImpresion"];
                    $tipo;
                    $mime;

                    if ($valorImpresion == "termica") {
                        $tipo = "EPL";
                        $mime = "tle";
                    } else if ($valorImpresion == "pdf") {
                        $tipo = "PDF";
                        $mime = "pdf";
                    }

                    $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                    $XML = '<?xml version="1.0" encoding="utf-8"?>
                    <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                    <EtiquetaEnvio xmlns="http://www.asmred.com/">
                    <codigo>' . $albaranRecogida . '</codigo>
                    <tipoEtiqueta>' . $tipo . '</tipoEtiqueta>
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
                    //var_dump($postResult);

                    $result = strpos($postResult, '<base64Binary>');
                    //var_dump($result);


                    $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                    $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                    $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");
                    if ($arr != "" && $arr != NULL) {
                        echo base64_decode($arr[0]);
                    }
                } else {
                    $sentencia->close();
                    echo "UID incorrecto";
                }
            }
        }
    } else {
        echo "Faltan datos";
    }
} else {
    $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
}
