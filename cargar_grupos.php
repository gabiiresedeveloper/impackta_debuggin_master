<?php

include('connect.php');

$grupos = array();
$idCliente = $_SESSION["idCliente"];

$consulta = "SELECT idGrupo, nombre, (
				SELECT count(*) from `clientesusuariosgrupos` cug where cug.`idGrupo` = cg.`idGrupo`  
			) as count 
			FROM clientesgrupos cg WHERE cg.`idCliente`='" . $_SESSION["idCliente"] . "' group by 1;";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($grupos, $pos);
}

echo json_encode($grupos);

?>