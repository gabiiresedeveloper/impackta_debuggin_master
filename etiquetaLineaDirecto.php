<?php
include('connect.php');
require_once('code128.php');
$pdf = new PDF_Code128('P', 'mm', array(100, 147));
$id = $_GET["id"];

//Obtenemos el ID del directo para poder imprimir datos de origen
$consulta = "SELECT 
            d.`iddirecto`
            FROM directolineas d
            WHERE d.id = $id";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idDirecto = $pos[0];
}

//obtenemos todos los datos del directo
//origen, destinos, pesos, etc...

$consulta = "SELECT 
            d.`id`,
            d.`idcliente`,
            d.`idservicio`,
            d.`remitente`,
            d.`codigopostal`,
            d.`poblacion`,
            d.`direccion`,
            d.`telefono`,
            d.`email`
            FROM directo d
            WHERE d.id = $idDirecto";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idcliente = $pos[1];
    $idservicio = $pos[2];
    $remitente = $pos[3];
    $codigopostal = $pos[4];
    $poblacion = $pos[5];
    $direccion = $pos[6];
    $telefono = $pos[7];
    $email = $pos[8];
}

$consulta = "SELECT 
                dl.`id`,
                dl.`prioridad`,
                dl.`destinatario`,
                dl.`direccion`,
                dl.`poblacion`,
                dl.`codigopostal`,
                dl.`instrucciones`,
                dl.`telefono`,
                dl.`movil`,
                dl.`email`,
                dl.`bultos`
            FROM `directolineas` dl
            WHERE dl.`id` = $id AND dl.`prioridad` > 0
            GROUP BY dl.`id`";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $idLinea = $pos[0];
    $prioridad = $pos[1];
    $destinatario = $pos[2];
    $direccionL = $pos[3];
    $poblacionL = $pos[4];
    $codigopostalL = $pos[5];
    $instrucciones = $pos[6];
    $telefonoL = $pos[7];
    $movilL = $pos[8];
    $emailL = $pos[9];
    $bultos = $pos[10];

    for ($i = 0; $i < intval($bultos); $i++) {
        $consulta2 = "SELECT imprimirPdf, imprimirCalibracion FROM clientes WHERE idCliente='" . $_SESSION["idCliente"] . "'";
        $resultImpr = mysqli_query($link, $consulta2);
        if ($roweti = mysqli_fetch_array($resultImpr)) {
            $imprimirPdf = $roweti['imprimirPdf'];
        }

        if ($imprimirPdf == "N") {
            //etiqueta TLE
            header("Content-type: application/octet");
            $timeCode = Date("U");
            header("Content-Disposition: attachment; filename=\"" . $timeCode . ".tle\"");
            if ($destinatario == "" || $poblacionL == "" || $direccionL == "") {
                $texto = "^XA^BY3" . "\r\n";
                $texto .= "^CI28" . "\r\n";
                $texto .= "^LL900" . "\r\n";
                $texto .= "^FO10,50^AUN,50,50^FD IMPACKTA^FS" . "\r\n";
                $texto .= "^FO50,600^AVN,150,150^FDNO VALIDO^FS" . "\r\n";
                $texto .= "^XZ" . "\r\n";
                echo $texto;
            } else {
                $texto = "^XA^BY3" . "\r\n";
                $texto .= "^CI28" . "\r\n";
                $texto .= "^LL900" . "\r\n";
                $texto .= "^FO10,50^AUN,50,50^FD  IMPACKTA^FS" . "\r\n";
                $texto .= "^FO200,100^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO170,125^AQB,1,1^FDDESTINATARIO^FS" . "\r\n";
                $texto .= "^FO200,100^ARN,1,1^FD" . $destinatario . "^FS" . "\r\n";
                $texto .= "^FO200,130^ARN,1,1^FD" . substr($direccionL, 0, 43) . "^FS" . "\r\n";
                $texto .= "^FO200,160^ARN,1,1^FD" . substr($direccionL, 43, strlen($direccionL)) . "^FS" . "\r\n";
                $texto .= "^FO200,190^ARN,1,1^FD" . $codigopostalL . " " . $poblacionL . "^FS" . "\r\n";
                $texto .= "^FO200,220^ARN,1,1^FD" . $movilL . " - " . $telefonoL . "^FS" . "\r\n";
                $texto .= "^FO300,260^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO270,265^AQB,1,1^FDREMITENTE^FS" . "\r\n";
                $texto .= "^FO300,270^APN,1,1^FD" . $remitente . "^FS" . "\r\n";
                $texto .= "^FO300,290^APN,1,1^FD" . $direccion . "^FS" . "\r\n";
                $texto .= "^FO300,310^APN,1,1^FD" . $codigopostal . " " . $poblacion . "^FS" . "\r\n";
                $texto .= "^FO600,350^APN,1,1^FD6505" . $idcliente . "^FS" . "\r\n";
                $texto .= "^FO300,380^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO270,390^AQB,1,1^FDINSTRUCCIONES^FS" . "\r\n";
                $texto .= "^FO300,400^APN,1,1^FD" . substr($instrucciones, 0, 43) . "^FS" . "\r\n";
                $texto .= "^FO300,420^APN,1,1^FD" . substr($instrucciones, 43, strlen($instrucciones)) . "^FS" . "\r\n";
                $texto .= "^FO300,540^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO300,545^ATN,10,10^FD" . $idservicio . "^FS" . "\r\n";
                $texto .= "^FO300,840^AUN,50,50^FD" . $codigopostalL . "^FS" . "\r\n";
                $texto .= "^FO600,840^AUN,50,50^FD" . $i + 1 . '/' . $bultos . "^FS" . "\r\n";
                $texto .= "^FO300,890^GB775,0,2,B,3^FS" . "\r\n";
                $texto .= "^FO10,905^ADN,1,1^FD  Parada:  ^FS" . "\r\n";
                $texto .= "^FO110,895^ASN,1,1^FD" . $prioridad . "^FS" . "\r\n";
                $texto .= "^FO10,945^ADN,1,1^FD  Cod: ^FS" . "\r\n";
                $texto .= "^FO110,935^ASN,1,1^FD" . $idLinea . "^FS" . "\r\n";
                $texto .= "^XZ" . "\r\n";
                echo $texto;
            }
        } else {

            //hacer en pdf
            if ($destinatario == "" || $poblacionL == "" || $direccionL == "") {
                $pdf->AddPage();
                //FUENTE FONDOS BLANCOS
                $pdf->SetFont('Courier', 'B', 20);
                $pdf->Text(5, 10, 'IMPACKTA');
                $pdf->SetFont('Helvetica', 'B', 20);
                $pdf->Text(36, 81, '');
                $pdf->SetFont('Helvetica', 'B', 42);
            } else {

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
                $pdf->Text(21, 19, substr($direccionL, 0, 43));
                $pdf->Text(21, 23, substr($direccionL, 43, strlen($direccionL)));
                $pdf->Text(21, 27, $codigopostalL);
                $pdf->Text(31, 27, $poblacionL);
                $pdf->Text(21, 31, $movilL . " - " . $telefonoL);
                $pdf->SetFont('Courier', 'B', 7);
                $pdf->Rotate(90, 36, 70);
                $pdf->SetFont('Courier', 'B', 8);
                $pdf->Rotate(0);
                $pdf->Rect(35, 32, 65, 0.2, 'F');
                $pdf->Rect(35, 47, 65, 0.2, 'F');
                $pdf->Rect(35, 68, 65, 0.2, 'F');
                $pdf->Rotate(90, 36, 70);
                $pdf->Text(60, 70, 'REMITENTE');
                $pdf->Text(39, 70, 'INSTRUCCIONES');
                $pdf->Rotate(0);
                $pdf->SetFont('Courier', '', 8);
                $pdf->Text(38, 35, $remitente);
                $pdf->Text(38, 38, $direccion);
                $pdf->Text(38, 41, $codigopostal);
                $pdf->Text(48, 41, $poblacion);
                $pdf->Text(76, 45, $idcliente);
                $pdf->Text(38, 50, substr($instrucciones, 0, 35));
                $pdf->Text(38, 53, substr($instrucciones, 34, strlen($instrucciones)));
                $pdf->Text(38, 56, substr($instrucciones, 71, strlen($instrucciones)));
                $pdf->SetFont('Helvetica', 'B', 20);
                $pdf->Text(36, 75, $idservicio);
                $pdf->SetFont('Helvetica', 'B', 17);
                $pdf->Text(36, 111, $codigopostalL);
                $pdf->Text(72, 111, $i + 1);
                $pdf->Text(76, 111, '/');
                $pdf->Text(79, 111, $bultos);
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->Text(5, 115, 'Parada:  ');
                $pdf->SetFont('Helvetica', 'B', 10);
                $pdf->Text(20, 115, $prioridad);
                $pdf->SetFont('Helvetica', '', 10);
                $pdf->Text(5, 120, 'Cod. :');
                $pdf->Text(20, 120, $idLinea);
            }
        }
    }
}
$pdf->Output();
