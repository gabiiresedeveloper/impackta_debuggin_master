<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


if(isset($_POST["nueva_recogida_id"]))
{
	$idRecogida = $_POST["nueva_recogida_id"];
	
	$adjunto = $_FILES['file_nueva_recogida']['name'];
	$adjuntotmp = $_FILES['file_nueva_recogida']['tmp_name'];
}
else
{
	$idRecogida = $_POST["nueva_recogida_id_formulario"];
	
	$adjunto = $_FILES['file_nueva_recogida_formulario']['name'];
	$adjuntotmp = $_FILES['file_nueva_recogida_formulario']['tmp_name'];
}

$idRecogida = explode(",", $idRecogida)[0];
$extension = explode(".", $adjunto);
$ext = $extension[count($extension)-1];

copy($adjuntotmp, "../myImpackta/recogidas/".$idRecogida.".".$ext);
$base64 = base64_encode(file_get_contents("../myImpackta/recogidas/".$idRecogida.".".$ext));
						
$actualizarWidget="UPDATE recogidas SET adjunto='$idRecogida.$ext' WHERE idRecogida='$idRecogida'";
$result = mysqli_query($link,$actualizarWidget);

//IACI-31
//Enviamos email a clientes
require_once('mailing/MailinV3.php');
$mailin = new Mailin();
$data = array("to" => array("clientes@impackta.com" => "clientes"),
	"from" => array("informacion@impackta.net", "Impackta"),
	"subject" =>"Recogida " . $idRecogida . " con adjunto",
	"text" => "La recogida " . $idRecogida . " se ha transmitido automáticamente a GLS y lleva un fichero adjunto.",
	"html" => "La recogida " . $idRecogida . " se ha transmitido automáticamente a GLS y lleva un fichero adjunto.",
	"headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "Recogida con adjunto"),
	"attachment" => $base64,
	"file" => $idRecogida.".".$ext
);
$mailin->send_email($data);
?>
