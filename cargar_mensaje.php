<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idMensaje = $_POST["idMensaje"];


$fecha = date('Y-m-j');
$nuevafecha = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$fechaAyer = date ( 'd/m/Y' , $nuevafecha );
$fechaHoy = date('d/m/Y');



$consulta="SELECT remitente, asunto, cuerpo, fechaRegistro, leido FROM mensajes WHERE idMensaje='".$idMensaje."'";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
	$dia = substr($pos[3],8,2);
	$mes = substr($pos[3],5,2);
	$ano = substr($pos[3],0,4);
	$hora = substr($pos[3],11,5);
	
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
    <div style="float:left; color:#949599; width:calc(100% - 120px);"><?php echo $pos[1];?></div>
    <div style="float:left; margin-left:20px; width:100px; text-align:right;"><?php echo $fecha;?></div>
    
    <div style="float:left;width:100%; height:1px; background:#c8c9cb; margin-top:6px; margin-bottom:15px;">&nbsp;</div>
    
    <div style="float:left;width:100%"><?php echo $pos[2];?></div>
    <?php
	
	if($pos[4]=="N")
	{
		$consulta="UPDATE mensajes SET leido='S', fechaLectura=CURRENT_TIMESTAMP() WHERE idMensaje='$idMensaje'";
		$result = mysqli_query($link,$consulta);
	}
}
?>
