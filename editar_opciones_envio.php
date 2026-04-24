<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idUsuario = $_SESSION["idUsuario"];
$opcion = $_POST["opcion"];
$estado = $_POST["estado"];

if($opcion=="imprimirEtiqueta" || $opcion=="etiquetaOrigenReal" || $opcion=="smsPredeterminado" || $opcion=="avisoEmailOrigenPredeterminado")
{
	if($estado=="true")
		$estado="1";
	else
		$estado="0";
}
else
{
	if($estado=="true")
		$estado="S";
	else
		$estado="N";
}


$consulta="UPDATE clientesusuarios SET ".$opcion."='".$estado."' WHERE idUsuario='$idUsuario'";
echo $consulta;
$result = mysqli_query($link,$consulta);


if($opcion=="imprimirEtiqueta")
	$_SESSION["imprimirEtiqueta"]=$estado;
elseif($opcion=="etiquetaOrigenReal")
	$_SESSION["etiquetaOrigenReal"]=$estado;
elseif($opcion=="smsPredeterminado")
	$_SESSION["avisoSmsPredeterminado"]=$estado;
elseif($opcion=="avisoEmailOrigenPredeterminado")
	$_SESSION["avisoEmailOrigenPredeterminado"]=$estado;
elseif($opcion=="permisoAlbaranCliente")
	$_SESSION["albaranClientePredeterminado"]=$estado;
elseif($opcion=="permisoEmailDestino")
	$_SESSION["avisoEmailDestinoPredeterminado"]=$estado;
?>