<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idEtiqueta = $_POST["idEtiqueta"];
$idGrupo = $_POST["idGrupo"];

$consulta="DELETE FROM logisticagrupoetiquetas WHERE idGrupo='$idGrupo' AND idEtiqueta='$idEtiqueta'";
$result = mysqli_query($link,$consulta);
?>