<?php
set_time_limit(0);
include('connect.php');
$albaranes = $_GET["albaranes"];
$inicio = $_GET["inicio"];
//AC-111/AC-116 viene de masivo o no.
$masivo = false;
if (isset($_GET["masivo"])) {
    $albaran = json_decode($albaranes);
    $masivo = true;
} else {
    $albaran = explode(";", $albaranes);
}
require('code128.php');
$pdf = new PDF_Code128('P', 'mm', 'A4');

$primera = true;
$found = true;

//AC-111/AC-115
$internacional = false;
for ($i = 0; $i < count($albaran); $i++) {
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
    $sentencia->bind_param('s', $albaran[$i]);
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


    if ($ruta == null || $ruta == "") {
        $ruta = "6";
        $found = false;
    }

    if ($ruta == "6") {
        //1 determinamos las recogidas que son internacionales y cuales no.
        if ($found) {
            $select = "select r.idRecogida, if(r.paisOrigen = 'ESPAÑA' and r.paisDestino = 'ESPAÑA', 'NACIONAL', 'INTERNACIONAL') as procedencia, CONCAT(r.albaranRecogida, r.subAlbaranRecogida) from recogidas r where r.albaranRecogida = " . $albaran[$i]  . ";";
        } else {
            $select = "select r.idRecogida, if(r.paisOrigen = 'ESPAÑA' and r.paisDestino = 'ESPAÑA', 'NACIONAL', 'INTERNACIONAL') as procedencia, CONCAT(r.albaranRecogida, r.subAlbaranRecogida) from recogidas r where r.idRecogida = " . $albaran[$i]  . ";";
        }
        $resultProcedencia = mysqli_query($link, $select);
        $arrayIdRecogidasNacionales = [];
        $arrayIdRecogidasInternacionales = [];
        while ($row = mysqli_fetch_array($resultProcedencia)) {
            if ($row[1] == "INTERNACIONAL") {
                //internacional
                //  AC-111/AC-115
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
                    idrecogida = '" . $albaran[$i] . "';";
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

                    for ($x = 0; $x < $bultos; $x++) {
                        $pdf->SetFont('Courier', 'B', 20);
                        $pdf->Image('./img/gls_logo_bw_small.png', 3 + $margenDerecha, 3 + $margenSuperior, -300);
                        $pdf->SetFont('Courier', 'B', 12);
                        $pdf->Text(5 + $margenDerecha, 35 + $margenSuperior, 'Date: ' . $fecha);
                        $pdf->Text(5 + $margenDerecha, 42 + $margenSuperior, 'Ref: ' . $referencia);
                        $pdf->Text(5 + $margenDerecha, 49 + $margenSuperior, '__________________________________');
                        $pdf->Text(5 + $margenDerecha, 56 + $margenSuperior, 'SENDER');
                        $pdf->SetFont('Courier', 'B', 8);
                        $pdf->Text(5 + $margenDerecha, 62 + $margenSuperior, $remitente);
                        $pdf->Text(5 + $margenDerecha, 66 + $margenSuperior, $direccionOrigen);
                        $pdf->Text(5 + $margenDerecha, 70 + $margenSuperior, $codigoPostalOrigen . " | " . $poblacionOrigen);
                        $pdf->Text(5 + $margenDerecha, 74 + $margenSuperior, $telefonoOrigen . " | " . $emailOrigen);
                        $pdf->Text(5 + $margenDerecha, 78 + $margenSuperior, $observacionesRecogida);
                        $pdf->SetFont('Courier', 'B', 12);
                        $pdf->Text(5 + $margenDerecha, 82 + $margenSuperior, '__________________________________');
                        $pdf->Text(5 + $margenDerecha, 89 + $margenSuperior, 'RECIPIENT');
                        $pdf->SetFont('Courier', 'B', 8);
                        $pdf->Text(5 + $margenDerecha, 95 + $margenSuperior, $destinatario);
                        $pdf->Text(5 + $margenDerecha, 99 + $margenSuperior, $direccionDestino);
                        $pdf->Text(5 + $margenDerecha, 103 + $margenSuperior, $codigoPostalDestino . "|" . $poblacionDestino);
                        $pdf->Text(5 + $margenDerecha, 107 + $margenSuperior, $telefonoDestino . "|" . $movilDestino);
                        $pdf->Text(5 + $margenDerecha, 111 + $margenSuperior, $emailDestino);
                        $pdf->Text(5 + $margenDerecha, 115 + $margenSuperior, $observacionesEnvio);
                        $pdf->SetFont('Courier', 'B', 12);
                        $pdf->Text(5 + $margenDerecha, 119 + $margenSuperior, '__________________________________');
                    }
                    $inicio = $inicio + 1;
                }
            } else {
                //nacional
                $sql = "SELECT r.idempresa, date_format(r.fecha, '%d/%m/%Y'), idCliente, poblacionorigen, poblaciondestino, destinatario from recogidas r where r.albaranRecogida = ?";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('s', $albaran[$i]);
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
            <codigo>' . $albaran[$i] . '</codigo>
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
                    <codigo>' . $albaran[$i] . '</codigo>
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
                        if ($arr != "" && $arr != NULL) {
                            for ($j = 0; $j < count($arr); $j++) {
                                file_put_contents('tmp_apli/' . $albaran[$i] . "_" . $j . '.png', base64_decode($arr[$j]));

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

                                $pdf->Image('tmp_apli/' . $albaran[$i] . "_" . $j . ".png", $margenDerecha, $margenSuperior, 0, 145, 'PNG'); //margen derecha, margen superior        
                                $inicio = $inicio + 1;
                            }
                        }
                    } else {
                        //algo no cuadra con el resultado, buscamos por otra via.
                        getEnvio($albaran[$i]);
                    }
                } else {
                    getEnvio($albaran[$i]);
                }
            }
        }
    } else if ($ruta == "4") {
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
                $margenDerecha = 5;
                $margenSuperior = 150;
            } else if ($inicio == 4) {
                $margenDerecha = 107;
                $margenSuperior = 150;
            }
            //FUENTE FONDOS BLANCOS
            $pdf->SetFont('Courier', 'B', 20);
            //$pdf->Image('./img/gls_logo_bw_small.png', 3, 3, -300);
            $pdf->Rotate(90, 20 + $margenDerecha, 33 + $margenSuperior);
            $pdf->SetFont('Courier', 'B', 7);
            $pdf->Text(22 + $margenDerecha, 33 + $margenSuperior, 'DESTINATARIO');
            $pdf->Rotate(0);
            $pdf->Rect(20 + $margenDerecha, 12 + $margenSuperior, 80, 0.2, 'F');
            $pdf->SetFont('Courier', 'B', 8);
            $pdf->Text(21 + $margenDerecha, 15 + $margenSuperior, $destinatario);
            $pdf->Text(21 + $margenDerecha, 19 + $margenSuperior, $direccionDestino);
            $pdf->Text(21 + $margenDerecha, 23 + $margenSuperior, $codigoPostalDestino);
            $pdf->Text(31 + $margenDerecha, 23 + $margenSuperior, $poblacionDestino);
            //$pdf->Text(21, 27, $nombreProvincia);
            $pdf->Text(71 + $margenDerecha, 27 + $margenSuperior, $telefonoDestino);
            $pdf->SetFont('Courier', 'B', 7);
            $pdf->Text(5 + $margenDerecha, 25 + $margenSuperior, $fechaAlbaran);
            $pdf->Rotate(90, 39 + $margenDerecha, 80 + $margenSuperior);
            $pdf->i25(40 + $margenDerecha, 35 + $margenSuperior, $idRecogida . str_pad($a, 4, "0", STR_PAD_LEFT));
            $pdf->SetFont('Courier', 'B', 8);
            $pdf->Text(45 + $margenDerecha, 67 + $margenSuperior, $idRecogida);
            $pdf->Rotate(0);
            $pdf->Rect(35 + $margenDerecha, 32 + $margenSuperior, 65, 0.2, 'F');
            $pdf->Rect(35 + $margenDerecha, 47 + $margenSuperior, 65, 0.2, 'F');
            $pdf->Rect(35 + $margenDerecha, 68 + $margenSuperior, 65, 0.2, 'F');
            $pdf->Rotate(90, 36 + $margenDerecha, 70 + $margenSuperior);
            $pdf->Text(60 + $margenDerecha, 70 + $margenSuperior, 'REMITENTE');
            $pdf->Text(39 + $margenDerecha, 70 + $margenSuperior, 'OBSERVACIONES');
            $pdf->Rotate(0);
            $pdf->SetFont('Courier', '', 8);
            $pdf->Text(38 + $margenDerecha, 35 + $margenSuperior, $remitente);
            $pdf->Text(38 + $margenDerecha, 38 + $margenSuperior, $direccionOrigen);
            $pdf->Text(38 + $margenDerecha, 41 + $margenSuperior, $codigoPostalOrigen);
            $pdf->Text(48 + $margenDerecha, 41 + $margenSuperior, $poblacionOrigen);
            $pdf->Text(80 + $margenDerecha, 45 + $margenSuperior, '' . $idCliente);
            if (strlen($observaciones) > 43) {
                $pdf->Text(38 + $margenDerecha, 50 + $margenSuperior, substr($observaciones, 0, 43));
                if (strlen($observaciones) > 86) {
                    $pdf->Text(38 + $margenDerecha, 50 + $margenSuperior, substr($observaciones, 43, 43));
                    $pdf->Text(38 + $margenDerecha, 53 + $margenSuperior, substr($observaciones, 43, strlen($observaciones) - 43));
                }
            } else {
                $pdf->Text(38 + $margenDerecha, 50 + $margenSuperior, $observaciones);
            }
            $pdf->SetFont('Helvetica', 'B', 12);
            $pdf->Text(36 + $margenDerecha, 75 + $margenSuperior, $nomServ);
            $pdf->SetFont('Helvetica', 'B', 20);
            $pdf->Text(36 + $margenDerecha, 81 + $margenSuperior, '');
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
            $pdf->Text(20 + $margenDerecha, 115 + $margenSuperior, $idRecogida . str_pad($a, 4, "0", STR_PAD_LEFT));
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Text(5 + $margenDerecha, 120 + $margenSuperior, 'Ref. Cli.:');
            $pdf->Text(20 + $margenDerecha, 120 + $margenSuperior, $referencia);
            $inicio++;
        }
    }
}
$pdf->Output();

