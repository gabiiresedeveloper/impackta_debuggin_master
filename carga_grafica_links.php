<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idFollowUp = $_POST["idFollowUp"]; 

$idCliente = $_SESSION["idCliente"]; 

$array_meses = ["","Ene", "Feb", "Mar", "Abr","May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];

$array = [];

$fecha = "";

$consulta = "
SELECT COUNT(sn.serviciocompleto) AS total,
SUBSTR(sn.`link`, 1, 42)
FROM `seguimientonotificaciones` sn
JOIN albaranes a ON sn.`serviciocompleto` = a.`serviciocompleto`
JOIN followup f ON f.idFollowUp = a.idAvisoDestinatario
WHERE a.`idAvisoDestinatario` = '$idFollowUp' AND
sn.`evento` = 'Click' AND
a.fecha >= f.fechaRegistro AND
sn.fecha >= f.fechaRegistro
GROUP BY SUBSTR(sn.`link`, 1, 42)";

$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
  $arr = [];
  array_push($arr, $pos[0]); //CANTIDAD
  array_push($arr, $pos[1]);  //LINK
  array_push($array, $arr);
}

  echo json_encode($array);
  ?>