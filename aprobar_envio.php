<?php
include('connect.php');

if (!isset($_GET["albaran"]) || !isset($_GET["idUsuario"]) || !isset($_GET["idCliente"])) {
    header("Location: https://impackta.com");
}
require('mailing/MailinV3.php');

$albaran = $_GET["albaran"];
$idUsuario = $_GET["idUsuario"];
$idClienteMd5 = $_GET["idCliente"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="css/styles.css?ver=<?php echo rand(); ?>">
            <style>
                #encabezado{
                    background:#00C0F3;
                    padding-left:20px;
                    padding-top:10px;
                    padding-bottom:10px;
                }

                #central{
                    padding:10px;
                    position:fixed;
                    background:#f1f1f1;
                    width:300px;
                    top:50%;
                    left:50%;
                    margin-left:-160px;
                    margin-top:-100px;
                    font-size: 24px;
                    padding-bottom: 20px;
                }
            </style>
    </head>
    <body>
        <div id="encabezado">
            <img src="img/logo.png" width="148" height="30" style="cursor:pointer" onclick="window.open('https://www.impackta.com');"/>
        </div>
        <?php
        $idTrafico = 0;
        //COMPRUEBO SI EL CODIGO DE USUARIO PERTENECE AL CLIENTE ENVIADO POR MD4
        $consulta = "SELECT idCliente FROM clientesusuarios WHERE idUsuario='" . $idUsuario . "'";

        $resultDir = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_row($resultDir)) {
            $idCliente = md5($pos[0]);
            $iddCliente = $pos[0];
            if ($idClienteMd5 == $idCliente) {
                //COMPRUEBO SI EL PEDIDO YA HA SIDO DENEGADO O APROBADO
                $consulta2 = "SELECT anulado, servicio FROM albaranes WHERE inactivo='0' AND serviciocompleto='$albaran'";
                $resultDir2 = mysqli_query($link, $consulta2);
                if ($pos2 = mysqli_fetch_row($resultDir2)) {
                    if ($pos2[0] == "0") {
                        ?>           
                        <div id="central">
                            <div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>
                            <div style="margin-top:20px; text-align:center;">El envío <?php echo $albaran; ?> ya ha sido aprobado anteriomente</div>
                        </div>
                        <?php
                    } else {
                        ?>           
                        <div id="central">
                            <div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>
                            <div style="margin-top:20px; text-align:center;">El envío <?php echo $albaran; ?> ya ha sido denegado anteriomente</div>
                        </div>
                        <?php
                    }
                } else {
                    $servicio = $pos2[1];
                    $fechaBD = date("Y/m/d");
                    //cogemos la direccion de origen.
                    $consulta3 = "SELECT iddireccionhabitual FROM direccioneshabitualesorigen WHERE idcliente='$iddCliente' and predeterminado='1' limit 1";
                    $resultDir33 = mysqli_query($link, $consulta3);
                    if ($pos333 = mysqli_fetch_row($resultDir33)) {
                        $idOrigen = $pos[0];
                    }

                    $consulta3 = "SELECT serviciocompleto FROM albaranes WHERE inactivo='1' and anulado='0' AND serviciocompleto='$albaran'";
                    $resultDir3 = mysqli_query($link, $consulta3);
                    if ($pos3 = mysqli_fetch_row($resultDir3)) {
                        $consulta5 = "UPDATE albaranes SET inactivo='0' WHERE serviciocompleto='$albaran'";
                        $resultDir5 = mysqli_query($link, $consulta5);

                        //generacion del trafico
                        $consulta = "SELECT idTrafico FROM trafico WHERE idCliente='$iddCliente' AND fecha='$fechaBD' AND (estado='Sin Asignar' OR estado='Asignado') AND idOrigen='$idOrigen' AND idTraficoTipo=(SELECT idTraficoTipo FROM servicios WHERE idServicio='$servicio')";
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

                        //COMPRUEBO SI EL CLIENTE TIENE ACTIVO LA ALERTA DE APROBACIONES
                        $consulta4 = "SELECT idUsuario, codigo, nombre, avisoEnviosPendientesEmail FROM clientesusuarios WHERE avisoEnviosPendientes='1' AND idUsuario='$idUsuario'";
                        $result4 = mysqli_query($link, $consulta4);
                        if ($pos4 = mysqli_fetch_array($result4)) {
                            $email = $pos4[1];
                            $nombreUsuario = $pos4[2];
                            $textoPlano = "Te informamos que tu envío " . $albaran . " bloqueado por el tipo de servicio, ha sido aprobado por el administrador.<br/>";
                            $textoPlano = $textoPlano . "Gracias";

                            $consulta5 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Envíos', 'Envío aprobado', '$textoPlano', '$idUsuario')";
                            $result5 = mysqli_query($link, $consulta5);
                            //SI TIENE LA ALERTA ACTIVA POR EMAIL LO MANDO
                            if ($pos4[3] == "1") {
                                $mailin = new Mailin();
                                $data = array("to" => array($email => $nombreUsuario),
                                    "from" => array("informacion@impackta.net", "Impackta envio aprobado"),
                                    "subject" =>"Envio aprobado",
                                    "text" => "Hola $nombreUsuario<br/>" . $textoPlano,
                                    "html" => "Hola $nombreUsuario<br/>" . $textoPlano,
                                    "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "Envio aprobado"),
                                );
                                $mailin->send_email($data);
                            }
                        }
                        ?>
                        <div id="central">
                            <div style="width:100%; text-align:center;"><img src="img/spam_no.png" width="71" height="66" /></div>
                            <div style="margin-top:20px; text-align:center;">El envío <?php echo $albaran; ?> ha sido aprobado correctamente</div>
                        </div>
                        <?php
                    } else {
                        ?>   
                        <div id="central">
                            <div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>
                            <div style="margin-top:20px; text-align:center;">El envío  <?php echo $albaran; ?> ha sido eliminado antes de ser revisado por un administrador</div>
                        </div>
                        <?php
                    }
                }
            } else {
                ?>   
                <div id="central">
                    <div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>
                    <div style="margin-top:20px; text-align:center;">Los datos facilitados para aprobar el envío son incorrectos</div>
                </div>
                <?php
            }
        } else {
            ?>   
            <div id="central">
                <div style="width:100%; text-align:center;"><img src="img/spam_si.png" width="71" height="65" /></div>
                <div style="margin-top:20px; text-align:center;">Los datos facilitados para aprobar el envio son incorrectos</div>
            </div>
            <?php
        }
        ?>
    </body>
</html>