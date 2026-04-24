<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$nombreUsuario = $_SESSION["nombreUsuario"];
$codigoUsuario = $_SESSION["codigo"];

$idUsuario = $_SESSION["idUsuario"];



$destinatarios = json_decode($_POST["destinatarios"], true);

$servicio = $_POST["servicio"];
$observaciones = $_POST["observaciones"];
$referencia = $_POST["referencia"];
$fecha = $_POST["fecha"];


$observaciones_pedido = $_POST["observaciones_pedido"];
$hora_desde = $_POST["hora_desde"];
$minuto_desde = $_POST["minuto_desde"];
$hora_hasta = $_POST["hora_hasta"];
$minuto_hasta = $_POST["minuto_hasta"];

$departamento = $_POST["departamento"];
$followup = $_POST["followup"];


if ($followup == "true")
{
    $followup = "1";
} else
{
    $followup = "0";
}



if (strlen($hora_desde) == 1)
    $hora_desde = "0" . $hora_desde;

if (strlen($minuto_desde) == 1)
    $minuto_desde = "0" . $minuto_desde;

if (strlen($hora_hasta) == 1)
    $hora_hasta = "0" . $hora_hasta;

if (strlen($minuto_hasta) == 1)
    $minuto_hasta = "0" . $minuto_hasta;


$horaDesde = $hora_desde . ":" . $minuto_desde;
$horaHasta = $hora_hasta . ":" . $minuto_hasta;



$dia = substr($fecha, 0, 2);
$mes = substr($fecha, 3, 2);
$ano = substr($fecha, 6, 4);

$fechaEntrega = $ano . "/" . $mes . "/" . $dia;
$fecha = $ano . "/" . $mes . "/" . $dia;


$pedido = json_decode($_POST["pedido"], true);


$error = "";


$respuesta = array();


