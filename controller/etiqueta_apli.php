<?php
//error_reporting(0);
set_time_limit(0);

include('../connect.php');


//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_GET["uid"]) && isset($_GET["id_order"]) && isset($_GET["inicio"])) {
    $uid = $_GET["uid"];
    $id_order = $_GET["id_order"];
    $inicio = $_GET["inicio"];


    if (!empty($uid) && !empty($id_order) && !empty($inicio)) {

        $orders = explode(";", $id_order);
        require('../code128.php');

        $pdf = new PDF_Code128('P', 'mm', 'A4');

        $primera = true;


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


                //COMPRUEBO QUE EL UID SEA EL CORRECTO
                $sql = "SELECT mar.guid
                FROM albaranes a
                JOIN matchingalbruta mar on mar.albmyimpackta=a.serviciocompleto 
                WHERE a.serviciocompleto = ? AND a.idcliente = ? AND (a.tipo='Y' OR paisDestino='PORTUGAL')";

                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('ss', $serviciocompleto, $idCliente);
                $sentencia->execute();

                $sentencia->bind_result($guid);


                if ($sentencia->fetch()) {
                    $tipo = "PNG";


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
                    //var_dump($result);


                    $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                    $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                    $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");


                    for ($x = 0; $x < count($arr); $x++) {
                        $bulto = $x + 1;
                        file_put_contents('tmp_apli/' . $serviciocompleto . '_' . $bulto . '.png', base64_decode($arr[$x]));
                    }
                }


                $sentencia->close();
            } else {
                $sentencia->close();
            }
        }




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
                                if ($primera == true) {
                                    $pdf->AddPage();
                                    $primera = false;
                                } else {
                                    if ($inicio == 5) {
                                        $inicio = 1;
                                        $pdf->AddPage();
                                    }
                                }



                                if ($inicio == 1) {
                                    $margenDerecha = 0;
                                    $margenSuperior = 0;
                                } else if ($inicio == 2) {
                                    $margenDerecha = 107;
                                    $margenSuperior = 0;
                                } else if ($inicio == 3) {
                                    $margenDerecha = 0;
                                    $margenSuperior = 150;
                                } else if ($inicio == 4) {
                                    $margenDerecha = 107;
                                    $margenSuperior = 150;
                                }




                                $pdf->SetFont('Courier', 'B', 20);

                                $pdf->Image('../img/gls_logo_bw_small.png', 3 + $margenDerecha, 3 + $margenSuperior, -300);

                                $pdf->Text(65 + $margenDerecha, 10 + $margenSuperior, $velocidad_ruta);

                                $pdf->Rotate(90, 20, 33);

                                $pdf->SetFont('Courier', 'B', 7);

                                $pdf->Text(22 - $margenSuperior, 33 + $margenDerecha, 'DESTINATARIO');

                                $pdf->Rotate(0);

                                $pdf->Rect(20 + $margenDerecha, 12 + $margenSuperior, 80, 0.2, 'F');

                                $pdf->SetFont('Courier', 'B', 8);

                                $pdf->Text(21 + $margenDerecha, 15 + $margenSuperior, utf8_decode($destinatario));

                                $pdf->Text(21 + $margenDerecha, 19 + $margenSuperior, utf8_decode(substr($direccionDestino, 0, 43)));

                                $pdf->Text(21 + $margenDerecha, 23 + $margenSuperior, utf8_decode(substr($direccionDestino, 43, strlen($direccionDestino))));

                                $pdf->Text(21 + $margenDerecha, 27 + $margenSuperior, $codigoPostalDestino);

                                $pdf->Text(31 + $margenDerecha, 27 + $margenSuperior, utf8_decode($poblacionDestino));

                                $pdf->Text(21 + $margenDerecha, 31 + $margenSuperior, $telefonoDestino);

                                $pdf->SetFont('Courier', 'B', 7);

                                $pdf->SetFont('Courier', 'B', 7);
                                $pdf->Text(5 + $margenDerecha, 15 + $margenSuperior, $fechaAlbaran);
                                $pdf->SetFont('Courier', 'B', 20);
                                //Borrar para poner en produccion!
                                $ip = "10.2.232.17";
                                $pdf->Text(5 + $margenDerecha, 25 + $margenSuperior, file_get_contents("http://" . $ip . "/portugalFuera/TSP.php?key=impackta&pass=1524&&CPOrg=" . $codigoPostalOrigen . "&CPDst=" . $codigoPostalDestino . "&codServicio=" . $servicio . "&codHorario=" . $horario));
                                $pdf->SetFont('Courier', 'B', 7);


                                $pdf->Rotate(90, 36, 70);

                                $pdf->i25(5 - $margenSuperior, 35 + $margenDerecha, $albruta[$a]);

                                $pdf->SetFont('Courier', 'B', 8);

                                $pdf->Text(5 - $margenSuperior, 67 + $margenDerecha, $albruta[$a]);

                                $pdf->Rotate(0);

                                $pdf->Rect(35 + $margenDerecha, 32 + $margenSuperior, 65, 0.2, 'F');

                                $pdf->Rect(35 + $margenDerecha, 47 + $margenSuperior, 65, 0.2, 'F');

                                $pdf->Rect(35 + $margenDerecha, 68 + $margenSuperior, 65, 0.2, 'F');

                                $pdf->Rotate(90, 36, 70);

                                $pdf->Text(60 - $margenSuperior, 70 + $margenDerecha, 'REMITENTE');

                                $pdf->Text(39 - $margenSuperior, 70 + $margenDerecha, 'OBSERVACIONES');

                                $pdf->Rotate(0);

                                $pdf->SetFont('Courier', '', 8);

                                $pdf->Text(38 + $margenDerecha, 35 + $margenSuperior, utf8_decode($remitente));

                                $pdf->Text(38 + $margenDerecha, 38 + $margenSuperior, utf8_decode($direccionOrigen));

                                $pdf->Text(38 + $margenDerecha, 41 + $margenSuperior, $codigoPostalOrigen);

                                $pdf->Text(48 + $margenDerecha, 41 + $margenSuperior, utf8_decode($poblacionOrigen));

                                $pdf->Text(76 + $margenDerecha, 45 + $margenSuperior, '6505(739/' . $idCliente . ')');

                                $pdf->Text(38 + $margenDerecha, 50 + $margenSuperior, utf8_decode(substr($observaciones, 0, 35)));

                                $pdf->Text(38 + $margenDerecha, 53 + $margenSuperior, utf8_decode(substr($observaciones, 34, strlen($observaciones))));
                                $pdf->Text(38 + $margenDerecha, 56 + $margenSuperior, utf8_decode(substr($observaciones, 71, strlen($observaciones))));
                                $pdf->SetFont('Helvetica', 'B', 20);

                                $pdf->Text(36 + $margenDerecha, 75 + $margenSuperior, $nomServ);



                                if ($rembolso > 0) {

                                    $pdf->SetFont('Courier', 'B', 20);

                                    $pdf->Text(77 + $margenDerecha, 67 + $margenSuperior, "REEM.");
                                }



                                if ($portes == "D") {

                                    $pdf->SetFont('Courier', 'B', 8);

                                    $pdf->Text(71 + $margenDerecha, 75 + $margenSuperior, "P.DEBIDOS");
                                }



                                $pdf->SetFont('Helvetica', 'B', 20);

                                $pdf->Text(36 + $margenDerecha, 81 + $margenSuperior, $nomHorario);

                                $pdf->SetFont('Helvetica', 'B', 72);

                                $pdf->Text(36 + $margenDerecha, 100 + $margenSuperior, $aDestino);

                                $pdf->SetFont('Helvetica', 'B', 17);

                                $pdf->Text(36 + $margenDerecha, 106 + $margenSuperior, $aDestinoNombre);

                                $pdf->Text(36 + $margenDerecha, 111 + $margenSuperior, $codigoPostalDestino);

                                $pdf->Text(72 + $margenDerecha, 111 + $margenSuperior, $a);

                                $pdf->Text(76 + $margenDerecha, 111 + $margenSuperior, '/');

                                $pdf->Text(79 + $margenDerecha, 111 + $margenSuperior, $bultos);

                                $pdf->SetFont('Helvetica', '', 10);

                                $pdf->Text(5 + $margenDerecha, 115 + $margenSuperior, 'Alb. Cli.:');

                                $pdf->SetFont('Helvetica', 'B', 10);

                                $pdf->Text(20 + $margenDerecha, 115 + $margenSuperior, $alb . $subalb);

                                $pdf->SetFont('Helvetica', '', 10);

                                $pdf->Text(5 + $margenDerecha, 120 + $margenSuperior, 'Ref. Cli.:');

                                $pdf->Text(20 + $margenDerecha, 120 + $margenSuperior, $referencia);


                                $inicio = $inicio + 1;
                            }
                        }
                    } else {
                        for ($a = 1; $a <= $bultos; $a++) {
                            if ($primera == true) {
                                $pdf->AddPage();
                                $primera = false;
                            } else {
                                if ($inicio == 5) {
                                    $inicio = 1;
                                    $pdf->AddPage();
                                }
                            }



                            if ($inicio == 1) {
                                $margenDerecha = 5;
                                $margenSuperior = 0;
                            } else if ($inicio == 2) {
                                $margenDerecha = 107;
                                $margenSuperior = 0;
                            } else if ($inicio == 3) {
                                $margenDerecha = 5;
                                $margenSuperior = 150;
                            } else if ($inicio == 4) {
                                $margenDerecha = 107;
                                $margenSuperior = 150;
                            }


                            $pdf->Image('tmp_apli/' . $alb . $subalb . "_" . $a . ".png", $margenDerecha, $margenSuperior, 0, 145, 'PNG'); //margen derecha, margen superior


                            $inicio = $inicio + 1;
                        }
                    }
                }
            } else {
                $sentencia->close();
            }
        }



        $pdf->Output();
    } else {
        echo "Faltan datos";
    }
} else {
    $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
}
