<?php
include 'connect.php';

if (!isset($_SESSION["idUsuario"])) {
    exit();
}

$idCliente = $_SESSION["idCliente"];

$idEmpresa = $_SESSION["idEmpresa"];
?>
<script type="text/javascript">
    var permiso_apli = "<?php echo $_SESSION["etiqueta_apli"]; ?>";

    function cargar_mapa(lat, lon, mapa) {
        var longitud = parseFloat(lon);
        var latitud = parseFloat(lat);

        if ($.isNumeric(longitud) == false) {
            longitud = 2.240743;
        }

        if ($.isNumeric(latitud) == false) {
            latitud = 41.441924;
        }

        var dir = {
            lat: latitud,
            lng: longitud
        };

        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
        var map = new mapboxgl.Map({
            container: mapa,
            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
            center: [longitud, latitud],
            zoom: 17,
            interactive: true
        });

        var geojson = {
            type: 'FeatureCollection',
            features: [{
                type: 'Feature',
                geometry: {
                    type: 'Point',
                    coordinates: [longitud, latitud]
                },
                properties: {
                    title: 'Origen',
                    description: 'Origen del envio'
                }
            }]
        };

        geojson.features.forEach(function(marker) {

            // create a HTML element for each feature
            var el = document.createElement('div');
            el.className = 'marker';

            // make a marker for each feature and add to the map
            new mapboxgl.Marker(el)
                .setLngLat(marker.geometry.coordinates)
                .addTo(map);
        });
    }

    function eliminar_recogida(idTrafico) {
        if (confirm("¿Seguro que desea eliminar la recogida?")) {
            $('#cargando').fadeIn(100);
            var parametros = {
                "idTrafico": idTrafico
            };

            $.ajax({
                data: parametros,
                url: 'borrar_llamada.php',
                type: 'post',
                success: function(response) {
                    if (response[0] == false) {
                        alert("No ha sido posible eliminar la recogida, debe contactar con administración.");
                    }

                    cargar_trafico();
                    $('#cargando').fadeOut(100);

                },
                dataType: "json"
            });
        }
    }

    function cerrar_dia(idTrafico) {
        if (confirm("¿Seguro que desea finalizar el día?")) {
            $('#cargando').fadeIn(100);
            var parametros = {
                "idTrafico": idTrafico
            };

            $.ajax({
                data: parametros,
                url: 'cerrar_dia.php',
                type: 'post',
                success: function(response) {
                    cargar_trafico();
                    $('#cargando').fadeOut(100);
                }
            });
        }
    }

    function imprimir_etiquetas_trafico(idTrafico) {
        var es_mac = <?php echo $_SESSION["mac_os"]; ?>;
        if (confirm('Se imprimirán todas las etiquetas asociadas a esta recogida. ¿Deseas continuar?.')) {
            if (permiso_apli == 0) {
                if (parseInt(es_mac) == 1) {
                    $.ajax({
                        url: 'etiquetas_trafico_zpl.php?idTrafico=' + idTrafico,
                        success: function(response) {
                            writeToSelectedPrinter(response);
                        }
                    });
                } else {
                    window.open('etiquetas_trafico.php?idTrafico=' + idTrafico);
                }
            } else {
                imprimir_etiqueta(0, idTrafico);
            }
        }
    }

    //funcion que no lleva a la nueva pagina de traza bultos
    function ver_traza_bultos(idTrafico) {
        //window.location.href = 'traza_bultos.php?idTrafico=' + idTrafico;
        var form = document.getElementById('redirectForm');
        var input = document.getElementById('idTraficoInput');
        input.value = idTrafico;
        form.submit();
    }
</script>