//COMPRUEBO LA HORA EN LA BBDD YA QUE LA HORA DE CORTE SON LAS 12:10 SI ES MAYOR Y EL PEDIDO ES PARA QUE SALGA HOY NO DEJARE REALIZAR EL PEDIDO
$consulta = 'SELECT DATE_FORMAT(NOW(), "%H"), DATE_FORMAT(NOW(), "%i"), DATE_FORMAT(NOW(), "%d"), DATE_FORMAT(NOW(), "%m"), DATE_FORMAT(NOW(), "%Y")';
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result))
{
    $horaActual = $pos[0];
    $minutosActual = $pos[1];

    $diaActual = $pos[2];
    $mesActual = $pos[3];
    $anoActual = $pos[4];


    if (strlen($diaActual) == 1)
        $diaActual = "0" . $diaActual;

    if (strlen($mesActual) == 1)
        $mesActual = "0" . $mesActual;


    $fechaActual = $anoActual . "/" . $mesActual . "/" . $diaActual;
    $diaSemanaActual = date('N', strtotime($fechaActual));



    //CUENTO LOS DIAS DE DIFERENCIA QUE HAY ENTRE EL ACTUAL Y EL DE ENTREGA
    $diferencia = abs((strtotime($fechaEntrega) - strtotime($fechaActual)) / 86400);



    //EL SERVICIO MEDIODIA SOLO ES PARA EL DIA ACTUAL Y NO SE PUEDE UTILIZAR EL SABADO
    if ($diferencia == 0 && $servicio != "016" && $servicio != "66S" && $diaSemanaActual != 6)
    {
        $error = $error . "Solo puede solicitar pedidos para entregar el mismo día utilizando servicios Same Day\n";
    } elseif ($diferencia == 0 && $diaSemanaActual != 6)
    {
        $error = $error . "Solo puede solicitar pedidos para entregar el mismo día de lunes a viernes\n";
    }







    //calculo EL DIA DE LA SEMANA DE LA FECHA DE ENTREGA
    $diaSemanaEntrega = date('N', strtotime($fechaEntrega));


    //ENTREGAS SABADO SOLO SERVICIO 14 HORAS
    if ($diaSemanaEntrega == 6 && $servicio != '014' & $servicio != '14S')
    {
        $error = $error . "Para pedidos con entregas el sábado debe seleccionar el servicio 14 horas\n";
    }


    //NO SE PUEDE REALIZAR ENTREGAS SABADO CON HORARIO CONCERTADO
    if ($diaSemanaEntrega == 6 && $horaDesde != ":")
    {
        $error = $error . "No puede realizar pedidos con entrega en sábado y horario concertado\n";
    }




    //UN PEDIDO CON ENTREGA LUNES NO SE PUEDE PEDIR UN SABADO NI UN DOMINGO
    if ($diaSemanaEntrega == 1 && ($diaSemanaActual == 0 || $diaSemanaActual == 6))
    {
        $error = $error . "No puede realizar pedidos los sabados y domingos para entregar el lunes\n";
    }



    //SI EL SERVICIO ES PMD LA FECHA DE PREPARACION ES LA MISMA QUE LA DE ENTREGA
    if ($servicio != "016" && $servicio != "66S")
    {

        if ($diaSemanaEntrega == 1)
        {
            $fecha = date('Y/m/d', strtotime($fechaEntrega . " -3 day"));
        } elseif ($diaSemanaEntrega >= 2 && $diaSemanaEntrega <= 6)
        {
            $fecha = date('Y/m/d', strtotime($fechaEntrega . " -1 day"));
        }
    } else
    {
        $fecha = $fechaEntrega;
    }





    //SI LA FECHA DE PREPARACION CALCULADA ES LA MISMA QUE LA ACTUAL SOLO SE PREPARAN PEDIDOS HASTA LAS 12
    if ($fecha == $fechaActual && ($horaActual > 12 || ($horaActual == 12 && $minutosActual > 10)))
    {
        $error = $error . "No puede realizar pedidos para entregar al día siguiente pasada las 12:00 horas\n";
    }




    $departamento = str_replace("'", "''", $departamento);



    $pedido_cantidad = array();






    //ULTIMA COMPROBACION DE QUE HAY STOCK
    for ($i = 0; $i < count($pedido); $i++)
    {

        $existe = false;



        //RECORRO TODO LOS PRODUCTOS PARA CAPTURAR LA CANTIDAD EXACTA QUE SE DESEA SACAR DE CADA MATERIAL

        if ($pedido[$i][0] == 'producto')
        {
            for ($x = 0; $x < count($pedido_cantidad); $x++)
            {
                if ($pedido[$i][1] == $pedido_cantidad[$x][0])
                {
                    $existe = true;
                    $pedido_cantidad[$x][1] = $pedido_cantidad[$x][1] + ($pedido[$i][4] * count($destinatarios));
                }
            }

            if ($existe == false)
            {
                $p = array();

                array_push($p, $pedido[$i][1]);
                array_push($p, $pedido[$i][4] * count($destinatarios));

                array_push($pedido_cantidad, $p);
            }
        } else
        {
            $pack = $pedido[$i][6];

            for ($y = 0; $y < count($pack); $y++)
            {
                $existe = false;

                for ($x = 0; $x < count($pedido_cantidad); $x++)
                {
                    if ($pack[$y][0] == $pedido_cantidad[$x][0])
                    {
                        $existe = true;
                        $pedido_cantidad[$x][1] = $pedido_cantidad[$x][1] + ($pack[$y][3] * ($pedido[$i][4] * count($destinatarios)));
                    }
                }

                if ($existe == false)
                {
                    $p = array();

                    array_push($p, $pack[$y][0]);
                    array_push($p, $pack[$y][3] * ($pedido[$i][4] * count($destinatarios)));

                    array_push($pedido_cantidad, $p);
                }
            }
        }
    }



    //COMPRUEBO EN BBDD QUE ESTE TODO PARA SACAR Y SI EL USUARIO TIENE UNA LIMITACION DE LOS PRODUCTOS SELECCIONADOS	
    for ($x = 0; $x < count($pedido_cantidad); $x++)
    {
        $identificadorBulto = $pedido_cantidad[$x][0];

        $cantidad = $pedido_cantidad[$x][1];


        $consulta = "SELECT (COUNT(*) - (SELECT IFNULL((SELECT SUM(lsl.cantidad) FROM logisticasalidaslineas lsl JOIN logisticasalidas ls ON ls.idLogisticaSalida=lsl.idLogisticaSalida WHERE ls.estado<>'Denegado' AND lsl.identificadorBulto=lel.identificadorBulto),0))), lm.codigo, lm.nombre, lm.imagen FROM logisticaentradaslineas lel JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto WHERE lel.fechaEntrada IS NOT NULL AND lel.idLogisticaSalida IS NULL AND lel.identificadorBulto='$identificadorBulto'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result))
        {
            $stock = $pos[0];

            if ($stock < $cantidad)
            {
                $error = $error . "El producto " . $pos[1] . " - " . $pos[2] . " ya no están disponible " . $cantidad . " quedan " . $stock . " unidades en stock\n";
            }
        }
    }





    if ($error == "")
    {

        $idTodasSalidas = "";


        $estado = "PENDIENTE";


        $fecha = $fecha . " 00:00:00";


        if ($horaDesde == ":")
            $horaDesde = "";
        else
            $servicio = "19D";


        if ($horaHasta == ":")
            $horaHasta = "";



        $consulta10 = "SELECT destinatario, codigoPostal, poblacion, direccion, telefono, movil, email FROM direccioneshabituales WHERE idCliente='$idCliente' AND idDireccionHabitual IN (";

        for ($i = 0; $i < count($destinatarios); $i++)
        {
            if ($i > 0)
                $consulta10 = $consulta10 . ", ";


            $consulta10 = $consulta10 . "'" . $destinatarios[$i] . "'";
        }

        $consulta10 = $consulta10 . ")";

        $result10 = mysqli_query($link, $consulta10);
        while ($pos10 = mysqli_fetch_array($result10))
        {
            $destinatario = $pos10[0];
            $codigoPostal = $pos10[1];
            $poblacion = $pos10[2];
            $direccion = $pos10[3];
            $telefono = $pos10[4];
            $movil = $pos10[5];
            $email = $pos10[6];


            $destinatario = str_replace("'", "''", $destinatario);
            $poblacion = str_replace("'", "''", $poblacion);
            $direccion = str_replace("'", "''", $direccion);



            $consulta = "INSERT INTO logisticasalidas(idCliente, usuario, referencia, destinatario, codigoPostal, poblacion, direccion, observaciones, telefono, movil, email, idUsuario, fechaEstado, servicio, estado, fecha, observacionesPedido, horaDesde, horaHasta, fechaEntrega, codigoDepartamento, followup) VALUES('$idCliente', '$nombreUsuario', '$referencia', '$destinatario', '$codigoPostal', '$poblacion', '$direccion', '$observaciones', '$telefono', '$movil', '$email', '$idUsuario', CURRENT_TIMESTAMP(), '$servicio', '$estado', '$fecha', '$observaciones_pedido', '$horaDesde', '$horaHasta', '$fechaEntrega', '$departamento', '$followup')";
            $result = mysqli_query($link, $consulta);


            $consulta = "SELECT idLogisticaSalida FROM logisticasalidas WHERE idCliente='$idCliente' AND idUsuario='$idUsuario' ORDER BY idLogisticaSalida DESC LIMIT 1";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result))
            {
                $idLogisticaSalida = $pos[0];

                $consulta = "INSERT INTO logisticasalidasseguimiento(idLogisticaSalida, estado) VALUES('$idLogisticaSalida', '$estado')";
                $result = mysqli_query($link, $consulta);

                for ($i = 0; $i < count($pedido); $i++)
                {
                    $tipo = $pedido[$i][0];
                    $id = $pedido[$i][1];
                    $cantidad = $pedido[$i][4];

                    if ($tipo == "producto")
                    {
                        $consulta = "INSERT INTO logisticasalidaslineas(idLogisticaSalida, identificadorBulto, cantidad) VALUES('$idLogisticaSalida', '$id', '$cantidad')";
                        $result = mysqli_query($link, $consulta);
                    } else
                    {
                        $pack = $pedido[$i][6];

                        for ($y = 0; $y < count($pack); $y++)
                        {
                            $identificadorBulto = $pack[$y][0];
                            $cantidadTotal = $pack[$y][3] * $cantidad;

                            $consulta = "INSERT INTO logisticasalidaslineas(idLogisticaSalida, identificadorBulto, cantidad, idPack) VALUES('$idLogisticaSalida', '$identificadorBulto', '$cantidadTotal', '$id')";
                            $result = mysqli_query($link, $consulta);
                        }
                    }
                }


                $idTodasSalidas = $idTodasSalidas . $idLogisticaSalida . ";";
            }
        }

        array_push($respuesta, true);
        array_push($respuesta, $idTodasSalidas);
    } else
    {
        array_push($respuesta, false);
        array_push($respuesta, $error);
    }
} else
{
    array_push($respuesta, false);
    array_push($respuesta, $error);
}



echo json_encode($respuesta);
?>