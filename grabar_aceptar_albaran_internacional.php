<?php

include('connect.php');
require('mailing/MailinV3.php');

if (!isset($_POST["fecha"]) || !isset($_POST["hora"]) || !isset($_POST["idOrigen"]) || !isset($_POST["cotizacion"]) || !isset($_POST["albaran"])) {
    $respuesta = array();
    $actualizado = false;
    array_push($respuesta, $actualizado);
    echo json_encode($respuesta);
} else {
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $porciones = explode("-", $hora);
    $desde = $porciones[0];
    $hasta = $porciones[1];
    $idOrigen = $_POST["idOrigen"];
    $cotizacion = $_POST["cotizacion"];
    $albaran = $_POST["albaran"];
    $ruta = $_POST["ruta"];
    $aCargo = "PLWYS";
    $aOrigen = "PLWYS";
    $aDestino = "PLWYS";

    if ($ruta == "7") {
        $aCargo = "RAPID";
        $aOrigen = "RAPID";
        $aDestino = "RAPID";
    } else if ($ruta == "5") {
        $aCargo = "MBXES";
        $aOrigen = "MBXES";
        $aDestino = "MBXES";
    }

    $cotizacion = str_replace(",", ".", $cotizacion);
    $dia = substr($fecha, 0, 2);
    $mes = substr($fecha, 3, 2);
    $ano = substr($fecha, 6, 4);
    $fecha = $ano . "/" . $mes . "/" . $dia;
    $respuesta = array();
    $actualizado = false;
    $idTrafico = '';

    $idTraficoTipo = 'PALET';

    if ($ruta == "5") {
        $idTraficoTipo = 'INTM';
    }

    //Comprobamos si existe algun trafico con la misma fecha, hora y tipo de trafico.
    $consulta2 = "SELECT idTrafico FROM trafico WHERE fecha='$fecha' AND horaDesde='$desde' AND horaLimite='$hasta' AND idTraficoTipo = '$idTraficoTipo' AND estado IN ('Sin Asignar', 'Asignado')";
    $resultDir2 = mysqli_query($link, $consulta2);
    if ($pos2 = mysqli_fetch_row($resultDir2)) {
        $idTrafico = $pos2[0];
    } else {
        //lo crearemos.
        $consulta2 = "SELECT MAX(idTrafico) + 1 FROM trafico";
        $resultDir2 = mysqli_query($link, $consulta2);
        if ($pos2 = mysqli_fetch_row($resultDir2)) {
            $idTrafico = $pos2[0];
        }
    }

    $consulta2 = "SELECT dho.idCliente, dho.idEmpresa, 
    (SELECT c.porportespalet FROM clientes c WHERE c.idCliente=dho.idCliente), 
    (SELECT c.minimoportespalet FROM clientes c WHERE c.idCliente=dho.idCliente)
    FROM direccioneshabitualesorigen dho 
    WHERE dho.idDireccionHabitual='$idOrigen'";
    $resultDir2 = mysqli_query($link, $consulta2);
    if ($pos2 = mysqli_fetch_row($resultDir2)) {
        $idCliente = $pos2[0];
        $idEmpresa = $pos2[1];
        $porportespalet = $pos2[2];
        $minimoportespalet = $pos2[3];
        $seguro = 0;

        $consulta5 = "INSERT INTO trafico(idTrafico, idTraficoTipo, idEmpresa, idOrigen, idCliente, fecha, horaDesde, horaLimite) 
        VALUES ('$idTrafico', '$idTraficoTipo', '$idEmpresa', '$idOrigen', '$idCliente', '$fecha', '$desde', '$hasta')";
        $resultDir5 = mysqli_query($link, $consulta5);


        $consulta5 = "UPDATE albaranes SET anulado = '0', inactivo = '0', ExcluirdeValoracionespost='1', fechaActivacion=NOW(), usuarioActivacion='comercial', aCargo='$aCargo', aOrigen='$aOrigen', aDestino='$aDestino', ruta='$ruta' WHERE serviciocompleto='$albaran'";
        $resultDir5 = mysqli_query($link, $consulta5);

        $alb = substr($albaran, 0, 7);
        $subAlb = substr($albaran, 7, 3);
        $total = $cotizacion * 1.21;
        $total = str_replace(",", ".", $total);

        $consulta5 = "INSERT INTO lineas_albaran(albaran, subalbaran, servicio, descripcion, cantidad, precio, porcen_dto, total, porcen_iva, base_imp, lineaman) 
        VALUES ('$alb', '$subAlb', (SELECT servicio FROM albaranes WHERE serviciocompleto='$albaran'), 
        (SELECT s.nombre FROM albaranes a JOIN servicios s ON s.idServicio=a.servicio WHERE a.serviciocompleto='$albaran'), 
        '1', '$cotizacion', '0', '$total', '21', '$cotizacion', '1')";
        $resultDir5 = mysqli_query($link, $consulta5);
        $totalSeguro = 0;
        $seguro = 0;

        if ($porportespalet > 0) {
            $seguro = $porportespalet * $cotizacion / 100;

            if ($seguro < $minimoportespalet) {
                $seguro = $minimoportespalet;
            }

            $totalSeguro = $seguro * 1.21;
            $seguro = str_replace(",", ".", $seguro);
            $totalSeguro = str_replace(",", ".", $totalSeguro);

            $consulta5 = "INSERT INTO lineas_albaran(albaran, subalbaran, servicio, descripcion, cantidad, precio, porcen_dto, total, porcen_iva, base_imp, lineaman) 
            VALUES ('$alb', '$subAlb', (SELECT AUTSEGUROPOR FROM variablesfacturacion WHERE IDVARIABLEFACTURACION = '1'), 
            (SELECT CONCAT(s.nombre, ' " . $porportespalet . "%') FROM servicios s WHERE s.idServicio = (SELECT AUTSEGUROPOR FROM variablesfacturacion WHERE IDVARIABLEFACTURACION = '1')), 
            '1', '$seguro', '0', '$totalSeguro', '21', '$seguro', '1')";
            $resultDir5 = mysqli_query($link, $consulta5);
        }

        $totales = $totalSeguro + $total;
        $base_imp = $cotizacion + $seguro;

        $consulta5 = "UPDATE albaranes SET TOTAL = '$totales', BASE_IMP = '$base_imp' WHERE serviciocompleto='$albaran'";
        $resultDir5 = mysqli_query($link, $consulta5);

        $consulta5 = "DELETE FROM traficolineas WHERE albaran = '$alb' AND subAlbaran = '$subAlb'";
        $resultDir5 = mysqli_query($link, $consulta5);

        $consulta5 = "INSERT INTO traficolineas(idTrafico, albaran, subAlbaran) VALUES ('$idTrafico', '$alb', '$subAlb')";
        $resultDir5 = mysqli_query($link, $consulta5);

        $email = "cliente@impackta.com";
        $destinatario = "Cliente impackta";

        // $email = "francisco.sole@impackta.com";
        // $destinatario = "Cliente impackta";
        $mailin = new Mailin();

        $data = array(
            "to" => array($email => $destinatario),
            "from" => array("informacion@impackta.net", "Impackta"),
            "subject" => "Nuevo envio internacional " . $albaran,
            "text" => "El departamento comercial ha aceptado un envio internacional, recuerda grabarlo en el proveedor.<br/>Albaran: " . $albaran . "<br/>Ruta: " . $ruta,
            "html" => "El departamento comercial ha aceptado un envio internacional, recuerda grabarlo en el proveedor.<br/>Albaran: " . $albaran . "<br/>Ruta: " . $ruta,
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "envio_aprobacion_int"),
        );

        $mailin->send_email($data);
        $actualizado = true;
    }
    array_push($respuesta, $actualizado);
    echo json_encode($respuesta);
}