<style>
    .marker {
        background-image: url('mapa.png');
        background-size: cover;
        width: 20px;
        height: 25px;

        cursor: pointer;
    }

    #fotoPerfilMensajero {
        width: 61px;
        float: left;
        max-height: 61px;
        margin-left: -43px;
        margin-top: 27px;
    }

    #fotoPerfilMensajero img {
        max-width: 100%;
        max-height: 61px;
        -moz-border-radius: 61px;
        -webkit-border-radius: 61px;
        border-radius: 61px;
    }
</style>

<?php
$fechaDesde = date("Y/m/d");
$fecha = date('Y-m-j');
$nuevafechaPasadoManana = strtotime('+2 day', strtotime($fecha));
$nuevafechaManana = strtotime('+1 day', strtotime($fecha));
$fechaHastaManana = date('Y/m/d', $nuevafechaManana);
$fechaHastaPasadoManana = date('Y/m/d', $nuevafechaPasadoManana);
$existe = false;

$consulta = "SELECT t.idTrafico, t.horaDesde, t.horaLimite, m.nombre, m.telefono, tt.color, tt.color2, dho.remitente, m.latitud, m.longitud, m.horaMovilidad, t.fecha, 
m.imagen, t.estado, t.fijo 
FROM trafico t 
JOIN traficotipo tt ON t.idTraficoTipo=tt.idTraficoTipo 
JOIN direccioneshabitualesorigen dho ON dho.idDireccionHabitual= t.idOrigen 
LEFT JOIN mensajeros m ON m.idMensajero=t.idMensajero 
WHERE t.idCliente='$idCliente' AND ((t.fecha='$fechaDesde' AND t.estado<>'Anulado' AND t.estado<>'Incidencia') OR (t.fecha='$fechaHastaManana' AND t.estado<>'Finalizado' AND t.estado<>'Anulado' AND t.estado<>'Incidencia')  OR (t.fecha='$fechaHastaPasadoManana' AND t.estado<>'Finalizado' AND t.estado<>'Anulado' AND t.estado<>'Incidencia')) ";

if ($idCliente == "17170") {
    //$consulta .= " and t.idtraficotipo IN ('NOR', '022') and t.idorigen = '77' ";
    //TICKET #10568
    $consulta .= " and t.idtraficotipo IN ('NOR', '022') ";
}

$consulta .= " ORDER BY t.fecha, t.horaDesde, t.horaLimite ";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $dia = substr($pos[11], 8, 2);
    $mes = substr($pos[11], 5, 2);
    $ano = substr($pos[11], 0, 4);
    $fechaTrafico = $ano . "/" . $mes . "/" . $dia;
    $cuando = "Hoy, ";
    if ($fechaTrafico == $fechaHastaManana)
    {
        $cuando = "Mañana, ";
    }
    elseif($fechaTrafico == $fechaHastaPasadoManana)
    {
        $cuando = "Pasado mañana, ";
    }
    $cuando = $cuando . $pos[1] . " - " . $pos[2] . "h";
    $color1 = $pos[5];
    $color2 = $pos[6];

    if ($pos[13] == "Finalizado") {
        $cuando = "Ya hemos recogido";
        $color1 = "A9A9AB";
        $color2 = "C4C4C6";
    }

    $existe = true;

    /***************************************************
     *      CLIENTES FUERA PLAZA FRANC 05/06/2020
     **************************************************/
    if ($_SESSION["tipoCliente"] == 'Cliente común' || $_SESSION["tipoCliente"] == 'Carrier externo') {
        $consulta2 = "SELECT idCierre  
        FROM cierre_diario 
        WHERE idCliente='$idCliente' AND fechaRegistro between '" . $fechaDesde . " 00:00:00' AND  '" . $fechaDesde . " 23:59:59' 
        AND fechaRegistro >= (SELECT fechaRegistro FROM albaranes WHERE fecha='$fechaDesde' AND idCliente='$idCliente' AND anulado='0' AND inactivo='0' ORDER BY fechaRegistro DESC LIMIT 1)
        ORDER BY fechaRegistro DESC LIMIT 1";

        $result2 = mysqli_query($link, $consulta2);

        if ($pos2 = mysqli_fetch_array($result2)) {
            $cuando = "Día cerrado";
            $color1 = "A9A9AB";
            $color2 = "C4C4C6";
        }
    }
    //**************************************************
