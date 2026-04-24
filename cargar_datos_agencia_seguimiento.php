<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}
else
{
	$albaran=$_POST['albaran'];
	
	$alb = substr($albaran,0,7);
	$subalb = substr($albaran,7,3);

	$consult="SELECT ag.idAgencia, ag.nombre, ag.codigoPostal, ag.poblacion, ag.direccion, ag.telefono, ag.email, a.kilometros FROM albaranes a JOIN agencias ag ON a.aDestino=ag.idAgencia AND a.ruta=ag.idRuta WHERE a.albaran='$alb' AND a.subAlbaran='$subalb'";
	$result = mysqli_query($link,$consult);
	if ($pos = mysqli_fetch_array($result))
	{
		?>
		<div style="float:left; margin-top:12px;"><img style="cursor:pointer" src="img/furgo2.png" width="20" height="14" /></div>
		<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:570px; overflow:hidden; height:17px; margin-top:12px;">Agencia: <?php echo $pos[0].", ".$pos[1];?></div>
		
		<div style="float:left; margin-top:12px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>
		<div style="float:left; margin-left:10px; width:575px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $pos[4].". ".$pos[2].", ".$pos[3];?></div>
		
		<div style="float:left; margin-top:12px;"><img src="img/telefono2.png" width="19" height="19" /></div>
		<div style="float:left; margin-left:10px; width:150px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[5];?></div>
		
		<div style="float:left; margin-top:15px;"><img src="img/email2.png" width="20" height="12" /></div>
		<div style="float:left; margin-left:10px; width:390px; overflow:hidden; height:20px; margin-top:12px;"><?php echo $pos[6];?></div>
		
		<div style="float:left; width:256px; overflow:hidden; height:34px; margin-top:15px; font-size:22px; margin-left:30px; ma"><?php echo $pos[7];?> Kms</div>
		<?php
	}
}
?>