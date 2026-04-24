<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$id = $_POST["id"];
$codigo = $_POST["codigo"];
$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];
$borrarImagen = $_POST["borrarImagen"];

$etiquetas = json_decode($_POST["etiquetas"], true);

$nombre = str_replace("'", "''", $nombre);
$codigo = str_replace("'", "''", $codigo);
$descripcion = str_replace("'", "''", $descripcion);

$consulta="UPDATE logisticapacks SET codigo='$codigo', nombre='$nombre', descripcion='$descripcion' ";

if($borrarImagen=="true")
	$consulta=$consulta.", imagen='' ";

$consulta=$consulta." WHERE idPack='$id' ";

$result = mysqli_query($link,$consulta);


$actualizarWidget="DELETE FROM logisticapacksetiquetas WHERE idPack='$id'";
$result = mysqli_query($link,$actualizarWidget);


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
?>