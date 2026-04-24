<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

require_once 'Classes/PHPExcel.php';

	
$idCliente=$_SESSION["idCliente"];
$fechaFichero = date("d/m/Y_H.m.s");


$desde = $_GET["desde"];
$hasta = $_GET["hasta"];

$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);
$desdeBuscar = $ano."/".$mes."/".$dia;

$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);
$hastaBuscar = $ano."/".$mes."/".$dia;



$consulta="SELECT     
(SELECT e.nombreParaCliente FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','90','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1) as UltimoEstado,
r.idRecogida as 'Recogida', r.referencia as 'Ref', r.fechaSolicitud as 'FechaSolicitud', r.fecha as 'FechaRecogida', r.codigoDepartamento as 'Dept', 
r.remitente as 'RecogerEn', r.codigoPostalOrigen as 'CPRecogida', r.poblacionOrigen as 'PoblacionRecogida', r.direccionOrigen as 'DireccionRecogida', 
r.telefonoOrigen as 'TelefonoRecogida', r.horaMinima as 'HoraDesde', r.horaMaxima as 'HoraHasta', r.destinatario as 'Destinatario', r.codigoPostalDestino as 'CPDestino', 
r.poblacionDestino as 'PoblacionDestino', r.direccionDestino as 'DireccionDestino', r.telefonoDestino as 'TelefonoDestino', r.movilDestino as 'MovilDestino', 
r.idRecogida as 'Codigo', r.bultos as 'Bultos', r.peso as 'Peso', r.servicio as 'Servicio', r.personaContacto, r.emailOrigen, r.observacionesRecogida, r.emailDestino, 
r.observacionesEnvio, r.rembolso, r.portes, r.retorno, r.sabado, r.albaranCliente, r.avisoSMS, r.avisoEmailDestino, r.avisoEmailOrigen 
FROM recogidas r
WHERE r.fechaSolicitud between '$desdeBuscar' AND '$hastaBuscar' AND r.idCliente='$idCliente' AND r.anulado='0' 
AND r.idRecogida NOT IN (SELECT idRecogida FROM solicituddevolucion  WHERE idRecogida is not NULL) ";


if ($_SESSION["recogidasGrupo"] == "1")
    $consulta = $consulta . " AND r.idUsuario IN (SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";
else if ($_SESSION["recogidasUsuario"] == 1)
    $consulta = $consulta . " AND r.idUsuario='" . $_SESSION["idUsuario"] . "'";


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
->setCellValue('B1', 'RECOGIDA')
->setCellValue('C1', 'REFERENCIA')
->setCellValue('D1', 'FECHA SOLICITUD')
->setCellValue('E1', 'FECHA RECOGIDA')
->setCellValue('F1', 'BULTOS')
->setCellValue('G1', 'PESO')
->setCellValue('H1', 'DEPARTAMENTO')
->setCellValue('I1', 'RECOGER EN')
->setCellValue('J1', 'CP RECOGIDA')
->setCellValue('K1', 'POB. RECOGIDA')
->setCellValue('L1', 'DIR. RECOGIDA')
->setCellValue('M1', 'TEL. RECOGIDA')
->setCellValue('N1', 'CONTACTO')
->setCellValue('O1', 'EMAIL RECOGIDA')
->setCellValue('P1', 'OBSERVACIONES RECOGIDA')
->setCellValue('Q1', 'H. DESDE')
->setCellValue('R1', 'H. HASTA')
->setCellValue('S1', 'SERVICIO')
->setCellValue('T1', 'DESTINATARIO')
->setCellValue('U1', 'CP. DESTINO')
->setCellValue('V1', 'POB. DESTINO')
->setCellValue('W1', 'DIR. DESTINO')
->setCellValue('X1', 'TEL. DESTINO')
->setCellValue('Y1', 'MOVIL DESTINO')
->setCellValue('Z1', 'EMAIL DESTINO')
->setCellValue('AA1', 'OBSERVACIONES DESTINO')
->setCellValue('AB1', 'REEMBOLSO')
->setCellValue('AC1', 'PORTES')
->setCellValue('AD1', 'RETORNO')
->setCellValue('AE1', 'SABADO')
->setCellValue('AF1', 'ALBARAN CLIENTE')
->setCellValue('AG1', 'SMS DESTINO')
->setCellValue('AH1', 'EMAIL DESTINO')
->setCellValue('AI1', 'EMAIL ORIGEN');


