<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}

include('pdf/fpdf.php');

$pdf = new FPDF('L','mm','A4'); 

$alb=1;
$altura=21;
$max=45;

$idCliente = $_SESSION["idCliente"];
$nombreCliente=$_SESSION["nombreCliente"];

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
    WHERE a.anulado = '0' AND a.inactivo='0' AND (a.tipo IN ('E','Y') OR (a.tipo = 'R' AND a.servicio IN ('VB2', 'VB3', 'VB5', 'VU2', 'VU3', 'VU5', '934', '948')))
    AND (a.destinatario LIKE '%WIDEX%' OR a.destinatario LIKE '%AURAL%') AND a.codigoPostalDestino IN ('08305', '08017')
    having fechaPrevista between '$desde' AND '$hasta'
        

    UNION
    
    
    SELECT 
    (SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.fecha>='$desdeEstado 00:00:00' AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1), 
    r.referencia, r.idRecogida, DATE_FORMAT(r.fecha, '%d-%m-%Y'), 
    r.codigoDepartamento, s.nombre, r.bultos, r.peso, r.remitente, r.codigoPostalOrigen, r.poblacionOrigen, 'recogida',  
	(SELECT fper.fechaPrevista FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevista, 
	(SELECT DATE_FORMAT(fper.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentregarecogidas fper WHERE fper.idRecogida=r.idRecogida ORDER BY fper.fechaRegistro DESC LIMIT 1) as fechaPrevistaMostrar      
    FROM recogidas r 
    JOIN servicios s ON s.idServicio=r.servicio 
    WHERE r.anulado='0' AND r.inactivo='0' 
    AND (r.destinatario LIKE '%WIDEX%' OR r.destinatario LIKE '%AURAL%') AND r.codigoPostalDestino IN ('08305', '08017') AND 
    r.idRecogida NOT IN (SELECT se.idRecogida FROM recogidasseguimiento se WHERE se.estado='R5' AND se.idRecogida=r.idRecogida) 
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
    if($alb==1 || $alb==$max)
    {
            $alb=1;
            $pdf->AddPage(); 
            $pdf->SetFont('Courier','',25); 
            $pdf->Text(120,12,'LISTADO LLEGADAS');

            $pdf->SetFont('Courier','',9); 
            $pdf->Text(10,10,'Cliente: '.$idCliente." - ".utf8_decode($nombreCliente));

            $pdf->Rect(10,17,30,4);
            $pdf->Text(11,20,'    ALBARAN');
            $pdf->Rect(40,17,22,4);
            $pdf->Text(41,20,' LLEGADA');
            $pdf->Rect(62,17,22,4);
            $pdf->Text(63,20,'RECOGIDA');                        
            $pdf->Rect(84,17,70,4);            
            $pdf->Text(85,20,'           REMITENTE');
            $pdf->Rect(154,17,60,4);
            $pdf->Text(155,20,'        POBLACION');
            $pdf->Rect(214,17,15,4);
            $pdf->Text(215,20,'BULTOS');
            $pdf->Rect(229,17,15,4);
            $pdf->Text(230,20,' PESO');
            $pdf->Rect(244,17,40,4);
            $pdf->Text(245,20,'        DPT');
            


            $altura=21;
    }
    
    
    
    $pdf->Rect(10,$altura,30,4);
    $pdf->Rect(40,$altura,22,4);
    $pdf->Rect(62,$altura,22,4);
    $pdf->Rect(84,$altura,70,4);
    $pdf->Rect(154,$altura,60,4);
    $pdf->Rect(214,$altura,15,4);
    $pdf->Rect(229,$altura,15,4);
    $pdf->Rect(244,$altura,40,4);
    
    
    
    $pdf->Text(11,$altura+3,$pos[2]);
    $pdf->Text(41,$altura+3,$pos[13]);
    $pdf->Text(63,$altura+3,$pos[3]);
    $pdf->Text(85,$altura+3,utf8_decode($pos[8]));
    $pdf->Text(155,$altura+3,utf8_decode($pos[10]));
    $pdf->Text(215,$altura+3,$pos[6]);
    $pdf->Text(230,$altura+3,$pos[7]);
    $pdf->Text(245,$altura+3,$pos[4]);
    
    
    
    $altura=$altura+4;
    $alb=$alb+1;
    
    
    
}

$pdf->Output();

?>