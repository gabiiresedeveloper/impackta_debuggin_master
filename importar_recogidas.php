<?php
include('connect.php');

ini_set('max_execution_time', 0);

if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}


$cliente = $_SESSION["idCliente"];
$tipoPlantilla = $_SESSION["tipoPlantillaRecogida"];
$idPlantilla = $_SESSION["plantillaRecogida"];
$totalAlbaranes = 0;
$numeroExito = 0;
$respuesta = array();

if ($tipoPlantilla == "Texto") {
	//CAPTURO LA ESTRUCTURA DE LA PLANTILLA
	$consulta = "SELECT posFecha, lonFecha, posReferencia, lonReferencia, posCliente, lonCliente, posDepartamento, lonDepartamento, posRemitente, lonRemitente, posPoblacionOrigen, lonPoblacionOrigen, posDireccionOrigen, lonDireccionOrigen, posCodigoPostalOrigen, lonCodigoPostalOrigen, posTelefonoOrigen, lonTelefonoOrigen, posDestinatario, lonDestinatario, posDestinatario2, lonDestinatario2, posDireccionDestino, lonDireccionDestino, posDireccionDestino2, lonDireccionDestino2, posPoblacionDestino, lonPoblacionDestino, posCodigoPostalDestino, lonCodigoPostalDestino, posTelefonoDestino, lonTelefonoDestino, posObservaciones, lonObservaciones, posObservaciones2, lonObservaciones2, posObservaciones3, lonObservaciones3, posObservaciones4, lonObservaciones4, posEmail, lonEmail, posEmailDestino, lonEmailDestino, posMovilDestino, lonMovilDestino, posServicio, lonServicio, posPeso, lonPeso, posBultos, lonBultos, posRembolso, lonRembolso, posPortesDebidos, lonPortesDebidos, posSabado, lonSabado, posRetorno, lonRetorno, posAlbaranCliente, lonAlbaranCliente, preDestinatario, prePoblacionDestino, preDireccionDestino, preCodigoPostalDestino, preTelefonoDestino, preServicio, prePeso, preBultos, preCliente, preObservaciones, preObservaciones2, preObservaciones3, preObservaciones4, posAvisoSMS, lonAvisoSMS, posAvisoEmailDestino, lonAvisoEmailDestino, posAvisoEmailOrigen, lonAvisoEmailOrigen, posPais, lonPais, corPeso, corRembolso, posDia, lonDia, posMes, lonMes, posAno, lonAno, posHoraDesde, lonHoraDesde, posHoraHasta, lonHoraHasta, posHoraDesde2, lonHoraDesde2, posHoraHasta2, lonHoraHasta2, posContacto, lonContacto, posObservacionesRecogidas, lonObservacionesRecogidas, posPaisOrigen, lonPaisOrigen FROM plantillastextorecogidas WHERE idPlantillaTexto='$idPlantilla'";
	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$posFecha = $pos[0];
		$lonFecha = $pos[1];
		$posReferencia = $pos[2];
		$lonReferencia = $pos[3];
		$posCliente = $pos[4];
		$lonCliente = $pos[5];
		$posDepartamento = $pos[6];
		$lonDepartamento = $pos[7];
		$posRemitente = $pos[8];
		$lonRemitente = $pos[9];
		$posPoblacionOrigen = $pos[10];
		$lonPoblacionOrigen = $pos[11];
		$posDireccionOrigen = $pos[12];
		$lonDireccionOrigen = $pos[13];
		$posCodigoPostalOrigen = $pos[14];
		$lonCodigoPostalOrigen = $pos[15];
		$posTelefonoOrigen = $pos[16];
		$lonTelefonoOrigen = $pos[17];
		$posDestinatario = $pos[18];
		$lonDestinatario = $pos[19];
		$posDestinatario2 = $pos[20];
		$lonDestinatario2 = $pos[21];
		$posDireccionDestino = $pos[22];
		$lonDireccionDestino = $pos[23];
		$posDireccionDestino2 = $pos[24];
		$lonDireccionDestino2 = $pos[25];
		$posPoblacionDestino = $pos[26];
		$lonPoblacionDestino = $pos[27];
		$posCodigoPostalDestino = $pos[28];
		$lonCodigoPostalDestino = $pos[29];
		$posTelefonoDestino = $pos[30];
		$lonTelefonoDestino = $pos[31];
		$posObservaciones = $pos[32];
		$lonObservaciones = $pos[33];
		$posObservaciones2 = $pos[34];
		$lonObservaciones2 = $pos[35];
		$posObservaciones3 = $pos[36];
		$lonObservaciones3 = $pos[37];
		$posObservaciones4 = $pos[38];
		$lonObservaciones4 = $pos[39];
		$posEmail = $pos[40];
		$lonEmail = $pos[41];
		$posEmailDestino = $pos[42];
		$lonEmailDestino = $pos[43];
		$posMovilDestino = $pos[44];
		$lonMovilDestino = $pos[45];
		$posServicio = $pos[46];
		$lonServicio = $pos[47];
		$posPeso = $pos[48];
		$lonPeso = $pos[49];
		$posBultos = $pos[50];
		$lonBultos = $pos[51];
		$posRembolso = $pos[52];
		$lonRembolso = $pos[53];
		$posPortesDebidos = $pos[54];
		$lonPortesDebidos = $pos[55];
		$posSabado = $pos[56];
		$lonSabado = $pos[57];
		$posRetorno = $pos[58];
		$lonRetorno = $pos[59];
		$posAlbaranCliente = $pos[60];
		$lonAlbaranCliente = $pos[61];
		$preDestinatario = $pos[62];
		$prePoblacionDestino = $pos[63];
		$preDireccionDestino = $pos[64];
		$preCodigoPostalDestino = $pos[65];
		$preTelefonoDestino = $pos[66];
		$preServicio = $pos[67];
		$prePeso = $pos[68];
		$preBultos = $pos[69];
		$preCliente = $pos[70];
		$preObservaciones = $pos[71];
		$preObservaciones2 = $pos[72];
		$preObservaciones3 = $pos[73];
		$preObservaciones4 = $pos[74];
		$posAvisoSMS = $pos[75];
		$lonAvisoSMS = $pos[76];
		$posAvisoEmailDestino = $pos[77];
		$lonAvisoEmailDestino = $pos[78];
		$posAvisoEmailOrigen = $pos[79];
		$lonAvisoEmailOrigen = $pos[80];
		$posPais = $pos[81];
		$lonPais = $pos[82];
		$corPeso = $pos[83];
		$corRembolso = $pos[84];
		$posDia = $pos[85];
		$lonDia = $pos[86];
		$posMes = $pos[87];
		$lonMes = $pos[88];
		$posAno = $pos[89];
		$lonAno = $pos[90];
		$posHoraDesde = $pos[91];
		$lonHoraDesde = $pos[92];
		$posHoraHasta = $pos[93];
		$lonHoraHasta = $pos[94];
		$posHoraDesde2 = $pos[95];
		$lonHoraDesde2 = $pos[96];
		$posHoraHasta2 = $pos[97];
		$lonHoraHasta2 = $pos[98];
		$posContacto = $pos[99];
		$lonContacto = $pos[100];
		$posObservacionesRecogidas = $pos[101];
		$lonObservacionesRecogidas = $pos[102];
		$posPaisOrigen = $pos[103];
		$lonPaisOrigen = $pos[104];

		//TODOS LOS CAMPOS PARA UNA NUEVA RECOGIDA
		$referencia = "";
		$fecha = "";
		$idCliente = "";
		$codigoDepartamento = "";
		$remitente = "";
		$poblacionOrigen = "";
		$direccionOrigen = "";
		$codigopostalOrigen = "";
		$telefonoOrigen = "";
		$emailOrigen = "";
		$destinatario = "";
		$poblacionDestino = "";
		$direccionDestino = "";
		$codigopostalDestino = "";
		$telefonoDestino = "";
		$movilDestino = "";
		$emailDestino = "";
		$servicio = "";
		$peso = "";
		$bultos = "";
		$observaciones = "";
		$observacionesRecogida = "";
		$contacto = "";
		$rembolso = "";
		$portes = "";
		$retorno = "";
		$sabado = "";
		$albaranCliente = "";
		$avisoSMS = "";
		$avisoEmailDestino = "";
		$avisoEmailOrigen = "";
		$horaDesde = "";
		$horaHasta = "";
		$horaDesde2 = "";
		$horaHasta2 = "";
		$paisDestino = "";
		$paisOrigen = "";

		//FICHERO A IMPORTAR
		$textoFichero = file_get_contents('../myImpackta/ficherosImportacion/R' . $cliente . '.txt');
		$textoFichero = nl2br($textoFichero); //Transforma todos los saltos de linea en tag <br/>

		//SEPARO LAS LINEAS DEL FICHERO
		$mensajes = explode('<br />', $textoFichero);

		for ($i = 0; $i < count($mensajes); $i++) {
			if (strlen($mensajes[$i]) > 10) {
				$mensajes[$i] = trim($mensajes[$i]);
				$referencia = substr($mensajes[$i], $posReferencia - 1, $lonReferencia);
				$fecha = substr($mensajes[$i], $posFecha - 1, $lonFecha);
				$idCliente = substr($mensajes[$i], $posCliente - 1, $lonCliente);
				$codigoDepartamento = substr($mensajes[$i], $posDepartamento - 1, $lonDepartamento);
				$remitente = substr($mensajes[$i], $posRemitente - 1, $lonRemitente);
				$poblacionOrigen = substr($mensajes[$i], $posPoblacionOrigen - 1, $lonPoblacionOrigen);
				$direccionOrigen = substr($mensajes[$i], $posDireccionOrigen - 1, $lonDireccionOrigen);
				$codigopostalOrigen = substr($mensajes[$i], $posCodigoPostalOrigen - 1, $lonCodigoPostalOrigen);
				$telefonoOrigen = substr($mensajes[$i], $posTelefonoOrigen - 1, $lonTelefonoOrigen);
				$emailOrigen = substr($mensajes[$i], $posEmail - 1, $lonEmail);
				$destinatario = substr($mensajes[$i], $posDestinatario - 1, $lonDestinatario);
				$destinatario = $destinatario . " " . substr($mensajes[$i], $posDestinatario2 - 1, $lonDestinatario2);
				$poblacionDestino = substr($mensajes[$i], $posPoblacionDestino - 1, $lonPoblacionDestino);
				$direccionDestino = substr($mensajes[$i], $posDireccionDestino - 1, $lonDireccionDestino);
				$direccionDestino = $direccionDestino . " " . substr($mensajes[$i], $posDireccionDestino2 - 1, $lonDireccionDestino2);
				$codigopostalDestino = substr($mensajes[$i], $posCodigoPostalDestino - 1, $lonCodigoPostalDestino);
				$telefonoDestino = substr($mensajes[$i], $posTelefonoDestino - 1, $lonTelefonoDestino);
				$movilDestino = substr($mensajes[$i], $posMovilDestino - 1, $lonMovilDestino);
				$emailDestino = substr($mensajes[$i], $posEmailDestino - 1, $lonEmailDestino);
				$observaciones = substr($mensajes[$i], $posObservaciones - 1, $lonObservaciones);
				$observaciones = $observaciones . " " . substr($mensajes[$i], $posObservaciones2 - 1, $lonObservaciones2);
				$observaciones = $observaciones . " " . substr($mensajes[$i], $posObservaciones3 - 1, $lonObservaciones3);
				$observaciones = $observaciones . " " . substr($mensajes[$i], $posObservaciones4 - 1, $lonObservaciones4);
				$servicio = substr($mensajes[$i], $posServicio - 1, $lonServicio);
				$peso = substr($mensajes[$i], $posPeso - 1, $lonPeso);
				$bultos = substr($mensajes[$i], $posBultos - 1, $lonBultos);
				$rembolso = substr($mensajes[$i], $posRembolso - 1, $lonRembolso);
				$portes = substr($mensajes[$i], $posPortesDebidos - 1, $lonPortesDebidos);
				$sabado = substr($mensajes[$i], $posSabado - 1, $lonSabado);
				$retorno = substr($mensajes[$i], $posRetorno - 1, $lonRetorno);
				$albaranCliente = substr($mensajes[$i], $posAlbaranCliente - 1, $lonAlbaranCliente);
				$avisoSMS = substr($mensajes[$i], $posAvisoSMS - 1, $lonAvisoSMS);
				$avisoEmailDestino = substr($mensajes[$i], $posAvisoEmailDestino - 1, $lonAvisoEmailDestino);
				$avisoEmailOrigen = substr($mensajes[$i], $posAvisoEmailOrigen - 1, $lonAvisoEmailOrigen);
				$paisDestino = substr($mensajes[$i], $posPais - 1, $lonPais);
				$paisOrigen = substr($mensajes[$i], $posPaisOrigen - 1, $lonPaisOrigen);
				$contacto = substr($mensajes[$i], $posContacto - 1, $lonContacto);
				$observacionesRecogida = substr($mensajes[$i], $posObservacionesRecogidas - 1, $lonObservacionesRecogidas);
				$horaDesde = substr($mensajes[$i], $posHoraDesde - 1, $lonHoraDesde);
				$horaHasta = substr($mensajes[$i], $posHoraHasta - 1, $lonHoraHasta);
				$horaDesde2 = substr($mensajes[$i], $posHoraDesde2 - 1, $lonHoraDesde2);
				$horaHasta2 = substr($mensajes[$i], $posHoraHasta2 - 1, $lonHoraHasta2);
				$referencia = trim($referencia);
				$fecha = trim($fecha);
				$idCliente = trim($idCliente);
				$codigoDepartamento = trim($codigoDepartamento);
				$remitente = trim($remitente);
				$poblacionOrigen = trim($poblacionOrigen);
				$direccionOrigen = trim($direccionOrigen);
				$codigopostalOrigen = trim($codigopostalOrigen);
				$telefonoOrigen = trim($telefonoOrigen);
				$emailOrigen = trim($emailOrigen);
				$destinatario = trim($destinatario);
				$poblacionDestino = trim($poblacionDestino);
				$direccionDestino = trim($direccionDestino);
				$codigopostalDestino = trim($codigopostalDestino);
				$telefonoDestino = trim($telefonoDestino);
				$movilDestino = trim($movilDestino);
				$emailDestino = trim($emailDestino);
				$observaciones = trim($observaciones);
				$servicio = trim($servicio);
				$peso = trim($peso);
				$bultos = trim($bultos);
				$rembolso = trim($rembolso);
				$portes = trim($portes);
				$sabado = trim($sabado);
				$retorno = trim($retorno);
				$albaranCliente = trim($albaranCliente);
				$avisoSMS = trim($avisoSMS);
				$avisoEmailDestino = trim($avisoEmailDestino);
				$avisoEmailOrigen = trim($avisoEmailOrigen);
				$paisDestino = trim($paisDestino);
				$paisOrigen = trim($paisOrigen);
				$contacto = trim($contacto);
				$observacionesRecogida = trim($observacionesRecogida);
				$horaDesde = trim($horaDesde);
				$horaHasta = trim($horaHasta);
				$horaDesde2 = trim($horaDesde2);
				$horaHasta2 = trim($horaHasta2);

				//CARGO LOS VALORES PREDETERMINADOS
				if (!empty($pos['preCliente'])) {
					$idCliente = $pos['preCliente'];
				}

				if (!empty($pos['preDestinatario'])) {
					$destinatario = $pos['preDestinatario'];
				}

				if (!empty($pos['prePoblacionDestino'])) {
					$poblacionDestino = $pos['prePoblacionDestino'];
				}

				if (!empty($pos['preDireccionDestino'])) {
					$direccionDestino = $pos['preDireccionDestino'];
				}

				if (!empty($pos['preCodigoPostalDestino'])) {
					$codigopostalDestino = $pos['preCodigoPostalDestino'];
				}

				if (!empty($pos['preTelefonoDestino'])) {
					$telefonoDestino = $pos['preTelefonoDestino'];
				}

				if (!empty($pos['preServicio'])) {
					$servicio = $pos['preServicio'];
				}

				if ($pos['preBultos'] != "0") {
					$bultos = $pos['preBultos'];
				}

				if ($pos['prePeso'] != "0") {
					$peso = $pos['prePeso'];
				}

				if (!empty($pos['preObservaciones'])) {
					$observaciones = $observaciones . $pos['preObservaciones'];
				}

				if (!empty($pos['preObservaciones2'])) {
					$observaciones = $observaciones . $pos['preObservaciones2'];
				}

				if (!empty($pos['preObservaciones3'])) {
					$observaciones = $observaciones . $pos['preObservaciones3'];
				}

				if (!empty($pos['preObservaciones4'])) {
					$observaciones = $observaciones . $pos['preObservaciones4'];
				}

				//INDICO EL VALOR PREDETERMINADO A LAS VARIABLES VACIAS CON VALORES PREDETERMINADOS
				if (empty($rembolso)) {
					$rembolso = "0";
				}

				if (empty($portes)) {
					$portes = "P";
				}

				if (empty($sabado)) {
					$sabado = "N";
				}

				if (empty($retorno)) {
					$retorno = "N";
				}

				if (empty($albaranCliente)) {
					$albaranCliente = "N";
				}

				if (empty($avisoSMS)) {
					$avisoSMS = "N";
				}

				if (empty($avisoEmailDestino)) {
					$avisoEmailDestino = "N";
				}

				if (empty($avisoEmailOrigen)) {
					$avisoEmailOrigen = "N";
				}

				if (empty($paisDestino)) {
					$paisDestino = "ESPAÑA";
				}

				if (empty($paisOrigen)) {
					$paisOrigen = "ESPAÑA";
				}

				//si en la plantilla no indica la fecha capturo la fecha actual, sino la cojo del fichero
				if (empty($fecha)) {
					$fechaBD = date("Y/m/d");
				} else {
					$dia = substr($fecha, $posDia - 1, $lonDia);
					$mes = substr($fecha, $posMes - 1, $lonMes);
					$ano = substr($fecha, $posAno - 1, $lonAno);

					if (strlen($dia) == 1) {
						$dia = "0" . $dia;
					}

					if (strlen($mes) == 1) {
						$mes = "0" . $mes;
					}

					if (strlen($ano) == 2) {
						$ano = "20" . $ano;
					}
					$fechaBD = $ano . "/" . $mes . "/" . $dia;
				}


				$direccionDestino = str_replace("'", " ", $direccionDestino);
				$poblacionDestino = str_replace("'", " ", $poblacionDestino);
				$poblacionOrigen = str_replace("'", " ", $poblacionOrigen);
				$direccionOrigen = str_replace("'", " ", $direccionOrigen);

				//Reemplazamos el caracter ; para que cuando venga informado de GLS no rompa el fichero.
				$remitente = str_replace(";", "-", $remitente);
				$direccionOrigen = str_replace(";", "-", $direccionOrigen);
				$destinatario = str_replace(";", "-", $destinatario);
				$direccionDestino = str_replace(";", "-", $direccionDestino);
				$observacionesRecogida = str_replace(";", "-", $observacionesRecogida);
				$observacionesEnvio = str_replace(";", "-", $observacionesEnvio);
				$referencia = str_replace(";", "-", $referencia);
				$emailDestino = str_replace(";", "-", $emailDestino);

				$resultado = comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $paisDestino, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $i, $idPlantilla, $contacto, $observacionesRecogida, $horaDesde, $horaHasta, $horaDesde2, $horaHasta2, $paisOrigen);

				$totalAlbaranes = $totalAlbaranes + 1;

				if ($resultado == true) {
					$numeroExito = $numeroExito + 1;
				}
			}
		}
	}
} else if ($tipoPlantilla = "Excel") {
	$consulta = "SELECT posFecha, posReferencia, posCliente, posDepartamento, posRemitente, posPoblacionOrigen, posDireccionOrigen, posCodigoPostalOrigen, posTelefonoOrigen posTelefonoOrigen, posDestinatario, posDestinatario2, posDireccionDestino, posDireccionDestino2, posPoblacionDestino, posCodigoPostalDestino, posTelefonoDestino, posObservaciones, posObservaciones2, posObservaciones3, posObservaciones4, posEmail, posEmailDestino, posMovilDestino, posServicio, posPeso, posBultos, posRembolso, posPortesDebidos, posSabado, posRetorno, posAlbaranCliente, preDestinatario, prePoblacionDestino, preDireccionDestino, preCodigoPostalDestino, preTelefonoDestino, preServicio, prePeso, preBultos, preCliente, preObservaciones, preObservaciones2, preObservaciones3, preObservaciones4, posAvisoSMS, posAvisoEmailDestino, posAvisoEmailOrigen, posPais, corPeso, corRembolso, hojaExcel, filaInicio, solo1Registro, indicadorReembolso, contieneReembolso, posContacto, posObservacionesRecogida, posHoraDesde, posHoraHasta, posHoraDesde2, posHoraHasta2, posPaisOrigen FROM plantillasexcelrecogidas WHERE idPlantillaExcel='$idPlantilla'";
	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$posFecha = $pos[0];
		$posReferencia = $pos[1];
		$posCliente = $pos[2];
		$posDepartamento = $pos[3];
		$posRemitente = $pos[4];
		$posPoblacionOrigen = $pos[5];
		$posDireccionOrigen = $pos[6];
		$posCodigoPostalOrigen = $pos[7];
		$posTelefonoOrigen = $pos[8];
		$posDestinatario = $pos[9];
		$posDestinatario2 = $pos[10];
		$posDireccionDestino = $pos[11];
		$posDireccionDestino2 = $pos[12];
		$posPoblacionDestino = $pos[13];
		$posCodigoPostalDestino = $pos[14];
		$posTelefonoDestino = $pos[15];
		$posObservaciones = $pos[16];
		$posObservaciones2 = $pos[17];
		$posObservaciones3 = $pos[18];
		$posObservaciones4 = $pos[19];
		$posEmail = $pos[20];
		$posEmailDestino = $pos[21];
		$posMovilDestino = $pos[22];
		$posServicio = $pos[23];
		$posPeso = $pos[24];
		$posBultos = $pos[25];
		$posRembolso = $pos[26];
		$posPortesDebidos = $pos[27];
		$posSabado = $pos[28];
		$posRetorno = $pos[29];
		$posAlbaranCliente = $pos[30];
		$preDestinatario = $pos[31];
		$prePoblacionDestino = $pos[32];
		$preDireccionDestino = $pos[33];
		$preCodigoPostalDestino = $pos[34];
		$preTelefonoDestino = $pos[35];
		$preServicio = $pos[36];
		$prePeso = $pos[37];
		$preBultos = $pos[38];
		$preCliente = $pos[39];
		$preObservaciones = $pos[40];
		$preObservaciones2 = $pos[41];
		$preObservaciones3 = $pos[42];
		$preObservaciones4 = $pos[43];
		$posAvisoSMS = $pos[44];
		$posAvisoEmailDestino = $pos[45];
		$posAvisoEmailOrigen = $pos[46];
		$posPais = $pos[47];
		$corPeso = $pos[48];
		$corRembolso = $pos[49];
		$hojaExcel = $pos[50];
		$filaInicio = $pos[51];
		$solo1Registro = $pos[52];
		$indicadorReembolso = $pos[53];
		$contieneReembolsoSi = $pos[54];
		$posContacto = $pos[55];
		$posObservacionesRecogida = $pos[56];
		$posHoraDesde = $pos[57];
		$posHoraHasta = $pos[58];
		$posHoraDesde2 = $pos[59];
		$posHoraHasta2 = $pos[60];
		$posPaisOrigen = $pos[61];

		//RESTO UNO A TODAS LAS POSICIONES YA QUE EN PHP EMPIEZO DESDE 0, EN LA BASE DE DATOS DESDE 1
		$posFecha = $posFecha - 1;
		$posReferencia = $posReferencia - 1;
		$posCliente = $posCliente - 1;
		$posDepartamento = $posDepartamento - 1;
		$posRemitente = $posRemitente - 1;
		$posPoblacionOrigen = $posPoblacionOrigen - 1;
		$posDireccionOrigen = $posDireccionOrigen - 1;
		$posCodigoPostalOrigen = $posCodigoPostalOrigen - 1;
		$posTelefonoOrigen = $posTelefonoOrigen - 1;
		$posDestinatario = $posDestinatario - 1;
		$posDestinatario2 = $posDestinatario2 - 1;
		$posDireccionDestino = $posDireccionDestino - 1;
		$posDireccionDestino2 = $posDireccionDestino2 - 1;
		$posPoblacionDestino = $posPoblacionDestino - 1;
		$posCodigoPostalDestino = $posCodigoPostalDestino - 1;
		$posTelefonoDestino = $posTelefonoDestino - 1;
		$posObservaciones = $posObservaciones - 1;
		$posObservaciones2 = $posObservaciones2 - 1;
		$posObservaciones3 = $posObservaciones3 - 1;
		$posObservaciones4 = $posObservaciones4 - 1;
		$posEmail = $posEmail - 1;
		$posEmailDestino = $posEmailDestino - 1;
		$posMovilDestino = $posMovilDestino - 1;
		$posServicio = $posServicio - 1;
		$posPeso = $posPeso - 1;
		$posBultos = $posBultos - 1;
		$posRembolso = $posRembolso - 1;
		$posPortesDebidos = $posPortesDebidos - 1;
		$posSabado = $posSabado - 1;
		$posRetorno = $posRetorno - 1;
		$posAlbaranCliente = $posAlbaranCliente - 1;
		$posAvisoSMS = $posAvisoSMS - 1;
		$posAvisoEmailDestino = $posAvisoEmailDestino - 1;
		$posAvisoEmailOrigen = $posAvisoEmailOrigen - 1;
		$posPais = $posPais - 1;
		$corPeso = $pos[48];
		$corRembolso = $pos[49];
		$hojaExcel = $pos[50];
		$filaInicio = $pos[51];
		$solo1Registro = $pos[52];
		$indicadorReembolso = $indicadorReembolso - 1;
		$contieneReembolsoSi = $pos[54];
		$posContacto = $posContacto - 1;
		$posObservacionesRecogida = $posObservacionesRecogida - 1;
		$posHoraDesde = $posHoraDesde - 1;
		$posHoraHasta = $posHoraHasta - 1;
		$posHoraDesde2 = $posHoraDesde2 - 1;
		$posHoraHasta2 = $posHoraHasta2 - 1;
		$posPaisOrigen = $posPaisOrigen - 1;


		//TODOS LOS CAMPOS PARA UN ALBARAN NUEVO
		$referencia = "";

		$idCliente = "";
		$codigoDepartamento = "";
		$remitente = "";
		$poblacionOrigen = "";
		$direccionOrigen = "";
		$codigopostalOrigen = "";
		$telefonoOrigen = "";
		$emailOrigen = "";

		$destinatario = "";
		$poblacionDestino = "";
		$direccionDestino = "";
		$codigopostalDestino = "";
		$telefonoDestino = "";
		$movilDestino = "";
		$emailDestino = "";

		$servicio = "";
		$peso = "";
		$bultos = "";
		$observaciones = "";
		$observacionesRecogida = "";
		$contacto = "";

		$rembolso = "";
		$portes = "";

		$retorno = "";
		$sabado = "";
		$albaranCliente = "";

		$avisoSMS = "";
		$avisoEmailDestino = "";
		$avisoEmailOrigen = "";

		$contieneRembolso = "";

		$horaDesde = "";
		$horaHasta = "";
		$horaDesde2 = "";
		$horaHasta2 = "";

		$paisDestino = "";
		$paisOrigen = "";


		//CARGO LA LIBRERIA
		require_once 'Classes/PHPExcel/IOFactory.php';
		$objPHPExcel = PHPExcel_IOFactory::load('../myImpackta/ficherosImportacion/R' . $cliente . '.xls');


		//recorro todas las hojas del excel
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
			$worksheetTitle     = $worksheet->getTitle();
			$highestRow         = $worksheet->getHighestRow(); // e.g. 10
			$highestColumn      = $worksheet->getHighestColumn(); // e.g 'F'
			$highestColumnIndex = PHPExcel_Cell::columnIndexFromString($highestColumn);
			$nrColumns = ord($highestColumn) - 64;

			//compruebo que la hoja sea la que contiene los envios
			if ($worksheetTitle == $hojaExcel) {
				//recorro fila a fila
				for ($row = $filaInicio; $row <= $highestRow; ++$row) {
					//recorro las columnas
					for ($col = 0; $col < $highestColumnIndex; ++$col) {
						$cell = $worksheet->getCellByColumnAndRow($col, $row);
						$val = $cell->getValue();



						if ($posFecha == $col)
							$fechaBD = $val;
						elseif ($posReferencia == $col)
							$referencia = $val;
						elseif ($posCliente == $col)
							$idCliente = $val;
						elseif ($posDepartamento == $col)
							$codigoDepartamento = $val;
						elseif ($posRemitente == $col)
							$remitente = $val;
						elseif ($posPoblacionOrigen == $col)
							$poblacionOrigen = $val;
						elseif ($posDireccionOrigen == $col)
							$direccionOrigen = $val;
						elseif ($posCodigoPostalOrigen == $col)
							$codigopostalOrigen = $val;
						elseif ($posTelefonoOrigen == $col)
							$telefonoOrigen = $val;
						elseif ($posDestinatario == $col)
							$destinatario = $val;
						elseif ($posDestinatario2 == $col)
							$destinatario = $destinatario . " " . $val;
						elseif ($posDireccionDestino == $col)
							$direccionDestino = $val;
						elseif ($posDireccionDestino2 == $col)
							$direccionDestino = $direccionDestino . " " . $val;
						elseif ($posPoblacionDestino == $col)
							$poblacionDestino = $val;
						elseif ($posCodigoPostalDestino == $col)
							$codigopostalDestino = $val;
						elseif ($posTelefonoDestino == $col)
							$telefonoDestino = $val;
						elseif ($posObservaciones == $col)
							$observaciones = $val;
						elseif ($posObservaciones2 == $col)
							$observaciones = $observaciones . " " . $val;
						elseif ($posObservaciones3 == $col)
							$observaciones = $observaciones . " " . $val;
						elseif ($posObservaciones4 == $col)
							$observaciones = $observaciones . " " . $val;
						elseif ($posEmail == $col)
							$emailOrigen = $val;
						elseif ($posEmailDestino == $col)
							$emailDestino = $val;
						elseif ($posMovilDestino == $col)
							$movilDestino = $val;
						elseif ($posServicio == $col)
							$servicio = $val;
						elseif ($posPeso == $col)
							$peso = $val;
						elseif ($posBultos == $col)
							$bultos = $val;
						elseif ($posRembolso == $col)
							$rembolso = $val;
						elseif ($posPortesDebidos == $col)
							$portes = $val;
						elseif ($posSabado == $col)
							$sabado = $val;
						elseif ($posRetorno == $col)
							$retorno = $val;
						elseif ($posAlbaranCliente == $col)
							$albaranCliente = $val;
						elseif ($posAvisoSMS == $col)
							$avisoSMS = $val;
						elseif ($posAvisoEmailDestino == $col)
							$avisoEmailDestino = $val;
						elseif ($posAvisoEmailOrigen == $col)
							$avisoEmailOrigen = $val;
						elseif ($posPais == $col)
							$paisDestino = $val;
						elseif ($posContacto == $col)
							$contacto = $val;
						elseif ($posObservacionesRecogida == $col)
							$observacionesRecogida = $val;
						elseif ($posHoraDesde == $col)
							$horaDesde = $val;
						elseif ($posHoraHasta == $col)
							$horaHasta = $val;
						elseif ($posHoraDesde2 == $col)
							$horaDesde2 = $val;
						elseif ($posHoraHasta2 == $col)
							$horaHasta2 = $val;
						elseif ($posPaisOrigen == $col)
							$paisOrigen = $val;



						//CARGO LOS VALORES PREDETERMINADOS
						if (!empty($preCliente))
							$idCliente = $preCliente;

						if (!empty($preDestinatario))
							$destinatario = $preDestinatario;

						if (!empty($prePoblacionDestino))
							$poblacionDestino = $prePoblacionDestino;

						if (!empty($preDireccionDestino))
							$direccionDestino = $preDireccionDestino;

						if (!empty($preCodigoPostalDestino))
							$codigopostalDestino = $preCodigoPostalDestino;

						if (!empty($preTelefonoDestino))
							$telefonoDestino = $preTelefonoDestino;

						if (!empty($preServicio))
							$servicio = $preServicio;


						if ($preBultos != "0")
							$bultos = $pos['preBultos'];

						if ($prePeso != "0")
							$peso = $pos['prePeso'];

						if (!empty($preObservaciones))
							$observaciones = $observaciones . $preObservaciones;

						if (!empty($preObservaciones2))
							$observaciones = $observaciones . $preObservaciones2;

						if (!empty($preObservaciones3))
							$observaciones = $observaciones . $preObservaciones3;

						if (!empty($preObservaciones4))
							$observaciones = $observaciones . $preObservaciones4;


						//INDICO EL VALOR PREDETERMINADO A LAS VARIABLES VACIAS CON VALORES PREDETERMINADOS
						if (empty($rembolso))
							$rembolso = "0";

						if (empty($portes))
							$portes = "P";

						if (empty($sabado))
							$sabado = "N";

						if (empty($retorno))
							$retorno = "N";

						if (empty($albaranCliente))
							$albaranCliente = "N";

						if (empty($avisoSMS))
							$avisoSMS = "N";

						if (empty($avisoEmailDestino))
							$avisoEmailDestino = "N";

						if (empty($avisoEmailOrigen))
							$avisoEmailOrigen = "N";


						if (empty($paisDestino))
							$paisDestino = "ESPAÑA";


						if (empty($paisOrigen))
							$paisOrigen = "ESPAÑA";


						//SI LA FECHA ESTA VACIA INDICO LA FECHA ACTUAL
						if (empty($fechaBD))
							$fechaBD = date("Y/m/d");
					}



					$direccionDestino = str_replace("'", " ", $direccionDestino);
					$poblacionDestino = str_replace("'", " ", $poblacionDestino);
					$poblacionOrigen = str_replace("'", " ", $poblacionOrigen);
					$direccionOrigen = str_replace("'", " ", $direccionOrigen);

					//Reemplazamos el caracter ; para que cuando venga informado de GLS no rompa el fichero.
					$remitente = str_replace(";", "-", $remitente);
					$direccionOrigen = str_replace(";", "-", $direccionOrigen);
					$destinatario = str_replace(";", "-", $destinatario);
					$direccionDestino = str_replace(";", "-", $direccionDestino);
					$observacionesRecogida = str_replace(";", "-", $observacionesRecogida);
					//$observacionesEnvio = str_replace(";", "-", $observacionesEnvio);
					$referencia = str_replace(";", "-", $referencia);
					$emailDestino = str_replace(";", "-", $emailDestino);

					$resultado = comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $paisDestino, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $row, $idPlantilla, $contacto, $observacionesRecogida, $horaDesde, $horaHasta, $horaDesde2, $horaHasta2, $paisOrigen);

					$totalAlbaranes = $totalAlbaranes + 1;

					if ($resultado == true)
						$numeroExito = $numeroExito + 1;

					if ($solo1Registro == "S")
						$col = $highestColumnIndex;
				}
			}
		}
	}
}


