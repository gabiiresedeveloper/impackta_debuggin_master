<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}

$idFollowUp = $_POST["idFollowUp"];
$fechas = json_decode($_POST["fechas"], true);



$respuesta = array();
$fech = array();
$valores = array();



for($i=0;$i<count($fechas);$i++)
{
    $f = explode("/", $fechas[$i]);
    $fecha = $f[2]."/".$f[1]."/".$f[0];
    
    array_push($fech, $fecha);
    
    $consulta = "SELECT COUNT(*) 
    FROM followupsms_registro 
    WHERE idFollowUp='$idFollowUp' AND enviado='1' AND fechaRegistro between '".$fechas[$i]." 00:00:00' AND '".$fechas[$i]." 23:59:59'";

    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result))
    {
        array_push($valores, $pos[0]);
    }
}



array_push($respuesta, $fech);
array_push($respuesta, $valores);

echo json_encode($respuesta);
?>