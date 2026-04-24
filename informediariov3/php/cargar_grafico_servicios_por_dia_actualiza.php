<?php
require "../bbdd/connect.php";
$arr = array();
$arrMes = array();
$arrAno = array();
$DIA_UNO_CURRENT = $_POST["DIA_UNO_CURRENT"];
$AYER = $_POST["AYER"];
//AYER
$consulta = "SELECT COUNT(a.albaran),
DATE_FORMAT(a.`fecha`, '%Y-%m-%d'),
DATE_FORMAT(a.`fecha`, '%d/%m/%Y'),
s.`nombre`
FROM albaranes a join servicios s
on a.`servicio` = s.`idServicio`
WHERE tipo  not in ('U') AND
a.anulado = '0' AND
a.inactivo = '0' AND
a.idcliente NOT IN ('9000', '99990') AND
a.fecha BETWEEN '" . $DIA_UNO_CURRENT . "' AND
'" . $AYER . "'
GROUP BY 2,4 order by 2,4";

$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
  $arr = [];
  array_push($arr, $res[0]); //valor
  array_push($arr, $res[1]);  //fecha
  array_push($arr, $res[2]);  //fecha formato
  array_push($arr, $res[3]);  //nombre servicio
  array_push($arrMes, $arr);
}

$arrMesF = [];
$currentFecha = $DIA_UNO_CURRENT;
$currentFechaStr = strtotime($currentFecha);
$i = 0;
$ii = 0;

while ($currentFechaStr <= strtotime($AYER)) {
  if (strtotime($arrMes[$i][1]) == $currentFechaStr) {
    $arr = [$arrMes[$i][2]];
    array_push($arrMesF, $arr);
    $i++;
    $ii++;
  }else{
    $arr = [];
    array_push($arr, date ( 'd/m/Y' , $currentFechaStr)); 
    array_push($arrMesF, $arr);
    $ii++;
  }
  $currentFechaStr = strtotime ('+'.$ii.' day' ,strtotime ($currentFecha));
}

$consulta = "SELECT DISTINCT(s.`nombre`)
FROM albaranes a join servicios s
on a.`servicio` = s.`idServicio`
WHERE tipo  not in ('U') AND
a.anulado = '0' AND
a.inactivo = '0' AND
a.idcliente NOT IN ('9000', '99990') AND
a.fecha BETWEEN '" . $DIA_UNO_CURRENT . "' AND
'" . $AYER . "'
order by 1";

$arrServicios = [];

$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
  $arr = [];
  array_push($arr, $res[0]); //valor
  array_push($arrServicios, $arr);
}


$arrayFinal = [];
array_push($arrayFinal, $arrMes);
array_push($arrayFinal, $arrMesF);
array_push($arrayFinal, $arrServicios);


echo json_encode($arrayFinal);