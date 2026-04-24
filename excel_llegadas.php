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


$mesEstado = $mes - 1;
$anoEstado = $ano;

if ($mesEstado == 0)
{
    $mesEstado = 12;
    $anoEstado = $anoEstado - 1;
}

$desdeEstado = $anoEstado . "/" . $mesEstado . "/" . $dia;



$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);

$hasta = $ano . "/" . $mes . "/" . $dia;




$objPHPExcel = new PHPExcel();

// Establecer propiedades
$objPHPExcel->getProperties()
        ->setCreator("Impackta")
        ->setLastModifiedBy("Impackta")
        ->setTitle("Llegadas")
        ->setSubject("Llegadas")
        ->setDescription("")
        ->setKeywords("")
        ->setCategory("");

// Agregar Informacion
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'ESTADO')
        ->setCellValue('B1', 'REFERENCIA')
        ->setCellValue('C1', 'ALBARAN')
        ->setCellValue('D1', 'FECHA PREVISTA ENTREGA')
        ->setCellValue('E1', 'DEPARTAMENTO')
        ->setCellValue('F1', 'SERVICIO')
        ->setCellValue('G1', 'BULTOS')
        ->setCellValue('H1', 'PESO')
        ->setCellValue('I1', 'REMITENTE')
        ->setCellValue('J1', 'POBLACION')
        ->setCellValue('K1', 'C.P.')
        ->setCellValue('L1', 'RECOGIDA');

$linea = 2;



