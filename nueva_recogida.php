<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

require('mailing/MailinV3.php');

$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];
$nombreUsuario = $_SESSION["nombreUsuario"];
$idUsuario = $_SESSION["idUsuario"];
$codigoUsuario = $_SESSION["codigo"];
$remitente = $_POST["remitente"];
$cpOrigen = $_POST["cpOrigen"];
$poblacionOrigen = $_POST["poblacionOrigen"];
$direccionOrigen = $_POST["direccionOrigen"];
$telefonoOrigen = $_POST["telefonoOrigen"];
$emailOrigen = $_POST["emailOrigen"];
$personaContacto = $_POST["personaContacto"];
$observacionesRecogida = $_POST["observacionesRecogida"];
$destinatario = $_POST["destinatario"];
$cpDestino = $_POST["cpDestino"];
$poblacionDestino = $_POST["poblacionDestino"];
$direccionDestino = $_POST["direccionDestino"];
$telefonoDestino = $_POST["telefonoDestino"];
$movilDestino = $_POST["movilDestino"];
$emailDestino = $_POST["emailDestino"];
$observacionesEnvio = $_POST["observacionesEnvio"];
$servicio = $_POST["servicio"];
$departamento = $_POST["departamento"];
$referencia = $_POST["referencia"];
$reembolso = $_POST["reembolso"];
$retorno = $_POST["retorno"];
$sabado = $_POST["sabado"];
$albaran_cliente = $_POST["albaran_cliente"];
$aviso_sms = $_POST["aviso_sms"];
$email_destino = $_POST["email_destino"];
$email_origen = $_POST["email_origen"];
$vehiculo = $_POST["vehiculo"];
$bultos = $_POST["bultos"];
$peso = $_POST["peso"];
$desde11 = $_POST["desde11"];
$desde12 = $_POST["desde12"];
$hasta11 = $_POST["hasta11"];
$hasta12 = $_POST["hasta12"];
$desde21 = $_POST["desde21"];
$desde22 = $_POST["desde22"];
$hasta21 = $_POST["hasta21"];
$hasta22 = $_POST["hasta22"];
$dia = $_POST["dia"];
$mes = $_POST["mes"];
$ano = $_POST["ano"];
$aOrigen = $_POST["aOrigen"];
$kmsOrigen = $_POST["kmsOrigen"];

if (isset($_POST["aDestino"])) {
    $aDestino = $_POST["aDestino"];
} else {
    $aDestino = "";
}

if (isset($_POST["kmsDestino"])) {
    $kmsDestino = $_POST["kmsDestino"];
} else {
    $kmsDestino = "";
}

$ruta = $_POST["ruta"];
$paisOrigen = $_POST["paisOrigen"];
$paisDestino = $_POST["paisDestino"];
$etiquetas = json_decode($_POST["etiquetas"], true);

$remitente = str_replace(str_split('\\/:"<>|'), '', $remitente);
$direccionOrigen = str_replace(str_split('\\/:"<>|'), '', $direccionOrigen);
$emailOrigen = str_replace(str_split('\\/:"<>|'), '', $emailOrigen);
$personaContacto = str_replace(str_split('\\/:"<>|'), '', $personaContacto);
$observacionesRecogida = str_replace(str_split('\\/:"<>|'), '', $observacionesRecogida);
$destinatario = str_replace(str_split('\\/:"<>|'), '', $destinatario);
$direccionDestino = str_replace(str_split('\\/:"<>|'), '', $direccionDestino);
$emailDestino = str_replace(str_split('\\/:"<>|'), '', $emailDestino);
$observacionesEnvio = str_replace(str_split('\\/:"<>|'), '', $observacionesEnvio);
$referencia = str_replace(str_split('\\/:"<>|'), '', $referencia);

//Reemplazamos el caracter ; para que cuando venga informado de GLS no rompa el fichero.
$remitente = str_replace(";", "-", $remitente);
$direccionOrigen = str_replace(";", "-", $direccionOrigen);
$destinatario = str_replace(";", "-", $destinatario);
$direccionDestino = str_replace(";", "-", $direccionDestino);
$observacionesRecogida = str_replace(";", "-", $observacionesRecogida);
$observacionesEnvio = str_replace(";", "-", $observacionesEnvio);
$referencia = str_replace(";", "-", $referencia);
$emailDestino = str_replace(";", "-", $emailDestino);

if (isset($_POST["trampilla"])) {
    $trampilla = $_POST["trampilla"];
}

if (isset($_POST["despaletizar"])) {
    $despalitizar = $_POST["despaletizar"];
}

if (isset($_POST["centrocoste"])) {
    $centroCoste = $_POST["centrocoste"];
} else {
    $centroCoste = "";
}

