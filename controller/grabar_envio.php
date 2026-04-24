<?php
include('../connect.php');

$respuesta = array();
$devuelve = false;
$mensaje = '';
$serviciocompleto = '';
// AC-22/AC-71
$idLlamada = 0;
if (isset($_POST["idLlamada"])) {
    $idLlamada = $_POST["idLlamada"];
}

//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_POST["uid"]) && isset($_POST["id_order"]) && isset($_POST["referencia"]) && isset($_POST["destinatario"]) && isset($_POST["direccion"]) && isset($_POST["cp"]) && isset($_POST["poblacion"]) && isset($_POST["telefono"]) && isset($_POST["movil"]) && isset($_POST["email"]) && isset($_POST["pais"]) && isset($_POST["retorno"]) && isset($_POST["reembolso"]) && isset($_POST["peso"]) && isset($_POST["bultos"]) && isset($_POST["servicio"]) && isset($_POST["observaciones"]) && isset($_POST["id_origen"]) && isset($_POST["followup_email"]) && isset($_POST["followup_sms"])) {
    $uid = $_POST["uid"];
    $id_order = $_POST["id_order"];
    $referencia = $_POST["referencia"];
    $destinatario = $_POST["destinatario"];
    $direccion_destino = $_POST["direccion"];
    $cp_destino = $_POST["cp"];
    $poblacion_destino = $_POST["poblacion"];
    $telefono_destino = $_POST["telefono"];
    $movil_destino = $_POST["movil"];
    $email_destino = $_POST["email"];
    $iso_pais = $_POST["pais"];
    $retorno = $_POST["retorno"];
    $reembolso = $_POST["reembolso"];
    $peso = $_POST["peso"];
    $bultos = $_POST["bultos"];
    $observaciones = $_POST["observaciones"];
    $servicio = $_POST["servicio"];
    $id_origen = $_POST["id_origen"];
    $followup_email = $_POST["followup_email"];
    $followup_sms = $_POST["followup_sms"];
    $fechaEnvio = $_POST["fechaEnvio"];
    $dia = substr($fechaEnvio, 0, 2);
    $mes = substr($fechaEnvio, 3, 2);
    $ano = substr($fechaEnvio, 6, 4);
    $fecha = $ano . "/" . $mes . "/" . $dia;

    if (isset($_POST["departamentoEnvio"])) {
        $departamentoEnvio = $_POST["departamentoEnvio"];
    } else {
        $departamentoEnvio = "";
    }

    if (isset($_POST["tagsEnvio"])) {
        $tagsEnvio = $_POST["tagsEnvio"];
    } else {
        $tagsEnvio = [];
    }

    if ($retorno == "true") {
        $retorno = "S";
    }

    if ($followup_email == "true") {
        $followup_email = "S";
    } else {
        $followup_email = "N";
    }

    if ($followup_sms == "true") {
        $followup_sms = "S";
    } else {
        $followup_sms = "N";
    }

    if (isset($_POST["idTienda"])) {
        $idTienda = $_POST["idTienda"];
    } else {
        $sql = "SELECT idEcommerce FROM clientesecommerce WHERE idCliente = (SELECT idCliente FROM clientes WHERE uidasmgls = ? OR `526uidasmgsl` = ?) LIMIT 1";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $uid, $uid);
        $sentencia->execute();

        $sentencia->bind_result($tienda);


        if ($sentencia->fetch()) {
            $idTienda = $tienda;
        }

        $sentencia->close();
    }

    if (empty($uid) || empty($id_order) || empty($destinatario) || empty($direccion_destino) || empty($cp_destino) || empty($poblacion_destino) || empty($peso) || empty($bultos) || empty($iso_pais)) {
        $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
    } else {
        if ($servicio == "010" || $servicio == "014" || $servicio == "019" || $servicio == "48C" || $servicio == "3400" || $servicio == "3300" || $servicio == "024") {

            //COMPRUEBO QUE EL UID SEA EL CORRECTO
            $sql = "SELECT idCliente, idEmpresa  
                    FROM clientes 
                    WHERE (uidasmgls = ? OR `526uidasmgsl` = ?) AND idCliente = ? ";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('sss', $uid, $uid, $_SESSION["idCliente"]);
            $sentencia->execute();
            $sentencia->bind_result($idCliente, $idEmpresa);

            if ($sentencia->fetch()) {
                $sentencia->close();
                $internacional = 0;

                //CAPTURO EL NOMBRE DEL PAIS
                $sql = "SELECT nombre FROM paisesinternacional WHERE ISO = ? AND idruta = '6'";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('s', $iso_pais);
                $sentencia->execute();
                $sentencia->bind_result($pais_destino);

                if ($sentencia->fetch()) {
                    $sentencia->close();
                    if (strtolower($iso_pais) == "pt") {
                        if ($servicio != "48C" && $servicio != "3400" && $servicio != "3300" && $servicio != "019") {
                            $mensaje = 'Servicio no valido para el pais de destino ' . $pais_destino;
                        } else {
                            if ($servicio == "48C") {
                                $servicio = "48P";
                            }
                            $internacional = 1;
                            $porciones = explode("-", $cp_destino);
                            $cp_destino = $porciones[0];
                        }
                    } else if (strtolower($iso_pais) == "ad") {
                        if ($servicio != "019" && $servicio != "48C") {
                            $mensaje = 'Servicio no valido para el pais de destino ' . $pais_destino;
                        }
                    } else if (strtolower($iso_pais) == "es") {
                        if ($servicio != "010" && $servicio != "014" && $servicio != "019" && $servicio != "48C" && $servicio != "024") {
                            $mensaje = 'Servicio no valido para el pais de destino ' . $pais_destino;
                        }
                    } else {
                        if ($servicio != "3400" && $servicio != "3300") {
                            $mensaje = 'Servicio no valido para el pais de destino ' . $pais_destino;
                        }
                        $internacional = 1;
                    }

                    if (empty($mensaje)) {

                        //COMPRUEBO SI EN IMPACKTA YA EXISTE EL ALBARAN
                        $sql = "SELECT serviciocompleto FROM albaranes_ecommerce WHERE idCliente = ?  AND idEcommerce = ?";
                        $sentencia = $link->prepare($sql);
                        $sentencia->bind_param('ss', $idCliente, $id_order);
                        $sentencia->execute();
                        $sentencia->bind_result($serv);

                        if ($sentencia->fetch()) {
                            $sentencia->close();
                            $mensaje = 'Ya ha generado un envío para el pedido ' . $referencia;
                        } else {
                            $sentencia->close();

                            //CAPTURO AGENCIA CARGO ORIGEN
                            $sql = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa = ? AND idRuta = '6'";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('s', $idEmpresa);
                            $sentencia->execute();
                            $sentencia->bind_result($idAgencia);

                            if ($sentencia->fetch()) {
                                $aCargo = $idAgencia;
                                $aOrigen = $idAgencia;

                                $sentencia->close();
                                //CAPTURO LA DIRECCION DE ORIGEN
                                $sql = "SELECT idDireccionHabitual, remitente, codigoPostal, poblacion, direccion, telefono, email, idEmpresa 
                                        FROM direccioneshabitualesorigen 
                                        WHERE idCliente = ? AND idDireccionHabitual = ?";
                                $sentencia = $link->prepare($sql);
                                $sentencia->bind_param('ss', $idCliente, $id_origen);
                                $sentencia->execute();
                                $sentencia->bind_result($idOrigen, $remitente, $cp_origen, $poblacion_origen, $direccion_origen, $telefono_origen, $email_origen, $idEmpresa_trafico);

                                if ($sentencia->fetch()) {
                                    $sentencia->close();
                                    $nueva_llamada_trafico = false;
                                    $sql = "SELECT idTrafico 
                                    FROM trafico 
                                    WHERE idCliente = ? AND fecha = ? AND estado<>'Finalizado' AND estado<>'Anulado' AND idOrigen = ? AND idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio = ?)";
                                    $sentencia = $link->prepare($sql);
                                    $sentencia->bind_param('ssss', $idCliente, $fecha, $idOrigen, $servicio);
                                    $sentencia->execute();
                                    $sentencia->bind_result($idTrafico);

                                    if ($sentencia->fetch()) {
                                        //Si tiene llamada de trafico
                                        $sentencia->close();
                                    } else {
                                        //No tiene, buscamos si tiene trafico fijo
                                        $sentencia->close();
                                        //Comprobamos si tenemos una "llamada de trafico" para el dia solicitado
                                        //Clasificamos por pais
                                        if (!isset($iso_pais) || mb_strtoupper($iso_pais, 'UTF-8') == "ES" || mb_strtoupper($iso_pais, 'UTF-8') == "PT" || mb_strtoupper($iso_pais, 'UTF-8') == "AD") {
                                            $consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$idCliente' AND fecha='$fecha' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
                                        } else {
                                            $consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$idCliente' AND fecha='$fecha' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo=(SELECT idTraficoTipo FROM serviciosinternacional WHERE idServicio='$servicio')";
                                        }

                                        $result = mysqli_query($link, $consulta);
                                        //Si exite llamada, la devolvemos
                                        if ($pos = mysqli_fetch_array($result)) {
                                            $idTrafico = $pos[0];
                                        } else {
                                            //Si no tiene recogida fija creada, miramo si la tiene en otro dia
                                            //Calcumos el dia de la semana que es la fecha de la nueva llamada de trafico. (El campo se llama como cada dia de la semana)
                                            $dias = array('', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo');
                                            $diaSemana = $dias[date('N', strtotime($fecha))];

                                            //COMPRUEBO SI PARA EL DIA INDICADO TIENE UNA RECOGIDA FIJA, SI ES ASI LA CREO (No necesitamos horarios, es fija)
                                            $consulta = "SELECT tf.horaDesde, tf.horaLimite, tf.idEmpresa, tf.observaciones, tf.idMensajero, c.nombre, c.direccion, c.codigoPostal, c.poblacion, c.telefono, c.email, e.nombre, e.codigoPostal, e.poblacion, e.direccion, e.telefono, e.email FROM traficofijos tf JOIN clientes c ON c.idCliente=tf.idCliente JOIN empresas e ON e.idEmpresa=c.idEmpresa WHERE tf.idCliente='$idCliente' AND tf.$diaSemana='S' AND tf.idDireccionHabitual='$idOrigen' AND tf.activo='1' AND tf.idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
                                            $result = mysqli_query($link, $consulta);

                                            if ($pos = mysqli_fetch_array($result)) {
                                                $idTrafico = 0;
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
                                                //$destinatario = $pos[11];
                                                $codigoPostalDestino = $pos[12];
                                                $poblacionDestino = $pos[13];
                                                $direccionDestino = $pos[14];
                                                $telefonoDestino = $pos[15];
                                                $emailDestino = $pos[16];

                                                //Cogemos la info de origen.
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

                                                //Cogemos el ultimo idtrafico que existe (No autoincremental)
                                                $consulta = "SELECT MAX(idTrafico) FROM trafico";
                                                $result = mysqli_query($link, $consulta);

                                                if ($pos = mysqli_fetch_array($result)) {
                                                    $idTrafico = $pos[0];
                                                    //Le sumamos uno (a la vieja usanza) ;)
                                                    $idTrafico = $idTrafico + 1;
                                                }

                                                //Grabamos la llamada de trafico, dependiendo el si hay idmensajero o no.
                                                if (empty($idMensajero)) {
                                                    $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen, fijo) VALUES('$idTrafico', (SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$desde', '$hasta', '$idOrigen', 'S')";
                                                    $result = mysqli_query($link, $consulta);
                                                } else {
                                                    $consulta = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idCliente, observaciones, fecha, horaDesde, horaLimite, idOrigen, fijo, idMensajero) VALUES('$idTrafico', (SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio'), '$idEmpresa', '$idCliente', '$observaciones', '$fecha', '$desde', '$hasta', '$idOrigen', 'S', '$idMensajero')";
                                                    $result = mysqli_query($link, $consulta);
                                                }
                                            }
                                        }


                                        if ($idTrafico == 0) {
                                            //No hay fija, creo una nueva llamada de trafico por defecto.
                                            //si vienen los horarios me los quedo.
                                            if (isset($_POST["horario"])) {
                                                $desde_llamada = explode(" ", $_POST["horario"])[0];
                                                $hasta_llamada = explode(" ", $_POST["horario"])[1];
                                            } else {
                                                //CAPTURO LOS HOARIO Y EL TIPO DE SERVICIO
                                                $sql = "SELECT tth.desde, tth.hasta 
                                                    FROM traficotipohorarios tth 
                                                    JOIN servicios s ON s.idTraficoTipo=tth.idTraficoTipo 
                                                    WHERE s.idServicio = ? AND tth.fijo = '1' ORDER BY tth.desde, tth.hasta 
                                                    LIMIT 1";
                                                $sentencia = $link->prepare($sql);
                                                $sentencia->bind_param('s', $servicio);
                                                $sentencia->execute();
                                                $sentencia->bind_result($desde_llamada, $hasta_llamada);
                                                $sentencia->fetch();
                                                $sentencia->close();
                                            }

                                            //CAPTURO LA ID DE TRAFICO
                                            $sql = "SELECT MAX(idTrafico) FROM trafico";
                                            $sentencia = $link->prepare($sql);
                                            $sentencia->execute();
                                            $sentencia->bind_result($idTrafico);

                                            if ($sentencia->fetch()) {
                                                $idTrafico = $idTrafico + 1;
                                                $nueva_llamada_trafico = true;
                                            }
                                            $sentencia->close();
                                        }
                                    }

                                    $grabar = false;

                                    if (strtolower($iso_pais) == "es" || strtolower($iso_pais) == "ad" || strtolower($iso_pais) == "pt") {
                                        $num = 0;

                                        //CAPTURO ZONA DE DESTINO + PROVINCIA                                               
                                        $sql = "SELECT p.idProvincia, c.idZona, c.idAgencia, c.kms, p.nombre    
                                        FROM canalizaciones c 
                                        JOIN poblaciones p ON c.idPoblacion=p.idPoblacion 
                                        WHERE p.codigoPostal = ? AND c.idRuta='6' 
                                        GROUP BY p.idProvincia, c.idZona, c.idAgencia";
                                        $sentencia = $link->prepare($sql);
                                        $sentencia->bind_param('s', $cp_destino);
                                        $sentencia->execute();

                                        $sentencia->bind_result($idProvincia, $idZona, $aDestino, $kms, $poblacion_test);


                                        while ($sentencia->fetch()) {
                                            $num = $num + 1;
                                        }

                                        $sentencia->close();



                                        if ($num == 1) {
                                            $grabar = true;

                                            if (empty($poblacion_destino) || $poblacion_destino == '.') {
                                                $poblacion_destino = $poblacion_test;
                                            }
                                        } elseif ($num >= 0) {
                                            $num = 0;

                                            $sql = "SELECT p.idProvincia, c.idZona, c.idAgencia, c.kms, p.codigoPostal  
                                            FROM canalizaciones c 
                                            JOIN poblaciones p ON c.idPoblacion=p.idPoblacion 
                                            WHERE p.nombre = ? AND c.idRuta='6' 
                                            GROUP BY p.idProvincia, c.idZona, c.idAgencia";
                                            $sentencia = $link->prepare($sql);
                                            $sentencia->bind_param('s', $poblacion_destino);
                                            $sentencia->execute();

                                            $sentencia->bind_result($idProvincia, $idZona, $aDestino, $kms, $cp_test);


                                            while ($sentencia->fetch()) {
                                                $num = $num + 1;
                                            }

                                            $sentencia->close();

                                            if ($num == 1) {
                                                $grabar = true;
                                                $cp_destino = $cp_test;
                                            } else {
                                                $num = 0;

                                                $sql = "SELECT p.idProvincia, c.idZona, c.idAgencia, c.kms, p.codigoPostal 
                                                FROM canalizaciones c 
                                                JOIN poblaciones p ON p.idPoblacion = c.idPoblacion 
                                                WHERE c.idRuta = '6' AND p.codigoPostal = ?
                                                GROUP by c.idAgencia";
                                                $sentencia = $link->prepare($sql);
                                                $sentencia->bind_param('s', $poblacion_destino);
                                                $sentencia->execute();

                                                $sentencia->bind_result($idProvincia, $idZona, $aDestino, $kms, $cp_test);


                                                while ($sentencia->fetch()) {
                                                    $num = $num + 1;
                                                }

                                                $sentencia->close();

                                                if ($num == 1) {
                                                    $grabar = true;
                                                    $cp_destino = $cp_test;
                                                }
                                            }
                                        }
                                    } else {
                                        //COMPRUEBO QUE PUEDA ENVIAR A ESE PAIS POR GLS
                                        $num = 0;

                                        $sql = "SELECT zonaimpackta  
                                        FROM paisesinternacional 
                                        WHERE idservicioimpackta = ? AND nombre = ? AND idruta = '6' 
                                        ORDER BY cppaisdesde";
                                        $sentencia = $link->prepare($sql);
                                        $sentencia->bind_param('ss', $servicio, $pais_destino);
                                        $sentencia->execute();

                                        $sentencia->bind_result($idZona);


                                        while ($sentencia->fetch()) {
                                            $num = $num + 1;
                                        }

                                        $sentencia->close();


                                        if ($num == 0) {
                                            $mensaje = 'No puede enviar al pais ' . $pais_destino;
                                        } else {
                                            $grabar = true;
                                        }
                                    }

                                    if ($grabar == true) {
                                        $grabar = false;

                                        //AC-22/AC-71
                                        if (intval($idLlamada) != 0) {
                                            $nueva_llamada_trafico = false;
                                        } else {
                                            if ($idTrafico != null) {
                                                $nueva_llamada_trafico = true;
                                            }
                                        }

                                        //CREO EL NUEVO TRAFICO
                                        if ($nueva_llamada_trafico == true) {
                                            $sentencia = $link->prepare("INSERT INTO trafico(idTrafico, idEmpresa, idCliente, fecha, idTraficoTipo, horaDesde, horaLimite, idOrigen) 
                                            VALUES(?, ?, ?, ?, (SELECT idTraficoTipo FROM servicios WHERE idServicio = ?), ?, ?, ?)");
                                            $sentencia->bind_param("ssssssss", $idTrafico, $idEmpresa_trafico, $idCliente, $fecha, $servicio, $desde_llamada, $hasta_llamada, $idOrigen);
                                            $sentencia->execute();
                                            $sentencia->close();
                                        }

                                        $sql = "SELECT IFNULL(albaran, 0), subAlbaran, tipocliente FROM clientes WHERE idCliente = ?";
                                        $sentencia = $link->prepare($sql);
                                        $sentencia->bind_param('s', $idCliente);
                                        $sentencia->execute();

                                        $sentencia->bind_result($albaran, $subAlbaran, $tipocliente);


                                        if ($sentencia->fetch()) {
                                            $sentencia->close();


                                            if ($subAlbaran == 901 || $albaran == 0) {
                                                $subAlbaran = 100;

                                                $sql = "SELECT albaran FROM empresas WHERE idEmpresa = ?";
                                                $sentencia = $link->prepare($sql);
                                                $sentencia->bind_param('s', $idEmpresa);
                                                $sentencia->execute();

                                                $sentencia->bind_result($albaran);


                                                if ($sentencia->fetch()) {
                                                    $newAlbaran = $albaran + 1;


                                                    $sentencia->close();

                                                    $sentencia = $link->prepare("UPDATE empresas SET albaran = ? WHERE idEmpresa = ?");
                                                    $sentencia->bind_param("ss", $newAlbaran, $idEmpresa);
                                                    $sentencia->execute();
                                                    $sentencia->close();

                                                    $newSubAlbaran = $subAlbaran + 1;

                                                    $sentencia = $link->prepare("UPDATE clientes SET albaran = ?, subAlbaran = ? WHERE idCliente = ?");
                                                    $sentencia->bind_param("sss", $albaran, $newSubAlbaran, $idCliente);
                                                    $sentencia->execute();
                                                    $sentencia->close();

                                                    $grabar = true;
                                                } else {
                                                    $sentencia->close();
                                                    $mensaje = 'No se ha podido asignar un número de albarán intentelo más tarde';
                                                }
                                            } else {
                                                $newSubAlbaran = $subAlbaran + 1;

                                                $sentencia = $link->prepare("UPDATE clientes SET subAlbaran = ? WHERE idCliente = ?");
                                                $sentencia->bind_param("ss", $newSubAlbaran, $idCliente);
                                                $sentencia->execute();
                                                $sentencia->close();

                                                $grabar = true;
                                            }



                                            if ($grabar == true) {
                                                $referencia = str_replace("'", "''", $referencia);

                                                $remitente = str_replace("'", "''", $remitente);
                                                $poblacion_origen = str_replace("'", "''", $poblacion_origen);
                                                $direccion_origen = str_replace("'", "''", $direccion_origen);
                                                $telefono_origen = str_replace("'", "''", $telefono_origen);
                                                $email_origen = str_replace("'", "''", $email_origen);

                                                $destinatario = str_replace("'", "''", $destinatario);
                                                $poblacion_destino = str_replace("'", "''", $poblacion_destino);
                                                $direccion_destino = str_replace("'", "''", $direccion_destino);
                                                $telefono_destino = str_replace("'", "''", $telefono_destino);
                                                $movil_destino = str_replace("'", "''", $movil_destino);
                                                $email_destino = str_replace("'", "''", $email_destino);
                                                $observaciones = str_replace("'", "''", $observaciones);

                                                $peso = str_replace(",", ".", $peso);
                                                $reembolso = str_replace(",", ".", $reembolso);

                                                $destinatario = str_replace("&", "and", $destinatario);

                                                $observaciones = str_replace("&", "", $observaciones);
                                                $observaciones = str_replace("#", "", $observaciones);
                                                $observaciones = str_replace("<", "", $observaciones);
                                                $observaciones = str_replace(">", "", $observaciones);

                                                //Reemplazamos el caracter ; para que cuando venga informado de GLS no rompa el fichero.
                                                $remitente = str_replace(";", "-", $remitente);
                                                $direccion_origen = str_replace(";", "-", $direccion_origen);
                                                $destinatario = str_replace(";", "-", $destinatario);
                                                $direccion_destino = str_replace(";", "-", $direccion_destino);
                                                $observaciones = str_replace(";", "-", $observaciones);
                                                $referencia = str_replace(";", "-", $referencia);
                                                $email_destino = str_replace(";", "-", $email_destino);

                                                if (empty($movil_destino)) {
                                                    $movil_destino = $telefono_destino;
                                                }


                                                $serviciocompleto = $albaran . $subAlbaran;


                                                if ($internacional == 0) {
                                                    $sentencia = $link->prepare("SET FOREIGN_KEY_CHECKS=0");
                                                    $sentencia->execute();
                                                    $sentencia->close();

                                                    //IGDI-120
                                                    //PETE, iddepartamento no puede estar vacio.
                                                    if ($departamentoEnvio == null) {
                                                        $departamentoEnvio = "";
                                                    }

                                                    //AC-22/AC-68
                                                    $sentencia = $link->prepare("INSERT INTO albaranes (albaran, subAlbaran, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, 
                                                    idCliente, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, 
                                                    destinatario, codigoPostalDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, emailDestino, observaciones, 
                                                    idZona, idProvincia, aDestino, kilometros, servicio, peso, bultos, rembolso, retorno, sabado, tipo, grabacion, paisdestino, 
                                                    avisoEmailDestino, avisoSMS, codigoDepartamento) VALUES 
                                                    (?, ?, ?, ?, ?, '6', ?, 'ECOMMERCE', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'N', 'E', 'ECOM', ?, ?, ?, ?)");

                                                    $sentencia->bind_param("sssssssssssssssssssssssssssssssssss", $albaran, $subAlbaran, $idEmpresa, $aCargo, $aOrigen, $referencia, $fecha, $idCliente, $remitente, $cp_origen, $poblacion_origen, $direccion_origen, $telefono_origen, $email_origen, $destinatario, $cp_destino, $poblacion_destino, $direccion_destino, $telefono_destino, $movil_destino, $email_destino, $observaciones, $idZona, $idProvincia, $aDestino, $kms, $servicio, $peso, $bultos, $reembolso, $retorno, $pais_destino, $followup_email, $followup_sms, $departamentoEnvio);
                                                    $sentencia->execute();
                                                    $sentencia->close();


                                                    $sentencia = $link->prepare("SET FOREIGN_KEY_CHECKS=1");
                                                    $sentencia->execute();
                                                    $sentencia->close();

                                                    //AC-22/AC-68
                                                    //insertamos los tags, si los hubiera.
                                                    //por lo menos 1
                                                    if (count($tagsEnvio) > 0) {
                                                        $sql = "";
                                                        for ($x = 0; $x < count($tagsEnvio); $x++) {
                                                            $sentencia = $link->prepare("INSERT INTO albaranes_ecommerce_tags (serviciocompleto, idTag) VALUES (?, ?)");
                                                            $alb = $albaran . $subAlbaran;
                                                            $id = $tagsEnvio[$x][0];
                                                            $sentencia->bind_param("ss", $alb, $id);
                                                            $sentencia->execute();
                                                        }
                                                        $sentencia->close();

                                                        //PRFP-13
                                                        //tags en albaranesetiqueta
                                                        $sql = "";
                                                        for ($x = 0; $x < count($tagsEnvio); $x++) {
                                                            $sentencia = $link->prepare("INSERT INTO albaranesetiquetas (serviciocompleto, idTag) VALUES (?, ?)");
                                                            $alb = $albaran . $subAlbaran;
                                                            $id = $tagsEnvio[$x][0];
                                                            $sentencia->bind_param("ss", $alb, $id);
                                                            $sentencia->execute();
                                                        }
                                                        $sentencia->close();
                                                    }


                                                    $sentencia = $link->prepare("INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES(?, ?, ?)");
                                                    $sentencia->bind_param("sss", $idTrafico, $albaran, $subAlbaran);
                                                    $sentencia->execute();
                                                    $sentencia->close();



                                                    $sentencia = $link->prepare("INSERT INTO albaranes_ecommerce(serviciocompleto, idEcommerce, idCliente, idTienda) VALUES(?, ?, ?, ?)");
                                                    $sentencia->bind_param("ssss", $serviciocompleto, $id_order, $idCliente, $idTienda);
                                                    $sentencia->execute();
                                                    $sentencia->close();



                                                    if ($aCargo == "N62") {
                                                        $sentencia = $link->prepare("call accionalbaranmayoristaV2(?, '6', ?, ?, 'NACIONAL', '')");
                                                        $sentencia->bind_param("sss", $serviciocompleto, $bultos, $idCliente);
                                                        $sentencia->execute();
                                                        $sentencia->close();
                                                    } else if ($aCargo == "X27") {
                                                        $sentencia = $link->prepare("call accionalbaranmayoristaV2_526(?, '6', ?, ?, 'NACIONAL', '')");
                                                        $sentencia->bind_param("sss", $serviciocompleto, $bultos, $idCliente);
                                                        $sentencia->execute();
                                                        $sentencia->close();
                                                    }



                                                    $devuelve = true;
                                                } else {
                                                    //MAPEO EL TIPO DE SERVICIO
                                                    $sql = "SELECT mapeo, HORARIO FROM rutasservicios WHERE idServicio = ? AND idRuta='6'";
                                                    $sentencia = $link->prepare($sql);
                                                    $sentencia->bind_param('s', $servicio);
                                                    $sentencia->execute();

                                                    $sentencia->bind_result($servicio_gls, $horario);


                                                    if ($sentencia->fetch()) {
                                                        $sentencia->close();

                                                        //MAPEO EL PAIS DE DESTINO
                                                        $sql = "SELECT GLS FROM paises WHERE nombre = ? AND GLS is NOT NULL AND GLS <> ''";
                                                        $sentencia = $link->prepare($sql);
                                                        $sentencia->bind_param('s', $pais_destino);
                                                        $sentencia->execute();

                                                        $sentencia->bind_result($codigo_pais_destino);


                                                        if ($sentencia->fetch()) {
                                                            $sentencia->close();


                                                            $URL = "https://wsclientes.asmred.com/integra.asmx?wsdl";


                                                            $cuenta = "B10D22C0-5EFA-4799-B59F-027F462ACDC1";
                                                            $usuario = "Test_739";
                                                            $password = "test739-x";
                                                            $plaza = "739";


                                                            if ($aCargo == "X27") {
                                                                $cuenta = "5111002C-0317-401B-9C99-B7BA11ACD276";
                                                                $usuario = "Test_526";
                                                                $password = "r2KFjyty";
                                                                $plaza = "526";
                                                            }



                                                            $portes = "P";
                                                            $retorno = "N";
                                                            $albaranCliente = "N";
                                                            $reembolso = "000000000.00";
                                                            $debidos = "0.00";
                                                            $pais_origen = "34";
                                                            $departamento = "";
                                                            $contacto = "";
                                                            $departamento_destino = "";
                                                            $bulto = 1;




                                                            if (strtolower($iso_pais) == "pt") {
                                                                $bulto = $bultos;
                                                            }



                                                            for ($i = $bulto; $i <= $bultos; $i++) {
                                                                if (strtolower($iso_pais) != "pt" && $i > 1) {
                                                                    $sql = "SELECT albaran, subAlbaran FROM clientes WHERE idCliente = ?";
                                                                    $sentencia = $link->prepare($sql);
                                                                    $sentencia->bind_param('s', $idCliente);
                                                                    $sentencia->execute();

                                                                    $sentencia->bind_result($albaran, $subAlbaran);


                                                                    if ($sentencia->fetch()) {
                                                                        $sentencia->close();


                                                                        if ($subAlbaran == 901) {
                                                                            $subAlbaran = 100;

                                                                            $sql = "SELECT albaran FROM empresas WHERE idEmpresa = ?";
                                                                            $sentencia = $link->prepare($sql);
                                                                            $sentencia->bind_param('s', $idEmpresa);
                                                                            $sentencia->execute();

                                                                            $sentencia->bind_result($albaran);


                                                                            if ($sentencia->fetch()) {
                                                                                $newAlbaran = $albaran + 1;


                                                                                $sentencia->close();

                                                                                $sentencia = $link->prepare("UPDATE empresas SET albaran = ? WHERE idEmpresa = ?");
                                                                                $sentencia->bind_param("ss", $newAlbaran, $idEmpresa);
                                                                                $sentencia->execute();
                                                                                $sentencia->close();

                                                                                $newSubAlbaran = $subAlbaran + 1;

                                                                                $sentencia = $link->prepare("UPDATE clientes SET albaran = ?, subAlbaran = ? WHERE idCliente = ?");
                                                                                $sentencia->bind_param("sss", $albaran, $newSubAlbaran, $idCliente);
                                                                                $sentencia->execute();
                                                                                $sentencia->close();
                                                                            } else {
                                                                                $sentencia->close();
                                                                                $mensaje = 'No se ha podido asignar un número de albarán intentelo más tarde';
                                                                            }
                                                                        } else {
                                                                            $newSubAlbaran = $subAlbaran + 1;

                                                                            $sentencia = $link->prepare("UPDATE clientes SET subAlbaran = ? WHERE idCliente = ?");
                                                                            $sentencia->bind_param("ss", $newSubAlbaran, $idCliente);
                                                                            $sentencia->execute();
                                                                            $sentencia->close();
                                                                        }
                                                                    }
                                                                }

                                                                $direccion_destino = str_replace('&', '', $direccion_destino);

                                                                $XML = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:asm="http://www.asmred.com/">
                                                                <soapenv:Header/> 
                                                                <soapenv:Body>
                                                                    <asm:GrabaServicios>
                                                                        <asm:docIn>';


                                                                if ($tipocliente == 'Cliente común') {

                                                                    $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                                                                    $XML .= '<Servicios uidcliente="' . $uid . '">
                                                                        <Envio>';
                                                                } else {
                                                                    $XML .= '<Servicios cuenta="' . $cuenta . '" usuario="' . $usuario . '" password="' . $password . '">
                                                                        <Envio>							
                                                                            <Cliente> 
                                                                                <Plaza>' . $plaza . '</Plaza>
                                                                                <Codigo>' . $idCliente . '</Codigo>
                                                                            </Cliente>';
                                                                }


                                                                $fecha = date("d/m/Y", strtotime($fecha));
                                                                $XML .= '<Fecha>' . $fecha . '</Fecha>
                                                                                <Servicio>' . $servicio_gls . '</Servicio>
                                                                                <Horario>' . $horario . '</Horario>';

                                                                if (strtolower($iso_pais) == "pt") {
                                                                    $XML .= '<Bultos>' . $bultos . '</Bultos>';
                                                                } else {
                                                                    $XML .= '<Bultos>1</Bultos>';
                                                                }

                                                                $XML .= '<Peso>1</Peso>
                                                                <Portes>' . $portes . '</Portes>
                                                                <Retorno>' . $retorno . '</Retorno>
                                                                <Pod>' . $albaranCliente . '</Pod>

                                                                <Importes>
                                                                    <Reembolso>' . $reembolso . '</Reembolso>
                                                                    <Debidos>' . $debidos . '</Debidos>
                                                                </Importes>';

                                                                if ($codigo_pais_destino == "47" || $codigo_pais_destino == "396" || $codigo_pais_destino == "90" || $codigo_pais_destino == "391" || $codigo_pais_destino == "387" || $codigo_pais_destino == "354" || $codigo_pais_destino == "411" || $codigo_pais_destino == "44" || $codigo_pais_destino == "18179" || $codigo_pais_destino == "18093" || $codigo_pais_destino == "354" || $codigo_pais_destino == "383" || $codigo_pais_destino == "18160" || $codigo_pais_destino == "389" || $codigo_pais_destino == "423" || $codigo_pais_destino == "381") {
                                                                    $XML .= '<Aduanas><Incoterm>20</Incoterm></Aduanas>';
                                                                }

                                                                $XML .= '<Remite>';

                                                                if ($tipocliente != 'Cliente común') {
                                                                    $XML .= '<Plaza>' . $plaza . '</Plaza>';
                                                                }


                                                                $XML .= '<Nombre>' . $remitente . '</Nombre>
                                                                                <Direccion>' . $direccion_origen . '</Direccion>
                                                                                <Poblacion>' . $poblacion_origen . '</Poblacion>
                                                                                <Pais>' . $pais_origen . '</Pais>
                                                                                <CP>' . $cp_origen . '</CP>
                                                                                <Telefono>' . $telefono_origen . '</Telefono>
                                                                                <Email>' . $email_origen . '</Email>
                                                                                <Departamento>' . $departamento . '</Departamento>
                                                                            </Remite>

                                                                                <Destinatario>
                                                                                    <Nombre>' . $destinatario . '</Nombre>
                                                                                    <Direccion>' . $direccion_destino . '</Direccion>
                                                                                    <Poblacion>' . $poblacion_destino . '</Poblacion>
                                                                                    <Pais>' . $codigo_pais_destino . '</Pais>
                                                                                    <CP>' . $cp_destino . '</CP>
                                                                                    <Telefono>' . $telefono_destino . '</Telefono>
                                                                                    <Movil>' . $movil_destino . '</Movil> 
                                                                                    <Email>' . $email_destino . '</Email>
                                                                                    <ATT>' . $contacto . '</ATT>
                                                                                    <Departamento>' . $departamento_destino . '</Departamento>
                                                                                    <Observaciones>' . $observaciones . '</Observaciones>
                                                                                </Destinatario>

                                                                                <Referencias>
                                                                                    <Referencia tipo="H">ECOMMERCE ' . date("Y-m-d") . '</Referencia>
                                                                                    <Referencia tipo="B">' . date("H:i:s") . '</Referencia>
                                                                                    <Referencia tipo="C">' . $referencia . '</Referencia>
                                                                                    <Referencia tipo="0">' . $serviciocompleto . '</Referencia>
                                                                                </Referencias>

                                                                                <Seguro tipo="">
                                                                                    <Descripcion></Descripcion>
                                                                                    <Importe></Importe>
                                                                                </Seguro>

                                                                            </Envio>
                                                                        </Servicios>
                                                                    </asm:docIn>
                                                                    </asm:GrabaServicios>
                                                                </soapenv:Body>
                                                                </soapenv:Envelope>';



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


                                                                //var_dump($arr);


                                                                $ret = $arr[0]->xpath("//Servicios/Envio");

                                                                $return = $ret[0]->xpath("//Servicios/Envio/Resultado/@return");
                                                                $valor = $return[0];

                                                                $nombre_archivo = "log/" . $serviciocompleto . ".txt";

                                                                if ($archivo = fopen($nombre_archivo, "a")) {
                                                                    if (fwrite($archivo, date("d m Y H:i:s") . "\n" . $XML . "\n")) {
                                                                    }

                                                                    if (fwrite($archivo, 'Devuelve: ' . $valor . "\n\n")) {
                                                                    }

                                                                    fclose($archivo);
                                                                }








                                                                if ($valor == 0) {
                                                                    $cb = $ret[0]->xpath("//Servicios/Envio/@codbarras");
                                                                    $codigo_barras = $cb[0]["codbarras"];

                                                                    $return2 = $ret[0]->xpath("//Servicios/Envio/@uid");
                                                                    $uid = $return2[0]["uid"];



                                                                    if ($archivo = fopen($nombre_archivo, "a")) {
                                                                        if (fwrite($archivo, "UID: " . $uid . " Codigo barras: " . $codigo_barras . "\n\n")) {
                                                                        }

                                                                        fclose($archivo);
                                                                    }



                                                                    $tipo = "Y";
                                                                    $reembolso = "0";
                                                                    $aDestino = "N99";
                                                                    $kms = 0;

                                                                    if (strtolower($iso_pais) == "pt") {
                                                                        $tipo = "E";
                                                                    }


                                                                    $sentencia = $link->prepare("SET FOREIGN_KEY_CHECKS=0");
                                                                    $sentencia->execute();
                                                                    $sentencia->close();





                                                                    $sentencia = $link->prepare("INSERT INTO albaranes (albaran, subAlbaran, albaranPortugal, codigoDepartamento, comision, anulado, usuarioAnulado, usuarioModificacion, kmsOrigen, inactivo, usuarioActivacion, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, 
                                                                idCliente, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, 
                                                                destinatario, codigoPostalDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, emailDestino, observaciones, 
                                                                idZona, idProvincia, aDestino, kilometros, servicio, peso, bultos, rembolso, retorno, sabado, tipo, grabacion, paisdestino, transmitido, avisoEmailDestino, avisoSMS) VALUES 
                                                                (?, ?, '', '', '0', '0', '', '', '0', '0', '', ?, ?, ?, '6', ?, 'ECOMMERCE', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'N', ?, 'ECOM', ? , 'S', ?, ?)");
                                                                    $sentencia->bind_param("sssssssssssssssssssssssssssssssssss", $albaran, $subAlbaran, $idEmpresa, $aCargo, $aOrigen, $referencia, $fecha, $idCliente, $remitente, $cp_origen, $poblacion_origen, $direccion_origen, $telefono_origen, $email_origen, $destinatario, $cp_destino, $poblacion_destino, $direccion_destino, $telefono_destino, $movil_destino, $email_destino, $observaciones, $idZona, $idProvincia, $aDestino, $kms, $servicio, $peso, $bultos, $reembolso, $retorno, $tipo, $pais_destino, $followup_email, $followup_sms);
                                                                    $sentencia->execute();
                                                                    $sentencia->close();





                                                                    $sentencia = $link->prepare("SET FOREIGN_KEY_CHECKS=1");
                                                                    $sentencia->execute();
                                                                    $sentencia->close();





                                                                    $sentencia = $link->prepare("INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES(?, ?, ?)");
                                                                    $sentencia->bind_param("sss", $idTrafico, $albaran, $subAlbaran);
                                                                    $sentencia->execute();
                                                                    $sentencia->close();



                                                                    $sentencia = $link->prepare("INSERT INTO albaranes_ecommerce(serviciocompleto, idEcommerce, idCliente, idTienda) VALUES(?, ?, ?, ?)");
                                                                    $sentencia->bind_param("ssss", $serviciocompleto, $id_order, $idCliente, $idTienda);
                                                                    $sentencia->execute();
                                                                    $sentencia->close();




                                                                    if ($aCargo == "N62") {
                                                                        $sentencia = $link->prepare("call accionalbaranmayoristaV2(?, '6', ?, ?, ?, ?)");
                                                                        $sentencia->bind_param("sssss", $serviciocompleto, $bultos, $idCliente, $codigo_barras, $uid);
                                                                        $sentencia->execute();
                                                                        $sentencia->close();
                                                                    } else if ($aCargo == "X27") {
                                                                        $sentencia = $link->prepare("call accionalbaranmayoristaV2_526(?, '6', ?, ?, ?, ?)");
                                                                        $sentencia->bind_param("sssss", $serviciocompleto, $bultos, $idCliente, $codigo_barras, $uid);
                                                                        $sentencia->execute();
                                                                        $sentencia->close();
                                                                    }



                                                                    $devuelve = true;
                                                                } else {
                                                                    switch ($valor) {
                                                                        case -48:
                                                                            $mensaje = "Error en el número de bultos";
                                                                            break;
                                                                        case -49:
                                                                            $mensaje = "Peso no admitido";
                                                                            break;
                                                                        case -54:
                                                                            $mensaje = "El email de destino es obligatorio";
                                                                            break;
                                                                        case -55:
                                                                            $mensaje = "El telefono de destino es obligatorio";
                                                                            break;
                                                                        default:
                                                                            $mensaje = 'No se ha podido grabar el envío internacional';
                                                                    }
                                                                }
                                                            }
                                                        } else {
                                                            $sentencia->close();
                                                            $mensaje = 'No se ha podido enviar al pais ' . $pais_destino;
                                                        }
                                                    } else {
                                                        $sentencia->close();
                                                        $mensaje = 'Tipo de servicio incorrecto';
                                                    }
                                                }
                                            }
                                        } else {
                                            $sentencia->close();
                                            $mensaje = 'No se ha podido asignar un número de albarán intentelo más tarde';
                                        }
                                    } else {
                                        $mensaje = 'No se ha podido canalizar correctamente el envio a ' . $cp_destino . " " . $poblacion_destino . ", " . $pais_destino;
                                    }
                                } else {
                                    $sentencia->close();
                                    $mensaje = 'La dirección de origen indicada es incorrecta';
                                }
                            } else {
                                $sentencia->close();
                                $mensaje = 'No se ha podido cargar la agencia de cargo';
                            }
                        }
                    }
                } else {
                    try {
                        $sentencia->close();
                    } catch (Exception $e) {
                        //para guardar un log de los errores
                        //error_log($e, 3, '/path/to/your/error.log');
                    }
                    $mensaje = 'No se encuentra el pais (ISO) ' . $iso_pais;
                }
            } else {
                try {
                    $sentencia->close();
                } catch (Exception $e) {
                    //para guardar un log de los errores
                    //error_log($e, 3, '/path/to/your/error.log');
                }
                $mensaje = 'El UID del cliente indicado es incorrecto';
            }
        } else {
            $mensaje = 'Tipo de servicio incorrecto';
        }
    }
} else {
    $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
}

array_push($respuesta, $devuelve);
array_push($respuesta, $mensaje);
array_push($respuesta, $serviciocompleto);

echo json_encode($respuesta);
