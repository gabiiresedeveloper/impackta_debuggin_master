<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idGrupo = $_POST["idGrupo"];
$usuarios = json_decode($_POST["usuarios"], true);

for($i=0;$i<count($usuarios);$i++)
{
	$idUsuario = $usuarios[$i];
	
	$consulta="INSERT INTO clientesusuariosgrupos(idGrupo, idUsuario) VALUES('$idGrupo', '$idUsuario')";
	$result = mysqli_query($link,$consulta);
}
?>