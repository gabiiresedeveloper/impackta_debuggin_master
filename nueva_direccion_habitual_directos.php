<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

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
$codigo = $_POST["codigo"];
$latitud = $_POST["latitud"];
$longitud = $_POST["longitud"];
$personaContacto = $_POST["personaContacto"];

$consulta = "INSERT INTO 
  `direccioneshabituales`
(
  `codigo`,
  `idCliente`,
  `destinatario`,
  `direccion`,
  `poblacion`,
  `codigoPostal`,
  `telefono`,
  `email`,
  `movil`,
  `observaciones`,
  `avisoSMS`,
  `avisoEmail`,
  `personaContacto`,
  `latitud`,
  `longitud`,
  `fechaRegistro`,
  `pais`) 
VALUE (
  '$codigo',
  '$idCliente',
  '$destinatario',
  '$direccion',
  '$poblacion',
  '$cp',
  '$telefono',
  '$email',
  '$movil',
  '$observaciones',
  '$avisoSMS',
  '$avisoEmail',
  '$personaContacto',
  '$latitud',
  '$longitud',
  CURRENT_TIMESTAMP(),
  '$pais');";

$result = mysqli_query($link, $consulta);
echo mysqli_insert_id($link);