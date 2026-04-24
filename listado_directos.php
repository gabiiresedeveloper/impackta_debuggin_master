<?php include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$desde = $_GET["desde"];
$hasta = $_GET["hasta"];

$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);
$desdeBuscar = $ano . "/" . $mes . "/" . $dia;

$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);
$hastaBuscar = $ano . "/" . $mes . "/" . $dia;

$consulta = "SELECT nombre FROM clientes WHERE idCliente='$idCliente'";
$resultMani = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($resultMani)) {
    $nombreCliente = $pos['nombre'];
}
$resultadoQuery = [];
//CAPTURO TODOS LOS ALBARANES QUE TIENE EL CLIENTE HOY
$consulta = "SELECT 
                d.`id`,
                dl.`id`,
                s.`nombre`,
                d.`remitente`,
                d.`codigopostal`,
                d.`poblacion`,
                d.`direccion`,
                d.`telefono`,
                d.`totalKMS`,
                d.`hora_min`,
                d.`hora_max`,
                d.`precio_presupuesto`,
                dl.`prioridad`,
                dl.`km`,
                dl.`destinatario`,
                dl.`persona_contacto`,
                dl.`codigopostal`,
                dl.`poblacion`,
                dl.`direccion`,
                dl.`telefono`
            FROM `directo` d
            JOIN `servicios` s ON d.`idservicio` = s.`idServicio`
            JOIN `directolineas` dl ON d.id = dl.`iddirecto`
            WHERE 
                d.`fecha_inicio` BETWEEN '$desdeBuscar' AND '$hastaBuscar' AND 
                d.`idcliente` = '$idCliente' AND 
                dl.`prioridad` > 0 AND 
                d.`anulado` = '0'
                ORDER BY d.`id`, dl.`id`";

$resultMani = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($resultMani)) {
    $temp = [
        "idDirecto" => $pos[0],
        "idLinea" => $pos[1],
        "servicio" => $pos[2],
        "remitente" => $pos[3],
        "codigoPostal" => $pos[4],
        "poblacion" => $pos[5],
        "direccion" => $pos[6],
        "telefono" => $pos[7],
        "totalKms" => $pos[8],
        "horaMin" => $pos[9],
        "horaMax" => $pos[10],
        "precio" => $pos[11],
        "prioridad" => $pos[12],
        "paradaKm" => $pos[13],
        "destinatario" => $pos[14],
        "persona_contacto" => $pos[15],
        "codigoPostalDestino" => $pos[16],
        "poblacionDestino" => $pos[17],
        "direccionDestino" => $pos[18],
        "telefonoDestino" => $pos[19]
    ];
    array_push($resultadoQuery, $temp);
}

if (count($resultadoQuery) == 0) {
    ?>
    <script>
        alert("No tiene albaranes para crear un listado");
        window.close();
    </script>
<?php
} else {
    include('pdf/fpdf.php');

    $pdf = new FPDF('L', 'mm', 'A4');

    $pdf->AddPage();
    $pdf->SetFont('Courier', '', 25);
    $pdf->Text(120, 12, 'LISTADO');

    $pdf->SetFont('Courier', '', 9);
    $pdf->Text(10, 10, 'Cliente: ' . $idCliente . " - " . utf8_decode($nombreCliente));
    $tempIdDirecto = 0;
    $altura = 15;
    for ($i = 0; $i < count($resultadoQuery); $i++) {
        //printamos el directo (origen)
        if ($tempIdDirecto == 0 || $tempIdDirecto != $resultadoQuery[$i][idDirecto]) {
            $tempIdDirecto = $resultadoQuery[$i][idDirecto];
            
            $altura = $altura + 5;
            $pdf->Rect(10,$altura+1,23,0);
            $pdf->Text(10, $altura, 'Id directo: ' . $resultadoQuery[$i][idDirecto]);
            $pdf->Text(40, $altura, 'Id destino: ' . $resultadoQuery[$i][idLinea]);
            $pdf->Text(75, $altura, 'Origen: ' . $resultadoQuery[$i][remitente]);
            $pdf->Text(140, $altura, $resultadoQuery[$i][direccion] . ", " . $resultadoQuery[$i][codigoPostal] . ", " . $resultadoQuery[$i][poblacion]);
            $pdf->Text(10, $altura + 5, 'Servicio: ' . $resultadoQuery[$i][servicio]);
            $pdf->Text(100, $altura + 5, 'Distancia: ' . $resultadoQuery[$i][totalKms] . " Kms.  Recogida: " . $resultadoQuery[$i][horaMin] . " - " . $resultadoQuery[$i][horaMax]);
            $pdf->Text(220, $altura + 5, 'Presupuesto: ' . $resultadoQuery[$i][precio] . ' Euros');
            $pdf->Rect(10,$altura+1,270,0);
            $altura = $altura + 10;
        }

        $pdf->Text(10, $altura, 'Id destino: ' . $resultadoQuery[$i][idLinea]);
        $pdf->Text(40, $altura, utf8_decode('Parada Nº: ') . $resultadoQuery[$i][prioridad]);
        $pdf->Text(65, $altura, 'Destinatario: ' . $resultadoQuery[$i][destinatario]);
        $pdf->Text(135, $altura, 'Direccion: ' . $resultadoQuery[$i][direccionDestino] . " ," . $resultadoQuery[$i][codigoPostalDestino] . ", " . $resultadoQuery[$i][poblacionDestino]);
        // //$pdf->Text(55, $altura * ($i + 1)+5, 'Distancia: ' . $resultadoQuery[$i][paradaKm] . ' Kms.');
       
        $altura = $altura + 5;
        if($altura > 200){
            $altura = 10;
            $pdf->AddPage();
        }
    }




    // $pdf->Rect(193, $altura, 13, 4);
    // $pdf->Rect(206, $altura, 8, 4);
    // $pdf->Rect(214, $altura, 13, 4);
    // $pdf->Rect(227, $altura, 60, 4);

    // $pdf->Text(194, $altura + 3, $totalReemb);
    // $pdf->Text(207, $altura + 3, $totalBul);
    // $pdf->Text(215, $altura + 3, $totalPeso);
    // $pdf->Text(228, $altura + 3, 'Total Albaranes: ' . $totalAlb);

    $pdf->Output();
}
?>