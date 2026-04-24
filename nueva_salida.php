<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

require('mailing/MailinV3.php');

$idCliente = $_SESSION["idCliente"];
$nombreUsuario = $_SESSION["nombreUsuario"];
$codigoUsuario = $_SESSION["codigo"];
$idUsuario = $_SESSION["idUsuario"];
$maxPedidosSemana = $_SESSION["maxPedidosSemana"];
$destinatario = $_POST["destinatario"];
$codigoPostal = $_POST["codigoPostal"];
$poblacion = $_POST["poblacion"];
$direccion = $_POST["direccion"];
$telefono = $_POST["telefono"];
$movil = $_POST["movil"];
$email = $_POST["email"];
$servicio = $_POST["servicio"];
$observaciones = $_POST["observaciones"];
$referencia = $_POST["referencia"];
$fecha = $_POST["fecha"];
$observaciones_pedido = $_POST["observaciones_pedido"];
$hora_desde = $_POST["hora_desde"];
$minuto_desde = $_POST["minuto_desde"];
$hora_hasta = $_POST["hora_hasta"];
$minuto_hasta = $_POST["minuto_hasta"];
$departamento = $_POST["departamento"];
$followup = $_POST["followup"];
$tipo = $_POST["tipo"];
$pedido = json_decode($_POST["pedido"], true);
$error = "";
$respuesta = array();

if ($followup == "true") {
    $followup = "1";
} else {
    $followup = "0";
}

if (strlen($hora_desde) == 1)
    $hora_desde = "0" . $hora_desde;

if (strlen($minuto_desde) == 1)
    $minuto_desde = "0" . $minuto_desde;

if (strlen($hora_hasta) == 1)
    $hora_hasta = "0" . $hora_hasta;

if (strlen($minuto_hasta) == 1)
    $minuto_hasta = "0" . $minuto_hasta;

$horaDesde = $hora_desde . ":" . $minuto_desde;
$horaHasta = $hora_hasta . ":" . $minuto_hasta;

$dia = substr($fecha, 0, 2);
$mes = substr($fecha, 3, 2);
$ano = substr($fecha, 6, 4);

$fechaEntrega = $ano . "/" . $mes . "/" . $dia;
$fecha = $ano . "/" . $mes . "/" . $dia;

