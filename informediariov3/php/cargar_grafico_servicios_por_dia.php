<?php
require "../bbdd/connect.php";
$arr = array();
$arrMes = array();
$arrAno = array();
$FECHAS = json_decode($_POST["fechas"]);

//AYER
$consulta = "SELECT COUNT(a.albaran),
DATE_FORMAT(a.`fecha`, '%Y-%m-%d'),
DATE_FORMAT(a.`fecha`, '%d/%m/%Y'),
s.`nombre`
FROM albaranes a join servicios s
on a.`servicio` = s.`idServicio`
WHERE a.tipo  not in ('U') AND
a.anulado = '0' AND
a.inactivo = '0' AND
a.idcliente NOT IN ('9000', '99990') AND

a.fecha BETWEEN '" . $FECHAS->DIA_UNO_CURRENT . "' AND
'" . $FECHAS->AYER . "'
GROUP BY 2,4 order by 2,4";
//var_dump($consulta);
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
$currentFecha = $FECHAS->DIA_UNO_CURRENT;
$currentFechaStr = strtotime($currentFecha);
$i = 0;
$ii = 0;

while ($currentFechaStr <= strtotime($FECHAS->AYER)) {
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
WHERE a.tipo  not in ('U') AND
a.anulado = '0' AND
a.inactivo = '0' AND
a.idcliente NOT IN ('9000', '99990') AND
/*a.servicio in ('010', '014', '019', '3100', '3200', '3300', '3400', '3600', '3700', '3800') AND*/
a.fecha BETWEEN '" . $FECHAS->DIA_UNO_CURRENT . "' AND
'" . $FECHAS->AYER . "'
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