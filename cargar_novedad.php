<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idNovedad = $_POST["idNovedad"];


$fecha = date('Y-m-j');
$nuevafecha = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$fechaAyer = date ( 'd/m/Y' , $nuevafecha );
$fechaHoy = date('d/m/Y');



$consulta="SELECT asunto, mensaje, fechaRegistro, fechaLeido FROM novedades WHERE idNovedad='".$idNovedad."'";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
	$dia = substr($pos[2],8,2);
	$mes = substr($pos[2],5,2);
	$ano = substr($pos[2],0,4);
	$hora = substr($pos[2],11,5);
	
	$fecha = $dia."/".$mes."/".$ano;
	
	if($fecha==$fechaHoy)
	{
		$fecha = "Hoy, ".$hora." h";
	}
	elseif($fecha==$fechaAyer)
	{
		$fecha = "Ayer";
	}
	
	?>
    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:10px;"><?php echo $pos[0];?></div>
    <div style="float:left; width: 100%; text-align:right;"><?php echo $fecha;?></div>
    
    <div style="float:left;width:100%; height:1px; background:#c8c9cb; margin-top:6px; margin-bottom:15px;">&nbsp;</div>
    
    <div style="float:left;width:100%"><?php echo $pos[1];?></div>
    <?php
	
	if(empty($pos[3]))
	{
		$consulta="UPDATE novedades SET fechaLeido=NOW() WHERE idNovedad='$idNovedad'";
		$result = mysqli_query($link,$consulta);
	}
}
?>
