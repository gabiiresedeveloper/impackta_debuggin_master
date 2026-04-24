<?php
include('../connect.php');
require('../code128.php');


//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_GET["uid"]) && isset($_GET["id_order"])) {
    $uid = $_GET["uid"];
    $id_order = $_GET["id_order"];


    if (!empty($uid) && !empty($id_order)) {

        $orders = explode(";", $id_order);

        $pdf = new PDF_Code128('P', 'mm', array(100, 147));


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


                $sql = "SELECT a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, a.poblacionDestino, 
                a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, a.telefonoDestino, 
                a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.aCargo, a.aOrigen, a.paisDestino, velocidad_ruta(a.serviciocompleto), 
                rs.mapeo, rs.siglas, rs.siglas2, rs.horario 
                FROM albaranes a 
                JOIN rutasservicios rs ON rs.idServicio = a.servicio AND rs.idRuta='6'
                LEFT JOIN agencias ag ON a.aDestino=ag.idAgencia 
                WHERE a.albaran = ? AND a.subAlbaran = ? AND a.idcliente = ? ";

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
                    $paisDestino,
                    $velocidad_ruta,
                    $servicio,
                    $nomServ,
                    $nomHorario,
                    $horario
                );

                if ($sentencia->fetch()) {
                    $sentencia->close();

                    $dia = substr($fechaAlbaran, 8, 2);
                    $mes = substr($fechaAlbaran, 5, 2);
                    $ano = substr($fechaAlbaran, 2, 2);
                    $fechaAlbaran = $dia . "/" . $mes . "/" . $ano;



                    if (mb_strtoupper($paisDestino, 'UTF-8') == "ESPAÑA" || mb_strtoupper($paisDestino, 'UTF-8') == "ANDORRA") {

                        $albruta = [];

                        array_push($albruta, "dummy");

                        $consulta = "SELECT albruta FROM matchingalbruta  WHERE albmyimpackta='$serviciocompleto'";
                        $resultMatching = mysqli_query($link, $consulta);

                        while ($rowetiMatching = mysqli_fetch_array($resultMatching)) {
                            $ttempp = $rowetiMatching['albruta'];
                            array_push($albruta, $ttempp);
                        }



                        if ($aDestinoNombre == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                            $pdf->AddPage();

                            //FUENTE FONDOS BLANCOS
                            $pdf->SetFont('Courier', 'B', 20);
                            $pdf->SetFont('Helvetica', 'B', 72);
                            $pdf->Text(36, 100, 'INVALIDO');
                        } else {
                            for ($a = 1; $a <= $bultos; $a++) {

                                $pdf->AddPage();

                                //FUENTE FONDOS BLANCOS

                                $pdf->SetFont('Courier', 'B', 20);

                                $pdf->Image('../img/gls_logo_bw_small.png', 3, 3, -300);

                                $pdf->Text(65, 10, $velocidad_ruta);

                                $pdf->Rotate(90, 20, 33);

                                $pdf->SetFont('Courier', 'B', 7);

                                $pdf->Text(22, 33, 'DESTINATARIO');

                                $pdf->Rotate(0);

                                $pdf->Rect(20, 12, 80, 0.2, 'F');

                                $pdf->SetFont('Courier', 'B', 8);

                                $pdf->Text(21, 15, $destinatario);

                                $pdf->Text(21, 19, substr($direccionDestino, 0, 43));

                                $pdf->Text(21, 23, substr($direccionDestino, 43, strlen($direccionDestino)));

                                $pdf->Text(21, 27, $codigoPostalDestino);

                                $pdf->Text(31, 27, $poblacionDestino);

                                $pdf->Text(21, 31, $telefonoDestino);

                                $pdf->SetFont('Courier', 'B', 7);

                                $pdf->SetFont('Courier', 'B', 7);
                                $pdf->Text(5, 15, $fechaAlbaran);
                                $pdf->SetFont('Courier', 'B', 20);
                                //Borrar para poner en produccion!
                                $ip = "10.2.232.17";
                                $pdf->Text(5, 25, file_get_contents("http://" . $ip . "/portugalFuera/TSP.php?key=impackta&pass=1524&&CPOrg=" . $codigoPostalOrigen . "&CPDst=" . $codigoPostalDestino . "&codServicio=" . $servicio . "&codHorario=" . $horario));
                                $pdf->SetFont('Courier', 'B', 7);


                                $pdf->Rotate(90, 36, 70);

                                //$pdf->i25(5, 35, $albruta[$a]);
                                $pdf->i25(-5, 35, $albruta[$a], 1.35);
                                $pdf->SetFont('Courier', 'B', 8);

                                $pdf->Text(5, 67, $albruta[$a]);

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

                                $pdf->Text(76, 45, '6505(739/' . $idCliente . ')');

                                $pdf->Text(38, 50, substr($observaciones, 0, 35));

                                $pdf->Text(38, 53, substr($observaciones, 34, strlen($observaciones)));
                                $pdf->Text(38, 56, substr($observaciones, 71, strlen($observaciones)));
                                $pdf->SetFont('Helvetica', 'B', 20);

                                $pdf->Text(36, 75, $nomServ);



                                if ($rembolso > 0) {

                                    $pdf->SetFont('Courier', 'B', 20);

                                    $pdf->Text(77, 67, "REEM.");
                                }



                                if ($portes == "D") {

                                    $pdf->SetFont('Courier', 'B', 8);

                                    $pdf->Text(71, 75, "P.DEBIDOS");
                                }



                                $pdf->SetFont('Helvetica', 'B', 20);

                                $pdf->Text(36, 81, $nomHorario);

                                $pdf->SetFont('Helvetica', 'B', 72);

                                $pdf->Text(36, 100, $aDestino);

                                $pdf->SetFont('Helvetica', 'B', 17);

                                $pdf->Text(36, 106, $aDestinoNombre);

                                $pdf->Text(36, 111, $codigoPostalDestino);

                                $pdf->Text(72, 111, $a);

                                $pdf->Text(76, 111, '/');

                                $pdf->Text(79, 111, $bultos);

                                $pdf->SetFont('Helvetica', '', 10);

                                $pdf->Text(5, 115, 'Alb. Cli.:');

                                $pdf->SetFont('Helvetica', 'B', 10);

                                $pdf->Text(20, 115, $alb . $subalb);

                                $pdf->SetFont('Helvetica', '', 10);

                                $pdf->Text(5, 120, 'Ref. Cli.:');

                                $pdf->Text(20, 120, $referencia);
                            }
                        }
                    } else {
                        $consulta = "SELECT guid FROM matchingalbruta  WHERE albmyimpackta='$serviciocompleto'";
                        $resultMatching = mysqli_query($link, $consulta);

                        if ($rowetiMatching = mysqli_fetch_array($resultMatching)) {
                            $tipo = "PNG";
                            $guid = $rowetiMatching[0];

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
                            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));


                            $postResult = curl_exec($ch);
                            //var_dump($postResult);

                            $result = strpos($postResult, '<base64Binary>');

                            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");


                            for ($x = 0; $x < count($arr); $x++) {
                                $bulto = $x + 1;
                                file_put_contents('../tmp_apli/' . $serviciocompleto . '_' . $bulto . '.png', base64_decode($arr[$x]));

                                $pdf->AddPage();
                                $pdf->Image('../tmp_apli/' . $serviciocompleto . "_" . $bulto . ".png", 0, 0, 0, 145, 'PNG');
                            }
                        }
                    }
                } else {
                    echo "Error capturando datos del albarán";
                    $sentencia->close();
                }
            } else {
                $sentencia->close();
                echo "UID incorrecto";
            }
        }

        $pdf->Output();
    } else {
        echo "Faltan datos";
    }
} else {
    $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
}
