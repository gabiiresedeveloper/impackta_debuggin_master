<?php
include('connect.php');

include 'menu_izquierda.php';
include 'menu_superior.php';

ini_set('max_execution_time', 3000); //300 seconds = 5 minutes

$fechaActual = date("d/m/Y");

$idCliente = $_SESSION["idCliente"];
//$idUsuario = $_GET["idUsuario"]; peta, parece ser que no se usa preguntar a FFCopola
$idGrupo = 0;


$consulta = "SELECT idGrupo FROM clientesgrupos WHERE idCliente='" . $_SESSION["idCliente"] . "' LIMIT 1";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
    $idGrupo = $pos[0];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Perfil</title>
        <style>

            #legend_service ul{
                display: flex;
                margin-left: -40px;
            }

            #legend_service > ul > li{
                text-indent: 10px;
                text-transform: lowercase;
            }

            #legend_service > ul > li:nth-child(1){
                margin-left: -8px;
            }

            #legend_service_recogidas ul{
                display: flex;
                margin-left: -40px;
            }

            #legend_service_recogidas > ul > li{
                text-indent: 10px;
                text-transform: lowercase;
            }

            #legend_service_recogidas > ul > li:nth-child(1){
                margin-left: -8px;
            }

            #legend ul{
                display: flex;
            }

            #legend ul li{
                margin-left: 47px;
            }

            #legend > ul > li:nth-child(1){
                margin-left: 0px;
            }

            #legend3 ul{
                display: flex;
            }

            #legend3 ul li{
                margin-left: 47px;
            }

            .legend {
                list-style:none;
                font-size: 10pt;
                margin-left: 25px;
                cursor: default;
            }

            .legend ul li{
                list-style:none;
                margin-bottom: 20px;
                text-indent: -25px;
            }

            .legend ul li span{ 
                width:20px; 
                height:8px;
                display:inline-block; 
                margin-right:5px; 
                border-radius: 15px;
            }

            .invisible{
                display: none !important;
            }



            #mostrar_articulos{

                margin-left: 20px;
            }  



            #infoPlus_envios{
                margin-left: 240px;
            }


            @media screen and (max-width: 1615px){	
                #div_permisos{
                    width:1151px;
                }     


                #mostrar_estadistica_servicios{
                    width:1151px;
                }  


                #cargando_servicios{
                    width:1151px;
                }



                #mostrar_articulos{
                    width:1151px;
                    margin-left: 0px;
                }  


                #cargando_articulos{
                    width:1151px;
                }


                #mostrar_estadistica_salidas{
                    width:1151px;
                }


                #cargando_salidas{
                    width:1151px;
                }


                #infoPlus_envios{
                    margin-left: 440px;
                }


            }


            @media screen and (max-width: 1210px){	
                #div_permisos{
                    width:754px;
                }




                #mostrar_estadistica_servicios{
                    width:754px;
                }  


                #cargando_servicios{
                    width:754px;
                }



                #mostrar_articulos{
                    width:754px;                    
                }  


                #cargando_articulos{
                    width:754px;
                }


                #mostrar_estadistica_salidas{
                    width:754px;
                }


                #cargando_salidas{
                    width:754px;
                }
                
                
                #infoPlus_envios{
                margin-left: 240px;
            }

            }

        </style>

        <script type="text/javascript" src="js/Chart.js"></script>

        <script>

            var numGraficos = 0;


            function cargar_actividad() {

                var periodo = document.getElementById('actividad_reciente').value;

                $('#cargando').fadeIn(100);

                var parametros = {"periodo": periodo};

                $.ajax({
                    data: parametros,
                    url: 'cargar_actividad_reciente_logistica.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_actividad_reciente").html(response);

                        $('#cargando').fadeOut(100);
                    }
                });
            }



            var chartServicios;
            var chartSalidas;





            function cargar_estadistica_servicios() {
                $('#cargando_servicios').show();


                var periodo = document.getElementById('actividad_servicios').value;

                console.log(periodo);

                document.getElementById('grafico_estadistica_sin_servicios').style.display = 'none';
                document.getElementById('grafico_estadistica_servicios').style.display = 'block';

                var parametros = {"periodo": periodo};

                $.ajax({
                    data: parametros,
                    url: 'cargar_servicios_logistica.php',
                    type: 'post',
                    success: function (response) {

                        try {
                            chartServicios.destroy();
                        } catch (error) {
                            console.info("grafico vacio!");
                        }

                        var ctx = document.getElementById('grafico_estadistica_servicios').getContext('2d');
                        var total = 0;
                        for (var i = 0; i < response.length; i++) {
                            total += parseInt(response[i][0]);
                        }

                        var data = [];
                        var labels = [];
                        var datasets = [];
                        var config = {
                            type: 'doughnut',
                            data: {
                                datasets: [{
                                        data: data,
                                        backgroundColor: ["#9fddf8", "#FFD32E", "#EA7777", "#D7E49F", "#1AC1F0", "#947B13", "#D41C28", "#B4D143", "#87BCD3", "#810307", "#AE97C6", "#FFE699", "#148AAD", "#657B22", "#784A9A"],
                                        fill: false
                                    }],
                                labels: labels
                            },
                            options: {
                                cutoutPercentage: 75,
                                legend: {
                                    display: false
                                },
                                labels: {
                                    display: false
                                },
                                maintainAspectRatio: true,
                                responsive: true,
                                tooltips: {
                                    callbacks: {
                                        label: function (tooltipItem, datas) {
                                            var circulo = tooltipItem.datasetIndex;
                                            var item = tooltipItem.index;
                                            var value = 0;
                                            value = parseInt(datas.datasets[0].data[tooltipItem.index]);
                                            return datas.labels[item];
                                        },
                                        footer: function (tooltipItem, datas) {
                                            var item = tooltipItem[0].index;
                                            var value = 0;
                                            value = parseInt(datas.datasets[0].data[item]);
                                            return [value + " envíos", ((parseInt(value) * 100) / total).toFixed(2) + "%"];
                                        }
                                    }
                                }
                            }
                        };
                        chartServicios = new Chart(ctx, config);
                        for (var i = 0; i < response.length; i++) {
                            v = response[i][0];
                            f = response[i][1];
                            data.push(v);
                            labels.push(f);
                        }
                        chartServicios.update();
                        $("#legend_service").html(chartServicios.generateLegend());
                        $("#legend_service").hide();
                        $("#infoPlus_envios").html("<span style='font-weight:900; font-size:32px;z-index: -1'>" + total + " </span><br/>Envíos");

                        if (response.length == 0) {
                            document.getElementById('grafico_estadistica_sin_servicios').style.display = 'block';
                            document.getElementById('grafico_estadistica_servicios').style.display = 'none';
                        } else {
                            document.getElementById('grafico_estadistica_sin_servicios').style.display = 'none';
                        }
                        $('#cargando_servicios').hide();
                    }, dataType: "json"
                });
            }






            function cargar_estadistica_salidas() {
                $('#cargando_salidas').show();

                var periodo = document.getElementById('actividad_salidas').value;

                var parametros = {"periodo": periodo};

                $.ajax({
                    data: parametros,
                    url: 'cargar_estadistica_actividad_salidas.php',
                    type: 'post',
                    success: function (response) {

                        try {
                            chartSalidas.destroy();
                        } catch (error) {
                            console.info("grafico vacio!");
                        }

                        var ctx = document.getElementById('grafico_estadistica_salidas').getContext('2d');


                        var data = [];
                        var labels = [];
                        var datasets = [];
                        var config = {
                            type: 'line',
                            data: {
                                datasets: [{
                                        data: data,
                                        backgroundColor: "rgb(20, 138, 173)",
                                        borderColor: "rgb(20, 138, 173)",
                                        fill: false,
                                        label: "Envíos realizados",
                                        pointRadius: '4',
                                    }],
                                labels: labels
                            },
                            options: {
                                maintainAspectRatio: false,
                                legend: {
                                    display: false
                                },
                                scales: {
                                    xAxes: [{
                                            stacked: false,
                                            beginAtZero: true,
                                            ticks: {
                                                stepSize: 1,
                                                min: 0,
                                                autoSkip: true
                                            }
                                        }]
                                }
                            }
                        };
                        chartSalidas = new Chart(ctx, config);



                        for (var i = 0; i < response.length; i++) {
                            v = response[i][0];
                            f = response[i][1];
                            data.push(v);
                            labels.push(f);
                        }
                        chartSalidas.update();
                        $('#cargando_salidas').hide();
                    }, dataType: "json"
                });
            }





            function cargar_estadistica_articulos() {
                $('#cargando_articulos').fadeIn(100);

                var periodo = document.getElementById('actividad_articulos').value;
                var usuario = document.getElementById('actividad_articulos_usuario').value;

                var parametros = {"periodo": periodo, "usuario": usuario};

                $.ajax({
                    data: parametros,
                    url: 'cargar_estadistica_actividad_articulos.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_estadistica_articulos").html(response);
                        $('#cargando_articulos').fadeOut(100);
                    }
                });
            }


        </script>
    </head>

    <body>
        <div class="contenido">
            <div class="titulo_menu">Informes</div>


            <div class="xl" id="div_permisos">

                <div style="float:left; width: 100%; margin-bottom: 10px;">
                    <div onclick="window.location.href = 'perfil_actividad.php'" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Transporte</div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;" >Logística</div>
                </div>


                <div id="mostrar_estadistica_servicios" style="float:left; height:500px; margin-left: 0;" class="m">
                    <div id="cargando_servicios" class="m" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 500px;">
                        <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                    </div>
                    <div class="titulo" style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:0px;">
                        <div style="float:left; margin-top: 8px;font-size: 18px;">Servicios utilizados</div>
                        <!--<div style="float: right;margin-top: 10px;" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>-->
                        <select class="select" name="actividad_servicios" id="actividad_servicios" style="float:right; width:145px; margin-right:50px;" onchange="cargar_estadistica_servicios();">
                            <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                        </select>
                    </div>
                    <div class="subrayado_titulo"></div>

                    <div id="grafico_estadistica_sin_servicios" style="float:left; width:100%; display:none">
                        <div style='float:left; width:100%; margin-top:125px; text-align:center'><img src='img/alerta3.png' width='79' height='79' /></div>
                        <div style='float:left; width:100%; margin-top:25px; margin-bottom:10px; text-align:center; font-family:"negrita", "negritaIE"; font-size: 18px'>No hay datos que mostrar</div>
                    </div>

                    <div style="float:left; width:510px; margin-left: 122px;">
                        <div id="infoPlus_envios" style="float: left;position: absolute;margin-top: 110px;text-align: center;font-size: 20px;width: 275px;z-index: -1;margin-left: 118px;"></div>
                        <canvas id="grafico_estadistica_servicios"></canvas>
                    </div>
                    <div id="legend_service" style="float: left;width: 100%;margin-left: 0px;margin-top: 33px;" class="legend"></div>   
                </div>





                <div id="mostrar_articulos" style="float:left; height:500px;" class="m">
                    <div id="cargando_articulos" class="m" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 500px;">
                        <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                    </div>
                    <div class="titulo" style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:0px;">
                        <div style="float:left; margin-top: 8px;font-size: 18px;">Artículos</div>
                        <!--<div style="float: right;margin-top: 10px;" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>-->


                        <select class="select" name="actividad_articulos_usuario" id="actividad_articulos_usuario" style="float:left; max-width:400px; margin-left:20px;padding-right: 40px;" onchange="cargar_estadistica_articulos();">

                            <option style="background:#1ac1f0; color:#FFF" value="0">Todos los usuarios</option>

                            <?php
                            $consulta = "SELECT idUsuario, codigo, nombre, apellidos FROM clientesusuarios WHERE idCliente = '$idCliente' ORDER by nombre, apellidos";
                            $result = mysqli_query($link, $consulta);
                            while ($pos = mysqli_fetch_array($result))
                            {
                                ?>
                                <option style="background:#1ac1f0; color:#FFF" value="<?php echo $pos[0]; ?>"><?php echo $pos[2] . " " . $pos[3] . " [" . $pos[1] . "]"; ?></option>
                                <?php
                            }
                            ?>


                        </select>


                        <select class="select" name="actividad_articulos" id="actividad_articulos" style="float:right; width:145px; margin-right:50px;" onchange="cargar_estadistica_articulos();">
                            <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                        </select>
                    </div>
                    <div class="subrayado_titulo"></div>



                    <div id="mostrar_estadistica_articulos" style="float:left; width:100%; overflow: auto; height: 430px;"></div>
                </div>





                <div id="mostrar_estadistica_salidas" style="float:left; height:500px; margin-left: 0px;" class="xl">
                    <div id="cargando_salidas" class="xl" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 500px;">
                        <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                    </div>
                    <div class="titulo" style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:0px;">
                        <div style="float:left; margin-top: 8px;font-size: 18px;">Histórico salidas</div>
                        <!--<div style="float: right;margin-top: 10px;" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>-->
                        <select class="select" name="actividad_salidas" id="actividad_salidas" style="float:right; width:145px; margin-right:50px;" onchange="cargar_estadistica_salidas();">
                            <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                        </select>
                    </div>
                    <div class="subrayado_titulo"></div>



                    <div style="float:left; width:100%;"><canvas id="grafico_estadistica_salidas" style="width:100%; height:440px;"></canvas></div>
                </div>











                <div class="subrayado_titulo"></div>









                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:20px;">                                        
                    <div style="float:left; margin-top: 8px;">Actividad reciente</div>
                    <select class="select" name="actividad_reciente" id="actividad_reciente" style="float:left; width:150px; margin-left:50px;" onchange="cargar_actividad();">
                        <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                    </select>
                </div>

                <div id="mostrar_actividad_reciente" style="float:left; width:100%; min-height: 500px;"></div>  
            </div>


        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>


<script>
    cargar_actividad();
    cargar_estadistica_servicios();
    cargar_estadistica_articulos();
    cargar_estadistica_salidas();
</script>