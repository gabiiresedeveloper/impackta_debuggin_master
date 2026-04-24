<?php
include('connect.php');
	
$usuarios = array();
$idCliente = $_SESSION["idCliente"];

$consulta="SELECT cu.idUsuario, cu.codigo, cu.nombre, cu.tipo, cu.fotoPerfil, cu.departamento, cu.apellidos, cu.cargo, cu.telefono 
FROM clientesusuarios cu 
LEFT JOIN departamentos d ON cu.idDepartamento=d.idDepartamento 
WHERE cu.idCliente='$idCliente'";
$resultDir = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_row($resultDir))
{
	array_push($usuarios, $pos);
}

echo json_encode($usuarios);
?>