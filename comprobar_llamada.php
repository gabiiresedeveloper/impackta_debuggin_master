<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"])) {
    exit();
}

$idCliente = $_SESSION["idCliente"];
$servicio = $_POST["servicio"];
$fecha = $_POST["fecha"];
$idOrigen = $_POST["idOrigen"];
if (isset($_POST["pais"])) {
    $pais = $_POST["pais"];
}

//Aqui es en este formato, por que $fecha esta en formato nacional.
$dia = substr($fecha, 0, 2);
$mes = substr($fecha, 3, 2);
$ano = substr($fecha, 6, 4);
$fecha = $ano . "/" . $mes . "/" . $dia;
$fecha = date("Y/m/d", strtotime($fecha));
$fechaActual = date("Y/m/d");
$respuesta = array();
if ($fechaActual > $fecha) {
    $fecha = $fechaActual;
    //recalculamos estas variables, por que fecha a cambiado.
    $dia = substr($fecha, 8, 2);
    $mes = substr($fecha, 5, 2);
    $ano = substr($fecha, 0, 4);
}

//Comprobamos si tenemos una "llamada de trafico" para el dia solicitado
if (!isset($pais) || mb_strtoupper($pais, 'UTF-8') == "ESPAÑA" || mb_strtoupper($pais, 'UTF-8') == "ESPAñA" || mb_strtoupper($pais, 'UTF-8') == "PORTUGAL" || mb_strtoupper($pais, 'UTF-8') == "ANDORRA") {
    $consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$idCliente' AND fecha='$fecha' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
} else {
    $consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$idCliente' AND fecha='$fecha' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo=(SELECT idTraficoTipo FROM serviciosinternacional WHERE idServicio='$servicio')";
}

$result = mysqli_query($link, $consulta);
//Si exite llamada, la devolvemos
if ($pos = mysqli_fetch_array($result)) {
    array_push($respuesta, true);
    array_push($respuesta, $pos[0]);
} else {
    //Si no tiene recogida fija creada, miramo si la tiene en otro dia
    //Calcumos el dia de la semana que es la fecha de la nueva llamada de trafico. (El campo se llama como cada dia de la semana)
    $dias = array('', 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo');
    $diaSemana = $dias[date('N', strtotime($fecha))];

    //COMPRUEBO SI PARA EL DIA INDICADO TIENE UNA RECOGIDA FIJA, SI ES ASI LA CREO (No necesitamos horarios, es fija)
    $consulta = "SELECT tf.horaDesde, tf.horaLimite, tf.idEmpresa, tf.observaciones, tf.idMensajero, c.nombre, c.direccion, c.codigoPostal, c.poblacion, c.telefono, c.email, e.nombre, e.codigoPostal, e.poblacion, e.direccion, e.telefono, e.email FROM traficofijos tf JOIN clientes c ON c.idCliente=tf.idCliente JOIN empresas e ON e.idEmpresa=c.idEmpresa WHERE tf.idCliente='$idCliente' AND tf.$diaSemana='S' AND tf.idDireccionHabitual='$idOrigen' AND tf.activo='1' AND tf.idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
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
        
        array_push($respuesta, true);
        array_push($respuesta, $idTrafico);
    }
    
    //Si respuesta es vacio, significa que no tenemos llamada fija, por lo tanto hay que seleccionar un horario. (Esto se puede cambiar por un else, preguntar a FFCopola)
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
                    if (count($horarios) == 0) {
                        $primeraHora = $desde[0];
                    }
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

echo json_encode($respuesta);
