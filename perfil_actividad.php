<?php
include('connect.php');

//Dogfy no puede entrar, lo hecho (web down)
if ($_SESSION["idCliente"] == "34235") {
    header("Location: perfil.php");
    exit();
}

include 'menu_izquierda.php';
include 'menu_superior.php';

//ini_set('max_execution_time', 3000); //300 seconds = 5 minutes


if (isset($_GET["idUsuario"])) {
    $idUsuario = $_GET["idUsuario"];
} else {
    $idUsuario = $_SESSION["idUsuario"];
}

if (isset($_GET["idcliente"])) {
    $_SESSION["idCliente"] = $_GET["idcliente"];
}


$fechaActual = date("d/m/Y");
$idGrupo = 0;
$consulta = "SELECT idGrupo FROM clientesgrupos WHERE idCliente='" . $_SESSION["idCliente"] . "' LIMIT 1";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
    $idGrupo = $pos[0];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Perfil</title>
    <style>
        #legend_service ul {
            display: flex;
            margin-left: -40px;
        }

        #legend_service>ul>li {
            text-indent: 10px;
            text-transform: lowercase;
        }

        #legend_service>ul>li:nth-child(1) {
            margin-left: -8px;
        }

        #legend_service_recogidas ul {
            display: flex;
            margin-left: -40px;
        }

        #legend_service_recogidas>ul>li {
            text-indent: 10px;
            text-transform: lowercase;
        }

        #legend_service_recogidas>ul>li:nth-child(1) {
            margin-left: -8px;
        }

        #legend ul {
            display: flex;
        }

        #legend ul li {
            margin-left: 47px;
        }

        #legend>ul>li:nth-child(1) {
            margin-left: 0px;
        }

        #legend3 ul {
            display: flex;
        }

        #legend3 ul li {
            margin-left: 47px;
        }

        .legend {
            list-style: none;
            font-size: 9pt;
            margin-left: 25px;
            cursor: default;
        }

        .legend ul li {
            list-style: none;
            margin-bottom: 20px;
            text-indent: -25px;
        }

        .legend ul li span {
            width: 20px;
            height: 8px;
            display: inline-block;
            margin-right: 5px;
            border-radius: 15px;
        }

        .invisible {
            display: none !important;
        }

        #mostrar_estadistica_servicios {
            /*width:calc(30% - 20px);*/
        }


        #mostrar_estadistica_envios {
            /*width:calc(70% - 20px);*/
        }


        #mostrar_estadistica_recogidas {
            /*width:calc(70% - 20px);*/
        }

        #fotoPerfil {
            height: 90px;
            width: 90px;
            background-repeat: no-repeat;
            background-position: 50%;
            border-radius: 50%;
        }


        @media screen and (max-width: 1615px) {
            #div_permisos {
                width: 1151px;
            }


            #mostrar_estadistica_servicios {
                width: 100%;
            }

            #div_incidencias {
                width: 100%;
                margin-left: 0 !important;
            }

            #mostrar_estadistica_servicios_recogidas {
                width: 100%;
                margin-left: 0 !important;
            }

            #div_ratio_primera_entrega {
                width: 100%;
            }

            #mostrar_estadistica_envios {
                width: 100%;
            }


            #mostrar_estadistica_recogidas {
                width: 100%;
            }
        }


        @media screen and (max-width: 1210px) {
            #div_permisos {
                width: 754px;
            }
        }
    </style>

    <script type="text/javascript" src="js/Chart.js"></script>

    <script>
        var usuarios = new Array();
        var numGraficos = 0;
        var intro = true;

        $(document).ready(function() {
            $(document).click(function(e) {
                if (document.getElementById('ayudar_actividad').style.display == "none") {} else {
                    if (e.target.id != 'ayudar_actividad_i' && e.target.id != 'ayudar_actividad_cuadrado')
                        $('#ayudar_actividad').fadeToggle();
                }
            });
        });

        function activar_desactivar_usuario(usuario) {
            console.log(usuario);
            intro = true;
            var existe = false;
            var a = 0;

            while (usuarios.length > a && existe == false) {
                if (usuarios[a] == usuario) {
                    //CAMBIOS FRANCISCO AGOSTO
                    // if (usuarios.length > 1) {
                    usuarios.splice(a, 1);
                    //}
                    //CAMBIOS FRANCISCO AGOSTO
                    existe = true;
                    document.getElementById('seleccion_usuario_' + usuario).style.display = "block";
                    document.getElementById('seleccion_usuario_todos').style.display = "block";
                }

                a = a + 1;
            }

            if (existe == false) {
                usuarios.push(usuario);
                document.getElementById('seleccion_usuario_' + usuario).style.display = "none";
            }

            //                cargar_actividad(document.getElementById('actividad_reciente').value);
        }


        function activar_todos_usuario(usuario) {
            intro = true;

            var u = JSON.parse(usuario);
            usuarios = new Array();

            for (i = 0; i < u.length; i++) {
                usuarios.push(u[i]);
                document.getElementById('seleccion_usuario_' + u[i]).style.display = "none";
            }

            document.getElementById('seleccion_usuario_todos').style.display = "none";

            //                cargar_actividad(document.getElementById('actividad_reciente').value);
        }


        function cargar_actividad(periodo) {
            //$('#cargando_reciente').show();
            if (periodo == undefined) {
                periodo = "encurso";
            }

            var parametros = {
                "periodo": periodo
            };

            $.ajax({
                data: parametros,
                url: 'cargar_actividad_reciente_todos.php',
                type: 'get',
                success: function(response) {
                    $("#mostrar_actividad_reciente").html(response);
                    //$('#cargando_reciente').hide();

                }
            });
        }

        var chartEnvios;
        var chartEnviosUsuario;
        var chartRecogidas;
        var chartRecogidasUsuario;
        var chartServicios;
        var chartServicios_recogidas;
        var chartSalidas;
        var chartRatios;
        var chartIncidencias;

        function cargar_estadistica_servicios(periodo) {
            $('#cargando_servicios').show();

            document.getElementById('grafico_estadistica_sin_servicios').style.display = 'none';
            document.getElementById('grafico_estadistica_servicios').style.display = 'block';

            var parametros = {
                "periodo": periodo
            };
            console.log(usuarios);
            $.ajax({
                data: parametros,
                url: 'cargar_estadistica_actividad_servicios.php',
                type: 'get',
                success: function(response) {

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
                                    label: function(tooltipItem, datas) {
                                        var circulo = tooltipItem.datasetIndex;
                                        var item = tooltipItem.index;
                                        var value = 0;
                                        value = parseInt(datas.datasets[0].data[tooltipItem.index]);
                                        return datas.labels[item];
                                    },
                                    footer: function(tooltipItem, datas) {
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
                },
                dataType: "json"
            });
        }

        function cargar_estadistica_servicios_recogidas(periodo) {
            $('#cargando_servicios_recogidas').show();

            document.getElementById('grafico_estadistica_sin_servicios_recogidas').style.display = 'none';
            document.getElementById('grafico_estadistica_servicios_recogidas').style.display = 'block';

            var parametros = {
                "periodo": periodo
            };
            $.ajax({
                data: parametros,
                url: 'cargar_estadistica_actividad_servicios_recogidas.php',
                type: 'get',
                success: function(response) {

                    try {
                        chartServicios_recogidas.destroy();
                    } catch (error) {
                        console.info("grafico vacio!");
                    }

                    var ctx = document.getElementById('grafico_estadistica_servicios_recogidas').getContext('2d');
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
                                    label: function(tooltipItem, datas) {
                                        var circulo = tooltipItem.datasetIndex;
                                        var item = tooltipItem.index;
                                        var value = 0;
                                        value = parseInt(datas.datasets[0].data[tooltipItem.index]);
                                        return datas.labels[item];
                                    },
                                    footer: function(tooltipItem, datas) {
                                        var item = tooltipItem[0].index;
                                        var value = 0;
                                        value = parseInt(datas.datasets[0].data[item]);
                                        return [value + " recogidas", ((parseInt(value) * 100) / total).toFixed(2) + "%"];
                                    }
                                }
                            }
                        }
                    };
                    chartServicios_recogidas = new Chart(ctx, config);
                    for (var i = 0; i < response.length; i++) {
                        v = response[i][0];
                        f = response[i][1];
                        data.push(v);
                        labels.push(f);
                    }
                    chartServicios_recogidas.update();
                    $("#legend_service_recogidas").html(chartServicios_recogidas.generateLegend());
                    $("#legend_service_recogidas").hide();
                    $("#infoPlus_recogidas").html("<span style='font-weight:900; font-size:32px;z-index: -1'>" + total + " </span><br/>Recogidas");

                    if (response.length == 0) {
                        document.getElementById('grafico_estadistica_sin_servicios_recogidas').style.display = 'block';
                        document.getElementById('grafico_estadistica_servicios_recogidas').style.display = 'none';
                    } else {
                        document.getElementById('grafico_estadistica_sin_servicios_recogidas').style.display = 'none';
                    }
                    $('#cargando_servicios_recogidas').hide();

                },
                dataType: "json"
            });
        }

        function cargar_estadistica_envios(periodo) {
            $('#cargando_envios').show();

            var parametros = {
                "periodo": periodo
            };

            $.ajax({
                data: parametros,
                url: 'cargar_estadistica_actividad_envios.php',
                type: 'get',
                success: function(response) {

                    try {
                        chartEnvios.destroy();
                    } catch (error) {
                        console.info("grafico vacio!");
                    }

                    var ctx = document.getElementById('grafico_estadistica_envios').getContext('2d');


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
                    chartEnvios = new Chart(ctx, config);



                    for (var i = 0; i < response.length; i++) {
                        v = response[i][0];
                        f = response[i][1];
                        data.push(v);
                        labels.push(f);
                    }
                    chartEnvios.update();
                    $('#cargando_envios').hide();
                },
                dataType: "json"
            });
        }

        function cargar_estadistica_recogidas(periodo) {
            $('#cargando_recogidas').show();

            var parametros = {
                "periodo": periodo
            };

            $.ajax({
                data: parametros,
                url: 'cargar_estadistica_actividad_recogidas.php',
                type: 'get',
                success: function(response) {

                    try {
                        chartRecogidas.destroy();
                    } catch (error) {
                        console.info("grafico vacio!");
                    }

                    var ctx = document.getElementById('grafico_estadistica_recogidas').getContext('2d');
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
                                label: "Recogidas realizadas",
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
                    chartRecogidas = new Chart(ctx, config);

                    for (var i = 0; i < response.length; i++) {
                        v = response[i][0];
                        f = response[i][1];
                        data.push(v);
                        labels.push(f);
                    }
                    chartRecogidas.update();
                    $('#cargando_recogidas').hide();
                },
                dataType: "json"
            });
        }

        //            function cargar_estadistica_envios_usuario(periodo) {
        //                //$('#cargando').fadeIn(100);
        //                var parametros = {"usuarios": JSON.stringify(usuarios), "periodo": periodo};
        //
        //                $.ajax({
        //                    data: parametros,
        //                    url: 'cargar_estadistica_actividad_envios_usuario.php',
        //                    type: 'post',
        //                    success: function (response) {
        //
        //                        try {
        //                            chartEnviosUsuario.destroy();
        //                        } catch (error) {
        //                            console.info("grafico vacio!");
        //                        }
        //
        //                        var ctx = document.getElementById('grafico_estadistica_envios_usuarios').getContext('2d');
        //                        var data = [];
        //                        var labels = [];
        //                        var datasets = [];
        //                        var config = {
        //                            type: 'doughnut',
        //                            data: {
        //                                datasets: [{
        //                                        data: data,
        //                                        backgroundColor: ["#9fddf8", "#FFD32E", "#EA7777", "#D7E49F", "#1AC1F0", "#947B13", "#D41C28", "#B4D143", "#87BCD3", "#810307", "#AE97C6", "#FFE699", "#148AAD", "#657B22", "#784A9A"],
        //                                        fill: false
        //                                    }],
        //                                labels: labels
        //                            },
        //                            options: {
        //                                maintainAspectRatio: false,
        //                                legend: {
        //                                    display: true,
        //                                    position: 'bottom'
        //                                }
        //                            }
        //                        };
        //                        chartEnviosUsuario = new Chart(ctx, config);
        //                        for (var i = 0; i < response.length; i++) {
        //                            v = response[i][0];
        //                            f = response[i][1];
        //                            data.push(v);
        //                            labels.push(f);
        //                        }
        //                        chartEnviosUsuario.update();
        ////                        if (intro == true)
        ////                            cargar_estadistica_recogidas_usuario(document.getElementById('actividad_recogidas').value);
        ////                        else
        ////                            $('#cargando').fadeOut(100);
        //                    }, dataType: "json"
        //                });
        //            }

        //            function cargar_estadistica_recogidas_usuario(periodo) {
        //                //$('#cargando').fadeIn(100);
        //                var parametros = {"usuarios": JSON.stringify(usuarios), "periodo": periodo};
        //                $.ajax({
        //                    data: parametros,
        //                    url: 'cargar_estadistica_actividad_recogidas_usuario.php',
        //                    type: 'post',
        //                    success: function (response) {
        //
        //                        try {
        //                            chartRecogidasUsuario.destroy();
        //                        } catch (error) {
        //                            console.info("grafico vacio!");
        //                        }
        //
        //
        //                        var ctx = document.getElementById('grafico_estadistica_recogidas_usuarios').getContext('2d');
        //                        var data = [];
        //                        var labels = [];
        //                        var datasets = [];
        //                        var config = {
        //                            type: 'doughnut',
        //                            data: {
        //                                datasets: [{
        //                                        data: data,
        //                                        backgroundColor: ["#9fddf8", "#FFD32E", "#EA7777", "#D7E49F", "#1AC1F0", "#947B13", "#D41C28", "#B4D143", "#87BCD3", "#810307", "#AE97C6", "#FFE699", "#148AAD", "#657B22", "#784A9A"],
        //                                        fill: false
        //                                    }],
        //                                labels: labels
        //                            },
        //                            options: {
        //                                maintainAspectRatio: false,
        //                                legend: {
        //                                    display: true,
        //                                    position: 'bottom'
        //                                }
        //                            }
        //                        };
        //                        chartRecogidasUsuario = new Chart(ctx, config);
        //                        for (var i = 0; i < response.length; i++) {
        //                            v = response[i][0];
        //                            f = response[i][1];
        //                            data.push(v);
        //                            labels.push(f);
        //                        }
        //                        chartRecogidasUsuario.update();
        //                        $('#cargando').fadeOut(100);
        //                    }, dataType: "json"
        //                });
        //            }

        function cargar_estadistica_salidas(periodo) {}

        function cargar_estadistica_articulos(periodo) {
            //$('#cargando').fadeIn(100);

            var parametros = {
                "usuarios": JSON.stringify(usuarios),
                "periodo": periodo
            };

            $.ajax({
                data: parametros,
                url: 'cargar_estadistica_actividad_articulos.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_estadistica_top_material").html(response);
                    $('#cargando').fadeOut(100);

                    intro = false;
                }
            });
        }


        /////FRANCISCO AGOSTO
        function dibujar_usuarios(buscar) {
            var anchura = 130 * todosUsuarios.length;
            var html = '<div style="float:left; width:' + anchura + 'px;">';
            html += '<div style="float:left; width:90px; margin-right:40px; cursor:pointer;" onclick=\'activar_todos_usuario(u);\'>';
            html += '<div id="seleccion_usuario_todos" style="background-color: rgba(255,255,255,0.5); width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left;"></div>';
            html += '<div id="fotoPerfil" style="background-image: url(\'img/actividad_todos.png\'); background-size: 100% auto;"></div>';
            html += '<div style="float:left; text-align:center; margin-top:10px; width:90px;">Todos</div>';
            html += '</div>';
            var num = 0;
            for (i = 0; i < todosUsuarios.length; i++) {
                var idUsuario = todosUsuarios[i][0];
                var codigo = todosUsuarios[i][1];
                var nombre = todosUsuarios[i][2];
                var tipo = todosUsuarios[i][3];
                var fotoPerfil = todosUsuarios[i][4];
                var departamento = todosUsuarios[i][5];
                var apellidos = todosUsuarios[i][6];
                var dibujar = false;
                if (buscar.trim == "") {
                    dibujar = true;
                } else {
                    var n = nombre.toUpperCase().search(buscar.toUpperCase());
                    if (n > -1) {
                        dibujar = true;
                        num = num + 1
                    }
                }

                if (dibujar == true) {
                    var tipoNombre = "Administrador";
                    if (tipo == "Usuario") {
                        tipoNombre = "Usuario estandar";
                    } else if (tipo == "Cliente") {
                        tipoNombre = "Usuario cliente";
                    }

                    var rand = Math.floor((Math.random() * 1000) + 1);

                    if (fotoPerfil == "") {
                        var pred = Math.floor((Math.random() * 1) + 1);
                        var imagen = "foto_perfil_pred_" + pred + ".png";
                        fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/" + imagen + "?ver=" + rand;
                    } else {
                        fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/" + fotoPerfil + "?ver=" + rand;
                    }

                    html = html + '<div style="float:left; margin-right:40px; width:90px; height: 132px;">';
                    html = html + '<div onmousemove="mostrar_title(\'' + tipoNombre + '<br/>' + codigo;

                    if (departamento != "" && departamento != null) {
                        html = html + '<br/>Dpt: ' + departamento;
                    }

                    html = html + '\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="';

                    if ("<?php echo $idUsuario; ?>" != idUsuario) {
                        html = html + 'background-color: rgba(255,255,255,0.5);';
                    }
                    html = html + 'width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left; cursor:pointer" ';

                    //                if(tipo == "Administrador" || tipo == "Usuario"){							
                    //                    html = html + ' onclick="window.location.href =\'perfil_permisos.php?idUsuario='+ idUsuario +'\'"></div>';
                    //                }else if(tipo == "Cliente"){			
                    //                    html = html + ' onclick="window.location.href =\'perfil_permisos_cliente.php?idUsuario='+ idUsuario +'\'"></div>';
                    //                }
                    html = html + ' onclick="activar_desactivar_usuario(\'' + idUsuario + '\')"></div>';

                    html = html + '<div id="fotoPerfil" style="background-image: url(' + fotoPerfil + '); background-size:100% auto;"></div>';
                    html = html + '<div style="float:left; text-align:center; margin-top:10px; width:90px;">';

                    if (tipo == "Administrador") {
                        html = html + '<img src="img/administrador.png" width="20" height="17" />&nbsp;';
                    } else if (tipo == "Usuario") {
                        html = html + '<img src="img/user.png" width="18" height="20" />&nbsp;';
                    } else if (tipo == "Cliente") {
                        html = html + '<img src="img/client.png" width="18" height="20" />&nbsp;';
                    }

                    html = html + nombre + " " + apellidos;
                    html = html + '</div>';
                    html = html + '</div>';
                }
            }

            if (num == 0) {
                html = '<div style="float:left; width:100%">';
                html = html + '<div style="float:left; width:100%; margin-top:20px; text-align: center;"><img src="img/alerta3.png" width="79" height="79"></div>';
                html = html + '<div style="float:left; width:100%; margin-top:20px; text-align: center; font-size:16px;"><strong>No se ha encontrado ningún registro.</strong></div>'
            }
            html = html + '</div>';
            document.getElementById('listado_usuarios').innerHTML = html;
        }

        var todosUsuarios = new Array();

        function cargar_usuarios() {
            $.ajax({
                url: 'cargar_usuarios.php',
                success: function(response) {
                    todosUsuarios = response;
                    //                        for (var i = 0; i < todosUsuarios.length; i++) {
                    //                            usuarios.push(todosUsuarios[i][0]);
                    //                        }
                    dibujar_usuarios("");
                },
                dataType: "json"
            });
        }
        cargar_usuarios();

        ////////////////////////////////////////////////FRANCISCO AGOSTO
    </script>
