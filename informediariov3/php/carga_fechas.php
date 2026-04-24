<?php
require "../bbdd/connect.php";

$DIAS_SEMANA = ["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"];

if (isset($_POST["fecha"])) {
	$temp = explode("/", $_POST["fecha"]);
	$AYER = date($temp[2]."-".$temp[1]."-".$temp[0]);
	$HOY = date("Y-m-d", strtotime("+1 day", strtotime($AYER)));
	
	$DIAHOY = date("d", strtotime($HOY));
	$MESHOY = date("m", strtotime($HOY));
	$ANOHOY = date("Y", strtotime($HOY));
	$SEMHOY = date("w", strtotime($HOY));
	$SEMTEXTOHOY = $DIAS_SEMANA[$SEMHOY];

	$DIAAYER = date("d", strtotime($AYER));
	$MESAYER = date("m", strtotime($AYER));
	$ANOAYER = date("Y", strtotime($AYER));
	$SEMAYER = date("w", strtotime($AYER));
	$SEMTEXTOAYER = $DIAS_SEMANA[$SEMAYER];


}else{
	
	$HOY = date("Y-m-d");	
	$AYER = date("Y-m-d", strtotime("-1 day", strtotime($HOY)));

	$DIAHOY = date("d");
	$MESHOY = date("m");
	$ANOHOY = date("Y");
	$SEMHOY = date("w");
	$SEMTEXTOHOY = $DIAS_SEMANA[$SEMHOY];

	$DIAAYER = date("d", strtotime("-1 day", strtotime($HOY)));
	$MESAYER = date("m", strtotime("-1 day", strtotime($HOY)));
	$ANOAYER = date("Y", strtotime("-1 day", strtotime($HOY)));
	$SEMAYER = date("w", strtotime("-1 day", strtotime($HOY)));
	$SEMTEXTOAYER = $DIAS_SEMANA[$SEMAYER];
}
$array = array();
//ZONA DIA: HOY;///////////////////////////////////////////////////////////////////////////////////////////////////
$array["HOY"] = $HOY;



//ZONA DIA: AYER;///////////////////////////////////////////////////////////////////////////////////////////////////
$array["AYER"] = $AYER;



//ZONA DIA: DIA UNO;///////////////////////////////////////////////////////////////////////////////////////////////////
$DIAUNO = date("Y-m-d", strtotime("-" . ($DIAAYER - 1) . " day", strtotime($AYER)));
$array["DIA_UNO_CURRENT"] = $DIAUNO;

$DIADIAUNO = date("d", strtotime($DIAUNO));
$MESDIAUNO = date("m", strtotime($DIAUNO));
$ANODIAUNO = date("Y", strtotime($DIAUNO));
$SEMDIAUNO = date("w", strtotime($DIAUNO));
$SEMTEXTODIAUNO = $DIAS_SEMANA[$SEMDIAUNO];

//FESTIVOS///////////////////////////////////////////////////////////////////////////////////////////////////////////
$ARRAY_FESTIVOS = [
	"2021-01-01",
	"2021-01-06",
	"2021-04-02",
	"2021-04-05",
	"2021-05-01",
	"2021-06-24",
	"2021-09-11",
	"2021-10-12",
	"2021-11-01",
	"2021-12-06",
	"2021-12-08",
	"2021-12-25",
	"2021-12-26",
];

// $selectFestivos = "select fecha from festivos where pais = 'ESPAÑA' and (codigopostal = 'XXXXX' or codigopostal = '08XXX')";
// $result = mysqli_query($link, $selectFestivos);
// while (($res = mysqli_fetch_row($result)) != null) {
//   array_push($ARRAY_FESTIVOS, $res[0]); 
// }

$DIAUNOMESPASADO = date("Y-m-d", strtotime("-1 month", strtotime($DIAUNO)));
$array["DIA_UNO_MES_PASADO"] = $DIAUNOMESPASADO;
$FINDEMESPASADO = date("Y-m-d", strtotime("last day of this month", strtotime($DIAUNOMESPASADO)));
$array["FIN_DE_MES_PASADO"] = $FINDEMESPASADO;
$DIAUNOANYOPASADO = date("Y-m-d", strtotime("-1 year", strtotime($DIAUNO)));
$array["DIA_UNO_ANYO_PASADO"] = $DIAUNOANYOPASADO;
$FINDEMESANYOPASADO = date("Y-m-d", strtotime("last day of this month", strtotime($DIAUNOANYOPASADO)));
$array["FIN_DE_MES_ANYO_PASADO"] = $FINDEMESANYOPASADO;
$DIASHABILES = 0;
$DIASFESTIVOS = 0;
	//definimos dias festivos del mes, esta variable se usa en todo el codigo, modificar si hay festivos. (por hacer: que el array se llene automaticamente)
$arr = array();
$mes_temp = date("m", strtotime($AYER));
for ($z=0; $z < count($ARRAY_FESTIVOS); $z++) { 
	if ($mes_temp == date("m", strtotime($ARRAY_FESTIVOS[$z]))) {
		$DIASFESTIVOS++;	
		$arr[] = $ARRAY_FESTIVOS[$z];
	}
}

$array["DIAS_FESTIVOS"] = $DIASFESTIVOS;
$array["FESTIVOS"] = $arr;

$mes_dia_uno = date("m", strtotime($DIAUNO));
$mes_temp = $mes_dia_uno;
$x = 0;
while ($mes_temp == $mes_dia_uno) {
	$fecha_temp = date("Y-m-d", strtotime("+" . $x . " day", strtotime($DIAUNO)));
	$mes_temp = date("m", strtotime($fecha_temp));
	$dia_sem_temp = date("w", strtotime($fecha_temp));
	if ($dia_sem_temp == 0 || $dia_sem_temp == 6) {
			//nada, no sumo por que son sabado o domingo
	} else {
		$found = false;
		for ($s=0; $s < count($ARRAY_FESTIVOS); $s++) { 
			if ($fecha_temp == $ARRAY_FESTIVOS[$s]) {
				$found = true;
			}
		}
		if (!$found) {
			$DIASHABILES++;            	
		}
	}
	$x++;
}
$array["DIAS_HABILES"] = $DIASHABILES-1;

$DIASTRANSCURRIDOS = 0;
$dia_actual = date("d", strtotime($AYER));
$dia_temp = $dia_actual;
$y = 0;
for ($i=0; $i < ($dia_actual); $i++) { 
	$fecha_temp = date("Y-m-d", strtotime("+" . $i . " day", strtotime($DIAUNO)));
	$dia_temp = date("d", strtotime($fecha_temp));
	$dia_sem_temp = date("N", strtotime($fecha_temp));
	if ($dia_sem_temp == 7 || $dia_sem_temp == 6) {
			//nada, no sumo por que son sabado o domingo
	} else {
		$found = false;
		for ($s=0; $s < count($ARRAY_FESTIVOS); $s++) { 
			if ($fecha_temp == $ARRAY_FESTIVOS[$s]) {
				$found = true;
			}
		}
		if (!$found) {
			$DIASTRANSCURRIDOS++;	
		}
	}
} 
$array["DIAS_TRANSCURRIDOS"] = $DIASTRANSCURRIDOS;

echo json_encode($array);
?>