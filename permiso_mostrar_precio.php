<?php

include('connect.php');

$servicio = $_POST["servicio"];

//consultamos si tenemos que enseñar el precio o no
$consulta = "SELECT permiso_ver_precio_detalle_directos FROM clientesusuarios WHERE idusuario = '" . $_SESSION["idUsuario"] . "' AND idcliente = '" . $_SESSION["idCliente"] . "';";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $permisoClienteVerPrecioDirecto = $pos[0];
}

$consulta = "SELECT mostrarpreciodirecto FROM servicios WHERE idservicio = '" . $servicio . "';";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $permisoServicioVerPrecioDirecto = $pos[0];
}
               
$response = ["permiso_cliente_precio" => $permisoClienteVerPrecioDirecto, "permiso_servicio_precio" => $permisoServicioVerPrecioDirecto];
echo json_encode($response);