</head>

<body>
    <div class="contenido">
        <div class="titulo_menu">Informes</div>


        <div class="xl" id="div_permisos">
            <div class="titulo">
                <!--<div style="float:left">Actividad reciente</div>-->
                <div style="float:right; display:none;">
                    <!--<div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onclick="$('#ayudar_actividad').fadeToggle(200);"><img id="ayudar_actividad_i" src="img/info.png" width="20" height="20" /></div>-->

                    <div class="ayuda_videos" id="ayudar_actividad" style="display:none">
                        <!--                            <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                            <div id="ayudar_actividad_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                            </div>-->
                    </div>

                </div>


            </div>
            <!--<div class="subrayado_titulo"></div>-->

            <!--                <div style="float:left; width:100%; cursor:pointer; font-family:'negrita', 'negritaIE'; margin-bottom:30px;">
                                    <div style="float:left;" onclick="window.location.href = 'perfil.php'"><img src="img/flecha2.png" width="20" height="16" /></div>
                                    <div style="float:left; margin-left:10px;" onclick="window.location.href = 'perfil.php'">Volver al perfil</div>
                                </div>-->


            <div style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Transporte</div>
            <?php
            if ($_SESSION["permisoControlStock"] == "S") {
            ?>
                <div onclick="window.location.href = 'informe_logistica.php'" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Logística</div>

            <?php
            }
            ?>

            <div style="float:left; width:100%; margin-top:5px;"><input class="input_buscar invisible" type="text" name="buscar_usuario" id="buscar_usuario" placeholder="Buscar usuario" style="width:474px; float:left; margin-top: 20px;" onkeyup="dibujar_usuarios(this.value)" /></div>
            <div id="listado_usuarios" style="width:100%; float:left; overflow-y: hidden; overflow-x: auto; height:170px; margin-bottom:20px; margin-top:20px; font-size:12px;" class=" invisible"></div>

            <div style="width:100%; float:left; overflow-y: hidden; overflow-x: auto; font-size:12px;display: none;" class="invisible">
                <?php
                $consulta = "SELECT COUNT(*) FROM clientesusuarios WHERE idCliente='" . $_SESSION["idCliente"] . "'";
                $resultDir = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_row($resultDir)) {
                    $anchura = ($pos[0] * 130) + 130;
                }
                ?>

                <div style="float:left; width:<?php echo $anchura; ?>px; display: none;">

                    <div style="float:left; width:90px; margin-right:40px; cursor:pointer;" onclick='activar_todos_usuario(u);'>
                        <div id="seleccion_usuario_todos" style="background-color: rgba(255,255,255,0.5); width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left;"></div>
                        <div id="fotoPerfil" style="background-image: url('img/actividad_todos.png'); background-size: 100% auto;"></div>
                        <div style="float:left; text-align:center; margin-top:10px; width:90px;">Todos</div>
                    </div>

                    <?php
                    $usuarios = array();

                    $consulta = "SELECT cu.idUsuario, cu.nombre, cu.fotoPerfil, cu.codigo, cu.tipo, d.nombre, cu.apellidos FROM clientesusuarios cu LEFT JOIN departamentos d ON cu.idDepartamento=d.idDepartamento WHERE cu.idCliente='" . $_SESSION["idCliente"] . "'";
                    $resultDir = mysqli_query($link, $consulta);
                    while ($pos = mysqli_fetch_row($resultDir)) {

                        array_push($usuarios, $pos[0]);

                        if ($pos[2] == "") {
                            $random = rand(0, 1);
                            $imagen = "foto_perfil_pred_" . $random . ".png";

                            /*
                                  $consulta2="UPDATE clientesusuarios SET fotoPerfil='".$imagen."' WHERE idUsuario='".$pos[0]."'";
                                  $result2 = mysqli_query($link,$consulta2);
                                 */

                            $fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/" . $imagen . "?ver=" . rand();
                        } else {
                            $fotoPerfil = "https://www.impackta.com/myImpackta/img/fotoPerfil/" . $pos[2] . "?ver=" . rand();
                        }


                        $tipoNombre = "Administrador";

                        if ($pos[4] == "Usuario")
                            $tipoNombre = "Usuario estandar";
                        else if ($pos[4] == "Cliente")
                            $tipoNombre = "Usuario cliente";

                        /*
                              $imagen = getimagesize($fotoPerfil);
                              $ancho = $imagen[0];
                              $alto = $imagen[1];

                              $redimensiona = 100;

                              if($ancho>$alto)
                              {
                              $dif = $ancho - $alto;

                              $redimensiona = $redimensiona + (($dif * 100) / $alto);
                              $redimensiona = intval($redimensiona) + 1;
                              }
                              else if($alto>$ancho && $ancho<90){
                              $dif = $alto - $ancho;

                              $redimensiona = $redimensiona + (($dif * 100) / $ancho);
                              $redimensiona = intval($redimensiona) + 1;
                              }
                             */
                    ?>
                        <div style="float:left; margin-right:40px; width:90px; height: 132px; margin-bottom:20px; cursor:pointer;" onclick="activar_desactivar_usuario('<?php echo $pos[0]; ?>');" onmousemove="mostrar_title('<?php echo $tipoNombre . '<br/>' . $pos[3] . '<br/>' . $pos[5]; ?>', event.pageY, event.pageX);" onmouseout="ocultar_title();">
                            <?php if ($pos[0] != $_SESSION["idUsuario"]) {
                            ?>
                                <div id="seleccion_usuario_<?php echo $pos[0]; ?>" style="background-color: rgba(255,255,255,0.5); width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left;"></div>
                            <?php
                            } else {
                            ?>
                                <div id="seleccion_usuario_<?php echo $pos[0]; ?>" style="background-color: rgba(255,255,255,0.5); width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left; display:none"></div>
                            <?php
                            }
                            ?>

                            <div id="fotoPerfil" style="background-image: url(<?php echo $fotoPerfil; ?>); background-size: 100% auto;"></div>

                            <div style="float:left; text-align:center; margin-top:10px; width:90px;">

                                <?php
                                if ($pos[4] == "Administrador") {
                                ?><img src="img/administrador.png" width="20" height="17" />&nbsp;<?php
                                                                                                    echo $pos[1] . " " . $pos[6];
                                                                                                } elseif ($pos[4] == "Usuario") {
                                                                                                    ?><img src="img/user.png" width="18" height="20" />&nbsp;<?php
                                                                                                                                                                echo $pos[1] . " " . $pos[6];
                                                                                                                                                            } elseif ($pos[4] == "Cliente") {
                                                                                                                                                                ?><img src="img/client.png" width="18" height="20" />&nbsp;<?php
                                                                                                                                                                                                                            echo $pos[1] . " " . $pos[6];
                                                                                                                                                                                                                        }
                                                                                                                                                                                                                            ?>

                            </div>
                        </div>
                    <?php
                    }
                    ?>

                    <script>
                        var u = '<?php echo json_encode($usuarios) ?>';
                        setTimeout(function() {
                            activar_todos_usuario(u);
                        }, 100)
                    </script>

                </div>
            </div>




            <div style="width: 100%; float: left">
                <div class="m" id="div_ratio_primera_entrega" style="margin-top: 15px; margin-left: 0px;">
                    <div id="cargando_ratio" class="m" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 360px;">
                        <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                    </div>
                    <div class="titulo">
                        <div style="float:left;">Calidad de servicio en envíos nacionales</div>
                        <div style="float: right" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();" onclick="exportarExcel($('#actividad_reciente_ratio option:selected').val(), 1);"><img src="img/exportar.png" style="height:15px;" /></div>
                        <select class="select" name="actividad_reciente" id="actividad_reciente_ratio" style="float:right; width:145px; margin-right:50px;margin-top: -10px;" onchange="cargarGraficoMediaLuna(document.getElementById('actividad_reciente_ratio').value);">
                            <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                        </select>
                    </div>
                    <div class="subrayado_titulo"></div>
                    <div style="float:left; width:510px; margin-left: 23%">
                        <div id="infoPlus2" style="float: left;position: absolute;margin-top: 110px;text-align: center;margin-left: 120px;font-size: 20px;width: 275px;z-index: -1;"></div>
                        <canvas id="canvasMediaLuna"></canvas>
                    </div>
                    <div id="legend3" style="float: left;width: 100%;margin-left: 132px;margin-top: 33px;" class="legend"></div>
                </div>

                <div class="m" id="div_incidencias" style="margin-top: 15px;">
                    <div id="cargando_incidencias" class="m" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 360px;">
                        <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                    </div>
                    <div class="titulo">
                        <!--<div style="float:left;">Incidencias segun causa</div>-->
                        <div style="float:left;">Acciones sobre envíos después de plazo</div>
                        <div style="float: right" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();" onclick="exportarExcel($('#actividad_reciente_incidencias option:selected').val(), 2);"><img src="img/exportar.png" style="height:15px;"></div>
                        <select class="select" name="actividad_reciente" id="actividad_reciente_incidencias" style="float:right; width:145px; margin-right:50px;margin-top: -10px;" onchange="cargarGraficoSegunIncidencia(document.getElementById('actividad_reciente_incidencias').value);">
                            <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                            <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                        </select>
                    </div>
                    <div class="subrayado_titulo"></div>
                    <div id="div_grafico_2" style="float:left; width: 100%">
                        <!--<div style="font-family:'negrita', 'negritaIE'; margin-bottom: 15px;">Según causa de la incidencia</div >-->
                        <div style="float:left; width: 510px; margin-left: 23%;">
                            <div id="infoPlus" style="float: left;position: absolute;margin-top: 110px;text-align: center;margin-left: 120px;font-size: 20px;width: 275px;z-index: -1;"></div>
                            <canvas id="canvasSegunCausa"></canvas>
                        </div>
                        <div id="legend" style="float: left;width: 100%;margin-left: 0px;margin-top: 33px;overflow: auto;" class="legend"></div>
                    </div>
                </div>
            </div>

            <div id="mostrar_estadistica_servicios" style="float:left; margin-top:-20px; height:500px; margin-left: 0;" class="m">
                <div id="cargando_servicios" class="m" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: 0px;height: 360px;">
                    <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                </div>
                <div class="titulo" style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:0px;">
                    <div style="float:left; margin-top: 8px;font-size: 18px;">Servicios utilizados en envíos nacionales</div>
                    <!--<div style="float: right;margin-top: 10px;" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>-->
                    <select class="select" name="actividad_servicios" id="actividad_servicios" style="float:right; width:145px; margin-right:50px;" onchange="cargar_estadistica_servicios(document.getElementById('actividad_servicios').value);">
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

                <div style="float:left; width:510px; margin-left: 23%;">
                    <div id="infoPlus_envios" style="float: left;position: absolute;margin-top: 110px;text-align: center;margin-left: 120px;font-size: 20px;width: 275px;z-index: -1;"></div>
                    <canvas id="grafico_estadistica_servicios"></canvas>
                </div>
                <div id="legend_service" style="float: left;width: 100%;margin-left: 0px;margin-top: 33px;" class="legend"></div>
            </div>

            <div id="mostrar_estadistica_servicios_recogidas" style="float:left; margin-top:-20px; height:500px;" class="m">
                <div id="cargando_servicios_recogidas" class="m" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: 0px;height: 360px;">
                    <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                </div>
                <div class="titulo" style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:0px;">
                    <div style="float:left; margin-top: 8px;font-size: 18px;">Servicios utilizados en recogidas nacionales</div>
                    <!--<div style="float: right;margin-top: 10px;" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>-->
                    <select class="select" name="actividad_servicios" id="actividad_servicios_recogidas" style="float:right; width:145px; margin-right:50px;" onchange="cargar_estadistica_servicios_recogidas(document.getElementById('actividad_servicios_recogidas').value);">
                        <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                    </select>
                </div>
                <div class="subrayado_titulo"></div>

                <div id="grafico_estadistica_sin_servicios_recogidas" style="float:left; width:100%; display:none">
                    <!--                        <div style='float:left; width:100%; margin-top:125px; text-align:center'><img src='img/alerta3.png' width='79' height='79' /></div>
                        <div style='float:left; width:100%; margin-top:25px; margin-bottom:10px; text-align:center; font-family:"negrita", "negritaIE"; font-size: 18px'>No hay datos que mostrar</div>-->
                </div>

                <div style="float:left; width:510px;margin-left: 23%;">
                    <div id="infoPlus_recogidas" style="float: left;position: absolute;margin-top: 110px;text-align: center;margin-left: 120px;font-size: 20px;width: 275px;z-index: -1;"></div>
                    <canvas id="grafico_estadistica_servicios_recogidas"></canvas>
                </div>
                <div id="legend_service_recogidas" style="float: left;width: 100%;margin-left: 0px;margin-top: 33px;" class="legend"></div>
            </div>


            <div id="mostrar_estadistica_envios" style="float:left; margin-left:40px; margin-top:-80px;margin-left: 0;" class="xl">
                <div id="cargando_envios" class="xl" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 225px;">
                    <div style="margin-top:5%"><img src="img/loading.gif" width="50" height="50" /></div>
                </div>
                <div class="titulo" style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:0px;">
                    <div style="float:left; margin-top: 8px;font-size: 18px;">Histórico envíos</div>
                    <!--<div style="float: right;margin-top: 10px;" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>-->
                    <select class="select" name="actividad_envios" id="actividad_envios" style="float:right; width:145px; margin-right:50px;" onchange="cargar_estadistica_envios(document.getElementById('actividad_envios').value);">
                        <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                    </select>
                </div>
                <div class="subrayado_titulo"></div>
                <div style="float:left; width:345px;" class="invisible"><canvas id="grafico_estadistica_envios_usuarios"></canvas></div>
                <div style="float:left; width:100%; "><canvas id="grafico_estadistica_envios"></canvas></div>
            </div>

            <div id="mostrar_estadistica_recogidas" style="float:left; margin-left:40px; margin-top:-20px;margin-left: 0;" class="xl">
                <div id="cargando_recogidas" class="xl" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 225px;">
                    <div style="margin-top:5%"><img src="img/loading.gif" width="50" height="50" /></div>
                </div>
                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:0px;" class="titulo">
                    <div style="float:left; margin-top: 8px; font-size: 18px;">Histórico recogidas</div>
                    <!--<div style="float: right;margin-top: 10px;" onmousemove="mostrar_title('Exportar Excel', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>-->
                    <select class="select" name="actividad_recogidas" id="actividad_recogidas" style="float:right; width:145px; margin-right:50px;" onchange="cargar_estadistica_recogidas(document.getElementById('actividad_recogidas').value);">
                        <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                        <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                    </select>
                </div>
                <div class="subrayado_titulo"></div>
                <div style="float:left; width:345px" class="invisible"><canvas id="grafico_estadistica_recogidas_usuarios"></canvas></div>
                <div style="float:left; width:100%;"><canvas id="grafico_estadistica_recogidas"></canvas></div>
            </div>


            <div class="subrayado_titulo" style="margin-top:30px; background: black"></div>



            <!--<div id="mostrar_estadistica_salidas" style="float:left; width:calc(50% - 20px); margin-top:20px;">-->
            <!--                    <div  style="float:left; width:100%;  font-family:'negrita', 'negritaIE'; margin-bottom:20px;">
                                        <div style="float:left; margin-top: 8px;">Pedidos logística</div>
                                        <select class="select" name="actividad_pedidos" id="actividad_pedidos" style="float:left; width:120px; margin-left:5px;" onchange="cargar_estadistica_salidas(document.getElementById('actividad_pedidos').value);">
                                            <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                                        </select>            
                                    </div>
                                    <div style="float:left; width:100%;"><canvas id="grafico_estadistica_salidas" style="width:100%; height:250px;"></canvas></div>-->
            <!--                </div>
                
                                <div style="float:left; width:calc(50% - 20px); margin-left:40px; margin-top:20px;">-->
            <!--                    <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:20px;">
                                        <div style="float:left; margin-top: 8px;">Top 5 articulos</div>
                                        <select class="select" name="actividad_top_articulos" id="actividad_top_articulos" style="float:left; width:120px; margin-left:5px;" onchange="cargar_estadistica_articulos(document.getElementById('actividad_top_articulos').value);">
                                            <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                                        </select>
                                    </div>
                                    <div id="mostrar_estadistica_top_material" style="float:left; width:100%;"></div>-->
            <!--</div>-->

            <!--                <div class="subrayado_titulo" style="margin-top:30px;"></div>-->


            <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:20px;">
                <!--                    <div id="cargando_reciente" class="xl" style="position: absolute; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center;margin-left: 0px;margin-top: -10px;height: 440px;">
                                            <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
                                        </div>-->
                <div style="float:left; margin-top: 8px; font-size: 18px;">Actividad reciente</div>
                <select class="select" name="actividad_reciente" id="actividad_reciente" style="float:left; width:120px; margin-left:50px;" onchange="cargar_actividad(document.getElementById('actividad_reciente').value);">
                    <option style="background:#1ac1f0; color:#FFF" value="encurso">mes en curso</option>
                    <option style="background:#1ac1f0; color:#FFF" value="mesanterior">mes anterior</option>
                    <option style="background:#1ac1f0; color:#FFF" value="mesanterior3">trimestre anterior</option>
                    <option style="background:#1ac1f0; color:#FFF" value="anoactual">año actual</option>
                    <option style="background:#1ac1f0; color:#FFF" value="anoanterior">año anterior</option>
                </select>
                <div class="subrayado_titulo"></div>

            </div>

            <div id="mostrar_actividad_reciente" style="float:left; width:100%;"></div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>
