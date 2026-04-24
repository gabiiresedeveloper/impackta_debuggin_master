<?php
include('connect.php');

require('mailing/MailinV3.php');

	
$email=$_POST['email'];

$respuesta = array();


$consulta="SELECT nombre FROM clientesusuarios WHERE codigo='$email'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{			
	$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
	$length = 8;
	
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
	
	
	$consulta="UPDATE clientesusuarios SET password='$randomString' WHERE codigo='$email'";
	$result = mysqli_query($link,$consulta);
	
	
	$destinatario = $pos[0];
	
	$mensaje = "Hola $destinatario<br/><br/>Te facilitamos tu nueva contrase&ntilde;a: $randomString";
	$asunto = "Impackta nueva contrasena";
				
	$mailin = new Mailin();												
	
	$data = array( "to" => array($email=>$destinatario),
		"from" => array("informacion@impackta.net", "Impackta"),
		"subject" => $asunto,
		"text" => $mensaje,
		"html" => $mensaje,
		"headers" => array("Content-Type"=> "text/html; charset=iso-8859-1", "X-Mailin-custom"=>"my custom value", "X-Mailin-IP"=> "153.92.228.10", "X-Mailin-Tag" => "recordar_password"),
	);
	
	$mailin->send_email($data);
	
	array_push($respuesta, true);
}
else
{
	array_push($respuesta, false);
}


echo json_encode($respuesta);
?>