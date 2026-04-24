<?php

include('connect.php');

$idcliente = $_GET["idcliente"];
$periodo = $_GET["periodo"];

if ($periodo == "undefined") {
    $periodo = "encurso";
}

$array = [];
$hoy = date("Y-m-d");
$en_plazo = [];
$antes_plazo = [];
$despues_plazo = [];
$no_entregado = [];
$incidencias = [];
$tipoIncidencia = [];

switch ($periodo) {
    case "encurso":
        $consulta = "SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio not in ('008', '934', '67D') and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d')  AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') 
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I') 
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";



        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT se.estado FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as 'estado',
                (SELECT DATE_FORMAT(se.fecha, '%Y-%m-%d') FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio = '008' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d')  AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') 
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    f.idservicio,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                            (
                     SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
                     FROM seguimientoestados 
                     WHERE serviciocompleto = f.serviciocompleto
                     and estado = 1
                     order by fecha DESC
                     limit 1
                   ) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio = '934' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d')  AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') 
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        break;
    case "mesanterior":
        $d = strtotime("-1 Months");
        $currentMes = date("Y-m", $d);
        $consulta = "SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio not in ('008', '934', '67D') and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes-01' AND '$currentMes-31' AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT se.estado FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as 'estado',
                (SELECT DATE_FORMAT(se.fecha, '%Y-%m-%d') FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio = '008' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha between '$currentMes-01' AND '$currentMes-31' AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where  a.fecha between '$currentMes-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio = '934' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes-01' AND '$currentMes-31' AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        break;
    case "mesanterior3":
        $d = strtotime("-1 Months");
        $currentMes = date("Y-m", $d);

        $d = strtotime("-4 Months");
        $currentMes3 = date("Y-m", $d);

        $consulta = "SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
                                join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha

                                WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idcliente' AND
                                                  fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio not in ('008', '934', '67D')
                    GROUP by f.serviciocompleto";
        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT se.estado FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as 'estado',
                (SELECT DATE_FORMAT(se.fecha, '%Y-%m-%d') FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio = '008' AND f.serviciocompleto in (
                SELECT 
                    serviciocompleto
                FROM albaranes
                WHERE idcliente = '$idcliente' AND
                  fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND
                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
            )  and f.serviciocompleto not in (
        select a.serviciocompleto
            from albaranes a 
            join `seguimientoestados` se 
            on a.`serviciocompleto` = se.`serviciocompleto` 
            where a.fecha BETWEEN '$currentMes3-01' AND '$currentMes-31'
            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
        ) and a.ruta in ('1', '4', '6')
        AND a.servicio = '934'
GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado
            FROM `fechaprevistaentrega` f
                                join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha

            WHERE a.servicio = '934' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";
        break;
    case "anoactual":
        $currentMes = date("Y");

        $consulta = "SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
                                join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha

            WHERE a.servicio not in ('008', '934', '67D') and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes-01-01' AND NOW() AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01-01' AND NOW()
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT se.estado FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as 'estado',
                (SELECT DATE_FORMAT(se.fecha, '%Y-%m-%d') FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio = '008' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha  BETWEEN '$currentMes-01-01' AND NOW() AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha  BETWEEN '$currentMes-01-01' AND NOW()
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado
            FROM `fechaprevistaentrega` f
                                join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha

            WHERE a.servicio = '934' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes-01-01' AND NOW() AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01-01' AND NOW()
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";
        break;
    case "anoanterior":
        $currentMes = date("Y");

        $d = strtotime("-1 Years");
        $currentMes3 = date("Y", $d);
        $consulta = "SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
                                join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha

            WHERE a.servicio not in ('008', '934', '67D') and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT se.estado FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as 'estado',
                (SELECT DATE_FORMAT(se.fecha, '%Y-%m-%d') FROM seguimientoestados se WHERE se.serviciocompleto = f.serviciocompleto AND se.estado in ('2','11') order by se.fecha ASC limit 1) as fecha_estado
            FROM `fechaprevistaentrega` f
            join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
            WHERE a.servicio = '008' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";

        $consulta .= " UNION SELECT 
                f.serviciocompleto,
                a.fecha,
                f.idservicio,
                f.diastransito,
                f.fechaprevista,
                (SELECT estado FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado
            FROM `fechaprevistaentrega` f
                                join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha

            WHERE a.servicio = '934' and f.serviciocompleto in (
                                            SELECT 
                                                serviciocompleto
                                            FROM albaranes
                                            WHERE idcliente = '$idcliente' AND
                                              fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND
                                              anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                        )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                            and a.ruta in ('1', '4', '6')
                                        )
            GROUP by f.serviciocompleto";
        break;
}

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($array, $pos);
}

$retornos = [];
for ($i = 0; $i < count($array); $i++) {

    //    if ($array[$i]["estado"] == "4") {
    //        array_push($incidencias, $array[$i]["serviciocompleto"]);
    //    }
    if (($array[$i]["fecha_estado"] < $array[$i]["fechaprevista"])) {
        array_push($antes_plazo, $array[$i]);
    } else if (($array[$i]["fecha_estado"] == $array[$i]["fechaprevista"])) {
        array_push($en_plazo, $array[$i]);
    } else {
        //Restar fechas, en funcion del resultado clasificar en arrays diferentes.
        $previsto = date_create($array[$i]["fechaprevista"]);
        $ultimoEstado = date_create($array[$i]["fecha_estado"]);
        $diaDiferencia = date_diff($previsto, $ultimoEstado);
        $dias = $diaDiferencia->format("%R%a");

        if ($dias == "+0") {
            array_push($en_plazo, $array[$i]);
        } else {
            array_push($despues_plazo, $array[$i]);
            array_push($incidencias, $array[$i]["serviciocompleto"]);
        }
    }
}

//ahora vemos los albaranes que son retorno


$albaranes = implode("','", $incidencias);
$consulta = "SELECT nombre, count(*)
         FROM seguimientoestados se
              JOIN incidencias i on se.`incidencia` = i.`idIncidencia`
         WHERE `se`.`serviciocompleto` in ('$albaranes')
         group by 1
         ORDER BY se.serviciocompleto DESC";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($tipoIncidencia, $pos);
}


