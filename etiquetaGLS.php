<?php

//en la etiqueta no deberian mostrarse los errores que puedan ocurrir. Acordarse de quitar en caso de debug.
//error_reporting(0);

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$remanentes = array();

$bultosOriginales = -1;
if (isset($_GET["bultosOriginales"])) {
    $bultosOriginales = $_GET["bultosOriginales"];
}

$bultosAgregados = -1;
if (isset($_GET["bultosAgregados"])) {
    $bultosAgregados = $_GET["bultosAgregados"];
}

$idCliente = $_SESSION["idCliente"];

if (isset($_GET["zpl"])) {
    $etiquetaEspecial = true;
} else {
    $etiquetaEspecial = false;

    if (isset($_GET["albaran"])) {
        $alba = $_GET["albaran"];
        $albaran = explode(",", $alba);
    }

    if (isset($_GET["albruta"])) {
        $albruta = json_decode($_GET["albruta"]);
    }
}

$impresionPorBultos = false;

//capturamos, si existe el DATA, siginifica que viene info de bultos
if (isset($_GET["data"])) {
    $obj = json_decode($_GET["data"]);
    $tipoImpresion = $obj->tipo;
    if ($tipoImpresion == "unica") {
        $nroEtiquta = $obj->numero;
    } else {
        $desdeEti = $obj->desde;
        $hastaEti = $obj->hasta;
    }
    $albaran = [];
    array_push($albaran, $obj->albaran);
    $impresionPorBultos = true;
}

//capturamos, si existe el MODO.
//Esto se usa para unir los archivos similares de impresion
// - modo -> ZPL_JSON devulve el zpl en formato JSON sin bajar el archivo. Se usa para las impresiones MAC.

$modo = "0";

if (isset($_GET["modo"])) {
    $modo = $_GET["modo"];
}

if ($etiquetaEspecial) {
    header("Content-type: application/octet");
    $nombreetiqueta = Date("U");
    header("Content-Disposition: attachment; filename=\"$nombreetiqueta.tle\"");
    echo json_decode($_POST["etiqueta"]);
    exit();
}

//Esta query se puede cambiar por $_SESSION["tipoImpresion"], pero como se consulta la empresa, se queda? #FFC
$consulta = "SELECT imprimirPdf, imprimirCalibracion, idempresa FROM clientes WHERE idCliente='$idCliente'";
$resultImpr = mysqli_query($link, $consulta);
if ($roweti = mysqli_fetch_array($resultImpr)) {
    $imprimirPdf = $roweti['imprimirPdf'];
    $calibrar = $roweti['imprimirCalibracion'];
    $idEmpresa = $roweti['idempresa'];
}

//invocamos biblioteca de PDF por si la vamos a usar.
require('code128.php');
$pdf = new PDF_Code128('P', 'mm', array(100, 147));

//Aqui se almacenara el zpl.
$texto = "";

