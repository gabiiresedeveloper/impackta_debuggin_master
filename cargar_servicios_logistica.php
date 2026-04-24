<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$respuesta = array();

$periodo = $_POST["periodo"];

switch ($periodo) {
    case "encurso":
        $consulta = "SELECT COUNT(*), s.nombre 
        FROM albaranes a 
        JOIN servicios s ON s.idServicio=a.servicio 
        JOIN logisticasalidas ls ON a.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
        WHERE a.idCliente = '$idCliente' AND a.fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND NOW() 
        AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (a.zonafacturable <> 'PRU' OR a.zonafacturable IS NULL)"; // AND (";
        $consulta .= " GROUP by a.servicio";
        
        break;
    case "mesanterior":
        $fecha = date('Y-m-j');
        $nuevafecha = strtotime('-1 month', strtotime($fecha));
        $fechaDesde = date('Y-m-01', $nuevafecha);
        $fechaHasta = date('Y-m-31', $nuevafecha);

        $consulta = "SELECT COUNT(*), s.nombre 
        FROM albaranes a 
        JOIN servicios s ON s.idServicio=a.servicio 
        JOIN logisticasalidas ls ON a.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
        WHERE a.idCliente = '$idCliente' AND a.fecha between '$fechaDesde' AND '$fechaHasta' 
        AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (a.zonafacturable <> 'PRU' OR a.zonafacturable IS NULL)"; // AND (";
        $consulta .= " GROUP by a.servicio";
        
        break;
    case "mesanterior3":
        $d = strtotime("-1 Months");
        $currentMes = date("Y-m", $d);

        $d = strtotime("-4 Months");
        $currentMes3 = date("Y-m", $d);

        $consulta = "SELECT COUNT(*), s.nombre 
        FROM albaranes a 
        JOIN servicios s ON s.idServicio=a.servicio 
        JOIN logisticasalidas ls ON a.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
        WHERE a.idCliente = '$idCliente' AND a.fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' 
        AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (a.zonafacturable <> 'PRU' OR a.zonafacturable IS NULL)"; // AND (";
        $consulta .= " GROUP by a.servicio";
        
        break;
    case "anoactual":
        $currentMes = date("Y");

        $consulta = "SELECT COUNT(*), s.nombre 
        FROM albaranes a 
        JOIN servicios s ON s.idServicio=a.servicio 
        JOIN logisticasalidas ls ON a.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
        WHERE a.idCliente = '$idCliente' AND a.fecha BETWEEN '$currentMes-01-01' AND NOW() 
        AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (a.zonafacturable <> 'PRU' OR a.zonafacturable IS NULL)"; // AND (";
        $consulta .= " GROUP by a.servicio";
        
        break;
    case "anoanterior":
        $currentMes = date("Y");

        $d = strtotime("-1 Years");
        $currentMes3 = date("Y", $d);

        $consulta = "SELECT COUNT(*), s.nombre 
        FROM albaranes a 
        JOIN servicios s ON s.idServicio=a.servicio 
        JOIN logisticasalidas ls ON a.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
        WHERE a.idCliente = '$idCliente' AND a.fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' 
        AND a.anulado='0' AND a.inactivo='0' AND a.tipo='E' and (a.zonafacturable <> 'PRU' OR a.zonafacturable IS NULL)"; // AND (";
        $consulta .= " GROUP by a.servicio";
        
        break;
}

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $r = array();
    array_push($r, $pos[0]);
    array_push($r, $pos[1]);
    array_push($respuesta, $r);
}
echo json_encode($respuesta);
?>