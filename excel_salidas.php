<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}

require_once 'Classes/PHPExcel.php';

$idCliente = $_SESSION["idCliente"];
$fechaFichero = date("d/m/Y_H.m.s");
$desde = $_GET["desde"];
$hasta = $_GET["hasta"];

$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);

$desde = $ano . "/" . $mes . "/" . $dia;

$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);

$hasta = $ano . "/" . $mes . "/" . $dia;





$objPHPExcel = new PHPExcel();

// Establecer propiedades
$objPHPExcel->getProperties()
        ->setCreator("Impackta")
        ->setLastModifiedBy("Impackta")
        ->setTitle("Salidas")
        ->setSubject("Salidas")
        ->setDescription("")
        ->setKeywords("")
        ->setCategory("");

// Agregar Informacion
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'ESTADO')
        ->setCellValue('B1', 'SALIDA')
        ->setCellValue('C1', 'FECHA SOLICITUD')
        ->setCellValue('D1', 'FECHA SALIDA')
        ->setCellValue('E1', 'ALBARAN CLIENTE')
        ->setCellValue('F1', 'REFERENCIA')
        ->setCellValue('G1', 'USUARIO')
        ->setCellValue('H1', 'ALBARAN')
        ->setCellValue('I1', 'SERVICIO')
        ->setCellValue('J1', 'DESTINATARIO')
        ->setCellValue('K1', 'POBLACION')
        ->setCellValue('L1', 'BULTOS');

$linea = 2;




$consulta = "SELECT ls.estado, ls.referencia, ls.idLogisticaSalida, DATE_FORMAT(ls.fecha, '%d-%m-%Y'), 
(SELECT nombre FROM servicios WHERE idServicio=ls.servicio) as servi, 
ls.destinatario, ls.poblacion, cu.nombre, ls.albaranCliente, ls.albaran, ls.subAlbaran, a.ultimoEstado, e.nombreParaCliente, e.color, s.nombre, a.destinatario, a.poblacionDestino, a.bultos,  DATE_FORMAT(ls.fechaRegistro, '%d-%m-%Y %H:%i:%s')
FROM logisticasalidas ls 
LEFT JOIN clientesusuarios cu ON cu.idUsuario=ls.idUsuario 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
LEFT JOIN servicios s ON s.idServicio=a.servicio 
WHERE ls.idCliente='$idCliente' AND (ls.fecha between '$desde 00:00:00' AND '$hasta 23:59:59' OR ls.fechaRegistro between '$desde 00:00:00' AND '$hasta 23:59:59') AND ls.interna='0'";


$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    $destinatario = $pos[5];
    $poblacion = $pos[6];
    $bultos = "";
    $servicio = $pos[4];

    $estado = $pos[0];

    $albaran = $pos[9] . $pos[10];

    $bultos = $pos[17];


    if ($pos[11] != '100' && !empty($pos[12]))
    {
        $estado = $pos[12];

        $destinatario = $pos[15];
        $poblacion = $pos[16];

        $servicio = $pos[14];
    }


    $estado = ucwords(strtolower($estado));



    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $linea, $estado)
            ->setCellValue('B' . $linea, $pos[2])
            ->setCellValue('C' . $linea, $pos[18])
            ->setCellValue('D' . $linea, $pos[3])
            ->setCellValue('E' . $linea, $pos[8])
            ->setCellValue('F' . $linea, $pos[1])
            ->setCellValue('G' . $linea, $pos[7])
            ->setCellValue('H' . $linea, $albaran)
            ->setCellValue('I' . $linea, $servicio)
            ->setCellValue('J' . $linea, $destinatario)
            ->setCellValue('K' . $linea, $poblacion)
            ->setCellValue('L' . $linea, $bultos);

    $linea = $linea + 1;
}



$objPHPExcel->getActiveSheet()->setTitle('Hoja1');

// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);

$nombreFichero = "SALIDAS_" . $idCliente . "_" . $fechaFichero . ".xls";

// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=' . $nombreFichero);
header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
$objWriter->save('php://output');
exit;
?>