// $d = strtotime("-1 Months");
// $currentMes = date("Y-m", $d);

// $d = strtotime("-4 Months");
// $currentMes3 = date("Y-m", $d);

// $consulta = "SELECT 
// f.serviciocompleto,
// a.fecha,
// s.nombre,
// f.diastransito,
// f.fechaprevista,
// (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
// (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
// DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";

// $consulta .= "
// FROM `fechaprevistaentrega` f
// join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
// JOIN servicios s on s.idservicio = f.idservicio
// WHERE f.serviciocompleto in (
//                             SELECT 
//                                 serviciocompleto
//                             FROM albaranes
//                             WHERE idcliente = '$idcliente' AND
//                               fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND
//                               anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
//                         )  and f.serviciocompleto not in (
//                     select a.serviciocompleto
//                         from albaranes a 
//                         join `seguimientoestados` se 
//                         on a.`serviciocompleto` = se.`serviciocompleto` 
//                         where a.fecha BETWEEN '$currentMes3-01' AND '$currentMes-31'
//                         and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
//                     ) and a.ruta in ('1', '4', '6')
// GROUP by f.serviciocompleto order by 8 ASC";
// //echo $consulta . "<br>";
// $array = [];
// $incidencias = [];
$numTipoIncidencia = [];
// $result = mysqli_query($link, $consulta);
// while ($pos = mysqli_fetch_array($result)) {
//     array_push($array, $pos);
// }

// for ($i = 0; $i < count($array); $i++) {
//     if ($array[$i]["fecha_estado"] > $array[$i]["fechaprevista"]) {
//         array_push($incidencias, $array[$i]["serviciocompleto"]);
//     }
// }

//$albaranes = implode("','", $incidencias);
$consulta = " SELECT serviciocompleto, nombre, se.`fecha`
                        FROM seguimientoestados se
                        JOIN incidencias i on se.`incidencia` = i.`idIncidencia`
                        WHERE `se`.`serviciocompleto` in ('$albaranes') 
                        ORDER BY se.serviciocompleto, 3 ASC";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($numTipoIncidencia, $pos["serviciocompleto"]);
}

$despues_plazo = array_unique($numTipoIncidencia);


$total = count($en_plazo) + count($antes_plazo) + count($despues_plazo);
$resultadoJSON = [
    "total" => $total,
    "en_plazo" => count($en_plazo),
    "antes_plazo" => count($antes_plazo),
    "despues_plazo" => count($despues_plazo),
    "total_incidencia" => count($incidencias),
    "tipo_incidencias" => $tipoIncidencia
];

echo json_encode($resultadoJSON);
