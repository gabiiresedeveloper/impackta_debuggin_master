<?php
include('connect.php');
$nombre = 					$_POST["nombre"];             
$apellido = 				$_POST["apellido"];             
//$email = 					$_POST["nombre"];             
$telefono = 				$_POST["telefono"];             
$departamentoInformativo = 	$_POST["departamentoInformativo"];             
$cargo = 					$_POST["cargo"];             
$tipo = 					$_POST["tipo"];             
$idUsuario =  				$_POST["idUsuario"];  

if ($tipo == "permisos_administrador") {
	$tipo = 'Administrador';
}else if($tipo == "permisos_usuario"){
	$tipo = 'Usuario';
}   else {
	$tipo = 'Cliente';
}        

$consulta = "UPDATE clientesusuarios SET nombre = '$nombre', apellidos = '$apellido', telefono = '$telefono', departamento = '$departamentoInformativo', cargo = '$cargo', tipo = '$tipo' WHERE idUsuario='" . $idUsuario . "'";
$resultDir = mysqli_query($link, $consulta);