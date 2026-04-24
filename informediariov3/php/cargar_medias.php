<?php
require "../bbdd/connect.php";
$arr = array();
$FECHAS = json_decode($_POST["fechas"]);

//AYER
//Si el dia es finde (sabado o domingo), doy la info del viernes.
$SEMHOY = date("w", strtotime($FECHAS->AYER));
$AYER_REAL = $FECHAS->AYER;
//Si es Domingo resto 2 dias
if ($SEMHOY == 0) {
	$FECHAS->AYER = date("Y-m-d", strtotime("-2 day", strtotime($FECHAS->AYER)));
//Si es Sabado resto 1 dia
}else if($SEMHOY == 6){
	$FECHAS->AYER = date("Y-m-d", strtotime("-1 day", strtotime($FECHAS->AYER)));
}

$consulta = "SELECT COUNT(albaran) 
				FROM albaranes 
				WHERE tipo  not in ('U') AND
				anulado = '0' AND
				inactivo = '0' AND
				idcliente NOT IN ('9000', '99990') AND
				fecha = '" . $FECHAS->AYER . "'";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
	$arr["HOY"] = $res[0];
}

//ACUMULADO
 $FECHAS->AYER=$AYER_REAL;
$consulta = "SELECT COUNT(albaran) 
				FROM albaranes 
				WHERE tipo  not in ('U') AND
				anulado = '0' AND
				inactivo = '0' AND
				idcliente NOT IN ('9000', '99990') AND
				fecha BETWEEN '" . $FECHAS->DIA_UNO_CURRENT . "' and '" . $FECHAS->AYER . "'";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
	$arr["ACUMULADO"] = $res[0];
}

//MES PASADO
$consulta = "SELECT COUNT(albaran)
				FROM albaranes
				WHERE tipo  not in ('U') AND
				anulado = '0' AND
				inactivo = '0' AND
				idcliente NOT IN ('9000', '99990') AND
				fecha BETWEEN '" . $FECHAS->DIA_UNO_MES_PASADO . "' and '" . $FECHAS->FIN_DE_MES_PASADO . "'";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
	$arr["MES_PASADO"] = $res[0];
}

//AÑO PASADO
$consulta = "SELECT COUNT(albaran)
				from albaranes
				where tipo  not in ('U') AND
				anulado = '0' AND
				inactivo = '0' AND
				idcliente NOT IN ('9000', '99990') AND
				fecha BETWEEN '" . $FECHAS->DIA_UNO_ANYO_PASADO . "' and '" . $FECHAS->FIN_DE_MES_ANYO_PASADO . "'";
//var_dump($consulta);
$result = mysqli_query($link1, $consulta);
while (($res = mysqli_fetch_row($result)) != null) {
	$arr["ANO_PASADO"] = $res[0];
}

echo json_encode($arr);