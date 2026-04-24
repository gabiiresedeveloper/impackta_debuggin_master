<?php

include('connect.php');
if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];
$nombreUsuario = $_SESSION["nombreUsuario"];
$remitente = $_POST["remitente"];
$cpOrigen = $_POST["cpOrigen"];
$poblacionOrigen = $_POST["poblacionOrigen"];
$direccionOrigen = $_POST["direccionOrigen"];
$telefonoOrigen = $_POST["telefonoOrigen"];
$emailOrigen = $_POST["emailOrigen"];
$destinatario = $_POST["destinatario"];
$cpDestino = $_POST["cpDestino"];
$poblacionDestino = $_POST["poblacionDestino"];
$direccionDestino = $_POST["direccionDestino"];
$telefonoDestino = $_POST["telefonoDestino"];
$movilDestino = $_POST["movilDestino"];
$emailDestino = $_POST["emailDestino"];
$observaciones = $_POST["observaciones"];
$servicio = $_POST["servicio"];
$fecha = $_POST["fecha"];
$departamento = $_POST["departamento"];
$referencia = $_POST["referencia"];
$reembolso = $_POST["reembolso"];
$anticipo = $_POST["anticipo"];
$valor = $_POST["valor"];
$retorno = $_POST["retorno"];
$sabado = $_POST["sabado"];
$portesDebidos = $_POST["portesDebidos"];
$avisoSms = $_POST["avisoSms"];
$avisoEmailOrigen = $_POST["avisoEmailOrigen"];
$avisoEmailDestino = $_POST["avisoEmailDestino"];
$albaranCliente = $_POST["albaranCliente"];
$gestionOrigen = $_POST["gestionOrigen"];
$gestionDestino = $_POST["gestionDestino"];
$idRuta = $_POST["idRuta"];
$centroCoste = $_POST["centroCoste"];
$consulta = "select tipo from servicios where idservicio = '$servicio'";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $ttipo = $pos['tipo'];
    if ($ttipo == "paleteria") {
        $idRuta = "4";
    }
}
$idProvincia = $_POST["idProvincia"];
$idAgencia = $_POST["idAgencia"];
$idZona = $_POST["idZona"];
$kms = $_POST["kms"];
$totalBultos = $_POST["bultos"];
$totalPeso = $_POST["peso"];
$albaran = $_POST["albaran"];
$subAlbaran = $_POST["subAlbaran"];
$idTrafico = $_POST["idTrafico"];
//FRANCISCO CODIGO
$descEnvio = $_POST["descEnvio"];
$pais = $_POST["pais"];
$internacional = true;
if (mb_strtolower($pais, 'UTF-8') == "españa" || mb_strtolower($pais, 'UTF-8') == "espaÑa" || mb_strtolower($pais, 'UTF-8') == "portugal" || mb_strtolower($pais, 'UTF-8') == "andorra") {
    $internacional = false;
}
//FRANCISCO CODIGO
//MODIFICO LA FECHA
$dia = substr($fecha, 0, 2);
$mes = substr($fecha, 3, 2);
$ano = substr($fecha, 6, 4);
$fecha = $ano . "/" . $mes . "/" . $dia;
$fechaPortugal = $ano . "-" . $mes . "-" . $dia;
if (empty($reembolso))
    $reembolso = 0;
if (empty($anticipo))
    $anticipo = 0;
if (empty($valor))
    $valor = 0;
if ($portesDebidos == "true")
    $portesDebidos = "D";
else
    $portesDebidos = "P";
if ($retorno == "true")
    $retorno = "S";
else
    $retorno = "N";
if ($sabado == "true")
    $sabado = "S";
else
    $sabado = "N";
if ($albaranCliente == "true")
    $albaranCliente = "S";
else
    $albaranCliente = "N";
if ($avisoSms == "true")
    $avisoSms = "S";
else
    $avisoSms = "N";
if ($avisoEmailDestino == "true")
    $avisoEmailDestino = "S";
else
    $avisoEmailDestino = "N";
if ($avisoEmailOrigen == "true")
    $avisoEmailOrigen = "S";
else
    $avisoEmailOrigen = "N";
