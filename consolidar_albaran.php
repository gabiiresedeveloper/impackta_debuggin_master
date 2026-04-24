<?php
include('connect.php');
if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

require_once './EnrutamientoEnvios.php';
$miRuta = new Enrutamiento($_SESSION["idCliente"], "E", 1, 1, 1, 1);
$enrutamientoglobal = json_decode($miRuta->dameGlobalesEnvio(), true);
$enrutamientopropias = json_decode($miRuta->damePropiasEnvio(), true);
$enrutamientostandar = json_decode($miRuta->dameStandarEnvio(), true);
$enrutamientoruta = json_decode($miRuta->dameRutaPreferida(), true);
//echo addslashes(json_encode($enrutamientoglobal));
$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];
$nombreUsuario = $_SESSION["nombreUsuario"];
$idUsuario = $_SESSION["idUsuario"];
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

if(isset($_POST["idProvincia"])){
    $idProvincia = $_POST["idProvincia"];
}else{
    $idProvincia = substr($cpDestino, 0, 2);
}

$idAgencia = $_POST["idAgencia"];
$idZona = $_POST["idZona"];
$kms = $_POST["kms"];
$totalBultos = $_POST["bultos"];
$totalPeso = $_POST["peso"];
$albaranError = $_POST["albaran"];
$subAlbaranError = $_POST["subAlbaran"];
$idTrafico = $_POST["idTrafico"];
$idOrigen = 0;
$consulta = "select idOrigen from `albaraneserror` where albaran = '$albaranError' and subalbaran = '$subAlbaranError'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $idOrigen = $pos[0];
}

//comprobamos globales
$entro = false;
foreach ($enrutamientoglobal as $clave => $valor) {
    if (
            $enrutamientoglobal[$clave]["idPoblacion"] === $cpDestino ||
            $enrutamientoglobal[$clave]["idServicio"] === $servicio &&
            $enrutamientoglobal[$clave]["pesoDesde"] <= $totalPeso &&
            $enrutamientoglobal[$clave]["pesoHasta"] >= $totalPeso) {
        $idRuta = $enrutamientoglobal[$clave]["idRuta"];
        $entro = true;
    }
}
for ($ii = 0; $ii < count($enrutamientoglobal); $ii++) {
    
}
if (!$entro) {
    for ($ii = 0; $ii < count($enrutamientopropias); $ii++) {
        if (
                $enrutamientopropias[$ii]["idPoblacion"] === $cpDestino ||
                $enrutamientopropias[$ii]["idServicio"] === $servicio &&
                $enrutamientopropias[$ii]["pesoDesde"] <= $totalPeso &&
                $enrutamientopropias[$ii]["pesoHasta"] >= $totalPeso) {
            $idRuta = $enrutamientopropias[$ii]["idRuta"];
            $entro = true;
        }
    }
}
if (!$entro) {
    if (isset($enrutamientoruta) && $enrutamientoruta != "") {
        $idRuta = $enrutamientoruta;
        $entro = true;
    }
}
if (!$entro) {
    for ($ii = 0; $ii < count($dameStandarEnvio); $ii++) {
        if (
                $dameStandarEnvio[$ii]["idPoblacion"] === $cpDestino ||
                $dameStandarEnvio[$ii]["idServicio"] === $servicio &&
                $dameStandarEnvio[$ii]["pesoDesde"] <= $totalPeso &&
                $dameStandarEnvio[$ii]["pesoHasta"] >= $totalPeso) {
            $idRuta = $dameStandarEnvio[$ii]["idRuta"];
            $entro = true;
        }
    }
}

$descEnvio = $_POST["descEnvio"];
$pais = $_POST["pais"];
$internacional = true;

if (mb_strtolower($pais, 'UTF-8') == "españa" || mb_strtolower($pais, 'UTF-8') == "espaÑa" || mb_strtolower($pais, 'UTF-8') == "andorra") {
    $internacional = false;
}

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

if ($internacional == true) {
    $consulta = "select idruta from `serviciosinternacional` s where s.`idServicio` = '$servicio'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $idRuta = $pos[0];
    }
}


