<?php
include('connect.php');

//ini_set('memory_limit', '-1'); // anula el limite 

$factura = $_POST["factura"];


$albaranes = array();


$query = "SELECT a.albaran, a.subAlbaran, a.referencia, a.fecha, a.codigoDepartamento, a.poblacionOrigen, a.destinatario, a.direccionDestino, a.poblacionDestino, 
l.descripcion, a.bultos, a.peso, l.cantidad, l.precio, l.base_imp, l.total 
FROM albaranes a 
LEFT JOIN lineas_albaran l ON a.serviciocompleto=l.serviciocompleto 
WHERE a.anulado='0' AND a.inactivo='0' AND a.factura='" . $factura . "' AND a.idCliente='" . $_SESSION["idCliente"] . "' ORDER BY a.fecha";

$resulta = mysqli_query($link, $query);
while ($pos = mysqli_fetch_array($resulta)) {

    $alb = $pos[0];
    $subalb = $pos[1];
    $refalb = $pos[2];
    $fecha = $pos[3];
    $dep = $pos[4];
    $pobrem = $pos[5];
    $nomdes = $pos[6];
    $dirdes = $pos[7];
    $pobdes = $pos[8];
    $descart = $pos[9];
    $bul = $pos[10];
    $kil = $pos[11];
    $can = $pos[12];
    $pre = $pos[13];
    $bimpo = $pos[14];
    $tot = $pos[15];


    $kil = round($kil, 2);
    $pre = round($pre, 2);
    $bimpo = round($bimpo, 2);
    $tot = round($tot, 2);


    $trozos = explode(".", $pre);

    if (count($trozos) == 1)
        $pre = $pre . ".00";
    else if (count($trozos) == 2 && strlen($trozos[1]) == 1)
        $pre = $pre . "0";


    $trozos = explode(".", $bimpo);

    if (count($trozos) == 1)
        $bimpo = $bimpo . ".00";
    else if (count($trozos) == 2 && strlen($trozos[1]) == 1)
        $bimpo = $bimpo . "0";


    $trozos = explode(".", $tot);

    if (count($trozos) == 1)
        $tot = $tot . ".00";
    else if (count($trozos) == 2 && strlen($trozos[1]) == 1)
        $tot = $tot . "0";





    $dia = substr($fecha, 8, 2);
    $mes = substr($fecha, 5, 2);
    $ano = substr($fecha, 0, 4);

    $albaran = array();  
    
    array_push($albaran, $alb . $subalb);
    array_push($albaran, $refalb);
    array_push($albaran, $dia . "-" . $mes . "-" . $ano);
    array_push($albaran, $dep);
    array_push($albaran, $pobrem);
    array_push($albaran, $nomdes);
    array_push($albaran, $dirdes);
    array_push($albaran, $pobdes);
    array_push($albaran, $descart);
    array_push($albaran, $bul);
    array_push($albaran, $kil);
    array_push($albaran, $can);
    array_push($albaran, $pre);
    array_push($albaran, $bimpo);
    array_push($albaran, $tot);

    array_push($albaranes, $albaran);
}

echo json_encode($albaranes);
?>