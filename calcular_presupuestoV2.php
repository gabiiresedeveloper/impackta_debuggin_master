<?php

error_reporting(0);
include('connect.php');
include('EnrutamientoEnvios.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
$idCliente = $_SESSION["idCliente"];
$demo = $_SESSION["demo"];


$codigoPostal = $_GET["cp"];
$poblacion = $_GET["poblacion"];
$servicio = $_GET["servicio"];
$infoBultos = json_decode($_GET["infoBultos"]);
$idDireccion = $_GET["direccion"];
$reembolso = $_GET["reembolso"];
$anticipo = $_GET["anticipo"];
$valor = $_GET["valor"];
$retorno = $_GET["retorno"];
$SMS = $_GET["SMS"];
$albaran = $_GET["albaran"];
$sabado = $_GET["sabado"];
$portesDebidos = $_GET["portesDebidos"];
$gestionOrigen = $_GET["gestionOrigen"];
$cp_remitente = $_GET["cp_remitente"];
$poblacion_remitente = $_GET["poblacion_remitente"];
$horaDesde1 = $_GET["horaDesde1"];
$horaHasta1 = $_GET["horaHasta1"];
$horaDesde2 = $_GET["horaDesde2"];
$horaHasta2 = $_GET["horaHasta2"];
$dia = $_GET["dia"];
$mes = $_GET["mes"];
$ano = $_GET["ano"];
$follow = $_GET["follow"];
$paisOrigen = $_GET["paisOrigen"];
$paisDestino = $_GET["paisDestino"];

$internacional = false;
if (isset($paisOrigen) && isset($paisDestino)) {
    if ((mb_strtoupper($paisOrigen, 'UTF-8') != "ESPAÑA" && mb_strtoupper($paisOrigen, 'UTF-8') != "ANDORRA" && mb_strtoupper($paisOrigen, 'UTF-8') != "PORTUGAL") || (mb_strtoupper($paisDestino, 'UTF-8') != "ESPAÑA" && mb_strtoupper($paisDestino, 'UTF-8') != "ANDORRA" && mb_strtoupper($paisDestino, 'UTF-8') != "PORTUGAL")) {
        $internacional = true;
    }
} else {
    $internacional = false;
}

if ($codigoPostal == "" || $codigoPostal == NULL || $poblacion == "" || $poblacion == NULL || $cp_remitente == "" || $cp_remitente == NULL || $poblacion_remitente == "" || $poblacion_remitente == NULL) {
    $array = [];
    array_push($array, -4);
    array_push($array, "");
    array_push($array, 0);
    //var_dump($tempRes);
    echo json_encode($array);
    exit();
}

if (isset($_GET["palet"])) {
    $palets = json_decode($_GET["palet"]);
}

//$pais = $_GET["pais"];
$tipoEnvio = "PUENTE";
$poblacion = str_replace("'", "''", $poblacion);
$poblacion_remitente = str_replace("'", "''", $poblacion_remitente);

$resultado = array();
$tempRes = [];

//averiguamos si es un puente, recogida o intercity
$consulta = "select codigopostal, poblacion from clientes where idcliente = '$idCliente'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $CP_CLI = $pos[0];
    $POBLACION_CLI = $pos[1];
}
//puente?
if ($codigoPostal != $CP_CLI && $poblacion != $POBLACION_CLI && $cp_remitente == $CP_CLI && $poblacion_remitente == $POBLACION_CLI) {
    $tipoEnvio = "PUENTE";
    //recogida?
} else if ($codigoPostal == $CP_CLI && $poblacion == $POBLACION_CLI && $cp_remitente != $CP_CLI && $poblacion_remitente != $POBLACION_CLI) {
    $tipoEnvio = "RECOGIDA";
    //intercity?
} else if ($codigoPostal != $CP_CLI && $poblacion != $POBLACION_CLI && $cp_remitente != $CP_CLI && $poblacion_remitente != $POBLACION_CLI) {
    $tipoEnvio = "INTERCITY";
}

$tempRes["TIPOENVIO"] = $tipoEnvio;
//var_dump($tipoEnvio);
//var_dump($internacional);
//1 enrutamos con los datos del cliente.
if ($tipoEnvio == "PUENTE") {
    $miRuta = new Enrutamiento($_SESSION["idCliente"], "E", 1, 1, 1, 1);
    $miRuta->crearValoresExtra($idDireccion, 0, 0, 0, $codigoPostal, "", $servicio, $peso, 0, 0, 0, 0, 0, "", "", $idCliente);
    $idRuta = $miRuta->enrutar("E");
    $idRuta = $idRuta["ruta"];
} else {
    $miRuta = new Enrutamiento($_SESSION["idCliente"], "R", 1, 1, 1, 1);
    $miRuta->crearValoresExtra("", 0, 0, 0, $poblacion_remitente, "", $servicio, $peso, 0, 0, 0, 0, 0, "", "", $idCliente);
    $idRuta = $miRuta->enrutar("R");
    $idRuta = $idRuta["ruta"];
}
$tempRes["RUTA"] = $idRuta;
if (isset($_GET["palet"])) {
    $tempRes["RUTA"] = "4";
    $idRuta = "4";
    $internacional = false;
}

//2 Averiguamos info del cliente.
$consulta = "select c.`comision`,
       c.`minimo`,
       c.`carburante`,
       c.`mincarburante`,
       c.`reexpedicion`,
       c.`tarifapagados`,
       c.`tarifadebidos`,
       c.`porseguro`,
       c.`minimoseguro`,
       c.`porportes`,
       c.`minimoportes`,
       c.`poranticipos`,
       c.`minimoanticipos`,
       c.`carbespecifico`,
       c.`articuloreexpedicion`,
       c.`exentoimpuestos`,
       c.`precioreexpedicion`,
       c.`descuento1`,
       c.`tipoporportes`,
       c.`tarifapaleteria`,
       c.`carburantepalet`,
       c.`mincarburantepalet`,
       c.`carbespecificopalet`,
       c.`porportespalet`,
       c.`minimoportespalet`,
       c.`sabado`,
       c.`tarifadebidos`,
       c.`porseguro`,
       c.`minimoseguro`,
       c.`poranticipos`,
       c.`minimoanticipos`,
       c.`suple_daac`,
       c.`importesuple_daac`,
       c.`suple_follow`,
       c.`importesuple_follow`,
       c.`tarifainternacional`
from clientes c
where idcliente = '$idCliente'";

$result = mysqli_query($link, $consulta);

if ($pos = mysqli_fetch_array($result)) {
    $comision = $pos[0];
    $minimo = $pos[1];
    $carburante = $pos[2];
    $mincarburante = $pos[3];
    $reexpedicion = $pos[4];
    $tarifapagados = $pos[5];
    $tarifadebidos = $pos[6];
    $porseguro = $pos[7];
    $minimoseguro = $pos[8];
    $porportes = $pos[9];
    $minimoportes = $pos[10];
    $poranticipos = $pos[11];
    $minimoanticipos = $pos[12];
    $carbespecifico = $pos[13];
    $articuloreexpedicion = $pos[14];
    $exentoimpuestos = $pos[15];
    $precioreexpedicion = $pos[16];
    $descuento1 = $pos[17];
    $tipoporportes = $pos[18];
    $tarifapaleteria = $pos[19];
    $carburantepalet = $pos[20];
    $mincarburantepalet = $pos[21];
    $carbespecificopalet = $pos[22];
    $porportespalet = $pos[23];
    $minimoportespalet = $pos[24];

    //$sabado = $pos[25];
    $tarifadebidos = $pos[26];
    $porseguro = $pos[27];
    $minimoseguro = $pos[28];



    $poranticipos = $pos[29];
    $minimoanticipos = $pos[30];
    $suple_daac = $pos[31];
    $importesuple_daac = $pos[32];
    $suple_follow = $pos[33];
    $importesuple_follow = $pos[34];
    $tarifa_int = $pos[35];

    if ($demo == true || $demo == "true") {
        $porseguro = 0;
        $minimoseguro = 0;
        $comision = 0;
        $minimo = 0;
        $mincarburante = 0;
        $porseguro = 0;
        $minimoseguro = 0;
        $poranticipos = 0;
        $minimoanticipos = 0;
    }
}