$linea = 2;

$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($resultDir))
{
	$dia = substr($pos['FechaSolicitud'],8,2);
	$mes = substr($pos['FechaSolicitud'],5,2);
	$ano = substr($pos['FechaSolicitud'],0,4);
	$fechaSolicitud=$dia."/".$mes."/".$ano;
	
	$dia = substr($pos['FechaRecogida'],8,2);
	
	$mes = substr($pos['FechaRecogida'],5,2);
	$ano = substr($pos['FechaRecogida'],0,4);
	$fechaRecogida=$dia."/".$mes."/".$ano;
	
	
	$objPHPExcel->setActiveSheetIndex(0)
	->setCellValue('A'.$linea, $pos['UltimoEstado'])
	->setCellValue('B'.$linea, $pos['Recogida'])
	->setCellValue('C'.$linea, $pos['Ref'])
	->setCellValue('D'.$linea, $fechaSolicitud)
	->setCellValue('E'.$linea, $fechaRecogida)
	->setCellValue('F'.$linea, $pos['Bultos'])
	->setCellValue('G'.$linea, $pos['Peso'])
	->setCellValue('H'.$linea, $pos['Dept'])
	->setCellValue('I'.$linea, $pos['RecogerEn'])
	->setCellValue('J'.$linea, $pos['CPRecogida'])
	->setCellValue('K'.$linea, $pos['PoblacionRecogida'])
	->setCellValue('L'.$linea, $pos['DireccionRecogida'])
	->setCellValue('M'.$linea, $pos['TelefonoRecogida'])
	->setCellValue('N'.$linea, $pos['personaContacto'])
	->setCellValue('O'.$linea, $pos['emailOrigen'])
	->setCellValue('P'.$linea, $pos['observacionesRecogida'])
	->setCellValue('Q'.$linea, $pos['HoraDesde'])
	->setCellValue('R'.$linea, $pos['HoraHasta'])
	->setCellValue('S'.$linea, $pos['Servicio'])
	->setCellValue('T'.$linea, $pos['Destinatario'])
	->setCellValue('U'.$linea, $pos['CPDestino'])
	->setCellValue('V'.$linea, $pos['PoblacionDestino'])
	->setCellValue('W'.$linea, $pos['DireccionDestino'])
	->setCellValue('X'.$linea, $pos['TelefonoDestino'])
	->setCellValue('Y'.$linea, $pos['MovilDestino'])
	->setCellValue('Z'.$linea, $pos['emailDestino'])
	->setCellValue('AA'.$linea, $pos['observacionesEnvio'])
	->setCellValue('AB'.$linea, $pos['rembolso'])
	->setCellValue('AC'.$linea, $pos['portes'])
	->setCellValue('AD'.$linea, $pos['retorno'])
	->setCellValue('AE'.$linea, $pos['sabado'])
	->setCellValue('AF'.$linea, $pos['albaranCliente'])
	->setCellValue('AG'.$linea, $pos['avisoSMS'])
	->setCellValue('AH'.$linea, $pos['avisoEmailDestino'])
	->setCellValue('AI'.$linea, $pos['avisoEmailOrigen']);
	
	
	$linea = $linea + 1;
}


// Renombrar Hoja
$objPHPExcel->getActiveSheet()->setTitle('Hoja1');

// Establecer la hoja activa, para que cuando se abra el documento se muestre primero.
$objPHPExcel->setActiveSheetIndex(0);

$nombreFichero = "REC_".$idCliente."_".$fechaFichero.".xls";

// Se modifican los encabezados del HTTP para indicar que se envia un archivo de Excel.
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename='.$nombreFichero);
header('Cache-Control: max-age=0');
$objWriter = new PHPExcel_Writer_Excel5($objPHPExcel);
$objWriter->save('php://output');
exit;
?>