if ($internacional == true && $idRuta == "6") {
    $arrayAlbaranes = [];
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
    //if ($idRuta == "6") {
    //max id de grupo
    $maxId = 0;
    $selectMaxIdGrupo = "select max(idgrupo) from `albaranes_agrupacion_internacional`";
    $result = mysqli_query($link, $selectMaxIdGrupo);
    while ($pos = mysqli_fetch_array($result)) {
        $maxId = $pos[0] + 1;
    }

    //select de la key del cliente
    $consulta = "select c.`uidasmgls`, c.`526uidasmgsl`, c.`multiBultoInt`
    from `clientes` c
    where c.`idcliente` = '$idCliente'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $permisoMultiBulto = $pos['multiBultoInt'];
        if ($idEmpresa == "SAB") {
            $uuiidd = $pos['526uidasmgsl'];
        } else {
            $uuiidd = $pos['uidasmgls'];
        }
    }

    //codigo de pais
    $consulta = "select gls
    from `paises`
    where nombre = '$pais'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $ccc = $pos['gls'];
    }
    //transmitir por WS a GLS
    if ($permisoMultiBulto == "1" || $permisoMultiBulto == 1) {
        $veces = $totalBultos;
        $totalPeso = $totalPeso / $totalBultos;
    } else {
        $veces = 1;
    }
    $totalBultos = 1;
    $sigue = true;
    $totalPeso = round($totalPeso, 2);

    for ($i = 0; $i < $veces; $i++) {
        //No hacemos nada por que ya tenemos albaran (albaranerror)
        // $subAlbaranNext = $subAlbaranError + 1;
        // $actualizarWidget = "UPDATE clientes SET albaran='$albaranError', subAlbaran='$subAlbaranNext' WHERE idCliente='$idCliente'";
        // $result = mysqli_query($link, $actualizarWidget);
        //} else {
        if (empty($albaranError)) {
            # code...
            //capturo el albran que tocaria (el maximo siguiente)
            $consulta = "select albaran, subalbaran from clientes where idcliente = '$idCliente'";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $albaranError = $pos['albaran'];
                $subAlbaranError = $pos['subalbaran'];
            }

            if (empty($albaranError)) {
                $subAlbaranError = "100";
                $consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $albaranError = $pos['albaran'];
                }
                $albaranNext = $albaranError;
                $albaranNext = $albaranNext + 1;
                $actualizarWidget = "UPDATE empresas SET albaran='$albaranNext' WHERE idEmpresa='$idEmpresa'";
                $result = mysqli_query($link, $actualizarWidget);
                $actualizarWidget = "UPDATE clientes SET albaran='$albaranError', subAlbaran='101' WHERE idCliente='$idCliente'";
                $result = mysqli_query($link, $actualizarWidget);
            } else {
                //si es el ultimo subalbaran capturo el nuevo albaran
                if ($subAlbaranError == "901") {

                    $subAlbaranError = "100";
                    $consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";


                    $result = mysqli_query($link, $consulta);
                    if ($pos = mysqli_fetch_array($result)) {
                        $albaranError = $pos['albaran'];
                    }
                    $albaranNext = $albaranError;
                    $albaranNext = $albaranNext + 1;
                    $actualizarWidget = "UPDATE empresas SET albaran='$albaranNext' WHERE idEmpresa='$idEmpresa'";

                    $result = mysqli_query($link, $actualizarWidget);
                    $actualizarWidget = "UPDATE clientes SET albaran='$albaranError', subAlbaran='101' WHERE idCliente='$idCliente'";

                    $result = mysqli_query($link, $actualizarWidget);
                } else {

                    //si no es el siguiente capturo el albaran y sub albaran del cliente
                    $subAlbaranNext = $subAlbaranError + 1;
                    $actualizarWidget = "UPDATE clientes SET albaran='$albaranError', subAlbaran='$subAlbaranNext' WHERE idCliente='$idCliente'";


                    $result = mysqli_query($link, $actualizarWidget);
                }
            }
        }
        //91.126.38.178/portugalFuera
        $url = "http://" . $ip . "/portugalFuera/ws_nuevo_envio_gls.php?"
                . "key=impackta&"
                . "uid=" . $uuiidd . "&"
                . "pass=1524&"
                . "fecha=" . urlencode($fecha) . "&"
                . "bultos=" . urlencode($totalBultos) . "&"
                . "peso=1&"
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
                . "ref=" . urlencode($albaranError . $subAlbaranError) . "&"
                . "refCliente=" . urlencode($referencia) . "&"
                . "atencionDe=" . urlencode($destinatario) . "&"
                . "movilDst=" . urlencode($movilDestino) . "&"
                . "observaciones=" . urlencode($observaciones) . "&"
                . "etiqueta";
        $response_envio = file_get_contents($url);
        $response_envio = nl2br($response_envio);
        $response_troceado = split(";", $response_envio);
        $agencia_destino = split(":", $response_troceado[0])[1];
        $respuesta = split(":", $response_troceado[1])[1];
        $referenciaGLS = split(":", $response_troceado[2])[1];
        $codigo_de_barras = split(":", $response_troceado[3])[1];
        $uid = split(":", $response_troceado[5])[1];
        $etiqueta = split(":", $response_troceado[6])[1];
        //si la respuesta del ws es 0 (correcto) y tenemos uid (no vacio)
        if ($respuesta == '0' && !empty($uid)) {
            $ok = true;
        } else {
            $sigue = false;
        }
        //}
        $consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa' AND idRuta='$idRuta'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $aCargo = $pos['idAgencia'];
            $aOrigen = $pos['idAgencia'];
            if ($idRuta == '6') {
                if ($idEmpresa == "SAB") {
                    $aCargo = "X27";
                    $aOrigen = "X27";
                } else {
                    $aCargo = "N62";
                    $aOrigen = "N62";
                }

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
            } else if ($idRuta == '4') {
                $idAgencia = 'PLWYS';
            }
        }


        //quito la integridad de foren keys para introducir servicios internacionales
        $inactivo = "0";
        if ($idCliente == "50033") {
            $inactivo = "1";
        }

        if ($totalBultos == 0 || $totalBultos == "0") {
            $totalBultos = 1;
        }

        if ($totalPeso == 0 || $totalPeso == "0") {
            $totalPeso = 1;
        }

        $consulta = "INSERT INTO albaranes(albaran, subAlbaran, albaranPortugal, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, cobrarDestino, portes, importePortes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, grabacion, transmitido, idUsuario,paisdestino, tipo, inactivo) VALUES('$albaranError', '$subAlbaranError', '$albaranPortugal', '$idEmpresa', '$aCargo', '$aOrigen', '$idRuta', '" . addslashes($referencia) . "', '$nombreUsuario', '$fecha', '$idCliente', '$departamento', '$remitente', '$cpOrigen', '" . addslashes($poblacionOrigen) . "', '" . addslashes($direccionOrigen) . "', '$telefonoOrigen', '$emailOrigen', '" . addslashes($destinatario) . "', '$cpDestino', '" . addslashes($poblacionDestino) . "', '$idZona', '$idProvincia', '" . addslashes($direccionDestino) . "', '$telefonoDestino', '$movilDestino', '$emailDestino', '$agencia_destino','$kms','$servicio', '$totalPeso', '$totalBultos', '" . addslashes($observaciones) . "', '$reembolso', '0', 'N', '$portesDebidos', '0', '$retorno', '$sabado', '$albaranCliente', '$avisoSms', '$avisoEmailDestino', '$avisoEmailOrigen', 'CWIC', 'S', '$idUsuario', '$pais', 'Y', '$inactivo')";

        if ($internacional == true && $ok == true && $sigue == true) {
            $NOintegridad = "SET FOREIGN_KEY_CHECKS=0;";
            $SIintegridad = "SET FOREIGN_KEY_CHECKS=1;";
            $result = mysqli_query($link, $NOintegridad);
            $result = mysqli_query($link, $consulta);
            $result = mysqli_query($link, $SIintegridad);
            $consulta = "UPDATE albaranes SET tipo='Y', transmitido = 'S' WHERE albaran='$albaranError' AND subAlbaran='$subAlbaranError'";
            $result = mysqli_query($link, $consulta);
            //Compureb o si ya tiene llamada internacional.
            $consulta = "SELECT idTrafico "
                    . "FROM trafico "
                    . "WHERE idCliente='$idCliente' AND "
                    . "fecha='$fecha' "
                    . "AND (estado='Sin Asignar' OR estado='Asignado') AND "
                    . "idOrigen='$idOrigen' AND "
                    . "idTraficoTipo=(SELECT idTraficoTipo FROM serviciosinternacional WHERE idServicio='$servicio')";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$pos[0]','$albaranError','$subAlbaranError')";
                $result = mysqli_query($link, $consulta);
            } else {
                $consulta = "select d.`idDireccionHabitual` from `direccioneshabitualesorigen` d where d.`idCliente` = '$idCliente' and d.`direccion` = '$direccionOrigen' and d.`codigoPostal` = '$cpOrigen' and d.`poblacion` = '$poblacionOrigen'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $idOrigen = $pos[0];
                }
                $fechaActual = date("Y/m/d");
                if ($fechaActual != $fecha) {
                    $fecha2 = $ano . "-" . $mes . "-" . $dia;
                    $dias = array('domingo', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado');
                    $diaSemana = $dias[date('N', strtotime($fecha2))];
                    //COMPRUEBO SI PARA EL DIA INDICADO TIENE UNA RECOGIDA FIJA, SI ES ASI LA CREO
                    $consulta = "SELECT tf.horaDesde, tf.horaLimite, tf.idEmpresa, tf.observaciones, tf.idMensajero, c.nombre, c.direccion, c.codigoPostal, c.poblacion, c.telefono, c.email, e.nombre, e.codigoPostal, e.poblacion, e.direccion, e.telefono, e.email "
                            . "FROM traficofijos tf "
                            . "JOIN clientes c "
                            . "ON c.idCliente=tf.idCliente "
                            . "JOIN empresas e "
                            . "ON e.idEmpresa=c.idEmpresa "
                            . "WHERE tf.idCliente='$idCliente' AND "
                            . "tf.$diaSemana='S' AND "
                            . "tf.idDireccionHabitual='$idOrigen' AND "
                            . "tf.activo='1' AND "
                            . "tf.idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
                    $result = mysqli_query($link, $consulta);
                    if ($pos = mysqli_fetch_array($result)) {
                        $idTrafico = 1;
                        $desde = $pos[0];
                        $hasta = $pos[1];
                        $idEmpresa = $pos[2];
                        $observaciones = $pos[3];
                        $idMensajero = $pos[4];
                        $remitente = $pos[5];
                        $direccionOrigen = $pos[6];
                        $codigoPostalOrigen = $pos[7];
                        $poblacionOrigen = $pos[8];
                        $telefonoOrigen = $pos[9];
                        $emailOrigen = $pos[10];
                        $destinatario = $pos[11];
                        $codigoPostalDestino = $pos[12];
                        $poblacionDestino = $pos[13];
                        $direccionDestino = $pos[14];
                        $telefonoDestino = $pos[15];
                        $emailDestino = $pos[16];
                        $consulta = "SELECT remitente, direccion, codigoPostal, poblacion, telefono, email FROM direccioneshabitualesorigen WHERE idDireccionHabitual='$idOrigen'";
                        $result = mysqli_query($link, $consulta);
                        if ($pos = mysqli_fetch_array($result)) {
                            $remitente = $pos[0];
                            $direccionOrigen = $pos[1];
                            $codigoPostalOrigen = $pos[2];
                            $poblacionOrigen = $pos[3];
                            $telefonoOrigen = $pos[4];
                            $emailOrigen = $pos[5];
                        }
                        $consulta = "SELECT MAX(idTrafico) FROM trafico";
                        $result = mysqli_query($link, $consulta);
                        if ($pos = mysqli_fetch_array($result)) {
                            $idTrafico = $pos[0];
                            $idTrafico = $idTrafico + 1;
                        }
                        if (empty($idMensajero)) {
                            $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen, fijo) VALUES('$idTrafico', (SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$desde', '$hasta', '$idOrigen', 'S')";
                            $result = mysqli_query($link, $consulta);
                        } else {
                            $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen, fijo, idMensajero) VALUES('$idTrafico', (SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$desde', '$hasta', '$idOrigen', 'S', '$idMensajero')";
                            $result = mysqli_query($link, $consulta);
                        }
                        //$url = "http://91.126.38.178/portugalFuera/nuevaRecogida.php?idEmpresa=" . urlencode($idEmpresa) . "&remitente=" . urlencode($remitente) . "&direccionOrigen=" . urlencode($direccionOrigen) . "&codigoPostalOrigen=" . urlencode($codigoPostalOrigen) . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&emailOrigen=" . urlencode($emailOrigen) . "&destinatario=" . urlencode($destinatario) . "&codigoPostalDestino=" . urlencode($codigoPostalDestino) . "&poblacionDestino=" . urlencode($poblacionDestino) . "&direccionDestino=" . urlencode($direccionDestino) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&emailDestino=" . urlencode($emailDestino) . "&horaDesde=" . urlencode($desde) . "&horaHasta=" . urlencode($hasta) . "&idCliente=" . urlencode($idCliente) . "&idTrafico=" . urlencode($idTrafico) . "&mensajero=" . urlencode($idMensajero) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . urlencode($fecha2);
//http://10.2.232.17
                        //$url = "http://" . $ip . "/portugalFuera/nuevaRecogida.php?idEmpresa=" . urlencode($idEmpresa) . "&remitente=" . urlencode($remitente) . "&direccionOrigen=" . urlencode($direccionOrigen) . "&codigoPostalOrigen=" . urlencode($codigoPostalOrigen) . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&emailOrigen=" . urlencode($emailOrigen) . "&destinatario=" . urlencode($destinatario) . "&codigoPostalDestino=" . urlencode($codigoPostalDestino) . "&poblacionDestino=" . urlencode($poblacionDestino) . "&direccionDestino=" . urlencode($direccionDestino) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&emailDestino=" . urlencode($emailDestino) . "&horaDesde=" . urlencode($desde) . "&horaHasta=" . urlencode($hasta) . "&idCliente=" . urlencode($idCliente) . "&idTrafico=" . urlencode($idTrafico) . "&mensajero=" . urlencode($idMensajero) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . urlencode($fecha2);
                        //$traficoWs = file_get_contents($url);
                        array_push($respuesta, true);
                        array_push($respuesta, $idTrafico);
                    }
                }
                if (count($respuesta) == 0) {
                    $horarios = array();
                    $consulta = 'SELECT DATE_FORMAT(NOW(), "%H"), DATE_FORMAT(NOW(), "%i")';
                    $result = mysqli_query($link, $consulta);
                    if ($pos = mysqli_fetch_array($result)) {
                        $horaActual = $pos[0];
                        $minutosActual = $pos[1];
                        $primeraHora = "";
                        if (!isset($pais) || mb_strtoupper($pais, 'UTF-8') == "ESPAÑA" || mb_strtoupper($pais, 'UTF-8') == "ESPAñA" || mb_strtoupper($pais, 'UTF-8') == "PORTUGAL" || mb_strtoupper($pais, 'UTF-8') == "ANDORRA") {
                            $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN servicios s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '0' ORDER BY tth.desde, tth.hasta";
                        } else {
                            $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN serviciosinternacional s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '0' ORDER BY tth.desde, tth.hasta";
                        }

                        $result = mysqli_query($link, $consulta);
                        while ($pos = mysqli_fetch_array($result)) {
                            $horario = array();
                            $desde = explode(":", $pos[0]);
                            if (($primeraHora == "" || $primeraHora == $desde[0]) && (($fecha != $fechaActual) || ($fecha == $fechaActual && (($horaActual < $desde[0]) || ($horaActual == $desde[0] && $minutosActual <= $desde[1]))))) {
                                if (count($horarios) == 0)
                                    $primeraHora = $desde[0];
                                array_push($horario, $pos[0]);
                                array_push($horario, $pos[1]);
                                array_push($horarios, $horario);
                            }
                        }
                        $reversed = array_reverse($horarios);
                        if (!isset($pais) || mb_strtoupper($pais, 'UTF-8') == "ESPAÑA" || mb_strtoupper($pais, 'UTF-8') == "ESPAñA" || mb_strtoupper($pais, 'UTF-8') == "PORTUGAL" || mb_strtoupper($pais, 'UTF-8') == "ANDORRA") {
                            $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN servicios s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '1' ORDER BY tth.desde, tth.hasta";
                        } else {
                            $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN serviciosinternacional s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '1' ORDER BY tth.desde, tth.hasta";
                        }

                        $result = mysqli_query($link, $consulta);
                        while ($pos = mysqli_fetch_array($result)) {
                            $horario = array();
                            $desde = explode(":", $pos[0]);
                            if (($fecha == $fechaActual && (($horaActual < $desde[0]) || ($horaActual == $desde[0] && $minutosActual <= $desde[1]))) || $fecha != $fechaActual) {
                                array_push($horario, $pos[0]);
                                array_push($horario, $pos[1]);
                                array_push($reversed, $horario);
                            }
                        }
                        $horarios = $reversed;
                    }
                    array_push($respuesta, false);
                    array_push($respuesta, $horarios);
                }
            }
            $consulta = "DELETE FROM albaraneserror WHERE albaran='$albaranError' AND subAlbaran='$subAlbaranError'";
            $result = mysqli_query($link, $consulta);

            $comodin = $codigo_de_barras;
            $alb = [];
            array_push($alb, "texto");
            if ($idRuta == "6") {
                // if ($idEmpresa == "SAB") {
                //     $consulta = "call `accionalbaranmayoristaV2_526`('$albaranError" . "$subAlbaranError', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                // } else {
                //     $consulta = "call `accionalbaranmayoristaV2`('$albaranError" . "$subAlbaranError', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', '" . trim($comodin) . "', '" . trim($uid) . "');";
                // }
                // if ($sentencia = mysqli_prepare($link, $consulta)) {
                //     mysqli_stmt_execute($sentencia);
                //     mysqli_stmt_bind_result($sentencia, $rrr);
                //     while (mysqli_stmt_fetch($sentencia)) {
                //         array_push($alb, $rrr);
                //     }
                //     mysqli_stmt_close($sentencia);
                // }
                $consultaDigito = "SELECT `digitocontrolGLS`('" . trim($codigo_de_barras) . "001')";
                $result = mysqli_query($link, $consultaDigito);
                while ($pos = mysqli_fetch_array($result)) {
                    $a = $pos[0];
                    $codigo_de_barras = $codigo_de_barras . "001" . $a;
                }
                $selectInsertOrUpdateMatchingAlbRuta = "INSERT INTO matchingalbruta (idruta, albmyimpackta, bulto ,albruta, guid, idusuario) VALUE 
        ( '6', '" . $albaranError . $subAlbaranError . "', '$totalBultos', '" . trim($codigo_de_barras) . "', '" . trim($uid) . "', '" . $_SESSION["idCliente"] . "') ON DUPLICATE KEY UPDATE   albruta='" . trim($codigo_de_barras) . "', guid='" . trim($uid) . "', idusuario= 'SBESCRITO'";
                $result = mysqli_query($link, $selectInsertOrUpdateMatchingAlbRuta);


                if ($_SESSION["imprimirEtiqueta"] == "1") {
                    $etiquetar = 1;
                    $temp = [];
                    $temp[0] = $albaranError . $subAlbaranError;
                    $temp[1] = trim($uid);
                    array_push($arrayAlbaranes, $temp);
                } else {
                    $etiquetar = 0;
                }
            }
            // if ($sigue) {
            //     $subAlbaranError = $subAlbaranError + 1;
            // }
            $subAlbaranError = "";
            $albaranError = "";
        }
    }
}