$cargokms = $_POST["kmsrecogida"];
if (isset($_POST["AdeudoFueraZona"])) {
    $cargozona = $_POST["AdeudoFueraZona"];
} else {
    $cargozona = false;
}



if ($retorno == "true")
    $retorno = "S";
else
    $retorno = "N";


if ($sabado == "true")
    $sabado = "S";
else
    $sabado = "N";


if ($albaran_cliente == "true")
    $albaran_cliente = "S";
else
    $albaran_cliente = "N";


if ($aviso_sms == "true")
    $aviso_sms = "S";
else
    $aviso_sms = "N";


if ($email_destino == "true")
    $email_destino = "S";
else
    $email_destino = "N";


if ($email_origen == "true")
    $email_origen = "S";
else
    $email_origen = "N";



if (strlen($desde11) == 1)
    $desde11 = "0" . $desde11;

if (strlen($desde12) == 1)
    $desde12 = "0" . $desde12;

if (strlen($hasta11) == 1)
    $hasta11 = "0" . $hasta11;

if (strlen($hasta12) == 1)
    $hasta12 = "0" . $hasta12;


if (strlen($desde21) == 1)
    $desde21 = "0" . $desde21;

if (strlen($desde22) == 1)
    $desde22 = "0" . $desde22;

if (strlen($hasta21) == 1)
    $hasta21 = "0" . $hasta21;

if (strlen($hasta22) == 1)
    $hasta22 = "0" . $hasta22;


$horaMinima = $desde11 . ":" . $desde12;
$horaMaxima = $hasta11 . ":" . $hasta12;
$horaMinima2 = $desde21 . ":" . $desde22;
$horaMaxima2 = $hasta21 . ":" . $hasta22;

if ($horaMinima2 == ":")
    $horaMinima2 = "";

if ($horaMaxima2 == ":")
    $horaMaxima2 = "";



$fechaRecogida = $ano . "/" . $mes . "/" . $dia;


$remitente = str_replace("'", "''", $remitente);
$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
$direccionOrigen = str_replace("'", "''", $direccionOrigen);
$personaContacto = str_replace("'", "''", $personaContacto);
$observacionesRecogida = str_replace("'", "''", $observacionesRecogida);
$destinatario = str_replace("'", "''", $destinatario);
$poblacionDestino = str_replace("'", "''", $poblacionDestino);
$direccionDestino = str_replace("'", "''", $direccionDestino);
$observacionesEnvio = str_replace("'", "''", $observacionesEnvio);
$referencia = str_replace("'", "''", $referencia);
$nombreUsuario = str_replace("'", "''", $nombreUsuario);

//Reemplazamos el caracter ; para que cuando venga informado de GLS no rompa el fichero.
$remitente = str_replace(";", "-", $remitente);
$direccionOrigen = str_replace(";", "-", $direccionOrigen);
$destinatario = str_replace(";", "-", $destinatario);
$direccionDestino = str_replace(";", "-", $direccionDestino);
$observacionesRecogida = str_replace(";", "-", $observacionesRecogida);
$observacionesEnvio = str_replace(";", "-", $observacionesEnvio);
$referencia = str_replace(";", "-", $referencia);
$emailDestino = str_replace(";", "-", $emailDestino);

if ($paisDestino == "ESPAÑA" && strlen($cpDestino) == 4) {
    $paisDestino = "PORTUGAL";
}



if ($paisOrigen == "ESPAÑA" && strlen($cpOrigen) == 4) {
    $paisOrigen = "PORTUGAL";
}


//COMPRUEBO SI EL CLIENTE TIENE FORZADA UNA CANALIZACION EN LA RECOGIDA
$consulta = "SELECT era.idAgencia, ccr.idPoblacion FROM clientescanalizacionesrecogidas ccr JOIN empresasrutasagencias era ON ccr.idEmpresa=era.idEmpresa WHERE ccr.idCliente='$idCliente' AND '$destinatario' LIKE concat('%',ccr.destinatario, '%') AND era.idRuta='$ruta'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $agencia = $pos[0];
    $idPoblacion = $pos[1];

    $consulta = "SELECT idPoblacion FROM poblaciones WHERE codigoPostal='$cpDestino' AND idPoblacion='$idPoblacion'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $aDestino = $agencia;
    }
}




//COMPRUEBO SI EL TIPO DE SERVICIO TIENE UN MAXIMO DE KILOGRAMOS
$consulta = "SELECT maxKgEnruta FROM servicios WHERE idServicio='$servicio' AND maxKg<'$peso' AND maxKgEnruta is not NULL";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $servicio = $pos['maxKgEnruta'];
}


$respuesta = array();




$idDireccionHabitualDestino = "";


