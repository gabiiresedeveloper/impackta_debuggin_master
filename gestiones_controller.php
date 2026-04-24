<?php
include('connect.php');
/** 
 PHP que gestinara el funcionamiento de las gestiones... = (chats)
 @date: 2022-07-18
 @colaborators: @FrancImpackta, @Francisco-Sole  
 */

$comando = '';

if(isset($_POST["cmd"]))
{
    $comando = $_POST["cmd"];
}


switch ($comando) {
    /**
        @date: 2022-10-26
        @description: nos devuelve un inidicativo para saber si el albaran tiene o no una conversaicon pendiente por tratar al cliente.
        @param: POST [albaran] -> serviciocompleto
        @return: array asociativo: result
        @tag: chat
        @tag: gestiones
        @tag: cargar albaranes
        @tag: AC-100
     */
    //este no se usara, lo dejo por si acaso.
    case 'consulta':
        $albaran = $_POST["albaran"];
        $respuesta = array();
        $queryMostrar = "SELECT                            
                        IFNULL(
                            (SELECT 
                                IF(gi1.tipo='ATC', 'MOSTRAR', 'NO MOSTRAR') 
                                FROM gestion_incidencias gi1 
                                WHERE gi1.tipo='ATC' AND gi1.serviciocompleto IN (SELECT gi.serviciocompleto from gestion_incidencias gi WHERE gi.serviciocompleto='" . $albaran . "' having COUNT(*) = 1)
                            ), 
                        IFNULL((SELECT IF(gi3.tipo='ATC', IF(gi3.fecha_lectura IS NULL, 'MOSTRAR', 'NO MOSTRAR'), 'NO MOSTRAR') FROM gestion_incidencias gi3 WHERE serviciocompleto IN (SELECT gi2.serviciocompleto FROM gestion_incidencias gi2 WHERE gi2.serviciocompleto='" . $albaran . "' AND gi2.idUsuario='". $_SESSION["idUsuario"] ."') ORDER BY gi3.idMensaje DESC LIMIT 1), 'NO MOSTRAR')
                        ) as mensaje_gestion";    
        $mostrar = "";
        $results = mysqli_query($link, $queryMostrar);
        if ($poss = mysqli_fetch_array($results)) {
            $mostrar = $poss[0];    
        }
        $tempArray = array('result' => $mostrar, 'albaran' => $albaran);
        array_push($respuesta, $tempArray);

        echo json_encode($respuesta);
        break;
        /**
        @date: 2022-07-18
        @description: nos devuelve la conversacion del chat con el cliente. Si hay adjuntos tambien los carga.
        @param: POST [albaran] -> serviciocompleto
        @return: array asociativo: idMensaje, idUsuario, nombre, tipo, fecha_registro, fecha_lectura, cerrado, archivado, puntuacion, adjunto, formato_adjunto, texto
        @tag: chat
        @tag: gestiones
        @tag: AC-107
     */
    case 'load_gestiones':
        $data = $_POST["data"];
        $albaran = $data["albaran"];
        $tipo = $data["tipo"];
        $respuesta = array();

        //comprobamos si es recogida o envio.
        if ($tipo == "REC") {
            $sql = "SELECT idMensaje, idUsuario, nombre, tipo, fecha_registro, fecha_lectura, cerrado, archivado, puntuacion, adjunto, formato_adjunto, texto FROM gestion_incidencias WHERE idrecogida = ? ORDER BY fecha_registro ASC";
        } else {
            $sql = "SELECT idMensaje, idUsuario, nombre, tipo, fecha_registro, fecha_lectura, cerrado, archivado, puntuacion, adjunto, formato_adjunto, texto FROM gestion_incidencias WHERE serviciocompleto = ? ORDER BY fecha_registro ASC";
        }
        
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($idMensaje, $idUsuario, $nombre, $tipo, $fecha_registro, $fecha_lectura, $cerrado, $archivado, $puntuacion, $adjunto, $formato_adjunto, $texto);

        while ($sentencia->fetch()) {
            if ($adjunto != NULL) {
                $adjunto = base64_encode($adjunto);
            }
            $tempArray = array('idMensaje' => $idMensaje, 'idUsuario' => $idUsuario, 'nombre' => $nombre, 'tipo' => $tipo, 'fecha_registro' => $fecha_registro, 'fecha_lectura' => $fecha_lectura, 'cerrado' => $cerrado, 'archivado' => $archivado, 'puntuacion' => $puntuacion, 'adjunto' => $adjunto, 'formato_adjunto' => $formato_adjunto, 'texto' => $texto);
            array_push($respuesta, $tempArray);
        }
       
        echo json_encode($respuesta);
        break;

        case 'load_albaran':
            $data = $_POST["data"];
            $albaran = $data["albaran"];
            $respuesta = array();
    
            //comprobamos si es recogida o envio.
            
            $sql = "SELECT serviciocompleto, referencia, remitente, codigopostalorigen, poblacionorigen, direccionorigen, telefonoorigen, emailorigen, destinatario, codigopostaldestino, poblaciondestino, direcciondestino, telefonodestino, movildestino, emaildestino, fecha FROM albaranes WHERE serviciocompleto = ? order by serviciocompleto limit 1";
            
            
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $albaran);
            $sentencia->execute();
            $sentencia->bind_result($serviciocompleto, $referencia, $remitente, $codigopostalorigen, $poblacionorigen, $direccionorigen, $telefonoorigen, $emailorigen, $destinatario, $codigopostaldestino, $poblaciondestino, $direcciondestino, $telefonodestino, $movildestino, $emaildestino, $fecha);
    
            while ($sentencia->fetch()) {
                
                $tempArray = array('serviciocompleto' => $serviciocompleto, 'referencia' => $referencia, 'remitente' => $remitente, 'codigopostalorigen' => $codigopostalorigen, 'poblacionorigen' => $poblacionorigen, 'direccionorigen' => $direccionorigen, 'telefonorigen' => $telefonoorigen, 'emailorigen' => $emailorigen, 'destinatario' => $destinatario, 'codigopostaldestino' => $codigopostaldestino, 'poblaciondestino' => $poblaciondestino, 'direcciondestino' => $direcciondestino, "telefonodestino"=>$telefonodestino, "movildestino"=>$movildestino, "emaildestino"=>$emaildestino, "fecha"=>$fecha);
                array_push($respuesta, $tempArray);
            }
           
            echo json_encode($respuesta);
            break;
        case 'load_recogida':
            $data = $_POST["data"];
            $idrecogida = $data["recogida"];
            $respuesta = array();
    
            //comprobamos si es recogida o envio.
            
            $sql = "SELECT idrecogida, referencia, remitente, codigopostalorigen, poblacionorigen, direccionorigen, telefonoorigen, emailorigen, destinatario, codigopostaldestino, poblaciondestino, direcciondestino, telefonodestino, movildestino, emaildestino, fecha FROM recogidas WHERE idrecogida = ? order by idrecogida limit 1";
            
            
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $idrecogida);
            $sentencia->execute();
            $sentencia->bind_result($idrecogida, $referencia, $remitente, $codigopostalorigen, $poblacionorigen, $direccionorigen, $telefonoorigen, $emailorigen, $destinatario, $codigopostaldestino, $poblaciondestino, $direcciondestino, $telefonodestino, $movildestino, $emaildestino, $fecha);
    
            while ($sentencia->fetch()) {
                
                $tempArray = array('idrecogida' => $idrecogida, 'referencia' => $referencia, 'remitente' => $remitente, 'codigopostalorigen' => $codigopostalorigen, 'poblacionorigen' => $poblacionorigen, 'direccionorigen' => $direccionorigen, 'telefonorigen' => $telefonoorigen, 'emailorigen' => $emailorigen, 'destinatario' => $destinatario, 'codigopostaldestino' => $codigopostaldestino, 'poblaciondestino' => $poblaciondestino, 'direcciondestino' => $direcciondestino, "telefonodestino"=>$telefonodestino, "movildestino"=>$movildestino, "emaildestino"=>$emaildestino, "fecha"=>$fecha);
                array_push($respuesta, $tempArray);
            }
            
            echo json_encode($respuesta);
            break;
    case 'save_new_message':
        /**
        @date: 2022-07-18
        @description: Guardamos el mensaje del cliente en la bbdd
        @param: POST [data][albaran] -> serviciocompleto, POST [data][texto] -> texto del chat, POST [data][formato] -> formato del adjunto, si procede
        @return: array asociativo: status -> OK/KO, message -> texto con mensaje de error/exito.
        @tag: chat
        @tag: gestiones
        @tag: AC-107
         */
        $data = $_POST["data"];
        $albaran = $data["albaran"];
        $tipo = $data["tipo"];

        if (isset($data["texto"])) {
            $texto = $data["texto"];
        } else {
            $texto = NULL;
        }

        if (isset($data["formato"])) {
            $formato = $data["formato"];
        } else {
            $formato = NULL;
        }
        $respuesta = array();
        


        //comprobamos si es recogida, envio o envío generado de recogida fuera de plaza.


        $serviciocompleto = "";
        $sql = "SELECT concat(r.albaran, r.subAlbaran)
        FROM recogidas r
        WHERE r.idRecogida = ?";

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $albaran);
        $sentencia->execute();
        $sentencia->bind_result($result);

        while ($sentencia->fetch()){
            $serviciocompleto= $result;
        }

        $sentencia->close();

        if ($tipo == "REC" && $serviciocompleto != ""){
            $sql = "INSERT INTO gestion_incidencias
                    (idRecogida, serviciocompleto , idUsuario, nombre, tipo, texto, formato_adjunto)
                    VALUES(?, ?, ?, ?, 'CLIENTE', ?, ?);";

            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('ssssss', $albaran, $serviciocompleto, $_SESSION["idUsuario"], $_SESSION["nombreUsuario"], $texto, $formato);
            $sentencia->execute();
            $tempArray = array("status" => "OK", "message" => "Insert correcto", "id" => $sentencia->insert_id);
            array_push($respuesta, $tempArray);
            echo json_encode($respuesta);

        }else{

            if ($tipo == "ALB") {
                $sql = "INSERT INTO gestion_incidencias
                    (serviciocompleto, idUsuario, nombre, tipo, texto, formato_adjunto)
                    VALUES(?, ?, ?, 'CLIENTE', ?, ?);";
            } else {
                $sql = "INSERT INTO gestion_incidencias
                    (idrecogida, idUsuario, nombre, tipo, texto, formato_adjunto)
                    VALUES(?, ?, ?, 'CLIENTE', ?, ?);";
            }

            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('sssss', $albaran, $_SESSION["idUsuario"], $_SESSION["nombreUsuario"], $texto, $formato);
            $sentencia->execute();
            $tempArray = array("status" => "OK", "message" => "Insert correcto", "id" => $sentencia->insert_id);
            array_push($respuesta, $tempArray);
            echo json_encode($respuesta);
                
        }

        break;
    case "save_score":
        /**
        @date: 2022-07-21
        @description: Guardamos la puntuacion asignada por el cliente
        @param: POST [data][puntuacion] -> 0-3, POST [data][id] -> id mensaje, que fue el primero de la conversacion.
        @return: array asociativo: status -> OK/KO, message -> texto con mensaje de error/exito.
        @tag: chat
        @tag: gestiones
        @tag: AC-107
         */
        $data = $_POST["data"];
        $puntuacion = $data["puntuacion"];
        $id = $data["id"];
        $respuesta = array();

        $sql = "UPDATE gestion_incidencias SET puntuacion = ? WHERE idMensaje = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $puntuacion, $id);
        $sentencia->execute();
        $tempArray = array("status" => "OK", "message" => "Update correcto correcto");
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;
    case "save_date_readed":
        /**
        @date: 2022-07-21
        @description: Guardamos los mensajes como leidos (se pone fecha de lectura)
        @param: POST [data][id] -> idmensaje afectados
        @return: array asociativo: status -> OK/KO, message -> texto con mensaje de error/exito.
        @tag: chat
        @tag: gestiones
        @tag: AC-107
         */
        $data = $_POST["data"];
        $ids = $data["ids"];
        $respuesta = array();

        $sql = "UPDATE gestion_incidencias SET fecha_lectura = NOW() WHERE idMensaje in ( ". implode(",", $ids) ." )";
        $sentencia = $link->prepare($sql);
        $sentencia->execute();
        $tempArray = array("status" => "OK", "message" => "mensajes leidos.");
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;
    case "archive_chat":
         /**
        @date: 2022-08-01
        @description: Archivamos una conversacion dada
        @param: POST [data][id] -> idmensaje afectado
        @return: array asociativo: status -> OK/KO, message -> texto con mensaje de error/exito.
        @tag: chat
        @tag: gestiones
        @tag: AC-109
         */
        $data = $_POST["data"];
        $guid = $data["albaran"];
        $tipo = $data["tipo"];
        $respuesta = array();

        if ($tipo == "REC"){
            $sql = "UPDATE gestion_incidencias SET archivado = 1 WHERE idrecogida = ? AND fecha_lectura is not null";
        }else{
            $sql = "UPDATE gestion_incidencias SET archivado = 1 WHERE serviciocompleto = ? AND fecha_lectura is not null";
        } 
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $guid);
        
        $sentencia->execute();
        $tempArray = array("status" => "OK", "message" => "mensaje archivado.");
        array_push($respuesta, $tempArray);
        echo json_encode($respuesta);
        break;
    default:
        /**
        @date: 2022-07-18
        @description: Guardamosun adjunto en la base de datos
        @param: POST[data][albaran] -> serviciocomplte/idrecogida, POST [data][tipo] -> ALB/REC, POST [data][id] -> idMensaje
        @return: NULL
        @tag: chat
        @tag: gestiones
        @tag: AC-107
         */
        $data = json_decode($_POST["data"]);
        if ($data->cmd == 'upload_file') {
            $albaran = $data->data->albaran;
            $tipo = $data->data->tipo;
            $id = $data->data->id;
            $image = file_get_contents($_FILES['file']['tmp_name']);

            if ($tipo == "ALB") {
                $sql = "UPDATE gestion_incidencias SET adjunto = ? WHERE idmensaje = ? AND serviciocompleto = ?";
            } else {
                $sql = "UPDATE gestion_incidencias SET adjunto = ? WHERE idmensaje = ? AND idrecogida = ?";
            }
           
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('sss', $image, $id, $albaran);
            $sentencia->execute();
            $sentencia->close();
        }

        break;
}