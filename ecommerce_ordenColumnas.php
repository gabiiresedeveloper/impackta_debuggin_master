<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

$idUsuario = $_SESSION["idUsuario"];
$idCliente = $_SESSION["idCliente"];

$sql = "SELECT config FROM clientesUsuariosTablaEcommerce WHERE idCliente = ? AND idUsuario = ?";
$sentencia = $link->prepare($sql);
$sentencia->bind_param('ss', $idCliente, $idUsuario);
$sentencia->execute();
$sentencia->bind_result($config);
$sentencia->fetch();
$sentencia->close();
if($config == "" || $config == NULL){
    $config = '{"columnas":[{},{"orden":1,"nombre":"Tienda","visible":true},{"orden":2,"nombre":"Pedido","visible":true},{"orden":3,"nombre":"Fecha y hora","visible":true},{"orden":4,"nombre":"Destinatario","visible":true},{"orden":5,"nombre":"Dirección","visible":true},{"orden":6,"nombre":"Cod. Postal","visible":true},{"orden":7,"nombre":"Población","visible":true},{"orden":8,"nombre":"Teléfono","visible":true},{"orden":9,"nombre":"Email","visible":true},{"orden":10,"nombre":"País","visible":true},{"orden":11,"nombre":"Servicio","visible":true},{"orden":12,"nombre":"Pago","visible":true},{"orden":13,"nombre":"Estado","visible":true},{"orden":14,"nombre":"Alb. Impackta","visible":true},{"orden":15,"nombre":"Exp. GLS","visible":true},{"orden":16,"nombre":"Parcel number","visible":true},{"orden":17,"nombre":"Seguimiento","visible":true}]}';
}
$t = Array("datos" => $config);
echo json_encode($t);