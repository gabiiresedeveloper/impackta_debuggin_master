<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
$resultado = [];
$idCliente = $_SESSION["idCliente"];
$destinatario = $_POST["destinatario"];
$cp = $_POST["cp"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$movil = $_POST["movil"];
$email = $_POST["email"];
$observaciones = $_POST["observaciones"];
$pais = $_POST["pais"];
$avisoSMS = $_POST["avisoSMS"];
$avisoEmail = $_POST["avisoEmail"];
$idDireccionHabitual = $_POST["idDireccionHabitual"];
$codigo = $_POST["codigo"];
$latitud = $_POST["latitud"];
$longitud = $_POST["longitud"];
$personaContacto = $_POST["personaContacto"];

$consulta = "UPDATE direccioneshabituales SET destinatario='$destinatario', codigoPostal='$cp', poblacion='$poblacion', direccion='$direccion', telefono='$telefono', email='$email', movil='$movil', observaciones='$observaciones', pais='$pais', avisoSMS = '$avisoSMS', avisoEmail = '$avisoEmail', latitud = '$latitud', longitud = '$longitud', personaContacto = '$personaContacto', fechaModificacion=CURRENT_TIMESTAMP()";
$consulta = $consulta . " WHERE idDireccionHabitual='$idDireccionHabitual'";
// "and destinatario='$destinatario' and codigoPostal='$cp' and poblacion='$poblacion' and direccion='$direccion'";

$result = mysqli_query($link, $consulta);
if (mysqli_affected_rows($link) == 0) {
    //no ha podido hacer el update por que no existe en la base de datos.
    //hago insert
    $consulta = "INSERT INTO direccioneshabituales (destinatario, codigoPostal, poblacion, direccion, telefono, email, movil, observaciones, pais, avisoSMS, avisoEmail, latitud, longitud, personaContacto, fechaModificacion, idcliente) values ('$destinatario', '$cp', '$poblacion', '$direccion', '$telefono', '$email', '$movil', '$observaciones', '$pais', '$avisoSMS', '$avisoEmail', '$latitud', '$longitud', '$personaContacto', CURRENT_TIMESTAMP(), '$idCliente')";

    $result = mysqli_query($link, $consulta);
    array_push($resultado, "INSERT");
    array_push($resultado, mysqli_insert_id($link));
    array_push($resultado, $consulta);
} else {
    array_push($resultado, "UPDATE");
    array_push($resultado, mysqli_affected_rows($link));
    array_push($resultado, $consulta);
}

echo json_encode($resultado);
?>