<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idFollowUp = $_POST["idFollowUp"];

$actualizarWidget="DELETE FROM followupsms WHERE idFollowUp='$idFollowUp'";
$result = mysqli_query($link,$actualizarWidget);
?>