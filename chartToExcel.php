
<?php

//session_start();
include('connect.php');

//variables de consulta.
$idCliente = $_SESSION["idCliente"];
$periodo = $_GET["periodo"];
$option = $_GET["tipo"];
$hoy = date("Y-m-d");

/*   TIPO DE OPTION ---------------------------------------------------------- */
//1 para ratios
//2 para incidencias
//3 para servicios de envio
//4 para servicios de recogida
//5 para historico de envios
//6 para historico de recogidas
/*   FIN TIPO DE OPTION ------------------------------------------------------ */

//HC nippon 50068 + referencia
$HCNippon = false;

if ($idCliente == "50068" || $idCliente == "50035") {
    $HCNippon = true;
}
switch ($option) {
    case 1:
        //Ratios
        $array = [];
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
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') 
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio not in ('008', '934')
                    GROUP by f.serviciocompleto";
                $consulta .= " UNION SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                     (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') AND
                                                  anulado = 0  and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') 
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio = '934'
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "mesanterior":
                $d = strtotime("-1 Months");
                $currentMes = date("Y-m", $d);
                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes-01' AND '$currentMes-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio not in ('008', '934')
                    GROUP by f.serviciocompleto";
                $consulta .= " UNION SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                     (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes-01' AND '$currentMes-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio = '934'
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "mesanterior3":
                $d = strtotime("-1 Months");
                $currentMes = date("Y-m", $d);

                $d = strtotime("-4 Months");
                $currentMes3 = date("Y-m", $d);

                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    left join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    left JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            left join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio not in ('008', '934')
                    GROUP by f.serviciocompleto";
                $consulta .= " UNION SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                     (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    left join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    left JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            left join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio = '934'
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "anoactual":
                $currentMes = date("Y");

                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes-01-01' AND NOW() AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01-01' AND NOW()
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio not in ('008', '934')
                    GROUP by f.serviciocompleto";

                $consulta .= " UNION SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                     (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes-01-01' AND NOW() AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01-01' AND NOW()
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio = '934'
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "anoanterior":
                $currentMes = date("Y");

                $d = strtotime("-1 Years");
                $currentMes3 = date("Y", $d);
                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio not in ('008', '934')
                    GROUP by f.serviciocompleto";
                $consulta .= " UNION SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                     (
         SELECT DATE_FORMAT(fecha, '%Y-%m-%d')
         FROM seguimientoestados 
         WHERE serviciocompleto = f.serviciocompleto
         and estado = 1
         order by fecha DESC
         limit 1
       ) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND
                                                  anulado = 0  and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                                        AND a.servicio = '934'
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
        }
        $html = "<table id='tableExport'>";
        $html .= "<tr>";

        $html .= "<th colspan='7'>Resumen</th>";


        $html .= "</tr>";
        $html .= "<tr>";
        $html .= "<th colspan='1'>Fecha</th>";
        $html .= "<th colspan='1'>Total albaranes</th>";
        $html .= "<th colspan='2'>Antes de plazo</th>";
        $html .= "<th colspan='2'>En plazo</th>";
        $html .= "<th colspan='1'>Despues de plazo</th>";



        $html .= "</tr>";

        $html1 = "<tr>";
        if ($HCNippon) {
            $html1 .= "<th colspan='8'>Detalle</th>";
        } else {
            $html1 .= "<th colspan='7'>Detalle</th>";
        }
        $html1 .= "</tr>";
        $html1 .= "<tr>";
        $html1 .= "<th>Albaran</th>";
        $html1 .= "<th>Fecha</th>";
        $html1 .= "<th>Servicio</th>";
        $html1 .= "<th>Dias de transito</th>";
        $html1 .= "<th>Fecha prevista de entrega</th>";
        $html1 .= "<th>Entregado?</th>";
        $html1 .= "<th>Fecha ultimo estado</th>";
        if ($HCNippon) {
            $html1 .= "<th>Referencia</th>";
        }
        $html1 .= "</tr>";
        $result = mysqli_query($link, $consulta);
        //var_dump($consulta);
        while ($pos = mysqli_fetch_array($result)) {
            //var_dump($pos);
            array_push($array, $pos);
            $html1 .= "<tr>";
            $html1 .= "<td>";
            $html1 .= $pos[0];
            $html1 .= "</td>";
            $html1 .= "<td>";
            $html1 .= $pos[1];
            $html1 .= "</td>";
            $html1 .= "<td>";
            $html1 .= $pos[2];
            $html1 .= "</td>";
            $html1 .= "<td>";
            $html1 .= $pos[3];
            $html1 .= "</td>";
            $html1 .= "<td>";
            $html1 .= $pos[4];
            $html1 .= "</td>";
            $html1 .= "<td>";
            $html1 .= $pos[5];
            $html1 .= "</td>";
            $html1 .= "<td>";
            $html1 .= $pos[6];
            $html1 .= "</td>";

            if ($HCNippon) {
                $html1 .= "<td>";
                $html1 .= $pos[8];
                $html1 .= "</td>";
            }
            $html1 .= "</tr>";
        }

        $fecha_codigo = "";
        $fecha_codigo_actual = "";

        for ($i = 0; $i < count($array); $i++) {

            $fecha_codigo = $array[$i]["fecha_codigo"];
            if ($fecha_codigo == $fecha_codigo_actual) {
                //calculando...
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
                    }
                }
            } else {

                //creo el tr con los datos y los banqueo
                if ($fecha_codigo_actual != "") {
                    $total = count($en_plazo) + count($antes_plazo) + count($despues_plazo);
                    $html .= "<tr>";
                    $html .= "<td colspan='1'>";
                    $html .= $fecha_codigo;
                    $html .= "</td>";
                    $html .= "<td colspan='1'>";
                    $html .= $total;
                    $html .= "</td>";
                    $html .= "<td colspan='2'>";
                    $html .= count($antes_plazo);
                    $html .= "</td>";
                    $html .= "<td colspan='2'>";
                    $html .= count($en_plazo);
                    $html .= "</td>";
                    $html .= "<td>";
                    $html .= count($despues_plazo);
                    $html .= "</td>";
                    $html .= "</tr>";
                }


//                $antes_plazo = [];
//                $en_plazo = [];
//                $despues_plazo = [];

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
                    }
                }

                $fecha_codigo_actual = $fecha_codigo;
            }
        }
        //creo el tr con los datos y los banqueo
        if ($periodo == "mesanterior" || $periodo == "encurso") {
            $total = count($en_plazo) + count($antes_plazo) + count($despues_plazo);
            $html .= "<tr>";
            $html .= "<td colspan='1'>";
            $html .= $fecha_codigo;
            $html .= "</td>";
            $html .= "<td colspan='1'>";
            $html .= $total;
            $html .= "</td>";
            $html .= "<td colspan='2'>";
            $html .= count($antes_plazo);
            $html .= "</td>";
            $html .= "<td colspan='2'>";
            $html .= count($en_plazo);
            $html .= "</td>";
            $html .= "<td>";
            $html .= count($despues_plazo);
            $html .= "</td>";
            $html .= "</tr>";
        }



        $html1 .= "</table>";

        $resultadoJSON = [
            "tipo" => $option,
            "html" => $html . $html1
        ];

        echo json_encode($resultadoJSON);
        break;
    case 2:
        //incidencias segun causa
        $array = [];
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
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y-%m-%d') 
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "mesanterior":
                $d = strtotime("-1 Months");
                $currentMes = date("Y-m", $d);
                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes-01' AND '$currentMes-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01' AND '$currentMes-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "mesanterior3":
                $d = strtotime("-1 Months");
                $currentMes = date("Y-m", $d);

                $d = strtotime("-4 Months");
                $currentMes3 = date("Y-m", $d);

                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre,
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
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
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "anoactual":
                $currentMes = date("Y");

                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes-01-01' AND NOW() AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes-01-01' AND NOW()
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
            case "anoanterior":
                $currentMes = date("Y");

                $d = strtotime("-1 Years");
                $currentMes3 = date("Y", $d);
                $consulta = "SELECT 
                    f.serviciocompleto,
                    a.fecha,
                    s.nombre
                    f.diastransito,
                    f.fechaprevista,
                    (SELECT if(estado = 3, 'Si', 'No') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as 'estado',
                    (SELECT DATE_FORMAT(fecha, '%Y-%m-%d') FROM seguimientoestados WHERE serviciocompleto = f.serviciocompleto order by fecha DESC limit 1) as fecha_estado,
                    DATE_FORMAT(f.fechaenvio, '%Y-%m') as 'fecha_codigo'";
                if ($HCNippon) {
                    $consulta .= ", a.referencia ";
                }
                $consulta .= "
                    FROM `fechaprevistaentrega` f
                    join albaranes a on f.serviciocompleto = a.serviciocompleto and f.fechaenvio = a.fecha
                    JOIN servicios s on s.idservicio = f.idservicio
                    WHERE f.serviciocompleto in (
                                                SELECT 
                                                    serviciocompleto
                                                FROM albaranes
                                                WHERE idcliente = '$idCliente' AND
                                                  fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND
                                                  anulado = 0 and inactivo = 0 and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)
                                            )  and f.serviciocompleto not in (
                                        select a.serviciocompleto
                                            from albaranes a 
                                            join `seguimientoestados` se 
                                            on a.`serviciocompleto` = se.`serviciocompleto` 
                                            where a.fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31'
                                            and se.`estado` in (7, 70) and a.tipo in ('E','R', 'I')
                                        ) and a.ruta in ('1', '4', '6')
                    GROUP by f.serviciocompleto order by 8 ASC";
                break;
        }

