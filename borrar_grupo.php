<?php

include('connect.php');



if ($_SESSION["idUsuario"] == false)

{

	header("Location: index.php");

}





$idCliente = $_SESSION["idCliente"];

$idGrupo = $_POST["idGrupo"];



$respuesta = array();





$actualizarWidget="DELETE FROM clientesgrupos WHERE idGrupo='$idGrupo'";

$result = mysqli_query($link,$actualizarWidget);



$idGrupo = 0;



$consulta="SELECT idGrupo FROM clientesgrupos WHERE idCliente='$idCliente' ORDER BY idGrupo DESC LIMIT 1";

$resultDir = mysqli_query($link,$consulta);

if ($pos = mysqli_fetch_array($resultDir))

{

	$idGrupo=$pos[0];

}





array_push($respuesta, $idGrupo);





echo json_encode($respuesta);

?>