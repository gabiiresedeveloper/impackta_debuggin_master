<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


?>
<style>

#fotoPerfilUsuarios {
	height: 50px;
    width: 50px;
    background-repeat: no-repeat;
    background-position: 50%;
    border-radius: 50%;
	float:left
}
</style>

<div style="float:left; margin-right:40px; width:100%;">
	<div style="float:left; font-family:'negrita', 'negritaIE'; font-size:18px;">Otros usuarios</div>
    <div style="float:right; cursor:pointer" onclick="mover_menu_usuarios();"><img src="img/close.png" width="20" height="20" /></div>
<div class="subrayado_titulo" style="margin-bottom: -5px;"></div>

<div style="float:left; width:100%; max-height:290px; overflow:auto; margin-top:5px;">
<?php

$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];

$consulta="SELECT idUsuario, nombre, apellidos, departamento, cargo, fotoPerfil FROM clientesusuarios WHERE idCliente='$idCliente' AND idUsuario<>'$idUsuario'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{			
	if($pos[5]=="")
	{
		$random = rand(0, 1);
		$imagen = "foto_perfil_pred_".$random.".png";
		
		$consulta2="UPDATE clientesusuarios SET fotoPerfil='".$imagen."' WHERE idUsuario='".$pos[0]."'";
		$result2 = mysqli_query($link,$consulta2);
		
		$fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/".$imagen;
	}
	else
	{
		$fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/".$pos[5];
	}
									
	$imagen = getimagesize($fotoPerfil);
	$ancho = $imagen[0];
	$alto = $imagen[1];
	
	$redimensiona = 100;
	
	if($ancho>$alto)
	{
		$dif = $ancho - $alto;
		
		$redimensiona = $redimensiona + (($dif * 100) / $alto);
		$redimensiona = intval($redimensiona) + 1;
	}
	else if($alto>$ancho && $ancho<50){
		$dif = $alto - $ancho;
		
		$redimensiona = $redimensiona + (($dif * 100) / $ancho);
		$redimensiona = intval($redimensiona) + 1;
	}	
	?>
	<div style="float:left; width:340px; margin-top:40px; cursor:pointer" onclick="window.location.href = 'perfil_usuario.php?idUsuario=<?php echo $pos[0];?>'">
		<div id="fotoPerfilUsuarios" style="background-image: url(<?php echo $fotoPerfil;?>); background-size: <?php echo $redimensiona?>% auto;"></div>
		<div style="float:left; margin-left:20px; margin-top:2px; width:270px; font-family:'negrita', 'negritaIE'"><?php echo $pos[1]." ".$pos[2];?></div>
        <div style="float:left; margin-left:20px; margin-top:13px; width:270px; font-size:12px;"><?php echo $pos[4]." | ".$pos[3];;?></div>
	</div>
	<?php
}
?>
</div>