?>
    <div style="float:left; width:100%; background:#<?php echo $color1; ?>;">
        <div style="float:left; color:#FFF; width:100%;">
            <div style="float:left; margin-top:8px; margin-left:8px;"><img src="img/reloj_2.png" width="20" height="20" /></div>
            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 9px;"><?php echo $cuando; ?></div>

            <button class="boton_blanco" style="width:110px; height:28px; margin-top: 5px; float: right; margin-right: 5px; font-size:12px;" onclick="window.open('manifiesto.php?idTrafico=<?php echo $pos[0]; ?>');">Manifiesto</button>

        </div>

        <div style="float:left; color:#FFF; width:100%; margin-top:9px; margin-bottom:7px;">
            <div style="float:left; margin-top:8px; margin-left:10px;"><img src="img/ubicacion.png" width="12" height="17" /></div>
            <div style="float:left; margin-top:9px; margin-left:11px; width:145px; overflow:hidden;"><?php echo $pos[7]; ?></div>

            <div style="float:right; margin-top: 9px; margin-right:8px;" onmousemove="mostrar_title('Nº envíos', event.pageY, event.pageX)" onmouseout="ocultar_title();">
                <div style="float:right; margin-left:3px;"><img src="img/bulto_2.png" width="16" height="19" /></div>
                <?php
                $consulta2 = "SELECT COUNT(*) FROM traficolineas tl JOIN albaranes a ON a.albaran=tl.albaran AND a.subAlbaran=tl.subAlbaran WHERE tl.idTrafico='" . $pos[0] . "' AND a.anulado='0' AND a.inactivo = '0'";
                $result2 = mysqli_query($link, $consulta2);
                if ($pos2 = mysqli_fetch_array($result2)) {
                    $totalAlbaranes = $pos2[0]

                ?>
                    <div style="float:right"><?php echo $totalAlbaranes; ?></div>
                <?php
                }
                ?>
            </div>

            <?php

            /***************************************************
             *      CLIENTES FUERA PLAZA FRANC 05/06/2020
             **************************************************/
            if ($_SESSION["tipoCliente"] == 'Cliente común' || $_SESSION["tipoCliente"] == 'Carrier externo') {
            ?><button class="boton_blanco" style="width:110px; height:28px; margin-top: 5px; float: right; margin-right: 15px; font-size:12px;" onclick="cerrar_dia('<?php echo $pos[0]; ?>')">Cerrar día</button><?php
                                                                                                                                                                                                                } else {
                                                                                                                                                                                                                    ?><div style="float:left; margin-top: 9px; margin-right:8px;"><?php echo "#" . $pos[0]; ?></div><?php
                                                                                                                                                                                                                                                                                                                }

                                                                                                                                                                                                                                                                                                                //****************************************************
                                                                                                                                                                                                                                                                                                                    ?>


        </div>
    </div>

    <div style="float:left; width:100%; margin-bottom:26px;">
        <div id="<?php echo 'mapa_trafico_' . $pos[0]; ?>" style="float:left; width:calc(100% - 215px); height:127px; background:#f0f0f1; z-index: -1;"></div>
        <div id="infoMensajeroImpackta" style="float:right; width:215px; height:127px; background:#f0f0f1;position: relative;">
            <?php
            if ($pos[3] == "") {
            ?>
                <div id="fotoPerfilMensajero"><img src="img/avatar_sin_mensajero.png" /></div>
                <?php
            } else {
                if ($pos[12] == "") {
                ?>
                    <div id="fotoPerfilMensajero"><img src="img/avatar_sin_mensajero.png" /></div>
                <?php
                } else {
                ?>
                    <div id="fotoPerfilMensajero"><img src="https://impackta.com/myImpackta/img/mensajeros/<?php echo $pos[12]; ?>" /></div>
            <?php
                }
            }
            ?>


            <div style="width:calc(100% - 58px); float:left;">
                <?php if ($pos[3] == "") {
                ?>
                    <div style="float:left; margin-top:40px; font-family:'negrita', 'negritaIE'; margin-left:33px; width: calc(100% - 50px);">Transportista <br />por asignar</div>
                <?php
                } else {
                ?>
                    <div style="float:left; margin-top:40px; font-family:'negrita', 'negritaIE'; margin-left:33px; width: calc(100% - 50px);"><?php echo $pos[3]; ?></div>
                    <div style="float:left; margin-top:3px; margin-left:33px; width: calc(100% - 50px);"><?php echo $pos[4]; ?></div>
                <?php
                }
                ?>
            </div>
            <div style="width:40px; float:left; height:127px; background:#<?php echo $color2; ?>;">
                <div onmousemove="mostrar_title('Imprimir etiquetas', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:100%; text-align:center; cursor:pointer; margin-top:12px;" onclick="imprimir_etiquetas_trafico('<?php echo $pos[0]; ?>');"><img src="img/etiquetas.png" width="18" height="18" /></div>
                <div onmousemove="mostrar_title('Trazar bultos', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:100%; text-align:center; cursor:pointer; margin-top:12px;" onclick="ver_traza_bultos('<?php echo $pos[0]; ?>');"><img src="img/scaner.png" width="18" height="18" /></div>
                <?php
                if ($pos[13] == "Sin Asignar" && $pos[14] == "N" && $totalAlbaranes == 0) {
                ?>
                    <div onmousemove="mostrar_title('Eliminar recogida', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:100%; text-align:center; cursor:pointer; margin-top:68px;" onclick="eliminar_recogida('<?php echo $pos[0]; ?>')"><img src="img/eliminar.png" width="20" height="20" /></div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <?php
    $latitud = $pos[8];

    $longitud = $pos[9];



    $dia = substr($pos[10], 8, 2);

    $mes = substr($pos[10], 5, 2);

    $ano = substr($pos[10], 0, 4);

    $horaMovilidad = $dia . "/" . $mes . "/" . $ano;

    $fechaActual = date("d/m/Y");







    if ($horaMovilidad != $fechaActual || $latitud == "" || $longitud == "") {

        if ($idEmpresa == "SAB") {

            $latitud = "41.347379";

            $longitud = "2.115372";
        } else if ($idEmpresa == "BAD" || $idEmpresa == "DEMO" || $idEmpresa == "MAYRIT") {

            $latitud = "41.441772";

            $longitud = "2.240789";
        }
    }
    ?>

    <script>
        cargar_mapa('<?php echo $latitud; ?>', '<?php echo $longitud; ?>', '<?php echo 'mapa_trafico_' . $pos[0]; ?>');
    </script>

    <?php
    $finded = strpos($cuando, "Hoy");
    if ($finded !== false && $pos[14] == "S") {
    ?>
        <script>
            $("#button_generar_nueva_recogida").hide();
        </script>
    <?php
    }
}



if ($existe == false) {
    ?>

    <div style="float:left; width:100%; text-align:center; margin-top:40px;"><img src="img/llamadas_trafico.png" width="252" height="107" /></div>

    <div style="float:left; width:100%; text-align:center; margin-top:60px; font-family:'negrita', 'negritaIE'">No tienes recogidas<br />programadas para hoy</div>

    <div style="float:left; width:100%; text-align:center; margin-top:20px;">Recuerda que también puedes programar<br />una recogida y más tarde añadir la<br />información de tus envíos.</div>

<?php
}
?>

<form id="redirectForm" action="traza_bultos.php" method="POST" style="display: none;"> <input type="hidden" name="idTrafico" id="idTraficoInput"> </form>