<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];

$recogida = $_POST["recogida"];
$links = [];

$consulta = "SELECT codigoPostalDestino, aOrigen, albaran, subAlbaran, ruta FROM recogidas WHERE idRecogida='$recogida'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result))
{

    $ruta = $pos[4];
    $albaran = $pos[2] . $pos[3];
    $cpDestino = $pos[0];
    $aOrigen = $pos[1];
    

    if ($ruta == "1")
    {
        //BUSCO LA AGENCIA QUE SOY EN TOURLINE
        $consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa'";
        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result))
        {
            $aCargo = $pos['idAgencia'];
        }

        $md5 = md5($aCargo . $aOrigen . $albaran . $aCargo . $idCliente . $cpDestino);

        $url = "http://pod.tourlineexpress.com/SecurePod.aspx?s=" . $aCargo . $aOrigen . $albaran . "&c=" . $aCargo . $idCliente . "&h=" . $md5;
        array_push($links, $url);
    } elseif ($ruta == "6")
    {
        $consulta = "SELECT link FROM path_al_pod WHERE albimpackta = '" . $albaran . "';";                
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            array_push($links, $pos[0]);
        }
    }
}

echo json_encode($links);
?>