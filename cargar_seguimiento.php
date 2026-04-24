<?php
include('connect.php');


if (!isset($_SESSION["idUsuario"])) {
    exit();
}


$albaran = $_POST['albaran'];
?>

<!--mapbox-->
<script src='https://api.tiles.mapbox.com/mapbox-gl-js/v0.54.0/mapbox-gl.js'></script>
<link href='https://api.tiles.mapbox.com/mapbox-gl-js/v0.54.0/mapbox-gl.css' rel='stylesheet' />

<script src='https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.3.0/mapbox-gl-geocoder.min.js'></script>
<link rel='stylesheet' href='https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.3.0/mapbox-gl-geocoder.css' type='text/css' />
<!--mapbox-->
<div id="sombra5" style="position: fixed; top: 0px; bottom: 0px; left: 0px; right: 0px; background-color: rgba(0,0,0,0.4); z-index: 3; display:none;"></div>

<?php
$alb = substr($albaran, 0, 7);
$subalb = substr($albaran, 7, 3);

$consult = "SELECT se.estado, e.nombreParaCliente, s.diasTransito, DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoPostalDestino, a.paisdestino, si.albaranGLS, a.ruta, a.poblacionOrigen, a.poblacionDestino, 
(SELECT DATE_FORMAT(fpe.fechaPrevista, '%d-%m-%Y') FROM fechaprevistaentrega fpe WHERE fpe.serviciocompleto=se.serviciocompleto ORDER by fechaPrevista DESC LIMIT 1) as fechaPrevista, ma.parcelNumber   
FROM seguimientoestados se 
JOIN estados e ON e.idEstado=se.estado 
JOIN albaranes a ON a.albaran=se.albaran AND a.subAlbaran=se.subAlbaran 
JOIN servicios s ON s.idServicio=a.servicio 
LEFT JOIN seguimientointernacionales si ON si.serviciocompleto=a.serviciocompleto
LEFT JOIN matchingalbruta ma on ma.albmyimpackta = a.serviciocompleto
WHERE se.albaran='$alb' AND se.subAlbaran='$subalb' AND se.estado IN ('100','1','11','2','3','5','7','71','9','12','13') 
ORDER by se.fecha DESC, se.idAlbaranEstado DESC LIMIT 1";

