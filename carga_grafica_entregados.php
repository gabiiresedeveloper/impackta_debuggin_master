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
SELECT COUNT(t.totalt)
FROM (
       SELECT COUNT(sn.serviciocompleto) AS totalt
       FROM `seguimientonotificaciones` sn
            JOIN albaranes a ON sn.`serviciocompleto` = a.`serviciocompleto`
			JOIN followup f ON f.idFollowUp = a.idAvisoDestinatario
       WHERE a.`idAvisoDestinatario` = '$idFollowUp' AND
             sn.`evento` = 'Entregado' AND
             a.fecha >= f.fechaRegistro AND
             sn.fecha >= f.fechaRegistro
       GROUP BY sn.`evento`,
                sn.`serviciocompleto`
     ) AS t
UNION
SELECT COUNT(t.totalt)
FROM (
       SELECT COUNT(sn.serviciocompleto) as totalt
       FROM `seguimientonotificaciones` sn
            JOIN albaranes a ON sn.`serviciocompleto` = a.`serviciocompleto`
			JOIN followup f ON f.idFollowUp = a.idAvisoDestinatario
       WHERE a.`idAvisoDestinatario` = '$idFollowUp' AND
             sn.`evento` = 'Abierto' AND
             a.fecha >= f.fechaRegistro AND
             sn.fecha >= f.fechaRegistro
       GROUP BY sn.`evento`,
                sn.`serviciocompleto`
     ) AS t";

	$result = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_array($result))
	{
		array_push($array, $pos[0]); //ENTREGADOS
		 //ABIERTOS
	}
	
	echo json_encode($array);
	?>