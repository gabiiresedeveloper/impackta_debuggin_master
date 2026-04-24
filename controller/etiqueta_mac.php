<?php
include('../connect.php');


//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_GET["uid"]) && isset($_GET["id_order"]))
{
    $uid = $_GET["uid"];
    $id_order = $_GET["id_order"];
    
    
    if(!empty($uid) && !empty($id_order))
    {
        
        $orders = explode(";", $id_order);
        
                
        
        for ($b = 0; $b <= count($orders) - 1; $b++)    
        {
                        
            //COMPRUEBO QUE EL UID SEA EL CORRECTO
            $sql = "SELECT ap.serviciocompleto, c.idCliente   
            FROM clientes c 
            JOIN albaranes_ecommerce ap ON ap.idCliente=c.idCliente 
            WHERE (c.uidasmgls = ? OR c.`526uidasmgsl` = ?) AND ap.idEcommerce = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('sss', $uid, $uid, $orders[$b]);
            $sentencia->execute();

            $sentencia->bind_result($serviciocompleto, $idCliente);


            if ($sentencia->fetch())
            {
                $sentencia->close();

                $alb = substr($serviciocompleto, 0, 7);
                $subalb = substr($serviciocompleto, 7, 3);

                $sql = "SELECT a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, 
                a.poblacionDestino, a.servicio, a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, 
                a.telefonoDestino, a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.aCargo, a.aOrigen, a.idProvincia, a.paisDestino, velocidad_ruta(a.serviciocompleto), tipo 
                FROM albaranes a  
                JOIN agencias ag ON a.aDestino=ag.idAgencia 
                WHERE a.albaran = ? AND a.subAlbaran = ? AND a.idCliente = ?";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('sss', $alb, $subalb, $idCliente);
                $sentencia->execute();

                $sentencia->bind_result($remitente, $direccionOrigen, $poblacionOrigen, $observaciones, $referencia, $destinatario, $direccionDestino, $poblacionDestino, 
                $servicio, $aDestino, $codigoPostalDestino, $sabado, $retorno, $fechaAlbaran, $portes, $importePortes, $rembolso, $bultos, $peso, $aDestinoNombre, 
                $telefonoDestino, $codigoPostalOrigen, $telefonoOrigen, $albaranCliente, $aCargo, $aOrigen, $idProvincia, $paisDestino, $velocidad_ruta, $tipo);

                if ($sentencia->fetch())
                {
                    $sentencia->close();

                    $dia = substr($fechaAlbaran, 8, 2);
                    $mes = substr($fechaAlbaran, 5, 2);
                    $ano = substr($fechaAlbaran, 2, 2);
                    $fechaAlbaran = $dia . "/" . $mes . "/" . $ano;
                    

                    if ($tipo == "Y" || strtolower($paisDestino) == 'portugal')
                    {
                        //INTERNACIONAL                    
                        $tipo_etiqueta = "EPL";


                        $sql = "SELECT guid FROM matchingalbruta  WHERE albmyimpackta = ?";
                        $sentencia = $link->prepare($sql);
                        $sentencia->bind_param('s', $serviciocompleto);
                        $sentencia->execute();

                        $sentencia->bind_result($guid);


                        if ($sentencia->fetch())
                        {
                            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                            $XML = '<?xml version="1.0" encoding="utf-8"?>
                            <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                            <soap12:Body>
                            <EtiquetaEnvio xmlns="http://www.asmred.com/">
                            <codigo>' . $guid . '</codigo>
                            <tipoEtiqueta>' . $tipo_etiqueta . '</tipoEtiqueta>
                            </EtiquetaEnvio>
                            </soap12:Body>
                            </soap12:Envelope>';

                            //var_dump($XML);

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
                            //var_dump($postResult);

                            $result = strpos($postResult, '<base64Binary>');
                            //var_dump($result);


                            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');
                            $arr = $xml->xpath("//asm:EtiquetaEnvioResponse/asm:EtiquetaEnvioResult/asm:base64Binary");

                           
                            echo base64_decode($arr[0]);
                        }

                    } else
                    {                    
                        //NACIONAL
                        $sql = "SELECT nombre FROM provincias WHERE idprovincia = ?";
                        $sentencia = $link->prepare($sql);
                        $sentencia->bind_param('s', $idProvincia);
                        $sentencia->execute();

                        $sentencia->bind_result($nombreProvincia);

                        if ($sentencia->fetch())
                        {
                            $sentencia->close();

                            $sql = "SELECT mapeo, siglas, siglas2 FROM rutasservicios WHERE idServicio = ? AND idRuta='6'";
                            $sentencia = $link->prepare($sql);
                            $sentencia->bind_param('s', $servicio);
                            $sentencia->execute();

                            $sentencia->bind_result($servicio, $nomServ, $nomHorario);

                            if ($sentencia->fetch())
                            {
                                $sentencia->close();

                                $sql = "SELECT albruta, bulto FROM matchingalbruta WHERE albmyimpackta = ?";
                                $sentencia = $link->prepare($sql);
                                $sentencia->bind_param('s', $serviciocompleto);
                                $sentencia->execute();

                                $sentencia->bind_result($albruta, $bulto);


                                while ($sentencia->fetch())
                                {
                                    $texto = '^XA^BY3' . '\r\n';
                                    $texto .= '^CI28' . '\r\n';
                                    $texto .='^LL900' . '\r\n';
                                    $texto .= "^FO50,20^GFA,1575,1575,21,,::::::::L07FFEY0IFC,K0LF8001JFO0LF8,J03LFE001JFN03LFE,I01NF001JFN0NF,I07NF001JFM01NF,I0OF001JFM07NF,003OF001JFM0OF,007OF001JFM0OF,00PF001JFL01OF,01PF001JFL03OF,03PF001JFL03OF,07PF001JFL07OF,:0QF001JFL07OF,1LF807FF001JFL0JFE001FF,1KFCI03F001JFL0JFCJ0F,3KFK03001JFL0JF8,3JFCN01JFL0JF8,3JF8N01JFL0JFE,7JF8N01JFL0KFC,7JFO01JFL0LFC,7JFO01JFL0MFC,7IFEO01JFL0NF8,JFEO01JFL07MFE,JFEO01JFL07NF,JFCO01JFL07NF8,JFC01LF81JFL03NFC,JFC03LF81JFL03NFE,JFC03LF81JFL01OF,JFC03LF81JFM0OF8,JFC03LF81JFM07NF8,JFC03LF81JFM03NF8,JFE03LF81JFN0NFC,JFE03LF81JFN03MFC,JFE03LF81JFO07LFC,JFE03LF81JFP0LFC,7JF03LF81JFQ07JFC,7JF03LF81JFR0JFC003C,7JF8I0JF81JFR07IFC01FF,7JFC001JF81JFL06K07IFC03FFC,3KF003JF81JFL07EJ0JFC07FFE,3LF1KF81NFE07FF803JFC0JF,1RF81NFE07OFC1JF,1RF81NFE07OF81JF80RF81NFE07OF81JF80RF81NFE07OF01JF807QF81NFE07OF01JF803QF81NFE07NFE01JF801NFBFF81NFE07NFE01JF800NFBFF81NFE07NFC01JF8007MF3FF81NFE07NF801JF,003LFE3FF81NFE07MFEI0JF,001LF83FF81NFE07MFCI07FFE,I07KF03FF81NFE07MFJ03FFC,J0JF803FF81NFE00LF8J01FF,J01FFCY03IF8L07C,,:::::::::^FS". "\r\n";
                                    $texto .='^FO600,50^AUN,50,50^FD'.  $velocidad_ruta .'^FS' . '\r\n';
                                    $texto .='^FO200,100^GB775,0,2,B,3^FS' . '\r\n';

                                    $texto .='^FO170,125^AQB,1,1^FDDESTINATARIO^FS' . '\r\n';
                                    $texto .='^FO200,100^ARN,1,1^FD' . $destinatario . '^FS' . '\r\n';
                                    $texto .='^FO200,130^ARN,1,1^FD' . substr($direccionDestino, 0, 43) . '^FS' . '\r\n';
                                    $texto .='^FO200,160^ARN,1,1^FD' . substr($direccionDestino, 43, strlen($direccionDestino)) . '^FS' . '\r\n';
                                    $texto .='^FO200,190^ARN,1,1^FD' . $codigoPostalDestino . ' ' . $poblacionDestino . '^FS' . '\r\n';
                                    $texto .='^FO200,220^ARN,1,1^FD' . $nombreProvincia . '^FS' . '\r\n';
                                    $texto .='^FO600,220^ARN,1,1^FD' . $telefonoDestino . '^FS' . '\r\n';

                                    $texto .='^FO10,160^ARN,1,1^FD  ' . $fechaAlbaran . '^FS' . '\r\n';
                                    $texto .='^FO300,260^GB775,0,2,B,3^FS' . '\r\n';

                                    $texto .='^FO270,265^AQB,1,1^FDREMITENTE^FS' . '\r\n';
                                    $texto .='^FO300,270^APN,1,1^FD' . $remitente . '^FS' . '\r\n';
                                    $texto .='^FO300,290^APN,1,1^FD' . $direccionOrigen . '^FS' . '\r\n';
                                    $texto .='^FO300,310^APN,1,1^FD' . $codigoPostalOrigen . ' ' . $poblacionOrigen . '^FS' . '\r\n';
                                    $texto .='^FO600,350^APN,1,1^FD6505(739/' . $idCliente . ')^FS' . '\r\n';
                                    $texto .='^FO300,380^GB775,0,2,B,3^FS' . '\r\n';

                                    $texto .='^FO270,390^AQB,1,1^FDOBSERVACIONES^FS' . '\r\n';
                                    $texto .='^FO300,400^ARN,1,1^FD' . substr($observaciones, 0, 33) . '^FS' . '\r\n';
                                    $texto .='^FO300,430^ARN,1,1^FD' . substr($observaciones, 33, 33) . '^FS' . '\r\n';
                                    $texto .='^FO300,460^ARN,1,1^FD' . substr($observaciones, 66, 34) . '^FS' . '\r\n';    

                                    if ($rembolso > 0)
                                    {
                                        $texto .='^FO300,500^ATN,10,10^FDREEMBOLSO^FS' . '\r\n';
                                    }


                                    $texto .='^FO300,540^GB775,0,2,B,3^FS' . '\r\n';
                                    $texto .='^FO300,545^ATN,10,10^FD' . $nomServ . '^FS' . '\r\n';

                                    if ($portes == 'D')
                                    {
                                        $texto .='^FO600,545^ATN,10,10^FDP.DEBIDOS^FS' . '\r\n';
                                    }


                                    $texto .='^FO300,580^ATN,10,10^FD' . $nomHorario . '^FS' . '\r\n';
                                    $texto .='^FO300,600^AVN,200,200^FD' . $aDestino . '^FS' . '\r\n';
                                    $texto .='^FO300,780^AUN,50,50^FD' . $aDestinoNombre . '^FS' . '\r\n';
                                    $texto .='^FO300,840^AUN,50,50^FD' . $codigoPostalDestino . '^FS' . '\r\n';
                                    $texto .='^FO600,840^AUN,50,50^FD' . $bulto . '/' . $bultos . '^FS' . '\r\n';
                                    $texto .='^FO300,890^GB775,0,2,B,3^FS' . '\r\n';

                                    $albruta = substr($albruta, 0, 17);
                                    $texto .= "^BY4,2,20^FO10,310^B2B,200,Y,N,Y^FD" . $albruta . "^FS" . "\r\n";
                                    
                                    $texto .='^FO10,905^ADN,1,1^FD  Alb.Cli.^FS' . '\r\n';
                                    $texto .='^FO130,895^ASN,1,1^FD' . $alb . $subalb . '^FS' . '\r\n';
                                    $texto .='^FO10,945^ADN,1,1^FD  Ref.Cli. ^FS' . '\r\n';
                                    $texto .='^FO130,935^ASN,1,1^FD' . $referencia . '^FS' . '\r\n';
                                    $texto .='^^FT40,1100^BY3^A0N,100,30 ^BC,90,N,N,N,A^FD' . $referencia . '^FS' . '\r\n';
                                    $texto .='^XZ' . '\r\n';

                                    
                                    
                                    if(count($orders) == 1)
                                    {
                                        echo json_encode($texto);
                                    }
                                    else
                                    {
                                        echo $texto;
                                    }
                                    
                                    
                                    
                                }     

                                $sentencia->close();
                            }
                            else
                            {
                                $sentencia->close();
                                echo "No se ha encontrado el tipo de servicio";
                            }


                        } else
                        {
                            $sentencia->close();
                            echo "No se ha encontrado la provincia";
                        }
                    }
                }
            } else
            {
                $sentencia->close();
                echo "UID incorrecto";
            }
        }       
    }
    else
    {
        $sentencia->close();
        echo "Faltan datos";
    }
} else
{
    $mensaje = 'Faltan datos obligatorio para poder realizar el envío';
}
?>