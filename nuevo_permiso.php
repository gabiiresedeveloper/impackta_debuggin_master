<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$id = $_POST["id"];
$limite = $_POST["limite"];
$tipo = $_POST["tipo"];
$usuarios = json_decode($_POST["usuarios"], true);
$grupos = json_decode($_POST["grupos"], true);



for($i=0;$i<count($usuarios);$i++)
{
	$consulta="INSERT INTO logisticamaterialespermisos(identificadorBulto, idUsuario, limite, tipo) VALUES('$id', '".$usuarios[$i]."', '$limite', '$tipo')";
	$result = mysqli_query($link,$consulta);
}



for($i=0;$i<count($grupos);$i++)
{
	$consulta="INSERT INTO logisticamaterialespermisosgrupo(identificadorBulto, idGrupo, limite, tipo) VALUES('$id', '".$grupos[$i]."', '$limite', '$tipo')";
	$result = mysqli_query($link,$consulta);
}
?>