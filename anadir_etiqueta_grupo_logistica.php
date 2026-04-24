<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idEtiqueta = $_POST["idEtiqueta"];
$idGrupo = $_POST["idGrupo"];

$consulta="INSERT INTO logisticagrupoetiquetas(idGrupo, idEtiqueta) VALUES('$idGrupo', '$idEtiqueta')";
$result = mysqli_query($link,$consulta);
?>