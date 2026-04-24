<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


require('mailing/MailinV3.php');

$idCliente = $_SESSION["idCliente"];

$albaran = $_POST["albaran"];
$nota = $_POST["nota"];
$tipo = $_POST["tipo"];

$idUsuario = $_SESSION["idUsuario"];
$nombreUsuario = $_SESSION["nombreUsuario"];
$codigoUsuario = $_SESSION["codigo"];

$nota = str_replace("'", "''", $nota);


if($tipo == 'envio')
	$consulta="INSERT INTO llegadasnotas(serviciocompleto, descripcion, idUsuario) VALUES('$albaran', '$nota', '$idUsuario')";
else
	$consulta="INSERT INTO llegadasnotas(idRecogida, descripcion, idUsuario) VALUES('$albaran', '$nota', '$idUsuario')";

$result = mysqli_query($link,$consulta);


$mensaje = "El usuario $nombreUsuario ($codigoUsuario) ha creado una nueva nota en la llegada $albaran.<br/><br/>";
$mensaje .= $nota;


$consulta="SELECT idUsuario, codigo, nombre, avisoLlegadasNotasEmail FROM clientesusuarios WHERE avisoLlegadasNotas='1' AND idCliente='$idCliente'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
	$id = $pos[0];
	$email = $pos[1];
	$nombre = $pos[2];
	$avisoLlegadasNotasEmail = $pos[3];
				
	
	$consulta2="INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Llegadas', 'Nueva nota', '$mensaje', '$id')";
	$result2 = mysqli_query($link,$consulta2);
	
	
	if($avisoLlegadasNotasEmail=="1")
	{
		$mailin = new Mailin();		
																			
		$data = array( "to" => array($email=>$nombre),
			"from" => array("informacion@impackta.net", "Impackta nueva nota"),
			"subject" => "Nueva nota llegada",
			"text" => "Hola $nombre<br/><br/>".$mensaje,
			"html" => "Hola $nombre<br/><br/>".$mensaje,
			"headers" => array("Content-Type"=> "text/html; charset=iso-8859-1", "X-Mailin-custom"=>"my custom value", "X-Mailin-IP"=> "153.92.228.10", "X-Mailin-Tag" => "Nueva nota llegada"),
		);
		
		
		$mailin->send_email($data);
	}
}
?>