<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}



$reembolso = $_POST["reembolso"];
$bultos = $_POST["bultos"];
$peso = $_POST["peso"];
$albaranAgrupar = $_POST["albaranAgrupar"];


$albaran = substr($albaranAgrupar, 0, 7);
$subAlbaran = substr($albaranAgrupar, 7, 3);

$alb = [];

if (empty($reembolso))
    $reembolso = 0;

    $bultosOriginales;
    $bultosAgregados;

$consulta = "SELECT peso, bultos, rembolso, ruta, servicio, idempresa FROM albaranes WHERE albaran='$albaran' AND subAlbaran='$subAlbaran'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $bultosOriginales = $bultos;
    $bultosAgregados =  $pos[1];
    $peso = $peso + $pos[0];
    $bultos = $bultos + $pos[1];
    $reembolso = $reembolso + $pos[2];
    $idRuta = $pos[3];
    $servicio = $pos[4];
    $idEmpresa = $pos[5];
}

if($servicio == "48P"){
    $portugal = true;
}else{
    $portugal = false;
}

if($servicio != "3400" && $servicio != "3300"){
    $internacional = false;
}else{
    $internacional = true;
}

$consulta = "UPDATE albaranes SET peso='$peso', bultos='$bultos', rembolso='$reembolso', fechaModificacion=CURRENT_TIMESTAMP() WHERE anulado='0' AND albaran='$albaran' AND subAlbaran='$subAlbaran'";
$result = mysqli_query($link, $consulta);

array_push($alb, "texto");

if ($idRuta == "6") {
    if ($idEmpresa == "SAB") {
        $consulta = "call `accionalbaranmayoristaV2_526`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', 'AGRUPA', 'NACIONAL', ' ');";
    }else if ($idEmpresa == "GLSPAM") {
        $consulta = "call `albaranCarrierExterno`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', 'AGRUPA', 'NACIONAL', ' ');";
    } else {
        $consulta = "call `accionalbaranmayoristaV2`('$albaran" . "$subAlbaran', '6', '" . $bultos . "', 'AGRUPA', 'NACIONAL', ' ');";
    }

    if ($sentencia = mysqli_prepare($link, $consulta)) {

        /* ejecutar la sentencia */
        mysqli_stmt_execute($sentencia);

        /* vincular las variables de resultados */
        mysqli_stmt_bind_result($sentencia, $rrr);

        /* obtener los valores */
        while (mysqli_stmt_fetch($sentencia)) {
            //printf("(%s)\n", $rrr);
            array_push($alb, $rrr);
        }

        /* cerrar la sentencia */
        mysqli_stmt_close($sentencia);
    }
}


if ($_SESSION["imprimirEtiqueta"] == "1") {

    if ($idRuta == "1") {

        if ($servicio == "3800" || $servicio == "3700") {
            ?>

            <script>

                window.open('<?php echo "etiquetaGLS.php?pallet&albaran=" . $albaran . $subAlbaran; ?>');

            </script>

            <?php
        } else {
            ?>

            <script>

                window.open('<?php echo "etiquetaGLS.php?albaran=" . $albaran . $subAlbaran; ?>');

            </script>

            <?php
        }
    } else if ($idRuta == "6" && (!$portugal && !$internacional)) {
        ?>

        <script>
            var permiso_apli = "<?php echo $_SESSION["etiqueta_apli"]; ?>";
            if (permiso_apli == "1"){
                
                cargar_albaranes();
                limpiar_formulario_nuevo_envio();
                setTimeout(() => {
                    $("cargando").fadeOut();
                    $('#sombra').fadeIn(100);
                    $('#ventana_apli').delay(100);
                    $('#ventana_apli').fadeIn(300);
                    albaranApli = <?=$albaran . $subAlbaran?>;
                    bultosAgregados = <?=$bultosAgregados?>;
                    bultosOriginales = <?=$bultosOriginales?>;
                }, 2500);
                exit(); //lo hago para que pete y se pueda mostrar la ventana de las apli.
            }else{
                window.open('<?php echo "etiquetaGLS.php?bultosAgregados=" . $bultosAgregados . "&bultosOriginales=" . $bultosOriginales . "&albaran=" . $albaran . $subAlbaran . "&albruta=" . json_encode($alb); ?>');
            }

        </script>



        <?php
    } else if ($idRuta == "5") {
        ?>

        <script>

            window.open('<?php echo "etiquetaGLS.php?global&albaran=" . $albaran . $subAlbaran; ?>');

        </script>

        <?php
    } else if ($idRuta == "4") {
        ?>

        <script>

            window.open('<?php echo "etiquetaGLS.php?EPALET&albaran=" . $albaran . $subAlbaran; ?>');

        </script>

        <?php
    }
}
?>