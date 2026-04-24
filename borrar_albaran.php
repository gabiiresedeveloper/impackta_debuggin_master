<?php

include('connect.php');


if ($_SESSION["idUsuario"] == false) {

    header("Location: index.php");
}





$idCliente = $_SESSION["idCliente"];

$idEmpresa = $_SESSION["idEmpresa"];

$nombreUsuario = $_SESSION["nombreUsuario"];



$albaran = $_POST["albaran"];

$cp = $_POST["cp"];



$alb = substr($albaran, 0, 7);

$subalb = substr($albaran, 7, 3);





$respuesta = array();



$borrar = true;



if (strlen($cp) == 4) {

    //$url="http://localhost/portugalFuera/bajaEnvioPortugal.php?cliente=".urlencode($idCliente)."&albaran=".urlencode($albaran)."&empresa=".$idEmpresa;



    $url = "http://" . $ip . "/portugalFuera/bajaEnvioPortugal.php?cliente=" . urlencode($idCliente) . "&albaran=" . urlencode($albaran) . "&empresa=" . $idEmpresa;



    $borrarPortugal = file_get_contents($url);





    if (trim($borrarPortugal) == "1")
        $borrar = true;
    else
        $borrar = false;
}







if ($borrar == true) {

    $nombreUsuario = str_replace("'", "''", $nombreUsuario);



    //ANULO EL ALBARAN

    $borrarAlbaran = "UPDATE albaranes SET anulado='1', fechaAnulado=CURRENT_TIMESTAMP, usuarioAnulado='$nombreUsuario' WHERE albaran='$alb' AND subAlbaran='$subalb'";

    $resultBorAlb = mysqli_query($link, $borrarAlbaran);



    //CAPTURO EL ID DEL TRAFICO DE ESE ALBARAN PARA COMPROBAR SI VIENE DE UNA LLAMADA FIJA

    $consulta = "SELECT tl.idTrafico, t.fijo FROM trafico t  JOIN traficolineas tl ON t.idTrafico=tl.idTrafico WHERE tl.albaran='$alb' AND tl.subAlbaran='$subalb'";

    $resultDir = mysqli_query($link, $consulta);

    if ($pos = mysqli_fetch_array($resultDir)) {

        $idTrafico = $pos[0];

        $fijo = $pos[1];



        //ELIMINO EL ALBARAN EN EL TRAFICO LINEAS

        $borrarAlbaran = "DELETE FROM traficolineas WHERE albaran='$alb' AND subAlbaran='$subalb'";

        $resultBorAlb = mysqli_query($link, $borrarAlbaran);



        //CUENTO LOS ALBARAN QUE HAY EN ESA LLAMADA SI EL SERVICIO NO ES FIJO

        if ($fijo == "N") {

            $consulta = "SELECT COUNT(*) FROM traficolineas WHERE idTrafico='$idTrafico'";

            $resultDir = mysqli_query($link, $consulta);

            if ($pos = mysqli_fetch_array($resultDir)) {

                $numLineas = $pos[0];
            }



            //SINO QUEDA NINGUNO ANULO LA LLAMADA Y VUELVO A MOSTRARLE LA ALERTA DE QUE INDIQUE EL HORARIO DE RECOGIDA SI NO TIENE RECOGIDA FIJA

            if ($numLineas == 0) {

                $actualizarWidget = "UPDATE trafico SET estado='Anulado', fechaModificacion=CURRENT_TIMESTAMP() WHERE idTrafico='$idTrafico'";

                $result = mysqli_query($link, $actualizarWidget);



                if ($idEmpresa == "SAB") {

                    $destinatario = "801sabino@tourlineexpress.com,801attcliente@tourlineexpress.com,801attcliente2@tourlineexpress.com";

                    $asunto = "Llamada anulada";

                    $cuerpo = 'El cliente: ' . $idCliente . " ha anulado la llamada";



                    //para el envío en formato HTML 

                    $headers = "MIME-Version: 1.0\r\n";

                    $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";



                    //dirección del remitente 

                    $headers .= "From: Impackta <info@impackta.com>\r\n";



                    mail($destinatario, $asunto, $cuerpo, $headers);
                }
            }
        }
    }
}



array_push($respuesta, $borrar);





echo json_encode($respuesta);
?>