if ($gestionOrigen == "true")
    $gestionOrigen = "1";
else
    $gestionOrigen = "0";
if ($gestionDestino == "true")
    $gestionDestino = "1";
else
    $gestionDestino = "0";
if (($idCliente == "4505" || $idCliente == "08033" || $idCliente == "22290" || $idCliente == "60101" || $idCliente == "06422") && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM"))
    $servicio = "48C";
if (($idCliente == "1524") && ($servicio == "019" || $servicio == "014") && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM"))
    $servicio = "19M";
if ($idCliente == "08007" && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM"))
    $observaciones = "MATERIAL QUIRURGICO " . $observaciones;
if ($idCliente == "06417" && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM"))
    $observaciones = "PRODUCTO DENTAL " . $observaciones;
//SUSANA 20/06/17
if ($idCliente == "4606" || $idCliente == "4139" || $idCliente == "1950")
    $observaciones = "ENTREGA 10-13/17-20 " . $observaciones;
//CAROL 20/06/17
if ($idCliente == "06427" && ($idZona == "CAN" || $idZona == "CAM"))
    $observaciones = "DUA A CARGO DE ORIGEN " . $observaciones;
//SUSANA 20/06/17
if ($idCliente == "4612")
    $observaciones = "FIRMA LEGIBLE Y DNI " . $observaciones;
//RAQUEL | 01/06/2017 | TODOS LOS ENVIOS A PTI DEBEN SER 019
if ($idZona == "PTI")
    $servicio = "019";
//COMPRUEBO SI EL TIPO DE SERVICIO TIENE UN MAXIMO DE KILOGRAMOS
$consulta = "SELECT maxKgEnruta FROM servicios WHERE idServicio='$servicio' AND maxKg<'$totalPeso' AND maxKgEnruta is not NULL";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result))
    $servicio = $pos['maxKgEnruta'];
$albaranPortugal = "";
$actualizar = true;
$tipoSeguro = 0;
if(floatval($valor) > 0){
    $tipoSeguro = 1;
}
$consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa' AND idRuta='$idRuta'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $aCargo = $pos['idAgencia'];
    $aOrigen = $pos['idAgencia'];
    $remitente = str_replace("'", "''", $remitente);
    $poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
    $direccionOrigen = str_replace("'", "''", $direccionOrigen);
    $destinatario = str_replace("'", "''", $destinatario);
    $poblacionDestino = str_replace("'", "''", $poblacionDestino);
    $direccionDestino = str_replace("'", "''", $direccionDestino);
    $observaciones = str_replace("'", "''", $observaciones);
    $referencia = str_replace("'", "''", $referencia);
    $nombreUsuario = str_replace("'", "''", $nombreUsuario);
    //CAPTURO LA FECHA DEL ALBARAN A EDITAR Y QUIEN GRABO EL ALBARAN
    $consulta = "SELECT fecha, grabacion, codigoPostalDestino, ruta FROM albaranes WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $grabacion = $pos[1];
//        $dia = substr($pos[0], 8, 2);
//        $mes = substr($pos[0], 5, 2);
//        $ano = substr($pos[0], 0, 4);
//        $fechaAlbaran = $ano . "/" . $mes . "/" . $dia;
        $cpDestinoOld = $pos[2];
        $rutaOld = $pos[3];
    }
    //CODIGO FRAQNCISCO
    if ($internacional == true) {
        //var_dump("entro aqui");
        $consulta = "select idruta from `serviciosinternacional` s where s.`idServicio` = '$servicio'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $idRuta = $pos[0];
        }
        //mapeo el servicio para el WS
        $consulta = "SELECT mapeo,horario FROM rutasserviciosinternacional WHERE idServicio='$servicio' AND idRuta='$idRuta'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $servicioWS = $pos['mapeo'];
            $horarioWS = $pos['horario'];
        }
        //si la ruta por la que saldra el internacional es la 6:
        if ($idRuta == "6") {
            //select de la key del cliente
            $consulta = "select uidasmgls
            from `clientes`
            where idcliente = '$idCliente'";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $uuiidd = $pos['uidasmgls'];
            }
            //codigo de pais
            $consulta = "select gls
            from `paises`
            where nombre = '$pais'";
            //var_dump($consulta);
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $ccc = $pos['gls'];
            }
            //transmitir por WS a GLS
            $url = "http://" . $ip . "/portugalFuera/ws_nuevo_envio_gls.php?"
                    . "key=impackta&"
                    . "uid=" . $uuiidd . "&"
                    . "pass=1524&"
                    . "fecha=" . urlencode($fecha) . "&"
                    . "bultos=" . urlencode($totalBultos) . "&"
                    . "peso=" . urlencode($totalPeso) . "&"
                    . "nombreOrg=" . urlencode($remitente) . "&"
                    . "direccionOrg=" . urlencode($direccionOrigen) . "&"
                    . "poblacionOrg=" . urlencode($poblacionOrigen) . "&"
                    . "cpOrg=" . urlencode($cpOrigen) . "&"
                    . "telefonoOrg=" . urlencode($telefonoOrigen) . "&"
                    . "emailOrg=" . urlencode($emailOrigen) . "&"
                    . "emailDst=" . urlencode($emailDestino) . "&"
                    . "servicio=" . urlencode($servicioWS) . "&"
                    . "horario=" . urlencode($horarioWS) . "&"
                    . "nombreDst=" . urlencode($destinatario) . "&"
                    . "direccionDst=" . urlencode($direccionDestino) . "&"
                    . "poblacionDst=" . urlencode($poblacionDestino) . "&"
                    . "cpDst=" . urlencode($cpDestino) . "&"
                    . "codPaisOrg=34&"
                    . "codPaisDst=" . $ccc . "&"
                    . "tfnoDst=" . urlencode($telefonoDestino) . "&"
                    . "ref=" . urlencode($albaran . $subAlbaran) . "&"
                    . "refCliente=" . urlencode($referencia) . "&"
                    . "atencionDe=" . urlencode($destinatario) . "&"
                    . "movilDst=" . urlencode($movilDestino) . "&"
                    . "etiqueta";
            //var_dump($url);
            $response_envio = file_get_contents($url);
            $response_envio = nl2br($response_envio);
            //var_dump($response_envio);
            $response_troceado = split(";", $response_envio);
            $agencia_destino = split(":", $response_troceado[0])[1];
            $respuesta = split(":", $response_troceado[1])[1];
            $referenciaGLS = split(":", $response_troceado[2])[1];
            $codigo_de_barras = split(":", $response_troceado[3])[1];
            $uid = split(":", $response_troceado[5])[1];
            $etiqueta = split(":", $response_troceado[6])[1];
            //si la respuesta del ws es 0 (correcto) y tenemos uid (no vacio)
            if ($respuesta == '0') {
                $ok = true;
                $actualizar = true;
            } else {
                $actualizar = false;
            }
        }
    }
    //SI EL ENVIO ANTERIOR QUE INTENTO EDITAR ES UN ENVIO A PORTUGAL DEBO ELIMINAR EL ENVIO ACTUAL PARA CREAR UNO NUEVO
    if (strlen($cpDestinoOld) == 4 && $idRuta == "1") {
        if ($rutaOld == "1") {
            //$url="http://localhost/portugalFuera/bajaEnvioPortugal.php?cliente=".urlencode($idCliente)."&albaran=".urlencode($albaran)."&empresa=".$idEmpresa;
            $url = "http://" . $ip . "/portugalFuera/bajaEnvioPortugal.php?cliente=" . urlencode($idCliente) . "&albaran=" . urlencode($albaran . $subAlbaran) . "&empresa=" . $idEmpresa;
            $borrarPortugal = file_get_contents($url);
            if (trim($borrarPortugal) == "1")
                $actualizar = true;
            else
                $actualizar = false;
        }
    }
    if ($actualizar == true) {
        //SI EL NUEVO ENVIO VA A PORTUGAL DEBO DE ELIMINAR EL ANTIGUO Y CREAR EL NUEVO
        if (strlen($cpDestino) == 4 && $idRuta == "1") {
            //MAPEO EL SERVICIO PARA QUE SEA EL DE TOURLINE
            $consulta = "SELECT mapeo FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='$idRuta'";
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
            if ($avisoSms == "S")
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
            $url = "http://" . $ip . "/portugalFuera/nuevoEnvioPortugal.php?cliente=" . urlencode($idCliente) . "&emailOrigen=" . urlencode($emailOrigen) . "&departamento=" . urlencode($departamento) . "&referencia=" . urlencode($referencia) . "&bultos=" . $totalBultos . "&albaranCliente=" . $albaranClientePT . "&direccionDestino=" . urlencode($direccionDestino) . "&emailDestino=" . urlencode($emailDestino) . "&avisoEmailDestino=" . $avisoEmailDestinoPT . "&movilDestino=" . urlencode($movilDestino) . "&destinatario=" . urlencode($destinatario) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&codigoPostalDestino=" . $cpDestino . "&avisoSms=" . $avisoSmsDestinoPT . "&poblacionDestino=" . urlencode($poblacionDestino) . "&reembolso=" . $reembolso . "&retorno=" . $retornoPT . "&sabado=" . $sabadoPT . "&direccionOrigen=" . urlencode($direccionOrigen) . "&avisoEmailOrigen=" . $avisoEmailOrigenPT . "&remitente=" . urlencode($remitente) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&codigoPostalOrigen=" . $cpOrigen . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . $fechaPortugal . "&servicio=" . $servicioPT . "&peso=" . $totalPeso . "&empresa=" . $idEmpresa . "&gestionOrigen=" . $gestionOrigen . "&gestionDestino=" . $gestionDestino . "&valor=" . $valor . "&anticipo=" . $anticipo;
            //$url="http://localhost/portugalFuera/nuevoEnvioPortugal.php?cliente=".urlencode($idCliente)."&emailOrigen=".urlencode($emailOrigen)."&departamento=".urlencode($departamento)."&referencia=".urlencode($referencia)."&bultos=".$totalBultos."&albaranCliente=".$albaranClientePT."&direccionDestino=".urlencode($direccionDestino)."&emailDestino=".urlencode($emailDestino)."&avisoEmailDestino=".$avisoEmailDestinoPT."&movilDestino=".urlencode($movilDestino)."&destinatario=".urlencode($destinatario)."&telefonoDestino=".urlencode($telefonoDestino)."&codigoPostalDestino=".$cpDestino."&avisoSms=".$avisoSmsDestinoPT."&poblacionDestino=".urlencode($poblacionDestino)."&reembolso=".$reembolso."&retorno=".$retornoPT."&sabado=".$sabadoPT."&direccionOrigen=".urlencode($direccionOrigen)."&avisoEmailOrigen=".$avisoEmailOrigenPT."&remitente=".urlencode($remitente)."&telefonoOrigen=".urlencode($telefonoOrigen)."&codigoPostalOrigen=".$cpOrigen."&poblacionOrigen=".urlencode($poblacionOrigen)."&observaciones=".urlencode($observaciones)."&fecha=".$fechaPortugal."&servicio=".$servicioPT."&peso=".$totalPeso."&empresa=".$idEmpresa."&gestionOrigen=".$gestionOrigen."&gestionDestino=".$gestionDestino."&valor=".$valor."&anticipo=".$anticipo;
            $envioPortugal = file_get_contents($url);
            $envioPortugal = nl2br($envioPortugal); //Transforma todos los saltos de linea en tag <br/>
            //SEPARO LAS LINEAS DEL FICHERO
            $respuesta = split('<br />', $envioPortugal);
            //SI EN LA POSICION 4 ME DEVUELVE OK ES QUE SE HA CREADO CORRECTAMENTE EL ENVIO A PORTUGAL
            if (trim($respuesta[4]) == "OK") {
                $albaranRetorna = substr(trim($respuesta[5]), 12, 7);
                $subAlbaranRetorna = substr(trim($respuesta[5]), 19, 3);
                $albaranPortugal = trim($respuesta[6]);
                $consulta = "INSERT INTO albaranes(albaran,subAlbaran,albaranPortugal,idEmpresa,aCargo,aOrigen,ruta,referencia,usuario,fecha,idCliente,codigoDepartamento,remitente,codigoPostalOrigen,poblacionOrigen,direccionOrigen,telefonoOrigen,emailOrigen,destinatario,codigoPostalDestino,poblacionDestino,idZona,idProvincia,direccionDestino,telefonoDestino,movilDestino,emailDestino,aDestino,kilometros,servicio,peso,bultos,observaciones,rembolso,comision,cobrarDestino,portes,importePortes,retorno,sabado,albaranCliente,avisoSMS,avisoEmailDestino,avisoEmailOrigen,grabacion,transmitido) VALUES('$albaranRetorna','$subAlbaranRetorna','$albaranPortugal','$idEmpresa','$aCargo','$aOrigen','$idRuta','$referencia','$nombreUsuario','$fecha','$idCliente','$departamento','$remitente','$cpOrigen','$poblacionOrigen','$direccionOrigen','$telefonoOrigen','$emailOrigen','$destinatario','$cpDestino','$poblacionDestino','$idZona','$idProvincia','$direccionDestino','$telefonoDestino','$movilDestino','$emailDestino','$idAgencia','$kms','$servicio','$totalPeso','$totalBultos','$observaciones','$reembolso','0','N','$portesDebidos','0','$retorno','$sabado','$albaranCliente','$avisoSms','$avisoEmailDestino','$avisoEmailOrigen','CW','S')";
                $result = mysqli_query($link, $consulta);
                //CAPTURO EL TRAFICO DE ESE ALBARAN DEL ALBARAN QUE EDITO
                $consulta = "SELECT idTrafico FROM traficolineas WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $idTraficoOld = $pos['idTrafico'];
                    //CUENTO LAS LINEA DE ESE TRAFICO
                    $consulta = "SELECT COUNT(*) FROM traficolineas WHERE idTrafico='$idTrafico'";
                    $result = mysqli_query($link, $consulta);
                    if ($pos = mysqli_fetch_array($result)) {
                        $numLineas = $pos[0];
                        //SI SOLO TIENE UNA LINEA Y EL TRAFICO ANTIGUO ES DIFERENTE AL NUEVO ANULO EL TRAFICO ANTIGUO
                        if ($idTraficoOld != $idTrafico && $numLineas == 1) {
                            $consulta = "UPDATE trafico SET estado='Anulado', fechaModificacion=CURRENT_TIMESTAMP() WHERE idTrafico='$idTraficoOld' AND fijo='N'";
                            $result = mysqli_query($link, $consulta);
                        }
                        $consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$idTrafico','$albaranRetorna','$subAlbaranRetorna')";
                        $result = mysqli_query($link, $consulta);
                        $consulta = "DELETE FROM traficolineas WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
                        $result = mysqli_query($link, $consulta);
                    }
                }
            }
        } else {
            if ($idRuta == '6') {
                if ($idEmpresa == "SAB") {
                    $aCargo = "X27";
                    $aOrigen = "X27";
                }
                //$idAgencia = $aCargo;
                //calculamos la zona, ya que en internacional no esta bien.
                //primero hacemo la consulta sin tipos de resticcion en el cp
                $consulta = "SELECT p.`zonaimpackta`
                FROM `paisesinternacional` p
                WHERE p.`nombre` = '$pais' AND
                p.`idservicioimpackta` = '$servicio' AND
                p.`idruta` = '$idRuta'";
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
                    p.`idruta` = '$idRuta' AND
                    SUBSTRING('$cpDestino', 1, (
                    SELECT LENGTH(f.cppaisdesde)
                    FROM `paisesinternacional` f
                    WHERE f.`nombre` = '$pais' AND
                    f.`idservicioimpackta` = '$servicio' AND
                    f.`idruta` = '$idRuta'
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
                    p.`idruta` = '$idRuta' AND
                    p.`cppaisdesde` IS NULL";
                    $result = mysqli_query($link, $consulta);
                    $acumulador = 0;
                    while ($pos = mysqli_fetch_array($result)) {
                        $idZona = $pos[0];
                    }
                }
            } else if ($idRuta == '5') {
                $idAgencia = 'MBXES';
                $internacional = true;
            } else if ($idRuta == '4') {
                $idAgencia = 'PLWYS';
            }

            //COGEMOS FECHA DE LA BASE DE DATOS, PARA COMPROBAR ERRORES DE SESION!
            $consulta = "SELECT date_format(now(), '%Y-%m-%d')";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $fechaBD = $pos[0];
            }

//            var_dump($ano);
//            var_dump($mes);
//            var_dump($dia);

            //CREAMOS OBJETOS FECHA, PARA COMPARLOS ENTRE ELLOS
            $dateORIGINAL = new DateTime($ano . "-" . $mes . "-" . $dia);
            $dateBD = new DateTime($fechaBD);

//            var_dump($dateORIGINAL);
//            var_dump($dateBD);


            if ($dateORIGINAL < $dateBD) {
                $fecha = $fechaBD;

                $ano = substr($fecha, 0, 4);
                $mes = substr($fecha, 5, 2);
                $dia = substr($fecha, 8, 2);
            }

            //$consulta = "UPDATE albaranes SET idEmpresa='$idEmpresa', aCargo='$aCargo', aOrigen='$aOrigen', ruta='$idRuta', referencia='$referencia', fecha='$fecha', idCliente='$idCliente', codigoDepartamento='$departamento', remitente='$remitente', codigoPostalOrigen='$cpOrigen', poblacionOrigen='$poblacionOrigen', direccionOrigen='$direccionOrigen', telefonoOrigen='$telefonoOrigen', emailOrigen='$emailOrigen', destinatario='$destinatario', codigoPostalDestino='$cpDestino', poblacionDestino='$poblacionDestino', idZona='$idZona', idProvincia='$idProvincia', direccionDestino='$direccionDestino', telefonoDestino='$telefonoDestino', movilDestino='$movilDestino', emailDestino='$emailDestino', aDestino='$idAgencia', kilometros='$kms', servicio='$servicio', peso='$totalPeso', bultos='$totalBultos', observaciones='$observaciones', rembolso='$reembolso', comision='0', cobrarDestino='N', portes='$portesDebidos', importePortes='0', retorno='$retorno', sabado='$sabado', albaranCliente='$albaranCliente', avisoSMS='$avisoSms', avisoEmailDestino='$avisoEmailDestino', avisoEmailOrigen='$avisoEmailOrigen', usuarioModificacion='$nombreUsuario', descripcionmercancia = '$descEnvio', paisdestino = '$pais', centrocoste = '$centroCoste',fechaModificacion=CURRENT_TIMESTAMP() WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
            $consulta = "UPDATE albaranes SET idEmpresa='$idEmpresa', aCargo='$aCargo', aOrigen='$aOrigen', ruta='$idRuta', referencia='$referencia', fecha='$fecha', idCliente='$idCliente', codigoDepartamento='$departamento', remitente='$remitente', codigoPostalOrigen='$cpOrigen', poblacionOrigen='$poblacionOrigen', direccionOrigen='$direccionOrigen', telefonoOrigen='$telefonoOrigen', emailOrigen='$emailOrigen', destinatario='$destinatario', codigoPostalDestino='$cpDestino', poblacionDestino='$poblacionDestino', idZona='$idZona', idProvincia='$idProvincia', direccionDestino='$direccionDestino', telefonoDestino='$telefonoDestino', movilDestino='$movilDestino', emailDestino='$emailDestino', aDestino='$idAgencia', kilometros='$kms', servicio='$servicio', peso='$totalPeso', bultos='$totalBultos', observaciones='$observaciones', rembolso='$reembolso', comision='0', cobrarDestino='N', portes='$portesDebidos', importePortes='0', retorno='$retorno', sabado='$sabado', albaranCliente='$albaranCliente', avisoSMS='$avisoSms', avisoEmailDestino='$avisoEmailDestino', avisoEmailOrigen='$avisoEmailOrigen', usuarioModificacion='$nombreUsuario', descripcionmercancia = '$descEnvio', paisdestino = '$pais', centrocoste = '$centroCoste',fechaModificacion=CURRENT_TIMESTAMP(), valor = $valor, tiposeguro='$tipoSeguro' WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
            $result = mysqli_query($link, $consulta);
            //CODIGO FRANCISCO
            //quito la integridad de foren keys para introducir servicios internacionales
            $NOintegridad = "SET FOREIGN_KEY_CHECKS=0;";
            $SIintegridad = "SET FOREIGN_KEY_CHECKS=1;";
            $result = mysqli_query($link, $NOintegridad);
            $result = mysqli_query($link, $consulta);
            $result = mysqli_query($link, $SIintegridad);
            //CODIGO FRANCISCO
            if ($internacional == true) {
                $consulta = "UPDATE albaranes SET tipo='Y', transmitido = 'S' WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
                $result = mysqli_query($link, $consulta);
            }
            if ($idRuta == '6') {
                
            } else if ($idRuta == '5') {
                $internacional = false;
            } else if ($idRuta == '4') {
                
            }
            $albaranRetorna = $albaran;
            $subAlbaranRetorna = $subAlbaran;
            $consulta = "SELECT idTrafico FROM traficolineas WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $idTraficoOld = $pos[0];
                if ($idTrafico != $idTraficoOld) {
                    $consulta = "DELETE FROM traficolineas WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
                    $result = mysqli_query($link, $consulta);
                    $consulta = "SELECT COUNT(*) FROM traficolineas WHERE idTrafico='$idTraficoOld'";
                    $result = mysqli_query($link, $consulta);
                    if ($pos = mysqli_fetch_array($result)) {
                        if ($pos[0] == 0) {
                            $consulta = "UPDATE trafico SET estado='Anulado' WHERE idTrafico='$idTraficoOld' AND fijo='N'";
                            $result = mysqli_query($link, $consulta);
                        }
                    }
                    $consulta = "INSERT INTO traficolineas(idTrafico, albaran, subAlbaran) VALUES('$idTrafico', '$albaran', '$subAlbaran')";
                    $result = mysqli_query($link, $consulta);
                }
            }
            if ($internacional == true && $idRuta == '6') {
                $comodin = $codigo_de_barras;
            } else {
                $comodin = "NACIONAL";
            }
            $alb = [];
            array_push($alb, "texto");
            if ($idRuta == "6") {
                if ($comodin == "NACIONAL") {
                    if (!isset($uid)) {
                        $uid = "";
                    }
                    if ($idEmpresa == "SAB") {
                        $consulta = "call `accionalbaranmayoristaV2_526`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                    }else if ($idEmpresa == "GLSPAM") {
                        $consulta = "call `albaranCarrierExterno`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                    } else {
                        $consulta = "call `accionalbaranmayoristaV2`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                    }
                    //$consulta = "call `accionalbaranmayorista`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "');";
                } else {
                    if ($idEmpresa == "SAB") {
                        $consulta = "call `accionalbaranmayoristaV2_526`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                    }else if ($idEmpresa == "GLSPAM") {
                        $consulta = "call `albaranCarrierExterno`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                    } else {
                        $consulta = "call `accionalbaranmayoristaV2`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                    }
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
                        array_push($alb, $rrr);
                    }
                    /* cerrar la sentencia */
                    mysqli_stmt_close($sentencia);
                }
            }
        }
        if ($_SESSION["imprimirEtiqueta"] == "1") {
            if ($idRuta == "1") {
                $temp = [];
                array_push($temp, 1);
                array_push($temp, $albaran . $subAlbaran);
                echo json_encode($temp);
            } else if ($idRuta == "6" && !$internacional) {
                $temp = [];
                array_push($temp, 2);
                array_push($temp, $albaran . $subAlbaran);
                array_push($temp, json_encode($alb));
                echo json_encode($temp);
            } else if ($idRuta == "6" && $internacional) {
                $temp = [];
                array_push($temp, 3);
                array_push($temp, $albaran . $subAlbaran);
                array_push($temp, trim($uid));
                echo json_encode($temp);
            } else if ($idRuta == "5") {
                $temp = [];
                array_push($temp, 4);
                array_push($temp, $albaran . $subAlbaran);
                echo json_encode($temp);
            } else if ($idRuta == "4") {
                $temp = [];
                array_push($temp, 5);
                array_push($temp, $albaran . $subAlbaran);
                echo json_encode($temp);
            }
        }
    }
}
//$t = ["result" => 1];
//echo json_encode($t);
?>