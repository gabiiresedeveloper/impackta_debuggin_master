<?php
include('../connect.php');

$respuesta = array();
$devuelve = false;
$mensaje = '';


//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_POST["uid"]) && isset($_POST["id_order"]) && isset($_POST["referencia"]) && isset($_POST["destinatario"]) && isset($_POST["direccion"]) && isset($_POST["cp"]) && isset($_POST["poblacion"]) && isset($_POST["telefono"]) && isset($_POST["movil"]) && isset($_POST["email"]) && isset($_POST["pais"]) && isset($_POST["retorno"]) && isset($_POST["reembolso"]) && isset($_POST["servicio"]) && isset($_POST["observaciones"]) && isset($_POST["followup_email"]) && isset($_POST["followup_sms"])) {    $uid = $_POST["uid"];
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
    $observaciones = $_POST["observaciones"];
    $servicio = $_POST["servicio"];

    $followup_email = $_POST["followup_email"];
    $followup_sms = $_POST["followup_sms"];

    $pedido = json_decode($_POST["pedido"], true);
    $idTienda = $_POST["idTienda"];



    if ($retorno == "true") {
        $retorno = "S";
    }





    if ($followup_email == "true") {
        $followup_email = "1";
    } else {
        $followup_email = "0";
    }


    if ($followup_sms == "true") {
        $followup_sms = "1";
    } else {
        $followup_sms = "0";
    }


    if (empty($uid) || empty($id_order) || empty($destinatario) || empty($direccion_destino) || empty($cp_destino) || empty($poblacion_destino) || empty($iso_pais)) {
        $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
    } else {
        if ($servicio == "010" || $servicio == "014" || $servicio == "019" || $servicio == "48C" || $servicio == "3400") {

            //COMPRUEBO QUE EL UID SEA EL CORRECTO
            $sql = "SELECT idCliente, idEmpresa  
            FROM clientes 
            WHERE uidasmgls = ? OR `526uidasmgsl` = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('ss', $uid, $uid);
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
                        if ($servicio != "48C" && $servicio != "3400") {
                            $mensaje = 'Servicio no valido para el pais de destino ' . $pais_destino;
                        } else {
                            $servicio = "48P";
                            $internacional = 1;


                            $porciones = explode("-", $cp_destino);
                            $cp_destino = $porciones[0];
                        }
                    } else if (strtolower($iso_pais) == "ad") {
                        if ($servicio != "019" && $servicio != "48C") {
                            $mensaje = 'Servicio no valido para el pais de destino ' . $pais_destino;
                        }
                    } else if (strtolower($iso_pais) == "es") {
                        if ($servicio != "010" && $servicio != "014" && $servicio != "019" && $servicio != "48C") {
                            $mensaje = 'Servicio no valido para el pais de destino ' . $pais_destino;
                        }
                    } else {
                        if ($servicio != "3400") {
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

                            //COMPRUEBO SI EN IMPACKTA YA EXISTE UNA SALIDA
                            $sql = "SELECT idLogisticaSalida FROM logisticasalidas WHERE idTienda = ?  AND idEcommerce = ?";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('ss', $idTienda, $id_order);
                            $sentencia->execute();

                            $sentencia->bind_result($idSal);


                            if ($sentencia->fetch()) {
                                $sentencia->close();

                                $mensaje = 'Ya ha generado una salida de logística para el pedido ' . $referencia;
                            } else {
                                $sentencia->close();

                                
                                //VUELVO A COMPROBAR SI TIENE STOCK EN TODOS LOS ARTICULOS DEL PEDIDO
                                for($i=0;$i<count($pedido);$i++)
                                {
                                    $identificadorBulto = $pedido[$i][0];
                                    $unidades = $pedido[$i][6];


                                    $sql = "SELECT
                                    (COUNT(*) -
                                    (
                                    SELECT IFNULL((
                                                    SELECT SUM(lsl.cantidad)
                                                    FROM logisticasalidaslineas lsl
                                                        JOIN logisticasalidas ls ON
                                                            ls.idLogisticaSalida =
                                                            lsl.idLogisticaSalida
                                                    WHERE ls.estado <> 'Denegado' AND
                                                            lsl.identificadorBulto =
                                                            lel.identificadorBulto
                                            ), 0)
                                    )) as stock 
                                    FROM logisticaentradaslineas lel 
                                    JOIN logisticamateriales lm ON lel.identificadorBulto = lm.identificadorBulto         
                                    WHERE lel.fechaEntrada is not NULL AND lel.idLogisticaSalida is NULL AND lm.estado='A' AND lm.identificadorBulto = ?
                                    GROUP BY lm.identificadorBulto";

                                    $sentencia = $link->prepare($sql);
                                    $sentencia->bind_param('s', $identificadorBulto);
                                    $sentencia->execute();

                                    $sentencia->bind_result($stock);


                                    if ($sentencia->fetch()) {
                                        $sentencia->close();

                                        if($stock < $unidades)
                                        {
                                            $mensaje = 'No hay stock suficiente para realizar la salida del almacen';    
                                        }
                                    }       
                                    else
                                    {
                                        $sentencia->close();
                                        $mensaje = 'No se ha podido comprobar el stock correctamente';
                                    }

                                }


                                if (empty($mensaje)) {

                                    $devuelve = true;
                                    $estado = "PENDIENTE";

                                    $sql = "INSERT INTO logisticasalidas(idCliente, usuario, referencia, destinatario, codigoPostal, poblacion, direccion, observaciones, telefono, 
                                    movil, email, idUsuario, fechaEstado, servicio, estado, idEcommerce, idTienda, followup, avisoSMS) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP(), ?, ?, ?, ?, ?, ?)";

                                    $sentencia = $link->prepare($sql);
                                    $sentencia->bind_param("ssssssssssssssssss", $_SESSION["idCliente"], $_SESSION["nombreUsuario"], $referencia, $destinatario, $cp_destino, $poblacion_destino, $direccion_destino, $observaciones, $telefono_destino, $movil_destino, $email_destino, $_SESSION["idUsuario"], $servicio, $estado, $id_order, $idTienda, $followup_email, $followup_sms);
                                    $sentencia->execute();
                                    $sentencia->close();




                                    $sql = "SELECT idLogisticaSalida FROM logisticasalidas WHERE idCliente = ? AND idUsuario = ? ORDER BY idLogisticaSalida DESC LIMIT 1";
                                    $sentencia = $link->prepare($sql);
                                    $sentencia->bind_param('ss', $_SESSION["idCliente"], $_SESSION["idUsuario"]);
                                    $sentencia->execute();

                                    $sentencia->bind_result($idLogisticaSalida);


                                    if ($sentencia->fetch()) {
                                        $sentencia->close();


                                        $sql = "INSERT INTO logisticasalidasseguimiento(idLogisticaSalida, estado) VALUES(?, ?)";
                                        $sentencia = $link->prepare($sql);
                                        $sentencia->bind_param("ss", $idLogisticaSalida, $estado);
                                        $sentencia->execute();
                                        $sentencia->close();


                                        for($i=0;$i<count($pedido);$i++)
                                        {
                                            $identificadorBulto = $pedido[$i][0];
                                            $unidades = $pedido[$i][6];


                                            $sql = "INSERT INTO logisticasalidaslineas(idLogisticaSalida, identificadorBulto, cantidad) VALUES(?, ?, ?)";
                                            $sentencia = $link->prepare($sql);
                                            $sentencia->bind_param("sss", $idLogisticaSalida, $identificadorBulto, $unidades);
                                            $sentencia->execute();
                                            $sentencia->close();
                                        }
                                    }
                                    else
                                    {
                                        $sentencia->close();
                                    }

                                }
                            }
                        }

                    }
                
                } else {
                    $sentencia->close();

                    $mensaje = 'No se encuentra el pais (ISO) ' . $iso_pais;
                }

            } else {
                $sentencia->close();
                $mensaje = 'El UID del cliente indicado es incorrecto';
            }

        }
        else {
            $mensaje = 'Tipo de servicio incorrecto';
        }
    }
} else {
    $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
}






array_push($respuesta, $devuelve);
array_push($respuesta, $mensaje);

echo json_encode($respuesta);