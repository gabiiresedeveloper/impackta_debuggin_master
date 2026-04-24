<script type="text/javascript">

    function cargar_mapa(lat, lon, mapa) {
        console.log(mapa);
        var longitud = parseFloat(lon);

        var latitud = parseFloat(lat);
        if ($.isNumeric(longitud) == false) {
            longitud = 2.240743;
        }

        if ($.isNumeric(latitud) == false) {
            latitud = 41.441924;
        }



        var dir = {lat: latitud, lng: longitud};

        //nuevo mapas FCO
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

        geojson.features.forEach(function (marker) {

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
            var parametros = {"idTrafico": idTrafico};

            $.ajax({
                data: parametros,
                url: 'borrar_llamada.php',
                type: 'post',
                success: function (response) {

                    if (response[0] == false) {
                        alert("No ha sido posible eliminar la recogida, debe contactar con administración.");
                    }

                    cargar_trafico();
                    $('#cargando').fadeOut(100);
                }, dataType: "json"
            });
        }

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
        float:left;
        max-height: 61px;
        margin-left: -43px;
        margin-top:27px;
    }

    #fotoPerfilMensajero img { 
        max-width: 100%;
        max-height:61px;
        -moz-border-radius:61px;
        -webkit-border-radius:61px;
        border-radius:61px;
    }

</style>

<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];
$fechaDesde = date("Y/m/d");
$fecha = date('Y-m-j');
$nuevafecha = strtotime('+1 day', strtotime($fecha));
$fechaHasta = date('Y/m/d', $nuevafecha);
$existe = false;


$consulta = "SELECT t.idTrafico, t.horaDesde, t.horaLimite, m.nombre, m.telefono, tt.color, tt.color2, dho.remitente, m.latitud, m.longitud, m.horaMovilidad, t.fecha, m.imagen, t.estado, t.fijo FROM trafico t JOIN traficotipo tt ON t.idTraficoTipo=tt.idTraficoTipo JOIN direccioneshabitualesorigen dho ON dho.idDireccionHabitual= t.idOrigen LEFT JOIN mensajeros m ON m.idMensajero=t.idMensajero AND m.idEmpresa=t.idEmpresa WHERE t.idCliente='$idCliente' AND ((t.fecha='$fechaDesde' AND t.estado<>'Anulado' AND t.estado<>'Incidencia') OR (t.fecha='$fechaHasta' AND t.estado<>'Finalizado' AND t.estado<>'Anulado' AND t.estado<>'Incidencia')) ORDER BY t.fecha, t.horaDesde, t.horaLimite";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $dia = substr($pos[11], 8, 2);
    $mes = substr($pos[11], 5, 2);
    $ano = substr($pos[11], 0, 4);
    $fechaTrafico = $ano . "/" . $mes . "/" . $dia;
    $cuando = "Hoy, ";

    if ($fechaTrafico != $fechaDesde)
        $cuando = "Mañana, ";

    $cuando = $cuando . $pos[1] . " - " . $pos[2] . "h";
    $color1 = $pos[5];
    $color2 = $pos[6];

    if ($pos[13] == "Finalizado") {
        $cuando = "Ya hemos recogido";
        $color1 = "A9A9AB";
        $color2 = "C4C4C6";
    }

    $existe = true;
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
                $consulta2 = "SELECT COUNT(*) FROM traficolineas tl WHERE tl.idTrafico='" . $pos[0] . "'";
                $result2 = mysqli_query($link, $consulta2);
                if ($pos2 = mysqli_fetch_array($result2)) {
                    $totalAlbaranes = $pos2[0]
                    ?>
                    <div style="float:right"><?php echo $totalAlbaranes; ?></div>
                    <?php
                }
                ?>      
            </div>

            <div style="float:left; margin-top: 9px; margin-right:8px;"><?php echo "#" . $pos[0]; ?></div>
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
                <?php
                if ($pos[3] == "") {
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
                <div onmousemove="mostrar_title('Imprimir etiquetas', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:100%; text-align:center; cursor:pointer; margin-top:12px;" onclick="if (confirm('Se imprimirán todas las etiquetas asociadas a esta recogida. ¿Deseas continuar?.')) {
                                window.open('etiquetas_trafico.php?idTrafico=<?php echo $pos[0]; ?>');
                            }"><img src="img/etiquetas.png" width="18" height="18" /></div>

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
}

if ($existe == false) {
    ?>
    <div style="float:left; width:100%; text-align:center; margin-top:40px;"><img src="img/llamadas_trafico.png" width="252" height="107" /></div>
    <div style="float:left; width:100%; text-align:center; margin-top:60px; font-family:'negrita', 'negritaIE'">No tienes recogidas<br />programadas para hoy</div>
    <div style="float:left; width:100%; text-align:center; margin-top:20px;">Recuerda que también puedes programar<br />una recogida y más tarde añadir la<br />información de tus envíos.</div>
        <?php
    }
    ?>

