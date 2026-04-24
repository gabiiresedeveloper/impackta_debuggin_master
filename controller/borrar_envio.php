<?php

header('Content-Type: text/html; charset=utf-8');

include('../connect.php');

$respuesta = array();
$devuelve = false;
$mensaje = '';


//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_GET["uid"]) && isset($_GET["id_order"]))
{
    $uid = $_GET["uid"];
    $id_order = $_GET["id_order"];


    if (empty($uid) || empty($id_order))
    {
        $mensaje = 'Faltan datos obligatorio para borrar el envío';
    } else
    {
        //COMPRUEBO QUE EL UID SEA EL CORRECTO
        $sql = "SELECT idCliente  
        FROM clientes 
        WHERE uidasmgls = ? OR `526uidasmgsl` = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $uid, $uid);
        $sentencia->execute();

        $sentencia->bind_result($idCliente);


        if ($sentencia->fetch())
        {
            $sentencia->close();


            //COMPRUEBO SI EL ALBARAN ES DE ESE CLIENTE Y SI ESTA TRANSMITIDO
            $sql = "SELECT a.serviciocompleto, a.transmitido, a.paisdestino, DATEDIFF(a.fecha, now()), mar.guid   
            FROM albaranes a 
            JOIN albaranes_ecommerce ap ON ap.serviciocompleto=a.serviciocompleto
            JOIN matchingalbruta mar ON mar.albmyimpackta=a.serviciocompleto 
            WHERE ap.idEcommerce = ? AND a.idCliente = ? AND a.ruta='6' 
            GROUP by a.serviciocompleto";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('ss', $id_order, $idCliente);
            $sentencia->execute();

            $sentencia->bind_result($serviciocompleto, $transmitido, $pais_destino, $dias, $guid);


            if ($sentencia->fetch())
            {
                $sentencia->close();
                

                if($dias < 0)
                {
                    $mensaje = 'No puede borrar albaranes de dias anteriores al actual'; 
                }
                else
                {                                        
                    $internacional = 0;

                    $spain = strpos(strtolower($pais_destino), "espa");                       

                    if ($spain === false) {
                        $spain = "false";
                    }
                    else
                    {
                        $spain = "true";
                    }


                    if ($spain == "false" && strtolower($pais_destino) != "andorra")
                    {
                        $internacional = 1;
                    }


                    if($transmitido == "S" && $internacional == 0)
                    {
                        $mensaje = 'No puede borrar albaranes ya recogidos o transmitidos al proveedor de transporte'; 
                    }
                    else
                    {
                        $alb = substr($serviciocompleto, 0, 7);
                        $subalb = substr($serviciocompleto, 7, 3);

                        if($internacional == 0)
                        {                                                                
                            $return = 0;                            
                        }
                        else
                        {
                            $return = -1; 

                            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                            $XML = '<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:asm="http://www.asmred.com/">
                                    <soap:Header/>
                                        <soap:Body>
                                            <asm:Anula>
                                                <asm:docIn>
                                                    <Servicios uidcliente="' . $uid . '">
                                                        <Envio referencia="' . $guid . '" />
                                                    </Servicios>
                                                </asm:docIn>
                                            </asm:Anula>
                                        </soap:Body>
                                    </soap:Envelope>';
                            $ch = curl_init();

                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                            curl_setopt($ch, CURLOPT_HEADER, FALSE);
                            curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
                            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
                            curl_setopt($ch, CURLOPT_URL, $URL);
                            curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
                            curl_setopt($ch, CURLOPT_HTTPHEADER, Array("Content-Type: text/xml; charset=UTF-8"));


                            $postResult = curl_exec($ch);
                            curl_close($ch);


                            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                            $arr = $xml->xpath("//asm:AnulaResponse/asm:AnulaResult");
                            $ret = $arr[0]->xpath("//Servicios/Envio/Resultado/@return");

                            $return = $ret[0];                                
                        }





                        if($return == 0)
                        {
                            $sql = "SELECT t.idTrafico, t.fijo, 
                            (SELECT COUNT(*) FROM traficolineas tli WHERE tli.idTrafico=t.idTrafico) as albaranes 
                            FROM trafico t 
                            JOIN traficolineas tl ON t.idTrafico=tl.idTrafico 
                            WHERE tl.albaran = ? AND tl.subAlbaran = ?";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('ss', $alb, $subalb);
                            $sentencia->execute();

                            $sentencia->bind_result($idTrafico, $fijo, $albaranes);


                            if ($sentencia->fetch())
                            {
                               $sentencia->close(); 

                               if($fijo == "N" && $albaranes == 1 )
                               {
                                    $sql = "UPDATE trafico SET estado='Anulado', fechaModificacion=CURRENT_TIMESTAMP() WHERE idTrafico = ?";
                                    $sentencia = $link->prepare($sql);
                                    $sentencia->bind_param('s', $idTrafico);
                                    $sentencia->execute();
                                    $sentencia->close(); 
                               }                                                                      
                            }


                            $sql = "DELETE FROM traficolineas WHERE albaran = ? AND subAlbaran = ?";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('ss', $alb, $subalb);
                            $sentencia->execute();
                            $sentencia->close(); 



                            $sql = "UPDATE albaranes SET anulado='1', fechaAnulado=CURRENT_TIMESTAMP, usuarioAnulado='ECOMMERCE' WHERE albaran = ? AND subAlbaran = ?";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('ss', $alb, $subalb);
                            $sentencia->execute();
                            $sentencia->close(); 



                            $sql = "DELETE FROM albaranes_ecommerce WHERE serviciocompleto = ?";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('s', $serviciocompleto);
                            $sentencia->execute();
                            $sentencia->close(); 


                            $devuelve = true;
                        }
                        else 
                        {
                            $mensaje = 'No tiene permisos para borrar el albarán'; 
                        }                                                        
                    }
                }                                
            } else
            {
                $sentencia->close();

                //PRFP-27
                //miramos si existe el pedido en recogidasecommerce

                //COMPRUEBO SI EL ALBARAN ES DE ESE CLIENTE Y SI ESTA TRANSMITIDO
                $sql = "SELECT 
                            re.idrecogida 
                        from recogidas_ecommerce re 
                        where re.idEcommerce = ?
                        and re.idrecogida in (select rs.idrecogida from recogidasseguimiento rs where rs.idRecogida = re.idRecogida and rs.estado='R5') 
                        and re.idrecogida not in (select rs.idrecogida from recogidasseguimiento rs where rs.idRecogida = re.idRecogida and rs.estado='R4')";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('s', $id_order);
                $sentencia->execute();

                $sentencia->bind_result($idRecogida);

                if ($sentencia->fetch())
                {
                    $sentencia->close();
                    //no se puede borrar.
                    if($idRecogida == ""){
                        $mensaje = 'El pedido actual se encuentra en un estado no anulable.';
                    }else{
                        //se puede hacer.
                        $devuelve = true;

                        //borramos la linea de recogidasecommerce
                        $sql = "DELETE FROM recogidas_ecommerce WHERE idrecogida = ?";
                        $sentencia = $link->prepare($sql);
                        $sentencia->bind_param('s', $idRecogida);
                        $sentencia->execute();
                        $sentencia->close();
                    }
                }else{
                    $sentencia->close();
                    $mensaje = 'El pedido actual se encuentra en un estado no anulable.';
                }
            }
        } else
        {
            $sentencia->close();
            $mensaje = 'El UID del cliente indicado es incorrecto';
        }
    }
} else
{
    $mensaje = 'Faltan datos obligatorio para poder borrar el envío';
}






array_push($respuesta, $devuelve);
array_push($respuesta, $mensaje);

echo json_encode($respuesta);
?>