//recorremos todos los albaranes que nos han pasado en $_GET["albaran"]
for ($b = 0; $b <= count($albaran) - 1; $b++) {
    $alb = substr($albaran[$b], 0, 7);
    $subalb = substr($albaran[$b], 7, 3);
    $consulta = "SELECT inactivo FROM albaranes WHERE serviciocompleto='$albaran[$b]'";
    $resultImpr = mysqli_query($link, $consulta);
    if ($roweti = mysqli_fetch_array($resultImpr)) {
        $inactivo = $roweti['inactivo'];
    }

    //HardCode etiquetas clientes
    if ($inactivo == "1" && $idCliente != "50033" && $idCliente != "4674") {
        $pdf->AddPage();
        $pdf->SetFont('Courier', 'B', 14);
        $pdf->Text(5, 10, 'Envio pendiente de aprobacion.');
        $pdf->Output();
        exit();
    }

    //consultamos datos del envio
    $consulta = "SELECT 
                    a.albaran, 
                    a.subAlbaran, 
                    a.remitente, 
                    a.direccionOrigen, 
                    a.poblacionOrigen, 
                    a.observaciones, 
                    a.referencia, 
                    a.destinatario, 
                    a.direccionDestino, 
                    a.poblacionDestino, 
                    a.servicio, 
                    a.aDestino, 
                    a.codigoPostalDestino, 
                    a.sabado, 
                    a.retorno, 
                    a.fecha, 
                    a.portes, 
                    a.importePortes, 
                    a.rembolso, 
                    a.bultos, 
                    a.peso, 
                    ag.nombre, 
                    a.telefonoDestino, 
                    a.codigoPostalOrigen, 
                    a.telefonoOrigen, 
                    a.albaranCliente, 
                    a.idCliente, 
                    a.aCargo, 
                    a.aOrigen, 
                    a.albaranPortugal, 
                    a.idprovincia, 
                    a.paisDestino, 
                    velocidad_ruta(a.serviciocompleto),
                    a.ruta,
                    a.sabado
                FROM albaranes a 
                JOIN agencias ag ON a.aDestino=ag.idAgencia 
                WHERE a.serviciocompleto ='" . $albaran[$b] . "' 
                AND a.idcliente='$idCliente' ";

    $resultImpr = mysqli_query($link, $consulta);

    //cogemos todos los datos.
    if ($roweti = mysqli_fetch_array($resultImpr)) {
        $alb = $roweti[0];
        $subAlbaran = $roweti[1];
        $remitente = $roweti[2];
        $direccionOrigen = $roweti[3];
        $poblacionOrigen = $roweti[4];
        $observaciones = $roweti[5];
        $referencia = $roweti[6];
        $destinatario = $roweti[7];
        $direccionDestino = $roweti[8];
        $poblacionDestino = $roweti[9];
        $servicio = $roweti[10];
        $aDestino = $roweti[11];
        $codigoPostalDestino = $roweti[12];
        $sabado = $roweti[13];
        $retorno = $roweti[14];
        $fechaAlbaran = $roweti[15];
        $portes = $roweti[16];
        $importePortes = $roweti[17];
        $rembolso = $roweti[18];
        $bultos = $roweti[19];
        $peso = $roweti[20];
        $aDestinoNombre = $roweti[21];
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
        $idRuta = $roweti[33];
        $sabado = $roweti[34];

        $dia = substr($fechaAlbaran, 8, 2);
        $mes = substr($fechaAlbaran, 5, 2);
        $ano = substr($fechaAlbaran, 2, 2);
        $fechaAlbaran = $dia . "/" . $mes . "/" . $ano;
    }

    //Si es un envio nacional (ESPAÑA, ANDORRA)
    if (mb_strtoupper($paisDestino, 'UTF-8') == "ESPAÑA" || mb_strtoupper($paisDestino, 'UTF-8') == "ANDORRA") {
        $consulta = "SELECT nombre FROM provincias WHERE idprovincia='$idProvincia'";
        $resultado = mysqli_query($link, $consulta);
        if ($roweti = mysqli_fetch_array($resultado)) {
            $nombreProvincia = $roweti[0];
        }

        //consultamos el mapeo por IDRUTA
        $consulta = "SELECT mapeo, siglas, siglas2, horario FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='$idRuta'";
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

        if (isset($_GET["esp"])) {
            //Impresion en Zebra/ZPL
            //Esto se puede cambiar por varible de session #FFC
            if ($imprimirPdf == "N") {
                //definimos el modo de descarga como binario.
                header("Content-type: application/octet");
                $nalbaran = Date("U");
                header("Content-Disposition: attachment; filename=\"" . $nalbaran . ".tle\"");
                //Faltatan datos, por lo tanto lo notifico en la impresion.
                if ($destinatario == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $texto .= "^XA^BY3" . "\r\n";
                    $texto .= "^CI28" . "\r\n";
                    $texto .= "^LL900" . "\r\n";
                    $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                    $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                    $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                    $texto .= "^XZ" . "\r\n";
                } else {
                    for ($a = 1; $a <= $bultos; $a++) {
                        $texto .= "^XA^BY3" . "\r\n";
                        $texto .= "^CI28" . "\r\n";
                        $texto .= "^LL900" . "\r\n";
                        $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                        $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                        $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                        $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 36) . "^FS" . "\r\n";
                        $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 37) . "^FS" . "\r\n";
                        $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
                        $texto .= "^FO10,160^ARN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
                        $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                        $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                        $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                        $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";
                        if (strlen($observaciones) > 43) {
                            $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";

                            if (strlen($observaciones) > 86) {
                                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                            } else {
                                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                            }
                        } else {
                            $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
                        }
                        if ($rembolso > 0) {
                            $texto .= "^FO300,500^ATN,10,10^FDREEMBOLSO^FS" . "\r\n";
                        }
                        $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                        if ($portes == "D") {
                            $texto .= "^FO600,545^ATN,10,10^FDP.DEBIDOS^FS" . "\r\n";
                        }
                        $texto .= "^FO100,580^AVN,150,60^FDServcio ESPECIAL^FS" . "\r\n";
                        $texto .= "^FO300,840^AUN,50,50^FD" . $codigoPostalDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
                        $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO10,300^B2B,200,Y,N,N^FD" . $alb . $subAlbaran . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^FO10,905^ADN,1,1^FD Albaran^FS" . "\r\n";
                        $texto .= "^FO110,895^ASN,1,1^FD" . $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^XZ" . "\r\n";
                    }
                }
            } else {
                //Impresion en PDF
                $pdf = new PDF_Code128('P', 'mm', array(100, 147));
                if ($aDestinoNombre == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $pdf->AddPage();
                    $pdf->SetFont('Courier', 'B', 20);
                    $pdf->SetFont('Helvetica', 'B', 72);
                    $pdf->Text(36, 100, 'INVALIDO');
                } else {

                    for ($a = 1; $a <= $bultos; $a++) {
                        $pdf->AddPage();
                        $pdf->SetFont('Courier', 'B', 20);
                        $pdf->Text(5, 10, 'IMPACKTA');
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
                        $pdf->i25(40, 35, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Courier', 'B', 8);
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
                        $pdf->SetFont('Helvetica', 'B', 42);
                        $pdf->Text(3, 100, 'Servicio ESP');
                        $pdf->SetFont('Helvetica', 'B', 17);
                        $pdf->Text(36, 106, '');
                        $pdf->Text(36, 111, $codigoPostalDestino);
                        $pdf->Text(72, 111, $a);
                        $pdf->Text(76, 111, '/');
                        $pdf->Text(79, 111, $bultos);
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 115, 'Alb. Cli.:');
                        $pdf->SetFont('Helvetica', 'B', 10);
                        $pdf->Text(20, 115, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 120, 'Ref. Cli.:');
                        $pdf->Text(20, 120, $referencia);
                    }
                }
            }
            //Esto solo aplica a envios de idruta = 6 / ruta = 6
        } else if (intval($idRuta) == 6) {

            $albruta = [];
            array_push($albruta, "dummy");

            //Consultamos los codigos de barras de los envios.
            $consulta = "SELECT albruta FROM matchingalbruta  WHERE albmyimpackta='$albaran[$b]'";
            $resultMatching = mysqli_query($link, $consulta);
            while ($rowetiMatching = mysqli_fetch_array($resultMatching)) {
                $CCBB = $rowetiMatching['albruta'];

                //Aqui nos cargamos los codigos de barras inferiores a 18 y lo vuelvo a crear. Esta bien? #FFC
                if (strlen($CCBB) < 18) {
                    $consulta = "DELETE FROM 
                                        `matchingalbruta` 
                                    WHERE  albmyimpackta = '$albaran[$b]'";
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
                    array_push($albruta, $CCBB);
                }
            }


            //Impresion en Zebra/ZPL
            //Esto se puede cambiar por varible de session #FFC
            if ($imprimirPdf == "N") {
                //definimos el modo de descarga como binario.
                header("Content-type: application/octet");
                $nalbaran = Date("U");
                header("Content-Disposition: attachment; filename=\"" . $nalbaran . ".tle\"");

                //Faltatan datos, por lo tanto lo notifico en la impresion.
                if ($destinatario == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $texto .= "^XA^BY3" . "\r\n";
                    $texto .= "^CI28" . "\r\n";
                    $texto .= "^LL900" . "\r\n";
                    $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
                    $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                    $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                    $texto .= "^XZ" . "\r\n";
                } else {
                    $inicio = 1;
                    if ($bultosAgregados != -1 && $bultosOriginales != -1) {
                        $inicio = $bultosAgregados + 1;
                        $bultos = $bultosOriginales + $bultosAgregados;
                    }

                    if ($impresionPorBultos) {
                        $bultosOriginalesEti = $bultos;
                        if ($tipoImpresion == "unica") {
                            $inicio = $nroEtiquta;
                            $bultos = $nroEtiquta;
                        } else {
                            $inicio = $desdeEti;
                            $bultos = $hastaEti;
                        }
                    }

                    for ($a = $inicio; $a <= $bultos; $a++) {
                        $texto .= "^XA^BY3" . "\r\n";
                        $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
                        $texto .= "^CI28" . "\r\n";
                        $texto .= "^LL900" . "\r\n";
                        $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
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
                        if ($idEmpresa == "SAB") {
                            $texto .= "^FO600,350^APN,1,1^FD6728(526/" . $idCliente . ")^FS" . "\r\n";
                        } else {
                            $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                        }
                        $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";
                        $texto .= "^FO300,400^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";
                        $texto .= "^FO300,420^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones)) . "^FS" . "\r\n";

                        if ($rembolso > 0) {
                            $texto .= "^FO300,500^ATN,10,10^FDREEMBOLSO^FS" . "\r\n";
                        }

                        $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO300,545^ATN,10,10^FD" . $nomServ . "^FS" . "\r\n";

                        if ($portes == "D") {
                            $texto .= "^FO600,545^ATN,10,10^FDP.DEBIDOS^FS" . "\r\n";
                        }


                        $albruta[$a] = substr($albruta[$a], 0, 17);

                        $texto .= "^FO300,580^ATN,10,10^FD" . $nomHorario . "^FS" . "\r\n";
                        $texto .= "^FO300,600^AVN,200,200^FD" . $aDestino . "^FS" . "\r\n";
                        $texto .= "^FO300,780^AUN,50,50^FD" . $aDestinoNombre . "^FS" . "\r\n";
                        $texto .= "^FO300,840^AUN,50,50^FD" . $codigoPostalDestino . "^FS" . "\r\n";
                        if ($impresionPorBultos) {
                            $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultosOriginalesEti . "^FS" . "\r\n";
                        } else {
                            $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
                        }
                        $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^BY4,2,20^FO10,310^B2B,200,Y,N,Y^FD" . $albruta[$a] . "^FS" . "\r\n";
                        $texto .= "^FO10,905^ADN,1,1^FD  Alb.Cli.^FS" . "\r\n";
                        $texto .= "^FO110,895^ASN,1,1^FD" . $alb . $subalb . "^FS" . "\r\n";
                        $texto .= "^FO10,945^ADN,1,1^FD  Ref.Cli. ^FS" . "\r\n";
                        $texto .= "^FO110,935^ASN,1,1^FD" . $referencia . "^FS" . "\r\n";

                        if ($idCliente == "34230") {
                            $texto .= "^FT40,1180^BY2^A0N,100,30 ^BC,90,N,N,N,A^FD" . $alb . $subalb . "^FS" . "\r\n";
                        }


                        if ($idCliente == "70091") {
                            $texto .= "^FO30,1100^GFA,2622,2622,38,U01F,T01FFE,T0JFC,S03JFE,S07KF,R01LF8,R03LF8,R07LFC,R0MFC,Q01MFE,Q03IFEIFE,Q07FFE03FFE,P01IFC01FFEK08I01K08,P07IF801FFEJ0FF801FFI0FF807FF803FE001IF07FF807FFE0FFEI0FE00F8,P0JF801FFEI03FFC03FF803FFC07FFE03FFC03IF0IFC07FFE0IF800FE01F8,O03JFI0FFEI07FFC0IFC07FFC07IF07FFE03IF0IFE0IFC1IF801FE01F,N01KF001FFEI07FFE0IFC0IFE0JF07IF03FFE0JF0IFC1IFC01FE01F,M01LF001FFEI0FC7E1F8FC0FC7E0F83F07IF07FFE0F87F0FC001F0FC03FE01F,M03LF001FFC001F87E1F07C1F83E0F81F07C1F07C001F83F0F8001F07C03FE01F,M03KFE001FFC001F03E3E07C1F03E0F81F07C1F07C001F01F0F8003F07C03FC03F,M07KFE001FFC001F07E3E07C1F07E1F81F0F81F07C001F01F1F8003E07C07FC03E,M07KFE003FFC001F07C3E0FC3F07C1F01F0F81F07C001F03F1FI03E07C07BC03E,M0LFE003FFC003F07C3E0F83F07C1F01F0F83F0FC001F03E1FI03E07C0FBC03E,M0IFDFFC003FF8003EI07E0F83E07C1F03F0F83E0F8003F03E1FI03E0FC0F3C07E,L01IF1FFCN03EI07C0F83E07C1F03E1F83E0F8003E07E3FI07E0F80F3C07C,L01FF81FFCN03EI07C0F83E0FC3F07E1F03E0FFE03E07C3FFC07C0F81F3C07C,L03F803FFCN03EI07C1F87E0F83IFC1F03E1FFE03IFC3FFC07C0F81E3C07C,L02I03FFCN07EI0FC1F07C0F83IFC1F07E1FFE07IF83FFC07C1F83E3C07C,P07FF8N07CI0F81F07C0F83IF81F07C1FFE07IF03FFC0FC1F03C3C0FC,O03IF8N07CI0F81F07C1F87FFE03F07C1FFE07FFE07FF80F81F07C7C0F8,N01JF8N07CI0F83F0FC1F07FF003E07C1FI07FF007CI0F81F07C7C0F8,N0KF8N0FCI0F83F0F81F07CI03E0FC3FI07CI07CI0F81F0787C0F8,L03LFO0F81F1F83E0F81F07CI03E0F83EI0FCI07CI0F83F0IFC1F8,K07MFO0F83F1F03E0F81F07CI07E0F83EI0F8I0FC001F83E0IFC1F,K07MFO0F83F1F03E0F83F0FCI07C0F83EI0F8I0F8001F03E1IFC1F,K0NFO0F83E1F07E1F83E0F8I07C0F87EI0F8I0F8001F03E1IFC1F,J01NFN01F83E3F07C1F03E0F8I07C1F07C001F8I0F8001F07C1F07C1F,J03MFEN01F87E3F07C1F07E0F8I07C1F07C001FJ0F8003F07C3E07C3F,J03MFEN01F87C3F0FC1F87C1F8I0FC7E07C001FI01F8003F1FC3E07C3F,J07JF9FFEN01IFC3IF81IFC1FJ0IFE07FFE1FI01IFC3IF87C07C3IF,J0JF81FFEO0IF81IF00IF81FJ0IFC0IFE1FI01IF83IF07C07C3FFE,I01FFE001FFCO0IF01FFE00IF01FJ0IF80IFC3FI01IF83FFE07C07C7FFE,O01FFCO07FC007FC007FC01FI01FFE00IFC3EI03IF87FF80F807C7FFE,O03FFCP0EI01CJ0E,O0IFC007FF8,M01JFC007FF8,003800LF8007FF,007OF8007FF,01PF800IF,03PF800IF,07PFI0FFEhU038,0QFI0FFEhU038,3QFI0FFEhU078,7QF001FFEhU078,0MF8IF001FFCI03F0C3E0C70E31F07C0E3FCFC3F1F860E007E3CE7FC3B1F87F1F87,001IFC00IF003FFCI0331C771C71E3198CE1E3F9EE3F1FC60F00FF1DE7FE7F3FCFF3FC7,O0IF003FFCI07318E398F1E7308C41E061863018C61F01C71FC79E7E71CE339C7,O0IF807FF8I07318C018F3C73C0E0360E3003039CE1B01DF0F870E787FCF83E07,O0IFE3IFJ07E19C018DAC61F0F8370C31E7E3F8C3303FF0F070E70FFC7E3F86,O07MFJ06319C018DEC60781C670C31E703F0C3303C01F8F1E70F003F0FC,O07LFEJ06318C318DCC62190C7F0C30660330C7F03C73F8F1EF0F1DCF73CE,O07LFCJ06338E738DCC67198CE30C38E60330C6381FE7B8FFCE07FDFF7F9E,O03LF8J0FE307E3989CE3F1FCC31C1FC7E318CC381FCF3CFF8E03F8FE3F9E,O03LFO018M0C07L07K0808I03J0E6J0C0380C04,O01KFEhI01E,P0KFChI01C,P03JFhJ01C,Q0IF8,Q01FC,^FS" . "\r\n";
                        }

                        $texto .= "^XZ" . "\r\n";
                    }
                }
            } else {
                //Impresion en PDF
                if ($aDestinoNombre == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $pdf->AddPage();

                    //FUENTE FONDOS BLANCOS
                    $pdf->SetFont('Courier', 'B', 20);
                    $pdf->SetFont('Helvetica', 'B', 72);
                    $pdf->Text(36, 100, 'INVALIDO');
                } else {
                    $inicio = 1;
                    if ($bultosAgregados != -1 && $bultosOriginales != -1) {
                        $inicio = $bultosAgregados + 1;
                        $bultos = $bultosOriginales + $bultosAgregados;
                    }

                    if ($impresionPorBultos) {
                        $bultosOriginalesEti = $bultos;
                        if ($tipoImpresion == "unica") {
                            $inicio = $nroEtiquta;
                            $bultos = $nroEtiquta;
                        } else {
                            $inicio = $desdeEti;
                            $bultos = $hastaEti;
                        }
                    }

                    for ($a = $inicio; $a <= $bultos; $a++) {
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
                        $pdf->Text(21, 19, substr(utf8_decode($direccionDestino), 0, 43));
                        $pdf->Text(21, 23, substr(utf8_decode($direccionDestino), 43, strlen($direccionDestino)));
                        $pdf->Text(21, 27, $codigoPostalDestino);
                        $pdf->Text(31, 27, utf8_decode($poblacionDestino));
                        $pdf->Text(21, 31, $telefonoDestino);
                        $pdf->SetFont('Courier', 'B', 7);
                        $pdf->Text(5, 15, $fechaAlbaran);
                        $pdf->SetFont('Courier', 'B', 20);
                        //Borrar para poner en produccion!
                        $ip = "10.2.232.17";
                        $pdf->Text(5, 25, file_get_contents("http://" . $ip . "/portugalFuera/TSP.php?key=impackta&pass=1524&&CPOrg=" . $codigoPostalOrigen . "&CPDst=" . $codigoPostalDestino . "&codServicio=" . $servicio . "&codHorario=" . $horario));
                        $pdf->SetFont('Courier', 'B', 7);

                        $pdf->Rotate(90, 36, 70);

                        if ($idCliente == "4699") {
                            $pdf->i25(-15, 35, $albruta[$a], 1.55);
                        } else {
                            $pdf->i25(-5, 35, $albruta[$a], 1.35);
                        }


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
                        $pdf->Text(38, 35, utf8_decode($remitente));
                        $pdf->Text(38, 38, utf8_decode($direccionOrigen));
                        $pdf->Text(38, 41, $codigoPostalOrigen);
                        $pdf->Text(48, 41, utf8_decode($poblacionOrigen));
                        if ($idEmpresa == "SAB") {
                            $pdf->Text(76, 45, '6728(526/' . $idCliente . ')');
                        } else {
                            $pdf->Text(76, 45, '6505(739/' . $idCliente . ')');
                        }
                        $pdf->Text(38, 50, substr(utf8_decode($observaciones), 0, 35));
                        $pdf->Text(38, 53, substr(utf8_decode($observaciones), 34, strlen($observaciones)));
                        $pdf->Text(38, 56, substr(utf8_decode($observaciones), 71, strlen($observaciones)));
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

                        if ($impresionPorBultos) {
                            $pdf->Text(79, 111, $bultosOriginalesEti);
                        } else {
                            $pdf->Text(79, 111, $bultos);
                        }

                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 130, 'Alb. Cli.:');
                        $pdf->SetFont('Helvetica', 'B', 10);
                        $pdf->Text(20, 130, $alb . $subAlbaran);
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 135, 'Ref. Cli.:');
                        $pdf->Text(20, 135, $referencia);
                    }
                }
            }
            //Esto solo aplica a envios de idruta = 4 / ruta = 4
            //PALET NACIONAL
        } else if (intval($idRuta) == 4) {
            //Impresion en Zebra/ZPL
            //Esto se puede cambiar por varible de session #FFC
            if ($imprimirPdf == "N") {
                //definimos el modo de descarga como binario.
                header("Content-type: application/octet");
                $nalbaran = Date("U");
                header("Content-Disposition: attachment; filename=\"" . $nalbaran . ".tle\"");
                //Faltatan datos, por lo tanto lo notifico en la impresion.
                if ($destinatario == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $texto .= "^XA^BY3" . "\r\n";
                    $texto .= "^CI28" . "\r\n";
                    $texto .= "^LL900" . "\r\n";
                    $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                    $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                    $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                    $texto .= "^XZ" . "\r\n";
                } else {
                    for ($a = 1; $a <= $bultos; $a++) {
                        $texto .= "^XA^BY3" . "\r\n";
                        $texto .= "^CI28" . "\r\n";
                        $texto .= "^LL900" . "\r\n";
                        $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                        $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                        $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                        $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 40) . "^FS" . "\r\n";
                        $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 40, strlen($direccionDestino)) . "^FS" . "\r\n";
                        $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
                        $texto .= "^FO10,160^ARN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
                        $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                        $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                        $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                        $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";
                        if (strlen($observaciones) > 43) {
                            $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";
                            if (strlen($observaciones) > 86) {
                                $texto .= "^FO300,430^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                            } else {
                                $texto .= "^FO300,450^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                            }
                        } else {
                            $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
                        }
                        if ($rembolso > 0) {
                            $texto .= "^FO300,500^ATN,10,10^FDREEMBOLSO^FS" . "\r\n";
                        }
                        $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                        if ($portes == "D") {
                            $texto .= "^FO600,545^ATN,10,10^FDP.DEBIDOS^FS" . "\r\n";
                        }
                        $texto .= "^FO40,685^AUN,150,100^FDNACIONAL PALET^FS" . "\r\n";
                        $texto .= "^FO300,840^AUN,50,50^FD" . $codigoPostalDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
                        $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO10,300^B2B,200,Y,N,N^FD" . $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^FO10,905^ADN,1,1^FD Albaran^FS" . "\r\n";
                        $texto .= "^FO110,895^ASN,1,1^FD" . $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^XZ" . "\r\n";
                    }
                }
            } else {
                $pdf = new PDF_Code128('P', 'mm', array(100, 147));
                //Impresion en PDF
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
                        $pdf->Text(5, 10, 'IMPACKTA');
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
                        $pdf->i25(40, 35, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Courier', 'B', 8);
                        $pdf->Text(45, 67, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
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
                        $pdf->Text(20, 115, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 120, 'Ref. Cli.:');
                        $pdf->Text(20, 120, $referencia);
                    }
                }
            }
        } else if (intval($idRuta) == 1) {
            //Impresion en Zebra/ZPL
            //Esto se puede cambiar por varible de session #FFC
            if ($imprimirPdf == "N") {
                //definimos el modo de descarga como binario.
                header("Content-type: application/octet");
                $nalbaran = Date("U");
                header("Content-Disposition: attachment; filename=\"" . $nalbaran . ".tle\"");

                //datos fijos
                $razondel = "SPEED EXPRESS S.L";
                $cifdel = "B-63665087";

                //Faltatan datos, por lo tanto lo notifico en la impresion.
                if ($destinatario == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $texto .= "^XA^BY3" . "\r\n";
                    $texto .= "^CI28" . "\r\n";
                    $texto .= "^LL900" . "\r\n";
                    $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                    $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                    $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                    $texto .= "^XZ" . "\r\n";
                } else {
                    for ($a = 1; $a <= $bultos; $a++) {
                        $texto .= 'FK"*"' . "\r\n";
                        $texto .= 'N' . "\r\n";
                        $texto .= 'D11' . "\r\n";
                        $texto .= 'S3' . "\r\n";

                        if ($idCliente != '22290') {
                            $texto .= 'GG680,20,"TLCTT"' . "\r\n";
                        }

                        $texto .= 'A670,375,1,2,2,2,N,"' . $a . '/' . $bultos . '"' . "\r\n";
                        $texto .= 'A630,370,1,2,2,2,N,"' . $fechaAlbaran . '"' . "\r\n";
                        $texto .= 'A125,15,0,1,1,1,N,"' . $razondel . '"' . "\r\n";
                        $texto .= 'A525,15,0,1,1,1,N,"' . $cifdel . '"' . "\r\n";
                        $texto .= 'A625,40,1,1,2,1,N,"' . $referencia . '"' . "\r\n";
                        $texto .= 'LO578,30,20,525' . "\r\n";
                        $texto .= 'A595,40,1,2,1,1,R,"DESTINATARIO"' . "\r\n";
                        $texto .= 'A595,315,1,2,1,1,R,"T.DEST: ' . $telefonoDestino . '"' . "\r\n";
                        $texto .= 'A575,40,1,4,1,1,N,"' . $destinatario . '"' . "\r\n";

                        if (strlen($direccionDestino) > 37) {
                            $texto .= 'A540,40,1,3,1,1,N,"' . substr($direccionDestino, 0, 37) . '"' . "\r\n";

                            if (strlen($direccionDestino) > 74) {
                                $texto .= 'A505,40,1,3,1,1,N,"' . substr($direccionDestino, 37, 37) . '"' . "\r\n";
                            } else {
                                $texto .= 'A505,40,1,3,1,1,N,"' . substr($direccionDestino, 37, strlen($direccionDestino) - 37) . '"' . "\r\n";
                            }
                        } else {
                            $texto .= 'A540,40,1,3,1,1,N,"' . $direccionDestino . '"' . "\r\n";
                        }

                        if (strlen($poblacionDestino) > 20) {
                            $texto .= 'A470,40,1,1,4,2,N,"' . $codigoPostalDestino . ' ' . substr($poblacionDestino, 0, 20) . '"' . "\r\n";

                            if (strlen($poblacionDestino) > 46) {
                                $texto .= 'A425,40,1,1,4,2,N,"' . substr($poblacionDestino, 20, 20) . '"' . "\r\n";
                            } else {
                                $texto .= 'A425,40,1,1,4,2,N,"' . substr($poblacionDestino, 20, strlen($poblacionDestino) - 20) . '"' . "\r\n";
                            }
                        } else {
                            $texto .= 'A470,40,1,1,4,2,N,"' . $codigoPostalDestino . ' ' . $poblacionDestino . '"' . "\r\n";
                        }

                        $texto .= 'LO358,30,20,525' . "\r\n";
                        $texto .= 'A375,40,1,2,1,1,R,"REMITENTE"' . "\r\n";
                        $texto .= 'A375,315,1,2,1,1,R,"T.REM: ' . $telefonoOrigen . '"' . "\r\n";
                        $texto .= 'A355,40,1,4,1,1,N,"' . $remitente . '"' . "\r\n";
                        $texto .= 'A320,40,1,3,1,1,N,"' . $direccionOrigen . '"' . "\r\n";
                        $texto .= 'A295,40,1,3,1,1,N,"' . $codigoPostalOrigen . ' ' . $poblacionOrigen . '"' . "\r\n";
                        $texto .= 'LO253,30,20,525' . "\r\n";
                        $texto .= 'A270,40,1,2,1,1,R,"OBSERVACIONES"' . "\r\n";

                        if (strlen($observaciones) > 43) {
                            $texto .= 'A250,40,1,2,2,1,N,"' . substr($observaciones, 0, 43) . '"' . "\r\n";

                            if (strlen($observaciones) > 86) {
                                $texto .= 'A215,40,1,2,2,1,N,"' . substr($observaciones, 43, 43) . '"' . "\r\n";
                            } else {
                                $texto .= 'A215,40,1,2,2,1,N,"' . substr($observaciones, 43, strlen($observaciones) - 43) . '"' . "\r\n";
                            }
                        } else {
                            $texto .= 'A250,40,1,2,2,1,N,"' . $observaciones . '"' . "\r\n";
                        }

                        $texto .= 'LO130,30,50,145' . "\r\n";
                        $texto .= 'LO180,30,2,525' . "\r\n";
                        $texto .= 'LO155,30,2,525' . "\r\n";
                        $texto .= 'A175,40,1,2,1,1,R,"CONTACTO"' . "\r\n";
                        $texto .= 'A150,40,1,2,1,1,R,"ALB. REC:"' . "\r\n";
                        $texto .= 'LO130,30,2,525' . "\r\n";
                        $texto .= 'A150,410,1,3,1,1,N,"' . $cliente . '"' . "\r\n";
                        $texto .= 'LO130,400,25,2' . "\r\n";
                        $texto .= 'LO130,555,50,2' . "\r\n";

                        if ($rembolso > 0) {
                            if (empty($albaranPortugal)) {
                                $texto .= 'A340,575,1,3,1,1,N,"REEMB: ' . $rembolso . ' E"' . "\r\n";
                            } else {
                                $texto .= 'LS350,565,5,430,640' . "\r\n";
                                $texto .= 'LS350,715,5,430,640' . "\r\n";
                                $texto .= 'LO350,565,5,150' . "\r\n";

                                $texto .= 'A395,610,1,1,1,1,N,"CONTRA"' . "\r\n";
                                $texto .= 'A380,595,1,1,1,1,N,"REEMBOLSO"' . "\r\n";
                                $texto .= 'A365,580,1,1,1,1,N,"REMBOUTSEMENT"' . "\r\n";

                                if ($a == 1) {
                                    $texto .= 'A340,575,1,3,1,1,N,"REEMB: ' . $rembolso . ' E"' . "\r\n";
                                } else {
                                    $texto .= 'A425,675,1,1,1,1,N,"Remessa a Cobrar"' . "\r\n";
                                    $texto .= 'A405,685,1,1,1,1,N,"Verifique ' . $albaranPortugal . '"' . "\r\n";
                                }
                            }
                        }

                        if ($portes == "P") {
                            $texto .= 'A320,575,1,3,1,1,N,"P.PAGADOS"' . "\r\n";
                        } else {
                            $texto .= 'A320,575,1,3,1,1,N,"P.DEB"' . "\r\n";
                        }

                        if ($retorno == "S") {
                            if (empty($albaranPortugal)) {
                                $texto .= 'A280,575,1,3,2,2,N,"RT"' . "\r\n";
                            } else {
                                $texto .= 'A240,575,1,5,1,1,N,"BACK"' . "\r\n";
                            }
                        }

                        if ($albaranCliente == "S") {
                            if (empty($albaranPortugal)) {
                                $texto .= 'A280,650,1,3,2,2,N,"EC"' . "\r\n";
                            } else {
                                $texto .= 'A300,575,1,5,1,1,N,"DDA"' . "\r\n";
                            }
                        }

                        if ($sabado == "S") {
                            if (empty($albaranPortugal)) {
                                $texto .= 'A280,725,1,3,2,2,N,"SB"' . "\r\n";
                            } else {
                                $texto .= 'A300,700,1,5,1,1,N,"SAB"' . "\r\n";
                            }
                        }

                        $texto .= 'A165,575,1,3,1,1,N,"KG: ' . $peso . '"' . "\r\n";
                        $texto .= 'A120,20,1,5,2,1,N,"' . $aDestino . ' ' . $aDestinoNombre . '"' . "\r\n";
                        $ser = substr($servicio, 0, 2);

                        if (empty($albaranPortugal)) {
                            $texto .= 'A790,350,1,4,3,3,N,"' . $servicio . '"' . "\r\n";
                        } else {
                            $texto .= 'A790,350,1,4,3,3,N,"' . $ser . '"' . "\r\n";
                        }

                        $bul = $a;

                        if (strlen($bul) == 1) {
                            $bul = '00' . $bul;
                        } elseif (strlen($bul) == 2) {
                            $bul = '0' . $bul;
                        }

                        if (!empty($albaranPortugal)) {
                            $texto .= 'A600,725,1,1,1,1,N,"OBJETO PERTENCENTE A REMESSA ' . $albaranPortugal . '"' . "\r\n";
                            if ($a == 1) {
                                $texto .= 'B435,1130,3,3,2,6,150,N,"' . $albaranPortugal . '"' . "\r\n";
                                $texto .= 'A430,900,1,3,1,1,N,"' . $albaranPortugal . '"' . "\r\n";
                            } else {
                                $albPt = substr($albaranPortugal, 2, 8);
                                $albPt = $albPt + $a - 1;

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

                                $texto .= 'B435,1130,3,3,2,6,150,N,"' . $albPt . '"' . "\r\n";
                                $texto .= 'A430,900,1,3,1,1,N,"' . $albPt . '"' . "\r\n";
                            }
                        }

                        for ($i = strlen($codigoPostalDestino); $i <= 4; $i++) {
                            $codigoPostalDestino = "0" . $codigoPostalDestino;
                        }

                        $texto .= 'A625,620,1,3,1,1,N,"Exped. ' . $aCargo . '-' . $aOrigen . '-' . $albaran[$b] . '-' . $bul . '"' . "\r\n";
                        $texto .= 'B635,1130,3,1,3,6,160,N,"' . $aCargo . $aOrigen . $albaran[$b] . $bul . '"' . "\r\n";
                        $texto .= 'A135,820,1,1,1,1,N,"Direccionamiento: ' . $aDestino . '-' . $codigoPostalDestino . '-' . $ser . '-1"' . "\r\n";
                        $texto .= 'B145,1130,3,2,3,6,230,N,"' . $aDestino . $codigoPostalDestino . $ser . '1"' . "\r\n";

                        if ($idProvincia == "07" || $idProvincia == "22" || $idProvincia == "25" || $idProvincia == "46") {
                            $texto .= 'LO30,900,80,250' . "\r\n";
                        }

                        $texto .= 'P1' . "\r\n";

                        if ($calibrar == true) {
                            $actualizarWidget = "UPDATE clientes SET imprimirCalibracion='0' WHERE idCliente='$idCliente'";
                            $result = mysqli_query($link, $actualizarWidget);
                            $texto .= 'q719' . "\r\n";
                            $texto .= 'Q1192' . "\r\n";
                            $texto .= 'R000,000' . "\r\n";
                        }
                    }
                }
            } else {
                $pdf = new PDF_Code128('P', 'mm', array(100, 147));
                //Impresion en PDF
                if ($aDestinoNombre == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $pdf->AddPage();
                    $pdf->SetFont('Courier', 'B', 20);
                    $pdf->SetFont('Helvetica', 'B', 72);
                    $pdf->Text(36, 100, 'INVALIDO');
                } else {
                    for ($a = 1; $a <= $bultos; $a++) {
                        $pdf->AddPage();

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
                        $pdf->SetTextColor(0);
                        $pdf->Text(51, 83, 'CL: ' . $cliente);
                        $pdf->SetFont('Times', 'B', 30);
                        $ser = substr($servicio, 0, 2);

                        if (empty($albaranPortugal)) {
                            $pdf->Text(48, 9, $servicio);
                        } else {
                            $pdf->Text(48, 9, $ser);
                        }

                        $pdf->SetFont('Courier', '', 8);
                        $pdf->Text(6, 24, 'REF: ' . $referencia);
                        $pdf->SetFont('Courier', 'B', 14);
                        $pdf->Text(47, 24, $fechaAlbaran);
                        $bul = $a;

                        if (strlen($bul) == 1) {
                            $bul = '00' . $bul;
                        } elseif (strlen($bul) == 2) {
                            $bul = '0' . $bul;
                        }

                        $pdf->Text(47, 19, $a . "/" . $bultos);
                        $pdf->SetFont('Courier', 'B', 10);

                        if (strlen($destinatario) > 30) {
                            $destinatario1 = substr($destinatario, 0, 30);
                            $destinatario2 = substr($destinatario, 31, 30);
                            $pdf->Text(6, 30.5, $destinatario1);
                            $pdf->Text(6, 33.5, $destinatario2);
                        } else {
                            $pdf->Text(6, 30.5, $destinatario);
                        }

                        $pdf->Text(6, 59.5, $remitente);
                        $pdf->SetFont('Courier', '', 10);

                        if (strlen($direccionDestino) > 30) {
                            $direccionDestino1 = substr($direccionDestino, 0, 30);
                            $direccionDestino2 = substr($direccionDestino, 31, 30);
                            $pdf->Text(6, 37, $direccionDestino1);
                            $pdf->Text(6, 40.5, $direccionDestino2);
                        } else {
                            $pdf->Text(6, 37, $direccionDestino);
                        }

                        $direccionOrigen = substr($direccionOrigen, 0, 30);
                        $pdf->Text(6, 62.7, $direccionOrigen);
                        $cpPoblaOrigen = $codigoPostalOrigen . " " . $poblacionOrigen;
                        $direccicpPoblaOrigenonOrigen = substr($cpPoblaOrigen, 0, 30);
                        $pdf->Text(6, 66, $cpPoblaOrigen);

                        if (strlen($observaciones) > 30) {
                            $observaciones1 = substr($observaciones, 0, 30);
                            $observaciones2 = substr($observaciones, 31, 30);
                            $pdf->Text(6, 72.5, $observaciones1);
                            $pdf->Text(6, 76, $observaciones2);
                        } else {
                            $pdf->Text(6, 72.5, $observaciones);
                        }

                        $pdf->SetFont('Courier', '', 9);
                        $pdf->Text(72, 82, 'KG: ' . $peso);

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

                        if ($portes == "P") {
                            $pdf->Text(72, 63, 'P.PAGADOS');
                        } else {
                            $pdf->Text(72, 63, 'P.DEB');
                        }

                        $pdf->Text(75, 24, 'Exped. ' . $aOrigen . "-" . $aCargo . "-" . $albaran[$b] . "-" . $bul);
                        $pdf->SetFont('Courier', 'B', 15);

                        if (strlen($poblacionDestino) > 14) {
                            $pdf->Text(6, 47, $codigoPostalDestino);
                            $pdf->Text(6, 52, $poblacionDestino);
                        } else {
                            $pdf->Text(6, 47, $codigoPostalDestino . " " . $poblacionDestino);
                        }

                        $pdf->SetFont('Courier', 'B', 20);

                        if ($retorno == "S") {
                            if (empty($albaranPortugal)) {
                                $pdf->Text(72, 70, 'RT');
                            } else {
                                $pdf->Text(72, 77, 'BACK');
                            }
                        }

                        if ($sabado == "S") {
                            if (empty($albaranPortugal)) {
                                $pdf->Text(88, 70, 'SB');
                            } else {
                                $pdf->Text(86, 70, 'SAB');
                            }
                        }

                        if ($albaranCliente == "S") {
                            if (empty($albaranPortugal)) {
                                $pdf->Text(80, 70, 'EC');
                            } else {
                                $pdf->Text(72, 70, 'DDA');
                            }
                        }

                        $pdf->SetFont('Courier', 'B', 26);
                        $pdf->Text(5, 95, $aDestino . " " . $aDestinoNombre);
                        $pdf->SetFont('Courier', '', 6);

                        for ($i = strlen($codigoPostalDestino); $i <= 4; $i++) {
                            $codigoPostalDestino = "0" . $codigoPostalDestino;
                        }

                        $code = $aOrigen . $aCargo . $albaran[$b] . $bul;
                        $pdf->Code128(68, 1, $code, 81, 19);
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

                            $pdf->i25(100, 55, $aDestino . $cp . $ser . '1');
                        }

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
                }
            }
        }
    } else {
        //Internacional y PORTUGAL
        //ESTE METODO vER DE DONDE SE LLAMA Y REDUCIR JUNTO CON OTROS #TO_DO
        if (isset($_GET["ruta"])) {
            //Impresion en Zebra/ZPL
            //Esto se puede cambiar por varible de session #FFC
            if ($imprimirPdf == "N") {
                //definimos el modo de descarga como binario.
                header("Content-type: application/octet");
                $nalbaran = Date("U");
                header("Content-Disposition: attachment; filename=\"" . $nalbaran . ".tle\"");
                //Faltatan datos, por lo tanto lo notifico en la impresion.
                if ($destinatario == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $texto .= "^XA^BY3" . "\r\n";
                    $texto .= "^CI28" . "\r\n";
                    $texto .= "^LL900" . "\r\n";
                    $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                    $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                    $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                    $texto .= "^XZ" . "\r\n";
                } else {
                    $consultaUID = "SELECT m.guid FROM `matchingalbruta` m WHERE m.`albmyimpackta` = '" . $albaran[$b] . "';";
                    $result = mysqli_query($link, $consultaUID);
                    if ($pos = mysqli_fetch_array($result)) {
                        $guid = $pos[0];
                    }

                    $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
                    $XML = '<?xml version="1.0" encoding="utf-8"?>
                            <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                            <soap12:Body>
                            <EtiquetaEnvio xmlns="http://www.asmred.com/">
                            <codigo>' . $guid . '</codigo>
                            <tipoEtiqueta>EPL</tipoEtiqueta>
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

                    $resultado = base64_decode($arr[0]);
                    if ($resultado == "" || is_null($resultado)) {
                        $texto .= "^XA^BY3" . "\r\n";
                        $texto .= "^CI28" . "\r\n";
                        $texto .= "^LL900" . "\r\n";
                        $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                        $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                        $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                        $texto .= "^XZ" . "\r\n";
                        echo $texto;
                    } else {
                        echo $resultado;
                    }
                }
            } else {
                $pdf = new PDF_Code128('P', 'mm', array(100, 147));
                //Impresion en PDF
                if ($aDestinoNombre == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $pdf->AddPage();
                    $pdf->SetFont('Courier', 'B', 20);
                    $pdf->SetFont('Helvetica', 'B', 72);
                    $pdf->Text(36, 100, 'INVALIDO');
                } else {
                    $consultaUID = "SELECT m.guid FROM `matchingalbruta` m WHERE m.`albmyimpackta` = '" . $albaran[$b] . "';";
                    $result = mysqli_query($link, $consultaUID);
                    if ($pos = mysqli_fetch_array($result)) {
                        $guid = $pos[0];
                    }

                    $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";
                    $XML = '<?xml version="1.0" encoding="utf-8"?>
                            <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                            <soap12:Body>
                            <EtiquetaEnvio xmlns="http://www.asmred.com/">
                            <codigo>' . $guid . '</codigo>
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

                    $resultado = base64_decode($arr[0]);
                    if ($resultado == "" || is_null($resultado)) {
                        $pdf->AddPage();
                        $pdf->SetFont('Courier', 'B', 20);
                        $pdf->SetFont('Helvetica', 'B', 72);
                        $pdf->Text(36, 100, 'INVALIDO');
                        $pdf->Output();
                    } else {
                        echo $resultado;
                    }
                }
            }
            //Esto solo aplica a envios de idruta = 6 / ruta = 6
        } else if (intval($idRuta) == 6) {
?>
            <script>
                //Cambiar esto por un require #FFC
                var url = "etiqueta_envio_int.php?key=impackta&pass=1524&alb=" + "<?php echo $alb . $subAlbaran ?>";
                window.open(url);
            </script>
        <?php
            //Esto solo aplica a envios de idruta = 5 / ruta = 5
        } else if (intval($idRuta) == 5) {
            //Impresion en Zebra/ZPL
            //Esto se puede cambiar por varible de session #FFC
            if ($imprimirPdf == "N") {
                //definimos el modo de descarga como binario.
                header("Content-type: application/octet");
                $nalbaran = Date("U");
                header("Content-Disposition: attachment; filename=\"" . $nalbaran . ".tle\"");
                //Faltatan datos, por lo tanto lo notifico en la impresion.
                if ($destinatario == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $texto .= "^XA^BY3" . "\r\n";
                    $texto .= "^CI28" . "\r\n";
                    $texto .= "^LL900" . "\r\n";
                    $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                    $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                    $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                    $texto .= "^XZ" . "\r\n";
                } else {
                    for ($a = 1; $a <= $bultos; $a++) {
                        $texto .= "^XA^BY3" . "\r\n";
                        $texto .= "^CI28" . "\r\n";
                        $texto .= "^LL900" . "\r\n";
                        $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS" . "\r\n";
                        $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                        $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                        $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 36) . "^FS" . "\r\n";
                        $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 37) . "^FS" . "\r\n";
                        $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
                        $texto .= "^FO10,160^ARN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
                        $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                        $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                        $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                        $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";
                        if (strlen($observaciones) > 43) {
                            $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";

                            if (strlen($observaciones) > 86) {
                                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                            } else {
                                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                            }
                        } else {
                            $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
                        }
                        if ($rembolso > 0) {
                            $texto .= "^FO300,500^ATN,10,10^FDREEMBOLSO^FS" . "\r\n";
                        }
                        $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                        if ($portes == "D") {
                            $texto .= "^FO600,545^ATN,10,10^FDP.DEBIDOS^FS" . "\r\n";
                        }
                        $texto .= "^FO100,580^AVN,150,60^FDINTERNACIONAL (MB)^FS" . "\r\n";
                        $texto .= "^FO300,840^AUN,50,50^FD" . $codigoPostalDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
                        $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO10,300^B2B,200,Y,N,N^FD" . $alb . $subAlbaran . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^FO10,905^ADN,1,1^FD Albaran^FS" . "\r\n";
                        $texto .= "^FO110,895^ASN,1,1^FD" . $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^XZ" . "\r\n";
                    }
                }
            } else {
                $pdf = new PDF_Code128('P', 'mm', array(100, 147));
                //Impresion en PDF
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
                        $pdf->Text(5, 10, 'IMPACKTA');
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
                        $pdf->Text(71, 27, $telefonoDestino);
                        $pdf->SetFont('Courier', 'B', 7);
                        $pdf->Text(5, 25, $fechaAlbaran);
                        $pdf->Rotate(90, 39, 80);
                        $pdf->i25(40, 35, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Courier', 'B', 8);
                        $pdf->Text(45, 67, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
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
                        $pdf->Text(36, 75, "INT.(MB)");
                        if ($portes == "D") {
                            $pdf->SetFont('Courier', 'B', 8);
                            $pdf->Text(71, 75, "P.DEBIDOS");
                        }
                        $pdf->SetFont('Helvetica', 'B', 20);
                        $pdf->Text(36, 81, '');
                        $pdf->SetFont('Helvetica', 'B', 65);
                        $pdf->Text(1, 100, 'GLOBAL');
                        $pdf->SetFont('Helvetica', 'B', 17);
                        $pdf->Text(36, 106, '');
                        $pdf->Text(36, 111, $codigoPostalDestino);
                        $pdf->Text(72, 111, $a);
                        $pdf->Text(76, 111, '/');
                        $pdf->Text(79, 111, $bultos);
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 115, 'Alb. Cli.:');
                        $pdf->SetFont('Helvetica', 'B', 10);
                        $pdf->Text(20, 115, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 120, 'Ref. Cli.:');
                        $pdf->Text(20, 120, $referencia);
                    }
                }
            }
            //Esto solo aplica a envios de idruta = 4 / ruta = 4
            //palet internacional
        } else if (intval($idRuta) == 4) {
            //Impresion en Zebra/ZPL
            //Esto se puede cambiar por varible de session #FFC
            if ($imprimirPdf == "N") {
                //definimos el modo de descarga como binario.
                header("Content-type: application/octet");
                $nalbaran = Date("U");
                header("Content-Disposition: attachment; filename=\"" . $nalbaran . ".tle\"");
                //Faltatan datos, por lo tanto lo notifico en la impresion.
                if ($destinatario == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $texto .= "^XA^BY3" . "\r\n";
                    $texto .= "^CI28" . "\r\n";
                    $texto .= "^LL900" . "\r\n";
                    $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                    $texto .= "^FO600,50^AUN,50,50^FD" . $velocidad_ruta . "^FS" . "\r\n";
                    $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                    $texto .= "^XZ" . "\r\n";
                } else {
                    for ($a = 1; $a <= $bultos; $a++) {
                        $texto .= "^XA^BY3" . "\r\n";
                        $texto .= "^CI28" . "\r\n";
                        $texto .= "^LL900" . "\r\n";
                        $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                        $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                        $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                        $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionDestino, 0, 36) . "^FS" . "\r\n";
                        $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionDestino, 37) . "^FS" . "\r\n";
                        $texto .= "^FO200,190^ARN,1,1^FD" . $codigoPostalDestino . " " . $poblacionDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,220^ARN,1,1^FD" . $telefonoDestino . "^FS" . "\r\n";
                        $texto .= "^FO10,160^ARN,1,1^FD  " . $fechaAlbaran . "^FS" . "\r\n";
                        $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                        $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                        $texto .= "^FO300,290^APN,1,1^FD" . $direccionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO300,310^APN,1,1^FD" . $codigoPostalOrigen . " " . $poblacionOrigen . "^FS" . "\r\n";
                        $texto .= "^FO600,350^APN,1,1^FD6505(739/" . $idCliente . ")^FS" . "\r\n";
                        $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO270,390^AQB,1,1^FDOBSERVACIONES^FS" . "\r\n";
                        if (strlen($observaciones) > 43) {
                            $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 0, 43) . "^FS" . "\r\n";

                            if (strlen($observaciones) > 86) {
                                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 43, 43) . "^FS" . "\r\n";
                            } else {
                                $texto .= "^FO300,410^APN,1,1^FD" . substr($observaciones, 43, strlen($observaciones) - 43) . "^FS" . "\r\n";
                            }
                        } else {
                            $texto .= "^FO300,410^APN,1,1^FD" . $observaciones . "^FS" . "\r\n";
                        }
                        if ($rembolso > 0) {
                            $texto .= "^FO300,500^ATN,10,10^FDREEMBOLSO^FS" . "\r\n";
                        }
                        $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                        if ($portes == "D") {
                            $texto .= "^FO600,545^ATN,10,10^FDP.DEBIDOS^FS" . "\r\n";
                        }
                        $texto .= "^FO50,600^AVN,150,150^FDEURO PALET^FS" . "\r\n";
                        $texto .= "^FO300,840^AUN,50,50^FD" . $codigoPostalDestino . "^FS" . "\r\n";
                        $texto .= "^FO600,840^AUN,50,50^FD" . $a . '/' . $bultos . "^FS" . "\r\n";
                        $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                        $texto .= "^FO10,300^B2B,200,Y,N,N^FD" . $alb . $subAlbaran . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^FO10,905^ADN,1,1^FD Albaran^FS" . "\r\n";
                        $texto .= "^FO110,895^ASN,1,1^FD" . $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT) . "^FS" . "\r\n";
                        $texto .= "^XZ" . "\r\n";
                    }
                }
            } else {
                $pdf = new PDF_Code128('P', 'mm', array(100, 147));
                //Impresion en PDF
                if ($aDestinoNombre == "" || $poblacionDestino == "" || $direccionDestino == "" || $codigoPostalDestino == "") {
                    $pdf->AddPage();

                    //FUENTE FONDOS BLANCOS
                    $pdf->SetFont('Courier', 'B', 20);
                    $pdf->SetFont('Helvetica', 'B', 72);
                    $pdf->Text(36, 100, 'INVALIDO');
                } else {
                    $pdf = new PDF_Code128('P', 'mm', array(100, 147));

                    for ($a = 1; $a <= $bultos; $a++) {
                        $pdf->AddPage();

                        //FUENTE FONDOS BLANCOS
                        $pdf->SetFont('Courier', 'B', 20);
                        $pdf->Text(5, 10, 'IMPACKTA');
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
                        $pdf->Text(71, 27, $telefonoDestino);
                        $pdf->SetFont('Courier', 'B', 7);
                        $pdf->Text(5, 25, $fechaAlbaran);
                        $pdf->Rotate(90, 39, 80);
                        $pdf->i25(40, 35, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Courier', 'B', 8);
                        $pdf->Text(45, 67, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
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
                        $pdf->Text(36, 75, "EURO PALET");
                        if ($portes == "D") {
                            $pdf->SetFont('Courier', 'B', 8);
                            $pdf->Text(71, 75, "P.DEBIDOS");
                        }
                        $pdf->SetFont('Helvetica', 'B', 20);
                        $pdf->Text(36, 81, '');
                        $pdf->SetFont('Helvetica', 'B', 42);
                        $pdf->Text(3, 100, 'EURO PALET');
                        $pdf->SetFont('Helvetica', 'B', 17);
                        $pdf->Text(36, 106, '');
                        $pdf->Text(36, 111, $codigoPostalDestino);
                        $pdf->Text(72, 111, $a);
                        $pdf->Text(76, 111, '/');
                        $pdf->Text(79, 111, $bultos);
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 115, 'Alb. Cli.:');
                        $pdf->SetFont('Helvetica', 'B', 10);
                        $pdf->Text(20, 115, $albaran[$b] . str_pad($a, 4, "0", STR_PAD_LEFT));
                        $pdf->SetFont('Helvetica', '', 10);
                        $pdf->Text(5, 120, 'Ref. Cli.:');
                        $pdf->Text(20, 120, $referencia);
                    }
                }
            }
        }
    }
}

//fin del for de albaranes, mostramos la informacion solicitada. PDF o ZPL
if ($texto != "") {
    if ($modo == "0") {
        echo $texto;
    } else if ($modo == "ZPL_JSON") {
        $t = [
            "tipo" => "tle",
            "datos" => $texto
        ];
        echo json_encode($t);
    }
} else {
    if ($modo == "0") {
        if ($pdf->PageNo() > 0) {
            $pdf->Output();
        } else {
        ?>
            <script>
                window.close();
            </script>
        <?php
        }
    } else if ($modo == "ZPL_JSON") {
        $t = [
            "tipo" => "url",
        ];
        if ($pdf->PageNo() > 0) {
            $pdf->Output();
        } else {
        ?>
            <script>
                window.close();
            </script>
<?php
        }
    }
}

?>