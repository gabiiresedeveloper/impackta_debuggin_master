<?php

include('connect.php');
$id = $_POST["id"];
$response = [];
$temp = [];
//update de directo
$consulta = "UPDATE directo SET anulado = 1 WHERE id = $id";
$result = mysqli_query($link, $consulta);
//update de lienas
$consulta = "UPDATE directolineas SET anulado = 1 WHERE iddirecto = $id";
$result = mysqli_query($link, $consulta);

$consulta = "delete from trafico_directos_fijos WHERE idDirecto = $id";
$result = mysqli_query($link, $consulta);
echo 1;