//COMPRUEBO LA HORA EN LA BBDD YA QUE LA HORA DE CORTE SON LAS 12:10 SI ES MAYOR Y EL PEDIDO ES PARA QUE SALGA HOY NO DEJARE REALIZAR EL PEDIDO
$consulta = 'SELECT DATE_FORMAT(NOW(), "%H"), DATE_FORMAT(NOW(), "%i"), DATE_FORMAT(NOW(), "%d"), DATE_FORMAT(NOW(), "%m"), DATE_FORMAT(NOW(), "%Y")';
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $horaActual = $pos[0];
    $minutosActual = $pos[1];

    $diaActual = $pos[2];
    $mesActual = $pos[3];
    $anoActual = $pos[4];

    if (strlen($diaActual) == 1)
        $diaActual = "0" . $diaActual;

    if (strlen($mesActual) == 1)
        $mesActual = "0" . $mesActual;

    $fechaActual = $anoActual . "/" . $mesActual . "/" . $diaActual;
    $diaSemanaActual = date('N', strtotime($fechaActual));

    //CUENTO LOS DIAS DE DIFERENCIA QUE HAY ENTRE EL ACTUAL Y EL DE ENTREGA
    $diferencia = abs((strtotime($fechaEntrega) - strtotime($fechaActual)) / 86400);

    //EL SERVICIO MEDIODIA SOLO ES PARA EL DIA ACTUAL Y NO SE PUEDE UTILIZAR EL SABADO
    if ($diferencia == 0 && $servicio != "016" && $servicio != "66S" && $diaSemanaActual != 6) {
        $error = $error . "Solo puede solicitar pedidos para entregar el mismo día utilizando servicios Same Day\n";
    } elseif ($diferencia == 0 && $diaSemanaActual != 6) {
        $error = $error . "Solo puede solicitar pedidos para entregar el mismo día de lunes a viernes\n";
    }

    //calculo EL DIA DE LA SEMANA DE LA FECHA DE ENTREGA
    $diaSemanaEntrega = date('N', strtotime($fechaEntrega));

    //ENTREGAS SABADO SOLO SERVICIO 14 HORAS
    if ($diaSemanaEntrega == 6 && $servicio != '014' & $servicio != '14S') {
        $error = $error . "Para pedidos con entregas el sábado debe seleccionar el servicio 14 horas\n";
    }

    //NO SE PUEDE REALIZAR ENTREGAS SABADO CON HORARIO CONCERTADO
    if ($diaSemanaEntrega == 6 && $horaDesde != ":") {
        $error = $error . "No puede realizar pedidos con entrega en sábado y horario concertado\n";
    }

    //UN PEDIDO CON ENTREGA LUNES NO SE PUEDE PEDIR UN SABADO NI UN DOMINGO
    if ($diaSemanaEntrega == 1 && ($diaSemanaActual == 0 || $diaSemanaActual == 6)) {
        $error = $error . "No puede realizar pedidos los sabados y domingos para entregar el lunes\n";
    }

    //SI EL SERVICIO ES PMD LA FECHA DE PREPARACION ES LA MISMA QUE LA DE ENTREGA
    if ($servicio != "016" && $servicio != "66S") {
        if ($diaSemanaEntrega == 1) {
            $fecha = date('Y/m/d', strtotime($fechaEntrega . " -3 day"));
        } elseif ($diaSemanaEntrega >= 2 && $diaSemanaEntrega <= 6) {
            $fecha = date('Y/m/d', strtotime($fechaEntrega . " -1 day"));
        }
    } else {
        $fecha = $fechaEntrega;
    }

    //SI LA FECHA DE PREPARACION CALCULADA ES LA MISMA QUE LA ACTUAL SOLO SE PREPARAN PEDIDOS HASTA LAS 12
    if ($fecha == $fechaActual && ($horaActual > 12 || ($horaActual == 12 && $minutosActual > 10))) {
        $error = $error . "No puede realizar pedidos para entregar al día siguiente pasada las 12:00 horas\n";
    }

    //CAPTURO LOS DATOS DE ENVIO QUE TIENE EL USUARIO	
    if ($tipo == "oficina") {
        $destinatario = $_SESSION["forzarRecogidaRemitente"];
        $codigoPostal = $_SESSION["forzarRecogidaCodigoPostal"];
        $poblacion = $_SESSION["forzarRecogidaPoblacion"];
        $direccion = $_SESSION["forzarRecogidaDireccion"];
        $telefono = $_SESSION["forzarRecogidaTelefono"];
        $email = $_SESSION["forzarRecogidaEmail"];
        $observaciones = $_SESSION["forzarRecogidaObservaciones"];
    }

    $destinatario = str_replace("'", "''", $destinatario);
    $poblacion = str_replace("'", "''", $poblacion);
    $direccion = str_replace("'", "''", $direccion);
    $departamento = str_replace("'", "''", $departamento);
    $observaciones = str_replace("'", "''", $observaciones);

    if (empty($destinatario) || empty($codigoPostal) || empty($poblacion) || empty($direccion)) {
        $error = $error . "Debes indicar obligatoriamente el destinatario, código postal, población y dirección\n";
        array_push($respuesta, false);
        array_push($respuesta, $error);
    } else {
        $pedido_cantidad = array();

        //CAPTURO SI EL USUARIO PERTENECE A ALGUN LIMITE
        $idGrupo = 0;
        $consulta = "SELECT idGrupo FROM clientesusuariosgrupos WHERE idUsuario='$idUsuario'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $idGrupo = $pos[0];
        }

        //ULTIMA COMPROBACION DE QUE HAY STOCK
        for ($i = 0; $i < count($pedido); $i++) {
            $existe = false;
            //RECORRO TODO LOS PRODUCTOS PARA CAPTURAR LA CANTIDAD EXACTA QUE SE DESEA SACAR DE CADA MATERIAL
            if ($pedido[$i][0] == 'producto') {
                for ($x = 0; $x < count($pedido_cantidad); $x++) {
                    if ($pedido[$i][1] == $pedido_cantidad[$x][0]) {
                        $existe = true;
                        $pedido_cantidad[$x][1] = $pedido_cantidad[$x][1] + $pedido[$i][4];
                    }
                }

                if ($existe == false) {
                    $p = array();
                    array_push($p, $pedido[$i][1]);
                    array_push($p, $pedido[$i][4]);
                    array_push($pedido_cantidad, $p);
                }
            } else {
                $pack = $pedido[$i][6];
                for ($y = 0; $y < count($pack); $y++) {
                    $existe = false;
                    for ($x = 0; $x < count($pedido_cantidad); $x++) {
                        if ($pack[$y][0] == $pedido_cantidad[$x][0]) {
                            $existe = true;
                            $pedido_cantidad[$x][1] = $pedido_cantidad[$x][1] + $pack[$y][3];
                        }
                    }

                    if ($existe == false) {
                        $p = array();
                        array_push($p, $pack[$y][0]);
                        array_push($p, $pack[$y][3] * $pedido[$i][4]);
                        array_push($pedido_cantidad, $p);
                    }
                }
            }
        }

        $limiteTotal = false;
        $productosAutorizar = array();

        //COMPRUEBO EN BBDD QUE ESTE TODO PARA SACAR Y SI EL USUARIO TIENE UNA LIMITACION DE LOS PRODUCTOS SELECCIONADOS
        for ($x = 0; $x < count($pedido_cantidad); $x++) {
            $limite = false;
            $identificadorBulto = $pedido_cantidad[$x][0];
            $cantidad = $pedido_cantidad[$x][1];
            $codigoProducto = "";
            $nombreProducto = "";
            $imagenProducto = "";

            $consulta = "SELECT (COUNT(*) - (SELECT IFNULL((SELECT SUM(lsl.cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON ls.idLogisticaSalida=lsl.idLogisticaSalida WHERE ls.estado<>'Denegado' AND lsl.identificadorBulto=lel.identificadorBulto),0))), 
            lm.codigo, lm.nombre, lm.imagen, lm.bloqueado, lm.unidadesBloqueo 
            FROM logisticaentradaslineas lel 
            JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
            WHERE lel.fechaEntrada IS NOT NULL AND lel.idLogisticaSalida IS NULL AND lel.identificadorBulto='$identificadorBulto'";

            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $stock = $pos[0];
                $codigoProducto = $pos[1];
                $nombreProducto = $pos[2];
                $imagenProducto = $pos[3];
                if ($pos[4] == 1) {
                    $stock = $stock - $pos[5];
                }

                if ($stock < $cantidad) {
                    $error = $error . "El producto " . $pos[1] . " - " . $pos[2] . " ya no están disponible " . $cantidad . " quedan " . $stock . " unidades en stock\n";
                }
            }

            if ($idGrupo == 0)
                $consulta = "SELECT limite, tipo FROM logisticamaterialespermisos WHERE identificadorBulto='$identificadorBulto' AND idUsuario='$idUsuario'";
            else
                $consulta = "SELECT limite, tipo FROM logisticamaterialespermisosgrupo WHERE identificadorBulto='$identificadorBulto' AND idGrupo='$idGrupo'";

            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $cantidadLimite = $pos[0];
                $tipoLimite = $pos[1];
                $fechaHasta = date("Y/m/d");
                $cantidadSalidas = 0;

                if ($tipoLimite == "Diario") {
                    $fechaDesde = date("Y/m/d");
                } elseif ($tipoLimite == "Semanal") {
                    $fechaSemanal = date('Y-m-j');
                    $nuevafecha = strtotime('-7 day', strtotime($fechaSemanal));
                    $fechaDesde = date('Y/m/d', $nuevafecha);
                } elseif ($tipoLimite == "Mensual") {
                    $fechaMensual = date('Y-m-j');
                    $nuevafecha = strtotime('-1 month', strtotime($fechaMensual));
                    $fechaDesde = date('Y/m/d', $nuevafecha);
                } elseif ($tipoLimite == "Anual") {
                    $fechaMensual = date('Y-m-j');
                    $nuevafecha = strtotime('-1 year', strtotime($fechaMensual));
                    $fechaDesde = date('Y/m/d', $nuevafecha);
                }

                $consulta = "SELECT COUNT(*) FROM logisticaentradaslineas lel JOIN logisticasalidas ls ON ls.idLogisticaSalida=lel.idLogisticaSalida WHERE lel.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $cantidadSalidas = $cantidadSalidas + $pos[0];
                }

                $consulta = "SELECT SUM(cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON lsl.idLogisticaSalida=ls.idLogisticaSalida WHERE lsl.identificadorBulto='$identificadorBulto' AND ls.fecha between '$fechaDesde 00:00:00' AND '$fechaHasta 23:59:59' AND ls.idUsuario='$idUsuario' AND ls.estado<>'Denegado'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $cantidadSalidas = $cantidadSalidas + $pos[0];
                }

                if ($cantidadSalidas > $cantidadLimite) {
                    $limite = true;
                    $limiteTotal = true;
                }

                if ($cantidad > $cantidadLimite && $limite == false) {
                    $cantidadSalidas = 0;
                    $limiteTotal = true;
                    $limite = true;
                }
            } else {
                $cantidadSalidas = 0;
                $cantidadLimite = 0;
                $tipoLimite = "";
            }

            $pa = array();
            array_push($pa, $codigoProducto);
            array_push($pa, $nombreProducto);
            array_push($pa, $imagenProducto);
            array_push($pa, $cantidad);
            array_push($pa, $tipoLimite);
            array_push($pa, $cantidadSalidas);
            array_push($pa, $cantidadLimite);
            array_push($pa, $limite);
            array_push($productosAutorizar, $pa);
        }

        if ($error == "") {
            $estado = "PENDIENTE";
            $limiteSemanal = false;

            if ($limiteTotal == true) {
                $estado = "Autorizando";
            } else {
                //COMPRUEBO EL NUMERO DE PEDIDOS QUE PUEDE REALIZAR EL USUARIO A LA SEMANA
                if ($maxPedidosSemana > 0) {
                    $diaSemanaPedido = date('N', strtotime($fecha));
                    $restarDias = $diaSemanaPedido - 1;
                    $nuevaFechaDesde = strtotime('-' . $restarDias . ' day', strtotime($fecha));
                    $fechaDesdeLimite = date('Y/m/d', $nuevaFechaDesde);
                    $nuevaFechaDesde = strtotime('+6 day', strtotime($fechaDesdeLimite));
                    $fechaHastaLimite = date('Y/m/d', $nuevaFechaDesde);
                    $consulta = "SELECT COUNT(*) FROM logisticasalidas WHERE idUsuario='$idUsuario' AND fecha between '" . $fechaDesdeLimite . " 00:00:00' AND '" . $fechaHastaLimite . " 23:59:59'";
                    $result = mysqli_query($link, $consulta);
                    if ($pos = mysqli_fetch_array($result)) {
                        $totalPedidosSemana = $pos[0];
                        if ($totalPedidosSemana >= $maxPedidosSemana) {
                            $estado = "Autorizando";
                            $limiteSemanal = true;
                        }
                    }
                }
            }

            $fecha = $fecha . " 00:00:00";
            if ($horaDesde == ":")
                $horaDesde = "";
            else
                $servicio = "19D";

            if ($horaHasta == ":")
                $horaHasta = "";

            $consulta = "INSERT INTO logisticasalidas(idCliente, usuario, referencia, destinatario, codigoPostal, poblacion, direccion, observaciones, telefono, movil, email, idUsuario, fechaEstado, servicio, estado, fecha, observacionesPedido, horaDesde, horaHasta, fechaEntrega, codigoDepartamento, followup) VALUES('$idCliente', '$nombreUsuario', '$referencia', '$destinatario', '$codigoPostal', '$poblacion', '$direccion', '$observaciones', '$telefono', '$movil', '$email', '$idUsuario', CURRENT_TIMESTAMP(), '$servicio', '$estado', '$fecha', '$observaciones_pedido', '$horaDesde', '$horaHasta', '$fechaEntrega', '$departamento', '$followup')";
            $result = mysqli_query($link, $consulta);

            $consulta = "SELECT idLogisticaSalida FROM logisticasalidas WHERE idCliente='$idCliente' AND idUsuario='$idUsuario' ORDER BY idLogisticaSalida DESC LIMIT 1";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $idLogisticaSalida = $pos[0];
                $consulta = "INSERT INTO logisticasalidasseguimiento(idLogisticaSalida, estado) VALUES('$idLogisticaSalida', '$estado')";
                $result = mysqli_query($link, $consulta);
                for ($i = 0; $i < count($pedido); $i++) {
                    $tipo = $pedido[$i][0];
                    $id = $pedido[$i][1];
                    $cantidad = $pedido[$i][4];

                    if ($tipo == "producto") {
                        $consulta = "INSERT INTO logisticasalidaslineas(idLogisticaSalida, identificadorBulto, cantidad) VALUES('$idLogisticaSalida', '$id', '$cantidad')";
                        $result = mysqli_query($link, $consulta);
                    } else {
                        $pack = $pedido[$i][6];
                        for ($y = 0; $y < count($pack); $y++) {
                            $identificadorBulto = $pack[$y][0];
                            $cantidadTotal = $pack[$y][3] * $cantidad;
                            $consulta = "INSERT INTO logisticasalidaslineas(idLogisticaSalida, identificadorBulto, cantidad, idPack) VALUES('$idLogisticaSalida', '$identificadorBulto', '$cantidadTotal', '$id')";
                            $result = mysqli_query($link, $consulta);
                        }
                    }
                }

                /* ***************************************

                 * 	MENSAJES AVISO SOBRE LIMITE PEDIDO

                 * *************************************** */
                if ($limiteTotal == true) {
                    $idClienteMd5 = md5($idCliente);
                    $textoPlano = "El usuario $nombreUsuario ($codigoUsuario) ha realizado un pedido que excede del stock permitido. Procede a aprobar o rechazar la solicitud.<br/>";
                    $textoPlano = $textoPlano . "Recuerda que desde el apartado <strong>Administrar permisos</strong> de tu perfil, puedes administrar el stock maximo para cada usuario.<br/>";
                    $textoPlano = $textoPlano . "Gracias";
                    $textoPlano .= "<hr/> Datos del destinatario<br/> <strong>Destinatario: </strong>$destinatario<br/><strong>Código postal: </strong>$codigoPostal<br/><strong>Población: </strong>$poblacion<br/><strong>Dirección: </strong>$direccion<br/>";
                    $textoHtml = $textoPlano;
                    $textoHtml = $textoHtml . '<br/><br/><table width="100%" border="0" cellspacing="0" cellpadding="0">';
                    $textoHtml = $textoHtml . '<tr>';
                    $textoHtml = $textoHtml . '<td><div style="font-weight:bold; padding-bottom:5px; border-bottom: 1px solid #000; margin-bottom:15px">Contenido</div></td>';
                    $textoHtml = $textoHtml . '<td><div style="font-weight:bold; padding-bottom:5px; border-bottom: 1px solid #000; margin-bottom:15px">Cantidad</div></td>';
                    $textoHtml = $textoHtml . '<td><div style="font-weight:bold; padding-bottom:5px; border-bottom: 1px solid #000; margin-bottom:15px">Limite</div></td>';
                    $textoHtml = $textoHtml . '</tr>';

                    for ($x = 0; $x < count($productosAutorizar); $x++) {
                        $color = "#000";
                        if ($productosAutorizar[$x][7] == true)
                            $color = "#EA7777";

                        $textoHtml = $textoHtml . '<tr>';
                        $textoHtml = $textoHtml . '<td>';

                        if (!empty($productosAutorizar[$x][2]))
                            $textoHtml = $textoHtml . '<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-image:url(https://www.impackta.com/myImpackta/img/producto/' . $productosAutorizar[$x][2] . ')"></div>';
                        else
                            $textoHtml = $textoHtml . '<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; background-image:url(https://www.impackta.com/version3/img/sin_imagen.png)"></div>';

                        $textoHtml = $textoHtml . '<div style="float:left; margin-left:10px; margin-top:17px; color:' . $color . ';"><strong>' . $productosAutorizar[$x][1] . '</strong></div>';
                        $textoHtml = $textoHtml . '<div style="float:left; margin-left:10px; margin-top:17px; color:' . $color . ';">' . $productosAutorizar[$x][0] . '</div>';
                        $textoHtml = $textoHtml . '</td>';
                        $textoHtml = $textoHtml . '<td><div style="float:left; margin-top:17px; color:' . $color . ';">' . $productosAutorizar[$x][3] . '</div></td>';
                        $textoHtml = $textoHtml . '<td>';

                        if ($productosAutorizar[$x][7] == true) {
                            $t = $productosAutorizar[$x][4];

                            if ($t == "Diario") {
                                if ($cantidadSalidas == 0)
                                    $t = "Aun no había realizado ningún pedido hoy";
                                else
                                    $t = "Ya ha pedido " . $cantidadSalidas . " hoy";
                            } elseif ($t == "Semanal") {
                                if ($cantidadSalidas == 0)
                                    $t = "Aun no había realizado ningún pedido en los últimos 7 días";
                                else
                                    $t = "Ya ha pedido " . $cantidadSalidas . " en los últimos 7 días";
                            } elseif ($t == "Mensual") {
                                if ($cantidadSalidas == 0)
                                    $t = "Aun no había realizado ningún pedido en los últimos 30 dias";
                                else
                                    $t = "Ya ha pedido " . $cantidadSalidas . " en los últimos 30 días";
                            }

                            $textoHtml = $textoHtml . '<div style="float:left; width:100%; color:' . $color . ';">' . $productosAutorizar[$x][6] . ' ' . $productosAutorizar[$x][4] . '</div>';
                            $textoHtml = $textoHtml . '<div style="float:left; width:100%; color:' . $color . '; margin-top:5px;">' . $t . '</div>';
                        } else {
                            $textoHtml = $textoHtml . '&nbsp;';
                        }

                        $textoHtml = $textoHtml . '</td>';
                        $textoHtml = $textoHtml . '</tr>';
                        $textoHtml = $textoHtml . '<tr>';
                        $textoHtml = $textoHtml . '<td colspan="3"><div style="border-bottom: 1px solid #000; width:100%; margin-bottom:15px">&nbsp;</div></td>';
                        $textoHtml = $textoHtml . '</tr>';
                    }

                    $textoHtml = $textoHtml . '<tr>';
                    $textoHtml = $textoHtml . '<td colspan="3">&nbsp;</td>';
                    $textoHtml = $textoHtml . '</tr>';
                    $textoHtml = $textoHtml . '<tr>';
                    $textoHtml = $textoHtml . '<td colspan="3"">';
                    $mensajeIntero = $textoHtml;
                    $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/denegar_pedido.php?idSalida=' . $idLogisticaSalida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;">Denegar</div></a>';
                    $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;" onclick="denegar_pedido(' . $idLogisticaSalida . ');">Denegar</div>';
                    $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/aprobar_pedido.php?idSalida=' . $idLogisticaSalida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;">Aprobar</div></a>';
                    $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;" onclick="aprobar_pedido(' . $idLogisticaSalida . ');">Aprobar</div>';
                    $textoHtml = $textoHtml . '</td>';
                    $mensajeIntero = $mensajeIntero . '</td>';
                    $textoHtml = $textoHtml . '</tr>';
                    $mensajeIntero = $mensajeIntero . '</tr>';
                    $textoHtml = $textoHtml . '</table>';
                    $mensajeIntero = $mensajeIntero . '</table>';

                    //ENVIO MENSAJES			
                    $consulta = "SELECT idUsuario, codigo, nombre, avisoLogisticaEmail FROM clientesusuarios WHERE tipo='Administrador' AND avisoAprobacion='1' AND idCliente='$idCliente'";
                    $result = mysqli_query($link, $consulta);
                    while ($pos = mysqli_fetch_array($result)) {
                        $usuarioAdmin = $pos[0];
                        $consulta2 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Logística', 'Autorización pendiente', '$mensajeIntero', '$usuarioAdmin')";
                        $result2 = mysqli_query($link, $consulta2);

                        if ($pos[3] == "1") {
                            $email = $pos[1];
                            $destinatario = $pos[2];
                            $mailin = new Mailin();
                            $data = array(
                                "to" => array($email => $destinatario),
                                "from" => array("informacion@impackta.net", "Impackta aprobación pendiente"),
                                "subject" => "Aprobacion pendiente",
                                "text" => "Hola $destinatario<br/><br/>" . $textoPlano,
                                "html" => "Hola $destinatario<br/><br/>" . $textoHtml,
                                "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "Autorizacion pendiente"),
                            );
                            $mailin->send_email($data);
                        }
                    }
                } elseif ($limiteSemanal == true) {
                    $idClienteMd5 = md5($idCliente);
                    $dia = substr($fechaDesdeLimite, 8, 2);
                    $mes = substr($fechaDesdeLimite, 5, 2);
                    $ano = substr($fechaDesdeLimite, 0, 4);
                    $fechaEmailDesde = $dia . "/" . $mes . "/" . $ano;
                    $dia = substr($fechaHastaLimite, 8, 2);
                    $mes = substr($fechaHastaLimite, 5, 2);
                    $ano = substr($fechaHastaLimite, 0, 4);
                    $fechaEmailHasta = $dia . "/" . $mes . "/" . $ano;
                    $textoPlano = "El usuario $nombreUsuario ($codigoUsuario) ha realizado un pedido para la semana del $fechaEmailDesde al $fechaEmailHasta cuando ya había realizado $totalPedidosSemana pedidos para esa semana con un límite de $maxPedidosSemana pedidos semanales.<br/>";
                    $textoPlano = $textoPlano . "Recuerda que desde el apartado <strong>Administrar permisos</strong> de tu perfil, puedes configurar el limite maximo de pedidos semanales para cada usuario.<br/>";
                    $textoPlano = $textoPlano . "Gracias";
                    $textoHtml = $textoPlano;
                    $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/denegar_pedido3.php?idSalida=' . $idLogisticaSalida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;">Denegar</div></a>';
                    $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;" onclick="denegar_pedido2(' . $idLogisticaSalida . ');">Denegar</div>';
                    $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/aprobar_pedido3.php?idSalida=' . $idLogisticaSalida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;">Aprobar</div></a>';
                    $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;" onclick="aprobar_pedido2(' . $idLogisticaSalida . ');">Aprobar</div>';
                }

                //Comprobamos la limitacion de servicio por grupo, si no pertenece a ningun grupo se mira por usuario.
                if ($idGrupo == 0) {
                    //no tiene grupo
                    //miramos limitacion por usuario.
                    $consulta = "SELECT idUsuario FROM clientesusuariosservicios WHERE idUsuario='$idUsuario' AND idServicio='$servicio'";
                } else {
                    //tiene grupo
                    //miramos limitacion por grupo.
                    $consulta = "SELECT idGrupo FROM clientesgruposservicios WHERE idGrupo='$idGrupo' AND idServicio='$servicio'";
                }

                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $consulta0703 = "SELECT idUsuario, codigo, nombre, avisoLogisticaEmail FROM clientesusuarios WHERE tipo='Administrador' AND avisoAprobacion='1' AND idCliente='$idCliente'";
                    $result0703 = mysqli_query($link, $consulta0703);
                    while ($pos0703 = mysqli_fetch_array($result0703)) {
                        $id = $pos0703[0];
                        $email = $pos0703[1];
                        $nombre = $pos0703[2];
                        $avisoEnviosPendientesEmail = $pos0703[3];
                        $nombreServicio = "";

                        $consulta10 = "SELECT nombre FROM servicios WHERE idServicio='$servicio'";
                        $result10 = mysqli_query($link, $consulta10);
                        if ($pos10 = mysqli_fetch_array($result10)) {
                            $nombreServicio = $pos10[0];
                        }

                        $textoPlano = "El usuario" . $nombreUsuario . " (" . $_SESSION['codigo'] . ") ha solicitado una salida logística utilizando un tipo de servicio con restricción.";
                        $mensaje = "El usuario $nombreUsuario" . " (" . $_SESSION['codigo'] . ") ha solicitado una salida logística utilizando un tipo de servicio con restricción.<br/><br/>";
                        $mensaje .= "<strong>Salida: </strong>" . $idLogisticaSalida . "<br/>";
                        $mensaje .= "<strong>Referencia: </strong>" . $referencia . "<br/>";
                        $mensaje .= "<strong>Tipo de servicio: </strong>" . $nombreServicio . "<br/><br/>";
                        $mensaje .= "<hr/> Datos del destinatario<br/> <strong>Destinatario: </strong>$destinatario<br/><strong>Código postal: </strong>$codigoPostal<br/><strong>Población: </strong>$poblacion<br/><strong>Dirección: </strong>$direccion<br/>";
                        $idClienteMd5 = md5($idCliente);
                        $textoHtml = $mensaje . '<a href="https://www.impackta.com/version3/denegar_pedido.php?idSalida=' . $idLogisticaSalida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;">Denegar</div></a>';
                        $mensajeIntero = $mensaje . '<div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;" onclick="denegar_pedido(' . $idLogisticaSalida . ');">Denegar</div>';
                        $textoHtml .= '<a href="https://www.impackta.com/version3/aprobar_pedido.php?idSalida=' . $idLogisticaSalida . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;">Aprobar</div></a>';
                        $mensajeIntero .= '<div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;" onclick="aprobar_pedido(' . $idLogisticaSalida . ');">Aprobar</div>';

                        $consulta2 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Logística', 'Salida logística pendiente', '$mensajeIntero', '$id')";
                        $result2 = mysqli_query($link, $consulta2);

                        if ($avisoEnviosPendientesEmail == "1") {
                            $mailin = new Mailin();

                            $data = array(
                                "to" => array($email => $nombre),
                                "from" => array("informacion@impackta.net", "Impackta envio pendiente"),
                                "subject" => "Envio pendiente aprobacion",
                                "text" => "Hola $nombre<br/><br/>" . $textoPlano,
                                "html" => "Hola $nombre<br/><br/>" . $textoHtml,
                                "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "envio-logistica pendiente"),
                            );
                            $mailin->send_email($data);
                        }

                        $consulta0808 = "UPDATE logisticasalidas set estado = 'Autorizando' where idLogisticaSalida = '$idLogisticaSalida'";
                        $result0808 = mysqli_query($link, $consulta0808);
                    }
                }

                array_push($respuesta, true);
                array_push($respuesta, $limiteTotal);
                array_push($respuesta, $idLogisticaSalida);
            }
        } else {
            array_push($respuesta, false);
            array_push($respuesta, $error);
        }
    }
} else {
    array_push($respuesta, false);
    array_push($respuesta, $error);
}
echo json_encode($respuesta);
