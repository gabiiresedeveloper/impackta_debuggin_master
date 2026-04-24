<?php

include('connect.php');

$errores = [];
$cp_destino = "";
$servicio = "";
$fechaOrigen = "";
$pais = "";
$sabado = "";
$html = "";
$zona = "";


//Si se solicita ayuda
if (isset($_GET["help"])) {
    echo "<ul>
    <li>cp_destino</li>
    <li>servicio</li>
    <li>fechaOrigen (formato americano)</li>
    <li>pais(ES/PT)</li>
    <li>sabado(S/N)</li>
    <li>zona</li>
    </ul>";
} else if (isset($_GET["pallet"])) {   
    //variables a usar
    $codigosPostales = [];
    $fechastransito = [];
    $diastransito = 0;
    $tieneFestivos = false;
    $diasFestivos = 0;
    $diasFestivosTemp = 0;
    $fechaOrigen = $_GET["fechaOrigen"];
    $cp_destino = $_GET["cp_destino"];
//    echo $fechaOrigen;
//    echo '<br>';
//    echo $cp_destino;
//    
//    echo '<br>';
//    echo $_GET["dias"];
    //generamos todos los cp posibles
    for ($i = 0; $i <= strlen($cp_destino); $i++) {
        $x = "";
        $temp = substr($cp_destino, 0, $i);
        for ($k = 0; $k < strlen($cp_destino) - strlen($temp); $k++) {
            $x .= "X";
        }
        $temp .= $x;
        array_push($codigosPostales, $temp);
    }

    $fechastransito = calculaDiasSabadoYDomingo($fechaOrigen, $_GET["dias"]);
    $diasFestivos = calculaDiasFestivos($fechastransito);
    $diasFestivosTemp = $diasFestivos;
    if ($diasFestivos > 0) {
        $fechastransito = agregarDias($fechastransito, $diasFestivos);

        $diasFestivos = calculaDiasFestivos($fechastransito);
        //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
        if (intval($diasFestivosTemp) == intval($diasFestivos)) {
            $fechastransito = compruebaSabado($fechastransito);
        } else {
            $fechastransito = agregarDias($fechastransito, intval($diasFestivos) - intval($diasFestivosTemp));
            $diasFestivosTemp = $diasFestivos;
            $diasFestivos = calculaDiasFestivos($fechastransito);
            //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
            if (intval($diasFestivosTemp) == intval($diasFestivos)) {
                $fechastransito = compruebaSabado($fechastransito);
            } else {
                $fechastransito = agregarDias($fechastransito, intval($diasFestivos) - intval($diasFestivosTemp));
                $diasFestivosTemp = $diasFestivos;
                $diasFestivos = calculaDiasFestivos($fechastransito);
                //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                if (intval($diasFestivosTemp) == intval($diasFestivos)) {
                    $fechastransito = compruebaSabado($fechastransito);
                } else {
                    $fechastransito = agregarDias($fechastransito, intval($diasFestivos) - intval($diasFestivosTemp));
                    $diasFestivosTemp = $diasFestivos;
                    $diasFestivos = calculaDiasFestivos($fechastransito);
                }
            }
        }
    } else {
        compruebaSabado($fechastransito);
    }
    $html = date_format($fechastransito[count($fechastransito) - 1], 'd-m-Y');
} else {
    //Comprobamos parametros
    if (!isset($_GET["cp_destino"])) {
        //Informamos del error
        array_push($errores, "No se encuentra el parametro 'cp_destino'");
    } else {
        $cp_destino = $_GET["cp_destino"];
    }

    if (!isset($_GET["servicio"])) {
        //Informamos del error
        array_push($errores, "No se encuentra el parametro 'servicio'");
    } else {
        $servicio = $_GET["servicio"];
        if ($servicio == "3500" || $servicio == "3600") {
            echo "false";
            exit();
        }
    }

    if (!isset($_GET["fechaOrigen"])) {
        //Informamos del error
        array_push($errores, "No se encuentra el parametro 'fechaOrigen'");
    } else {
        $fechaOrigen = $_GET["fechaOrigen"];
    }

    if (!isset($_GET["pais"])) {
        //Informamos del error
        array_push($errores, "No se encuentra el parametro 'pais'");
    } else {
        $pais = $_GET["pais"];
        if ($pais != "ES" && $pais != "PT") {
            //array_push($errores, "El parametro 'pais' solo admite 'ES' o 'PT'");
            echo "false";
            exit();
        } else {
            $pais = $_GET["pais"];
            if ($pais == "ES") {
                $pais = "ESPAÑA";
            } else {
                $pais = "PORTUGAL";
            }
        }
    }

    if (!isset($_GET["sabado"])) {
        //Informamos del error
        array_push($errores, "No se encuentra el parametro 'sabado'");
    } else {
        $sabado = $_GET["sabado"];
        if ($sabado != "S" && $sabado != "N") {
            array_push($errores, "El parametro 'sabado' solo admite 'S' o 'N'");
        } else {
            $sabado = $_GET["sabado"];
        }
    }

    if (!isset($_GET["zona"])) {
        //Informamos del error
        array_push($errores, "No se encuentra el parametro 'zona'");
    } else {
        $zona = $_GET["zona"];
    }

    //Si hay errores
    if (count($errores) > 0) {

        $html = "<h1>Se encontraron los siguientes errores:</h1><ol>";

        //Recorremos los errores y creamos el texto
        for ($i = 0; $i < count($errores); $i++) {
            $html .= "<li>" . $errores[$i] . "</li>";
        }
        $html .= "</ol><p>Atencion el sistema es <i>keySensitive</i>.</p>";
    } else {        
        //variables a usar
        $codigosPostales = [];
        $fechastransito = [];
        $diastransito = 0;
        $tieneFestivos = false;
        $diasFestivos = 0;
        $diasFestivosTemp = 0;
        //generamos todos los cp posibles
        for ($i = 0; $i <= strlen($cp_destino); $i++) {
            $x = "";
            $temp = substr($cp_destino, 0, $i);
            for ($k = 0; $k < strlen($cp_destino) - strlen($temp); $k++) {
                $x .= "X";
            }
            $temp .= $x;
            array_push($codigosPostales, $temp);
        }
        $tipoTrafico;
        $consulta = "SELECT idtraficotipo FROM servicios WHERE idservicio = '$servicio'";
        $resultado = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_row($resultado)) {
            $tipoTrafico = $pos[0];
        }
        if (!isset($tipoTrafico)) {
            echo "false";
            exit();
        }
        if ($tipoTrafico != "NOR" && $tipoTrafico != "PALET") {
            echo "false";
            exit();
        }
        $foundResult = false;
        //obtenemos los dias de transito del servicio
        if ($pais == "PORTUGAL") {
            $consulta = "select dias from `diastransito_servicio_zona` where id_servicio = '$servicio' and id_zona = 'POR' and cp = '$cp_destino';";
            $resultado = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_row($resultado)) {
                $foundResult = true;
                $diastransito = $pos[0];
            } else {
                $consulta1 = "select dias from `diastransito_servicio_zona` where id_servicio = '$servicio' and id_zona = 'POR' and cp is null;";
                //var_dump($consulta1);
                $resultado1 = mysqli_query($link, $consulta1);
                if ($pos3 = mysqli_fetch_row($resultado1)) {
                    $foundResult = true;
                    $diastransito = $pos3[0];
                } else {
                    $foundResult = false;
                }
            }
        } else {
            $consulta = "select dias from `diastransito_servicio_zona` where id_servicio = '$servicio' and id_zona = '$zona';";
            $resultado = mysqli_query($link, $consulta);

            if ($pos = mysqli_fetch_row($resultado)) {
                $foundResult = true;
                $diastransito = $pos[0];
            } else {
                $foundResult = false;
                $html .= "<h1>Error: WS numero 0X1000//Servicio no mapeado.</h1>";
            }
        }
        //var_dump($consulta);
        //No existe la zona-servicio
        if ($foundResult == false) {
            if ($pais == "ESPAÑA") {
                $consulta = "select dias from `diastransito_servicio_zona` where id_servicio = '$servicio' and id_zona = 'PEN';";
                $resultado = mysqli_query($link, $consulta);

                if ($pos = mysqli_fetch_row($resultado)) {
                    $foundResult = true;
                    $diastransito = $pos[0];
                } else {
                    $foundResult = false;
                    $html .= "<h1>Error: WS numero 0X1000//Servicio no mapeado.</h1>";
                }
                $fechastransito = calculaDiasSabadoYDomingo($fechaOrigen, $diastransito);

                //ahora miro si tiene festivos, si los tiene agrego un dia por cada festivo que encuentre.
                $diasFestivos = calculaDiasFestivos($fechastransito);
                $diasFestivosTemp = $diasFestivos;
                if ($diasFestivos > 0) {
                    $fechastransito = agregarDias($fechastransito, $diasFestivos);

                    $diasFestivos = calculaDiasFestivos($fechastransito);
                    //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                    if (intval($diasFestivos) == 0) {
                        $fechastransito = compruebaSabado($fechastransito);
                    } else {
                        $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                        $diasFestivosTemp = $diasFestivos;
                        $diasFestivos = calculaDiasFestivos($fechastransito);
                        //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                        if (intval($diasFestivos) == 0) {
                            $fechastransito = compruebaSabado($fechastransito);
                        } else {
                            $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                            $diasFestivosTemp = $diasFestivos;
                            $diasFestivos = calculaDiasFestivos($fechastransito);
                            //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                            if (intval($diasFestivos) == 0) {
                                $fechastransito = compruebaSabado($fechastransito);
                            } else {
                                $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                                $diasFestivosTemp = $diasFestivos;
                                $diasFestivos = calculaDiasFestivos($fechastransito);
                            }
                        }
                    }
                } else {
                    compruebaSabado($fechastransito);
                }
                $html = date_format($fechastransito[count($fechastransito) - 1], 'd-m-Y');
                echo $html;
                exit();
            } else if ($pais == "PORTUGAL") {
                $diastransito = 3;
                $fechastransito = calculaDiasSabadoYDomingo($fechaOrigen, $diastransito);

                //ahora miro si tiene festivos, si los tiene agrego un dia por cada festivo que encuentre.
                $diasFestivos = calculaDiasFestivos($fechastransito);
                $diasFestivosTemp = $diasFestivos;
                if ($diasFestivos > 0) {
                    $fechastransito = agregarDias($fechastransito, $diasFestivos);

                    $diasFestivos = calculaDiasFestivos($fechastransito);
                    //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                    if (intval($diasFestivos) == 0) {
                        $fechastransito = compruebaSabado($fechastransito);
                    } else {
                        $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                        $diasFestivosTemp = $diasFestivos;
                        $diasFestivos = calculaDiasFestivos($fechastransito);
                        //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                        if (intval($diasFestivos) == 0) {
                            $fechastransito = compruebaSabado($fechastransito);
                        } else {
                            $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                            $diasFestivosTemp = $diasFestivos;
                            $diasFestivos = calculaDiasFestivos($fechastransito);
                            //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                            if (intval($diasFestivos) == 0) {
                                $fechastransito = compruebaSabado($fechastransito);
                            } else {
                                $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                                $diasFestivosTemp = $diasFestivos;
                                $diasFestivos = calculaDiasFestivos($fechastransito);
                            }
                        }
                    }
                } else {
                    compruebaSabado($fechastransito);
                }
                $html = date_format($fechastransito[count($fechastransito) - 1], 'd-m-Y');
                echo $html;
                exit();
            } else {
                echo "NO";
            }
            exit();
        } else {
            if ($diastransito == "-1") {
                echo "CONSULTAR";
                exit();
            } else {
                $fechastransito = calculaDiasSabadoYDomingo($fechaOrigen, $diastransito);

                //ahora miro si tiene festivos, si los tiene agrego un dia por cada festivo que encuentre.
                $diasFestivos = calculaDiasFestivos($fechastransito);
                $diasFestivosTemp = $diasFestivos;
                if ($diasFestivos > 0) {
                    $fechastransito = agregarDias($fechastransito, $diasFestivos);

                    $diasFestivos = calculaDiasFestivos($fechastransito);
                    //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                    if (intval($diasFestivos) == 0) {
                        $fechastransito = compruebaSabado($fechastransito);
                    } else {
                        $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                        $diasFestivosTemp = $diasFestivos;
                        $diasFestivos = calculaDiasFestivos($fechastransito);
                        //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                        if (intval($diasFestivos) == 0) {
                            $fechastransito = compruebaSabado($fechastransito);
                        } else {
                            $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                            $diasFestivosTemp = $diasFestivos;
                            $diasFestivos = calculaDiasFestivos($fechastransito);
                            //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                            if (intval($diasFestivos) == 0) {
                                $fechastransito = compruebaSabado($fechastransito);
                            } else {
                                $fechastransito = agregarDias($fechastransito, intval($diasFestivos));
                                $diasFestivosTemp = $diasFestivos;
                                $diasFestivos = calculaDiasFestivos($fechastransito);
                            }
                        }
                    }
                } else {
                    compruebaSabado($fechastransito);
                }
            }
        }
    }
    if (count($errores) == 0) {
        $html = date_format($fechastransito[count($fechastransito) - 1], 'd-m-Y');
    }
}