//echo $consulta . "<br>";

        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            array_push($array, $pos);
        }

        for ($i = 0; $i < count($array); $i++) {
            if ($array[$i]["fecha_estado"] > $array[$i]["fechaprevista"]) {
                array_push($incidencias, $array[$i]["serviciocompleto"]);
            }
        }

        $albaranes = implode("','", $incidencias);
        $consulta = " SELECT serviciocompleto, nombre, se.`fecha`
                        FROM seguimientoestados se
                        JOIN incidencias i on se.`incidencia` = i.`idIncidencia`
                        WHERE `se`.`serviciocompleto` in ('$albaranes') 
                        ORDER BY se.serviciocompleto, 3 ASC";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            array_push($tipoIncidencia, $pos);
        }

        $html = "<table id='tableExport'>";
//        $html .= "<tr>";
//        $html .= "<th colspan='4'>Resumen</th>";
//        $html .= "</tr>";
//        $html .= "<tr>";
//        $html .= "<th colspan='3'>Causa</th>";
//        $html .= "<th colspan='1'>Cantidad</th>";
//        $html .= "</tr>";

        $html1 = "<tr>";
        $html1 .= "<th colspan='4'>Detalle</th>";
        $html1 .= "</tr>";
        $html1 .= "<tr>";
        $html1 .= "<th colspan='1'>Albaran</th>";
        $html1 .= "<th colspan='2'>Incidencia</th>";
        $html1 .= "<th colspan='1'>Fecha/hora</th>";
        $html1 .= "</tr>";


        for ($i = 0; $i < count($tipoIncidencia); $i++) {
            $html1 .= "<tr>";
            $html1 .= "<td colspan='1'>";
            $html1 .= $tipoIncidencia[$i]["serviciocompleto"];
            $html1 .= "</td>";
            $html1 .= "<td colspan='2'>";
            $html1 .= utf8_encode($tipoIncidencia[$i]["nombre"]);
            $html1 .= "</td>";
            $html1 .= "<td colspan='1'>";
            $html1 .= $tipoIncidencia[$i]["fecha"];
            $html1 .= "</td>";
            $html1 .= "</tr>";
        }

