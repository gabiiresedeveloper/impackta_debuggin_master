<?php

include('connect.php');

$id = $_POST["id"];

//reglas!
//Si fecha/hora grabacion +5 min precio = 25% total
//Si servicio inicido precio = 100% total
//Si 'reserva', antes de 2 horas anulacion gratis
//Averiguamos que tarifa se ha usado para calcular el precio, y cuando la tengamos, cogemos los campos de porcen_cancelacion_previa y porcen_cancelacion_posterior.
$consulta = "SELECT porcen_cancelacion_previa, porcen_cancelacion_posterior, precio_maximo_cancelacion FROM tarifas_directo_detalle WHERE id_tarifas_directo_detalle = (SELECT id_tarifa_directo_detalle FROM directo_importes_detalle WHERE id_directo = $id)";
    //var_dump($consulta);

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $porce_prev = $pos[0] / 100;
    $porce_post = $pos[1] / 100;
    $maximo = $pos[2];
    //var_dump($porce_prev);
      //  var_dump($porce_post);

}

//consultamos datos del directo
$consulta = "SELECT d.`fecha`,
                    d.`fecha_inicio`,
                    d.`hora_min`,
                    d.`precio_presupuesto`,
                    ds.`estado`
             FROM directo d
             JOIN `directoestado` ds
             ON d.`id` = ds.`iddirecto`
             WHERE d.id = $id 
             ORDER BY ds.`fecha` DESC LIMIT 1;";
$result = mysqli_query($link, $consulta);

$reserva = false;
$servicio_iniciado = false;
$fecha_grabacion_directo = "";
$fecha_inicio_directo = "";
$fecha_actual = date("Y-m-d H:i:s");
$fecha_actual_time = (new DateTime($fecha_actual));

$precio_directo = 0;
$estado = "";

while ($pos = mysqli_fetch_array($result)) {
    $fecha_grabacion_directo = $pos[0];
    $fecha_inicio_directo = $pos[1] . " " . $pos[2];
    $precio_directo = $pos[3];
    $estado = $pos[4];
}

//determinamos si es una reserva o no (comprobacion de tiempo)
$fecha_grabacion_directo_time = (new DateTime($fecha_grabacion_directo));
$fecha_inicio_directo_time = (new DateTime($fecha_inicio_directo));

//si hoy mas un dia es inferior o igual a la fecha del directo, se aplica descuento.
$interval = date_diff($fecha_grabacion_directo_time, $fecha_inicio_directo_time, true);
$resultadoDiferenciaHorario = floatval($interval->format('%d'));

//si la diferencia de dias es de 1 o mas dias es reserva
if ($resultadoDiferenciaHorario >= 1) {
    $reserva = true;
}

//miramos si el servicio esta iniciado, comparamos los estados y las horas (hora actual - hora de inicio de directo)
$interval = date_diff($fecha_actual_time, $fecha_inicio_directo_time);
$resultadoDiferenciaHorario = $interval->format('%R');

if ($estado != "100" && $estado != "0" && $estado != "D1") {
//if ($resultadoDiferenciaHorario == "-" || ($estado != "100" && $estado != "0" && $estado != "D1")) {
    $servicio_iniciado = true;
}

//comprobamos si el servicio se ha iniciado, avisamos del cobro del 100%
if ($servicio_iniciado == true) {
//El directo esta iniciado, debe cobrarse el 100% si quiere anularlo    
    $response = ["CODE" => "-100", "PRICE" => $precio_directo * $porce_post];

//comprobamos si es reserva y los tiempos respectivos
} else {
    //si es reserva, tengo 2 horas antes de inicio gratis, despues 25%
    if ($reserva == true) {
        //comprobamos la diferencia horaria
        $interval = $fecha_inicio_directo_time->getTimestamp() - $fecha_actual_time->getTimestamp();
        if ($interval >= (2 * 60 * 60)) {
            //gratis
            $response = ["CODE" => "1", "PRICE" => $precio_directo];
        } else {
            //se aplica el 25% del presu, entendiendo que no ha empezado todavia, pero le quedan menos de 2 horas para hacerlo
            if(floatval($precio_directo * $porce_prev) > floatval($maximo)){
                $valor = $maximo;
            }else{
                $valor = $precio_directo * $porce_prev;
            }
            $response = ["CODE" => "-200", "PRICE" => $valor];
        }

        //si no es reserva tengo 5 min desde grabacion, despues 25%
    } else {
        $interval = $fecha_actual_time->getTimestamp() - $fecha_grabacion_directo_time->getTimestamp();

        if ($interval <= (5 * 60)) {
            //gratis
            $response = ["CODE" => "1", "PRICE" => $precio_directo];
        } else {
            //se aplica el 25% del presu, entendiendo que no ha empezado todavia
            if(floatval($precio_directo * $porce_prev) > floatval($maximo)){
                $valor = $maximo;
            }else{
                $valor = $precio_directo * $porce_prev;
            }
            $response = ["CODE" => "-300", "PRICE" => $valor];
        }
    }
}

echo json_encode($response);









