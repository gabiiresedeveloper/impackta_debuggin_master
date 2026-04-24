<?php
require "../bbdd/connect.php";
$arr = array();
$arrMes = array();
$arrDia = array();
$desde1 = $_POST["desde"];
$hasta1 = $_POST["hasta"];
$desde1 = preg_split('/\//', $desde1);
$hasta1 = preg_split('/\//', $hasta1);
$desde = $desde1[2]."-".$desde1[1]."-".$desde1[0];
$hasta = $hasta1[2]."-".$hasta1[1]."-".$hasta1[0];


$consulta = "SELECT COUNT(a.albaran), 'E'
FROM albaranes a
WHERE tipo in ('E', 'R', 'I') AND
anulado = '0' AND
inactivo = '0' AND
idcliente NOT IN ('9000', '99990') AND
idempresa <> 'DEMO' AND
a.fecha BETWEEN '" . $desde . "' AND '" . $hasta . "'
union
SELECT COUNT(a.albaran), 'Y'
FROM albaranes a
WHERE tipo in ('Y', 'T', 'C') AND
anulado = '0' AND
inactivo = '0' AND
idcliente NOT IN ('9000', '99990') AND
idempresa <> 'DEMO' AND
a.fecha BETWEEN '" . $desde . "' AND '" . $hasta . "'
union
SELECT COUNT(a.albaran), 'P'
FROM albaranes a
WHERE tipo in ('P', 'N', 'H') AND
anulado = '0' AND
inactivo = '0' AND
idcliente NOT IN ('9000', '99990') AND
idempresa <> 'DEMO' AND
a.fecha BETWEEN '" . $desde . "' AND '" . $hasta . "'
union
SELECT COUNT(a.albaran), 'Q'
FROM albaranes a
WHERE tipo in ('Q', 'S', 'W') AND
anulado = '0' AND
inactivo = '0' AND
idcliente NOT IN ('9000', '99990') AND
idempresa <> 'DEMO' AND
a.fecha BETWEEN '" . $desde . "' AND '" . $hasta . "'";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
  $arr = [];
  array_push($arr, $res[0]); //valor
  array_push($arr, $res[1]);  //agencia
  array_push($arrMes, $arr);
}

$SEMHOY = date("w", strtotime($hasta));
$AYER_REAL = $hasta;
//Si es Domingo resto 2 dias
if ($SEMHOY == 0) {
  $hasta = date("Y-m-d", strtotime("-2 day", strtotime($hasta)));
//Si es Sabado resto 1 dia
}else if($SEMHOY == 6){
  $hasta = date("Y-m-d", strtotime("-1 day", strtotime($hasta)));
}

$consulta = "SELECT COUNT(a.albaran), a.`tipo`
FROM albaranes a
WHERE /*tipo in ('E', 'Y', 'P', 'Q') AND*/
anulado = '0' AND
inactivo = '0' AND
idcliente NOT IN ('9000', '99990') AND
idempresa <> 'DEMO' AND
a.fecha = '" . $hasta . "'
GROUP BY 2";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
  $arr = [];
  array_push($arr, $res[0]); //valor
  array_push($arr, $res[1]);  //agencia
  array_push($arrDia, $arr);
}


$arrayFinal = [];
array_push($arrayFinal, $arrMes);
array_push($arrayFinal, $arrDia);


echo json_encode($arrayFinal);