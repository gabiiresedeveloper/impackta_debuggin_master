<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


require('mailing/MailinV3.php');

$idCliente = $_SESSION["idCliente"];

$idDireccion = $_POST["idDireccion"];
$desde1 = $_POST["desde1"];
$desde2 = $_POST["desde2"];
$hasta1 = $_POST["hasta1"];
$hasta2 = $_POST["hasta2"];
$dias = json_decode($_POST["dias"], true);



if(strlen($desde1)==1)
	$desde1="0".$desde1;
	
if(strlen($desde2)==1)
	$desde2="0".$desde2;
	
if(strlen($hasta1)==1)
	$hasta1="0".$hasta1;
	
if(strlen($hasta2)==1)
	$hasta2="0".$hasta2;
	
	
$horaMinima = $desde1.":".$desde2;
$horaMaxima = $hasta1.":".$hasta2;


$consulta="INSERT INTO traficofijostmp(idCliente, idDireccionHabitual, horaDesde, horaLimite, lunes, martes, miercoles, jueves, viernes) VALUES('$idCliente', '$idDireccion', '$horaMinima', '$horaMaxima',";

$lunes = '0';
$martes = '0';
$miercoles = '0';
$jueves = '0';
$viernes = '0';

for($i=0;$i<count($dias);$i++)
{
	if($dias[$i]=="lunes")
		$lunes = '1';
		
	if($dias[$i]=="martes")
		$martes = '1';
		
	if($dias[$i]=="miercoles")
		$miercoles = '1';
		
	if($dias[$i]=="jueves")
		$jueves = '1';
		
	if($dias[$i]=="viernes")
		$viernes = '1';
}

$consulta = $consulta."'".$lunes."', '".$martes."', '".$miercoles."', '".$jueves."', '".$viernes."')";
$result = mysqli_query($link,$consulta);



$consulta="SELECT dho.idEmpresa, c.nombre, dho.remitente, dho.codigoPostal, dho.poblacion, dho.direccion 
FROM direccioneshabitualesorigen dho 
JOIN clientes c ON c.idCliente=dho.idCliente 
WHERE dho.idDireccionHabitual='$idDireccion'";		
$resultMat = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($resultMat))
{
    $nombreCliente = $pos[1];
    $idEmpresa = $pos[0];
    
    $remitente = $pos[2];
    $cp = $pos[3];
    $poblacion = $pos[4];
    $direccion = $pos[5];
        
    
    $mensaje = "El cliente ".$idCliente." - ".$nombreCliente." ha solicitado una nueva recogida fija de ".$horaMinima." a ".$horaMaxima." en:<br/><br/>";
    $mensaje .= "Origen: ".$remitente."<br/>";
    $mensaje .= "C.P.: ".$cp."<br/>";
    $mensaje .= "Población: ".$poblacion."<br/>";
    $mensaje .= "Dirección: ".$direccion."<br/><br/>";
    $mensaje .= "Los dias:<br/>";
    
    if($lunes=="1")
    {
        $mensaje .= "Lunes<br/>";
    }
    
    if($martes=="1")
    {
        $mensaje .= "Martes<br/>";
    }
    
    if($miercoles=="1")
    {
        $mensaje .= "Miercoles<br/>";
    }
    
    if($jueves=="1")
    {
        $mensaje .= "Jueves<br/>";
    }
    
    if($viernes=="1")
    {
        $mensaje .= "Viernes<br/>";
    }
   
    
    $mensaje .= "<br/>Recuerda revisar las peticiones de servicios fijos.";
    
    
    $destinatarios = array();
    
    
    if(strtoupper($idEmpresa)=="MAT" || strtoupper($idEmpresa)=="BAD")
    {
        $destinatarios["susana.llorente@impackta.com"] = "Susana Llorente";
        $destinatarios["miriam.quintero@impackta.com"] = "Miriam Quintero";
    }
    elseif(strtoupper($idEmpresa)=="SAB")
    {
        $destinatarios["susana.llorente@impackta.com"] = "Susana Llorente";
        $destinatarios["tomas.plaza@impackta.com"] = "Tomas Plaza";
    }
    else
    {
        $destinatarios["franc.martinez@impackta.com"] = "Franc Martinez";		
    }
    
          


    $mailin = new Mailin();
    $data = array("to" => $destinatarios,
        "from" => array("informacion@impackta.net", "Impackta"),
        "subject" => "Nueva recogida fija",
        "text" => "Nueva recogida fija del cliente ".$nombreCliente,
        "html" => $mensaje,
        "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "nueva_recogida_fija"),
    );
    $mailin->send_email($data);
}

?>