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
        ->setTitle("Entradas")
        ->setSubject("Entradas")
        ->setDescription("")
        ->setKeywords("")
        ->setCategory("");

// Agregar Informacion
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'ESTADO')
        ->setCellValue('B1', 'ENTRADA')
        ->setCellValue('C1', 'FECHA')
        ->setCellValue('D1', 'ALBARAN');

$linea = 2;




$consulta = "SELECT le.estado, le.idLogisticaEntrada, le.fecha, le.albaranCliente 
FROM logisticaentradas le 
WHERE le.idCliente='$idCliente' AND le.fecha between '$desde' AND '$hasta'";

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    $dia = substr($pos[2], 8, 2);
    $mes = substr($pos[2], 5, 2);
    $ano = substr($pos[2], 0, 4);

    $fecha = $dia . "-" . $mes . "-" . $ano;

   
    
    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $linea, $pos[0])
            ->setCellValue('B' . $linea, $pos[1])
            ->setCellValue('C' . $linea, $fecha)
            ->setCellValue('D' . $linea, $pos[3]);

    $linea = $linea + 1;
}



$objPHPExcel->getActiveSheet()->setTitle('Hoja1');

// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);

$nombreFichero = "ENTRADAS_" . $idCliente . "_" . $fechaFichero . ".xls";

// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=' . $nombreFichero);
header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
$objWriter->save('php://output');
exit;
?>