//3 Canalizamos
//orgien
$consulta = "select c.`idZona`,
       c.`zonapallet`,
       c.`kms`,
       z.`posicionPrecio`,
       z.`IMPUESTOSESPEC`
from canalizaciones c
join zonas z
on c.`idZona` = z.`idZona`
where c.`idRuta` = '$idRuta' and
      c.`idPoblacion` =
      (
        select p.`idPoblacion`
        from poblaciones p
        where p.`codigoPostal` = '$cp_remitente' and
              p.`nombre` = '$poblacion_remitente'
        limit 1
      )";

$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $idZona_rem = $pos[0];
    $zonapallet_rem = $pos[1];
    $kms_rem = $pos[2];
    $posicion_rem = $pos[3];
    $impuestoEspecial_rem = $pos[4];
}

//destino
//echo $internacional . ">--";
if ($internacional) {
    if ($tipoEnvio == "PUENTE") {
        $pais = $paisDestino;
        $cp = $codigoPostal;
        $largo_cp = 0;
        //priemero saber el largo de CP
        $consulta = "SELECT LENGTH(pai.cppaisdesde)
                    FROM `paisesinternacional` pai
                    WHERE pai.`nombre` = '$pais'
                    ORDER BY 1 ASC
                    LIMIT 1";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            if ($pos[0] == NULL) {
                $largo_cp = 0;
            } else {
                $largo_cp = $pos[0];
            }
        }

        //si largo cp es = 0 significa que no hay expeciones.
        //cojo los servicios y las zonas asociadas a ellos.
        if ($largo_cp == 0) {
            $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` IS NULL AND
                       pai.`cppaishasta` IS NULL AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
            $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                        GROUP BY pai.`idservicioimpackta`
                        ORDER BY 6 ASC;";
            $arrayTemp = array();
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $idZona = $pos[6];
            }
        } else {
            //si tengo un cp valido
            if ($cp != -1) {
                $cp = substr($cp, 0, $largo_cp);
                $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` <= '$cp' AND
                       pai.`cppaishasta` >= '$cp' AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
                $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                            GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";
                $arrayTemp = array();
                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $idZona = $pos[6];
                }
                //si el array esta vacio significa que el cp no coincide con las exepciones, cargo default.
                if (empty($arrayTemp)) {
                    $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` IS NULL AND
                       pai.`cppaishasta` IS NULL AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
                    $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                                    GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";

                    $arrayTemp = array();
                    $result = mysqli_query($link, $consulta);
                    while ($pos = mysqli_fetch_array($result)) {
                        $idZona = $pos[6];
                    }
                }
            } else {
                //si no me han pasado el cp por post.
                $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
                $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                                GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";
                $arrayTemp = array();
                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $idZona = $pos[6];
                }
            }
        }
    } else if ($tipoEnvio == "RECOGIDA") {
        $pais = $paisOrigen;
        $cp = $cp_remitente;
        $largo_cp = 0;

        //priemero saber el largo de CP
        $consulta = "SELECT LENGTH(pai.cppaisdesde)
                    FROM `paisesinternacional` pai
                    WHERE pai.`nombre` = '$pais'
                    ORDER BY 1 ASC
                    LIMIT 1";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            if ($pos[0] == NULL) {
                $largo_cp = 0;
            } else {
                $largo_cp = $pos[0];
            }
        }

        //si largo cp es = 0 significa que no hay expeciones.
        //cojo los servicios y las zonas asociadas a ellos.
        if ($largo_cp == 0) {
            $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` IS NULL AND
                       pai.`cppaishasta` IS NULL AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
            $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                        GROUP BY pai.`idservicioimpackta`
                        ORDER BY 6 ASC;";
            $arrayTemp = array();
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $idZona = $pos[6];
            }
        } else {
            //si tengo un cp valido
            if ($cp != -1) {
                $cp = substr($cp, 0, $largo_cp);
                $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` <= '$cp' AND
                       pai.`cppaishasta` >= '$cp' AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
                $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                            GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";
                $arrayTemp = array();
                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $idZona = $pos[6];
                }
                //si el array esta vacio significa que el cp no coincide con las exepciones, cargo default.
                if (empty($arrayTemp)) {
                    $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` IS NULL AND
                       pai.`cppaishasta` IS NULL AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
                    $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                                    GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";

                    $arrayTemp = array();
                    $result = mysqli_query($link, $consulta);
                    while ($pos = mysqli_fetch_array($result)) {
                        $idZona = $pos[6];
                    }
                }
            } else {
                //si no me han pasado el cp por post.
                $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
                $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
                            AND idservicioimpackta = '$servicio'
                                GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";
                $arrayTemp = array();
                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $idZona = $pos[6];
                }
            }
        }
    } else if ($tipoEnvio == "INTERCITY") {
        //SE HACEN A MANO, informar del error y acabar el programa.
        $array = [];
        array_push($array, -3);
        array_push($array, "");
        array_push($array, 0);
        echo json_encode($array);
        exit();
    }
} else {
    $consulta = "select c.`idZona`,
       c.`zonapallet`,
       c.`kms`,
       z.`posicionPrecio`,
       z.`IMPUESTOSESPEC`
        from canalizaciones c
        join zonas z
        on c.`idZona` = z.`idZona`
        where c.`idRuta` = '$idRuta' and
      c.`idPoblacion` =
      (
        select p.`idPoblacion`
        from poblaciones p
        where p.`codigoPostal` = '$codigoPostal' and
              p.`nombre` = '$poblacion'
        limit 1
      )";
    //var_dump($consulta);
    $result = mysqli_query($link, $consulta);

    if ($pos = mysqli_fetch_array($result)) {
        $idZona_dest = $pos[0];
        $zonapallet_dest = $pos[1];
        $kms_dest = $pos[2];
        $posicion_dest = $pos[3];
        $impuestoEspecial_dest = $pos[4];
    }
    //var_dump($tipoEnvio);
    if ($tipoEnvio == "PUENTE") {
        $idZona = $idZona_dest;
        $zonapallet = $zonapallet_dest;
        $kms = $kms_dest;
        $impuestoEspecial = $impuestoEspecial_dest;
    } else if ($tipoEnvio == "RECOGIDA") {
        $idZona = $idZona_rem;
        $zonapallet = $zonapallet_rem;
        $kms = $kms_rem;
        $impuestoEspecial = $impuestoEspecial_rem;
    } else if ($tipoEnvio == "INTERCITY") {
        if ($posicion_dest > $posicion_rem) {
            $idZona = $idZona_rem;
            $zonapallet = $zonapallet_rem;
            $kms = $kms_rem;
            $impuestoEspecial = $impuestoEspecial_rem;
        } else {
            $idZona = $idZona_dest;
            $zonapallet = $zonapallet_dest;
            $kms = $kms_dest;
            $impuestoEspecial = $impuestoEspecial_dest;
        }
    }
}

