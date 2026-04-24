<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

require_once 'Classes/PHPExcel.php';

$idCliente = $_SESSION["idCliente"];
$fechaFichero = date("d/m/Y_H.m.s");
$desde = $_GET["desde"];
$hasta = $_GET["hasta"];
$albaranDesde = $_GET["albaranDesde"];
$albaranHasta = $_GET["albaranHasta"];
$pagados = $_GET["portesPagados"];
$debidos = $_GET["portesDebidos"];
$retorno = $_GET["retorno"];
$sabado = $_GET["sabado"];
$albaranCliente = $_GET["albaranCliente"];
$avisoSmsDestino = $_GET["avisoSMS"];
$avisoEmailDestino = $_GET["avisoEmailDestino"];
$avisoEmailOrigen = $_GET["avisoEmailOrigen"];
$reembolso = $_GET["reembolso"];
$servicio = $_GET["servicio"];
$pesoDesde = $_GET["pesoDesde"];
$pesoHasta = $_GET["pesoHasta"];
$bultosDesde = $_GET["bultosDesde"];
$bultosHasta = $_GET["bultosHasta"];

$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);
$desdeBuscar = $ano . "/" . $mes . "/" . $dia;

$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);
$hastaBuscar = $ano . "/" . $mes . "/" . $dia;

//AC-23/AC-42
$desdeEstado2 = date("Y/m/d", strtotime($desdeBuscar . "- 90 days"));
$consulta = "SELECT 
                envio_ultimo_estado_web(a.serviciocompleto), 
                a.fechaUltimoEstado, 
                a.referencia as 'Ref', 
                a.serviciocompleto as 'Albaran', 
                a.fecha as 'Fecha', 
                a.codigoDepartamento as 'Dept', 
                a.servicio as 'Servicio', 
                a.bultos as 'Bultos', 
                a.peso as 'Peso', 
                a.destinatario as 'Destinatario', 
                a.codigoPostalDestino as 'CPDestino', 
                a.poblacionDestino as 'PoblacionDestino', 
                a.direccionDestino as 'DireccionDestino', 
                a.telefonoDestino as 'TelefonoDestino', 
                a.movilDestino as 'MovilDestino', 
                a.transmitido as 'Transmitido', 
                a.idZona as 'Zona', 
                a.observaciones as 'Observaciones', 
                a.movilDestino, 
                a.emailDestino, 
                a.rembolso, 
                a.portes, 
                a.retorno, 
                a.sabado, 
                a.albaranCliente,
                a.avisoSMS, 
                a.avisoEmailDestino, 
                a.avisoEmailOrigen, 
                a.`remitente`, 
                GROUP_CONCAT(ce.nombre), 
                m.albruta as 'codigo_de_barras',
                m.parcelNumber as parcelNumber
            FROM albaranes a
            LEFT JOIN direccioneshabituales dh ON a.idDireccionHabitual=dh.idDireccionHabitual
            LEFT JOIN `albaranesetiquetas` ae on a.`serviciocompleto` = ae.`serviciocompleto`
            LEFT JOIN `clientesetiquetas` ce on ce.`idEtiqueta` = ae.`idetiqueta`
            LEFT JOIN `matchingalbruta` m ON a.serviciocompleto = m.albmyimpackta
            WHERE a.idCliente='$idCliente' AND a.anulado='0' AND a.tipo IN ('E','Y','P') 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_abonados) 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_refactura) 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_siniestros) ";

if (!empty($albaranDesde)) {
    if (!empty($albaranHasta)) {
        $consulta = $consulta . " AND CONCAT(a.albaran,'',a.subAlbaran)>='$albaranDesde' AND CONCAT(a.albaran,'',a.subAlbaran)<='$albaranHasta'";
    } else {
        $consulta = $consulta . " AND CONCAT(a.albaran,'',a.subAlbaran)='$albaranDesde'";
    }
} else {
    $consulta = $consulta . " AND a.fecha>='$desdeBuscar' AND a.fecha<='$hastaBuscar'";
    if ($pagados == "true" && $debidos == "false") {
        $consulta = $consulta . " AND a.portes='P'";
    } else if ($pagados == "false" && $debidos == "true") {
        $consulta = $consulta . " AND a.portes='D'";
    }

    if ($retorno == "true") {
        $consulta = $consulta . " AND a.retorno='S'";
    }

    if ($sabado == "true") {
        $consulta = $consulta . " AND a.sabado='S'";
    }

    if ($albaranCliente == "true") {
        $consulta = $consulta . " AND a.albaranCliente='S'";
    }

    if ($avisoSmsDestino == "true") {
        $consulta = $consulta . " AND a.avisoSMS='S'";
    }

    if ($avisoEmailDestino == "true") {
        $consulta = $consulta . " AND a.avisoEmailDestino='S'";
    }

    if ($avisoEmailOrigen == "true") {
        $consulta = $consulta . " AND a.avisoEmailOrigen='S'";
    }

    if ($reembolso == "true") {
        $consulta = $consulta . " AND a.rembolso>'0'";
    }

    if ($servicio != "0") {
        $consulta = $consulta . " AND a.servicio='$servicio'";
    }

    if (!empty($pesoDesde)) {
        $consulta = $consulta . " AND a.peso>='$pesoDesde'";
    }

    if (!empty($pesoHasta)) {
        $consulta = $consulta . " AND a.peso<='$pesoHasta'";
    }

    if (!empty($bultosDesde)) {
        $consulta = $consulta . " AND a.bultos>='$bultosDesde'";
    }

    if (!empty($bultosHasta)) {
        $consulta = $consulta . " AND a.bultos<='$bultosHasta'";
    }
}
$consulta = $consulta . " group by a.`serviciocompleto`";

