<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$idServicio = $_POST["idServicio"];


$consulta="UPDATE clientes SET idServicioRecogida='$idServicio', fechaModificacion=CURRENT_TIMESTAMP() WHERE idCliente='$idCliente'";
$result = mysqli_query($link,$consulta);

$_SESSION["servicioRecogidaPredeterminado"] = $idServicio;
?>