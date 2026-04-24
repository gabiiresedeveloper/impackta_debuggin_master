<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$id = $_POST["id"];
$tiempo = $_POST["tiempo"];
$distancia = $_POST["distancia"];

$consulta = "UPDATE directo SET totalKMS = $distancia, totalTiempo = $tiempo";
$result = mysqli_query($link, $consulta);