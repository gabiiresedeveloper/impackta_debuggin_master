<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idUsuario = $_SESSION["idUsuario"];
$idCliente = $_SESSION["idCliente"];
$config = $_POST["dato"];

$sentencia = $link->prepare("REPLACE INTO clientesUsuariosTablaEcommerce (idCliente, idUsuario, config) VALUES (?, ?, ?)");
$sentencia->bind_param("sss", $idCliente, $idUsuario, $config);
$sentencia->execute();
$sentencia->close();

echo 1;