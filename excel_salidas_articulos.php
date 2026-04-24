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
        ->setTitle("Articulos")
        ->setSubject("Articulos")
        ->setDescription("")
        ->setKeywords("")
        ->setCategory("");

// Agregar Informacion
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'ESTADO')
        ->setCellValue('B1', 'SALIDA')
        ->setCellValue('C1', 'FECHA')
        ->setCellValue('D1', 'ALBARAN')
        ->setCellValue('E1', 'CODIGO')
        ->setCellValue('F1', 'NOMBRE')
        ->setCellValue('G1', 'UNIDADES');

$linea = 2;




$consulta = "SELECT ls.estado, ls.idLogisticaSalida, ls.fecha, CONCAT(ls.albaran, ls.subAlbaran), lm.codigo, lm.nombre, COUNT(*), a.ultimoEstado, e.nombreParaCliente, e.color  
FROM logisticasalidas ls 
JOIN logisticaentradaslineas lel ON lel.idLogisticaSalida=ls.idLogisticaSalida 
JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
WHERE ls.idCliente='$idCliente' AND ls.fecha between '$desde 00:00:00' AND '$hasta 23:59:59' AND ls.interna='0' 
GROUP BY ls.idLogisticaSalida, lel.identificadorBulto";

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    $dia = substr($pos[2], 8, 2);
    $mes = substr($pos[2], 5, 2);
    $ano = substr($pos[2], 0, 4);

    $fecha = $dia . "-" . $mes . "-" . $ano;

    $estado = $pos[0];


    if ($pos[7] != '100' && !empty($pos[8]))
    {
        $estado = $pos[8];
    }


    $estado = ucwords(strtolower($estado));



    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $linea, $estado)
            ->setCellValue('B' . $linea, $pos[1])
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