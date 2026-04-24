<?php

set_time_limit(0);
include('connect.php');
require('code128.php');

$idCliente = $_SESSION["idCliente"];
$albaranes = $_GET["albaranes"];
$inicio = $_GET["inicio"];
$bultosOriginales = -1;
$bultosAgregados = -1;

if (isset($_GET["bultosOriginales"])) {
    $bultosOriginales = $_GET["bultosOriginales"];
}

if (isset($_GET["bultosAgregados"])) {
    $bultosAgregados = $_GET["bultosAgregados"];
}

$albaran = explode(";", $albaranes);
$primera = true;

$pdf = new PDF_Code128('P', 'mm', 'A4');

$consulta = "SELECT idempresa FROM clientes WHERE idcliente = '$idCliente'";
$resultEmpresa = mysqli_query($link, $consulta);
if ($roweti = mysqli_fetch_array($resultEmpresa)) {
    $idEmpresa = $roweti[0];
}

for ($b = 0; $b <= count($albaran) - 1; $b++) {
    $consulta = "SELECT mar.guid
    FROM albaranes a
    JOIN matchingalbruta mar on mar.albmyimpackta=a.serviciocompleto 
    WHERE a.serviciocompleto='$albaran[$b]' AND a.idcliente='$idCliente' AND (a.tipo='Y' OR paisDestino='PORTUGAL') ";

    $resultImpr = mysqli_query($link, $consulta);

    if ($roweti = mysqli_fetch_array($resultImpr)) {
        $guid = $roweti[0];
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

        for ($x = 0; $x < count($arr); $x++) {
            $bulto = $x + 1;
            file_put_contents('tmp_apli/' . $albaran[$b] . '_' . $bulto . '.png', base64_decode($arr[$x]));
        }
    }
}

