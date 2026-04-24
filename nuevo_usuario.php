<?php
include('connect.php');
require('mailing/MailinV3.php');



if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$email = $_POST["nuevo_usuario_email"];
$password = $_POST["nuevo_usuario_password"];

$nombre = $_POST["nuevo_usuario_nombre"];
$apellidos = $_POST["nuevo_usuario_apellidos"];

$tipo = $_POST["nuevo_usuario_tipo"];

$telefono = $_POST["nuevo_usuario_telefono"];
$departamento = $_POST["nuevo_usuario_departamento"];
$cargo = $_POST["nuevo_usuario_cargo"];


$imagen="";

if(isset($_FILES['nuevo_usuario_avatar']['name']))
	$imagen = $_FILES['nuevo_usuario_avatar']['name'];


$nombre = str_replace("'", "''", $nombre);
$apellidos = str_replace("'", "''", $apellidos);
$departamento = str_replace("'", "''", $departamento);
$cargo = str_replace("'", "''", $cargo);

$correcto = true;
$error = "";
$respuesta = array();



$consulta="SELECT * FROM clientesusuarios WHERE codigo='$email'";


if($idCliente=="4668" || $idCliente=="4669")
{
	$consulta="SELECT * FROM clientesusuarios WHERE codigo='$email' AND password='$password'";
}