function calculaDiasSabadoYDomingo($f, $d) {
    global $sabado;
    global $diastransito;
    $temp = [];
    $contador = 1;
    $current = 0;
    $fechaTemp = "";
    $fechaa = date_create($f);
    array_push($temp, $fechaa);

    while ($current < $d) {
        $fechaTemp = date_create($f);
        date_add($fechaTemp, date_interval_create_from_date_string($contador . ' days'));

        $sabadoODomingo = false;
        if ($diastransito > 1) {
            if (intval(date_format($fechaTemp, 'w')) == 0 || intval(date_format($fechaTemp, 'w')) == 6) {
                $sabadoODomingo = true;
            }
        } else {
            if ($sabado == "S") {
                if (intval(date_format($fechaTemp, 'w')) == 0) {
                    $sabadoODomingo = true;
                }
            } else {
                if (intval(date_format($fechaTemp, 'w')) == 0 || intval(date_format($fechaTemp, 'w')) == 6) {
                    $sabadoODomingo = true;
                }
            }
        }


        if ($sabadoODomingo) {
            //nada
        } else {
            $current++;
        }
        array_push($temp, $fechaTemp);
        $contador++;
    }

    return $temp;
}

function calculaDiasFestivos($f) {
    global $link;
    global $codigosPostales;
    global $pais;
    global $tieneFestivos;
    $diasFestivos_ = 0;

    $porcionesCP = [];

    for ($i = 0; $i < count($f); $i++) {
        array_push($porcionesCP, (date_format($f[$i], 'Y-m-d')));
    }
    $consulta = "SELECT count(*) FROM festivos WHERE codigopostal in ('" . implode('\',\'', $codigosPostales) . "') AND fecha = ('". $porcionesCP[count($porcionesCP)-1] . "') group by fecha";
    $resultado = mysqli_query($link, $consulta);
    $resultadoFestivos = [];
    while ($pos = mysqli_fetch_row($resultado)) {
        array_push($resultadoFestivos, $pos);
    }

    if (count($resultadoFestivos) > 0) {
        $tieneFestivos = true;
    } else {
        $tieneFestivos = false;
    }
    if ($tieneFestivos) {
        for ($i = 0; $i < count($resultadoFestivos); $i++) {
            $diasFestivos_ += $resultadoFestivos[$i][0];
        }
    }
    return $diasFestivos_;
}

