<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$idDireccion = $_POST["idDireccion"];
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




$borrar_coordenadas = "";

$consulta = "SELECT direccion, codigoPostal, poblacion FROM direccioneshabituales WHERE idDireccionHabitual='$idDireccion'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
	if ($pos[0] != $direccion || $pos[1] != $cp || $pos[2] != $poblacion)
		$borrar_coordenadas = " ,latitud=NULL, longitud=NULL ";
}

$destinatario = str_replace("'", "''", $destinatario);
$contacto = str_replace("'", "''", $contacto);
$poblacion = str_replace("'", "''", $poblacion);
$direccion = str_replace("'", "''", $direccion);
$observaciones = str_replace("'", "''", $observaciones);

$consulta = "UPDATE direccioneshabituales SET codigo='$codigo', destinatario='$destinatario', codigoPostal='$cp', personaContacto='$contacto', poblacion='$poblacion', direccion='$direccion', telefono='$telefono', email='$email', movil='$movil', observaciones='$observaciones', avisoSMS='$aviso_sms', avisoEmail='$aviso_email', pais='$pais', fechaModificacion=CURRENT_TIMESTAMP(), personaContacto='$contacto' WHERE idDireccionHabitual='$idDireccion'";
$result = mysqli_query($link, $consulta);


$actualizarWidget = "DELETE FROM direccioneshabitualesetiquetas WHERE idDireccionHabitual='$idDireccion'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM direccioneshabitualesusuarios WHERE idDireccionHabitual='$idDireccion'";
$result = mysqli_query($link, $actualizarWidget);


if (count($etiquetas) > 0) {
	for ($i = 0; $i < count($etiquetas); $i++) {
		$idEtiqueta = $etiquetas[$i][0];
		$nombre = $etiquetas[$i][1];
		$color = $etiquetas[$i][2];

		$nombre = str_replace("'", "''", $nombre);

		if ($etiquetas[$i][0] == 0) {
			$consulta = "INSERT INTO clientesetiquetas(idCliente, nombre, color) VALUES('$idCliente', '$nombre', '$color')";
			$result = mysqli_query($link, $consulta);

			$consulta = "SELECT MAX(idEtiqueta) FROM clientesetiquetas WHERE idCliente='$idCliente'";
			$result = mysqli_query($link, $consulta);
			if ($pos = mysqli_fetch_array($result)) {
				$idEtiqueta = $pos[0];
			}
		} else {
			$consulta = "UPDATE clientesetiquetas SET color='$color' WHERE idEtiqueta='$idEtiqueta'";
			$result = mysqli_query($link, $consulta);
		}

		$consulta = "INSERT INTO direccioneshabitualesetiquetas(idDireccionHabitual, idEtiqueta) VALUES('$idDireccion', '$idEtiqueta')";
		$result = mysqli_query($link, $consulta);
	}
}


if (count($usuarios) > 0) {
	for ($i = 0; $i < count($usuarios); $i++) {
		$idUsuario = $usuarios[$i];

		$consulta = "INSERT INTO direccioneshabitualesusuarios(idDireccionHabitual, idUsuario) VALUES('$idDireccion', '$idUsuario')";
		$result = mysqli_query($link, $consulta);
	}
}
