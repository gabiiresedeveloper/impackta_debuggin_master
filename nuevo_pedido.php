<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idEmpresa = $_SESSION["idEmpresa"];
$idCliente = $_SESSION["idCliente"];
$nombreUsuario = $_SESSION["nombreUsuario"];

$fecha = date("Y/m/d");

$destinatario = $_POST["destinatario"];
$cp = $_POST["cp"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$email = $_POST["email"];

$guardar = $_POST["guardar"];

$direccionOrigen = $_POST["direccionOrigen"];


$pedido = json_decode($_POST["pedido"], true);

if($direccionOrigen!="0")
{
	$consulta="SELECT remitente, codigoPostal, poblacion, direccion, telefono, email FROM direccioneshabitualesorigen WHERE idDireccionHabitual='$direccionOrigen'";
	$result = mysqli_query($link,$consulta);
	if ($pos = mysqli_fetch_array($result))
	{
		$destinatario = $pos[0];
		$cp = $pos[1];
		$poblacion = $pos[2];
		$direccion = $pos[3];
		$telefono = $pos[4];
		$email = $pos[5];
	}
}


$destinatario = str_replace("'", "''", $destinatario);
$poblacion = str_replace("'", "''", $poblacion);
$direccion = str_replace("'", "''", $direccion);

$nombreUsuario = str_replace("'", "''", $nombreUsuario);

$total = 0;

for($i=0;$i<count($pedido);$i++)
{
	if ($pedido[$i][6] == 0){
			$total = $pedido[$i][3] * $pedido[$i][4];
	}else{

		$precioDescuento = ($pedido[$i][6]/100) * $pedido[$i][3];
		$precioDescuento = $pedido[$i][3] - $precioDescuento;
		$total = $precioDescuento * $pedido[$i][4];
	}
}


$actualizarWidget="INSERT INTO materialpedidos(idEmpresa, idCliente, usuario, fecha, destinatario, codigoPostal, poblacion, direccion, telefono, total) VALUES('$idEmpresa', '$idCliente', '$nombreUsuario', '$fecha', '$destinatario', '$cp', '$poblacion', '$direccion', '$telefono', '$total')";
$result = mysqli_query($link,$actualizarWidget);


$consulta="SELECT MAX(idMaterialPedido) FROM materialpedidos WHERE idCliente='$idCliente' AND idEmpresa='$idEmpresa' AND fecha='$fecha'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$idMaterialPedido=$pos[0];
	
	for($i=0;$i<count($pedido);$i++)
	{			
		$actualizarWidget="INSERT INTO materialpedidoslineas(idMaterialPedido, idMaterial, cantidad, precio, alquiler, por_dto) VALUES('".$idMaterialPedido."', '".$pedido[$i][0]."', '".$pedido[$i][4]."', '".$pedido[$i][3]."', '".$pedido[$i][5]."', '".$pedido[$i][6]."')";
		$result = mysqli_query($link,$actualizarWidget);
	}
	
	if($direccionOrigen=="0" && $guardar=="true")
	{
		$consulta="INSERT INTO direccioneshabitualesorigen(idCliente, remitente, codigoPostal, poblacion, direccion, telefono, email) VALUES('$idCliente', '$destinatario', '$cp', '$poblacion', '$direccion', '$telefono', '$email')";
		$result = mysqli_query($link,$consulta);
		
		
		$direccionesOrigen = array();
		
		$consulta="SELECT idDireccionHabitual, remitente, codigoPostal, poblacion, direccion, telefono, email, predeterminado FROM direccioneshabitualesorigen WHERE idCliente='".$idCliente."'";
		$resultDir = mysqli_query($link,$consulta);
		while ($pos = mysqli_fetch_row($resultDir))
		{
			array_push($direccionesOrigen, $pos);
		}
		
		$_SESSION["direccionesOrigen"] = $direccionesOrigen;
	}
}
?>