if ($internacional == true && $idRuta == "5") {
    if (empty($albaranError)) {
        # code...
        //capturo el albran que tocaria (el maximo siguiente)
        $consulta = "select albaran, subalbaran from clientes where idcliente = '$idCliente'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $albaranError = $pos['albaran'];
            $subAlbaranError = $pos['subalbaran'];
        }

        if (empty($albaranError)) {
            $subAlbaranError = "100";
            $consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $albaranError = $pos['albaran'];
            }
            $albaranNext = $albaranError;
            $albaranNext = $albaranNext + 1;
            $actualizarWidget = "UPDATE empresas SET albaran='$albaranNext' WHERE idEmpresa='$idEmpresa'";
            $result = mysqli_query($link, $actualizarWidget);
            $actualizarWidget = "UPDATE clientes SET albaran='$albaranError', subAlbaran='101' WHERE idCliente='$idCliente'";
            $result = mysqli_query($link, $actualizarWidget);
        } else {
            //si es el ultimo subalbaran capturo el nuevo albaran
            if ($subAlbaranError == "901") {

                $subAlbaranError = "100";
                $consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";


                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $albaranError = $pos['albaran'];
                }
                $albaranNext = $albaranError;
                $albaranNext = $albaranNext + 1;
                $actualizarWidget = "UPDATE empresas SET albaran='$albaranNext' WHERE idEmpresa='$idEmpresa'";

                $result = mysqli_query($link, $actualizarWidget);
                $actualizarWidget = "UPDATE clientes SET albaran='$albaranError', subAlbaran='101' WHERE idCliente='$idCliente'";

                $result = mysqli_query($link, $actualizarWidget);
            } else {

                //si no es el siguiente capturo el albaran y sub albaran del cliente
                $subAlbaranNext = $subAlbaranError + 1;
                $actualizarWidget = "UPDATE clientes SET albaran='$albaranError', subAlbaran='$subAlbaranNext' WHERE idCliente='$idCliente'";


                $result = mysqli_query($link, $actualizarWidget);
            }
        }
    }

    $aCargo = 'MBXES';
    $aOrigen = 'MBXES';
    $idAgencia = 'MBXES';

    $inactivo = "0";
    if ($idCliente == "50033") {
        $inactivo = "1";
    }

    if ($totalBultos == 0 || $totalBultos == "0") {
        $totalBultos = 1;
    }

    if ($totalPeso == 0 || $totalPeso == "0") {
        $totalPeso = 1;
    }

    $consulta = "INSERT INTO albaranes(albaran, subAlbaran, albaranPortugal, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, cobrarDestino, portes, importePortes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, grabacion, transmitido, idUsuario,paisdestino, tipo, inactivo) VALUES('$albaranError', '$subAlbaranError', '$albaranPortugal', '$idEmpresa', '$aCargo', '$aOrigen', '$idRuta', '" . addslashes($referencia) . "', '$nombreUsuario', '$fecha', '$idCliente', '$departamento', '$remitente', '$cpOrigen', '" . addslashes($poblacionOrigen) . "', '" . addslashes($direccionOrigen) . "', '$telefonoOrigen', '$emailOrigen', '" . addslashes($destinatario) . "', '$cpDestino', '" . addslashes($poblacionDestino) . "', '$idZona', '$idProvincia', '" . addslashes($direccionDestino) . "', '$telefonoDestino', '$movilDestino', '$emailDestino', '$agencia_destino','$kms','$servicio', '$totalPeso', '$totalBultos', '" . addslashes($observaciones) . "', '$reembolso', '0', 'N', '$portesDebidos', '0', '$retorno', '$sabado', '$albaranCliente', '$avisoSms', '$avisoEmailDestino', '$avisoEmailOrigen', 'CWIC', 'S', '$idUsuario', '$pais', 'Y', '$inactivo')";
    $NOintegridad = "SET FOREIGN_KEY_CHECKS=0;";
    $SIintegridad = "SET FOREIGN_KEY_CHECKS=1;";
    $result = mysqli_query($link, $NOintegridad);
    $result = mysqli_query($link, $consulta);
    $result = mysqli_query($link, $SIintegridad);
    $consulta = "UPDATE albaranes SET tipo='Y', transmitido = 'S' WHERE albaran='$albaranError' AND subAlbaran='$subAlbaranError'";
    $result = mysqli_query($link, $consulta);
    //Compureb o si ya tiene llamada internacional.
    $consulta = "SELECT idTrafico "
            . "FROM trafico "
            . "WHERE idCliente='$idCliente' AND "
            . "fecha='$fecha' "
            . "AND (estado='Sin Asignar' OR estado='Asignado') AND "
            . "idOrigen='$idOrigen' AND "
            . "idTraficoTipo=(SELECT idTraficoTipo FROM serviciosinternacional WHERE idServicio='$servicio')";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$pos[0]','$albaranError','$subAlbaranError')";
        $result = mysqli_query($link, $consulta);
    } else {
        $consulta = "select d.`idDireccionHabitual` from `direccioneshabitualesorigen` d where d.`idCliente` = '$idCliente' and d.`direccion` = '$direccionOrigen' and d.`codigoPostal` = '$cpOrigen' and d.`poblacion` = '$poblacionOrigen'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $idOrigen = $pos[0];
        }
        $fechaActual = date("Y/m/d");
        if ($fechaActual != $fecha) {
            $fecha2 = $ano . "-" . $mes . "-" . $dia;
            $dias = array('domingo', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado');
            $diaSemana = $dias[date('N', strtotime($fecha2))];
            //COMPRUEBO SI PARA EL DIA INDICADO TIENE UNA RECOGIDA FIJA, SI ES ASI LA CREO
            $consulta = "SELECT tf.horaDesde, tf.horaLimite, tf.idEmpresa, tf.observaciones, tf.idMensajero, c.nombre, c.direccion, c.codigoPostal, c.poblacion, c.telefono, c.email, e.nombre, e.codigoPostal, e.poblacion, e.direccion, e.telefono, e.email "
                    . "FROM traficofijos tf "
                    . "JOIN clientes c "
                    . "ON c.idCliente=tf.idCliente "
                    . "JOIN empresas e "
                    . "ON e.idEmpresa=c.idEmpresa "
                    . "WHERE tf.idCliente='$idCliente' AND "
                    . "tf.$diaSemana='S' AND "
                    . "tf.idDireccionHabitual='$idOrigen' AND "
                    . "tf.activo='1' AND "
                    . "tf.idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $idTrafico = 1;
                $desde = $pos[0];
                $hasta = $pos[1];
                $idEmpresa = $pos[2];
                $observaciones = $pos[3];
                $idMensajero = $pos[4];
                $remitente = $pos[5];
                $direccionOrigen = $pos[6];
                $codigoPostalOrigen = $pos[7];
                $poblacionOrigen = $pos[8];
                $telefonoOrigen = $pos[9];
                $emailOrigen = $pos[10];
                $destinatario = $pos[11];
                $codigoPostalDestino = $pos[12];
                $poblacionDestino = $pos[13];
                $direccionDestino = $pos[14];
                $telefonoDestino = $pos[15];
                $emailDestino = $pos[16];
                $consulta = "SELECT remitente, direccion, codigoPostal, poblacion, telefono, email FROM direccioneshabitualesorigen WHERE idDireccionHabitual='$idOrigen'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $remitente = $pos[0];
                    $direccionOrigen = $pos[1];
                    $codigoPostalOrigen = $pos[2];
                    $poblacionOrigen = $pos[3];
                    $telefonoOrigen = $pos[4];
                    $emailOrigen = $pos[5];
                }
                $consulta = "SELECT MAX(idTrafico) FROM trafico";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $idTrafico = $pos[0];
                    $idTrafico = $idTrafico + 1;
                }
                if (empty($idMensajero)) {
                    $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen, fijo) VALUES('$idTrafico', (SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$desde', '$hasta', '$idOrigen', 'S')";
                    $result = mysqli_query($link, $consulta);
                } else {
                    $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen, fijo, idMensajero) VALUES('$idTrafico', (SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$desde', '$hasta', '$idOrigen', 'S', '$idMensajero')";
                    $result = mysqli_query($link, $consulta);
                }
                //$url = "http://91.126.38.178/portugalFuera/nuevaRecogida.php?idEmpresa=" . urlencode($idEmpresa) . "&remitente=" . urlencode($remitente) . "&direccionOrigen=" . urlencode($direccionOrigen) . "&codigoPostalOrigen=" . urlencode($codigoPostalOrigen) . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&emailOrigen=" . urlencode($emailOrigen) . "&destinatario=" . urlencode($destinatario) . "&codigoPostalDestino=" . urlencode($codigoPostalDestino) . "&poblacionDestino=" . urlencode($poblacionDestino) . "&direccionDestino=" . urlencode($direccionDestino) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&emailDestino=" . urlencode($emailDestino) . "&horaDesde=" . urlencode($desde) . "&horaHasta=" . urlencode($hasta) . "&idCliente=" . urlencode($idCliente) . "&idTrafico=" . urlencode($idTrafico) . "&mensajero=" . urlencode($idMensajero) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . urlencode($fecha2);
//http://10.2.232.17
                //$url = "http://" . $ip . "/portugalFuera/nuevaRecogida.php?idEmpresa=" . urlencode($idEmpresa) . "&remitente=" . urlencode($remitente) . "&direccionOrigen=" . urlencode($direccionOrigen) . "&codigoPostalOrigen=" . urlencode($codigoPostalOrigen) . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&emailOrigen=" . urlencode($emailOrigen) . "&destinatario=" . urlencode($destinatario) . "&codigoPostalDestino=" . urlencode($codigoPostalDestino) . "&poblacionDestino=" . urlencode($poblacionDestino) . "&direccionDestino=" . urlencode($direccionDestino) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&emailDestino=" . urlencode($emailDestino) . "&horaDesde=" . urlencode($desde) . "&horaHasta=" . urlencode($hasta) . "&idCliente=" . urlencode($idCliente) . "&idTrafico=" . urlencode($idTrafico) . "&mensajero=" . urlencode($idMensajero) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . urlencode($fecha2);
                //$traficoWs = file_get_contents($url);
                array_push($respuesta, true);
                array_push($respuesta, $idTrafico);
            }
        }
        if (count($respuesta) == 0) {
            $horarios = array();
            $consulta = 'SELECT DATE_FORMAT(NOW(), "%H"), DATE_FORMAT(NOW(), "%i")';
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $horaActual = $pos[0];
                $minutosActual = $pos[1];
                $primeraHora = "";
                if (!isset($pais) || mb_strtoupper($pais, 'UTF-8') == "ESPAÑA" || mb_strtoupper($pais, 'UTF-8') == "ESPAñA" || mb_strtoupper($pais, 'UTF-8') == "PORTUGAL" || mb_strtoupper($pais, 'UTF-8') == "ANDORRA") {
                    $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN servicios s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '0' ORDER BY tth.desde, tth.hasta";
                } else {
                    $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN serviciosinternacional s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '0' ORDER BY tth.desde, tth.hasta";
                }

                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $horario = array();
                    $desde = explode(":", $pos[0]);
                    if (($primeraHora == "" || $primeraHora == $desde[0]) && (($fecha != $fechaActual) || ($fecha == $fechaActual && (($horaActual < $desde[0]) || ($horaActual == $desde[0] && $minutosActual <= $desde[1]))))) {
                        if (count($horarios) == 0)
                            $primeraHora = $desde[0];
                        array_push($horario, $pos[0]);
                        array_push($horario, $pos[1]);
                        array_push($horarios, $horario);
                    }
                }
                $reversed = array_reverse($horarios);
                if (!isset($pais) || mb_strtoupper($pais, 'UTF-8') == "ESPAÑA" || mb_strtoupper($pais, 'UTF-8') == "ESPAñA" || mb_strtoupper($pais, 'UTF-8') == "PORTUGAL" || mb_strtoupper($pais, 'UTF-8') == "ANDORRA") {
                    $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN servicios s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '1' ORDER BY tth.desde, tth.hasta";
                } else {
                    $consulta = "SELECT tth.desde, tth.hasta FROM traficotipohorarios tth JOIN serviciosinternacional s ON s.idTraficoTipo=tth.idTraficoTipo WHERE s.idServicio='$servicio' AND tth.fijo = '1' ORDER BY tth.desde, tth.hasta";
                }

                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $horario = array();
                    $desde = explode(":", $pos[0]);
                    if (($fecha == $fechaActual && (($horaActual < $desde[0]) || ($horaActual == $desde[0] && $minutosActual <= $desde[1]))) || $fecha != $fechaActual) {
                        array_push($horario, $pos[0]);
                        array_push($horario, $pos[1]);
                        array_push($reversed, $horario);
                    }
                }
                $horarios = $reversed;
            }
            array_push($respuesta, false);
            array_push($respuesta, $horarios);
        }
    }
    $consulta = "DELETE FROM albaraneserror WHERE albaran='$albaranError' AND subAlbaran='$subAlbaranError'";
    $result = mysqli_query($link, $consulta);
    $subAlbaranError = "";
    $albaranError = "";
}























