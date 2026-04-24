<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$limite = $_POST["limite"];
$tipo = $_POST["tipo"];
$id = $_POST["id"];

$actualizarWidget="DELETE FROM logisticamaterialespermisosgrupo WHERE limite='$limite' AND tipo='$tipo' AND identificadorBulto='$id'";
$result = mysqli_query($link,$actualizarWidget);
?>