<?php
//IT/IS (Siniestros)
//Archivo controlador.

if (isset($_POST["cmd"])) {
    $cmd = $_POST["cmd"];
} else {
    $cmd = "save_adjunto";
}

switch ($cmd) {
    case 'load':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];
        /*
        Explicacion del IF (parametro "as NUEVO") de la query:
        preguntamos por la fecha_lectura del ultimo estado que tenga el envio.
        Si no tiene valor, es nuevo, SI se pinta.
        En caso contrario, no tiene valor nos preguntamos si el ultimo registro de las gestiones, que tipo es.
        Si es tipo cliente, no es nuevo, no se pinta.
        Si es tipo atc, nos preguntamos si tiene fecha lectura.
        Si tiene fecha lectura, no es nuevo, no se pinta.
        En caso que no tenga fecha de lectura, es nuevo, SI se pinta.
        */
        $sql = "SELECT 
                    sa.serviciocompleto,
	                ifnull(DATE_FORMAT((select sg.fecha_registro from siniestros_gestiones sg where sg.serviciocompleto = sa.serviciocompleto order by sg.idMensaje desc limit 1), '%d/%m/%Y %H:%i'),DATE_FORMAT((select ss.fechaRegistro from siniestros_seguimiento ss where ss.serviciocompleto = sa.serviciocompleto order by ss.idSeguimiento desc limit 1),'%d/%m/%Y %H:%i')) as fecha_ultimo,
	                (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto = sa.serviciocompleto order by ss.idSeguimiento desc limit 1) as estado,
	                a.referencia,
	                a.destinatario,
	                a.codigoPostalDestino,
	                a.poblacionDestino,
                    (select (
				        if(
                            (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto order by ss.idSeguimiento DESC limit 1) = 'Nuevo siniestro'
                            or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto order by ss.idSeguimiento DESC limit 1) = 'Pendiente documentación'
                            or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto order by ss.idSeguimiento DESC limit 1) = 'Pendiente de firma'
                            or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Tramitado'
                            or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Aceptado, pendiente de pago'
                            or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Pagado'
                            or (select ss.estado from siniestros_seguimiento ss where ss.serviciocompleto =sa.serviciocompleto and ss.fechaLectura is null order by ss.idSeguimiento DESC limit 1) = 'Rechazado'
                            or (select sg.tipo from siniestros_gestiones sg where sg.serviciocompleto = sa.serviciocompleto and sg.fecha_lectura is null order by sg.idMensaje DESC limit 1) = 'ATC'
						, 1, 0))) as nuevo,
                    sa.archivado as cerrado
                FROM
                    siniestros_albaranes sa
                JOIN albaranes a ON sa.serviciocompleto = a.serviciocompleto
                JOIN clientesusuarios c ON a.idCliente = c.idCliente
                WHERE
                    a.idCliente = ?
                    AND c.idUsuario = ?
                    AND c.permisoSiniestros = 1 ";

        //IS-22 filtros
        $data = json_decode($_POST["data"]);
        $revisar = $data->revisar;
        $responder = $data->responder;
        $archivado = $data->archivados;
        //IS-64 filtro TIPO

        if (isset($data->tipo)) {
            $tipo = $data->tipo;
        } else {
            $tipo = "all";
        }

        if ($tipo != "all") {
            $sql .= " AND sa.tipo = '$tipo'";
        }

        $estados = "";

        if ($revisar == 1) {
            $estados .= "'Nuevo siniestro','Cerrado','Pendiente documentación','Pendiente de firma','Rechazado','Aceptado, pendiente de pago','Pagado'";
        }

        if ($responder == 1) {
            if ($revisar == 1) {
                $estados .= ",";
            }
            $estados .= "'Pendiente revisión','Pendiente tramitación','Tramitado'";
        }

        if ($revisar == 1 || $responder == 1) {
            $sql .= " HAVING estado in (" . $estados . ") OR cerrado = ? ORDER BY fecha_ultimo DESC";
        } else {
            $sql .= " HAVING cerrado = ? ORDER BY fecha_ultimo DESC";
        }


        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('sss', $_SESSION["idCliente"], $_SESSION["idUsuario"], $archivado);
        $sentencia->execute();
        $sentencia->bind_result($serviciocompleto, $fecha, $estado, $referencia, $destinatario, $cp, $poblacion, $nuevo, $cerrado);
        while ($sentencia->fetch()) {
            $r = array('serviciocompleto' => $serviciocompleto, "fecha" => $fecha, "estado" => $estado, "referencia" => $referencia, "destinatario" => $destinatario, "cp" => $cp, "poblacion" => $poblacion, "nuevo" => $nuevo, "cerrado" => $cerrado);
            array_push($respuesta, $r);
        }

        echo json_encode($respuesta);
        break;
    case 'load_cabecera_siniestro':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //cogemos los datos post
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $sql = "SELECT 
                    a.serviciocompleto, 
                    a.referencia, 
                    a.remitente, 
                    a.codigoPostalOrigen, 
                    a.poblacionOrigen, 
                    a.direccionOrigen, 
                    a.telefonoOrigen, 
                    a.emailOrigen, 
                    a.destinatario, 
                    a.codigoPostalDestino, 
                    a.poblacionDestino, 
                    a.direccionDestino, 
                    a.telefonoDestino, 
                    a.movilDestino, 
                    a.emailDestino, 
                    a.fecha 
                FROM albaranes a 
                WHERE a.serviciocompleto = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($serviciocompleto, $referencia, $remitente, $codigoPostalOrigen, $poblacionOrigen, $direccionOrigen, $telefonoOrigen, $emailOrigen, $destinatario, $codigoPostalDestino, $poblacionDestino, $direccionDestino, $telefonoDestino, $movilDestino, $emailDestino, $fecha);
        while ($sentencia->fetch()) {
            $r = array("serviciocompleto" => $serviciocompleto, "referencia" => $referencia, "remitente" => $remitente, "codigoPostalOrigen" => $codigoPostalOrigen, "poblacionOrigen" => $poblacionOrigen, "direccionOrigen" => $direccionOrigen, "telefonoOrigen" => $telefonoOrigen, "emailOrigen" => $emailOrigen, "destinatario" => $destinatario, "codigoPostalDestino" => $codigoPostalDestino, "poblacionDestino" => $poblacionDestino, "direccionDestino" => $direccionDestino, "telefonoDestino" => $telefonoDestino, "movilDestino" => $movilDestino, "emailDestino" => $emailDestino, "fecha" => $fecha);
            array_push($respuesta, $r);
        }
        $sentencia->close();
        $sql = "SELECT estado FROM siniestros_seguimiento WHERE serviciocompleto = ? ORDER BY idSeguimiento DESC LIMIT 1";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($estado);
        while ($sentencia->fetch()) {
            $r = array("estado" => $estado);
            array_push($respuesta, $r);
        }

        echo json_encode($respuesta);
        break;

    case 'json_chat':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);

        $albaran = $data->albaran;

        //cogemos los mensajes
        $sql = "SELECT idMensaje, idUsuario, nombre, tipo, fecha_registro, fecha_lectura, cerrado, texto FROM siniestros_gestiones WHERE serviciocompleto = ? ORDER BY fecha_registro ASC";

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($idMensaje, $idUsuario, $nombre, $tipo, $fecha_registro, $fecha_lectura, $cerrado, $texto);

        while ($sentencia->fetch()) {
            $tempArray = array('idMensaje' => $idMensaje, 'idUsuario' => $idUsuario, 'nombre' => $nombre, 'tipo' => $tipo, 'fecha_registro' => $fecha_registro, 'fecha_lectura' => $fecha_lectura, 'cerrado' => $cerrado, 'texto' => $texto);
            array_push($respuesta, $tempArray);
        }
        echo json_encode($respuesta);
        break;

    case 'save_date_readed':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);
        $ids = $data->ids;
        $albaran = $data->albaran;

        if (count($ids) != 0) {
            //actulizamos los mensajes de tipo cliente (los propios del cliente)
            $sql = "UPDATE siniestros_gestiones SET fecha_lectura = NOW() WHERE idMensaje in ( " . implode(",", $ids) . " )";
            $sentencia = $link->prepare($sql);
            $sentencia->execute();
            $sentencia->close();
        }

        //ahora actulizamos la fecha hora del ultimo estado.
        //primero capturamos el id.
        $sql = "SELECT ss.idSeguimiento FROM siniestros_seguimiento ss WHERE ss.serviciocompleto = ? AND ss.fechaLectura IS NULL ORDER BY idSeguimiento DESC LIMIT 1";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($idSeguimiento);
        $sentencia->fetch();
        $sentencia->close();

        if (!empty($idSeguimiento)) {
            $sql1 = "UPDATE siniestros_seguimiento 
                SET 
                    fechaLectura = NOW() 
                WHERE idSeguimiento = ?";
            $sentencia1 = $link->prepare($sql1);
            $sentencia1->bind_param('s', $idSeguimiento);
            $sentencia1->execute();
        }

        $tempArray = array("status" => "OK", "message" => "mensajes leidos.");
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;
    case 'save_new_message':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $texto = $data->texto;
        $respuesta = array();

        $sql = "INSERT INTO siniestros_gestiones
        (serviciocompleto, idUsuario, nombre, tipo, texto)
        VALUES(?, ?, ?, 'CLIENTE', ?);";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ssss', $albaran, $_SESSION["idUsuario"], $_SESSION["nombreUsuario"], $texto);
        $sentencia->execute();
        $tempArray = array("status" => "OK", "message" => "Insert correcto", "id" => $sentencia->insert_id, "albaran" => $albaran);
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);

        break;
    case 'archive_chat':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $respuesta = array();
        $sql = "UPDATE siniestros_albaranes 
                    SET 
                archivado = 1
                WHERE serviciocompleto = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $tempArray = array("status" => "OK", "message" => "correcto", "albaran" => $albaran);
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;

    case 'set_estado':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $estado = $data->estado;
        $respuesta = array();
        $sql = "INSERT INTO siniestros_seguimiento
                    (serviciocompleto, estado, fechaRegistro)
                VALUES
                    (?, ?, CURRENT_TIMESTAMP);";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $albaran, $estado);
        $sentencia->execute();
        $tempArray = array("status" => "OK", "message" => "Imposible actualizar estado, intentelo mas tarde", "albaran" => $albaran);
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;

    case 'get_estado':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $estado = $data->estado;
        $respuesta = array();
        $sql = "SELECT 
                    fechaRegistro,
                    DATE_FORMAT(fechaRegistro, '%d/%m/%Y %H:%i')
                FROM siniestros_seguimiento
                WHERE serviciocompleto = ? AND estado = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $albaran, $estado);
        $sentencia->execute();
        $sentencia->bind_result($fecha_registro, $fecha_registro_eu);

        while ($sentencia->fetch()) {
            $tempArray = array("status" => "OK", "message" => "Imposible recoger informacion de estado, intentelo mas tarde", "albaran" => $albaran, "fecha_hora" => $fecha_registro, "fecha_registro_eu" => $fecha_registro_eu);
            array_push($respuesta, $tempArray);
        }
        echo json_encode($respuesta);
        break;
    case 'get_tipo_siniestro':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $respuesta = array();
        $sql = "SELECT 
                    tipo 
                FROM siniestros_albaranes
                WHERE serviciocompleto = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($tipo);

        while ($sentencia->fetch()) {
            $tempArray = array("status" => "OK", "message" => "Imposible recoger informacion de tipo, intentelo mas tarde", "albaran" => $albaran, "tipo" => $tipo);
            array_push($respuesta, $tempArray);
        }
        echo json_encode($respuesta);
        break;
    case 'load_adjuntos':
        //conectamos a la base de datos.
        require_once 'connect.php';

        //Array que nos devolvera la respuesta.
        $respuesta = [];

        //transformamos en objeto los datos
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $respuesta = array();
        $sql = "SELECT DATE_FORMAT(fecha_registro, '%d/%m/%Y %H:%i'), tipo, formato_adjunto, link, idAdjunto, DATE_FORMAT(fecha_registro, '%d/%m/%Y %H:%i'), fichero
                FROM siniestros_adjuntos
                WHERE serviciocompleto = ? and anulado = 0
                ORDER BY fecha_registro DESC";

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($fecha, $tipo, $formato, $link_archivo, $idAdjunto, $fecha_registro, $nombre_fichero);

        while ($sentencia->fetch()) {
            $tempArray = array("status" => "OK", "message" => "Imposible recoger informacion de adjuntos, intentelo mas tarde", "albaran" => $albaran, "tipo" => $tipo, "fecha" => $fecha, "formato" => $formato, "adjunto" => $link_archivo, "idAdjunto" => $idAdjunto, "fecha_registro" => $fecha_registro, "nombre_fichero" => $nombre_fichero);
            array_push($respuesta, $tempArray);
        }
        echo json_encode($respuesta);
        break;

    case 'save_adjunto':
        //conectamos a la base de datos.
        require_once 'connect.php';
        $respuesta = array();
        $albaran = $_POST['albaran'];
        $randomName = $_POST['randomName'];
        $tipoImagen = $_POST['tipo'];
        $path = '/myImpackta/siniestros/';

        if (isset($_FILES['file'])) {
            $file = $_FILES['file'];
            $filePath = $file['tmp_name'];
            $fileSize = $file['size'];
            $nombreFichero = $file['name'];
            //cogemos la extension del archivo del nombre.
            $formato = pathinfo($file['name'], PATHINFO_EXTENSION);
            $remote_file = $albaran . '-' . $randomName . '.' . $formato;
            $urlDescarga = $path . $remote_file;

            //Datos de conexion al servidor FTP
            $ftp_server = "5.135.78.248";
            $ftp_user_name = "siniestros@impackta.com";
            $ftp_user_pass = "Seniestros@1";

            //Conectamos al servidor FTP
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "ftp://$ftp_server/$remote_file");
            curl_setopt($ch, CURLOPT_USERPWD, "$ftp_user_name:$ftp_user_pass");
            curl_setopt($ch, CURLOPT_UPLOAD, 1);
            curl_setopt($ch, CURLOPT_INFILE, fopen($filePath, 'r'));
            curl_setopt($ch, CURLOPT_INFILESIZE, $fileSize);
            curl_setopt($ch, CURLOPT_FTP_USE_EPSV, false);

            //Ejecutamos cURL
            if (curl_exec($ch)) {
                //OK, guardamos en la bd.
                $sql = "INSERT INTO siniestros_adjuntos (serviciocompleto, idusuario, nombre, tipo, link, formato_adjunto, fichero, adjunto) VALUES (?, ?, ?, ?, ?, ?, ?, '')";
                $sentencia = $link->prepare($sql);
                if ($sentencia === false) {
                    $respuesta = array("status" => "KO", "message" => "Error estableciendo conexión con la base de datos.", "albaran" => $albaran, "url" => $urlDescarga);
                }
                $sentencia->bind_param('sssssss', $albaran, $_SESSION["idUsuario"], $_SESSION["nombreUsuario"], $tipoImagen, $urlDescarga, $formato, $nombreFichero);
                if ($sentencia->execute()) {
                    if ($sentencia->affected_rows === 0) {
                        $respuesta = array("status" => "KO", "message" => "Error al guardar el archivo en la base de datos.", "albaran" => $albaran, "url" => $urlDescarga);
                    }
                } else {
                    $respuesta = array("status" => "KO", "message" => "Error ejecutar la base de datos.", "albaran" => $albaran, "url" => $urlDescarga);
                }
                $sentencia->close();
                $respuesta = array("status" => "OK", "message" => "fichero subido con exito", "albaran" => $albaran, "url" => $urlDescarga, "sizeTemp" => $fileSize);
            } else {
                //KO, no se ha podido subir el archivo.
                $respuesta = array("status" => "KO", "message" => "Error al subir el archivo", "albaran" => $albaran, "url" => $urlDescarga);
            }
        }

        curl_close($ch);
        echo json_encode($respuesta);

        break;

    case 'delete_adjunto':
        //conectamos a la base de datos.
        require_once 'connect.php';
        $respuesta = array();
        $data = json_decode($_POST["data"]);

        $idAdjunto = $data->idAdjunto;
        $albaran = $data->albaran;
        $sql = "UPDATE siniestros_adjuntos SET anulado = 1 WHERE idAdjunto = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $idAdjunto);
        $sentencia->execute();
        $sentencia->close();
        $tempArray = array("status" => "OK", "message" => "Imposible guardar informacion de adjuntos, intentelo mas tarde", "albaran" => $albaran);
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;
    case 'get_importe':
        //conectamos a la base de datos.
        require_once 'connect.php';
        $respuesta = array();
        $tempArray = array();
        $data = json_decode($_POST["data"]);
        $albaran = $data->albaran;
        $sql = "SELECT a.base_imp, as2.serviciocompletonuevo, a.FACTURA   
                FROM albaranes a JOIN albaranes_siniestros as2 ON a.serviciocompleto = as2.serviciocompletonuevo 
                WHERE as2.SERVICIOCOMPLETOANTERIOR = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($importe, $albaran_siniestro, $factura);
        while ($sentencia->fetch()) {
            $tempArray = array("status" => "OK", "message" => "Imposible recuperar informacion de siniestro, intentelo mas tarde", "albaran" => $albaran, "importe" => $importe, "albaran_siniestro" => $albaran_siniestro, "factura" => $factura);
        }
        if (empty($tempArray)) {
            $tempArray = array("status" => "KO", "message" => "Imposible recuperar informacion de siniestro, intentelo mas tarde", "albaran" => $albaran);
        }
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;
    default:
        # code...
        break;
}

function nombreRandom()
{
    $caracteres = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $random_string = '';
    for ($i = 0; $i < 24; $i++) {
        $random_string .= $caracteres[rand(0, strlen($caracteres) - 1)];
    }
    $fecha_hora = date('YmdHisv');
    return $random_string . '_' . $fecha_hora;
}