$result = mysqli_query($link, $consult);
if ($pos = mysqli_fetch_array($result)) {
    $estado = $pos[0];
    $nombreEstado = $pos[1];
    $diasTransito = $pos[2];
    $fechaEnvio = $pos[3];
    $cp = $pos[4];
    $pais = $pos[5];
    $albInternacional = $pos[6];
    $ruta = $pos[7];
    $poblacionOrigen = $pos[8];
    $poblacionDestino = $pos[9];
    $fechaPrevistaEntrega = $pos[10];
    $parcelNumber = $pos[11];

    if ($estado == '100') {
?>
        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:64px;">&nbsp;</div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabado</div>
        </div>


        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En tránsito</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En agencia</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>
    <?php
    } elseif ($estado == '1') {
    ?>
        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:64px;">&nbsp;</div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabado</div>
        </div>


        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En agencia</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>
    <?php
    } elseif ($estado == '11') {
    ?>
        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:64px;">&nbsp;</div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabado</div>
        </div>


        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En agencia</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>
    <?php
    } elseif ($estado == '2') {
    ?>
        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:64px;">&nbsp;</div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabado</div>
        </div>


        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En agencia</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En reparto</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>
    <?php
    } elseif ($estado == '3') {
    ?>
        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:64px;">&nbsp;</div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabado</div>
        </div>


        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En agencia</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:64px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En reparto</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px;"></div>
                <div class="redonda" style="background:#00C0F3;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Entregado</div>

        </div>
    <?php
    } else {
    ?>
        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:64px;">&nbsp;</div>
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">Grabado</div>
        </div>


        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">En tránsito</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">En agencia</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">En reparto</div>
        </div>



        <div style="float:left; width:150px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:64px; border-bottom: 1px solid #C8C9CB;"></div>
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">Entregado</div>

        </div>
    <?php
    }
    ?>
    <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:20px;"></div>

    <div style="float:left; font-family:'negrita', 'negritaIE'; width:130px; overflow:hidden; height:17px;">Población origen:</div>
    <div style="float:left; margin-left:5px; width:600px; overflow:hidden; height:20px;"><?php echo $poblacionOrigen; ?></div>

    <div style="float:left; font-family:'negrita', 'negritaIE'; width:134px; overflow:hidden; height:17px;">Población destino:</div>
    <div style="float:left; margin-left:5px; width:600px; overflow:hidden; height:20px;"><?php echo $poblacionDestino; ?></div>


    <?php
    $consult = "SELECT ag.idAgencia, ag.nombre, ag.codigoPostal, ag.poblacion, ag.direccion, ag.telefono, ag.email FROM albaranes a JOIN agencias ag ON a.aDestino=ag.idAgencia AND a.ruta=ag.idRuta WHERE a.albaran='$alb' AND a.subAlbaran='$subalb'";
    $result = mysqli_query($link, $consult);
    if ($pos = mysqli_fetch_array($result)) {
        if (!empty($pos[2]) || !empty($pos[3]) || !empty($pos[4])) {
    ?>

            <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:10px;"></div>

            <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; overflow:hidden; height:17px;">Delegación de destino</div>

            <div style="float:left; margin-top:12px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>
            <div style="float:left; margin-left:10px; width:720px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $pos[4] . ". " . $pos[2] . ", " . $pos[3]; ?></div>

            <div style="float:left; margin-top:12px;"><img src="img/telefono2.png" width="19" height="19" /></div>
            <div style="float:left; margin-left:10px; width:150px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[5]; ?></div>

            <div style="float:left; margin-top:15px;"><img src="img/email2.png" width="20" height="12" /></div>
            <div style="float:left; margin-left:10px; width:500px; overflow:hidden; height:20px; margin-top:12px;"><?php echo $pos[6]; ?></div>
    <?php
        }
    }
    ?>

    <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:10px;"></div>

    <div style="float:left; width: 100%;">
        <div style="float:left; font-family:'negrita', 'negritaIE'; overflow:hidden; height:17px;">Estado: </div>
        <div style="float:left; margin-left:5px; width:600px; overflow:hidden; height:20px;"><?php echo $nombreEstado; ?></div>
    </div>


    <?php
    if (!empty($fechaPrevistaEntrega)) {
    ?>
        <div style="float:left; width: 100%;">
            <div style="float:left; font-family:'negrita', 'negritaIE'; overflow:hidden; height:17px;">Fecha prevista de entrega: </div>
            <div style="float:left; margin-left:5px; overflow:hidden; height:20px;"><?php echo $fechaPrevistaEntrega; ?></div>
        </div>
        <?php
    }


    if (!empty($albInternacional) || !empty($parcelNumber)) {
        if ($ruta == "6" && !empty($albInternacional)) {
        ?>
            <div style="float:left; width: 100%; margin-top:5px;">
                <div style="float:left; font-family:'negrita', 'negritaIE'; height:17px;">Tracking internacional: </div>
                <div style="float:left; margin-left:5px; height:20px;"><?php echo $albInternacional; ?></div>
                <div style="float:left; color:#00C0F3; font-weight:bold; text-decoration:underline; cursor:pointer; margin-left:10px;" onclick="window.open('https://gls-group.eu/EU/en/parcel-tracking?match=<?php echo $albInternacional; ?>')">+ info</div>
            </div>
        <?php
        } else if ($ruta == "6" && !empty($parcelNumber)) {
        ?>
            <div style="float:left; width: 100%; margin-top:5px;">
                <div style="float:left; font-family:'negrita', 'negritaIE'; height:17px;">Tracking internacional: </div>
                <div style="float:left; margin-left:5px; height:20px;"><?php echo $parcelNumber; ?></div>
                <div style="float:left; color:#00C0F3; font-weight:bold; text-decoration:underline; cursor:pointer; margin-left:10px;" onclick="window.open('https://gls-group.eu/EU/en/parcel-tracking?match=<?php echo $parcelNumber; ?>')">+ info</div>
            </div>
        <?php
        } elseif ($ruta == "5") {
        ?>
            <div style="float:left; width: 100%; margin-top:5px;">
                <div style="float:left; font-family:'negrita', 'negritaIE'; height:17px;">Tracking internacional: </div>
                <div style="float:left; margin-left:5px; height:20px;"><?php echo $albInternacional; ?></div>
                <div style="float:left; color:#00C0F3; font-weight:bold; text-decoration:underline; cursor:pointer; margin-left:10px;" onclick="window.open('https://www.mbe.es/en/tracking?c=<?php echo $albInternacional; ?>')">+ info</div>
            </div>
    <?php
        }
    }
    ?>

    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; overflow:hidden; height:17px; margin-top:5px;">Seguimiento</div>


    <div style="float:left; width:100%; height:165px; overflow:auto;">


        <?php
        //CALCULAR FECHA REPARTO

        $fechaReparto = $fechaEnvio;
        $diaSemana = date("N", strtotime($fechaReparto));

        $modificada = false;

        for ($i = 0; $i < $diasTransito; $i++) {
            if ($modificada == false) {
                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                $diaSemana = date("N", strtotime($fechaReparto));
            } else {
                $modificada = false;
                $i = $i - 1;
            }

            //SI ES SABADO LE SUMO 2 DIAS Y SI ES DOMINGO 1 PARA QUE EL SIGUIENTE DIA DE REPARTO SEA LUNEA
            if ($diaSemana == 6) {
                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                $diaSemana = date("N", strtotime($fechaReparto));
            } else if ($diaSemana == 0) {
                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                $diaSemana = date("N", strtotime($fechaReparto));
            }

            $dia = substr($fechaReparto, 0, 2);
            $mes = substr($fechaReparto, 3, 2);
            $ano = substr($fechaReparto, 6, 4);
            $fechaFestivoBBDD = $ano . "/" . $mes . "/" . $dia;

            $consult = "SELECT codigopostal FROM festivos WHERE pais='$pais' AND fecha='$fechaFestivoBBDD' AND (codigopostal like '%X%' OR codigopostal='$cp') GROUP BY codigopostal";
            $result = mysqli_query($link, $consult);
            while ($pos = mysqli_fetch_array($result)) {
                if ($modificada == false) {

                    $cpFestivo = $pos[0];

                    if ($cpFestivo == $cp) {

                        $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                        $diaSemana = date("N", strtotime($fechaReparto));

                        if ($diaSemana == 6) {
                            $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                            $diaSemana = date("N", strtotime($fechaReparto));
                        } else if ($diaSemana == 0) {
                            $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                            $diaSemana = date("N", strtotime($fechaReparto));
                        }

                        $modificada = true;
                    } else {
                        if ($cpFestivo == "XXXXX" || $cpFestivo == "XXXX") {
                            $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                            $diaSemana = date("N", strtotime($fechaReparto));

                            if ($diaSemana == 6) {
                                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                                $diaSemana = date("N", strtotime($fechaReparto));
                            } else if ($diaSemana == 0) {
                                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                                $diaSemana = date("N", strtotime($fechaReparto));
                            }

                            $modificada = true;
                        } else {
                            $cpFestivo = str_replace("X", "", $cpFestivo);
                            $cpCortado = substr($cp, 0, strlen($cpFestivo));

                            if ($cpFestivo == $cpCortado) {
                                //echo "<div style='float:left; width:100%;'>El ".$fechaReparto." es festivo en ".$cpFestivo."</div>";


                                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                                $diaSemana = date("N", strtotime($fechaReparto));

                                if ($diaSemana == 6) {
                                    $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                                    $diaSemana = date("N", strtotime($fechaReparto));
                                } else if ($diaSemana == 0) {
                                    $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                                    $diaSemana = date("N", strtotime($fechaReparto));
                                }


                                //echo "<div style='float:left; width:100%;'>2. Siguiente dia de reparto: ".$fechaReparto."</div>";

                                $modificada = true;
                            }
                        }
                    }
                }
            }
        }
        $consult = "SELECT se.estado, e.nombreParaCliente, DATE_FORMAT(se.fecha, '%d-%m-%Y'), i.nombre, i.noMostrar, i.diasTransito, DATE_FORMAT(se.fecha, '%H:%i'),se.`idAlbaranEstado`
        FROM seguimientoestados se 
        JOIN estados e ON e.idEstado=se.estado 
        LEFT JOIN incidencias i ON i.idIncidencia=se.incidencia
        WHERE se.albaran='$alb' AND se.subAlbaran='$subalb' 
        ORDER BY se.fecha DESC";
        $result = mysqli_query($link, $consult);
        while ($pos = mysqli_fetch_array($result)) {
            $idEstado = $pos[0];
            $estado = $pos[1];
            $fecha = $pos[2];
            $hora = $pos[6];
            $incidencia = $pos[3];
            $noMostrar = $pos[4];
            $incidenciaDiasTransito = $pos[5];


            if ($idEstado == "4") {
                $estado = $incidencia;

                if ($noMostrar == "0") {
                    if ($incidenciaDiasTransito == "1") {
                        $diaIncidencia = substr($fecha, 0, 2);
                        $mesIncidencia = substr($fecha, 3, 2);
                        $anoIncidencia = substr($fecha, 6, 4);

                        $diaReparto = substr($fechaReparto, 0, 2);
                        $mesReparto = substr($fechaReparto, 3, 2);
                        $anoReparto = substr($fechaReparto, 6, 4);

                        if (($anoIncidencia < $anoReparto) || ($anoIncidencia == $anoReparto && $mesIncidencia < $mesReparto) || ($anoIncidencia == $anoReparto && $mesIncidencia == $mesReparto && $diaIncidencia < $diaReparto)) {
                            $noMostrar = "1";
                        }
                    } else {
                        $noMostrar = "0";
                    }
                } else {
                    $noMostrar == "1";
                }
            } else {
                $noMostrar = "0";
            }

            if ($noMostrar == "0") {
        ?>
                <div style="float:left; width:100%; overflow:hidden; height:22px; margin-top:10px; <?php if ($idEstado == "4") { ?> color:#ea7777; <?php } ?>">
                    <div style="float:left;width: 75%;height: 17px;overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $fecha . " " . $hora . " - " . $estado; ?>

                    </div>
                    <?php
                    if ($idEstado == "13") {
                        $consult2 = "SELECT parcelShop FROM seguimientointernacionales WHERE serviciocompleto='$albaran' AND parcelShop IS NOT NULL AND parcelShop<>''";
                        $result2 = mysqli_query($link, $consult2);
                        if ($pos2 = mysqli_fetch_array($result2)) {
                    ?>
                            <div style="float:left; color:#00C0F3; font-weight:bold; text-decoration:underline; cursor:pointer; margin-left:10px;" onclick="abrir_parcel_shop('<?php echo $albaran; ?>', 'cargar_parcel_shop_internacional.php');">+ info</div>
                            <?php
                        } else {
                            $consult3 = "SELECT nombre FROM seguimiento_parcelshop WHERE serviciocompleto='$albaran'";
                            $result3 = mysqli_query($link, $consult3);
                            if ($pos3 = mysqli_fetch_array($result3)) {
                            ?>
                                <div style="float:left; color:#00C0F3; font-weight:bold; text-decoration:underline; cursor:pointer; margin-left:10px;" onclick="abrir_parcel_shop('<?php echo $albaran; ?>', 'cargar_parcel_shop.php');">+ info</div>
                    <?php
                            }
                        }
                    }
                    ?>

                </div>
        <?php
            }
        }
        echo '<script>$(".resolutor").hide();$(".resolutor:first").show();</script>';
        ?>
    </div>
<?php
} else {
?>
    <div style="float:left; width:100%; text-align:center">
        <img style="margin-top:10px;" src="img/info5.png" width="79" height="79" /><br /><br />
        El envío seleccionado aún no tiene ningún estado
    </div>
<?php
}
?>