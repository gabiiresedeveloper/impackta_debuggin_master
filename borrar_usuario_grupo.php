<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idGrupo = $_POST["idGrupo"];
$idUsuario = $_POST["idUsuario"];


$actualizarWidget="DELETE FROM clientesusuariosgrupos WHERE idGrupo='$idGrupo' AND idUsuario='$idUsuario'";
$result = mysqli_query($link,$actualizarWidget);
?>