for ($b = 0; $b <= count($albaran) - 1; $b++) {
    $alb = substr($albaran[$b], 0, 7);
    $subalb = substr($albaran[$b], 7, 3);

    $consulta = "SELECT a.albaran, a.subAlbaran, a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, 
    a.poblacionDestino, a.servicio, a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, 
    a.telefonoDestino, a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.idCliente, a.aCargo, a.aOrigen, a.albaranPortugal, a.idprovincia, a.paisDestino, a.ruta, 
    velocidad_ruta(a.serviciocompleto), sabado
    FROM albaranes a 
    JOIN agencias ag ON a.aDestino=ag.idAgencia 
    WHERE a.albaran='$alb' AND a.subAlbaran='$subalb' AND a.idcliente='$idCliente' ";

    $resultImpr = mysqli_query($link, $consulta);
    if ($roweti = mysqli_fetch_array($resultImpr)) {
        $alb = $roweti[0];
        $subAlbaran = $roweti[1];
        $remitente = utf8_decode($roweti[2]);
        $direccionOrigen = utf8_decode($roweti[3]);
        $poblacionOrigen = utf8_decode($roweti[4]);
        $observaciones = utf8_decode($roweti[5]);
        $referencia = utf8_decode($roweti[6]);
        $destinatario = utf8_decode($roweti[7]);
        $direccionDestino = utf8_decode($roweti[8]);
        $poblacionDestino = utf8_decode($roweti[9]);
        $servicio = $roweti[10];
        $aDestino = $roweti[11];
        $codigoPostalDestino = $roweti[12];
        $sabado = $roweti[13];
        $retorno = $roweti[14];
        $fechaAlbaran = $roweti[15];
        $dia = substr($fechaAlbaran, 8, 2);
        $mes = substr($fechaAlbaran, 5, 2);
        $ano = substr($fechaAlbaran, 2, 2);
        $fechaAlbaran = $dia . "/" . $mes . "/" . $ano;
        $portes = $roweti[16];
        $importePortes = $roweti[17];
        $rembolso = $roweti[18];
        $bultos = $roweti[19];
        $peso = $roweti[20];
        $aDestinoNombre = utf8_decode($roweti[21]);
        $telefonoDestino = $roweti[22];
        $codigoPostalOrigen = $roweti[23];
        $telefonoOrigen = $roweti[24];
        $albaranCliente = $roweti[25];
        $cliente = $roweti[26];
        $aCargo = $roweti[27];
        $aOrigen = $roweti[28];
        $albaranPortugal = $roweti[29];
        $idProvincia = $roweti[30];
        $paisDestino = $roweti[31];
        $ruta = $roweti[32];
        $velocidad_ruta = $roweti[33];
        $sabdo = $roweti[34];

        if (strlen($direccionOrigen) > 37) {
            $direccionOrigen = substr($direccionOrigen, 0, 37);
        }

        if ($ruta == 6) {
            if (mb_strtoupper($paisDestino, 'UTF-8') == "ESPAÑA" || mb_strtoupper($paisDestino, 'UTF-8') == "ANDORRA") {
                $consulta = "SELECT mapeo, siglas, siglas2,horario FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='6'";
                $resultImpr = mysqli_query($link, $consulta);

                if ($roweti = mysqli_fetch_array($resultImpr)) {
                    $servicio = $roweti[0];
                    $nomServ = $roweti[1];
                    $nomHorario = $roweti[2];
                    $horario = $roweti[3];
                } else {
                    $servicio = "000";
                    $nomServ = "000";
                    $nomHorario = "000";
                    $horario = "000";
                }

                if ($sabado == "S" && $servicio == "1") {
                    $nomHorario = "SaturdayServ";
                }

                $albruta = [];
                array_push($albruta, "dummy");
                $consulta = "SELECT albruta FROM matchingalbruta  WHERE albmyimpackta='$albaran[$b]'";
                $resultMatching = mysqli_query($link, $consulta);
                if ($rowetiMatching = mysqli_fetch_array($resultMatching)) {
                    $CCBB = $rowetiMatching['albruta'];
                    //si lo tiene, comprobamos que tenga 18 digitos, y que sea etiqueta conjunta.(31)
                    if (strlen($CCBB) < 18) {

                        $consulta = "DELETE FROM 
                                    `matchingalbruta` 
                                    WHERE 
                                    albmyimpackta = '$albaran[$b]'";
                        $resultDelete = mysqli_query($link, $consulta);

                        if ($idEmpresa == "SAB") {
                            $consulta = "call `accionalbaranmayoristaV2_526`('$albaran[$b]', '6', '" . $bultos . "', 'EXTREMIS', 'NACIONAL', '');";
                        } else if ($idEmpresa == "GLSPAM") {
                            $consulta = "call `albaranCarrierExterno`('$albaran[$b]', '6', '" . $bultos . "', 'EXTREMIS', 'NACIONAL', '');";
                        } else {
                            $consulta = "call `accionalbaranmayoristaV2`('$albaran[$b]', '6', '" . $bultos . "', 'EXTREMIS', 'NACIONAL', '');";
                        }

                        if ($sentencia = mysqli_prepare($link, $consulta)) {
                            mysqli_stmt_execute($sentencia);
                            mysqli_stmt_bind_result($sentencia, $rrr);
                            while (mysqli_stmt_fetch($sentencia)) {
                                array_push($albruta, $rrr);
                            }
                            mysqli_stmt_close($sentencia);
                        }
                    } else {
                        $consulta = "SELECT albruta FROM matchingalbruta  WHERE albmyimpackta='$albaran[$b]'";
                        $resultMatching = mysqli_query($link, $consulta);
                        while ($rowetiMatching = mysqli_fetch_array($resultMatching)) {
                            $ttempp = $rowetiMatching['albruta'];
                            array_push($albruta, $ttempp);
                        }
                    }
                } else {
                    if ($idEmpresa == "SAB") {
                        $consulta = "call `accionalbaranmayoristaV2_526`('$albaran[$b]', '6', '" . $bultos . "', 'EXTREMIS', 'NACIONAL', '');";
                    } else if ($idEmpresa == "GLSPAM") {
                        $consulta = "call `albaranCarrierExterno`('$albaran[$b]', '6', '" . $bultos . "', 'EXTREMIS', 'NACIONAL', '');";
                    } else {
                        $consulta = "call `accionalbaranmayoristaV2`('$albaran[$b]', '6', '" . $bultos . "', 'EXTREMIS', 'NACIONAL', '');";
                    }

                    if ($sentencia = mysqli_prepare($link, $consulta)) {
                        mysqli_stmt_execute($sentencia);
                        mysqli_stmt_bind_result($sentencia, $rrr);
                        while (mysqli_stmt_fetch($sentencia)) {
                            array_push($albruta, $rrr);
                        }
                        mysqli_stmt_close($sentencia);
                    }
                }


                if ($aDestinoNombre == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $pdf->AddPage();
                    $pdf->SetFont('Courier', 'B', 20);
                    $pdf->SetFont('Helvetica', 'B', 72);
                    $pdf->Text(36, 100, 'INVALIDO');
                } else {

                    $inici = 1;
                    if ($bultosAgregados != -1 && $bultosOriginales != -1) {
                        $inici = $bultosAgregados + 1;
                        $bultos = $bultosOriginales + $bultosAgregados;
                    }
                    for ($a = $inici; $a <= $bultos; $a++) {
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
                            $margenSuperiorEtiqueta = -5;
                        } else if ($inicio == 2) {
                            $margenDerecha = 107;
                            $margenSuperior = 0;
                            $margenSuperiorEtiqueta = -5;
                        } else if ($inicio == 3) {
                            $margenDerecha = 0;
                            $margenSuperior = 150;
                            $margenSuperiorEtiqueta = -155;
                        } else if ($inicio == 4) {
                            $margenDerecha = 107;
                            $margenSuperior = 150;
                            $margenSuperiorEtiqueta = -155;
                        }

                        $pdf->SetFont('Courier', 'B', 20);
                        $pdf->Image('./img/gls_logo_bw_small.png', 3 + $margenDerecha, 3 + $margenSuperior, -300);
                        $pdf->Text(65 + $margenDerecha, 10 + $margenSuperior, $velocidad_ruta);
                        $pdf->Rotate(90, 20, 33);
                        $pdf->SetFont('Courier', 'B', 7);
                        $pdf->Text(22 - $margenSuperior, 33 + $margenDerecha, 'DESTINATARIO');
                        $pdf->Rotate(0);
                        $pdf->Rect(20 + $margenDerecha, 12 + $margenSuperior, 80, 0.2, 'F');
                        $pdf->SetFont('Courier', 'B', 8);
                        $pdf->Text(21 + $margenDerecha, 15 + $margenSuperior, $destinatario);
                        $pdf->Text(21 + $margenDerecha, 19 + $margenSuperior, substr($direccionDestino, 0, 43));
                        $pdf->Text(21 + $margenDerecha, 23 + $margenSuperior, substr($direccionDestino, 43, strlen($direccionDestino)));
                        $pdf->Text(21 + $margenDerecha, 27 + $margenSuperior, $codigoPostalDestino);
                        $pdf->Text(31 + $margenDerecha, 27 + $margenSuperior, $poblacionDestino);
                        $pdf->Text(21 + $margenDerecha, 31 + $margenSuperior, $telefonoDestino);
                        $pdf->SetFont('Courier', 'B', 7);
                        $pdf->Text(5 + $margenDerecha, 15 + $margenSuperior, $fechaAlbaran);
                        $pdf->SetFont('Courier', 'B', 20);
                        //Borrar para poner en produccion!
                        $ip = "10.2.232.17";
                        $pdf->Text(5 + $margenDerecha, 25 + $margenSuperior, file_get_contents("http://" . $ip . "/portugalFuera/TSP.php?key=impackta&pass=1524&&CPOrg=" . $codigoPostalOrigen . "&CPDst=" . $codigoPostalDestino . "&codServicio=" . $servicio . "&codHorario=" . $horario));
                        $pdf->SetFont('Courier', 'B', 7);
                        $pdf->Rotate(90, 36, 70);
                        $pdf->i25($margenSuperiorEtiqueta, 35 + $margenDerecha, $albruta[$a], 1.35);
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
                        $pdf->Text(38 + $margenDerecha, 35 + $margenSuperior, $remitente);
                        $pdf->Text(38 + $margenDerecha, 38 + $margenSuperior, $direccionOrigen);
                        $pdf->Text(38 + $margenDerecha, 41 + $margenSuperior, $codigoPostalOrigen);
                        $pdf->Text(48 + $margenDerecha, 41 + $margenSuperior, $poblacionOrigen);
                        
                        if ($idEmpresa == "SAB") {
                            $pdf->Text(76 + $margenDerecha, 45 + $margenSuperior, '6728(526/' . $idCliente . ')');
                        } else {
                            $pdf->Text(76 + $margenDerecha, 45 + $margenSuperior, '6505(739/' . $idCliente . ')');
                        }

                        //TICKET-8355
                        $pdf->Text(38 + $margenDerecha, 50 + $margenSuperior, substr($observaciones, 0, 35));
                        $pdf->Text(38 + $margenDerecha, 53 + $margenSuperior, substr($observaciones, 35, 35));
                        $pdf->Text(38 + $margenDerecha, 56 + $margenSuperior, substr($observaciones, 70, 35));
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
                        $pdf->Text(20 + $margenDerecha, 115 + $margenSuperior, $alb . $subAlbaran);
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5 + $margenDerecha, 120 + $margenSuperior, 'Ref. Cli.:');
                        $pdf->Text(20 + $margenDerecha, 120 + $margenSuperior, $referencia);
                        $inicio = $inicio + 1;
                    }
                }
            } else {
                //NO ESPAÑA Y NO ANDORRA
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
        } elseif ($ruta == 4) {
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



                //FUENTE FONDOS BLANCOS
                $pdf->SetFont('Courier', 'B', 20);
                $pdf->Image('./img/gls_logo_bw_small.png', 3 + $margenDerecha, 3 + $margenSuperior, -300);
                $pdf->Rotate(90, 20, 33);
                $pdf->SetFont('Courier', 'B', 7);
                $pdf->Text(22 - $margenSuperior, 33 + $margenDerecha, 'DESTINATARIO');
                $pdf->Rotate(0);
                $pdf->Rect(20 + $margenDerecha, 12 + $margenSuperior, 80, 0.2, 'F');
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->Text(21 + $margenDerecha, 15 + $margenSuperior, $destinatario);
                $pdf->Text(21 + $margenDerecha, 19 + $margenSuperior, $direccionDestino);
                $pdf->Text(21 + $margenDerecha, 23 + $margenSuperior, $codigoPostalDestino);
                $pdf->Text(31 + $margenDerecha, 23 + $margenSuperior, $poblacionDestino);
                $pdf->Text(71 + $margenDerecha, 27 + $margenSuperior, $telefonoDestino);
                $pdf->SetFont('Courier', 'B', 7);
                $pdf->Text(5 + $margenDerecha, 25 + $margenSuperior, $fechaAlbaran);
                $pdf->Rotate(90, 39, 80);
                $pdf->i25(40 - $margenSuperior, 35 + $margenDerecha, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->Rotate(0);
                $pdf->Rect(35 + $margenDerecha, 32 + $margenSuperior, 65, 0.2, 'F');
                $pdf->Rect(35 + $margenDerecha, 47 + $margenSuperior, 65, 0.2, 'F');
                $pdf->Rect(35 + $margenDerecha, 68 + $margenSuperior, 65, 0.2, 'F');
                $pdf->Rotate(90, 36, 70);
                $pdf->Text(60 - $margenSuperior, 70 + $margenDerecha, 'REMITENTE');
                $pdf->Text(39 - $margenSuperior, 70 + $margenDerecha, 'OBSERVACIONES');
                $pdf->Rotate(0);
                $pdf->SetFont('Courier', '', 8);
                $pdf->Text(38 + $margenDerecha, 35 + $margenSuperior, $remitente);
                $pdf->Text(38 + $margenDerecha, 38 + $margenSuperior, $direccionOrigen);
                $pdf->Text(38 + $margenDerecha, 41 + $margenSuperior, $codigoPostalOrigen);
                $pdf->Text(48 + $margenDerecha, 41 + $margenSuperior, $poblacionOrigen);
                $pdf->Text(80 + $margenDerecha, 45 + $margenSuperior, '' . $idCliente);
                //ticket-8298
                $pdf->Text(38 + $margenDerecha, 50 + $margenSuperior, substr($observaciones, 0, 35));
                $pdf->Text(38 + $margenDerecha, 53 + $margenSuperior, substr($observaciones, 34, strlen($observaciones)));
                $pdf->Text(38 + $margenDerecha, 56 + $margenSuperior, substr($observaciones, 71, strlen($observaciones)));

                $pdf->SetFont('Helvetica', 'B', 20);
                if ($portes == "D") {
                    $pdf->SetFont('Courier', 'B', 8);
                    $pdf->Text(71 + $margenDerecha, 75 + $margenSuperior, "P.DEBIDOS");
                }
                $pdf->SetFont('Helvetica', 'B', 72);
                $pdf->Text(10 + $margenDerecha, 100 + $margenSuperior, 'PALET');
                $pdf->SetFont('Helvetica', 'B', 17);
                $pdf->Text(36 + $margenDerecha, 106 + $margenSuperior, '');
                $pdf->Text(36 + $margenDerecha, 111 + $margenSuperior, $codigoPostalDestino);
                $pdf->Text(72 + $margenDerecha, 111 + $margenSuperior, $a);
                $pdf->Text(76 + $margenDerecha, 111 + $margenSuperior, '/');
                $pdf->Text(79 + $margenDerecha, 111 + $margenSuperior, $bultos);
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->Text(5 + $margenDerecha, 115 + $margenSuperior, 'Alb. Cli.:');
                $pdf->SetFont('Helvetica', 'B', 10);
                $pdf->Text(20 + $margenDerecha, 115 + $margenSuperior, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->Text(5 + $margenDerecha, 120 + $margenSuperior, 'Ref. Cli.:');
                $pdf->Text(20 + $margenDerecha, 120 + $margenSuperior, $referencia);


                $inicio = $inicio + 1;
            }
        } elseif ($ruta == 5) {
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



                //FUENTE FONDOS BLANCOS
                $pdf->SetFont('Courier', 'B', 20);
                $pdf->Image('./img/gls_logo_bw_small.png', 3 + $margenDerecha, 3 + $margenSuperior, -300);
                $pdf->Rotate(90, 20, 33);
                $pdf->SetFont('Courier', 'B', 7);
                $pdf->Text(22 - $margenSuperior, 33 + $margenDerecha, 'DESTINATARIO');
                $pdf->Rotate(0);
                $pdf->Rect(20 + $margenDerecha, 12 + $margenSuperior, 80, 0.2, 'F');
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->Text(21 + $margenDerecha, 15 + $margenSuperior, $destinatario);
                $pdf->Text(21 + $margenDerecha, 19 + $margenSuperior, $direccionDestino);
                $pdf->Text(21 + $margenDerecha, 23 + $margenSuperior, $codigoPostalDestino);
                $pdf->Text(31 + $margenDerecha, 23 + $margenSuperior, $poblacionDestino);
                $pdf->Text(71 + $margenDerecha, 27 + $margenSuperior, $telefonoDestino);
                $pdf->SetFont('Courier', 'B', 7);
                $pdf->Text(5 + $margenDerecha, 25 + $margenSuperior, $fechaAlbaran);
                $pdf->Rotate(90, 39, 80);
                $pdf->i25(40 - $margenSuperior, 35 + $margenDerecha, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->Rotate(0);
                $pdf->Rect(35 + $margenDerecha, 32 + $margenSuperior, 65, 0.2, 'F');
                $pdf->Rect(35 + $margenDerecha, 47 + $margenSuperior, 65, 0.2, 'F');
                $pdf->Rect(35 + $margenDerecha, 68 + $margenSuperior, 65, 0.2, 'F');
                $pdf->Rotate(90, 36, 70);
                $pdf->Text(60 - $margenSuperior, 70 + $margenDerecha, 'REMITENTE');
                $pdf->Text(39 - $margenSuperior, 70 + $margenDerecha, 'OBSERVACIONES');
                $pdf->Rotate(0);
                $pdf->SetFont('Courier', '', 8);
                $pdf->Text(38 + $margenDerecha, 35 + $margenSuperior, $remitente);
                $pdf->Text(38 + $margenDerecha, 38 + $margenSuperior, $direccionOrigen);
                $pdf->Text(38 + $margenDerecha, 41 + $margenSuperior, $codigoPostalOrigen);
                $pdf->Text(48 + $margenDerecha, 41 + $margenSuperior, $poblacionOrigen);
                $pdf->Text(80 + $margenDerecha, 45 + $margenSuperior, '' . $idCliente);
                //ticket-8246
                $pdf->Text(38 + $margenDerecha, 50 + $margenSuperior, substr($observaciones, 0, 35));
                $pdf->Text(38 + $margenDerecha, 53 + $margenSuperior, substr($observaciones, 34, strlen($observaciones)));
                $pdf->Text(38 + $margenDerecha, 56 + $margenSuperior, substr($observaciones, 71, strlen($observaciones)));

                $pdf->SetFont('Helvetica', 'B', 20);
                if ($portes == "D") {
                    $pdf->SetFont('Courier', 'B', 8);
                    $pdf->Text(71 + $margenDerecha, 75 + $margenSuperior, "P.DEBIDOS");
                }
                $pdf->SetFont('Helvetica', 'B', 60);
                $pdf->Text(10 + $margenDerecha, 100 + $margenSuperior, 'GLOBAL');
                $pdf->SetFont('Helvetica', 'B', 17);
                $pdf->Text(36 + $margenDerecha, 106 + $margenSuperior, '');
                $pdf->Text(36 + $margenDerecha, 111 + $margenSuperior, $codigoPostalDestino);
                $pdf->Text(72 + $margenDerecha, 111 + $margenSuperior, $a);
                $pdf->Text(76 + $margenDerecha, 111 + $margenSuperior, '/');
                $pdf->Text(79 + $margenDerecha, 111 + $margenSuperior, $bultos);
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->Text(5 + $margenDerecha, 115 + $margenSuperior, 'Alb. Cli.:');
                $pdf->SetFont('Helvetica', 'B', 10);
                $pdf->Text(20 + $margenDerecha, 115 + $margenSuperior, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->Text(5 + $margenDerecha, 120 + $margenSuperior, 'Ref. Cli.:');
                $pdf->Text(20 + $margenDerecha, 120 + $margenSuperior, $referencia);


                $inicio = $inicio + 1;
            }
        }
    }
}

//comentario para push
$pdf->Output();
