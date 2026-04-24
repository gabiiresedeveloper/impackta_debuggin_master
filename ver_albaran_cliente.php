<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];

$albaran = $_POST["albaran"];

$alb = substr($albaran, 0, 7);
$subalb = substr($albaran, 7, 3);

//CAPTURO EL CODIGO POSTAL DE DESTINO
$consulta = "SELECT codigoPostalDestino, aCargo, aOrigen, ruta FROM albaranes WHERE albaran='$alb' AND subAlbaran='$subalb'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $cpDestino = $pos['codigoPostalDestino'];
    $aCargo = $pos['aCargo'];
    $aOrigen = $pos['aOrigen'];
    $ruta = $pos['ruta'];
}

if ($ruta == 1) {
    $md5 = md5($aCargo . $aOrigen . $albaran . $aCargo . $idCliente . $cpDestino);

    $url = "http://pod.tourlineexpress.com/SecureClientDoc.aspx?s=" . $aCargo . $aOrigen . $albaran . "&c=" . $aCargo . $idCliente . "&h=" . $md5;
}
?>
<script>
    window.open('<?php echo $url; ?>');
</script>