$consulta = "SELECT idDireccionHabitual FROM direccioneshabituales WHERE idCliente='$idCliente' AND destinatario='$destinatario' AND direccion='$direccionDestino' AND poblacion='$poblacionDestino' AND codigoPostal='$cpDestino' AND telefono='$telefonoDestino' AND email='$emailDestino' AND movil='$movilDestino'";
$result = mysqli_query($link, $consulta);

if ($pos = mysqli_fetch_array($result))
    $idDireccionHabitualDestino = $pos[0];




$idDireccionHabitualOrigen = "";


$consulta = "SELECT idDireccionHabitual FROM direccioneshabituales WHERE idCliente='$idCliente' AND destinatario='$remitente' AND direccion='$direccionOrigen' AND poblacion='$poblacionOrigen' AND codigoPostal='$cpOrigen' AND telefono='$telefonoOrigen' AND email='$emailOrigen'";
$result = mysqli_query($link, $consulta);

if ($pos = mysqli_fetch_array($result))
    $idDireccionHabitualOrigen = $pos[0];




//INSERTO LA RECOGIDA		
$consulta = "INSERT INTO recogidas(ruta, idEmpresa, referencia, fecha, fechaSolicitud, idCliente, codigoDepartamento, usuario, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, horaMinima, horaMaxima, horaMinima2, horaMaxima2, 
observacionesRecogida, destinatario, codigoPostalDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, observacionesEnvio, aOrigen, aDestino, kmOrigen, kmDestino, vehiculo, servicio, peso, bultos, rembolso, retorno, 
sabado, albaranCliente, emailOrigen, emailDestino, avisoSMS, avisoEmailDestino, avisoEmailOrigen, personaContacto, idUsuario, paisOrigen, paisDestino, idDireccionHabitualDestino, idDireccionHabitualOrigen, kmsRecogida,AdeudoFueraZona, centrocoste) VALUES('$ruta', '$idEmpresa', '$referencia', '$fechaRecogida', CURRENT_DATE(), '$idCliente', '$departamento', '$nombreUsuario', '$remitente',
'$cpOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$horaMinima', '$horaMaxima', '$horaMinima2', '$horaMaxima2', '$observacionesRecogida', '$destinatario', '$cpDestino', '$poblacionDestino', '$direccionDestino', 
'$telefonoDestino', '$movilDestino', '$observacionesEnvio', '$aOrigen', '$aDestino', '$kmsOrigen', '$kmsDestino', '$vehiculo', '$servicio', '$peso', '$bultos', '$reembolso', '$retorno', '$sabado', '$albaran_cliente', '$emailOrigen', 
'$emailDestino', '$aviso_sms', '$email_destino', '$email_origen', '$personaContacto', '$idUsuario', '$paisOrigen', '$paisDestino' ";


if (empty($idDireccionHabitualDestino))
    $consulta = $consulta . ", NULL";
else
    $consulta = $consulta . ", '$idDireccionHabitualDestino'";



if (empty($idDireccionHabitualOrigen))
    $consulta = $consulta . ", NULL";
else
    $consulta = $consulta . ", '$idDireccionHabitualOrigen'";


$consulta = $consulta . ", '$cargokms', '$cargozona', '$centroCoste' )";


$NOintegridad = "SET FOREIGN_KEY_CHECKS=0;";
$SIintegridad = "SET FOREIGN_KEY_CHECKS=1;";
$result = mysqli_query($link, $NOintegridad);
$result = mysqli_query($link, $consulta);
$result = mysqli_query($link, $SIintegridad);



//var_dump($consulta);
//CAPTURO LA ULTIMA RECOGIDA INSERTADA
$consulta = "SELECT MAX(idRecogida) FROM recogidas WHERE idEmpresa='$idEmpresa' AND idCliente='$idCliente'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $idRecogida = $pos[0];

    //si se trata de palets guardo los servicios complementarios.
    if ($ruta == "4" || $ruta == 4) {
        $consulta = "UPDATE recogidas set citaprevia = 1, despaletizar = $despalitizar, trampilla = $trampilla where idrecogida = '$idRecogida'";
        $result = mysqli_query($link, $consulta);
        if (($paisDestino != "ESPAÑA" && $paisDestino != "PORTUGAL") || ($paisOrigen != "ESPAÑA" && $paisOrigen != "PORTUGAL")) {
            //            $asunto = "Nuevo servicio RECOGIDA palet INTERNACIONAL " . $idRecogida;
            //            $cuerpo = 'El cliente: ' . $idCliente . ' ha grabado un nuevo servicio de PALETERIA INTERNACIONAL: ' . $fecha . ' albaran: ' . $idRecogida . '<br/>';
            //            $cuerpo .= '<h2>Datos del envio</h2><br/>DATOS DE ORIGEN<br/> Remitente: ' . $remitente . "<br/>";
            //            $cuerpo .= $direccionOrigen . '.' . $cpOrigen . ', ' . $poblacionOrigen . '<br/><br/>';
            //            $cuerpo .= 'DATOS DE DESTINO <br/>';
            //            $cuerpo .= 'Destinatario: ' . $destinatario . '<br/>';
            //            $cuerpo .= $direccionDestino . '. ' . $cpDestino . ', ' . $poblacionDestino . '<br/><br/>';
            //            $cuerpo .= '<br/><br/>El cliente acepta el precio de la cotizacion?<br/><br/><br/><br/>';
            //
            //         
            //            $mailin = new Mailin();
            //            $destinatarios["franc.martinez@impackta.com"] = "franc.martinez@impackta.com";
            //            $data = array("to" => $destinatarios,
            //                "from" => array("informacion@impackta.net", $asunto),
            //                "subject" => utf8_encode($asunto),
            //                "text" => $cuerpo,
            //                "html" => $cuerpo,
            //                "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => $asunto),
            //            );
            //            $mailin->send_email($data);
            $consulta = "UPDATE recogidas set inactivo = '1' where idrecogida = '$idRecogida'";
            $result = mysqli_query($link, $consulta);
        }
    }


    $enviarEmailCanarias = 0;


    if (($ruta == "4" || $ruta == 4) && ((intval($cpOrigen) >= 35500 && intval($cpOrigen) <= 35660) || (intval($cpDestino) >= 35500 && intval($cpDestino) <= 35660) || (intval($cpOrigen) >= 38700 && intval($cpOrigen) <= 38917) || (intval($cpDestino) >= 38700 && intval($cpDestino) <= 38917) || (intval($cpOrigen) >= 35001 && intval($cpOrigen) <= 35489) || (intval($cpDestino) >= 35001 && intval($cpDestino) <= 35489) || (intval($cpOrigen) >= 38001 && intval($cpOrigen) <= 38690) || (intval($cpDestino) >= 38001 && intval($cpDestino) <= 38690))) {
        $consulta = "UPDATE recogidas set servicio = '3700' where idrecogida = '$idRecogida'";
        $enviarEmailCanarias = 1;
        $result = mysqli_query($link, $consulta);
    }

    //controlamos los mbx
    if ($ruta == "5" || $ruta == 5) {
        $consulta = "UPDATE recogidas set inactivo = '1' where idrecogida = '$idRecogida'";
        $result = mysqli_query($link, $consulta);
        $enviarEmailMBX = true;
    }

    if ($enviarEmailMBX == true) {
        $mailin = new Mailin();

        //enviamos el correo a los comerciales.
        $asunto = "Nueva recogida MBX INTERNACIONAL " . $idRecogida;

        $cuerpo = 'El cliente: ' . $idCliente . ' ha grabado un nuevo servicio de MBX INTERNACIONAL: ' . $fecha . ' albaran: ' . $idRecogida . '<br/>';
        $cuerpo .= '<h2>Datos del envio</h2><br/>DATOS DE ORIGEN<br/> Remitente: ' . $remitente . "<br/>";
        $cuerpo .= $direccionOrigen . '.' . $cpOrigen . ', ' . $poblacionOrigen . '<br/><br/>';
        $cuerpo .= 'DATOS DE DESTINO <br/>';
        $cuerpo .= 'Destinatario: ' . $destinatario . '<br/>';
        $cuerpo .= $direccionDestino . '. ' . $cpDestino . ', ' . $poblacionDestino . '<br/><br/>';
        $cuerpo .= '<p><b>Servicio:</b> <ul><li>' . $servicio . '</li></ul></p>';
        $cuerpo .= '<br/><br/>El cliente acepta el precio de la cotizacion?<br/><br/><br/><br/>';
        $cuerpo .= '<div style="width:100%;float:left;"><div style="width:45%;margin-right: 10%;float:left;"><a style="padding: 15px;border: 2px solid #29C1F0;" href="https://impackta.com/version3/aceptar_MBX_internacional.php?recogida=' . $idRecogida . '"> Si, el cliente acepta el precio.</a></div>';
        $cuerpo .= '<div style="width:45%;float:left;"><a style="padding: 15px;border: 2px solid #992525;" href="https://impackta.com/version3/rechazar_MBX_internacional.php?recogida=' . $idRecogida . '"> No el cliente no acepta el precio.</a></div></div>';

        $cuerpo = sanear_string($cuerpo);
        $asunto = sanear_string($asunto);

        $mailin = new Mailin();
        $destinatarios = [];
        // $destinatarios["Francisco.sole@impackta.com"] = "francisco.sole@impackta.com";

        $destinatarios["Comercial@impackta.com"] = "comercial@impackta.com";

        $data = array(
            "to" => $destinatarios,
            "from" => array("informacion@impackta.net", $asunto),
            "subject" => $asunto,
            "text" => $cuerpo,
            "html" => $cuerpo,
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => $asunto),
        );
        $mailin->send_email($data);
    }

    array_push($respuesta, $idRecogida);

    //INSERTO EL ESTADO
    $consulta = "INSERT INTO recogidasseguimiento(idRecogida, estado, fecha) VALUES('$idRecogida', 'R0', CURRENT_TIMESTAMP())";
    $result = mysqli_query($link, $consulta);




    for ($i = 0; $i < count($etiquetas); $i++) {
        $idEtiqueta = $etiquetas[$i][0];

        $consulta = "INSERT INTO recogidastags(idRecogida, idEtiqueta) VALUES('$idRecogida', '$idEtiqueta')";
        $result = mysqli_query($link, $consulta);
    }






    //COMPRUEBO SI LA RECOGIDA TIENE DESTINO U ORIGEN CANARIAS
    $cpDestinoCan = $cpDestino;
    $cpOrigenCan = $cpOrigen;


    $cpDestinoCan = substr($cpDestinoCan, 0, 2);
    $cpOrigenCan = substr($cpOrigenCan, 0, 2);

    //    cambios 10/08/2020 EMAIL CANARIA SOLO NACIONAL
    if (($cpDestinoCan == "35" || $cpDestinoCan == "38" || $cpOrigenCan == "35" || $cpOrigenCan == "38") && $paisOrigen == "ESPAÑA"  && $paisDestino == "ESPAÑA") {
        $mailin = new Mailin();

        $data = array(
            "to" => array("cliente@impackta.com" => "Departamento Cliente"),
            "from" => array("informacion@impackta.net", "Impackta"),
            "subject" => "Recogida " . $idRecogida . " canarias",
            "text" => "Recogida " . $idRecogida . " destino y origen canarias",
            "html" => "Recogida " . $idRecogida . " destino y origen canarias",
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "recogida canarias " . $idRecogida),
        );


        $mailin->send_email($data);
    }

    if ($enviarEmailCanarias == 1) {
        $mailin = new Mailin();

        $data = array(
            "to" => array("comercial@impackta.com" => "Departamento Comercial"),
            "from" => array("informacion@impackta.net", "Impackta"),
            "subject" => "Recogida " . $idRecogida . " canarias",
            "text" => "Recogida " . $idRecogida . " bajo cotizacion destino y/o origen canarias",
            "html" => "Recogida " . $idRecogida . " bajo cotizacion destino y/o origen canarias",
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "recogida canarias " . $idRecogida),
        );


        $mailin->send_email($data);
    }



    $inactivo = false;



    $consulta = "SELECT idUsuario FROM clientesusuariosservicios WHERE idUsuario='$idUsuario' AND idServicio='$servicio'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {

        if ($idCliente != "4668" && $idCliente != "4669") {
            $consulta = "UPDATE recogidas set inactivo='1' WHERE idRecogida='$idRecogida'";
            $result = mysqli_query($link, $consulta);
            $inactivo = true;
        }



        $consulta = "SELECT idUsuario, codigo, nombre, avisoRecogidasPendientesEmail FROM clientesusuarios WHERE tipo='Administrador' AND idCliente='$idCliente' AND avisoRecogidasPendientes='1'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $id = $pos[0];
            $email = $pos[1];
            $nombre = $pos[2];
            $avisoRecogidasPendientesEmail = $pos[3];


            $nombreServicio = "";


            $consulta10 = "SELECT nombre FROM servicios WHERE idServicio='$servicio'";
            $result10 = mysqli_query($link, $consulta10);
            if ($pos10 = mysqli_fetch_array($result10)) {
                $nombreServicio = $pos10[0];
            }



            $textoPlano = "El usuario $nombreUsuario ($codigoUsuario) ha solicitado una recogida utilizando un tipo de servicio con restricción.";


            $mensaje = "El usuario $nombreUsuario ($codigoUsuario) ha solicitado una recogida utilizando un tipo de servicio con restricción.<br/><br/>";

            $mensaje .= "<strong>Código recogida: </strong>" . $idRecogida . "<br/>";
            $mensaje .= "<strong>Referencia: </strong>" . $referencia . "<br/>";
            $mensaje .= "<strong>Tipo de servicio: </strong>" . $nombreServicio . "<br/><br/>";

            $mensaje .= "<strong>Recogida:</strong><br/>";
            $mensaje .= $remitente . "<br/>";
            $mensaje .= $direccionOrigen . ". " . $cpOrigen . ", " . $poblacionOrigen . "<br/><br/>";

            $mensaje .= "<strong>Entrega:</strong><br/>";
            $mensaje .= $destinatario . "<br/>";
            $mensaje .= $direccionDestino . ". " . $cpDestino . ", " . $poblacionDestino . "<br/><br/>";


            $idClienteMd5 = md5($idCliente);


            $textoHtml = $mensaje . '<a href="https://www.impackta.com/version3/denegar_recogida.php?idRecogida=' . $idRecogida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;">Denegar</div></a>';
            $mensajeIntero = $mensaje . '<div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;" onclick="denegar_recogida(' . $idRecogida . ');">Denegar</div>';


            $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/aprobar_recogida.php?idRecogida=' . $idRecogida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;">Aprobar</div></a>';
            $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;" onclick="aprobar_recogida(' . $idRecogida . ');">Aprobar</div>';






            $consulta2 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Recogidas', 'Recogida pendiente', '$mensajeIntero', '$id')";
            $result2 = mysqli_query($link, $consulta2);


            if ($avisoRecogidasPendientesEmail == "1") {
                $mailin = new Mailin();

                $data = array(
                    "to" => array($email => $nombre),
                    "from" => array("informacion@impackta.net", "Impackta recogida pendiente"),
                    "subject" => "Recogida pendiente aprobacion",
                    "text" => "Hola $nombre<br/><br/>" . $textoPlano,
                    "html" => "Hola $nombre<br/><br/>" . $textoHtml,
                    "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "recogida pendiente " . $idRecogida),
                );


                $mailin->send_email($data);
            }
        }
    } else {


        if ($idCliente == "4668" && ($cpDestinoCan == "35" || $cpDestinoCan == "38" || $cpOrigenCan == "35" || $cpOrigenCan == "38")) {


            $consulta = "SELECT idUsuario, codigo, nombre, avisoRecogidasPendientesEmail FROM clientesusuarios WHERE tipo='Administrador' AND idCliente='$idCliente' AND avisoRecogidasPendientes='1'";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $id = $pos[0];
                $email = $pos[1];
                $nombre = $pos[2];
                $avisoRecogidasPendientesEmail = $pos[3];


                $nombreServicio = "";


                $consulta10 = "SELECT nombre FROM servicios WHERE idServicio='$servicio'";
                $result10 = mysqli_query($link, $consulta10);
                if ($pos10 = mysqli_fetch_array($result10)) {
                    $nombreServicio = $pos10[0];
                }



                $textoPlano = "El usuario $nombreUsuario ($codigoUsuario) ha solicitado una recogida con origen o destino a Canarias.";


                $mensaje = "El usuario $nombreUsuario ($codigoUsuario) ha solicitado una recogida con origen o destino a Canarias.<br/><br/>";

                $mensaje .= "<strong>Código recogida: </strong>" . $idRecogida . "<br/>";
                $mensaje .= "<strong>Referencia: </strong>" . $referencia . "<br/>";
                $mensaje .= "<strong>Tipo de servicio: </strong>" . $nombreServicio . "<br/><br/>";

                $mensaje .= "<strong>Recogida:</strong><br/>";
                $mensaje .= $remitente . "<br/>";
                $mensaje .= $direccionOrigen . ". " . $cpOrigen . ", " . $poblacionOrigen . "<br/><br/>";

                $mensaje .= "<strong>Entrega:</strong><br/>";
                $mensaje .= $destinatario . "<br/>";
                $mensaje .= $direccionDestino . ". " . $cpDestino . ", " . $poblacionDestino . "<br/><br/>";


                $idClienteMd5 = md5($idCliente);


                $textoHtml = $mensaje . '<a href="https://www.impackta.com/version3/denegar_recogida.php?idRecogida=' . $idRecogida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;">Denegar</div></a>';
                $mensajeIntero = $mensaje . '<div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;" onclick="denegar_recogida(' . $idRecogida . ');">Denegar</div>';


                $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/aprobar_recogida.php?idRecogida=' . $idRecogida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;">Aprobar</div></a>';
                $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;" onclick="aprobar_recogida(' . $idRecogida . ');">Aprobar</div>';






                $consulta2 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Recogidas', 'Recogida pendiente', '$mensajeIntero', '$id')";
                $result2 = mysqli_query($link, $consulta2);


                if ($avisoRecogidasPendientesEmail == "1") {
                    $mailin = new Mailin();

                    $data = array(
                        "to" => array($email => $nombre),
                        "from" => array("informacion@impackta.net", "Impackta recogida pendiente"),
                        "subject" => "Recogida pendiente aprobacion",
                        "text" => "Hola $nombre<br/><br/>" . $textoPlano,
                        "html" => "Hola $nombre<br/><br/>" . $textoHtml,
                        "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "recogida pendiente " . $idRecogida),
                    );


                    $mailin->send_email($data);
                }
            }
        }
    }








    /*************************************************************
     *       FRANC TRANSMISION RECOGIDA DIRECTA 07/04/2022
     *************************************************************/


    if ($ruta == "6" && strtoupper($paisOrigen) == 'ESPAÑA' && strtoupper($paisDestino) == 'ESPAÑA' && $inactivo == false) {
        $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";


        //CAPTURO EL UID DEL CLIENTE
        $consulta = "SELECT uidasmgls, `526uidasmgsl`, idEmpresa FROM clientes WHERE idCliente = '$idCliente'";
        $result = mysqli_query($link, $consulta);

        if ($pos = mysqli_fetch_array($result)) {
            $uidCliente = $pos[0];

            if (strtoupper($pos[2]) == "SAB" || $cpDestino == '08305') {
                $uidCliente = $pos[1];
            }


            //$uidCliente = "6BAB7A53-3B6D-4D5A-9450-702D2FAC0B11"; //ESTO ES EL UID DEL CLIENTE TEST DE WS DE GLS


            if (strtoupper($aDestino) == 'X27' || strtoupper($aDestino) == 'N62') {

                $consulta = "SELECT ccr.idEmpresa
                FROM clientescanalizacionesrecogidas ccr 
                JOIN empresasrutasagencias era ON ccr.idEmpresa=era.idEmpresa 
                WHERE ccr.idCliente='$idCliente' AND (ccr.destinatario LIKE '%$destinatario%' OR POSITION(ccr.destinatario IN '$destinatario')>0) AND era.idRuta='6'";
                $result = mysqli_query($link, $consulta);

                if ($pos = mysqli_fetch_array($result)) {
                    if (strtoupper($pos[0]) == 'SAB') {
                        $cpDestino = '08305';
                    } elseif (strtoupper($pos[0]) == 'BAD' or strtoupper($pos[0]) == 'DEMO') {
                        $cpDestino = '08302';
                    } elseif (strtoupper($pos[0]) == 'MAT' && $cpDestino != "08319" && $cpDestino != "08301" && $cpDestino != "08302" && $cpDestino != "08304" && $cpDestino != "08317") {
                        $cpDestino = '08302';
                    }
                } else {
                    $consulta = "SELECT idEmpresa  
                    FROM direccioneshabitualesorigen 
                    WHERE remitente='$destinatario' AND codigoPostal='$cpDestino' AND poblacion='$poblacionDestino' AND direccion='$direccionDestino'";
                    $result = mysqli_query($link, $consulta);

                    if ($pos = mysqli_fetch_array($result)) {
                        if (strtoupper($pos[0]) == 'SAB') {
                            $cpDestino = '08305';
                        } elseif (strtoupper($pos[0]) == 'BAD' or strtoupper($pos[0]) == 'DEMO') {
                            $cpDestino = '08302';
                        } elseif (strtoupper($pos[0]) == 'MAT' && $cpDestino != "08319" && $cpDestino != "08301" && $cpDestino != "08302" && $cpDestino != "08304" && $cpDestino != "08317") {
                            $cpDestino = '08302';
                        }
                    }
                }
            }



            $consult = "SELECT mapeo, horario FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='6'";
            $result = mysqli_query($link, $consult);
            if ($pos = mysqli_fetch_array($result)) {
                $servicioGLS = $pos[0];
                $horario = $pos[1];

                $fechaRecogidaGLS = $dia . "/" . $mes . "/" . $ano;


                if ($retorno == "S") {
                    $retorno = '1';
                } else {
                    $retorno = '0';
                }


                $XML = '<?xml version="1.0" encoding="utf-8"?>
                <soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:asm="http://www.asmred.com/">
                <soap:Header/><soap:Body>
                <asm:GrabaServicios>
                <asm:docIn>
                <Servicios uidcliente="' . $uidCliente . '" xmlns="http://www.asmred.com/">
                <Recogida codrecogida="">
                <SinCambioFecha>S</SinCambioFecha>
                <Horarios><Fecha dia="' . $fechaRecogidaGLS . '"><Horario desde="' . $horaMinima . '" hasta="' . $horaMaxima . '" /><Horario desde="' . $horaMinima2 . '" hasta="' . $horaMaxima2 . '" /></Fecha></Horarios>
                <RecogerEn><Nombre>' . $remitente . '</Nombre>
                <Direccion>' . $direccionOrigen . '</Direccion>
                <Poblacion>' . $poblacionOrigen . '</Poblacion>
                <Pais>34</Pais>
                <CP>' . $cpOrigen . '</CP>
                <Telefono>' . $telefonoOrigen . '</Telefono>
                <Email>' . $emailOrigen . '</Email>
                <Departamento>' . $departamento . '</Departamento>
                <Observaciones>' . $observacionesRecogida . '</Observaciones>
                <Contacto>' . $personaContacto . '</Contacto>
                </RecogerEn><Entregas><Envio><Portes>P</Portes>
                <Vehiculo>' . $vehiculo . '</Vehiculo>
                <Servicio>' . $servicioGLS . '</Servicio>
                <Horario>' . $horario . '</Horario>
                <Bultos>' . $bultos . '</Bultos>
                <Pod>' . $albaran_cliente . '</Pod>
                <Retorno>' . $retorno . '</Retorno>
                <Destinatario><Nombre>' . $destinatario . '</Nombre>
                <Direccion>' . $direccionDestino . '</Direccion>
                <Poblacion>' . $poblacionDestino . '</Poblacion>
                <Pais>34</Pais>
                <CP>' . $cpDestino . '</CP>
                <Telefono>' . $telefonoDestino . '</Telefono>
                <Movil>' . $movilDestino . '</Movil>
                <Email>' . $emailDestino . '</Email>
                <Observaciones>' . $observacionesEnvio . '</Observaciones>
                <ATT></ATT>
                </Destinatario>
                <Importes><Reembolso>' . $reembolso . '</Reembolso></Importes>
                </Envio>
                </Entregas>
                <Referencias><Referencia tipo="C">' . $referencia . "-" . $idRecogida . '</Referencia>
                <Referencia tipo="0">' . $idRecogida . '</Referencia>
                </Referencias>
                <Importes><Desembolso></Desembolso>
                </Importes>
                <Seguro tipo="0"><Descripcion></Descripcion>
                <Importe>0</Importe>
                </Seguro>
                </Recogida>
                </Servicios>
                </asm:docIn>
                </asm:GrabaServicios>
                </soap:Body>
                </soap:Envelope>';

                $ahora = $idRecogida;
                $nombre_archivo = "logRecogidas/" . $ahora . ".txt";

                //no existe el directorio
                $dir = 'logRecogidas';
                if (!file_exists($dir)) {
                    mkdir($dir, 0777, true);
                }

                //no existe el archivo, lo creo en blanco.
                if (!file_exists($nombre_archivo)) {
                    file_put_contents($nombre_archivo, '');
                }

                if (file_exists($nombre_archivo)) {
                    $mensaje = "Recogida $nombre_archivo se ha modificado";
                } else {
                    $mensaje = "Recogida $nombre_archivo se ha creado";
                }

                if ($archivo = fopen($nombre_archivo, "a")) {
                    fwrite($archivo, date("d m Y H:i:s") . " " . $mensaje . "\n" . $XML . "\n\n");
                    fclose($archivo);
                }

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                curl_setopt($ch, CURLOPT_HEADER, FALSE);
                curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
                curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
                curl_setopt($ch, CURLOPT_URL, $URL);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

                $postResult = curl_exec($ch);
                curl_close($ch);

                $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                $arr = $xml->xpath("//asm:GrabaServiciosResponse/asm:GrabaServiciosResult");


                $ret = $arr[0]->xpath("//Servicios/Recogida");
                $return = $ret[0]->xpath("//Servicios/Recogida/Resultado/@return");
                $devuelveWS = $return[0];

                $cb = $ret[0]->xpath("//Servicios/Recogida/@codigo");

                //PRFP-25
                //Ponemos el isset para evitar pete cuando la recogida no se graba en GLS.
                $albaranRecogida = "";

                if (isset($cb[0]["codigo"])) {
                    $albaranRecogida = $cb[0]["codigo"];
                }


                if ($archivo = fopen($nombre_archivo, "a")) {
                    fwrite($archivo, date("d m Y H:i:s") . " " . json_encode($ret) . "||" . json_encode($return) . "||" . $devuelveWS . "||" . json_encode($cb)  . "||" . $albaranRecogida . "\n\n");
                    fclose($archivo);
                }

                if (!empty($albaranRecogida)) {
                    $consulta = "UPDATE recogidas set albaranRecogida = '$albaranRecogida', transmitido='S' where idRecogida = '$idRecogida'";
                    $result = mysqli_query($link, $consulta);

                    $consulta = "INSERT INTO recogidasseguimiento(idRecogida, estado, fecha) VALUES('$idRecogida', 'R1', CURRENT_TIMESTAMP())";
                    $result = mysqli_query($link, $consulta);
                }

                //PRFP-14
                //agregamos el num de recogida de gls, si vienem, claro.
                array_push($respuesta, $albaranRecogida);
            }
        }
    }
}



echo json_encode($respuesta);


function sanear_string($string)
{

    $string = trim($string);

    $string = str_replace(
        array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
        array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
        $string
    );

    $string = str_replace(
        array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
        array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
        $string
    );

    $string = str_replace(
        array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
        array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
        $string
    );

    $string = str_replace(
        array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
        array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
        $string
    );

    $string = str_replace(
        array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
        array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
        $string
    );

    $string = str_replace(
        array('ñ', 'Ñ', 'ç', 'Ç'),
        array('n', 'N', 'c', 'C',),
        $string
    );

    return $string;
}
