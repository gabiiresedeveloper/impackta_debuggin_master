<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$nombreUsuario = $_SESSION["nombreUsuario"];

$idFollowUp = $_POST["idFollowUp"];



$consulta="SELECT idCliente, idEstado, nombre, remitente, fechaDesde, fechaHasta, texto FROM followupsms WHERE idFollowUp='$idFollowUp'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{			
	$idCliente = $pos[0];
	$idEstado = $pos[1];
	$nombre = $pos[2];
	$remitente = $pos[3];	
	$fechaDesde = $pos[4];
	$fechaHasta = $pos[5];	
	$texto = $pos[6];	
	
	
	if(!empty($fechaDesde))
	{
		$dia = substr($fechaDesde,0,2);
		$mes = substr($fechaDesde,3,2);
		$ano = substr($fechaDesde,6,4);
	
		$fechaDesde=$ano."/".$mes."/".$dia;
	}
	
	
	if(!empty($fechaHasta))
	{
		$dia = substr($fechaHasta,0,2);
		$mes = substr($fechaHasta,3,2);
		$ano = substr($fechaHasta,6,4);
	
		$fechaHasta=$ano."/".$mes."/".$dia;
	}

	$posicion = 0;
	
	$consulta2="SELECT MAX(posicion) FROM followupsms WHERE idCliente='$idCliente'";
	$result2 = mysqli_query($link,$consulta2);
	if ($pos2 = mysqli_fetch_array($result2))
	{
		$posicion = $pos2[0] + 1;
	}
	
	
	$nombre = str_replace("'", "''", $nombre);
	$remitente = str_replace("'", "''", $remitente);	
		
	$texto = str_replace("'", "''", $texto);
			
	$nombreUsuario = str_replace("'", "''", $nombreUsuario);

	
	
	$consulta="INSERT INTO followupsms(idCliente, idEstado, nombre, remitente, texto, posicion, activo, usuarioRegistro, fechaDesde, fechaHasta) VALUE ('$idCliente', '$idEstado', 'Copy-".$nombre."', '$remitente', '$texto', '$posicion', '0', '$nombreUsuario'";	
	
	
	if(!empty($fechaDesde))
	{
		$consulta=$consulta.", '$fechaDesde'";
	}
	else
	{
		$consulta=$consulta.", NULL";
	}
	
	
	
	if(!empty($fechaHasta))
	{
		$consulta=$consulta.", '$fechaHasta')";
	}
	else
	{
		$consulta=$consulta.", NULL)";
	}
	
	
	$result = mysqli_query($link,$consulta);
		
	
	
	$consulta3="SELECT idFollowUp FROM followupsms WHERE idCliente = '$idCliente' ORDER by idFollowUp DESC LIMIT 1";
	$result3 = mysqli_query($link,$consulta3);
	if ($pos3 = mysqli_fetch_array($result3))
	{
		$idNuevo = $pos3[0];							
						
		
		$consulta4="SELECT idEtiqueta FROM followupsmsetiquetas WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idEtiqueta = $pos4[0];
			
			$consulta="INSERT INTO followupsmsetiquetas(idFollowUp, idEtiqueta) VALUES ('$idNuevo', '$idEtiqueta')";
			$result = mysqli_query($link,$consulta);
		}
		
		
		
		$consulta4="SELECT idProvincia FROM followupsmsmapa WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idProvincia = $pos4[0];
			
			$consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$idNuevo', '$idProvincia')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                
                $consulta4="SELECT departamento FROM followupsmsdepartamento WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$departamento = $pos4[0];
			
			$consulta="INSERT INTO followupsmsdepartamento(idFollowUp, departamento) VALUES ('$idNuevo', '$departamento')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                $consulta4="SELECT idEtiqueta FROM followupsmsetiquetasenvio WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idEtiqueta = $pos4[0];
			
			$consulta="INSERT INTO followupsmsetiquetasenvio(idFollowUp, idEtiqueta) VALUES ('$idNuevo', '$idEtiqueta')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                $consulta4="SELECT pais FROM followupsmspaises WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$pais = $pos4[0];
			
			$consulta="INSERT INTO followupsmspaises(idFollowUp, pais) VALUES ('$idNuevo', '$pais')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                $consulta4="SELECT referencia FROM followupsmsreferencia WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$referencia = $pos4[0];
			
			$consulta="INSERT INTO followupsmsreferencia(idFollowUp, referencia) VALUES ('$idNuevo', '$referencia')";
			$result = mysqli_query($link,$consulta);
		}
                
                
                
                $consulta4="SELECT idServicio FROM followupsmsservicios WHERE idFollowUp = '$idFollowUp'";
		$result4 = mysqli_query($link,$consulta4);
		while ($pos4 = mysqli_fetch_array($result4))
		{
			$idServicio = $pos4[0];
			
			$consulta="INSERT INTO followupsmsservicios(idFollowUp, idServicio) VALUES ('$idNuevo', '$idServicio')";
			$result = mysqli_query($link,$consulta);
		}
	}
}
?>