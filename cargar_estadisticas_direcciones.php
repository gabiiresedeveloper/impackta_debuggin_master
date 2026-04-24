<?php
//ini_set('max_execution_time', 10000); //3000 seconds = 5 minutes

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
    exit();
}

$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];

$fechaHasta = date("Y/m/d");
$fecha = date('Y-m-j');
$nuevafecha = strtotime ( '-30 day' , strtotime ( $fecha ) ) ;
$fechaDesde = date ( 'Y/m/d' , $nuevafecha );



$consulta="SELECT COUNT(*) FROM direccioneshabituales WHERE idCliente='$idCliente' AND anulado='0'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{		
	?>
    <div style="float:left; width:calc(33% - 13px); height:100px; background:#1AC1F0; color:#FFF">
    	<div style="float:left; font-family:'negrita', 'negritaIE'; font-size:30px; width:100%; text-align:center; margin-top: 10px;"><?php echo $pos[0];?></div>
        <div style="float:left; width:100%; text-align:center; margin-top:5px;">Direcciones habituales<br />en la base de datos</div>
    </div>
    <?php
}



$consulta="SELECT COUNT(*) FROM albaranes a WHERE a.fecha between '$fechaDesde' AND '$fechaHasta' AND a.idCliente = '$idCliente' AND a.idDireccionHabitual is not NULL";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{	
	?>
    <div style="float:left; width:calc(33% - 13px); height:100px; background:#1AC1F0; color:#FFF; margin-left:20px;">
    	<div style="float:left; font-family:'negrita', 'negritaIE'; font-size:30px; width:100%; text-align:center; margin-top: 10px;"><?php echo $pos[0];?></div>
        <div style="float:left; width:100%; text-align:center; margin-top:5px;">Envíos a direcciones habituales<br />en el último mes</div>
    </div>
    <?php
}


$consulta="SELECT COUNT(*) FROM direccioneshabituales WHERE idCliente='$idCliente' AND fechaRegistro between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{	
	?>
    <div style="float:left; width:calc(33% - 13px); height:100px; background:#1AC1F0; color:#FFF; margin-left:20px;">
    	<div style="float:left; font-family:'negrita', 'negritaIE'; font-size:30px; width:100%; text-align:center; margin-top: 10px;"><?php echo $pos[0];?></div>
        <div style="float:left; width:100%; text-align:center; margin-top:5px;">Direcciones habituales<br />añadidas en el último mes</div>
    </div>
    <?php
}
?>
