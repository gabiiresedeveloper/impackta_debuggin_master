<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$codigo = $_POST["codigo"];
$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];

$etiquetas = json_decode($_POST["etiquetas"], true);
$productos = json_decode($_POST["productos"], true);

$nombre = str_replace("'", "''", $nombre);
$codigo = str_replace("'", "''", $codigo);
$descripcion = str_replace("'", "''", $descripcion);



$consulta="INSERT INTO logisticapacks(idCliente, codigo, nombre, descripcion) VALUES('$idCliente', '$codigo', '$nombre', '$descripcion')";
$result = mysqli_query($link,$consulta);

$id = 0;


$consulta="SELECT idPack FROM logisticapacks WHERE idCliente = '$idCliente' ORDER by idPack DESC LIMIT 1";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$id = $pos[0];
	
	
	for($i=0;$i<count($productos);$i++)
	{
		$identificadorBulto = $productos[$i][0];
		$cantidad = $productos[$i][1];
		$packaging = $productos[$i][4];
		
		if($packaging=="true")
			$packaging = "1";
		else
			$packaging = "0";
			
			
		$consulta="INSERT INTO logisticapackslineas(idPack, identificadorBulto, cantidad, packaging) VALUES('$id', '$identificadorBulto', '$cantidad', '$packaging')";
		$result = mysqli_query($link,$consulta);
	}
	
	
	if(count($etiquetas)>0)
	{	
		for($i=0;$i<count($etiquetas);$i++)
		{
			$idEtiqueta = $etiquetas[$i][0];
			$nombre = $etiquetas[$i][1];
			$color = $etiquetas[$i][2];
			
			$nombre = str_replace("'", "''", $nombre);
			
			if($etiquetas[$i][0]==0)
			{
				$consulta="INSERT INTO clientesetiquetas(idCliente, nombre, color) VALUES('$idCliente', '$nombre', '$color')";
				$result = mysqli_query($link,$consulta);
				
				$consulta="SELECT MAX(idEtiqueta) FROM clientesetiquetas WHERE idCliente='$idCliente'";
				$result = mysqli_query($link,$consulta);
				if ($pos = mysqli_fetch_array($result))
				{
					$idEtiqueta = $pos[0];
				}
			}
			else
			{
				$consulta="UPDATE clientesetiquetas SET color='$color' WHERE idEtiqueta='$idEtiqueta'";
				$result = mysqli_query($link,$consulta);
			}
			
			$consulta="INSERT INTO logisticapacksetiquetas(idPack, idEtiqueta) VALUES('$id', '$idEtiqueta')";
			$result = mysqli_query($link,$consulta);
		}
	}
}

echo $id;

?>