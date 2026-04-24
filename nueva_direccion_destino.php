<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}


$idCliente = $_SESSION["idCliente"];

$codigo = $_POST["codigo"];
$destinatario = $_POST["destinatario"];
$cp = $_POST["cp"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$movil = $_POST["movil"];
$email = $_POST["email"];
$observaciones = $_POST["observaciones"];
$aviso_email = $_POST["aviso_email"];
$aviso_sms = $_POST["aviso_sms"];
$contacto = $_POST["contacto"];

$destinatario = str_replace("'", "''", $destinatario);
$poblacion = str_replace("'", "''", $poblacion);
$direccion = str_replace("'", "''", $direccion);
$observaciones = str_replace("'", "''", $observaciones);
$contacto = str_replace("'", "''", $contacto);

$pais = $_POST["pais"];

$etiquetas = json_decode($_POST["labels"], true);
$usuarios = json_decode($_POST["users_perm"], true);


if ($aviso_sms == "true") {
    $aviso_sms = "S";
} else {
    $aviso_sms = "N";
}


if ($aviso_email == "true") {
    $aviso_email = "S";
} else {
    $aviso_email = "N";
}

$consulta = "INSERT INTO direccioneshabituales(codigo, idCliente, destinatario, codigoPostal, poblacion, direccion, telefono, email, movil, observaciones, avisoSMS, avisoEmail, personaContacto, pais) VALUES('$codigo', '$idCliente', '$destinatario', '$cp', '$poblacion', '$direccion', '$telefono', '$email', '$movil', '$observaciones', '$aviso_sms', '$aviso_email', '$contacto', '$pais')";
$result = mysqli_query($link, $consulta);

//echo $consulta;


$direccion = array();
$idDireccionHabitual = "";
$consulta = "SELECT idDireccionHabitual, codigo, destinatario, direccion, poblacion, codigoPostal, telefono, email, movil, observaciones, avisoSMS, avisoEmail, personaContacto, pais FROM direccioneshabituales WHERE idCliente='" . $idCliente . "' ORDER BY idDireccionHabitual DESC LIMIT 1";
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir)) {
    array_push($direccion, $pos[0]);
    array_push($direccion, $pos[1]);
    array_push($direccion, $pos[2]);
    array_push($direccion, $pos[3]);
    array_push($direccion, $pos[4]);
    array_push($direccion, $pos[5]);
    array_push($direccion, $pos[6]);
    array_push($direccion, $pos[7]);
    array_push($direccion, $pos[8]);
    array_push($direccion, $pos[9]);
    array_push($direccion, $pos[10]);
    array_push($direccion, $pos[11]);
    array_push($direccion, $pos[12]);
    array_push($direccion, $pos[13]);

    if ($_SESSION["contactosUsuarios"] == "1") {
        $idUsuario = $_SESSION["idUsuario"];
        $idDireccionHabitual = $pos[0];

        $consulta = "INSERT INTO direccioneshabitualesusuarios(idDireccionHabitual, idUsuario) VALUES('$idDireccionHabitual', '$idUsuario')";
        $result = mysqli_query($link, $consulta);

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
                if ($pos1 = mysqli_fetch_array($result)) {
                    $idEtiqueta = $pos1[0];
                }
            } else {
                $consulta = "UPDATE clientesetiquetas SET color='$color' WHERE idEtiqueta='$idEtiqueta'";
                $result = mysqli_query($link, $consulta);
            }
            $consulta = "INSERT INTO direccioneshabitualesetiquetas(idDireccionHabitual, idEtiqueta) VALUES('$idDireccionHabitual', '$idEtiqueta')";

            $result = mysqli_query($link, $consulta);
        }

        for ($i = 0; $i < count($usuarios); $i++) {
            $idUsuario = $usuarios[$i];
            $consulta = "INSERT INTO direccioneshabitualesusuarios(idDireccionHabitual, idUsuario) VALUES('$idDireccionHabitual', '$idUsuario')";
            $result = mysqli_query($link, $consulta);
        }

        if ($_SESSION["contactosUsuarios"] == "1") {
            $idUsuario = $_SESSION["idUsuario"];
            $consulta = "INSERT INTO direccioneshabitualesusuarios(idDireccionHabitual, idUsuario) VALUES('$idDireccionHabitual', '$idUsuario')";
            $result = mysqli_query($link, $consulta);
        }
    }
}
echo json_encode($direccion);
?>