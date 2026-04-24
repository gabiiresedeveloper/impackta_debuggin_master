<?php
header("Content-Type: text/html;charset=utf-8");
error_reporting(0);
include('connect.php');
if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}
$rutapreferida = $_SESSION["rutapreferida"];
$cliente = $_SESSION["idCliente"];
$tipoPlantilla = $_SESSION["tipoPlantilla"];
$idPlantilla = $_SESSION["plantilla"];
$idDireccionOrigen = $_POST["idDireccionOrigen"];
$totalAlbaranes = 0;
$numeroExito = 0;
$etiquetas = array();
$respuesta = array();
if ($tipoPlantilla == "Texto") {
    //CAPTURO LA ESTRUCTURA DE LA PLANTILLA
	$consulta = "SELECT posFecha, lonFecha, posReferencia, lonReferencia, posCliente, lonCliente, posDepartamento, lonDepartamento, posRemitente, lonRemitente, posPoblacionOrigen, lonPoblacionOrigen, posDireccionOrigen, lonDireccionOrigen, posCodigoPostalOrigen, lonCodigoPostalOrigen, posTelefonoOrigen, lonTelefonoOrigen, posDestinatario, lonDestinatario, posDestinatario2, lonDestinatario2, posDireccionDestino, lonDireccionDestino, posDireccionDestino2, lonDireccionDestino2, posPoblacionDestino, lonPoblacionDestino, posCodigoPostalDestino, lonCodigoPostalDestino, posTelefonoDestino, lonTelefonoDestino, posObservaciones, lonObservaciones, posObservaciones2, lonObservaciones2, posObservaciones3, lonObservaciones3, posObservaciones4, lonObservaciones4, posEmail, lonEmail, posEmailDestino, lonEmailDestino, posMovilDestino, lonMovilDestino, posServicio, lonServicio, posPeso, lonPeso, posBultos, lonBultos, posRembolso, lonRembolso, posPortesDebidos, lonPortesDebidos, posSabado, lonSabado, posRetorno, lonRetorno, posAlbaranCliente, lonAlbaranCliente, preRemitente, prePoblacionOrigen, preDireccionOrigen, preCodigoPostalOrigen, preTelefonoOrigen, preServicio, prePeso, preBultos, preCliente, preObservaciones, preObservaciones2, preObservaciones3, preObservaciones4, posAvisoSMS, lonAvisoSMS, posAvisoEmailDestino, lonAvisoEmailDestino, posAvisoEmailOrigen, lonAvisoEmailOrigen, posPais, lonPais, corPeso, corRembolso, posDia, lonDia, posMes, lonMes, posAno, lonAno FROM plantillastexto WHERE idPlantillaTexto='$idPlantilla'";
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
		$preRemitente = $pos[62];
		$prePoblacionOrigen = $pos[63];
		$preDireccionOrigen = $pos[64];
		$preCodigoPostalOrigen = $pos[65];
		$preTelefonoOrigen = $pos[66];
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
        //TODOS LOS CAMPOS PARA UN ALBARAN NUEVO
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
		$rembolso = "";
		$portes = "";
		$retorno = "";
		$sabado = "";
		$albaranCliente = "";
		$avisoSMS = "";
		$avisoEmailDestino = "";
		$avisoEmailOrigen = "";
        //EL PAIS NO SE IMPORTA PERO A TRAVES DE EL PUEDO SABER EL TAMAÑO DEL CP
		$pais = "";
        //FICHERO A IMPORTAR
        //ficherosImportacion/
        //http://impackta.com/myImpackta/ficherosImportacion/
		$textoFichero = file_get_contents('../myImpackta/ficherosImportacion/' . $cliente . '.txt');		
        $textoFichero = nl2br($textoFichero); //Transforma todos los saltos de linea en tag <br/>


        //SEPARO LAS LINEAS DEL FICHERO
        $mensajes = explode('<br />', $textoFichero);
        for ($i = 0; $i < count($mensajes); $i++) {
        	if (strlen($mensajes[$i]) > 10) {															
        		$mensajes[$i] = trim($mensajes[$i]);

				echo $mensajes[$i];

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
        		$direccionDestino = trim($direccionDestino) . " " . substr($mensajes[$i], $posDireccionDestino2 - 1, $lonDireccionDestino2);
        		$codigopostalDestino = substr($mensajes[$i], $posCodigoPostalDestino - 1, $lonCodigoPostalDestino);
        		$telefonoDestino = substr($mensajes[$i], $posTelefonoDestino - 1, $lonTelefonoDestino);
        		$movilDestino = substr($mensajes[$i], $posMovilDestino - 1, $lonMovilDestino);
        		$emailDestino = substr($mensajes[$i], $posEmailDestino - 1, $lonEmailDestino);
        		$observaciones = substr($mensajes[$i], $posObservaciones - 1, $lonObservaciones);
        		$observaciones = trim($observaciones) . " " . substr($mensajes[$i], $posObservaciones2 - 1, $lonObservaciones2);
        		$observaciones = trim($observaciones) . " " . substr($mensajes[$i], $posObservaciones3 - 1, $lonObservaciones3);
        		$observaciones = trim($observaciones) . " " . substr($mensajes[$i], $posObservaciones4 - 1, $lonObservaciones4);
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
        		$pais = substr($mensajes[$i], $posPais - 1, $lonPais);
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
        		$pais = trim($pais);
                //CARGO LOS VALORES PREDETERMINADOS
        		if (!empty($pos['preCliente']))
        			$idCliente = $pos['preCliente'];
        		if (!empty($pos['preRemitente']))
        			$remitente = $pos['preRemitente'];
        		if (!empty($pos['prePoblacionOrigen']))
        			$poblacionOrigen = $pos['prePoblacionOrigen'];
        		if (!empty($pos['preDireccionOrigen']))
        			$direccionOrigen = $pos['preDireccionOrigen'];
        		if (!empty($pos['preCodigoPostalOrigen']))
        			$codigopostalOrigen = $pos['preCodigoPostalOrigen'];
        		if (!empty($pos['preTelefonoOrigen']))
        			$telefonoOrigen = $pos['preTelefonoOrigen'];
        		if (!empty($pos['preServicio']))
        			$servicio = $pos['preServicio'];
        		if ($pos['preBultos'] != "0")
        			$bultos = $pos['preBultos'];
        		if ($pos['prePeso'] != "0")
        			$peso = $pos['prePeso'];
        		if (!empty($pos['preObservaciones']))
        			$observaciones = $observaciones . $pos['preObservaciones'];
        		if (!empty($pos['preObservaciones2']))
        			$observaciones = $observaciones . $pos['preObservaciones2'];
        		if (!empty($pos['preObservaciones3']))
        			$observaciones = $observaciones . $pos['preObservaciones3'];
        		if (!empty($pos['preObservaciones4']))
        			$observaciones = $observaciones . $pos['preObservaciones4'];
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
        		if (empty($avisoEmailDestino)) {
        			if ($_SESSION["avisoEmailDestinoPredeterminado"] == "S")
        				$avisoEmailDestino = "S";
        			else
        				$avisoEmailDestino = "N";
        		}
        		if (empty($avisoEmailOrigen))
        			$avisoEmailOrigen = "N";
                //si en la plantilla no indica la fecha capturo la fecha actual, sino la cojo del fichero
        		if (empty($fecha)) {
        			$fechaBD = date("Y/m/d");
        		} else {
        			$dia = substr($fecha, $posDia - 1, $lonDia);
        			$mes = substr($fecha, $posMes - 1, $lonMes);
        			$ano = substr($fecha, $posAno - 1, $lonAno);
        			if (strlen($dia) == 1)
        				$dia = "0" . $dia;
        			if (strlen($mes) == 1)
        				$mes = "0" . $mes;
        			if (strlen($ano) == 2)
        				$ano = "20" . $ano;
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
				$observaciones = str_replace(";", "-", $observaciones);
				$referencia = str_replace(";", "-", $referencia);
				$emailDestino = str_replace(";", "-", $emailDestino);

				echo $referencia.' | '.$destinatario." | ".$cpDestino."\n";


        		$resultado = comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $pais, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $i, $idPlantilla, $idDireccionOrigen);
        		$totalAlbaranes = $totalAlbaranes + 1;
        		if ($resultado == true)
        			$numeroExito = $numeroExito + 1;
					
        	}
        }
    }
}else if ($tipoPlantilla == "tabulador") {

	$consulta = "SELECT posFecha, posReferencia, posCliente, posDepartamento, posRemitente, posPoblacionOrigen, posDireccionOrigen, posCodigoPostalOrigen, posTelefonoOrigen, posDestinatario, posDestinatario2, posDireccionDestino, posDireccionDestino2, posPoblacionDestino, posCodigoPostalDestino, posTelefonoDestino, posObservaciones, posObservaciones2, posObservaciones3, posObservaciones4, posEmail, posEmailDestino, posMovilDestino, posServicio, posPeso, posBultos, posRembolso, posPortesDebidos, posSabado, posRetorno, posAlbaranCliente, preRemitente, prePoblacionOrigen, preDireccionOrigen, preCodigoPostalOrigen, preTelefonoOrigen, preServicio, prePeso, preBultos, preCliente, preObservaciones, preObservaciones2, preObservaciones3, preObservaciones4, posAvisoSMS, posAvisoEmailDestino, posAvisoEmailOrigen, posPais, corPeso, corRembolso, filaInicio, solo1Registro, indicadorReembolso, contieneReembolso FROM plantillastabulador WHERE idPlantillatabulador='$idPlantilla'";
    //var_dump($consulta);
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
		$preRemitente = $pos[31];
		$prePoblacionOrigen = $pos[32];
		$preDireccionOrigen = $pos[33];
		$preCodigoPostalOrigen = $pos[34];
		$preTelefonoOrigen = $pos[35];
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
		$filaInicio = $pos[50];
		$solo1Registro = $pos[51];
		$indicadorReembolso = $pos[52];
		$contieneReembolsoSi = $pos[53];
//        //RESTO UNO A TODAS LAS POSICIONES YA QUE EN PHP EMPIEZO DESDE 0, EN LA BASE DE DATOS DESDE 1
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
		$indicadorReembolso = $indicadorReembolso - 1;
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
		$rembolso = "";
		$portes = "";
		$retorno = "";
		$sabado = "";
		$albaranCliente = "";
		$avisoSMS = "";
		$avisoEmailDestino = "";
		$avisoEmailOrigen = "";
		$contieneRembolso = "";
		$pais = "";

		$textoFichero = file_get_contents('http://impackta.com/myImpackta/ficherosImportacion/' . $cliente . '.txt');
        //var_dump($textoFichero);
        //$textoFichero = file_get_contents('ficherosImportacion/' . $cliente . '.txt');
        //$textoFichero = nl2br($textoFichero, false); //Transforma todos los saltos de linea en tag <br/>
        //SEPARO LAS LINEAS DEL FICHERO
        //$mensajes = preg_split('/<br[^>]*>/i', $textoFichero);
		$mensajes = preg_split('/\n/', $textoFichero);
        //$mensajes = explode('<br />', $textoFichero);

		for ($i = 1; $i < count($mensajes); $i++) {
			if (strlen($mensajes[$i]) > 10) {
				$mensajes[$i] = trim($mensajes[$i]);
                //var_dump($idCliente);
				if ($cliente == "4666" || $cliente == "9000") {
					$comp = preg_split("/[\"]/", $mensajes[$i]);
					$compt = [];
					for($xx=1; $xx < count($comp); $xx++){
						if($xx%2!=0){
							array_push($compt, addslashes($comp[$xx]));
						}
					}
					$comp = $compt;

				} else {
					$comp = preg_split("/[\t]/", $mensajes[$i]);
				}
                //$comp = preg_split("/[\t]/", $mensajes[$i]);
                //var_dump($comp);
                //var_dump($posReferencia);

				$referencia = $comp[$posReferencia];
                //var_dump($referencia);
				$fecha = $comp[$posFecha];
				$idCliente = $comp[$posCliente];
				$codigoDepartamento = $comp[$posDepartamento];
				$remitente = $comp[$posRemitente];
				$poblacionOrigen = $comp[$posPoblacionOrigen];
				$direccionOrigen = $comp[$posDireccionOrigen];
				$codigopostalOrigen = $comp[$posCodigoPostalOrigen];
				$telefonoOrigen = $comp[$posTelefonoOrigen];
				$emailOrigen = $comp[$posEmail];
				$destinatario = $comp[$posDestinatario];
				$destinatario = $destinatario . " " . $comp[$posDestinatario2];
				$poblacionDestino = $comp[$posPoblacionDestino];
				$direccionDestino = $comp[$posDireccionDestino];
				$direccionDestino = trim($direccionDestino) . " " . $comp[$posDireccionDestino2];
				$codigopostalDestino = $comp[$posCodigoPostalDestino];
				$telefonoDestino = $comp[$posTelefonoDestino];
				$movilDestino = $comp[$posMovilDestino];
				$emailDestino = $comp[$posEmailDestino];
				$observaciones = $comp[$posObservaciones];
				$observaciones = trim($observaciones) . " " . $comp[$posObservaciones2];
				$observaciones = trim($observaciones) . " " . $comp[$posObservaciones3];
				$observaciones = trim($observaciones) . " " . $comp[$posObservaciones4];
				$servicio = $comp[$posServicio];
				$peso = $comp[$posPeso];
				$bultos = $comp[$posBultos];
				$rembolso = $comp[$posRembolso];
				$portes = $comp[$posPortesDebidos];
				$sabado = $comp[$posSabado];
				$retorno = $comp[$posRetorno];
				$albaranCliente = $comp[$posAlbaranCliente];
				$avisoSMS = $comp[$posAvisoSMS];
				$avisoEmailDestino = $comp[$posAvisoEmailDestino];
				$avisoEmailOrigen = $comp[$posAvisoEmailOrigen];
				$pais = $comp[$posPais];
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
				$pais = trim($pais);

                //CARGO LOS VALORES PREDETERMINADOS
				if (!empty($pos['preCliente']))
					$idCliente = $pos['preCliente'];
				if (!empty($pos['preRemitente']))
					$remitente = $pos['preRemitente'];
				if (!empty($pos['prePoblacionOrigen']))
					$poblacionOrigen = $pos['prePoblacionOrigen'];
				if (!empty($pos['preDireccionOrigen']))
					$direccionOrigen = $pos['preDireccionOrigen'];
				if (!empty($pos['preCodigoPostalOrigen']))
					$codigopostalOrigen = $pos['preCodigoPostalOrigen'];
				if (!empty($pos['preTelefonoOrigen']))
					$telefonoOrigen = $pos['preTelefonoOrigen'];
				if (!empty($pos['preServicio']))
					$servicio = $pos['preServicio'];
				if ($pos['preBultos'] != "0")
					$bultos = $pos['preBultos'];
				if ($pos['prePeso'] != "0")
					$peso = $pos['prePeso'];
				if (!empty($pos['preObservaciones']))
					$observaciones = $observaciones . $pos['preObservaciones'];
				if (!empty($pos['preObservaciones2']))
					$observaciones = $observaciones . $pos['preObservaciones2'];
				if (!empty($pos['preObservaciones3']))
					$observaciones = $observaciones . $pos['preObservaciones3'];
				if (!empty($pos['preObservaciones4']))
					$observaciones = $observaciones . $pos['preObservaciones4'];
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
				if (empty($avisoEmailDestino)) {
					if ($_SESSION["avisoEmailDestinoPredeterminado"] == "S")
						$avisoEmailDestino = "S";
					else
						$avisoEmailDestino = "N";
				}
				if (empty($avisoEmailOrigen))
					$avisoEmailOrigen = "N";
                //si en la plantilla no indica la fecha capturo la fecha actual, sino la cojo del fichero
				if (empty($fecha)) {
					$fechaBD = date("Y/m/d");
				} else {

					if($idCliente == '4677')
					{
						$dia = substr($fecha, 8, 2);
						$mes = substr($fecha, 5, 2);
						$ano = substr($fecha, 0, 4);
						if (strlen($dia) == 1)
							$dia = "0" . $dia;
						if (strlen($mes) == 1)
							$mes = "0" . $mes;
						if (strlen($ano) == 2)
							$ano = "20" . $ano;
						$fechaBD = $ano . "-" . $mes . "-" . $dia;
					}
					else
					{
						$fechaBD = date("Y/m/d");
					}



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
				$observaciones = str_replace(";", "-", $observaciones);
				$referencia = str_replace(";", "-", $referencia);
				$emailDestino = str_replace(";", "-", $emailDestino);

				$resultado = comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $pais, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $i, $idPlantilla, $idDireccionOrigen);
				$totalAlbaranes = $totalAlbaranes + 1;
				if ($resultado == true)
					$numeroExito = $numeroExito + 1;
			}
		}
	}
} else if ($tipoPlantilla == "CSV") {

	$consulta = "SELECT posFecha, posReferencia, posCliente, posDepartamento, posRemitente, posPoblacionOrigen, posDireccionOrigen, posCodigoPostalOrigen, posTelefonoOrigen, posDestinatario, posDestinatario2, posDireccionDestino, posDireccionDestino2, posPoblacionDestino, posCodigoPostalDestino, posTelefonoDestino, posObservaciones, posObservaciones2, posObservaciones3, posObservaciones4, posEmail, posEmailDestino, posMovilDestino, posServicio, posPeso, posBultos, posRembolso, posPortesDebidos, posSabado, posRetorno, posAlbaranCliente, preRemitente, prePoblacionOrigen, preDireccionOrigen, preCodigoPostalOrigen, preTelefonoOrigen, preServicio, prePeso, preBultos, preCliente, preObservaciones, preObservaciones2, preObservaciones3, preObservaciones4, posAvisoSMS, posAvisoEmailDestino, posAvisoEmailOrigen, posPais, corPeso, corRembolso, separador, posDia, lonDia, posMes, lonMes, posAno, lonAno FROM plantillascsv WHERE idPlantillaCsv='$idPlantilla'";
    //var_dump($consulta);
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
		$preRemitente = $pos[31];
		$prePoblacionOrigen = $pos[32];
		$preDireccionOrigen = $pos[33];
		$preCodigoPostalOrigen = $pos[34];
		$preTelefonoOrigen = $pos[35];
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
		$separador = $pos[50];

		$posDia = $pos[51];
		$lonDia = $pos[52];
		$posMes = $pos[53];
		$lonMes = $pos[54];
		$posAno = $pos[55];
		$lonAno = $pos[56];
		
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
		$rembolso = "";
		$portes = "";
		$retorno = "";
		$sabado = "";
		$albaranCliente = "";
		$avisoSMS = "";
		$avisoEmailDestino = "";
		$avisoEmailOrigen = "";
		$contieneRembolso = "";
		$pais = "";

		$textoFichero = file_get_contents('../myImpackta/ficherosImportacion/' . $cliente . '.csv');
        $textoFichero = nl2br($textoFichero); //Transforma todos los saltos de linea en tag <br/>
        //SEPARO LAS LINEAS DEL FICHERO
        $mensajes = explode('<br />', $textoFichero);

		for ($i = 0; $i < count($mensajes); $i++) {
			if (strlen($mensajes[$i]) > 10) {
				$mensajes[$i] = trim($mensajes[$i]);
                
				$comp = explode($separador, $mensajes[$i]);				              

				$referencia = $comp[$posReferencia];                
				$fecha = $comp[$posFecha];
				$idCliente = $comp[$posCliente];
				$codigoDepartamento = $comp[$posDepartamento];
				$remitente = $comp[$posRemitente];
				$poblacionOrigen = $comp[$posPoblacionOrigen];
				$direccionOrigen = $comp[$posDireccionOrigen];
				$codigopostalOrigen = $comp[$posCodigoPostalOrigen];
				$telefonoOrigen = $comp[$posTelefonoOrigen];
				$emailOrigen = $comp[$posEmail];
				$destinatario = $comp[$posDestinatario];
				$destinatario = $destinatario . " " . $comp[$posDestinatario2];
				$poblacionDestino = $comp[$posPoblacionDestino];
				$direccionDestino = $comp[$posDireccionDestino];
				$direccionDestino = trim($direccionDestino) . " " . $comp[$posDireccionDestino2];
				$codigopostalDestino = $comp[$posCodigoPostalDestino];
				$telefonoDestino = $comp[$posTelefonoDestino];
				$movilDestino = $comp[$posMovilDestino];
				$emailDestino = $comp[$posEmailDestino];
				$observaciones = $comp[$posObservaciones];
				$observaciones = trim($observaciones) . " " . $comp[$posObservaciones2];
				$observaciones = trim($observaciones) . " " . $comp[$posObservaciones3];
				$observaciones = trim($observaciones) . " " . $comp[$posObservaciones4];
				$servicio = $comp[$posServicio];
				$peso = $comp[$posPeso];
				$bultos = $comp[$posBultos];
				$rembolso = $comp[$posRembolso];
				$portes = $comp[$posPortesDebidos];
				$sabado = $comp[$posSabado];
				$retorno = $comp[$posRetorno];
				$albaranCliente = $comp[$posAlbaranCliente];
				$avisoSMS = $comp[$posAvisoSMS];
				$avisoEmailDestino = $comp[$posAvisoEmailDestino];
				$avisoEmailOrigen = $comp[$posAvisoEmailOrigen];
				$pais = $comp[$posPais];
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
				$pais = trim($pais);

                //CARGO LOS VALORES PREDETERMINADOS
				if (!empty($pos['preCliente']))
					$idCliente = $pos['preCliente'];
				if (!empty($pos['preRemitente']))
					$remitente = $pos['preRemitente'];
				if (!empty($pos['prePoblacionOrigen']))
					$poblacionOrigen = $pos['prePoblacionOrigen'];
				if (!empty($pos['preDireccionOrigen']))
					$direccionOrigen = $pos['preDireccionOrigen'];
				if (!empty($pos['preCodigoPostalOrigen']))
					$codigopostalOrigen = $pos['preCodigoPostalOrigen'];
				if (!empty($pos['preTelefonoOrigen']))
					$telefonoOrigen = $pos['preTelefonoOrigen'];
				if (!empty($pos['preServicio']))
					$servicio = $pos['preServicio'];
				if ($pos['preBultos'] != "0")
					$bultos = $pos['preBultos'];
				if ($pos['prePeso'] != "0")
					$peso = $pos['prePeso'];
				if (!empty($pos['preObservaciones']))
					$observaciones = $observaciones . $pos['preObservaciones'];
				if (!empty($pos['preObservaciones2']))
					$observaciones = $observaciones . $pos['preObservaciones2'];
				if (!empty($pos['preObservaciones3']))
					$observaciones = $observaciones . $pos['preObservaciones3'];
				if (!empty($pos['preObservaciones4']))
					$observaciones = $observaciones . $pos['preObservaciones4'];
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
				if (empty($avisoEmailDestino)) {
					if ($_SESSION["avisoEmailDestinoPredeterminado"] == "S")
						$avisoEmailDestino = "S";
					else
						$avisoEmailDestino = "N";
				}
				if (empty($avisoEmailOrigen))
					$avisoEmailOrigen = "N";
                //si en la plantilla no indica la fecha capturo la fecha actual, sino la cojo del fichero
				if (empty($fecha)) {
					$fechaBD = date("Y/m/d");
				} else {

					$dia = substr($fecha, $posDia - 1, $lonDia);
        			$mes = substr($fecha, $posMes - 1, $lonMes);
        			$ano = substr($fecha, $posAno - 1, $lonAno);

        			if (strlen($dia) == 1)
        				$dia = "0" . $dia;
        			if (strlen($mes) == 1)
        				$mes = "0" . $mes;
        			if (strlen($ano) == 2)
        				$ano = "20" . $ano;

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
				$observaciones = str_replace(";", "-", $observaciones);
				$referencia = str_replace(";", "-", $referencia);
				$emailDestino = str_replace(";", "-", $emailDestino);

				$resultado = comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $pais, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $i, $idPlantilla, $idDireccionOrigen);
				
				$totalAlbaranes = $totalAlbaranes + 1;
				if ($resultado == true)
					$numeroExito = $numeroExito + 1;
			}
		}
	}
} else if ($tipoPlantilla = "Excel") {
	$consulta = "SELECT posFecha, posReferencia, posCliente, posDepartamento, posRemitente, posPoblacionOrigen, posDireccionOrigen, posCodigoPostalOrigen, posTelefonoOrigen posTelefonoOrigen, posDestinatario, posDestinatario2, posDireccionDestino, posDireccionDestino2, posPoblacionDestino, posCodigoPostalDestino, posTelefonoDestino, posObservaciones, posObservaciones2, posObservaciones3, posObservaciones4, posEmail, posEmailDestino, posMovilDestino, posServicio, posPeso, posBultos, posRembolso, posPortesDebidos, posSabado, posRetorno, posAlbaranCliente, preRemitente, prePoblacionOrigen, preDireccionOrigen, preCodigoPostalOrigen, preTelefonoOrigen, preServicio, prePeso, preBultos, preCliente, preObservaciones, preObservaciones2, preObservaciones3, preObservaciones4, posAvisoSMS, posAvisoEmailDestino, posAvisoEmailOrigen, posPais, corPeso, corRembolso, hojaExcel, filaInicio, solo1Registro, indicadorReembolso, contieneReembolso FROM plantillasexcel WHERE idPlantillaExcel='$idPlantilla'";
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
		$preRemitente = $pos[31];
		$prePoblacionOrigen = $pos[32];
		$preDireccionOrigen = $pos[33];
		$preCodigoPostalOrigen = $pos[34];
		$preTelefonoOrigen = $pos[35];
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
		if ($cliente == '30033' || $cliente == 'xxxx') {
			$posPais = 14;
		}
		$corPeso = $pos[48];
		$corRembolso = $pos[49];
		$hojaExcel = $pos[50];
		$filaInicio = $pos[51];
		$solo1Registro = $pos[52];
		$indicadorReembolso = $pos[53];
		$contieneReembolsoSi = $pos[54];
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
		$rembolso = "";
		$portes = "";
		$retorno = "";
		$sabado = "";
		$albaranCliente = "";
		$avisoSMS = "";
		$avisoEmailDestino = "";
		$avisoEmailOrigen = "";
		$contieneRembolso = "";
        //EL PAIS NO SE IMPORTA PERO A TRAVES DE EL PUEDO SABER EL TAMAÑO DEL CP
		$pais = "";
        //CARGO LA LIBRERIA
		require_once 'Classes/PHPExcel/IOFactory.php';
        //../myImpackta/ficherosImportacion/
        //ficherosImportacion
		$objPHPExcel = PHPExcel_IOFactory::load('../myImpackta/ficherosImportacion/' . $cliente . '.xls');
        //recorro todas las hojas del excel
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
			$worksheetTitle = $worksheet->getTitle();
            $highestRow = $worksheet->getHighestRow(); // e.g. 10
            $highestColumn = $worksheet->getHighestColumn(); // e.g 'F'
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
            				$pais = $val;
                        //CARGO LOS VALORES PREDETERMINADOS
            			if (!empty($preCliente))
            				$idCliente = $preCliente;
            			if (!empty($preRemitente))
            				$remitente = $preRemitente;
            			if (!empty($prePoblacionOrigen))
            				$poblacionOrigen = $prePoblacionOrigen;
            			if (!empty($preDireccionOrigen))
            				$direccionOrigen = $preDireccionOrigen;
            			if (!empty($preCodigoPostalOrigen))
            				$codigopostalOrigen = $preCodigoPostalOrigen;
            			if (!empty($preTelefonoOrigen))
            				$telefonoOrigen = $preTelefonoOrigen;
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
            			if (empty($avisoEmailDestino)) {
            				if ($_SESSION["avisoEmailDestinoPredeterminado"] == "S")
            					$avisoEmailDestino = "S";
            				else
            					$avisoEmailDestino = "N";
            			}
            			if (empty($avisoEmailOrigen))
            				$avisoEmailOrigen = "N";
                        //SI LA FECHA ESTA VACIA INDICO LA FECHA ACTUAL
                        // if (empty($fechaBD)){
                        //     $fechaBD = date("Y/m/d");
                        // }
                        //si en la plantilla no indica la fecha capturo la fecha actual, sino la cojo del fichero
            			if($idCliente == '4677')
            			{
            				$dia = substr($fechaBD, 8, 2);
            				$mes = substr($fechaBD, 5, 2);
            				$ano = substr($fechaBD, 0, 4);

            				if (strlen($dia) == 1)
            					$dia = "0" . $dia;
            				if (strlen($mes) == 1)
            					$mes = "0" . $mes;
            				if (strlen($ano) == 2)
            					$ano = "20" . $ano;  

            				$fechaBD = $ano . "-" . $mes . "-" . $dia;


            			}

            			if (empty($fechaBD)) {
            				$fechaBD = date("Y/m/d");
            			} 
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
					$observaciones = str_replace(";", "-", $observaciones);
					$referencia = str_replace(";", "-", $referencia);
					$emailDestino = str_replace(";", "-", $emailDestino);

					$resultado = comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $pais, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $row, $idPlantilla, $idDireccionOrigen);
				
					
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
//../myImpackta/ficherosImportacion/
if ($tipoPlantilla == "Texto")
	unlink('../myImpackta/ficherosImportacion/' . $cliente . '.txt');
