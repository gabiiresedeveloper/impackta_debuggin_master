<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$id = $_POST["id"];
$directo = [];
$lineas = [];
$origen = [];

$consulta = "SELECT d.`id`,
                d.`remitente`,
                d.`direccion`,
                d.`codigopostal`,
                d.`poblacion`,
                d.`totalKMS`,
                d.`totalTiempo`,
                s.`nombre`,
                (SELECT concat(e.`nombre`, '|', e.`color`) FROM `directoestado` de JOIN `estados` e ON de.`estado` = e.`idEstado` WHERE de.`iddirecto` = d.`id` ORDER BY de.`fecha` DESC LIMIT 1) as estado,
                d.`precio_presupuesto`,
                d.latitud,
                d.longitud,
                d.fecha_inicio,
                d.hora_max, 
                d.hora_min,
                d.telefono,
                d.email,
                d.idservicio,
                d.idproveedor
            FROM directo d
            JOIN servicios s ON d.`idservicio` = s.`idservicio` 
            WHERE d.`id` = '$id' AND 
            anulado = '0';";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $color = explode("|", $pos[8])[1];
    $estado = explode("|", $pos[8])[0];
    $directo = [
        "id" => $pos[0],
        "remitente" => $pos[1],
        "direccion" => $pos[2],
        "codigopostal" => $pos[3],
        "poblacion" => $pos[4],
        "totalKMS" => $pos[5],
        "totalTiempo" => $pos[6],
        "idservicio" => $pos[7],
        "precio" => $pos[9],
        "color" => $color,
        "estado" => $estado,
        "latitud" => $pos[10],
        "longitud" => $pos[11],
        "fecha_inicio" => $pos[12],
        "hora_max" => $pos[13],
        "hora_min" => $pos[14],
        "telefono" => $pos[15],
        "email" => $pos[16],
        "servicio" => $pos[17],
        "id_proveedor" => $pos[18]
    ];
}

$consulta = "SELECT dl.`id`,
                    dl.`destinatario`,
                    dl.`direccion`,
                    dl.`codigopostal`,
                    dl.`poblacion`,
                    (SELECT concat(e.`nombre`, '|', e.`color`, '|', dle.`fecha` ,'|' ,ifnull(i.`nombre`,''), '|' ,dle.`textolibre`) FROM `directolineasestado` dle JOIN `estados` e ON dle.`estado` = e.`idEstado` LEFT JOIN `incidencias` i ON i.idincidencia = dle.incidencia WHERE dle.`iddirectolinea` = dl.`id` ORDER BY dle.`fecha` DESC LIMIT 1) as estado,
                    dl.`bultos`,
                    dl.`latitud`,
                    dl.`longitud`,
                    dl.`persona_contacto`,
                    dl.`telefono`,
                    dl.`movil`,
                    dl.`email`,
                    dl.`observaciones`,
                    dl.`descripcion_mercancia`,
                    (select count(*) from directomateriales d where d.idDirectoLinea = dl.id and d.tipoAccion='CARGA' and d.tipoMercancia = 'BULTO' group by d.tipoMercancia),
                    (select count(*) from directomateriales d where d.idDirectoLinea = dl.id and d.tipoAccion='CARGA' and d.tipoMercancia = 'PALET' group by d.tipoMercancia)
            FROM `directolineas` dl
            WHERE dl.`iddirecto` = '$id' AND
            dl.`prioridad` > 0 AND 
            anulado = '0'
            ORDER by dl.`prioridad` ASC";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $color = explode("|", $pos[5])[1];
    $estado = explode("|", $pos[5])[0];
    $fecha = explode("|", $pos[5])[2];
    $incidencia = explode("|", $pos[5])[3];
    $textolibre = explode("|", $pos[5])[4];

    $temp = [
        "id" => $pos[0],
        "destinatario" => $pos[1],
        "direccion" => $pos[2],
        "codigopostal" => $pos[3],
        "poblacion" => $pos[4],
        "color" => $color,
        "estado" => $estado,
        "fecha" => $fecha,
        "bultos" => $pos[6],
        "incidencia" => $incidencia,
        "textolibre" => $textolibre,
        "latitud" => $pos[7],
        "longitud" => $pos[8],
        "persona_contacto" => $pos[9],
        "telefono" => $pos[10],
        "movil" => $pos[11],
        "email" => $pos[12],
        "observaciones" => $pos[13],
        "descripcion_mercancia" => $pos[14],
        "paquetes" => $pos[15],
        "palets" => $pos[16]
    ];

    array_push($lineas, $temp);
}