//        $consulta = "SELECT (
//                    SELECT i.nombre
//                    FROM seguimientoestados se
//                         JOIN incidencias i on se.`incidencia` = i.`idIncidencia`
//                    WHERE `se`.`serviciocompleto` = a.serviciocompleto
//                    ORDER BY se.fecha DESC
//                    LIMIT 1
//                  ) as resultado,
//                  count(*)
//                FROM albaranes a
//            WHERE a.`serviciocompleto` in ('$albaranes') group by resultado";
//        $result = mysqli_query($link, $consulta);
//        while ($pos = mysqli_fetch_array($result)) {
//            $html .= "<tr>";
//            $html .= "<td colspan='3'>";
//            $html .= $pos[0];
//            $html .= "</td>";
//            $html .= "<td colspan='1'>";
//            $html .= $pos[1];
//            $html .= "</td>";
//            $html .= "</tr>";
//        }
        $html1 .= "</table>";

        $resultadoJSON = [
            "tipo" => $option,
            "html" => $html . $html1
        ];
        echo json_encode($resultadoJSON);
        break;
    case 3:
        //servicios utilizados (envios)
        $respuesta = [];
        switch ($periodo) {
            case "encurso":
                $consulta = "SELECT COUNT(*), s.nombre,
                                DATE_FORMAT(a.`fecha`, '%m-%Y') as fecha FROM albaranes a JOIN servicios s ON s.idServicio=a.servicio WHERE a.idCliente = '$idCliente' AND fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND NOW() AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)"; // AND (";
                $consulta .= " GROUP by a.servicio order by fecha";
                break;
            case "mesanterior":
                $fecha = date('Y-m-j');
                $nuevafecha = strtotime('-1 month', strtotime($fecha));
                $fechaDesde = date('Y-m-01', $nuevafecha);
                $fechaHasta = date('Y-m-31', $nuevafecha);

                $consulta = "SELECT COUNT(*), s.nombre,
                                DATE_FORMAT(a.`fecha`, '%m-%Y') as fecha FROM albaranes a JOIN servicios s ON s.idServicio=a.servicio WHERE a.idCliente = '$idCliente' AND a.fecha between '$fechaDesde' AND '$fechaHasta' AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)"; // AND (";
                $consulta .= " GROUP by a.servicio order by fecha";
                break;
            case "mesanterior3":
                $d = strtotime("-1 Months");
                $currentMes = date("Y-m", $d);

                $d = strtotime("-4 Months");
                $currentMes3 = date("Y-m", $d);

                $consulta = "SELECT COUNT(*), s.nombre,
                                DATE_FORMAT(a.`fecha`, '%m-%Y') as fecha FROM albaranes a JOIN servicios s ON s.idServicio=a.servicio WHERE a.idCliente = '$idCliente' AND fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)"; // AND (";
                $consulta .= " GROUP by a.servicio order by fecha";
                break;
            case "anoactual":
                $currentMes = date("Y");

                $consulta = "SELECT COUNT(*), s.nombre,
                                DATE_FORMAT(a.`fecha`, '%m-%Y') as fecha FROM albaranes a JOIN servicios s ON s.idServicio=a.servicio WHERE a.idCliente = '$idCliente' AND fecha BETWEEN '$currentMes-01-01' AND NOW() AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)"; // AND (";
                $consulta .= " GROUP by a.servicio order by fecha";
                break;
            case "anoanterior":
                $currentMes = date("Y");

                $d = strtotime("-1 Years");
                $currentMes3 = date("Y", $d);

                $consulta = "SELECT COUNT(*), s.nombre,
                                DATE_FORMAT(a.`fecha`, '%m-%Y') as fecha 
                                FROM albaranes a JOIN servicios s ON s.idServicio=a.servicio 
                                WHERE a.idCliente = '$idCliente' AND fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (zonafacturable <> 'PRU' OR zonafacturable IS NULL)"; // AND (";
                $consulta .= " GROUP by a.servicio order by fecha";

                break;
        }
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $r = array();
            array_push($r, $pos[0]);
            array_push($r, $pos[1]);
            array_push($r, $pos[2]);
            array_push($respuesta, $r);
        }
        $html = "<table id='tableExport'>";
        $html .= "<tr>";
        $html .= "<th colspan='6'>Resumen</th>";
        $html .= "</tr>";
        $html .= "<tr>";
        $html .= "<th colspan='6'></th>";
        $html .= "</tr>";

        $html .= "<tr>";
        $html .= "<th colspan='5'>Servicio</th>";
        $html .= "<th colspan='1'>Cantidad</th>";
        $html .= "</tr>";

        $fecha_codigo = "";
        $fecha_codigo_actual = "";

        for ($i = 0; $i < count($respuesta); $i++) {
            $fecha_codigo = $respuesta[$i]["fecha"];

            $html .= "<tr>";
            $html .= "<th colspan='6'>Fecha " . $respuesta[$i]["fecha"] . "</th>";
            $html .= "</tr>";
        }




        for ($i = 0; $i < count($array); $i++) {
            $fecha_codigo = $array[$i]["fecha_codigo"];
            if ($fecha_codigo == $fecha_codigo_actual) {
                //calculando...
                if (($array[$i]["fecha_estado"] < $array[$i]["fechaprevista"] && $array[$i]["estado"] == "Si")) {
                    array_push($antes_plazo, $array[$i]);
                } else if (($array[$i]["fecha_estado"] == $array[$i]["fechaprevista"] && $array[$i]["estado"] == "Si") || $array[$i]["fechaenvio"] == $hoy) {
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
                    }
                }
            } else {
                //creo el tr con los datos y los banqueo
                if ($fecha_codigo_actual != "") {
                    $total = count($en_plazo) + count($antes_plazo) + count($despues_plazo);
                    $html .= "<tr>";
                    $html .= "<td colspan='1'>";
                    $html .= $fecha_codigo;
                    $html .= "</td>";
                    $html .= "<td colspan='1'>";
                    $html .= $total;
                    $html .= "</td>";
                    $html .= "<td colspan='2'>";
                    $html .= count($antes_plazo);
                    $html .= "</td>";
                    $html .= "<td colspan='2'>";
                    $html .= count($en_plazo);
                    $html .= "</td>";
                    $html .= "<td>";
                    $html .= count($despues_plazo);
                    $html .= "</td>";
                    $html .= "</tr>";
                }


                $antes_plazo = [];
                $en_plazo = [];
                $despues_plazo = [];

                if (($array[$i]["fecha_estado"] < $array[$i]["fechaprevista"] && $array[$i]["estado"] == "Si")) {
                    array_push($antes_plazo, $array[$i]);
                } else if (($array[$i]["fecha_estado"] == $array[$i]["fechaprevista"] && $array[$i]["estado"] == "Si") || $array[$i]["fechaenvio"] == $hoy) {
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
                    }
                }

                $fecha_codigo_actual = $fecha_codigo;
            }
        }

        break;
    case 4:

        break;
    case 5:

        break;

    case 6:

        break;
}

