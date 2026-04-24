<?php
require "../bbdd/connect.php";
$arr = array();
$arrMes = array();
$arrAno = array();
$FECHAS = json_decode($_POST["fechas"]);

//AYER
$consulta = "SELECT COUNT(a.albaran),
       DATE_FORMAT(a.`fecha`, '%Y-%m-%d'),
       DATE_FORMAT(a.`fecha`, '%d/%m/%Y')
FROM albaranes a
WHERE tipo  not in ('U') AND
                anulado = '0' AND
                inactivo = '0' AND
                idcliente NOT IN ('9000', '99990') AND
      a.fecha BETWEEN '" . $FECHAS->DIA_UNO_CURRENT . "' AND
      '" . $FECHAS->AYER . "'
      GROUP BY 2";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
  $arr = [];
  array_push($arr, $res[0]); //valor
  array_push($arr, $res[1]);  //fecha
  array_push($arr, $res[2]);  //fecha formato
  array_push($arrMes, $arr);
}
//var_dump($arrMes);
$arrMesF = [];
$currentFecha = $FECHAS->DIA_UNO_CURRENT;
$currentFechaStr = strtotime($currentFecha);
$i = 0;
$ii = 0;


while ($currentFechaStr <= strtotime($FECHAS->AYER)) {
  if (strtotime($arrMes[$i][1]) == $currentFechaStr) {
    $arr = [];
    array_push($arr, $arrMes[$i][0]); 
    array_push($arr, $arrMes[$i][1]); 
    array_push($arr, $arrMes[$i][2]); 
    array_push($arrMesF, $arr);
    $i++;
    $ii++;
  }else{
    $arr = [];
    array_push($arr, 0); 
    array_push($arr, date ( 'Y-m-d' , $currentFechaStr)); 
    array_push($arr, date ( 'd/m/Y' , $currentFechaStr)); 
    array_push($arrMesF, $arr);
    $ii++;
  }
  $currentFechaStr = strtotime ('+'.$ii.' day' ,strtotime ($currentFecha));
}

//AÑO PASADO
$consulta = "SELECT COUNT(a.albaran),
       DATE_FORMAT(a.`fecha`, '%Y-%m-%d'),
       DATE_FORMAT(a.`fecha`, '%d/%m/%Y')
FROM albaranes a
WHERE tipo  not in ('U') AND
                anulado = '0' AND
                inactivo = '0' AND
                idcliente NOT IN ('9000', '99990') AND
      a.fecha BETWEEN '" . $FECHAS->DIA_UNO_ANYO_PASADO . "' AND
      '" . $FECHAS->FIN_DE_MES_ANYO_PASADO . "'
      GROUP BY 2";

//var_dump($consulta);

$result = mysqli_query($link1, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
  $arr = [];
  array_push($arr, $res[0]); //valor
  array_push($arr, $res[1]);  //fecha
  array_push($arr, $res[2]);  //fecha formato
  array_push($arrAno, $arr);
}

$arrAnoF = [];
$currentFecha = $FECHAS->DIA_UNO_ANYO_PASADO;
$currentFechaStr = strtotime($currentFecha);
$i = 0;
$ii = 0;
while ($currentFechaStr <= strtotime($FECHAS->FIN_DE_MES_ANYO_PASADO)) {
  if (strtotime($arrAno[$i][1]) == $currentFechaStr) {
    $arr = [];
    array_push($arr, $arrAno[$i][0]); 
    array_push($arr, $arrAno[$i][1]); 
    array_push($arr, $arrAno[$i][2]); 
    array_push($arrAnoF, $arr);
    $i++;
    $ii++;
  }else{
    $arr = [];
    array_push($arr, 0); 
    array_push($arr, date ( 'Y-m-d' , $currentFechaStr)); 
    array_push($arr, date ( 'd/m/Y' , $currentFechaStr)); 
    array_push($arrAnoF, $arr);
    $ii++;
  }
  $currentFechaStr = strtotime ('+'.$ii.' day' ,strtotime ($currentFecha));
}



$arrayFinal = [];
  array_push($arrayFinal, $arrMesF);
  array_push($arrayFinal, $arrAnoF);


echo json_encode($arrayFinal);