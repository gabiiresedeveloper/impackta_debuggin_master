<?php

session_start();
include('connect.php');
$errores = [];
$tarifa = "";
$kms = "";
$paradas = "";
$tiempo = "";
$servicio = "";
$latitudDirecto = "";
$longitudDirecto = "";
$datos_paradas;
$cobrar_zona_0 = false;
$cobrar_zona_1 = false;
$cobrar_zona_2 = false;
$cobrar_alta_densidad = false;
$datos_recogida_directo;
$importe_descuento = 0;
$aplica_decuento = false;
$array_aux = [];
$retorno = false;
$fuera_zona;
$proveedor = "";
$insertPrecioAyudante = 0;
$insertPrecioDespaletizar = 0;
$insertPrecioPaletizar = 0;
$insertPrecioEmbalar = 0;
$insertPrecioDesembalar = 0;
$insertPrecioAuxAyudante = 0;
$cobrarDespaletizar = false;
$cobrarDesembalar = false;

//IGDI-113 (directos)
$solicitaAyudante = $_GET["solicitaAyudante"];
$solicitaEmbalaje = $_GET["solicitaEmbalaje"];
$solicitaPaletizacion = $_GET["solicitaPaletizacion"];

if (isset($_POST["result"])) {
    echo $_POST["result"];
} else {
    if (isset($_GET["help"])) {
        echo "<ul><li>tarifa</li><li>kms (metros) </li><li>paradas</li><li>tiempo (segundos)</li><li>servicio (idservicio)</li></ul>";
    } else {
        if (!isset($_GET["tarifa"])) {
            array_push($errores, "No se encuentra el parametro 'tarifa'");
        } else {
            $tarifa = $_GET["tarifa"];
            if ($tarifa == "") {
                array_push($errores, "No se encuentra el parametro 'tarifa'");
            }
        }

        if (!isset($_GET["kms"])) {
            array_push($errores, "No se encuentra el parametro 'kms'");
        } else {
            $kms = $_GET["kms"];
        }

        if (!isset($_GET["paradas"])) {
            array_push($errores, "No se encuentra el parametro 'paradas'");
        } else {
            $paradas = $_GET["paradas"];
        }

        if (!isset($_GET["tiempo"])) {
            array_push($errores, "No se encuentra el parametro 'tiempo'");
        } else {
            $tiempo = $_GET["tiempo"];
        }

        if (!isset($_GET["servicio"])) {
            array_push($errores, "No se encuentra el parametro 'servicio'");
        } else {
            $servicio = $_GET["servicio"];
        }

        if (!isset($_GET["latOrigen"])) {
            array_push($errores, "No se encuentra el parametro 'latOrigen'");
        } else {
            $latitudDirecto = $_GET["latOrigen"];
        }

        if (!isset($_GET["lonOrigen"])) {
            array_push($errores, "No se encuentra el parametro 'lonOrigen'");
        } else {
            $longitudDirecto = $_GET["lonOrigen"];
        }

        if (!isset($_GET["datosParadas"])) {
            array_push($errores, "No se encuentra el parametro 'datosParadas'");
        } else {
            $datos_paradas = json_decode($_GET["datosParadas"]);
        }

        if (!isset($_GET["datosRecogidaDirecto"])) {
            array_push($errores, "No se encuentra el parametro 'datosRecogidaDirecto'");
        } else {
            $datos_recogida_directo = json_decode($_GET["datosRecogidaDirecto"]);
        }

        if (!isset($_GET["retorno"])) {
            array_push($errores, "No se encuentra el parametro 'retorno'");
        } else {
            $retorno = $_GET["retorno"];
        }

        if (!isset($_GET["proveedor"])) {
            array_push($errores, "No se encuentra el parametro 'proveedor'");
        } else {
            $proveedor = $_GET["proveedor"];
            //var_dump($proveedor);
        }

        if (!isset($_GET["fuera_zona"])) {
            array_push($errores, "No se encuentra el parametro 'fuera_zona'");
        } else {
            $fuera_zona = $_GET["fuera_zona"];
        }

        if (count($errores) > 0) {
            $html = "<h1>Se encontraron los siguientes errores:</h1><ol>";
            for ($i = 0; $i < count($errores); $i++) {
                $html .= "<li>" . $errores[$i] . "</li>";
            }
            $html .= "</ol><p>Atencion el sistema es <i>keySensitive</i>.</p>";

            $temp = implode("|", $errores);

            $objeto = array("status" => "KO", "error" => "$temp", "html" => "$html");

            echo json_encode($objeto);
        } else {

            $tarifa = htmlspecialchars($tarifa);
            $kms = htmlspecialchars($kms);
            $paradas = htmlspecialchars($paradas);
            $tiempo = htmlspecialchars($tiempo);
            $servicio = htmlspecialchars($servicio);


            $tarifa = addslashes($tarifa);
            $kms = addslashes($kms);
            $paradas = addslashes($paradas);
            $tiempo = addslashes($tiempo);
            $servicio = addslashes($servicio);

            //hayamos el id_tarifa
            $consulta = "SELECT "
                . "id_tarifas_directo_detalle "
                . "FROM tarifas_directo_detalle "
                . "WHERE codigo = '$tarifa' AND idservicio = '$servicio' AND id_directo_proveedor = '$proveedor'";
            //var_dump($consulta);
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $id_tarifa = $pos[0];
            }

            //IGDI-113 (directos)
            $consulta = "SELECT "
                . "precio_minuto, "
                . "precio_km, "
                . "precio_parada, "
                . "precio_base, "
                . "precio_minimo, "
                . "precio_zona_0, "
                . "precio_zona_1, "
                . "precio_alta_densidad, "
                . "porcen_cancelacion_previa, "
                . "porcen_cancelacion_posterior, "
                . "porcen_descuento_anticipado, "
                . "(select concat(dd.`punto0_lat`, '|', dd.`punto0_lon`) from `proveedores` dd WHERE idproveedor = '$proveedor') ,"
                . "id_tarifas_directo_detalle, "
                . "id_directo_proveedor, "
                . "precio_zona_2 ,"
                . "precio_paletizacion, "
                . "precio_despaletizacion, "
                . "precio_ayudante, "
                . "precio_embalaje, "
                . "precio_desembalar, "
                . "precio_auxiliar_ayudante "
                . "FROM tarifas_directo_detalle "
                . "WHERE codigo = '$tarifa' AND idservicio = '$servicio' AND id_directo_proveedor = '$proveedor'";

            $result = mysqli_query($link, $consulta);

            if ($pos = mysqli_fetch_array($result)) {
                $precio_hora = $pos[0];
                $precio_km = $pos[1];
                $precio_parada = $pos[2];
                $precio_base = $pos[3];
                $precio_minimo = $pos[4];
                $precio_zona_0 = $pos[5];
                $precio_zona_1 = $pos[6];
                $precio_alta_densidad = $pos[7];
                $porcen_cancelacion_previa = $pos[8];
                $porcen_cancelacion_posterior = $pos[9];
                $porcen_descuento_anticipado = $pos[10];
                $coordenas_string = $pos[11];
                $pos_temp_z = preg_split("/\|/", $coordenas_string);
                $latitud_zona_0 = $pos_temp_z[0];
                $longitud_zona_0 = $pos_temp_z[1];
                $id_tarifa = $pos[12];
                $zona_inf = $pos[13];
                $precio_zona_2 = $pos[14];

                //IGDI-113 (Directos)
                $precio_paletizacion = $pos[15];
                $precio_despaletizacion = $pos[16];
                $precio_ayudante = $pos[17];
                $precio_embalaje = $pos[18];
                $precio_desembalaje = $pos[19];
                $precio_auxiliar_ayudante = $pos[20];
            }

            $consulta = "select km,
                                d.`id_directo_zona`
                         from `directo_proveedor_servicio_zona` d
                         where d.`id_directo_proveedor` = '$proveedor' AND
                               d.`id_directo_servicio` =
                               (
                                 select id
                                 from `directo_servicio`
                                 where servicio = '$servicio'
                               ) group by 2 order by 2 ASC";
            $result = mysqli_query($link, $consulta);
            if ($pos = $result->fetch_array(MYSQLI_NUM)) {
                $radio_zona_0 = $pos[0];
            }
            if ($pos = $result->fetch_array(MYSQLI_NUM)) {
                $radio_zona_1 = $pos[0];
            }
            if ($pos = $result->fetch_array(MYSQLI_NUM)) {
                $radio_zona_2 = $pos[0];
            }

            //calculamos distancias desde destino X a origen de zona 0
            for ($i = 0; $i < count($datos_paradas); $i++) {
                // Cálculo de la distancia en grados con la ley de Haversine
                //punto 1 sera el destino x del directo
                $temp_pos = preg_split("/,/", $datos_paradas[$i][14]);

                $point1_lat = preg_split("/:/", $temp_pos[0])[1];
                $point1_lon = preg_split("/:/", $temp_pos[1])[1];
                //quitamos el ultimo carcter de lon
                $point1_lon = substr($point1_lon, 0, -1);

                //el punto 2 sera el origen de la zona 0
                $point2_lat = $latitud_zona_0;
                $point2_lon = $longitud_zona_0;


                $degrees = rad2deg(acos((sin(deg2rad($point1_lat)) * sin(deg2rad($point2_lat))) + (cos(deg2rad($point1_lat)) * cos(deg2rad($point2_lat)) * cos(deg2rad($point1_lon - $point2_lon)))));
                $unit = "km";
                // Conversión de la distancia en grados a la unidad escogida (kilómetros, millas o millas naúticas)
                switch ($unit) {
                    case 'km':
                        $distance = $degrees * 111.13384; // 1 grado = 111.13384 km, basándose en el diametro promedio de la Tierra (12.735 km)
                        break;
                    case 'mi':
                        $distance = $degrees * 69.05482; // 1 grado = 69.05482 millas, basándose en el diametro promedio de la Tierra (7.913,1 millas)
                        break;
                    case 'nmi':
                        $distance = $degrees * 59.97662; // 1 grado = 59.97662 millas naúticas, basándose en el diametro promedio de la Tierra (6,876.3 millas naúticas)
                }
                $distancias_test = round($distance, 2);

                //miro si cobro la zona 0
                if ($distancias_test <= floatval($radio_zona_0)) {
                    $cobrar_zona_0 = true;
                    $cobrar_zona_1 = false;
                    $cobrar_zona_2 = false;
                }

                //miro si cobro la zona 1
                if ($distancias_test > floatval($radio_zona_0) && $distancias_test <= floatval($radio_zona_1)) {
                    $cobrar_zona_0 = true;
                    $cobrar_zona_1 = true;
                    $cobrar_zona_2 = false;
                }

                if ($distancias_test > floatval($radio_zona_1)) {
                    $cobrar_zona_0 = true;
                    $cobrar_zona_1 = true;
                    $cobrar_zona_2 = true;
                }

                //paradas, material recogido en una parada.
                if ($datos_paradas[$i][21] == "true") {
                    $cobrarDespaletizar = true;
                }

                //paradas, material recogido en una parada.
                if ($datos_paradas[$i][22] == "true") {
                    $cobrarDesembalar = true;
                }
            }

            if ($fuera_zona == "true") {
                $fuera_zona = 1;
            } else {
                $fuera_zona = 0;
            }

            if ($fuera_zona == 1) {
                $cobrar_zona_0 = true;
                $cobrar_zona_1 = true;
                $cobrar_zona_2 = true;
            }

            $total_precio_hora = 0;
            $total_precio_km = 0;
            $total_precio_parada = 0;
            $total_precio_base = 0;
            $total_precio_servicio = 0;

            //ahora calculamos subtotales
            $tiempoMin = round($tiempo / 60, 0);
            $total_precio_hora = $tiempoMin * $precio_hora;
            $total_precio_km = ($kms / 1000) * $precio_km;
            //sumamos 1 parada por el origen, que cuenta como parada, pero no los KM
            $paradas = $paradas + 1;

            //si hay retorno sumo otra parada.
            if ($retorno == "true") {
                $paradas = $paradas + 1;
            }
            $total_precio_parada = $paradas * $precio_parada;
            $total_precio_base = $precio_base;

            if ($cobrar_zona_0 == true) {
                $total_precio_zona_0 = $precio_zona_0;
            } else {
                $total_precio_zona_0 = 0;
            }

            if ($cobrar_zona_1 == true) {
                $total_precio_zona_1 = $precio_zona_1;
            } else {
                $total_precio_zona_1 = 0;
            }

            if ($cobrar_zona_2 == true) {
                $total_precio_zona_2 = $precio_zona_2;
            } else {
                $total_precio_zona_2 = 0;
            }

            //Ahora comprobamos si el directo esta en hora punta (cargo hora punta) 
            //En notas de FEDE (excel extracargos directos) 30/04/2020 es 10:00 a 12:30
            $hora_directo1 = preg_split("/-/", $datos_recogida_directo->hora);

            $hora_directo = preg_split("/:/", $hora_directo1[0]);

            //cogemos la fecha y la convertimos en formato americano
            $fecha_directo_array = preg_split("/\//", $datos_recogida_directo->fecha);
            $fecha_directo = $fecha_directo_array[2] . "-" . $fecha_directo_array[1] . "-" . $fecha_directo_array[0];
            //creamos un objeto date            
            $fecha_hora = new DateTime($fecha_directo);

            //le asignamos el horario

            $fecha_hora->setTime(intval($hora_directo[0]), intval($hora_directo[1]));

            //comprobamos que el directo esta entre las horas punta 
            //para ello creamos dos objetos date mas, uno de inicio strt y otro de fin end.
            $startTime = new DateTime($fecha_directo);
            $startTime->setTime(10, 00);
            $endTime = new DateTime($fecha_directo);
            $endTime->setTime(12, 30);

            //comprobamos el intervalo de horas
            if ($fecha_hora >= $startTime && $fecha_hora <= $endTime) {
                $cobrar_alta_densidad = true;
            } else {
                $cobrar_alta_densidad = false;
            }

            if ($cobrar_alta_densidad == true) {
                $total_precio_alta_densidad = $precio_alta_densidad;
            } else {
                $total_precio_alta_densidad = 0;
            }

            //miramos si tenemos que aplicar los cargos: despaletizar, paletizar, desembalar, embalar y ayudante.
            if ($solicitaAyudante == "true") {
                $insertPrecioAyudante = $precio_ayudante;
                $insertPrecioAuxAyudante = $precio_auxiliar_ayudante;
            }

            if ($cobrarDespaletizar) {
                $insertPrecioDespaletizar = $precio_despaletizacion;
            }

            if ($cobrarDesembalar) {
                $insertPrecioDesembalar = $precio_desembalaje;
            }

            if ($solicitaEmbalaje == "true") {
                $insertPrecioEmbalar = $precio_embalaje;
            }

            if ($solicitaPaletizacion == "true") {
                $insertPrecioPaletizar = $precio_paletizacion;
            }

            //sumamos todos los subtotales
            // $total_precio_servicio = $total_precio_hora + $total_precio_km + $total_precio_parada + $total_precio_zona_0 + $total_precio_zona_1 + $total_precio_zona_2 + $total_precio_alta_densidad;
            $total_precio_servicio = $total_precio_hora + $total_precio_km + $total_precio_parada + $total_precio_zona_0 + $total_precio_zona_1 + $total_precio_zona_2 + $total_precio_alta_densidad + $insertPrecioPaletizar + $insertPrecioEmbalar + $insertPrecioDesembalar + $insertPrecioDespaletizar + ($insertPrecioAuxAyudante * $paradas) + $insertPrecioAyudante;
            //ahora cogemos datos del cliente para el valor porte y el carburante.
            $consulta = "select c.porcarbudirecto,
                                c.mincarbudirecto,
                                c.tipocarbudirecto,
                                c.minsegvalorportedirecto,
                                c.porsegvalorportedirecto
                         from clientes c
                         where idcliente = '" . $_SESSION["idCliente"] . "';";
            //var_dump($consulta);
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $porcenCarbu = $pos[0];
                $minCarbu = $pos[1];
                $tipoCarbu = $pos[2];
                $minSeguro = $pos[3];
                $porcenSeguro = $pos[4];
            }
            $calculo_carbu = 0;
            $calculo_seguro = 0;

            //ahora vemos si tiene un descuento o no.
            //comprobamos la fecha hora, para ver si lo ha grabado 24h antes
            $currentTime = (new DateTime(date("Y-m-d")));
            $currentTime->setTime(date("H"), date("i"));
            //si hoy mas un dia es inferior o igual a la fecha del directo, se aplica descuento.
            $interval = date_diff($currentTime, $fecha_hora);
            $resultadoDiferenciaHorario = floatval($interval->format('%d'));

            //si tiene diferencia 24h o mas, aplico el descuento
            if ($resultadoDiferenciaHorario >= 1) {
                $importe_descuento = $total_precio_servicio * ($porcen_descuento_anticipado / 100);
                $total_precio_servicio = $total_precio_servicio - $importe_descuento;
                $aplica_decuento = true;
            }

            //comparamos con el minimo, ya que, si aplicado un decuento, es posible que sea inferior al minimo.
            if (floatval($total_precio_servicio) < floatval($precio_minimo)) {
                $total_precio_servicio = floatval($precio_minimo);
            } else {
                $precio_minimo = "NULL";
            }

            if ($tipoCarbu == "G") {
                $total_precio_servicio_base_seguro = $total_precio_servicio;
                $calculo_seguro = $total_precio_servicio_base_seguro * ($porcenSeguro / 100);
                if (floatval($calculo_seguro) < floatval($minSeguro)) {
                    $calculo_seguro = $minSeguro;
                }
                //HARDCODE BICI EXENTO DE CARBURANTE
                if ($servicio == "f008") {
                    $calculo_carbu = 0;
                } else {
                    $total_precio_servicio_base_carburante = $total_precio_servicio;
                    $calculo_carbu = $total_precio_servicio_base_carburante * ($porcenCarbu / 100);
                    if (floatval($calculo_carbu) < floatval($minCarbu)) {
                        $calculo_carbu = $minCarbu;
                    }
                }
            } else {
                //no aplica EXENTO
                $calculo_carbu = 0;
                $calculo_seguro = 0;
            }

            $total_precio_servicio = $total_precio_servicio + $calculo_carbu + $calculo_seguro;

            //consultamos si tenemos que enseñar el precio o no
            $consulta = "SELECT permiso_ver_precio_detalle_directos FROM clientesusuarios WHERE idusuario = '" . $_SESSION["idUsuario"] . "' AND idcliente = '" . $_SESSION["idCliente"] . "';";
            //var_dump($consulta);
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $permisoClienteVerPrecioDirecto = $pos[0];
            }

            $consulta = "SELECT mostrarpreciodirecto FROM servicios WHERE idservicio = '" . $servicio . "';";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $permisoServicioVerPrecioDirecto = $pos[0];
            }

            //guardamos estos datos en la base de datos
            $consulta = "INSERT INTO 
                        `directo_importes_detalle`
                      (
                        `precio_km`,
                        `precio_parada`,
                        `precio_tiempo`,
                        `cobrar_zona_0`,
                        `cobrar_zona_1`,
                        `precio_zona_0`,
                        `precio_zona_1`,
                        `cobrar_alta_densidad`,
                        `precio_alta_densidad`,
                        `aplica_descuento`,
                        `precio_descuento`,
                        `id_tarifa_directo_detalle`,
                        
                        `unidades_km`,
                        `unidades_parada`,
                        `unidades_tiempo`,
                        `id_directo_proveedor`,
                        `id_usuario`,`cobrar_zona_2`,
                        `precio_zona_2`,
                        `precio_minimo_aplicado`,
                        `total_carburante`,
                        `total_seguro_valor_portes`,

                        `precio_ayudante`,
                        `precio_auxiliar_ayudante`,
                        `precio_paletizar`,
                        `precio_despaletizar`,
                        `precio_embalar`,
                        `precio_desembalar`
                        ) 
                      VALUE (
                       '$total_precio_km', 
                       '$total_precio_parada',
                       '$total_precio_hora',
                       '$cobrar_zona_0',
                       '$cobrar_zona_1',
                       '$total_precio_zona_0',
                       '$total_precio_zona_1',
                       '$cobrar_alta_densidad',
                       '$total_precio_alta_densidad',
                       '$aplica_decuento',
                       '$importe_descuento',
                       '$id_tarifa', 
                       '" . $kms / 1000 . "', 
                       '" . $paradas . "',
                       '" . $tiempoMin . "',
                       '" . $proveedor . "',
                       '" . $_SESSION["idUsuario"] . "',
                       '" . $cobrar_zona_2 . "',
                       '" . $total_precio_zona_2 . "',"
                . $precio_minimo . ","
                . $calculo_carbu . ","
                . $calculo_seguro . ","

                . $insertPrecioAyudante . ","
                . $insertPrecioAuxAyudante * $paradas . ","
                . $insertPrecioPaletizar . ","
                . $insertPrecioDespaletizar . ","
                . $insertPrecioEmbalar . ","
                . $insertPrecioDesembalar . ");";


            $result = mysqli_query($link, $consulta);
            $lastId = "-1";
            $lastId = $link->insert_id;
            $objeto = array(
                "status" => "OK",
                "conceptos" => array(
                    "precio_hora" => $precio_hora,
                    "precio_km" => $precio_km,
                    "precio_parada" => $precio_parada,
                    "precio_base" => $precio_base,
                    "precio_paletizar" => $insertPrecioPaletizar,
                    "precio_despaletizar" => $insertPrecioDespaletizar,
                    "precio_embalar" => $insertPrecioEmbalar,
                    "precio_desembalar" => $insertPrecioDesembalar,
                    "precio_ayudante" => $insertPrecioAyudante,
                    "precio_auxiliar_ayudante" => $insertPrecioAuxAyudante * $paradas
                ),
                "subtotales" => array("total_precio_hora" => $total_precio_hora, "total_precio_km" => $total_precio_km, "total_precio_parada" => $total_precio_parada, "total_precio_base" => $total_precio_base, "importe_descuento" => $importe_descuento),
                "total" => $total_precio_servicio,
                "foren_id" => $lastId,
                "id_tarifa" => $id_tarifa,
                "permiso_cliente_precio" => $permisoClienteVerPrecioDirecto,
                "permiso_servicio_precio" => $permisoServicioVerPrecioDirecto,
                "query" => $consulta
            );
            echo json_encode($objeto);
        }
    }
}