<script>
    //activar_desactivar_usuario('<?php echo $_SESSION["idUsuario"]; ?>');
    cargarGraficoMediaLuna();
    cargarGraficoSegunIncidencia();
    cargar_estadistica_servicios();
    cargar_estadistica_servicios_recogidas();
    cargar_estadistica_envios();
    cargar_estadistica_recogidas();
    cargar_actividad();

    function cargarGraficoMediaLuna(periodo) {
        $("#cargando_ratio").show();
        var ctx = document.getElementById('canvasMediaLuna').getContext('2d');
        var data = [0, 0, 0, 0, 0];
        var colors = ["#1AC1F0", "#FFC335", "#EA7777"];
        var config = {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderColor: BLANCOS
                }],
                labels: [
                    "Antes de plazo",
                    "En plazo",
                    "Despues de plazo"
                ]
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
                        label: function(tooltipItem, datas) {
                            var item = tooltipItem.index;
                            return datas.labels[item];
                        },
                        footer: function(tooltipItem, datas) {
                            var item = tooltipItem[0].index;
                            var total = 0;
                            var value = 0;
                            total = (parseInt(datas.datasets[0].data[0]) + parseInt(datas.datasets[0].data[1]) + parseInt(datas.datasets[0].data[2]) + parseInt(datas.datasets[0].data[3]) + parseInt(datas.datasets[0].data[4]));
                            value = parseInt(datas.datasets[0].data[item]);
                            return [value + " envíos", ((parseInt(value) * 100) / total).toFixed(2) + "%"];
                        }
                    }
                }
            }
        };

        try {
            chartRatios.destroy();
        } catch (error) {
            console.info("grafico vacio!");
        }
        //creamos el grafico vacio.
        chartRatios = new Chart(ctx, config);
        //llamada ajax para los datos
        $.ajax({
            url: 'informe.php?idcliente=<?php echo $_SESSION["idCliente"] ?>&periodo=' + periodo,
            success: function(response) {



                if ("<?php echo $_SESSION["demo"]; ?>" == "true") {
                    response.antes_plazo = "150";
                    response.despues_plazo = "90";
                    response.en_plazo = "2113";
                    response.total = "2300";
                    response.total_incidencia = "108";
                }



                sinIncidencia = parseInt(response.total) - parseInt(response.total_incidencia);
                incidencia = parseInt(response.total_incidencia);
                var porcentage = ((parseInt(response.antes_plazo) + parseInt(response.en_plazo)) / parseInt(response.total)) * 100;
                data[0] = (response.antes_plazo);
                data[1] = (response.en_plazo);
                data[2] = (response.despues_plazo);
                chartRatios.update();
                $("#legend3").html(chartRatios.generateLegend());
                $("#legend3").hide();
                //$("#infoPlus2").html(porcentage.toFixed(2) + " %");
                if (isNaN(porcentage)) {
                    porcentage = 0;
                }
                $("#infoPlus2").html("<span style='font-weight:900; font-size:32px;z-index: -1'>" + porcentage.toFixed(2) + " %</span><br/>Calidad");
                $("#cargando_ratio").hide();
            },
            dataType: "json"
        });
    }

    var COLORES = ["#FFD32E", "#EA7777", "#784A9A", "#0D7491", "#1AC1F0", "#B4D142", "#ec799a", "#9d415b", "#75900b", "#faa107", "#f7e39b", "#b5222d", "#41265b", "#26afd5", "#9be8fe", "#e0eea9", "#f8b8ca", "#9e7782", "#5d6830", "#f8c772", "#5d7b5f", "#a6ece0", "#c4b1d7", "#b1d3e0", "#37cbb1", "#bab042", "#6e6b4b", "#adaaaf", "#3468de", "#739cf8", "#bcf0bf", "#89756f", "#6a5837", "#bb654e", "#af915d"];
    var BLANCOS = ["#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF", "#FFFFFF"];

    function cargarGraficoSegunIncidencia(periodo) {
        $("#cargando_incidencias").show();
        var data = [];
        var colors = [];
        var labels = [];
        var totalP = 100;
        var config = {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    //borderColor: BLANCOS,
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
                        label: function(tooltipItem, datas) {
                            var item = tooltipItem.index;
                            return datas.labels[item];
                        },
                        footer: function(tooltipItem, datas) {
                            var item = tooltipItem[0].index;
                            var value = datas.datasets[0].data[item];
                            var percentage = Math.round(value / totalP * 100);
                            return [percentage + "%"];
                        }
                    }
                },
            }
        };

        var ctx = document.getElementById('canvasSegunCausa').getContext('2d');
        try {
            chartIncidencias.destroy();
        } catch (error) {
            console.info("grafico vacio!");
        }
        //creamos el grafico vacio.
        chartIncidencias = new Chart(ctx, config);
        var sum = 0;
        $.ajax({
            url: 'informe.php?idcliente=<?php echo $_SESSION["idCliente"] ?>&periodo=' + periodo,
            success: function(response) {



                if ("<?php echo $_SESSION["demo"]; ?>" == "true" || "<?php echo $_SESSION["demo"]; ?>" == true) {
                    response.antes_plazo = "150";
                    response.despues_plazo = "90";
                    response.en_plazo = "2113";
                    response.total = "2300";
                    response.total_incidencia = "108";

                    var incidencias = new Array();
                    var incidencia = new Array();
                    incidencia.push("Gestionando solucion al no tener dinero el destinatario");
                    incidencia.push("2");

                    response.tipo_incidencias.push(incidencia);

                    var incidencia = new Array();
                    incidencia.push("Gestionando retraso en la entrega");
                    incidencia.push("53");

                    response.tipo_incidencias.push(incidencia);


                    var incidencia = new Array();
                    incidencia.push("Gestionando entrega verificando domicilio del destinatario");
                    incidencia.push("15");

                    response.tipo_incidencias.push(incidencia);


                    var incidencia = new Array();
                    incidencia.push("Gestionando solución para envío rechazado por el destinatario");
                    incidencia.push("15");

                    response.tipo_incidencias.push(incidencia);
                }




                var total = 0
                for (var i = 0; i < response.tipo_incidencias.length; i++) {
                    v = response.tipo_incidencias[i][1];
                    sum += parseInt(response.tipo_incidencias[i][1]);
                    c = COLORES[i];
                    data.push(v);
                    total += parseInt(v);
                    colors.push(c);
                    var texto = response.tipo_incidencias[i][0];
                    if (texto == 'Gestionando solución para envío con exceso de medidas') {
                        texto = 'Exceso medidas';
                    } else if (texto == 'Gestionando solución para envío con exceso de peso') {
                        texto = 'Exceso peso';
                    } else if (texto == 'Gestionando solución para envío con EMEI incorrecto') {
                        texto = 'EMEI incorrecto';
                    } else if (texto == 'Gestionando solución para envío sin documentar') {
                        texto = 'Sin documentar';
                    } else if (texto == 'Gestionando solución para envío de mercancia no permitida') {
                        texto = 'Mercancía no permitida';
                    } else if (texto == 'Gestionando solución para envío con destinatario ausente/cerrado') {
                        texto = 'Ausente/cerrado';
                    } else if (texto == 'Gestionando solución para envío sin documentar correctamente') {
                        texto = 'Error al documentar';
                    } else if (texto == 'Gestionando solución para envío con documentación insuficiente') {
                        texto = 'Falta documentación';
                    } else if (texto == 'Gestionando solución para envío con enlaze ruta aerea') {
                        texto = 'Enlace ruta aérea';
                    } else if (texto == 'Gestionando solución para envío con retorno desde destino') {
                        texto = 'Retorno destino';
                    } else if (texto == 'Gestionando solución para envío sin medios para descarga') {
                        texto = 'Sin medios descarga';
                    } else if (texto == 'Gestionando solución para envío con DNI incorrecto') {
                        texto = 'DNI incorrecto';
                    } else if (texto == 'Gestionando solución para envío con destinatario ausente/cerrado 2ª intento') {
                        texto = 'Ausente 2º intento';
                    } else if (texto == 'Gestionando entrega verificando domicilio del destinatario') {
                        texto = 'Verificando domicilio';
                    } else if (texto == 'Gestionando retraso en la entrega') {
                        texto = 'Retraso en la entrega';
                    } else if (texto == 'Gestionando entrega con ampliación plazo estimado') {
                        texto = 'Retraso | ampliación plazo';
                    } else if (texto == 'Gestionando entrega con ampliación de información') {
                        texto = 'Retraso | ampliación info';
                    } else if (texto == 'Gestionando entrega con dimensiones y/o peso con información incorrecta') {
                        texto = 'Medida/peso incorrecta';
                    } else if (texto == 'Gestionando entrega en delegación de destino') {
                        texto = 'Delegación destino';
                    } else if (texto == 'Gestionando entrega desde otra delegación') {
                        texto = 'Cambio de delegación';
                    } else if (texto == 'Gestionando entrega en domicilio distindo al documentado') {
                        texto = 'No coincide domicilio';
                    } else if (texto == 'Gestionando entrega contactando con destinatario') {
                        texto = 'Contactando destinatario';
                    } else if (texto == 'Gestionando solucion al no tener dinero el destinatario') {
                        texto = 'Destinatario no paga';
                    } else if (texto == 'Gestionando solución para envío rechazado por el destinatario') {
                        texto = 'Destinatario rechaza';
                    } else if (texto == 'Gestionando solución para envío en mal estado') {
                        texto = 'Mal estado';
                    } else if (texto == 'Gestionando solución para envío con incidencia especial') {
                        texto = 'Incidencia especial';
                    } else if (texto == 'Gestionando solución para anulación') {
                        texto = 'Anulado';
                    } else if (texto == 'Gestionando solución para reactivación del servicio') {
                        texto = 'Reactivado';
                    } else if (texto == 'gestionando solución para otro tipo de incidencias') {
                        texto = 'Otras incidencias';
                    } else if (texto == 'Gestionando entrega de envío en aduana') {
                        texto = 'En aduana';
                    } else if (texto == 'Gestionando entrega Festivo Localidad') {
                        texto = 'Festivo localidad';
                    } else if (texto == 'Gestionando envío mal documentado') {
                        texto = 'Mal documentado';
                    } else if (texto == 'Gestionando solución al no aceptar el destinatario portes debidos') {
                        texto = 'Destinatario no acepta portes';
                    } else if (texto == 'Gestionando solución al no aceptar el destinatario reembolsos') {
                        texto = 'Destinatario no acepta reembolso';
                    }
                    labels.push(texto);
                }
                $("#legend").html(chartIncidencias.generateLegend());
                $("#legend").hide();
                //var porcentage = (parseInt(total) / parseInt(response.total)) * 100;
                //                $("#legend ul li").each(function (i, el){
                //                   var texto = $(this).html().split("</span>")[1];
                //                   var spann = $(this).html().split("</span>")[0];
                //                   spann += "</span>";
                //                   $(this).html(spann);
                //                   $(this).attr("title", texto);
                //                });
                $("#infoPlus").html("<span style='font-weight:900; font-size:32px;z-index: -1'>" + response.despues_plazo + "</span> Envíos<br><span style='font-size: 20px !important;;font-weight:400; font-size:32px;z-index: -1'>" + sum + "</span> Acciones");
                totalP = total;
                chartIncidencias.update();
                $("#cargando_incidencias").hide();
            },
            dataType: "json"
        });
    }

    function exportarExcel(periodo, option) {
        $("#cargando").show();
        $.ajax({
            url: 'chartToExcel.php?periodo=' + periodo + '&tipo=' + option,
            success: function(response) {
                var tableTemp = document.createElement("div");
                document.body.appendChild(tableTemp);
                tableTemp.innerHTML = utf8_encode(response.html);
                exportTableToExcel("tableExport", "Ratios");
                tableTemp.innerHTML = "";
                tableTemp.style.opacity = 0; //For real browsers;
                tableTemp.style.filter = "alpha(opacity=0)"; //IE caca
                $("#cargando").hide();
            },
            dataType: "json"
        });

    }

    function exportTableToExcel(tableID, filename = '') {
        var downloadLink;
        var dataType = 'application/vnd.ms-excel';
        var tableSelect = document.getElementById(tableID);
        var tableHTML = utf8_decode(tableSelect.outerHTML);
        tableHTML = tableHTML.replace(/ /g, '%20');

        // Specify file name
        filename = filename ? filename + '.xls' : 'excel_data.xls';
        // Create download link element
        downloadLink = document.createElement("a");
        document.body.appendChild(downloadLink);
        if (navigator.msSaveOrOpenBlob) {
            var blob = new Blob(['ufeff', utf8_decode(tableHTML)], {
                type: dataType
            });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            // Create a link to the file
            downloadLink.href = 'data:' + dataType + ', ' + utf8_decode(tableHTML);
            // Setting the file name
            downloadLink.download = filename;
            //triggering the function
            downloadLink.click();
        }
    }

    function utf8_decode(strData) {
        //// eslint-disable-line camelcase
        //  discuss at: https://locutus.io/php/utf8_decode/
        // original by: Webtoolkit.info (https://www.webtoolkit.info/)
        //    input by: Aman Gupta
        //    input by: Brett Zamir (https://brett-zamir.me)
        // improved by: Kevin van Zonneveld (https://kvz.io)
        // improved by: Norman "zEh" Fuchs
        // bugfixed by: hitwork
        // bugfixed by: Onno Marsman (https://twitter.com/onnomarsman)
        // bugfixed by: Kevin van Zonneveld (https://kvz.io)
        // bugfixed by: kirilloid
        // bugfixed by: w35l3y (https://www.wesley.eti.br)
        //   example 1: utf8_decode('Kevin van Zonneveld')
        //   returns 1: 'Kevin van Zonneveld'

        var tmpArr = []
        var i = 0
        var c1 = 0
        var seqlen = 0

        strData += ''

        while (i < strData.length) {
            c1 = strData.charCodeAt(i) & 0xFF
            seqlen = 0

            // https://en.wikipedia.org/wiki/UTF-8#Codepage_layout
            if (c1 <= 0xBF) {
                c1 = (c1 & 0x7F)
                seqlen = 1
            } else if (c1 <= 0xDF) {
                c1 = (c1 & 0x1F)
                seqlen = 2
            } else if (c1 <= 0xEF) {
                c1 = (c1 & 0x0F)
                seqlen = 3
            } else {
                c1 = (c1 & 0x07)
                seqlen = 4
            }

            for (var ai = 1; ai < seqlen; ++ai) {
                c1 = ((c1 << 0x06) | (strData.charCodeAt(ai + i) & 0x3F))
            }

            if (seqlen === 4) {
                c1 -= 0x10000
                tmpArr.push(String.fromCharCode(0xD800 | ((c1 >> 10) & 0x3FF)))
                tmpArr.push(String.fromCharCode(0xDC00 | (c1 & 0x3FF)))
            } else {
                tmpArr.push(String.fromCharCode(c1))
            }

            i += seqlen
        }

        return tmpArr.join('')
    }

    function utf8_encode(argString) { // eslint-disable-line camelcase
        //  discuss at: https://locutus.io/php/utf8_encode/
        // original by: Webtoolkit.info (https://www.webtoolkit.info/)
        // improved by: Kevin van Zonneveld (https://kvz.io)
        // improved by: sowberry
        // improved by: Jack
        // improved by: Yves Sucaet
        // improved by: kirilloid
        // bugfixed by: Onno Marsman (https://twitter.com/onnomarsman)
        // bugfixed by: Onno Marsman (https://twitter.com/onnomarsman)
        // bugfixed by: Ulrich
        // bugfixed by: Rafał Kukawski (https://blog.kukawski.pl)
        // bugfixed by: kirilloid
        //   example 1: utf8_encode('Kevin van Zonneveld')
        //   returns 1: 'Kevin van Zonneveld'

        if (argString === null || typeof argString === 'undefined') {
            return ''
        }

        // .replace(/\r\n/g, "\n").replace(/\r/g, "\n");
        var string = (argString + '')
        var utftext = ''
        var start
        var end
        var stringl = 0

        start = end = 0
        stringl = string.length
        for (var n = 0; n < stringl; n++) {
            var c1 = string.charCodeAt(n)
            var enc = null

            if (c1 < 128) {
                end++
            } else if (c1 > 127 && c1 < 2048) {
                enc = String.fromCharCode(
                    (c1 >> 6) | 192, (c1 & 63) | 128
                )
            } else if ((c1 & 0xF800) !== 0xD800) {
                enc = String.fromCharCode(
                    (c1 >> 12) | 224, ((c1 >> 6) & 63) | 128, (c1 & 63) | 128
                )
            } else {
                // surrogate pairs
                if ((c1 & 0xFC00) !== 0xD800) {
                    throw new RangeError('Unmatched trail surrogate at ' + n)
                }
                var c2 = string.charCodeAt(++n)
                if ((c2 & 0xFC00) !== 0xDC00) {
                    throw new RangeError('Unmatched lead surrogate at ' + (n - 1))
                }
                c1 = ((c1 & 0x3FF) << 10) + (c2 & 0x3FF) + 0x10000
                enc = String.fromCharCode(
                    (c1 >> 18) | 240, ((c1 >> 12) & 63) | 128, ((c1 >> 6) & 63) | 128, (c1 & 63) | 128
                )
            }
            if (enc !== null) {
                if (end > start) {
                    utftext += string.slice(start, end)
                }
                utftext += enc
                start = end = n + 1
            }
        }

        if (end > start) {
            utftext += string.slice(start, stringl)
        }

        return utftext
    }
</script>