$tempRes["ZONA"] = $idZona;
$tempRes["ZONA_P"] = $zonapallet;
$tempRes["KMS_dest"] = $kms_dest;
$tempRes["KMS_rem"] = $kms_rem;
$tempRes["IMP-ESP"] = $impuestoEspecial;

//Si se le aplica el daac
// if ($suple_daac == "1" || $suple_daac == 1) {
//     //consultamos en la bd si existe la poblacion (depende del tipo de envio)
//     if ($tipoEnvio == "PUENTE") {
//         $consulta = "SELECT COUNT(*) FROM `poblaciones_daac` p WHERE p.`nombre` = '$poblacion' AND p.`cp` = '$codigoPostal'";
//         $result = mysqli_query($link, $consulta);
//         if ($pos = mysqli_fetch_array($result)) {
//             $resultado_poblaciones_daac_destino = $pos[0];
//         }
//         $resultado_poblaciones_daac_origen = 0;
//     } else if ($tipoEnvio == "RECOGIDA") {
//         $consulta = "SELECT COUNT(*) FROM `poblaciones_daac` p WHERE p.`nombre` = '$poblacion_remitente' AND p.`cp` = '$cp_remitente'";
//         $result = mysqli_query($link, $consulta);
//         if ($pos = mysqli_fetch_array($result)) {
//             $resultado_poblaciones_daac_origen = $pos[0];
//         }
//         $resultado_poblaciones_daac_destino = 0;
//     } else if ($tipoEnvio == "INTERCITY") {
//         //aqui se pueden cargar 2 veces
//         $consulta = "SELECT COUNT(*) FROM `poblaciones_daac` p WHERE p.`nombre` = '$poblacion' AND p.`cp` = '$codigoPostal'";
//         $result = mysqli_query($link, $consulta);
//         if ($pos = mysqli_fetch_array($result)) {
//             $resultado_poblaciones_daac_destino = $pos[0];
//         }
//         $consulta = "SELECT COUNT(*) FROM `poblaciones_daac` p WHERE p.`nombre` = '$poblacion_remitente' AND p.`cp` = '$cp_remitente'";
//         $result = mysqli_query($link, $consulta);
//         if ($pos = mysqli_fetch_array($result)) {
//             $resultado_poblaciones_daac_origen = $pos[0];
//         }
//     }
//     $multiplicador = 0;
//     if ($resultado_poblaciones_daac_destino > 0) {
//         $multiplicador++;
//     }
//     if ($resultado_poblaciones_daac_origen > 0) {
//         $multiplicador++;
//     }
//     $importesuple_daac = $importesuple_daac * $multiplicador;
// }

//Reexp3
//Miramos si el servicio esta sujeto a reex3
// $consulta = "select sujetoreexpedicion3 from servicios where idservicio = '$servicio'";
// $result = mysqli_query($link, $consulta);
// if ($pos = mysqli_fetch_array($result)) {
//     $servicioSujetoReexpedicion3 = $pos[0];
// }

// if ($servicioSujetoReexpedicion3 == 1 || $servicioSujetoReexpedicion3 == '1') {
//     //consultamos si el cliente se le cobra la reexp3
//     $consulta = "SELECT reexpedicion3, importereexpedicion3 FROM `clientes` p WHERE p.`idcliente` = '$idCliente'";

//     $result = mysqli_query($link, $consulta);
//     if ($pos = mysqli_fetch_array($result)) {
//         $cobrar_reexp3 = $pos[0];
//         $preciocobrar_reexp3 = $pos[1];
//     }

//     if ($cobrar_reexp3 == 1 || $cobrar_reexp3 == '1') {
//         if ($tipoEnvio == "PUENTE" && floatval($kms_dest) > 0) {
//             $preciocobrar_reexp3 = $preciocobrar_reexp3;
//         } else if ($tipoEnvio == "RECOGIDA" && floatval($kms_rem) > 0) {
//             $preciocobrar_reexp3 = $preciocobrar_reexp3;
//         } else if ($tipoEnvio == "INTERCITY" && (floatval($kms_dest) > 0 || floatval($kms_rem) > 0)) {
//             $tempPrecio = 0;
//             if (floatval($kms_dest) > 0) {
//                 $tempPrecio += $preciocobrar_reexp3;
//             }
//             if (floatval($kms_rem) > 0) {
//                 $tempPrecio += $preciocobrar_reexp3;
//             }
//             $preciocobrar_reexp3 = $tempPrecio;
//         } else {
//             $preciocobrar_reexp3 = 0;
//         }
//     } else {
//         $preciocobrar_reexp3 = 0;
//     }
// }


//4 Averiguamos si es un envio de paleteria o paqueteria.
$consulta = "select tipo, kilometros from servicios where idservicio = '$servicio'";

$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $tipoServicio = $pos[0];
    $cuentanKM = $pos[1];
}

$tempRes["TIPO_SERVICIO"] = $tipoServicio;

//5 hacemos el volumetrico de las medidas y nos quedamos con el mayor que resulte.
$consulta = "SELECT corte, 
        cubi_men_corte, 
        cubi_may_corte  
        from cubicajes 
        WHERE codigocli='$idCliente' AND
        articulo='$servicio' AND
        zona='$idZona'";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $corte = $pos[0];
    $cubi_men_corte = $pos[1];
    $cubi_may_corte = $pos[2];
}

//6 Medidas y bultos. Si tenemos mas de un bulto hay que convertirlo en un unico butlo
//evaluar cual pesa mas y me lo quedo como peso de referencia.

/*
 * Esto si ponemos + de un bulto
 */
$medidasTotales = 0;
$altotemp = 0;
$anchotemp = 0;
$largotemp = 0;
$pesotemp = 0;
$tempVolumen = 0;
for ($i = 0; $i < count($infoBultos); $i++) {
    $altotemp = $infoBultos[$i]->alto;
    $anchotemp = $infoBultos[$i]->ancho;
    $largotemp = $infoBultos[$i]->largo;
    $pesotemp += $infoBultos[$i]->peso;

    $tempVolumen += $altotemp * $anchotemp * $largotemp;
}

$peso = $pesotemp;


$medidasTotales = $tempVolumen;

$medidasTotales = pow($medidasTotales, (1 / 3));

$alto = $medidasTotales;
$largo = $medidasTotales;
$ancho = $medidasTotales;

$medidasTotales = ($medidasTotales + $medidasTotales + $medidasTotales);

if ($medidasTotales > 0) {
    if ($medidasTotales < $corte) {
        $factorMultiplicador = $cubi_men_corte;
    } else {
        $factorMultiplicador = $cubi_may_corte;
    }
}

$pesoPorCubicaje = (($alto / 100) * ($ancho / 100) * ($largo / 100)) * $factorMultiplicador;
$tempRes["PESO"] = $peso;
$tempRes["PESO_CUB"] = $pesoPorCubicaje;

if ($peso > $pesoPorCubicaje) {
    $peso = $peso;
} else {
    $peso = $pesoPorCubicaje;
}

// $tempRes["PORTES_DEB"] = $portesDebidos;

