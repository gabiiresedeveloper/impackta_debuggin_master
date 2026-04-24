<?php

include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$id = $_POST["id"];
$motivo = $_POST["motivo"];

$motivo = str_replace("'", "''", $motivo);


$consulta="UPDATE logisticamateriales SET bloqueado='0', fechaBloqueo=NULL, fechaDesbloqueo=NULL WHERE identificadorBulto='$id' ";
$result = mysqli_query($link,$consulta);

?>