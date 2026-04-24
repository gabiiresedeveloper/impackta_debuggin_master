<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}

$idCliente = $_SESSION["idCliente"];

$fechaDesde = date("Y/m/d");

$fecha_actual = date("Y-m-d");
$fecha_anterior = strtotime('-14 day', strtotime($fecha_actual));
$fecha_anterior = date("Y/m/d", $fecha_anterior);

$respuesta = array();

$consulta = "SELECT 
        a.albaran, 
        a.subAlbaran,
        m.longitud, 
        m.latitud, 
        m.hora, 
        a.destinatario, 
        a.tipo,         
        (SELECT e.nombreParaCliente FROM seguimientoestados se JOIN estados e ON e.idestado=se.estado where se.serviciocompleto=a.serviciocompleto ORDER BY se.fecha DESC LIMIT 1) as estadoCliente,
        (SELECT e.color FROM seguimientoestados se JOIN estados e ON e.idestado=se.estado where se.serviciocompleto=a.serviciocompleto ORDER BY se.fecha DESC LIMIT 1) as color,
        (SELECT se.estado FROM seguimientoestados se where se.serviciocompleto=a.serviciocompleto ORDER BY se.fecha DESC LIMIT 1) as estado,
        (SELECT se.fecha FROM seguimientoestados se where se.serviciocompleto=a.serviciocompleto ORDER BY se.fecha DESC LIMIT 1) as fechaestado
        FROM albaranes a
        JOIN movilidad m ON a.albaran = m.albaran AND a.subAlbaran = m.subAlbaran
        WHERE "
        . "m.longitud<>'0.00000000' AND "
        . "m.longitud is not NULL AND "
        . "m.latitud<>'0.00000000' AND "
        . "m.latitud is not NULL AND "
        . "a.idCliente='$idCliente' AND "
        . "a.tipo = 'E' AND a.fecha between '".$fecha_anterior."' AND '".$fechaDesde."'";

if ($_SESSION["enviosGrupo"] == "1")
    $consulta = $consulta . " AND a.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";
else if ($_SESSION["enviosUsuario"] == 1)
    $consulta = $consulta . " AND a.idUsuario='" . $_SESSION["idUsuario"] . "'";


$consulta = $consulta . " group by 1,2 having estado in ('2', '3', 'R3', 'R4') AND fechaestado >= '$fechaDesde 00:00:00' ";


$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($respuesta, $pos);
}

$consulta = "select r.idrecogida,
         ' ' as dummy,
         dho.longitud,
         dho.latitud,
         1,
         r.`remitente`,
         'R',
         e.`nombre`,
       	 e.`color`,
         rs.`estado`
         from recogidas r 
         join `direccioneshabituales` dho on r.`idDireccionHabitualOrigen` = dho.`idDireccionHabitual`
         join `recogidasseguimiento` rs on rs.`idRecogida` = r.`idRecogida`
         join estados e on e.`idEstado` = rs.`estado`
         where dho.longitud <> '0.00000000' AND
         dho.longitud is not NULL AND
         dho.latitud <> '0.00000000' AND
         dho.latitud is not NULL AND
         r.idCliente = '$idCliente' AND
         r.fecha >= '$fechaDesde 00:00:00' and
         rs.`estado` in ('2', '3', 'R3', 'R4')
         group by 1
         order by rs.`idRecogidaSeguimiento` DESC";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($respuesta, $pos);
}
echo json_encode($respuesta);
?>