$grabar = false;
$transmitido = "N";
$albaranPortugal = "";
//PORTUGAL	
if (strlen($cpDestino) == 4 && $idRuta == '1') {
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
    $url = "http://" . $ip . "/portugalFuera/nuevoEnvioPortugal.php?cliente=" . urlencode($idCliente) . "&emailOrigen=" . urlencode($emailOrigen) . "&departamento=" . urlencode($departamento) . "&referencia=" . urlencode($referencia) . "&bultos=" . $bultos . "&albaranCliente=" . $albaranClientePT . "&direccionDestino=" . urlencode($direccionDestino) . "&emailDestino=" . urlencode($emailDestino) . "&avisoEmailDestino=" . $avisoEmailDestinoPT . "&movilDestino=" . urlencode($movilDestino) . "&destinatario=" . urlencode($destinatario) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&codigoPostalDestino=" . $codigoPostalDestino . "&avisoSms=" . $avisoSmsDestinoPT . "&poblacionDestino=" . urlencode($poblacionDestino) . "&reembolso=" . $reembolso . "&retorno=" . $retornoPT . "&sabado=" . $sabadoPT . "&direccionOrigen=" . urlencode($direccionOrigen) . "&avisoEmailOrigen=" . $avisoEmailOrigenPT . "&remitente=" . urlencode($remitente) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&codigoPostalOrigen=" . $codigoPostalOrigen . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . $fechaPortugal . "&servicio=" . $servicioPT . "&peso=" . $totalPeso . "&empresa=" . $idEmpresa . "&gestionOrigen=" . $gestionOrigen . "&gestionDestino=" . $gestionDestino . "&valor=" . $valor . "&anticipo=" . $anticipo;
    //$url = "http://91.126.38.178/portugalFuera/nuevoEnvioPortugal.php?cliente=" . urlencode($idCliente) . "&emailOrigen=" . urlencode($emailOrigen) . "&departamento=" . urlencode($departamento) . "&referencia=" . urlencode($referencia) . "&bultos=" . $bultos . "&albaranCliente=" . $albaranClientePT . "&direccionDestino=" . urlencode($direccionDestino) . "&emailDestino=" . urlencode($emailDestino) . "&avisoEmailDestino=" . $avisoEmailDestinoPT . "&movilDestino=" . urlencode($movilDestino) . "&destinatario=" . urlencode($destinatario) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&codigoPostalDestino=" . $codigoPostalDestino . "&avisoSms=" . $avisoSmsDestinoPT . "&poblacionDestino=" . urlencode($poblacionDestino) . "&reembolso=" . $reembolso . "&retorno=" . $retornoPT . "&sabado=" . $sabadoPT . "&direccionOrigen=" . urlencode($direccionOrigen) . "&avisoEmailOrigen=" . $avisoEmailOrigenPT . "&remitente=" . urlencode($remitente) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&codigoPostalOrigen=" . $codigoPostalOrigen . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . $fechaPortugal . "&servicio=" . $servicioPT . "&peso=" . $peso . "&empresa=" . $idEmpresa . "&gestionOrigen=" . $gestionOrigen . "&gestionDestino=" . $gestionDestino . "&valor=" . $valor . "&anticipo=" . $anticipo;
    $envioPortugal = file_get_contents($url);
    $envioPortugal = nl2br($envioPortugal);
    //SEPARO LAS LINEAS DEL FICHERO
    $respuesta = split('<br />', $envioPortugal);
    //SI EN LA POSICION 0 ME DEVUELVE OK ES QUE SE HA CREADO CORRECTAMENTE EL ENVIO A PORTUGAL
    if (trim($respuesta[4]) == "OK") {
        $albaran = substr(trim($respuesta[5]), 12, 7);
        $subAlbaran = substr(trim($respuesta[5]), 19, 3);
        $albaranPortugal = trim($respuesta[6]);
        $grabar = true;
        $transmitido = "S";
    }
} else {
    $albaran = $albaranError;
    $subAlbaran = $subAlbaranError;
    $grabar = true;
}
if ($grabar == true && $internacional == false) {
    $consulta = "SELECT idagencia 
    FROM `canalizaciones` c 
    WHERE
    c.`idPoblacion` = (
    SELECT idpoblacion 
    FROM poblaciones p 
    WHERE 
    p.`codigoPostal` = '$cpDestino' AND 
    p.`nombre` = '$poblacionDestino' limit 1) AND 
    c.`idRuta` = '$idRuta'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $idAgencia = $pos['idagencia'];
    }
    $consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa' AND idRuta='$idRuta'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $aCargo = $pos['idAgencia'];
        $aOrigen = $pos['idAgencia'];
        if ($idEmpresa == "SAB" && $idRuta == "6") {
            $aCargo = "X27";
            $aOrigen = "X27";
        }
        $remitente = str_replace("'", "''", $remitente);
        $poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
        $direccionOrigen = str_replace("'", "''", $direccionOrigen);
        $destinatario = str_replace("'", "''", $destinatario);
        $poblacionDestino = str_replace("'", "''", $poblacionDestino);
        $direccionDestino = str_replace("'", "''", $direccionDestino);
        $observaciones = str_replace("'", "''", $observaciones);
        $referencia = str_replace("'", "''", $referencia);

        //Reemplazamos el caracter ; para que cuando venga informado de GLS no rompa el fichero.
        $remitente = str_replace(";", "-", $remitente);
        $direccionOrigen = str_replace(";", "-", $direccionOrigen);
        $destinatario = str_replace(";", "-", $destinatario);
        $direccionDestino = str_replace(";", "-", $direccionDestino);
        $observaciones = str_replace(";", "-", $observaciones);
        $referencia = str_replace(";", "-", $referencia);
        $emailDestino = str_replace(";", "-", $emailDestino);

        $inactivo = "0";
        if ($idCliente == "50033") {
            $inactivo = "1";
        }
        $consulta = "INSERT INTO albaranes(albaran, subAlbaran, albaranPortugal, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, cobrarDestino, portes, importePortes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, grabacion, transmitido, idUsuario, inactivo) VALUES('$albaran', '$subAlbaran', '$albaranPortugal', '$idEmpresa', '$aCargo', '$aOrigen', '$idRuta', '$referencia', '$nombreUsuario', '$fecha', '$idCliente', '$departamento', '$remitente', '$cpOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$emailOrigen', '$destinatario', '$cpDestino', '$poblacionDestino', '$idZona', '$idProvincia', '$direccionDestino', '$telefonoDestino', '$movilDestino', '$emailDestino', '$idAgencia','$kms','$servicio', '$totalPeso', '$totalBultos', '$observaciones', '$reembolso', '0', 'N', '$portesDebidos', '0', '$retorno', '$sabado', '$albaranCliente', '$avisoSms', '$avisoEmailDestino', '$avisoEmailOrigen', 'CWIC', '$transmitido', '$idUsuario', '$inactivo')";
        $result = mysqli_query($link, $consulta);
        if (($servicio == "016" || $servicio == "66S") && $idEmpresa == "SAB") {
            $destinatario = "801sabino@tourlineexpress.com,801attcliente@tourlineexpress.com,801attcliente2@tourlineexpress.com";
            $asunto = "Nuevo servicio medio dia";
            $cuerpo = 'El cliente: ' . $idCliente . " ha grabado un nuevo servicio medio dia para el: " . $fecha;
            //para el envío en formato HTML 
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
            //dirección del remitente 
            $headers .= "From: Impackta <info@impackta.com>\r\n";
            mail($destinatario, $asunto, $cuerpo, $headers);
        }
        $consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$idTrafico','$albaran','$subAlbaran')";
        $result = mysqli_query($link, $consulta);
        $consulta = "DELETE FROM albaraneserror WHERE albaran='$albaranError' AND subAlbaran='$subAlbaranError'";
        $result = mysqli_query($link, $consulta);
        //codigo francisco
        $alb = [];
        array_push($alb, "texto");
        if ($idRuta == "6") {
            if ($idEmpresa == "SAB") {
                $consulta = "call `accionalbaranmayoristaV2_526`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', 'NACIONAL', ' ');";
            }else if ($idEmpresa == "GLSPAM") {
                $consulta = "call `albaranCarrierExterno`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', 'NACIONAL', ' ');";
            } else {
                $consulta = "call `accionalbaranmayoristaV2`('$albaran" . "$subAlbaran', '6', '" . $totalBultos . "', '" . $nombreUsuario . "', 'NACIONAL', ' ');";
            }
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_object($result)) {
                $temp = [];
                array_push($alb, $pos->albruta);
            }
        } 
    }
    //codigo francisco
    if ($_SESSION["imprimirEtiqueta"] == "1") {
        //solo hago el echo si quiero imprimir etiquetas
        echo $albaran . $subAlbaran;    
    }
} else if ($grabar == true && $internacional == true) {
    echo json_encode($arrayAlbaranes);
}
?>