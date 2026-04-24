<?php

include('connect.php');


if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];

$recogida = $_POST["recogida"];

$remitente = $_POST["remitente"];

$destinatario = $_POST["destinatario"];
$emailDestintario = $_POST["emailDestintario"];


$consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa' AND idRuta='1'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($resultDir)) {
    $aCargo = $pos['idAgencia'];

    $consulta = "SELECT r.aOrigen, r.albaran, r.subAlbaran, r.direccionDestino FROM recogidas r JOIN clientes c ON r.idCliente=c.idCliente WHERE idRecogida='$recogida' AND r.albaran<>''";
    $resultDir = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($resultDir)) {
        $aOrigen = $pos[0];
        $albaran = $pos[1] . $pos[2];
        $direccionDestino = $pos[3];

        $link = "https://www.tourlineexpress.com/AreaClientes/Views/Destinatarios.aspx?s=" . $aCargo . $aOrigen . $albaran;


        $titulo = 'Seguimiento Envio Tourline';
        $mensaje = '
		<html>
		<head>
		  <title>Seguimiento  de su envío</title>
		</head>
		<body>
			<div style="background:#E95B10; width:100%; height:15px; float:left; color:#E95B10;">Tourline</div>
		
			<div style="float:left; width:100%">
				<p style="font-family:Arial, Helvetica, sans-serif;">Su envío de ' . $remitente . '. Se lo entregaremos en ' . $direccionDestino . '.</p>
				<p style="font-family:Arial, Helvetica, sans-serif;">Podrá hacer el seguimiento de su envío <a href="' . $link . '" style="font-size:22px">AQUÍ</a></p>
				<p style="font-size:10px; font-family:Arial, Helvetica, sans-serif;">La información incluida en este email es CONFIDENCIAL, siendo para uso exclusivo del destinatario arriba mencionado. Si Ud. lee este mensaje y no es el destinatario indicado, le informamos que está totalmente prohibida cualquier utilización, divulgación, distribución y/o reproducción de está comunicación, total o parcial, sin autorización expresa en virtud de la legislación vigente. Si ha recibido este mensaje por error, le rogamos nos lo notifique inmediatamente por está vía y proceda a su eliminación junto con sus ficheros anexos sin leerlo ni grabarlo.</p>
			</div>
			
			<div style="background:#002596; width:100%; height:15px; float:left; color:#002596;">Express</div>
		</body>
		</html>';

        $textoPlano = str_replace("\n", "<br />", $mensaje);
        $textoPlano = strip_tags($textoPlano);
        $textoPlano = utf8_encode($textoPlano);

        $mailin = new Mailin();

        $data = array("to" => array($emailDestintario => $destinatario),
            "from" => array("informacion@impackta.net", $remitente),
            "subject" => $titulo,
            "text" => $textoPlano,
            "html" => $mensaje,
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "seguimiento_tourline_recogida"),
        );

        $mailin->send_email($data);
    }
}
?>