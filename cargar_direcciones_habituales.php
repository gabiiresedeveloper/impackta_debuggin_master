<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
    exit();
}


$idCliente = $_SESSION["idCliente"];

$direccionesHabituales = array();

$consulta = "SELECT dh.idDireccionHabitual, dh.codigo, dh.destinatario, dh.direccion, dh.poblacion, dh.codigoPostal, dh.telefono, dh.email, dh.movil, dh.observaciones, dh.avisoSMS, dh.avisoEmail, dh.personaContacto, dh.pais FROM direccionesHabituales dh ";

if ($_SESSION["contactosUsuarios"] == "1")
    $consulta = $consulta . " JOIN direccioneshabitualesusuarios dhu ON dhu.idDireccionHabitual=dh.idDireccionHabitual ";

$consulta = $consulta . " WHERE dh.idCliente='" . $idCliente . "' AND dh.anulado='0' ";

if($_SESSION["contactosUsuarios"]=="1")
    $consulta = $consulta." AND dhu.idUsuario='".$_SESSION["idUsuario"]."' ";       
        
        
$consulta = $consulta . " ORDER BY dh.idDireccionHabitual";

$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir)) {
    array_push($direccionesHabituales, $pos);
}

echo json_encode($direccionesHabituales);
?>