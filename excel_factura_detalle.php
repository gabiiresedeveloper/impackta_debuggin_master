<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$factura = $_GET["factura"];


$consulta="SELECT factura FROM facturas WHERE codigo_cli='".$_SESSION["idCliente"]."' AND factura='$factura'";
$resultDir = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
}
else
{
	?>
    <script>
	window.location.href = 'perfil.php';
	</script>
    <?php
}


header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("content-disposition: attachment;filename=detalle_factura.xls");

?>
<HTML LANG="es">
<title>Exportar Detalle Facturacion</title>
</head>
<body>
<table border="1">
  <tr>
	<td>ALBARAN</td>
	<td>REFERENCIA</td>
	<td>FECHA</td>
	<td>DPT</td>
    
    
    <?php 
	if($idCliente=="50025" || $idCliente=="50035")
	{
		?><td>REMITENTE</td><?php
	}
	?>
    
    
	<td>POBLACION ORIGEN</td>
    <td>C.P. ORIGEN</td>
    <?php 
	if($idCliente=="50025" || $idCliente=="50035")
	{
		?><td>PAIS ORIGEN</td><?php
	}
	?>
    
	<td>DESTINATARIO</td>
	<td>DIRECCION DESTINO</td>               
	<td>POBLACION DESTINO</td>
    <td>C.P. DESTINO</td>
    
    <?php 
	if($idCliente=="50025" || $idCliente=="50035")
	{
		?><td>PAIS DESTINO</td><?php
	}
	?>
    
    
	<td>SERVICIO</td>
	<td>BULTOS</td>
    
    <?php 
	if($idCliente=="50025" || $idCliente=="50035")
	{
		?><td>PESO DECLARADO</td><?php
	}
	?>
    
	<td>PESO</td>
	<td>CANTIDAD</td>
	<td>PRECIO UNIDAD</td>
	<td>BASE IMPONIBLE</td>
	<td>TOTAL</td>
  </tr>
<?php


$total = 0;
$totalBaseImp = 0;

$query="SELECT a.albaran, a.subAlbaran, a.referencia, a.fecha, a.codigoDepartamento, a.poblacionOrigen, a.destinatario, a.direccionDestino, a.poblacionDestino, 
l.descripcion, a.bultos, a.peso, l.cantidad, l.precio, l.base_imp, l.total, a.paisOrigen, a.paisDestino, a.remitente, 

IF(a.tipo IN ('E', 'Y'), 
IFNULL((SELECT dho.codigoPostal 
FROM traficolineas tl 
JOIN trafico t ON t.idTrafico=tl.idTrafico 
JOIN direccioneshabitualesorigen dho ON dho.idDireccionHabitual=t.idOrigen 
WHERE tl.albaran=a.albaran AND tl.subAlbaran=a.subAlbaran), 
a.codigoPostalOrigen), a.codigoPostalOrigen) as codigoPostalOrigen, 

a.codigoPostalDestino 
FROM albaranes a LEFT JOIN lineas_albaran l ON a.serviciocompleto=l.serviciocompleto 
WHERE a.anulado='0' AND a.inactivo='0' AND a.factura='".$factura."' AND a.idCliente='".$idCliente."' ORDER BY a.fecha";
$resulta = mysqli_query($link,$query);
while ($pos = mysqli_fetch_array($resulta))
{
	$alb = $pos[0];
	$subalb = $pos[1];
	$refalb = $pos[2];
	$fecha = $pos[3];
	$dep = utf8_decode($pos[4]);
	$pobrem = utf8_decode($pos[5]);
	$nomdes = utf8_decode($pos[6]);
	$dirdes = utf8_decode($pos[7]);
	$pobdes = utf8_decode($pos[8]);
	$descart = utf8_decode($pos[9]);
	$bul = $pos[10];
	$kil = $pos[11];
	$can = $pos[12];
	$pre = $pos[13];
	$bimpo = $pos[14];
	$tot = $pos[15];
	
	$pesoDeclarado = $pos[11];
	
	
	$paisOrigen = utf8_decode($pos[16]);
	$paisDestino = utf8_decode($pos[17]);
	
	$remitente = utf8_decode($pos[18]);

	$cprem = utf8_decode($pos[19]);
	$cpdes = utf8_decode($pos[20]);
	
	$kil = round($kil, 2);
	$pre = round($pre, 2);
	$bimpo = round($bimpo, 2);
	$tot = round($tot, 2);

	$dia = substr($fecha,8,2);
	$mes = substr($fecha,5,2);
	$ano = substr($fecha,0,4);
	
	
	$totalBaseImp = $totalBaseImp + $bimpo;
	$total = $total + $tot;
	
	
	if($idCliente=='4005')
	{
		$kil = str_replace(".", ",", $kil);
		$pre = str_replace(".", ",", $pre);
		$bimpo = str_replace(".", ",", $bimpo);
		$tot = str_replace(".", ",", $tot);
	}
	
	
	if($idCliente=="50025" || $idCliente=="50035")
	{
		$query2="SELECT pesooriginal FROM retasado WHERE albaran='$alb' AND subAlbaran='$subalb' ORDER BY fechaactualizacion, idretasado LIMIT 1";
		$resulta2 = mysqli_query($link,$query2);
		if ($pos2 = mysqli_fetch_array($resulta2))
		{
			$pesoDeclarado = $pos2[0];
		}
	}


	$pesoDeclarado = round($pesoDeclarado, 2);
	

	?>
	<tr>
		<td><?php echo $alb."/".$subalb;?></td>
		<td><?php echo $refalb;?></td>
		<td><?php echo $dia."/".$mes."/".$ano;?></td>
		<td><?php echo $dep;?></td>
        
        
        <?php 
		if($idCliente=="50025" || $idCliente=="50035")
		{
			?><td><?php echo $remitente;?></td><?php
		}
		?>
        
        
		<td><?php echo $pobrem;?></td>
        <td><?php echo $cprem;?></td>
        
        <?php 
		if($idCliente=="50025" || $idCliente=="50035")
		{
			?><td><?php echo $paisOrigen;?></td><?php
		}
		?>
        
        
		<td><?php echo $nomdes;?></td>
		<td><?php echo $dirdes;?></td>
		<td><?php echo $pobdes;?></td>
        <td><?php echo $cpdes;?></td>
        
        <?php 
		if($idCliente=="50025" || $idCliente=="50035")
		{
			?><td><?php echo $paisDestino;?></td><?php
		}
		?>
        
        
        
		<td><?php echo $descart;?></td>
		<td><?php echo $bul;?></td>
        
        
        <?php 
		if($idCliente=="50025" || $idCliente=="50035")
		{
			?><td><?php echo $pesoDeclarado;?></td><?php
		}
		?>
        
        
		<td><?php echo $kil;?></td>
		<td><?php echo $can;?></td>
		<td><?php echo $pre;?></td>
		<td><?php echo $bimpo;?></td>
		<td><?php echo $tot;?></td>
	</tr>
	<?php
}
?>
	<tr>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
		<td><?php echo $totalBaseImp;?></td>
		<td><?php echo $total;?></td>
	</tr>
</table>

</body>
</html>