function getEnvio($albaranRecogida)
{
    global $link;
    global $inicio;
    global $primera;
    global $pdf;
    require_once('code128.php');


    $idEmpresa = "";
    $fecha = "";
    $idCliente = "";
    $codigoPostalOrigen = "";
    $remitente = "";
    $destinatario = "";

    //primero miramos si podemos obtener el codigo de barras con el getenvio.
    $sql = "SELECT r.idempresa, r.fecha, idCliente, codigoPostalOrigen, remitente, destinatario from recogidas r where r.idRecogida = ?";
    $sentencia = $link->prepare($sql);
    $sentencia->bind_param('s', $albaranRecogida);
    $sentencia->execute();
    $sentencia->bind_result($idEmpresa, $fecha, $idCliente, $codigoPostalOrigen, $remitente, $destinatario);
    $sentencia->fetch();
    $sentencia->close();

    if ($idEmpresa == null) {
        $sql = "SELECT r.idempresa, r.fecha, idCliente, codigoPostalOrigen, remitente, destinatario from recogidas r where r.albaranRecogida = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaranRecogida);
        $sentencia->execute();
        $sentencia->bind_result($idEmpresa, $fecha, $idCliente, $codigoPostalOrigen, $remitente, $destinatario);
        $sentencia->fetch();
        $sentencia->close();
    }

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

        if ($arr != "" && $arr != NULL) {
            for ($j = 0; $j < count($arr); $j++) {
                file_put_contents('tmp_apli/' . $albaranRecogida . "_" . $j . '.png', base64_decode($arr[$j]));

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

                $pdf->Image('tmp_apli/' . $albaranRecogida . "_" . $j . ".png", $margenDerecha, $margenSuperior, 0, 145, 'PNG'); //margen derecha, margen superior        
                $inicio = $inicio + 1;
            }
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

            if ($arr != "" && $arr != NULL) {
                for ($j = 0; $j < count($arr); $j++) {
                    file_put_contents('tmp_apli/' . $albaran[$i] . "_" . $j . '.png', base64_decode($arr[$j]));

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

                    $pdf->Image('tmp_apli/' . $albaran[$i] . "_" . $j . ".png", $margenDerecha, $margenSuperior, 0, 145, 'PNG'); //margen derecha, margen superior        
                    $inicio = $inicio + 1;
                }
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
