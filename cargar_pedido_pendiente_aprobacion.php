<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idLogisticaSalida = $_POST["idSalida"];


//PRODUCTOS NORMALES
$consulta3="SELECT lm.nombre, lsl.cantidad, lm.imagen, ls.idUsuario, lsl.identificadorBulto FROM logisticasalidaslineas lsl JOIN logisticamateriales lm ON lm.identificadorBulto=lsl.identificadorBulto JOIN logisticasalidas ls ON ls.idLogisticaSalida=lsl.idLogisticaSalida WHERE lsl.idLogisticaSalida='$idLogisticaSalida' AND idPack is NULL";
$result3 = mysqli_query($link,$consulta3);
while ($pos3 = mysqli_fetch_array($result3))
{	
	$nombre = $pos3[0];
	$cantidad = $pos3[1];
	$imagen = $pos3[2];
	$idUsuario = $pos3[3];
	$identificadorBulto = $pos3[4];
	
	
	$color = "#636365";
	$detalleLimite = "";
	
	
	
	//CAPTURO SI EL USUARIO PERTENECE A ALGUN LIMITE
	$idGrupo = 0;
	
	$consulta4="SELECT idGrupo FROM clientesusuariosgrupos WHERE idUsuario='$idUsuario'";
	$result4 = mysqli_query($link,$consulta4);
	if ($pos4 = mysqli_fetch_array($result4))
	{
		$idGrupo = $pos4[0];
	}
	
	if($idGrupo==0)
		$consulta="SELECT limite, tipo FROM logisticamaterialespermisos WHERE identificadorBulto='$identificadorBulto' AND idUsuario='$idUsuario'";
	else
		$consulta="SELECT limite, tipo FROM logisticamaterialespermisosgrupo WHERE identificadorBulto='$identificadorBulto' AND idGrupo='$idGrupo'";
		
		
	$result = mysqli_query($link,$consulta);
	if ($pos = mysqli_fetch_array($result))
	{
		$cantidadLimite = $pos[0];
		$tipoLimite = $pos[1];
		
		
		$fechaHasta = date("Y/m/d");
		$cantidadSalidas = 0;
		
		$resumenLimite = "";
		
		if($tipoLimite=="Diario")
		{
			$fechaDesde = date("Y/m/d");
			$resumenLimite="Pedidos hoy";
		}
		elseif($tipoLimite=="Semanal")
		{
			$fecha = date('Y-m-j');
			$nuevafecha = strtotime ( '-7 day' , strtotime ( $fecha ) ) ;
			$fechaDesde = date ( 'Y/m/d' , $nuevafecha );
			$resumenLimite="Pedidos de los ultimos 7 días";
		}
		elseif($tipoLimite=="Mensual")
		{
			$fecha = date('Y-m-j');
			$nuevafecha = strtotime ( '-1 month' , strtotime ( $fecha ) ) ;
			$fechaDesde = date ( 'Y/m/d' , $nuevafecha );
			$resumenLimite="Pedidos de los ultimos 30 días";
		}
		elseif($tipoLimite=="Anual")
		{
			$fecha = date('Y-m-j');
			$nuevafecha = strtotime ( '-1 year' , strtotime ( $fecha ) ) ;
			$fechaDesde = date ( 'Y/m/d' , $nuevafecha );
			$resumenLimite="Pedidos del ultimo año";
		}
		
		
		
		
		$consulta="SELECT COUNT(*) FROM logisticaentradaslineas lel JOIN logisticasalidas ls ON ls.idLogisticaSalida=lel.idLogisticaSalida WHERE lel.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado'";
		$result = mysqli_query($link,$consulta);
		if ($pos = mysqli_fetch_array($result))
		{
			$cantidadSalidas = $cantidadSalidas + $pos[0];
		}
		
		
		$consulta="SELECT SUM(cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON lsl.idLogisticaSalida=ls.idLogisticaSalida WHERE lsl.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado'";
		$result = mysqli_query($link,$consulta);
		if ($pos = mysqli_fetch_array($result))
		{
			$cantidadSalidas = $cantidadSalidas + $pos[0];
		}
		
		
		
		if($cantidadSalidas > $cantidadLimite)
		{
			$color = "#EA7777";
			$detalleLimite = '<div style="float:left; margin-top:5px; margin-left: 100px; font-size:12px; width: 400px;">Limite: '.$cantidadLimite.' '.$tipoLimite.'</div>';
			$detalleLimite .= '<div style="float:left; margin-top:5px; margin-left: 100px; font-size:12px; width: 400px; font-family:\'negrita\', \'negritaIE\'">'.$resumenLimite.'</div>';
			
			
			$consulta="SELECT ls.estado, lel.idLogisticaSalida, ls.fecha, COUNT(*) FROM logisticaentradaslineas lel JOIN logisticasalidas ls ON ls.idLogisticaSalida=lel.idLogisticaSalida WHERE lel.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado' AND ls.idLogisticaSalida<>'$idLogisticaSalida' GROUP BY lel.idLogisticaSalida";
			$result = mysqli_query($link,$consulta);
			while ($pos = mysqli_fetch_array($result))
			{
				$estado = $pos[0];
				$colorEstado = "#ffc900";
				
				if($estado=="PREPARADA")
					$colorEstado = "#9EDEF7";
				elseif($estado=="REALIZADA")
					$colorEstado = "#b4d143";
				elseif($estado=="Denegado")
					$colorEstado = "#EA7777";	
					
				$idSalida = $pos[1];
				
				$dia = substr($pos[2],8,2);
				$mes = substr($pos[2],5,2);
				$ano = substr($pos[2],0,4);
				
				$fecha= $dia."-".$mes."-".$ano;
				
				$cantidadLimit = $pos[3];
					
					
				$detalleLimite .= '<div style="float:left; margin-top:10px; margin-left: 100px; font-size:12px; width: 400px;">';
				$detalleLimite .= '<div style="border: 1px solid '.$colorEstado.'; color:'.$colorEstado.'; padding:5px; float:left;"><div style="float:left; white-space:nowrap;">'.$estado.'</div></div>';
				$detalleLimite .= '<div style="float:left; margin-left: 10px; margin-top:6px;">Salida: '.$idSalida.'</div>';
				$detalleLimite .= '<div style="float:left; margin-left: 10px; margin-top:6px;">'.$fecha.'</div>';
				$detalleLimite .= '<div style="float:right; margin-right: 42px; margin-top:6px;">x '.$cantidadLimit.'</div>';
				
				
				$detalleLimite .= '</div>';
			}
			
			
			$consulta="SELECT ls.estado, ls.idLogisticaSalida, ls.fecha, SUM(cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON lsl.idLogisticaSalida=ls.idLogisticaSalida WHERE lsl.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado' AND ls.idLogisticaSalida<>'$idLogisticaSalida' GROUP BY ls.idLogisticaSalida";
			$result = mysqli_query($link,$consulta);
			while ($pos = mysqli_fetch_array($result))
			{
				$estado = $pos[0];
				$colorEstado = "#ffc900";
				
				if($estado=="PREPARADA")
					$colorEstado = "#9EDEF7";
				elseif($estado=="REALIZADA")
					$colorEstado = "#b4d143";
				elseif($estado=="Denegado")
					$colorEstado = "#EA7777";	
					
				$idSalida = $pos[1];
				
				$dia = substr($pos[2],8,2);
				$mes = substr($pos[2],5,2);
				$ano = substr($pos[2],0,4);
				
				$fecha= $dia."-".$mes."-".$ano;
				
				$cantidadLimit = $pos[3];
					
					
				$detalleLimite .= '<div style="float:left; margin-top:10px; margin-left: 100px; font-size:12px; width: 400px;">';
				$detalleLimite .= '<div style="border: 1px solid '.$colorEstado.'; color:'.$colorEstado.'; padding:5px; float:left;"><div style="float:left; white-space:nowrap;">'.$estado.'</div></div>';
				$detalleLimite .= '<div style="float:left; margin-left: 10px; margin-top:6px;">Salida: '.$idSalida.'</div>';
				$detalleLimite .= '<div style="float:left; margin-left: 10px; margin-top:6px;">'.$fecha.'</div>';
				$detalleLimite .= '<div style="float:right; margin-right: 42px; margin-top:6px;">x '.$cantidadLimit.'</div>';
				
				$detalleLimite .= '</div>';
			}
		}
	}
	
	
	
	
	?>
	<div style="float:left; width:100%; margin-top:15px; color:<?php echo $color;?>">
		<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-color:#FFF; <?php if(!empty($imagen)){?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $imagen;?>) <?php }?>"></div>
		<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:20px; width:calc(100% - 160px); margin-top:15px;"><?php echo $nombre;?></div>
		<div style="float:left; margin-top:15px;">x <?php echo $cantidad;?></div>
	</div>
    
    
	<?php
	
	echo $detalleLimite;
}