$consulta = "SELECT dl.`id`,
                    dl.`destinatario`,
                    dl.`direccion`,
                    dl.`codigopostal`,
                    dl.`poblacion`,
                    (SELECT concat(e.`nombre`, '|', e.`color`, '|', dle.`fecha` ,'|' ,ifnull(i.`nombre`,''), '|' ,dle.`textolibre`) FROM `directolineasestado` dle JOIN `estados` e ON dle.`estado` = e.`idEstado` LEFT JOIN `incidencias` i ON i.idincidencia = dle.incidencia WHERE dle.`iddirectolinea` = dl.`id` ORDER BY dle.`fecha` DESC LIMIT 1) as estado,
                    dl.`bultos`,
                    dl.`latitud`,
                    dl.`longitud`,
                    dl.`persona_contacto`,
                    dl.`telefono`,
                    dl.`movil`,
                    dl.`email`,
                    dl.`observaciones`,
                    dl.`descripcion_mercancia`
            FROM `directolineas` dl
            WHERE dl.`iddirecto` = '$id' AND
            dl.`prioridad` = 0 AND 
            anulado = '0'
            ORDER by dl.`prioridad` ASC";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $color = explode("|", $pos[5])[1];
    $estado = explode("|", $pos[5])[0];
    $fecha = explode("|", $pos[5])[2];
    $incidencia = explode("|", $pos[5])[3];
    $textolibre = explode("|", $pos[5])[4];

    $temp = [
        "id" => $pos[0],
        "destinatario" => $pos[1],
        "direccion" => $pos[2],
        "codigopostal" => $pos[3],
        "poblacion" => $pos[4],
        "color" => $color,
        "estado" => $estado,
        "fecha" => $fecha,
        "bultos" => $pos[6],
        "incidencia" => $incidencia,
        "textolibre" => $textolibre,
        "latitud" => $pos[7],
        "longitud" => $pos[8],
        "persona_contacto" => $pos[9],
        "telefono" => $pos[10],
        "movil" => $pos[11],
        "email" => $pos[12],
        "observaciones" => $pos[13],
        "descripcion_mercancia" => $pos[14]
    ];

    array_push($origen, $temp);
}

//consultamos si tenemos que enseñar el precio o no
$consulta = "SELECT permiso_ver_precio_detalle_directos FROM clientesusuarios WHERE idusuario = '" . $_SESSION["idUsuario"] . "' AND idcliente = '" . $_SESSION["idCliente"] . "';";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $permisoClienteVerPrecioDirecto = $pos[0];
}

$consulta = "SELECT mostrarpreciodirecto FROM directo_servicio WHERE servicio = '" . $directo["servicio"] . "';";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $permisoServicioVerPrecioDirecto = $pos[0];
}

//IGDI-113 (directos)
$numBultos = 0;
$consulta = "select count(*), d.tipoMercancia from directomateriales d where d.idDirectoLinea in (select d2.id from directolineas d2 where d2.iddirecto = '$id') and d.tipoAccion='CARGA' and d.tipoMercancia = 'BULTO' group by d.tipoMercancia";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $numBultos = $pos[0];
}

$numPalets = 0;
$consulta = "select count(*), d.tipoMercancia from directomateriales d where d.idDirectoLinea in (select d2.id from directolineas d2 where d2.iddirecto = '$id') and d.tipoAccion='CARGA' and d.tipoMercancia = 'PALET' group by d.tipoMercancia";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $numPalets = $pos[0];
}

$response = [];
array_push($response, $directo);
array_push($response, $lineas);
array_push($response, $origen);
array_push($response, $permisoClienteVerPrecioDirecto);
array_push($response, $permisoServicioVerPrecioDirecto);
//IGDI-113 (directos)
array_push($response, $numBultos);
array_push($response, $numPalets);


echo json_encode($response);
