<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idFollowUp = $_POST["idFollowUp"];

$actualizarWidget="UPDATE followupsms SET activo='0' WHERE idFollowUp='$idFollowUp'";
$result = mysqli_query($link,$actualizarWidget);
?>