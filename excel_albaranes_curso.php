<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$desde = $_GET["desde"];
$hasta = $_GET["hasta"];


$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);

$desde = $ano . "/" . $mes . "/" . $dia;

$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);

$hasta = $ano . "/" . $mes . "/" . $dia;


$consulta = "SELECT a.albaran, a.subalbaran, a.referencia, a.fecha, a.codigoDepartamento, a.poblacionOrigen, a.destinatario, a.direccionDestino, a.poblacionDestino, a.codigoPostalDestino, l.descripcion, a.bultos, a.peso, l.cantidad, l.precio, l.base_imp, l.total, p.nombre FROM albaranes a LEFT JOIN lineas_albaran l ON a.serviciocompleto=l.serviciocompleto LEFT JOIN provincias p ON a.idProvincia=p.idProvincia WHERE a.anulado='0' AND a.inactivo='0' AND a.fecha between '" . $desde . "' AND '" . $hasta . "' AND a.idCliente='$idCliente' ORDER BY a.fecha";

header("Content-Type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("content-disposition: attachment;filename=albaranes_en_curso.xls");

?>
<HTML LANG="es">
<title>Exportar Albaranes Curso</title>
</head>

<body>
	<table border="1">
		<tr>
			<td>ALBARAN</td>
			<td>REFERENCIA</td>
			<td>FECHA</td>
			<td>DPT</td>
			<td>POBLACION ORIGEN</td>
			<td>DESTINATARIO</td>
			<td>DIRECCION DESTINO</td>
			<td>POBLACION DESTINO</td>
			<td>C.P. DESTINO</td>
			<td>PROVINCIA DESTINO</td>
			<td>SERVICIO</td>
			<td>BULTOS</td>
			<td>PESO</td>
			<td>CANTIDAD</td>
			<td>PRECIO UNIDAD</td>
			<td>BASE IMPONIBLE</td>
			<td>TOTAL</td>
		</tr>
		<?php

		$resulta = mysqli_query($link, $consulta);
		while ($pos = mysqli_fetch_array($resulta)) {
			$alb = $pos[0];
			$subalb = $pos[1];
			$refalb = $pos[2];
			$fecha = $pos[3];
			$dep = $pos[4];
			$pobrem = $pos[5];
			$nomdes = $pos[6];
			$dirdes = $pos[7];
			$pobdes = $pos[8];
			$cpDestino = $pos[9];
			$descart = $pos[10];
			$bul = $pos[11];
			$kil = $pos[12];
			$can = $pos[13];
			$pre = $pos[14];
			$bimpo = $pos[15];
			$tot = $pos[16];
			$prodes = $pos[17];


			$kil = round($kil, 2);
			$pre = round($pre, 2);
			$bimpo = round($bimpo, 2);
			$tot = round($tot, 2);

			$dia = substr($fecha, 8, 2);
			$mes = substr($fecha, 5, 2);
			$ano = substr($fecha, 0, 4);


			?>
			<tr>
				<td><?php echo $alb . "/" . $subalb; ?></td>
				<td><?php echo $refalb; ?></td>
				<td><?php echo $dia . "/" . $mes . "/" . $ano; ?></td>
				<td><?php echo $dep; ?></td>
				<td><?php echo $pobrem; ?></td>
				<td><?php echo $nomdes; ?></td>
				<td><?php echo $dirdes; ?></td>
				<td><?php echo $pobdes; ?></td>
				<td><?php echo $cpDestino; ?></td>
				<td><?php echo $prodes; ?></td>
				<td><?php echo $descart; ?></td>
				<td><?php echo $bul; ?></td>
				<td><?php echo $kil; ?></td>
				<td><?php echo $can; ?></td>
				<td><?php echo $pre; ?></td>
				<td><?php echo $bimpo; ?></td>
				<td><?php echo $tot; ?></td>
			</tr>
			<?php
		}
		?>
	</table>
</body>

</html>