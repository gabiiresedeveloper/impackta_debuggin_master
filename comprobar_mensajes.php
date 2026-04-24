<?php
include('connect.php');
if (!isset($_SESSION["idUsuario"])) {
    header("Location: index.php");
}
else
{
	if ($_SESSION["idUsuario"] == false)
	{
		header("Location: index.php");
	}


	$idUsuario = $_SESSION["idUsuario"];
	$idCliente = $_SESSION["idCliente"];


	$respuesta = array();


	$total = 0;
	$mensajes = 0;
	$gestiones = 0;
	$novedades = 0; 
	$siniestros = 0;

	$consulta="SELECT COUNT(*) FROM mensajes WHERE idUsuario='".$idUsuario."' AND leido='N'";
	$resultDir = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_row($resultDir))
	{
		$total = $pos[0];
		$mensajes = $pos[0];
	}

	if ($_SESSION['avisoGestionIncidencia'] == 1){
		$consulta="select a.serviciocompleto
		from albaranes a 
		join gestion_incidencias gi on a.serviciocompleto = gi.serviciocompleto 
		where a.idCliente = '".$idCliente."' AND 
		a.idUsuario = '".$idUsuario."'
		AND 
		(gi.tipo = 'ATC' or gi.tipo = 'DESTINATARIO') and gi.fecha_lectura is null
		group by a.serviciocompleto 
		
		UNION
		
		select a.serviciocompleto
		from albaranes a 
		join gestion_incidencias gi on a.serviciocompleto = gi.serviciocompleto 
		where a.idCliente = '".$idCliente."' AND 
		(SELECT COUNT(*) FROM gestion_incidencias gi2 WHERE gi2.serviciocompleto=a.serviciocompleto AND gi2.tipo='CLIENTE') = 0
		and gi.fecha_lectura is null
		group by a.serviciocompleto
		
		UNION 
		
		select r.idrecogida
		from recogidas r 
		join gestion_incidencias gi on r.idRecogida  = gi.idrecogida  
		where r.idCliente = '".$idCliente."' AND 
		r.idUsuario = '".$idUsuario."'
		AND 
		(gi.tipo = 'ATC' or gi.tipo = 'DESTINATARIO') and gi.fecha_lectura is null
		group by r.idRecogida  
		
		UNION
		
		select r.idRecogida 
		from recogidas r
		join gestion_incidencias gi on r.idRecogida  = gi.idrecogida  
		where r.idCliente = '".$idCliente."' AND 
		(SELECT COUNT(*) FROM gestion_incidencias gi2 WHERE gi2.idrecogida = r.idRecogida  AND gi2.tipo='CLIENTE') = 0
		and gi.fecha_lectura is null
		group by r.idRecogida ";

		//echo $consulta;
		$resultDir = mysqli_query($link,$consulta);
		$i=0;
		while ($pos = mysqli_fetch_row($resultDir))
		{
			//$total = $pos[0];
			$i++;
		}

		$total += $i; 
		$gestiones = $i;
	}

	$consulta="SELECT COUNT(*) FROM novedades WHERE idUsuario='".$idUsuario."' AND fechaLeido is null";
	$resultDir = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_row($resultDir))
	{
		$total = $total + $pos[0];
		$novedades = $pos[0];
	}

	//sumamos al total los siniestros.
	$sql = "SELECT sum(
				if(
					(select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto order by ss.idSeguimiento DESC limit 1) = 'Nuevo siniestro'
					or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto order by ss.idSeguimiento DESC limit 1) = 'Pendiente documentación'
					or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto order by ss.idSeguimiento DESC limit 1) = 'Pendiente revisión'
					or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Tramitado'
					or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Aceptado, pendiente de pago'
					or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Pagado'
					or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Rechazado'
					or (select sg.tipo from siniestros_gestiones sg where sg.serviciocompleto =sa.serviciocompleto and sg.fecha_lectura is null order by sg.idMensaje DESC limit 1) = 'ATC'
						, 1, 0)
				) as nuevo
			FROM siniestros_albaranes sa
			JOIN albaranes a ON sa.serviciocompleto = a.serviciocompleto
			JOIN clientesusuarios c ON a.idCliente = c.idCliente
			WHERE
			a.idCliente = '" . $idCliente . "'
			AND c.idUsuario = '" . $idUsuario . "'
			AND c.permisoSiniestros = 1";
	$resultSiniestros = mysqli_query($link, $sql);
	while ($pos = mysqli_fetch_row($resultSiniestros))
	{
		$total = $total + $pos[0];
		$siniestros = $pos[0];
	}		

	if ($total > 99)
		$total = 99;

	if ($mensajes > 99)
		$mensajes = 99;

	if ($gestiones > 99)
		$gestiones = 99;

	if ($novedades > 99)
		$novedades = 99;

	array_push($respuesta, $total);

	array_push($respuesta, $mensajes);
	array_push($respuesta, $gestiones);
	array_push($respuesta, $novedades);
	array_push($respuesta, $siniestros);



	echo json_encode($respuesta);	
}
?>