if ($tipoPlantilla == "Texto")
	unlink('../myImpackta/ficherosImportacion/R' . $cliente . '.txt');
else if ($tipoPlantilla = "Excel")
	unlink('../myImpackta/ficherosImportacion/R' . $cliente . '.xls');


array_push($respuesta, $totalAlbaranes);
array_push($respuesta, $numeroExito);

echo json_encode($respuesta);














/************************************************
 *			COMPROBACION LINEA
 *************************************************/

function comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $paisDestino, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $linea, $idPlantilla, $contacto, $observacionesRecogida, $horaDesde, $horaHasta, $horaDesde2, $horaHasta2, $paisOrigen)
{
	//include('connect.php');

	if ($_SESSION["idUsuario"] == false) {
		header("Location: index.php");
	}

	include 'global.php';
	if (!isset($_SESSION["codigo"])) {
		$link = new mysqli($ip, $user, $pass, $bbdd);
		$link->set_charset("utf8");
	} else {
		if ($_SESSION['demo'] == "true" || $_SESSION['demo'] == true) {
			$link = new mysqli($ip_demo, $user_demo, $pass_demo, $bbdd_demo, $port_demo);
			$link->set_charset("utf8");
		} else {
			$link = new mysqli($ip, $user, $pass, $bbdd);
			$link->set_charset("utf8");
		}
	}

	$idCliente = $_SESSION["idCliente"];
	$nombreUsuario = $_SESSION["nombreUsuario"];
	$idUsuario = $_SESSION["idUsuario"];
	$importado = true;
	$falloAlbaran = "";
	$idEmpresa = "";
	$idPoblacion = "";
	$aDestino = "";
	$aOrigen = "";
	$zonaOrigen = "";
	$zonaDestino = "";
	$kilometrosOrigen = "";
	$kilometrosDestino = "";
	$internacional = false;
	$ruta = "";

	if ($paisOrigen == "REINO UNIDO") {
		$importado = false;
		$falloAlbaran = $falloAlbaran . "No se pueden emitir recogidas desde UK<br/>";
	}

	//SI EL ENVIO ES ESPAÑA - ESPAÑA ENRUTO
	if (($paisOrigen == "ESPAÑA" && ($paisDestino == "PORTUGAL" || $paisDestino == "ANDORRA" || $paisDestino == "ESPAÑA")) || ($paisOrigen == "PORTUGAL" && $paisDestino == "ESPAÑA") || ($paisOrigen == "ANDORRA" && $paisDestino == "ESPAÑA")) {
		$internacional = false;
	} else {
		$internacional = true;
	}

	//cambio todos las comillas simples por dobles para poder hacer las consultas correctamente al mysql
	$destinatario = str_replace("'", "''", $destinatario);
	$direccionDestino = str_replace("'", "''", $direccionDestino);
	$poblacionDestino = str_replace("'", "''", $poblacionDestino);
	$observacionesRecogida = str_replace("'", "''", $observacionesRecogida);
	$contacto = str_replace("'", "''", $contacto);

	//compruebo que el cliente exista Y A QUE EMPRESA PERTENECE
	$consulta = "SELECT idEmpresa FROM clientes WHERE idCliente='$idCliente'";
	$result = mysqli_query($link, $consulta);
	if ($pos2 = mysqli_fetch_array($result)) {
		$idEmpresa = $pos2['idEmpresa'];
		//SI INDICA UN DEPARTAMENTO COMPRUEBO QUE EXISTA
		if (!empty($codigoDepartamento)) {
			$consulta = "SELECT codigo FROM departamentos WHERE codigo='$codigoDepartamento' AND idCliente='$idCliente'";
			$result = mysqli_query($link, $consulta);
			if ($pos = mysqli_fetch_array($result)) {
			} else {
				//EL DEPARTAMENTO NO EXISTE
				$importado = false;
				$falloAlbaran = $falloAlbaran . "El departamento: $codigoDepartamento no existe ";
			}
		}
	} else {
		//si no existe le indico el cliente que tiene la sesion abierta
		$idClienteNew = $sesion->get("idCliente");
		$importado = false;
		$falloAlbaran = $falloAlbaran . "Cliente inexistente: $idCliente automaticamente se ha asignado al cliente: $idClienteNew ";
		$idCliente = $idClienteNew;
		$idEmpresa = $sesion->get("idEmpresa");
	}

	//compruebo si la fecha del envio es sabado o domingo
	$diaSemana = date('N', strtotime($fechaBD));

	if ($diaSemana == 6 || $diaSemana == 7) {
		$falloAlbaran = $falloAlbaran . "No puede grabar recogidas con fecha Sabado o Domingo ";
		$importado = false;
	}

	//compruebo si el cliente tiene un mapeo en el tipo de servicio
	$consulta = "SELECT idServicio FROM plantillasservicio WHERE codigo='$servicio' AND idPlantilla='$idPlantilla'";
	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$servicio = $pos['idServicio'];
	}

	if ($internacional == false) {
		//compruebo que el tipo de servicio sea correcto y el cliente lo tenga activo
		$consulta = "SELECT idServicio FROM clientesserviciosrecogidas WHERE idServicio='$servicio' AND idCliente='$idCliente'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
		} else {
			$falloAlbaran = $falloAlbaran . "Tipo de Servicio inexistente: $servicio ";
			$importado = false;
		}
	} else {
		//compruebo que el tipo de servicio sea de un tipo de servicio internacional y capturo la ruta de ese servicio
		$consulta = "SELECT idRuta FROM serviciosinternacional WHERE idServicio='$servicio'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$ruta = $pos[0];
		} else {
			$falloAlbaran = $falloAlbaran . "Tipo de Servicio internacional inexistente: $servicio ";
			$importado = false;
			$ruta = "6";
		}
	}

	//compruebo que los bultos sean numericos
	if (is_numeric($bultos) == false) {
		$falloAlbaran = $falloAlbaran . "El campo bultos debe ser numerico: $bultos ";
		$importado = false;
	} else {
		if ($bultos == 0) {
			$falloAlbaran = $falloAlbaran . "La recogida debe tener minimo 1 bulto ";
			$importado = false;
		}

		if ($internacional == true && $bultos > 1) {
			$falloAlbaran = $falloAlbaran . "Las recogidas internacionales son monoboulto";
			$importado = false;
		}
	}

	//CAMBIO LAS COMAS POR PUNTOS EN EL PESO Y EL IMPORTE DE REEMBOLSO
	$rembolso = str_replace(",", ".", $rembolso);
	$peso = str_replace(",", ".", $peso);

	//COMRPEUBO QUE EL PESO SEA NUMERICO
	if (is_numeric($peso) == false) {
		$falloAlbaran = $falloAlbaran . "El campo peso debe ser numerico: $peso<br/>";
		$importado = false;
	} else {
		if ($peso == 0) {
			$peso = 1;
		}
	}

	//COMRPEUBO QUE EL REEMBOLSO SEA NUMERICO
	if (is_numeric($rembolso) == false) {
		$falloAlbaran = $falloAlbaran . "El campo reembolso debe ser numerico: $rembolso<br/>";
		$importado = false;
	} elseif (is_numeric($rembolso) == true && $internacional == true && $rembolso > 0) {
		$falloAlbaran = $falloAlbaran . "No puede realizar envios internacionales con reembolso<br/>";
		$importado = false;
	} else {
		//SI ES NUMERICO CAPTURO EL CORRECTOR PARA COREGIR EL IMPORTE
		$consulta = "SELECT corRembolso FROM plantillastextorecogidas WHERE idPlantillaTexto='$idPlantilla'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			if ($pos['corRembolso'] <> 0)
				$rembolso = $rembolso / $pos['corRembolso'];
		}
	}

	//compruebo que los portes sean P o D, si no es asi compruebo si tiene algun mapeo
	if ($portes != "P" && $portes != "D" && $internacional == false) {
		$consulta = "SELECT solucion FROM plantillasportes WHERE idPlantilla='$idPlantilla' AND codigo='$portes'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$portes = $pos['solucion'];
		} else {
			$falloAlbaran = $falloAlbaran . "No existe mapeo para el porte: $portes<br/>";
			$importado = false;
		}
	} else if ($portes == "D" && $internacional == true) {
		$falloAlbaran = $falloAlbaran . "No puede realizar envios internacionales a portes debidos<br/>";
		$importado = false;
	}

	//compruebo que la entrega sabado sea S o N
	if ($sabado != "S" && $sabado != "N") {
		$consulta = "SELECT solucion FROM plantillassabado WHERE idPlantilla='$idPlantilla' AND codigo='$sabado'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$sabado = $pos['solucion'];
		} else {
			$falloAlbaran = $falloAlbaran . "No existe mapeo para el sabado: $sabado<br/>";
			$importado = false;
		}
	}

	//compruebo que el retorno sea S o N
	if ($retorno != "S" && $retorno != "N" && $internacional == false) {
		$consulta = "SELECT solucion FROM plantillasretorno WHERE idPlantilla='$idPlantilla' AND codigo='$retorno'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$retorno = $pos['solucion'];
		} else {
			$falloAlbaran = $falloAlbaran . "No existe mapeo para el retorno: $retorno<br/>";
			$importado = false;
		}
	} else if ($retorno == "S" && $internacional == true) {
		$falloAlbaran = $falloAlbaran . "No puede realizar envios internaciones con retorno<br/>";
		$importado = false;
	}

	//compruebo que el albaran cliente sea S o N
	if ($albaranCliente != "S" && $albaranCliente != "N" && $internacional == false) {
		$consulta = "SELECT solucion FROM plantillasalbarancliente WHERE idPlantilla='$idPlantilla' AND codigo='$albaranCliente'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$albaranCliente = $pos['solucion'];
		} else {
			$falloAlbaran = $falloAlbaran . "No existe mapeo para el albaran cliente: $albaranCliente<br/>";
			$importado = false;
		}
	} else if ($albaranCliente == "S" && $internacional == true) {
		$falloAlbaran = $falloAlbaran . "No puede realizar envios internaciones con albaran cliente<br/>";
		$importado = false;
	}

	//compruebo si el cliente tiene mapeos de remitente
	$consulta = "SELECT remitente, direccion, poblacion, codigoPostal, telefono, email FROM plantillasremitentes WHERE idPlantilla='$idPlantilla' AND codigo='$remitente'";
	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$destinatario = $pos['remitente'];
		$direccionDestino = $pos['direccion'];
		$poblacionDestino = $pos['poblacion'];
		$codigopostalDestino = $pos['codigoPostal'];
		$telefonoDestino = $pos['telefono'];
		$emailDestino = $pos['email'];
	}

	//compruebo que aviso sms sea s o n
	if ($avisoSMS != "S" && $avisoSMS != "N" && $internacional == false) {
		$falloAlbaran = $falloAlbaran . "Aviso SMS solo permite S/N:  $avisoSMS<br/>";
		$importado = false;
	} else if ($avisoSMS == "S" && $internacional == true) {
		$falloAlbaran = $falloAlbaran . "No puede realizar envios internaciones con aviso SMS<br/>";
		$importado = false;
	}
	//compruebo que aviso a email de destino sea s o n
	if ($avisoEmailDestino != "S" && $avisoEmailDestino != "N") {
		$falloAlbaran = $falloAlbaran . "Aviso a email de destino solo permite S/N:  $avisoEmailDestino<br/>";
		$importado = false;
	}

	//compruebo que aviso a email de origen sea s o n
	if ($avisoEmailOrigen != "S" && $avisoEmailOrigen != "N") {
		$falloAlbaran = $falloAlbaran . "Aviso a email de origen solo permite S/N:  $avisoEmailOrigen<br/>";
		$importado = false;
	}

	//indico que haya indicado un destinatario
	if (empty($destinatario)) {
		$falloAlbaran = $falloAlbaran . "Debe indicar un destinatario<br/>";
		$importado = false;
	}

	//compruebo que haya indicado una direccion de destino
	if (empty($direccionDestino)) {
		$falloAlbaran = $falloAlbaran . "Debe indicar una direccion de destino<br/>";
		$importado = false;
	}

	//indico que haya indicado un remitente
	if (empty($remitente)) {
		$falloAlbaran = $falloAlbaran . "Debe indicar un remitente<br/>";
		$importado = false;
	}

	//compruebo que haya indicado una direccion de destino
	if (empty($direccionOrigen)) {
		$falloAlbaran = $falloAlbaran . "Debe indicar una dirección de origen<br/>";
		$importado = false;
	}

	if (empty($telefonoOrigen) && $internacional == true) {
		$falloAlbaran = $falloAlbaran . "Debe indicar una telefono de origen para recogidas internacionales<br/>";
		$importado = false;
	}

	if (empty($movilDestino) && $internacional == true) {
		$falloAlbaran = $falloAlbaran . "Debe indicar una movil de destino para recogidas internacionales<br/>";
		$importado = false;
	}

	if (empty($emailDestino) && $internacional == true) {
		$falloAlbaran = $falloAlbaran . "Debe indicar una email de destino para recogidas internacionales<br/>";
		$importado = false;
	}

	$idProvincia = "";

	if ($internacional == false) {
		//CAPTURO LA ID DE LA POBLACION A TRAVES DEL CODIGO POSTAL INDICADO
		$consulta = "SELECT COUNT(*), idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalOrigen'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			//si solo me devuelve una poblacion ya tengo los datos correctos
			if ($pos[0] == 1) {
				$idPoblacion = $pos['idPoblacion'];
				$poblacionOrigen = $pos['nombre'];
				$idProvincia = $pos['idProvincia'];
				$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
			} else {
				//si tiene una poblacion introducida compruebo si gracias a esta puedo llegar a encontrar la poblacion de destino
				if (!empty($poblacionOrigen)) {
					//busco si con el cp introduco y la poblacion indicada coincide al 100% una poblacion en la bd
					$consulta = "SELECT idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalOrigen' AND nombre='$poblacionOrigen'";
					$result = mysqli_query($link, $consulta);
					if ($pos = mysqli_fetch_array($result)) {
						$idPoblacion = $pos['idPoblacion'];
						$poblacionOrigen = $pos['nombre'];
						$idProvincia = $pos['idProvincia'];

						$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
					} else {
						//busco si por el nombre solo encuentra una coincidencia
						$consulta = "SELECT COUNT(*), idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalOrigen' AND nombre LIKE '%$poblacionOrigen%'";
						$result = mysqli_query($link, $consulta);
						if ($pos = mysqli_fetch_array($result)) {
							//si solo me devuelve una poblacion ya tengo los datos correctos
							if ($pos[0] == 1) {
								$idPoblacion = $pos['idPoblacion'];
								$poblacionOrigen = $pos['nombre'];
								$idProvincia = $pos['idProvincia'];

								$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
							} else {
								//divido el nombre de la poblacion en espacios
								$porcionesReco = explode(" ", $poblacionOrigen);
								$encontrada = false;

								//recorro las porciones de la poblacion para ver si encientro una coincidencia
								while ($encontrada = false && $i < count($porcionesReco) - 1) {
									//si la palabra es mayor a 3 caracteres hago la busqueda, sino ni lo intento
									if (strlen($porcionesReco[$i] > 3)) {
										$consulta = "SELECT COUNT(*), idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalOrigen' AND nombre LIKE '%$porcionesReco[$i]%'";
										$result = mysqli_query($link, $consulta);
										if ($pos = mysqli_fetch_array($result)) {
											if ($pos[0] == 1) {
												$idPoblacion = $pos['idPoblacion'];
												$poblacionOrigen = $pos['nombre'];
												$idProvincia = $pos['idProvincia'];
												$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
												$encontrada = true;
											}
										}
									}
									$i = $i + 1;
								}
							}
						}
					}
				}
			}
		}

		$ruta = $_SESSION['rutaPredeterminada'];
		$idDireccionHabitual = "0";

		//SI HA ENCONTRADO LA POBLACION CANALIZO LA RECOGIDA
		if (empty($idPoblacion)) {
			$falloAlbaran = $falloAlbaran . "Código Postal de origen Incorrecto: $codigopostalOrigen<br/>";
			$importado = false;
		} else {
			$consulta = "SELECT idRuta FROM recogidasenrutamientosglobales WHERE (idProvincia='$idProvincia' OR idPoblacion='$codigopostalOrigen' OR idServicio='$servicio') AND pesoDesde>='$peso' AND pesoHasta<='$peso' ORDER BY prioridad LIMIT 1";
			$result = mysqli_query($link, $consulta);
			if ($pos = mysqli_fetch_array($result)) {
				$ruta = $pos[0];
			} else {
				//compruebo si el cliente tiene una direccion habitual con los datos indicados
				$consulta = "SELECT idDireccionHabitual FROM direccioneshabituales WHERE destinatario='$remitente' AND direccion='$direccionOrigen' AND poblacion='$poblacionOrigen' AND codigoPostal='$codigopostalOrigen' AND pais='$paisOrigen'";
				$result = mysqli_query($link, $consulta);
				if ($pos = mysqli_fetch_array($result)) {
					$idDireccionHabitual = $pos[0];
				}

				$consulta = "SELECT idRuta FROM recogidasclientescanalizaciones WHERE (idProvincia='$idProvincia' OR idPoblacion='$codigopostalOrigen' OR idServicio='$servicio') AND pesoDesde>='$peso' AND pesoHasta<='$peso'";
				if ($idDireccionHabitual != "0")
					$consulta .= " AND direccionHabitual='$idDireccionHabitual'";

				if (!empty($referencia))
					$consulta .= " AND referencia='$referencia'";

				if (!empty($codigoDepartamento))
					$consulta .= " AND departamento='$codigoDepartamento'";

				$consulta .= " ORDER BY prioridad LIMIT 1";
				$result = mysqli_query($link, $consulta);
				if ($pos = mysqli_fetch_array($result)) {
					$ruta = $pos[0];
				} else {
					$consulta = "SELECT rutapreferidarecogida FROM clientes WHERE idCliente='$idCliente'";
					$result = mysqli_query($link, $consulta);
					if ($pos = mysqli_fetch_array($result)) {
						$ruta = $pos[0];
					} else {
						$consulta = "SELECT idRuta FROM recogidasenrutamientos WHERE (idProvincia='$idProvincia' OR idPoblacion='$codigopostalOrigen' OR idServicio='$servicio') AND pesoDesde>='$peso' AND pesoHasta<='$peso' ORDER BY prioridad LIMIT 1";
						$result = mysqli_query($link, $consulta);
						if ($pos = mysqli_fetch_array($result)) {
							$ruta = $pos[0];
						}
					}
				}
			}

			//capturo la agencia DE ORIGEN
			$consulta = "SELECT a.idAgencia, c.kms, c.idZona FROM canalizaciones c JOIN agencias a ON a.idAgencia=c.idAgencia WHERE c.idPoblacion='$idPoblacion' AND c.idRuta='$ruta'";
			$result = mysqli_query($link, $consulta);
			if ($pos = mysqli_fetch_array($result)) {
				$aOrigen = $pos[0];
				$kilometrosOrigen = $pos[1];
				$zonaOrigen = $pos[2];
			} else {
				$falloAlbaran = $falloAlbaran . "No se encuentra la agencia de origen para la población: $poblacionOrigen - $codigopostalOrigen<br/>";
				$importado = false;
			}
		}
	} else {
		$kilometrosOrigen = "0";
		$kilometrosDestino = "0";

		if ($ruta == "6") {
			$aOrigen = "INT6";
			$aDestino = "INT6";
		} else if ($ruta == '5') {
			$aOrigen = "MBXES";
			$aDestino = "MBXES";
		} else if ($ruta == '4') {
			$aOrigen = "PLWYS";
			$aDestino = "PLWYS";
		}
		$zonaOrigen = "INT";
		$zonaDestino = "INT";
	}

	if ($internacional == false) {
		$idPoblacion = "";

		//CAPTURO LA ID DE LA POBLACION A TRAVES DEL CODIGO POSTAL INDICADO
		$consulta = "SELECT COUNT(*), idPoblacion, nombre FROM poblaciones WHERE codigopostal='$codigopostalDestino'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			//si solo me devuelve una poblacion ya tengo los datos correctos
			if ($pos[0] == 1) {
				$idPoblacion = $pos['idPoblacion'];
				$poblacionDestino = $pos['nombre'];

				$poblacionDestino = str_replace("'", "''", $poblacionDestino);
			} else {
				//si tiene una poblacion introducida compruebo si gracias a esta puedo llegar a encontrar la poblacion de destino
				if (!empty($poblacionDestino)) {
					//busco si con el cp introduco y la poblacion indicada coincide al 100% una poblacion en la bd
					$consulta = "SELECT idPoblacion, nombre FROM poblaciones WHERE codigopostal='$codigopostalDestino' AND nombre='$poblacionDestino'";
					$result = mysqli_query($link, $consulta);
					if ($pos = mysqli_fetch_array($result)) {
						$idPoblacion = $pos['idPoblacion'];
						$poblacionDestino = $pos['nombre'];

						$poblacionDestino = str_replace("'", "''", $poblacionDestino);
					} else {
						//busco si por el nombre solo encuentra una coincidencia
						$consulta = "SELECT COUNT(*), idPoblacion, nombre FROM poblaciones WHERE codigopostal='$codigopostalDestino' AND nombre LIKE '%$poblacionDestino%'";
						$result = mysqli_query($link, $consulta);
						if ($pos = mysqli_fetch_array($result)) {
							//si solo me devuelve una poblacion ya tengo los datos correctos
							if ($pos[0] == 1) {
								$idPoblacion = $pos['idPoblacion'];
								$poblacionDestino = $pos['nombre'];

								$poblacionDestino = str_replace("'", "''", $poblacionDestino);
							} else {
								//divido el nombre de la poblacion en espacios
								$porciones = explode(" ", $poblacionDestino);
								$encontrada = false;

								//recorro las porciones de la poblacion para ver si encientro una coincidencia
								while ($encontrada = false && $i < count($porciones) - 1) {
									//si la palabra es mayor a 3 caracteres hago la busqueda, sino ni lo intento
									if (strlen($porciones[$i] > 3)) {
										$consulta = "SELECT COUNT(*), idPoblacion, nombre FROM poblaciones WHERE codigopostal='$codigopostalDestino' AND nombre LIKE '%$porciones[$i]%'";
										$result = mysqli_query($link, $consulta);
										if ($pos = mysqli_fetch_array($result)) {
											if ($pos[0] == 1) {
												$idPoblacion = $pos['idPoblacion'];
												$poblacionDestino = $pos['nombre'];

												$poblacionDestino = str_replace("'", "''", $poblacionDestino);

												$encontrada = true;
											}
										}
									}

									$i = $i + 1;
								}
							}
						}
					}
				}
			}
		}

		//SI HA ENCONTRADO LA POBLACION CANALIZO LA RECOGIDA
		if (empty($idPoblacion)) {
			$falloAlbaran = $falloAlbaran . "Código Postal de destino Incorrecto: $codigopostalDestino<br/>";
			$importado = false;
		} else {
			//capturo la agencia DE DESTINO
			$consulta = "SELECT a.idAgencia, c.kms, c.idZona FROM canalizaciones c JOIN agencias a ON a.idAgencia=c.idAgencia WHERE c.idPoblacion='$idPoblacion' AND c.idRuta='$ruta'";
			$result = mysqli_query($link, $consulta);
			if ($pos = mysqli_fetch_array($result)) {
				$aDestino = $pos[0];
				$kilometrosDestino = $pos[1];
				$zonaDestino = $pos[2];
			} else {
				$falloAlbaran = $falloAlbaran . "No se encuentra la agencia de destino para la población: $poblacionDestino - $codigopostalDestino<br/>";
				$importado = false;
			}
		}
	}

	$consulta = 'SELECT DATE_FORMAT(NOW(), "%H"), DATE_FORMAT(NOW(), "%i"), DATE_FORMAT(NOW(), "%e"), DATE_FORMAT(NOW(), "%c"), DATE_FORMAT(NOW(), "%Y")';
	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$horaActual = $pos[0];
		$minutoActual = $pos[1];
		$diaActual = $pos[2];
		$mesActual = $pos[3];
		$anoActual = $pos[4];
	} else {
		$diaActual = date("d");
		$mesActual = date("m");
		$anoActual = date("Y");
		$horaActual = date("G");
		$horaActual = $horaActual + 2;
		$minutoActual = date("i");
	}

	$fechaT = explode("/", $fechaBD);
	$horaActual = (int)$horaActual;
	$minutoActual = (int)$minutoActual;

	//COMPRUEBO QUE LA RECOGIDA NO SEA PARA DIAS ANTERIORES AL ACTUAL, SI ES PARA HOY COMPRUEBO QUE NO SEA PARA HORAS ANTERIORES A LA ACTUAL
	if (($anoActual > $fechaT[0]) || ($anoActual == $fechaT[0] && $mesActual > $fechaT[1]) || ($anoActual == $fechaT[0] && $mesActual == $fechaT[1] && $diaActual > $fechaT[2])) {
		$falloAlbaran = $falloAlbaran . "No puede grabar recogidas con fechas anteriores a la actual: $fechaBD<br/>";
		$importado = false;
	} else {
		//COMPRUEBO EL FORMATO DE LAS HORAS
		$horaDesdeT = explode(":", $horaDesde);
		$horaHastaT = explode(":", $horaHasta);
		$horaDesde2T = explode(":", $horaDesde2);
		$horaHasta2T = explode(":", $horaHasta2);

		if (count($horaDesdeT) != 2) {
			$falloAlbaran = $falloAlbaran . "El formato de la hora desde es incorrecto: $horaDesde<br/>";
			$importado = false;
		} else {
			if (is_numeric($horaDesdeT[0]) && is_numeric($horaDesdeT[1])) {
				if (strlen($horaDesdeT[0]) == 1) {
					$horaDesdeT[0] = "0" . $horaDesdeT[0];
				}

				if (strlen($horaDesdeT[1]) == 1) {
					$horaDesdeT[1] = "0" . $horaDesdeT[1];
				}
				$horaDesde = $horaDesdeT[0] . ":" . $horaDesdeT[1];

				//compruebo que la hora no sea anterior a la actual, si es para hacer una recogida hoy
				if ($diaActual == $fechaT[2] && (($horaActual > $horaDesdeT[0]) || ($horaActual == $horaDesdeT[0] && $minutoActual > $horaDesdeT[1]))) {
					$falloAlbaran = $falloAlbaran . "No puede solicitar una recogida con una hora inferior a la actual: $horaDesde<br/>";
					$importado = false;
				}
			} else {
				$falloAlbaran = $falloAlbaran . "El formato de la hora desde es incorrecto: $horaDesde<br/>";
				$importado = false;
			}
		}

		if (count($horaHastaT) != 2) {
			$falloAlbaran = $falloAlbaran . "El formato de la hora hasta es incorrecto: $horaHasta<br/>";
			$importado = false;
		} else {
			if (is_numeric($horaHastaT[0]) && is_numeric($horaHastaT[1])) {
				if (strlen($horaHastaT[0]) == 1) {
					$horaHastaT[0] = "0" . $horaHastaT[0];
				}

				if (strlen($horaHastaT[1]) == 1) {
					$horaHastaT[1] = "0" . $horaHastaT[1];
				}

				$horaHasta = $horaHastaT[0] . ":" . $horaHastaT[1];

				//compruebo que la hora no sea superior a la actual
				if (($horaHastaT[0] > 19) || ($horaHastaT[0] == 19 && $horaHastaT[1] > 1)) {
					$falloAlbaran = $falloAlbaran . "No puede solicitar una recogida con horario superior a las 19:00: $horaDesde<br/>";
					$importado = false;
				}
			} else {
				$falloAlbaran = $falloAlbaran . "El formato de la hora hasta es incorrecto: $horaDesde<br/>";
				$importado = false;
			}
		}

		if (count($horaDesde2T) != 2)
			$horaDesde2 = "";

		if (count($horaHasta2T) != 2)
			$horaHasta2 = "";

		//SI NO HA HABIDO PROBLEMAS CON LAS HORA COMPRUEBO QUE HAYA UN MARGEN DE 2 HORAS
		if ($importado == true) {
			$diferencia = 0;
			$desde = ($horaDesdeT[0] * 60) + $horaDesdeT[1];
			$hasta = ($horaHastaT[0] * 60) + $horaHastaT[1];
			$diferencia = ($hasta - $desde) / 60;

			if ($diferencia < 2) {
				$falloAlbaran = $falloAlbaran . "Debe dejar un margen de 2 horas: $horaDesde a $horaHasta<br/>";
				$importado = false;
			}
		}
	}

	$peso = str_replace(",", ".", $peso);
	$rembolso = str_replace(",", ".", $rembolso);

	if ($corPeso != 0)
		$peso = $peso / $corPeso;

	if ($corRembolso != 0)
		$rembolso = $rembolso / $corRembolso;

	$remitente = str_replace("'", "''", $remitente);
	$direccionOrigen = str_replace("'", "''", $direccionOrigen);
	$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
	$observaciones = str_replace("'", "''", $observaciones);

	//si el servicio tiene un limite de peso lo capturo
	$consulta = "SELECT maxKgEnruta FROM servicios WHERE idServicio='$servicio' AND maxKg<'$peso' AND maxKgEnruta is not NULL";
	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$servicio = $pos['maxKgEnruta'];
	}

	//COMPRUEBO SI EL CLIENTE TIENE UNA CANALIZACION ESPECIAL POR DESTINATARIO
	//$consulta = "SELECT era.idAgencia, ccr.idPoblacion FROM clientescanalizacionesrecogidas ccr JOIN empresasrutasagencias era ON ccr.idEmpresa=era.idEmpresa WHERE ccr.idCliente='$idCliente' AND ccr.destinatario LIKE '%$destinatario%' AND era.idRuta='$ruta'";
	$consulta = "SELECT era.idAgencia, ccr.idPoblacion FROM clientescanalizacionesrecogidas ccr JOIN empresasrutasagencias era ON ccr.idEmpresa=era.idEmpresa WHERE ccr.idCliente='$idCliente' AND '$destinatario' LIKE concat('%',ccr.destinatario, '%') AND era.idRuta='$ruta'";

	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$agencia = $pos[0];
		$idPoblacion = $pos[1];

		$consulta = "SELECT idPoblacion FROM poblaciones WHERE codigoPostal='$codigopostalDestino' AND idPoblacion='$idPoblacion'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$aDestino = $agencia;
		}
	}

	if ($importado == true) {
		$consulta = "INSERT INTO recogidas(idEmpresa, referencia, fecha, fechaSolicitud, idCliente, codigoDepartamento, usuario, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, horaMinima, horaMaxima, horaMinima2, horaMaxima2, observacionesRecogida, emailOrigen, personaContacto, destinatario, codigoPostalDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, observacionesEnvio, emailDestino, aOrigen, aDestino, kmOrigen, kmDestino, vehiculo, servicio, peso, bultos, rembolso, portes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, grabacion, idUsuario, ruta, paisOrigen, paisDestino) VALUES('$idEmpresa', '$referencia', '$fechaBD', CURRENT_DATE(), '$idCliente', '$codigoDepartamento', '$nombreUsuario', '$remitente', '$codigopostalOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$horaDesde', '$horaHasta', '$horaDesde2', '$horaHasta2', '$observacionesRecogida', '$emailOrigen', '$contacto', '$destinatario', '$codigopostalDestino', '$poblacionDestino', '$direccionDestino', '$telefonoDestino', '$movilDestino', '$observaciones', '$emailDestino', '$aOrigen', '$aDestino', '$kilometrosOrigen', '$kilometrosDestino', '2', '$servicio', '$peso', '$bultos', '$rembolso', '$portes', '$retorno', '$sabado', '$albaranCliente', '$avisoSMS', '$avisoEmailDestino', '$avisoEmailOrigen', 'CI', '$idUsuario', '$ruta', '$paisOrigen', '$paisDestino')";
		$result = mysqli_query($link, $consulta);

		//CAPTURO LA ULTIMA RECOGIDA INSERTADA
		$consulta = "SELECT MAX(idRecogida) FROM recogidas WHERE idEmpresa='$idEmpresa' AND idCliente='$idCliente'";
		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$idRecogida = $pos[0];

			//INSERTO EL ESTADO
			$consulta = "INSERT INTO recogidasseguimiento(idRecogida,estado,fecha) VALUES('$idRecogida', 'R0', CURRENT_TIMESTAMP())";
			$result = mysqli_query($link, $consulta);
		}
	} else {
		$consulta = "INSERT INTO recogidaserror(idEmpresa, referencia, fecha, fechaSolicitud, idCliente, codigoDepartamento, usuario, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, horaMinima, horaMaxima, horaMinima2, horaMaxima2, observacionesRecogida, emailOrigen, personaContacto, destinatario, codigoPostalDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, observacionesEnvio, emailDestino, aOrigen, aDestino, kmOrigen, kmDestino, vehiculo, servicio, peso, bultos, rembolso, portes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, linea, error, ruta, paisOrigen, paisDestino, idProvincia, zonaOrigen, zonaDestino) VALUES ('$idEmpresa', '$referencia', '$fechaBD', CURRENT_TIME, '$idCliente', '$codigoDepartamento', '$nombreUsuario', '$remitente', '$codigopostalOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$horaDesde', '$horaHasta', '$horaDesde2', '$horaHasta2', '$observacionesRecogida', '$emailOrigen', '$contacto', '$destinatario', '$codigopostalDestino', '$poblacionDestino', '$direccionDestino', '$telefonoDestino', '$movilDestino', '$observaciones', '$emailDestino', '$aOrigen', '$aDestino', '$kilometrosOrigen', '$kilometrosDestino', '3', '$servicio', '$peso', '$bultos', '$rembolso', '$portes', '$retorno', '$sabado', '$albaranCliente', '$avisoSMS', '$avisoEmailDestino', '$avisoEmailOrigen', '$linea', '$falloAlbaran', '$ruta', '$paisOrigen', '$paisDestino', '$idProvincia', '$zonaOrigen', '$zonaDestino')";
		$result = mysqli_query($link, $consulta);
	}
	return $importado;
}