$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$correcto = false;
	$error = "El email indicado ya está en uso";
	
	array_push($respuesta, $correcto);
	array_push($respuesta, $error);
}
else
{
	if(!empty($imagen))
	{
		$ficherotmp = $_FILES['nuevo_usuario_avatar']['tmp_name'];
		$tamaño = $_FILES['nuevo_usuario_avatar']['size'];
		
		//COMPRUEBO EL TAMAÑO
		if($tamaño==0 || $tamaño>999999)
		{
			$correcto=false;
			$error="El tamaño(Mb) de la imagen es muy grande. ";
			
			array_push($respuesta, $correcto);
			array_push($respuesta, $error);	
		}
	}
	
	
	if($correcto==true)
	{
		$consulta="INSERT INTO clientesusuarios(idCliente, codigo, password, nombre, tipo, apellidos, telefono, departamento, cargo, permisoConsultarAlbaran, permisoRecogidas, permisoIncidencias, permisoPedidos, permisoGestionStock, permisoNuevasEntradas, permisoNuevasSalidas, permisoFollowup, permisoFacturas, permisoTarifas, permisoPresupuesto) VALUES('$idCliente', '$email', '$password', '$nombre', '$tipo', '$apellidos', '$telefono', '$departamento', '$cargo', ";		
		
		if($tipo=="Usuario")
			$consulta=$consulta."'N', 'N', 'N', 'N', 'N', 'N', 'N', '0', 'N', 'N', 'N')";
		else
			$consulta=$consulta."'S', 'S', 'S', 'S', 'S', 'S', 'S', '1', 'S', 'S', 'S')";
		
		$result = mysqli_query($link,$consulta);
		
		
		$consulta="SELECT MAX(idUsuario) FROM clientesusuarios WHERE idCliente='".$idCliente."' AND codigo='$email'";
		$resultDir = mysqli_query($link,$consulta);
		if ($pos = mysqli_fetch_row($resultDir))
		{
			$idUsuario=$pos[0];
			
			if(!empty($imagen))
			{
				$extension = explode(".", $imagen);
				$ext = $extension[count($extension)-1];
				
				$imagen = $idUsuario.".".$ext;
					
				copy($ficherotmp, "../myImpackta/img/fotoPerfil/".$imagen);
			}
			else
			{
				$random = rand(0, 1);
				$imagen = "foto_perfil_pred_".$random.".png";
			}
			
			
			$consulta="UPDATE clientesusuarios SET fotoPerfil='".$imagen."' WHERE idUsuario='$idUsuario'";
			$result = mysqli_query($link,$consulta);
			
			
			
			
			
			
			
			
			
			$textoPlano = "Nos alegra darte la bienvenida a impackta. A partir de ahora podrás gestionar todos tus envíos desde el área cliente.";
			
		
			$textoHtml = '<div style="width:100%;">';
				$textoHtml .= '<div style="width:500px; margin-left: auto; margin-right: auto; background-image:url(https://impackta.com/version3/img/cabecera_welcome.png); padding-top:70px; padding-bottom:70px; text-align:center; color:#FFF; font-family:\'Arial Black\', Gadget, sans-serif; font-size:40px; ">¡Hola!</div>';
			$textoHtml .= '</div>';
			
			$textoHtml .= '<div style="width:100%; margin-top:30px; height:70px;">';
				$textoHtml .= '<div style="width:500px; margin-left: auto; margin-right: auto; background-color:#FFF; color:#444;">';
					$textoHtml .= '<div style="float:left; font-family:Arial, Helvetica, sans-serif; text-align:center; width:100%">Nos alegra darte la bienvenida a <strong>impackta.</strong></div>';
					$textoHtml .= '<div style="float:left; font-family:Arial, Helvetica, sans-serif; text-align:center; margin-top:5px; width:100%">A partir de ahora podrás <strong>gestionar</strong> todos</div>';
					$textoHtml .= '<div style="float:left; font-family:Arial, Helvetica, sans-serif; text-align:center; margin-top:5px; width:100%">tus <strong>envíos</strong> desde el área cliente.</div>';
				$textoHtml .= '</div>';
			$textoHtml .= '</div>';
			
			$textoHtml .= '<div style="width:100%; margin-top:30px; height:160px;">';
				$textoHtml .= '<div style="width:500px; margin-left: auto; margin-right: auto; background-color:#FFF; color:#444;">';
					$textoHtml .= '<div style="float:left"><img src="https://impackta.com/version3/img/logo_welcome.png" width="123" height="153" /></div>';
					$textoHtml .= '<div style="float:left; font-family:\'Arial Black\', Gadget, sans-serif; font-size:20px; margin-top:10px; margin-left:30px; color:#1AC1F0">USUARIO Y CONTRASEÑA</div>';
					$textoHtml .= '<div style="float:left; margin-top:20px; margin-left:30px; font-size:12px; font-family:Arial, Helvetica, sans-serif">Inicia sesión desde impackta.com utilizando el</div>';
					$textoHtml .= '<div style="float:left; margin-top:5px; margin-left:30px; font-size:12px; font-family:Arial, Helvetica, sans-serif; width: 310px;">siguiente código y contraseña.</div>';
					
					$textoHtml .= '<div style="float:left; margin-top:5px; margin-left:30px; font-size:12px; margin-top:10px; width: 345px; font-family:Arial, Helvetica, sans-serif"><strong>Usuario: </strong>'.$email.'</div>';
					$textoHtml .= '<div style="float:left; margin-left:30px; font-size:12px; margin-top:10px; width: 345px; font-family:Arial, Helvetica, sans-serif"><strong>Password: </strong>'.$password.'</div>';
				$textoHtml .= '</div>';
			$textoHtml .= '</div>';
			
			
			
			$textoHtml .= '<div style="width:100%; margin-top:30px; height:40px;">';
				$textoHtml .= '<div style="width:500px; margin-left: auto; margin-right: auto; background-color:#FFF; color:#444; text-align:center">';
					$textoHtml .= '<div style="float:left; font-size:12px; font-family:Arial, Helvetica, sans-serif; width:100%">Cualquier duda o consulta envíanos</div>';
					$textoHtml .= '<div style="float:left; font-size:12px; font-family:Arial, Helvetica, sans-serif; width:100%">un mail a experiencia@impackta.com</div>';
				$textoHtml .= '</div>';
			$textoHtml .= '</div>';
			
			
			$textoHtml .= '<div style="width:100%; margin-top:30px; height:50px; text-align:center">';
				$textoHtml .= '<img src="https://impackta.com/version3/img/logo_mini.png" width="110" height="21" />';
			$textoHtml .= '</div>';
			
			
			$textoHtml .= '<div style="width:100%; margin-top:30px; height:50px;">';
				$textoHtml .= '<div style="width:500px; margin-left: auto; margin-right: auto; background-color:#FFF; color:#444; text-align:center; font-size:10px; font-family:Arial, Helvetica, sans-serif;">';
					$textoHtml .= 'Por favor, no responda a este e-mail, ya que se ha generado de forma automática por un servidor y no se recibirá ni contestará ningún e-mail dirigido a la cuenta de correo que realiza este envío.';
				$textoHtml .= '</div>';
			$textoHtml .= '</div>';
			
			
			


			$mailin = new Mailin();

			$data = array("to" => array($email => $nombre),
				"from" => array("informacion@impackta.net", "Impackta"),
				"subject" => "Bienvenida a Impackta",
				"text" => $textoPlano,
				"html" => $textoHtml,
				"headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "nuevo_usuario"),
			);
			$mailin->send_email($data);
			
			
			
			
			
		}			
		
		array_push($respuesta, $correcto);
		array_push($respuesta, $idUsuario);
	}
}



echo json_encode($respuesta);
?>