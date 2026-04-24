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
$identificadorBulto = $_GET["id"];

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
        ->setCellValue('C1', 'FECHA')
        ->setCellValue('D1', 'ALBARAN CLIENTE')
        ->setCellValue('E1', 'REFERENCIA')
        ->setCellValue('F1', 'USUARIO')
        ->setCellValue('G1', 'ALBARAN')
        ->setCellValue('H1', 'SERVICIO')
        ->setCellValue('I1', 'DESTINATARIO')
        ->setCellValue('J1', 'POBLACION')
        ->setCellValue('K1', 'UNIDADES');

$linea = 2;




$consulta = "SELECT ls.estado, ls.referencia, ls.idLogisticaSalida, ls.fecha, (SELECT nombre FROM servicios WHERE idServicio=ls.servicio) as servi, ls.destinatario, ls.poblacion, cu.nombre, ls.albaranCliente, ls.albaran, ls.subAlbaran, a.ultimoEstado, e.nombreParaCliente, e.color, s.nombre, a.destinatario, a.poblacionDestino, COUNT(*), lel.codigoUnico, lel.lote, lel.fechaCaducidad, lm.unico, lm.fifo 
FROM logisticasalidas ls 
JOIN logisticaentradaslineas lel ON lel.idLogisticaSalida=ls.idLogisticaSalida 
JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
LEFT JOIN clientesusuarios cu ON cu.idUsuario=ls.idUsuario 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
LEFT JOIN servicios s ON s.idServicio=a.servicio 
WHERE ls.idCliente='$idCliente' AND ls.fecha between '$desde 00:00:00' AND '$hasta 23:59:59' AND ls.interna='0' AND lel.identificadorBulto='$identificadorBulto'
GROUP BY lel.idLogisticaSalida, lel.identificadorBulto, lel.codigoUnico, lel.lote, lel.fechaCaducidad";


$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    $destinatario = $pos[5];
    $poblacion = $pos[6];
    $servicio = $pos[4];


    $dia = substr($pos[3], 8, 2);
    $mes = substr($pos[3], 5, 2);
    $ano = substr($pos[3], 0, 4);

    $fecha = $dia . "-" . $mes . "-" . $ano;

    $estado = $pos[0];

    $albaran = $pos[9] . $pos[10];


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
            ->setCellValue('C' . $linea, $fecha)
            ->setCellValue('D' . $linea, $pos[8])
            ->setCellValue('E' . $linea, $pos[1])
            ->setCellValue('F' . $linea, $pos[7])
            ->setCellValue('G' . $linea, $albaran)
            ->setCellValue('H' . $linea, $servicio)
            ->setCellValue('I' . $linea, $destinatario)
            ->setCellValue('J' . $linea, $poblacion)
            ->setCellValue('K' . $linea, $pos[17]);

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