<style type="text/css">

body {
	margin: 0px;
}

</style>
<?php
include('connect.php');

$id = $_GET["id"];

$consulta="SELECT imagen FROM logisticamateriales WHERE identificadorBulto='$id'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$imagen = $pos[0];
	
	if(!empty($imagen))	
	{
		$imagen = "https://www.impackta.com/myImpackta/img/producto/".$imagen;
	}
	else
	{
		$imagen = "https://impackta.com/version3/img/sin_imagen.png";
	}
}
else
{
	$imagen = "https://impackta.com/version3/img/sin_imagen.png";
}
?>


<div style="float: left; width: 100%; height: 100%; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-image: url(<?php echo $imagen;?>);"></div>