// Crea un nuevo objeto PHPExcel
$objPHPExcel = new PHPExcel();
// Establecer propiedades
$objPHPExcel->getProperties()
        ->setCreator("Impackta")
        ->setLastModifiedBy("Impackta")
        ->setTitle("Albaranes")
        ->setSubject("Albaranes")
        ->setDescription("")
        ->setKeywords("")
        ->setCategory("");
// Agregar Informacion
$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', 'ESTADO')
    ->setCellValue('B1', 'FECHA-HORA ULTIMO ESTADO')
    ->setCellValue('C1', 'REFERENCIA')
    ->setCellValue('D1', 'ALBARAN')
    ->setCellValue('E1', 'FECHA')
    ->setCellValue('F1', 'DEPARTAMENTO.')
    ->setCellValue('G1', 'SERVICIO')
    ->setCellValue('H1', 'BULTOS')
    ->setCellValue('I1', 'PESO')
    ->setCellValue('J1', 'DESTINATARIO')
    ->setCellValue('K1', 'CODIGO POSTAL')
    ->setCellValue('L1', 'POBLACION')
    ->setCellValue('M1', 'DIRECCION')
    ->setCellValue('N1', 'TELEFONO')
    ->setCellValue('O1', 'MOVIL')
    ->setCellValue('P1', 'EMAIL')
    ->setCellValue('Q1', 'OBSERVACIONES')
    ->setCellValue('R1', 'REEMBOLSO')
    ->setCellValue('S1', 'PORTES')
    ->setCellValue('T1', 'RETORNO')
    ->setCellValue('U1', 'SABADO')
    ->setCellValue('V1', 'ALBARAN CLIENTE')
    ->setCellValue('W1', 'SMS DESTINO')
    ->setCellValue('X1', 'EMAIL DESTINO')
    ->setCellValue('Y1', 'EMAIL ORIGEN')
    ->setCellValue('Z1', 'REMITENTE')
    ->setCellValue('AA1', 'TAGS')
    ->setCellValue('AB1', 'CODIGO DE BARRAS')
    ->setCellValue('AC1', 'PARCEL NUMBER');

$linea = 2;
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($resultDir)) {
    $dia = substr($pos['Fecha'], 8, 2);
    $mes = substr($pos['Fecha'], 5, 2);
    $ano = substr($pos['Fecha'], 2, 2);
    $fechaAlbaran = $dia . "/" . $mes . "/" . $ano;
    $datos = explode(";", $pos[0]);
    $estadoMomento = $datos[0];
    $fechaEstado = $datos[1];

    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A' . $linea, $estadoMomento)
        ->setCellValue('B' . $linea, $fechaEstado)
        ->setCellValue('C' . $linea, $pos['Ref'])
        ->setCellValue('D' . $linea, $pos['Albaran'])
        ->setCellValue('E' . $linea, $fechaAlbaran)
        ->setCellValue('F' . $linea, $pos['Dept'])
        ->setCellValue('G' . $linea, $pos['Servicio'])
        ->setCellValue('H' . $linea, $pos['Bultos'])
        ->setCellValue('I' . $linea, $pos['Peso'])
        ->setCellValue('J' . $linea, $pos['Destinatario'])
        ->setCellValue('K' . $linea, $pos['CPDestino'])
        ->setCellValue('L' . $linea, $pos['PoblacionDestino'])
        ->setCellValue('M' . $linea, $pos['DireccionDestino'])
        ->setCellValue('N' . $linea, $pos['TelefonoDestino'])
        ->setCellValue('O' . $linea, $pos['movilDestino'])
        ->setCellValue('P' . $linea, $pos['emailDestino'])
        ->setCellValue('Q' . $linea, $pos['Observaciones'])
        ->setCellValue('R' . $linea, $pos['rembolso'])
        ->setCellValue('S' . $linea, $pos['portes'])
        ->setCellValue('T' . $linea, $pos['retorno'])
        ->setCellValue('U' . $linea, $pos['sabado'])
        ->setCellValue('V' . $linea, $pos['albaranCliente'])
        ->setCellValue('W' . $linea, $pos['avisoSMS'])
        ->setCellValue('X' . $linea, $pos['avisoEmailDestino'])
        ->setCellValue('Y' . $linea, $pos['avisoEmailOrigen'])
        ->setCellValue('Z' . $linea, $pos[28])
        ->setCellValue('AA' . $linea, $pos[29])
        ->setCellValue('AB' . $linea, $pos[30]." ")
        ->setCellValue('AC' . $linea, $pos['parcelNumber']." ");

    $linea = $linea + 1;
}



// Renombrar Hoja
$objPHPExcel->getActiveSheet()->setTitle('Hoja1');
// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);
$nombreFichero = "ALB_" . $idCliente . "_" . $fechaFichero . ".xls";
// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=' . $nombreFichero);
header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
$objWriter->save('php://output');
exit;
?>