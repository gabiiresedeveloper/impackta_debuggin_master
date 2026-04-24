<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$codigo = $_POST["codigo"];
$pais = $_POST["pais"];
$destinatario = $_POST["destinatario"];
$cp = $_POST["cp"];
$contacto = $_POST["contacto"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$movil = $_POST["movil"];
$email = $_POST["email"];
$observaciones = $_POST["observaciones"];
$aviso_email = $_POST["aviso_email"];
$aviso_sms = $_POST["aviso_sms"];
$etiquetas = json_decode($_POST["etiquetas"], true);
$usuarios = json_decode($_POST["usuarios"], true);


$destinatario = str_replace("'", "''", $destinatario);
$poblacion = str_replace("'", "''", $poblacion);
$direccion = str_replace("'", "''", $direccion);
$observaciones = str_replace("'", "''", $observaciones);


$consulta="INSERT INTO direccioneshabituales(codigo, idCliente, destinatario, codigoPostal, poblacion, direccion, telefono, email, movil, observaciones, avisoSMS, avisoEmail, personaContacto, pais) VALUES('$codigo', '$idCliente', '$destinatario', '$cp', '$poblacion', '$direccion', '$telefono', '$email', '$movil', '$observaciones', '$aviso_sms', '$aviso_email', '$contacto', '$pais')";
$result = mysqli_query($link,$consulta);


if(count($etiquetas)>0 || count($usuarios)>0 || $_SESSION["contactosUsuarios"]=="1")
{
	$consulta="SELECT idDireccionHabitual FROM direccioneshabituales WHERE idCliente='$idCliente' AND codigo='$codigo' ORDER BY idDireccionHabitual DESC LIMIT 1";
	$result = mysqli_query($link,$consulta);
	if ($pos = mysqli_fetch_array($result))
	{
		$idDireccionHabitual = $pos[0];
	}
}



for($i=0;$i<count($etiquetas);$i++)
{
	$idEtiqueta = $etiquetas[$i][0];
	$nombre = $etiquetas[$i][1];
	$color = $etiquetas[$i][2];
	
	$nombre = str_replace("'", "''", $nombre);
	
	if($etiquetas[$i][0]==0)
	{
		$consulta="INSERT INTO clientesetiquetas(idCliente, nombre, color) VALUES('$idCliente', '$nombre', '$color')";
		$result = mysqli_query($link,$consulta);
		
		$consulta="SELECT MAX(idEtiqueta) FROM clientesetiquetas WHERE idCliente='$idCliente'";
		$result = mysqli_query($link,$consulta);
		if ($pos = mysqli_fetch_array($result))
		{
			$idEtiqueta = $pos[0];
		}
	}
	else
	{
		$consulta="UPDATE clientesetiquetas SET color='$color' WHERE idEtiqueta='$idEtiqueta'";
		$result = mysqli_query($link,$consulta);				
	}
	
	$consulta="INSERT INTO direccioneshabitualesetiquetas(idDireccionHabitual, idEtiqueta) VALUES('$idDireccionHabitual', '$idEtiqueta')";
	$result = mysqli_query($link,$consulta);
}



for($i=0;$i<count($usuarios);$i++)
{
	$idUsuario = $usuarios[$i];
	
	$consulta="INSERT INTO direccioneshabitualesusuarios(idDireccionHabitual, idUsuario) VALUES('$idDireccionHabitual', '$idUsuario')";
	$result = mysqli_query($link,$consulta);
}



if($_SESSION["contactosUsuarios"]=="1")
{
	$idUsuario = $_SESSION["idUsuario"];
	
	$consulta="INSERT INTO direccioneshabitualesusuarios(idDireccionHabitual, idUsuario) VALUES('$idDireccionHabitual', '$idUsuario')";
	$result = mysqli_query($link,$consulta);
}
?>