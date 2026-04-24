<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$id = $_POST["id"];


$respuesta = array();


$consulta="SELECT lel.identificadorBulto, lm.codigo, lm.nombre, lm.minimoStock, lm.maximoStock, lm.imagen, lm.descripcion, (COUNT(*) -
       (
                         SELECT IFNULL((
                                         SELECT SUM(lsl.cantidad)
                                         FROM logisticasalidaslineas lsl
                                              JOIN logisticasalidas ls ON
                                               ls.idLogisticaSalida =
                                                lsl.idLogisticaSalida
                                         WHERE ls.estado <> 'Denegado' AND
                                               lsl.identificadorBulto =
                                                lel.identificadorBulto
                                ), 0)
                       )) as stock, lm.adjunto, lm.unidadesLogisticas, lm.bloqueado, lm.motivoBloqueo, DATE_FORMAT(lm.fechaBloqueo, '%d/%m/%Y'), DATE_FORMAT(lm.fechaDesbloqueo, '%d/%m/%Y'), lm.unidadesBloqueo  
                       FROM logisticaentradaslineas lel 
                       JOIN logisticamateriales lm ON lel.identificadorBulto = lm.identificadorBulto 
                       WHERE lm.identificadorBulto='$id' AND lel.fechaEntrada is not NULL AND lel.idLogisticaSalida is NULL ";


$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	array_push($respuesta, $pos[0]);
	array_push($respuesta, $pos[1]);
	array_push($respuesta, $pos[2]);
	array_push($respuesta, $pos[3]);
	array_push($respuesta, $pos[4]);
	array_push($respuesta, $pos[5]);
	array_push($respuesta, $pos[6]);
	array_push($respuesta, $pos[7]);
	array_push($respuesta, $pos[8]);
	array_push($respuesta, $pos[9]);
	array_push($respuesta, $pos[10]);
	array_push($respuesta, $pos[11]);
	array_push($respuesta, $pos[12]);
	array_push($respuesta, $pos[13]);
        array_push($respuesta, $pos[14]);
}


echo json_encode($respuesta);
?>