//7 ramificamos: por tipo de servicio
if (strtoupper($tipoServicio) == 'PAQUETERIA') {
    if ($internacional) {
        $consulta = "select t.`PRECIO_NORMAL`,
       t.`PESOBASE`,
       t.`TARIFICARxBULTOS`,
       t.`PRECIOBULTO`,
       t.`PRECIO_EXCESO`,
       t.`PRECIO_KILOMETROS`,
       t.`ARTICULO_EXCESO`,
       t.`ART_KILOMETROS`,
       t.`ART_SABADO`,
       t.`PRECIO_SABADO`
        from `tarifas_tde_int` t
        where t.`CODIGO` = '$tarifa_int' and
      t.`CODIGOZONA` = '$idZona' and
      t.`SERVICIO` = '$servicio';";

        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $PRECIO_NORMAL = $pos[0];
            $PESOBASE = $pos[1];
            $TARIFICARxBULTOS = $pos[2];
            $PRECIOBULTO = $pos[3];
            $PRECIO_EXCESO = $pos[4];
            $PRECIO_KILOMETROS = $pos[5];
            $ARTICULO_EXCESO = $pos[6];
            $ART_KILOMETROS = $pos[7];
            $ART_SABADO = $pos[8];
            $PRECIO_SABADO = $pos[9];
            $existenRegistros = 1;
        }
        if ($existenRegistros == 0) {
            $array = [];
            array_push($array, -3);
            array_push($array, "");
            array_push($array, 0);
            echo json_encode($array);
            exit();
        }
    } else {
        //vemos si son con portes debidos (cambia la tarifa.)
        if ($portesDebidos == "true") {
            //cambiamos la tarifa a debidos.
            $tarifapagados = $tarifadebidos;
        }
        $existenRegistros = 0;
        //7.1 Miramos si tarifica por bultos
        $consulta = "select t.`PRECIO_NORMAL`,
       t.`PESOBASE`,
       t.`TARIFICARxBULTOS`,
       t.`PRECIOBULTO`,
       t.`PRECIO_EXCESO`,
       t.`PRECIO_KILOMETROS`,
       t.`ARTICULO_EXCESO`,
       t.`ART_KILOMETROS`,
       t.`ART_SABADO`,
       t.`PRECIO_SABADO`
        from `tarifas_tde` t
        where t.`CODIGO` = '$tarifapagados' and
      t.`CODIGOZONA` = '$idZona' and
      t.`SERVICIO` = '$servicio';";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $PRECIO_NORMAL = $pos[0];
            $PESOBASE = $pos[1];
            $TARIFICARxBULTOS = $pos[2];
            $PRECIOBULTO = $pos[3];
            $PRECIO_EXCESO = $pos[4];
            $PRECIO_KILOMETROS = $pos[5];
            $ARTICULO_EXCESO = $pos[6];
            $ART_KILOMETROS = $pos[7];
            $ART_SABADO = $pos[8];
            $PRECIO_SABADO = $pos[9];
            $existenRegistros = 1;
        }
        if ($existenRegistros == 0) {
            $array = [];
            array_push($array, -3);
            array_push($array, "");
            array_push($array, 0);
            echo json_encode($array);
            exit();
        }
    }
    //tarifica por bultos  
    //7.2
    $tempRes["TARIFICARxBULTOS"] = $TARIFICARxBULTOS;
    $tempRes["PRECIO_NORMAL"] = $PRECIO_NORMAL;

    if (intval($TARIFICARxBULTOS) == 1) {

        //el precio final (falta carburante...) es el precioporbulto * numero de bultos
        $precio = $PRECIOBULTO * count($infoBultos); //ponemos 1 por que en el formulario actual no se puede indicar el numero de bultos.
        if ($_SESSION["demo"] != "true") {
            $valorServicio = $precio;
        }
    }
    //no tarifica por bultos
    //7.3
    else {
        //si el valor de $PRECIO_NORMAL es null, tengo que mirar en tarifas_tde_tramo
        //7.4
        if ($PRECIO_NORMAL === NULL || $PRECIO_NORMAL == 0) {

            //miramos en tramos
            if ($internacional) {
                $consulta = "select t.`PRECIO`,
                t.`HASTAPESO`
                from `tarifas_tde_tramos_int` t
                where t.`CODIGO` = '$tarifa_int' and
                t.`CODIGOZONA` = '$idZona' and
                t.`SERVICIO` = '$servicio' and 
                hastapeso >= '$peso' limit 1;";
            } else {
                $consulta = "select t.`PRECIO`,
                t.`HASTAPESO`
                from `tarifas_tde_tramos` t
                where t.`CODIGO` = '$tarifapagados' and
                t.`CODIGOZONA` = '$idZona' and
                t.`SERVICIO` = '$servicio' and 
                hastapeso >= '$peso' limit 1;";
            }
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {

                $precio = $pos[0];
                $valorServicio = $precio;

                $HASTAPESO = $pos[1];
            } else {
                if ($PRECIO_EXCESO === NULL) {
                    $precio = -1; //excede el peso en tramos y no tiene precio por exceso
                } else {
                    if ($internacional) {
                        //ticket 8246. 
                        $array = [];
                        array_push($array, -1);
                        array_push($array, "");
                        array_push($array, 0);
                        echo json_encode($array);
                        exit();
                        // $consulta = "select max(t.`HASTAPESO`) from `tarifas_tde_tramos_int` t
                        //         where t.`CODIGO` = '$tarifa_int' and
                        //         t.`CODIGOZONA` = '$idZona' and
                        //         t.`SERVICIO` = '$servicio'";
                        // //var_dump($consulta);
                        // $result = mysqli_query($link, $consulta);
                        // if ($pos = mysqli_fetch_array($result)) {
                        //     $HASTAPESO = $pos[0];
                        // }
                        // $peso1 = $peso - $HASTAPESO;
                        // $peso1 = ceil($peso1);
                        // $precio += $peso1 * $PRECIO_EXCESO;
                        // $valorExcesoPeso = $peso1 * $PRECIO_EXCESO;
                        // if ($HASTAPESO == NULL) {
                        //     $array = [];
                        //     array_push($array, -3);
                        //     array_push($array, "");
                        //     array_push($array, 0);
                        //     echo json_encode($array);
                        //     exit();
                        // }
                        // $consulta = "select t.`PRECIO` from `tarifas_tde_tramos_int` t
                        // where t.`CODIGO` = '$tarifapagados' and
                        // t.`CODIGOZONA` = '$idZona' and
                        // t.`SERVICIO` = '$servicio' and 
                        // t.`HASTAPESO` = $HASTAPESO ";

                        // $result = mysqli_query($link, $consulta);
                        // if ($pos = mysqli_fetch_array($result)) {
                        //     $precio_HASTAPESO = $pos[0];
                        // }
                        // $precio += $precio_HASTAPESO;
                        // $valorServicio = $precio_HASTAPESO;
                        // $tempRes["PRECIO_SERVICIO"] = $valorServicio;
                    } else {
                        $consulta = "select max(t.`HASTAPESO`) from `tarifas_tde_tramos` t
                                where t.`CODIGO` = '$tarifapagados' and
                                t.`CODIGOZONA` = '$idZona' and
                                t.`SERVICIO` = '$servicio'";

                        $result = mysqli_query($link, $consulta);
                        if ($pos = mysqli_fetch_array($result)) {
                            $HASTAPESO = $pos[0];
                        }
                        $peso1 = $peso - $HASTAPESO;
                        $peso1 = ceil($peso1);
                        $precio += $peso1 * $PRECIO_EXCESO;
                        $valorExcesoPeso = $peso1 * $PRECIO_EXCESO;
                        if ($HASTAPESO == NULL) {
                            $array = [];
                            array_push($array, -3);
                            array_push($array, "");
                            array_push($array, 0);
                            echo json_encode($array);
                            exit();
                        }
                        $consulta = "select t.`PRECIO` from `tarifas_tde_tramos` t
                        where t.`CODIGO` = '$tarifapagados' and
                        t.`CODIGOZONA` = '$idZona' and
                        t.`SERVICIO` = '$servicio' and 
                        t.`HASTAPESO` = $HASTAPESO ";

                        $result = mysqli_query($link, $consulta);
                        if ($pos = mysqli_fetch_array($result)) {
                            $precio_HASTAPESO = $pos[0];
                        }
                        $precio += $precio_HASTAPESO;
                        if ($_SESSION["demo"] != "true") {
                            $valorServicio = $precio_HASTAPESO;
                        }
                        $tempRes["PRECIO_SERVICIO"] = $valorServicio;
                    }

                    $tempRes["valorExcesoPeso"] = $valorExcesoPeso;
                }
            }
        }
        //restamos al 'peso' el peso base y multiplicamos. El resto (ceil) se multiplica por el precioexceso. NOTA: si el precio es 0 es que es 0 no se cobra.
        //7.5
        else {
            $subTotal_pesoBase = $PRECIO_NORMAL;
            if ($_SESSION["demo"] != "true") {
                $valorServicio = $subTotal_pesoBase;
            }
            $peso1 = $peso - $PESOBASE;

            //si el peso base es mayor que el peso declarado o calculado me quedo con el peso base.
            if ($peso1 < 0) {
                $subTotal_pesoExceso = 0;
            } else {
                $subTotal_pesoExceso = ceil($peso1) * $PRECIO_EXCESO;
            }

            $precio = $subTotal_pesoExceso + $valorServicio;
            if ($_SESSION["demo"] != "true") {
                $valorServicio = $valorServicio + $subTotal_pesoExceso;
            }
        }
    }
    $tempRes["PRECIO_SERVICIO"] = $valorServicio;

    //8 aplicamos si hubiera, los km
    if ($cuentanKM == "S" || ($servicio == "014" && ($sabado == "S" || $sabado == "true"))) {
        $precio += ($PRECIO_KILOMETROS * $kms_dest);
        $valorKM = ($PRECIO_KILOMETROS * $kms_dest);
    } else {
        $valorKM = 0;
    }

    $tempRes["PRECIO_KILOMETROS"] = $PRECIO_KILOMETROS;
    $tempRes["valorKM"] = $valorKM;

    $diaActual = date("d");
    $mesActual = date("m");
    $anoActual = date("Y");
    $horaActual = date("G");
    $minutoActual = date("i");

    $cobrarZona = 0;
    $cobrarKMSRem = 0;
    $tempRes["COBRAR_ZONA"] = 0;
    $ART_COBRAR_ZONA = "RE22";
    $tempRes["COBRAR_KMS_REM"] = 0;
    $ART_COBRAR_KMS_REM = "201";


    if (($tipoEnvio == "RECOGIDA" || $tipoEnvio == "INTERCITY")) {
        if ($horaDesde1 != NULL && $horaHasta1 != NULL) {
            //Las recogidas solicitadas a partir de las 12:30 para el mismo día tienen un cargo adicional. (ZONA)
            if ((($horaActual > 12) || ($horaActual == 12 && $minutoActual >= 30)) && $diaActual == $dia && $mesActual == $mes && $anoActual == $ano && $idRuta != 4) {
                $tempRes["COBRAR_ZONA"] = 1;
                $cobrarZona = 1;
                $tempRes["COBRAR_KMS_REM"] = 0;
                $cobrarKMSRem = 0;
            }

            //Las recogidas para hoy con KM tiene cargo de zona. (ZONA y KMS)
            if ($kms_rem > 0 && $diaActual == $dia && $mesActual == $mes && $anoActual == $ano && $idRuta != 4) {
                $tempRes["COBRAR_ZONA"] = 1;
                $cobrarZona = 1;
                $tempRes["COBRAR_KMS_REM"] = 1;
                $cobrarKMSRem = 1;
            }

            //Con KMS, a futuro y fuera horario ruta (KMS);
            if (
                $kms_rem > 0
                && ($diaActual != $dia || $mesActual != $mes || $anoActual != $ano)
                && $horaDesde1 >= "09:00"
                && $horaHasta1 <= "14:00"
                && $horaHasta1 - $horaDesde1 >= 4
            ) {
                $tempRes["COBRAR_ZONA"] = 0;
                $cobrarZona = 0;
                $tempRes["COBRAR_KMS_REM"] = 0;
                $cobrarKMSRem = 0;
            } else {
                $tempRes["COBRAR_ZONA"] = 0;
                $cobrarZona = 0;
                $tempRes["COBRAR_KMS_REM"] = 1;
                $cobrarKMSRem = 1;
            }
        } else {
            $array = [];
            array_push($array, -2);
            array_push($array, "");
            array_push($array, 0);
            //var_dump($tempRes);
            echo json_encode($array);
            exit();
        }
    }

    if ($cobrarZona == 1) {
        $precioZona = 2.5;
        $precio += $precioZona;
    } else {
        $precioZona = 0;
    }

    $tempRes["precioZona"] = $precioZona;


    if ($cobrarKMSRem == 1) {
        $consulta = "select precio from `tarifas_urb` where codigo = '$tarifapagados' and servicio = '201';";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $precioKmRecogida = $pos[0];
        }
        $precioKMSRem = $precioKmRecogida * $kms_rem;
        $precio += $precioKMSRem;
    } else {
        $precioKMSRem = 0;
    }

    $tempRes["precioKMSRem"] = $precioKMSRem;
    $tempRes["servicio-KMSRem"] = 201;


    //aplicamos los cargos (si existen) de los servicios complementarios.
    //reembolso
    if ($reembolso == "") {
        $reembolso = 0;
    }

    if ($reembolso == 0) {
        //no hacemos nada
    } else {
        //calculamos el precio del reembolso
        if ($reembolso > 0) {
            $precioReembolso = (($comision * $reembolso) / 100);
            if ($precioReembolso < $minimo) {
                $precioReembolso = $minimo;
            }
            $precio += $precioReembolso;
            $valorReembolso = $precioReembolso;
        }
    }
    $ART_REEMBOLSO = '901';
    $tempRes["ART_REEMBOLSO"] = $ART_REEMBOLSO;
    $tempRes["valorReembolso"] = $valorReembolso;


    //anticipo
    if ($anticipo == "") {
        $anticipo = 0;
    }

    if ($anticipo == 0) {
        //no hacemos nada
    } else {
        //calculamos el precio del reembolso
        if ($anticipo > 0) {
            $precioAnticipo = (($poranticipos * $anticipo) / 100);
            if ($precioAnticipo < $minimoanticipos) {
                $precioAnticipo = $minimoanticipos;
            }
            $precio += $precioAnticipo;
            $valorAnticipo = $precioAnticipo;
        }
    }
    $ART_ANTICIPO = '902';
    $tempRes["ART_ANTICIPO"] = $ART_ANTICIPO;
    $tempRes["valorAnticipo"] = $valorAnticipo;

    //valor asegurado

    if ($valor == "") {
        $valor = 0;
    }

    if ($valor == 0) {
        //no hacemos nada
    } else {
        //calculamos el precio del reembolso
        if ($valor > 0) {
            $precioValorAsegurado = (($porseguro * $valor) / 100);
            if ($precioValorAsegurado < $minimoseguro) {
                $precioValorAsegurado = $minimoseguro;
            }
            $precio += $precioValorAsegurado;
            $valorValorAsegurado = $precioValorAsegurado;
        }
    }
    $ART_VALOR_ASEGURADO = '904';
    $tempRes["ART_VALOR_ASEGURADO"] = $ART_VALOR_ASEGURADO;
    $tempRes["valorValorAsegurado"] = $valorValorAsegurado;


    //RETORNO
    if ($retorno == "true") {
        $tempPrecio = 0;
        $consulta = "select PRECIO from `tarifas_urb` where codigo = '$tarifapagados' AND SERVICIO = '934'";

        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $tempPrecio = $pos[0];
        }
        $precioRetorno = $tempPrecio;
        $precio += $tempPrecio;
    } else {
        $precioRetorno = 0;
    }
    $ART_RETORNO = '934';
    $tempRes["ART_RETORNO"] = $ART_RETORNO;
    $tempRes["precioRetorno"] = $precioRetorno;

    //SMS

    if ($SMS == "true") {
        $tempPrecio = 0;
        $consulta = "select PRECIO from `tarifas_urb` where codigo = '$tarifapagados' AND SERVICIO = '930'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $tempPrecio = $pos[0];
        }
        $precioSMS = $tempPrecio;
        $precio += $tempPrecio;
    } else {
        $precioSMS = 0;
    }
    $ART_SMS = '930';
    $tempRes["ART_SMS"] = $ART_SMS;
    $tempRes["precioSMS"] = $precioSMS;

    //ALB. CLI

    if ($albaran == "true") {
        $tempPrecio = 0;
        $consulta = "select PRECIO from `tarifas_urb` where codigo = '$tarifapagados' AND SERVICIO = '936'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $tempPrecio = $pos[0];
        }
        $precioAlb_cliente = $tempPrecio;
        $precio += $tempPrecio;
    } else {
        $precioAlb_cliente = 0;
    }
    $ART_ALB_CLIENTE = '936';
    $tempRes["ART_ALB_CLIENTE"] = $ART_ALB_CLIENTE;
    $tempRes["precioAlb_cliente"] = $precioAlb_cliente;

    //SABADO
    //var_dump("SABADO ".$sabado);
    if ($sabado == "S" || $sabado == "true") {
        $tempPrecio = 0;
        $consulta = "select PRECIO from `tarifas_urb` where codigo = '$tarifapagados' AND SERVICIO = '926'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $tempPrecio = $pos[0];
        }
        $precioSabado = $tempPrecio;
        $precio += $tempPrecio;
    } else {
        $precioSabado = 0;
        $PRECIO_SABADO = 0;
    }
    $ART_SABADO = '926';
    $tempRes["ART_SABADO"] = $ART_SABADO;
    $tempRes["precioSabado"] = $precioSabado;


    //CANARIAS
    if ($idZona_rem == "CAN" || $idZona_rem == "CAM" || $idZona == "CAN" || $zonaOrigen == "CAM") {
        $tempPrecio = 23.50;
        $precioAduana = $tempPrecio;
        $precio += $tempPrecio;
    } else {
        $precioAduana = 0;
        $PRECIO_ADUANA = 0;
    }
    $ART_ADUANA = 'TR31';
    $tempRes["ART_ADUANA"] = $ART_ADUANA;
    $tempRes["precioAduana"] = $precioAduana;

    //GESTION DESTINO

    if ($gestionOrigen == "true") {
        $tempPrecio = 0;
        $consulta = "select PRECIO from `tarifas_urb` where codigo = '$tarifapagados' AND SERVICIO = '950'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $tempPrecio = $pos[0];
        }
        $precioGestionD = $tempPrecio;
        $precio += $tempPrecio;
    } else {
        $precioGestionD = 0;
    }
    $ART_GESTION_D = '950';
    $tempRes["ART_GESTION_D"] = $ART_GESTION_D;
    $tempRes["precioGestionD"] = $precioGestionD;


    //EXTRACARGOS 2020
    //DAAC
    if ($suple_daac == "1" || $suple_daac == 1) {
        $tempPrecio = 0;
        $tempPrecio = $importesuple_daac;

        $precioDAAC = $tempPrecio;
        $precio += $tempPrecio;
    } else {
        $precioDAAC = 0;
    }
    $ART_DAAC = 'XXX';
    $tempRes["ART_DAAC"] = $ART_DAAC;
    $tempRes["precioDAAC"] = $precioDAAC;

    //FOLLOW
    if ($follow == "S" || $follow == "true") {
        if ($suple_follow == "1" || $suple_follow == 1) {
            $tempPrecio = 0;
            $tempPrecio = $importesuple_follow;

            $precioFollow = $tempPrecio;
            $precio += $tempPrecio;
        } else {
            $precioFollow = 0;
        }
    }
    $ART_FOLLOW = 'YYY';
    $tempRes["ART_FOLLOW"] = $ART_FOLLOW;
    $tempRes["precioFollow"] = $precioFollow;

    //reex3 
    $precio += $preciocobrar_reexp3;
    $tempRes["preciocobrar_reexp3"] = $preciocobrar_reexp3;

    //9 aplicamos S. valor porte

    if ($porportes > 0) {
        $precioSeguroValorPorte = (($porportes * $precio) / 100);
        if ($precioSeguroValorPorte < $minimoportes) {
            $precioSeguroValorPorte = $minimoportes;
        }

        if (!$_SESSION["demo"] == "true") {
            //$precio += $precioSeguroValorPorte;
            $valorSeguroValorPorte = $precioSeguroValorPorte;
        }
    }
    $tempRes["valorSeguroValorPorte"] = $valorSeguroValorPorte;



    //10 aplicamos el carburante
    //consultamos si el servcio se considera el carburante.
    //calculamos la base para el carburante
    $baseCarburante = 0;

    if ($internacional) {
        //var_dump($tarifa_int);
        $consulta = "select vf.`impcarb_intstand`, vf.`impcarb_intexpre` from `variablesfacturacion` vf";

        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $carb_standar = $pos[0];
            $carb_express = $pos[1];
        }

        if ($servicio == "3100" || $servicio == "3101") {
            $carb = $carb_express;
        }

        if ($servicio == "3200" || $servicio == "3201" || $servicio == "3300" || $servicio == "3301" || $servicio == "3400" || $servicio == "3401" || $servicio == "3500" || $servicio == "3501" || $servicio == "3600" || $servicio == "3601") {
            $carb = $carb_standar;
        }

        if ($demo == true || $demo == "true") {
            $baseCarburante = 0;
            $precioCarburante = 0;
            //$precio += $precioCarburante;
        } else {
            $baseCarburante = $precio;
            $precioCarburante = ($baseCarburante * $carb) / 100;
            //$precio += $precioCarburante;
        }
    } else {
        $consulta = "select vf.`carburanteA`, vf.`CarburanteB`, vf.`AUTSEGUROPOR` from `variablesfacturacion` vf";

        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $carburanteA = $pos[0];
            $carburanteB = $pos[1];
            $articuloSeguroValorPorte = $pos[2];
        }

        //2020
        //follow
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '935'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $precioFollow;
            }
        }
        //var_dump("precioFollow " .$exentoCarbur );
        //var_dump($baseCarburante );
        //daac
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '958'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $precioDAAC;
            }
        }
        //var_dump("precioDAAC " .$exentoCarbur );
        //var_dump($baseCarburante );
        //reexp3
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '957'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $preciocobrar_reexp3;
            }
        }
        //var_dump("preciocobrar_reexp3 " .$exentoCarbur );
        //var_dump($baseCarburante );

        $consulta = "select s.`kilometros`,
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$servicio'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $afectanKM = $pos[0];
            $tempRes["afectanKM"] = $afectanKM;
            $exentoCarbur = $pos[1];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $valorServicio;
            }
        }
        //var_dump("valorServicio " .$exentoCarbur );
        //var_dump($baseCarburante );

        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ARTICULO_EXCESO'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $valorExcesoPeso;
            }
        }
        //var_dump("valorExcesoPeso " .$exentoCarbur );
        //var_dump($baseCarburante );

        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_KILOMETROS'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0 && $afectanKM == "S") {
                $baseCarburante += $valorKM;
            }
        }
        //var_dump("valorKM " .$exentoCarbur );
        //var_dump($baseCarburante );

        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$articuloSeguroValorPorte'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $valorSeguroValorPorte;
            }
        }
        //var_dump("valorSeguroValorPorte " .$exentoCarbur );
        //var_dump($baseCarburante );
        //reembolso
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_REEMBOLSO'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $valorReembolso;
            }
        }
        //var_dump("valorReembolso " .$exentoCarbur );
        //var_dump($baseCarburante );
        //anticipo
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_ANTICIPO'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $valorAnticipo;
            }
        }
        //var_dump("valorAnticipo " .$exentoCarbur );
        //var_dump($baseCarburante );
        //valor asegurado
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_VALOR_ASEGURADO'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $valorValorAsegurado;
            }
        }
        //var_dump("valorValorAsegurado " .$exentoCarbur );
        //var_dump($baseCarburante );
        //retorno
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_RETORNO'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $precioRetorno;
            }
        }
        //var_dump("precioRetorno " .$exentoCarbur );
        //var_dump($baseCarburante );
        //SMS
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_SMS'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $precioSMS;
            }
        }
        //var_dump("precioSMS " .$exentoCarbur );
        //var_dump($baseCarburante );
        //ALB CLI
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_ALB_CLIENTE'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $precioAlb_cliente;
            }
        }
        //var_dump("precioAlb_cliente " .$exentoCarbur );
        //var_dump($baseCarburante );
        //sabado
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_SABADO'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $PRECIO_SABADO;
            }
        }
        //var_dump("PRECIO_SABADO " .$exentoCarbur );
        //var_dump($baseCarburante );
        //gestion D
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_GESTION_D'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $precioGestionD;
            }
        }
        //var_dump("precioGestionD " .$exentoCarbur );
        //var_dump($baseCarburante );
        //cobrar zona
        $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_COBRAR_ZONA'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $exentoCarbur = $pos[0];
            if (intval($exentoCarbur) == 0) {
                $baseCarburante += $precioZona;
            }
        }
        //var_dump("precioZona " .$exentoCarbur );
        //var_dump($baseCarburante );
        //cobrar kms rem
        if ($cobrarKMSRem == 1) {
            $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$ART_COBRAR_KMS_REM'";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $exentoCarbur = $pos[0];
                if (intval($exentoCarbur) == 0) {
                    $baseCarburante += $precioKMSRem;
                }
            }
        }
        //var_dump("precioKMSRem" .$exentoCarbur );
        $tempRes["CARBURANTE"] = $carburante;
        //var_dump($baseCarburante );

        if (strtoupper($carburante) == "E") {
            //exento!
        } else if (strtoupper($carburante) == "C") {
            $precioCarburante = (($carbespecifico * $baseCarburante) / 100);
            if ($precioCarburante < $mincarburante) {
                $precioCarburante = $mincarburante;
            }
            //  $precio += $precioCarburante;
        } else if (strtoupper($carburante) == "A" || strtoupper($carburante) == "B") {
            //de variables facturacion


            if (strtoupper($carburante) == "A") {
                $precioCarburante = (($carburanteA * $baseCarburante) / 100);
                if ($precioCarburante < $mincarburante) {
                    $precioCarburante = $mincarburante;
                }
                if ($_SESSION["demo"] != "true") {
                    //$precio += $precioCarburante;
                }
            } else {
                $precioCarburante = (($carburanteB * $baseCarburante) / 100);
                if ($precioCarburante < $mincarburante) {
                    $precioCarburante = $mincarburante;
                }
                if ($_SESSION["demo"] != "true") {
                    //$precio += $precioCarburante;
                }
            }
        }
    }
    $tempRes["precioCarburante"] = $precioCarburante;

    //posibles descuentos
    if ($demo == true || $demo == "true") {
        $link2 = new mysqli($ip, "crm2022", "#H0OxrJ8BLg3", "crm", "3308");
        $sql = "select descuentoNacional, descuentoInternacional from clientesusuariosdemo where idClienteDemo = ?";

        $sentencia = $link2->prepare($sql);
        $sentencia->bind_param('s', $_SESSION["idCliente"]);
        $sentencia->execute();
        $sentencia->bind_result($descuentoNacional, $descuentoInternacional);

        //plan selecionado por defecto.
        while ($sentencia->fetch()) {
            $tempArray2 = array('descuentoNacional' => $descuentoNacional, 'descuentoInternacional' => $descuentoInternacional);
            array_push($respuesta, $tempArray2);
        }
        $sentencia->close();
        $descuentos["descuentoNacional"] = $descuentoNacional;
        $descuentos["descuentoInternacional"] = $descuentoInternacional;
    }
}
//paleteria
else {
    //8 cargamos el valor del servicio por sus lineas
    //definimos la zona origen, en nuestro caso, para puente es : PZ41
    $warning = [];

    //3 Canalizamos destino
    $consulta = "select c.`idZona`,
        c.`zonapallet`,
        c.`kms`
        from canalizaciones c
        where c.`idRuta` = '4' and
        c.`idPoblacion` =
            (
                select p.`idPoblacion`
                from poblaciones p
                where p.`codigoPostal` = '$codigoPostal' 
                and p.`nombre` = '$poblacion'
                limit 1
              )";

    //var_dump($consulta);
    //
    //QUITAMOS ESTO DE LA SUBQUERY
    //and p.`nombre` = '$poblacion'
    $result = mysqli_query($link, $consulta);

    if ($pos = mysqli_fetch_array($result)) {
        $idZona_des = $pos[0];
        $zonapallet_des = $pos[1];
        $kms_des = $pos[2];
    }
    $tempRes["idZona_des"] = $idZona_des;
    $tempRes["zonapallet_des"] = $zonapallet_des;
    $tempRes["kms_des"] = $kms_des;

    //3 Canalizamos origen
    $consulta = "select c.`idZona`,
       c.`zonapallet`,
       c.`kms`
        from canalizaciones c
        where c.`idRuta` = '4' and
              c.`idPoblacion` =
              (
                select p.`idPoblacion`
                from poblaciones p
                where p.`codigoPostal` = '$cp_remitente' 
                and p.`nombre` = '$poblacion_remitente'
                limit 1
              )";
    //var_dump($consulta);
    //QUITAMOS ESTO DE LA SUBQUERY
    // and p.`nombre` = '$poblacion_remitente'

    $result = mysqli_query($link, $consulta);

    if ($pos = mysqli_fetch_array($result)) {
        $idZona_rem = $pos[0];
        $zonapallet_rem = $pos[1];
        $kms_rem = $pos[2];
    }
    $tempRes["idZona_rem"] = $idZona_rem;
    $tempRes["zonapallet_rem"] = $zonapallet_rem;
    $tempRes["kms_rem"] = $kms_rem;

    //var_dump(count($palets));
    if (count($palets) == 0) {
        $array = [];
        array_push($array, -1);
        array_push($array, "");
        array_push($array, 0);
        //var_dump($tempRes);
        echo json_encode($array);
        exit();
    } else {
        //var_dump($tipoEnvio);
        if ($tipoEnvio == "PUENTE") {
            for ($i = 0; $i < count($palets); $i++) {
                $consulta = "Select " . $palets[$i][0] .
                    " from tarifas_tde_palnac 
                     where codigo='$tarifapaleteria' and 
                     servicio='$servicio' and 
                     codigozonao='$idZona_rem' and 
                     codigozonad='$zonapallet_des'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $precio += ($pos[0] * $palets[$i][1]);
                }
            }
        } else if ($tipoEnvio == "RECOGIDA") {
            for ($i = 0; $i < count($palets); $i++) {
                $consulta = "Select " . $palets[$i][0] .
                    " from tarifas_tde_palnac 
                     where codigo='$tarifapaleteria' and 
                     servicio like '" . substr($servicio, 0, 3) . "%' and 
                     codigozonao='$zonapallet_rem' and 
                     codigozonad='$idZona_des'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $precio += ($pos[0] * $palets[$i][1]);
                }
            }
        } else if ($tipoEnvio == "INTERCITY") {
            for ($i = 0; $i < count($palets); $i++) {
                $consulta = "Select " . $palets[$i][0] .
                    " from tarifas_tde_palnac 
                     where codigo='$tarifapaleteria' and 
                     servicio like '" . substr($servicio, 0, 3) . "%' and 
                     codigozonao='$idZona_rem' and 
                     codigozonad='$idZona_des'";
                $result = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_array($result)) {
                    $precio += ($pos[0] * $palets[$i][1]);
                }
            }
        }

        if ($idZona_des == 55 || $idZona_des == 35 || $idZona_rem == 55 || $idZona_rem == 35) {
            $precio += 23.50;
        }
        //$zonaOrigen = "PZ41";
        $valorServicio = $precio;
        $tempRes["valorServicio"] = $valorServicio;
        if ($valorServicio == NULL) {
            $array = [];
            array_push($array, -1);
            array_push($array, "");
            array_push($array, 0);
            //var_dump($tempRes);
            echo json_encode($array);
            exit();
        }
    }

    //9 cargamos el valor del los servicios complementarios.
    if ($_GET["peticionDespaletizar"] == "true") {
        //despaletizar
        $consulta = "SELECT SERVICIO, T.PRECIO FROM TARIFAS_URB_PALNAC T JOIN SERVICIOS S On t.servicio=s.idservicio where s.idservicio='3000' and t.codigo='$tarifapaleteria'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $precio += $pos[1];
            $valorDespaletizar = $pos[1];
            $art_despaletizar = '3000';
        } else {
            array_push($warning, "despaletizar");
        }
    }

    if ($_GET["peticionTrampilla"] == "true") {
        //trampilla
        $consulta = "SELECT SERVICIO, T.PRECIO FROM TARIFAS_URB_PALNAC T JOIN SERVICIOS S On t.servicio=s.idservicio where s.idservicio='3001' and t.codigo='$tarifapaleteria'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result)) {
            $precio += $pos[1];
            $valorTrampilla = $pos[1];
            $art_trampilla = '3001';
        } else {
            array_push($warning, "trampilla");
        }
    }

    //        if (intval($_GET["peticionCitaPrevia"]) == 1) {
    //            //cita previa
    //            $consulta = "SELECT SERVICIO, T.PRECIO FROM TARIFAS_URB_PALNAC T JOIN SERVICIOS S On t.servicio=s.idservicio where s.idservicio='3002' and t.codigo='$tarifapaleteria'";
    //            $result = mysqli_query($link, $consulta);
    //            if ($pos = mysqli_fetch_array($result)) {
    //                $precio += $pos[1];
    //                $valorCitaPrevia = $pos[1];
    //                $art_citaPrevia = '3002';
    //            } else {
    //                array_push($warning, "Sin precio para cita previa.");
    //            }
    //        }
    //        
    //10 aplicamos S. valor porte
    if ($porportespalet > 0) {
        $precioSeguroValorPorte = (($porportespalet * $precio) / 100);
        if ($precioSeguroValorPorte < $minimoportespalet) {
            $precioSeguroValorPorte = $minimoportespalet;
        }
        //$precio += $precioSeguroValorPorte;
        $valorSeguroValorPorte = $precioSeguroValorPorte;
    }
    $tempRes["valorSeguroValorPorte"] = $valorSeguroValorPorte;


    //11 aplicamos el carburante
    //consultamos si el servcio se considera el carburante.
    //calculamos la base para el carburante
    $baseCarburante = 0;
    $consulta = "select vf.`carburanteapalet`, vf.`CarburanteBpalet`, vf.`AUTSEGUROPOR` from `variablesfacturacion` vf";

    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $carburanteA = $pos[0];
        $carburanteB = $pos[1];
        $articuloSeguroValorPorte = $pos[2];
    }

    $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$servicio'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $exentoCarbur = $pos[1];
        if (intval($exentoCarbur) == 0) {
            $baseCarburante += $valorServicio;
        }
    }

    $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$art_despaletizar'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $exentoCarbur = $pos[1];
        if (intval($exentoCarbur) == 0) {
            $baseCarburante += $valorDespaletizar;
        }
    }

    $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$art_trampilla'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $exentoCarbur = $pos[0];
        if (intval($exentoCarbur) == 0) {
            $baseCarburante += $valorTrampilla;
        }
    }

    $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$art_citaPrevia'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $exentoCarbur = $pos[0];
        if (intval($exentoCarbur) == 0) {
            $baseCarburante += $valorCitaPrevia;
        }
    }

    $consulta = "select 
                s.`exentoCarbur` 
            from servicios s 
            where idservicio = '$articuloSeguroValorPorte'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $exentoCarbur = $pos[0];
        if (intval($exentoCarbur) == 0) {
            $baseCarburante += $valorSeguroValorPorte;
        }
    }

    $tempRes["carburantepalet"] = $carburantepalet;

    if (strtoupper($carburantepalet) == "E") {
        //exento!
    } else if (strtoupper($carburantepalet) == "C") {
        $precioCarburante = (($carbespecificopalet * $baseCarburante) / 100);
        if ($precioCarburante < $mincarburantepalet) {
            $precioCarburante = $mincarburantepalet;
        }
        //$precio += $precioCarburante;
    } else if (strtoupper($carburantepalet) == "A" || strtoupper($carburantepalet) == "B") {
        //de variables facturacion


        if (strtoupper($carburantepalet) == "A") {
            $precioCarburante = (($carburanteA * $baseCarburante) / 100);
            if ($precioCarburante < $mincarburantepalet) {
                $precioCarburante = $mincarburantepalet;
            }
            //  $precio += $precioCarburante;
        } else {
            $precioCarburante = (($carburanteB * $baseCarburante) / 100);
            if ($precioCarburante < $mincarburantepalet) {
                $precioCarburante = $mincarburantepalet;
            }
            // $precio += $precioCarburante;
        }
    }
    $tempRes["precioCarburante"] = $precioCarburante;
}
$array = [];
array_push($array, round($precio, 2));
if (isset($warning)) {
    array_push($array, $warning);
} else {
    array_push($array, "");
}

if ($afectanKM == "S") {
    array_push($array, $kms);
} else {
    array_push($array, 0);
}


array_push($array, $tarifapagados);
array_push($array, $tipoEnvio);

if ($demo == "true" || $demo == true) {
    array_push($array, $descuentos);
}

//var_dump($tempRes);
echo json_encode($array);
