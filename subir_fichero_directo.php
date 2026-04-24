<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$tipoPlantilla = $_SESSION["tipoPlantilla"];

$respuesta = array();

$ficherotmp = $_FILES['importar_directo_fichero']['tmp_name'];
$ext = "xls";

//../myImpackta/ficherosImportacion/
if (copy($ficherotmp, "./importacion/DIRECTO_" . $idCliente . "." . $ext)) {
    array_push($respuesta, true);
} else {
    array_push($respuesta, false);
}

echo json_encode($respuesta);
