<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}


require_once 'Classes/PHPExcel.php';

$idCliente = $_SESSION["idCliente"];
$datos = $_POST["datos"];
$datos_pedido = $_POST["datos_pedido"];
$fechaFichero = date("d-m-Y_H.m.s");
$objPHPExcel = new PHPExcel();

// Establecer propiedades
$objPHPExcel->getProperties()
        ->setCreator("Impackta")
        ->setLastModifiedBy("Impackta")
        ->setTitle("Pedidos_ecommerce")
        ->setSubject("Pedidos_ecommerce")
        ->setDescription("")
        ->setKeywords("")
        ->setCategory("");

// Agregar Informacion
//AC-119/AC-143
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'Nombre de la tienda')
        ->setCellValue('B1', 'Nº pedido en tienda')
        ->setCellValue('C1', 'Fecha y hora del pedido')
        ->setCellValue('D1', 'Nº items')
        ->setCellValue('E1', 'Nº unidades totales')
        ->setCellValue('F1', 'Destinatario')
        ->setCellValue('G1', 'Direccion')
        ->setCellValue('H1', 'Codigo postal')
        ->setCellValue('I1', 'Población')
        ->setCellValue('J1', 'Teléfono')
        ->setCellValue('K1', 'Móvil')
        ->setCellValue('L1', 'Email')
        ->setCellValue('M1', 'Pais')
        ->setCellValue('N1', 'Pago')
        ->setCellValue('O1', 'Estado en la tienda')
        ->setCellValue('P1', 'Albarán en impackta')
        ->setCellValue('Q1', 'Exp. GLS')
        ->setCellValue('R1', 'Parcel Number')
        ->setCellValue('S1', 'Tipo de servicio')
        ->setCellValue('T1', 'Importe reembolso')
        ->setCellValue('U1', 'Seguimiento');

$linea = 2;
for($x = 0; $x < count($datos); $x++){
    $items = "-";
    $totalItems = "-";
    if($datos[$x][25] != ""){
        $consulta = "SELECT COUNT(*) AS items, SUM(cantidad) AS totalItems FROM `logisticasalidaslineas` WHERE idlogisticasalida = " . $datos[$x][25];
        $resultadoLogistica = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_assoc($resultadoLogistica)) {
            $items = $pos["items"];
            $totalItems = $pos["totalItems"];
        }

        if($items == 0){
            $consulta = "SELECT (SELECT COUNT(DISTINCT(identificadorBulto)) FROM `logisticaentradaslineas` WHERE idlogisticasalida = ". $datos[$x][25] ." GROUP BY identificadorBulto) AS items, 
            (SELECT COUNT(*) FROM `logisticaentradaslineas` where idlogisticasalida = ". $datos[$x][25] .") AS totalItems";
            $resultadoLogistica = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_assoc($resultadoLogistica)) {
                $items = $pos["items"];
                $totalItems = $pos["totalItems"];
            }
        }
    }

    if($items == 0 || $items == "" || $items == NULL){
        $items = "-";
        $totalItems = "-";
    }

    $estado = preg_split("/[>]/", $datos[$x][13])[1];
    $estado = preg_split("/(<\/div)/", $estado)[0];


    $numPedidoInterno = $datos[$x][20];
    if($datos[$x][21] == "prestashop"){
        $numPedidoInterno = $datos[$x][2]; 
    }
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A' . $linea, $datos[$x][21] . "-" . $datos[$x][24])
        ->setCellValue('B' . $linea, $numPedidoInterno)

        ->setCellValue('C' . $linea, $datos[$x][3])
        ->setCellValue('D' . $linea, $items)
        ->setCellValue('E' . $linea, $totalItems)
        ->setCellValue('F' . $linea, $datos[$x][4])
        ->setCellValue('G' . $linea, $datos[$x][5])
        ->setCellValue('H' . $linea, $datos[$x][6] . " ")
        ->setCellValue('I' . $linea, $datos[$x][7])
        ->setCellValue('J' . $linea, $datos[$x][8])
        ->setCellValue('K' . $linea, $datos_pedido[$datos[$x][20]]["movil"])
        ->setCellValue('L' . $linea, $datos[$x][9])
        ->setCellValue('M' . $linea, $datos[$x][10])
        ->setCellValue('N' . $linea, $datos[$x][12])
        ->setCellValue('O' . $linea, $estado)
        ->setCellValue('P' . $linea, $datos[$x][14])
        ->setCellValue('Q' . $linea, $datos[$x][15] . " ")
        ->setCellValue('R' . $linea, $datos[$x][16])
        ->setCellValue('S' . $linea, $datos[$x][11])
        ->setCellValue('T' . $linea, $datos_pedido[$datos[$x][20]]["importe"])
        ->setCellValue('U' . $linea, $datos[$x][17]);
    $linea = $linea + 1;
}

// Renombrar Hoja
$objPHPExcel->getActiveSheet()->setTitle('Hoja1');
// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);
$nombreFichero = "Pedidos_" . $idCliente . "_" . $fechaFichero . ".xls";
// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
// header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
// header('Content-Disposition: attachment;filename=' . $nombreFichero);
// header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
ob_start();
$objWriter->save("php://output");
$xlsData = ob_get_contents();
ob_end_clean();

$data = "data: application/vnd.ms-excel;base64,".base64_encode($xlsData);
$opResult = array("dato" => $data);

header("Content-type: application/json; charset=utf-8");
echo json_encode($opResult);
?>




