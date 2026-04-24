<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idFollow=$_POST['idFollow'];
$tipo=$_POST['tipo'];

$fecha = date("Y/m/d");

$consulta="SELECT intentoSpam FROM followup WHERE idFollowUp='$idFollow' AND fechaIntentoSpam='$fecha'";	
$resulta = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($resulta))
	$num = $pos[0];
else
	$num = 0;

$num = $num + 1;

$actualizarWidget="UPDATE followup SET intentoSpam='$num', fechaIntentoSpam='$fecha', activo='0' WHERE idFollowUp='$idFollow'";	
$result = mysqli_query($link,$actualizarWidget);
?>