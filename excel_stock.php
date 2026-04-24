<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}

require_once 'Classes/PHPExcel.php';

$idCliente = $_SESSION["idCliente"];
$fechaFichero = date("d/m/Y_H.m.s");
$filtro_etiquetas = $_GET["etiquetas"];



if (!empty($filtro_etiquetas))
{
    $filtro = explode(";", $filtro_etiquetas);
} else
{
    $filtro = array();
}



$consulta = "SELECT *
                FROM (
                       SELECT mec.identificadorBulto,
                              mec.codigo,
                              mec.nombre,
                              mec.stock,
                              mec.imagen,
                              mec.adjunto,
                              mec.bloqueado,
                              mec.motivoBloqueo,
                              GROUP_CONCAT(CONCAT(ce.color, '||', ce.nombre)) as etiquetas,
                              mec.minimoStock, 
                              mec.maximoStock 
                       FROM (
                              SELECT lm.identificadorBulto,
                                     lm.codigo,
                                     lm.nombre,
                                     (COUNT(*) -
                                     (
                                       SELECT IFNULL((
                                                       SELECT SUM(lsl.cantidad)
                                                       FROM logisticasalidaslineas lsl
                                                            JOIN logisticasalidas ls ON
                                                             ls.idLogisticaSalida =
                                                              lsl.idLogisticaSalida
                                                       WHERE ls.estado <> 'Denegado' AND
                                                             lsl.identificadorBulto =
                                                              lel.identificadorBulto
                                              ), 0)
                                     )) as stock,
                                     lm.imagen,
                                     lm.adjunto,
                                     lm.bloqueado,
                                     lm.motivoBloqueo, 
                                     lm.minimoStock, 
                                     lm.maximoStock 
                              FROM logisticaentradaslineas lel
                                   JOIN logisticamateriales lm ON lel.identificadorBulto =
                                    lm.identificadorBulto
                              WHERE lm.idCliente = '" . $idCliente . "' AND
                                    lel.fechaEntrada is not NULL AND
                                    lel.idLogisticaSalida is NULL
                              GROUP BY lm.identificadorBulto
                            ) as mec
                            LEFT JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto
                             = mec.identificadorBulto
                            LEFT JOIN clientesetiquetas ce ON lme.idEtiqueta = ce.idEtiqueta AND
                             ce.idCliente = '" . $idCliente . "'
                       GROUP by mec.identificadorBulto
                       UNION
                       SELECT lm.identificadorBulto,
                              lm.codigo,
                              lm.nombre,
                              0,
                              lm.imagen,
                              lm.adjunto,
                              lm.bloqueado,
                              lm.motivoBloqueo,
                              GROUP_CONCAT(CONCAT(ce.color, '||', ce.nombre)) as etiquetas, 
                              lm.minimoStock, 
                              lm.maximoStock 
                       FROM logisticamateriales lm
                            LEFT JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto
                             = lm.identificadorBulto
                            LEFT JOIN clientesetiquetas ce ON lme.idEtiqueta = ce.idEtiqueta AND
                             ce.idCliente = '" . $idCliente . "'
                       WHERE lm.idCliente = '" . $idCliente . "' AND
                             lm.estado = 'A'
                       group by lm.identificadorBulto
                     ) as tot
                ";




for ($i = 0; $i < count($filtro); $i++)
{
    if (empty($consulta_etiquetas))
    {
        $consulta .= " JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto = tot.identificadorBulto ";
        $consulta_etiquetas = " lme.idEtiqueta IN ('" . $filtro[$i] . "' ";
    } else
    {
        $consulta_etiquetas .= " ,'" . $filtro[$i] . "' ";
    }
}


if (!empty($consulta_etiquetas))
{
    $consulta_etiquetas .= " ) ";

    $consulta .= " WHERE " . $consulta_etiquetas;
}

$consulta .= " GROUP by tot.identificadorBulto ";






$objPHPExcel = new PHPExcel();

// Establecer propiedades
$objPHPExcel->getProperties()
        ->setCreator("Impackta")
        ->setLastModifiedBy("Impackta")
        ->setTitle("Stock")
        ->setSubject("Stock")
        ->setDescription("")
        ->setKeywords("")
        ->setCategory("");

// Agregar Informacion
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'PACK')
        ->setCellValue('B1', 'CODIGO')
        ->setCellValue('C1', 'NOMBRE')
        ->setCellValue('D1', 'STOCK')
        ->setCellValue('E1', 'STOCK MINIMO')
        ->setCellValue('F1', 'STOCK MAXIMO')
        ->setCellValue('G1', 'TAGS');

$linea = 2;



$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    $etiqueta = "";

    if (!empty($pos[8]))
    {
        $etiquetas = explode(",", $pos[8]);
    } else
    {
        $etiquetas = array();
    }





    for ($i = 0; $i < count($etiquetas); $i++)
    {
        $eti = explode("||", $etiquetas[$i]);

        $etiqueta .= $eti[1] . ", ";
    }


    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $linea, 'NO')
            ->setCellValue('B' . $linea, $pos[1])
            ->setCellValue('C' . $linea, $pos[2])
            ->setCellValue('D' . $linea, $pos[3])
            ->setCellValue('E' . $linea, $pos[9])
            ->setCellValue('F' . $linea, $pos[10])
            ->setCellValue('G' . $linea, $etiqueta);

    $linea = $linea + 1;
}






$consulta = "SELECT lp.idPack, lp.codigo, lp.nombre, lp.imagen, SUM(lm.bloqueado) 
                            FROM logisticapacks lp 
                            JOIN logisticapackslineas lpl ON lpl.idPack=lp.idPack 
                            JOIN logisticamateriales lm ON lpl.identificadorBulto=lm.identificadorBulto ";


$consulta_etiquetas = "";


for ($i = 0; $i < count($filtro); $i++)
{
   
        if (empty($consulta_etiquetas))
        {
            $consulta .= " JOIN logisticapacksetiquetas lpe ON lpe.idPack = lp.idPack ";
            $consulta_etiquetas = " lpe.idEtiqueta IN ('" . $filtro[$i] . "' ";
        } else
        {
            $consulta_etiquetas .= " ,'" . $filtro[$i] . "' ";
        }
}



$consulta .= " WHERE lp.idCliente='$idCliente' AND lp.anulado='0'  ";



if (!empty($consulta_etiquetas))
{
    $consulta_etiquetas .= " ) ";

    $consulta .= " AND " . $consulta_etiquetas;
}


$consulta .= " GROUP BY lp.idpack  ";


$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
     $etiqueta = "";
     $idPack = $pos[0];
    
    $consulta2 = "SELECT ce.nombre FROM logisticapacksetiquetas lpe JOIN clientesetiquetas ce ON ce.idEtiqueta=lpe.idEtiqueta WHERE lpe.idPack='$idPack'";
    $result2 = mysqli_query($link, $consulta2);
    while ($pos2 = mysqli_fetch_array($result2))
    {
         $etiqueta .= $pos2[0].", ";
    }


    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $linea, 'SI')
            ->setCellValue('B' . $linea, $pos[1])
            ->setCellValue('C' . $linea, $pos[2])
            ->setCellValue('D' . $linea, '')
            ->setCellValue('E' . $linea, '')
            ->setCellValue('F' . $linea, '')
            ->setCellValue('G' . $linea, $etiqueta);

    $linea = $linea + 1;
}



$objPHPExcel->getActiveSheet()->setTitle('Hoja1');

// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);

$nombreFichero = "STOCK_" . $idCliente . "_" . $fechaFichero . ".xls";

// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=' . $nombreFichero);
header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
$objWriter->save('php://output');
exit;
?>