else if ($tipoPlantilla == "Excel")
	unlink('../myImpackta/ficherosImportacion/' . $cliente . '.xls');
else if ($tipoPlantilla == "CSV")
	unlink('../myImpackta/ficherosImportacion/' . $cliente . '.csv');

array_push($respuesta, $totalAlbaranes);
array_push($respuesta, $numeroExito);
array_push($respuesta, $etiquetas);
array_push($respuesta, $ruta);
echo json_encode($respuesta);

// /* * **********************************************
//  * 			COMPROBACION LINEA
//  * *********************************************** */
function comprobaciones($remitente, $destinatario, $direccionOrigen, $poblacionOrigen, $direccionDestino, $poblacionDestino, $observaciones, $idCliente, $codigoDepartamento, $codigopostalOrigen, $telefonoOrigen, $emailOrigen, $servicio, $bultos, $peso, $rembolso, $portes, $sabado, $retorno, $albaranCliente, $avisoSMS, $avisoEmailDestino, $avisoEmailOrigen, $pais, $codigopostalDestino, $corPeso, $corRembolso, $fechaBD, $referencia, $telefonoDestino, $movilDestino, $emailDestino, $linea, $idPlantilla, $idOrigen) {
	include 'global.php';

	//IGIDI-990 Comprobamos que existan valores.
	if(empty($destinatario) && empty($direccionDestino) && empty($poblacionDestino) && empty($codigopostalDestino)){
		return;
	}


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
    //include('connect.php');
    global $ruta;
    if ($_SESSION["idUsuario"] == false) {
    	header("Location: index.php");
    }
    //PARA EVITAR IMPORTACIONES EN TEST exit();
    $importado = true;
    //covid
//    if ($codigopostalDestino == '08700' || $codigopostalDestino == '08710' || $codigopostalDestino == '08711' || $codigopostalDestino == '08788' || $codigopostalDestino == '30880' || $codigopostalDestino == '30889' || $codigopostalDestino == '30360' || $codigopostalDestino == '30364' || $codigopostalDestino == '30366' || $codigopostalDestino == '30367' || $codigopostalDestino == '30368' || $codigopostalDestino == '30369' || $codigopostalDestino == '30370' || $codigopostalDestino == '30380' || $codigopostalDestino == '30381' || $codigopostalDestino == '30382' || $codigopostalDestino == '30383' || $codigopostalDestino == '30384' || $codigopostalDestino == '30385' || $codigopostalDestino == '30386' || $codigopostalDestino == '30389' || $codigopostalDestino == '30710' || $codigopostalDestino == '30729' || $codigopostalDestino == '30739' || $codigopostalDestino == '30740' || $codigopostalDestino == '30720' || $codigopostalDestino == '30730' || $codigopostalDestino == '10900') {
//        $importado = false;
//        $falloAlbaran = $falloAlbaran . "COVID19<br/>";
//    }
//
    $falloAlbaran = "";

    if (intval($rembolso) > 999 ) {
        $importado = false;
        $falloAlbaran = $falloAlbaran . "REEMBOLOSO Excede limites<br/>";
    }

//    if ($portes == "D") {
//        $importado = false;
//        $falloAlbaran = $falloAlbaran . "PORTES COVID19<br/>";
//    }
//
//    if ($rembolso != "0" ) {
//        $importado = false;
//        $falloAlbaran = $falloAlbaran . "REEMBOLOSO COVID19<br/>";
//    }
//    if ($sabado == "S") {
//        $importado = false;
//        $falloAlbaran = $falloAlbaran . "SABADO COVID19<br/>";
//    }

    // $consulta = "SELECT count(*) FROM restricciones_coronavirus WHERE pais = '$pais' AND cp = '$codigopostalDestino'";
    // $result = mysqli_query($link, $consulta);
    // if ($pos = mysqli_fetch_array($result)) {
    //     $num = $pos[0];
    // }
    // if ($num > 0) {
    //     $importado = false;
    //     $falloAlbaran = $falloAlbaran . "CP COVID19<br/>";
    // }
    //fin covid
    //
    // $str = substr($codigopostalDestino, 0, 2);

    // if ($str == '19') {
    //     $importado = false;
    //     $falloAlbaran = $falloAlbaran .$str. " CP COVID19<br/>";
    // }


    // if ($str == '35') {
    //     $importado = false;
    //     $falloAlbaran = $falloAlbaran .$str. " CP COVID19<br/>";
    // }

    // if ($str == '38') {
    //     $importado = false;
    //     $falloAlbaran = $falloAlbaran .$str. " CP COVID19<br/>";
    // }

    // if ($str == '45') {
    //     $importado = false;
    //     $falloAlbaran = $falloAlbaran .$str. " CP COVID19<br/>";
    // }

    $idCliente = $_SESSION["idCliente"];
    $nombreUsuario = $_SESSION["nombreUsuario"];
    $agrupacion = $_SESSION["agrupacion"];
    $idUsuario = $_SESSION["idUsuario"];
    $referenciaUnica = $_SESSION["referenciaUnica"];


    $albaran = "";
    $subAlbaran = "";
    $idEmpresa = "";
    $idPoblacion = "";
    $aDestino = "";
    $aCargo = "";
    $aOrigen = "";
    $ruta = "";
    $kilometros = "";
    $idZona = "";
    $idProvincia = "";
    //cambio todos las comillas simples por dobles para poder hacer las consultas correctamente al mysql	
    $destinatario = str_replace("'", "''", $destinatario);
    $direccionDestino = str_replace("'", "''", $direccionDestino);
    $poblacionDestino = str_replace("'", "''", $poblacionDestino);
    //compruebo que el cliente exista
    $consulta = "SELECT idCliente, albaran, subAlbaran, comision, idEmpresa, nombre, direccion, codigoPostal, poblacion, telefono, email, multiBultoInt FROM clientes WHERE idCliente='$idCliente'";
//echo $consulta;
    $result = mysqli_query($link, $consulta);
    if ($pos2 = mysqli_fetch_array($result)) {

        //premiso multibulto
    	$permisoMultiBulto = $pos2['multiBultoInt'];
        //capturo el albaran, subalbaran, comision y la empresa a la que pertenece el cliente
    	$albaran = $pos2['albaran'];
    	$subAlbaran = $pos2['subAlbaran'];
    	$comision = $pos2['comision'];
    	$idEmpresa = $pos2['idEmpresa'];
        //COMPRUEBO SI LOS DATOS DE ORIGEN QUE QUIERE INDICAR EL CLIENTE SON DEL DEPARTAMENTO O PROPIOS
    	$consulta = "SELECT datosOrigen FROM clientes WHERE idCliente='$idCliente'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$datosOrigen = $pos['datosOrigen'];
    	}
        //SI LOS DATOS DE ORIGEN SON LOS DEL DEPARTAMENTO Y ESTE NO ESTA VACIO CAPTURO LOS DATOS DEL DEPARTAMENTO, SI NO LOS DEL CLIENTE
    	if ($datosOrigen == "D" && !empty($codigoDepartamento)) {
    		$consulta = "SELECT nombre, direccion, codigoPostal, poblacion, telefono, email FROM departamentos WHERE codigo='$codigoDepartamento' AND idCliente='$idCliente'";
    		$result = mysqli_query($link, $consulta);
    		if ($pos = mysqli_fetch_array($result)) {
    			if (empty($remitente))
    				$remitente = $pos['nombre'];
    			if (empty($direccionOrigen))
    				$direccionOrigen = $pos['direccion'];
    			if (empty($codigopostalOrigen))
    				$codigopostalOrigen = $pos['codigoPostal'];
    			if (empty($poblacionOrigen))
    				$poblacionOrigen = $pos['poblacion'];
    			if (empty($telefonoOrigen))
    				$telefonoOrigen = $pos['telefono'];
    			if (empty($emailOrigen))
    				$emailOrigen = $pos['email'];
    		}
    		else {
                //EL DEPARTAMENTO NO EXISTE
    			$importado = false;
    			$falloAlbaran = $falloAlbaran . "El departamento: $codigoDepartamento no existe<br/>";
    		}
    	} else {
            //CAPTURO LOS DATOS DE CLIENTES PARA EL ORIGEN DEL ENVIO QUE ESTABAN VACIOS
    		if (empty($remitente))
    			$remitente = $pos2['nombre'];
    		if (empty($direccionOrigen))
    			$direccionOrigen = $pos2['direccion'];
    		if (empty($codigopostalOrigen))
    			$codigopostalOrigen = $pos2['codigoPostal'];
    		if (empty($poblacionOrigen))
    			$poblacionOrigen = $pos2['poblacion'];
    		if (empty($telefonoOrigen))
    			$telefonoOrigen = $pos2['telefono'];
    		if (empty($emailOrigen))
    			$emailOrigen = $pos2['email'];
    	}
    }
    else {
        //si no existe le indico el cliente que tiene la sesion abierta
    	$idClienteNew = $_SESSION["idCliente"];
    	$importado = false;
    	$falloAlbaran = $falloAlbaran . "Cliente inexistente: $idCliente automaticamente se ha asignado al cliente: $idClienteNew<br/>";
    	$idCliente = $idClienteNew;
    }
    //COMPRUEBO QUE LA FECHA NO SEA INFERIOR A LA ACTUAL
    $diaHoy = date("d");
    $mesHoy = date("m");
    $anoHoy = date("Y");
    $diaHoy = (int) $diaHoy;
    $mesHoy = (int) $mesHoy;
    $anoHoy = (int) $anoHoy;
    $diaAlb = substr($fechaBD, 8, 2);
    $mesAlb = substr($fechaBD, 5, 2);
    $anoAlb = substr($fechaBD, 0, 4);
    $diaAlb = (int) $diaAlb;
    $mesAlb = (int) $mesAlb;
    $anoAlb = (int) $anoAlb;
    if (($anoAlb < $anoHoy) || ($anoAlb == $anoHoy && $mesAlb < $mesHoy) || ($anoAlb == $anoHoy && $mesAlb == $mesHoy && $diaAlb < $diaHoy)) {
    	$falloAlbaran = $falloAlbaran . "La fecha del envío es anterior a la actual<br/>";
    	$importado = false;
    	$fechaBD = date("Y/m/d");
    }
    //compruebo si la fecha del envio es sabado o domingo
    $diaSemana = date('N', strtotime($fechaBD));
    if ($diaSemana == 6 || $diaSemana == 7) {
    	$falloAlbaran = $falloAlbaran . "No puede grabar envíos con fecha Sabado o Domingo<br/>";
    	$importado = false;
    }
    $idUsuario = $_SESSION["idUsuario"];
    //capturo la hora limite que puede grabar envios
    $consulta = "SELECT horaLimite FROM clientesusuarios WHERE idUsuario='$idUsuario'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
    	$horaLimite = $pos['horaLimite'];
    	$hora = substr($horaLimite, 0, 2);
    	$minuto = substr($horaLimite, 3, 2);
    	$hora = (int) $hora;
    	$minuto = (int) $minuto;
    }
    $horaActual = date("G");
    $minutoActual = date("i");
    $horaActual = (int) $horaActual;
    $horaActual = $horaActual + 1;
    $minutoActual = (int) $minutoActual;
    $limites = explode(":", $horaLimite);
    if ((($horaActual > $limites[0]) || ($horaActual == $limites[0] && $minutoActual > $limites[1])) && ($anoAlb == $anoHoy && $mesAlb == $mesHoy && $diaAlb == $diaHoy)) {
    	$falloAlbaran = $falloAlbaran . "No puede grabar envíos a partir de las $horaLimite con la fecha actual, puede cambiar la fecha.<br/>";
    	$importado = false;
    }
    //compruebo si el cliente tiene un mapeo en el tipo de servicio
    $consulta = "SELECT idServicio FROM plantillasservicio WHERE codigo='$servicio' AND idPlantilla='$idPlantilla'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
    	$servicio = $pos['idServicio'];
    }
    //miramos si el pais es en blanco, suponemos españa
    if ($pais == "") {
    	$pais = "ESPAÑA";
    }

	if(mb_strtoupper($pais, "UTF-8") == "ESPAÑA" && strlen($codigopostalDestino) == 4){
        $pais = "PORTUGAL";
        //$servicio = "48P";
    }

	//Miramos si es portugal, si el servicio es un 14h mirar la tabla de cp's
	if(mb_strtoupper($pais, 'UTF-8') == "PORTUGAL"){
		if($servicio == '014'){
			$consulta = "SELECT count(*) FROM cp14portu WHERE cp4 = '$codigopostalDestino'";
			$result = mysqli_query($link, $consulta);
			if ($pos = mysqli_fetch_array($result)) {
				$num = $pos[0];
			}
			if ($num == 0) {
				$falloAlbaran = $falloAlbaran . "CP no valido para el servicio 14h<br/>";
				$importado = false;
			}
		}
	}

	//compruebo que el tipo de servicio sea correcto y el cliente lo tenga activo
    $consulta = "SELECT idServicio FROM clientesservicios WHERE idServicio='$servicio' AND idCliente='$idCliente'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {

    } else {
//SI FALLA BORRAR////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    	if ("ESPAÑA" != mb_strtoupper($pais, "UTF-8") && "PORTUGAL" != mb_strtoupper($pais, "UTF-8") && "ANDORRA" != mb_strtoupper($pais, "UTF-8")) {

    	} else {
    		$falloAlbaran = $falloAlbaran . "Tipo de Servicio inexistente: $servicio<br/>";
    		$importado = false;
    	}
    }
    //compruebo que los bultos sean numericos
    if (is_numeric($bultos) == false) {
    	$falloAlbaran = $falloAlbaran . "El campo bultos debe de ser numerico: $bultos<br/>";
    	$importado = false;
    } else {
    	if ($bultos == 0) {
    		$falloAlbaran = $falloAlbaran . "El albaran debe de tener minimo 1 bulto<br/>";
    		$importado = false;
    	}
    }
    //CAMBIO LAS COMAS POR PUNTOS EN EL PESO Y EL IMPORTE DE REEMBOLSO
    $rembolso = str_replace(",", ".", $rembolso);
    $peso = str_replace(",", ".", $peso);
    //COMRPEUBO QUE EL PESO SEA NUMERICO
    if (is_numeric($peso) == false) {
    	$falloAlbaran = $falloAlbaran . "El campo peso debe de ser numerico: $peso<br/>";
    	$importado = false;
    } else {
    	if ($peso == 0) {
    		$peso = 1;
    	}
    }
    //COMRPEUBO QUE EL REEMBOLSO SEA NUMERICO
    if (is_numeric($rembolso) == false) {
    	$falloAlbaran = $falloAlbaran . "El campo reembolso debe de ser numerico: $rembolso<br/>";
    	$importado = false;
    } else {
        //SI ES NUMERICO CAPTURO EL CORRECTOR PARA COREGIR EL IMPORTE
    	$consulta = "SELECT corRembolso FROM plantillastexto WHERE idPlantillaTexto='$idPlantilla'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		if ($pos['corRembolso'] <> 0)
    			$rembolso = $rembolso / $pos['corRembolso'];
    	}
    }
    //compruebo que los portes sean P o D, si no es asi compruebo si tiene algun mapeo
    if ($portes != "P" && $portes != "D") {
    	$consulta = "SELECT solucion FROM plantillasportes WHERE idPlantilla='$idPlantilla' AND codigo='$portes'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$portes = $pos['solucion'];
            //covid
    		if ($portes == "D") {
    			$importado = false;
    			$falloAlbaran = $falloAlbaran . "COVID19<br/>";
    		}
    	} else {
    		$falloAlbaran = $falloAlbaran . "No existe mapeo para el porte: $portes<br/>";
    		$importado = false;
    	}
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
    //if ($retorno != "S" && $retorno != "N") {
    $consulta = "SELECT solucion FROM plantillasretorno WHERE idPlantilla='$idPlantilla' AND codigo='$retorno'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
    	$retorno = $pos['solucion'];
    } else {
        //NO HAGO NADA YA QUE SI NO TIENE MAPEADO EL RETORNO SERA S o N
    }
    //compruebo que el albaran cliente sea S o N
    if ($albaranCliente != "S" && $albaranCliente != "N") {
    	$consulta = "SELECT solucion FROM plantillasalbarancliente WHERE idPlantilla='$idPlantilla' AND codigo='$albaranCliente'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$albaranCliente = $pos['solucion'];
    	} else {
    		$falloAlbaran = $falloAlbaran . "No existe mapeo para el albaran cliente: $albaranCliente<br/>";
    		$importado = false;
    	}
    }
    //compruebo si el cliente tiene mapeos de remitente
    $consulta = "SELECT remitente, direccion, poblacion, codigoPostal, telefono, email FROM plantillasremitentes WHERE idPlantilla='$idPlantilla' AND codigo='$remitente'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
    	$remitente = $pos['remitente'];
    	$direccionOrigen = $pos['direccion'];
    	$poblacionOrigen = $pos['poblacion'];
    	$codigopostalOrigen = $pos['codigoPostal'];
    	$telefonoOrigen = $pos['telefono'];
    	$emailOrigen = $pos['email'];
    }
    //compruebo que aviso sms sea s o n
    if ($avisoSMS != "S" && $avisoSMS != "N") {
    	$falloAlbaran = $falloAlbaran . "Aviso SMS solo permite S/N:  $avisoSMS<br/>";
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
    	$falloAlbaran = $falloAlbaran . "Debe de indicar un destinatario<br/>";
    	$importado = false;
    }
    //compruebo que haya indicado una direccion de destino
    if (empty($direccionDestino)) {
    	$falloAlbaran = $falloAlbaran . "Debe de indicar una direccion de destino<br/>";
    	$importado = false;
    }
    //HC para ZATRO
    if ($idCliente == '30033' || $idCliente == 'xxxx') {

    } else {
        //SI EL PAIS NO ESTA VACIO CAPTURO SI EN SU PLANTILLA TIENE PAISES INTRODUCIDOS
    	global $posPais;
    	if (!empty($pais) && $posPais > 0 && !empty($posPais)) {
    		$consulta = "SELECT longitudCodigoPostal, corrector, UPPER(nombre) nombre  FROM plantillaspaises WHERE codigo='$pais' AND idPlantilla='$idPlantilla'";
    		$result = mysqli_query($link, $consulta);
    		if ($pos = mysqli_fetch_array($result)) {
    			$longitidCodigoPostal = $pos['longitudCodigoPostal'];
    			$corrector = $pos['corrector'];
    			$pais = $pos['nombre'];
                //SI EL CP ES MAS PEQUEÑO DE LA LONGITUD MINIMA LE INSERTO 0 A LA DERECHA
                //ej: longitud = 5 cp = 8204 cp result =  08204
    			$codigopostalDestino = trim($codigopostalDestino);
    			if (strlen($codigopostalDestino) < $longitidCodigoPostal) {
    				for ($i = strlen($codigopostalDestino); $i < $longitidCodigoPostal; $i++) {
    					$codigopostalDestino = "0" . $codigopostalDestino;
    				}
    			}
                //corto el codigo postal de izquierda a derecha ej: longitud = 4 cp = 08204 cp result = 0820
    			$codigopostalDestino = substr($codigopostalDestino, 0, $longitidCodigoPostal);
    			$poblacionDestino = trim($poblacionDestino);
                //SI TIENE UN CORRECTOR DE LA MEDIDA DE LA POBLACION RECORTO LA POBLACION
    			if ($corrector > 0)
    				$poblacionDestino = substr($poblacionDestino, $corrector, strlen($poblacionDestino) - $corrector);
    		}
    		else {
    			//$falloAlbaran = $falloAlbaran . "El pais indicando: $pais NO se puede enrutar correctamente<br/>";
    			//$importado = false;
    		}
    	}
    }
    if ($pais == "") {
    	$pais = "ESPAÑA";
    }
    if ("ESPAÑA" != mb_strtoupper($pais, "UTF-8") && "PORTUGAL" != mb_strtoupper($pais, "UTF-8") && "ANDORRA" != mb_strtoupper($pais, "UTF-8")) {

    } else {
        //CAPTURO LA ID DE LA POBLACION A TRAVES DEL CODIGO POSTAL INDICADO
    	$consulta = "SELECT COUNT(*), idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalDestino'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
            //si solo me devuelve una poblacion ya tengo los datos correctos
    		if ($pos[0] == 1) {
    			$idPoblacion = $pos['idPoblacion'];
    			$poblacionDestino = $pos['nombre'];
    			$poblacionDestino = str_replace("'", "''", $poblacionDestino);
    			$idProvincia = $pos['idProvincia'];
    		} else {
                //si tiene una poblacion introducida compruebo si gracias a esta puedo llegar a encontrar la poblacion de destino
    			if (!empty($poblacionDestino)) {
                    //busco si con el cp introduco y la poblacion indicada coincide al 100% una poblacion en la bd
    				$consulta = "SELECT idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalDestino' AND nombre='$poblacionDestino'";
    				$result = mysqli_query($link, $consulta);
    				if ($pos = mysqli_fetch_array($result)) {
    					$idPoblacion = $pos['idPoblacion'];
    					$poblacionDestino = $pos['nombre'];
    					$poblacionDestino = str_replace("'", "''", $poblacionDestino);
    					$idProvincia = $pos['idProvincia'];
    				} else {
                        //busco si por el nombre solo encuentra una coincidencia
    					$consulta = "SELECT COUNT(*), idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalDestino' AND nombre LIKE '%$poblacionDestino%'";
    					$result = mysqli_query($link, $consulta);
    					if ($pos = mysqli_fetch_array($result)) {
                            //si solo me devuelve una poblacion ya tengo los datos correctos
    						if ($pos[0] == 1) {
    							$idPoblacion = $pos['idPoblacion'];
    							$poblacionDestino = $pos['nombre'];
    							$poblacionDestino = str_replace("'", "''", $poblacionDestino);
    							$idProvincia = $pos['idProvincia'];
    						} else {
                                //divido el nombre de la poblacion en espacios
    							$porciones = explode(" ", $poblacionDestino);
    							$encontrada = false;
    							$i = 0;
                                //recorro las porciones de la poblacion para ver si encientro una coincidencia
    							while ($encontrada == false && $i < count($porciones) - 1) {
    								$pTrozo = $porciones[$i];
    								$pTrozo = str_replace("'", "''", $pTrozo);
    								$pTrozo = trim($pTrozo);
                                    //si la palabra es mayor a 3 caracteres hago la busqueda, sino ni lo intento
    								if (strlen($pTrozo) > 3) {
    									$consulta = "SELECT COUNT(*), idPoblacion, nombre, idProvincia FROM poblaciones WHERE codigopostal='$codigopostalDestino' AND nombre LIKE '%$pTrozo%'";
    									$result = mysqli_query($link, $consulta);
    									if ($pos = mysqli_fetch_array($result)) {
    										if ($pos[0] == 1) {
    											$idPoblacion = $pos['idPoblacion'];
    											$poblacionDestino = $pos['nombre'];
    											$poblacionDestino = str_replace("'", "''", $poblacionDestino);
    											$idProvincia = $pos['idProvincia'];
    											$encontrada = true;
    										}
    									}
    								}
    								$i = $i + 1;
    							}
								//esto en caso de que no se encuentre ni por trozos, miramos si todos los cp de la misma agencia, si es asi no importa que ponga el cliente.
								if($encontrada == false){
									$consulta = "select  COUNT(*), c.idPoblacion, p.idProvincia 
                                    FROM canalizaciones c 
                                    JOIN poblaciones p ON p.idPoblacion = c.idPoblacion 
                                    WHERE c.idruta = '6' AND p.codigoPostal = '" . $codigopostalDestino . "'
                                    GROUP by c.idAgencia";
									$result = mysqli_query($link, $consulta);
									if ($pos = mysqli_fetch_array($result)) {
										if ($pos[0] == 1) {
											$idPoblacion = $pos['idPoblacion'];
											$idProvincia = $pos['idProvincia'];
											$encontrada = true;
										}
									}
								}
    						}
    					}
    				}
    			} else {
    				$falloAlbaran = $falloAlbaran . "Código Postal Incorrecto: $codigopostalDestino<br/>";
    				$importado = false;
    			}
    		}
    	} else {
    		$falloAlbaran = $falloAlbaran . "Código Postal Incorrecto: $codigopostalDestino<br/>";
    		$importado = false;
    	}
    }

    $consulta = "SELECT "
    . "rutas.idRuta "
    . "FROM enrutamientosglobales rutas "
    . "WHERE(rutas.idServicio='$servicio' OR "
    . "rutas.idPoblacion='$idPoblacion' OR "
    . "rutas.idProvincia='$idProvincia') AND "
    . "rutas.pesoDesde<='$peso' AND "
    . "rutas.pesoHasta>='$peso'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
    	$ruta = $pos[0];
    }
    if ($ruta != "") {
    	$ok = true;
    }
    //propios
    if (!isset($ok)) {
        //capturo la ruta y la agencia de destino de la ruta si el cliente tiene un enrutamiento propio
    	$consulta = "SELECT "
    	. "rutas.idRuta "
    	. "FROM clientescanalizaciones rutas "
    	. "WHERE rutas.idCliente='$idCliente' AND "
    	. "(rutas.idServicio='$servicio' OR "
    	. "rutas.idPoblacion='$idPoblacion' OR "
    	. "rutas.idProvincia='$idProvincia') AND  "
    	. "rutas.pesoDesde<='$peso' AND "
    	. "rutas.pesoHasta>='$peso'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$ruta = $pos[0];
    	}
    	if ($ruta != "") {
    		$ok = true;
    	}
    }
    //preferida
    if (!isset($ok)) {
        //ruta preferida
    	$consulta = "SELECT "
    	. "rutapreferida "
    	. "FROM clientes "
    	. "WHERE idcliente='$idCliente';";
        ////var_dump($consulta);
    	$result = mysqli_query($link, $consulta);
    	$pos = mysqli_fetch_array($result);
    	if ($pos[0] != "") {
    		$ruta = $pos[0];
    	}
    	if ($ruta != "") {
    		$ok = true;
    	}
    }
    //standar
    if (!isset($ok)) {
        //si no tiene una canalizacion propia el cliente compruebo si hay una maestra
    	$consulta = "SELECT "
    	. "rutas.idRuta "
    	. "FROM enrutamientos rutas "
    	. "WHERE (rutas.idServicio='$servicio' OR "
    	. "rutas.idPoblacion='$idPoblacion'  OR "
    	. "rutas.idProvincia='$idProvincia') AND "
    	. "rutas.pesoDesde<='$peso' AND "
    	. "rutas.pesoHasta>='$peso'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$ruta = $pos[0];
    	}
    	if ($ruta != "") {
    		$ok = true;
    	}
    }
    if (!isset($ok) && (mb_strtoupper($pais, 'UTF-8') == "ESPAÑA" || mb_strtoupper($pais, 'UTF-8') == "ANDORRA" || mb_strtoupper($pais, 'UTF-8') == "PORTUGAL")) {
        //si tampoco tenemos enrutamento maestro capturo la ruta predeterminada
    	$consulta = "SELECT idRuta FROM rutas WHERE predefinida='S'";
        //////var_dump($consulta);
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$ruta = $pos[0];
    	}
    	if ($ruta != "") {
    		$ok = true;
    	}
    } else if (!isset($ok)) {
    	$ruta = '6';
    }
    if ((mb_strtoupper($pais, 'UTF-8') != "ESPAÑA" && mb_strtoupper($pais, 'UTF-8') != "ANDORRA" && $ruta == '6')) {
    	if ((mb_strtoupper($pais, 'UTF-8') == "PORTUGAL")) {

    		$consulta = "select mapeo,
    		horario
    		from `rutasservicios`
    		where idruta = $ruta and
    		idservicio = '$servicio'";
    		$result = mysqli_query($link, $consulta);
    		if ($pos = mysqli_fetch_array($result)) {
    			$ser = $pos['mapeo'];
    			$hor = $pos['horario'];
    		}
    	} else {
    		$consulta = "select idRuta
    		from `serviciosinternacional`
    		where idservicio = '$servicio';";
    		$result = mysqli_query($link, $consulta);
    		if ($pos = mysqli_fetch_array($result)) {
    			$ruta = $pos['idRuta'];
    		}
            //si es un pais distinto a españa, y es ruta 6 va por WS.
    		$consulta = "select mapeo,
    		horario
    		from `rutasserviciosinternacional`
    		where idruta = $ruta and
    		idservicio = '$servicio'";
    		$result = mysqli_query($link, $consulta);
    		if ($pos = mysqli_fetch_array($result)) {
    			$ser = $pos['mapeo'];
    			$hor = $pos['horario'];
    		}
    	}

    	$bultosReales = $bultos;
    	$sigue = true;
    	if ($permisoMultiBulto == "1" || $permisoMultiBulto == 1) {
    		$veces = $bultos;
    		$peso = $peso / $veces;
    	} else {
    		$veces = 1;
    	}
    	$bultos = 1;
    	$peso = round($peso, 2);
    	$maxId = 0;
    	$selectMaxIdGrupo = "select max(idgrupo) from `albaranes_agrupacion_internacional`";
    	$result = mysqli_query($link, $selectMaxIdGrupo);
    	while ($pos = mysqli_fetch_array($result)) {
    		$maxId = $pos[0] + 1;
    	}


    	$consulta = "select gls
    	from `paises`
    	where nombre = '$pais'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$ccc = $pos['gls'];			
    	}
        //select de la key del cliente
        //Cogemos el UID del cliente
    	$consulta = "select c.`uidasmgls`, c.`526uidasmgsl`
    	from `clientes` c
    	where c.`idcliente` = '$idCliente'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		if ($idEmpresa == "SAB") {
    			$uuiidd = $pos['526uidasmgsl'];
//            $cuenta = "5111002C-0317-401B-9C99-B7BA11ACD276";
//            $usuario = "Test_526";
//            $password = "r2KFjyty";
//            $plaza = "526";
    		} else {
    			$uuiidd = $pos['uidasmgls'];
//            $cuenta = "B10D22C0-5EFA-4799-B59F-027F462ACDC1";
//            $usuario = "Test_739";
//            $password = "test739-x";
//            $plaza = "739";
    		}
    	}


	
        //Capturamos el numero de albaran del CLIENTE

    	for ($i = 0; $i < $veces; $i++) {

    		if ($sigue) {
    			$consulta212 = "SELECT albaran, subAlbaran FROM clientes WHERE idCliente='$idCliente'";
    			$result899 = mysqli_query($link, $consulta212);

    			if ($pos899 = mysqli_fetch_array($result899)) {
    				$albaran = $pos899['albaran'];
    				$subAlbaran = $pos899['subAlbaran'];

                    //Comprobamos que el SUBALBARAN no sea '901', si lo fuera tenemos que capturar el siguiente ALBARAN de EMPRESA pertinente
    				if ($subAlbaran == 901) {
    					$subAlbaran = 100;
    					$consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
    					$result = mysqli_query($link, $consulta);

    					if ($pos = mysqli_fetch_array($result)) {
    						$albaranE = $pos['albaran'];
    						$newAlbaran = $albaranE + 1;
    						$albaran = $newAlbaran;

                            //Actulizamos el albaran de EMPRESA
    						$consulta = "UPDATE empresas SET albaran='$newAlbaran' WHERE idEmpresa='$idEmpresa'";
    						$result = mysqli_query($link, $consulta);

    						$newSubAlbaran = $subAlbaran + 1;

                            //Actulizamos el ALBARAN y SUBALBARAN del CLIENTE
    						$consulta = "UPDATE clientes SET albaran='$newAlbaran', subAlbaran='$newSubAlbaran' WHERE idCliente='$idCliente'";
    						$result = mysqli_query($link, $consulta);
    					}

                        //Si se trata de un SUBALBARAN distinto a 901
    				} else {
    					$newSubAlbaran = $subAlbaran + 1;

                        //Actualizamos el ALBARAN y SUBALBARAN del CLIENTE
    					$consulta = "UPDATE clientes SET subAlbaran='$newSubAlbaran' WHERE idCliente='$idCliente'";
    					$result = mysqli_query($link, $consulta);
    				}

                    //Si no tubiera ningun albaran (primer envio del cliente) cogemos el siguiente de la empresa.
    				if (empty($albaran)) {
    					$subAlbaran = 100;

    					$consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
    					$result = mysqli_query($link, $consulta);

    					if ($pos = mysqli_fetch_array($result)) {
    						$albaran = $pos['albaran'];
    						$newAlbaran = $albaran + 1;
    						$newSubAlbaran = $subAlbaran + 1;

    						$consulta = "UPDATE clientes SET albaran='$albaran', subAlbaran='$newSubAlbaran' WHERE idCliente='$idCliente'";
    						$result = mysqli_query($link, $consulta);

                            //Actulizamos el ALBARAN de EMPRESA
    						$consulta = "UPDATE empresas SET albaran='$newAlbaran' WHERE idEmpresa='$idEmpresa'";
    						$result = mysqli_query($link, $consulta);
    					}
    				}
    			}


			

				

    			$error = "";
    			if ($telefonoDestino == "" || $movilDestino == "") {
    				if ($movilDestino != "") {
                        //ASIGNAMOS EL MOVIL AL TELEFONO
    					$telefonoDestino = $movilDestino;
    				} else {
    					$movilDestino = $telefonoDestino;
    				}
    				if ($telefonoDestino == "" || $movilDestino == "") {
    					$error = "Falta indicar un numero de telefono.";
    				}
    			}


			

    			if (empty($error)) {
                    //transmitir por WS a GLS
//91.126.38.178 

    				$url = "http://" . $ip . "/portugalFuera/ws_nuevo_envio_gls.php?"
    				. "key=impackta&"
    				. "uid=" . $uuiidd . "&"
    				. "pass=1524&"
    				. "fecha=" . urlencode($fechaBD) . "&"
    				. "bultos=" . urlencode($bultos) . "&"
    				. "peso=" . urlencode($peso) . "&"
    				. "nombreOrg=" . urlencode($remitente) . "&"
    				. "direccionOrg=" . urlencode($direccionOrigen) . "&"
    				. "poblacionOrg=" . urlencode($poblacionOrigen) . "&"
    				. "cpOrg=" . urlencode($codigopostalOrigen) . "&"
    				. "telefonoOrg=" . urlencode($telefonoOrigen) . "&"
    				. "emailOrg=" . urlencode($emailOrigen) . "&"
    				. "emailDst=" . urlencode($emailDestino) . "&"
    				. "servicio=" . urlencode($ser) . "&"
    				. "horario=" . urlencode($hor) . "&"
    				. "nombreDst=" . urlencode($destinatario) . "&"
    				. "direccionDst=" . urlencode($direccionDestino) . "&"
    				. "poblacionDst=" . urlencode($poblacionDestino) . "&"
    				. "cpDst=" . urlencode($codigopostalDestino) . "&"
    				. "codPaisOrg=34&"
    				. "codPaisDst=" . urlencode($ccc) . "&"
    				. "tfnoDst=" . urlencode($telefonoDestino) . "&"
    				. "ref=" . urlencode($albaran . $subAlbaran) . "&"
    				. "refCliente=" . urlencode($referencia) . "&"
    				. "atencionDe=" . urlencode($destinatario) . "&"
    				. "movilDst=" . urlencode($movilDestino) . "&"
    				. "etiqueta";
					
		
                    //var_dump($url);
    				$response_envio = file_get_contents($url);
    				$response_envio = nl2br($response_envio);
                    //var_dump($url);
                    //var_dump($response_envio);
    				$response_troceado = split(";", $response_envio);
    				$agencia_destino = split(":", $response_troceado[0])[1];
    				$respuesta = split(":", $response_troceado[1])[1];
    				$refC = $referencia;
    				$referenciaGLS = split(":", $response_troceado[2])[1];
    				$codigo_de_barras = split(":", $response_troceado[3])[1];
    				$uid = split(":", $response_troceado[5])[1];
    				$etiqueta = split(":", $response_troceado[6])[1];
                    //si la respuesta del ws es 0 (correcto) y tenemos uid (no vacio)
    				if (trim($respuesta) == 0 && $uid != NULL) {
                        //var_dump("aunque es null entro como un campeon");
    					$internacional = true;
    					$grabar = true;
                        //capturo la agencia que soy en la ruta seleccionada
    					$consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa' AND idRuta='$ruta'";
    					$result = mysqli_query($link, $consulta);
    					if ($pos = mysqli_fetch_array($result)) {
    						$aCargo = $pos['idAgencia'];
    						$aOrigen = $pos['idAgencia'];
    						if ($ruta == '6') {
//                        $agencia_destino = $aCargo;
    							if ($idEmpresa == "SAB") {
    								$aCargo = "X27";
    								$aOrigen = "X27";
    							}
    							$internacional = true;
                                //primero hacemo la consulta sin tipos de resticcion en el cp
    							$consulta = "SELECT p.`zonaimpackta`
    							FROM `paisesinternacional` p
    							WHERE p.`nombre` = '$pais' AND
    							p.`idservicioimpackta` = '$servicio' AND
    							p.`idruta` = '$ruta'";
    							$result = mysqli_query($link, $consulta);
    							$acumulador = 0;
    							while ($pos = mysqli_fetch_array($result)) {
    								$idZona = $pos[0];
    								$acumulador++;
    							}
                                //si entra aqui significa que encontramos mas de una zona para este caso.
                                //miramos por CP
    							if ($acumulador > 1) {
    								$consulta = "SELECT p.`zonaimpackta`
    								FROM `paisesinternacional` p
    								WHERE p.`nombre` = '$pais' AND
    								p.`idservicioimpackta` = '$servicio' AND
    								p.`idruta` = '$ruta' AND
    								SUBSTRING('$cpDestino', 1, (
    								SELECT LENGTH(f.cppaisdesde)
    								FROM `paisesinternacional` f
    								WHERE f.`nombre` = '$pais' AND
    								f.`idservicioimpackta` = '$servicio' AND
    								f.`idruta` = '$ruta'
    								ORDER BY 1 DESC
    								LIMIT 1
    								)) BETWEEN p.`cppaisdesde` AND
    								p.`cppaishasta`";
    								$result = mysqli_query($link, $consulta);
    								$acumulador = 0;
    								while ($pos = mysqli_fetch_array($result)) {
    									$idZona = $pos[0];
    									$acumulador++;
    								}
    							}
                                //si el acumilador vale 0 buscaremos que el codigo postal sea null
                                //esto quiere decir que tiene exepciones, pero este cp no esta dentro de ellas.
    							if ($acumulador == 0) {
    								$consulta = "SELECT p.`zonaimpackta`
    								FROM `paisesinternacional` p
    								WHERE p.`nombre` = '$pais' AND
    								p.`idservicioimpackta` = '$servicio' AND
    								p.`idruta` = '$ruta' AND
    								p.`cppaisdesde` IS NULL";
    								$result = mysqli_query($link, $consulta);
    								$acumulador = 0;
    								while ($pos = mysqli_fetch_array($result)) {
    									$idZona = $pos[0];
    								}
    							}
    						} else if ($ruta == '5') {
    							$agencia_destino = 'MBXES';
    							$internacional = true;
    						} else if ($ruta == '4') {
    							$agencia_destino = 'PLWYS';
    							$internacional = true;
    						}
    					}
                        //COMPRUEBO SI TIENE UNA DIRECCION HABITUAL CON LOS DATOS INDICADOS, SI ES ASI AñADO LA IDDIRECCION AL ENVIO
    					$consulta = "SELECT idDireccionHabitual FROM direccioneshabituales WHERE idCliente='$idCliente' AND destinatario='$destinatario' AND direccion='$direccionDestino' AND poblacion='$poblacionDestino' AND codigoPostal='$cpDestino' AND telefono='$telefonoDestino' AND email='$emailDestino' AND movil='$movilDestino'";
    					$result = mysqli_query($link, $consulta);
    					if ($pos = mysqli_fetch_array($result)) {
    						$idDireccionHabitual = $pos[0];
    					}
    					$peso = str_replace(",", ".", $peso);
    					$rembolso = str_replace(",", ".", $rembolso);
    					$comision = str_replace(",", ".", $comision);
    					if ($corPeso != 0)
    						$peso = $peso / $corPeso;
    					if ($corRembolso != 0)
    						$rembolso = $rembolso / $corRembolso;
    					$remitente = str_replace("'", "''", $remitente);
    					$direccionOrigen = str_replace("'", "''", $direccionOrigen);
    					$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
    					$observaciones = str_replace("'", "''", $observaciones);
    					$inactivo = "0";
    					if ($idCliente == "50033") {
    						$inactivo = "1";
    					}
                        //////var_dump("Entro aqui para grabar portugal");
    					$consulta = "INSERT INTO albaranes("
    					. "tipo, "
    					. "albaran, "
    					. "subAlbaran, "
    					. "albaranPortugal, "
    					. "idEmpresa, "
    					. "aCargo, "
    					. "aOrigen, "
    					. "ruta, "
    					. "referencia, "
    					. "usuario, "
    					. "fecha, "
    					. "idCliente, "
    					. "codigoDepartamento, "
    					. "remitente, "
    					. "codigoPostalOrigen, "
    					. "poblacionOrigen, "
    					. "direccionOrigen, "
    					. "telefonoOrigen, "
    					. "emailOrigen, "
    					. "destinatario, "
    					. "codigoPostalDestino, "
    					. "poblacionDestino, "
    					. "idZona, "
    					. "idProvincia, "
    					. "direccionDestino, "
    					. "telefonoDestino, "
    					. "movilDestino, "
    					. "emailDestino, "
    					. "aDestino, "
    					. "kilometros, "
    					. "servicio, "
    					. "peso, "
    					. "bultos, "
    					. "observaciones, "
    					. "rembolso, "
    					. "comision, "
    					. "cobrarDestino, "
    					. "portes, "
    					. "importePortes, "
    					. "retorno, "
    					. "sabado, "
    					. "albaranCliente, "
    					. "avisoSMS, "
    					. "avisoEmailDestino, "
    					. "avisoEmailOrigen, "
    					. "grabacion, "
    					. "transmitido, "
    					. "idUsuario, "
    					. "valor, "
    					. "anticipo, "
    					. "idDireccionHabitual, "
    					. "descripcionmercancia, "
    					. "paisDestino, "
    					. "tipoSeguro,"
    					. "inactivo) "
    					. "VALUES('Y' ,"
    					. "'$albaran', "
    					. "'$subAlbaran', "
    					. "'$albaranPortugal', "
    					. "'$idEmpresa', "
    					. "'$aCargo', "
    					. "'$aOrigen', "
    					. "'$ruta', "
    					. "'" . trim(addslashes($referencia)) . "', "
    					. "'$nombreUsuario', "
    					. "'$fechaBD', "
    					. "'$idCliente', "
    					. "'$codigoDepartamento', "
    					. "'$remitente', "
    					. "'$codigopostalOrigen', "
    					. "'$poblacionOrigen', "
    					. "'$direccionOrigen', "
    					. "'$telefonoOrigen', "
    					. "'$emailOrigen', "
    					. "'" . addslashes($destinatario) . "', "
    					. "'$codigopostalDestino', "
    					. "'" . addslashes($poblacionDestino) . "', "
    					. "'$idZona', "
    					. "'$idProvincia', "
    					. "'" . addslashes($direccionDestino) . "', "
    					. "'$telefonoDestino', "
    					. "'$movilDestino', "
    					. "'$emailDestino', '"
    					. trim($agencia_destino) . "',"
    					. "'0',"
    					. "'$servicio', "
    					. "'$peso', "
    					. "'$bultos', "
    					. "'" . addslashes($observaciones) . "', "
    					. "'$rembolso', "
    					. "'0', "
    					. "'N', "
    					. "'$portes', "
    					. "'0', "
    					. "'$retorno', "
    					. "'$sabado', "
    					. "'$albaranCliente', "
    					. "'$avisoSMS', "
    					. "'$avisoEmailDestino', "
    					. "'$avisoEmailOrigen', "
    					. "'CWI', "
    					. "'S', "
    					. "'$idUsuario', "
    					. "'$valor', "
    					. "'$anticipo', ";
    					if ($idDireccionHabitual == "") {
    						$consulta = $consulta . " NULL, '$descEnvio', '" . trim($pais) . "', '1', '$inactivo')";
    					} else {
    						$consulta = $consulta . " '$idDireccionHabitual', '$descEnvio', '" . trim($pais) . "', '1', '$inactivo')";
    					}
                        //var_dump($consulta);
    					$NOintegridad = "SET FOREIGN_KEY_CHECKS=0;";
    					$SIintegridad = "SET FOREIGN_KEY_CHECKS=1;";
    					$result = mysqli_query($link, $NOintegridad);
    					$result = mysqli_query($link, $consulta);
    					$result = mysqli_query($link, $SIintegridad);

    					if (mb_strtoupper($pais, 'UTF-8') == "PORTUGAL") {
    						$consulta = "UPDATE albaranes SET tipo='E', transmitido = 'S', servicio='48P' WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
    					} else {
    						$consulta = "UPDATE albaranes SET tipo='Y', transmitido = 'S' WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
    					}
    					$result = mysqli_query($link, $consulta);

                        //generacion del trafico
                        //
    					if (mb_strtoupper($pais, 'UTF-8') == "PORTUGAL") {
    						$consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$idCliente' AND fecha='$fechaBD' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo='NOR'";
    					}else{
    						$consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$idCliente' AND fecha='$fechaBD' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo=(SELECT idTraficoTipo FROM serviciosinternacional WHERE idServicio='$servicio')";	
    					}

    					$result = mysqli_query($link, $consulta);
    					if ($pos = mysqli_fetch_array($result)) {
    						$idTrafico = $pos[0];
    					} else {

    						if ($idCliente == "9000" || $idCliente == "4666" ) {
                                //capturamos la hora de base de datos
    							$consulta = "select DATE_FORMAT(NOW(), '%H'), DATE_FORMAT(NOW(), '%i')";
    							$result = mysqli_query($link, $consulta);
    							if ($pos = mysqli_fetch_array($result)) {
    								$hora = $pos[0];
    								$min = $pos[1];
    							}

    							if ((intval($hora) < 12) || (intval($hora) == 12 && intval($min) == 0)) {
    								$cambiaHora = true;
    							}
    						}

    						$consulta = "SELECT tth.desde, tth.hasta, tth.idTraficoTipo FROM traficotipohorarios tth JOIN serviciosinternacional s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' ORDER BY tth.desde DESC";
    						$result = mysqli_query($link, $consulta);
    						if ($pos = mysqli_fetch_array($result)) {
    							$idTraficoTipo = $pos[2];
    							if ($cambiaHora == true) {
    								$desde = "12:00";
    								$hasta = "14:00";
    							} else {
    								$desde = $pos[0];
    								$hasta = $pos[1];
    							}
    							$idTrafico = 1;
    							$consulta = "SELECT MAX(idTrafico) FROM trafico";
    							$result = mysqli_query($link, $consulta);
    							if ($pos = mysqli_fetch_array($result)) {
    								$idTrafico = $pos[0];
    								$idTrafico = $idTrafico + 1;
    								$consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen) VALUES('$idTrafico', '$idTraficoTipo', '$idEmpresa', '$idCliente', '', '$fechaBD', '$desde', '$hasta', '$idOrigen')";
    								$result = mysqli_query($link, $consulta);
    							}
    						}
    					}
    					$consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$idTrafico','$albaran','$subAlbaran')";
    					$result = mysqli_query($link, $consulta);

                        //insertamos en la nueva tabla el grupo de albaranes.

    					$selectMaxIdGrupo = "INSERT INTO `albaranes_agrupacion_internacional` (`idgrupo`,`serviciocompleto`) VALUE ('$maxId', '$albaran" . "$subAlbaran ');";
    					$result = mysqli_query($link, $selectMaxIdGrupo);




    					if ($ruta == "6") {
    						$consultaDigito = "SELECT `digitocontrolGLS`('" . trim($codigo_de_barras) . "001')";
    						$result = mysqli_query($link, $consultaDigito);
    						while ($pos = mysqli_fetch_array($result)) {
    							$a = $pos[0];
    							$codigo_de_barras = $codigo_de_barras . "001" . $a;
    						}

    						$selectInsertOrUpdateMatchingAlbRuta = "INSERT INTO matchingalbruta (idruta, albmyimpackta, bulto ,albruta, guid, idusuario) VALUE 
    						( '6', '" . $albaran . $subAlbaran . "', '$bultos', '" . trim($codigo_de_barras) . "', '" . trim($uid) . "', '" . $_SESSION["idCliente"] . "') ON DUPLICATE KEY UPDATE   albruta='" . trim($codigo_de_barras) . "', guid='" . trim($uid) . "', idusuario= 'SBESCRITO'";
    						$result = mysqli_query($link, $selectInsertOrUpdateMatchingAlbRuta);
    					}
    				} else {
    					$peso = str_replace(",", ".", $peso);
    					$rembolso = str_replace(",", ".", $rembolso);
    					$comision = str_replace(",", ".", $comision);
    					if ($corPeso != 0)
    						$peso = $peso / $corPeso;
    					if ($corRembolso != 0)
    						$rembolso = $rembolso / $corRembolso;
    					$remitente = str_replace("'", "''", $remitente);
    					$direccionOrigen = str_replace("'", "''", $direccionOrigen);
    					$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
    					$observaciones = str_replace("'", "''", $observaciones);
    					$bultos = $bultosReales;
    					$peso = $peso * $bultos;
    					$linea = $linea + 1;
                        //SELECT CAMBIADA
    					$consulta = "INSERT INTO albaraneserror(albaran, subAlbaran, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, portes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, linea, error, fichero, grabacion, idOrigen, pais) VALUES ('$albaran', '$subAlbaran', '$idEmpresa', '$aCargo', '$aOrigen', '$ruta', '" . addslashes($referencia) . "', '$nombreUsuario', '$fechaBD', '$idCliente', '$codigoDepartamento', '$remitente', '$codigopostalOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$emailOrigen', '" . addslashes($destinatario) . "', '$codigopostalDestino', '" . addslashes($poblacionDestino) . "', '$idZona', '$idProvincia', '" . addslashes($direccionDestino) . "', '$telefonoDestino', '$movilDestino', '$emailDestino', '$aDestino', '$kilometros', '$servicio', '$peso', '$bultos', '" . addslashes($observaciones) . "', '$rembolso', '0', '$portes', '$retorno', '$sabado', '$albaranCliente', '$avisoSMS', '$avisoEmailDestino', '$avisoEmailOrigen', '$linea', '$falloAlbaran', '', 'CI', '$idOrigen', '$pais')";
    					$result = mysqli_query($link, $consulta);
    					$sigue = false;
    				}
    			}else {
    				$bultos = $bultosReales;
    				$peso = $peso * $bultos;
    				$consulta = "INSERT INTO albaraneserror(albaran, subAlbaran, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, portes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, linea, error, fichero, grabacion, idOrigen, pais) VALUES ('$albaran', '$subAlbaran', '$idEmpresa', '$aCargo', '$aOrigen', '$ruta', '" . addslashes($referencia) . "', '$nombreUsuario', '$fechaBD', '$idCliente', '$codigoDepartamento', '$remitente', '$codigopostalOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$emailOrigen', '" . addslashes($destinatario) . "', '$codigopostalDestino', '" . addslashes($poblacionDestino) . "', '$idZona', '$idProvincia', '" . addslashes($direccionDestino) . "', '$telefonoDestino', '$movilDestino', '$emailDestino', '$aDestino', '$kilometros', '$servicio', '$peso', '$bultos', '" . addslashes($observaciones) . "', '$rembolso', '0', '$portes', '$retorno', '$sabado', '$albaranCliente', '$avisoSMS', '$avisoEmailDestino', '$avisoEmailOrigen', '$linea', '$falloAlbaran', '', 'CI', '$idOrigen', '$pais')";
    				$result = mysqli_query($link, $consulta);
    			}
                // if ($permisoMultiBulto == "1" || $permisoMultiBulto == 1) {
                //     $subAlbaran += 1;
                // }
    		}
    	}
        //} else if ((mb_strtoupper($pais, 'UTF-8') != "ESPAÑA" && mb_strtoupper($pais, 'UTF-8') != "ANDORRA" && $ruta == '5')) {
        //////////////////////////////RUTA 5 internacional
    } else {
        //ESPAÑA///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        //capturo la agencia que soy en la ruta seleccionada
    	$consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa' AND idRuta='$ruta'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$aCargo = $pos['idAgencia'];
    		$aOrigen = $pos['idAgencia'];
    	} else {
    		$falloAlbaran = $falloAlbaran . "En la ruta: $ruta no tienes una agencia mapeada<br/>";
    		$importado = false;
    	}
        //capturo la agencia que reparte en la poblacion y ruta seleccionada
    	$consulta = "SELECT agencias.idAgencia, canalizaciones.kms, canalizaciones.idZona FROM canalizaciones, agencias WHERE agencias.idAgencia=canalizaciones.idAgencia AND idPoblacion='$idPoblacion' AND canalizaciones.idRuta='$ruta'";
    	$result = mysqli_query($link, $consulta);
    	if ($pos = mysqli_fetch_array($result)) {
    		$aDestino = $pos[0];
    		$kilometros = $pos[1];
    		$idZona = $pos[2];
    	} else {
    		$falloAlbaran = $falloAlbaran . "No se encuentra la agencia de destino para la ruta: $ruta en la poblacion: $poblacionDestino - $codigopostalDestino<br/>";
    		$importado = false;
    	}
        //si tiene referencia unica compruebo que no exista ya el envio
    	if ($referenciaUnica == "S") {
    		$consulta = "SELECT referencia FROM albaranes WHERE anulado='0' AND referencia='$referencia' AND idCliente='$idCliente'";
    		$result = mysqli_query($link, $consulta);
    		if ($pos = mysqli_fetch_array($result)) {
    			$falloAlbaran = $falloAlbaran . "La referencia: $referencia ya existe<br/>";
    			$importado = false;
    		}
    	}
    	$peso = str_replace(",", ".", $peso);
    	$rembolso = str_replace(",", ".", $rembolso);
    	$comision = str_replace(",", ".", $comision);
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
        //si el albaran esta vacio es que es el primero que graba con lo cual capturo el de la empresa
    	if (empty($albaran)) {
    		$subAlbaran = "100";
    		$consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
    		$result = mysqli_query($link, $consulta);
    		if ($pos = mysqli_fetch_array($result)) {
    			$albaran = $pos['albaran'];
    		}
    		$albaranNext = $albaran;
    		$albaranNext = $albaranNext + 1;
    		$actualizarWidget = "UPDATE empresas SET albaran='$albaranNext' WHERE idEmpresa='$idEmpresa'";
    		$result = mysqli_query($link, $actualizarWidget);
    		$actualizarWidget = "UPDATE clientes SET albaran='$albaran', subAlbaran='101' WHERE idCliente='$idCliente'";
    		$result = mysqli_query($link, $actualizarWidget);
    	} else {
            //si es el ultimo subalbaran capturo el nuevo albaran
    		if ($subAlbaran == "901") {
    			$subAlbaran = "100";
    			$consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
    			$result = mysqli_query($link, $consulta);
    			if ($pos = mysqli_fetch_array($result)) {
    				$albaran = $pos['albaran'];
    			}
    			$albaranNext = $albaran;
    			$albaranNext = $albaranNext + 1;
    			$actualizarWidget = "UPDATE empresas SET albaran='$albaranNext' WHERE idEmpresa='$idEmpresa'";
    			$result = mysqli_query($link, $actualizarWidget);
    			$actualizarWidget = "UPDATE clientes SET albaran='$albaran', subAlbaran='101' WHERE idCliente='$idCliente'";
    			$result = mysqli_query($link, $actualizarWidget);
    		} else {
                //si no es el siguiente capturo el albaran y sub albaran del cliente
    			$subAlbaranNext = $subAlbaran + 1;
    			$actualizarWidget = "UPDATE clientes SET albaran='$albaran', subAlbaran='$subAlbaranNext' WHERE idCliente='$idCliente'";
    			$result = mysqli_query($link, $actualizarWidget);
    		}
    	}
    	if ($importado == true) {
    		if (strlen($codigopostalDestino) == 4 && $ruta == "1") {
                //MAPEO EL SERVICIO PARA QUE SEA EL DE TOURLINE
    			$consulta = "SELECT mapeo FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='$ruta'";
    			$result = mysqli_query($link, $consulta);
    			if ($pos = mysqli_fetch_array($result)) {
    				$servicioPT = $pos['mapeo'];
    			}
    			if ($retorno == "S")
    				$retornoPT = true;
    			else
    				$retornoPT = false;
    			if ($sabado == "S")
    				$sabadoPT = true;
    			else
    				$sabadoPT = false;
    			if ($albaranCliente == "S")
    				$albaranClientePT = true;
    			else
    				$albaranClientePT = false;
    			if ($avisoSMS == "S")
    				$avisoSmsDestinoPT = true;
    			else
    				$avisoSmsDestinoPT = false;
    			if ($avisoEmailDestino == "S")
    				$avisoEmailDestinoPT = true;
    			else
    				$avisoEmailDestinoPT = false;
    			if ($avisoEmailOrigen == "S")
    				$avisoEmailOrigenPT = true;
    			else
    				$avisoEmailOrigenPT = false;
    			$fechaPortugal = str_replace("/", "-", $fechaBD);
    			$bultosPT = (int) $bultos;
    			$pesoPT = (float) $peso;
    			$reembolsoPT = (float) $rembolso;
                //91.126.38.178
    			$url = "http://" . $ip . "/portugalFuera/nuevoEnvioPortugal.php?cliente=" . urlencode($idCliente) . "&emailOrigen=" . urlencode($emailOrigen) . "&departamento=" . urlencode($departamento) . "&referencia=" . urlencode($referencia) . "&bultos=" . $bultosPT . "&albaranCliente=" . $albaranClientePT . "&direccionDestino=" . urlencode($direccionDestino) . "&emailDestino=" . urlencode($emailDestino) . "&avisoEmailDestino=" . $avisoEmailDestinoPT . "&movilDestino=" . urlencode($movilDestino) . "&destinatario=" . urlencode($destinatario) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&codigoPostalDestino=" . $codigopostalDestino . "&avisoSms=" . $avisoSmsDestinoPT . "&poblacionDestino=" . urlencode($poblacionDestino) . "&reembolso=" . $reembolsoPT . "&retorno=" . $retornoPT . "&sabado=" . $sabadoPT . "&direccionOrigen=" . urlencode($direccionOrigen) . "&avisoEmailOrigen=" . $avisoEmailOrigenPT . "&remitente=" . urlencode($remitente) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&codigoPostalOrigen=" . $codigopostalOrigen . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . $fechaPortugal . "&servicio=" . $servicioPT . "&peso=" . $pesoPT . "&empresa=" . $idEmpresa;
    			$envioPortugal = file_get_contents($url);
                $envioPortugal = nl2br($envioPortugal); //Transforma todos los saltos de linea en tag <br/>
                //SEPARO LAS LINEAS DEL FICHERO
                $respuesta = split('<br />', $envioPortugal);
                //SI EN LA POSICION 0 ME DEVUELVE OK ES QUE SE HA CREADO CORRECTAMENTE EL ENVIO A PORTUGAL
                if (trim($respuesta[4]) == "OK") {
                	$importado = true;
                	$albaran = substr(trim($respuesta[5]), 12, 7);
                	$subAlbaran = substr(trim($respuesta[5]), 19, 3);
                	$albaranPortugal = trim($respuesta[6]);
                	$consulta = "INSERT INTO albaranes(albaran,subAlbaran,albaranPortugal,idEmpresa,aCargo,aOrigen,ruta,referencia,usuario,fecha,idCliente,codigoDepartamento,remitente,codigoPostalOrigen,poblacionOrigen,direccionOrigen,telefonoOrigen,emailOrigen,destinatario,codigoPostalDestino,poblacionDestino,idZona,idProvincia,direccionDestino,telefonoDestino,movilDestino,emailDestino,aDestino,kilometros,servicio,peso,bultos,observaciones,rembolso,comision,cobrarDestino,portes,importePortes,retorno,sabado,albaranCliente,avisoSMS,avisoEmailDestino,avisoEmailOrigen,grabacion,transmitido, idUsuario) VALUES('$albaran','$subAlbaran','$albaranPortugal','$idEmpresa','$aCargo','$aOrigen','$ruta','" . addslashes($referencia) . "','$nombreUsuario','$fechaBD','$idCliente','$codigoDepartamento','$remitente','$codigopostalOrigen','$poblacionOrigen','$direccionOrigen','$telefonoOrigen','$emailOrigen','" . addslashes($destinatario) . "','$codigopostalDestino','" . addslashes($poblacionDestino) . "','$idZona','$idProvincia','" . addslashes($direccionDestino) . "','$telefonoDestino','$movilDestino','$emailDestino','$aDestino','$kilometros','$servicio','$peso','$bultos','" . addslashes($observaciones) . "','$rembolso','0','N','$portes','0','$retorno','$sabado','$albaranCliente','$avisoSMS','$avisoEmailDestino','$avisoEmailOrigen','CWI','S', '$idUsuario')";
                	$result = mysqli_query($link, $consulta);
                	$agrupar = false;
                	array_push($GLOBALS['etiquetas'], $albaran . $subAlbaran);
                }
            } else {
                ////var_dump("cp + de 4");
            	$agrupar = false;
                //si tiene agrupacion compruebo si hay un envio igual
            	if ($agrupacion == "S") {
                    //////var_dump("agrupaciopn S");
            		$consulta = "SELECT albaran, subAlbaran, peso, bultos, rembolso, COUNT(albaran) FROM albaranes WHERE anulado='0' AND fecha='$fechaBD' AND servicio='$servicio' AND destinatario='$destinatario' AND codigoPostalDestino='$codigopostalDestino' AND poblacionDestino='$poblacionDestino' AND direccionDestino='$direccionDestino' AND anulado='0'";
            		$result = mysqli_query($link, $consulta);
            		if ($pos = mysqli_fetch_array($result)) {
            			if ($pos[5] == 1) {
            				$peso = $peso + $pos['peso'];
            				$bultos = $bultos + $pos['bultos'];
            				$rembolso = $rembolso + $pos['rembolso'];
            				$albaran = $pos['albaran'];
            				$subAlbaran = $pos['subAlbaran'];
            				$agrupar = true;
            			}
            		}
            	}
            	if ($agrupar == false) {
            		if ($idEmpresa == "MAYRIT" && ($idProvincia == "08" || $idProvincia == "17" || $idProvincia == "25" || $idProvincia == "43")) {
            			$idZona = "PEN";
            		} elseif ($idEmpresa == "MAYRIT" && $idProvincia == "28") {
            			$idZona = "PRO";
            		}
            		$peso = str_replace(",", ".", $peso);
            		$rembolso = str_replace(",", ".", $rembolso);
            		$comision = str_replace(",", ".", $comision);
            		if ($corPeso != 0)
            			$peso = $peso / $corPeso;
            		if ($corRembolso != 0)
            			$rembolso = $rembolso / $corRembolso;
            		$remitente = str_replace("'", "''", $remitente);
            		$direccionOrigen = str_replace("'", "''", $direccionOrigen);
            		$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
            		$observaciones = str_replace("'", "''", $observaciones);
            		if ($idEmpresa == "SAB") {
            			$aCargo = "X27";
            			$aOrigen = "X27";
            		}
            		$inactivo = "0";
            		if ($idCliente == "50033") {
            			$inactivo = "1";
            		}
            		$consulta = "INSERT INTO albaranes(albaran,subAlbaran,idEmpresa,aCargo,aOrigen,ruta,referencia,usuario,fecha,idCliente,codigoDepartamento,remitente,codigoPostalOrigen,poblacionOrigen,direccionOrigen,telefonoOrigen,emailOrigen,destinatario,codigoPostalDestino,poblacionDestino,idZona,idProvincia,direccionDestino,telefonoDestino,movilDestino,emailDestino,aDestino,kilometros,servicio,peso,bultos,observaciones,rembolso,comision,cobrarDestino,portes,importePortes,retorno,sabado,albaranCliente,avisoSMS,avisoEmailDestino,avisoEmailOrigen,grabacion, idUsuario, inactivo) VALUES('$albaran','$subAlbaran','$idEmpresa','$aCargo','$aOrigen','$ruta','" . addslashes($referencia) . "','$nombreUsuario','$fechaBD','$idCliente','$codigoDepartamento','$remitente','$codigopostalOrigen','$poblacionOrigen','$direccionOrigen','$telefonoOrigen','$emailOrigen','" . addslashes($destinatario) . "','$codigopostalDestino','" . addslashes($poblacionDestino) . "','$idZona','$idProvincia','$direccionDestino','$telefonoDestino','$movilDestino','$emailDestino','$aDestino','$kilometros','$servicio','$peso','$bultos','" . addslashes($observaciones) . "','$rembolso','0','N','$portes','0','$retorno','$sabado','$albaranCliente','$avisoSMS','$avisoEmailDestino','$avisoEmailOrigen','CWI', '$idUsuario', '$inactivo')";
                    ////var_dump($consulta);
            		$result = mysqli_query($link, $consulta);
            	} else {
            		$consulta = "UPDATE albaranes SET peso='$peso', bultos='$bultos', rembolso='$rembolso', fechaModificacion=CURRENT_TIMESTAMP() WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
            		$result = mysqli_query($link, $consulta);
            		if ($ruta == "6") {
            			if ($idEmpresa == "SAB") {
            				$consulta = "call `accionalbaranmayoristaV2_526`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', 'AGR.IMP', 'NACIONAL', ' ');";
            			}else if ($idEmpresa == "GLSPAM") {
            				$consulta = "call `albaranCarrierExterno`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', 'AGR.IMP', 'NACIONAL', ' ');";
            			} else {
            				$consulta = "call `accionalbaranmayoristaV2`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', 'AGR.IMP', 'NACIONAL', ' ');";
            			}
                        //CODIGO FRANCISCO
                        //var_dump($consulta);
            			if ($sentencia = mysqli_prepare($link, $consulta)) {
            				/* ejecutar la sentencia */
            				mysqli_stmt_execute($sentencia);
            				/* vincular las variables de resultados */
            				mysqli_stmt_bind_result($sentencia, $rrr);
            				/* obtener los valores */
            				while (mysqli_stmt_fetch($sentencia)) {
                                //printf("(%s)\n", $rrr);
                                //array_push($alb, $pos->albruta);
            					array_push($alb, $rrr);
            				}
            				/* cerrar la sentencia */
            				mysqli_stmt_close($sentencia);
            			}
                        //$consulta = "update matchingalbruta set guid = 'PIPO' where albmyimpackta = '" . $albaran . $subAlbaran . "'";
                        //$result = mysqli_query($link, $consulta);
            		}
            	}
            	array_push($GLOBALS['etiquetas'], $albaran . $subAlbaran);
            }
            //SI AL FINAL HE IMPORTADO GENERO EL TRAFICO
            if ($importado == true && $agrupar == false) {
            	$consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$idCliente' AND fecha='$fechaBD' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
            	$result = mysqli_query($link, $consulta);
            	if ($pos = mysqli_fetch_array($result)) {
            		$idTrafico = $pos[0];
            	} else {
            		$consulta = "SELECT tth.desde, tth.hasta, tth.idTraficoTipo FROM traficotipohorarios tth JOIN servicios s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' ORDER BY tth.desde DESC";
            		$result = mysqli_query($link, $consulta);
            		if ($pos = mysqli_fetch_array($result)) {
            			$idTraficoTipo = $pos[2];
            			$desde = $pos[0];
            			$hasta = $pos[1];
            			$idTrafico = 1;
            			$consulta = "SELECT MAX(idTrafico) FROM trafico";
            			$result = mysqli_query($link, $consulta);
            			if ($pos = mysqli_fetch_array($result)) {
            				$idTrafico = $pos[0];
            				$idTrafico = $idTrafico + 1;
            				$consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen) VALUES('$idTrafico', '$idTraficoTipo', '$idEmpresa', '$idCliente', '', '$fechaBD', '$desde', '$hasta', '$idOrigen')";
            				$result = mysqli_query($link, $consulta);
            			}
            		}
            	}
            	$consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$idTrafico','$albaran','$subAlbaran')";
            	$result = mysqli_query($link, $consulta);
                //matching albran ruta
            	$alb = [];
            	array_push($alb, "texto");
            	if ($ruta == "6") {
                    //CAMBIADA SELECT CALL ////////////////
            		if ($idEmpresa == "SAB") {
            			$consulta = "call `accionalbaranmayoristaV2_526`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', '" . $nombreUsuario . "', 'NACIONAL', ' ');";
            		}if ($idEmpresa == "GLSPAM") {
            			$consulta = "call `albaranCarrierExterno`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', '" . $nombreUsuario . "', 'NACIONAL', ' ');";
            		} else {
            			$consulta = "call `accionalbaranmayoristaV2`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', '" . $nombreUsuario . "', 'NACIONAL', ' ');";
            		}
                    ////var_dump($consulta);
            		$result = mysqli_query($link, $consulta);
            		while ($pos = mysqli_fetch_object($result)) {
            			$temp = [];
            			array_push($alb, $pos->albruta);
            		}
                    ////var_dump($alb);
            	}
            }
        } else {
        	if ($idEmpresa == "MAYRIT" && ($idProvincia == "08" || $idProvincia == "17" || $idProvincia == "25" || $idProvincia == "43")) {
        		$idZona = "PEN";
        	} elseif ($idEmpresa == "MAYRIT" && $idProvincia == "28") {
        		$idZona = "PRO";
        	}
        	$peso = str_replace(",", ".", $peso);
        	$rembolso = str_replace(",", ".", $rembolso);
        	$comision = str_replace(",", ".", $comision);
        	if ($corPeso != 0)
        		$peso = $peso / $corPeso;
        	if ($corRembolso != 0)
        		$rembolso = $rembolso / $corRembolso;
        	$remitente = str_replace("'", "''", $remitente);
        	$direccionOrigen = str_replace("'", "''", $direccionOrigen);
        	$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
        	$observaciones = str_replace("'", "''", $observaciones);
        	$linea = $linea + 1;
        	$consulta = "INSERT INTO albaraneserror(albaran, subAlbaran, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, portes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, linea, error, fichero, grabacion, idOrigen) VALUES ('$albaran', '$subAlbaran', '$idEmpresa', '$aCargo', '$aOrigen', '$ruta', '" . addslashes($referencia) . "', '$nombreUsuario', '$fechaBD', '$idCliente', '$codigoDepartamento', '$remitente', '$codigopostalOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$emailOrigen', '" . addslashes($destinatario) . "', '$codigopostalDestino', '" . addslashes($poblacionDestino) . "', '$idZona', '$idProvincia', '" . addslashes($direccionDestino) . "', '$telefonoDestino', '$movilDestino', '$emailDestino', '$aDestino', '$kilometros', '$servicio', '$peso', '$bultos', '" . addslashes($observaciones) . "', '$rembolso', '0', '$portes', '$retorno', '$sabado', '$albaranCliente', '$avisoSMS', '$avisoEmailDestino', '$avisoEmailOrigen', '$linea', '$falloAlbaran', '', 'CI', '$idOrigen')";
        	$result = mysqli_query($link, $consulta);
        }
    }
    return $importado;
}

?>