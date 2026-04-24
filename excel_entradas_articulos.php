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
        ->setCellValue('D1', 'ALBARAN')
        ->setCellValue('E1', 'CODIGO')
        ->setCellValue('F1', 'NOMBRE')
        ->setCellValue('G1', 'UNIDADES');

$linea = 2;




$consulta = "SELECT le.estado, le.fecha, le.idLogisticaEntrada, le.albaranCliente, lm.codigo, lm.nombre, COUNT(*) 
FROM logisticaentradas le 
JOIN logisticaentradaslineas lel ON le.idLogisticaEntrada=lel.idLogisticaEntrada 
JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
WHERE le.fecha between '$desde' AND '$hasta' AND le.idCliente='$idCliente' 
GROUP BY lel.idLogisticaEntrada, lel.identificadorBulto";


$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    $dia = substr($pos[1], 8, 2);
    $mes = substr($pos[1], 5, 2);
    $ano = substr($pos[1], 0, 4);

    $fecha = $dia . "-" . $mes . "-" . $ano;



    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $linea, $pos[0])
            ->setCellValue('B' . $linea, $pos[2])
            ->setCellValue('C' . $linea, $fecha)
            ->setCellValue('D' . $linea, $pos[3])
            ->setCellValue('E' . $linea, $pos[4])
            ->setCellValue('F' . $linea, $pos[5])
            ->setCellValue('G' . $linea, $pos[6]);

    $linea = $linea + 1;
}



$objPHPExcel->getActiveSheet()->setTitle('Hoja1');

// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);

$nombreFichero = "ARTICULOS_" . $idCliente . "_" . $fechaFichero . ".xls";

// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=' . $nombreFichero);
header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
$objWriter->save('php://output');
exit;
?>