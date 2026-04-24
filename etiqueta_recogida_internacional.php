<?php
include('connect.php');

$tipo = "ZPL";
if (isset($_GET["tipo"])) {
    $tipo = $_GET["tipo"];
}

$pdf;
$zpl;

if (isset($_GET["recogida"])) {
    $recogida = $_GET["recogida"];
    $recogidas = preg_split('/,/', $recogida);
}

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
                idrecogida IN ('" . implode("','", $recogidas) . "');";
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

    if ($tipo == "ZPL") {
        for ($i = 0; $i < $bultos; $i++) {
            $zpl .= "^XA^BY3
            ^CI28
            ^LL900  
            ^CF0,60
            ^CF0,35
            ^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS
            ^CF0,30
            ^FO50,115^FDDate: $fecha^FS
            ^FO50,155^FDRef: $referencia^FS
            ^FO50,200^GB700,3,3^FS
            ^CF0,30
            ^FO50,250^FDSENDER^FS
            ^CFA,30
            ^FO50,300^FD$remitente^FS
            ^FO50,340^FD$direccionOrigen^FS
            ^FO50,380^FD$codigoPostalOrigen | $poblacionOrigen^FS
            ^FO50,420^FD$telefonoOrigen | $emailOrigen^FS
            ^FO50,460^FD$observacionesRecogida^FS
            ^FO50,510^GB700,3,3^FS
            ^CF0,30
            ^FO50,540^FDRECIPIENT^FS
            ^CFA,30
            ^FO50,590^FD$destinatario^FS
            ^FO50,630^FD$direccionDestino^FS
            ^FO50,670^FD$codigoPostalDestino | $poblacionDestino^FS
            ^FO50,710^FD$telefonoDestino | $movilDestino^FS
            ^FO50,750^FD$emailDestino^FS
            ^FO50,790^FD$observacionesEnvio^FS
            ^FO50,840^GB700,3,3^FS
            ^XZ";
        }
    } else {
        //pdf
        //AC-111/AC-114
        require('code128.php');
        $pdf = new PDF_Code128('P', 'mm', array(100, 150));
        for ($i = 0; $i < $bultos; $i++) {
            $pdf->AddPage();
            $pdf->SetFont('Courier', 'B', 28);
            //$pdf->Text(5, 10, 'GLS');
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

if ($tipo == "ZPL") {
    header("Content-type: application/octet");
    header("Content-Disposition: attachment; filename=\"" . generateRandomString() . ".tle\"");
    echo $zpl;
} else {
    //pdf
    //AC-111/AC-114
    $pdf->Output();
}

function generateRandomString($length = 16)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ_';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
