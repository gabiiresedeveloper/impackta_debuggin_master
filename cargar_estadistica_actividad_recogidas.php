<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];

$respuesta = array();

//$periodo = $_GET["periodo"];

if (isset($_GET["periodo"])) {
    $periodo = $_GET["periodo"];
} else {
    $periodo = "undefined";
}

if ($periodo == "undefined" || !isset($_GET["periodo"])) {
    $periodo = "encurso";
}

switch ($periodo) {
    case "encurso":
        $consulta = "SELECT COUNT(*), DATE_FORMAT(fecha, '%d-%m-%Y') FROM albaranes WHERE idCliente = '$idCliente' AND fecha BETWEEN DATE_FORMAT(NOW(), '%Y-%m-01') AND NOW() AND anulado='0' AND inactivo='0' AND tipo in ('R','I' ) ";
        $consulta .= " and (zonafacturable <> 'PRU' OR zonafacturable IS NULL) GROUP by fecha ORDER BY fecha";
        break;
    case "mesanterior":
        $fecha = date('Y-m-j');
        $nuevafecha = strtotime('-1 month', strtotime($fecha));
        $fechaDesde = date('Y-m-01', $nuevafecha);
        $fechaHasta = date('Y-m-31', $nuevafecha);
        $mes = date('m', $nuevafecha);
        $ano = date('Y', $nuevafecha);

        $consulta = "SELECT COUNT(*), DATE_FORMAT(fecha, '%d-%m-%Y') FROM albaranes WHERE idCliente = '$idCliente' AND fecha between '$fechaDesde' AND '$fechaHasta' AND anulado='0' AND inactivo='0' AND tipo in ('R','I' ) ";
        $consulta .= " and (zonafacturable <> 'PRU' OR zonafacturable IS NULL) GROUP by fecha ORDER BY fecha";

        break;
    case "mesanterior3":
        $d = strtotime("-1 Months");
        $currentMes = date("Y-m", $d);

        $d = strtotime("-4 Months");
        $currentMes3 = date("Y-m", $d);

        $consulta = "SELECT COUNT(*), DATE_FORMAT(fecha, '%d-%m-%Y') FROM albaranes WHERE idCliente = '$idCliente' AND fecha BETWEEN '$currentMes3-01' AND '$currentMes-31' AND anulado='0' AND inactivo='0' AND tipo in ('R','I' ) ";
        $consulta .= " and (zonafacturable <> 'PRU' OR zonafacturable IS NULL) GROUP by fecha ORDER BY fecha";

        break;
    case "anoactual":
        $currentMes = date("Y");

        $consulta = "SELECT COUNT(*), DATE_FORMAT(fecha, '%d-%m-%Y') FROM albaranes WHERE idCliente = '$idCliente' AND fecha BETWEEN '$currentMes-01-01' AND NOW() AND anulado='0' AND inactivo='0' AND tipo in ('R','I' ) ";
        $consulta .= " and (zonafacturable <> 'PRU' OR zonafacturable IS NULL) GROUP by fecha ORDER BY fecha";

        break;
    case "anoanterior":
        $currentMes = date("Y");

        $d = strtotime("-1 Years");
        $currentMes3 = date("Y", $d);
        $fechaResultadoAnterior = $currentMes3;

        $consulta = "SELECT COUNT(*), DATE_FORMAT(fecha, '%d-%m-%Y') FROM albaranes WHERE idCliente = '$idCliente' AND fecha BETWEEN '$currentMes3-01-01' AND '$currentMes-12-31' AND anulado='0' AND inactivo='0' AND tipo in ('R','I' ) ";
        $consulta .= " and (zonafacturable <> 'PRU' OR zonafacturable IS NULL) GROUP by fecha ORDER BY fecha";


        break;
}

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $r = array();
    array_push($r, intval($pos[0]));
    array_push($r, $pos[1]);
    array_push($respuesta, $r);
}
echo json_encode($respuesta);
?>