<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$nombreUsuario = $_SESSION["nombreUsuario"];


$id = $_GET["id"];

echo $id."\n";

$cabecera = $_FILES['file_cabecera']['name'];
$logo = $_FILES['file_logo']['name'];
$apertura = $_FILES['file_apertura']['name'];
$banner = $_FILES['file_banner']['name'];

echo "Cabecera: ".$cabecera."\n Logo: ".$logo."\n Apertura:".$apertura."\n Banner: ".$banner;


if(!empty($cabecera) || !empty($logo) || !empty($apertura) || !empty($banner))
{
	$consulta="UPDATE followup SET ";
	
	
	if(!empty($cabecera))
	{
		$cabeceratmp = $_FILES['file_cabecera']['tmp_name'];
	
		$extension = explode(".", $cabecera);
		$cabeceraext = $extension[count($extension)-1];		
	
		$consulta=$consulta." cabecera='$id.$cabeceraext'";
		copy($cabeceratmp, "../myImpackta/img/cabeceraEmail/".$id.".".$cabeceraext);
	}
	
	
	
	
	if(!empty($logo))
	{
		$logotmp = $_FILES['file_logo']['tmp_name'];
	
		$extension2 = explode(".", $logo);
		$logoext = $extension2[count($extension2)-1];		
		
		if(!empty($cabecera))
		{
			$consulta=$consulta.", ";
		}
		
		$consulta=$consulta." logo='$id.$logoext'";
		copy($logotmp, "../myImpackta/img/logoEmail/".$id.".".$logoext);
	}
	
	
	
	
	
	if(!empty($apertura))
	{
		$aperturatmp = $_FILES['file_apertura']['tmp_name'];

		$extension3 = explode(".", $apertura);
		$aperturaext = $extension3[count($extension3)-1];	
		
		if(!empty($cabecera) || !empty($logo))
		{
			$consulta=$consulta.", ";
		}
	
		$consulta=$consulta." apertura='$id.$aperturaext'";
		copy($aperturatmp, "../myImpackta/img/aperturaEmail/".$id.".".$aperturaext);
	}
	
	
	
	
	if(!empty($banner))
	{
		$bannertmp = $_FILES['file_banner']['tmp_name'];

		$extension4 = explode(".", $banner);
		$bannerext = $extension4[count($extension4)-1];	
		
		if(!empty($cabecera) || !empty($logo) || !empty($apertura))
		{
			$consulta=$consulta.", ";
		}
	
		$consulta=$consulta." banner='$id.$bannerext'";
		copy($bannertmp, "../myImpackta/img/bannerEmail/".$id.".".$bannerext);
	}
	
	
	$consulta=$consulta."WHERE idFollowUp='$id'";
	
	echo $consulta;
	
	$result = mysqli_query($link,$consulta);
}
?>