<?php

//error_reporting(0);
include('connect.php');

$response = [];
$origen;
$destinos;

if (isset($_POST["origen"])) {
    $origen = $_POST["origen"];
} else {
    exit();
}

if (isset($_POST["destinos"])) {
    $destinos = $_POST["destinos"];
} else {
    $destinos = [];
}

if (isset($_POST["trafico"])) {
    $trafico = $_POST["trafico"];
} else {
    exit();
}
$resumen = $_POST["resumen"];
$idDirecto = $_POST["id"];
$fecha = $_POST["dia"];
$idMensajero = $_POST["mensajero"];
$ids = [];
$ids_insertado = [];

//no existe el directo, lo creo todo nuevo
if ($idDirecto == 0) {
    $consultaInsert = "INSERT INTO 
                        `directo`
                      (
                        `idcliente`,
                        `idservicio`,
                        `remitente`,
                        `codigopostal`,
                        `poblacion`,
                        `direccion`,
                        `telefono`,
                        `email`,
                        `latitud`,
                        `longitud`,
                        `fecha_inicio`,
                        `idMensajero`,
                        `tipo`,
                        `idproveedor`,
                        `totalKMS`,
                        `totalTiempo`) 
                      VALUE (
                          '" . $_SESSION["idCliente"] . "',
                          'F001',
                          '" . $origen["origen"] . "',
                          '" . $origen["cpOrigen"] . "',   
                          '" . str_replace("'", "''", $origen["poblacionOrigen"]) . "',
                          '" . str_replace("'", "''", $origen["direccionOrigen"]) . "',  
                          '" . $origen["telefonoOrigen"] . "',
                          '" . $origen["emailOrigen"] . "',
                          '" . $origen["latitud"] . "',
                          '" . $origen["longitud"] . "',
                          '$fecha',
                          '$idMensajero',
                          'fijo','1',
                          " . $resumen["distancia"] . ",
                          " . $resumen["tiempo"] . "
                          );";
    $result = mysqli_query($link, $consultaInsert);

    //obtenemos el ID obtenido
    $lastId = $link->insert_id;
    $idDirecto = $lastId;

    $consultaInsertOrigenDL = "INSERT INTO 
                                `directolineas`
                              (
                                `iddirecto`,
                                `fecha`,
                                `prioridad`,
                                `idpaisdestino`,
                                `destinatario`,
                                `codigopostal`,
                                `poblacion`,
                                `direccion`,
                                `telefono`,
                                `movil`,
                                `email`,
                                `latitud`,
                                `longitud`
                                ) 
                              VALUE (
                                  " . $idDirecto . ",
                                  '" . $fecha . "',
                                  0,
                                  221,
                                  '" . str_replace("'", "''", $origen["origen"]) . "',
                                  '" . $origen["cpOrigen"] . "',   
                                  '" . str_replace("'", "''", $origen["poblacionOrigen"]) . "',
                                  '" . str_replace("'", "''", $origen["direccionOrigen"]) . "',  
                                  '" . $origen["telefonoOrigen"] . "',
                                  '" . $origen["telefonoOrigen"] . "',
                                  '" . $origen["emailOrigen"] . "',
                                  '" . $origen["latitud"] . "',
                                  '" . $origen["longitud"] . "'
                                );";
    $result = mysqli_query($link, $consultaInsertOrigenDL);
    for ($iix = 0; $iix < count($destinos); $iix++) {
        $coord = $destinos[$iix][14];
        $coord = json_decode($coord, true);
        $lat = $coord["lat"];
        $lon = $coord["lon"];
        $consultaInsertParadasDL = "INSERT INTO 
                                    `directolineas`
                                  (
                                    `iddirecto`,
                                    `fecha`,
                                    `prioridad`,
                                    `idpaisdestino`,
                                    `destinatario`,
                                    `codigopostal`,
                                    `poblacion`,
                                    `direccion`,
                                    `telefono`,
                                    `movil`,
                                    `email`,
                                    `latitud`,
                                    `longitud`,
                                    `km`
                                    ) 
                                  VALUE (
                                      " . $idDirecto . ",
                                      '" . $fecha . "',
                                      " . ($iix + 1) . ",
                                      221,
                                      '" . str_replace("'", "''", $destinos[$iix][1]) . "',
                                      '" . str_replace("'", "''", $destinos[$iix][2]) . "',   
                                      '" . str_replace("'", "''", $destinos[$iix][3]) . "',
                                      '" . str_replace("'", "''", $destinos[$iix][4]) . "',  
                                      '" . str_replace("'", "''", $destinos[$iix][5]) . "',
                                      '" . str_replace("'", "''", $destinos[$iix][6]) . "',
                                      '" . str_replace("'", "''", $destinos[$iix][7]) . "',
                                      " . $lat . ",
                                      " . $lon . ",
                                      " . $destinos[$iix][18] . "
                                    );";
        $result = mysqli_query($link, $consultaInsertParadasDL);
    }
    if (!empty($idMensajero)) {
        sleep(1);
        $consultaEstado = "INSERT into directoestado (iddirecto, estado) values ($idDirecto, 'D1');";
        //var_dump($consultaEstado);
        $result = mysqli_query($link, $consultaEstado);
        $consultaEstado = "update directo set horaasignacionmensajero = NOW() where id =$idDirecto;";
        //var_dump($consultaEstado);
        $result = mysqli_query($link, $consultaEstado);
    }

    //asignamos el directo a la llamado de trafico
    $consultaEstado = "INSERT into trafico_directos_fijos (idTrafico, idDirecto) values ($trafico, $idDirecto);";
    $result = mysqli_query($link, $consultaEstado);
} else {
    //existe el directo
    $consultaUpdate = "update directo
                    set remitente = '" . str_replace("'", "''", $origen["origen"]) . "',
                        codigopostal = '" . $origen["cpOrigen"] . "',
                        poblacion = '" . str_replace("'", "''", $origen["poblacionOrigen"]) . "',
                        direccion = '" . str_replace("'", "''", $origen["direccionOrigen"]) . "',
                        telefono = '" . $origen["telefonoOrigen"] . "',
                        email = '" . $origen["emailOrigen"] . "',
                        latitud = '" . $origen["latitud"] . "',
                        longitud = '" . $origen["longitud"] . "',
                        totalKMS = ". $resumen["distancia"].",
                        totalTiempo = ". $resumen["tiempo"]."
                    WHERE id = " . $idDirecto;

    $result = mysqli_query($link, $consultaUpdate);

    //actualizo la linea 0
    $consultaInsertOrigenDL = "UPDATE
                                `directolineas`
                              SET
                                `fecha` = '" . $fecha . "',
                                `prioridad` = 0,
                                `idpaisdestino` = 221,
                                `destinatario` = '" . str_replace("'", "''", $origen["origen"]) . "',
                                `codigopostal` = '" . $origen["cpOrigen"] . "',   
                                `poblacion` = '" . str_replace("'", "''", $origen["poblacionOrigen"]) . "',
                                `direccion` = '" . str_replace("'", "''", $origen["direccionOrigen"]) . "', 
                                `telefono` = '" . $origen["telefonoOrigen"] . "',
                                `movil` = '" . $origen["telefonoOrigen"] . "',
                                `email` = '" . $origen["emailOrigen"] . "',
                                `latitud` = '" . $origen["latitud"] . "',
                                `longitud` = '" . $origen["longitud"] . "'
                                    WHERE iddirecto = " . $idDirecto . " and prioridad = 0";

    $result = mysqli_query($link, $consultaInsertOrigenDL);

    //obtengo los id de lineas para borrarlos despues
    $consultaSelectIDS = "select dl.id from `directolineas` dl where dl.`iddirecto` = $idDirecto and prioridad <> 0 order by prioridad ASC";
    $result = mysqli_query($link, $consultaSelectIDS);
    while ($pos = mysqli_fetch_array($result)) {
        array_push($ids, $pos[0]);
    }

    //ahora actualizamos
    //ahora insertamos
    for ($ii = 0; $ii < count($destinos); $ii++) {
        if (isset($destinos[$ii][30])) {
            //actualizamos
            $id_actual = $destinos[$ii][30];
            for ($xx = 0; $xx < count($ids); $xx++) {
                if ($ids[$xx] == $id_actual) {
                    //existe el mismo id, update
                    array_push($ids_insertado, $id_actual); //lo memtemos en un array para saber que ids se han metido, los que no se tengan que meter los elimino.
                    $coord = $destinos[$ii][14];
                    $coord = json_decode($coord, true);
                    $lat = $coord["lat"];
                    $lon = $coord["lon"];
                    $consultaUpdateParadasDL = "UPDATE 
                                                `directolineas` SET
                                                `iddirecto` = " . $idDirecto . ",
                                                `fecha` = '" . $fecha . "',
                                                `prioridad` = " . ($ii + 1) . ",
                                                `idpaisdestino` = 221,
                                                `destinatario` = '" . str_replace("'", "''", $destinos[$ii][1]) . "',
                                                `codigopostal` = '" . $destinos[$ii][2] . "',
                                                `poblacion` = '" . str_replace("'", "''", $destinos[$ii][3]) . "',
                                                `direccion` = '" . str_replace("'", "''", $destinos[$ii][4]) . "',
                                                `telefono` = '" . $destinos[$ii][5] . "',
                                                `movil` = '" . $destinos[$ii][6] . "',
                                                `email` = '" . $destinos[$ii][7] . "',
                                                `latitud` = " . $lat . ",
                                                `longitud` = " . $lon . ",
                                                `km` = '" . $destinos[$ii][18] . "'    
                                                WHERE id = $id_actual";
                    //var_dump($consultaUpdateParadasDL);
                    $result = mysqli_query($link, $consultaUpdateParadasDL);
                }
            }
        } else {
            //insertamos
            //insert, es nuevo registro, no tiene id
            $coord = $destinos[$ii][14];
            $coord = json_decode($coord, true);
            $lat = $coord["lat"];
            $lon = $coord["lon"];
            $consultaInsertParadasDL = "INSERT INTO 
                                        `directolineas`
                                      (
                                        `iddirecto`,
                                        `fecha`,
                                        `prioridad`,
                                        `idpaisdestino`,
                                        `destinatario`,
                                        `codigopostal`,
                                        `poblacion`,
                                        `direccion`,
                                        `telefono`,
                                        `movil`,
                                        `email`,
                                        `latitud`,
                                        `longitud`,
                                        `km`
                                        ) 
                                      VALUE (
                                          " . $idDirecto . ",
                                          '" . $fecha . "',
                                          " . ($ii + 1) . ",
                                          221,
                                          '" . str_replace("'", "''", $destinos[$ii][1]) . "',
                                          '" . str_replace("'", "''", $destinos[$ii][2]) . "',   
                                          '" . str_replace("'", "''", $destinos[$ii][3]) . "',
                                          '" . str_replace("'", "''", $destinos[$ii][4]) . "',  
                                          '" . str_replace("'", "''", $destinos[$ii][5]) . "',
                                          '" . str_replace("'", "''", $destinos[$ii][6]) . "',
                                          '" . str_replace("'", "''", $destinos[$ii][7]) . "',
                                          " . $lat . ",
                                          " . $lon . ",
                                          " . $destinos[$ii][18] . "    
                                        );";
            $lastId2 = $link->insert_id;
            array_push($ids_insertado, $lastId2);
            $result = mysqli_query($link, $consultaInsertParadasDL);
        }
    }

    //ahora borramos
    for ($iii = 0; $iii < count($ids); $iii++) {
        $found = false;
        for ($xx = 0; $xx < count($ids_insertado); $xx++) {
            if ($ids[$iii] == $ids_insertado[$xx]) {
                $found = true;
            }
        }
        if (!$found) {
            $consultaDeleteIDS = "DELETE FROM 
                                    `directolineas` 
                                  WHERE 
                                    `id` = $ids[$iii]";

            $result = mysqli_query($link, $consultaDeleteIDS);
        }
    }

    //no hay destinos, los ha borrado el cliente.
    if (count($destinos) == 0) {
        $consultaDeleteIDS = "DELETE FROM 
                                    `directolineas` 
                                  WHERE 
                                    `iddirecto` = $idDirecto AND prioridad <> 0";

        $result = mysqli_query($link, $consultaDeleteIDS);
    }
}