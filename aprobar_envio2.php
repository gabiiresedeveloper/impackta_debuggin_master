<?php

include('connect.php');
require('mailing/MailinV3.php');

$albaran = $_POST["albaran"];

$respuesta = array();
$aprobado = false;
$error = "";
$idTrafico = 0;
//COMPRUEBO SI EL PEDIDO YA HA SIDO DENEGADO O APROBADO
$consulta2 = "SELECT anulado, servicio FROM albaranes WHERE inactivo='0' AND serviciocompleto='$albaran'";
$resultDir2 = mysqli_query($link, $consulta2);
if ($pos2 = mysqli_fetch_row($resultDir2)) {
    if ($pos2[0] == "0") {
        $error = "El envío " . $albaran . " ya ha sido aprobada anteriomente";
    } else {
        $error = "El envío " . $albaran . " ya ha sido denegada anteriomente";
    }
} else {

    $consulta5 = "SELECT idUsuario, servicio, idcliente FROM albaranes WHERE inactivo='1' and anulado='0' AND serviciocompleto='$albaran'";
    $resultDir5 = mysqli_query($link, $consulta5);
    if ($pos5 = mysqli_fetch_row($resultDir5)) {
        $idUsuario = $pos5[0];
        $servicio = $pos5[1];
        $idCliente = $pos5[2];
        $fechaBD = date("Y/m/d");

        //cogemos la direccion de origen.
        $consulta33 = "SELECT iddireccionhabitual FROM direccioneshabitualesorigen WHERE idcliente='$idCliente' and predeterminado='1' limit 1";
        
        $resultDir33 = mysqli_query($link, $consulta33);
        if ($pos333 = mysqli_fetch_row($resultDir33)) {
            $idOrigen = $pos333[0];
        }

        $consulta3 = "SELECT serviciocompleto FROM albaranes WHERE inactivo='1' and anulado='0' AND serviciocompleto='$albaran'";
        
        $resultDir3 = mysqli_query($link, $consulta3);
        if ($pos3 = mysqli_fetch_row($resultDir3)) {
            $consulta5 = "UPDATE albaranes SET inactivo='0' WHERE serviciocompleto='$albaran'";
            $resultDir5 = mysqli_query($link, $consulta5);

            //generacion del trafico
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
                        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
                        $commit = "commit;";
                        $result = mysqli_query($link, $commit);
                    }
                }
            }

            $consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$idTrafico','" . substr($albaran, 0, 7) . "','" . substr($albaran, 7, 9) . "')";
            $result = mysqli_query($link, $consulta);
            ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            $commit = "commit;";
            $result = mysqli_query($link, $commit);






            //$consulta3 = "UPDATE albaranes SET inactivo='0' WHERE serviciocompleto='$albaran'";
            //$resultDir3 = mysqli_query($link, $consulta3);
            //COMPRUEBO SI EL CLIENTE TIENE ACTIVO LA ALERTA DE APROBACIONES
            $consulta4 = "SELECT idUsuario, codigo, nombre, avisoEnviosPendientesEmail FROM clientesusuarios WHERE avisoEnviosPendientes='1' AND idUsuario='$idUsuario'";
            $result4 = mysqli_query($link, $consulta4);
            if ($pos4 = mysqli_fetch_array($result4)) {
                $email = $pos4[1];
                $nombreUsuario = $pos4[2];

                $textoPlano = "Te informamos que tu envío " . $albaran . " bloqueado por el tipo de servicio, ha sido aprobado por el administrador.<br/>";
                $textoPlano = $textoPlano . "Gracias";

                $consulta5 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Envios', 'Envio aprobado', '$textoPlano', '$idUsuario')";
                $result5 = mysqli_query($link, $consulta5);


                //SI TIENE LA ALERTA ACTIVA POR EMAIL LO MANDO
                if ($pos4[3] == "1") {

                    $mailin = new Mailin();

                    $data = array("to" => array($email => $nombreUsuario),
                        "from" => array("informacion@impackta.net", "Impackta envio aprobado"),
                        "subject" => "Envio aprobado",
                        "text" => "Hola $nombreUsuario<br/>" . $textoPlano,
                        "html" => "Hola $nombreUsuario<br/>" . $textoPlano,
                        "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "Envio aprobado"),
                    );

                    $mailin->send_email($data);
                }
            }

            $aprobado = true;
        } else {
            $error = "El envío " . $albaran . " ha sido eliminado antes de ser revisado por un administrador";
        }
    }
}
array_push($respuesta, $aprobado);
array_push($respuesta, $error);

echo json_encode($respuesta);