function agregarDias($f, $d) {
    $temp = [];
    $contador = 1;
    $current = 0;
    $fechap = date_format($f[count($f) - 1], 'Y-m-d');

    while ($current < $d) {
        $fechaTemp = date_create($fechap);
        date_add($fechaTemp, date_interval_create_from_date_string($contador . ' days'));

        $sabadoODomingo = false;

        if (intval(date_format($fechaTemp, 'w')) == 0 || intval(date_format($fechaTemp, 'w')) == 6) {
            $sabadoODomingo = true;
        }

        if ($sabadoODomingo) {
            //nada
        } else {
            $current++;
        }
        array_push($f, $fechaTemp);
        $contador++;
    }

    return $f;
}

function compruebaSabado($f) {
    global $sabado;

    $temp = [];
    //dias que salta si cae en sabado
    $salto = 0;
    if ($sabado == "S") {
        $salto = 1;
    } else {
        $salto = 2;
    }

    $fechaFinal = date_format($f[count($f) - 1], 'Y-m-d');
    $fechaFinal = date_create($fechaFinal);
    if (intval(date_format($fechaFinal, 'w')) == 0 || intval(date_format($fechaFinal, 'w')) == 6) {
        $f = agregarDias($f, $salto);
        $diasF = calculaDiasFestivos($f);
        $diasFT = $diasF;
        if ($diasF > 0) {
            $f = agregarDias($f, $diasF);
            $diasF = calculaDiasFestivos($f);
            //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
            if (intval($diasFT) == intval($diasF)) {
                //compruebaSabado($f);
            } else {
                $f = agregarDias($f, intval($diasF) - intval($diasFT));
                $diasFT = $diasF;
                $diasF = calculaDiasFestivos($f);
                //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                if (intval($diasFT) == intval($diasF)) {
                    //compruebaSabado($f);
                } else {
                    $f = agregarDias($f, intval($diasF) - intval($diasFT));
                    $diasFT = $diasF;
                    $diasF = calculaDiasFestivos($f);
                    //si son iguales es que no hay mas festivos (nuevos por agregar X dias)
                    if (intval($diasFT) == intval($diasF)) {
                        //compruebaSabado($f);
                    } else {
                        $f = agregarDias($f, intval($diasF) - intval($diasFT));
                        $diasFT = $diasF;
                        $diasF = calculaDiasFestivos($f);
                    }
                }
            }
        }
    }

    return $f;
}

echo $html;
