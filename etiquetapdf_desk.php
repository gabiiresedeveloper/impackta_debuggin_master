<?php
include('connect.php');
require('code128.php');

$idCliente = $_GET["idCliente"];
$albaranes = $_GET["albaranes"];
$albaran = explode(";", $albaranes);

$pdf = new PDF_Code128('P', 'mm', array(100, 147));

$consulta = "SELECT idempresa FROM clientes WHERE idcliente='$idCliente' ";
$resultImpr = mysqli_query($link, $consulta);
if ($roweti = mysqli_fetch_array($resultImpr)) {
    $idEmpresa = $roweti[0];
}

for ($b = 0; $b <= count($albaran) - 1; $b++) {
    $alb = substr($albaran[$b], 0, 7);
    $subalb = substr($albaran[$b], 7, 3);

    $consulta = "SELECT a.albaran, a.subAlbaran, a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, 
    a.poblacionDestino, a.servicio, a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, 
    a.telefonoDestino, a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.idCliente, a.aCargo, a.aOrigen, a.albaranPortugal, a.idprovincia, a.paisDestino, 
    velocidad_ruta(a.serviciocompleto)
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
        $velocidad_ruta = $roweti[32];

        if (mb_strtoupper($paisDestino, 'UTF-8') == "ESPAÑA" || mb_strtoupper($paisDestino, 'UTF-8') == "ANDORRA") {
            $consulta = "SELECT nombre FROM provincias WHERE idprovincia='$idProvincia'";
            $resultado = mysqli_query($link, $consulta);
            if ($roweti = mysqli_fetch_array($resultado)) {
                $nombreProvincia = $roweti[0];
            }

            $consulta = "SELECT mapeo, siglas, siglas2, horario FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='6'";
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

            $albruta = [];
            array_push($albruta, "dummy");

            $consulta = "SELECT albruta FROM matchingalbruta  WHERE albmyimpackta='$albaran[$b]'";
            $resultMatching = mysqli_query($link, $consulta);
            if ($rowetiMatching = mysqli_fetch_array($resultMatching)) {
                $CCBB = $rowetiMatching['albruta'];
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
                for ($a = 1; $a <= $bultos; $a++) {
                    $pdf->AddPage();
                    $pdf->SetFont('Courier', 'B', 20);
                    $pdf->Image('./img/gls_logo_bw_small.png', 3, 3, -300);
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
                    $pdf->Text(5, 15, $fechaAlbaran);
                    $pdf->SetFont('Courier', 'B', 20);
                    //Borrar para poner en produccion!
                    $ip = "10.2.232.17";
                    $pdf->Text(5, 25, file_get_contents("http://" . $ip . "/portugalFuera/TSP.php?key=impackta&pass=1524&&CPOrg=" . $codigoPostalOrigen . "&CPDst=" . $codigoPostalDestino . "&codServicio=" . $servicio . "&codHorario=" . $horario));
                    $pdf->SetFont('Courier', 'B', 7);
                    $pdf->Rotate(90, 36, 70);
                    $pdf->i25(5, 35, $albruta[$a]);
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
                    $pdf->Text(20, 115, $alb . $subAlbaran);
                    $pdf->SetFont('Helvetica', '', 10);
                    $pdf->Text(5, 120, 'Ref. Cli.:');
                    $pdf->Text(20, 120, $referencia);
                }
            }
        }
    }
}

$pdf->Output();