//PACKS
$consulta3="SELECT lp.idPack, lp.nombre, (SELECT ROUND((lsl.cantidad / cantidad),0) FROM logisticapackslineas lpl WHERE lpl.idPack=lp.idPack AND lpl.identificadorBulto=lsl.identificadorBulto), lp.imagen FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON ls.idLogisticaSalida=lsl.idLogisticaSalida JOIN logisticapacks lp ON lp.idPack = lsl.idPack WHERE lsl.idLogisticaSalida = '$idLogisticaSalida' AND lsl.idPack is NOT NULL GROUP BY lsl.idPack";
$result3 = mysqli_query($link,$consulta3);
while ($pos3 = mysqli_fetch_array($result3))
{	
	$idPack = $pos3[0];
	$nombre = $pos3[1];
	$cantidad = $pos3[2];
	$imagen = $pos3[3];
	$idUsuario = $pos3[4];
	
	?>
	<div style="float:left; width:100%; margin-top:15px;">
		<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-color:#FFF; <?php if(!empty($imagen)){?>  background-image:url(https://www.impackta.com/myImpackta/img/packs/<?php echo $imagen;?>) <?php }?>"></div>
		<div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:20px; width:calc(100% - 160px); margin-top:15px;">Pack: <?php echo $nombre;?></div>
		<div style="float:left; margin-top:15px;">x <?php echo $cantidad;?></div>
	</div>
	<?php		
	
	$consulta4="SELECT lm.nombre, lpl.cantidad, lsl.identificadorBulto FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";
	$result4 = mysqli_query($link,$consulta4);
	while ($pos4 = mysqli_fetch_array($result4))
	{
		$nombre = $pos4[0];
		$cantidad = $pos4[1];
		$identificadorBulto = $pos4[2];
		
		?>
		<div style="float:left; width:100%; font-size:12px; margin-top:10px;">
			<div style="float:left; margin-left:115px; width:calc(100% - 180px);"><?php echo $nombre;?></div>
			<div style="float:left;"><?php echo $cantidad;?> x pack</div>
		</div>
		<?php
	}
}
?>
