<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$idUsuario = $_POST["idUsuario"];

$actualizarWidget = "DELETE FROM clientesusuarios WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link, $actualizarWidget);
?>