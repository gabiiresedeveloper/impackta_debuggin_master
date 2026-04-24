<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
require('mailing/MailinV3.php');
$albaran = $_POST["albaran"];
$respuesta = array();
$aprobado = false;
$error = "";

//COMPRUEBO SI EL PEDIDO YA HA SIDO DENEGADO O APROBADO
$consulta2 = "SELECT anulado FROM albaranes WHERE inactivo='0' AND serviciocompleto='$albaran'";
$resultDir2 = mysqli_query($link, $consulta2);
if ($pos2 = mysqli_fetch_row($resultDir2)) {
    if ($pos2[0] == "0") {
        $error = "El envío " . $albaran . " ya ha sido aprobado anteriomente";
    } else {
        $error = "El envío " . $albaran . " ya ha sido denegado anteriomente";
    }
} else {
    $consulta5 = "SELECT idUsuario FROM albaranes WHERE inactivo='1' and anulado='0' AND serviciocompleto='$albaran'";
    $resultDir5 = mysqli_query($link, $consulta5);
    if ($pos5 = mysqli_fetch_row($resultDir5)) {
        $idUsuario = $pos5[0];
        $consulta3 = "UPDATE albaranes SET inactivo='0', anulado='1' WHERE serviciocompleto='$albaran'";
        $resultDir3 = mysqli_query($link, $consulta3);
        //COMPRUEBO SI EL CLIENTE TIENE ACTIVO LA ALERTA DE APROBACIONES
        $consulta4 = "SELECT idUsuario, codigo, nombre, avisoEnviosPendientesEmail FROM clientesusuarios WHERE avisoEnviosPendientes='1' AND idUsuario='$idUsuario'";
        $result4 = mysqli_query($link, $consulta4);
        if ($pos4 = mysqli_fetch_array($result4)) {
            $email = $pos4[1];
            $nombreUsuario = $pos4[2];
            $textoPlano = "Te informamos que tu envío " . $albaran . " bloqueado por el tipo de servicio, ha sido denegado por el administrador.<br/>";
            $textoPlano = $textoPlano . "Gracias";
            $consulta5 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Envíos', 'Envío denegado', '$textoPlano', '$idUsuario')";
            $result5 = mysqli_query($link, $consulta5);
            //SI TIENE LA ALERTA ACTIVA POR EMAIL LO MANDO
            if ($pos4[3] == "1") {
                $mailin = new Mailin();
                $data = array("to" => array($email => $nombreUsuario),
                    "from" => array("informacion@impackta.net", "Impackta envio denegado"),
                    "subject" => "Envio denegado",
                    "text" => "Hola $nombreUsuario<br/>" . $textoPlano,
                    "html" => "Hola $nombreUsuario<br/>" . $textoPlano,
                    "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "Envio denegado"),
                );
                $mailin->send_email($data);
            }
        }
        $aprobado = true;
    } else {
        $error = "El envío" . $albaran . " ha sido eliminado antes de ser revisado por un administrador";
    }
}
array_push($respuesta, $aprobado);
array_push($respuesta, $error);

echo json_encode($respuesta);
?>