if($_SESSION["idCliente"] == '17170' && $_SESSION["codigo"] == '17170')
{     
    $consulta="SELECT 
    envio_ultimo_estado_web(a.serviciocompleto),
    a.referencia, IF(s.idTraficoTipo='022', a.referencia, a.serviciocompleto), DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoDepartamento, s.nombre, a.bultos, a.peso, a.remitente, a.codigoPostalOrigen, 
    a.poblacionOrigen, 'envio', 
    (SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fpe.fechaRegistro DESC LIMIT 1) as fechaPrevista, 
    (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fpe.fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
    FROM albaranes a
    JOIN servicios s ON s.idServicio=a.servicio  
    WHERE a.anulado = '0' AND a.inactivo='0' AND (a.tipo IN ('E','Y') OR (a.tipo = 'R' AND a.servicio IN ('VB2', 'VB3', 'VB5', 'VU2', 'VU3', 'VU5', '934', '948', '67D')))
    AND (a.destinatario LIKE '%WIDEX%' OR a.destinatario LIKE '%AURAL%') AND a.codigoPostalDestino IN ('08305', '08017')
    having fechaPrevista between '$desde' AND '$hasta'
        

    UNION
    
    
    SELECT 
    (SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','13','12') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1) estado_recogida, 
    r.referencia, r.idRecogida, DATE_FORMAT(r.fecha, '%d-%m-%Y'), 
    r.codigoDepartamento, s.nombre, r.bultos, r.peso, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, 'recogida',  
	(SELECT fper.fechaPrevista FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevista, 
	(SELECT DATE_FORMAT(fper.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar      
    FROM recogidas r 
    JOIN servicios s ON s.idServicio=r.servicio 
    WHERE r.anulado='0' AND r.inactivo='0' 
    AND (r.destinatario LIKE '%WIDEX%' OR r.destinatario LIKE '%AURAL%' OR r.destinatario LIKE '%COSELGI%') AND r.codigoPostalDestino IN ('08305', '08017')     
    having fechaPrevista between '$desde' AND '$hasta'";  
}
else
{
           
    if(empty($_SESSION["idDireccionHabitual"]))
    {        
            $consulta = "SELECT 
            (SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1), 
            r.referencia, r.idRecogida, DATE_FORMAT(r.fecha, '%d-%m-%Y'), 
            r.codigoDepartamento, s.nombre, r.bultos, r.peso, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, 'recogida', 
			(SELECT fper.fechaPrevista FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevista, 
			(SELECT DATE_FORMAT(fper.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar      
            FROM recogidas r 
            JOIN servicios s ON s.idServicio=r.servicio             
            WHERE r.idCliente='$idCliente' AND r.anulado='0' AND r.inactivo='0' AND 
            CONCAT(r.destinatario, r.codigoPostalDestino, r.poblacionDestino, r.direccionDestino) IN (SELECT CONCAT(remitente,codigoPostal,poblacion,direccion) FROM direccioneshabitualesorigen WHERE idCliente='$idCliente') 
            AND r.idRecogida NOT IN (SELECT se.idRecogida FROM recogidasseguimiento se WHERE se.estado='R5' AND se.idRecogida=r.idRecogida) 
            having fechaPrevista between '$desde' AND '$hasta' 
            
            UNION 
            
            

            SELECT 
            envio_ultimo_estado_web(a.serviciocompleto),
            a.referencia, IF(s.idTraficoTipo='022', a.referencia, a.serviciocompleto), DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoDepartamento, s.nombre, a.bultos, a.peso, a.remitente, a.codigoPostalOrigen, 
            a.poblacionOrigen, 'envio', 
            (SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevista, 
            (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
            FROM albaranes a
            JOIN servicios s ON s.idServicio=a.servicio
            WHERE a.idCliente='$idCliente' AND a.anulado = '0' AND a.inactivo='0' AND (a.tipo = 'R' AND a.servicio IN ('VB2', 'VB3', 'VB5', 'VU2', 'VU3', 'VU5', '934', '948'))
            having fechaPrevista between '$desde' AND '$hasta' ";
    }
    else
    {
            $consulta="SELECT 

            envio_ultimo_estado_web(a.serviciocompleto),
            a.referencia, IF(s.idTraficoTipo='022', a.referencia, a.serviciocompleto), DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoDepartamento, s.nombre, a.bultos, a.peso, a.remitente, a.codigoPostalOrigen, 
            a.poblacionOrigen, 'envio', 
            (SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevista, 
            (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
            FROM albaranes a
            JOIN servicios s ON s.idServicio=a.servicio
            WHERE a.idCliente='$idCliente' AND a.anulado = '0' AND a.inactivo='0' AND (a.tipo IN ('E','Y') OR (a.tipo = 'R' AND a.servicio IN ('VB2', 'VB3', 'VB5', 'VU2', 'VU3', 'VU5', '934', '948'))) "; 

            if(!empty($_SESSION["idDireccionHabitual"]))
            {
                    $consulta = $consulta." AND a.idDireccionHabitual = '".$_SESSION["idDireccionHabitual"]."'";
            }
            else
            {
                    $consulta = $consulta." AND a.idDireccionHabitual = (SELECT idDireccionHabitual FROM clientesusuarios WHERE idCliente='$idCliente' AND idDireccionHabitual is not NULL LIMIT 1)";
            }
            
            
            $consulta = $consulta." having fechaPrevista between '$desde' AND '$hasta' ";


            $consulta = $consulta." UNION ";



            $consulta = $consulta."SELECT 

            (SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1), 
            r.referencia, r.idRecogida, DATE_FORMAT(r.fecha, '%d-%m-%Y'), r.codigoDepartamento, 
            s.nombre, r.bultos, r.peso, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, 'recogida', 
			(SELECT fpe.fechaPrevista FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevista, 
            (SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=a.serviciocompleto ORDER BY fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar 
            FROM recogidas r 
            JOIN servicios s ON s.idServicio=r.servicio 
            WHERE r.idCliente='$idCliente' AND r.anulado='0' AND r.inactivo='0' 
            AND r.idRecogida NOT IN (SELECT se.idRecogida FROM recogidasseguimiento se WHERE se.estado='R5' AND se.idRecogida=r.idRecogida) ";



            if(!empty($_SESSION["idDireccionHabitual"]))
            {
                    $consulta = $consulta." AND r.idDireccionHabitualDestino = '".$_SESSION["idDireccionHabitual"]."'";
            }
            else
            {
                    $consulta = $consulta." AND r.idDireccionHabitualDestino = (SELECT idDireccionHabitual FROM clientesusuarios WHERE idCliente='$idCliente' AND idDireccionHabitual is not NULL LIMIT 1)";
            }
            
            $consulta = $consulta." having fechaPrevista between '$desde' AND '$hasta'";
    }
}


$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    if (!empty($pos[0]))
    {
        $datos = explode(";", $pos[0]);

        $estado = $datos[0];
        $color = $datos[2];
    } else
    {
        $estado = "";
        $color = "";
    }



    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $linea, $estado)
            ->setCellValue('B' . $linea, $pos[1])
            ->setCellValue('C' . $linea, $pos[2])
            ->setCellValue('D' . $linea, $pos[13])
            ->setCellValue('E' . $linea, $pos[4])
            ->setCellValue('F' . $linea, $pos[5])
            ->setCellValue('G' . $linea, $pos[6])
            ->setCellValue('H' . $linea, $pos[7])
            ->setCellValue('I' . $linea, $pos[8])
            ->setCellValue('J' . $linea, $pos[9])
            ->setCellValue('K' . $linea, $pos[10])
            ->setCellValue('L' . $linea, $pos[3]);

    $linea = $linea + 1;
}


$objPHPExcel->getActiveSheet()->setTitle('Hoja1');

// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);

$nombreFichero = "LLEGADAS_" . $idCliente . "_" . $fechaFichero . ".xls";

// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename=' . $nombreFichero);
header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
$objWriter->save('php://output');
exit;
?>



