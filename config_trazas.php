<?php

if (isset($_POST["cmd"])) {
    $cmd = $_POST["cmd"];
}

switch ($cmd) {
    case 'load':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        $idTrafico = $_POST["idTrafico"];
        $sql = "SELECT
                    t2.fechaRegistro as fecha_traza, 
                    a.fecha as fecha_envio,
                    a.referencia,
                    a.serviciocompleto, 
                    m.albruta as codigo_barras,
                    s.nombre as nombre_servicio,
                    m.bulto,
                    a.destinatario,
                    a.poblacionDestino,
                    a.codigoPostalDestino,
                    a.aOrigen,
	                a.aCargo,
	                a.idEmpresa
                FROM albaranes a JOIN traficolineas t ON a.albaran = t.albaran AND a.subAlbaran = t.subAlbaran
                LEFT JOIN matchingalbruta m ON a.serviciocompleto = m.albmyimpackta
                JOIN servicios s ON a.servicio = s.idServicio
                LEFT JOIN trazabilidades t2 ON t2.albaran = a.albaran AND t2.subAlbaran = a.subAlbaran AND t2.tipo = 'Punto Control Cliente' and t2.bulto = m.bulto
                WHERE t.idTrafico = ? AND a.idCliente = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $idTrafico, $_SESSION["idCliente"]);
        $sentencia->execute();
        $sentencia->bind_result($fecha_traza, $fecha_envio, $referencia, $serviciocompleto, $codigo_barras, $nombre_servicio, $bulto, $destinatario, $poblacion, $cp, $aOrigen, $aCargo, $idEmpresa);

        //recorremos los resultados y los metemos en un array.
        while ($sentencia->fetch()) {
            $r = array(
                "fecha_traza" => $fecha_traza,
                "fecha_envio" => $fecha_envio,
                "referencia" => $referencia,
                "serviciocompleto" => $serviciocompleto,
                "codigo_barras" => $codigo_barras,
                "nombre_servicio" => $nombre_servicio,
                "bulto" => $bulto,
                "destinatario" => $destinatario,
                "poblacion" => $poblacion,
                "cp" => $cp,
                "aOrigen" => $aOrigen,
                "aCargo" => $aCargo,
                "idEmpresa" => $idEmpresa
            );
            array_push($respuesta, $r);
        }
        $sentencia->close();
        echo json_encode($respuesta);
        break;
    case 'trazaBulto':
        //conectamos a la base de datos.
        require_once 'connect.php';
        //Array que nos devolvera la respuesta.
        $respuesta = [];

        $datos = json_decode($_POST["datos"]);
        $lat = $_POST["lat"];
        $lon = $_POST["lon"];
        $sql = "INSERT INTO trazabilidades
                    (aCargo, 
                    aOrigen, 
                    albaran, 
                    subAlbaran, 
                    bulto, 
                    tipo, 
                    idEmpresa, 
                    latitud, 
                    longitud)
                VALUES(?, ?, " . substr($datos->serviciocompleto, 0, 7) . ", " . substr($datos->serviciocompleto, -3) . ", ?, 'Punto Control Cliente', ?, ?, ?);";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ssssss', $datos->aCargo, $datos->aOrigen, $datos->bulto, $datos->idEmpresa, $lat, $lon);
        if ($sentencia->execute()) {
            if ($sentencia->affected_rows > 0) {
                $r = array("status" => "OK");
            } else {
                $r = array("status" => "KO1");
            }
        } else {
            $r = array("status" => "KO2");
        }
        $sentencia->close();
        array_push($respuesta, $r);
        echo json_encode($respuesta);

        break;
    default:
        # code...
        break;
}
