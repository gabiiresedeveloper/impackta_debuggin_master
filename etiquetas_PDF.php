<?php
include('connect.php');
require('code128.php');

$albaranes = '';
$idCliente = $_SESSION["idCliente"];
$nombreFicheros = [];

//AC-111/AC-116 si viene por parametro que es recogida, la hacemos, sino es envio.
$tipo = "envio";

if (isset($_GET["tipo"])) {
    $tipo = $_GET["tipo"];
    $albaranes = $_GET["albaranes"];
    $albaranes = json_decode($albaranes);
} else {
    $albaranes = $_POST["albaranes"];
}

$pdf = new PDF_Code128('L', 'mm', array(100, 150));

if ($tipo == "envio") {
    //                      0           1               2           3                   4               5               6               7                   8               9                   10              11      12                  13              14      15       16         17          18              19       20     21          22                  23                  24                  25              26          27              28      29                           
    $consulta = "SELECT a.albaran, a.subAlbaran, a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, a.poblacionDestino, a.servicio, a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, a.telefonoDestino, a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.idCliente, a.aCargo, a.aOrigen, a.albaranPortugal, a.ruta, a.paisDestino, a.idProvincia, velocidad_ruta(a.serviciocompleto), a.sabado, a.idEmpresa  FROM albaranes a left JOIN agencias ag ON a.aDestino=ag.idAgencia 
WHERE serviciocompleto IN (" . implode(",", $albaranes) . ");";

    $resultImpr = mysqli_query($link, $consulta);
    while ($roweti = mysqli_fetch_array($resultImpr)) {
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
        $servicioOriginal = $roweti[10];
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
        $idRuta = $roweti[30];
        $paisDestino = $roweti[31];
        $idProvincia = $roweti[32];
        $velocidad_ruta = $roweti[33];
        $sabado = $roweti[34];
        $idEmpresa = $roweti[35];
        //MAPEO EL SERVICIO
        //SEGUN PAIS///////////////////////////////////////////////////
        if (mb_strtoupper($paisDestino, 'UTF-8') == "ESPAÑA" || mb_strtoupper($paisDestino, 'UTF-8') == "ANDORRA") {
            $internacional = false;
            $consulta2 = "SELECT mapeo FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='$idRuta'";
            $resultImpr2 = mysqli_query($link, $consulta2);
            if ($roweti2 = mysqli_fetch_array($resultImpr2)) {
                $servicio = $roweti2[0];
            } else {
                $servicio = "000";
            }
        } else {
            $consulta2 = "SELECT mapeo FROM rutasserviciosinternacional WHERE idServicio='$servicio' AND idRuta='$idRuta'";
            $internacional = true;
            $resultImpr2 = mysqli_query($link, $consulta2);
            if ($roweti2 = mysqli_fetch_array($resultImpr2)) {
                $servicio = $roweti2[0];
            } else {
                $servicio = "000";
            }
        }
        if ($idRuta == '1') {
            for ($a = 1; $a <= $bultos; $a++) {
                $pdf->AddPage('L');
                //LOGO ETIQUETA
                $pdf->Image('logoetiqueta.jpg', 5, 3, 50);
                //FUENTE FONDOS BLANCOS
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->SetTextColor(255);
                $pdf->Rect(5, 25, 65, 2.8, 'F');
                $pdf->Text(6, 27.2, 'DESTINATARIO:');
                $pdf->Text(40, 27.2, 'T.DEST: ' . $telefonoDestino);
                $pdf->Rect(5, 54, 65, 2.8, 'F');
                $pdf->Text(6, 56.2, 'REMITENTE:');
                $pdf->Text(40, 56.2, 'T.REM: ' . $telefonoOrigen);
                $pdf->Rect(5, 67, 65, 2.8, 'F');
                $pdf->Text(6, 69.2, 'OBSERVACIONES:');
                $pdf->Rect(5, 78, 17, 2.8, 'F');
                $pdf->Rect(5, 78, 65, 2.8);
                $pdf->Text(6, 80, 'CONTACTO:');
                $pdf->Rect(5, 80.8, 17, 2.8, 'F');
                $pdf->Rect(5, 80.8, 65, 2.8);
                $pdf->Rect(5, 80.8, 45, 2.8);
                $pdf->Text(6, 83, 'ALB.REC:');
                //TEXTO EN NEGRO
                $pdf->SetTextColor(0);
                //CLIENTE
                $pdf->Text(51, 83, 'CL: ' . $cliente);
                //FUENTE SERVICIO
                $pdf->SetFont('Times', 'B', 30);
                //SERVICIO SIN LETRA
                $ser = substr($servicio, 0, 2);
                //SERVICIO
                if (empty($albaranPortugal)) {
                    $pdf->Text(48, 9, $servicio);
                } else {
                    $pdf->Text(48, 9, $ser);
                }
                //FUENTE REFERENCIA
                $pdf->SetFont('Courier', '', 8);
                //REFERENCIA
                $pdf->Text(6, 24, 'REF: ' . $referencia);
                //FUENTE FECHA BULTOS
                $pdf->SetFont('Courier', 'B', 14);
                //FECHA
                $pdf->Text(47, 24, $fechaAlbaran);
                //BULTOS
                $bul = $a;
                if (strlen($bul) == 1) {
                    $bul = '00' . $bul;
                } elseif (strlen($bul) == 2) {
                    $bul = '0' . $bul;
                }
                $pdf->Text(47, 19, $a . "/" . $bultos);
                //FUENTE REMITENTE Y DESTINATARIO
                $pdf->SetFont('Courier', 'B', 10);
                //DESTINATARIO
                if (strlen($destinatario) > 30) {
                    $destinatario1 = substr($destinatario, 0, 30);
                    $destinatario2 = substr($destinatario, 31, 30);
                    $pdf->Text(6, 30.5, $destinatario1);
                    $pdf->Text(6, 33.5, $destinatario2);
                } else {
                    $pdf->Text(6, 30.5, $destinatario);
                }
                //REMITENTE
                $pdf->Text(6, 59.5, $remitente);
                //FUENTE DIRECCIONES, OBSERVACIONES, PESO, PORTES, REEMBOLSO Y CODIGO DE BARRAS
                $pdf->SetFont('Courier', '', 10);
                //DIRECCION DESTINATARIO
                if (strlen($direccionDestino) > 30) {
                    $direccionDestino1 = substr($direccionDestino, 0, 30);
                    $direccionDestino2 = substr($direccionDestino, 31, 30);
                    $pdf->Text(6, 37, $direccionDestino1);
                    $pdf->Text(6, 40.5, $direccionDestino2);
                } else {
                    $pdf->Text(6, 37, $direccionDestino);
                }
                //DIRECCION REMITENTE
                $direccionOrigen = substr($direccionOrigen, 0, 30);
                $pdf->Text(6, 62.7, $direccionOrigen);
                //CP Y POBLACION REMITENTE
                $cpPoblaOrigen = $codigoPostalOrigen . " " . $poblacionOrigen;
                $direccicpPoblaOrigenonOrigen = substr($cpPoblaOrigen, 0, 30);
                $pdf->Text(6, 66, $cpPoblaOrigen); // POBLACION Y CP REMITENTE
                //OBSERVACIONES
                if (strlen($observaciones) > 30) {
                    $observaciones1 = substr($observaciones, 0, 30);
                    $observaciones2 = substr($observaciones, 31, 30);
                    $pdf->Text(6, 72.5, $observaciones1);
                    $pdf->Text(6, 76, $observaciones2);
                } else {
                    $pdf->Text(6, 72.5, $observaciones);
                }
                //FUENTE NUMERO ALBARAN, PESO, REEMBOLSO, Y PORTES
                $pdf->SetFont('Courier', '', 9);
                //PESO
                $pdf->Text(72, 82, 'KG: ' . $peso);
                //REEMBOLSO
                if ($rembolso > 0) {
                    if (empty($albaranPortugal)) {
                        $pdf->Text(72, 60, 'REEMB: ' . $rembolso);
                    } else {
                        $pdf->SetFont('Courier', 'B', 7);
                        $pdf->Line(72, 57, 95, 57);
                        $pdf->Line(72, 57, 83, 48);
                        $pdf->Line(95, 57, 83, 48);
                        $pdf->Text(79, 52.5, 'CONTRA');
                        $pdf->Text(76.5, 54.5, 'REEMBOLSO');
                        $pdf->Text(73.5, 56.6, 'REMBOUTSEMENT');
                        if ($a == 1) {
                            $pdf->SetFont('Courier', '', 9);
                            $pdf->Text(72, 60, 'REEMB: ' . $rembolso);
                        } else {
                            $pdf->SetFont('Courier', '', 6);
                            $pdf->Text(90, 50, 'Remessa a Cobrar');
                            $pdf->Text(92, 53, 'Verifique ' . $albaranPortugal);
                        }
                    }
                }
                $pdf->SetFont('Courier', '', 9);
                //PORTES
                if ($portes == "P") {
                    $pdf->Text(72, 63, 'P.PAGADOS');
                } else {
                    $pdf->Text(72, 63, 'P.DEB');
                }
                //CODIGO DE BARRAS
                $pdf->Text(75, 24, 'Exped. ' . $aOrigen . "-" . $aCargo . "-" . $alb . $subAlbaran . "-" . $bul);
                //FUENTE POBLACION DESTINO
                $pdf->SetFont('Courier', 'B', 15);
                //CP Y POBLACION DESTINO
                if (strlen($poblacionDestino) > 14) {
                    $pdf->Text(6, 47, $codigoPostalDestino);
                    $pdf->Text(6, 52, $poblacionDestino);
                } else {
                    $pdf->Text(6, 47, $codigoPostalDestino . " " . $poblacionDestino);
                }
                //FUENTE AVISOS, RT, SB, EC
                $pdf->SetFont('Courier', 'B', 20);
                //CON RETORNO
                if ($retorno == "S") {
                    if (empty($albaranPortugal)) {
                        $pdf->Text(72, 70, 'RT');
                    } else {
                        $pdf->Text(72, 77, 'BACK');
                    }
                }
                //ENTREGA SABADO
                if ($sabado == "S") {
                    if (empty($albaranPortugal)) {
                        $pdf->Text(88, 70, 'SB');
                    } else {
                        $pdf->Text(86, 70, 'SAB');
                    }
                }
                // ALBARAN CLIENTE
                if ($albaranCliente == "S") {
                    if (empty($albaranPortugal)) {
                        $pdf->Text(80, 70, 'EC');
                    } else {
                        $pdf->Text(72, 70, 'DDA');
                    }
                }
                //FUENTE AGENCIA DESTINO
                $pdf->SetFont('Courier', 'B', 26);
                //SERVICIO
                $pdf->Text(5, 95, $aDestino . " " . $aDestinoNombre);
                //FUENTE DIRECCIONAMIENTO
                $pdf->SetFont('Courier', '', 6);
                for ($i = strlen($codigoPostalDestino); $i <= 4; $i++)
                    $codigoPostalDestino = "0" . $codigoPostalDestino;
                //COGIDO DE BARRAS
                $code = $aOrigen . $aCargo . $alb . $subAlbaran . $bul;
                $pdf->Code128(68, 1, $code, 81, 19);
                //DIRECCIONAMIENTO
                $pdf->Text(100, 87, 'Direccionamiento: ' . $aDestino . '-' . $codigoPostalDestino . '-' . $ser . '-1');
                if (is_numeric($codigoPostalDestino)) {
                    //CODIGO DE BARRAS DIRECCIONAMIENTO
                    $pdf->i25(100, 55, $aDestino . $codigoPostalDestino . $ser . '1');
                } else {
                    $cp = "";
                    $longitud = strlen($codigoPostalDestino);
                    for ($i = 0; $i <= $longitud; $i++) {
                        $current = substr($codigoPostalDestino, $i, 1);
                        if (is_numeric($current)) {
                            $cp = $cp . $current;
                        }
                    }
                    //CODIGO DE BARRAS DIRECCIONAMIENTO
                    $pdf->i25(100, 55, $aDestino . $cp . $ser . '1');
                }
                //CODIGO DE BARRAS PORTUGAL
                if (!empty($albaranPortugal)) {
                    $pdf->SetFont('Courier', 'B', 7);
                    $pdf->Text(90, 27, 'OBJETO PERTENECE A REMESSA ' . $albaranPortugal);
                    $pdf->SetFont('Courier', 'B', 9);
                    if ($a == 1) {
                        $pdf->Code128(74, 28, $albaranPortugal, 75, 19);
                        $pdf->Text(120, 50, $albaranPortugal);
                    } else {
                        $albPt = substr($albaranPortugal, 2, 8);
                        $albPt = $albPt + $a - 2;
                        for ($x = strlen($albPt); $x < 8; $x++) {
                            $albPt = "0" . $albPt;
                        }
                        $total = 0;
                        $pos9 = 0;
                        $inicio = substr($albaranPortugal, 0, 2);
                        $pos1 = substr($albPt, 0, 1);
                        $pos2 = substr($albPt, 1, 1);
                        $pos3 = substr($albPt, 2, 1);
                        $pos4 = substr($albPt, 3, 1);
                        $pos5 = substr($albPt, 4, 1);
                        $pos6 = substr($albPt, 5, 1);
                        $pos7 = substr($albPt, 6, 1);
                        $pos8 = substr($albPt, 7, 1);
                        $pos1 = $pos1 * 8;
                        $pos2 = $pos2 * 6;
                        $pos3 = $pos3 * 4;
                        $pos4 = $pos4 * 2;
                        $pos5 = $pos5 * 3;
                        $pos6 = $pos6 * 5;
                        $pos7 = $pos7 * 9;
                        $pos8 = $pos8 * 7;
                        $total = $pos1 + $pos2 + $pos3 + $pos4 + $pos5 + $pos6 + $pos7 + $pos8;
                        $total = $total % 11;
                        if ($total == 0)
                            $pos9 = 5;
                        elseif ($total == 1)
                            $pos9 = 0;
                        else
                            $pos9 = 11 - $total;
                        $albPt = $inicio . $albPt . $pos9 . "PT";
                        $pdf->Code128(74, 28, $albPt, 75, 19);
                        $pdf->Text(120, 50, $albPt);
                    }
                }
            }
        } else if ($idRuta == '6') {
            if ($internacional == true) {
                //$eti = "http://10.2.232.17/portugalFuera/etiqueta_envio_int.php?pdf=''&key=impackta&pass=1524&alb=" . $alb . $subAlbaran;
                // $d = new DateTime();
                // $nombreArchivo = $idCliente;
                // $nombreArchivo .= $d->format('Gis');
                // $nombreArchivo .= rand(10000, 99999);
                $pathh = explode("/", $_SERVER['PHP_SELF'])[1];
                $eti = "http://" . $_SERVER['HTTP_HOST'] . "/" . $pathh . "/etiqueta_envio_int_mas.php?pdf&key=impackta&pass=1524&mode=PNG&alb=" . $alb . $subAlbaran;

                $etiqueta = file_get_contents($eti);

                //$pdff = fopen('etiquetasMasivas/' . $nombreArchivo . '.pdf', 'w');

                file_put_contents('./tmp_apli/' . $alb . $subAlbaran . '_1.png', base64_decode($etiqueta));

                $pdf->AddPage('P');
                $pdf->Image('./tmp_apli/' . $alb . $subAlbaran . "_1.png", 0, 0, 0, 145, 'PNG');

                //fwrite($pdff, base64_decode($etiqueta));

                //close output file
                //fclose($pdff);
                //echo $etiqueta;
                //array_push($nombreFicheros, $nombreArchivo);
            } else {
                $consulta = "SELECT nombre FROM provincias WHERE idprovincia='$idProvincia'";
                $resultado = mysqli_query($link, $consulta);
                if ($roweti0 = mysqli_fetch_array($resultado)) {
                    $nombreProvincia = $roweti0[0];
                }
                //MAPEO EL SERVICIO
                $consulta = "SELECT mapeo, siglas, siglas2, horario FROM rutasservicios WHERE idServicio='$servicioOriginal' AND idRuta='6'";
                $resultImpr14 = mysqli_query($link, $consulta);
                if ($roweti14 = mysqli_fetch_array($resultImpr14)) {
                    $servicio = $roweti14[0];
                    $nomServ = $roweti14[1];
                    $nomHorario = $roweti14[2];
                    $horario = $roweti14[3];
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
                $consulta = "SELECT albruta "
                    . "FROM matchingalbruta "
                    . "WHERE "
                    . "albmyimpackta='" . $alb . $subAlbaran . "'";
                $result = mysqli_query($link, $consulta);
                while ($row = mysqli_fetch_array($result)) {
                    array_push($albruta, $row[0]);
                }
                for ($a = 1; $a <= $bultos; $a++) {
                    $pdf->AddPage('P');
                    //FUENTE FONDOS BLANCOS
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
                    $pdf->Text(21, 19, substr($direccionDestino, 0, 39));
                    $pdf->Text(21, 23, substr($direccionDestino, 39, strlen($direccionDestino)));
                    $pdf->Text(21, 27, $codigoPostalDestino);
                    $pdf->Text(31, 27, $poblacionDestino);
                    $pdf->Text(21, 31, $nombreProvincia);
                    $pdf->Text(71, 31, $telefonoDestino);
                    $pdf->SetFont('Courier', 'B', 7);
                    $pdf->Text(5, 15, $fechaAlbaran);
                    $pdf->SetFont('Courier', 'B', 20);
                    //Borrar para poner en produccion!
                    $ip = "10.2.232.17";
                    $pdf->Text(5, 25, file_get_contents("http://" . $ip . "/portugalFuera/TSP.php?key=impackta&pass=1524&&CPOrg=" . $codigoPostalOrigen . "&CPDst=" . $codigoPostalDestino . "&codServicio=" . $servicio . "&codHorario=" . $horario));
                    $pdf->SetFont('Courier', 'B', 7);
                    $pdf->Rotate(90, 36, 70);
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
                    if ($idEmpresa == "SAB") {
                        $pdf->Text(80, 45, '6728(526/' . $idCliente . ')');
                    } else {
                        $pdf->Text(80, 45, '6505(739/' . $idCliente . ')');
                    }
                    $pdf->Text(38, 50, substr($observaciones, 0, 39));
                    $pdf->Text(38, 53, substr($observaciones, 39, strlen($observaciones)));
                    $pdf->SetFont('Helvetica', 'B', 20);
                    $pdf->Text(36, 75, $nomServ);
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
        } else if ($idRuta == '4') {
            //$pdf = new PDF_Code128('P', 'mm', array(100, 147));
            for ($a = 1; $a <= $bultos; $a++) {
                $pdf->AddPage('P');
                //FUENTE FONDOS BLANCOS
                $pdf->SetFont('Courier', 'B', 20);
                $pdf->Image('./img/gls_logo_bw_small.png', 3, 3, -300);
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
                $pdf->Text(21, 27, $nombreProvincia);
                $pdf->Text(71, 27, $telefonoDestino);
                $pdf->SetFont('Courier', 'B', 7);
                $pdf->Text(5, 25, $fechaAlbaran);
                $pdf->Rotate(90, 39, 80);
                $pdf->i25(40, 35, $alb . $subAlbaran . str_pad($a, 4, "0", STR_PAD_LEFT));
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
                if ($portes == "D") {
                    $pdf->SetFont('Courier', 'B', 8);
                    $pdf->Text(71, 75, "P.DEBIDOS");
                }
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
                $pdf->Text(20, 115, $alb . $subAlbaran . str_pad($a, 4, "0", STR_PAD_LEFT));
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->Text(5, 120, 'Ref. Cli.:');
                $pdf->Text(20, 120, $referencia);
            }
        }
    }
    $nomm = rand(1000, 999999);
    $pdf->Output("etiquetasMasivas/" . $idCliente . $nomm . ".pdf", "F");
    $t = [];
    array_push($t, 'etiquetasMasivas/' . $idCliente . $nomm . '.pdf');
    echo json_encode($t);
} else {
    //AC-111/AC-116
    //1 determinamos las recogidas que son internacionales y cuales no.
    $select = "select r.idRecogida, if(r.paisOrigen = 'ESPAÑA' and r.paisDestino = 'ESPAÑA', 'NACIONAL', 'INTERNACIONAL') as procedencia, CONCAT(r.albaranRecogida, r.subAlbaranRecogida) from recogidas r where r.idRecogida in (" . implode(",", $albaranes)  . ") order by procedencia;";
    $resultProcedencia = mysqli_query($link, $select);
    $nombreetiqueta = date("U");
    $arrayIdRecogidasNacionales = [];
    $arrayIdRecogidasInternacionales = [];
    while ($row = mysqli_fetch_array($resultProcedencia)) {
        if ($row[1] == "INTERNACIONAL") {
            array_push($arrayIdRecogidasInternacionales, $row[0]);
        } else {
            array_push($arrayIdRecogidasNacionales, $row[2]);
        }
    }

    //ahora, de los nacionales hago la llamada al WS de etiquetas.
    $textoEtiquetas = "";
    for ($i = 0; $i < count($arrayIdRecogidasNacionales); $i++) {
        $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

        $XML = '<?xml version="1.0" encoding="utf-8"?>
        <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
        <soap12:Body>
        <EtiquetaEnvio xmlns="http://www.asmred.com/">
        <codigo>' . $arrayIdRecogidasNacionales[$i] . '</codigo>
        <tipoEtiqueta>PNG</tipoEtiqueta>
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

        $nomm = rand(1000, 999999);
        for ($c = 0; $c < count($arr); $c++) {
            file_put_contents('./etiquetasMasivas/' . $arrayIdRecogidasNacionales[$i] . $nomm . '_' . $c . '.png', base64_decode($arr[$c]));
            $pdf->AddPage('P');
            $pdf->Image('./etiquetasMasivas/' . $arrayIdRecogidasNacionales[$i] . $nomm . '_' . $c . ".png", 0, 0, 0, 145, 'PNG');
        }
    }

    for ($ii = 0; $ii < count($arrayIdRecogidasInternacionales); $ii++) {
        $consulta = "SELECT 
                fecha,
                referencia,
                remitente,
                direccionOrigen,
                codigoPostalOrigen,
                poblacionOrigen,
                telefonoOrigen,
                emailOrigen,
                destinatario,
                direccionDestino,
                codigoPostalDestino,
                poblacionDestino,
                telefonoDestino,
                movilDestino,
                emailDestino,
                observacionesRecogida,
                observacionesEnvio,
                bultos
            FROM
                recogidas
            WHERE 
                idrecogida = '" . $arrayIdRecogidasInternacionales[$ii] . "';";
        $sqlEtiquetas = mysqli_query($link, $consulta);

        while ($row = mysqli_fetch_array($sqlEtiquetas, MYSQLI_ASSOC)) {
            $fecha = $row["fecha"];
            $referencia = $row["referencia"];
            $remitente = $row["remitente"];
            $direccionOrigen = $row["direccionOrigen"];
            $codigoPostalOrigen = $row["codigoPostalOrigen"];
            $poblacionOrigen = $row["poblacionOrigen"];
            $telefonoOrigen = $row["telefonoOrigen"];
            $emailOrigen = $row["emailOrigen"];
            $destinatario = $row["destinatario"];
            $direccionDestino = $row["direccionDestino"];
            $codigoPostalDestino = $row["codigoPostalDestino"];
            $poblacionDestino = $row["poblacionDestino"];
            $telefonoDestino = $row["telefonoDestino"];
            $movilDestino = $row["movilDestino"];
            $emailDestino = $row["emailDestino"];
            $observacionesRecogida = $row["observacionesRecogida"];
            $observacionesEnvio = $row["observacionesEnvio"];
            $bultos = $row["bultos"];

            for ($i = 0; $i < $bultos; $i++) {
                $pdf->AddPage('P');
                $pdf->SetFont('Courier', 'B', 20);
                $pdf->Image('./img/gls_logo_bw_small.png', 3, 3, -300);
                $pdf->SetFont('Courier', 'B', 12);
                $pdf->Text(5, 35, 'Date: ' . $fecha);
                $pdf->Text(5, 42, 'Ref: ' . $referencia);
                $pdf->Text(5, 49, '__________________________________');
                $pdf->Text(5, 56, 'SENDER');
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->Text(5, 62, $remitente);
                $pdf->Text(5, 66, $direccionOrigen);
                $pdf->Text(5, 70, $codigoPostalOrigen . " | " . $poblacionOrigen);
                $pdf->Text(5, 74, $telefonoOrigen . " | " . $emailOrigen);
                $pdf->Text(5, 78, $observacionesRecogida);
                $pdf->SetFont('Courier', 'B', 12);
                $pdf->Text(5, 82, '__________________________________');
                $pdf->Text(5, 89, 'RECIPIENT');
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->Text(5, 95, $destinatario);
                $pdf->Text(5, 99, $direccionDestino);
                $pdf->Text(5, 103, $codigoPostalDestino . "|" . $poblacionDestino);
                $pdf->Text(5, 107, $telefonoDestino . "|" . $movilDestino);
                $pdf->Text(5, 111, $emailDestino);
                $pdf->Text(5, 115, $observacionesEnvio);
                $pdf->SetFont('Courier', 'B', 12);
                $pdf->Text(5, 119, '__________________________________');
            }
        }
    }

    $pdf->output();
}
