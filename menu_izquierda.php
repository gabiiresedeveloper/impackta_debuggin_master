<?php
include_once('connect.php');

if (!isset($_SESSION["idUsuario"])) {
    //echo "no existe";
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), "", time() - 3600, "/; samesite=strict");
    }
    //limpiamos session de valores -> quitamos los valores globales.
    $_SESSION = array();
    //destruimos sesion
    session_destroy();
    //redirigimos
    header("Location: index.php");
    exit();
}

$urls = explode("/", $_SERVER['REQUEST_URI']);
$url = $urls[count($urls) - 1];
$urls = explode("?", $url);
$url = $urls[0];

$alturaFollow = 0;
if ($_SESSION["permisoFollowup"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaFollow = $alturaFollow + 65;
};


$alturaConfiguracion = 0;

if ($_SESSION["permisoAdministracion"] == "1") {
    $alturaConfiguracion = $alturaConfiguracion + 65 + 65 + 65 + 65;
};
if ($_SESSION["permisoContactos"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaConfiguracion = $alturaConfiguracion + 75;
};


$alturaEnvios = 0;

if (($_SESSION["permisoEnvios"] == "S" || $_SESSION["permisoNuevoAlbaran"] == "S") && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaEnvios = $alturaEnvios + 65;
};
if ($_SESSION["permisoRecogidas"] == "S" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaEnvios = $alturaEnvios + 65;
};

if ($_SESSION["permisoLlegadas"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaEnvios = $alturaEnvios + 65;
};
if ($_SESSION["permisoDevoluciones"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaEnvios = $alturaEnvios + 65;
};

$alturaEnvios = $alturaEnvios . "px";


$alturaDirectos = 0;

if ($_SESSION["permiso_directos"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaDirectos = $alturaDirectos + 65;
};

$alturaLogistica = 0;

if ($_SESSION["permisoControlStock"] == "S" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaLogistica = $alturaLogistica + 65;
};
if ($_SESSION["permisoEntradas"] == "S" && $_SESSION["tipoUsuario"] == "Administrador" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaLogistica = $alturaLogistica + 65;
};
if ($_SESSION["permisoSalidas"] == "S" && $_SESSION["tipoUsuario"] == "Administrador" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaLogistica = $alturaLogistica + 65;
};
if ($_SESSION["permisoPedidos"] == "1" && $_SESSION["tipoUsuario"] == "Usuario" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
    $alturaLogistica = $alturaLogistica + 65;
};


$alturaLogistica = $alturaLogistica . "px";
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="stylesheet" type="text/css" href="css/styles.css?ver=<?php echo rand(); ?>">
    <link rel="stylesheet" href="./fonts/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/daterangepicker.css" />



    <script type="text/javascript" src="js/jquery-3.1.1.min.js"></script>
    <script type="text/javascript" src="js/moment.min.js"></script>
    <script type="text/javascript" src="js/daterangepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="css/datepicker.css?ver=<?php echo rand(); ?>">



    <!--mapbox-->
    <script src='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.js'></script>
    <script src='https://api.mapbox.com/mapbox.js/v3.0.1/mapbox.js'></script>
    <link href='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.css' rel='stylesheet' />
    <!--mapbox-->

    <!-- datepicker -->
    <link rel="stylesheet" href="css/jquery-ui.css">
    <!--<script src="js/jquery-1.12.4.js"></script>-->
    <script src="js/jquery-ui.js"></script>
    <!-- ---- -->


    <!-- api google maps -->
    <?php
    if ($url != "control_stock_usuario.php") {
    ?>
        <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCyZzM1dJ5Xd6c16QYp1UKEFmqqsYu_iwg" type="text/javascript"></script> -->
    <?php
    }
    ?>
    <!-- ---- -->



    <!-- tablas -->
    <link rel="stylesheet" type="text/css" href="css/jquery.dataTables.css" />
    <script type="text/javascript" src="js/jquery.dataTables.js" charset="utf-8"></script>
    <script type="text/javascript" src="js/fechas.dataTables.js" charset="utf-8"></script>
    <script type="text/javascript" src="js/dataTables.fixedColumns.min.js" charset="utf-8"></script>
    <script type="text/javascript" src="js/datetime-moment.js" charset="utf-8"></script>

    <!-- ---- -->
    <script>
        /**************************************************************
         *							MENU INCIDENCIA
         ***************************************************************/
        function moverMenu() {
            var margen = document.getElementById("menu_izquierda").style.marginLeft;

            if (margen == "-282px") {
                $("#menu_izquierda").animate({
                    marginLeft: "0px"
                }, 500);
            } else if (margen == "0px") {
                $("#menu_izquierda").animate({
                    marginLeft: "-282px"
                }, 500);
            } else {
                $("#menu_izquierda").animate({
                    marginLeft: "0px"
                }, 500);
            }
        }


        $(document).ready(function() {
            $(".solo_numeros_decimales").keydown(function(e) {
                if ((e.keyCode >= 96 && e.keyCode <= 105) || (e.keyCode == 8) || (e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode == 110) || (e.keyCode == 190) || (e.keyCode >= 37 && e.keyCode <= 40) || (e.keyCode == 9)) {} else
                    e.preventDefault();
            });

            $(".solo_numeros").keydown(function(e) {
                if ((e.keyCode >= 96 && e.keyCode <= 105) || (e.keyCode == 8) || (e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 37 && e.keyCode <= 40) || (e.keyCode == 9)) {} else
                    e.preventDefault();
            });
        });



        function seleccion_menu_izquierda(abrir) {
            if (abrir == "menu_envios_izquierda") {
                $("#menu_envios_izquierda").animate({
                    height: "<?php echo $alturaEnvios ?>",
                    opacity: 1
                }, 500);

                $("#menu_logistica_izquierda").animate({
                    height: "0px",
                    opacity: 0
                }, 500);

                $("#menu_perfil_configuracion_izquierda").animate({
                    height: "0px",
                    opacity: 0
                }, 500);
            } else if (abrir == "menu_logistica_izquierda") {
                $("#menu_logistica_izquierda").animate({
                    height: "<?php echo $alturaLogistica ?>",
                    opacity: 1
                }, 500);

                $("#menu_envios_izquierda").animate({
                    height: "0px",
                    opacity: 0
                }, 500);

                $("#menu_perfil_configuracion_izquierda").animate({
                    height: "0px",
                    opacity: 0
                }, 500);
            } else if (abrir == "menu_perfil_configuracion_izquierda") {

                $("#menu_logistica_izquierda").animate({
                    height: "0px",
                    opacity: 0
                }, 500);

                $("#menu_envios_izquierda").animate({
                    height: "0px",
                    opacity: 0
                }, 500);

                $("#menu_perfil_configuracion_izquierda").animate({
                    height: "<?php echo $alturaConfiguracion ?>",
                    opacity: 1
                }, 500);
            }
        }


        function pulsar(e) {
            tecla = (document.all) ? e.keyCode : e.which;
            if (tecla == 9) {
                return false;
            }
        }




        var temporizador_ocultar_title = null;

        function mostrar_title(mensaje, top, left) {
            if (temporizador_ocultar_title) {
                clearTimeout(temporizador_ocultar_title);
                temporizador_ocultar_title = null;
            }

            document.getElementById('title_mensaje').innerHTML = mensaje;

            var anchura = document.getElementById('title').offsetWidth;
            var altura = document.getElementById('title').offsetHeight;
            anchura = anchura / 2;

            document.getElementById('flecha_title').style.top = altura - 25 + "px";


            var anchura_ventana = window.innerWidth;
            var anchura_total = left + (document.getElementById('title').offsetWidth - 20);

            if (anchura_ventana < anchura_total) {
                anchura = anchura + (anchura_total - anchura_ventana);

                document.getElementById('title_flecha').style.marginLeft = (anchura_total - anchura_ventana) + 30 + "px";
            } else {
                document.getElementById('title_flecha').style.marginLeft = "0px";
            }


            top = top + 25 - altura;

            document.getElementById('title').style.top = top + "px";
            document.getElementById('title').style.left = left - anchura + "px";
        }


        function ocultar_title() {
            if (temporizador_ocultar_title) {
                clearTimeout(temporizador_ocultar_title);
            }

            temporizador_ocultar_title = setTimeout(function() {
                document.getElementById('title').style.top = "0px";
                document.getElementById('title').style.left = "0px";
                temporizador_ocultar_title = null;
            }, 10000);
        }

        function redirectEnvios() {
            let idCliente = '<?= $_SESSION["idCliente"] ?>';
            if (idCliente !== '' && idCliente === '34235') {
                window.location.href = "envios_dogfy.php";
            } else {
                window.location.href = "envios.php";
            }
        }
    </script>

    <style>
        .toggle {
            background-color: #FFF;
            /*text-align: center;*/
            height: 50px;
            width: 50px;
            border-radius: 50%;
            position: fixed;
            /*margin: auto;*/
            top: 128px;
            /*right: 103px;*/
            z-index: 99;
            cursor: pointer;
        }

        .fa-plus {
            font-size: 60px;
            color: white;
            display: block;
            margin-top: 20px;
            transition: 0.7s;
        }

        #plus {
            transition: 0.4s;
            height: -webkit-fill-available;
            /*transform:rotate(45deg);*/
        }

        .menu {
            background-color: rgba(20, 116, 145, 0.7);
            height: 50px;
            width: 50px;
            transform: scale(0);
            border-radius: 50%;
            border-style: double;
            border-color: silver;
            position: fixed;
            margin: auto;
            top: 125px;
            right: 100px;
            z-index: 9;
            transition: 0.7s;
        }

        a.sonDeMenu {
            display: inline-block;
            position: absolute;
            font-size: 15px;
            color: #BBBBBB;
            width: 52px;
            height: 25px;

            z-index: -99;
        }



        h1 span {
            font-size: 4.5px;
            /*height: 25px;*/
            position: absolute;
            width: 29px;
            left: 13px;
            top: 8px;
            /*transform-origin: bottom center;*/
            /*margin-left: 22px;*/
            color: white;
            transition: 0.4s;
        }

        #toggle:hover {
            box-shadow: 0 5px 5px -3px rgba(0, 0, 0, 0.5), 0 8px 10px 1px rgba(0, 0, 0, 0.3), 0 3px 14px 2px rgba(0, 0, 0, 0.3) !important;
        }
    </style>
</head>
<body onkeydown="return pulsar(event)">
    <?php
    if ($_SESSION["permisoNuevoAlbaran"] == "S") {
    ?>
        <div class="toggle" id="toggle" style="margin-top: 20px;background-color: black;border: 1px solid white;height: 40px;margin-left: 25px;left: 0;top: 70px;padding: 3px;width: 150px;border-radius: 30px;box-shadow: 0 1px 1px 0 rgba(0,0,0,0.5), 0 2px 1px -1px rgba(0,0,0,0.5), 0 1px 3px 0 rgba(0,0,0,0.5);" onclick="redirectEnvios()">
            <i class=""><img style="margin-left: 6px;height: 25px;margin-top: 7px;" id="plus" src="img/cross2.png" /></i>
            <div style="width: 95px;margin-top: -21px;margin-left: 54px;" class=""><span style="font-size: 14px; color: #636365;font-weight: 900;" id="textoBotonGoo">Nuevo envío</span></div>
        </div>
    <?php
    }
    ?>
    <div class="menu" id="menu">
        <a id="linkAEnvios" class="sonDeMenu" href="envios.php">
            <div class="">
                <h1>
                    <span id="spanNuevoEnvio">Nuevo envío</span>
                </h1>
            </div>
        </a>
        <a class="">
            <div class="" id="separator" style="border-bottom: 1px solid silver; width: 50px; position: absolute; top:25px; "></div>
        </a>
        <a id="linkARecogidas" class="sonDeMenu" style="position: absolute; margin-top: -26px;top:52px;" href="recogidas.php">
            <div class="">
                <h1>
                    <span id="spanNuevaRecogida" style="left: 10px;width: 35px;top: 10px;">Nueva recogida</span>
                </h1>
            </div>
        </a>
    </div>

    <div id="sombra" style="position: fixed; top: 0px; bottom: 0px; left: 0px; right: 0px; background-color: rgba(0,0,0,0.4); z-index: 3; display:none;"></div>
    <div id="sombra2" style="position: fixed; top: 0px; bottom: 0px; left: 0px; right: 0px; background-color: rgba(0,0,0,0.4); z-index: 5; display:none"></div>
    <div id="cargando" style="position: fixed; top: 0px; bottom: 0px; left: 0px; right: 0px; background-color: rgba(0,0,0,0.4); z-index: 9999; display:none; text-align:center">
        <div style="margin-top:35%"><img src="img/loading.gif" width="50" height="50" /></div>
    </div>

    <div id="menu_izquierda" data-debug-source="menu_izquierda.php" style="overflow-y: auto;">

        <div style="float:left; margin-top:125px; margin-left:30px; width:230px;">&nbsp;</div>

        <?php
        if (($_SESSION["permisoEnvios"] == "S" || $_SESSION["permisoNuevoAlbaran"] == "S" || $_SESSION["permisoRecogidas"] == "S" || $_SESSION["permisoLlegadas"] == "1" || $_SESSION["permisoDevoluciones"] == "1") && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
        ?>
            <div style="float:left; margin-left:30px; cursor:pointer;" onclick="seleccion_menu_izquierda('menu_envios_izquierda');">
                <div style="float:left"><?php if ($url == 'envios.php' || $url == 'recogidas.php' || $url == 'llegadas.php' || $url == 'devoluciones.php') {
                                        ?> <img src="img/envios_0.png" width="30" height="31" /> <?php } else {
                                                                                                    ?> <img src="img/envios_1.png" width="30" height="31" /> <?php } ?></div>
                <div style="float:left; <?php if ($url == 'envios.php' || $url == 'recogidas.php' || $url == 'llegadas.php' || $url == 'devoluciones.php') {
                                        ?> color:#FFF; <?php } else {
                                                        ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:10px;">Transporte</div>
            </div>
            <div class="subrayado_menu"></div>

            <div id="menu_envios_izquierda" style="float:left; width:100%; overflow:hidden; <?php if ($url == 'envios.php' || $url == 'recogidas.php' || $url == 'llegadas.php' || $url == 'devoluciones.php') {
                                                                                            ?> height: <?php echo $alturaEnvios ?>; <?php } else {
                                                                                                                                    ?> height: 0px; <?php } ?>">
                <?php



                if ($_SESSION["permisoEnvios"] == "S" || $_SESSION["permisoNuevoAlbaran"] == "S") {
                ?>
                    <div style="float:left; 
                    <?php if ($url == 'envios.php') {
                    ?> color:#FFF; <?php } else {
                                    //AC-21 -> AC-28
                                    ?> color:#9fddf9; <?php } ?>  margin-top:4px; margin-left:90px; cursor:pointer;"><a style="text-decoration: none;color: inherit;" href="envios.php">Envíos</a></div>
                    <!-- AC-21 -> AC-28 -->
                    <div class="subrayado_menu"></div>
                <?php }
                ?>


                <?php
                if ($_SESSION["permisoRecogidas"] == "S") {
                ?>
                    <div style="float:left; <?php if ($url == 'recogidas.php') {
                                            ?> color:#FFF; <?php } else {
                                                            //AC-21 -> AC-28
                                                            ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:90px; cursor:pointer;"><a style="text-decoration: none;color: inherit;" href="recogidas.php">Recogidas</a></div>
                    <!-- AC-21 -> AC-28 -->

                    <div class="subrayado_menu"></div>
                <?php
                }
                if ($_SESSION["permisoLlegadas"] == "1") {
                ?>
                    <div style="float:left; <?php if ($url == 'llegadas.php') {
                                            ?> color:#FFF; <?php } else {
                                                            //AC-21 -> AC-28
                                                            ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:90px; cursor:pointer;"><a style="text-decoration: none;color: inherit;" href="llegadas.php">Llegadas</a></div>
                    <!-- AC-21 -> AC-28 -->
                    <div class="subrayado_menu"></div>
                <?php }
                ?>




                <?php
                if ($_SESSION["permisoDevoluciones"] == "1") {
                ?>
                    <div style="float:left; <?php if ($url == 'devoluciones.php') {
                                            ?> color:#FFF; <?php } else {
                                                            //AC-21 -> AC-28
                                                            ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:90px; cursor:pointer;"><a style="text-decoration: none;color: inherit;" href="devoluciones.php">Devoluciones</a></div>
                    <!-- AC-21 -> AC-28 -->
                    <div class="subrayado_menu"></div>
                <?php }
                ?>
            </div>
        <?php
        }








        if ($_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I" && $_SESSION["permisoMenuEcommerce"] == "1") {
        ?>
            <!-- AC-21 -> AC-28 -->
            <div style="float:left; margin-left:30px; cursor:pointer;" onclick="window.location.href='ecommerce.php';">
                <!-- AC-21 -> AC-28 -->
                <div style="float:left">
                    <?php if ($url == 'ecommerce.php') {
                    ?><img src="img/ecommerce_0.png" width="30" height="30" /><?php
                                                                            } else {
                                                                                ?><img src="img/ecommerce.png" width="30" height="30" /><?php
                                                                                                                                    } ?>
                </div>
                <div style="float:left; 
                                        <?php if ($url == 'ecommerce.php') {
                                        ?> color:#FFF; <?php
                                                    } else {
                                                        //AC-21 -> AC-28
                                                        ?> color:#9fddf9; <?php
                                                                        } ?> 
                                        margin-top:4px; margin-left:11px;">
                    <a style="text-decoration: none;color: inherit;" href="ecommerce.php">Ecommerce</a>
                </div>
                <!-- AC-21 -> AC-28 -->
                <!-- <div style="float:left; margin-left: 30px; margin-top: -20px;"><img src="img/new.png" width="50" height="50" /></div> -->
            </div>
            <div class="subrayado_menu"></div>
        <?php
        }












        if ($_SESSION["permiso_directos"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
        ?>
            <!-- AC-21 -> AC-28 -->
            <div style="float:left; margin-left:30px; cursor:pointer;" onclick="window.location.href='directos.php';">
                <!-- AC-21 -> AC-28 -->
                <div style="float:left"><?php if ($url == 'directos.php') {
                                        ?><img src="img/directo_0.png" width="30" height="30" /><?php } else {
                                                                                                ?><img src="img/directo_1.png" width="30" height="30" /><?php } ?></div>
                <div style="float:left; <?php if ($url == 'directos.php') {
                                        ?> color:#FFF; <?php } else {                   //AC-21 -> AC-28
                                                        ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:11px;"><a style="text-decoration: none;color: inherit;" href="directos.php">Mensajería directa</a></div>
                <!-- AC-21 -> AC-28 -->
            </div>
            <div class="subrayado_menu"></div>
        <?php
        }







        if ($_SESSION["permisoFollowup"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
        ?>
            <!-- AC-21 -> AC-28 -->
            <div style="float:left; margin-left:30px; cursor:pointer;" onclick="window.location.href='followup.php';">
                <div style="float:left"><?php if ($url == 'followup.php' || $url == 'nuevo_followup.php' || $url == 'followup_estadisticas.php' || $url == 'editar_followup.php') {
                                        ?><img src="img/follow_1.png" width="30" height="30" /><?php } else {
                                                                                                ?><img src="img/follow.png" width="30" height="30" /><?php } ?></div>
                <div style="float:left; <?php if ($url == 'followup.php' || $url == 'nuevo_followup.php' || $url == 'followup_estadisticas.php' || $url == 'editar_followup.php') {
                                        ?> color:#FFF; <?php } else {
                                                        //AC-21 -> AC-28
                                                        ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:11px;"><a style="text-decoration: none;color: inherit;" href="followup.php">Follow-up</a></div>
            </div>
            <div class="subrayado_menu"></div>
        <?php
        }
        if ($_SESSION["permisoPackaging"] == "S" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
        ?>

            <!-- AC-21 -> AC-28 -->
            <div style="float:left; margin-left:30px; cursor:pointer;" onclick="window.location.href='pedidos.php';">
                <div style="float:left"><?php if ($url == 'pedidos.php') {
                                        ?><img src="img/packaging_0.png" width="30" height="30" /><?php } else {
                                                                                                    ?><img src="img/packaging_1.png" width="30" height="30" /><?php } ?></div>
                <div style="float:left; <?php if ($url == 'pedidos.php') {
                                        ?> color:#FFF; <?php } else {
                                                        //AC-21 -> AC-28
                                                        ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:11px;"><a style="text-decoration: none;color: inherit;" href="pedidos.php">Packaging</a></div>
            </div>
            <div class="subrayado_menu"></div>

        <?php
        }
        if (($_SESSION["permisoControlStock"] == "S" || ($_SESSION["permisoEntradas"] == "S" && $_SESSION["tipoUsuario"] == "Administrador") || ($_SESSION["permisoSalidas"] == "S" && $_SESSION["tipoUsuario"] == "Administrador") || ($_SESSION["permisoPedidos"] == "1" && $_SESSION["tipoUsuario"] == "Usuario")) && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
        ?>
            <div style="float:left; margin-left:30px; cursor:pointer;" onclick="seleccion_menu_izquierda('menu_logistica_izquierda');">
                <div style="float:left"><?php if ($url == 'control_stock.php' || $url == 'control_stock_usuario.php' || $url == 'entradas.php' || $url == 'salidas.php') {
                                        ?> <img src="img/logistica_0.png" width="30" height="30" /><?php } else {
                                                                                                    ?><img src="img/logistica_1.png" width="30" height="30" /><?php } ?></div>
                <div style="float:left; <?php if ($url == 'control_stock.php' || $url == 'control_stock_usuario.php' || $url == 'entradas.php' || $url == 'salidas.php') {
                                        ?> color:#FFF; <?php } else {
                                                        ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:11px;">Logística</div>
            </div>
            <div class="subrayado_menu"></div>

            <div id="menu_logistica_izquierda" style="float:left; width:100%; overflow:hidden; <?php if ($url == 'control_stock.php' || $url == 'control_stock_usuario.php' || $url == 'entradas.php' || $url == 'salidas.php' || $url == 'pedidos_logistica.php') {
                                                                                                ?> height: <?php echo $alturaLogistica ?>; <?php } else {
                                                                                                                                            ?> height: 0px; <?php } ?>">
                <?php
                if ($_SESSION["permisoControlStock"] == "S") {
                ?>
                    <div style="float:left; <?php if ($url == 'control_stock.php' || $url == 'control_stock_usuario.php') {
                                            ?> color:#FFF; <?php } else {
                                                            //AC-21 -> AC-28
                                                            ?> color:#9fddf9; <?php } ?>  margin-top:4px; margin-left:90px; cursor:pointer;">
                        <?php if ($_SESSION["tipoUsuario"] == "Administrador") { ?>
                            <a style="text-decoration: none;color: inherit;" href="control_stock.php">Control de stock</a>
                        <?php } else { ?>
                            <a style="text-decoration: none;color: inherit;" href="control_stock_usuario.php">Control de stock</a>
                        <?php } ?>
                    </div>
                    <!-- AC-21 -> AC-28 -->
                    <div class="subrayado_menu"></div>
                <?php }
                ?>



                <?php
                if ($_SESSION["permisoPedidos"] == "1" && $_SESSION["tipoUsuario"] == "Usuario") {
                ?>
                    <div style="float:left; <?php if ($url == 'pedidos_logistica.php') {
                                            ?> color:#FFF; <?php } else {
                                                            //AC-21 -> AC-28 
                                                            ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:90px; cursor:pointer;"><a style="text-decoration: none;color: inherit;" href="pedidos_logistica.php">Pedidos</a></div>
                    <div class="subrayado_menu"></div>
                <?php }
                ?>



                <?php
                if ($_SESSION["permisoEntradas"] == "S" && $_SESSION["tipoUsuario"] == "Administrador") {
                ?>
                    <div style="float:left; <?php if ($url == 'entradas.php') {
                                            ?> color:#FFF; <?php } else {
                                                            //AC-21 -> AC-28
                                                            ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:90px; cursor:pointer;"><a style="text-decoration: none;color: inherit;" href="entradas.php">Entradas</a></div>
                    <div class="subrayado_menu"></div>
                <?php }
                ?>


                <?php
                if ($_SESSION["permisoSalidas"] == "S" && $_SESSION["tipoUsuario"] == "Administrador") {
                ?>
                    <div style="float:left; <?php if ($url == 'salidas.php') {
                                            ?> color:#FFF; <?php } else {
                                                            ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:90px; cursor:pointer;"><a style="text-decoration: none;color: inherit;" href="salidas.php">Salidas</a></div>
                    <div class="subrayado_menu"></div>
                <?php }
                ?>

            </div>
        <?php
        }

        if ($_SESSION["permisoAdministracion"] == "1" || $_SESSION["permisoContactos"] == "1") {
        ?>
            <div style="float:left; margin-left:30px; cursor:pointer;" onclick="seleccion_menu_izquierda('menu_perfil_configuracion_izquierda');">
                <div style="float:left"><?php if ($url == 'contactos.php' || $url == 'facturacion.php' || $url == 'tarifas.php' || $url == 'planes.php' || $url == 'perfil_actividad.php') {
                                        ?><img src="img/perfil_configuracion_0.png" width="30" height="30" /><?php } else {
                                                                                                                ?><img src="img/perfil_configuracion_1.png" width="30" height="30" /><?php } ?></div>
                <div style="float:left; <?php if ($url == 'contactos.php' || $url == 'facturacion.php' || $url == 'tarifas.php' || $url == 'planes.php' || $url == 'perfil_actividad.php') {
                                        ?> color:#FFF; <?php } else {
                                                        ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:11px;">Mi cuenta</div>
            </div>
            <div class="subrayado_menu"></div>

            <div id="menu_perfil_configuracion_izquierda" style="float:left; width:100%; overflow:hidden; <?php if ($url == 'contactos.php' || $url == 'perfil_actividad.php' || $url == 'facturacion.php' || $url == 'planes.php' || $url == 'tarifas.php') { ?> height: <?php echo $alturaConfiguracion ?>; <?php } else { ?> height: 0px; <?php } ?>">
                <?php
                if ($_SESSION["permisoAdministracion"] == "1") {
                ?>
                    <div style="float:left; <?php if ($url == 'planes.php') { ?> color:#FFF; <?php } else { ?> color:#9fddf9; <?php } ?>  margin-top:4px; margin-left:90px; cursor:pointer;">
                        <a style="text-decoration: none;color: inherit;" href="planes.php">Plan</a>
                    </div>
                    <div class="subrayado_menu"></div>

                    <div style="float:left; <?php if ($url == 'tarifas.php') { ?> color:#FFF; <?php } else { ?> color:#9fddf9; <?php } ?>  margin-top:4px; margin-left:90px; cursor:pointer;">
                        <a style="text-decoration: none;color: inherit;" href="tarifas.php">Tarifas de servicio</a>
                    </div>
                    <div class="subrayado_menu"></div>

                    <div style="float:left; <?php if ($url == 'facturacion.php') { ?> color:#FFF; <?php } else { ?> color:#9fddf9; <?php } ?>  margin-top:4px; margin-left:90px; cursor:pointer;">
                        <a style="text-decoration: none;color: inherit;" href="facturacion.php">Facturación</a>
                    </div>
                    <div class="subrayado_menu"></div>
                <?php
                }

                if ($_SESSION["permisoContactos"] == "1" && $_SESSION["calificacionCliente"] != "M" && $_SESSION["calificacionCliente"] != "I") {
                ?>
                    <div style="float:left; <?php if ($url == 'contactos.php') { ?> color:#FFF; <?php } else { ?> color:#9fddf9; <?php } ?> margin-top:4px; margin-left:90px; cursor:pointer;">
                        <a style="text-decoration: none;color: inherit;" href="contactos.php">Contactos</a>
                    </div>
                    <div class="subrayado_menu"></div>
                <?php
                }

                if ($_SESSION["tipoUsuario"] == "Administrador") {
                ?>
                    <div style="float:left; <?php if ($url == 'perfil_actividad.php') { ?> color:#FFF; <?php } else { ?> color:#9fddf9; <?php } ?>  margin-top:4px; margin-left:90px; cursor:pointer;">
                        <a style="text-decoration: none;color: inherit;" href="perfil_actividad.php">Informes</a>
                    </div>
                    <div class="subrayado_menu"></div>
                <?php
                }
                ?>
            <?php
        }
            ?>
            </div>
    </div>


    <div id="title" style="float: left;position: absolute; white-space:nowrap; margin-top:-50px; z-index: 5;">
        <div id="title_mensaje" style="float:left; padding: 5px 10px; color:#FFF; background:#1ac1f0; font-size:12px;">Editar</div>
        <div id="flecha_title" style="float:left; position: absolute; margin-top: 21px; width:100%; text-align:center;"><img id="title_flecha" style="margin-left:0px;" src="img/triangulo6.png" width="30" height="15" /></div>
    </div>





    <div id="result"></div>



</body>

</html>
