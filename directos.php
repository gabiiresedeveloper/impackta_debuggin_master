<?php
//error_reporting(0);
//Incluimos para que se vean los menu's
include 'menu_izquierda.php';
include 'menu_superior.php';

$ipp = '10.2.232.17'; //quitar esto para sublir a produccion!
//Capturamos la fecha actual. (del servidor.)
$fechaActual = date("d/m/Y");
$hoy = date("d/m/Y");
//Miramos que tipo de cliente tenemos, si no pueden grabar los hechamos.
if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
    if ($_SESSION["calificacionCliente"] == "M") {
?>
        <script>
            Swal.fire({
                text: "Servicio inactivo, consulte con el departamento de administración de Impackta"
            });
        </script>
    <?php
    }
    ?>
    <script>
        window.location = "administracion.php";
    </script>
<?php
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!--<script src='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.js'></script>-->
    <!--<script src='https://api.mapbox.com/mapbox.js/v3.0.1/mapbox.js'></script>-->
    <script src="js/jquery-ui.minDirectos.js"></script>
    <!--<link href='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.css' rel='stylesheet' />-->
    <!--mapbox-->
    <script src='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.js'></script>
    <script src='https://api.mapbox.com/mapbox.js/v3.0.1/mapbox.js'></script>
    <link href='https://api.tiles.mapbox.com/mapbox-gl-js/v0.49.0/mapbox-gl.css' rel="stylesheet" />
    <script src='https://npmcdn.com/@turf/turf/turf.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <!--        <script src="https://api.mapbox.com/mapbox-gl-js/v1.12.0/mapbox-gl.js"></script>
        <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.5.1/mapbox-gl-geocoder.min.js"></script>
        <link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-geocoder/v4.5.1/mapbox-gl-geocoder.css" type="text/css" />
         Promise polyfill script required to use Mapbox GL Geocoder in IE 11 
        <script src="https://cdn.jsdelivr.net/npm/es6-promise@4/dist/es6-promise.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/es6-promise@4/dist/es6-promise.auto.min.js"></script>-->

    <!--mapbox-->
    <title>Impackta - mensajeria directa</title>
    <!--Definimos los estilos CSS de la pagina-->
    <style>
        .marker_filtro {
            background-size: cover;
            background-repeat: no-repeat;
            background-position: 50% 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
        }

        #filtro_id_directo::-webkit-input-placeholder {
            /* WebKit, Blink, Edge */
            color: white;
        }

        #filtro_id_directo:-moz-placeholder {
            /* Mozilla Firefox 4 to 18 */
            color: white;
            opacity: 1;
        }

        #filtro_id_directo::-moz-placeholder {
            /* Mozilla Firefox 19+ */
            color: white;
            opacity: 1;
        }

        #filtro_id_directo:-ms-input-placeholder {
            /* Internet Explorer 10-11 */
            color: white;
        }

        #filtro_id_directo::-ms-input-placeholder {
            /* Microsoft Edge */
            color: white;
        }

        #filtro_id_directo::placeholder {
            /* Most modern browsers support this now. */
            color: white;
        }

        .tab_seleccionado {
            float: left;
            font-family: negrita, negritaIE;
            padding: 13px;
            /*margin-left: 30px;*/
            border-radius: 5px;
            background-color: rgb(207, 238, 251);
            border: 1px solid rgb(26, 193, 240);
            display: block;
        }

        .tab_no_seleccionado {
            float: left;
            font-family: negrita, negritaIE;
            padding: 13px;
            /*margin-left: 30px;*/
            border-radius: 5px;
            background-color: #fff;
            border: none;
            display: block;
            cursor: pointer;
        }


        .arriba-derecha:before {
            content: "";
            position: absolute;
            top: -10px;
            left: 155px;
            width: 0;
            height: 0;
            border-width: 0 10px 10px;
            border-style: solid;
            border-color: transparent transparent #1ac1f0;
        }

        .link-boton:hover {
            color: #29C1F0;
        }

        .truck {
            background-color: #2ABFF3;
            width: 20px;
            height: 20px;
            border-radius: 50%;
        }

        #span_caracteristicas_servicio_directo_peso::after {
            content: " Kg";
        }

        .marcado {
            opacity: 0.7;
            width: 754px !important;
        }

        .visible {
            visibility: visible !important;
            background-color: yellow !important;
        }

        #infoMensajeroImpackta {
            #margin-left: 142px;
        }

        .markerD {
            background-image: url('mapaDD.png');
            background-size: cover;
            width: 30px;
            height: 30px;
            cursor: pointer;
            margin-top: -10px;
        }

        .markerDO {
            background-image: url('mapaDD.png');
            background-size: cover;
            width: 30px;
            height: 30px;
            cursor: pointer;
            margin-top: -10px;
        }

        .furgo {
            background-image: url('img/furgo_ico.png');
            background-size: cover;
            width: 52px;
            height: 25px;
            cursor: pointer;
            margin-top: -12px;
        }

        .chofer {
            background-image: url('img/chofer.png');
            background-size: cover;
            width: 36px;
            height: 30px;
            cursor: pointer;
            margin-top: -10px;
        }

        .redonda {
            border: 1px solid #00C0F3;
            -moz-border-radius: 25px;
            -webkit-border-radius: 25px;
            border-radius: 25px;
            width: 20px;
            height: 20px;
            float: left;
        }

        .invisible {
            display: none !important;
        }

        .linea {
            margin-top: 10px;
            border-bottom: 1px solid #00C0F3;
            width: 313px;
            float: left;
            height: 0px;
        }

        #tabla_albaranes_filter {
            width: 474px;
            margin-top: -50px;
        }

        #albaranes_filtros_fecha_albaran {
            float: left;
            width: 756px;
            margin-left: 515px;
        }

        @media screen and (max-width: 1615px) {
            #div_importar_envios {
                width: 754px;
            }

            #div_albaranes {
                width: 1151px;
            }

            #tabla_albaranes_filter {
                width: 732px;
                margin-top: -95px;
            }

            #albaranes_filtros_fecha_albaran {
                margin-left: 307px !important;
                margin-top: 3px;
                margin-bottom: 20px;
                width: 672px;

            }

            #div_nuevo_envio {
                width: 357px;
                float: left;
                margin-left: 40px;
                margin-bottom: 40px;
            }

            #nuevo_envio_formulario_click {
                margin-left: 0px;
            }

            #input_tabla_directos_filter {
                margin-top: -83px !important;
                float: left;
                margin-left: 0px;
                width: 268px !important;
            }
        }

        @media screen and (max-width: 1210px) {
            #infoMensajeroImpackta {
                #margin-left: 539px;
            }

            #div_importar_envios {
                width: 754px;
            }

            #div_recogidas_programadas {
                width: 754px;
            }

            #div_albaranes {
                width: 754px;
            }

            #tabla_albaranes_filter {
                width: 474px;
            }

            #albaranes_filtros_fecha_albaran {
                width: 671px;
                margin-left: 0px !important;
            }

            #div_nuevo_envio {
                width: 754px;
            }

            #nuevo_envio_formulario_click {
                margin-left: 0;
            }

            #albaranes_filtros_fecha_albaran {
                width: 672px;
            }

            #input_tabla_directos_filter {
                margin-top: -127px !important;
                float: left;
                margin-left: 0;
                width: 649px !important;
            }

        }
    </style>
</head>

<body>

    <!--ventana origenes fijo-->
    <!--nuevo origen pop up v2-->
    <div class=" ventana" id="ventana_directoNuevo_origen_fijo" style="width:495px; height:365px; margin-left:-250px; margin-top:-215px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Origen</div>
            <div class="ventana_close" onClick="$('#ventana_directoNuevo_origen_fijo').hide();$('#sombra').hide();"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div style="float:left; width:100%;margin-bottom: 15px;">Aquí es donde iremos a buscar la mercancía</div>
        <div style="float:left;">
            <div id="nuevo_origen_fijo" style="float:left; width:300px; height:380px; position:absolute; background:#FFF; display:none"></div>
            <div id="nuevo_envio_direcciones_origen_fijo" placeholder="Dirección de origen" style="float:left; width:100%; height:255px; overflow:auto;">

                <input type="text" id="editar_remitente_remitente_d_fijo" class="input_buscar" placeholder="Remitente" style="width:calc(100% - 25px); float:left;" onkeyup="if (event.keyCode == 13) {
                    seleccionar_origen_intro(this.value, 'listado_buscar_direccionesDeOrigen_d_fijo');
                } else {
                    buscar_origen_nuevo_envio(this.value, 'listado_buscar_direccionesDeOrigen_d_fijo')
                }" />
                <div id="listado_buscar_direccionesDeOrigen_d_fijo" class="listado_busquedas" style="float:left; width: 749px; margin-top: 30px; max-height:310px; overflow:auto;"></div>
                <!--                                                <input class="input" type="text" name="editar_remitente_remitente" id="editar_remitente_remitente" placeholder="Remitente" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('editar_remitente_cp').focus();
                                    }" />-->

                <input class="input_buscar" type="text" name="editar_remitente_cp_d_fijo" id="editar_remitente_cp_d_fijo" placeholder="Código Postal" style="width:calc(30% - 25px); float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                    seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen_d_fijo')
                                }" onKeyUp="if (event.keyCode == 8) {
                                document.getElementById('editar_remitente_poblacion_d_fijo').value = '';
                                buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen_d_fijo');
                            } else if (event.keyCode == 13) {
                            seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen_d_fijo')
                        } else {
                        buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen_d_fijo')
                    }" onBlur="if (document.getElementById('editar_remitente_cp_d').value == '') {
                    document.getElementById('editar_remitente_poblacion_d_fijo').value = '';
                }" />
                <input class="input" type="text" name="editar_remitente_poblacion_d_fijo" id="editar_remitente_poblacion_d_fijo" placeholder="Población" style="width:calc(70% - 65px); float:left; margin-left:20px; margin-top:20px;" readonly="readonly" />
                <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_origen_d_fijo')"><img src="img/listado.png" width="15" height="13" /></div>
                <div id="listado_buscar_codigo_postal_origen_d_fijo" class="listado_busquedas" style="float:left; width: 726px; margin-top: 80px; overflow:auto; max-height:208"></div>
                <!--<div id="editar_remitente_direccion_dd"></div>-->
                <input class="input" type="text" name="editar_remitente_direccion_d_fijo" id="editar_remitente_direccion_d_fijo" placeholder="Dirección" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                document.getElementById('editar_remitente_telefono_d_fijo').focus();
            }" />

                <div>
                    <!--                <input class="input" type="text" name="editar_remitente_pais" id="editar_remitente_pais" readonly="readonly" placeholder="Pais" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                                    document.getElementById('editar_remitente_telefono').focus();
                                                }"/>
                                                <div id="selectorPaiseseditar_remitente_pais"></div>-->
                </div>

                <input class="input" type="text" name="editar_remitente_telefono_d_fijo" id="editar_remitente_telefono_d_fijo" placeholder="Teléfono" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('editar_remitente_email_d_fijo').focus();
                                        }" />



                <input class="input" type="text" name="editar_remitente_email_d_fijo" id="editar_remitente_email_d_fijo" placeholder="Email" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('boton_nuevo_envio_siguiente_origen_s_fijo').focus();
                                    }" />

            </div>
            <!--<div id="nuevo_directo_nuevo_origen" style="float:left; cursor: pointer;color:#1ac1f0;"><img src="img/nuevo_2.png" /> <a style="vertical-align: super;text-decoration: underline;">Otra dirección de origen</a></div>-->

            <button id="boton_nuevo_envio_siguiente_origen_s_fijo" class="boton" style="float:right;margin-right:1px;margin-left: 20px;" onClick="ponOrigenEscrito_fijo(); $('#sombra').hide();">Aceptar</button>
            <button class="boton" style="float:right; margin-top:  margin-right:1px;" onClick="$('#ventana_directoNuevo_origen_fijo').hide();$('#sombra').hide();">Cancelar</button>

        </div>
    </div>

    <!--ventana contrata-->

    <div class="ventana" id="contrata" style="width:725px; height:580px; margin-left:-325px; margin-top:-250px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Nuevo servicio fijo</div>
            <div class="ventana_close" onClick="$('#contrata').fadeOut(300);$('#sombra').fadeOut(300);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div>
            <img src="img/directos-offline.png" />
        </div>
    </div>
    <!--ventana de presuspuesto-->
    <div class="ventana" id="ventanaPresupuesto" style="width:725px; height:525px; margin-left:-325px; margin-top:-250px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Resumen detallado</div>
            <div class="ventana_close" onClick="$('#ventanaPresupuesto').fadeOut(300);$('#sombra').fadeOut(300);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="ventanaPresupuesto_detalle"></div>
        <div id="confirmacion_presupuesto_detalle" style="width: 100%;float: left;font-size: 32px;text-align: center;font-weight: 900;color: #2abff3;">¿Confirmas que deseas aceptar el servicio?</div>
        <!--            <div style="width: 75%;float: left;"><button id="boton_aceptar_presupuesto" class="boton" style="float:right; margin-top: 20px; margin-right:1px; margin-left:20px;" onClick="$('#ventanaPresupuesto').fadeOut(300);$('#sombra').fadeOut(300);grabarNuevoDirecto();">Aceptar presupuesto</button>
                            <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="$('#ventanaPresupuesto').fadeOut(300);$('#sombra').fadeOut(300);">Cancelar</button></div>
                        <div style="float: left;width: 100%;font-size: 12px;color: #29C1F0;text-align: right;margin-top: 8px;">
                            La ruta puede incluir peajes, pendientes de añadir al precio. Precio variable pendiente de kilometraje y tiempo de espera.IVA no incluido.
                        </div>-->
    </div>

    <!--Nueva ventana de aceptacion de presupuesto-->
    <div class="ventana" id="ventanaPresupuestoNew" style="width:725px; height:525px; margin-left:-325px; margin-top:-250px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Resumen detallado</div>
            <div class="ventana_close" onClick="$('#ventanaPresupuestoNew').fadeOut(300);$('#sombra').fadeOut(300);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div id="ventanaPresupuestoParadas" style="height: 210px;overflow: auto;width: 80%;float: left;"></div>
        <!--<div id="ventanaPresupuesto_detalleNew"></div>-->
        <div id="divResumenDatos" style="float: left; width: 20%; height: 60px; background-color: #f0f0f1;">
            <div style="width: 100%; float: left;">
                <img src="img/resumen_peso.png" height="25px" style="float: left;padding-left: 15px;padding-right: 10px;" />
                <span style="float: left;margin-top: 5px;font-weight: 900;margin-bottom: 10px;">Distancia</span>
                <span id="divResumenDatosKM" style="width: 100%;float: left;text-align: center">27.4 km</span>
            </div>
            <div style="width: 100%; float: left;margin-top: 8px;">
                <img src="img/hora.png" height="25px" style="float: left; padding-left: 15px;padding-right: 10px;" />
                <span style="float: left;margin-top: 5px;font-weight: 900;margin-bottom: 10px;">Tiempo</span>
                <span id="divResumenDatosTIEMPO" style="width: 100%;float: left;text-align: center">27.4 km</span>
            </div>
            <div style="width: 100%; float: left;margin-top: 8px;">
                <img src="img/paradas.png" height="25px" style="float: left;padding-left: 15px;padding-right: 10px;" />
                <span style="float: left;margin-top: 5px;font-weight: 900;margin-bottom: 10px;">Paradas</span>
                <span id="divResumenDatosPARADAS" style="width: 100%;float: left;text-align: center">27.4 km</span>
            </div>
            <div style="width: 100%; float: left;margin-top: 8px;">
                <img src="img/precio.png" height="25px" style="float: left;padding-left: 15px;padding-right: 10px;" />
                <span style="float: left;margin-top: 5px;font-weight: 900;margin-bottom: 10px;">Precio</span>
                <span id="divResumenDatosPRECIO" style="width: 100%;float: left;text-align: center">27.4 km</span>
            </div>
        </div>
        <div id="ventanaPresupuesto_detalleNew"></div>
        <!--<div id="confirmacion_presupuesto_detalleNew" style="width: 100%;float: left;font-size: 32px;text-align: center;font-weight: 900;color: #2abff3;">¿Confirmas que deseas aceptar el servicio?</div>-->
        <div style="width: 75%;float: left;"><button id="boton_aceptar_presupuesto" class="boton" style="float:right; margin-top: 20px; margin-right:1px; margin-left:20px;" onClick="$('#ventanaPresupuesto').fadeOut(300);$('#sombra').fadeOut(300);grabarNuevoDirecto();">Aceptar presupuesto</button>
            <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="$('#ventanaPresupuestoNew').fadeOut(300);$('#sombra').fadeOut(300);">Cancelar</button>
        </div>
        <div style="float: left;width: 100%;font-size: 12px;color: #29C1F0;text-align: right;margin-top: 8px;">
            La ruta puede incluir peajes, pendientes de añadir al precio. Precio variable pendiente de kilometraje y tiempo de espera.IVA no incluido.
        </div>
    </div>


    <!-- NUEVA DIRECCION DESTINO EDICION DIRECTO -->
    <div class="ventana" id="ventana_nuevo_destino_directoEdicion" style="width:650px; height:515px; margin-left:-325px; margin-top:-250px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Nuevo destino</div>
            <div class="ventana_close" onClick="$('#ventana_nuevo_destino_directoEdicion').fadeOut(300);
                                $('#ventana_edicion_directo').delay(300);
                                $('#ventana_edicion_directo').fadeIn(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <input class="input" type="text" name="nuevo_destino_directoEdicion_codigo" id="nuevo_destino_directoEdicion_codigo" placeholder="Cód. destino" style="width:110px; float:left;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('nuevo_destino_directoEdicion_destinatario').focus();
                        }" />
        <input class="input" type="text" name="nuevo_destino_directoEdicion_destinatario" id="nuevo_destino_directoEdicion_destinatario" placeholder="Destinatario" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                        document.getElementById('nuevo_destino_directoEdicion_contacto').focus();
                    }" />

        <input class="input" type="text" name="nuevo_destino_directoEdicion_contacto" id="nuevo_destino_directoEdicion_contacto" placeholder="Persona de contacto" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                    document.getElementById('nuevo_destino_directoEdicion_pais').focus();
                }" />

        <div>
            <!--                <input class="input" type="text" name="nuevo_destino_directoEdicion_pais" id="nuevo_destino_directoEdicion_pais" placeholder="Pais"  style="width:95.7%; float:left; margin-top:20px;"/>
                                <div id="selectorPaisesnuevo_destino_directoEdicion_pais"></div>-->
            <select class="input" type="text" name="nuevo_destino_directoEdicion_pais" id="nuevo_destino_directoEdicion_pais" placeholder="Pais" style="width:131px; float:left; margin-top:20px;padding: 5px;background: #f1f1f1;color: #7A0100;">
                <option value="ESPAÑA">ESPAÑA</option>
                <option value="PORTUGAL">PORTUGAL</option>
                <option value="ANDORRA">ANDORRA</option>
            </select>

        </div>

        <input class="input_buscar" type="text" name="nuevo_destino_directoEdicion_cp" id="nuevo_destino_directoEdicion_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;margin-left:20px;" onKeyDown="if (event.keyCode == 9) {
                            seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_destino_edicion')
                        }" onKeyUp="if (event.keyCode == 8) {
                        document.getElementById('nuevo_destino_directoEdicion_poblacion').value = '';
                        buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_destino_edicion');
                    } else if (event.keyCode == 13) {
                    seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_destino_edicion')

                } else {
                buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_destino_edicion')
            }" onBlur="if (document.getElementById('nuevo_destino_directoEdicion_cp').value == '') {
            document.getElementById('nuevo_destino_directoEdicion_poblacion').value = '';
        }" />
        <input class="input" type="text" name="nuevo_destino_directoEdicion_poblacion" id="nuevo_destino_directoEdicion_poblacion" placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" onKeyUp="if (event.keyCode == 13) {
        document.getElementById('nuevo_destino_directoEdicion_direccion').focus();
    }" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_destino')"><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_destino_edicion" class="listado_busquedas" style="float:left; width: 467px; margin-top: 121px; overflow:auto; max-height:270px;margin-left: 151px;"></div>

        <input class="input" type="text" name="nuevo_destino_directoEdicion_direccion" id="nuevo_destino_directoEdicion_direccion" placeholder="Dirección" style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('nuevo_destino_directoEdicion_telefono').focus();
}" />

        <input class="input" type="text" name="nuevo_destino_directoEdicion_telefono" id="nuevo_destino_directoEdicion_telefono" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('nuevo_destino_directoEdicion_movil').focus();
}" />
        <input class="input" type="text" name="nuevo_destino_directoEdicion_movil" id="nuevo_destino_directoEdicion_movil" placeholder="Móvil" style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('nuevo_destino_directoEdicion_email').focus();
}" />

        <input class="input" type="text" name="nuevo_destino_directoEdicion_email" id="nuevo_destino_directoEdicion_email" placeholder="Email" style="width:324px; float:left; margin-top:20px;margin-left: 20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('nuevo_destino_directoEdicion_observaciones').focus();
}" />

        <input class="input" type="text" name="nuevo_destino_directoEdicion_observaciones" id="nuevo_destino_directoEdicion_observaciones" placeholder="Observaciones" style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('nuevo_destino_directoEdicion_numero_bultos').focus();
}" />
        <div class="subrayado_titulo" style="margin-top:20px;"></div>

        <div style="float:left; width:100%">
            <span style="float: left;margin-top: 7px;margin-right: 10px;">Número de bultos</span><input class="input" type="number" name="nuevo_destino_directoEdicion_numero_bultos" id="nuevo_destino_directoEdicion_numero_bultos" placeholder="Número de bultos" style="width:125px; float:left;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('nuevo_destino_directoEdicion_descripcion_mercancia').focus();
}" />
            <textarea rows="2" class="input" type="text" name="nuevo_destino_directoEdicion_descripcion_mercancia" id="nuevo_destino_directoEdicion_descripcion_mercancia" placeholder="Descripción de la mercancía, tamaño, peso, etc..." style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('boton_nueva_direccion_destinoEdicion').focus();
}"></textarea>
        </div>
        <div style="float:left; width:100%; display:none">
            <div style="float:left; margin-top:20px"><input type="checkbox" name="nuevo_destino_directoEdicion_aviso_email" id="nuevo_destino_directoEdicion_aviso_email" /><label class="label" style="width:75px;" for="nuevo_destino_directoEdicion_aviso_email">Follow Up</label></div>
            <div style="float:left; margin-top:20px; margin-left:100px;"><input type="checkbox" name="nuevo_destino_directoEdicion_aviso_sms" id="nuevo_destino_directoEdicion_aviso_sms" /><label class="label" style="width:65px;" for="nuevo_destino_directoEdicion_aviso_sms">Aviso SMS</label></div>
        </div>


        <div style="float:left; margin-top:20px; width:100%" class="invisible"><input type="checkbox" name="nuevo_destino_directoEdicion_guardar" id="nuevo_destino_directoEdicion_guardar" /><label class="label" style="width:165px;position: relative;top: 68px;" for="nuevo_destino_directoEdicion_guardar">Guardar en mis contactos</label></div>


        <button id="boton_nueva_direccion_destinoEdicion" class="boton" style="float:right; margin-top: 65px; margin-right:1px; margin-left:20px;" onClick="nueva_direccion_destinoEdicion(document.getElementById('nuevo_destino_directoEdicion_codigo').value, document.getElementById('nuevo_destino_directoEdicion_destinatario').value, document.getElementById('nuevo_destino_directoEdicion_cp').value, document.getElementById('nuevo_destino_directoEdicion_poblacion').value, document.getElementById('nuevo_destino_directoEdicion_direccion').value, document.getElementById('nuevo_destino_directoEdicion_telefono').value, document.getElementById('nuevo_destino_directoEdicion_movil').value, document.getElementById('nuevo_destino_directoEdicion_email').value, document.getElementById('nuevo_destino_directoEdicion_observaciones').value, document.getElementById('nuevo_destino_directoEdicion_aviso_email').checked, document.getElementById('nuevo_destino_directoEdicion_aviso_sms').checked, document.getElementById('nuevo_destino_directoEdicion_guardar').checked, 'listado_buscar_destinatario', $('#nuevo_destino_directoEdicion_contacto').val(), $('#nuevo_destino_directoEdicion_pais').val(), $('#nuevo_destino_directoEdicion_numero_bultos').val(), $('#nuevo_destino_directoEdicion_descripcion_mercancia').val());">Aceptar</button>
        <button class="boton" style="float:right; margin-top: 65px; margin-right:1px;" onClick="$('#ventana_nuevo_destino_directoEdicion').fadeOut(300);
$('#ventana_edicion_directo').delay(300);
$('#ventana_edicion_directo').fadeIn(100);">Cancelar</button>
    </div>



    <!-- EDITAR DIRECTO ORIGEN  -->
    <div class=" ventana" id="ventana_directoEditar_remitente" style="width:495px; height:365px; margin-left:-250px; margin-top:-215px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Editar Origen</div>
            <div class="ventana_close" onClick="$('#ventana_directoEditar_remitente').fadeOut(300);
        $('#ventana_edicion_directo').delay(300);
        if ($('#ventana_directoEditar_remitente').attr('ver') == 'false') {
        $('#sombra').hide();
    } else {
    $('#ventana_edicion_directo').fadeIn(100);
}
"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div style="float:left; width:100%;">Aquí es donde iremos a buscar la mercancía</div>

        <input class="input" type="text" name="directoEditar_remitente_remitente" id="directoEditar_remitente_remitente" placeholder="Remitente" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('directoEditar_remitente_cp').focus();
}" />

        <input class="input_buscar" type="text" name="directoEditar_remitente_cp" id="directoEditar_remitente_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen_edicionDirecto')
}" onKeyUp="if (event.keyCode == 8) {
document.getElementById('directoEditar_remitente_poblacion').value = '';
buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen_edicionDirecto');
} else if (event.keyCode == 13) {
seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen_edicionDirecto')
} else {
buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen_edicionDirecto')
}" onBlur="if (document.getElementById('directoEditar_remitente_cp').value == '') {
document.getElementById('directoEditar_remitente_poblacion').value = '';
}" />
        <input class="input" type="text" name="directoEditar_remitente_poblacion" id="directoEditar_remitente_poblacion" placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_origen')"><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_origen_edicionDirecto" class="listado_busquedas" style="float:left; width: 467px; margin-top: 157px; overflow:auto; max-height:208"></div>

        <input class="input" type="text" name="directoEditar_remitente_direccion" id="directoEditar_remitente_direccion" placeholder="Dirección" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('directoEditar_remitente_telefono').focus();
}" />

        <div>

        </div>

        <input class="input" type="text" name="directoEditar_remitente_telefono" id="directoEditar_remitente_telefono" placeholder="Teléfono" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('directoEditar_remitente_email').focus();
}" />



        <input class="input" type="text" name="directoEditar_remitente_email" id="directoEditar_remitente_email" placeholder="Email" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('boton_directoEditar_remitente').focus();
}" />



        <button id="boton_directoEditar_remitente" class="boton" style="float:right; margin-top: 20px; margin-right:1px; margin-left:20px;" onClick="directoEditar_remitente(document.getElementById('directoEditar_remitente_remitente').value, document.getElementById('directoEditar_remitente_cp').value, document.getElementById('directoEditar_remitente_poblacion').value, document.getElementById('directoEditar_remitente_direccion').value, document.getElementById('directoEditar_remitente_telefono').value, document.getElementById('directoEditar_remitente_email').value, $('#directoEditar_remitente_pais').val());">Aceptar</button>
        <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="$('#ventana_directoEditar_remitente').fadeOut(300);
$('#ventana_edicion_directo').delay(300);
if ($('#ventana_directoEditar_remitente').attr('ver') == 'false') {
$('#sombra').hide();
} else {
$('#ventana_edicion_directo').fadeIn(100);
}">Cancelar</button>
    </div>

    <!--nuevo origen pop up v2-->
    <div class=" ventana" id="ventana_directoNuevo_origen" style="width:495px; margin-left:-250px; margin-top:-345px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Origen</div>
            <div class="ventana_close" onClick="$('#ventana_directoNuevo_origen').hide();$('#sombra').hide();"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div style="float:left; width:100%;margin-bottom: 15px;">Aquí es donde iremos a buscar la mercancía</div>
        <div style="float:left;width:100%;">
            <div id="nuevo_origen" style="float:left; width:300px; height:380px; position:absolute; background:#FFF; display:none"></div>
            <div id="nuevo_envio_direcciones_origen" placeholder="Dirección de origen" style="float:left; width:100%;">

                <input type="text" id="editar_remitente_remitente_d" class="input_buscar" placeholder="Remitente" style="width:calc(100% - 25px); float:left;" onkeyup="if (event.keyCode == 13) {
                seleccionar_origen_intro(this.value, 'listado_buscar_direccionesDeOrigen_d');
            } else {
                buscar_origen_nuevo_envio(this.value, 'listado_buscar_direccionesDeOrigen_d')
            }" />
                <div id="listado_buscar_direccionesDeOrigen_d" class="listado_busquedas" style="float:left; width: 749px; margin-top: 30px; max-height:310px; overflow:auto;"></div>
                <!--                                                <input class="input" type="text" name="editar_remitente_remitente" id="editar_remitente_remitente" placeholder="Remitente" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('editar_remitente_cp').focus();
                                    }" />-->

                <input class="input_buscar" type="text" name="editar_remitente_cp_d" id="editar_remitente_cp_d" placeholder="Código Postal" style="width:calc(30% - 25px); float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                    seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen_d')
                                }" onKeyUp="if (event.keyCode == 8) {
                                document.getElementById('editar_remitente_poblacion_d').value = '';
                                buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen_d');
                            } else if (event.keyCode == 13) {
                            seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen_d')
                        } else {
                        buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen_d')
                    }" onBlur="if (document.getElementById('editar_remitente_cp_d').value == '') {
                    document.getElementById('editar_remitente_poblacion_d').value = '';
                }" />
                <input class="input" type="text" name="editar_remitente_poblacion_d" id="editar_remitente_poblacion_d" placeholder="Población" style="width:calc(70% - 65px); float:left; margin-left:20px; margin-top:20px;" readonly="readonly" />
                <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_origen_d')"><img src="img/listado.png" width="15" height="13" /></div>
                <div id="listado_buscar_codigo_postal_origen_d" class="listado_busquedas" style="float:left; width: 726px; margin-top: 80px; overflow:auto; max-height:208"></div>
                <!--<div id="editar_remitente_direccion_dd"></div>-->
                <input class="input" type="text" name="editar_remitente_direccion_d" id="editar_remitente_direccion_d" placeholder="Dirección" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                document.getElementById('editar_remitente_telefono_d').focus();
            }" />

                <div>
                    <!--                <input class="input" type="text" name="editar_remitente_pais" id="editar_remitente_pais" readonly="readonly" placeholder="Pais" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                                    document.getElementById('editar_remitente_telefono').focus();
                                                }"/>
                                                <div id="selectorPaiseseditar_remitente_pais"></div>-->
                </div>

                <input class="input" type="text" name="editar_remitente_telefono_d" id="editar_remitente_telefono_d" placeholder="Teléfono" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('editar_remitente_email_d').focus();
                                        }" />



                <input class="input" type="text" name="editar_remitente_email_d" id="editar_remitente_email_d" placeholder="Email" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('numeroBultosPaquete_d').focus();
                                    }" />
                <!-- IGDI-113 DIRECTOS -->
                <div style="width: 100%; float: left;">
                    <input class="input solo_numeros" type="text" name="numeroBultosPaquete_d" id="numeroBultosPaquete_d" placeholder="Nº Bultos" style="width:calc(33% - 40px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('pesoPaquetes_d').focus();}" />
                    <input class="input solo_numeros" type="text" name="pesoPaquetes_d" id="pesoPaquetes_d" placeholder="Peso total bultos (Kg)" style="width:calc(33% - 40px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('numeroBultosPalet_d').focus();}" />
                </div>

                <div style="float: left; width: 100%;">
                    <div style="width: 145px; float: left;">
                        <input class="input solo_numeros" type="text" name="numeroBultosPalet_d" id="numeroBultosPalet_d" placeholder="Nº Palets" style="width:calc(100% - 22px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('pesoPalets_d1').focus();}" />
                        <div style="float:left; width: 100%; margin-top: 10px;">
                            <input type="checkbox" name="todosPaletsIguales" id="todosPaletsIguales" />
                            <label class="label" style="width: 100%;display: none" for="todosPaletsIguales">Todos los palés son iguales</label>
                        </div>

                    </div>

                    <div style="width: 330px; float: left; margin-left: 20px;">
                        <div style="width: 100%; float: left;max-height: 150px;overflow-y: auto;" id="contenidoPalets_d">
                            <input class="input solo_numeros" max="1" type="text" name="pesoPalets_d" n="1" id="pesoPalets_d1" placeholder="Peso palet 1 (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('altoPalets_d1').focus();}" />
                            <input class="input solo_numeros" type="text" name="altoPalets_d" n="1" id="altoPalets_d1" placeholder="Alto palet 1 (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('observacionesOrigen').focus();}" />
                        </div>
                    </div>


                </div>


                <div style="float:left; margin-top:30px;"><input type="checkbox" name="solicitaEmbalaje" id="solicitaEmbalaje" /><label class="label" style="width:auto;position: relative;margin-right: 15px" for="solicitaEmbalaje">Solicito embalaje</label></div>
                <div style="float:left; margin-top:30px;"><input type="checkbox" name="solicitaPaletizacion" id="solicitaPaletizacion" /><label class="label" style="width:auto;position: relative;margin-right: 15px" for="solicitaPaletizacion">Solicito paletización</label></div>
                <div style="float:left; margin-top:30px;"><input type="checkbox" name="solicitaAyudante" id="solicitaAyudante" />
                    <label class="label" style="width:auto;position: relative;margin-right: 15px" for="solicitaAyudante">Solicito ayudante</label>
                    <div style="float:right;margin-top: -3px;margin-left: -5px;margin-bottom: -7px;">
                        <div onMouseMove="mostrar_title('Si solicitas ayudante estará presente en todo el servicio', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; cursor:pointer;"><img id="ayuda_nueva_direccion_i" src="img/info.png" width="20" height="20" /></div>
                    </div>
                </div>
                <div style="float:left; margin-top:30px;"><input type="checkbox" name="mediosCarga" id="mediosCarga" />
                    <label class="label" style="width:auto;position: relative;margin-right: 15px;" for="mediosCarga">No dispongo de medios de carga/descarga</label>
                    <div style="float:right;margin-top: -3px;margin-left: -5px;margin-bottom: -7px;">
                        <div onMouseMove="mostrar_title('Marca esta opción si en origen o en alguna parada<br>no dispones de medios de carga/descarga', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; cursor:pointer;"><img id="ayuda_nueva_direccion_i" src="img/info.png" width="20" height="20" /></div>
                    </div>
                </div>
                <textarea rows="3" class="input" type="text" name="observacionesOrigen" id="observacionesOrigen" placeholder="Observaciones de recogida" style="width:calc(100% - 25px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('boton_nuevo_envio_siguiente_origen_s').focus();}"></textarea>
            </div>
            <!--<div id="nuevo_directo_nuevo_origen" style="float:left; cursor: pointer;color:#1ac1f0;"><img src="img/nuevo_2.png" /> <a style="vertical-align: super;text-decoration: underline;">Otra dirección de origen</a></div>-->
            <div style="width: 100%; float: left;margin-top: 20px;">
                <button id="boton_nuevo_envio_siguiente_origen_s" class="boton" style="float:right;margin-right:1px;margin-left: 20px;" onClick="ponOrigenEscrito();">Aceptar</button>
                <button class="boton" style="float:right; margin-top:  margin-right:1px;" onClick="$('#ventana_directoNuevo_origen').hide();$('#sombra').hide();">Cancelar</button>
            </div>

        </div>
    </div>

    <!-- EDITAR PARADA -->
    <div class="ventana" id="ventana_editar_parada_directo" style="width:650px; height:515px; margin-left:-325px; margin-top:-250px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Editar parada</div>
            <div id="cerrarVentana_ventana_editar_parada_directo" class="ventana_close" onClick="$('#ventana_editar_parada_directo').fadeOut(300);
                                $('#ventana_edicion_directo').delay(300);
                                $('#ventana_edicion_directo').fadeIn(100);">
                <img src="img/close.png" width="20" height="20" />
            </div>
        </div>
        <input class="input" type="text" name="editar_parada_directo_codigo" id="editar_parada_directo_codigo" placeholder="Cód. destino" style="width:110px; float:left;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('editar_parada_directo_destinatario').focus();
                        }" />
        <input class="input" type="text" name="editar_parada_directo_destinatario" id="editar_parada_directo_destinatario" placeholder="Destinatario" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                        document.getElementById('editar_parada_directo_contacto').focus();
                    }" />

        <input class="input" type="text" name="editar_parada_directo_contacto" id="editar_parada_directo_contacto" placeholder="Persona de contacto" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                    document.getElementById('editar_parada_directo_pais').focus();
                }" />

        <div>
            <!--                <input class="input" type="text" name="editar_parada_directo_pais" id="editar_parada_directo_pais" placeholder="Pais"  style="width:95.7%; float:left; margin-top:20px;"/>
                                <div id="selectorPaiseseditar_parada_directo_pais"></div>-->
            <select class="input" type="text" name="editar_parada_directo_pais" id="editar_parada_directo_pais" placeholder="Pais" style="width:131px; float:left; margin-top:20px;padding: 5px;background: #f1f1f1;color: #7A0100;">
                <option value="ESPAÑA">ESPAÑA</option>
                <option value="PORTUGAL">PORTUGAL</option>
                <option value="ANDORRA">ANDORRA</option>
            </select>

        </div>

        <input class="input_buscar" type="text" name="editar_parada_directo_cp" id="editar_parada_directo_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;margin-left:20px;" onKeyDown="if (event.keyCode == 9) {
                            seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_editar_directo')
                        }" onKeyUp="if (event.keyCode == 8) {
                        document.getElementById('editar_parada_directo_poblacion').value = '';
                        buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_editar_directo');
                    } else if (event.keyCode == 13) {
                    seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_editar_directo')

                } else {
                buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_editar_directo')
            }" onBlur="if (document.getElementById('editar_parada_directo_cp').value == '') {
            document.getElementById('editar_parada_directo_poblacion').value = '';
        }" />
        <input class="input" type="text" name="editar_parada_directo_poblacion" id="editar_parada_directo_poblacion" placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" onKeyUp="if (event.keyCode == 13) {
        document.getElementById('editar_parada_directo_direccion').focus();
    }" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_origen')"><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_editar_directo" class="listado_busquedas" style="float:left; width: 467px; margin-top: 121px; overflow:auto; max-height:270px;margin-left: 151px;"></div>

        <input class="input" type="text" name="editar_parada_directo_direccion" id="editar_parada_directo_direccion" placeholder="Dirección" style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('editar_parada_directo_telefono').focus();
}" />

        <input class="input" type="text" name="editar_parada_directo_telefono" id="editar_parada_directo_telefono" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_parada_directo_movil').focus();
}" />
        <input class="input" type="text" name="editar_parada_directo_movil" id="editar_parada_directo_movil" placeholder="Móvil" style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_parada_directo_email').focus();
}" />

        <input class="input" type="text" name="editar_parada_directo_email" id="editar_parada_directo_email" placeholder="Email" style="width:324px; float:left; margin-top:20px;margin-left: 20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_parada_directo_observaciones').focus();
}" />

        <input class="input" type="text" name="editar_parada_directo_observaciones" id="editar_parada_directo_observaciones" placeholder="Observaciones" style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_parada_directo_numero_bultos').focus();
}" />
        <div class="subrayado_titulo" style="margin-top:20px;"></div>

        <div style="float:left; width:100%">
            <span style="float: left;margin-top: 7px;margin-right: 10px;">Número de bultos</span><input class="input" type="number" name="editar_parada_directo_numero_bultos" id="editar_parada_directo_numero_bultos" placeholder="Número de bultos" style="width:125px; float:left;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('editar_parada_directo_descripcion_mercancia').focus();
}" />
            <textarea rows="2" class="input" type="text" name="editar_parada_directo_descripcion_mercancia" id="editar_parada_directo_descripcion_mercancia" placeholder="Descripción de la mercancía, tamaño, peso, etc..." style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('boton_editar_parada').focus();
}"></textarea>
        </div>
        <div style="float:left; width:100%; display:none">
            <div style="float:left; margin-top:20px"><input type="checkbox" name="editar_parada_directo_aviso_email" id="editar_parada_directo_aviso_email" /><label class="label" style="width:75px;" for="editar_parada_directo_aviso_email">Follow Up</label></div>
            <div style="float:left; margin-top:20px; margin-left:100px;"><input type="checkbox" name="editar_parada_directo_aviso_sms" id="editar_parada_directo_aviso_sms" /><label class="label" style="width:65px;" for="editar_parada_directo_aviso_sms">Aviso SMS</label></div>
        </div>


        <div style="float:left; margin-top:20px; width:100%" class="invisible"><input type="checkbox" name="editar_parada_directo_guardar" id="editar_parada_directo_guardar" /><label class="label" style="width:165px;position: relative;top: 68px;" for="editar_parada_directo_guardar">Guardar en mis contactos</label></div>


        <button id="boton_editar_parada" class="boton" style="float:right; margin-top: 65px; margin-right:1px; margin-left:20px;" onClick="editar_parada();">Aceptar</button>
        <button id="boton_cancelar_editar_parada" class="boton" style="float:right; margin-top: 65px; margin-right:1px;" onClick="$('#ventana_editar_parada_directo').fadeOut(300);
$('#ventana_edicion_directo').delay(300);
$('#ventana_edicion_directo').fadeIn(100);">Cerrar</button>
    </div>


    <!-- VER PARADA -->
    <div class="ventana" id="ventana_ver_parada_directo" style="width:650px; height:515px; margin-left:-325px; margin-top:-250px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Ver destino</div>
            <div class="ventana_close" onClick="$('#ventana_ver_parada_directo').fadeOut(300);
        $('#ventana_edicion_directo').delay(300);
        $('#ventana_edicion_directo').fadeIn(100);">
                <img src="img/close.png" width="20" height="20" />
            </div>
        </div>
        <input class="input" type="text" name="ver_parada_directo_codigo" id="ver_parada_directo_codigo" placeholder="Cód. destino" style="width:110px; float:left;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('ver_parada_directo_destinatario').focus();
}" />
        <input class="input" type="text" name="ver_parada_directo_destinatario" id="ver_parada_directo_destinatario" placeholder="Destinatario" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('ver_parada_directo_contacto').focus();
}" />

        <input class="input" type="text" name="ver_parada_directo_contacto" id="ver_parada_directo_contacto" placeholder="Persona de contacto" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('ver_parada_directo_pais').focus();
}" />

        <div>
            <!--                <input class="input" type="text" name="ver_parada_directo_pais" id="ver_parada_directo_pais" placeholder="Pais"  style="width:95.7%; float:left; margin-top:20px;"/>
                                <div id="selectorPaisesver_parada_directo_pais"></div>-->
            <select class="input" type="text" name="ver_parada_directo_pais" id="ver_parada_directo_pais" placeholder="Pais" style="width:131px; float:left; margin-top:20px;padding: 5px;background: #f1f1f1;color: #7A0100;">
                <option value="ESPAÑA">ESPAÑA</option>
                <option value="PORTUGAL">PORTUGAL</option>
                <option value="ANDORRA">ANDORRA</option>
            </select>

        </div>

        <input class="input_buscar" type="text" name="ver_parada_directo_cp" id="ver_parada_directo_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;margin-left:20px;" onKeyDown="if (event.keyCode == 9) {
                            seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_destino_1')
                        }" onKeyUp="if (event.keyCode == 8) {
                        document.getElementById('ver_parada_directo_poblacion').value = '';
                        buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_destino_1');
                    } else if (event.keyCode == 13) {
                    seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_destino_1')

                } else {
                buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_destino_1')
            }" onBlur="if (document.getElementById('ver_parada_directo_cp').value == '') {
            document.getElementById('ver_parada_directo_poblacion').value = '';
        }" />
        <input class="input" type="text" name="ver_parada_directo_poblacion" id="ver_parada_directo_poblacion" placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" onKeyUp="if (event.keyCode == 13) {
        document.getElementById('ver_parada_directo_direccion').focus();
    }" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick=""><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_destino_1" class="listado_busquedas" style="float:left; width: 467px; margin-top: 121px; overflow:auto; max-height:270px;margin-left: 151px;"></div>

        <input class="input" type="text" name="ver_parada_directo_direccion" id="ver_parada_directo_direccion" placeholder="Dirección" style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('ver_parada_directo_telefono').focus();
}" />

        <input class="input" type="text" name="ver_parada_directo_telefono" id="ver_parada_directo_telefono" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('ver_parada_directo_movil').focus();
}" />
        <input class="input" type="text" name="ver_parada_directo_movil" id="ver_parada_directo_movil" placeholder="Móvil" style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('ver_parada_directo_email').focus();
}" />

        <input class="input" type="text" name="ver_parada_directo_email" id="ver_parada_directo_email" placeholder="Email" style="width:324px; float:left; margin-top:20px;margin-left: 20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('ver_parada_directo_observaciones').focus();
}" />

        <input class="input" type="text" name="ver_parada_directo_observaciones" id="ver_parada_directo_observaciones" placeholder="Observaciones" style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('ver_parada_directo_numero_bultos').focus();
}" />
        <div class="subrayado_titulo" style="margin-top:20px;"></div>

        <div style="float:left; width:100%">
            <span style="float: left;margin-top: 7px;margin-right: 10px;">Número de bultos</span><input class="input" type="number" name="ver_parada_directo_numero_bultos" id="ver_parada_directo_numero_bultos" placeholder="Número de bultos" style="width:125px; float:left;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('ver_parada_directo_descripcion_mercancia').focus();
}" />
            <textarea rows="2" class="input" type="text" name="ver_parada_directo_descripcion_mercancia" id="ver_parada_directo_descripcion_mercancia" placeholder="Descripción de la mercancía, tamaño, peso, etc..." style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('boton_nueva_direccion_destino').focus();
}"></textarea>
        </div>
        <div style="float:left; width:100%; display:none">
            <div style="float:left; margin-top:20px"><input type="checkbox" name="ver_parada_directo_aviso_email" id="ver_parada_directo_aviso_email" /><label class="label" style="width:75px;" for="ver_parada_directo_aviso_email">Follow Up</label></div>
            <div style="float:left; margin-top:20px; margin-left:100px;"><input type="checkbox" name="ver_parada_directo_aviso_sms" id="ver_parada_directo_aviso_sms" /><label class="label" style="width:65px;" for="ver_parada_directo_aviso_sms">Aviso SMS</label></div>
        </div>


        <div style="float:left; margin-top:20px; width:100%"><input type="checkbox" name="ver_parada_directo_guardar" id="ver_parada_directo_guardar" /><label class="label" style="width:165px;position: relative;top: 68px;" for="ver_parada_directo_guardar">Guardar en mis contactos</label></div>


        <!-- <button id="boton_nueva_direccion_destino" class="boton" style="float:right; margin-top: 30px; margin-right:1px; margin-left:20px;" onClick="nueva_direccion_destino(document.getElementById('ver_parada_directo_codigo').value, document.getElementById('ver_parada_directo_destinatario').value, document.getElementById('ver_parada_directo_cp').value, document.getElementById('ver_parada_directo_poblacion').value, document.getElementById('ver_parada_directo_direccion').value, document.getElementById('ver_parada_directo_telefono').value, document.getElementById('ver_parada_directo_movil').value, document.getElementById('ver_parada_directo_email').value, document.getElementById('ver_parada_directo_observaciones').value, document.getElementById('ver_parada_directo_aviso_email').checked, document.getElementById('ver_parada_directo_aviso_sms').checked, document.getElementById('ver_parada_directo_guardar').checked, 'listado_buscar_destinatario', $('#ver_parada_directo_contacto').val(), $('#ver_parada_directo_pais').val(),$('#ver_parada_directo_numero_bultos').val(),$('#ver_parada_directo_descripcion_mercancia').val());">Aceptar</button> -->
        <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_ver_parada_directo').fadeOut(300);
$('#ventana_edicion_directo').delay(300);
$('#ventana_edicion_directo').fadeIn(100);">Cerrar</button>
    </div>

    <!-- EDICION DIRECTO -->
    <div class="ventana" id="ventana_edicion_directo" style="width:750px; height:655px; margin-left:-375px; margin-top:-325px; padding:25px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Edición Directo</div>
            <div class="ventana_close">
                <!-- <div id="estadoGeneralDirecto" style="cursor: default;height: 25px;width: 125px;float: left;margin-right: 25px;font-weight: 900;padding-top: 8px;text-align: center;margin-top: -7px;user-select: none;"></div> -->
                <img src="img/close.png" width="20" height="20" onClick="$('#ventana_edicion_directo').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);" />
            </div>
        </div>
        <div style="float:left; width:100%;margin-top: 15px;">
            <div style="float:left; width:100%;font-weight: 900;margin-bottom: 10px;">
                Fecha y hora
            </div>
            <div id="ventana_edicion_directoFechaHoraEdicion" style="float:left; width:100%;">

            </div>
        </div>
        <div style="margin-top:20px;" class="subrayado_titulo"></div>

        <div style="float:left; width:100%;margin-top: 5px;">
            <div style="float:left; width:100%;font-weight: 900;margin-bottom: 10px;">
                Origen
            </div>
            <div id="ventana_edicion_directoDireccionOrigen" style="float:left; width:90%;">
                Oficina Badalona|Plaça del vapor 1C,08912, Badalona
            </div>
            <div id="icono_ventana_edicion_directoDireccionOrigen" style="float:left; width:5%;margin-left: 10px;cursor:pointer" onclick="editar_origenDirecto()">
                <img src="img/editar2.png" />
            </div>
        </div>
        <div style="margin-top:20px;" class="subrayado_titulo"></div>

        <div style="float:left; width:100%;margin-top: 5px;">
            <div style="float:left; width:100%;font-weight: 900;">
                Paradas
            </div>
            <div id="ventana_edicion_directoParadasDetalle" style="float:left; width:100%;height: 205px;overflow-y: auto;">

            </div>
            <div id="agregar_parada_directoEdicion" style="float:left;color:#29C1F0;margin-top: 5px;cursor:pointer" onclick="agregarParadaEdicionDirecto()">
                <img src="img/nuevo_2.png" style="float: left;margin-right: 5px;" />
                <div style="float:left;">Agregar destino </div>
            </div>
            <div style="margin-top:20px;" class="subrayado_titulo"></div>

        </div>
        <div style="float:left; width:100%;margin-top: 5px;">
            <div style="float:left; width:100%;font-weight: 900;">
                Servicio
            </div>
            <div id="ventana_edicion_directoDetalle" style="float:left; width:100%;margin-top: 10px;margin-bottom: 10px;">
                <select class="input" style="padding: 5px;background: #f1f1f1;;" id="serviciosEdicionDirecto">
                </select>
            </div>

        </div>
        <div style="float: left;width: 100%;">
            <div style="width: 50%;float:left;">
                <!-- <button id="boton_ventana_edicion_cerrar" class="boton" style="float:left; margin-top: 20px; margin-right:1px;" onClick="$('#ventana_edicion_directo').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);">Cerrar</button> -->
                <!-- <button id="boton_ventana_edicion_cerrar" class="boton" style="float:left; margin-top: 20px; margin-right:1px; margin-left:20px;" onClick="$('#ventana_edicion_directo').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);">Guardar</button> -->
            </div>
            <div style="float: right;width: 50%;">
                <div id="ventana_edicion_directoPrecio" style="float: left;width: 100%;color: #29C1F0; font-size: 44px;text-align: right;margin-left: -20px;">
                    24.50€
                </div>

            </div>
            <div style="float: left;width: 100%;font-size: 12px;color: #29C1F0;text-align: right;margin-top: -5px;">
                La ruta puede incluir peajes, pendientes de añadir al precio. Precio variable pendiente de kilometraje y tiempo de espera.IVA no incluido.
            </div>
        </div>
    </div>

    <!-- MOVILIDAD DIRECTO -->
    <div class="ventana" id="ventana_movilidad_directo" style="position: fixed;top: 0;left: 0;width:90vw; height:82vh; margin-left:4vw; margin-top:130px; padding:15px;z-index: 6;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Movilidad Directo</div>
            <div class="ventana_close">
                <img src="img/close.png" width="20" height="20" onClick="$('#ventana_movilidad_directo').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);" />
            </div>
        </div>
        <div id="divMensajeroAsignadoDirecto" style="width: 265px;background-color: white;height: 135px;position: absolute;top: 66px;z-index: 1;left: 25px;border-radius: 10px;-webkit-box-shadow: 10px 10px 5px 0px rgba(0,0,0,0.75);-moz-box-shadow: 10px 10px 5px 0px rgba(0,0,0,0.75);box-shadow: 10px 10px 5px 0px rgba(0,0,0,0.75);">
            <div style="width: 100%;font-weight: 900;text-align: center;margin-top: 10px;">
                Mensajero asignado
            </div>
        </div>
        <div id="mapaMovilidad" style="width: 100%; float: left; height: 95%;overflow:hidden;"></div>
        <!--<button id="verRutaDiv">Ver Ruta</button>-->
        <!--<div id='verRutaDiv' style=";color: #fff;position: relative;border-radius: 0.5em;border-bottom: 2px #222 solid;cursor: pointer;height: 24px;width: 24px;top: 5px;z-index: 1;background-image: url(img/resize.png);background-size: 24px;background-repeat: no-repeat;background-color: #fff;"> </div>-->

    </div>

    <!-- SEGUIMIENTO DIRECTO -->
    <div class="ventana" id="ventana_seguimiento_directo" style="width:700px; height:500px; margin-left:-350px; margin-top:-255px; padding:25px;z-index: 5;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Seguimiento Directo</div>
            <div class="ventana_close">
                <div id="estadoGeneralDirecto" style="cursor: default;height: 25px;width: 125px;float: left;margin-right: 10px;font-weight: 900;padding-top: 8px;text-align: center;margin-top: -7px;user-select: none;"></div>
                <img src="img/close.png" width="20" height="20" onClick="$('#ventana_seguimiento_directo').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);
                $('#sombra2').delay(300);
                $('#sombra2').fadeOut(100);" />
            </div>
        </div>
        <div style="float:left; width:100%;">
            <div style="float:left; width:20%;">
                <div style="float:left; width:100%;font-weight: 900;margin-bottom: 5px;">Distancia</div>
                <div id="ventana_seguimiento_directoDistancia" style="float:left; width:100%;color: #29C1F0">22.4 Km.</div>
            </div>
            <div style="float:left; width:20%;">
                <div style="float:left; width:100%;font-weight: 900;margin-bottom: 5px;">Tiempo</div>
                <div id="ventana_seguimiento_directoDuracion" style="float:left; width:100%;color: #29C1F0">2h 50 min.</div>
            </div>
            <div style="float:left; width:20%;">
                <div style="float:left; width:100%;font-weight: 900;margin-bottom: 5px;">Paradas</div>
                <div id="ventana_seguimiento_directoParadas" style="float:left; width:100%;color: #29C1F0">3</div>
            </div>
            <div style="float:left; width:20%;">
                <div style="float:left; width:100%;font-weight: 900;margin-bottom: 5px;">Servicio</div>
                <div id="ventana_seguimiento_directoServicio" style="float:left; width:100%;color: #29C1F0;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;">Furgoneta 1500</div>
            </div>
            <div style="float:left; width:10%;">
                <div style="float:left; width:100%;font-weight: 900;margin-bottom: 5px;">Paquetes</div>
                <div id="ventana_seguimiento_directoBultos" style="float:left; width:100%;color: #29C1F0">5</div>
            </div>
            <div style="float:left; width:10%;">
                <div style="float:left; width:100%;font-weight: 900;margin-bottom: 5px;">Palets</div>
                <div id="ventana_seguimiento_directoBultosP" style="float:left; width:100%;color: #29C1F0">5</div>
            </div>
        </div>
        <div style="float:left; width:100%;margin-top: 25px;">
            <div style="float:left; width:100%;font-weight: 900;margin-bottom: 10px;">
                Origen
            </div>
            <div id="ventana_seguimiento_directoDireccionOrigen" style="float:left; width:80%; height: 35px;">
                Oficina Badalona|Plaça del vapor 1C,08912, Badalona
            </div>
        </div>

        <div style="float:left; width:100%;margin-top: 15px;">
            <div style="float:left; width:100%;font-weight: 900;">
                Paradas
            </div>
            <div id="ventana_seguimiento_directoParadasDetalle" style="float:left; width:100%;height: 255px;overflow-y: auto;">

            </div>
        </div>
        <div style="float: left;width: 100%;">
            <div style="width: 50%;float:left;">

                <!-- <button id="boton_ventana_seguimiento_directoModificarParadas" class="boton" style="float:left; margin-top: 20px; margin-right:1px; margin-left:20px;" onClick="modificarParadas()">Modificar destinos</button> -->
            </div>
            <div style="float: right;width: 50%;">
                <div id="ventana_seguimiento_directoPrecio" style="float: left;width: 100%;color: #29C1F0; font-size: 44px;text-align: right;margin-left: -20px;">
                    24.50€
                </div>
            </div>
            <div style="float: left;width: 741px;font-size: 12px;color: #29C1F0;text-align: right;margin-top: -5px;margin-left: -25px;">
                La ruta puede incluir peajes, pendientes de añadir al precio. Precio variable pendiente de kilometraje y tiempo de espera.IVA no incluido.
            </div>
        </div>
    </div>



    <!-- EDITAR REMITENTE -->
    <div class=" ventana" id="ventana_editar_remitente" style="width:495px; height:365px; margin-left:-250px; margin-top:-215px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Origen</div>
            <div class="ventana_close" onClick="$('#ventana_editar_remitente').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div style="float:left; width:100%;">Aquí es donde iremos a buscar la mercancía</div>

        <input class="input" type="text" name="editar_remitente_remitente" id="editar_remitente_remitente" placeholder="Remitente" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
        document.getElementById('editar_remitente_cp').focus();
    }" />

        <input class="input_buscar" type="text" name="editar_remitente_cp" id="editar_remitente_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
    seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen')
}" onKeyUp="if (event.keyCode == 8) {
document.getElementById('editar_remitente_poblacion').value = '';
buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen');
} else if (event.keyCode == 13) {
seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen')
} else {
buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_origen')
}" onBlur="if (document.getElementById('editar_remitente_cp').value == '') {
document.getElementById('editar_remitente_poblacion').value = '';
}" />
        <input class="input" type="text" name="editar_remitente_poblacion" id="editar_remitente_poblacion" placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_origen')"><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_origen" class="listado_busquedas" style="float:left; width: 467px; margin-top: 157px; overflow:auto; max-height:208"></div>

        <input class="input" type="text" name="editar_remitente_direccion" id="editar_remitente_direccion" placeholder="Dirección" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_remitente_telefono').focus();
}" />

        <div>
            <!--                <input class="input" type="text" name="editar_remitente_pais" id="editar_remitente_pais" readonly="readonly" placeholder="Pais" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('editar_remitente_telefono').focus();
                                        }"/>
                                        <div id="selectorPaiseseditar_remitente_pais"></div>-->
        </div>

        <input class="input" type="text" name="editar_remitente_telefono" id="editar_remitente_telefono" placeholder="Teléfono" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                    document.getElementById('editar_remitente_email').focus();
                                }" />



        <input class="input" type="text" name="editar_remitente_email" id="editar_remitente_email" placeholder="Email" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                document.getElementById('boton_editar_remitente').focus();
                            }" />



        <button id="boton_editar_remitente" class="boton" style="float:right; margin-top: 20px; margin-right:1px; margin-left:20px;" onClick="editar_remitente(document.getElementById('editar_remitente_remitente').value, document.getElementById('editar_remitente_cp').value, document.getElementById('editar_remitente_poblacion').value, document.getElementById('editar_remitente_direccion').value, document.getElementById('editar_remitente_telefono').value, document.getElementById('editar_remitente_email').value, $('#editar_remitente_pais').val());">Aceptar</button>
        <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="$('#ventana_editar_remitente').fadeOut(300);
                            $('#sombra').delay(300);
                            $('#sombra').fadeOut(100);">Cancelar</button>
    </div>




    <!-- EDITAR DESTINATARIO -->
    <div class="ventana" id="ventana_editar_destino" style="width:495px; height:430px; margin-left:-250px; margin-top:-215px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Destino</div>
            <div class="ventana_close" onClick="$('#ventana_editar_destino').fadeOut(300);
                                $('#sombra').delay(300);
                                $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <input class="input" type="text" name="editar_destino_destinatario" id="editar_destino_destinatario" placeholder="Destinatario" style="width:473px; float:left;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('editar_destino_cp').focus();
                        }" />


        <div>
            <input class="input" type="text" name="editar_destino_pais" id="editar_destino_pais" placeholder="Pais" style="width:95.7%; float:left; margin-top:20px;" />
            <div id="selectorPaiseseditar_destino_pais"></div>
        </div>

        <input class="input_buscar" type="text" name="editar_destino_cp" id="editar_destino_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                        seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_editar_destino')
                    }" onKeyUp="if (event.keyCode == 8) {
                    document.getElementById('editar_destino_poblacion').value = '';
                    buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_editar_destino');
                } else if (event.keyCode == 13) {
                if (permiteCanlizar) {
                seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_editar_destino')

            } else {
            document.getElementById('editar_destino_poblacion').focus();
        }
    } else {
    buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_editar_destino')
}" onBlur="if (document.getElementById('editar_destino_cp').value == '') {
document.getElementById('editar_destino_poblacion').value = '';
}" />
        <input class="input" type="text" name="editar_destino_poblacion" id="editar_destino_poblacion" placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_destino_direccion').focus();
}" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_editar_destino')"><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_buscar_codigo_postal_editar_destino" class="listado_busquedas" style="float:left; width: 467px; margin-top: 171px; overflow:auto; max-height:208"></div>

        <input class="input" type="text" name="editar_destino_direccion" id="editar_destino_direccion" placeholder="Dirección" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_destino_telefono').focus();
}" />

        <input class="input" type="text" name="editar_destino_telefono" id="editar_destino_telefono" placeholder="Teléfono" style="width:215px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_destino_movil').focus();
}" />
        <input class="input" type="text" name="editar_destino_movil" id="editar_destino_movil" placeholder="Móvil" style="width:215px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_destino_email').focus();
}" />

        <input class="input" type="text" name="editar_destino_email" id="editar_destino_email" placeholder="Email" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('editar_destino_observaciones').focus();
}" />

        <input class="input" type="text" name="editar_destino_observaciones" id="editar_destino_observaciones" placeholder="Observaciones" style="width:473px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('boton_editar_destinatario').focus();
}" />

        <div style="float:left; width: 165px; margin-top: 35px;"><input type="checkbox" name="editar_destino_editar_direccion_habitual" id="editar_destino_editar_direccion_habitual"><label class="label" style="width:120px;" for="editar_destino_editar_direccion_habitual">Editar dir. habitual</label></div>

        <button id="boton_editar_destinatario" class="boton" style="float:right; margin-top: 20px; margin-right:1px; margin-left:20px;" onClick="editar_destino(document.getElementById('editar_destino_destinatario').value, document.getElementById('editar_destino_cp').value, document.getElementById('editar_destino_poblacion').value, document.getElementById('editar_destino_direccion').value, document.getElementById('editar_destino_telefono').value, document.getElementById('editar_destino_movil').value, document.getElementById('editar_destino_email').value, document.getElementById('editar_destino_observaciones').value, document.getElementById('editar_destino_editar_direccion_habitual').checked);">Aceptar</button>
        <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="$('#ventana_editar_destino').fadeOut(300);
$('#sombra').delay(300);
$('#sombra').fadeOut(100);">Cancelar</button>
    </div>




    <!-- NUEVA DIRECCION DESTINO -->
    <div class="ventana" id="ventana_nuevo_destino_directo" style="width:650px; margin-left:-325px; top: 60px; padding:15px; position: absolute;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Nuevo destino</div>
            <div class="ventana_close" onClick="$('#ventana_nuevo_destino_directo').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>
        <div style="float: left; max-height: 90vh; overflow-y: auto;">
            <input class="input" type="text" name="nuevo_destino_directo_codigo" id="nuevo_destino_directo_codigo" placeholder="Cód. destino" style="width:110px; float:left;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_directo_destinatario').focus();}" />
            <input class="input" type="text" name="nuevo_destino_directo_destinatario" id="nuevo_destino_directo_destinatario" placeholder="Destinatario" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {seleccionar_destinatario_intro(this.value, 'listado_buscar_destinatario_editar');} else {buscar_destinatario_nuevo_envio(this.value, 'listado_buscar_destinatario_editar')}" />

            <div id="listado_buscar_destinatario_editar" class="listado_busquedas" style="float:left; width: 648px; margin-top: 30px; max-height:350px; overflow:auto;"></div>

            <div id="datos_destinatario_editar" style="position: absolute;float:left; margin-top:10px; width:100%; background:#f0f0f1"></div>

            <input class="input" type="text" name="nuevo_destino_directo_contacto" id="nuevo_destino_directo_contacto" placeholder="Persona de contacto" style="width:217px; float:left; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_directo_pais').focus();}" />

            <div>
                <!--<input class="input" type="text" name="nuevo_destino_directo_pais" id="nuevo_destino_directo_pais" placeholder="Pais"  style="width:95.7%; float:left; margin-top:20px;"/>
                <div id="selectorPaisesnuevo_destino_directo_pais"></div>-->
                <select class="input" type="text" name="nuevo_destino_directo_pais" id="nuevo_destino_directo_pais" placeholder="Pais" style="width:131px; float:left; margin-top:20px;padding: 5px;background: #f1f1f1;">
                    <option value="ESPAÑA">ESPAÑA</option>
                    <option value="PORTUGAL">PORTUGAL</option>
                    <option value="ANDORRA">ANDORRA</option>
                </select>
            </div>

            <input class="input_buscar" type="text" name="nuevo_destino_directo_cp" id="nuevo_destino_directo_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;margin-left:20px;" onKeyDown="if (event.keyCode == 9) {seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_destino')}" onKeyUp="if (event.keyCode == 8) {document.getElementById('nuevo_destino_directo_poblacion').value = '';buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_destino');} else if (event.keyCode == 13) {seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_destino')} else {buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_codigo_postal_destino')}" onBlur="if (document.getElementById('nuevo_destino_directo_cp').value == '') {document.getElementById('nuevo_destino_directo_poblacion').value = '';}" />
            <input class="input" type="text" name="nuevo_destino_directo_poblacion" id="nuevo_destino_directo_poblacion" placeholder="Población" style="width:295px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_directo_direccion').focus();}" />

            <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left: 10px; cursor:pointer;" onClick="abrir_poblaciones('listado_buscar_codigo_postal_destino')">
                <img src="img/listado.png" width="15" height="13" />
            </div>
            <div id="listado_buscar_codigo_postal_destino" class="listado_busquedas" style="float:left; width: 467px; margin-top: 121px; overflow:auto; max-height:270px;margin-left: 151px;"></div>

            <input class="input" type="text" name="nuevo_destino_directo_direccion" id="nuevo_destino_directo_direccion" placeholder="Dirección" style="width:628px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_directo_telefono').focus();}" />
            <input class="input" type="text" name="nuevo_destino_directo_telefono" id="nuevo_destino_directo_telefono" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_directo_movil').focus();}" />
            <input class="input" type="text" name="nuevo_destino_directo_movil" id="nuevo_destino_directo_movil" placeholder="Móvil" style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_directo_email').focus();}" />
            <input class="input" type="text" name="nuevo_destino_directo_email" id="nuevo_destino_directo_email" placeholder="Email" style="width:324px; float:left; margin-top:20px;margin-left: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_directo_observaciones').focus();}" />
            <input class="input" type="text" name="nuevo_destino_directo_observaciones" id="nuevo_destino_directo_observaciones" placeholder="Observaciones" style="width:628px; float:left; margin-top:20px;" />


            <div style="float:left; margin-top:20px; width:100%">
                <div style="float:left;margin-right: 20px;">
                    <input type="checkbox" name="nuevo_destino_Descarga" checked="checked" id="nuevo_destino_Descarga" />
                    <label class="label" style="width:100%;position: relative;" for="nuevo_destino_Descarga">Descargar toda la mercancía</label>
                </div>
                <div style="float:left; margin-right: 20px;">
                    <input type="checkbox" name="nuevo_destino_Desembalaje" id="nuevo_destino_Desembalaje" />
                    <label class="label" style="width:100%;position: relative;" for="nuevo_destino_Desembalaje">Solicito desembalaje</label>
                </div>
                <div style="float:left; margin-right: 20px;">
                    <input type="checkbox" name="nuevo_destino_Despaletizacion" id="nuevo_destino_Despaletizacion" />
                    <label class="label" style="width:100%;position: relative;" for="nuevo_destino_Despaletizacion">Solicito despaletización</label>
                </div>
            </div>

            <div id="divOpcionesDescarga" style="float:left; margin-top:20px; width:100%; display: none;">
                <div style="float:left; width:calc(33% - 45px)">
                    <input class="input" type="text" name="nuevo_destino_BultosADescargar" id="nuevo_destino_BultosADescargar" placeholder="Nº bultos a descargar" style="width:128px; float:left;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_PesoBultosADescargar').focus();}" />
                    <input class="input" type="text" name="nuevo_destino_PaletsADescargar" id="nuevo_destino_PaletsADescargar" placeholder="Nº palets a descargar" style="width:128px; float:left;margin-top: 10px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_PesoPaletsADescargar').focus();}" />
                </div>
                <div style="float:left; width:33%; margin-right: 20px;">
                    <input class="input" type="text" name="nuevo_destino_PesoBultosADescargar" id="nuevo_destino_PesoBultosADescargar" placeholder="Peso total bultos a descargar (Kg)" style="width:193px; float:left;" onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_PaletsADescargar').focus();}" />
                    <input class="input" type="text" name="nuevo_destino_PesoPaletsADescargar" id="nuevo_destino_PesoPaletsADescargar" placeholder="Peso total palets a descargar (Kg)" style="width:193px; float:left;margin-top: 10px; " onKeyUp="if (event.keyCode == 13) {document.getElementById('nuevo_destino_ObservacionesDescarga').focus();}" />
                </div>
                <div style="float:left; width:calc(37% + 5px)">
                    <textarea class="input" type="text" name="nuevo_destino_ObservacionesDescarga" id="nuevo_destino_ObservacionesDescarga" placeholder="Observaciones descarga" style="width: 224px;float: left;height: 48px;" cols="20" rows="2"></textarea>
                </div>
            </div>

            <div style="float:left; width:100%; display:none">
                <div style="float:left; margin-top:20px"><input type="checkbox" name="nuevo_destino_directo_aviso_email" id="nuevo_destino_directo_aviso_email" /><label class="label" style="width:75px;" for="nuevo_destino_directo_aviso_email">Follow Up</label></div>
                <div style="float:left; margin-top:20px; margin-left:100px;"><input type="checkbox" name="nuevo_destino_directo_aviso_sms" id="nuevo_destino_directo_aviso_sms" /><label class="label" style="width:65px;" for="nuevo_destino_directo_aviso_sms">Aviso SMS</label></div>
            </div>

            <div style="float:left; margin-top:20px; width:95%">
                <input type="checkbox" name="nuevo_destino_RecogerMercancia" id="nuevo_destino_RecogerMercancia" />
                <label class="label" style="width:100%;position: relative;" for="nuevo_destino_RecogerMercancia">Recoger mercancía</label>
            </div>

            <div id="divOpcionesRecogida" style="float:left; width:100%; display: none;">
                <div style="width: 100%; float: left;">
                    <input class="input solo_numeros" type="text" name="numeroBultosPaquete_dR" id="numeroBultosPaquete_dR" placeholder="Nº Bultos" style="width:123px; float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('pesoPaquetes_dR').focus();}" />
                    <input class="input solo_numeros" type="text" name="pesoPaquetes_dR" id="pesoPaquetes_dR" placeholder="Peso total bultos (Kg)" style="width:131px; float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('numeroBultosPalet_dR').focus();}" />
                </div>

                <div style="float: left; width: 100%;">
                    <div style="width: 145px; float: left;">
                        <input class="input solo_numeros" type="text" name="numeroBultosPalet_dR" id="numeroBultosPalet_dR" placeholder="Nº Palets" style="width:calc(100% - 22px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('pesoPalets_dR1').focus();}" />
                        <div style="float:left; width: 100%; margin-top: 10px;">
                            <input type="checkbox" name="todosPaletsIgualesR" id="todosPaletsIgualesR" />
                            <label class="label" style="width: 100%;display: none" for="todosPaletsIgualesR">Todos los palés son iguales</label>
                        </div>
                    </div>

                    <div style="width: 330px; float: left; margin-left: 20px;">
                        <div style="width: 100%; float: left;max-height: 150px;overflow-y: auto;" id="contenidoPalets_dR">
                            <input class="input solo_numeros" max="1" type="text" name="pesoPalets_dR" n="1" id="pesoPalets_dR1" placeholder="Peso palet 1 (kg)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('RaltoPalets_d1').focus();}" />
                            <input class="input solo_numeros" type="text" name="RaltoPalets_d1" n="1" id="RaltoPalets_d1" placeholder="Alto palet 1 (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('boton_nueva_direccion_destino').focus();}" />
                        </div>
                    </div>
                </div>
            </div>

            <div style="float:left; margin-top:47px; width:45%">
                <input type="checkbox" name="nuevo_destino_directo_guardar" id="nuevo_destino_directo_guardar" />
                <label class="label" style="width:165px;" for="nuevo_destino_directo_guardar">Guardar en mis contactos</label>
            </div>

            <button id="boton_nueva_direccion_destino" class="boton" style="float:right; margin-top: 30px; margin-right:1px; margin-left:20px;" onClick="nueva_direccion_destino(document.getElementById('nuevo_destino_directo_codigo').value, document.getElementById('nuevo_destino_directo_destinatario').value, document.getElementById('nuevo_destino_directo_cp').value, document.getElementById('nuevo_destino_directo_poblacion').value, document.getElementById('nuevo_destino_directo_direccion').value, document.getElementById('nuevo_destino_directo_telefono').value, document.getElementById('nuevo_destino_directo_movil').value, document.getElementById('nuevo_destino_directo_email').value, document.getElementById('nuevo_destino_directo_observaciones').value, document.getElementById('nuevo_destino_directo_aviso_email').checked, document.getElementById('nuevo_destino_directo_aviso_sms').checked, document.getElementById('nuevo_destino_directo_guardar').checked, 'listado_buscar_destinatario', $('#nuevo_destino_directo_contacto').val(), $('#nuevo_destino_directo_pais').val(), 0, $('#nuevo_destino_directo_observaciones').val());">Aceptar</button>
            <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_nuevo_destino_directo').fadeOut(300);$('#sombra').delay(300);$('#sombra').fadeOut(100);">Cancelar</button>

        </div>
    </div>




    <!-- NUEVA LLAMADA -->
    <div class="ventana" id="ventana_nueva_llamada" style="width:400px; height:310px; margin-left:-200px; margin-top:-165px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">¿Cuando recogemos?</div>
            <div class="ventana_close" onClick="$('#ventana_nueva_llamada').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <input type="hidden" name="nueva_llamada_origen" id="nueva_llamada_origen" />

        <div style="float:left">Elige una franja horaria, pasaremos a buscar tus envíos durante la hora que selecciones</div>
        <div id="nueva_llamada_horarios" style="float:left; width:100%; margin-top:20px;"></div>
        <textarea style="width:377px; margin-top:20px" name="nueva_llamada_observaciones" id="nueva_llamada_observaciones" cols="45" rows="5" placeholder="Observaciones"></textarea>

        <button id="botonConfirmarHorario" class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="grabar_nueva_llamada(document.getElementById('nueva_llamada_horario').value, document.getElementById('nueva_llamada_observaciones').value, document.getElementById('nueva_llamada_origen').value);">Confirmar</button>
    </div>




    <!-- ERROR LLAMADA -->
    <div class="ventana" id="ventana_error_nueva_llamada" style="width:400px; height:133px; margin-left:-200px; margin-top:-66px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Servicio fuera de horario</div>
            <div class="ventana_close" onClick="$('#ventana_error_nueva_llamada').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div style="float:left">Se ha superado el límite horario asociado a este servicio para que pasemos a recoger durante el día de hoy.</br>Si lo desea puede solicitar este servicio para el siguiente día laborable.</div>
        <button class="boton" style="float:right; margin-top: -5px; margin-right:1px;" onClick="$('#ventana_error_nueva_llamada').fadeOut(300);
    $('#sombra').delay(300);
    $('#sombra').fadeOut(100);">Aceptar</button>
    </div>




    <!-- ERROR AL CANALIZAR POBLACION, SELECCIONE UNA POBLACION CORRECTA -->
    <div class="ventana" id="ventana_seleccion_poblacion" style="width:400px; margin-left:-200px; margin-top:-105px; padding:15px;z-index: 5;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">¿Donde desea enviar?</div>
            <div class="ventana_close" onClick="$('#ventana_seleccion_poblacion').fadeOut(300);
        $('#sombra2').delay(300);
        $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>


        <div id="seleccion_poblacion_aviso" style="background:#FFC900; color:#FFF; float:left; width: 100%;"></div>

        <input type="hidden" name="seleccion_poblacion_cp" id="seleccion_poblacion_cp" />
        <input type="hidden" name="seleccion_poblacion_poblacion" id="seleccion_poblacion_poblacion" />

        <div style="float:left; width:100%;">
            <input class="input_buscar" type="text" name="seleccion_poblacion_buscar" id="seleccion_poblacion_buscar" placeholder="Código Postal o población" style="width:377px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
        seleccionar_poblacion_intro(this.value, 'listado_buscar_seleccion_poblacion')
    }" onKeyUp="if (event.keyCode == 8) {
    document.getElementById('seleccion_poblacion_poblacion').value = '';
    document.getElementById('seleccion_poblacion_cp').value = '';
    buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_seleccion_poblacion');
} else if (event.keyCode == 13) {
seleccionar_poblacion_intro(this.value, 'listado_buscar_seleccion_poblacion')
} else {
buscar_poblacion_nuevo_envio(this.value, 'listado_buscar_seleccion_poblacion')
}" onBlur="if (document.getElementById('seleccion_poblacion_buscar').value == '') {
document.getElementById('seleccion_poblacion_poblacion').value = '';
document.getElementById('seleccion_poblacion_cp').value = '';
}" />
            <div id="listado_buscar_seleccion_poblacion" class="listado_busquedas" style="float:left; width: 397px; margin-top: 50px;"></div>
        </div>


        <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="seleccionar_poblacion_fallo_canalizacion(document.getElementById('seleccion_poblacion_cp').value, document.getElementById('seleccion_poblacion_poblacion').value);
$('#sombra2').delay(300);
$('#sombra2').fadeOut(100);">Confirmar</button>
    </div>



    <!-- BULTOS FORMULARIO WIZARD -->
    <div class="ventana" id="ventana_nuevo_envio_bultos" style="width:502px; height:343px; margin-left:-250px; margin-top:-170px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Detalles de los bultos</div>
            <div class="ventana_close" onClick="$('#ventana_nuevo_envio_bultos').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div style="float:left">Añade el peso y dimensiones de tus bultos</div>

        <div style="float:left; width:100%; margin-top:15px; font-size:12px;">
            <div style="float:left; margin-left: 112px;">Peso (Kg)</div>
            <div style="float:left; margin-left: 50px;">Alto (Cm)</div>
            <div style="float:left; margin-left: 49px;">Ancho (Cm)</div>
            <div style="float:left; margin-left: 32px;">Largo (Cm)</div>
        </div>

        <div id="nuevo_envio_formulario_bultos_resumen" style="float:left; width:100%; margin-top:7px; height: 190px;; overflow:auto;">
            <div id="nuevo_envio_formulario_bulto" style="float:left; margin-bottom: 20px;">
                <div style="float:left; margin-top: 8px;"><img src="img/bulto.png" width="16" height="19" /></div>
                <div style="float:left; margin-top: 8px; margin-left: 8px; width: 66px; font-family:'negrita', 'negritaIE'">Bulto 1</div>
                <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_peso_0" id="nuevo_envio_formulario_peso_0" min="1" onBlur="nuevo_envio_editar_bulto(0, 'peso')" style="width:55px; float:left; margin-left:20px;" value="1" />
                <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_alto_0" id="nuevo_envio_formulario_alto_0" min="0" onBlur="nuevo_envio_editar_bulto(0, 'alto')" style="width:55px; float:left; margin-left:20px;" value="0" />
                <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_ancho_0" id="nuevo_envio_formulario_ancho_0" min="0" onBlur="nuevo_envio_editar_bulto(0, 'ancho')" style="width:55px; float:left; margin-left:20px;" value="0" />
                <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_largo_0" id="nuevo_envio_formulario_largo_0" min="0" onBlur="nuevo_envio_editar_bulto(0, 'largo')" style="width:55px; float:left; margin-left:20px;" value="0" />
            </div>
        </div>


        <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="$('#ventana_nuevo_envio_bultos').fadeOut(300);
    $('#sombra').delay(300);
    $('#sombra').fadeOut(100);">Confirmar</button>
    </div>







    <!-- POBLACIONES -->
    <div class="ventana" id="ventana_poblaciones" style="width:600px; height:450px; margin-left:-300px; margin-top:-225px; padding:15px; z-index:5">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Poblaciones</div>
            <div class="ventana_close" onClick="$('#ventana_poblaciones').fadeOut(300);
        $('#sombra2').delay(300);
        $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <input class="input_buscar" type="text" name="buscar_poblacion_listado" id="buscar_poblacion_listado" placeholder="Población o código postal" style="width:580px; float:left; margin-bottom:20px;" onKeyUp="if (event.keyCode == 13) {
    buscar_poblaciones_listado(document.getElementById('buscar_poblacion_listado_origen').value, this.value);
}" />
        <input type="hidden" name="buscar_poblacion_listado_origen" id="buscar_poblacion_listado_origen" />

        <div id="mostrar_poblaciones" style="float:left; width:100%"></div>
    </div>




    <!-- DEPARTAMENTOS -->
    <div class="ventana" id="ventana_departamentos" style="width:600px; height:350px; margin-left:-300px; margin-top:-175px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Departamentos</div>
            <div class="ventana_close" onClick="$('#ventana_departamentos').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="mostrar_departamentos" style="float:left; width:100%"></div>
    </div>

    <!-- VENTANA CENTROS DE COSTE -->
    <div class="ventana" id="ventana_centros_coste" style="width:600px; height:350px; margin-left:-300px; margin-top:-175px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Centros de coste</div>
            <div class="ventana_close" onClick="$('#ventana_centros_coste').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="mostrar_centros_coste" style="float:left; width:100%"></div>
    </div>


    <!-- PREVISUALIZAR ALBARAN-->
    <div class="ventana" id="ventana_preview_albaran" style="width:750px; margin-left:-375px; margin-top:-260px; padding:15px; position: absolute;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Previsualización nuevo envío</div>
            <div class="ventana_close" onClick="$('#ventana_preview_albaran').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="datos_preview_albaran" style="float:left; width:100%"></div>
    </div>



    <!-- NUEVA RECOGIDA -->
    <div class="ventana" id="ventana_nueva_recogida" style="width:350px; height:670px; margin-left:-175px; margin-top:-335px; padding:15px; ">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Nueva recogida</div>
            <div class="ventana_close" onClick="$('#ventana_nueva_recogida').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div style="float:left; margin-top:15px;">Selecciona una dirección de origen</div>

        <div style="float:left; margin-top:15px; height: 315px; overflow: auto; margin-bottom:15px;">

            <?php
            $origenesRecogida = $_SESSION['direccionesOrigen'];
            for ($i = 0; $i < count($origenesRecogida); $i++) {
            ?>
                <div id="nueva_recogida_origen_<?php echo $origenesRecogida[$i][0]; ?>" style="width:341px; background:#f0f0f1; height: 100px; float:left; cursor:pointer; border: solid 2px #f0f0f1;" onClick="nueva_recogida_seleccionar_origen('<?php echo $origenesRecogida[$i][0]; ?>')">
                    <div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 18px; margin-left: 10px; width: 250px; height: 16px; overflow: hidden;"><?php echo $origenesRecogida[$i][1]; ?></div>
                    <div style="float:left; margin-top: 11px; margin-left: 40px; width: 278px; height: 35px; overflow: hidden;"><?php echo $origenesRecogida[$i][4] . ", " . $origenesRecogida[$i][3]; ?></div>
                </div>
            <?php
            }
            ?>
        </div>

        <div style="float:left">Elige una franja horaria, pasaremos a buscar tus envíos durante la hora que selecciones</div>
        <div id="nueva_recogida_horarios" style="float:left; width:100%; margin-top:20px;"></div>
        <textarea style="width:327px; margin-top:20px" name="nueva_recogida_observaciones" id="nueva_recogida_observaciones" cols="45" rows="4" placeholder="Observaciones"></textarea>

        <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="grabar_nueva_recogida(document.getElementById('nueva_recogida_horario').value, document.getElementById('nueva_recogida_observaciones').value);">Confirmar</button>
    </div>




    <div class="contenido">
        <div class="titulo_menu">Mensajería directa</div>
        <?php
        if ($_SESSION["permisoNuevoAlbaran"] == "S") {
        ?>

            <!--LLAMADAS DE TRAFICO PENDIENTES-->
            <!--                <div class="s" id="div_recogidas_programadas" style="height:535px;">
                                        <div class="titulo">
                                            <div style="float:left">¿Cuándo te recogemos?</div>        	
                                            <div style="float:right; display:none;">
                                                <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_recogidas_programadas').fadeToggle(200);"><img id="ayuda_recogidas_programadas_i" src="img/info.png" width="20" height="20" /></div>
                    
                                                <div class="ayuda_videos" id="ayuda_recogidas_programadas" style="display:none">
                                                    <div style="margin-left:560px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                    <div id="ayuda_recogidas_programadas_cuadrado" style="background:#636365; color:#f0f1f1; width:100%; height:100%;">
                                                        <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal; width:100%">¡Gestiona tus albaranes de forma sencilla!</div>
                                                        <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                    </div>
                                                </div>
                    
                                            </div>
                    
                    
                                        </div>
                                        <div class="subrayado_titulo"></div>
                    
                                        <div id="recogidas_programadas" style="float:left; width:100%; height: 431px; overflow:auto;"></div>
                    
                                        <button class="boton" style="float:left; margin-left:calc(50% - 73px); margin-top: 20px;" onClick="abrir_nueva_recogida();">Nueva recogida</button>
                                    </div>-->


            <div class="l" id="div_importar_envios" style="height:535px;">

                <div class="titulo">

                    <div style="float:left;">Tu mensajero en tiempo real</div>

                    <div style="float:right;">

                        <div style="float:left; cursor:pointer; display: none;" onClick="window.open('https://impackta.com/ayuda-gestionar-envio/')" onMouseMove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img id="ayuda_importar_envios_i" src="img/info.png" width="20" height="20" /></div>



                        <div class="ayuda_videos" id="ayuda_importar_envios" style="display:none">

                            <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>

                            <div id="ayuda_importar_envios_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">

                                <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>

                                <!-- <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe> -->

                            </div>

                        </div>

                    </div>

                </div>



                <div class="subrayado_titulo"></div>


                <div style="float:left;width:100%;">
                    <div id="mapaAuxiliar" style="float:left; width:100%; height: 491px; overflow:hidden;">
                        <div id="filtros" style="border-radius: 12px;color:white;position: absolute; margin-left: 10px; margin-top:10px; background: #FFF; padding: 12px; background-color: rgba(0,0,0,0.4);z-index:2;">
                            <input type="text" class="input_fecha" readonly="" name="filtro_fecha" id="filtro_fecha" style="color:white;float:left; width: 90px;" onchange="modificar_fechas(); cargar_coordenadas_paradas();" value="<?php echo $hoy; ?>" />
                            <input type="text" class="input_buscar" name="filtro_id_directo" id="filtro_id_directo" style="margin-left: 10px; margin-right: 35px;color:white;float:left; width: 90px;" onchange="modificar_id_directo_filtro(); cargar_coordenadas_paradas();" placeholder="Id directo" />
                            <div id="filtro_finalizado" style="float: left; margin-left: 20px; cursor: pointer; margin-top: 6px;" onclick="if(finalizado == true){ finalizado = false; }else{ finalizado = true; }  estado_parada(idMensajero);">
                                <img src="img/activado_finalizado.png" border="0" />
                            </div>
                            <div style="float: left; margin-top: 5px; margin-left: 3px;">Finalizado</div>
                            <div id="filtro_pendiente" style="float: left; margin-left: 5px; cursor: pointer; margin-top: 6px;" onclick="if(pendiente == true){ pendiente = false; }else{ pendiente = true; }  estado_parada(idMensajero);">
                                <img src="img/activado_pendiente.png" border="0" />
                            </div>
                            <div style="float: left; margin-top: 5px; margin-left: 3px;">Pendiente</div>
                            <div id="filtro_incidencia" style="float: left; margin-left: 5px; cursor: pointer; margin-top: 6px;" onclick="if(incidencia == true){ incidencia = false; }else{ incidencia = true; }  estado_parada(idMensajero);">
                                <img src="img/activado_incidencia.png" border="0" />
                            </div>
                            <div style="float: left; margin-top: 5px; margin-left: 3px;">Incidencia</div>

                            <!--                                <button class="boton" style="float:left; margin-left:30px;" onclick="document.getElementById('filtros').style.display='none'; document.getElementById('ver_filtros').style.display='block';">
                                    Ocultar
                                </button>-->
                        </div>
                    </div>
                    <div id='resizeDiv' style=";color: #fff;position: relative;border-radius: 0.5em;border-bottom: 2px #222 solid;cursor: pointer;height: 24px;width: 24px;left: calc(100% - 30px);top: 5px;z-index: 1;background-image: url(img/resize.png);background-size: 24px;background-repeat: no-repeat;background-color: #fff;">
                        <!--<img src="img/resize.png" height="20px" style="margin: 2px;"/>-->
                    </div>
                    <div id='centerDiv' onclick="centrarMapa2()" style=";color: #fff;position: relative;border-radius: 0.5em;border-bottom: 2px #222 solid;cursor: pointer;height: 24px;width: 24px;left: calc(100% - 30px);top: 10px;z-index: 1;background-image: url(img/centrar.png);background-size: 24px;background-repeat: no-repeat;background-color: #fff;">
                        <!--<img src="img/resize.png" height="20px" style="margin: 2px;"/>-->
                    </div>
                </div>

            </div>
            <div class="s" id="div_nuevo_envio" style="height:535px;">
                <div class="titulo">
                    <div style="float:left">Selecciona el servicio directo</div>
                    <div style="float:right; margin-left:13px;">
                        <!--PENDIENTE CAMBIOS ->CAMBIAR LINK DE LA AYUDA-->
                        <div style="float:left; cursor:pointer; display: none;" onClick="window.open('https://impackta.com/ayuda-gestionar-envio/')" onMouseMove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img id="ayuda_nuevo_envio_i" src="img/info.png" width="20" height="20" /></div>
                    </div>

                </div>

                <div class="subrayado_titulo"></div>



                <div id="nuevo_envio_formulario_click" style="float:left; width:358px; overflow:hidden;height: 491px;">
                    <div id="nuevo_envio_pasoss" style="float:left; width:716px; margin-left:0px;height: 491px;">
                        <div id="divFormularioNuevoDirecto" style="float:left; width:358px;height: 491px;">
                            <!--se quita el menu, lo dejo por si acaso-->
                            <div id="nuevo_envios_pasos" style="float:left; width:0px; margin-bottom:0px; display: none;">
                                <div style="float:left; margin-left: 24px;">
                                    <div id="nuevo_envio_paso_origen_bola" class="redonda" style="background:#00C0F3" onClick="nuevo_envio_scroll(0, true);"></div>
                                    <div class="linea"></div>
                                    <div id="nuevo_envio_paso_destino_bola" class="redonda" onClick="nuevo_envio_scroll(-754, true);"></div>
                                    <div class="linea"></div>
                                    <div id="nuevo_envio_paso_servicio_bola" class="redonda" onClick="nuevo_envio_scroll(-1508, true);"></div>
                                    <div class="linea invisible"></div>
                                    <div id="nuevo_envio_paso_dimensiones_bola" class="redonda invisible" onClick="nuevo_envio_scroll(-1488, true);"></div>
                                    <div class="linea invisible"></div>
                                    <div id="nuevo_envio_paso_presupuesto_bola" class="redonda invisible" onClick="nuevo_envio_scroll(-1984, true);"></div>
                                </div>

                                <div style="float:left; margin-top:15px; width:730px;">
                                    <div id="nuevo_envio_paso_origen_texto" style="float:left; text-align:center; width: 70px; font-family:'negrita', 'negritaIE';" onClick="nuevo_envio_scroll(0, true);">Origen</div>
                                    <div id="nuevo_envio_paso_destino_texto" style="float:left; text-align:center; width: 439px; margin-left: 80px;" onClick="nuevo_envio_scroll(-754, true);">Paradas</div>
                                    <div id="nuevo_envio_paso_servicio_texto" style="float:left; text-align:center; width: 61px;  margin-left: 80px;" onClick="nuevo_envio_scroll(-1508, true);">Servicio</div>
                                    <div id="nuevo_envio_paso_dimensiones_texto" class="invisible" style="float:left; text-align:center; width: 70px;  margin-left: 96px;" onClick="nuevo_envio_scroll(-1488, true);">Contenido</div>
                                    <div id="nuevo_envio_paso_presupuesto_texto" class="invisible" style="float:left; text-align:center; width: 70px;  margin-left: 92px;" onClick="nuevo_envio_scroll(-1984, true);">Presupuesto</div>
                                </div>
                            </div>
                            <!--FIN se quita el menu, lo dejo por si acaso-->


                            <div style="float:left; width:358px; overflow:hidden;height: 491px;">


                                <!--PRIMERA PESTAÑA-->
                                <!--PRIMERA PESTAÑA-->
                                <!--PRIMERA PESTAÑA-->
                                <div style="float: left;width:358px;">
                                    <div id="pestanaPaP" class="tab_seleccionado" onclick="cambiaPestana(1);">Mensajero esporádico</div>
                                    <div id="pestanaMd" class="tab_no_seleccionado" onclick="cambiaPestana(2);">Mensajero fijo</div>
                                </div>
                                <div id="nuevo_envio_paso" style="float:left; width:716px; margin-left:0px;transition: margin-left .4s">
                                    <div id="mensaje_tipo_directo" style="float: left;margin-top: 15px;margin-bottom: 15px;padding: 10px;width: 350px;">
                                        Servicio urgente de puerta a puerta para envios con varias paradas o que no pueden esperar el tránsito habitual.
                                    </div>
                                    <div style="width: 100%;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;">Origen</div>
                                    <div style="float:left; width:358px;">
                                        <div id="nuevo_origen" style="float:left; width:300px; height:380px; position:absolute; background:#FFF; display:none"></div>
                                        <div id="nuevo_envio_direcciones_origen" placeholder="Dirección de origen" style="float:left; width:100%;overflow:auto;">
                                            <input type="text" id="editar_remitente_remitente_d_show" readonly="" class="input_buscar" placeholder="Origen" style="width:calc(100% - 25px); float:left;" onclick="verNuevoOrigen();" />
                                        </div>
                                        <!--<div id="nuevo_directo_nuevo_origen" style="float:left; cursor: pointer;color:#1ac1f0;"><img src="img/nuevo_2.png" /> <a style="vertical-align: super;text-decoration: underline;">Otra dirección de origen</a></div>-->
                                        <div style="float: left;">
                                            <div style="width: 100%;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;margin-top: 25px;">
                                                Paradas
                                                <div style="float: right;margin-left: 10px;">
                                                    <img onclick="abrir_nuevo_direccion_destino('listado_buscar_destinatario');" style="cursor: pointer" src="img/nuevo_2.png" />
                                                    <!--<img onclick="$('#importar_envio_fichero').click(); subir_fichero_directo();" style="cursor: pointer" src="img/flecha_arriba2.png"/>-->
                                                </div>
                                                <form enctype="multipart/form-data" id="formulario_importar_envios" method="post">
                                                    <input type="file" name="importar_envio_fichero" id="importar_envio_fichero" style="display:none;" />
                                                </form>
                                            </div>
                                        </div>
                                        <div id="destinatarios_agregados" style="float:left; width:100%; height: 142px; overflow-y:auto; display: none;"></div>
                                        <div id="inputVolverAOrigen" class="onoffswitch" style="display: none;margin-top:0px;position: relative; float: left;">
                                            <input type="checkbox" name="idaYVuelta" class="onoffswitch-checkbox" id="idaYVuelta" onchange="toggleIdaYVuelta();">
                                            <label class="onoffswitch-label" for="idaYVuelta">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                        </div>
                                        <div id="textVolverAOrigen" style="display: none;float:left;margin-top: 0px; margin-left:10px;position: relative">Volver a origen</div>
                                        <div id="inputRutaOptima" class="onoffswitch" style="display: none;margin-top:0px;position: relative; float: left; margin-left: 5px;">
                                            <input type="checkbox" name="rutaOptima" class="onoffswitch-checkbox" id="rutaOptima" onchange="toggleRutaOptima();">
                                            <label class="onoffswitch-label" for="rutaOptima">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                        </div>
                                        <div id="textRutaOptima" style="display: none;float:left;margin-top: 0px; margin-left:10px;position: relative;">Ordenar ruta más óptima</div>
                                        <button id="boton_nuevo_envio_siguiente_origen" class="boton" style="float:right; margin-top: 15px; margin-right:1px;" onClick="nuevo_envio_scroll(-358, false)">Siguiente</button>
                                    </div>



                                    <!--DESTINO     /////////////////////////-->
                                    <div style="float:left; width:0;height: 0; display: none;">
                                        <input class="input_buscar" type="text" name="nuevo_envio_buscar_destinatario" id="nuevo_envio_buscar_destinatario" placeholder="Destinatario" style="width:calc(100% - 25px); float:left;" onKeyUp="if (event.keyCode == 13) {
                                            seleccionar_destinatario_intro(this.value, 'listado_buscar_destinatario');
                                        } else {
                                        buscar_destinatario_nuevo_envio(this.value, 'listado_buscar_destinatario')
                                    }" />
                                        <div id="listado_buscar_destinatario" class="listado_busquedas" style="float:left; width: 749px; margin-top: 30px; max-height:310px; overflow:auto;"></div>

                                        <div id="datos_destinatario" style="float:left; margin-top:10px; width:100%; background:#f0f0f1"></div>

                                        <div style="float:left; cursor:pointer;" onClick="abrir_nuevo_direccion_destino('listado_buscar_destinatario');">
                                            <div style="float:left; margin-top:13px;"><img src="img/nuevo_2.png" width="20" height="20" /></div>
                                            <div style="float:left; margin-top:14px; color:#1ac1f0; text-decoration:underline; margin-left:10px;">Nuevo destinatario</div>
                                        </div>

                                        <div id="inputVolverAOrigen" class="onoffswitch" style="display: none;margin-top:0px;position: relative; float: left; margin-left: 25px;">
                                            <input type="checkbox" name="idaYVuelta" class="onoffswitch-checkbox" id="idaYVuelta" onchange="toggleIdaYVuelta();">
                                            <label class="onoffswitch-label" for="idaYVuelta">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                        </div>
                                        <div id="textVolverAOrigen" style="display: none;float:left;margin-top: 0px; margin-left:10px;position: relative">Volver a origen</div>
                                        <div id="inputRutaOptima" class="onoffswitch" style="display: none;margin-top:0px;position: relative; float: left; margin-left: 10px;">
                                            <input type="checkbox" name="rutaOptima" class="onoffswitch-checkbox" id="rutaOptima" onchange="toggleRutaOptima();">
                                            <label class="onoffswitch-label" for="rutaOptima">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                        </div>
                                        <div id="textRutaOptima" style="display: none;float:left;margin-top: 0px; margin-left:10px;position: relative;">Ordenar ruta más óptima</div>
                                        <button id="boton_nuevo_envio_siguiente_destino" class="boton" style="float:right; margin-top: 27px; margin-right:1px;" onClick="nuevo_envio_scroll(-1508, false)">Siguiente</button>
                                        <button id="boton_nuevo_envio_atras_destino" class="boton" style="float:right; margin-top: 27px; margin-right:20px;" onClick="nuevo_envio_scroll(0, true)">Atrás</button>
                                    </div>




                                    <!--SERVICIO     /////////////////////////-->
                                    <div style="float:left; width:358px;">
                                        <div style="float:left; width: 100%;">
                                            <div style="width: 100%;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;margin-top: -115px;">Selecciona vehículo</div>
                                            <div id="divServiciosDirecto" style="width: 357px;float:left;overflow-x: hidden;user-select: none;margin-top: -85px;height: 220px;">

                                            </div>
                                            <!-- <div id="servicio-BICI" style="border: 2px solid #29BFF3; background: white; float: left; width: 165px;border-radius: 12px;">
                                                    <img src="img/bicicleta.png" height="80px;" style="display: block;margin-left: auto;margin-right: auto;" />
                                                    <div style="float: left; width: 100%;text-align: center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_medidas"></span></div>
                                                    <div style="float: left; width: 100%;margin-bottom:10px;text-align: center; center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_peso"></span><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_capacidad"></span></div>
                                                </div>
                                                <div id="servicio-BICI" style="margin-left: 20px;border: 2px solid #29BFF3; background: white; float: left; width: 165px;border-radius: 12px;">
                                                    <img src="img/bicicleta.png" height="80px;" style="display: block;margin-left: auto;margin-right: auto;" />
                                                    <div style="float: left; width: 100%;text-align: center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_medidas"></span></div>
                                                    <div style="float: left; width: 100%;margin-bottom:10px;text-align: center; center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_peso"></span><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_capacidad"></span></div>
                                                </div>
                                                <div id="servicio-BICI" style="margin-left: 20px;border: 2px solid #29BFF3; background: white; float: left; width: 165px;border-radius: 12px;">
                                                    <img src="img/bicicleta.png" height="80px;" style="display: block;margin-left: auto;margin-right: auto;" />
                                                    <div style="float: left; width: 100%;text-align: center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_medidas"></span></div>
                                                    <div style="float: left; width: 100%;margin-bottom:10px;text-align: center; center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_peso"></span><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_capacidad"></span></div>
                                                </div>
                                                <div id="servicio-BICI" style="margin-left: 20px;border: 2px solid #29BFF3; background: white; float: left; width: 165px;border-radius: 12px;">
                                                    <img src="img/bicicleta.png" height="80px;" style="display: block;margin-left: auto;margin-right: auto;" />
                                                    <div style="float: left; width: 100%;text-align: center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_medidas"></span></div>
                                                    <div style="float: left; width: 100%;margin-bottom:10px;text-align: center; center;font-size: 12px;"><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_peso"></span><span style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_capacidad"></span></div>
                                                </div> -->
                                        </div>
                                        <div style="float: left;width: 100%;">
                                            <div id="fecha_hora_servicio_directo" style="float:left; width: 100%;">
                                                <div style="width: 100%;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;">¿Cuando recogemos?</div>
                                                <div style="width: 50%;float: left;">
                                                    <div style="width: 100%;float: left;margin-bottom: 25px;">
                                                        <input type="radio" id="fecha_hora_servicio_directo_ahora" name="fecha_hora_servicio_directo_seleccion" value="0" checked onchange="cambiarAjustesRecogidaDirecto(0);" />
                                                        <label for="fecha_hora_servicio_directo_ahora">
                                                            Lo antes posible
                                                        </label>
                                                    </div>
                                                    <div style="width: 100%;float: left;margin-bottom: 25px;">
                                                        <input type="radio" id="fecha_hora_servicio_directo_programar" name="fecha_hora_servicio_directo_seleccion" value="1" onchange="cambiarAjustesRecogidaDirecto(1);" />
                                                        <label for="fecha_hora_servicio_directo_programar">
                                                            Programar
                                                        </label>
                                                    </div>
                                                    <div style="width: 100%;float: left;">
                                                        <!-- <input type="radio" id="fecha_hora_servicio_directo_fija" name="fecha_hora_servicio_directo_seleccion" value="2">
                                                    <label for="fecha_hora_servicio_directo_fija" onClick="cambiarAjustesRecogidaDirecto(2);">
                                                        Ruta Fija
                                                    </label> -->
                                                    </div>
                                                </div>
                                                <div style="width: 50%;float: left;">
                                                    <div id="horasDeRecogidaDirecto" style="float:left; margin-left:4px; width:100%;">
                                                        <input class="input_fecha solo_lectura" type="text" name="nuevo_directo_fecha" id="nuevo_directo_fecha" readonly style="width:92px; float:left; margin-left:-80px;display:none;position: relative;margin-top: 40px;" onChange="datosRecogidaDirecto.fecha = this.value" value="<?php echo $fechaActual; ?>" />
                                                        <div style="float:left; margin-left:48px;display:block;margin-top: -30px;">
                                                            <select class="select" onchange="actualizarHoraRecogida()" type="text" name="nueva_recogida_horario1_desde1" id="nueva_recogida_horario1_desde1" style="width: 125px;">
                                                                <option value="1">09:00 - 09:30</option>
                                                                <option value="2">09:30 - 10:00</option>
                                                                <option value="3">10:00 - 10:30</option>
                                                                <option value="4">10:30 - 11:00</option>
                                                                <option value="5">11:00 - 11:30</option>
                                                                <option value="6">11:30 - 12:00</option>
                                                                <option value="7">12:00 - 12:30</option>
                                                                <option value="8">12:30 - 13:00</option>
                                                                <option value="9">13:00 - 13:30</option>
                                                                <option value="10">13:30 - 14:00</option>
                                                                <option value="11">14:00 - 14:30</option>
                                                                <option value="12">14:30 - 15:00</option>
                                                                <option value="13">15:00 - 15:30</option>
                                                                <option value="14">15:30 - 16:00</option>
                                                                <option value="15">16:00 - 16:30</option>
                                                                <option value="16">16:30 - 17:00</option>
                                                                <option value="17">17:00 - 17:30</option>
                                                                <option value="18">17:30 - 18:00</option>
                                                                <option value="19">18:00 - 18:30</option>
                                                                <option value="20">18:30 - 19:00</option>
                                                            </select>
                                                        </div>
                                                        <!-- <div style="float:left; border:1px solid #c8c9cb; margin-left:67px;display:block">
                                                                <div style="float:left; margin-top: 6px; margin-left:6px;">
                                                                    <img src="img/reloj.png" width="15" height="15" />
                                                                </div>
                                                                <input onchange="actualizarHoraRecogida()" class="solo_numeros" type="text" name="nueva_recogida_horario1_desde1" id="nueva_recogida_horario1_desde1" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                                    document.getElementById('boton_nuevo_envio_siguiente_servicio').focus();
                                }" style="width:19px; float:left; border: 0px" />
                                                                <div style="float:left; margin-top: 5px;">:</div>
                                                                <input onchange="actualizarHoraRecogida()" class="solo_numeros" type="text" name="nueva_recogida_horario1_desde2" id="nueva_recogida_horario1_desde2" maxlength="2" placeholder="mm" onKeyUp="if (this.value.length == 2) {
                                    document.getElementById('nueva_recogida_horario1_hasta1').focus();
                                }" style="width:23px; float:left; border: 0px" />
                            </div> -->
                                                        <!-- <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>
                                                            <div style="float:left; border:1px solid #c8c9cb;">
                                                                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                                                                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_hasta1" id="nueva_recogida_horario1_hasta1" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                                    document.getElementById('nueva_recogida_horario1_hasta2').focus();
                                }" style="width:19px; float:left; border: 0px" />
                                                                <div style="float:left; margin-top: 5px;">:</div>
                                                                <input class="solo_numeros" type="text" name="nueva_recogida_horario1_hasta2" id="nueva_recogida_horario1_hasta2" maxlength="2" placeholder="mm" onKeyUp="if (this.value.length == 2) {
                                    document.getElementById('nueva_recogida_horario2_desde1').focus();
                                }" style="width:23px; float:left; border: 0px" />
                            </div> -->
                                                    </div>
                                                    <div tyle="float:left; margin-left:10px; width:100%;">
                                                        <!--                                                            <select class="select" name="nuevo_envio_directo_frecuencia" id="nuevo_envio_directo_frecuencia" style="float:left; width: 238px;margin-left: 42px;margin-top: 17px;display:none" onchange="actualizarFrecuenciaRecogida()">
                                                                <option selected>Puntual</option>
                                                                 <option>Cada día</option>
                                                                <option>Cada semana los <?php
                                                                                        $n = date("N");
                                                                                        $sem = ["", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado", "Domingo"];
                                                                                        echo $sem[$n];
                                                                                        ?></option> 
                                                                 <option>Personalizar</option> 
                                                             </select>-->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button id="boton_nuevo_envio_siguiente_servicio" class="boton" style="float:right; margin-top: 12px; margin-right:1px;" onClick="compruebaDatosTodosDatosCorrectos()">Confirmar</button>
                                        <button id="boton_nuevo_envio_siguiente_servicio_atras" class="boton" style="float:right; margin-top: 12px; margin-right:20px;" onClick="nuevo_envio_scroll(0, true)">Atrás</button>
                                    </div>




                                    <div style="float:left; width:0px; height: 0px; display: none;">
                                        <!--integracion PW nuevo div padre agregado-->
                                        <div id="divPadreContenidoWizardNoPallet" class="invisible">
                                            <div style="float:left; margin-top: 7px;">Número de bultos</div>
                                            <input class="input solo_numeros" type="number" name="nuevo_envio_bultos" id="nuevo_envio_bultos" min="1" style="width:60px; float:left; margin-left:20px;" value="1" onChange="dibujar_resumen_bultos(this.value, 'nuevo_envio_bultos');" onKeyUp="if (event.keyCode == 13) {
                                                document.getElementById('boton_nuevo_envio_siguiente_dimensiones').focus();
                                            }" />
                                            <div style="float:left; margin-top: 7px; margin-left:106px;">Peso total</div>
                                            <div style="float:left; margin-left:20px;" lang="en-US">
                                                <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_peso_total" id="nuevo_envio_peso_total" min="1" value="1" step="any" style="width:60px;" onChange="dibujar_resumen_bultos(this.value, 'nuevo_envio_peso_total');" onKeyUp="if (event.keyCode == 13) {
                                                document.getElementById('boton_nuevo_envio_siguiente_dimensiones').focus();
                                            }" />
                                            </div>
                                            <div style="float:left; width:100%;  font-family:'negrita', 'negritaIE'; margin-top:20px;">Info. complementaria</div>
                                            <input autocomplete="nope" class="input_nuevo" type="text" name="nueva_direccion_etiquetas" id="nueva_direccion_etiquetas" placeholder="Tags" style="width:190px; float:left; margin-top:12px" onKeyUp="if (event.keyCode == 13) {
                                        nueva_etiqueta(this.value, 'listado_nueva_direccion_etiqueta');
                                    } else {
                                    buscar_etiqueta(this.value, 'listado_nueva_direccion_etiqueta');
                                }" onKeyDown="if (event.keyCode == 13) {
                                seleccionarEtiqueta('listado_nueva_direccion_etiqueta');
                            }" />
                                            <div id="listado_nueva_direccion_etiqueta" class="listado_busquedas" style="float:left; width: 210px; margin-top: 108px; max-height: 160px; overflow: auto;"></div>
                                            <div id="nueva_direccion_etiquetas_listado" style="float:left; width:100%; height:144px; overflow:auto; margin-top:20px;"></div>
                                        </div>
                                        <!--<div id="listado_nuevo_envio_etiqueta" style="float:left; width:189px; height:144px; overflow:auto; margin-top:20px;"></div>-->
                                        <!--integracion PW fin nuevo div padre agregado-->
                                        <!--integracion PW nuevo div agregado-->
                                        <div id="divPadreContenidoWizardSiPallet" style="display: none">
                                            <div id="numeroDePaletsWizard" style="float:left; margin-top: 7px;">Número de palets</div>
                                            <input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets" id="nuevo_envio_bultos_palets" min="1" style="width:60px; float:left; margin-left:20px;" value="1" onClick="dibujar_resumen_bultos(this.value, 'nuevo_envio_bultos_palets');
                            actualizaNumeroPalets(this.value);" onKeyUp="if (event.keyCode == 13) {
                            dibujar_resumen_bultos(this.value, 'nuevo_envio_bultos_palets');
                            actualizaNumeroPalets(this.value);
                            focoPalet(1);
                        }" onblur="actualizaNumeroPalets(this.value);
                        focoPalet(1);" onChange="dibujar_resumen_bultos(this.value, 'nuevo_envio_bultos_palets');" />
                                        </div>
                                        <!--integracion PW fin nuevo div agregado-->
                                        <!--integracion PW id agregada al div ya existente + modificacion-->
                                        <div id="divEspacioWizard" style="float:left; width:100%; height:88px;">&nbsp;
                                            <div id="detalleNumeroDePaletsWizard" style="width: 100%; float: left;display: none; height: 205px;overflow-y: auto;">
                                                <div id="numeroDePaletsWizardMasInfo" style="float:left; margin-top: 7px;font-weight: 900;width: 100%;margin-bottom: 10px;">Más info</div>
                                                <!--//el peso del primer palet-->
                                                <div style="float:left; margin-top: 7px;">Peso (Kg)</div>
                                                <input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_peso_0" id="nuevo_envio_bultos_palets_peso_0" numero="1" min="1" style="width:50px; float:left; margin-left:20px;" value="100" step="1" onKeyUp="if (event.keyCode == 13) {
                            focoSiguienteAlto(1);
                        }" onchange="cambiaCuadroInfoPeso(0)" />
                                                <!--//el alto del primer palet-->
                                                <div style="float:left; margin-top: 7px; margin-left: 20px;">Alto (Cm)</div>
                                                <input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_alto_0" id="nuevo_envio_bultos_palets_alto_0" numero="1" min="1" style="width:50px; float:left; margin-left:20px;" value="80" onKeyUp="if (event.keyCode == 13) {
                        focoSiguientePalet(1);
                    }" onchange="cambiaCuadroInfoAlto(0)" />
                                                <!--//la zona que muestra las medidas y la info del palet-->
                                                <div id="divInfopalet_0" style="width: 135px; background-color: #f0f0f1; float: left; margin-left: 10px;padding-right:5px; padding-left: 5px;">
                                                    <div id="divInfoPaletTitulo_0" style="font-weight: 900">Mini quarter palet</div>
                                                    <div id="divInfoPaletMedidas_0" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>
                                                </div>
                                            </div>


                                        </div>

                                        <!--//integracion PW fin div-->
                                        <!--
                                                <div style="float:left; width:100%; margin-top:45px; font-family:'negrita', 'negritaIE'">Más info. (opcional)</div>
                                                <div style="float:left; width:100%; margin-top:15px; font-size:12px;">
                                                    <div style="float:left; margin-left: 112px;">Peso (Kg)</div>
                                                    <div style="float:left; margin-left: 50px;">Alto (Cm)</div>
                                                    <div style="float:left; margin-left: 49px;">Ancho (Cm)</div>
                                                   <div style="float:left; margin-left: 32px;">Largo (Cm)</div>
                                                </div>
                                                <div id="nuevo_envio_bultos_resumen" style="float:left; width:100%; margin-top:7px; height: 232px;; overflow:auto;">
                                                    <div id="nuevo_envio_bulto_'+ i +'" style="float:left; margin-bottom: 20px;">
                                                        <div style="float:left; margin-top: 8px;"><img src="img/bulto.png" width="16" height="19" /></div>
                                                        <div style="float:left; margin-top: 8px; margin-left: 8px; width: 66px; font-family:'negrita', 'negritaIE'">Bulto 1</div>
                                                        <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_peso_0" id="nuevo_envio_peso_0" min="1" onblur="nuevo_envio_editar_bulto(0,'peso')" style="width:55px; float:left; margin-left:20px;" value="1"/>
                                                        <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_alto_0" id="nuevo_envio_alto_0" min="0" onblur="nuevo_envio_editar_bulto(0,'alto')" style="width:55px; float:left; margin-left:20px;" value="0"/>
                                                        <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_ancho_0" id="nuevo_envio_ancho_0" min="0" onblur="nuevo_envio_editar_bulto(0,'ancho')" style="width:55px; float:left; margin-left:20px;" value="0"/>
                                                        <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_largo_0" id="nuevo_envio_largo_0" min="0" onblur="nuevo_envio_editar_bulto(0,'largo')" style="width:55px; float:left; margin-left:20px;" value="0"/>
                                                   </div>
                                                </div>
                                            -->
                                        <button id="boton_nuevo_envio_siguiente_dimensiones" class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="compruebaServiciosPaletWz2();">Siguiente</button>
                                        <button class="boton" style="float:right; margin-top: 20px; margin-right:20px;" onClick="nuevo_envio_scroll(-1508, true)">Atrás</button>
                                    </div>
                                </div>



                                <!--menu servicio fijo-->
                                <!--menu servicio fijo-->
                                <!--menu servicio fijo-->
                                <!--menu servicio fijo-->

                                <div id="nuevo_envio_paso_fijo" style="float:left; width:358px; margin-left:0px;transition: margin-left .4s;height: 446px;">
                                    <div id="mensaje_tipo_directo_fijo" style="float: left;margin-top: 15px;margin-bottom: 15px;padding: 10px;width: 350px;">
                                        Servicio de mensajero en exclusiva durante media jornada, todo un día o mensual.
                                    </div>
                                    <div style="float: left;margin-top: 15px;margin-bottom: 15px;padding: 10px;width: 350px;font-size: 18px;color: #29C1F0;font-weight: 900;">
                                        Actualmente no tienes ningún servicio con mensajero dedicado.
                                    </div>
                                    <div style="width: 100%;float: left;font-size: 18px;color: #29C1F0;font-weight: 900;margin-bottom: 15px;"> </div>
                                    <button id="boton_contrato_directo_fijo" class="boton" style="cursor:pointer;float:left; margin-top: 21px; margin-left:100px;" onClick="muestraMenuContrato();">Contrátalo</button>
                                </div>
                                <div id="divCalendario_padre" style="float:left; width:358px; margin-left:0px;transition: margin-left .4s;height: 447px;display:none;">
                                    <div style="width: 100%;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;margin-top: 10px;">
                                        Tus servicios programados
                                        <div onMouseMove="mostrar_title('Nuevo servicio', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; cursor:pointer;" onClick="muestraMenuContrato();">
                                            <img height="20px" src="img/nuevo_2.png" />
                                        </div>
                                    </div>
                                    <div id="divCalendario" style="float:left; width:358px; margin-left:0px;transition: margin-left .4s;height: 270px;"></div>
                                    <div id="divHorarioCalendario_directo_fijo">
                                        <div style="float:left; margin-left:10px; width:100%; margin-top:10px;">
                                            <div style="float:left; margin-top: 7px;width: 100%;font-weight: 900;margin-bottom: 10px;">Tu horario contratado</div>
                                            <div style="float:left; border:1px solid #c8c9cb; margin-left:38px;">
                                                <div style="float:left; margin-top: 6px; margin-left:6px;">
                                                    <img src="img/reloj.png" width="15" height="15" />
                                                </div>
                                                <input class="solo_numeros" type="text" name="horario_hora_desde_directo_fijo" id="horario_hora_desde_directo_fijo" maxlength="2" placeholder="HH" readonly style="width:19px; float:left; border: 0px" />
                                                <div style="float:left; margin-top: 5px;">:</div>
                                                <input class="solo_numeros" type="text" name="horario_minutos_desde_directo_fijo" id="horario_minutos_desde_directo_fijo" maxlength="2" placeholder="MM" readonly style="width:23px; float:left; border: 0px" />
                                            </div>
                                            <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;margin-left:4px;">&nbsp;</div>
                                            <div style="float:left; border:1px solid #c8c9cb; margin-left:5px;">
                                                <div style="float:left; margin-top: 6px; margin-left:6px;">
                                                    <img src="img/reloj.png" width="15" height="15" />
                                                </div>
                                                <input class="solo_numeros" type="text" name="horario_hora_hasta_directo_fijo" id="horario_hora_hasta_directo_fijo" maxlength="2" placeholder="HH" readonly style="width:19px; float:left; border: 0px" />
                                                <div style="float:left; margin-top: 5px;">:</div>
                                                <input class="solo_numeros" type="text" name="horario_minutos_hasta_directo_fijo" id="horario_minutos_hasta_directo_fijo" maxlength="2" placeholder="MM" readonly style="width:23px; float:left; border: 0px" />
                                            </div>
                                        </div>
                                    </div>
                                    <div id="divAgregarDestinosAdiaSeleccionado" class="onoffswitch" style="margin-top:30px;float: left;margin-left: 48px;">
                                        <input type="checkbox" name="inputAgregarDestinosAdiaSeleccionado" class="onoffswitch-checkbox" id="inputAgregarDestinosAdiaSeleccionado" onchange="toggleAddDirecciones();" />
                                        <label class="onoffswitch-label" for="inputAgregarDestinosAdiaSeleccionado">
                                            <span class="onoffswitch-inner"></span>
                                            <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                    <div id="textoAgregarDestinosAdiaSeleccionado" style="float:left;margin-top: 32px; margin-left:10px;position: relative">Añadir una ruta al día seleccionado</div>
                                    <div id="divVerDestinosAdiaSeleccionado">
                                        <button class="boton" style="margin-top: 90px;margin-left: 102px;" onclick="verDestinosDirectoFijo(diaClickado);">Ver/Editar destinos</button>
                                    </div>

                                </div>
                                <div id="divDestinosFijo_padre" style="float:left; width:716px; margin-left:0px;">
                                    <div style="width: 358px;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;margin-top: 5px;">
                                        Día de ruta
                                        <div onMouseMove="mostrar_title('Nuevo servicio', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right;cursor:pointer;" onClick="muestraMenuContrato">
                                            <img height="20px" src="img/nuevo_2.png" />
                                        </div>
                                        <div onMouseMove="mostrar_title('Volver a calendario', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right;margin-right:10px;cursor:pointer;" onClick="muestraCalendario();grabaCambios();">
                                            <img height="20px" src="img/fecha3.png" />
                                        </div>
                                    </div>

                                    <div id="textoFechaInicioRutaFijo" style="width: 358px;"></div>
                                    <div style="width: 100%;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;margin-top: 10px;">Origen</div>
                                    <div style="float:left; width:358px;">
                                        <div id="nuevo_origen_fijo" style="float:left; width:300px; height:380px; position:absolute; background:#FFF; display:none"></div>
                                        <div id="nuevo_envio_direcciones_origen_fijo" placeholder="Dirección de origen" style="float:left; width:100%;overflow:auto;">
                                            <input type="text" id="editar_remitente_remitente_d_show_fijo" readonly="" class="input_buscar" placeholder="Origen" style="width:calc(100% - 25px); float:left;" onclick="verNuevoOrigen_fijo();" />
                                        </div>
                                        <!--<div id="nuevo_directo_nuevo_origen" style="float:left; cursor: pointer;color:#1ac1f0;"><img src="img/nuevo_2.png" /> <a style="vertical-align: super;text-decoration: underline;">Otra dirección de origen</a></div>-->
                                        <div style="float: left;">
                                            <div style="width: 100%;float: left;font-size: 18px;color: #A9A9AB;font-weight: 900;margin-bottom: 15px;margin-top: 25px;">
                                                Paradas
                                                <div onMouseMove="mostrar_title('Nueva parada', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right;margin-left:10px;cursor:pointer;" onClick="abrir_nuevo_direccion_destino_fijo('listado_buscar_destinatario');">
                                                    <img onclick="abrir_nuevo_direccion_destino_fijo('listado_buscar_destinatario');" style="cursor: pointer" src="img/nuevo_2.png" />
                                                    <!--<img onclick="$('#importar_envio_fichero_d').click(); subir_fichero_directo();" style="cursor: pointer" src="img/flecha_arriba2.png"/>-->
                                                </div>
                                                <form enctype="multipart/form-data" id="formulario_importar_envios_d" method="post">
                                                    <input type="file" name="importar_envio_fichero_d" id="importar_envio_fichero_d" style="display:none;" />
                                                </form>
                                            </div>
                                        </div>
                                        <div id="destinatarios_agregados_fijo" style="float:left; width:100%; height: 200px; overflow-y:auto; display: none;"></div>
                                        <div id="divGrabarCambiosDestinos" style="display: none;width: 100%;float: left;">
                                            <button class="boton" style="margin-top: 9px;margin-left: 102px;" onclick="muestraCalendario();grabaCambios();">Guardar cambios</button>
                                        </div>
                                        <div id="inputVolverAOrigen_fijo" class="onoffswitch" style="display: none;margin-top:0px;position: relative; float: left;">
                                            <input type="checkbox" name="idaYVuelta_fijo" class="onoffswitch-checkbox" />
                                            <label class="onoffswitch-label" for="idaYVuelta_fijo">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                        </div>
                                        <div id="textVolverAOrigen_fijo" style="display: none;float:left;margin-top: 0px; margin-left:10px;position: relative">Volver a origen</div>
                                        <div id="inputRutaOptima_fijo" class="onoffswitch" style="display: none;margin-top:0px;position: relative; float: left; margin-left: 5px;">
                                            <input type="checkbox" name="rutaOptima_fijo" class="onoffswitch-checkbox" id="rutaOptima_fijo" />
                                            <label class="onoffswitch-label" for="rutaOptima_fijo">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!--SEGUNDA PESTAÑA-->
                                <!--SEGUNDA PESTAÑA-->
                                <!--SEGUNDA PESTAÑA-->

                            </div>

                        </div>


                        <div style="float:left; width:0;height: 0; display: none;">
                            <div style="float:left;width: 100%;font-weight: 900;margin-top: -3px;margin-bottom: 17px;font-size: 16px;">
                                Resumen
                            </div>
                            <!--                                <div style="float:left; width: 100%; font-family:'negrita', 'negritaIE'">Origen</div>
                                
                                                                <div style="float:left; width:754px;">
                                                                    <div id="resumenDireccionOrigen" style="float:left; width: 100%; margin-top:5px;margin-bottom: 10px;"></div>
                                                                </div>
                                                                <div style="float:left; width: 100%; font-family:'negrita', 'negritaIE'; margin-bottom: 5px;">Paradas</div>-->
                            <div style="width: 754px; overflow: hidden; height: 317px;">
                                <div id="divMapasResumen" style="float:left; display: flex;height: 300px;"></div>
                            </div>
                            <div id="divMapasResumenAtrasAlante" style="width: 100%; float: left;text-align: end; user-select: none;margin-top: 5px;">
                                <span class="link-boton" onclick="resumenAnterior()" style="cursor:pointer;">
                                    < Anterior </span> &nbsp;&nbsp; <span class="link-boton" style="cursor:pointer;" onclick="resumenSiguiente()">Siguiente >
                                        </span>
                            </div>

                            <!--                                <div id="divResumenDatos" style="float: left; width: 100%; height: 60px; background-color: #f0f0f1;margin-top: 4px;">
                                                                    <div style="width: 25%; float: left;">
                                                                        <img src="img/resumen_peso.png" height="25px" style="float: left;padding-top: 15px;padding-left: 15px;padding-right: 10px;" />
                                                                        <span style="width: 70%;float: left;margin-top: 15px;font-weight: 900;margin-bottom: 10px;">Distancia</span>
                                                                        <span id="divResumenDatosKM" style="width: 100%;float: left;margin-left:47px;">27.4 km</span>
                                                                    </div>
                                                                    <div style="width: 25%; float: left;">
                                                                        <img src="img/hora.png" height="25px" style="float: left;padding-top: 15px;padding-left: 15px;padding-right: 10px;" />
                                                                        <span style="width: 70%;float: left;margin-top: 15px;font-weight: 900;margin-bottom: 10px;">Tiempo</span>
                                                                        <span id="divResumenDatosTIEMPO" style="width: 100%;float: left;margin-left: 48px;">27.4 km</span>
                                                                    </div>
                                                                    <div style="width: 25%; float: left;">
                                                                        <img src="img/paradas.png" height="25px" style="float: left;padding-top: 15px;padding-left: 15px;padding-right: 10px;" />
                                                                        <span style="width: 70%;float: left;margin-top: 15px;font-weight: 900;margin-bottom: 10px;">Paradas</span>
                                                                        <span id="divResumenDatosPARADAS" style="width: 100%;float: left;margin-left:50px;">27.4 km</span>
                                                                    </div>
                                                                    <div style="width: 25%; float: left;">
                                                                        <img src="img/precio.png" height="25px" style="float: left;padding-top: 15px;padding-left: 15px;padding-right: 10px;" />
                                                                        <span style="width: 70%;float: left;margin-top: 15px;font-weight: 900;margin-bottom: 10px;">Precio</span>
                                                                        <span id="divResumenDatosPRECIO" style="width: 100%;float: left;margin-left:50px;">27.4 km</span>
                                                                    </div>
                                                                </div>-->



                            <div style="float:left; width:367px; margin-left:20px;" class="invisible">
                                <div id="mapa_destino" style="float:left; width: 367px; height:190px; background:#fff; margin-top:17px;"></div>

                                <div id="mapa_destino_posicion_orientativa" style="float:left; width:367px; background:#ffc900; color:#FFF; display:none;">
                                    <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                                    <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">La posicion mostrada es orientativa</div>
                                </div>

                                <div style="float:left; width: 367px; height:70px; background:#f0f0f1;">
                                    <div style="float:left; margin-top:17px; margin-left:12px;"><img src="img/resumen_destino.png" width="19" height="15" /></div>
                                    <div id="nuevo_envios_resumen_destino_resumen" style="float:left; margin-left:11px; color:#4f5053; width: 310px; margin-top: 17px;"></div>
                                </div>
                            </div>



                            <div class="invisible" style="float:left; width: 100%; height:70px; background:#f0f0f1; margin-top:20px;">
                                <div style="float:left; margin-top:17px; margin-left:12px;"><img src="img/resumen_peso.png" width="16" height="19" /></div>
                                <div id="nuevo_envios_resumen_peso_resumen" style="float:left; margin-left:14px; color:#4f5053; margin-top: 17px; width:345px;"></div>

                                <div style="float:left; margin-top:17px;"><img src="img/resumen_servicio.png" width="19" height="15" /></div>
                                <div id="nuevo_envios_resumen_servicio_resumen" style="float:left; margin-left:11px; color:#4f5053; margin-top: 17px;"></div>

                                <div id="nuevo_envio_resumen_mas_info" style="float:left; margin-left:387px; margin-top:5px; color:#1ac1f0; text-decoration:underline; cursor:pointer;">
                                    <div style="float:left; cursor:pointer" onClick="abrir_preview_albaran()">+ info</div>
                                </div>
                            </div>

                            <!--Integracion PW-->
                            <button id="nuevo_envio_grabar" class="boton" style="float:right; margin-top: 15px; margin-right:1px;" onClick="pre_grabarNuevoDirecto();">Confirmar</button>
                            <button id="nuevo_envio_grabar_atras" class="boton" style="float:right; margin-top: 15px; margin-right:20px;" onClick="nuevo_envio_scroll(-1508, false);
                                                                $('#divFormularioNuevoDirecto').animate({marginLeft: '0px'}, 400);">Atrás</button>
                            <div id="nuevo_envio_mensaje_grabado" style="float:left; width: 754px; background:#b4d143; position:absolute; margin-top:448px; color:#FFF; display:none">
                                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Albarán grabado con éxito</div>
                            </div>
                        </div>
                    </div>
                </div>












                <div id="nuevo_envio_formulario_formulario" style="float:left; width:754px; display:none;">
                    <div>
                        <input class="input" type="text" value="ESPAÑA" id="nuevo_envio_formulario_pais_destino" placeholder='Pais' style="float: left; width: 337px; margin-right: 20px;" />
                        <div id="selectorPaisesnuevo_envio_formulario_pais_destino"></div>
                    </div>
                    <select id="nuevo_envio_formulario_tipo" class="select" style="float: left; width: 100px;margin-right: 20px; display: none">
                        <option idOption='0' selected="selected">Todos</option>
                        <option idOption='2'>Paqueteria</option>
                        <option idOption='3'>Paleteria</option>
                    </select>

                    <input class="input_fecha" type="text" name="nuevo_envio_formulario_fecha" id="nuevo_envio_formulario_fecha" style="width:145px; float:left; margin-top: 20px; margin-right: 20px;" value="<?php echo $fechaActual; ?>" onChange="document.getElementById('nuevo_envio_formulario_departamento_nombre').focus();" />

                    <!--NORMAL-->
                    <!--<input class="input_buscar" type="text" name="nuevo_envio_formulario_departamento_nombre" id="nuevo_envio_formulario_departamento_nombre" placeholder="Departamento" <?php if ($_SESSION["idDepartamento"] != '') { ?> disabled="disabled" <?php } ?> style="width:330px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                        document.getElementById('listado_formulario_buscar_departamento').style.display = 'none';
                                    }" onKeyup="if (event.keyCode == 13) {
                                                document.getElementById('nuevo_envio_formulario_referencia').focus();
                                            } else if (event.keyCode == 8) {
                                                nuevoDirectoDepartamento = '';
                                                buscar_departamento(this.value, 'listado_formulario_buscar_departamento');
                                            } else {
                                                buscar_departamento(this.value, 'listado_formulario_buscar_departamento')
                                            }" onBlur="if (nuevoDirectoDepartamento == '') {
                                                        document.getElementById('nuevo_envio_formulario_departamento_nombre').value = '';
                                                    }"/>

                            <div onMouseMove="mostrar_title('Departamentos', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="if (departamentoLigado == '') {
                                        abrir_departamentos('listado_formulario_buscar_departamento');
                                    }"><img src="img/listado.png" width="15" height="13" /></div>
                            <div id="listado_formulario_buscar_departamento" class="listado_busquedas" style="float:left; width: 350px; margin-top: 80px; max-height: 366px; overflow: auto;margin-left: 187px;"></div>


                            <input class="input" type="text" name="nuevo_envio_formulario_referencia" id="nuevo_envio_formulario_referencia" placeholder="Referencia" style="width:150px; float:right; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                        if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '0px') {
                                        } else if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '-754px') {
                                            document.getElementById('nuevo_envio_formulario_remitente').focus();
                                        } else if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '-1508px') {
                                            document.getElementById('nuevo_envio_formulario_buscar_destinatario').focus();
                                        } else if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '-2262px') {
                                            document.getElementById('nuevo_envio_formulario_bultos').focus();
                                        }
                                    }"/>-->

                    <!--NORMAL-->



                    <!--CENTRO DE COSTE COMENTADO!!!-->
                    <input class="input" type="text" name="nuevo_envio_formulario_referencia" id="nuevo_envio_formulario_referencia" placeholder="Referencia" style="width:150px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                    if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '0px') {
                                } else if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '-754px') {
                                document.getElementById('nuevo_envio_formulario_remitente').focus();
                            } else if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '-1508px') {
                            document.getElementById('nuevo_envio_formulario_buscar_destinatario').focus();
                        } else if (document.getElementById('nuevo_envio_formulario_paso').style.marginLeft == '-2262px') {
                        document.getElementById('nuevo_envio_formulario_bultos').focus();
                    }
                }" />

                    <div style="float: left">
                        <input class="input_buscar" style="width: 130px; margin-top: 20px; margin-left: 20px; float: left;font-size: 12px;" type="text" name="nuevo_envio_formulario_departamento_nombre" id="nuevo_envio_formulario_departamento_nombre" placeholder="Departamento" <?php if ($_SESSION["idDepartamento"] != '') { ?> disabled="disabled" <?php } ?> style="width:330px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                    document.getElementById('listado_formulario_buscar_departamento').style.display = 'none';
                }" onKeyup="if (event.keyCode == 13) {
                document.getElementById('nuevo_envio_formulario_referencia').focus();
            } else if (event.keyCode == 8) {
            nuevoDirectoDepartamento = '';
            buscar_departamento(this.value, 'listado_formulario_buscar_departamento');
        } else {
        buscar_departamento(this.value, 'listado_formulario_buscar_departamento')
    }" onBlur="if (nuevoDirectoDepartamento == '') {
    document.getElementById('nuevo_envio_formulario_departamento_nombre').value = '';
}" />

                        <div onMouseMove="mostrar_title('Departamentos', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="if (departamentoLigado == '') {
abrir_departamentos('listado_formulario_buscar_departamento');
}"><img src="img/listado.png" width="15" height="13" /></div>
                        <div id="listado_formulario_buscar_departamento" class="listado_busquedas" style="float:left; width: 150px; margin-top: 50px; max-height: 366px; overflow: auto;margin-left: 20px;"></div>

                    </div>
                    <?php
                    if ($_SESSION["idCliente"] == '50015' || $_SESSION['demo'] == "true" || $_SESSION['demo'] == true) {
                    ?>
                        <div style="float: left;">
                            <input type="text" class="input_buscar" placeholder="Centro de coste" name="nuevo_envio_formulario_centro_de_coste" id="nuevo_envio_formulario_centro_de_coste" class="input" style="width: 130px;float:left;margin-top: 20px; margin-left: 20px;" />
                            <div onMouseMove="mostrar_title('Centros de coste', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="abrir_centros_coste('listado_nuevo_envio_formulario_centro_de_coste');">
                                <img src="img/listado.png" width="15" height="13" />
                            </div>
                            <div id="listado_nuevo_envio_formulario_centro_de_coste" class="listado_busquedas" style="float:left; width: 150px; margin-top: 50px; max-height: 366px; overflow: auto;margin-left: 20px;font-size: 10px;"></div>
                        </div>
                    <?php
                    }
                    ?>

                    <div style="float:left; width:100%; margin-top:20px; margin-bottom:20px;">
                        <div id="boton_nuevo_envio_formulario_origen_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Origen</div>
                        <div id="boton_nuevo_envio_formulario_origen_no" onClick="nuevo_envio_formulario_scroll(0);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px; display:none">Origen</div>

                        <div id="boton_nuevo_envio_formulario_remitente_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; margin-left:30px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Remitente</div>
                        <div id="boton_nuevo_envio_formulario_remitente_no" onClick="nuevo_envio_formulario_scroll(-754);" style="float:left; font-family:'negrita', 'negritaIE'; margin-left:30px; cursor:pointer; padding:13px; display:none;">Remitente</div>

                        <div id="boton_nuevo_envio_formulario_destino_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; margin-left:30px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Destino</div>
                        <div id="boton_nuevo_envio_formulario_destino_no" onClick="nuevo_envio_formulario_scroll(-1508);" style="float:left; font-family:'negrita', 'negritaIE'; margin-left:30px; cursor:pointer; padding:13px;  ">Destino</div>

                        <div id="boton_nuevo_envio_formulario_otros_si" style="float:left; margin-left:25px; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;  display:none">
                            <div style="float:left; font-family:'negrita', 'negritaIE';">Otros datos</div>
                            <div style="float:left; font-size:12px; margin-left:3px;">(opcionales)</div>
                        </div>
                        <div id="boton_nuevo_envio_formulario_otros_no" onClick="nuevo_envio_formulario_scroll(-2262);" style="float:left; margin-left:25px; cursor:pointer; padding:13px;">
                            <div style="float:left; font-family:'negrita', 'negritaIE';">Otros datos</div>
                            <div style="float:left; font-size:12px; margin-left:3px;">(opcionales)</div>
                        </div>

                        <!--Integracion PW-->
                        <div id="boton_nuevo_envio_formulario_tags_si" style="float:left; margin-left:25px; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;  display:none">
                            <div style="float:left; font-family:'negrita', 'negritaIE';">Tags</div>
                        </div>
                        <div id="boton_nuevo_envio_formulario_tags_no" onClicks="nuevo_envio_formulario_scroll(-3016);" style="float:left; margin-left:25px; cursor:pointer; padding:13px;">
                            <div style="float:left; font-family:'negrita', 'negritaIE';">Tags</div>
                        </div>
                        <!--Integracion PW-->

                    </div>




                    <div style="float:left; width:754px; overflow:hidden;">
                        <div id="nuevo_envio_formulario_paso" style="float:left; width:3770px; margin-left:-1508px;">
                            <div id="nuevo_envio_formulario_direcciones_origen" style="float:left; width:754px; height:265px; overflow:auto;">

                            </div>



                            <div style="float:left; width:754px;">
                                <input class="input_buscar" type="text" name="nuevo_envio_formulario_remitente" id="nuevo_envio_formulario_remitente" placeholder="Remitente" style="width:731px; float:left;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_envio_formulario_cp_remitente').focus();
        }" />

                                <input class="input_buscar" type="text" name="nuevo_envio_formulario_cp_remitente" id="nuevo_envio_formulario_cp_remitente" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
        document.getElementById('listado_formulario_buscar_codigo_postal_origen').style.display = 'none';
    }" onKeyUp="if (event.keyCode == 8) {
    document.getElementById('nuevo_envio_formulario_poblacion_remitente').value = '';
    buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_origen');
} else if (event.keyCode == 13) {
seleccionar_poblacion_intro(this.value, 'listado_formulario_buscar_codigo_postal_origen')
} else {
buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_origen')
}" onBlur="if (document.getElementById('nuevo_envio_formulario_cp_remitente').value == '') {
document.getElementById('nuevo_envio_formulario_poblacion_remitente').value = '';
}" />
                                <input class="input" type="text" name="nuevo_envio_formulario_poblacion_remitente" id="nuevo_envio_formulario_poblacion_remitente" placeholder="Población" style="width:255px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" />
                                <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="abrir_poblaciones('listado_formulario_buscar_codigo_postal_origen')"><img src="img/listado.png" width="15" height="13" /></div>
                                <div id="listado_formulario_buscar_codigo_postal_origen" class="listado_busquedas" style="float:left; width: 427px; margin-top: 80px; max-height: 204px; overflow: auto;"></div>

                                <input class="input" type="text" name="nuevo_envio_formulario_direccion_remitente" id="nuevo_envio_formulario_direccion_remitente" placeholder="Dirección" style="width:256px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('nuevo_envio_formulario_pais_remitente').focus();
}" />


                                <div>
                                    <input class="input" type="text" name="nuevo_envio_formulario_pais_remitente" id="nuevo_envio_formulario_pais_remitente" placeholder="Pais" readonly="readonly" style="width:97%; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('nuevo_envio_formulario_telefono_remitente').focus();
}" />
                                    <div id="selectorPaisesnuevo_envio_formulario_pais_remitente"></div>
                                </div>


                                <input class="input" type="text" name="nuevo_envio_formulario_telefono_remitente" id="nuevo_envio_formulario_telefono_remitente" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('nuevo_envio_formulario_email_remitente').focus();
}" />
                                <input class="input" type="text" name="nuevo_envio_formulario_email_remitente" id="nuevo_envio_formulario_email_remitente" placeholder="Email" style="width:579px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
document.getElementById('boton_nuevo_envio_formulario_guardar').focus();
}" />
                            </div>


                            <div style="float:left; width:754px;">
                                <input class="input_buscar" type="text" name="nuevo_envio_formulario_buscar_destinatario" id="nuevo_envio_formulario_buscar_destinatario" placeholder="Destinatario" style="width:731px; float:left;" onkeydown="if (event.keyCode == 9) {
        document.getElementById('listado_formulario_buscar_destinatario').style.display = 'none';
    }" onkeydown="if (event.keyCode == 9) {
        document.getElementById('listado_formulario_buscar_destinatario').style.display = 'none';
    }" onkeyup="if (event.keyCode == 13) {
        paisAnterior = $('#nuevo_envio_formulario_pais_destino').val()
        seleccionar_destinatario_intro(this.value, 'listado_formulario_buscar_destinatario');
        document.getElementById('nuevo_envio_formulario_cp_destino').focus();
        buscar_destinatario_nuevo_envio('', 'listado_formulario_buscar_destinatario')
    } else {
        buscar_destinatario_nuevo_envio(this.value, 'listado_formulario_buscar_destinatario')
    }" />
                                <div id="listado_formulario_buscar_destinatario" class="listado_busquedas" style="float:left; width: 751px; margin-top:30px; max-height: 256px; overflow: auto;"></div>

                                <input class="input_buscar" type="text" name="nuevo_envio_formulario_cp_destino" id="nuevo_envio_formulario_cp_destino" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
    document.getElementById('listado_formulario_buscar_codigo_postal_destino').style.display = 'none';
}" onKeyUp="nuevoDirectoIdZona = '';
nuevoDirectoIdProvincia = '';
nuevoDirectoIdAgencia = '';
nuevoDirectoKms = 0;
nuevoDirecto830 = 0;
nuevoDirectoIdRuta = rutaPredeterminada;
if (event.keyCode == 8) {

document.getElementById('nuevo_envio_formulario_poblacion_destino').value = '';
buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_destino')

} else if (event.keyCode == 13) {

if (permiteCanlizar) {

seleccionar_poblacion_intro(this.value, 'listado_formulario_buscar_codigo_postal_destino')

} else {

document.getElementById('nuevo_envio_formulario_poblacion_destino').focus();
}

} else {

buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_destino')

}" onBlur="if (document.getElementById('nuevo_envio_formulario_cp_destino').value == '') {

document.getElementById('nuevo_envio_formulario_poblacio_destino').value = ''

}" />

                                <input class="input" type="text" name="nuevo_envio_formulario_poblacion_destino" id="nuevo_envio_formulario_poblacion_destino" placeholder="Población" style="width:255px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" onKeyUp="if (event.keyCode == 13) {

document.getElementById('nuevo_envio_formulario_direccion_destino').focus();
}" />

                                <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="abrir_poblaciones('listado_formulario_buscar_codigo_postal_destino')"><img src="img/listado.png" width="15" height="13" /></div>

                                <div id="listado_formulario_buscar_codigo_postal_destino" class="listado_busquedas" style="float:left; width: 427px; margin-top: 80px; max-height: 204px; overflow: auto;"></div>



                                <input class="input" type="text" name="nuevo_envio_formulario_direccion_destino" id="nuevo_envio_formulario_direccion_destino" placeholder="Dirección" style="width:256px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {

document.getElementById('nuevo_envio_formulario_telefono_destino').focus();
}" />



                                <input class="input" type="text" name="nuevo_envio_formulario_telefono_destino" id="nuevo_envio_formulario_telefono_destino" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {

document.getElementById('nuevo_envio_formulario_movil_destino').focus();
}" />

                                <input class="input" type="text" name="nuevo_envio_formulario_movil_destino" id="nuevo_envio_formulario_movil_destino" placeholder="Móvil" style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {

document.getElementById('nuevo_envio_formulario_email_destino').focus();
}" />



                                <input class="input" type="text" name="nuevo_envio_formulario_email_destino" id="nuevo_envio_formulario_email_destino" placeholder="Email" style="width:426px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {

document.getElementById('nuevo_envio_formulario_observaciones_destino').focus();
}" />



                                <input class="input" type="text" name="nuevo_envio_formulario_observaciones_destino" id="nuevo_envio_formulario_observaciones_destino" placeholder="Observaciones" style="width:731px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {

document.getElementById('boton_nuevo_envio_formulario_guardar').focus();
}" />





                                <input class="input" type="text" name="nuevo_envio_formulario_codigo_destinatario" id="nuevo_envio_formulario_codigo_destinatario" placeholder="Cód. destino" style="width:110px; float:right; margin-top:20px; margin-left:20px; display:none" />

                                <div style="float: right; margin-top:30px; height:20px;"><input type="checkbox" name="nuevo_envio_formulario_guardar" id="nuevo_envio_formulario_guardar" onChange="if (document.getElementById('nuevo_envio_formulario_guardar').checked == true) {

    document.getElementById('nuevo_envio_formulario_codigo_destinatario').style.display = 'block'

} else {

document.getElementById('nuevo_envio_formulario_codigo_destinatario').style.display = 'none'

}" /><label class="label" style="width:165px;" for="nuevo_envio_formulario_guardar">Guardar en mis contactos</label></div>

                            </div>





                            <!--integracion PW nuevo div padre agregado-->
                            <div style="float:left; width:754px;">
                                <div id="divPadreContenidoClasicoNoPallet" style="float: left;width: 754px;">
                                    <!--integracion PW fin nuevo div padre agregado-->
                                    <div style="float:left; width:754px;" class="invisible">
                                        <div style="float:left; margin-top: 7px;">Número de bultos</div>
                                        <input class="input solo_numeros" type="number" name="nuevo_envio_formulario_bultos" id="nuevo_envio_formulario_bultos" min="1" style="width:60px; float:left; margin-left:20px;" value="1" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('nuevo_envio_formulario_peso_total').focus();
        }" />
                                        <div style="float:left; margin-top: 7px; margin-left:85px;">Peso total</div>
                                        <div style="float:left; margin-left:20px;" lang="en-US">
                                            <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_peso_total" id="nuevo_envio_formulario_peso_total" min="1" value="1" step="any" style="width:60px;" onKeyUp="if (event.keyCode == 13) {
            document.getElementById('boton_nuevo_envio_formulario_guardar').focus();
        }" />
                                        </div>
                                        <div id="divEspacioClasico" style="float:left; width:100%; height:14px;">&nbsp;</div>
                                        <div style="float:left; margin-top:20px;" lang="en-US">
                                            <div style="float:left;margin-right: 20px;margin-top: 6px;">Reembolso (€)</div>
                                            <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_reembolso" id="nuevo_envio_formulario_reembolso" min="0" value="0" step="any" style="width:80px;" onKeyUp="if (event.keyCode == 13) {
        document.getElementById('nuevo_envio_formulario_anticipo').focus();
    }" />
                                        </div>
                                        <div style="float:left; margin-top:20px; margin-left:88.5px;" lang="en-US">
                                            <div style="float:left; margin-right:20px;margin-top: 6px;">Anticipo (€)</div>
                                            <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_anticipo" id="nuevo_envio_formulario_anticipo" min="0" value="0" step="any" style="width:80px;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('nuevo_envio_formulario_valor').focus();
}" onkeydown='if (e.keyCode == 44) {
    return false;
}' />
                                        </div>
                                        <div style="float:left; margin-top:20px;width: 245px;" lang="en-US">
                                            <div style="float:left; margin-right:20px;margin-top: 6px;">Valor asegurado (€)</div>
                                            <input class="input solo_numeros_decimales" type="number" name="nuevo_envio_formulario_valor" id="nuevo_envio_formulario_valor" min="0" value="0" step="any" style="width:80px;" onKeyUp="if (event.keyCode == 13) {
    document.getElementById('boton_nuevo_envio_formulario_guardar').focus();
}" />
                                        </div>
                                        <input class="input" type="text" name="nuevo_envio_formulario_descripcion" id="nuevo_envio_formulario_descripcion" placeholder="Descripción" style="width:97%; float:left; margin-top:20px;" maxlength="80" />
                                        <div style="float:left; width:100%; margin-top:14px;">
                                            <div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_retorno" id="nuevo_envio_formulario_retorno" /><label class="label" style="width:75px;" for="nuevo_envio_formulario_retorno">Retorno</label></div>
                                            <div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_sabado" id="nuevo_envio_formulario_sabado" /><label class="label" style="width:55px;" for="nuevo_envio_formulario_sabado">Sábado</label></div>
                                            <div style="float:left;"><input type="checkbox" name="nuevo_envio_formulario_portes_debidos" id="nuevo_envio_formulario_portes_debidos" /><label class="label" style="width:95px;" for="nuevo_envio_formulario_portes_debidos">Portes debidos</label></div>
                                        </div>
                                        <div style="float:left; width:100%; margin-top:14px;">
                                            <div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_aviso_sms" id="nuevo_envio_formulario_aviso_sms" /><label class="label" style="width:100px;" for="nuevo_envio_formulario_aviso_sms">SMS en destino</label></div>
                                            <div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_aviso_email_destino" id="nuevo_envio_formulario_aviso_email_destino" /><label class="label" style="width:105px;" for="nuevo_envio_formulario_aviso_email_destino">Follow up</label></div>
                                            <div style="float:left;"><input type="checkbox" name="nuevo_envio_formulario_aviso_email_origen" id="nuevo_envio_formulario_aviso_email_origen" /><label class="label" style="width:105px;" for="nuevo_envio_formulario_aviso_email_origen">Email en origen</label></div>
                                        </div>
                                        <div style="float:left; width:100%; margin-top:14px;">
                                            <div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_albaran_cliente" id="nuevo_envio_formulario_albaran_cliente" /><label class="label" style="width:95px;" for="nuevo_envio_formulario_albaran_cliente">Albarán cliente</label></div>
                                            <div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_gestion_origen" id="nuevo_envio_formulario_gestion_origen" /><label class="label" style="width:115px;" for="nuevo_envio_formulario_gestion_origen">Gestión en origen</label></div>
                                            <div style="float:left;"><input type="checkbox" name="nuevo_envio_formulario_gestion_destino" id="nuevo_envio_formulario_gestion_destino" /><label class="label" style="width:120px;" for="nuevo_envio_formulario_gestion_destino">Gestión en destino</label></div>
                                        </div>
                                    </div>
                                </div>





                                <!--integracion PW nuevo div agregado-->
                                <div id="divPadreContenidoClasicoSiPallet" style="display: none; float: left;width: 754px;">
                                    <div id="numeroDePaletsClasico" style="float:left; margin-top: 7px;">Número de palets</div>
                                    <input class="input solo_numeros" type="number" name="nuevo_envio_formulario_bultos_palets" id="nuevo_envio_formulario_bultos_palets" min="1" style="width:60px; float:left; margin-left:20px;" value="1" onClick="actualizaNumeroPaletsClasico(this.value);" onKeyUp="if (event.keyCode == 13) {
    actualizaNumeroPaletsClasico(this.value);
    focoPaletClasico(1);
}" onblur="actualizaNumeroPaletsClasico(this.value);
focoPaletClasico(1);" />
                                </div>
                                <!--integracion PW fin nuevo div agregado-->
                                <!--integracion PW id agregada al div ya existente + modificacion-->
                                <div id="divEspacioClasicoPalet" style="float:left; height:219px;width: 754px;display: none;">&nbsp;
                                    <div id="detalleNumeroDePaletsClasico" style="width: 98%; float: left;display: none; height: 204px;overflow-y: auto;">
                                        <div id="numeroDePaletsClasicoMasInfo" style="float:left; margin-top: 7px;font-weight: 900;width: 100%;margin-bottom: 10px;">Más info</div>
                                        <!--//el peso del primer palet-->
                                        <div style="float:left; margin-top: 7px;">Peso (Kg)</div>
                                        <input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_0" id="nuevo_envio_bultos_palets_clasico_peso_0" numero="1" min="1" style="width:80px; float:left; margin-left:20px;" value="100" step="1" onKeyUp="if (event.keyCode == 13) {
        focoSiguienteAltoClasico(1);
    }" onchange="cambiaCuadroInfoPesoClasico(0)" />
                                        <!--//el alto del primer palet-->
                                        <div style="float:left; margin-top: 7px; margin-left: 20px;">Alto (Cm)</div>
                                        <input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_0" id="nuevo_envio_bultos_palets_clasico_alto_0" numero="1" min="1" style="width:80px; float:left; margin-left:20px;" value="80" onKeyUp="if (event.keyCode == 13) {
    focoSiguientePaletClasico(1);
}" onchange="cambiaCuadroInfoAltoClasico(0)" />
                                        <!--//la zona que muestra las medidas y la info del palet-->
                                        <div id="divInfopaletClasico_0" style="width: 200px; background-color: #f0f0f1; float: left; margin-left: 25px;padding-right:15px; padding-left: 15px; letter-spacing: 1px;">
                                            <div id="divInfoPaletTituloClasico_0" style="font-weight: 900">Mini quarter palet</div>
                                            <div id="divInfoPaletMedidasClasico_0" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>
                                        </div>
                                    </div>
                                    <div id="servicios_complementarios_formulario_palet" style="float:left; width:100%;display:block">
                                        <div style="float:left; width:100%; margin-top:14px;">
                                            <div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_trampilla" id="nuevo_envio_formulario_trampilla" /><label class="label" style="width:150px;" for="nuevo_envio_formulario_trampilla">Trampilla elevadora</label></div>
                                            <!--<div style="float:left; width:307px;"><input type="checkbox" name="nuevo_envio_formulario_citaprevia" id="nuevo_envio_formulario_citaprevia" /><label class="label" style="width:70px;" for="nuevo_envio_formulario_citaprevia">Cita previa</label></div>-->
                                            <div style="float:left;"><input type="checkbox" name="nuevo_envio_formulario_despaletizar" id="nuevo_envio_formulario_despaletizar" /><label class="label" style="width:150px;" for="nuevo_envio_formulario_despaletizar">Entrega despaletizada</label></div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!--//integracion PW fin div-->
                            <!--//integracion PW-->
                            <div style="float:left; width:754px;">
                                <input autocomplete="nope" class="input_nuevo" type="text" name="nueva_direccion_etiquetas3" id="nueva_direccion_etiquetas3" placeholder="Tags" style="width:190px; float:left;" onKeyUp="if (event.keyCode == 13) {
    nueva_etiqueta(this.value, 'listado_nueva_direccion_etiqueta3');
} else {
buscar_etiqueta(this.value, 'listado_nueva_direccion_etiqueta3');
}" onKeyDown="if (event.keyCode == 13) {
seleccionarEtiqueta('listado_nueva_direccion_etiqueta3');
}" />
                                <div id="listado_nueva_direccion_etiqueta3" class="listado_busquedas" style="float:left; width: 210px; margin-top: 30px; max-height: 160px; overflow: auto;"></div>
                                <div id="nueva_direccion_etiquetas_listado3" style="float:left; width:100%; height:144px; overflow:auto; margin-top:20px;"></div>
                            </div>
                            <!--//integracion fin PW-->

                        </div>


                    </div>
                    <div id="nuevo_envio_formulario_avisos" style="color:#FFF; float:left; width: 370px; margin-top: -30px;"></div>



                    <button id="boton_nuevo_envio_formulario_guardar" class="boton" style="float:right; margin-top: 22px; margin-right:1px;" onClick="compruebaServiciosPalet();">Siguiente</button>



                    <div id="nuevo_envio_formulario_mensaje_grabado" style="float:left; width: 754px; background:#b4d143; position:absolute; margin-top:446px; color:#FFF; display:none">

                        <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>

                        <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Albarán grabado con éxito</div>

                    </div>

                </div>

            </div>



        <?php
        }
        ?>














        <div class="xl" id="div_albaranes">

            <div class="titulo">

                <div id="tituloCargarDirectos" style="float:left;">Servicios directos esporádicos</div>



                <div style="float:right; display: none;">

                    <div style="float:left; cursor:pointer" onClick="window.open('https://impackta.com/ayuda-gestionar-envio/')" onMouseMove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img id="ayuda_albaranes_i" src="img/info.png" width="20" height="20" /></div>

                </div>

            </div>

            <div class="subrayado_titulo"></div>



            <div style="float:left; width:100%;">



                <div style="float:right; width:170px; margin-bottom:20px;">

                    <!--<div style="float:right; margin-left:20px; margin-top: 5px; cursor:pointer;"><img src="img/ajustes.png" width="20" height="20" /></div>-->
                    <!-- <div onMouseMove="mostrar_title('Tags', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; margin-left:20px; cursor:pointer;margin-top: 3px;" onClick="mostrar_etiqueta(event.pageY, event.pageX);"><img src="img/etiqueta2.png" width="21" height="20" /></div> -->

                    <!-- <div onMouseMove="mostrar_title('Más filtros', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; margin-left:20px; margin-top: 8px; cursor:pointer;" onClick="$('#albaranes_filtros').fadeToggle(200); -->
                    <!-- $('#etiquetas_filtros').hide()"><img id="boton_abrir_filtros_albaranes" src="img/filtros.png" width="21" height="12" /></div> -->

                    <!-- <div onMouseMove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; margin-left:20px; margin-top: 7px; cursor:pointer;margin-right: 10px;" onClick="window.open('excel_albaranes.php?desde=' + document.getElementById('albaranes_fecha_desde').value + '&hasta=' + document.getElementById('albaranes_fecha_hasta').value + '&albaranDesde=' + document.getElementById('albaranes_numero_desde').value + '&albaranHasta=' + document.getElementById('albaranes_numero_hasta').value + '&portesPagados=' + document.getElementById('albaranes_portes_pagados').checked + '&portesDebidos=' + document.getElementById('albaranes_portes_debidos').checked + '&retorno=' + document.getElementById('albaranes_retorno').checked + '&sabado=' + document.getElementById('albaranes_sabado').checked + '&albaranCliente=' + document.getElementById('albaranes_albaran_cliente').checked + '&avisoSMS=' + document.getElementById('albaranes_sms_destino').checked + '&avisoEmailDestino=' + document.getElementById('albaranes_email_destino').checked + '&avisoEmailOrigen=' + document.getElementById('albaranes_email_origen').checked + '&reembolso=' + document.getElementById('albaranes_reembolso').checked + '&servicio=' + document.getElementById('albaranes_servicio').value + '&pesoDesde=' + document.getElementById('albaranes_peso_desde').value + '&pesoHasta=' + document.getElementById('albaranes_peso_hasta').value + '&bultosDesde=' + document.getElementById('albaranes_bultos_desde').value + '&bultosHasta=' + document.getElementById('albaranes_bultos_hasta').value);"><img src="img/exportar.png" width="15" height="15" /></div> -->

                    <!-- <div onMouseMove="mostrar_title('Imprimir etiquetas', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; margin-left:20px; margin-top: 5px; cursor:pointer;" onClick="if (confirm('Se imprimirán todas las etiquetas asociadas a tus envíos programados. ¿Deseas continuar?.')) { -->

                    <!-- var ventanaetiquetas = window.open('etiquetas_masivas.php?desde=' + document.getElementById('albaranes_fecha_desde').value + '&hasta=' + document.getElementById('albaranes_fecha_hasta').value + '&albaranDesde=' + document.getElementById('albaranes_numero_desde').value + '&albaranHasta=' + document.getElementById('albaranes_numero_hasta').value + '&portesPagados=' + document.getElementById('albaranes_portes_pagados').checked + '&portesDebidos=' + document.getElementById('albaranes_portes_debidos').checked + '&retorno=' + document.getElementById('albaranes_retorno').checked + '&sabado=' + document.getElementById('albaranes_sabado').checked + '&albaranCliente=' + document.getElementById('albaranes_albaran_cliente').checked + '&avisoSMS=' + document.getElementById('albaranes_sms_destino').checked + '&avisoEmailDestino=' + document.getElementById('albaranes_email_destino').checked + '&avisoEmailOrigen=' + document.getElementById('albaranes_email_origen').checked + '&reembolso=' + document.getElementById('albaranes_reembolso').checked + '&servicio=' + document.getElementById('albaranes_servicio').value + '&pesoDesde=' + document.getElementById('albaranes_peso_desde').value + '&pesoHasta=' + document.getElementById('albaranes_peso_hasta').value + '&bultosDesde=' + document.getElementById('albaranes_bultos_desde').value + '&bultosHasta=' + document.getElementById('albaranes_bultos_hasta').value);
                                        setTimeout(function () {
                                            ventanaetiquetas.close();
                                        }, 30000);
                                        var ventana;
                                        setTimeout(function () {
                                            ventana = window.open('borrar_etiquetas_masivas.php');
                                        }, 30000);
                                        setTimeout(function () {
                                            ventana.close();
                                        }, 31000);
                                    }"><img src="img/etiquetas2.png" width="18" height="18" /></div> -->

                    <div onMouseMove="mostrar_title('Exportar a pdf', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; margin-top: 4px; cursor:pointer;margin-right:20px;" onClick="window.open('listado_directos.php?desde=' + document.getElementById('albaranes_fecha_desde').value + '&hasta=' + document.getElementById('albaranes_fecha_hasta').value);"><img src="img/manifiesto2.png" width="15" height="19" /></div>



                    <div id="albaranes_filtros" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:540px; height:225px; margin-left: -375px; margin-top: 30px; display:none">

                        <div style="float:left; width:255px; margin-top:28px; margin-left:9px;">

                            <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px;">Que contenga:</div>



                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_portes_pagados" id="albaranes_portes_pagados" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:95px;" for="albaranes_portes_pagados">Portes pagados</label></div>

                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_sms_destino" id="albaranes_sms_destino" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:80px;" for="albaranes_sms_destino">SMS destino</label></div>



                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_portes_debidos" id="albaranes_portes_debidos" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:95px;" for="albaranes_portes_debidos">Portes debidos</label></div>

                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_email_destino" id="albaranes_email_destino" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:85px;" for="albaranes_email_destino">Email destino</label></div>



                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_retorno" id="albaranes_retorno" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:55px;" for="albaranes_retorno">Retorno</label></div>

                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_email_origen" id="albaranes_email_origen" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:85px;" for="albaranes_email_origen">Email origen</label></div>



                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_sabado" id="albaranes_sabado" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:55px;" for="albaranes_sabado">Sábado</label></div>

                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_reembolso" id="albaranes_reembolso" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:75px;" for="albaranes_reembolso">Reembolso</label></div>



                            <div style="float:left; width:50%; margin-bottom:20px;"><input type="checkbox" name="albaranes_albaran_cliente" id="albaranes_albaran_cliente" onChange="cargar_albaranes();" /><label class="label_oscuro" style="width:95px;" for="albaranes_albaran_cliente">Albarán cliente</label></div>

                        </div>



                        <div style="float:left; width:255px; margin-top:28px; margin-left:12px;">

                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:8px;">Servicio:</div>


                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:8px; width:100%; margin-top: 10px;">Peso:</div>

                            <input class="input_oscuro solo_numeros" type="number" name="albaranes_peso_desde" id="albaranes_peso_desde" onBlur="cargar_albaranes();" placeholder="Desde" style="width:94px; float:left;" />

                            <div style="float:left; width:20px; border-bottom: 1px solid #c8c9cb; margin-top: 14px;"></div>

                            <input class="input_oscuro solo_numeros" type="number" name="albaranes_peso_hasta" id="albaranes_peso_hasta" onBlur="cargar_albaranes();" placeholder="Hasta" style="width:94px; float:left;" />



                            <div style="float:left; font-family:'negrita', 'negritaIE'; margin-bottom:8px; width:100%; margin-top:10px;">Bultos:</div>

                            <input class="input_oscuro solo_numeros" type="number" name="albaranes_bultos_desde" id="albaranes_bultos_desde" onBlur="cargar_albaranes();" placeholder="Desde" style="width:94px; float:left;" />

                            <div style="float:left; width:20px; border-bottom: 1px solid #c8c9cb; margin-top: 14px;"></div>

                            <input class="input_oscuro solo_numeros" type="number" name="albaranes_bultos_hasta" id="albaranes_bultos_hasta" onBlur="cargar_albaranes();" placeholder="Hasta" style="width:94px; float:left;" />



                        </div>

                    </div>
                    <!--<div id="etiquetas_filtros" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:540px; height:225px; margin-left: -375px; margin-top: 30px; display:none">-->

                    <div id="etiquetas_filtros" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; padding:10px; padding-bottom:0px; padding-right:0px; display:none; max-width: 400px;">

                    </div>
                    <!--<div id="etiquetas_filtros2" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:540px; height:225px; margin-left: -375px; margin-top: 30px; display:none">-->

                    <div id="etiquetas_filtros2" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; padding:10px; padding-bottom:0px; padding-right:0px; display:none; max-width: 400px;">

                    </div>

                </div>



                <div id="albaranes_filtros_fecha_albaran">

                    <!-- IACI-33 -->
                    <input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker" style="width:200px; float:left; margin-bottom: 20px;" value="<?php echo $fechaActual; ?> - <?php echo $fechaActual; ?>" />

                    <input class="input_fecha" type="text" name="albaranes_fecha_desde" id="albaranes_fecha_desde" style="width:216px; float:left;margin-bottom: 20px;" value="<?php echo $fechaActual; ?>" hidden />
                    <input class="input_fecha" type="text" name="albaranes_fecha_hasta" id="albaranes_fecha_hasta" style="width:216px; float:left;" value="<?php echo $fechaActual; ?>" hidden />

                    <!-- IACI-29 selector fechas -->
                    <div style="float: left;margin-left: 25px;">
                        <button type="" class="boton" onClick="cargar_directos(true);" style="float: left;margin-top:-5px">Buscar</button>
                    </div>
                    <div style="float:left;	height:28px; width:236px; margin-left:20px;">
                        <!-- <input class="select" type="text" name="albaranes_rango" id="albaranes_rango" onClick="$('#albaranes_filtros_numero_albaran').fadeToggle();" onBlur="" placeholder="Número de albarán" style="float:left; width:215px; height: 26px;" readonly="readonly" /> -->
                        <div id="albaranes_filtros_numero_albaran" style="float:left; background:#636365; color:#f0f1f1; width:237px; display:none; z-index: 1; position: relative;">
                            <input class="input_oscuro solo_numeros" type="text" name="albaranes_numero_desde" id="albaranes_numero_desde" onBlur="if (document.getElementById('albaranes_numero_desde').value != '' || document.getElementById('albaranes_numero_desde').value != '') {
                                                    document.getElementById('albaranes_rango').value = document.getElementById('albaranes_numero_desde').value + ' - ' + document.getElementById('albaranes_numero_hasta').value;
                                                } else {
                                                document.getElementById('albaranes_rango').value = ''
                                            }
                                            cargar_albaranes();" placeholder="Desde" style="width:79px; float:left; margin-left:9px; margin-top:20px; margin-bottom:20px;" />
                            <div style="float:left; width:16px; border-bottom: 1px solid #c8c9cb; margin-top: 34px;"></div>
                            <input class="input_oscuro solo_numeros" type="text" name="albaranes_numero_hasta" id="albaranes_numero_hasta" onBlur="if (document.getElementById('albaranes_numero_desde').value != '' || document.getElementById('albaranes_numero_desde').value != '') {

                                            document.getElementById('albaranes_rango').value = document.getElementById('albaranes_numero_desde').value + ' - ' + document.getElementById('albaranes_numero_hasta').value;
                                        } else {

                                        document.getElementById('albaranes_rango').value = ''

                                    }

                                    cargar_albaranes();" placeholder="Hasta" style="width:79px; float:left; margin-top:20px" />



                        </div>

                    </div>

                </div>

            </div>



            <div id="mostrar_albaranes" style="float:left; width:100%;"></div>

        </div>

    </div>

    <!--muestra el pie de pagina-->
    <?php include 'footer.php'; ?>
    <div id="mouse-position" style="width: 0px;"></div>
</body>

<script>
    $("input").attr("autocomplete", "off");
    $("input").prop("autocomplete", "off");

    /**************************************************************
     *          VARIABLES GLOBALES
     ***************************************************************/
    //para poder grabar recogidas en casa cliente.    
    var nuevaRecogidaOrigen = 0;
    //para guardar todas la poblaciones
    var poblaciones = [];
    //para las direcciones habituales.
    var direccionesHabituales = [];
    //para guardar las direcciones de origen del cliente
    var direccionesOrigen = <?php echo json_encode($_SESSION['direccionesOrigen']); ?>;
    //para determinar el id de direccion de recogida del material
    var nuevoDirectoOrigenId = 0;
    //para determinar direccioneshabituales
    var idDireccionHabitualSeleccionada = 0;
    //para poder enrrutar correctamente se utilizara?
    var enrutamientoGlobal = <?php echo json_encode($_SESSION['enrutamientoGlobal']); ?>;
    //para guardar todos los destinos
    var destinosDirecto = [];
    var destinosDirecto_fijo = [];
    //para determinar los datos de origen del directo
    var nuevoDirectoOrigen = 0;
    var nuevoDirectoCpOrigen = 0;
    var nuevoDirectoPoblacionOrigen = 0;
    var nuevoDirectoDireccionOrigen = 0;
    var nuevoDirectoTelefonoOrigen = 0;
    var nuevoDirectoEmailOrigen = 0;
    var nuevoDirectoPaisOrigen = 0;
    var nuevoDirectoRemitente = 0;
    var nuevoDirectoCpRemitente = 0;
    var nuevoDirectoPoblacionRemitente = 0;
    var nuevoDirectoDireccionRemitente = 0;
    var nuevoDirectoTelefonoRemitente = 0;
    var nuevoDirectoEmailRemitente = 0;
    var nuevoDirectoPaisRemitente = 0;

    //para determinar los destinos del directo.
    var nuevoDirectoDestinatario = "";
    var avisoSMS = 'N';
    var avisoEmail = 'N';
    var nuevoEnvioCodigoDestinatario = 0;
    var nuevoEnvioDestinatario = 0;
    var nuevoEnvioCp = 0;
    var nuevoEnvioPoblacion = 0;
    var nuevoEnvioDireccion = 0;
    var nuevoEnvioTelefono = 0;
    var nuevoEnvioMovil = 0;
    var nuevoEnvioEmail = 0;
    var nuevoEnvioObservaciones = 0;
    var nuevoEnvioPais = 0;
    var idDireccionHabitualSeleccionada = 0;
    var nuevoEnvioPersonaContacto = 0;
    var posicion = {
        "lat": 0,
        "lon": 0
    };
    var exactitud = "";
    var nuevoEnvioBultos = 1;
    var idaYvuelta = false;
    var rutaOptima = false;
    var datosRecogidaDirecto = {
        "fecha": "",
        "hora": "",
        "frecuencia": ""
    };

    var origenLatitud = "";
    var origenLongitud = "";

    //para almacenar los servicio de directo
    var serviciosDisponibles = [];

    //para determinar el servicio seleccionado para el directo
    var servicioDirecto = -1;
    //para determinar posibles cargos del directo
    var cobrarKms = false;
    var mediodia = false;

    //para el mapa
    var mapaAuxiliar = "";
    truckLocation = [];
    var warehouseLocation = [10, 10];
    var lastQueryTime = 0;
    var lastAtRestaurant = 0;
    var keepTrack = [];
    var currentSchedule = [];
    var currentRoute = null;
    var pointHopper = {};
    var pause = true;
    var speedFactor = 50;
    var biggerSmaller = "smaller";
    var tamanoOriginal = $("#mapaAuxiliar").css("width");
    var destinosDistancias = [];
    var datos = undefined;
    //var contador = 0;
    var contador = 1;
    var contadorWhile = 0;
    var totalKm = 0;
    var totalTiempo = 0;
    var contadorAPI = 0;
    var listado = [];
    var numeroLlamadas = 0;
    var aviso = false;
    var maxLargoServicios = 0;

    //para la foren de $ del directo
    var foren_id = 0;
    //para comparar fechas/horas
    var diaPHP = <?php echo date("d") ?>;
    var mesPHP = <?php echo date("n") ?>;
    var anoPHP = <?php echo date("Y") ?>;
    var horaPHP = <?php echo date("H") ?>;
    var minutoPHP = <?php echo date("i") ?>;
    var segundoPHP = <?php echo date("s") ?>;
    var hoy = new Date(anoPHP, mesPHP - 1, diaPHP, horaPHP, minutoPHP, segundoPHP);

    var nuevoDirectoProveedor;
    var origen_es_extraradio = false;
    var origen_edicion_lat;
    var origen_edicion_lon;
    var directo_proveedor_edicion;
    var transicion = false;
    var tipoDirecto = "NORMAL"; //puerta a puerta
    setInterval(function() {
        $.ajax({
            url: 'time.php',
            success: function(response) {
                horaPHP = response.hora;
                minutoPHP = response.minuto;
            },
            dataType: 'JSON'
        });
    }, 60000);


    //$_SESSION["tarifa_directo"];
    /**************************************************************
     *          INMEDIATO
     ***************************************************************/
    $("#sombra").show();
    $("#cargando").show();
    $("#nuevo_envio_direcciones_origen").css("opacity", "0");
    var cargado = 0;
    cargaMapaAuxiliar();
    cargar_direcciones_habituales();
    //cargar_trafico();
    cargarTodasPoblaciones();
    nuevo_envio_dibujar_direcciones_origen();
    limpiar_formulario_nuevo_envio();
    //cargar_servicios_directo();
    cargar_directos();
    var cargando = true;
    $("#sombra").show();
    $("#cargando").show();

    var timerCarga2 = setInterval(function() {
        $("#sombra").show();
        $("#cargando").show();
        //$("#nuevo_envio_direcciones_origen").html("");
        //$("#boton_nuevo_envio_siguiente_origen").attr("disabled", "disabled");
        cargando = true;
    }, 100);

    var timerCarga = setInterval(function() {
        if (cargado >= 5) {
            $("#sombra").hide();
            $("#cargando").hide();
            clearInterval(timerCarga);
            clearInterval(timerCarga2);
            setTimeout(function() {
                $("#cargando").hide();
                $("#sombra").hide();
            }, 500);
            cargando = false;
            seleccionar_direccion_origen(direccionesOrigen[0][0], 'nuevo_envio_origen', true);
            //$("#nuevo_envio_direcciones_origen").html("");
            //$("#boton_nuevo_envio_siguiente_origen").attr("disabled", "disabled");
            $("#editar_remitente_remitente_d").val("");
            $("#editar_remitente_cp_d").val("");
            $("#editar_remitente_poblacion_d").val("");
            $("#editar_remitente_direccion_d").val("");
            $("#editar_remitente_telefono_d").val("");
            $("#editar_remitente_email_d").val("");
            $("#nuevo_envio_direcciones_origen").css("opacity", "1");



            $("#direccionesDeOrigen").focus();
            //marcarMapa();
        } else {
            $("#sombra").show();
            $("#cargando").show();
        }
    }, 5000);
    //cambiarAjustesRecogidaDirecto(0);
    try {
        setTimeout(function() {
            seleccionar_direccion_origen(direccionesOrigen[0][0], 'nuevo_envio_origen', true);
            //$("#nuevo_envio_direcciones_origen").html("");

            $("#boton_nuevo_envio_siguiente_origen").focus();
        }, 2000);
    } catch (error) {
        console.info("X0001", error);
    }

    $("#destinatarios_agregados").html("");
    $("#inputVolverAOrigen").show();
    $("#textVolverAOrigen").show();
    $("#inputRutaOptima").show();
    $("#textRutaOptima").show();
    $(document).ready(function() {
        $(function() {
            $("#filtro_fecha").datepicker({
                closeText: 'Cerrar',
                prevText: '&#x3c;Ant',
                nextText: 'Sig&#x3e;',
                currentText: 'Hoy',
                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ],
                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                ],
                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'S&aacute;'],
                weekHeader: 'Sm',
                dateFormat: 'dd/mm/yy',
                firstDay: 1,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: ''

            });
        });

        $("#nuevo_directo_fecha").datepicker({
            closeText: 'Cerrar',
            prevText: '&#x3c;Ant',
            nextText: 'Sig&#x3e;',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
            ],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
            dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
            weekHeader: 'Sm',
            dateFormat: 'dd/mm/yy',
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: '',
            minDate: 0,
            maxDate: "+10D"
        });


        $("#serviciosEdicionDirecto").bind({
            change: function() {
                var dato = {
                    "id": $("#ventana_edicion_directo").attr("iddirecto")
                };

                $.ajax({
                    url: 'cargar_directos_post_edicion.php',
                    type: 'POST',
                    data: dato,
                    success: function(response) {
                        recalcularDistancias(response);
                    },
                    dataType: "JSON"
                });
            }
        })
    })

    function capitalize(s) {
        if (typeof s !== 'string') {
            return ''
        }
        return s.charAt(0).toUpperCase() + s.slice(1);
    }

    function dibujar_cuadro_origen(es_direccion_origen) {
        $("#listado_buscar_direccionesDeOrigen").hide();
        $("#direccionesDeOrigen").val("");
        var html = "";
        html += "<div style='width: calc(100% - 3px); background-color: #F0F0F1;height: 215px;margin-top: 25px;'>";
        html += "<div style='padding-top: 12px;font-size: 16px;padding-left: 10px;'><label style='font-weight: 900'>País:</label> " + capitalize(nuevoDirectoPaisOrigen.toLocaleLowerCase()) + "</div>"
        html += "<div style='padding: 5px;font-size: 16px;padding-left: 10px;'><label style='font-weight: 900'>Nombre origen:</label> " + capitalize(nuevoDirectoOrigen.toLocaleLowerCase()) + "</div>"
        html += "<div style='padding: 5px;font-size: 16px;padding-left: 10px;'><label style='font-weight: 900'>Código dirección:</label> " + capitalize(nuevoDirectoOrigenId.toLocaleLowerCase()) + "</div>"
        html += "<div style='padding: 5px;font-size: 16px;padding-left: 10px;'><label style='font-weight: 900'>Dirección origen:</label> " + capitalize(nuevoDirectoDireccionOrigen.toLocaleLowerCase()) + "</div>"
        html += "<div style='padding: 5px;font-size: 16px;padding-left: 10px;'><label style='font-weight: 900'>Código postal origen:</label> " + capitalize(nuevoDirectoCpOrigen.toLocaleLowerCase()) + ", <label style='font-weight: 900'>Población origen:</label> " + capitalize(nuevoDirectoPoblacionOrigen.toLocaleLowerCase()) + "</div>"
        html += "<div style='padding: 5px;font-size: 16px;padding-left: 10px;'><label style='font-weight: 900'>Teléfono origen:</label> " + capitalize(nuevoDirectoTelefonoOrigen.toLocaleLowerCase()) + "</div>"
        html += "<div style='padding: 5px;font-size: 16px;padding-left: 10px;'><label style='font-weight: 900'>Email origen:</label> " + capitalize(nuevoDirectoEmailOrigen.toLocaleLowerCase()) + "</div>"
        html += "</div>";

        //$("#nuevo_envio_direcciones_origen").html(html);
        $("#boton_nuevo_envio_siguiente_origen").removeAttr("disabled");

    }

    /**************************************************************
     *          TRAFICO
     ***************************************************************/
    function cargar_trafico() {
        $('#cargando').show();
        $('#sombra').show();
        $.ajax({
            url: 'cargar_trafico_directos.php',
            success: function(response) {
                $("#recogidas_programadas").html(response);
                cargado++;
            }
        });
    }

    function abrir_nueva_recogida() {
        $('#sombra').show(100);
        $.ajax({
            url: 'cargar_horarios_nueva_recogida.php',
            success: function(response) {
                if (response.length > 0) {
                    var html = '<select class="select" name="nueva_recogida_horario"  id="nueva_recogida_horario" style="float:left; width:349px;">';
                    for (i = 0; i < response.length; i++) {
                        html = html + '<option style="background:#1ac1f0; color:#FFF" value="' + response[i][0] + '-' + response[i][1] + '-' + response[i][2] + '">' + response[i][1] + ' - ' + response[i][2] + '</option>';
                    }
                    html = html + '</select>';
                    document.getElementById('nueva_recogida_horarios').innerHTML = html;
                    $('#ventana_nueva_recogida').delay(100);
                    $('#ventana_nueva_recogida').fadeIn(300);
                } else {

                    Swal.fire({
                        text: "No puede pedir una recogida para hoy"
                    });
                    $('#sombra').hide();
                }
            },
            dataType: "json"
        });
    }

    function nueva_recogida_seleccionar_origen(i) {
        if (nuevaRecogidaOrigen != 0) {
            document.getElementById('nueva_recogida_origen_' + nuevaRecogidaOrigen).style.borderColor = "#f0f0f1";
        }
        nuevaRecogidaOrigen = i;
        document.getElementById('nueva_recogida_origen_' + nuevaRecogidaOrigen).style.borderColor = "#1ac1f0";
    }

    function grabar_nueva_recogida(horario, observaciones) {
        if (nuevaRecogidaOrigen == 0) {
            Swal.fire({
                text: "Seleccione una dirección de origen"
            });
        } else {
            var parametros = {
                "horario": horario,
                "observaciones": observaciones,
                "idOrigen": nuevaRecogidaOrigen
            };
            $.ajax({
                data: parametros,
                url: 'nueva_recogida_programada_directo.php',
                type: 'post',
                success: function(response) {
                    if (response[0] == true) {
                        cargar_trafico();
                        document.getElementById('nueva_recogida_origen_' + nuevaRecogidaOrigen).style.borderColor = "#f0f0f1";
                        nuevaRecogidaOrigen = 0;
                        $('#ventana_nueva_recogida').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);
                    } else {
                        Swal.fire({
                            text: response[1]
                        });
                    }

                },
                dataType: "json"
            });
        }
    }

    /**************************************************************
     *				DIRECCIONES DE ORIGEN
     ***************************************************************/
    function nuevo_envio_dibujar_direcciones_origen() {
        //            var html = "";
        //            var num = 1;
        //            for (i = 0; i < direccionesOrigen.length; i++) {
        //                html = html + '<div id="nuevo_envio_direccion_origen_' + direccionesOrigen[i][0] + '" onclick="seleccionar_direccion_origen(\'' + direccionesOrigen[i][0] + '\', \'nuevo_envio_origen\', true);" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left;';
        //                if (nuevoDirectoOrigenId == direccionesOrigen[i][0]) {
        //                    html = html + 'border: 2px solid #1ac1f0;';
        //                } else {
        //                    html = html + 'border: 2px solid #f0f0f1;';
        //                }
        //
        //                html = html + 'margin-left: 20px;';
        //                if (num > 3) {
        //                    num = 1;
        //                }
        //
        //
        //                num = num + 1;
        //                html = html + '">';
        //                html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
        //                html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + direccionesOrigen[i][1] + '</div>';
        //                html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + direccionesOrigen[i][4] + ',' + direccionesOrigen[i][3] + '</div>';
        //                html = html + '</div>';
        //            }
        //            html = html + '<div style="width:100%; float:left">Selecciona una ubicación como origen</div>';
        //            document.getElementById('nuevo_envio_direcciones_origen').innerHTML = html;
        cargado++;
    }

    var nuevoDirectoOrigenIdFijo = "";
    var nuevoDirectoOrigenIdFijo = "";
    var nuevoDirectoOrigenFijo = "";
    var nuevoDirectoCpOrigenFijo = "";
    var nuevoDirectoPoblacionOrigenFijo = "";
    var nuevoDirectoDireccionOrigenFijo = "";
    var nuevoDirectoTelefonoOrigenFijo = "";
    var nuevoDirectoEmailOrigenFijo = "";
    var nuevoDirectoPaisOrigenFijo = "";
    var origenLatitudFijo = "";
    var origenLongitudFijo = "";


    function seleccionar_direccion_origen(dir, h, es_direccion_origen) {
        //Si ya hay uno pintado lo despinto
        //if (nuevoDirectoOrigenId != 0) {
        //    document.getElementById('nuevo_envio_direccion_origen_' + nuevoDirectoOrigenId).style.borderColor = "#f0f0f1";
        //}
        if (es_direccion_origen == undefined) {
            es_direccion_origen = true;
        }

        if (h == "listado_buscar_direccionesDeOrigen_d_fijo") {
            nuevoDirectoOrigenIdFijo = dir;
            var encontrada = false;
            var i = 0;
            var remitente = "";
            var direccion = "";
            var poblacion = "";
            var cp = "";
            var lat = undefined;
            var lon = undefined;

            if (dir == undefined) {
                encontrada = true;
                nuevoDirectoOrigenIdFijo = "X-20201105";
                nuevoDirectoOrigenFijo = $("#editar_remitente_remitente_d_fijo").val();
                nuevoDirectoCpOrigenFijo = $("#editar_remitente_cp_d_fijo").val();
                nuevoDirectoPoblacionOrigenFijo = $("#editar_remitente_poblacion_d_fijo").val();
                nuevoDirectoDireccionOrigenFijo = $("#editar_remitente_direccion_d_fijo").val();
                nuevoDirectoTelefonoOrigenFijo = $("#editar_remitente_telefono_d_fijo").val();
                nuevoDirectoEmailOrigenFijo = $("#editar_remitente_email_d_fijo").val();
                nuevoDirectoPaisOrigenFijo = "ESPAÑA";
            }
            if (es_direccion_origen) {
                while (i < direccionesOrigen.length && encontrada == false) {
                    if (nuevoDirectoOrigenIdFijo == direccionesOrigen[i][0]) {
                        encontrada = true;
                        nuevoDirectoOrigenIdFijo = direccionesOrigen[i][0];
                        nuevoDirectoOrigenFijo = direccionesOrigen[i][1];
                        nuevoDirectoCpOrigenFijo = direccionesOrigen[i][2];
                        nuevoDirectoPoblacionOrigenFijo = direccionesOrigen[i][3];
                        nuevoDirectoDireccionOrigenFijo = direccionesOrigen[i][4];
                        nuevoDirectoTelefonoOrigenFijo = direccionesOrigen[i][5];
                        nuevoDirectoEmailOrigenFijo = direccionesOrigen[i][6];
                        nuevoDirectoPaisOrigenFijo = direccionesOrigen[i][8];
                        lat = direccionesOrigen[i][9];
                        lon = direccionesOrigen[i][10];
                        //console.log(997, lat);
                    }
                    i = i + 1;
                }
            } else {
                while (i < direccionesHabituales.length && encontrada == false) {
                    if (nuevoDirectoOrigenIdFijo == direccionesHabituales[i][0]) {
                        encontrada = true;
                        nuevoDirectoOrigenIdFijo = direccionesHabituales[i][0];
                        nuevoDirectoOrigenFijo = direccionesHabituales[i][2];
                        nuevoDirectoCpOrigenFijo = direccionesHabituales[i][5];
                        nuevoDirectoPoblacionOrigenFijo = direccionesHabituales[i][4];
                        nuevoDirectoDireccionOrigenFijo = direccionesHabituales[i][3];
                        nuevoDirectoTelefonoOrigenFijo = direccionesHabituales[i][6];
                        nuevoDirectoEmailOrigenFijo = direccionesHabituales[i][7];
                        nuevoDirectoPaisOrigenFijo = direccionesHabituales[i][13];
                    }
                    i = i + 1;
                }
            }

            if (encontrada) {
                rellenaCamposOrigen_fijo();
                var nota = 0;
                var latitud;
                var longitud;
                var direccionOrigen = nuevoDirectoDireccionOrigenFijo.replace(/[\/]+/g, "-");
                //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");
                var poblacionOrigen = nuevoDirectoPoblacionOrigenFijo.replace(/[\/]+/g, "-");
                dibujar_cuadro_origen(es_direccion_origen);
                if (lat == undefined) {
                    $.ajax({
                        url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + nuevoDirectoCpOrigen + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                        success: function(response) {
                            var coordenadas2 = response;
                            for (var i = 0; i < coordenadas2.features.length; i++) {
                                if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                    nota = parseFloat(coordenadas2.features[i].relevance);
                                    latitud = coordenadas2.features[i].geometry.coordinates[1];
                                    longitud = coordenadas2.features[i].geometry.coordinates[0];
                                    origenLatitudFijo = latitud;
                                    origenLongitudFijo = longitud;
                                }
                            }
                            cargar_servicios_directo(true);

                            $("div[origen=origen]").remove();
                            truckLocation = [longitud, latitud];
                            //warehouseLocation = truckLocation;
                            var marker = document.createElement('div');
                            marker.className = 'markerDO';
                            $(marker).attr("origen", "origen");
                            $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");
                            var popIp = new mapboxgl.Popup({
                                offset: 25
                            }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigenFijo + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigenFijo + ", " + nuevoDirectoCpOrigenFijo + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");


                            // Create a new marker
                            truckMarker = new mapboxgl.Marker(marker)
                                .setLngLat(truckLocation)
                                .setPopup(popIp)
                                .addTo(mapaAuxiliar);

                            mapaAuxiliar.flyTo({
                                center: truckLocation,
                                zoom: 14,
                                bearing: 0,
                                speed: 1.5, // make the flying slow
                                curve: 1.5, // change the speed at which it zooms out
                                easing: function(t) {
                                    return t;
                                }
                            });
                            try {
                                newDropoff(0, 0);
                                setTimeout(function() {
                                    newDropoff_back(origenLongitudFijo, origenLatitudFijo);
                                }, 500)
                            } catch (error) {

                            }
                        },
                        dataType: "json"
                    });
                } else {
                    latitud = lat;
                    longitud = lon;
                    origenLatitudFijo = latitud;
                    origenLongitudFijo = longitud;
                    cargar_servicios_directo();

                    $("div[origen=origen]").remove();
                    truckLocation = [longitud, latitud];
                    //warehouseLocation = truckLocation;
                    var marker = document.createElement('div');
                    marker.className = 'markerDO';
                    $(marker).attr("origen", "origen");
                    $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");
                    var popIp = new mapboxgl.Popup({
                        offset: 25
                    }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigenFijo + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigenFijo + ", " + nuevoDirectoCpOrigenFijo + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");


                    // Create a new marker
                    truckMarker = new mapboxgl.Marker(marker)
                        .setLngLat(truckLocation)
                        .setPopup(popIp)
                        .addTo(mapaAuxiliar);

                    mapaAuxiliar.flyTo({
                        center: truckLocation,
                        zoom: 14,
                        bearing: 0,
                        speed: 1.5, // make the flying slow
                        curve: 1.5, // change the speed at which it zooms out
                        easing: function(t) {
                            return t;
                        }
                    });
                    try {
                        newDropoff(0, 0);
                        setTimeout(function() {
                            newDropoff_back(origenLongitudFijo, origenLatitudFijo);
                        }, 500)
                    } catch (error) {

                    }
                }
            }
        } else {
            nuevoDirectoOrigenId = dir;
            var encontrada = false;
            var i = 0;
            var remitente = "";
            var direccion = "";
            var poblacion = "";
            var cp = "";
            var lat = undefined;
            var lon = undefined;

            if (dir == undefined) {
                encontrada = true;
                nuevoDirectoOrigenId = "X-20201105";
                nuevoDirectoOrigen = $("#editar_remitente_remitente_d").val();
                nuevoDirectoCpOrigen = $("#editar_remitente_cp_d").val();
                nuevoDirectoPoblacionOrigen = $("#editar_remitente_poblacion_d").val();
                nuevoDirectoDireccionOrigen = $("#editar_remitente_direccion_d").val();
                nuevoDirectoTelefonoOrigen = $("#editar_remitente_telefono_d").val();
                nuevoDirectoEmailOrigen = $("#editar_remitente_email_d").val();
                nuevoDirectoPaisOrigen = "ESPAÑA";
                //IGDI-113 (Directos)
                nuevoDirectoObservacionesOrigen = $("#observacionesOrigen").val();
                solicitaEmbalaje = $("#solicitaEmbalaje").is(":checked");
                solicitaPaletizacion = $("#solicitaPaletizacion").is(":checked");
                solicitaAyudante = $("#solicitaAyudante").is(":checked");
            }
            if (es_direccion_origen) {
                while (i < direccionesOrigen.length && encontrada == false) {
                    if (nuevoDirectoOrigenId == direccionesOrigen[i][0]) {
                        encontrada = true;
                        nuevoDirectoOrigenId = direccionesOrigen[i][0];
                        nuevoDirectoOrigen = direccionesOrigen[i][1];
                        nuevoDirectoCpOrigen = direccionesOrigen[i][2];
                        nuevoDirectoPoblacionOrigen = direccionesOrigen[i][3];
                        nuevoDirectoDireccionOrigen = direccionesOrigen[i][4];
                        nuevoDirectoTelefonoOrigen = direccionesOrigen[i][5];
                        nuevoDirectoEmailOrigen = direccionesOrigen[i][6];
                        nuevoDirectoPaisOrigen = direccionesOrigen[i][8];
                        lat = direccionesOrigen[i][9];
                        lon = direccionesOrigen[i][10];
                    }
                    i = i + 1;
                }
            } else {
                while (i < direccionesHabituales.length && encontrada == false) {
                    if (nuevoDirectoOrigenId == direccionesHabituales[i][0]) {
                        encontrada = true;
                        nuevoDirectoOrigenId = direccionesHabituales[i][0];
                        nuevoDirectoOrigen = direccionesHabituales[i][2];
                        nuevoDirectoCpOrigen = direccionesHabituales[i][5];
                        nuevoDirectoPoblacionOrigen = direccionesHabituales[i][4];
                        nuevoDirectoDireccionOrigen = direccionesHabituales[i][3];
                        nuevoDirectoTelefonoOrigen = direccionesHabituales[i][6];
                        nuevoDirectoEmailOrigen = direccionesHabituales[i][7];
                        nuevoDirectoPaisOrigen = direccionesHabituales[i][13];
                    }
                    i = i + 1;
                }
            }

            if (encontrada) {
                rellenaCamposOrigen();
                var nota = 0;
                var latitud;
                var longitud;
                var direccionOrigen = nuevoDirectoDireccionOrigen.replace(/[\/]+/g, "-");
                var poblacionOrigen = nuevoDirectoPoblacionOrigen.replace(/[\/]+/g, "-");
                dibujar_cuadro_origen(es_direccion_origen);
                if (lat == undefined) {
                    $.ajax({
                        url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + nuevoDirectoCpOrigen + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                        success: function(response) {
                            var coordenadas2 = response;
                            for (var i = 0; i < coordenadas2.features.length; i++) {
                                if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                    nota = parseFloat(coordenadas2.features[i].relevance);
                                    latitud = coordenadas2.features[i].geometry.coordinates[1];
                                    longitud = coordenadas2.features[i].geometry.coordinates[0];
                                    origenLatitud = latitud;
                                    origenLongitud = longitud;
                                }
                            }
                            cargar_servicios_directo(true);

                            $("div[origen=origen]").remove();
                            truckLocation = [longitud, latitud];
                            //warehouseLocation = truckLocation;
                            var marker = document.createElement('div');
                            marker.className = 'markerDO';
                            $(marker).attr("origen", "origen");
                            $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");
                            var popIp = new mapboxgl.Popup({
                                offset: 25
                            }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigen + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");


                            // Create a new marker
                            truckMarker = new mapboxgl.Marker(marker)
                                .setLngLat(truckLocation)
                                .setPopup(popIp)
                                .addTo(mapaAuxiliar);

                            mapaAuxiliar.flyTo({
                                center: truckLocation,
                                zoom: 14,
                                bearing: 0,
                                speed: 1.5, // make the flying slow
                                curve: 1.5, // change the speed at which it zooms out
                                easing: function(t) {
                                    return t;
                                }
                            });
                            try {
                                newDropoff(0, 0);
                                setTimeout(function() {
                                    newDropoff_back(origenLongitud, origenLatitud);
                                }, 500)
                            } catch (error) {

                            }
                        },
                        dataType: "json"
                    });
                } else {
                    latitud = lat;
                    longitud = lon;
                    origenLatitud = latitud;
                    origenLongitud = longitud;
                    cargar_servicios_directo(true);

                    $("div[origen=origen]").remove();
                    truckLocation = [longitud, latitud];
                    //warehouseLocation = truckLocation;
                    var marker = document.createElement('div');
                    marker.className = 'markerDO';
                    $(marker).attr("origen", "origen");
                    $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");
                    var popIp = new mapboxgl.Popup({
                        offset: 25
                    }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigen + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");


                    // Create a new marker
                    truckMarker = new mapboxgl.Marker(marker)
                        .setLngLat(truckLocation)
                        .setPopup(popIp)
                        .addTo(mapaAuxiliar);

                    mapaAuxiliar.flyTo({
                        center: truckLocation,
                        zoom: 14,
                        bearing: 0,
                        speed: 1.5, // make the flying slow
                        curve: 1.5, // change the speed at which it zooms out
                        easing: function(t) {
                            return t;
                        }
                    });
                    try {
                        newDropoff(0, 0);
                        setTimeout(function() {
                            newDropoff_back(origenLongitud, origenLatitud);
                        }, 500)
                    } catch (error) {

                    }
                }
            }
        }
    }

    function rellenaCamposOrigen() {
        $("#listado_buscar_direccionesDeOrigen_d").hide();

        $("#editar_remitente_remitente_d").val(nuevoDirectoOrigen);
        $("#editar_remitente_cp_d").val(nuevoDirectoCpOrigen);
        $("#editar_remitente_poblacion_d").val(nuevoDirectoPoblacionOrigen);
        $("#editar_remitente_direccion_d").val(nuevoDirectoDireccionOrigen);
        $("#editar_remitente_telefono_d").val(nuevoDirectoTelefonoOrigen);
        $("#editar_remitente_email_d").val(nuevoDirectoEmailOrigen);
    }

    function rellenaCamposOrigen_fijo() {
        $("#listado_buscar_direccionesDeOrigen_d_fijo").hide();

        $("#editar_remitente_remitente_d_fijo").val(nuevoDirectoOrigenFijo);
        $("#editar_remitente_cp_d_fijo").val(nuevoDirectoCpOrigenFijo);
        $("#editar_remitente_poblacion_d_fijo").val(nuevoDirectoPoblacionOrigenFijo);
        $("#editar_remitente_direccion_d_fijo").val(nuevoDirectoDireccionOrigenFijo);
        $("#editar_remitente_telefono_d_fijo").val(nuevoDirectoTelefonoOrigenFijo);
        $("#editar_remitente_email_d_fijo").val(nuevoDirectoEmailOrigenFijo);
    }

    function agregar_nuevo_origen_directo() {
        //reiniciamos la varibale
        direccionesOrigen = <?php echo json_encode($_SESSION['direccionesOrigen']); ?>;
        //repintamos de nuevo    
        //nuevo_envio_dibujar_direcciones_origen();
        //$("#nuevo_envio_direcciones_origen div").last().remove();
        //blanqueamos todas las direcciones.
        //            $("div[id^=nuevo_envio_direccion_origen_]").each(function () {
        //                $(this).css({
        //                    "border-color": "#f0f0f1"
        //                });
        //            });
        //            var html = '';
        //            html = html + '<div id="nuevo_envio_direccion_origen_' + nuevoDirectoOrigenId + '" onclick="seleccionar_direccion_origen(\'' + nuevoDirectoOrigenId + '\', \'nuevo_envio_origen\', true);" style="width:225px; background:#f0f0f1; height: 100px; cursor:pointer; margin-bottom: 20px; float:left;';
        //            html = html + 'border: 2px solid #1ac1f0;';
        //            html = html + 'margin-left: 20px;';
        //            html = html + '">';
        //            html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
        //            html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: 180px; height: 16px; overflow: hidden;">' + nuevoDirectoOrigen + '</div>';
        //            html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: 180px; height: 35px; overflow: hidden;">' + nuevoDirectoDireccionOrigen + ',' + nuevoDirectoPoblacionOrigen + '</div>';
        //            html = html + '</div>';
        //            html = html + '<div style="width:100%; float:left">Selecciona una ubicación como origen</div>';
        var temp = [nuevoDirectoOrigenId, nuevoDirectoOrigen, nuevoDirectoCpOrigen, nuevoDirectoPoblacionOrigen, nuevoDirectoDireccionOrigen, nuevoDirectoTelefonoOrigen, nuevoDirectoEmailOrigen, "0", nuevoDirectoPaisOrigen];
        direccionesOrigen.push(temp);
        //$("#nuevo_envio_direcciones_origen").append(html);
        //document.getElementById('nuevo_envio_direccion_origen_' + nuevoDirectoOrigenId).style.borderColor = "#1ac1f0"
    }


    /**************************************************************
     *				SCROLLS MENU
     ***************************************************************/
    function nuevo_envio_scroll(margen, comprobar) {
        var margenActual = parseInt(document.getElementById('nuevo_envio_paso').style.marginLeft);
        var mover = false;
        if (comprobar == false) {
            mover = true;
        } else if (comprobar == true && margen > margenActual) {
            mover = true;
        }
        var inverso = false;
        if (margen > margenActual) {
            inverso = true;
        }
        var noSigue = false;
        if (mover == true) {
            var error = "";
            var seguir = true;
            if (margen == 0) {

            } else if (margen == -358) {
                var error = "";
                if (destinosDirecto.length == 0) {
                    error = "Debe seleccionar al menos una direccion de destino.";
                }

                nuevoDirectoOrigen = $("#editar_remitente_remitente_d").val();
                nuevoDirectoCpOrigen = $("#editar_remitente_cp_d").val();
                nuevoDirectoPoblacionOrigen = $("#editar_remitente_poblacion_d").val();
                nuevoDirectoDireccionOrigen = $("#editar_remitente_direccion_d").val();
                nuevoDirectoTelefonoOrigen = $("#editar_remitente_telefono_d").val();
                nuevoDirectoEmailOrigen = $("#editar_remitente_email_d").val();
                nuevoDirectoPaisOrigen = "ESPAÑA";

                if ($("#editar_remitente_remitente_d").val().trim().length == 0) {
                    error = "Debe informar el campo de origen 'Remitente' ";
                }
                if ($("#editar_remitente_cp_d").val().trim().length == 0) {
                    error = "Debe informar el campo de origen 'Código postal' ";
                }
                if ($("#editar_remitente_poblacion_d").val().trim().length == 0) {
                    error = "Debe informar el campo de origen 'Población' ";
                }
                if ($("#editar_remitente_direccion_d").val().trim().length == 0) {
                    error = "Debe informar el campo de origen 'Dirección' ";
                }

                if (error != "") {
                    Swal.fire({
                            text: error
                        })
                        .then((result) => {
                            nuevo_envio_scroll(0, true);
                        });
                }

                if (error == "") {
                    var nota = 0;
                    var latitud;
                    var longitud;
                    var direccionOrigen = nuevoDirectoDireccionOrigen.replace(/[\/]+/g, "-");
                    var poblacionOrigen = nuevoDirectoPoblacionOrigen.replace(/[\/]+/g, "-");
                    dibujar_cuadro_origen(false);
                    $.ajax({
                        url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + nuevoDirectoCpOrigen + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                        success: function(response) {
                            var coordenadas2 = response;
                            for (var i = 0; i < coordenadas2.features.length; i++) {
                                if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                    nota = parseFloat(coordenadas2.features[i].relevance);
                                    latitud = coordenadas2.features[i].geometry.coordinates[1];
                                    longitud = coordenadas2.features[i].geometry.coordinates[0];
                                    origenLatitud = latitud;
                                    origenLongitud = longitud;
                                }
                            }
                            cargar_servicios_directo();

                            $("div[origen=origen]").remove();
                            truckLocation = [longitud, latitud];
                            //warehouseLocation = truckLocation;
                            var marker = document.createElement('div');
                            marker.className = 'markerDO';
                            $(marker).attr("origen", "origen");
                            $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");
                            var popIp = new mapboxgl.Popup({
                                offset: 25
                            }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigen + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");


                            // Create a new marker
                            truckMarker = new mapboxgl.Marker(marker)
                                .setLngLat(truckLocation)
                                .setPopup(popIp)
                                .addTo(mapaAuxiliar);

                            mapaAuxiliar.flyTo({
                                center: truckLocation,
                                zoom: 14,
                                bearing: 0,
                                speed: 1.5, // make the flying slow
                                curve: 1.5, // change the speed at which it zooms out
                                easing: function(t) {
                                    return t;
                                }
                            });
                            try {
                                newDropoff(0, 0);
                                setTimeout(function() {
                                    newDropoff_back(origenLongitud, origenLatitud);
                                }, 500)
                            } catch (error) {

                            }
                        },
                        dataType: "json"
                    });
                }

                if (nuevoDirectoOrigenId == 0) {
                    error = error + "Debe seleccionar una direccion de origen";
                }
                //                    if (servicioDirecto == "" || servicioDirecto == undefined) {
                //                        error = error + "El origen seleccionado no dispone de vehiculos, seleccione otro, o, pongaase en contacto con su administrador Impackta.";
                //                    }
                if (error == "") {
                    buscar_destinatario_nuevo_envio("", 'listado_buscar_destinatario');
                    $("#inputVolverAOrigen").show();
                    $("#textVolverAOrigen").show();
                    $("#inputRutaOptima").show();
                    $("#textRutaOptima").show();
                    //                        document.getElementById('nuevo_envio_paso_origen_bola').style.cursor = "pointer";
                    //                        document.getElementById('nuevo_envio_paso_origen_texto').style.cursor = "pointer";
                    //                        document.getElementById('nuevo_envio_paso_origen_texto').style.fontFamily = 'cuerpo';
                    //                        document.getElementById('nuevo_envio_paso_destino_bola').style.cursor = "default";
                    //                        document.getElementById('nuevo_envio_paso_destino_texto').style.cursor = "default";
                    //                        document.getElementById('nuevo_envio_paso_dimensiones_bola').style.cursor = "default";
                    //                        document.getElementById('nuevo_envio_paso_dimensiones_texto').style.cursor = "default";
                    //                        document.getElementById('nuevo_envio_paso_servicio_bola').style.cursor = "default";
                    //                        document.getElementById('nuevo_envio_paso_servicio_texto').style.cursor = "default";
                    //                        document.getElementById('nuevo_envio_paso_dimensiones_bola').style.background = "#FFF";
                    //                        document.getElementById('nuevo_envio_paso_dimensiones_texto').style.fontFamily = 'cuerpo';
                    //                        document.getElementById('nuevo_envio_paso_servicio_bola').style.background = "#FFF";
                    //                        document.getElementById('nuevo_envio_paso_servicio_texto').style.fontFamily = 'cuerpo';
                    //                        document.getElementById('nuevo_envio_paso_destino_bola').style.background = "#00C0F3";
                    //                        document.getElementById('nuevo_envio_paso_destino_texto').style.fontFamily = 'negrita', 'negritaIE';
                    //                        document.getElementById('nuevo_envio_resumen_mas_info').style.display = "none";
                    //dibujarOrigenComoDestino();
                    dibujarNuevoDestino();
                    cargar_servicios_directo();
                    setTimeout(function() {
                        $("#nuevo_envio_buscar_destinatario").focus();
                    }, 1000);

                    $("#nueva_recogida_horario1_desde1").click(function() {
                        $("#nuevo_directo_fecha").change();
                    })

                    $("#nuevo_directo_fecha").click(function() {
                        var f = $(this).val();
                        var d = "";
                        var m = "";

                        if (diaPHP.toString().length == 1) {
                            d = "0" + diaPHP;
                        } else {
                            d = diaPHP;
                        }

                        if (mesPHP.toString().length == 1) {
                            m = "0" + mesPHP;
                        } else {
                            m = mesPHP;
                        }
                        var ff = d + "/" + m + "/" + anoPHP;
                        if (f == ff) {
                            visualizaServiciosDisponibles();
                        } else {
                            visualizaServiciosDisponibles(true);
                        }
                    });

                }
                //} else if (margen == -1508) {
                //                    $("#nueva_recogida_horario1_desde1").click(function () {
                //                        $("#nuevo_directo_fecha").change();
                //                    })

                //                    $("#nuevo_directo_fecha").click(function () {
                //                        var f = $(this).val();
                //                        var d = "";
                //                        var m = "";
                //
                //                        if (diaPHP.toString().length == 1) {
                //                            d = "0" + diaPHP;
                //                        } else {
                //                            d = diaPHP;
                //                        }
                //
                //                        if (mesPHP.toString().length == 1) {
                //                            m = "0" + mesPHP;
                //                        } else {
                //                            m = mesPHP;
                //                        }
                //                        var ff = d + "/" + m + "/"
                //                        anoPHP;
                //                        if (f == ff) {
                //                            visualizaServiciosDisponibles();
                //                        } else {
                //                            visualizaServiciosDisponibles(true);
                //                        }
                //                    });

                $("#nuevo_directo_fecha").change(function() {
                    var f = $(this).val();
                    var d = "";
                    var m = "";

                    if (diaPHP.toString().length == 1) {
                        d = "0" + diaPHP;
                    } else {
                        d = diaPHP;
                    }

                    if (mesPHP.toString().length == 1) {
                        m = "0" + mesPHP;
                    } else {
                        m = mesPHP;
                    }
                    var ff = d + "/" + m + "/"
                    anoPHP;
                    if (f == ff) {
                        visualizaServiciosDisponibles();
                    } else {
                        visualizaServiciosDisponibles(true);
                    }
                    datosRecogidaDirecto.hora = $("#nueva_recogida_horario1_desde1 option:selected").html();
                    setTimeout(function() {
                        $("#nueva_recogida_horario1_desde1").change();
                        datosRecogidaDirecto.hora = $("#nueva_recogida_horario1_desde1 option:selected").html();
                    }, 250);
                });

                setTimeout(function() {
                    $("#fecha_hora_servicio_directo_ahora").change();
                }, 1000);

                var error221 = "";
                var error = "";
                //normal
                if (destinosDirecto.length == 0) {
                    error221 = "Debe seleccionar al menos una direccion de destino.";
                    error = "-";
                    Swal.fire({
                        text: error221
                    });
                    $("#nuevo_envio_buscar_destinatario").focus();
                }
                errorDestino = "";
                for (var i = 0; i < destinosDirecto.length; i++) {
                    if (destinosDirecto[i][1] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Destinatario'\n";
                    }
                    if (destinosDirecto[i][2] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Codigo postal'\n";
                    }
                    if (destinosDirecto[i][3] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Poblacion'\n";
                    }
                    if (destinosDirecto[i][4] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Direccion'\n";
                    }
                    if (destinosDirecto[i][6] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Telefono (movil)'\n";
                    }
                    //if (destinosDirecto[i][7] == "") {
                    //    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Email'\n";
                    //}
                    if (destinosDirecto[i][9] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Pais'\n";
                    }
                    if (destinosDirecto[i][12] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'IdDireccion'\n";
                    }
                    if (destinosDirecto[i][14] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informacion sobre las coordenadas.\n";
                    }
                    if (destinosDirecto[i][16] == "") {
                        errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'bultos'\n";
                    }
                    if (destinosDirecto[i][17] == "") {
                        //ES LA DESCRIPCION DE MERCANCIA, QUE SE SUPONE NO OBLIGATORIA.
                        //errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Destinatario'\n";
                    }
                }

                if (errorDestino != "") {
                    Swal.fire({
                        text: errorDestino
                    });
                    error = "-";
                }

                if (error == "" && error221 == "") {
                    document.getElementById('nuevo_envio_paso_destino_bola').style.cursor = "pointer";
                    document.getElementById('nuevo_envio_paso_destino_texto').style.cursor = "pointer";
                    //document.getElementById('nuevo_envio_resumen_destino_imagen').style.cursor = "pointer";
                    //document.getElementById('nuevo_envio_resumen_destino').style.cursor = "pointer";
                    document.getElementById('nuevo_envio_paso_dimensiones_bola').style.cursor = "default";
                    document.getElementById('nuevo_envio_paso_dimensiones_texto').style.cursor = "default";
                    //document.getElementById('nuevo_envio_resumen_contenido_imagen').style.cursor = "default";
                    //document.getElementById('nuevo_envio_resumen_contenido').style.cursor = "default";
                    document.getElementById('nuevo_envio_paso_dimensiones_texto').style.fontFamily = 'cuerpo';
                    document.getElementById('nuevo_envio_paso_dimensiones_bola').style.background = "#FFF";
                    document.getElementById('nuevo_envio_paso_servicio_bola').style.background = "#00C0F3";
                    document.getElementById('nuevo_envio_paso_servicio_texto').style.fontFamily = 'negrita', 'negritaIE';
                    document.getElementById('nuevo_envio_paso_destino_texto').style.fontFamily = 'cuerpo';
                    document.getElementById('nuevo_envio_resumen_mas_info').style.display = "none";
                    //visualizaServiciosDisponibles();



                    //$("#nuevo_envio_directo_servicio").trigger("propio");

                    //tenemos que determinar si hay algun destino en la zona 0 ó 1 (solo si el origen del directo es zona Extraradio)
                    var parametros = {
                        "origenLat": origenLatitud,
                        "origenLon": origenLongitud,
                        "proveedor": nuevoDirectoProveedor,
                        "servicio": servicioDirecto
                    };
                    $.ajax({
                        data: parametros,
                        url: 'calcular_origen_extraradio.php',
                        type: 'post',
                        success: function(response) {
                            if (parseInt(response.es_extraradio) == 1) {
                                //calcular si algun destino es zona 0 o zona 1
                                origen_es_extraradio = true;
                                var param = {
                                    "destinos": JSON.stringify(destinosDirecto),
                                    "radio": response.radio,
                                    "latP": response.latP,
                                    "lonP": response.lonP
                                };
                                $.ajax({
                                    data: param,
                                    url: 'comprueba_destinos_zona0_o_1.php',
                                    type: 'post',
                                    success: function(response) {
                                        if (parseInt(response.ok) == 1) {
                                            cargar_servicios_directo();
                                            setTimeout(function() {
                                                visualizaServiciosDisponibles();
                                            }, 100);
                                            //visualizaServiciosDisponibles();
                                        } else {
                                            buscar_destinatario_nuevo_envio("", 'listado_buscar_destinatario');
                                            $("#inputVolverAOrigen").show();
                                            $("#textVolverAOrigen").show();
                                            $("#inputRutaOptima").show();
                                            $("#textRutaOptima").show();
                                            document.getElementById('nuevo_envio_paso_origen_bola').style.cursor = "pointer";
                                            document.getElementById('nuevo_envio_paso_origen_texto').style.cursor = "pointer";
                                            document.getElementById('nuevo_envio_paso_origen_texto').style.fontFamily = 'cuerpo';
                                            document.getElementById('nuevo_envio_paso_destino_bola').style.cursor = "default";
                                            document.getElementById('nuevo_envio_paso_destino_texto').style.cursor = "default";
                                            document.getElementById('nuevo_envio_paso_dimensiones_bola').style.cursor = "default";
                                            document.getElementById('nuevo_envio_paso_dimensiones_texto').style.cursor = "default";
                                            document.getElementById('nuevo_envio_paso_servicio_bola').style.cursor = "default";
                                            document.getElementById('nuevo_envio_paso_servicio_texto').style.cursor = "default";
                                            document.getElementById('nuevo_envio_paso_dimensiones_bola').style.background = "#FFF";
                                            document.getElementById('nuevo_envio_paso_dimensiones_texto').style.fontFamily = 'cuerpo';
                                            document.getElementById('nuevo_envio_paso_servicio_bola').style.background = "#FFF";
                                            document.getElementById('nuevo_envio_paso_servicio_texto').style.fontFamily = 'cuerpo';
                                            document.getElementById('nuevo_envio_paso_destino_bola').style.background = "#00C0F3";
                                            document.getElementById('nuevo_envio_paso_destino_texto').style.fontFamily = 'negrita', 'negritaIE';
                                            document.getElementById('nuevo_envio_resumen_mas_info').style.display = "none";
                                            dibujarOrigenComoDestino();
                                            dibujarNuevoDestino();
                                            setTimeout(function() {
                                                $("#nuevo_envio_buscar_destinatario").focus();
                                            }, 1000);
                                            //                                                $("#nuevo_envio_paso").animate({
                                            //                                                    marginLeft: "-754px"
                                            //                                                }, 1);$
                                            $("#nuevo_envio_paso").css({
                                                "margin-left": "-754px"
                                            });
                                            Swal.fire({
                                                text: response.error
                                            });
                                        }
                                    },
                                    dataType: "JSON"
                                });
                                cambiarAjustesRecogidaDirecto(1);
                                $("#fecha_hora_servicio_directo_programar").prop("checked", "checked");
                                $("#fecha_hora_servicio_directo_ahora").prop("disabled", "disabled");
                                $("#fecha_hora_servicio_directo_ahora").change(function() {
                                    //nada
                                })
                                $("label[for=fecha_hora_servicio_directo_ahora]").css("color", "silver");
                                $("label[for=fecha_hora_servicio_directo_ahora]").css("cursor", "not-allowed");


                            } else {
                                origen_es_extraradio = false;
                                $("#fecha_hora_servicio_directo_ahora").removeAttr("disabled");
                                $("#fecha_hora_servicio_directo_ahora").removeProp("disabled");
                                $("label[for=fecha_hora_servicio_directo_ahora]").css({
                                    "cursor": "pointer",
                                    "color": "#636365"
                                });
                                cargar_servicios_directo();
                                //                                    setTimeout(function () {
                                //                                        visualizaServiciosDisponibles();
                                //                                    }, 100);
                                if (datosRecogidaDirecto.frecuencia == undefined) {
                                    visualizaServiciosDisponibles(true);
                                    $("#nueva_recogida_horario1_desde1 option").each(function(i, el) {
                                        if ($(this).html() == datosRecogidaDirecto.hora) {
                                            $(this).attr("selected", "selected");
                                        }
                                    })
                                } else {
                                    visualizaServiciosDisponibles();
                                    cambiarAjustesRecogidaDirecto(0);
                                    $("#fecha_hora_servicio_directo_ahora").prop("checked", "checked");
                                    $("#fecha_hora_servicio_directo_ahora").removeProp("disabled", "disabled");
                                    $("label[for=fecha_hora_servicio_directo_ahora]").css("color", "#636365");
                                    $("label[for=fecha_hora_servicio_directo_ahora]").css("cursor", "pointer");
                                    $("#fecha_hora_servicio_directo_ahora").change(function() {
                                        cambiarAjustesRecogidaDirecto(0);
                                    });
                                }

                            }
                            //cambiarAjustesRecogidaDirecto(1);
                        },
                        dataType: "JSON"
                    });
                }


            } else if (margen == -2262) {
                // if (seguir == true) {
                //     //var obligadoCentroDeCoste = "php echo $_SESSION["centroDeCoste"]; ?>";
                //     var diaActual = "<?php echo date("d"); ?>";
                //     var mesActual = "<?php echo date("m"); ?>";
                //     var anoActual = "<?php echo date("Y"); ?>";
                //     var fecha = document.getElementById('nuevo_envio_fecha').value;
                //     var diaSeleccionado = fecha.substr(0, 2);
                //     var mesSeleccionado = fecha.substr(3, 2);
                //     var anoSeleccionado = fecha.substr(6, 4);
                //     if ((anoSeleccionado < anoActual) || (anoSeleccionado == anoActual && mesSeleccionado < mesActual) || (anoSeleccionado == anoActual && mesSeleccionado == mesActual && diaSeleccionado < diaActual)) {
                //         error = error + "No puede grabar envíos con fechas anteriores a la actual.\n";
                //     }
                //     if (departamentoObligatorio == 1 && nuevoDirectoDepartamento == "") {
                //         error = error + "Debe indicar un departamento obligatoriamente.\n";
                //     }
                //     var diaSemana = new Date(anoSeleccionado + '/' + mesSeleccionado + '/' + diaSeleccionado);
                //     diaSemana = diaSemana.getUTCDay();
                //     diaSemana = diaSemana + 1;
                //     if (diaSemana == 6 && grabarSabado == "N") {
                //         error = error + "No puede grabar envíos con salida en Sábado.\n";
                //     }
                //     if (diaSemana == 7 && grabarDomingo == "N") {
                //         error = error + "No puede grabar envíos con salida en Domingo.\n";
                //     }
                //     var servicio = document.getElementById('nuevo_envio_directo_servicio').value;
                //     var sabado = document.getElementById('nuevo_envio_sabado').checked;
                //     if ((servicio != '010' && servicio != '10S' && servicio != '014' && servicio != '14S' && servicio != '12O' && servicio != '13D' && servicio != '008') && sabado == true) {
                //         error = error + "Solo puede realizar entregas sábado con los servicios 10, 13 horas y recogeran en delegación.\n";
                //     }

                //     ////////////////////////centro de coste///////////////////////////////

                //     if (centroCosteObligatorio[0] == "1" && global_centroDeCoste === "") {
                //         error = error + "Es obligatorio informar del centro de coste.\n";
                //     }

                //     ////////////////////////centro de coste///////////////////////////////

                //     //integracion PW
                //     //formulario wizard. 
                //     //capturo de que subtipo pertenece el servicio (paqueteria ó paleteria)
                //     var subtipo = $("#nuevo_envio_directo_servicio option:selected").attr("subtipo");
                //     var paleteria = false;
                //     //si pertenece a paleteria pongo la variabel a true.
                //     if (subtipo.toUpperCase() == "PALETERIA") {
                //         paleteria = true;
                //     }
                //     //fin integracion PW
                //     if (diaSemana != 5 && sabado == true) {
                //         error = error + "Solo puede realizar entregas sábado con envíos emitidos el viernes.\n";
                //     }
                //     if ($("#nuevo_envio_valor").val() >= 1200) {
                //         error = "Para esta cantidad es necesario comunicarse con ATC Impackta. Telefono 93 689 84 70.";
                //         //Swal.fire({                text:error);
                //     } else if ($("#nuevo_envio_valor").val() > 0) {
                //         if (($("#nuevo_envio_valor").val() > 0 && $("#nuevo_envio_descripcion").val().length == 0)) {
                //             error = "Para esta cantidad es necesario designar obligatoriamente una descripcion.";
                //             //Swal.fire({                text:error);
                //         }
                //     }
                //     if (error == "") {
                //         var pesoTotal = document.getElementById('nuevo_envio_peso_total').value;
                //         /*for(i=0;i<nuevoDirectoBultos.length;i++)

                //          pesoTotal = parseFloat(pesoTotal) + parseFloat(nuevoDirectoBultos[i][0]);*/
                //         //document.getElementById('nuevo_envios_resumen_peso').innerHTML = document.getElementById('nuevo_envio_bultos').value + " bultos (" + pesoTotal + " kg)";
                //         //document.getElementById('nuevo_envios_resumen_peso_resumen').innerHTML = document.getElementById('nuevo_envio_bultos').value + " bultos (" + pesoTotal + " kg)";
                //         dibujar_resumen_bultos(1, "undefined");
                //         document.getElementById('nuevo_envio_paso_dimensiones_bola').style.cursor = "default";
                //         document.getElementById('nuevo_envio_paso_dimensiones_texto').style.cursor = "default";
                //         document.getElementById('nuevo_envio_resumen_contenido_imagen').style.cursor = "default";
                //         document.getElementById('nuevo_envio_resumen_contenido').style.cursor = "default";
                //         document.getElementById('nuevo_envio_paso_servicio_bola').style.cursor = "pointer";
                //         document.getElementById('nuevo_envio_paso_servicio_texto').style.cursor = "pointer";
                //         document.getElementById('nuevo_envio_resumen_servicio_imagen').style.cursor = "pointer";
                //         document.getElementById('nuevo_envio_resumen_servicio').style.cursor = "pointer";
                //         document.getElementById('nuevo_envio_paso_servicio_texto').style.fontFamily = 'cuerpo';
                //         document.getElementById('nuevo_envio_paso_dimensiones_bola').style.background = "#00C0F3";
                //         document.getElementById('nuevo_envio_paso_dimensiones_texto').style.fontFamily = 'negrita', 'negritaIE';
                //         document.getElementById('nuevo_envio_resumen_mas_info').style.display = "block";
                //     }
                // }
                verResumen();
                noSigue = true;
            }

            if (error == "") {
                if (noSigue) {

                } else {
                    $("#boton_nuevo_envio_siguiente_origen").prop("disabled", "disabled");
                    $("#boton_nuevo_envio_atras_destino").prop("disabled", "disabled");
                    $("#boton_nuevo_envio_siguiente_destino").prop("disabled", "disabled");
                    $("#boton_nuevo_envio_siguiente_servicio").prop("disabled", "disabled");
                    $("#boton_nuevo_envio_siguiente_servicio_atras").prop("disabled", "disabled");
                    $("#nuevo_envio_grabar").prop("disabled", "disabled");
                    $("#nuevo_envio_grabar_atras").prop("disabled", "disabled");
                    //                        if (transicion == false) {
                    //                            transicion = true;
                    //                            $("#nuevo_envio_paso").animate({
                    //                                marginLeft: margen + "px"
                    //                            }, 400);
                    //                            console.log("hea, hea");
                    //                        }

                    //setTimeout(function () {
                    if (transicion == false) {
                        transicion = true;
                        $("#nuevo_envio_paso").css({
                            "margin-left": margen + "px"
                        });
                        //transicion = false;
                        //}, 390);

                    }
                    setTimeout(function() {
                        $("#boton_nuevo_envio_siguiente_origen").removeProp("disabled");
                        $("#boton_nuevo_envio_atras_destino").removeProp("disabled");
                        $("#boton_nuevo_envio_siguiente_destino").removeProp("disabled");
                        $("#boton_nuevo_envio_siguiente_servicio").removeProp("disabled");
                        $("#boton_nuevo_envio_siguiente_servicio_atras").removeProp("disabled");
                        $("#nuevo_envio_grabar").removeProp("disabled");
                        $("#nuevo_envio_grabar_atras").removeProp("disabled");

                        $("#boton_nuevo_envio_siguiente_origen").removeAttr("disabled");
                        $("#boton_nuevo_envio_atras_destino").removeAttr("disabled");
                        $("#boton_nuevo_envio_siguiente_destino").removeAttr("disabled");
                        $("#boton_nuevo_envio_siguiente_servicio").removeAttr("disabled");
                        $("#boton_nuevo_envio_siguiente_servicio_atras").removeAttr("disabled");
                        $("#nuevo_envio_grabar").removeAttr("disabled");
                        $("#nuevo_envio_grabar_atras").removeAttr("disabled");
                        transicion = false;
                    }, 1000)
                }

                //                    setTimeout(function () {
                //                        if (margen == 0)
                //                            document.getElementById('boton_nuevo_envio_siguiente_origen').focus();
                //                        else if (margen == -754)
                //                            document.getElementById('nuevo_envio_buscar_destinatario').focus();
                //                        else if (margen == -1508)
                //                            document.getElementById('boton_nuevo_envio_siguiente_servicio').focus();
                //                        else if (margen == -2262)
                //                            document.getElementById('boton_nuevo_envio_siguiente_servicio').focus();
                //                    }, 650);
            } else {
                if (error != "" && error != "-")
                    Swal.fire({
                        html: error
                    });
            }
        }

    }



    /****************************************************************************
     NUEVA DIRECCION DE ORIGEN
     *****************************************************************************/
    $("#nuevo_directo_nuevo_origen").click(function(e) {
        $("#sombra").show();
        muestraFormularioNuevaDireccionOrigen();
    });

    function muestraFormularioNuevaDireccionOrigen() {
        //            document.getElementById('editar_remitente_remitente').value = nuevoDirectoOrigen;
        //            document.getElementById('editar_remitente_cp').value = nuevoDirectoCpOrigen;
        //            document.getElementById('editar_remitente_poblacion').value = nuevoDirectoPoblacionOrigen;
        //            document.getElementById('editar_remitente_direccion').value = nuevoDirectoDireccionOrigen;
        //            document.getElementById('editar_remitente_telefono').value = nuevoDirectoTelefonoOrigen;
        //            document.getElementById('editar_remitente_email').value = nuevoDirectoEmailOrigen;
        //            
        document.getElementById('editar_remitente_remitente').value = "";
        document.getElementById('editar_remitente_cp').value = "";
        document.getElementById('editar_remitente_poblacion').value = "";
        document.getElementById('editar_remitente_direccion').value = "";
        document.getElementById('editar_remitente_telefono').value = "";
        document.getElementById('editar_remitente_email').value = "";
        $('#ventana_editar_remitente').delay(100);
        $('#ventana_editar_remitente').fadeIn(300, document.getElementById('editar_remitente_remitente').focus());
    }

    function editar_remitente(remitente, cp, poblacion, direccion, telefono, email, pais) {
        if (remitente.trim().length == 0 || cp.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0 || telefono.trim().length == 0) {
            Swal.fire({
                text: "Debe indicar:\n-Remitente\n-Código postal\n-Dirección\n-Teléfono"
            });
        } else {
            //nuevoDirectoOrigenId = Math.floor(Math.random() * 899999) + 100000;
            nuevoDirectoOrigenId = randomId();
            nuevoDirectoOrigen = document.getElementById('editar_remitente_remitente').value;
            nuevoDirectoCpOrigen = document.getElementById('editar_remitente_cp').value;
            nuevoDirectoPoblacionOrigen = document.getElementById('editar_remitente_poblacion').value;
            nuevoDirectoDireccionOrigen = document.getElementById('editar_remitente_direccion').value;
            nuevoDirectoTelefonoOrigen = document.getElementById('editar_remitente_telefono').value;
            nuevoDirectoEmailOrigen = document.getElementById('editar_remitente_email').value;
            nuevoDirectoPaisOrigen = "ESPAÑA"
            $('#ventana_editar_remitente').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);
            var nota = 0;
            var latitud;
            var longitud;
            var direccionOrigen = nuevoDirectoDireccionOrigen.replace(/[\/]+/g, "-");
            //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");
            var poblacionOrigen = nuevoDirectoPoblacionOrigen.replace(/[\/]+/g, "-");
            $.ajax({
                url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + nuevoDirectoCpOrigen + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                success: function(response) {
                    var coordenadas2 = response;
                    for (var i = 0; i < coordenadas2.features.length; i++) {
                        if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                            nota = parseFloat(coordenadas2.features[i].relevance);
                            latitud = coordenadas2.features[i].geometry.coordinates[1];
                            longitud = coordenadas2.features[i].geometry.coordinates[0];
                        }
                    }

                    $("div[origen=origen]").remove();
                    truckLocation = [longitud, latitud];
                    //warehouseLocation = truckLocation;
                    var marker = document.createElement('div');
                    marker.className = 'markerDO';
                    $(marker).attr("origen", "origen");
                    $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");

                    var popIp = new mapboxgl.Popup({
                        offset: 25
                    }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigen + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");

                    // Create a new marker
                    truckMarker = new mapboxgl.Marker(marker)
                        .setLngLat(truckLocation)
                        .setPopup(popIp)
                        .addTo(mapaAuxiliar);

                    mapaAuxiliar.flyTo({
                        center: truckLocation,
                        zoom: 14,
                        bearing: 0,
                        speed: 1.5, // make the flying slow
                        curve: 1.5, // change the speed at which it zooms out
                        easing: function(t) {
                            return t;
                        }
                    });
                    newDropoff(0, 0);
                    setTimeout(function() {
                        newDropoff_back(origenLongitud, origenLatitud);
                    }, 500)
                },
                dataType: "json"
            });
            agregar_nuevo_origen_directo();
            //nuevo_envio_dibujar_direcciones_origen();
            seleccionar_direccion_origen(nuevoDirectoOrigenId, '1');
            //                setTimeout(function (){
            //                    $("#sombra").hide();
            //                },400);

        }
    }

    /**************************************************************
     *				BUSQUEDA POBLACIONES
     ***************************************************************/
    function seleccionar_poblacion_fallo_canalizacion(codigoPostal, poblacion) {
        $("#seleccion_poblacion_buscar").val("");
        if (canalizacion(codigoPostal, poblacion, 'listado_buscar_destinatario') == true) {
            nuevoEnvioCp = codigoPostal;
            nuevoEnvioPoblacion = poblacion;
            if ($("#ventana_nuevo_destino_directo").css("display") == "none") {
                agregarDestinoFormulario();
            } else {
                console.log("no agrego por que no se la direccion, solo he corregido.");
            }

            $('#ventana_seleccion_poblacion').fadeOut(300);
            //$('#sombra').delay(300);
            //$('#sombra').fadeOut(100);
            document.getElementById('seleccion_poblacion_poblacion').value = '';
            document.getElementById('seleccion_poblacion_cp').value = '';
            if (tipoDirecto == "FIJO") {
                $("#nuevo_destino_directo_cp").val(codigoPostal);
                $("#nuevo_destino_directo_poblacion").val(poblacion);
                $('#ventana_seleccion_poblacion').fadeOut(300);
            } else {
                $("#nuevo_destino_directo_cp").val(codigoPostal);
                $("#nuevo_destino_directo_poblacion").val(poblacion);
                $('#ventana_seleccion_poblacion').fadeOut(300);
            }
        }
    }

    function buscar_poblacion_nuevo_envio(buscar, origen) {
        var n = buscar.trim().length;
        var html = "";
        if (n > 3) {
            for (i = 0; i < poblaciones.length; i++) {

                if (origen == "listado_buscar_codigo_postal_destino" || origen == "listado_buscar_seleccion_poblacion" || origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino" || origen == "listado_editar_albaran_buscar_origen" || origen == "listado_editar_albaran_buscar_destino") {
                    if (poblaciones[i][2].indexOf(buscar) == 0 || poblaciones[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        html = html + "<div class='seleccion_lista' onmousedown=\"seleccionar_poblacion(" + i + ", '" + origen + "')\"  onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
                    }
                } else {
                    if (poblaciones[i][2].indexOf(buscar) == 0) {
                        html = html + "<div class='seleccion_lista' onmousedown=\"seleccionar_poblacion(" + i + ", '" + origen + "')\" onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
                    }
                }
            }
        } else {
            document.getElementById(origen).style.display = "none";
        }

        if (html == "") {
            document.getElementById(origen).style.display = "none";
        } else {
            document.getElementById(origen).style.display = "block";
            document.getElementById(origen).innerHTML = html;
        }
    }

    function seleccionar_poblacion(num, origen) {
        var codigo = poblaciones[num][2];
        var nombre = poblaciones[num][1];
        if (origen == "listado_buscar_codigo_postal_destino") {
            document.getElementById('nuevo_destino_directo_cp').value = codigo;
            document.getElementById('nuevo_destino_directo_poblacion').value = nombre;
            document.getElementById('nuevo_destino_directo_direccion').focus();
        }
        if (origen == "listado_buscar_codigo_postal_destino_edicion") {
            document.getElementById('nuevo_destino_directoEdicion_cp').value = codigo;
            document.getElementById('nuevo_destino_directoEdicion_poblacion').value = nombre;
            document.getElementById('nuevo_destino_directoEdicion_direccion').focus();
        } else if (origen == "listado_buscar_codigo_postal_origen") {
            document.getElementById('editar_remitente_cp').value = codigo;
            document.getElementById('editar_remitente_poblacion').value = nombre;
            document.getElementById('editar_remitente_direccion').focus();
        } else if (origen == "listado_formulario_buscar_codigo_postal_origen") {
            document.getElementById('nuevo_envio_formulario_cp_remitente').value = codigo;
            document.getElementById('nuevo_envio_formulario_poblacion_remitente').value = nombre;
            document.getElementById('nuevo_envio_formulario_direccion_remitente').focus();
        } else if (origen == "listado_formulario_buscar_codigo_postal_destino") {
            document.getElementById('nuevo_envio_formulario_cp_destino').value = codigo;
            document.getElementById('nuevo_envio_formulario_poblacion_destino').value = nombre;
            if (canalizacion(codigo, nombre, origen) == true) {
                document.getElementById('nuevo_envio_formulario_direccion_destino').focus();
            } else {
                document.getElementById('seleccion_poblacion_aviso').innerHTML = "";
                document.getElementById('seleccion_poblacion_buscar').value = ''
                document.getElementById('seleccion_poblacion_poblacion').value = '';
                document.getElementById('seleccion_poblacion_cp').value = '';
                buscar_poblacion_nuevo_envio('', 'listado_buscar_seleccion_poblacion');
                $('#sombra').fadeIn(100);
                $('#ventana_seleccion_poblacion').delay(100);
                $('#ventana_seleccion_poblacion').fadeIn(300);
                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
            }
        } else if (origen == "listado_buscar_seleccion_poblacion") {
            document.getElementById('seleccion_poblacion_cp').value = codigo;
            document.getElementById('seleccion_poblacion_poblacion').value = nombre;
            document.getElementById('seleccion_poblacion_buscar').value = codigo + " - " + nombre;
        } else if (origen == "listado_consolidar_buscar_origen") {
            document.getElementById('consolidar_albaran_cp_origen').value = codigo;
            document.getElementById('consolidar_albaran_poblacion_origen').value = nombre;
            document.getElementById('consolidar_albaran_origen_texto').innerHTML = codigo + ", " + nombre;
            document.getElementById('consolidar_albaran_origen_texto').style.display = 'block';
            document.getElementById('consolidar_albaran_origen').style.display = 'none';
        } else if (origen == "listado_consolidar_buscar_destino") {
            document.getElementById('consolidar_albaran_cp_destino').value = codigo;
            document.getElementById('consolidar_albaran_poblacion_destino').value = nombre;
            if (canalizacion(codigo, nombre, origen) == true) {
                document.getElementById('consolidar_albaran_destino_texto').innerHTML = codigo + ", " + nombre;
                document.getElementById('consolidar_albaran_destino_texto').style.display = 'block';
                document.getElementById('consolidar_albaran_destino').style.display = 'none';
                $("#consolidar_albaran_destino").val(codigo + ", " + nombre);
            } else {
                document.getElementById('seleccion_poblacion_aviso').innerHTML = "";
                document.getElementById('seleccion_poblacion_buscar').value = ''
                document.getElementById('seleccion_poblacion_poblacion').value = '';
                document.getElementById('seleccion_poblacion_cp').value = '';
                buscar_poblacion_nuevo_envio('', 'listado_buscar_seleccion_poblacion');
                $('#sombra').fadeIn(100);
                $('#ventana_seleccion_poblacion').delay(100);
                $('#ventana_seleccion_poblacion').fadeIn(300);
                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
            }
        } else if (origen == "listado_editar_albaran_buscar_origen") {
            document.getElementById('editar_albaran_cp_origen').value = codigo;
            document.getElementById('editar_albaran_poblacion_origen').value = nombre;
            document.getElementById('editar_albaran_origen_texto').innerHTML = codigo + ", " + nombre;
            document.getElementById('editar_albaran_origen_texto').style.display = 'block';
            document.getElementById('editar_albaran_origen').style.display = 'none';
        } else if (origen == "listado_editar_albaran_buscar_destino") {
            document.getElementById('editar_albaran_cp_destino').value = codigo;
            document.getElementById('editar_albaran_poblacion_destino').value = nombre;
            if (canalizacion(codigo, nombre, origen) == true) {
                document.getElementById('editar_albaran_destino_texto').innerHTML = codigo + ", " + nombre;
                document.getElementById('editar_albaran_destino_texto').style.display = 'block';
                document.getElementById('editar_albaran_destino').style.display = 'none';
            } else {
                document.getElementById('seleccion_poblacion_aviso').innerHTML = "";
                document.getElementById('seleccion_poblacion_buscar').value = ''
                document.getElementById('seleccion_poblacion_poblacion').value = '';
                document.getElementById('seleccion_poblacion_cp').value = '';
                buscar_poblacion_nuevo_envio('', 'listado_buscar_seleccion_poblacion');
                $('#sombra').fadeIn(100);
                $('#ventana_seleccion_poblacion').delay(100);
                $('#ventana_seleccion_poblacion').fadeIn(300);
                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
            }
        } else if (origen == "listado_buscar_codigo_postal_editar_destino") {
            document.getElementById('editar_destino_cp').value = codigo;
            document.getElementById('editar_destino_poblacion').value = nombre;
            document.getElementById('editar_destino_direccion').focus();
        } else if (origen == "listado_buscar_codigo_postal_editar_directo") {
            document.getElementById('editar_parada_directo_cp').value = codigo;
            document.getElementById('editar_parada_directo_poblacion').value = nombre;
            document.getElementById('editar_parada_directo_direccion').focus();
        } else if (origen == "listado_buscar_codigo_postal_origen_edicionDirecto") {
            document.getElementById('directoEditar_remitente_cp').value = codigo;
            document.getElementById('directoEditar_remitente_poblacion').value = nombre;
            document.getElementById('directoEditar_remitente_direccion').focus();
            cargar_servicios_directo_edicion(document.getElementById('directoEditar_remitente_cp').value, undefined, document.getElementById('directoEditar_remitente_poblacion').value, document.getElementById('directoEditar_remitente_direccion').value);
        } else if (origen == "listado_buscar_codigo_postal_origen_d") {
            document.getElementById('editar_remitente_cp_d').value = codigo;
            document.getElementById('editar_remitente_poblacion_d').value = nombre;
            document.getElementById('editar_remitente_direccion_d').focus();
            cargar_servicios_directo_edicion(document.getElementById('editar_remitente_cp_d').value, undefined, document.getElementById('editar_remitente_poblacion_d').value, document.getElementById('editar_remitente_direccion_d').value);
        }
        //listado_buscar_codigo_postal_destino

        buscar_poblacion_nuevo_envio("", origen);
    }

    function seleccionar_poblacion_intro(buscar, origen) {
        var n = buscar.trim().length;
        if (n > 3) {
            var resultados = 0;
            var i = 0;
            var num = "";
            while (i < poblaciones.length && resultados <= 1) {
                if (poblaciones[i][2].indexOf(buscar) == 0) {
                    num = i;
                    resultados = resultados + 1
                }
                i = i + 1;
            }

            if (resultados == 1) {
                seleccionar_poblacion(num, origen);
            }
        }
    }

    function abrir_poblaciones(origen) {
        document.getElementById('buscar_poblacion_listado').value = ""
        document.getElementById('mostrar_poblaciones').innerHTML = "";
        document.getElementById('buscar_poblacion_listado_origen').value = origen;
        $('#sombra2').fadeIn(100);
        $('#ventana_poblaciones').delay(100);
        $('#ventana_poblaciones').fadeIn(300);
    }

    function buscar_poblaciones_listado(origen, buscar) {
        if (buscar.trim().length == 0) {
            Swal.fire({
                text: "Indique qué población o código postal desea buscar"
            });
        } else {
            var parametros = {
                "origen": origen,
                "buscar": buscar
            }

            $.ajax({
                data: parametros,
                url: 'cargar_poblaciones.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_poblaciones").html(response);
                }
            });
        }
    }


    /****************************************************************************
     *                        DESTINO (MENU)
     *****************************************************************************/
    function abrir_nuevo_direccion_destino(origen) {
        //IGDI-532
        //blanqueamos variables
        arrayDeBultosR = [];
        $("#sombra").show();
        if (origen == "listado_buscar_destinatario") {
            //Cambiamos el titulo por edicion
            $("#ventana_nuevo_destino_directo div[class=ventana_titulo]").html("Nuevo destino");
            //cambio el texto del guardado (check)
            $("label[for=nuevo_destino_directo_guardar]").html("Guardar en mis contactos");
            //cambio la accion del boton.
            $("#boton_nueva_direccion_destino").attr("onclick", "nueva_direccion_destino(document.getElementById('nuevo_destino_directo_codigo').value, document.getElementById('nuevo_destino_directo_destinatario').value, document.getElementById('nuevo_destino_directo_cp').value, document.getElementById('nuevo_destino_directo_poblacion').value, document.getElementById('nuevo_destino_directo_direccion').value, document.getElementById('nuevo_destino_directo_telefono').value, document.getElementById('nuevo_destino_directo_movil').value, document.getElementById('nuevo_destino_directo_email').value, document.getElementById('nuevo_destino_directo_observaciones').value, document.getElementById('nuevo_destino_directo_aviso_email').checked, document.getElementById('nuevo_destino_directo_aviso_sms').checked, document.getElementById('nuevo_destino_directo_guardar').checked, 'listado_buscar_destinatario', $('#nuevo_destino_directo_contacto').val(), $('#nuevo_destino_directo_pais').val(), 0,$('#nuevo_destino_directo_observaciones').val())");
            //lo blanqueo por si acaso.
            document.getElementById('nuevo_destino_directo_codigo').value = "";
            document.getElementById('nuevo_destino_directo_destinatario').value = "";
            $("#nuevo_destino_directo_pais").val("ESPAÑA");
            document.getElementById('nuevo_destino_directo_cp').value = "";
            document.getElementById('nuevo_destino_directo_poblacion').value = "";
            document.getElementById('nuevo_destino_directo_direccion').value = "";
            document.getElementById('nuevo_destino_directo_telefono').value = "";
            document.getElementById('nuevo_destino_directo_movil').value = "";
            document.getElementById('nuevo_destino_directo_email').value = "";
            document.getElementById('nuevo_destino_directo_contacto').value = "";
            document.getElementById('nuevo_destino_directo_observaciones').value = "";
            document.getElementById('nuevo_destino_directo_aviso_email').checked = false;
            document.getElementById('nuevo_destino_directo_aviso_sms').checked = false;
            document.getElementById('nuevo_destino_directo_guardar').checked = false;

            $("#nuevo_destino_directo_observaciones").val("");


            $('#sombra').fadeIn(100);
            $('#ventana_nuevo_destino_directo').delay(100);
            $('#ventana_nuevo_destino_directo').fadeIn(300);
            $("#nuevo_destino_pais").val("ESPAÑA");
            setTimeout(function() {
                $("#nuevo_destino_destinatario").focus();
            }, 300);
        } else if (origen == "listado_formulario_buscar_destinatario") {
            document.getElementById('nuevo_envio_formulario_guardar').checked = true;
            document.getElementById('nuevo_envio_formulario_codigo_destinatario').style.display = 'block';
        }

        buscar_destinatario_nuevo_envio("", origen);
        setTimeout(function() {
            $("#nuevo_destino_directo_destinatario").focus();
        }, 500);


    }

    function limpiarDestinatarioFormulario() {
        limpiaDestinarario();
        $("#datos_destinatario").html("");
        $("#nuevo_envio_buscar_destinatario").focus();
        $("#destinatarios_agregados").show();
        if (destinosDirecto.length == 0) {
            $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "340px");
            $("#boton_nuevo_envio_atras_destino").css("margin-top", "340px");
        } else {
            $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
            $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
        }
    }



    function agregarDestinoFormulario() {
        $("#rutaOptima").removeAttr("checked");
        rutaOptima = false;
        //if (nuevoEnvioMovil.trim() == "") {
        //    Swal.fire({                text:"-El campo movil es obligatorio.");
        //    setTimeout(function () {
        //        if ($("#numeroTelefonoDestinoSeleccionado").val() != "") {
        //            $("#numeroMovilDestinoSeleccionado").focus();
        //        } else {
        //            $("#numeroTelefonoDestinoSeleccionado").focus();
        //        }
        //    }, 200)
        //} else {
        var temp = [];
        temp.push(nuevoEnvioCodigoDestinatario);
        temp.push(nuevoEnvioDestinatario);
        temp.push(nuevoEnvioCp);
        temp.push(nuevoEnvioPoblacion);
        temp.push(nuevoEnvioDireccion);
        temp.push(nuevoEnvioTelefono);
        temp.push(nuevoEnvioMovil);
        temp.push(nuevoEnvioEmail);
        temp.push(nuevoEnvioObservaciones);
        temp.push(nuevoEnvioPais);
        temp.push(avisoSMS);
        temp.push(avisoEmail);
        temp.push(idDireccionHabitualSeleccionada);
        var tempId = idDireccionHabitualSeleccionada;
        temp.push(nuevoEnvioPersonaContacto);
        temp.push(posicion);
        var loc = posicion;
        temp.push(exactitud);
        temp.push($("#numeroBulto" + idDireccionHabitualSeleccionada).val());
        temp.push($("#descripcionContenido" + idDireccionHabitualSeleccionada).val());

        destinosDirecto.push(temp);
        if (posicion == "" || posicion == null) {
            var direccionOrigen = nuevoEnvioDireccion.replace(/[\/]+/g, "-");

            var poblacionOrigen = nuevoEnvioPoblacion.replace(/[\/]+/g, "-");
            var nota = 0;
            var latitud = '41';
            var longitud = '2'
            $.ajax({
                url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + nuevoEnvioCp + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                success: function(response) {
                    var coordenadas2 = response;
                    for (var i = 0; i < coordenadas2.features.length; i++) {
                        if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                            nota = parseFloat(coordenadas2.features[i].relevance);
                            latitud = coordenadas2.features[i].geometry.coordinates[1];
                            longitud = coordenadas2.features[i].geometry.coordinates[0];
                        }
                    }
                    var key_i = -1;
                    for (var i = 0; i < destinosDirecto.length; i++) {
                        if (destinosDirecto[i][12] == tempId) {
                            key_i = i;
                            destinosDirecto[i][14] = '{"lat":' + latitud + ', "lon":' + longitud + '}';
                        }
                    }
                    var parametros = {
                        "codigo": destinosDirecto[key_i][0],
                        "destinatario": destinosDirecto[key_i][1],
                        "cp": destinosDirecto[key_i][2],
                        "poblacion": destinosDirecto[key_i][3],
                        "direccion": destinosDirecto[key_i][4],
                        "telefono": destinosDirecto[key_i][5],
                        "movil": destinosDirecto[key_i][6],
                        "email": destinosDirecto[key_i][7],
                        "observaciones": destinosDirecto[key_i][8],
                        "pais": destinosDirecto[key_i][9],
                        "avisoSMS": destinosDirecto[key_i][10],
                        "avisoEmail": destinosDirecto[key_i][11],
                        "idDireccionHabitual": destinosDirecto[key_i][12],
                        "latitud": latitud,
                        "longitud": longitud,
                        "personaContacto": destinosDirecto[key_i][13]
                    };
                    $.ajax({
                        data: parametros,
                        url: 'update_direccion_habitual_directos.php',
                        type: 'post',
                        success: function(response) {},
                        dataType: "json"
                    });
                    dibujarNuevoDestino();
                    limpiarDestinatarioFormulario();

                    warehouseLocation = [longitud, latitud];
                    newDropoff(longitud, latitud);
                    updateDropoffs(dropoffs);
                    setTimeout(function() {
                        newDropoff_back(origenLongitud, origenLatitud);
                    }, 500)
                },
                dataType: "json"
            });
        } else {
            dibujarNuevoDestino();
            limpiarDestinatarioFormulario();
            var pos = JSON.parse(loc);
            lon = parseFloat(pos.lon);
            lat = parseFloat(pos.lat);
            warehouseLocation = [lon, lat];
            newDropoff(lon, lat);
            updateDropoffs(dropoffs);
            setTimeout(function() {
                newDropoff_back(origenLongitud, origenLatitud);
            }, 500)
        }
        //}
    }

    var htmlDireccionOrigen = ""
    var htmlDireccionOrigenRetorno = "";

    function dibujarOrigenComoDestino() {
        var html = "";
        var idd = randomId();
        html += "<div class='NOmovible' id='div_destino_origen" + idd + "' orden='0' style='float:left; width: 100%;margin-top: 10px;' >";
        html += "<div style='float:left; width: 97%; padding: 10px; background-color: lightgray;'>";
        //html += "<img class='movedor' style='cursor: grab; height: 23px' src='img/mover.png'>";
        html += "<span style='margin-left: 5px;width: 92%;overflow: hidden;white-space: nowrap;text-overflow: ellipsis;display: inline-block;margin-top: 3px;'><b>ORIGEN</b> " + nuevoDirectoOrigen + " | " + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + ", " + nuevoDirectoPoblacionOrigen + "</span>";
        var latt = origenLatitud;
        var lonn = origenLongitud;
        html += "<div style='float:right;cursor:pointer;' onclick='centrarMapa(" + latt + "," + lonn + ")'><img style='cursor:pointer;' src='img/punto_mapa.png' height='20px'/></div>";
        html += "</div>";
        //html += "<div style='float:left;width: 9%;'><img style='margin-top: 10px;margin-left: 10px; cursor: pointer;' src='img/editar-in.png'>";
        //html += "<img style='margin-top: 10px;margin-left: 10px; cursor: pointer;' src='img/eliminar-in.png'></div>"
        html += "</div>";
        htmlDireccionOrigen = html;
        $("#destinatarios_agregados").html(html).show();
    }

    function dibujarNuevoDestinoRetorno() {
        var html = "";
        var idd = randomId();
        html += "<div class='NOmovible' id='div_destino_origen_retorno" + idd + "' orden='0' style='float:left; width: 97%;margin-top: 10px;' >";
        html += "<div style='float:left; width: 97%; padding: 10px; background-color: lightgray;'>";
        //html += "<img class='movedor' style='cursor: grab; height: 23px' src='img/mover.png'>";
        html += "<span style='margin-left: 5px;width: 92%;overflow: hidden;white-space: nowrap;text-overflow: ellipsis;display: inline-block;margin-top: 3px;'><b>RETORNO A ORIGEN</b> " + nuevoDirectoOrigen + " | " + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + ", " + nuevoDirectoPoblacionOrigen + "</span>";
        var latt = origenLatitud;
        var lonn = origenLongitud;
        html += "<div style='float:right;cursor:pointer;' onclick='centrarMapa(" + latt + "," + lonn + ")'><img style='cursor:pointer;' src='img/punto_mapa.png' height='20px'/></div>";
        html += "</div>";
        //html += "<div style='float:left;width: 9%;'><img style='margin-top: 10px;margin-left: 10px; cursor: pointer;' src='img/editar-in.png'>";
        //html += "<img style='margin-top: 10px;margin-left: 10px; cursor: pointer;' src='img/eliminar-in.png'></div>"
        html += "</div>";
        htmlDireccionOrigenRetorno = html;
        //$("#destinatarios_agregados").html(html).show();
        dibujarNuevoDestino();
        $("#sombra").hide();
    }

    function dibujarNuevoDestino() {
        //AGREGAR ICONO SEGUN EXACTITUD!
        //AGREGAR ICONO SEGUN EXACTITUD!
        //AGREGAR ICONO SEGUN EXACTITUD!
        //AGREGAR ICONO SEGUN EXACTITUD!
        var html = "";

        for (var i = 0; i < destinosDirecto.length; i++) {
            //var idd = Math.floor(Math.random() * 899999) + 100000;
            //IGDI-113 (directos)
            var idd = randomId();
            html += "<div class='movible' id='div_destino_" + idd + "' orden='" + parseInt(i + 1) + "' style='float:left; width: 100%;margin-top: 10px;' nuevoEnvioCodigoDestinatario='" + destinosDirecto[i][0] + "' nuevoEnvioDestinatario='" + destinosDirecto[i][1] + "' nuevoEnvioCp='" + destinosDirecto[i][2] + "' nuevoEnvioPoblacion='" + destinosDirecto[i][3] + "' nuevoEnvioDireccion='" + destinosDirecto[i][4] + "' nuevoEnvioTelefono='" + destinosDirecto[i][5] + "' nuevoEnvioMovil='" + destinosDirecto[i][6] + "' nuevoEnvioEmail='" + destinosDirecto[i][7] + "' nuevoEnvioObservaciones='" + destinosDirecto[i][8] + "' nuevoEnvioPais='" + destinosDirecto[i][9] + "' nuevoEnvioAvisoSMS='" + destinosDirecto[i][10] + "' nuevoEnvioAvisoEmail='" + destinosDirecto[i][11] + "'  nuevoEnvioIdDireccionHabitual='" + destinosDirecto[i][12] + "' nuevoEnvioPersonaContacto='" + destinosDirecto[i][13] + "' posicion='" + destinosDirecto[i][14] + "' excactitud='" + destinosDirecto[i][15] + "' numeroBultos='" + destinosDirecto[i][16] + "' descripcionMercancia='" + destinosDirecto[i][17] + "' distancia='" + destinosDirecto[i][18] + "' tiempo='" + destinosDirecto[i][19] + "' descarga='" + JSON.stringify(destinosDirecto[i][20]) + "' carga='" + JSON.stringify(destinosDirecto[i][23]) + "' despaletizar='" + destinosDirecto[i][21] + "' desembalar='" + destinosDirecto[i][22] + "' ><div class='indicadorContador' style='padding-top: 8px;float: left;width: 4%;background: aliceblue;height: 35px;margin-right: 1%;font-size: 20px;text-align: center;'>" + (i + 1) + "</div>";
            html += "<div style='float:left; width: 80%; padding: 10px; background-color: #f1f1f1;'>";
            html += "<img class='movedor' style='cursor: grab; height: 23px' src='img/mover.png'>";
            html += "<span style='margin-left: 5px;width: 84%;overflow: hidden;white-space: nowrap;text-overflow: ellipsis;display: inline-block;'>" + destinosDirecto[i][1] + " | " + destinosDirecto[i][2] + ", " + destinosDirecto[i][3] + "</span>";
            var coordenadas = destinosDirecto[i][14].split(",");
            var latt = coordenadas[0].split(":")[1];
            var lonn = coordenadas[1].split(":")[1];
            lonn = lonn.substring(0, lonn.length - 1);
            html += "<div style='float:right;cursor:pointer;' onclick='centrarMapa(" + latt + "," + lonn + ")'><img style='cursor:pointer;' src='img/punto_mapa.png' height='20px'/></div>";
            html += "</div>";
            html += "<div style='float:left;width: 9%;'><img style='margin-left: 10px; cursor: pointer;' src='img/editar2.png' onclick='editarDestinoDirecto(\"div_destino_" + idd + "\")'>";
            html += "<img style='margin-top: 4px;margin-left: 10px; cursor: pointer;' src='img/eliminar2.png' onclick='eliminarDestinoDirecto(\"div_destino_" + idd + "\")'></div>"
            html += "</div>";
        }
        html = htmlDireccionOrigen + html;
        html = html + htmlDireccionOrigenRetorno;

        $("#destinatarios_agregados").html(html).show();
        $("#destinatarios_agregados").sortable({
            handle: '.movedor',
            cancel: '',
            items: ".movible",
            //placeholder: "marcado",
            axis: "y",
            classes: {
                "ui-sortable-helper": "marcado"
            },
            sort: function(event, ui) {
                $(".movible").css({
                    "margin-top": "15px",
                    "margin-bottom": "15px"
                    //"transition": "all .2s"
                });
            },
            change: function(event, ui) {
                //console.log("cambio");
                //console.log("helper", ui.helper);
                //console.log("item", ui.item);
                //console.log("sender", ui.sender);

            },
            stop: function(event, ui) {
                $(".movible").css({
                    "margin-top": "10px",
                    "margin-bottom": "0px"
                });
                $(".indicadorContador").each(function(i, el) {
                    $(this).html(i + 1);
                })
                //actualizamos el array de destinos.
                //obtenemos el orden actual
                var ordenActual = [];
                $("#destinatarios_agregados>div[class=movible]").each(function() {
                    var temp = [];
                    temp.push($(this).attr("nuevoEnvioCodigoDestinatario"));
                    temp.push($(this).attr("nuevoEnvioDestinatario"));
                    temp.push($(this).attr("nuevoEnvioCp"));
                    temp.push($(this).attr("nuevoEnvioPoblacion"));
                    temp.push($(this).attr("nuevoEnvioDireccion"));
                    temp.push($(this).attr("nuevoEnvioTelefono"));
                    temp.push($(this).attr("nuevoEnvioMovil"));
                    temp.push($(this).attr("nuevoEnvioEmail"));
                    temp.push($(this).attr("nuevoEnvioObservaciones"));
                    temp.push($(this).attr("nuevoEnvioPais"));
                    temp.push($(this).attr("nuevoEnvioAvisoSMS"));
                    temp.push($(this).attr("nuevoEnvioAvisoEmail"));
                    temp.push($(this).attr("nuevoEnvioIdDireccionHabitual"));
                    temp.push($(this).attr("nuevoEnvioPersonaContacto"));
                    temp.push($(this).attr("posicion"));
                    temp.push($(this).attr("exactitud"));
                    temp.push($(this).attr("numerobultos"));
                    temp.push($(this).attr("descripcionmercancia"));
                    temp.push($(this).attr("distancia"));
                    temp.push($(this).attr("tiempo"));

                    ordenActual.push(temp);
                });

                // $("#idaYVuelta").removeAttr("checked");
                // idaYvuelta = false;
                $("#rutaOptima").removeAttr("checked");
                rutaOptima = false;
                //copiamos el array.
                destinosDirecto = ordenActual;
                actulizaDatosMapaAuxiliar();
                newDropoff(0, 0);
                setTimeout(function() {
                    newDropoff_back(origenLongitud, origenLatitud);
                }, 500)
            }
        }).disableSelection();

        actulizaDatosMapaAuxiliar();
        newDropoff(0, 0);
        setTimeout(function() {
            newDropoff_back(origenLongitud, origenLatitud);
        }, 500)
        $("#sombra").hide();
    }

    function buscar_destinatario_nuevo_envio(buscar, origen) {
        var n = buscar.trim().length;
        var html = "";
        if (direccionesHabituales.length > 0) {
            if (n > 1) {
                var found = false;
                var i = 0;
                var contador = 0;
                while (i < direccionesHabituales.length && contador < 50) {
                    if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        var codigo = direccionesHabituales[i][1];
                        var nombre = direccionesHabituales[i][2];
                        var direccion = direccionesHabituales[i][3];
                        var poblacion = direccionesHabituales[i][4];
                        html = html + "<div class='seleccion_lista' onclick=\"seleccionar_destinatario('" + i + "', '" + origen + "')\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ", " + poblacion + ")</div></div>"
                        contador++;
                        found = true;
                    }
                    i++;
                }
                //html = html + "<div style='padding:5px; cursor:pointer; float:left; width:calc(100% - 10px); background:#1ac1f0; color:#FFF;' onclick=\"abrir_nuevo_direccion_destino('" + origen + "')\"><div style='float: left; margin-top: 2px;'>¿No encuentras lo que buscas?</div><div style='float: right; margin-top: 2px;'>Añadir nuevo destinatario</div><div style='float: right; margin-right: 10px;'><img src='img/nuevo_3.png' width='20' height='20' /></div></div>"
                //                    if (found == false) {
                //                        document.getElementById(origen).style.display = "none";
                //                    }
            } else {
                document.getElementById(origen).style.display = "none";
            }

            if (html == "") {
                document.getElementById(origen).style.display = "none";
            } else {
                document.getElementById(origen).style.display = "block";
                document.getElementById(origen).innerHTML = html;
            }
        }
    }

    function seleccionar_destinatario_intro(buscar, origen) {
        var n = buscar.trim().length;
        if (n > 1) {
            var resultados = 0;
            var i = 0;
            var num = "";
            while (i < direccionesHabituales.length && resultados <= 1) {
                if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                    num = i;
                    resultados++;
                }
                i = i + 1;
            }

            if (resultados == 1) {
                seleccionar_destinatario(num, origen);
            } else {
                $("#nuevo_destino_directo_contacto").focus();
                $("#listado_buscar_destinatario_editar").hide();
            }
        } else {

            $("#nuevo_destino_directo_contacto").focus();
            $("#listado_buscar_destinatario_editar").hide();

            //$("#boton_nuevo_envio_siguiente_destino").focus();
        }
    }

    function seleccionar_destinatario(num, origen) {
        idDireccionHabitualSeleccionada = direccionesHabituales[num][0];
        var codigo = direccionesHabituales[num][1];
        var destinatario = direccionesHabituales[num][2];
        var direccion = direccionesHabituales[num][3];
        var poblacion = direccionesHabituales[num][4];
        var codigoPostal = direccionesHabituales[num][5];
        var telefono = direccionesHabituales[num][6];
        var email = direccionesHabituales[num][7];
        var movil = direccionesHabituales[num][8];
        var observaciones = direccionesHabituales[num][9];
        var aviso_SMS = direccionesHabituales[num][10];
        var aviso_Email = direccionesHabituales[num][11];
        var pContacto = direccionesHabituales[num][12];
        var pais = direccionesHabituales[num][13];
        var id_direccion_habitual = direccionesHabituales[num][0];
        var pos = direccionesHabituales[num][14];
        var exa = direccionesHabituales[num][15];

        if (canalizacion(codigoPostal, poblacion, origen) == true) {
            if (origen == "listado_buscar_destinatario_editar") {
                $("#nuevo_destino_directo_codigo").val(codigo);
                $("#nuevo_destino_directo_destinatario").val(destinatario);
                $("#nuevo_destino_directo_contacto").val(pContacto);
                $("#nuevo_destino_directo_cp").val(codigoPostal);
                $("#nuevo_destino_directo_poblacion").val(poblacion);
                $("#nuevo_destino_directo_direccion").val(direccion);
                $("#nuevo_destino_directo_telefono").val(telefono);
                $("#nuevo_destino_directo_movil").val(movil);
                $("#nuevo_destino_directo_email").val(email);
                $("#nuevo_destino_directo_observaciones").val(observaciones);
            } else {
                console.log("canalizacion ok");
                nuevoEnvioCodigoDestinatario = codigo
                nuevoEnvioDestinatario = destinatario;
                nuevoEnvioCp = codigoPostal;
                nuevoEnvioPoblacion = poblacion;
                nuevoEnvioDireccion = direccion;
                nuevoEnvioTelefono = telefono;
                nuevoEnvioMovil = movil;
                nuevoEnvioEmail = email;
                nuevoEnvioObservaciones = observaciones;
                nuevoEnvioPais = pais.toUpperCase();
                avisoEmail = aviso_Email
                avisoSMS = aviso_SMS;
                idDireccionHabitualSeleccionada = id_direccion_habitual;
                nuevoEnvioPersonaContacto = pContacto;
                posicion = pos;
                exactitud = exa;
                //                if (avisoEmail == "S")
                //                    document.getElementById('nuevo_envio_aviso_email_destino').checked = true;
                //                else
                //                    document.getElementById('nuevo_envio_aviso_email_destino').checked = false;
                //                if (avisoSMS == "S")
                //                    document.getElementById('nuevo_envio_aviso_sms').checked = true;
                //                else
                //                    document.getElementById('nuevo_envio_aviso_sms').checked = false;
                var html = "";
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 405px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 405px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 405px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 405px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 405px; overflow: hidden; height: 16px;">' + pais.toUpperCase() + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 405px; overflow: hidden; height: 16px;"><div style="float: left;">Teléfono: <input onchange="nuevoEnvioTelefono = this.value" onkeypress = "if(event.keyCode == \'13\'){$(\'#numeroMovilDestinoSeleccionado\').focus();}" type="text" id="numeroTelefonoDestinoSeleccionado" style="width:100px; margin-top: -8px;border: none;color: #636365;cursor: pointer;" value="' + telefono + '"><img src="img/editar2.png" height="12px" style="cursor: pointer" onclick="$(\'#numeroTelefonoDestinoSeleccionado\').focus();"/></div><div style="float: left;margin-left: 15px;">Móvil: <input onchange="nuevoEnvioMovil = this.value" type="text" id="numeroMovilDestinoSeleccionado" onkeypress = "if(event.keyCode == \'13\'){$(\'#confirmarDestinararioDirecto\').focus();}" style="width:100px;margin-top: -8px;border: none;color: #636365;cursor: pointer;" value="' + movil + '">&nbsp;<img style="cursor: pointer" onclick="$(\'#numeroMovilDestinoSeleccionado\').focus();" src="img/editar2.png" height="12px"/></div></div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 405px; overflow: hidden; height: 16px;">Email: ' + email + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; margin-bottom:12px; width: 405px; overflow: hidden; height: 16px;">Observaciones: ' + observaciones + '</div>';
                html = html + '<div style="width: 332px; overflow: hidden; height: 228px; margin-left: 420px;">Número de bultos<input id="numeroBulto' + idDireccionHabitualSeleccionada + '" type="number" class="input" value="1" style="margin-left: 10px;width: 180px;border: none;background: white; margin-top: 10px;" placeholder="Número de bultos"><textarea id="descripcionContenido' + idDireccionHabitualSeleccionada + '" rows="6" cols="50" placeholder="Descripción de la mercancía, tamaño y peso." style="margin-top: 5px; width: 300px; height: 90px; border: 1px solid #f1f1f1; background-color: white;margin-bottom: 15px;"></textarea> <button id="cancelarDestinararioDirecto" class="boton">Cancelar</button><button id="confirmarDestinararioDirecto" class="boton" style="margin-left: 20px;">Agregar destino</button></div>';
            }
            if (origen == "listado_buscar_destinatario_editar") {
                //document.getElementById('datos_destinatario_editar').innerHTML = html;
            } else {
                document.getElementById('datos_destinatario').innerHTML = html;
                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "112px");
                $("#boton_nuevo_envio_atras_destino").css("margin-top", "112px");
            }

            //$("#destinatarios_agregados").hide();

            $("#nuevo_envio_buscar_destinatario").val("");
            $("#confirmarDestinararioDirecto").focus();
            $("#cancelarDestinararioDirecto").bind({
                click: function() {
                    limpiarDestinatarioFormulario();
                }
            });
            $("#confirmarDestinararioDirecto").bind({
                click: function() {
                    agregarDestinoFormulario();
                    setTimeout(function() {
                        $("#nuevo_envio_buscar_destinatario").focus();
                    }, 100);

                }
            });

            $("#numeroTelefonoDestinoSeleccionado").bind({
                keydown: function(e) {
                    if (e.keyCode == 8 || e.key == "0" || e.key == "1" || e.key == "2" || e.key == "3" || e.key == "4" || e.key == "5" || e.key == "6" || e.key == "7" || e.key == "8" || e.key == "9" || e.keyCode == "13") {
                        //no pasa nada
                    } else {
                        return false;
                    }
                }
            })

            $("#numeroMovilDestinoSeleccionado").bind({
                keydown: function(e) {
                    if (e.keyCode == 8 || e.key == "0" || e.key == "1" || e.key == "2" || e.key == "3" || e.key == "4" || e.key == "5" || e.key == "6" || e.key == "7" || e.key == "8" || e.key == "9" || e.keyCode == "13") {
                        //no pasa nada
                    } else {
                        return false;
                    }
                }
            })
            if (origen != "listado_buscar_destinatario_editar") {
                agregarDestinoFormulario();
            }
            //agregarDestinoFormulario();
            //document.getElementById('boton_nuevo_envio_siguiente_destino').focus();
        } else {
            document.getElementById('datos_destinatario').innerHTML = "";
            //                document.getElementById('nuevo_envio_aviso_email_destino').checked = false;
            //                document.getElementById('nuevo_envio_aviso_sms').checked = false;
            document.getElementById('boton_nuevo_envio_siguiente_destino').style.marginTop = "340px";
            document.getElementById('boton_nuevo_envio_atras_destino').style.marginTop = "340px";
            nuevoEnvioCodigoDestinatario = codigo
            nuevoEnvioDestinatario = destinatario;
            nuevoEnvioCp = "";
            nuevoEnvioPoblacion = "";
            nuevoEnvioDireccion = direccion;
            nuevoEnvioTelefono = telefono;
            nuevoEnvioMovil = movil;
            nuevoEnvioEmail = email;
            nuevoEnvioObservaciones = observaciones;
            nuevoEnvioPais = pais;
            avisoEmail = aviso_Email
            avisoSMS = aviso_SMS;
            idDireccionHabitualSeleccionada = id_direccion_habitual;
            nuevoEnvioPersonaContacto = pContacto;
            posicion = pos;
            exactitud = exa;
            $("#nuevo_destino_directo_codigo").val(codigo);
            $("#nuevo_destino_directo_destinatario").val(destinatario);
            $("#nuevo_destino_directo_contacto").val(pContacto);
            $("#nuevo_destino_directo_cp").val(codigoPostal);
            $("#nuevo_destino_directo_poblacion").val(poblacion);
            $("#nuevo_destino_directo_direccion").val(direccion);
            $("#nuevo_destino_directo_telefono").val(telefono);
            $("#nuevo_destino_directo_movil").val(movil);
            $("#nuevo_destino_directo_email").val(email);
            $("#nuevo_destino_directo_observaciones").val(observaciones);
            //                if (avisoEmail == "S")
            //                    document.getElementById('nuevo_envio_aviso_email_destino').checked = true;
            //                else
            //                    document.getElementById('nuevo_envio_aviso_email_destino').checked = false;
            //                if (avisoSMS == "S")
            //                    document.getElementById('nuevo_envio_aviso_sms').checked = true;
            //                else
            //                    document.getElementById('nuevo_envio_aviso_sms').checked = false;
            //document.getElementById('nuevo_envio_buscar_destinatario').value = "";
            var html = '<div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; width: 342px; margin-left:10px; margin-top:15px; margin-bottom:14px;">El código postal ' + codigoPostal + ' no corresponde a la población ' + poblacion + '. Indique la población correcta.</div>';
            document.getElementById('seleccion_poblacion_aviso').innerHTML = html;
            setTimeout(function() {
                document.getElementById("seleccion_poblacion_buscar").focus();
            }, 300);
            $('#sombra2').fadeIn(100);
            $('#ventana_seleccion_poblacion').delay(100);
            $('#ventana_seleccion_poblacion').fadeIn(300);
            if (destinosDirecto.length > 0) {
                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
            }

        }
        buscar_destinatario_nuevo_envio("", origen);
    }

    function eliminarDestinoDirecto(id) {
        if (confirm("Desea eliminar este destino?") == true) {
            var el = $("#" + id);
            var found = false;
            var i = 0;
            while (!found && i < destinosDirecto.length) {
                if (destinosDirecto[i][0] == $(el).attr("nuevoEnvioCodigoDestinatario") && destinosDirecto[i][1] == $(el).attr("nuevoEnvioDestinatario") && destinosDirecto[i][2] == $(el).attr("nuevoEnvioCp") && destinosDirecto[i][3] == $(el).attr("nuevoEnvioPoblacion") && destinosDirecto[i][4] == $(el).attr("nuevoEnvioDireccion") && destinosDirecto[i][5] == $(el).attr("nuevoEnvioTelefono") && destinosDirecto[i][6] == $(el).attr("nuevoEnvioMovil") && destinosDirecto[i][7] == $(el).attr("nuevoEnvioEmail") && destinosDirecto[i][8] == $(el).attr("nuevoEnvioObservaciones") && destinosDirecto[i][9] == $(el).attr("nuevoEnvioPais")) {
                    destinosDirecto.splice(i, 1);
                    found = true;
                    $(el).fadeOut(400, function() {
                        dibujarNuevoDestino();
                    });
                } else {
                    i++;
                }
            }
            // $("#idaYVuelta").removeAttr("checked");
            // idaYvuelta = false;
            $("#rutaOptima").removeAttr("checked");
            rutaOptima = false;
            if (destinosDirecto.length == 0) {
                var id = $("div[id^=div_destino_origen_retorno]").attr("id");
                $("#" + id).fadeOut(400);
                htmlDireccionOrigenRetorno = "";
                $("#idaYVuelta").removeAttr("checked");
                idaYvuelta = false;
                kmsRetorno = 0;
                tiempoRetorno = 0;
                newDropoff_back(0, 0);
                idaYvuelta = false;
                $("div[id^=div_destino_origen_retorno]").hide()
                //dibujarNuevoDestinoRetorno();
            }
        }
    }

    function eliminarDestinoDirecto_fijo(id) {
        if (confirm("Desea eliminar este destino?") == true) {
            var el = $("#" + id);
            var found = false;
            var i = 0;
            while (!found && i < destinosDirecto_fijo.length) {
                if ($(el).attr("nuevoEnvioEmail") == undefined) {
                    $(el).attr("nuevoEnvioEmail", "undefined");
                }

                if (destinosDirecto_fijo[i][0] == $(el).attr("nuevoEnvioCodigoDestinatario")) {
                    destinosDirecto_fijo.splice(i, 1);
                    found = true;
                    $(el).fadeOut(400, function() {
                        dibujarNuevoDestino_fijo();
                    });
                } else {
                    i++;
                }
            }
            // $("#idaYVuelta").removeAttr("checked");
            // idaYvuelta = false;
            $("#rutaOptima").removeAttr("checked");
            rutaOptima = false;
            if (destinosDirecto_fijo.length == 0) {
                var id = $("div[id^=div_destino_origen_retorno]").attr("id");
                $("#" + id).fadeOut(400);
                htmlDireccionOrigenRetorno = "";
                $("#idaYVuelta").removeAttr("checked");
                idaYvuelta = false;
                kmsRetorno = 0;
                tiempoRetorno = 0;
                newDropoff_fijo(0, 0);
                idaYvuelta = false;
                $("div[id^=div_destino_origen_retorno]").hide()
                //dibujarNuevoDestinoRetorno();
            }
        }
    }

    function editarDestinoDirecto(id, fijo) {
        //mostramos el formulario
        //muestraSombra();
        $("#sombra").show();
        $("#ventana_nuevo_destino_directo").fadeIn();
        //Cambiamos el titulo por edicion
        $("#ventana_nuevo_destino_directo div[class=ventana_titulo]").html("Editar destino"); //texto original: nuevo envio
        //cambio el texto del guardado (check)
        $("label[for=nuevo_destino_directo_guardar]").html("Guardar edición");
        //cambio la accion del boton.
        if (fijo == true) {
            $("#nuevo_destino_directo_codigo").attr("readonly", "readonly");
            $("#boton_nueva_direccion_destino").attr("onclick", "actualizaDestinosDirecto_fijo('" + id + "')"); //texto original: onClick="nueva_direccion_destino(document.getElementById('nuevo_destino_directo_codigo').value, document.getElementById('nuevo_destino_directo_destinatario').value, document.getElementById('nuevo_destino_directo_cp').value, document.getElementById('nuevo_destino_directo_poblacion').value, document.getElementById('nuevo_destino_directo_direccion').value, document.getElementById('nuevo_destino_directo_telefono').value, document.getElementById('nuevo_destino_directo_movil').value, document.getElementById('nuevo_destino_directo_email').value, document.getElementById('nuevo_destino_directo_observaciones').value, document.getElementById('nuevo_destino_directo_aviso_email').checked, document.getElementById('nuevo_destino_directo_aviso_sms').checked, document.getElementById('nuevo_destino_directo_guardar').checked, 'listado_buscar_destinatario', $('#nuevo_destino_directo_contacto').val(), $('#nuevo_destino_directo_pais').val());"
        } else {
            $("#nuevo_destino_directo_codigo").removeAttr("readonly");
            $("#boton_nueva_direccion_destino").attr("onclick", "actualizaDestinosDirecto('" + id + "')"); //texto original: onClick="nueva_direccion_destino(document.getElementById('nuevo_destino_directo_codigo').value, document.getElementById('nuevo_destino_directo_destinatario').value, document.getElementById('nuevo_destino_directo_cp').value, document.getElementById('nuevo_destino_directo_poblacion').value, document.getElementById('nuevo_destino_directo_direccion').value, document.getElementById('nuevo_destino_directo_telefono').value, document.getElementById('nuevo_destino_directo_movil').value, document.getElementById('nuevo_destino_directo_email').value, document.getElementById('nuevo_destino_directo_observaciones').value, document.getElementById('nuevo_destino_directo_aviso_email').checked, document.getElementById('nuevo_destino_directo_aviso_sms').checked, document.getElementById('nuevo_destino_directo_guardar').checked, 'listado_buscar_destinatario', $('#nuevo_destino_directo_contacto').val(), $('#nuevo_destino_directo_pais').val());"
        }
        //lo blanqueo por si acaso.
        document.getElementById('nuevo_destino_directo_codigo').value = "";
        document.getElementById('nuevo_destino_directo_destinatario').value = "";
        $("#nuevo_destino_directo_pais").val("ESPAÑA");
        document.getElementById('nuevo_destino_directo_cp').value = "";
        document.getElementById('nuevo_destino_directo_poblacion').value = "";
        document.getElementById('nuevo_destino_directo_direccion').value = "";
        document.getElementById('nuevo_destino_directo_telefono').value = "";
        document.getElementById('nuevo_destino_directo_movil').value = "";
        document.getElementById('nuevo_destino_directo_email').value = "";
        document.getElementById('nuevo_destino_directo_contacto').value = "";
        document.getElementById('nuevo_destino_directo_observaciones').value = "";
        document.getElementById('nuevo_destino_directo_aviso_email').checked = false;
        document.getElementById('nuevo_destino_directo_aviso_sms').checked = false;
        document.getElementById('nuevo_destino_directo_guardar').checked = false;
        //pongo los valores de la direccion seleccionada.
        var el = $("#" + id);
        console.log($(el).attr("nuevoEnvioDestinatario"));

        if (unescape($(el).attr("nuevoEnvioCodigoDestinatario")) == "undefined" || unescape($(el).attr("nuevoEnvioCodigoDestinatario")) == "null") {
            document.getElementById('nuevo_destino_directo_codigo').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_codigo').value = unescape($(el).attr("nuevoEnvioCodigoDestinatario"));
        }

        if (unescape($(el).attr("nuevoEnvioDestinatario")) == "undefined" || unescape($(el).attr("nuevoEnvioDestinatario")) == "null") {
            document.getElementById('nuevo_destino_directo_destinatario').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_destinatario').value = unescape($(el).attr("nuevoEnvioDestinatario"));
        }

        if (unescape($(el).attr("nuevoEnvioPais")) == "undefined" || unescape($(el).attr("nuevoEnvioPais")) == "null") {
            document.getElementById('nuevo_destino_directo_pais').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_pais').value = unescape($(el).attr("nuevoEnvioPais"));
        }

        if (unescape($(el).attr("nuevoEnvioCp")) == "undefined" || unescape($(el).attr("nuevoEnvioCp")) == "null") {
            document.getElementById('nuevo_destino_directo_cp').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_cp').value = unescape($(el).attr("nuevoEnvioCp"));
        }

        if (unescape($(el).attr("nuevoEnvioPoblacion")) == "undefined" || unescape($(el).attr("nuevoEnvioPoblacion")) == "null") {
            document.getElementById('nuevo_destino_directo_poblacion').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_poblacion').value = unescape($(el).attr("nuevoEnvioPoblacion"));
        }

        if (unescape($(el).attr("nuevoEnvioDireccion")) == "undefined" || unescape($(el).attr("nuevoEnvioDireccion")) == "null") {
            document.getElementById('nuevo_destino_directo_direccion').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_direccion').value = unescape($(el).attr("nuevoEnvioDireccion"));
        }

        if (unescape($(el).attr("nuevoEnvioTelefono")) == "undefined" || unescape($(el).attr("nuevoEnvioTelefono")) == "null") {
            document.getElementById('nuevo_destino_directo_telefono').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_telefono').value = unescape($(el).attr("nuevoEnvioTelefono"));
        }

        if (unescape($(el).attr("nuevoEnvioMovil")) == "undefined" || unescape($(el).attr("nuevoEnvioMovil")) == "null") {
            document.getElementById('nuevo_destino_directo_movil').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_movil').value = unescape($(el).attr("nuevoEnvioMovil"));
        }

        if (unescape($(el).attr("nuevoEnvioEmail")) == "undefined" || unescape($(el).attr("nuevoEnvioEmail")) == "null") {
            document.getElementById('nuevo_destino_directo_email').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_email').value = unescape($(el).attr("nuevoEnvioEmail"));
        }

        document.getElementById('nuevo_destino_directo_contacto').value = "";

        if (unescape($(el).attr("nuevoEnvioObservaciones")) == "undefined" || unescape($(el).attr("nuevoEnvioObservaciones")) == "null") {
            document.getElementById('nuevo_destino_directo_observaciones').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_observaciones').value = unescape($(el).attr("nuevoEnvioObservaciones"));
        }

        document.getElementById('nuevo_destino_directo_contacto').value = unescape($(el).attr("nuevoEnvioPersonaContacto"));
        if (unescape($(el).attr("nuevoEnvioPersonaContacto")) == "undefined" || unescape($(el).attr("nuevoEnvioPersonaContacto")) == "null") {
            document.getElementById('nuevo_destino_directo_contacto').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_contacto').value = unescape($(el).attr("nuevoEnvioPersonaContacto"));
        }

        if (unescape($(el).attr("descripcionmercancia")) == "undefined" || unescape($(el).attr("descripcionmercancia")) == "null") {
            document.getElementById('nuevo_destino_directo_observaciones').value = "";
        } else {
            document.getElementById('nuevo_destino_directo_observaciones').value = unescape($(el).attr("descripcionmercancia"));
        }

        //IGDI-113 (directos)
        //la descarga de material
        if (unescape($(el).attr("descarga")) != "undefined" && unescape($(el).attr("descarga")) != "null") {
            var obj = JSON.parse($(el).attr("descarga"));
            //es descarga parcial, por lo tanto se tiene que desmarcar el check.
            if (obj.tipo == "parcial") {
                $("#nuevo_destino_Descarga").removeAttr("checked").change();
                $("#nuevo_destino_BultosADescargar").val(obj.datos.bulto.cantidad);
                $("#nuevo_destino_PaletsADescargar").val(obj.datos.palet.cantidad);
                $("#nuevo_destino_PesoBultosADescargar").val(obj.datos.bulto.peso);
                $("#nuevo_destino_PesoPaletsADescargar").val(obj.datos.palet.peso);
                $("#nuevo_destino_ObservacionesDescarga").val(obj.observacionesDescarga);
            } else {
                $("#nuevo_destino_Descarga").prop("checked", "checked").change();
                $("#nuevo_destino_BultosADescargar").val("");
                $("#nuevo_destino_PaletsADescargar").val("");
                $("#nuevo_destino_PesoBultosADescargar").val("");
                $("#nuevo_destino_PesoPaletsADescargar").val("");
                $("#nuevo_destino_ObservacionesDescarga").val("");
            }
        }

        //la recogida de material
        if (unescape($(el).attr("carga")) == "undefined" || unescape($(el).attr("carga")) == "null") {
            $("#numeroBultosPaquete_dR").val("");
            $("#pesoPaquetes_dR").val("");
            $("#numeroBultosPalet_dR").val(1).keyup();
            $("#nuevo_destino_RecogerMercancia").removeAttr("checked").change();
        } else {
            var obj = JSON.parse($(el).attr("carga"));
            $("#nuevo_destino_RecogerMercancia").prop("checked", "checked").change();
            $("#numeroBultosPaquete_dR").val(obj.bultos.cantidad);
            $("#pesoPaquetes_dR").val(obj.bultos.peso);
            $("#numeroBultosPalet_dR").val(obj.palets.cantidad).keyup();

            for (let index = 0; index < obj.palets.cantidad; index++) {
                var item = obj.palets.medidas[index];
                $("#pesoPalets_dR" + (index + 1)).val(item.peso);
                $("#RaltoPalets_d" + (index + 1)).val(item.alto);
            }
        }

        if (unescape($(el).attr("desembalar")) == "false") {
            $("#nuevo_destino_Desembalaje").removeAttr("checked");
        } else {
            $("#nuevo_destino_Desembalaje").prop("checked", "checked");
        }

        if (unescape($(el).attr("despaletizar")) == "false") {
            $("#nuevo_destino_Despaletizacion").removeAttr("checked");
        } else {
            $("#nuevo_destino_Despaletizacion").prop("checked", "checked");
        }

        if ($(el).attr("nuevoEnvioAvisoEmail") == "S") {
            document.getElementById('nuevo_destino_directo_aviso_email').checked = true;
        } else {
            document.getElementById('nuevo_destino_directo_aviso_email').checked = false;
        }

        if ($(el).attr("nuevoEnvioAvisoSMS") == "S") {
            document.getElementById('nuevo_destino_directo_aviso_sms').checked = true;
        } else {
            document.getElementById('nuevo_destino_directo_aviso_sms').checked = false;
        }
        setTimeout(function() {
            $("#nuevo_destino_directo_destinatario").focus();
        }, 500);
    }


    function nueva_direccion_destino_retorno(codigo, destinatario, cp, poblacion, direccion, telefono, movil, email, observaciones, aviso_email, aviso_sms, guardar, origen, contacto, pais, bultos, descripcionMercancia) {
        //comprobamos que todos los datos obligatrorios esten
        var sigue = false;
        var idd = 0;
        if (destinatario.trim().length > 0 && cp.trim().length > 0 && direccion.trim().length > 0 && movil.trim().length > 0) {
            sigue = true;
        }
        if (sigue) {
            // $("#ventana_nuevo_destino_directo").fadeOut();
            //                var temp = [];
            //                temp[0] = "RETORNO-DUMMY";
            //                temp[14] = '{"lat":' + origenLatitud + ', "lon":' + origenLongitud + '}';

            // temp.push(destinatario);
            // temp.push(cp);
            // temp.push(poblacion);
            // temp.push(direccion);
            // temp.push(telefono);
            // temp.push(movil);
            // temp.push(email);
            // temp.push(observaciones);
            // temp.push(pais);

            // if (aviso_sms == true) {
            //     temp.push('S');
            // } else {
            //     temp.push('N');
            // }

            // if (aviso_email == true) {
            //     temp.push('S');
            // } else {
            //     temp.push('N');
            // }

            // //idd = Math.floor(Math.random() * 899999) + 100000;
            // idd = randomId();

            // temp.push(idd);
            // temp.push(contacto);
            // temp.push('{"lat":' + origenLatitud + ',"lon":' + origenLongitud + '}');
            // temp.push("BD");
            // temp.push(descripcionMercancia);
            // destinosDirecto.push(temp);
            //                warehouseLocation = [origenLongitud, origenLatitud];
            //                newDropoff(origenLongitud, origenLatitud);
            //                updateDropoffs(dropoffs);

            //                destinosDirecto.push(temp);
            //actulizaDatosMapaAuxiliar();

            newDropoff_back(origenLongitud, origenLatitud);
            //$("#sombra").hide();
            dibujarNuevoDestinoRetorno();
            $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
            $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
        } else {
            Swal.fire({
                text: "Es obligatorio rellenar los campos:\n-Destinatario\n-Código postal y población\n-Dirección\n-Móvil"
            });
            $("#sombra").show();
        }
    }

    function nueva_direccion_destino(codigo, destinatario, cp, poblacion, direccion, telefono, movil, email, observaciones, aviso_email, aviso_sms, guardar, origen, contacto, pais, bultos, descripcionMercancia) {
        //SI modifica el la direccion de destino hay recalcular el punto lat lon.
        //Si era BD ya no lo sera, guardar la nueva puntuacion

        $("#boton_nueva_direccion_destino").attr("disabled", "disabled");
        muestraSombra();
        $("#sombra").show();
        console.log("click");
        var latitud = '41';
        var longitud = '2';
        var nota = 0;
        //comprobamos que todos los datos obligatrorios esten
        var sigue = false;
        var idd = 0;
        if (destinatario.trim().length > 0 && cp.trim().length > 0 && direccion.trim().length > 0 && movil.trim().length > 0) {
            sigue = true;
        }
        if (sigue) {
            var temp = [];
            temp.push(codigo);
            temp.push(destinatario);
            temp.push(cp);
            temp.push(poblacion);
            temp.push(direccion);
            temp.push(telefono);
            temp.push(movil);
            temp.push(email);
            temp.push(observaciones);
            temp.push(pais);

            if (aviso_sms == true) {
                temp.push('S');
            } else {
                temp.push('N');
            }

            if (aviso_email == true) {
                temp.push('S');
            } else {
                temp.push('N');
            }

            idd = randomId();

            temp.push(idd);
            temp.push(contacto);
            temp.push("posicion");
            temp.push("nota");
            if (guardar == false) {
                var direccionOrigen = direccion.replace(/[\/]+/g, "-");
                var poblacionOrigen = poblacion.replace(/[\/]+/g, "-");
                $.ajax({
                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cp + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                    success: function(response) {
                        var coordenadas2 = response;
                        for (var i = 0; i < coordenadas2.features.length; i++) {
                            if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                nota = parseFloat(coordenadas2.features[i].relevance);
                                latitud = coordenadas2.features[i].geometry.coordinates[1];
                                longitud = coordenadas2.features[i].geometry.coordinates[0];
                            }
                        }
                        temp[14] = '{"lat":' + latitud + ',"lon":' + longitud + '}';
                        temp[15] = nota;
                        temp.push(bultos);
                        temp.push(descripcionMercancia);

                        // IGDI-113(Directos)
                        //miramos si hay que descargar todo o no
                        var descargarTodo = $("#nuevo_destino_Descarga").is(":checked");
                        if (descargarTodo) {
                            temp[20] = {
                                "tipo": "todo",
                                "datos": {},
                                "observacionesDescarga": $('#nuevo_destino_ObservacionesDescarga').html()
                            };
                            temp[16] = "-1" //todo
                        } else {
                            temp[20] = {
                                "tipo": "parcial",
                                "datos": {
                                    "bulto": {
                                        "cantidad": $('#nuevo_destino_BultosADescargar').val(),
                                        "peso": $('#nuevo_destino_PesoBultosADescargar').val()
                                    },
                                    "palet": {
                                        "cantidad": $('#nuevo_destino_PaletsADescargar').val(),
                                        "peso": $('#nuevo_destino_PesoPaletsADescargar').val()
                                    }
                                },
                                "observacionesDescarga": $('#nuevo_destino_ObservacionesDescarga').val()
                            };
                            temp[16] = $('#nuevo_destino_BultosADescargar').val();
                        }
                        temp[21] = $("#nuevo_destino_Despaletizacion").is(":checked");
                        temp[22] = $("#nuevo_destino_Desembalaje").is(":checked");

                        //limpiamos los campos
                        $('#nuevo_destino_BultosADescargar').val("");
                        $('#nuevo_destino_PesoBultosADescargar').val("");
                        $('#nuevo_destino_PaletsADescargar').val("");
                        $('#nuevo_destino_PesoPaletsADescargar').val("");
                        $('#nuevo_destino_ObservacionesDescarga').val("");
                        //escondemos el texto de los bultos
                        $("#nuevo_destino_Descarga").prop("checked", "checked");
                        $("#nuevo_destino_Descarga").change();

                        //miramos si hay que recoger algo
                        // IGDI-113(Directos)
                        //miramos si hay que descargar todo o no
                        var recogerMercancia = $("#nuevo_destino_RecogerMercancia").is(":checked");
                        var error = "";
                        if (recogerMercancia) {
                            var arrayDeBultosRecoger = {
                                "bultos": {
                                    "cantidad": 0,
                                    "peso": 0
                                },
                                "palets": {
                                    "cantidad": 0,
                                    "medidas": []
                                }
                            }
                            arrayDeBultosRecoger.bultos.cantidad = parseInt($("#numeroBultosPaquete_dR").val());
                            arrayDeBultosRecoger.bultos.peso = parseInt($("#pesoPaquetes_dR").val());
                            if ($("#numeroBultosPalet_dR").val() != "") {
                                arrayDeBultosRecoger.palets.cantidad = parseInt($("#numeroBultosPalet_dR").val());
                            } else {
                                arrayDeBultosRecoger.palets.cantidad = 0;
                            }

                            var t = [];

                            for (let index = 0; index < arrayDeBultosRecoger.palets.cantidad; index++) {
                                var tt = {
                                    "alto": 0,
                                    "peso": 0
                                };
                                if ($("#todosPaletsIgualesR").is(":checked")) {
                                    tt.peso = parseInt($("#pesoPalets_dR1").val());
                                    tt.alto = parseInt($("#RaltoPalets_d1").val());
                                } else {
                                    tt.peso = parseInt($("#pesoPalets_dR" + (index + 1)).val());
                                    tt.alto = parseInt($("#RaltoPalets_d" + (index + 1)).val());
                                }
                                t.push(tt);
                            }
                            arrayDeBultosRecoger.palets.medidas = t;
                            temp[23] = arrayDeBultosRecoger;

                            //IGDI-113 (Directos)
                            //IGDI-353
                            //si pongo que recojo y tanto bultos como palets lo dejo en blanco
                            if ($("#numeroBultosPaquete_dR").val().trim().length == 0 && ($("#numeroBultosPalet_dR").val().trim() == "" || parseInt($("#numeroBultosPalet_dR").val()) == 0)) {
                                error = "Debe informar como minimo el campo: 'Nº Bultos'";
                            }

                            //IGDI-353
                            //Si no hay peso, pero si bultos.
                            if ($("#pesoPaquetes_dR").val().trim().length == 0 && $("#numeroBultosPaquete_dR").val().trim().length > 0) {
                                error = "Debe informar el campo: 'Peso total'";
                            }

                            if ($("#numeroBultosPalet_dR").val().trim() == "" || parseInt($("#numeroBultosPalet_dR").val()) == 0) {
                                //nada, esta a 0 o en blanco y no sera necesario docuemntar nada mas.
                            } else {
                                //miramos si las alturas y los pesos estan documentados
                                if ($("#todosPaletsIgualesR").is(":checked")) {
                                    if ($("#pesoPalets_dR1").val().trim().length == 0 || $("#RaltoPalets_d1").val().trim().length == 0) {
                                        error = "Debe informar los campos: 'Peso palet' y 'Altura palet'";
                                    }
                                } else {
                                    for (let index = 0; index < arrayDeBultosRecoger.palets.cantidad; index++) {
                                        if ($("#RaltoPalets_d" + (index + 1)).val().trim().length == 0 || $("#pesoPalets_dR" + (index + 1)).val().trim().length == 0) {
                                            error = "Debe informar los campos: 'Peso palet' y 'Altura palet'";
                                        }
                                    }
                                }
                            }
                        }

                        if (error != "") {
                            Swal.fire({
                                html: error
                            });
                            return false;
                        }

                        destinosDirecto.push(temp);
                        $("#ventana_nuevo_destino_directo").fadeOut();

                        warehouseLocation = [longitud, latitud];
                        newDropoff(longitud, latitud);
                        updateDropoffs(dropoffs);
                        setTimeout(function() {
                            newDropoff_back(origenLongitud, origenLatitud);
                        }, 500)

                        dibujarNuevoDestino();
                        muestraSombra();
                        $("#sombra").hide();
                        $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                        $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
                        limpiarFormularioNuevoDestino();
                    },
                    dataType: "json"
                });

            } else {
                var direccionOrigen = direccion.replace(/[\/]+/g, "-");
                var poblacionOrigen = poblacion.replace(/[\/]+/g, "-");
                $.ajax({
                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cp + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                    success: function(response) {
                        var coordenadas2 = response;
                        for (var i = 0; i < coordenadas2.features.length; i++) {
                            if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                nota = parseFloat(coordenadas2.features[i].relevance);
                                latitud = coordenadas2.features[i].geometry.coordinates[1];
                                longitud = coordenadas2.features[i].geometry.coordinates[0];
                            }
                        }

                        var parametros = {
                            "codigo": codigo,
                            "destinatario": destinatario,
                            "cp": cp,
                            "poblacion": poblacion,
                            "direccion": direccion,
                            "telefono": telefono,
                            "movil": movil,
                            "email": email,
                            "observaciones": observaciones,
                            "pais": pais,
                            "avisoSMS": aviso_sms,
                            "avisoEmail": aviso_email,
                            "latitud": latitud,
                            "longitud": longitud,
                            "personaContacto": contacto
                        };

                        $.ajax({
                            data: parametros,
                            url: 'nueva_direccion_habitual_directos.php',
                            type: 'post',
                            success: function(response) {
                                idd = response;
                                temp[12] = idd;
                                temp[14] = '{"lat":' + latitud + ',"lon":' + longitud + '}';
                                temp[15] = nota;
                                temp.push(bultos);
                                temp.push(descripcionMercancia);

                                // IGDI-113(Directos)
                                //miramos si hay que descargar todo o no
                                var descargarTodo = $("#nuevo_destino_Descarga").is(":checked");
                                if (descargarTodo) {
                                    temp[20] = {
                                        "tipo": "todo",
                                        "datos": {},
                                        "observacionesDescarga": $('#nuevo_destino_ObservacionesDescarga').html()
                                    };
                                } else {
                                    temp[20] = {
                                        "tipo": "parcial",
                                        "datos": {
                                            "bulto": {
                                                "cantidad": $('#nuevo_destino_BultosADescargar').val(),
                                                "peso": $('#nuevo_destino_PesoBultosADescargar').val()
                                            },
                                            "palet": {
                                                "cantidad": $('#nuevo_destino_PaletsADescargar').val(),
                                                "peso": $('#nuevo_destino_PesoPaletsADescargar').val()
                                            }
                                        },
                                        "observacionesDescarga": $('#nuevo_destino_ObservacionesDescarga').val()
                                    };
                                }

                                temp[21] = $("#nuevo_destino_Despaletizacion").is(":checked");
                                temp[22] = $("#nuevo_destino_Desembalaje").is(":checked");

                                //miramos si hay que recoger algo
                                // IGDI-113(Directos)
                                //miramos si hay que descargar todo o no
                                var recogerMercancia = $("#nuevo_destino_RecogerMercancia").is(":checked");
                                var error = "";
                                if (recogerMercancia) {
                                    var arrayDeBultosRecoger = {
                                        "bultos": {
                                            "cantidad": 0,
                                            "peso": 0
                                        },
                                        "palets": {
                                            "cantidad": 0,
                                            "medidas": []
                                        }
                                    }
                                    arrayDeBultosRecoger.bultos.cantidad = parseInt($("#numeroBultosPaquete_dR").val());
                                    arrayDeBultosRecoger.bultos.peso = parseInt($("#pesoPaquetes_dR").val());
                                    if ($("#numeroBultosPalet_dR").val() != "") {
                                        arrayDeBultosRecoger.palets.cantidad = parseInt($("#numeroBultosPalet_dR").val());
                                    } else {
                                        arrayDeBultosRecoger.palets.cantidad = 0;
                                    }

                                    var t = [];

                                    for (let index = 0; index < arrayDeBultosRecoger.palets.cantidad; index++) {
                                        var tt = {
                                            "alto": 0,
                                            "peso": 0
                                        };
                                        if ($("#todosPaletsIgualesR").is(":checked")) {
                                            tt.peso = parseInt($("#pesoPalets_dR1").val());
                                            tt.alto = parseInt($("#RaltoPalets_d1").val());
                                        } else {
                                            tt.peso = parseInt($("#pesoPalets_dR" + (index + 1)).val());
                                            tt.alto = parseInt($("#RaltoPalets_d" + (index + 1)).val());
                                        }
                                        t.push(tt);
                                    }
                                    arrayDeBultosRecoger.palets.medidas = t;
                                    temp[23] = arrayDeBultosRecoger;

                                    //IGDI-113 (Directos)
                                    if ($("#numeroBultosPaquete_dR").val().trim().length == 0) {
                                        error = "Debe informar el campo: 'Nº Bultos'";
                                    }

                                    if ($("#pesoPaquetes_dR").val().trim().length == 0) {
                                        error = "Debe informar el campo: 'Peso total'";
                                    }

                                    if ($("#numeroBultosPalet_dR").val().trim() == "" || parseInt($("#numeroBultosPalet_dR").val()) == 0) {
                                        //nada, esta a 0 o en blanco y no sera necesario docuemntar nada mas.
                                    } else {
                                        //miramos si las alturas y los pesos estan documentados
                                        if ($("#todosPaletsIgualesR").is(":checked")) {
                                            if ($("#pesoPalets_dR1").val().trim().length == 0 || $("#RaltoPalets_d1").val().trim().length == 0) {
                                                error = "Debe informar los campos: 'Peso palet' y 'Altura palet'";
                                            }
                                        } else {
                                            for (let index = 0; index < arrayDeBultosRecoger.palets.cantidad; index++) {
                                                if ($("#RaltoPalets_d" + (index + 1)).val().trim().length == 0 || $("#pesoPalets_dR" + (index + 1)).val().trim().length == 0) {
                                                    error = "Debe informar los campos: 'Peso palet' y 'Altura palet'";
                                                }
                                            }
                                        }
                                    }
                                }

                                if (error != "") {
                                    Swal.fire({
                                        html: error
                                    });
                                    return false;
                                }

                                destinosDirecto.push(temp);
                                $("#ventana_nuevo_destino_directo").fadeOut();

                                //limpiamos los campos
                                $('#nuevo_destino_BultosADescargar').val("");
                                $('#nuevo_destino_PesoBultosADescargar').val("");
                                $('#nuevo_destino_PaletsADescargar').val("");
                                $('#nuevo_destino_PesoPaletsADescargar').val("");
                                $('#nuevo_destino_ObservacionesDescarga').val("");
                                //escondemos el texto de los bultos
                                $("#nuevo_destino_Descarga").prop("checked", "checked");
                                $("#nuevo_destino_Descarga").change();

                                dibujarNuevoDestino();
                                cargar_direcciones_habituales();
                                $('#cargando').fadeOut(100);
                                $('#sombra').fadeOut(100);
                                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                                $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
                                limpiarFormularioNuevoDestino();
                            }
                        });
                    },
                    dataType: "json"
                });
            }
        } else {
            Swal.fire({
                html: "Es obligatorio rellenar los campos:</br>-Destinatario</br>-Código postal y población</br>-Dirección</br>-Móvil"
            });
            $("#sombra").show();
        }
        setTimeout(function() {
            $("#boton_nueva_direccion_destino").removeAttr("disabled");
        }, 500)
    }


    function actualizaDestinosDirecto_fijo(id) {
        //muestraSombra();
        //comprobamos que todos los datos obligatrorios esten
        $("#nuevo_destino_directo_codigo").removeAttr("readonly");
        var sigue = false;
        if ($("#nuevo_destino_directo_destinatario").val().trim().length > 0 && $("#nuevo_destino_directo_cp").val().trim().length > 0 && $("#nuevo_destino_directo_direccion").val().trim().length > 0) {
            sigue = true;
        }
        if (sigue) {
            $("#ventana_nuevo_destino_directo").fadeOut();
            var el = $("#" + id);
            //buscamos el indice que toca del array
            var found = false;
            var i = 0;
            var indice = 0;
            while (!found && i < destinosDirecto_fijo.length) {
                if (destinosDirecto_fijo[i][0] == $(el).attr("nuevoEnvioCodigoDestinatario")) {
                    indice = i;
                    found = true;
                } else {
                    i++;
                }
            }

            if (found) {
                // $("#idaYVuelta").removeAttr("checked");
                // idaYvuelta = false;
                $("#rutaOptima").removeAttr("checked");
                rutaOptima = false;
                //reasigno valores editados en local
                destinosDirecto_fijo[indice][0] = document.getElementById('nuevo_destino_directo_codigo').value;
                destinosDirecto_fijo[indice][1] = document.getElementById('nuevo_destino_directo_destinatario').value;
                destinosDirecto_fijo[indice][2] = document.getElementById('nuevo_destino_directo_cp').value;
                destinosDirecto_fijo[indice][3] = document.getElementById('nuevo_destino_directo_poblacion').value;
                destinosDirecto_fijo[indice][4] = document.getElementById('nuevo_destino_directo_direccion').value;
                destinosDirecto_fijo[indice][5] = document.getElementById('nuevo_destino_directo_telefono').value;
                destinosDirecto_fijo[indice][6] = document.getElementById('nuevo_destino_directo_movil').value;
                destinosDirecto_fijo[indice][7] = document.getElementById('nuevo_destino_directo_email').value;
                destinosDirecto_fijo[indice][8] = document.getElementById('nuevo_destino_directo_observaciones').value;
                destinosDirecto_fijo[indice][9] = document.getElementById('nuevo_destino_directo_pais').value;
                destinosDirecto_fijo[indice][16] = 0; //Aqui van los bultos que ahora no funciona
                destinosDirecto_fijo[indice][17] = document.getElementById('nuevo_destino_directo_observaciones').value;


                if (document.getElementById('nuevo_destino_directo_aviso_email').checked == true) {
                    destinosDirecto_fijo[indice][11] = 'S';
                } else {
                    destinosDirecto_fijo[indice][11] = 'N';
                }

                if (document.getElementById('nuevo_destino_directo_aviso_sms').checked == true) {
                    destinosDirecto_fijo[indice][10] = 'S';
                } else {
                    destinosDirecto_fijo[indice][10] = 'N';
                }

                destinosDirecto_fijo[indice][13] = document.getElementById('nuevo_destino_directo_contacto').value;
                var direccionOrigen = destinosDirecto_fijo[indice][4].replace(/[\/]+/g, "-");
                //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");

                var poblacionOrigen = destinosDirecto_fijo[indice][3].replace(/[\/]+/g, "-");
                var nota = 0;
                var latitud = '41';
                var longitud = '2'
                //buscamos coordenadas, para actualizar en local
                $.ajax({
                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + destinosDirecto_fijo[indice][2].toString().replace(/[']+/g, "\'") + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                    success: function(response) {
                        var coordenadas2 = response;
                        for (var i = 0; i < coordenadas2.features.length; i++) {
                            if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                nota = parseFloat(coordenadas2.features[i].relevance);
                                latitud = coordenadas2.features[i].geometry.coordinates[1];
                                longitud = coordenadas2.features[i].geometry.coordinates[0];
                            }
                        }
                        //Si se piede guardar datos...
                        if (document.getElementById('nuevo_destino_directo_guardar').checked == true && found && sigue) {
                            var parametros = {
                                "codigo": destinosDirecto_fijo[indice][0],
                                "destinatario": destinosDirecto_fijo[indice][1],
                                "cp": destinosDirecto_fijo[indice][2],
                                "poblacion": destinosDirecto_fijo[indice][3],
                                "direccion": destinosDirecto_fijo[indice][4],
                                "telefono": destinosDirecto_fijo[indice][5],
                                "movil": destinosDirecto_fijo[indice][6],
                                "email": destinosDirecto_fijo[indice][7],
                                "observaciones": destinosDirecto_fijo[indice][8],
                                "pais": destinosDirecto_fijo[indice][9],
                                "avisoSMS": destinosDirecto_fijo[indice][10],
                                "avisoEmail": destinosDirecto_fijo[indice][11],
                                "idDireccionHabitual": destinosDirecto_fijo[indice][12],
                                "latitud": latitud,
                                "longitud": longitud,
                                "personaContacto": destinosDirecto_fijo[indice][13]
                            };
                            $.ajax({
                                data: parametros,
                                url: 'update_direccion_habitual_directos.php',
                                type: 'post',
                                success: function(response) {
                                    if (response[0] == "INSERT") {
                                        destinosDirecto_fijo[indice][12] = response[1];
                                    }
                                    cargar_direcciones_habituales();
                                    $('#cargando').hide();
                                    $("#sombra").hide();
                                },
                                dataType: "json"
                            });
                        }
                        //actualizamos en local
                        destinosDirecto_fijo[indice][14] = '{"lat":' + latitud + ',"lon":' + longitud + '}';
                        destinosDirecto_fijo[indice][15] = nota;
                        dibujarNuevoDestino_fijo();
                        $("#sombra").hide();
                    },
                    dataType: "json"
                });
            }
        } else {
            Swal.fire({
                text: "Es obligatorio rellenar los campos:\n-Destinatario\n-Código postal y población\n-Dirección\n-Móvil"
            });
            $("#sombra").show();
        }
    }




    function actualizaDestinosDirecto(id) {
        //comprobamos que todos los datos obligatrorios esten
        var sigue = false;
        if ($("#nuevo_destino_directo_destinatario").val().trim().length > 0 && $("#nuevo_destino_directo_cp").val().trim().length > 0 && $("#nuevo_destino_directo_direccion").val().trim().length > 0 && $("#nuevo_destino_directo_movil").val().trim().length > 0) {
            sigue = true;
        }
        if (sigue) {
            $("#ventana_nuevo_destino_directo").fadeOut();
            var el = $("#" + id);
            //buscamos el indice que toca del array
            var found = false;
            var i = 0;
            var indice = 0;
            while (!found && i < destinosDirecto.length) {
                if (destinosDirecto[i][0] == $(el).attr("nuevoEnvioCodigoDestinatario") && destinosDirecto[i][1] == $(el).attr("nuevoEnvioDestinatario") && destinosDirecto[i][2] == $(el).attr("nuevoEnvioCp") && destinosDirecto[i][3] == $(el).attr("nuevoEnvioPoblacion") && destinosDirecto[i][4] == $(el).attr("nuevoEnvioDireccion") && destinosDirecto[i][5] == $(el).attr("nuevoEnvioTelefono") && destinosDirecto[i][6] == $(el).attr("nuevoEnvioMovil") && destinosDirecto[i][7] == $(el).attr("nuevoEnvioEmail") && destinosDirecto[i][8] == $(el).attr("nuevoEnvioObservaciones") && destinosDirecto[i][9] == $(el).attr("nuevoEnvioPais") && destinosDirecto[i][16] == $(el).attr("numerobultos") && destinosDirecto[i][17] == $(el).attr("descripcionmercancia")) {
                    indice = i;
                    found = true;
                } else {
                    i++;
                }
            }
            if (found) {
                // $("#idaYVuelta").removeAttr("checked");
                // idaYvuelta = false;
                $("#rutaOptima").removeAttr("checked");
                rutaOptima = false;
                //reasigno valores editados en local
                destinosDirecto[indice][0] = document.getElementById('nuevo_destino_directo_codigo').value;
                destinosDirecto[indice][1] = document.getElementById('nuevo_destino_directo_destinatario').value;
                destinosDirecto[indice][2] = document.getElementById('nuevo_destino_directo_cp').value;
                destinosDirecto[indice][3] = document.getElementById('nuevo_destino_directo_poblacion').value;
                destinosDirecto[indice][4] = document.getElementById('nuevo_destino_directo_direccion').value;
                destinosDirecto[indice][5] = document.getElementById('nuevo_destino_directo_telefono').value;
                destinosDirecto[indice][6] = document.getElementById('nuevo_destino_directo_movil').value;
                destinosDirecto[indice][7] = document.getElementById('nuevo_destino_directo_email').value;
                destinosDirecto[indice][8] = document.getElementById('nuevo_destino_directo_observaciones').value;
                destinosDirecto[indice][9] = document.getElementById('nuevo_destino_directo_pais').value;
                destinosDirecto[indice][16] = 0; //Aqui van los bultos que ahora no funciona
                destinosDirecto[indice][17] = document.getElementById('nuevo_destino_directo_observaciones').value;
                // IGDI-113(Directos)
                //miramos si hay que descargar todo o no
                var descargarTodo = $("#nuevo_destino_Descarga").is(":checked");
                if (descargarTodo) {
                    destinosDirecto[indice][20] = {
                        "tipo": "todo",
                        "datos": {},
                        "observacionesDescarga": $('#nuevo_destino_ObservacionesDescarga').html()
                    };
                    destinosDirecto[indice][16] = "-1"; //TODO
                } else {
                    destinosDirecto[indice][20] = {
                        "tipo": "parcial",
                        "datos": {
                            "bulto": {
                                "cantidad": $('#nuevo_destino_BultosADescargar').val(),
                                "peso": $('#nuevo_destino_PesoBultosADescargar').val()
                            },
                            "palet": {
                                "cantidad": $('#nuevo_destino_PaletsADescargar').val(),
                                "peso": $('#nuevo_destino_PesoPaletsADescargar').val()
                            }
                        },
                        "observacionesDescarga": $('#nuevo_destino_ObservacionesDescarga').val()
                    };
                    destinosDirecto[indice][16] = $('#nuevo_destino_BultosADescargar').val();
                }

                destinosDirecto[indice][21] = $("#nuevo_destino_Despaletizacion").is(":checked");
                destinosDirecto[indice][22] = $("#nuevo_destino_Desembalaje").is(":checked");

                //miramos si hay que recoger algo
                // IGDI-113(Directos)
                //miramos si hay que descargar todo o no
                var recogerMercancia = $("#nuevo_destino_RecogerMercancia").is(":checked");
                var error = "";
                if (recogerMercancia) {
                    var arrayDeBultosRecoger = {
                        "bultos": {
                            "cantidad": 0,
                            "peso": 0
                        },
                        "palets": {
                            "cantidad": 0,
                            "medidas": []
                        }
                    }
                    arrayDeBultosRecoger.bultos.cantidad = parseInt($("#numeroBultosPaquete_dR").val());
                    arrayDeBultosRecoger.bultos.peso = parseInt($("#pesoPaquetes_dR").val());
                    if ($("#numeroBultosPalet_dR").val() != "") {
                        arrayDeBultosRecoger.palets.cantidad = parseInt($("#numeroBultosPalet_dR").val());
                    } else {
                        arrayDeBultosRecoger.palets.cantidad = 0;
                    }

                    var t = [];

                    for (let index = 0; index < arrayDeBultosRecoger.palets.cantidad; index++) {
                        var tt = {
                            "alto": 0,
                            "peso": 0
                        };
                        if ($("#todosPaletsIgualesR").is(":checked")) {
                            tt.peso = parseInt($("#pesoPalets_dR1").val());
                            tt.alto = parseInt($("#RaltoPalets_d1").val());
                        } else {
                            tt.peso = parseInt($("#pesoPalets_dR" + (index + 1)).val());
                            tt.alto = parseInt($("#RaltoPalets_d" + (index + 1)).val());
                        }
                        t.push(tt);
                    }
                    arrayDeBultosRecoger.palets.medidas = t;
                    destinosDirecto[indice][23] = arrayDeBultosRecoger;

                    //IGDI-113 (Directos)
                    if ($("#numeroBultosPaquete_dR").val().trim().length == 0) {
                        error = "Debe informar el campo: 'Nº Bultos'";
                    }

                    if ($("#pesoPaquetes_dR").val().trim().length == 0) {
                        error = "Debe informar el campo: 'Peso total'";
                    }

                    if ($("#numeroBultosPalet_dR").val().trim() == "" || parseInt($("#numeroBultosPalet_dR").val()) == 0) {
                        //nada, esta a 0 o en blanco y no sera necesario docuemntar nada mas.
                    } else {
                        //miramos si las alturas y los pesos estan documentados
                        if ($("#todosPaletsIgualesR").is(":checked")) {
                            if ($("#pesoPalets_dR1").val().trim().length == 0 || $("#RaltoPalets_d1").val().trim().length == 0) {
                                error = "Debe informar los campos: 'Peso palet' y 'Altura palet'";
                            }
                        } else {
                            for (let index = 0; index < arrayDeBultosRecoger.palets.cantidad; index++) {
                                if ($("#RaltoPalets_d" + (index + 1)).val().trim().length == 0 || $("#pesoPalets_dR" + (index + 1)).val().trim().length == 0) {
                                    error = "Debe informar los campos: 'Peso palet' y 'Altura palet'";
                                }
                            }
                        }
                    }
                }

                if (error != "") {
                    Swal.fire({
                        html: error
                    });
                    return false;
                }


                if (document.getElementById('nuevo_destino_directo_aviso_email').checked == true) {
                    destinosDirecto[indice][11] = 'S';
                } else {
                    destinosDirecto[indice][11] = 'N';
                }

                if (document.getElementById('nuevo_destino_directo_aviso_sms').checked == true) {
                    destinosDirecto[indice][10] = 'S';
                } else {
                    destinosDirecto[indice][10] = 'N';
                }

                destinosDirecto[indice][13] = document.getElementById('nuevo_destino_directo_contacto').value;
                var direccionOrigen = destinosDirecto[indice][4].replace(/[\/]+/g, "-");
                //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");

                var poblacionOrigen = destinosDirecto[indice][3].replace(/[\/]+/g, "-");
                var nota = 0;
                var latitud = '41';
                var longitud = '2'
                //buscamos coordenadas, para actualizar en local
                $.ajax({
                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + destinosDirecto[indice][2].toString().replace(/[']+/g, "\'") + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                    success: function(response) {
                        var coordenadas2 = response;
                        for (var i = 0; i < coordenadas2.features.length; i++) {
                            if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                nota = parseFloat(coordenadas2.features[i].relevance);
                                latitud = coordenadas2.features[i].geometry.coordinates[1];
                                longitud = coordenadas2.features[i].geometry.coordinates[0];
                            }
                        }
                        //Si se piede guardar datos...
                        if (document.getElementById('nuevo_destino_directo_guardar').checked == true && found && sigue) {
                            var parametros = {
                                "codigo": destinosDirecto[indice][0],
                                "destinatario": destinosDirecto[indice][1],
                                "cp": destinosDirecto[indice][2],
                                "poblacion": destinosDirecto[indice][3],
                                "direccion": destinosDirecto[indice][4],
                                "telefono": destinosDirecto[indice][5],
                                "movil": destinosDirecto[indice][6],
                                "email": destinosDirecto[indice][7],
                                "observaciones": destinosDirecto[indice][8],
                                "pais": destinosDirecto[indice][9],
                                "avisoSMS": destinosDirecto[indice][10],
                                "avisoEmail": destinosDirecto[indice][11],
                                "idDireccionHabitual": destinosDirecto[indice][12],
                                "latitud": latitud,
                                "longitud": longitud,
                                "personaContacto": destinosDirecto[indice][13]
                            };
                            $.ajax({
                                data: parametros,
                                url: 'update_direccion_habitual_directos.php',
                                type: 'post',
                                success: function(response) {
                                    if (response[0] == "INSERT") {
                                        destinosDirecto[indice][12] = response[1];
                                    }
                                    cargar_direcciones_habituales();
                                    $('#cargando').hide();
                                    $("#sombra").hide();
                                },
                                dataType: "json"
                            });
                        }
                        //actualizamos en local
                        destinosDirecto[indice][14] = '{"lat":' + latitud + ',"lon":' + longitud + '}';
                        destinosDirecto[indice][15] = nota;
                        dibujarNuevoDestino();
                        $("#sombra").hide();
                    },
                    dataType: "json"
                });
            }
        } else {
            Swal.fire({
                text: "Es obligatorio rellenar los campos:\n-Destinatario\n-Código postal y población\n-Dirección\n-Móvil"
            });
            $("#sombra").show();
        }
    }

    /****************************************************************************
     *                        CARGA DE DIRECTOS
     *****************************************************************************/
    //IACI-16 (limite fecha consultas)
    var desdeAntes;
    var hastaAntes;

    function cargar_directos(fueraSombra) {
        $('#cargando').fadeIn(100);
        var desde = document.getElementById('albaranes_fecha_desde').value;
        var hasta = document.getElementById('albaranes_fecha_hasta').value;

        //IACI-16 limite fecha consulta
        if (!compruebaIntervaloFechas(desde, hasta, false)) {
            $('#cargando').fadeOut(100);
            Swal.fire({
                html: "Sólo es posible consultar un rango de 31 días."
            });
            $("#albaranes_fecha_desde").val(desdeAntes);
            $("#albaranes_fecha_hasta").val(hastaAntes);
            return false;
        } else {
            var parametros = {
                "desde": desde,
                "hasta": hasta,
                "tipo": tipoDirecto
            };
            $.ajax({
                data: parametros,
                url: 'cargar_directos.php',
                type: 'post',
                success: function(response) {
                    //IACI-16 limite fecha consulta
                    desdeAntes = desde;
                    hastaAntes = hasta;
                    $("#mostrar_albaranes").html(response);
                    //Cargamos datos de todos los directos (numero de destinos y %)
                    $("#tabla_directos tr[class^=trDato]").each(function(el, index) {
                        var idDirecto = $(this).attr("idd");
                        var param = {
                            "id": idDirecto
                        };
                        $.ajax({
                            data: param,
                            url: 'cargar_datos_directo.php',
                            async: false,
                            type: 'post',
                            success: function(response) {
                                var id1 = "destinos" + response.id;
                                var id2 = "porcentaje" + response.id;
                                $("#" + id1).html(response.num);
                                $("#" + id2).html(parseFloat(response.porcentaje).toFixed(2) + " %");
                                var arrayids = JSON.parse(response.idCompletados);
                                if (arrayids.length > 1) {
                                    newDropoff_recalculo(arrayids, response.id);
                                }
                            },
                            dataType: 'JSON'
                        });
                    });
                    mytable = $('#tabla_directos').DataTable({
                        paging: false,
                        scrollX: true,
                        scrollCollapse: true,
                        fixedColumns: {
                            leftColumns: 0,
                            rightColumns: 0
                        },
                        "order": [
                            [2, "desc"]
                        ], //ordena la busqueda por la fecha
                        columnDefs: [{
                                type: 'dd-mm-yyyy HH:MM:SS',
                                targets: 2
                            },
                            {
                                targets: [0, 10],
                                "orderable": false
                            },
                            {
                                targets: [7],
                                "sortable": true
                            }
                        ],
                    })

                    $("#input_tabla_directos_filter").css({
                        "margin-top": "-50px",
                        "width": "474px"
                    }).attr("placeholder", "Dirección, Servicio, Remitente...");

                    var ancho = window.innerWidth;
                    if (ancho >= 1615) {
                        $("#input_tabla_directos_filter").css({
                            /*"margin-top": "-63px",*/
                            "margin-top": "-50px",
                            "width": "474px"
                        }).attr("placeholder", "Dirección, Servicio, Remitente...");
                    }

                    $("#tabla_directo_fecha_estado, #tabla_directo_mas, #tabla_directo_estado, #tabla_directo_id_directo, #tabla_directo_servicio, #tabla_directo_remitente, #tabla_directo_destinos, #tabla_directo_completado, #tabla_directo_menu").click(function() {
                        $(".trDato").css("height", "50px");
                        $("tr[id^=tabla_directos_fila_").attr("estado", "cerrado");
                        $(".botonDesplegarLineas" + id).html("+");
                        $(".DTFC_ScrollWrapper").css("height", "auto");
                        $("#tabla_directos_lineas_info").html("");
                        $(".DTFC_ScrollWrapper").css("height", "auto");
                    })

                    $("td[id^=tdDuracion]").each(function() {
                        var n = $(this).html();
                        var idd = $(this).attr("id").substring(10);
                        var numDestinos = $("td[id^=destinos" + idd + "]").html();
                        var n2 = secondsToHms(parseInt(n) + (numDestinos * 5 * 60));
                        $(this).html(n2);
                    });
                    cargado++;
                    if (fueraSombra) {
                        $("#sombra").fadeOut(100);
                        $("#cargando").fadeOut(100);
                    }
                    $("#sombra").fadeOut(100);
                    $("#cargando").fadeOut(100);
                }
            });
        }
    }

    function toggleLineas(id) {
        $(".trDato").css("height", "50px");

        $(".DTFC_ScrollWrapper").css("height", "auto");
        var estado = $("#tabla_directos_fila_" + id).attr("estado");

        if (estado == "cerrado") {
            var param = {
                "id": id
            };
            $.ajax({
                data: param,
                url: 'cargar_datos_directolineas.php',
                type: 'post',
                success: function(response) {
                    $("#tabla_directos_fila_" + id).attr("estado", "abierto");
                    $("#botonDesplegarMenu" + id).html("-");
                    $("#tabla_directos_fila_" + id).after(response);
                    $("#tabla_directos_lineas_wrapper").hide().fadeIn(500);
                    $("#input_tabla_directos_lineas_filter").remove();
                    $(".trDato").css("height", "50px");
                    $("#tabla_directos_lineas_info").html("");
                    $(".DTFC_ScrollWrapper").css("height", "auto");
                }
            });
        } else {
            $("#tabla_directos_fila_" + id).attr("estado", "cerrado");
            $("#botonDesplegarMenu" + id).html("+");
            $("#tabla_directos_lineas_wrapper").fadeOut(500)
            $("#tabla_directos_lineas_wrapper").remove();
            $(".DTFC_ScrollWrapper").css("height", "auto");
            //esconde el contenido generado.
        }

        $(".botonDesplegarLineas").html("+");
        $("#tabla_directos_lineas_wrapper").fadeOut()
        $("#tabla_directos_lineas_wrapper").remove();
        $(".trDato").css("height", "50px");
        $(".DTFC_ScrollWrapper").css("height", "auto");
    }


    /****************************************************************************
     *                        DATOS DE DIRECTOS
     *****************************************************************************/
    function cargarTodasPoblaciones() {
        $('#cargando').show();
        $('#sombra').show();
        $.ajax({
            url: 'cargar_todas_poblaciones.php',
            success: function(response) {
                poblaciones = response;
                cargado++;
            },
            dataType: "json"
        });
    }

    function cargar_direcciones_habituales() {
        $('#cargando').show();
        $('#sombra').show();
        $.ajax({
            url: 'cargar_direcciones_habituales.php',
            success: function(response) {
                direccionesHabituales = response;
                cargado++;
            },
            dataType: "json"
        });

    }

    //        function cargarTodasCanalizaciones() {
    //            $('#cargando').fadeIn(100);
    //            $('#sombra').fadeIn(100);
    //            $.ajax({
    //                url: 'cargar_todas_canalizaciones.php',
    //                success: function (response) {
    //                    canalizaciones = response;
    //                }, dataType: "json"
    //            });
    //        }
    function cargar_servicios_directo(quita) {
        $('#cargando').show();
        $('#sombra').show();
        var datos = {
            "cp": nuevoDirectoCpOrigen,
            "poblacion": nuevoDirectoPoblacionOrigen,
            "direccion": nuevoDirectoDireccionOrigen,
            "origenLatitud": origenLatitud,
            "origenLongitud": origenLongitud,
            "datos": JSON.stringify(destinosDirecto)
        };
        $.ajax({
            url: 'cargar_servicios_directo.php',
            data: datos,
            type: "POST",
            success: function(response) {
                serviciosDisponibles = [];
                //hacemos un objeto de servicios
                for (var j = 0; j < response.servicios.length; j++) {
                    var temp = {};
                    temp.id = response.servicios[j][0];
                    temp.nombre = response.servicios[j][1];
                    temp.medidas = response.servicios[j][2];
                    temp.peso = response.servicios[j][3];
                    temp.capacidad = response.servicios[j][4];
                    temp.carga = response.servicios[j][5];
                    temp.descripcion = response.servicios[j][6];
                    //HARDCODE
                    if (origen_es_extraradio == true && response.servicios[j][1] == "Bici") {

                    } else {
                        //IGDI-113 (directos)
                        //limitamos los servicios en funcion de los datos de los destinos
                        /*tipoPeso = 0 --> se permite todos los servicios*/
                        /*tipoPeso = 1 --> la furgo esta prohibida*/
                        /*tipoPeso = 2 --> no hay servicio*/
                        /*tipoPeso = 3 --> solo plataforma*/
                        var platafromaRequeria = $("#solicitaPaletizacion").is(":checked");
                        var noDisponeMediosDescarga = $("#mediosCarga").is(":checked");

                        if (noDisponeMediosDescarga) {
                            tipoPeso = 3;
                        }

                        if (tipoPeso == 0 && !platafromaRequeria) {
                            serviciosDisponibles[response.servicios[j][0]] = temp;
                        } else {
                            //tenemos que omitir la furgo (F001)
                            if (platafromaRequeria && response.servicios[j][0] == "F001") {
                                //no quiero me me meta el servicio en los disponibles.
                                continue;
                            }

                            if (tipoPeso == 1 && response.servicios[j][0] == "F001") {
                                //no quiero me me meta el servicio en los disponibles.
                                continue;
                            }

                            if (tipoPeso == 3 && response.servicios[j][0] != "F003") {
                                //no quiero me me meta el servicio en los disponibles.
                                continue;
                            }
                            serviciosDisponibles[response.servicios[j][0]] = temp;
                        }
                    }
                }
                //reasignamos el servicio, por si hay limitaciones.
                seleccionaServicioDirecto(-1);




                //llenamos el combo
                var html = "";
                var i = 0;
                for (var item in serviciosDisponibles) {
                    var obj = serviciosDisponibles[item];
                    if (i == 0) {
                        if (servicioDirecto == "" || servicioDirecto == undefined) {
                            servicioDirecto = obj.id;
                        }
                    }
                    //                        else {
                    html += "<option id='" + obj.id + "'>";
                    //                        }
                    html += obj.nombre;
                    html += "</option>";
                    i++;
                }
                if (cargando) {

                } else {
                    if (quita) {
                        $('#sombra').show();
                        $('#cargando').hide();
                    } else {
                        $('#cargando').fadeOut(100);
                        $('#sombra').fadeOut(100);
                    }

                }
                cargaCaracteristicasServicioDirecto();
                $("#nuevo_envio_directo_servicio").html(html);
                try {
                    $("select option[id='" + servicioDirecto + "']").attr("selected", "selected").prop("selected", "selected")
                } catch (e) {
                    console.log("Todavia no esta cargado el servicio!");
                }
                //$('#cargando').fadeOut(100);
                //$('#sombra').fadeOut(100);
                nuevoDirectoProveedor = response.proveedor;
            },
            dataType: "json"
        }).done(function(data) {
            //                $('#cargando').fadeOut(100);
            //                $('#sombra').fadeOut(100);
        });

    }

    /****************************************************************************
     *                       MAPAS
     *****************************************************************************/
    function focusMapa(loc, indice) {

        //            var pos = JSON.parse(loc);
        //            longitud = parseFloat(pos.lon);
        //            latitud = parseFloat(pos.lat);
        //            mapaAuxiliar.flyTo({
        //                center: [longitud, latitud],
        //                zoom: 10,
        //                bearing: 0,
        //                speed: 0.6, // make the flying slow
        //                curve: 1, // change the speed at which it zooms out
        //                easing: function (t) {
        //                    return t;
        //                }
        //            });
    }

    function cargaMapaAuxiliar() {
        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
        mapaAuxiliar = new mapboxgl.Map({
            container: 'mapaAuxiliar',
            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b?optimize=true',
            center: [-3, 40],
            zoom: 4,
            minZoom: 4,
            interactive: true
        });
        actulizaDatosMapaAuxiliar();
    }

    var geojson = {
        type: 'FeatureCollection',
        features: []
    };

    function actulizaDatosMapaAuxiliar() {
        geojson = {
            type: 'FeatureCollection',
            features: []
        };

        arrayPopUps = [];
        //borramos todo

        for (i = 0; i < destinosDirecto.length; i++) {
            var pos = {};
            var longitud = parseFloat(-3);
            var latitud = parseFloat(40);
            if (destinosDirecto[i][14] == "null" || destinosDirecto[i][14] == null) {
                calculaDireccion(i);
                return;
            } else {
                pos = JSON.parse(destinosDirecto[i][14]);
                longitud = parseFloat(pos.lon);
                latitud = parseFloat(pos.lat);
                mapaAuxiliar.flyTo({
                    center: [longitud, latitud],
                    zoom: 10,
                    bearing: 0,
                    speed: 1.5, // make the flying slow
                    curve: 1.5, // change the speed at which it zooms out
                    easing: function(t) {
                        return t;
                    }
                });
            }
            // create the popup
            var popup = new mapboxgl.Popup({
                offset: 25
            }).setHTML("<div id='divPopUp" + i + "' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + destinosDirecto[i][1] + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + destinosDirecto[i][4] + ", " + destinosDirecto[i][2] + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");
            arrayPopUps.push(popup);
            var temp = {
                type: 'Feature',
                geometry: {
                    type: 'Point',
                    coordinates: [longitud, latitud]
                },
                properties: {
                    title: destinosDirecto[i][1],
                    description: 'Destino del directo'
                }
            };
            geojson.features.push(temp);
        }


        $(".markerD").remove();

        geojson.features.forEach(function(marker, index) {
            // create a HTML element for each feature
            var el = document.createElement('div');
            el.className = 'markerD';
            $(el).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -30px;text-align: center;border-radius: 50%;background-color: #29C1F0;width: 20px;margin-left: 5px;'>" + parseInt(index + 1) + "</div>");
            // make a marker for each feature and add to the map
            new mapboxgl.Marker(el)
                .setLngLat(marker.geometry.coordinates)
                .setPopup(arrayPopUps[index])
                .addTo(mapaAuxiliar);
        });

    }




    function actulizaDatosMapaAuxiliar_fijo() {
        geojson = {
            type: 'FeatureCollection',
            features: []
        };

        arrayPopUps = [];
        //borramos todo

        for (i = 0; i < destinosDirecto_fijo.length; i++) {
            var pos = {};
            var longitud = parseFloat(-3);
            var latitud = parseFloat(40);
            if (destinosDirecto_fijo[i][14] == "null" || destinosDirecto_fijo[i][14] == null) {
                calculaDireccion(i);
                return;
            } else {
                pos = JSON.parse(destinosDirecto_fijo[i][14]);
                longitud = parseFloat(pos.lon);
                latitud = parseFloat(pos.lat);
                mapaAuxiliar.flyTo({
                    center: [longitud, latitud],
                    zoom: 10,
                    bearing: 0,
                    speed: 1.5, // make the flying slow
                    curve: 1.5, // change the speed at which it zooms out
                    easing: function(t) {
                        return t;
                    }
                });
            }
            // create the popup
            var popup = new mapboxgl.Popup({
                offset: 25
            }).setHTML("<div id='divPopUp" + i + "' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + destinosDirecto_fijo[i][1] + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + destinosDirecto_fijo[i][4] + ", " + destinosDirecto_fijo[i][2] + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");
            arrayPopUps.push(popup);
            var temp = {
                type: 'Feature',
                geometry: {
                    type: 'Point',
                    coordinates: [longitud, latitud]
                },
                properties: {
                    title: destinosDirecto_fijo[i][1],
                    description: 'Destino del directo'
                }
            };
            geojson.features.push(temp);
        }


        $(".markerD").remove();

        geojson.features.forEach(function(marker, index) {
            // create a HTML element for each feature
            var el = document.createElement('div');
            el.className = 'markerD';
            $(el).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -30px;text-align: center;border-radius: 50%;background-color: #29C1F0;width: 20px;margin-left: 5px;'>" + parseInt(index + 1) + "</div>");
            // make a marker for each feature and add to the map
            new mapboxgl.Marker(el)
                .setLngLat(marker.geometry.coordinates)
                .setPopup(arrayPopUps[index])
                .addTo(mapaAuxiliar);
        });

    }


    function calculaDireccion(indice) {
        try {
            var direccionOrigen = destinosDirecto[indice][4].replace(/[\/]+/g, "-");
        } catch (e) {
            var direccionOrigen = destinosDirecto_fijo[indice][4].replace(/[\/]+/g, "-");
        }

        //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");

        try {
            var poblacionOrigen = destinosDirecto[indice][3].replace(/[\/]+/g, "-");
        } catch (e) {
            var poblacionOrigen = destinosDirecto_fijo[indice][3].replace(/[\/]+/g, "-");
        }

        var nota = 0;
        var latitud = '41';
        var longitud = '2'
        //console.log('https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + destinosDirecto[indice][2] + ',' + poblacionOrigen + ',' + poblacionOrigen + ',España.json?access_token=MAPBOX_ACCESS_TOKEN');
        $.ajax({
            url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + destinosDirecto[indice][2] + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
            success: function(response) {
                var coordenadas2 = response;
                for (var i = 0; i < coordenadas2.features.length; i++) {
                    if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                        nota = parseFloat(coordenadas2.features[i].relevance);
                        latitud = coordenadas2.features[i].geometry.coordinates[1];
                        longitud = coordenadas2.features[i].geometry.coordinates[0];
                    }
                }

                var parametros = {
                    "codigo": destinosDirecto[indice][0],
                    "destinatario": destinosDirecto[indice][1],
                    "cp": destinosDirecto[indice][2],
                    "poblacion": destinosDirecto[indice][3],
                    "direccion": destinosDirecto[indice][4],
                    "telefono": destinosDirecto[indice][5],
                    "movil": destinosDirecto[indice][6],
                    "email": destinosDirecto[indice][7],
                    "observaciones": destinosDirecto[indice][8],
                    "pais": destinosDirecto[indice][9],
                    "avisoSMS": destinosDirecto[indice][10],
                    "avisoEmail": destinosDirecto[indice][11],
                    "idDireccionHabitual": destinosDirecto[indice][12],
                    "latitud": latitud,
                    "longitud": longitud,
                    "personaContacto": destinosDirecto[indice][13]
                };
                $.ajax({
                    data: parametros,
                    url: 'update_direccion_habitual_directos.php',
                    type: 'post',
                    success: function() {
                        cargar_direcciones_habituales();
                        $('#cargando').fadeOut(100);
                        $('#sombra').fadeOut(100);
                        destinosDirecto[indice][14] = '{"lat":' + latitud + ', "lon":' + longitud + '}';
                        destinosDirecto[indice][15] = nota;
                        actulizaDatosMapaAuxiliar();
                        newDropoff(0, 0);
                        setTimeout(function() {
                            newDropoff_back(origenLongitud, origenLatitud);
                        }, 500)
                        //                            if (arguments[1] == 'fly') {
                        //                                focusMapa(destinosDirecto[indice][14], indice);
                        //                            }
                    }
                });
            },
            dataType: "json"
        });
    }

    /****************************************************************************
     *                      FUNCIONES AUXILIARES
     *****************************************************************************/
    function randomId() {
        chars = "0123456789ABCDEF";
        lon = 24;
        code = "X";
        for (x = 0; x < lon; x++) {
            rand = Math.floor(Math.random() * chars.length);
            if (x % 6 == 0 && x > 0) {
                code += "-";
            }

            code += chars.substr(rand, 1);
        }
        return code;
    }

    function cargaCaracteristicasServicioDirecto() {
        try {
            var medidas = serviciosDisponibles[servicioDirecto].medidas;
            var peso = serviciosDisponibles[servicioDirecto].peso;
            var capacidad = serviciosDisponibles[servicioDirecto].capacidad;
            var carga = serviciosDisponibles[servicioDirecto].carga;
            var descripcion = serviciosDisponibles[servicioDirecto].descripcion;
            var nombreServicio = serviciosDisponibles[servicioDirecto].nombre;

            $("#span_caracteristicas_servicio_directo_medidas").html(medidas);
            $("#span_caracteristicas_servicio_directo_peso").html(peso);
            $("#span_caracteristicas_servicio_directo_capacidad").html(capacidad);

        } catch (error) {
            $("#cargando").show();
            $("#sombra").show();
            Swal.fire({
                text: "Para este CP de origen, no existen vehículos.\nPóngase en contacto con su gestora en Impackta."
            });
            $("#cargando").hide();
            $("#sombra").hide();
            servicioDirecto = "";
        }

    }

    function limpiaDestinarario() {
        nuevoEnvioCodigoDestinatario = 0;
        nuevoEnvioDestinatario = "";
        nuevoEnvioCp = "";
        nuevoEnvioPoblacion = "";
        nuevoEnvioDireccion = "";
        nuevoEnvioTelefono = "";
        nuevoEnvioMovil = "";
        nuevoEnvioEmail = "";
        nuevoEnvioObservaciones = "";
        nuevoEnvioPais = "ESPAÑA";
        nuevoEnvioPersonaContacto = "";
        posicion = {
            "lat": 0,
            "lon": 0
        };
        exactitud = "";
    }

    function muestraSombra() {
        $("#sombra").show();
    }

    function limpiar_formulario_nuevo_envio() {
        $('#sombra').show();
        $('#cargando').show();
        resetChecks();
        limpiaDestinarario();
        destinosDirecto = [];
        servicioDirecto = "";
        nuevo_envio_scroll(0, false);
        $('#divFormularioNuevoDirecto').animate({
            marginLeft: '0px'
        }, 400);
        seleccionar_direccion_origen(direccionesOrigen[0][0], 'nuevo_envio_origen');
        $("#editar_remitente_remitente_d").val("");
        $("#editar_remitente_cp_d").val("");
        $("#editar_remitente_poblacion_d").val("");
        $("#editar_remitente_direccion_d").val("");
        $("#editar_remitente_telefono_d").val("");
        $("#editar_remitente_email_d").val("");
        $("#editar_remitente_remitente_d_show").val("");

        //IGDI-113 (Directos)
        $("#numeroBultosPaquete_d").val("");
        $("#pesoPaquetes_d").val("");
        $("#numeroBultosPalet_d").val("1");
        $("#numeroBultosPalet_d").keyup();
        $("#numeroBultosPalet_d").val("");
        $("#solicitaEmbalaje").removeAttr("checked");
        $("#solicitaPaletizacion").removeAttr("checked");
        $("#solicitaAyudante").removeAttr("checked");
        solicitaAyudante = false;
        solicitaEmbalaje = false;
        solicitaPaletizacion = false;

        try {
            dibujarNuevoDestino();
        } catch (error) {

        }

        // $('#cargando').fadeOut(100);
        // $('#sombra').fadeOut(100);
        cargado++;
    }

    function resetChecks() {
        $("#idaYVuelta").removeAttr("checked");
        $("#rutaOptima").removeAttr("checked");
        $("div[id^=div_destino_origen_retorno]").hide();
        rutaOptima = false;
        idaYvuelta = false;
        var id = $("div[id^=div_destino_origen_retorno]").attr("id");
        $("#" + id).fadeOut(100);
        htmlDireccionOrigenRetorno = "";
        kmsRetorno = 0;
        tiempoRetorno = 0;
    }

    function canalizacion(cp, poblacion, origen) {
        //BUSCO LA IDPOBLACION
        var existe = false;
        var i = 0;
        var idPoblacion = 0;
        while (i < poblaciones.length && existe == false) {
            if (poblaciones[i][1].toUpperCase() == poblacion.toUpperCase() && poblaciones[i][2] == cp) {
                existe = true;
                idPoblacion = poblaciones[i][0];
                console.log("Capturo idPoblacion: " + idPoblacion);
                if (origen == "listado_buscar_destinatario") {
                    nuevoEnvioIdProvincia = poblaciones[i][3];
                } else if (origen == "listado_formulario_buscar_destinatario" || origen == "listado_formulario_buscar_codigo_postal_destino") {
                    nuevoEnvioIdProvincia = poblaciones[i][3];
                } else if (origen == "listado_consolidar_buscar_destino") {
                    document.getElementById('consolidar_albaran_provincia').value = poblaciones[i][3];
                } else if (origen == "listado_editar_albaran_buscar_destino") {
                    document.getElementById('editar_albaran_provincia').value = poblaciones[i][3];
                }
                console.log("Capturo provincia: " + poblaciones[i][3]);
            }
            i = i + 1;
        }

        if (existe) {
            console.log("Canalizacion correcta");
            return true;
        } else {
            if (origen == "listado_buscar_destinatario") {
                document.getElementById('boton_nuevo_envio_siguiente_dimensiones').disabled = false;
                document.getElementById('boton_nuevo_envio_siguiente_destino').style.marginTop = "340px";
                document.getElementById('boton_nuevo_envio_atras_destino').style.marginTop = "340px";
            }
            console.log("Canalizacion incorrecta 2");
            return false;
        }
    }

    /****************************************************************************
     *                       ON LOAD
     *****************************************************************************/
    $(document).ready(function() {
        $("#nuevo_destino_directo_pais").keydown(function() {
            $("#nuevo_destino_directo_cp").focus();
        });

        $("#nuevo_envio_directo_servicio").change(function() {
            servicioDirecto = $("#nuevo_envio_directo_servicio option:selected").attr("id");
            cargaCaracteristicasServicioDirecto();
        });

        $("#input_tabla_directos_filter").css({
            /*"margin-top": "-63px"*/
            "margin-top": "-50px"
        }).attr("placeholder", "Buscar...");
        $("#nuevo_directo_fecha").bind({
            keydown: function(e) {
                return false;
            }
        })
    });
</script>

<script>
    // Add your access token
    mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

    // Initialize a map
    //        mapaAuxiliar = new mapboxgl.Map({
    //          container: 'mapaAuxiliar', // container id
    //          style: 'mapbox://styles/mapbox/light-v10', // stylesheet location
    //          center: truckLocation, // starting position
    //          zoom: 12 // starting zoom
    //        });

    var warehouse = turf.featureCollection([turf.point(warehouseLocation)]);

    // Create an empty GeoJSON feature collection for drop off locations
    var dropoffs = turf.featureCollection([]);

    // Create an empty GeoJSON feature collection, which will be used as the data source for the route before users add any new data
    var nothing = turf.featureCollection([]);

    mapaAuxiliar.on('load', function() {
        $("#sombra").show();
        $("#cargando").show();

        //boton para mas grande.
        var mapCanvas = document.getElementsByClassName('mapboxgl-canvas')[0];
        var mapDiv = document.getElementById('mapaAuxiliar');
        var breakButton = document.getElementById('resizeDiv');
        var breakButton2 = document.getElementById('centerDiv');

        breakButton.onclick = function() {
            if (biggerSmaller !== 'smaller') {
                $(mapDiv).css({
                    "position": "relative",
                    "z-index": "0",
                    "float": "left",
                    "width": tamanoOriginal,
                    "height": "491px",
                    "overflow": "hidden",
                    "top": "0",
                    "left": "0",
                });
                $("#sombra").hide();
                biggerSmaller = 'smaller';
                mapaAuxiliar.resize();
                $("#resizeDiv").css({
                    "left": "calc(100% - 30px)",
                    "top": "5px",
                    "position": "relative",
                    "z-index": "1"
                });
                $("#centerDiv").css({
                    "left": "calc(100% - 30px)",
                    "top": "10px",
                    "position": "relative",
                    "z-index": "1"
                });
            } else {
                $(mapDiv).css({
                    "position": "fixed",
                    "top": "100px",
                    "left": "100px",
                    "z-index": "3",
                    "width": "calc(100% - 200px)",
                    "height": "calc(100% - 200px)"
                });
                $("#sombra").show();
                biggerSmaller = 'bigger';
                mapaAuxiliar.resize();

                $("#resizeDiv").css({
                    "left": "calc(100% - 130px)",
                    "top": "105px",
                    "position": "fixed",
                    "z-index": "3"
                })
                $("#centerDiv").css({
                    "left": "calc(100% - 130px)",
                    "top": "135px",
                    "position": "fixed",
                    "z-index": "3"
                })
            }
        }
        $("div[origen=origen]").remove();
        var marker = document.createElement('div');
        marker.className = 'markerDO';
        $(marker).attr("origen", "origen");
        $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");
        var popIp = new mapboxgl.Popup({
            offset: 25
        }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigen + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");

        // Create a new marker
        truckMarker = new mapboxgl.Marker(marker)
            .setLngLat(truckLocation)
            .setPopup(popIp)
            .addTo(mapaAuxiliar);

        mapaAuxiliar.flyTo({
            center: [truckLocation[0], truckLocation[1]],
            zoom: 14,
            bearing: 0,
            speed: 1.5, // make the flying slow
            curve: 1.5, // change the speed at which it zooms out
            easing: function(t) {
                return t;
            }
        });

        // Create a circle layer
        mapaAuxiliar.addLayer({
            id: 'warehouse',
            type: 'circle',
            source: {
                data: warehouse,
                type: 'geojson'
            }
        });

        // Create a symbol layer on top of circle layer
        //            mapaAuxiliar.addLayer({
        //                id: 'warehouse-symbol',
        //                type: 'symbol',
        //                source: {
        //                    data: warehouse,
        //                    type: 'geojson'
        //                },
        //                layout: {
        //                    'icon-image': 'grocery-15',
        //                    'icon-size': 1
        //                },
        //                paint: {
        //                    'text-color': '#3887be'
        //                }
        //            });

        //            mapaAuxiliar.addLayer({
        //                id: 'dropoffs-symbol',
        //                type: 'symbol',
        //                source: {
        //                    data: dropoffs,
        //                    type: 'geojson'
        //                },
        //                layout: {
        //                    'icon-allow-overlap': true,
        //                    'icon-ignore-placement': true,
        //                    'icon-image': 'marker-15',
        //                }
        //            });

        mapaAuxiliar.addSource('route', {
            type: 'geojson',
            data: nothing
        });

        mapaAuxiliar.addLayer({
            id: 'routeline-active',
            type: 'line',
            source: 'route',
            layout: {
                'line-join': 'round',
                'line-cap': 'round'
            },
            paint: {
                'line-color': '#3887be',
                'line-width': [
                    "interpolate",
                    ["linear"],
                    ["zoom"],
                    12, 3,
                    22, 12
                ]
            }
        }, 'waterway-label');

        mapaAuxiliar.addLayer({
            id: 'routearrows',
            type: 'symbol',
            source: 'route',
            layout: {
                'symbol-placement': 'line',
                'text-field': '▶',
                'text-size': [
                    "interpolate",
                    ["linear"],
                    ["zoom"],
                    12, 24,
                    22, 60
                ],
                'symbol-spacing': [
                    "interpolate",
                    ["linear"],
                    ["zoom"],
                    12, 30,
                    22, 160
                ],
                'text-keep-upright': false
            },
            paint: {
                'text-color': '#3887be',
                'text-halo-color': 'hsl(55, 11%, 96%)',
                'text-halo-width': 3
            }
        }, 'waterway-label');





        mapaAuxiliar.addSource('routeBack', {
            type: 'geojson',
            data: nothing
        });

        mapaAuxiliar.addLayer({
            id: 'routeline-active-back',
            type: 'line',
            source: 'routeBack',
            layout: {
                'line-join': 'round',
                'line-cap': 'round'
            },
            paint: {
                'line-color': '#f22b46',
                'line-width': [
                    "interpolate",
                    ["linear"],
                    ["zoom"],
                    12, 3,
                    22, 12
                ]
            }
        }, 'waterway-label');

        mapaAuxiliar.addLayer({
            id: 'routearrows_back',
            type: 'symbol',
            source: 'routeBack',
            layout: {
                'symbol-placement': 'line',
                'text-field': '▶',
                'text-size': [
                    "interpolate",
                    ["linear"],
                    ["zoom"],
                    12, 24,
                    22, 60
                ],
                'symbol-spacing': [
                    "interpolate",
                    ["linear"],
                    ["zoom"],
                    12, 30,
                    22, 160
                ],
                'text-keep-upright': false
            },
            paint: {
                'text-color': '#f22b46',
                'text-halo-color': 'hsl(55, 11%, 96%)',
                'text-halo-width': 3
            }
        }, 'waterway-label');

        // Listen for a click on the map
        //            mapaAuxiliar.on('click', function (e) {
        //                // When the map is clicked, add a new drop off point
        //                // and update the `dropoffs-symbol` layer
        //                newDropoff(mapaAuxiliar.unproject(e.point));
        //                updateDropoffs(dropoffs);
        //            });
        $("#sombra").hide();
        $('#cargando').hide();
    });
    var distanciaTotal = 0;
    var tiempoTotal = 0;

    function newDropoff(lon, lat) {


        // Store the clicked point as a new GeoJSON feature with
        // two properties: `orderTime` and `key`
        var pt = turf.point(
            [lon, lat], {
                orderTime: Date.now(),
                key: Math.random()
            }
        );

        dropoffs.features.push(pt);
        pointHopper[pt.properties.key] = pt;


        if (destinosDirecto.length == 0) {
            coordinates = [];
            mapaAuxiliar.getSource('route')
                .setData(nothing);
        } else {
            // Make a request to the Optimization API
            $.ajax({
                method: 'GET',
                url: assembleQueryURL(),
            }).done(function(data) {

                // Create a GeoJSON feature collection
                var routeGeoJSON = turf.featureCollection([turf.feature(data.routes[0].geometry)]);

                // If there is no route provided, reset
                if (!data.routes[0]) {
                    routeGeoJSON = nothing;
                } else {
                    // Update the `route` source by getting the route source
                    // and setting the data equal to routeGeoJSON
                    mapaAuxiliar.getSource('route')
                        .setData(routeGeoJSON);
                }
                //
                //                if (data.waypoints.length === 12) {
                //                    window.Swal.fire({                text:'Maximum number of points reached. Read more at docs.mapbox.com/api/navigation/#optimization.');
                //                }
                distanciaTotal = (data.routes[0].distance / 1000);
                tiempoTotal = (data.routes[0].duration);
                destinosDirecto[destinosDirecto.length - 1][18] = data.routes[0].distance;
                destinosDirecto[destinosDirecto.length - 1][19] = data.routes[0].duration;
                //console.log("Distancia total(km): ", (data.routes[0].distance / 1000));
                //console.log("Tiempo total (min): ", (data.routes[0].duration));
                destinosDistancias = data.routes[0].legs;


                for (var i = 0; i < arrayPopUps.length; i++) {
                    var id = "divPopUp" + i;
                    var temp = new mapboxgl.Popup({
                        offset: 25
                    }).setHTML("<div id='divPopUp" + i + "' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + destinosDirecto[i][1] + "</div><div style='cursor:pointer; color:#636365; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + destinosDirecto[i][4] + ", " + destinosDirecto[i][2] + "<p>Distancia: " + (destinosDistancias[i].distance / 1000).toFixed(2) + " Km.</p><p>Tiempo: " + (destinosDistancias[i].duration / 60).toFixed(2) + " Min.</p></div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");

                    //$("#" + id).parent("div").append("<p>Distancia: " + (destinosDistancias[i].distance / 1000) + " Km. Tiempo: " + (destinosDistancias[i].duration / 60) + " Min.</p>")
                    arrayPopUps[i] = temp
                }

                geojson.features.forEach(function(marker, index) {
                    // create a HTML element for each feature
                    var el = document.createElement('div');
                    el.className = 'markerD';
                    $(el).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -30px;text-align: center;border-radius: 50%;background-color: #29C1F0;width: 20px;margin-left: 5px;'>" + parseInt(index + 1) + "</div>");
                    // make a marker for each feature and add to the map
                    new mapboxgl.Marker(el)
                        .setLngLat(marker.geometry.coordinates)
                        .setPopup(arrayPopUps[index])
                        .addTo(mapaAuxiliar);
                });



                /**
                     *Esta funcion encuadra el bbox, descomentar y funcionara. 
                     *
                     var coordinatesFit = coordinates;
                     var bounds = coordinatesFit.reduce(function (bounds, coord) {
                     return bounds.extend(coord);
                     }, new mapboxgl.LngLatBounds(coordinatesFit[0], coordinatesFit[0]));
                     
                     mapaAuxiliar.fitBounds(bounds, {
                     padding: 20
                 });*/

            });
        }
    }

    function newDropoff_fijo(lon, lat) {


        // Store the clicked point as a new GeoJSON feature with
        // two properties: `orderTime` and `key`
        var pt = turf.point(
            [lon, lat], {
                orderTime: Date.now(),
                key: Math.random()
            }
        );

        dropoffs.features.push(pt);
        pointHopper[pt.properties.key] = pt;


        if (destinosDirecto_fijo.length == 0) {
            coordinates = [];
            mapaAuxiliar.getSource('route')
                .setData(nothing);
        } else {
            // Make a request to the Optimization API
            $.ajax({
                method: 'GET',
                url: assembleQueryURL_fijo(),
            }).done(function(data) {
                setTimeout(function() {
                    // Create a GeoJSON feature collection
                    var routeGeoJSON = turf.featureCollection([turf.feature(data.routes[0].geometry)]);

                    // If there is no route provided, reset
                    if (!data.routes[0]) {
                        routeGeoJSON = nothing;
                    } else {
                        // Update the `route` source by getting the route source
                        // and setting the data equal to routeGeoJSON
                        mapaAuxiliar.getSource('route')
                            .setData(routeGeoJSON);
                    }
                    //
                    //                if (data.waypoints.length === 12) {
                    //                    window.Swal.fire({                text:'Maximum number of points reached. Read more at docs.mapbox.com/api/navigation/#optimization.');
                    //                }
                    distanciaTotal = (data.routes[0].distance / 1000);
                    tiempoTotal = (data.routes[0].duration);
                    destinosDirecto_fijo[destinosDirecto_fijo.length - 1][18] = data.routes[0].distance;
                    destinosDirecto_fijo[destinosDirecto_fijo.length - 1][19] = data.routes[0].duration;
                    //console.log("Distancia total(km): ", (data.routes[0].distance / 1000));
                    //console.log("Tiempo total (min): ", (data.routes[0].duration));
                    destinosDistancias = data.routes[0].legs;


                    setTimeout(function() {
                        for (var i = 0; i < arrayPopUps.length; i++) {
                            var id = "divPopUp" + i;
                            var temp = new mapboxgl.Popup({
                                offset: 25
                            }).setHTML("<div id='divPopUp" + i + "' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + destinosDirecto_fijo[i][1] + "</div><div style='cursor:pointer; color:#636365; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + destinosDirecto_fijo[i][4] + ", " + destinosDirecto_fijo[i][2] + "<p>Distancia: " + (destinosDistancias[i].distance / 1000).toFixed(2) + " Km.</p><p>Tiempo: " + (destinosDistancias[i].duration / 60).toFixed(2) + " Min.</p></div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");

                            //$("#" + id).parent("div").append("<p>Distancia: " + (destinosDistancias[i].distance / 1000) + " Km. Tiempo: " + (destinosDistancias[i].duration / 60) + " Min.</p>")
                            arrayPopUps[i] = temp
                        }
                    }, 350)

                    geojson.features.forEach(function(marker, index) {
                        // create a HTML element for each feature
                        var el = document.createElement('div');
                        el.className = 'markerD';
                        $(el).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -30px;text-align: center;border-radius: 50%;background-color: #29C1F0;width: 20px;margin-left: 5px;'>" + parseInt(index + 1) + "</div>");
                        // make a marker for each feature and add to the map
                        new mapboxgl.Marker(el)
                            .setLngLat(marker.geometry.coordinates)
                            .setPopup(arrayPopUps[index])
                            .addTo(mapaAuxiliar);
                    });



                    /**
                     *Esta funcion encuadra el bbox, descomentar y funcionara. 
                     *
                     var coordinatesFit = coordinates;
                     var bounds = coordinatesFit.reduce(function (bounds, coord) {
                     return bounds.extend(coord);
                     }, new mapboxgl.LngLatBounds(coordinatesFit[0], coordinatesFit[0]));
                     
                     mapaAuxiliar.fitBounds(bounds, {
                     padding: 20
                 });*/
                }, 500)
            });
        }
    }





    function newDropoff_back(lon, lat) {


        // Store the clicked point as a new GeoJSON feature with
        // two properties: `orderTime` and `key`
        var pt = turf.point(
            [lon, lat], {
                orderTime: Date.now(),
                key: Math.random()
            }
        );

        dropoffs.features.push(pt);
        pointHopper[pt.properties.key] = pt;

        if (!idaYvuelta) {
            mapaAuxiliar.getSource('routeBack')
                .setData(nothing);
        } else {
            // Make a request to the Optimization API
            $.ajax({
                method: 'GET',
                url: assembleQueryURL_back(),
            }).done(function(data) {

                // Create a GeoJSON feature collection
                var routeGeoJSON = turf.featureCollection([turf.feature(data.routes[0].geometry)]);
                //console.log(data.routes[0].geometry);

                // If there is no route provided, reset
                if (!data.routes[0]) {
                    routeGeoJSON = nothing;
                } else {
                    // Update the `route` source by getting the route source
                    // and setting the data equal to routeGeoJSON
                    mapaAuxiliar.getSource('routeBack')
                        .setData(routeGeoJSON);
                }
                //
                //                if (data.waypoints.length === 12) {
                //                    window.Swal.fire({                text:'Maximum number of points reached. Read more at docs.mapbox.com/api/navigation/#optimization.');
                //                }
                //                    distanciaTotal = (data.routes[0].distance / 1000);
                //                    tiempoTotal = (data.routes[0].duration);
                //                    destinosDirecto[destinosDirecto.length - 1][18] = data.routes[0].distance;
                //                    destinosDirecto[destinosDirecto.length - 1][19] = data.routes[0].duration;
                //                    console.log("Distancia total(km): ", (data.routes[0].distance / 1000));
                //                    console.log("Tiempo total (min): ", (data.routes[0].duration));
                //                    destinosDistancias = data.routes[0].legs;


                //                    for (var i = 0; i < arrayPopUps.length; i++) {
                //                        var id = "divPopUp" + i;
                //                        console.log(id);
                //                        var temp = new mapboxgl.Popup({
                //                            offset: 25
                //                        }).setHTML("<div id='divPopUp" + i + "' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + destinosDirecto[i][1] + "</div><div style='cursor:pointer; color:#636365; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + destinosDirecto[i][4] + ", " + destinosDirecto[i][2] + "<p>Distancia: " + (destinosDistancias[i].distance / 1000).toFixed(2) + " Km.</p><p>Tiempo: " + (destinosDistancias[i].duration / 60).toFixed(2) + " Min.</p></div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");
                //
                //                        //$("#" + id).parent("div").append("<p>Distancia: " + (destinosDistancias[i].distance / 1000) + " Km. Tiempo: " + (destinosDistancias[i].duration / 60) + " Min.</p>")
                //                        arrayPopUps[i] = temp
                //                    }
                //
                //                    geojson.features.forEach(function (marker, index) {
                //                        // create a HTML element for each feature
                //                        var el = document.createElement('div');
                //                        el.className = 'markerD';
                //                        $(el).append("<div style='display: block;color: black;font-size: 20px;position: relative;top: -19px;text-align: center;'>" + parseInt(index + 1) + "</div>");
                //                        // make a marker for each feature and add to the map
                //                        new mapboxgl.Marker(el)
                //                                .setLngLat(marker.geometry.coordinates)
                //                                .setPopup(arrayPopUps[index])
                //                                .addTo(mapaAuxiliar);
                //                    });



                /**
                     *Esta funcion encuadra el bbox, descomentar y funcionara. 
                     *
                     var coordinatesFit = coordinates;
                     var bounds = coordinatesFit.reduce(function (bounds, coord) {
                     return bounds.extend(coord);
                     }, new mapboxgl.LngLatBounds(coordinatesFit[0], coordinatesFit[0]));
                     
                     mapaAuxiliar.fitBounds(bounds, {
                     padding: 20
                 });*/

            });
        }
    }





    function updateDropoffs(geojson) {
        //            mapaAuxiliar.getSource('dropoffs-symbol')
        //                    .setData(geojson);
    }

    var coordinates;
    var coordinates_back;

    function assembleQueryURL_fijo() {

        // Store the location of the truck in a variable called coordinates
        coordinates = [truckLocation];
        var distributions = [];
        keepTrack = [truckLocation];

        // Create an array of GeoJSON feature collections for each point
        var restJobs = objectToArray(pointHopper);

        // If there are actually orders from this restaurant
        if (restJobs.length > 0) {

            // Check to see if the request was made after visiting the restaurant
            var needToPickUp = restJobs.filter(function(d, i) {
                return d.properties.orderTime > lastAtRestaurant;
            }).length > 0;

            // If the request was made after picking up from the restaurant,
            // Add the restaurant as an additional stop
            if (needToPickUp) {
                var restaurantIndex = coordinates.length;
                // Add the restaurant as a coordinate
                coordinates.push(warehouseLocation);
                // push the restaurant itself into the array
                keepTrack.push(pointHopper.warehouse);
            }

            restJobs.forEach(function(d, i) {
                // Add dropoff to list
                keepTrack.push(d);
                coordinates.push(d.geometry.coordinates);
                // if order not yet picked up, add a reroute
                if (needToPickUp && d.properties.orderTime > lastAtRestaurant) {
                    distributions.push(restaurantIndex + ',' + (coordinates.length - 1));
                }
            });
        }

        // Set the profile to `driving`
        // Coordinates will include the current location of the truck,
        //console.log('https://api.mapbox.com/optimized-trips/v1/mapbox/driving/' + coordinates.join(';') + '?distributions=' + distributions.join(';') + '&overview=full&steps=true&geometries=geojson&source=first&access_token=' + mapboxgl.accessToken);//distribution forma mas eficiente!
        //var tempp;
        //temmp = coordinates[coordinates.length - 2];
        var coordOrigen = coordinates[0];
        coordinates = [];
        coordinates.push(coordOrigen);

        for (var i = 0; i < destinosDirecto_fijo.length; i++) {
            var pos = JSON.parse(destinosDirecto_fijo[i][14]);
            lon = parseFloat(pos.lon);
            lat = parseFloat(pos.lat);
            temp = [lon, lat];
            coordinates.push(temp);
        }

        return 'https://api.mapbox.com/directions/v5/mapbox/driving/' + coordinates.join(';') + '?overview=full&steps=false&geometries=geojson&access_token=' + mapboxgl.accessToken;
    }





    // Here you'll specify all the parameters necessary for requesting a response from the Optimization API
    function assembleQueryURL() {

        // Store the location of the truck in a variable called coordinates
        coordinates = [truckLocation];
        var distributions = [];
        keepTrack = [truckLocation];

        // Create an array of GeoJSON feature collections for each point
        var restJobs = objectToArray(pointHopper);

        // If there are actually orders from this restaurant
        if (restJobs.length > 0) {

            // Check to see if the request was made after visiting the restaurant
            var needToPickUp = restJobs.filter(function(d, i) {
                return d.properties.orderTime > lastAtRestaurant;
            }).length > 0;

            // If the request was made after picking up from the restaurant,
            // Add the restaurant as an additional stop
            if (needToPickUp) {
                var restaurantIndex = coordinates.length;
                // Add the restaurant as a coordinate
                coordinates.push(warehouseLocation);
                // push the restaurant itself into the array
                keepTrack.push(pointHopper.warehouse);
            }

            restJobs.forEach(function(d, i) {
                // Add dropoff to list
                keepTrack.push(d);
                coordinates.push(d.geometry.coordinates);
                // if order not yet picked up, add a reroute
                if (needToPickUp && d.properties.orderTime > lastAtRestaurant) {
                    distributions.push(restaurantIndex + ',' + (coordinates.length - 1));
                }
            });
        }

        // Set the profile to `driving`
        // Coordinates will include the current location of the truck,
        //console.log('https://api.mapbox.com/optimized-trips/v1/mapbox/driving/' + coordinates.join(';') + '?distributions=' + distributions.join(';') + '&overview=full&steps=true&geometries=geojson&source=first&access_token=' + mapboxgl.accessToken);//distribution forma mas eficiente!
        //var tempp;
        //temmp = coordinates[coordinates.length - 2];
        var coordOrigen = coordinates[0];
        coordinates = [];
        coordinates.push(coordOrigen);

        for (var i = 0; i < destinosDirecto.length; i++) {
            var pos = JSON.parse(destinosDirecto[i][14]);
            lon = parseFloat(pos.lon);
            lat = parseFloat(pos.lat);
            temp = [lon, lat];
            coordinates.push(temp);
        }

        return 'https://api.mapbox.com/directions/v5/mapbox/driving/' + coordinates.join(';') + '?overview=full&steps=false&geometries=geojson&access_token=' + mapboxgl.accessToken;
    }

    function assembleQueryURL_back() {
        // Set the profile to `driving`
        // Coordinates will include the current location of the truck,
        //console.log('https://api.mapbox.com/optimized-trips/v1/mapbox/driving/' + coordinates.join(';') + '?distributions=' + distributions.join(';') + '&overview=full&steps=true&geometries=geojson&source=first&access_token=' + mapboxgl.accessToken);//distribution forma mas eficiente!
        //var tempp;
        //temmp = coordinates[coordinates.length - 2];
        // Store the location of the truck in a variable called coordinates

        coordinates_back = [];
        var pos = JSON.parse(destinosDirecto[destinosDirecto.length - 1][14]);
        lon = parseFloat(pos.lon);
        lat = parseFloat(pos.lat);
        temp = [lon, lat];
        coordinates_back.push(temp);
        temp = [origenLongitud, origenLatitud];
        coordinates_back.push(temp);

        return 'https://api.mapbox.com/directions/v5/mapbox/driving/' + coordinates_back.join(';') + '?overview=full&steps=false&geometries=geojson&access_token=' + mapboxgl.accessToken;
    }

    function objectToArray(obj) {
        var keys = Object.keys(obj);
        var routeGeoJSON = keys.map(function(key) {
            return obj[key];
        });
        return routeGeoJSON;
    }

    function centrarMapa(lat, lon) {
        mapaAuxiliar.flyTo({
            center: [lon, lat],
            zoom: 14,
            bearing: 0,
            speed: 1.5, // make the flying slow
            curve: 1.5, // change the speed at which it zooms out
            easing: function(t) {
                return t;
            }
        });

    }

    function centrarMapa2() {
        if (coordinates.length == 0) {

        } else {
            var coordinatesFit = coordinates;
            var bounds = coordinatesFit.reduce(function(bounds, coord) {
                return bounds.extend(coord);
            }, new mapboxgl.LngLatBounds(coordinatesFit[0], coordinatesFit[0]));

            mapaAuxiliar.fitBounds(bounds, {
                padding: 20
            });
        }
    }

    function resumen() {
        var texto = "";
        texto += "Recogida en: " + nuevoDirectoDireccionOrigen + "\n";
        for (var i = 0; i < destinosDirecto.length; i++) {
            texto += parseInt(i + 1) + " >>> " + destinosDirecto[i][1] + ": " + destinosDirecto[i][2] + "," + destinosDirecto[i][3] + "," + destinosDirecto[i][4] + "\n";
        }
        texto += "Total kms: " + distanciaTotal + "\n";
        texto += "Total min: " + tiempoTotal + "\n";
        Swal.fire({
            text: texto
        });
    }

    setTimeout(function() {
        $(".mapboxgl-ctrl-bottom-left").css({
            "margin-bottom": "5px",
            "margin-left": "5px"
        }).html("<img height='15px' src='img/logo.png'/>");
        $(".mapboxgl-ctrl-bottom-right").html("");

    }, 400)


    var kmsRetorno = 0;
    var tiempoRetorno = 0;

    function toggleIdaYVuelta() {
        $("#datos_destinatario").html("");
        idaYvuelta = !idaYvuelta;
        $("#rutaOptima").removeAttr("checked");
        rutaOptima = false;
        if (idaYvuelta) {
            // if (nuevoDirectoTelefonoOrigen == "" || nuevoDirectoTelefonoOrigen == null || nuevoDirectoTelefonoOrigen == undefined) {
            //     nuevoDirectoTelefonoOrigen = prompt("Para poder realizar el retorno debe indicar un número de teléfono.\n");
            // }
            try {
                if (nuevoDirectoTelefonoOrigen.trim().length > 0 || nuevoDirectoTelefonoOrigen == "") {
                    nuevoDirectoTelefonoOrigen = "930000000";
                }
                nueva_direccion_destino_retorno(nuevoDirectoOrigenId, nuevoDirectoCpOrigen, nuevoDirectoCpOrigen, nuevoDirectoPoblacionOrigen, nuevoDirectoDireccionOrigen, nuevoDirectoTelefonoOrigen, nuevoDirectoTelefonoOrigen, nuevoDirectoEmailOrigen, "Peticion de retorno a origen.", false, false, false, "", nuevoDirectoOrigen, nuevoDirectoPaisOrigen, 1, "Peticion de regreso a origen");
                $("#sombra").hide();
                // else {
                //     $("#idaYVuelta").removeAttr("checked");
                //     idaYvuelta = false;
                //     kmsRetorno = 0;
                //     tiempoRetorno = 0;
                // }
            } catch (error) {
                $("#idaYVuelta").removeAttr("checked");
                idaYvuelta = false;
                kmsRetorno = 0;
                tiempoRetorno = 0;
            }
        } else {
            var id = $("div[id^=div_destino_origen_retorno]").attr("id");
            $("#" + id).fadeOut(400);
            htmlDireccionOrigenRetorno = "";
            $("#idaYVuelta").removeAttr("checked");
            idaYvuelta = false;
            kmsRetorno = 0;
            tiempoRetorno = 0;
            newDropoff_back(0, 0);
        }
    }

    function calcularRutas(x, y) {
        var coordinates = [];
        var tiempo = 9999999;
        var distancia = 9999999;
        var indice = 0;
        var indiceD = 0;
        var origen = undefined;
        var geo = undefined;
        var tempKm = undefined;
        var tempTiempo = undefined;
        var found = false;

        if (x == undefined || y == undefined) {
            origen = truckLocation;
            datos = destinosDirecto;
            listado = [];
        } else {
            origen = [x, y];
        }
        var i = 0;
        while (i < destinosDirecto.length) {
            if (datos[i] == true) {
                //no hacemos nada.
            } else {
                contadorAPI++;
                var res = parseInt((contadorAPI / 300) + 1);
                var tot = calcula(res);
                res = tot;
                res = res - 1;
                var arrayAPI = [
                    "MAPBOX_ACCESS_TOKEN",
                    "MAPBOX_ACCESS_TOKEN",
                    "MAPBOX_ACCESS_TOKEN",
                    "MAPBOX_ACCESS_TOKEN"
                ];
                var coor = JSON.parse(datos[i][14]);
                $.ajax({
                    async: false,
                    url: 'https://api.mapbox.com/directions/v5/mapbox/driving-traffic/' + origen[0] + ',' + origen[1] + ';' + coor.lon + ',' + coor.lat + '?geometries=geojson&access_token=' + arrayAPI[res],
                    success: function(response) {
                        var tiempoViaje = response.routes[0].duration;
                        var distanciaViaje = response.routes[0].distance;
                        //var a = response.routes[0].distance;
                        //console.log("Destino actual: ", datos[i], tiempoViaje, a);

                        if (tiempoViaje < tiempo) {
                            tiempo = tiempoViaje;
                            indice = i;
                            geo = response.routes[0].geometry.coordinates;
                            tempKm = response.routes[0].distance;
                            tempTiempo = response.routes[0].duration;
                        }
                        found = true;
                    },
                    dataType: "json"
                });
            }
            i++;
        }
        if (found == false) {
            var kms = totalKm / 1000;
            //listado.pop();
            destinosDirecto = listado;
            //contadorWhile = 0;
            datos = undefined;
            dibujarNuevoDestino();
        } else {
            listado.push(destinosDirecto[indice]);
            var x = coor.lon;
            var y = coor.lat;
            datos[indice] = true;
            totalTiempo += tempTiempo;
            totalKm += tempKm;
            calcularRutas(x, y);
        }
    }

    function secondsToHms(d) {
        d = Number(d);
        var h = Math.floor(d / 3600);
        var m = Math.floor(d % 3600 / 60);
        var s = Math.floor(d % 3600 % 60);

        var hDisplay = h > 0 ? h + (h == 1 ? " H, " : " Hs, ") : "";
        var mDisplay = m > 0 ? m + (m == 1 ? " Min " : " Mins ") : "";
        var sDisplay = s > 0 ? s + (s == 1 ? " Seg" : " Segs") : "";
        return hDisplay + mDisplay; //+ sDisplay;
    }

    function calcula(n) {
        if (n > 4) {
            n -= 4;
        }

        if (n > 4) {
            n = calcula(n);
        } else {
            return n;
        }
        return n;
    }

    function toggleRutaOptima() {
        rutaOptima = $("#rutaOptima").is(":checked");
        if (rutaOptima == true) {
            calcularRutas();
        }
    }

    function cambiarAjustesRecogidaDirecto(n) {
        if (n == 0) {
            //solo la hora, el dia es hoy.
            $("#nuevo_directo_fecha").hide();
            $("#horasDeRecogidaDirecto").hide();
            $("#nuevo_envio_directo_frecuencia").hide();
            datosRecogidaDirecto.fecha = '<?php echo $fechaActual; ?>';
            $("#nuevo_directo_fecha").val(datosRecogidaDirecto.fecha);
            $.ajax({
                async: false,
                url: 'preguntar_fecha_hora.php',
                success: function(response) {
                    datosRecogidaDirecto.hora = response[3] + ":" + response[4];
                },
                dataType: "json"
            });

            datosRecogidaDirecto.frecuencia = 'puntual';

        } else if (n == 1) {
            //a futuro
            //solo la hora, el dia es hoy.
            $("#nuevo_directo_fecha").show();
            $("#horasDeRecogidaDirecto").show();
            $("#nuevo_envio_directo_frecuencia").show();
            $("#nuevo_directo_fecha").datepicker({
                closeText: 'Cerrar',
                prevText: '&#x3c;Ant',
                nextText: 'Sig&#x3e;',
                currentText: 'Hoy',
                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ],
                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                ],
                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                weekHeader: 'Sm',
                dateFormat: 'dd/mm/yy',
                firstDay: 1,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: '',
                //minDate: "+1D",
                //maxDate: "+10D"
            });

            var tiempoSeleccionado = new Date();
            tiempoSeleccionado.setDate(datosRecogidaDirecto.fecha.split("/")[0]);
            tiempoSeleccionado.setMonth(((datosRecogidaDirecto.fecha.split("/")[1]) - 1));
            tiempoSeleccionado.setFullYear(datosRecogidaDirecto.fecha.split("/")[2]);
            if (parseInt(tiempoSeleccionado.yyyymmdd()) > parseInt(hoy.yyyymmdd())) {
                $("#nueva_recogida_horario1_desde1 option").each(function(i, el) {
                    if ($(this).html() == datosRecogidaDirecto.hora) {
                        $(this).attr("selected", "selected");
                    }
                });


            } else {
                var a = new Date();
                a.setDate(diaPHP);
                a.setMonth(mesPHP - 1);
                var mesTemp = mesPHP;
                if (mesTemp.toString().length == 1) {
                    mesTemp = "0" + mesTemp;
                }
                a.setFullYear(anoPHP);
                a.setDate(a.getDate() + 1);
                datosRecogidaDirecto.fecha = a.getDate() + "/" + mesTemp + "/" + a.getFullYear();
                $("#nueva_recogida_horario1_desde1").find("option:eq(0)").prop("selected", "selected").attr("selected", "selected");
                datosRecogidaDirecto.hora = $("#nueva_recogida_horario1_desde1 option:selected").html();
                //$("#nueva_recogida_horario1_desde1").change();

            }
            $("#nuevo_directo_fecha").val(datosRecogidaDirecto.fecha);
            $("#nuevo_directo_fecha").change();
            //actualizarHoraRecogida();
            actualizarFrecuenciaRecogida();
        } else if (n == 2) {
            //nuevo_envio_formulario_mensaje_grabado//solo la hora, el dia es hoy.
            $("#nuevo_directo_fecha").show();
            $("#horasDeRecogidaDirecto").show();
            $("#nuevo_envio_directo_frecuencia").show();
            $("#nuevo_directo_fecha").datepicker({
                closeText: 'Cerrar',
                prevText: '&#x3c;Ant',
                nextText: 'Sig&#x3e;',
                currentText: 'Hoy',
                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ],
                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                ],
                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                weekHeader: 'Sm',
                dateFormat: 'dd/mm/yy',
                firstDay: 1,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: ''
            });
            datosRecogidaDirecto.fecha = '<?php echo $fechaActual; ?>';
            $("#nuevo_directo_fecha").val(datosRecogidaDirecto.fecha);
            datosRecogidaDirecto.hora = 'empty';
            datosRecogidaDirecto.frecuencia = 'empty';
        }
    }


    function visualizaServiciosDisponibles(xx) {
        maxLargoServicios = 0;
        var contador = 0;
        var html = "<div id='padreDivserviciosDirecto' style='float:left;height: 125px;'>";
        html += "<div id='botonIzquierdaServiciosDirecto' style='opacity:1;float:left;height: 66px; width: 20px; background-color: #E5E5E5;padding-top: 50px;cursor: pointer;margin-right:3px;position: relative;z-index:1' onclick='moverServicios(179)'><img style='height: 15px;margin-left: 5px;' src='img/prev.png'/></div>";
        html += "<div id='botonDerechaServiciosDirecto' style='opacity:1;float: left;height: 66px;width: 20px;background-color: #E5E5E5;padding-top: 50px;cursor: pointer;margin-right: 3px;position: relative;left: 734px;margin-left: -23px;z-index:1' onclick='moverServicios(-179)'><img style='height: 15px;margin-left: 5px;' src='img/next.png'></div>";

        for (key in serviciosDisponibles) {
            var id = serviciosDisponibles[key].id;
            var medidas = serviciosDisponibles[key].medidas;
            var capacidad = serviciosDisponibles[key].capacidad;
            var peso = serviciosDisponibles[key].peso;
            var descripcion = serviciosDisponibles[key].descripcion;
            var alt = 45;
            var adicional = "";
            var alt2 = "-95px";
            var alt3 = "15px";
            if (id == "F001") {
                alt = 60;
                adicional = "";
                alt2 = "-95px";
                alt3 = "7px";
            } else {
                alt = 45;
                adicional = ";margin-top: -7px;"
                alt2 = "-93px";
                alt3 = "15px";
            }
            if (id != "" && id != undefined && id != null) {
                html += '<div class="boxServicioDirecto" id="servicio-' + id + '" servicio="' + id + '" style="border: 2px solid #29BFF3; background: white; float: left; width: 135px;border-radius: 12px;margin-right: 10px; margin-bottom: 10px;cursor: pointer;height: 95px;" onclick="seleccionaServicioDirecto(\'' + id + '\')">';
                html += '<div style="text-align: center;padding: 5px;font-size: 17px;font-weight: 900;color: #29C1F0;margin-bottom:5px;">' + descripcion + '</div>';
                html += '<img class="imgBoxServicioDirecto" id="imgServicioDirecto-' + id + '" src="img/' + id + '.png?version=7955" height="' + alt + 'px;" style="display: block;margin-left: auto;margin-right: auto;' + adicional + '" />';
                html += '<div id="seleccionServicio_' + id + '" style="display:none;float: left;width: 100%;text-align: center;font-size: 12px;position: relative;top: ' + alt2 + ';background: #29C1F0;height: 100%;border-radius: 8px;color: white;">';
                html += '<div style="font-size: 17px;font-weight: 900;margin-top: ' + alt3 + ';">' + descripcion + '</div>';
                html += '<div style="margin-top:4px;" id="span_caracteristicas_servicio_directo_medidas_' + id + '">' + medidas + '</div><div style="vertical-align: 5px;padding: 5px;" id="span_caracteristicas_servicio_directo_peso_' + id + '">' + capacidad + '</div></div>';
                //html += '<div style="float: left; width: 100%;margin-bottom:10px;text-align: center; center;font-size: 12px;"></div>'
                html += '</div>';
                maxLargoServicios += parseInt(169);
                contador++;
            }

        }
        maxLargoServicios += parseInt(46);
        html += "</div>";
        $("#divServiciosDirecto ").html(html);
        if (contador <= 5) {
            $("#botonIzquierdaServiciosDirecto").css("opacity", "0");
            $("#botonDerechaServiciosDirecto").css("opacity", "0");
        }
        seleccionaServicioDirecto(servicioDirecto);
        cargarHorarioDisponible(xx);
    }

    function moverServicios(px) {
        var posActual = $("#padreDivserviciosDirecto").css("margin-left").split("px")[0];
        var posBotonIzq = $("#botonIzquierdaServiciosDirecto").css("left").split("px")[0];
        var posBotonDer = $("#botonDerechaServiciosDirecto").css("left").split("px")[0];

        if (px < 0) {
            if (posBotonIzq == undefined || posBotonIzq == "auto") {
                posBotonIzq = 0;
            }

            posBotonIzq = parseInt(posBotonIzq) + parseInt(px * (-1));
            posBotonDer = parseInt(posBotonDer) + parseInt(px * (-1));
            if (posBotonIzq < 0) {
                posBotonIzq = 0;
            }
            if (parseInt(Math.abs(posActual) + 716) < parseInt(maxLargoServicios)) {
                $("#botonDerechaServiciosDirecto").css("left", posBotonDer + "px");
                $("#padreDivserviciosDirecto").animate({
                    "margin-left": "+=" + px,
                }, 400, function() {
                    $("#botonIzquierdaServiciosDirecto").css("left", posBotonIzq + "px");


                });
            }
        } else {
            if (posBotonDer == undefined || posBotonDer == "auto") {
                posBotonDer = 0;
            }

            posBotonIzq = parseInt(posBotonIzq) - parseInt(px);
            posBotonDer = parseInt(posBotonDer) - parseInt(Math.abs(px));
            if (posBotonDer < 0) {
                posBotonDer = 0;
            }

            if (parseInt(Math.abs(posActual)) > 0) {
                $("#botonIzquierdaServiciosDirecto").css("left", posBotonIzq + "px");
                $("#padreDivserviciosDirecto").animate({
                    "margin-left": "+=" + parseInt(Math.abs(px)),
                }, 400, function() {
                    $("#botonDerechaServiciosDirecto").css("left", posBotonDer + "px");

                });
            }
        }
    }

    function seleccionaServicioDirecto(servicio) {
        if (servicio == -1) {
            servicio = Object.keys(serviciosDisponibles)[0];
        }
        var id = "seleccionServicio_" + servicio;
        $("div[id^=seleccionServicio_]").each(function() {
            $(this).hide();
        });
        $("#" + id).show();

        servicioDirecto = servicio;
    }

    function actualizarHoraRecogida() {
        var h = $("#nueva_recogida_horario1_desde1 option:selected").html();
        //var m = $("#nueva_recogida_horario1_desde2").val();
        datosRecogidaDirecto.hora = h;

    }

    function actualizarFrecuenciaRecogida() {
        var h = $("#nuevo_envio_directo_frecuencia option:selected").html();
        //var m = $("#nueva_recogida_horario1_desde2").val();
        datosRecogidaDirecto.frecuencia = h;
    }

    //Comprobaremos que todo los datos estan y ademas estan ok
    function compruebaDatosTodosDatosCorrectos() {
        var errores = "";
        var continuar = true;
        //Comprobamos que hay origen seleccionado
        if (nuevoDirectoOrigenId == "" || nuevoDirectoOrigenId == undefined) {
            errores = "Error relacionado con el origen. cod. 0X001\nSeleccione un origen de nuevo";
            continuar = false
        }

        if (nuevoDirectoOrigen == "" || nuevoDirectoOrigen == undefined) {
            errores = "Error relacionado con el origen. cod. 0X002\nSeleccione un origen de nuevo";
            continuar = false
        }

        if (nuevoDirectoCpOrigen == "" || nuevoDirectoCpOrigen == undefined) {
            errores = "Error relacionado con el origen. cod. 0X003\nSeleccione un origen de nuevo";
            continuar = false
        }

        if (nuevoDirectoPoblacionOrigen == "" || nuevoDirectoPoblacionOrigen == undefined) {
            errores = "Error relacionado con el origen. cod. 0X004\nSeleccione un origen de nuevo";
            continuar = false
        }

        if (nuevoDirectoDireccionOrigen == "" || nuevoDirectoDireccionOrigen == undefined) {
            errores = "Error relacionado con el origen. cod. 0X005\nSeleccione un origen de nuevo";
            continuar = false
        }

        if (nuevoDirectoPaisOrigen == "" || nuevoDirectoPaisOrigen == undefined) {
            errores = "Error relacionado con el origen. cod. 0X008\nSeleccione un origen de nuevo";
            continuar = false
        }

        //Si no hay errores sigo, sino ya no sigo.
        if (errores == "") {
            //Comprobamos que existen destinos, al menos uno
            var count = destinosDirecto.length;
            if (count <= 0) {
                errores = "Error relacionado con los destinos del directo. cod. 0X009\nSeleccione por lo menos un destino.";
                continuar = false;
            }

            for (var i = 0; i < count; i++) {
                if (destinosDirecto[i][16] <= 0) {
                    if (destinosDirecto[i][20].tipo == "todo") {
                        //nada
                    } else {
                        errores += "El destino en: " + destinosDirecto[i][1] + " no tiene indicado el numero de bultos.";
                        continuar = false;
                    }
                }
            }

            //Si no hay errores sigo, sino ya no sigo.
            if (errores == "") {
                //comprobamos la fecha, hora si es correcta, y periodicidad del directo.
                var fechaAmericana = datosRecogidaDirecto.fecha.split("/");
                var fechaAmericanaHoy = '<?php echo $fechaActual; ?>';
                fechaAmericanaHoy = fechaAmericanaHoy.split("/");
                var hora;
                $.ajax({
                    async: false,
                    url: 'preguntar_fecha_hora.php',
                    success: function(response) {
                        hora = response[3] + ":" + response[4];
                        console.log("dfdffd");
                    },
                    dataType: "json"
                });
                var d = new Date(fechaAmericana[2] + "-" + fechaAmericana[1] + "-" + fechaAmericana[0] + " " + datosRecogidaDirecto.hora.split("-")[0].trim());
                var hoy = new Date(fechaAmericanaHoy[2] + "-" + fechaAmericanaHoy[1] + "-" + fechaAmericanaHoy[0] + " " + hora);
                if (d.getTime() < hoy.getTime()) {
                    errores = "La fecha de recogida de la mercancía no puede ser inferior a hoy.\nAjuste la fecha - hora."
                }
                if (errores == "") {
                    verResumen();
                    setTimeout(function() {
                        pre_grabarNuevoDirecto();
                    }, 150);

                } else {
                    Swal.fire({
                        text: errores
                    });
                }
            } else {
                Swal.fire({
                    text: errores
                });
                //Llevamos a la parte de paradas del menu.    
            }

        } else {
            Swal.fire({
                text: errores
            });
            //Llevamos a la parte de origen del menu.
        }
    }

    var destinosExtra = 0;

    function mostrarVentanaPresuspuesto() {
        $("#sombra").show();
        $("#ventanaPresupuestoNew").show();
    }

    function verResumen() {
        destinosExtra = 0;
        //tenemos que saber si existe 'vuelta a origen' y calcular la distancia en kms y sumarla.
        var distanciaTotalConRetorno;
        var tiempoViaje;

        //            $("#divFormularioNuevoDirecto").animate({
        //                marginLeft: "-754px"
        //            }, 400);
        $("#resumenDireccionOrigen").html(nuevoDirectoOrigen + " | " + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + ", " + nuevoDirectoPoblacionOrigen);
        var html = "";
        var preHtml = "";
        var postHtml = "";

        //dibujamos el origen
        preHtml = "<div style='width: 100%; height: 40px;float: left;user-select:none;'>";
        //            preHtml += "<div style='position: relative;top: 150px;left: 186px;margin-top: -25px;'><img src='img/mapa.png' width='20px'></div>"
        //            preHtml += "<div style='width: 100%;float: left;'>";
        //            preHtml += "<img height='300px' width='367px' src='https://api.mapbox.com/styles/v1/mapbox/streets-v11/static/" + origenLongitud + "," + origenLatitud + ",15.58/300x200?access_token=MAPBOX_ACCESS_TOKEN'/>";
        //            preHtml += "</div>";
        //preHtml += "<div style='width: 367px; height: 60px;background-color: #f0f0f1;float: left;margin-top: -43px;'>";
        //preHtml += "<div style='float: left;font-size: 30px;font-weight: 900;padding: 10px;background: #2ABFF3;height: 5px;width: 5px;border-radius: 50%;margin-top: 5px;margin-left: 5px;margin-right: 5px;margin-bottom: 29px;'></div>";
        preHtml += "<div style='width: 100%; height: 45px;float: left;background-color: #29C1F0;'>";
        preHtml += "<div style='background-color: #f0f0f1; float: left;font-size: 17px;font-weight: 900;padding: 10px;width: 20%;height: 40px;'>Origen</div>";
        preHtml += "<div style='margin-left: 10px;margin-top: 5px;float: left;width: 70%;color: white'>" + nuevoDirectoOrigen + "</div>";
        preHtml += "<div style='margin-left: 10px;float: left;width: 70%;margin-top: 5px;color: white'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + ", " + nuevoDirectoPoblacionOrigen + "</div>";
        preHtml += "</div></div>";

        //pintamos los destinos
        for (var i = 0; i < destinosDirecto.length; i++) {
            var obj = JSON.parse(destinosDirecto[i][14]);
            html += "<div style='width: 100%; height: 40px;float: left;user-select:none;margin-top:10px'>";
            //                html += "<div style='position: relative;top: 150px;left: 186px;margin-top: -25px;'><img src='img/mapa.png' width='20px'></div>"
            //                html += "<div style='width: 100%;float: left;'>";
            //                html += "<img height='300px' width='367px' src='https://api.mapbox.com/styles/v1/mapbox/streets-v11/static/" + obj.lon + "," + obj.lat + ",15.58/300x200?access_token=MAPBOX_ACCESS_TOKEN'/>";
            //                html += "</div>";
            html += "<div style='width: 100%; height: 45px;background-color: #29C1F0;float: left;'>";
            html += "<div style='background-color: #f0f0f1; float: left;font-size: 17px;font-weight: 900;padding: 10px;width: 20%;height: 40px;'>Parada " + (i + 1) + "</div>";
            html += "<div style='margin-left: 10px;margin-top: 5px;float: left;width: 70%;color: white'>" + destinosDirecto[i][1] + "</div>";
            html += "<div style='margin-left: 10px;float: left;width: 70%;margin-top: 5px;color: white'>" + destinosDirecto[i][4] + ", " + destinosDirecto[i][2] + ", " + destinosDirecto[i][3] + "</div>";
            html += "</div></div>";
        }

        if (idaYvuelta == true) {
            //dibujamos la vuelta a origen, si procede
            postHtml = "<div style='width: 100%; height: 40px;float: left;user-select:none;margin-top: 10px'>";
            //                postHtml += "<div style='position: relative;top: 150px;left: 186px;margin-top: -25px;'><img src='img/mapa.png' width='20px'></div>"
            //                postHtml += "<div style='width: 100%;float: left;'>";
            //                postHtml += "<img height='300px' width='367px' src='https://api.mapbox.com/styles/v1/mapbox/streets-v11/static/" + origenLongitud + "," + origenLatitud + ",15.58/300x200?access_token=MAPBOX_ACCESS_TOKEN'/>";
            //                postHtml += "</div>";
            postHtml += "<div style='width: 100%; height: 45px;background-color: #29C1F0;float: left;'>";
            //postHtml += "<div style='float: left;font-size: 30px;font-weight: 900;padding: 10px;'>" + (destinosDirecto.length + 2) + "</div>";
            //postHtml += "<div style='float: left;font-size: 30px;font-weight: 900;padding: 10px;background: #2ABFF3;height: 5px;width: 5px;border-radius: 50%;margin-top: 5px;margin-left: 5px;margin-right: 5px;margin-bottom: 29px;'></div>";
            postHtml += "<div style='background-color: #f0f0f1; float: left;font-size: 17px;font-weight: 900;padding: 10px;width: 20%;height: 40px;'>Retorno</div>";
            postHtml += "<div style='margin-left: 10px;margin-top: 5px;float: left;width: 70%;color: white'>" + nuevoDirectoOrigen + "</div>";
            postHtml += "<div style='margin-left: 10px;float: left;width: 70%;margin-top: 5px;color: white'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + ", " + nuevoDirectoPoblacionOrigen + "</div>";
            postHtml += "</div></div>";
            destinosExtra = 1;
        }
        var sumasCodigo = preHtml + html + postHtml;
        $("#ventanaPresupuestoParadas").html(sumasCodigo);

        if (destinosDirecto.length <= 1 && idaYvuelta == false) {
            $("#divMapasResumenAtrasAlante").css("opacity", "0");
        } else {
            $("#divMapasResumenAtrasAlante").css("opacity", "1");
        }

        mostrarVentanaPresuspuesto();
        if (idaYvuelta == true) {
            var coord = JSON.parse(destinosDirecto[destinosDirecto.length - 1][14]);

            $.ajax({
                url: 'https://api.mapbox.com/directions/v5/mapbox/driving-traffic/' + coord.lon + ',' + coord.lat + ';' + origenLongitud + ',' + origenLatitud + '?geometries=geojson&access_token=MAPBOX_ACCESS_TOKEN',
                success: function(response) {
                    kmsRetorno = response.routes[0].distance / 1000;
                    distanciaTotalConRetorno = parseFloat(kmsRetorno) + parseFloat(distanciaTotal);
                    //$("#divResumenDatosKM").html(distanciaTotalConRetorno.toFixed(2) + " Km. (" + kmsRetorno.toFixed(2) + " km)");
                    $("#divResumenDatosKM").html(distanciaTotalConRetorno.toFixed(2) + " Km.");
                    tiempoViaje = response.routes[0].duration;
                    tiempoRetorno = response.routes[0].duration;
                    var temp = parseFloat(tiempoTotal) + parseFloat(tiempoViaje)
                    $("#divResumenDatosTIEMPO").html(secondsToHms(temp + (destinosDirecto.length * 5 * 60)));
                    var datos = {
                        "tarifa": "<?php echo $_SESSION["tarifa_directo"] ?>",
                        "kms": distanciaTotalConRetorno * 1000,
                        "paradas": destinosDirecto.length,
                        "tiempo": parseInt(tiempoTotal) + parseInt(tiempoViaje),
                        "servicio": servicioDirecto,
                        "latOrigen": origenLatitud,
                        "lonOrigen": origenLongitud,
                        "datosParadas": JSON.stringify(destinosDirecto),
                        "datosRecogidaDirecto": JSON.stringify(datosRecogidaDirecto),
                        "retorno": idaYvuelta,
                        "proveedor": nuevoDirectoProveedor,
                        "fuera_zona": origen_es_extraradio
                    }

                    $.ajax({
                        url: 'precio.php',
                        type: "GET",
                        data: datos,
                        success: function(response) {
                            foren_id = response.foren_id;
                            if (foren_id == "-1" || response.status == "KO") {
                                $("#divResumenDatosPRECIO").html("N/D €");
                                Swal.fire({
                                    text: "No existe precio para este servicio en su tarifa.\nConsulte con su gestora en Impackta."
                                });
                                nuevo_envio_scroll(0, true)
                                $('#divFormularioNuevoDirecto').css({
                                    "marginLeft": "0px"
                                })
                            } else {
                                if (response.total == 0) {
                                    $("#divResumenDatosPRECIO").html("N/D €");
                                    Swal.fire({
                                        text: "No existe precio para este servicio en su tarifa.\nConsulte con su gestora en Impackta."
                                    });
                                    nuevo_envio_scroll(0, true)
                                    $('#divFormularioNuevoDirecto').css({
                                        "marginLeft": "0px"
                                    })
                                } else {
                                    if (response.permiso_cliente_precio == "1") {
                                        if (response.permiso_servicio_precio == "1") {
                                            $("#divResumenDatosPRECIO").html(response.total.toFixed(2) + " €").attr("price", response.total.toFixed(2));
                                        } else {
                                            $("#divResumenDatosPRECIO").html("-- €").attr("price", response.total.toFixed(2));
                                            $("#divResumenDatosPRECIO").parent("div").hide();
                                        }
                                    } else {
                                        $("#divResumenDatosPRECIO").html("-- €").attr("price", response.total.toFixed(2));
                                        $("#divResumenDatosPRECIO").parent("div").hide();
                                    }
                                }
                            }
                        },
                        dataType: "JSON"
                    });
                },
                dataType: "json"
            });
        } else {
            distanciaTotalConRetorno = distanciaTotal
            $("#divResumenDatosKM").html(distanciaTotalConRetorno.toFixed(2) + " Km.");
            $("#divResumenDatosTIEMPO").html(secondsToHms(tiempoTotal + (destinosDirecto.length * 5 * 60)));
            tiempoViaje = 0;
            var datos = {
                "tarifa": "<?php echo $_SESSION["tarifa_directo"] ?>",
                "kms": distanciaTotalConRetorno * 1000,
                "paradas": destinosDirecto.length,
                "tiempo": parseInt(tiempoTotal) + parseInt(tiempoViaje),
                "servicio": servicioDirecto,
                "latOrigen": origenLatitud,
                "lonOrigen": origenLongitud,
                "datosParadas": JSON.stringify(destinosDirecto),
                "datosRecogidaDirecto": JSON.stringify(datosRecogidaDirecto),
                "retorno": idaYvuelta,
                "proveedor": nuevoDirectoProveedor,
                "fuera_zona": origen_es_extraradio,
                "solicitaAyudante": solicitaAyudante,
                "solicitaEmbalaje": solicitaEmbalaje,
                "solicitaPaletizacion": solicitaPaletizacion
            }

            $.ajax({
                //url: '<php echo 'http://' . $ipp . '/portugalFuera/apiMapbox/precio.php'; ?>',
                url: 'precio.php',
                type: "GET",
                data: datos,
                success: function(response) {
                    foren_id = response.foren_id;
                    if (foren_id == "-1") {
                        $("#divResumenDatosPRECIO").html("N/D €");
                        Swal.fire({
                            text: "No existe precio para este servicio en su tarifa.\nConsulte con su gestora en Impackta."
                        });
                        nuevo_envio_scroll(0, true)
                        $('#divFormularioNuevoDirecto').css({
                            "marginLeft": "0px"
                        })
                    } else {
                        if (response.total == 0) {
                            $("#divResumenDatosPRECIO").html("N/D €");
                            Swal.fire({
                                text: "No existe precio para este servicio en su tarifa.\nConsulte con su gestora en Impackta."
                            });
                            nuevo_envio_scroll(0, true)
                            $('#divFormularioNuevoDirecto').animate({
                                marginLeft: '0px'
                            }, 400);
                        } else {
                            if (response.permiso_cliente_precio == "1") {
                                if (response.permiso_servicio_precio == "1") {
                                    $("#divResumenDatosPRECIO").html(response.total.toFixed(2) + " €").attr("price", response.total.toFixed(2));
                                } else {
                                    $("#divResumenDatosPRECIO").html("-- €").attr("price", response.total.toFixed(2));
                                    $("#divResumenDatosPRECIO").parent("div").hide();
                                }
                            } else {
                                $("#divResumenDatosPRECIO").html("-- €").attr("price", response.total.toFixed(2));
                                $("#divResumenDatosPRECIO").parent("div").hide();
                            }
                        }
                    }
                },
                dataType: "JSON"
            });
        }
        html = "";
        $("#divResumenDatosPARADAS").html(destinosDirecto.length + 1 + destinosExtra);
        //$("#divResumenDatosPRECIO").html("N/D €");



    }

    function resumenAnterior() {
        var n = destinosDirecto.length + 1 + destinosExtra;
        if (contador > 1) {
            contador--;
            $("#divMapasResumen").animate({
                marginLeft: "+=387px"
            }, 400);
        }
    }

    function resumenSiguiente() {
        var n = destinosDirecto.length + 1 + destinosExtra;
        if ((contador + 1) < n) {
            contador++;
            $("#divMapasResumen").animate({
                marginLeft: "-=387px"
            }, 400);
        }
    }

    function grabarNuevoDirecto() {

        //grabamos el directo en la base de datos.
        //Recopilacion de datos:
        //1 Origen
        //2 Destinos
        //3 Servicio y fechas de busqueda
        //4 Datos del presupuesto y del viaje (totales)
        var errorOrigen = "";
        var excepcionOrigen = false;
        var origen = {};

        var errorDestino = "";

        var errorServicio = "";
        var continuar = true;
        //1 Origen
        if (nuevoDirectoCpOrigen == "") {
            errorOrigen += "El campo 'Codigo postal'\n";
        } else if (nuevoDirectoDireccionOrigen == "") {
            errorOrigen += "El campo 'Direccion'\n";
        } else if (nuevoDirectoOrigen == "") {
            errorOrigen += "El campo 'Remitente'\n";
        } else if (nuevoDirectoOrigenId == "") {
            errorOrigen = "Error interno al seleccionar el origen.\nPongase en contacto con su gestora Impackta.";
            excepcionOrigen = true;
        } else if (nuevoDirectoPaisOrigen == "") {
            errorOrigen += "El campo 'Pais'\n";
        } else if (nuevoDirectoPoblacionOrigen == "") {
            errorOrigen += "El campo 'Poblacion'\n";
        }

        if (errorOrigen != "") {
            if (excepcionOrigen == true) {
                Swal.fire({
                    text: errorOrigen
                });
            } else {
                errorOrigen = "Se detectaron los siguientes errores:\n" + errorOrigen;
                Swal.fire({
                    text: errorOrigen
                });
            }
            continuar = false;

        } else {
            origen.codigoPostal = nuevoDirectoCpOrigen;
            origen.direccion = nuevoDirectoDireccionOrigen;
            origen.remitente = nuevoDirectoOrigen;
            origen.codigo = nuevoDirectoOrigenId;
            origen.pais = nuevoDirectoPaisOrigen;
            origen.poblacion = nuevoDirectoPoblacionOrigen;
            origen.telefono = nuevoDirectoTelefonoOrigen;
            origen.email = nuevoDirectoEmailOrigen;
            origen.lat = origenLatitud;
            origen.lon = origenLongitud;
            origen.kmsRetorno = kmsRetorno;
            origen.tiempoRetorno = tiempoRetorno;

        }

        //2 Destinos
        if (continuar) {
            //si hay destinos
            if (destinosDirecto.length < 1) {
                errorDestino += "No existen destinos.\nSeleccione uno para poder continuar.";
                continuar = false
                Swal.fire({
                    text: errorDestino
                });
            }
        }

        if (continuar) {
            errorDestino = "";
            //si hay destinos y estan todos los datos necesarios para poder continuar.
            for (var i = 0; i < destinosDirecto.length; i++) {
                if (destinosDirecto[i][1] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Destinatario'\n";
                }
                if (destinosDirecto[i][2] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Codigo postal'\n";
                }
                if (destinosDirecto[i][3] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Poblacion'\n";
                }
                if (destinosDirecto[i][4] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Direccion'\n";
                }
                if (destinosDirecto[i][6] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Telefono (movil)'\n";
                }
                //if (destinosDirecto[i][7] == "") {
                //    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Email'\n";
                //}
                if (destinosDirecto[i][9] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Pais'\n";
                }
                if (destinosDirecto[i][12] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'IdDireccion'\n";
                }
                if (destinosDirecto[i][14] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informacion sobre las coordenadas.\n";
                }
                if (destinosDirecto[i][16] == "") {
                    errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'bultos'\n";
                }
                if (destinosDirecto[i][17] == "") {
                    //ES LA DESCRIPCION DE MERCANCIA, QUE SE SUPONE NO OBLIGATORIA.
                    //errorDestino += "La parada nº " + parseInt(i + 1) + " no tiene informado el campo: 'Destinatario'\n";
                }
            }

            if (errorDestino != "") {
                Swal.fire({
                    text: errorDestino
                });
                continuar = false
            }
        }

        //3 Servicio y fechas de busqueda
        if (continuar) {

            if (servicioDirecto == "") {
                errorServicio += "No ha seleccionado un servicio.\nPara continuar seleccione un servicio.";
            }

            if (errorServicio != "") {
                Swal.fire({
                    text: errorServicio
                });
                continuar = false
            }
        }

        if (continuar) {
            var hora;
            $.ajax({
                async: false,
                url: 'preguntar_fecha_hora.php',
                success: function(response) {
                    hora = response[3] + ":" + response[4];
                },
                dataType: "json"
            });
            var fechaAmericana = datosRecogidaDirecto.fecha.split("/");
            var fechaAmericanaHoy = '<?php echo $fechaActual; ?>';
            var d = new Date(fechaAmericana[2] + "-" + fechaAmericana[1] + "-" + fechaAmericana[0] + " " + datosRecogidaDirecto.hora.split("-")[0].trim());
            var hoy = new Date(fechaAmericanaHoy[2] + "-" + fechaAmericanaHoy[1] + "-" + fechaAmericanaHoy[0] + " " + hora);
            if (d.getTime() < hoy.getTime()) {
                errorServicio += "La fecha de recogida de la mercancía no puede ser inferior a hoy.\nAjuste la fecha - hora."
            }

            if (errorServicio != "") {
                Swal.fire({
                    text: errorServicio
                });
                continuar = false
            }
        }

        //4 Datos del presupuesto y del viaje (totales)
        if (continuar) {
            //No es necesario mirar ningun parametro. De momento...
        }

        //hacemos un paquete de datos.
        if (continuar) {
            //No es necesario mirar ningun parametro. De momento...
            //Actualizamos los datos de los km en las lineas.
            for (var x = 0; x < destinosDistancias; x++) {
                //km
                destinosDirecto[x][18] = destinosDistancias[x].distance
                //tiempo
                destinosDirecto[x][19] = destinosDistancias[x].duration
            }

            //hacemos un paquete para el resumen de datos
            var resumen = {};
            resumen.distancia = parseFloat(distanciaTotal + kmsRetorno);
            resumen.tiempo = parseFloat(tiempoTotal + tiempoRetorno);
            resumen.paradas = destinosDirecto.length;
            resumen.precio = $("#divResumenDatosPRECIO").attr("price").split("€")[0].trim();

            var datosDelDirecto = {
                "origen": origen,
                "destino": destinosDirecto,
                "recogida": datosRecogidaDirecto,
                "servicio": servicioDirecto,
                "resumen": resumen,
                "vuelta": idaYvuelta,
                "id_foren": foren_id,
                "id_proveedor": nuevoDirectoProveedor,
                "serviciosAdicionales": {
                    "paletizar": solicitaPaletizacion,
                    "embalar": solicitaEmbalaje,
                    "ayudante": solicitaAyudante
                },
                "mercanciaOrigen": arrayDeBultos
            };
            $.ajax({
                url: "grabar_nuevo_directo.php",
                data: datosDelDirecto,
                type: "POST",
                success: function(response) {
                    limpiar_formulario_nuevo_envio();
                    cargar_directos();
                    $("#ventanaPresupuestoNew").hide();
                    setTimeout(function() {
                        $("#cargando").hide();
                        $("#sombra").hide();
                    }, 1500);
                },
                dataType: "json"
            }).done(function(msg) {
                limpiar_formulario_nuevo_envio();
                cargar_directos();
            });
        }
    }

    function muestraDetalle(id) {
        var param = {
            "id": id
        };
        $.ajax({
            data: param,
            async: false,
            url: 'cargar_detalle_presupuesto.php',
            success: function(response) {
                var html = "<div style='width: 725px;float:left; height: 200px; overflow-y: auto'>";
                html += "<ul style='list-style: none;'>";
                html += "<li style='width:100%;float:left;font-weight: 900;'>";
                html += "<div style='width:25%;float:left;margin-bottom: 10px;'>Descripción</div><div style='width:25%;float:left;'>Precio / unidad</div><div style='width:25%;float:left;'>Unidades</div><div style='width:25%;float:left;'>Total</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Kilometros</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_km_unidades).toFixed(2) + " €/KM</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.unidades_km).toFixed(2) + " KM</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_km).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Paradas</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_parada_unidades).toFixed(2) + " €/Parada</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + response.unidades_parada + " Paradas</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_parada).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Tiempo</div><div style='width:25%;float:left;margin-bottom: 5px;'>";
                if (isNaN(parseFloat(response.precio_tiempo_unidades))) {
                    html += "0";
                } else {
                    html += parseFloat(response.precio_tiempo_unidades).toFixed(2);
                }
                html += " €/Min.</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + response.unidades_tiempo + " Min.</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_tiempo).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Zona 0</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_zona_0).toFixed(2) + " €/Zona</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + (response.cobrar_zona_0 ? "1" : "0") + "</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_zona_0).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Zona 1</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_zona_1).toFixed(2) + " €/Zona</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + (response.cobrar_zona_1 ? "1" : "0") + "</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_zona_1).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Zona Extraradio</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_zona_2).toFixed(2) + " €/Zona</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + (response.cobrar_zona_2 ? "1" : "0") + "</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_zona_2).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Alta demanda</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_alta_densidad).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + response.cobrar_alta_densidad + "</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_alta_densidad).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Descuento</div><div style='width:25%;float:left;margin-bottom: 5px;'>-" + parseFloat(response.precio_descuento).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + response.aplica_descuento + "</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>-" + parseFloat(response.precio_descuento).toFixed(2) + " €</div>";
                html += "</li>";

                //IGDI-113(directos)
                //restamos una parada, por que origen no es parada para el ayudante.
                var precioTotalAyudante = parseFloat(parseFloat(response.precio_ayudante) + parseFloat(response.precio_auxiliar_ayudante * (response.unidades_parada - 1))).toFixed(2)
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Ayudante</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + precioTotalAyudante + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + precioTotalAyudante + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Paletizar</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_paletizar).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_paletizar).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Despaletizar</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_despaletizar).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_despaletizar).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Embalaje</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_embalar).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_embalar).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Desembalaje</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_desembalar).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_desembalar).toFixed(2) + " €</div>";
                html += "</li>";


                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Seguro valor porte</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_seguro_valor).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_seguro_valor).toFixed(2) + " €</div>";
                html += "</li>";
                html += "<li>";
                html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Carburante</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_carburante).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_carburante).toFixed(2) + " €</div>";
                html += "</li>";

                if (parseInt(response.precio_minimo_aplicado) == 0) {

                } else {
                    html += "<li>";
                    html += "<div style='width:25%;float:left;margin-bottom: 5px;'>Precio minimo directo</div><div style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_minimo_aplicado).toFixed(2) + " €</div><div style='width:25%;float:left;margin-bottom: 5px;'>1</div><div class='total_presu' style='width:25%;float:left;margin-bottom: 5px;'>" + parseFloat(response.precio_minimo_aplicado).toFixed(2) + " €</div>";
                    html += "</li>";
                }

                if (parseInt(response.precio_minimo_aplicado) == 0) {
                    html += "<li>";
                    html += "<div style='width:25%;float:left;margin-top: 10px;font-weight:900'>Total</div><div style='width:25%;float:left;margin-top: 10px'></div><div class='total_presu' style='width:25%;float:left;margin-top: 10px'></div><div style='width:25%;float:left;margin-top: 10px;font-weight:900'>" + parseFloat(parseFloat(response.precio_km) + parseFloat(response.precio_parada) + parseFloat(response.precio_tiempo) + parseFloat(response.precio_zona_0) + parseFloat(response.precio_zona_1) + parseFloat(response.precio_zona_2) + parseFloat(response.precio_alta_densidad) - parseFloat(response.precio_descuento) + parseFloat(response.precio_carburante) + parseFloat(response.precio_seguro_valor) + parseFloat(precioTotalAyudante) + parseFloat(response.precio_paletizar) + parseFloat(response.precio_despaletizar) + parseFloat(response.precio_embalar) + parseFloat(response.precio_desembalar)).toFixed(2) + " €</div>";
                    html += "</li>";
                } else {
                    html += "<li>";
                    html += "<div style='width:25%;float:left;margin-top: 10px;font-weight:900'>Total</div><div style='width:25%;float:left;margin-top: 10px'></div><div class='total_presu' style='width:25%;float:left;margin-top: 10px'></div><div style='width:25%;float:left;margin-top: 10px;font-weight:900'>" + parseFloat(parseFloat(response.precio_minimo_aplicado) + parseFloat(response.precio_carburante) + parseFloat(response.precio_seguro_valor)).toFixed(2) + " €</div>";
                    html += "</li>";
                }

                html += "</ul>";
                html += "</div>";


                //$("#ventanaPresupuesto_detalle").html(html);
                $("#ventanaPresupuesto_detalleNew").html(html);

                $(".total_presu").each(function(index, el) {
                    if ($(this).html() == "0.00 €" || $(this).html() == "-0.00 €") {
                        $(this).parent("li").hide();
                    }
                });
                //                    $("#ventanaPresupuesto").show();
                //                    $("#sombra").show();
            },
            dataType: "json"
        });
    }

    var albaranOld = 0

    function mostrar_menu_directo(id, top, left, idRuta, textoInt, cp) {

        if (id != albaranOld) {
            var html = '';
            html = html + '<div class="arriba-derecha" id="menu_individual_albaran_opciones" style="float:left; width:100%; background:#FFF">';
            html = html + '<div onclick="modificarParadas(\'' + id + '\')" id="menu_individual_albaran_movilidad"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/editar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Editar directo</div></div>';
            html = html + '<div onclick="borrar_directo(\'' + id + '\')" id="menu_individual_albaran_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar directo</div></div>';
            html = html + '<div onclick="window.open(\'etiquetaDirecto.php?id=' + id + '\');" id="menu_individual_albaran_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Imprimir etiqueta</div></div>';
            html = html + '<div onclick="abrir_ventana_seguimiento_directo(\'' + id + '\')" id="menu_individual_albaran_seguimiento_directo"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 11px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';
            html = html + '<div onclick="abrir_ventana_movilidad(\'' + id + '\')" id="menu_individual_albaran_movilidad_m"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/movilidad.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Movilidad</div></div>';
            html = html + '</div>';

            top = top + 15;
            left = left - 165;

            document.getElementById('menu_individual_albaran').innerHTML = html;
            document.getElementById('menu_individual_albaran').style.top = top + "px";
            document.getElementById('menu_individual_albaran').style.left = left + "px";

            //$('#menu_individual_albaran').fadeOut();
            $('#menu_individual_albaran').fadeIn();
            albaranOld = id;
        } else {
            $('#menu_individual_albaran').fadeOut();
            albaranOld = 0;
            document.getElementById('portapapeles').value = "";
        }
        if (tipoDirecto == 'FIJO') {

        } else {
            $.ajax({
                url: "comprobar_edicion_directo.php",
                data: {
                    "directo": id
                },
                type: "POST",
                success: function(response) {
                    if (response.anulado == "0") {
                        if (response.estado == "100" || response.estado == "0") {
                            if (response.update == "1") {
                                $("#menu_individual_albaran_movilidad").css("color", "white");
                                $("#menu_individual_albaran_movilidad").attr("onclick", "modificarParadas(" + response.id + ")");
                            } else {
                                $("#menu_individual_albaran_movilidad").css("color", "silver");
                                $("#menu_individual_albaran_movilidad").attr("onclick", "");
                            }
                        } else if (response.estado == "90" || response.estado == "D3") {
                            $("#menu_individual_albaran_movilidad").css("color", "silver");
                            $("#menu_individual_albaran_movilidad").attr("onclick", "");

                            $("#menu_individual_albaran_eliminar").css("color", "silver");
                            $("#menu_individual_albaran_eliminar").attr("onclick", "");

                            $("#menu_individual_albaran_etiqueta").css("color", "silver");
                            $("#menu_individual_albaran_etiqueta").attr("onclick", "");
                        } else {
                            $("#menu_individual_albaran_movilidad").css("color", "silver");
                            $("#menu_individual_albaran_movilidad").attr("onclick", "");
                        }
                    } else {
                        //esta anulado
                        $("#menu_individual_albaran_movilidad").css("color", "silver");
                        $("#menu_individual_albaran_movilidad").attr("onclick", "");

                        $("#menu_individual_albaran_eliminar").css("color", "silver");
                        $("#menu_individual_albaran_eliminar").attr("onclick", "");

                        $("#menu_individual_albaran_etiqueta").css("color", "silver");
                        $("#menu_individual_albaran_etiqueta").attr("onclick", "");

                        $("#menu_individual_albaran_seguimiento_directo").css("color", "silver");
                        $("#menu_individual_albaran_seguimiento_directo").attr("onclick", "");

                        $("#menu_individual_albaran_movilidad_m").css("color", "silver");
                        $("#menu_individual_albaran_movilidad_m").attr("onclick", "");
                    }
                },
                dataType: "json"
            })
        }

    }

    function abrir_ventana_seguimiento_directo(id) {
        //muestro la sombra
        $('#sombra').fadeIn(100);
        $("#ventana_seguimiento_directo").show();
        var datos = {
            "id": id
        };
        //cojo todos los datos que necesite.
        $.ajax({
            data: datos,
            type: "POST",
            url: 'cargar_datos_seguimiento_directo.php',
            success: function(response) {
                $("#estadoGeneralDirecto").html(response[0].estado).css({
                    "color": "white",
                    "background-color": response[0].color
                });



                var km = parseFloat(response[0].totalKMS);
                if (isNaN(km)) {
                    km = 0;
                }
                $("#ventana_seguimiento_directoDistancia").html(km.toFixed(2) + " Km");
                $("#ventana_seguimiento_directoDuracion").html(secondsToHms(response[0].totalTiempo));
                $("#ventana_seguimiento_directoParadas").html(response[1].length + 1);
                $("#ventana_seguimiento_directoServicio").html(response[0].idservicio);
                var bult = 0;
                var html = "";
                for (var i = 0; i < response[1].length; i++) {
                    bult += parseInt(response[1][i].bultos);
                    html += "<div style='float: left; width: 100%; margin-top: 15px;'>";
                    html += "   <div style='float: left; width: calc(80% - 57px); margin-left: 40px;'>";

                    html += "       <div style='float: left; width: 100%;margin-left: -40px;'>";
                    html += "           <span style='color: #29C1F0; font-size: 16px;font-weight: 900'>" + parseInt(i + 1) + ".</span><span>" + response[1][i].destinatario + "</span>";
                    html += "       </div>";

                    html += "       <div style='float: left; width: 100%'>";
                    html += "           <span style='font-weight: 900'>Dirección: </span><span>" + response[1][i].direccion + ", " + response[1][i].codigopostal + ", " + response[1][i].poblacion + "</span>";
                    html += "       </div>";

                    html += "       <div style='float: left; width: 100%'>";
                    if (response[1][i].estado == "INCIDENCIA") {
                        html += "       <span style='font-weight: 900'>Incidencia: </span><span>" + response[1][i].incidencia + ", " + response[1][i].textolibre + "</span>";
                    }
                    if (response[1][i].estado == "FINALIZADO") {
                        var f = response[1][i].fecha;
                        f = f.split(" ");
                        var fecha = f[0];
                        fecha = fecha.split("-")[2] + "/" + fecha.split("-")[1] + "/" + fecha.split("-")[0] + " " + f[1];
                        html += "       <span style='font-weight: 900'>Entregado: </span><span>" + fecha + "</span>";
                    }

                    var fechaEspTemp = response[1][i].fecha.split(" ")[0];
                    var fechaEsp = fechaEspTemp.split("-")[2] + "/" + fechaEspTemp.split("-")[1] + "/" + fechaEspTemp.split("-")[0];
                    fechaEsp = fechaEsp + " " + response[1][i].fecha.split(" ")[1];
                    html += "       </div>";
                    if (response[1][i].paquetes == null) {
                        response[1][i].paquetes = 0;
                    }
                    if (response[1][i].palets == null) {
                        response[1][i].palets = 0;
                    }
                    html += "       <div style='float: left; width: 100%'>";
                    html += "           <span style='font-weight: 900'>Paquetes: </span><span>" + response[1][i].paquetes + "</span><span style='font-weight: 900'>&nbsp;&nbsp;&nbsp; Palets: </span><span>" + response[1][i].palets + "</span>";
                    html += "       </div>";
                    html += "   </div>";
                    html += "   <div style='float: left; width: 10%;margin-top: 15px;'>";
                    html += "       <div style='height: 25px;width: 125px;float: left;margin-right: 25px;font-weight: 900;padding-top: 8px;text-align: center;margin-top: -7px;user-select: none; background-color: transparent; color: " + response[1][i].color + "; border: 1px solid " + response[1][i].color + "'>" + response[1][i].estado + "</div>"
                    html += "       <div style='font-size: 11px;text-align: center;width: 127px;'>" + fechaEsp + "</div>"
                    html += "   </div>";
                    html += "   <div><img src='img/ubicacion2.png' style='width: 18px;float: right;margin-right: 162px;margin-top: -40px;cursor: help' onclick='abreMapaDireccion(" + response[1][i].latitud + ", " + response[1][i].longitud + ", " + id + ")'></div>";
                    html += "</div>";
                }

                var fechaEspTemp = response[2][0].fecha.split(" ")[0];
                var fechaEsp = fechaEspTemp.split("-")[2] + "/" + fechaEspTemp.split("-")[1] + "/" + fechaEspTemp.split("-")[0];
                fechaEsp = fechaEsp + " " + response[2][0].fecha.split(" ")[1];
                var xhtml = "";
                xhtml = "   <div style='float: right; width: 0%;margin-top: -10px; margin-right: 17px;'>";
                xhtml += "       <div style='height: 25px;width: 125px;float: left;margin-right: 25px;font-weight: 900;padding-top: 8px;text-align: center;margin-top: -7px;user-select: none; background-color: transparent; color: " + response[2][0].color + "; border: 1px solid " + response[2][0].color + "'>" + response[2][0].estado + "</div>"
                xhtml += "       <div style='font-size: 11px;text-align: center;width: 127px;'>" + fechaEsp + "</div>"
                xhtml += "   <div><img src='img/ubicacion2.png' style='width: 18px;float: right;margin-right: 5px;margin-top: -40px;cursor: help' onclick='abreMapaDireccion(" + response[2][0].latitud + "," + response[2][0].longitud + ", " + id + ")'></div>";
                xhtml += "   </div>";

                $("#ventana_seguimiento_directoBultos").html(response[5]);
                $("#ventana_seguimiento_directoBultosP").html(response[6]);

                $("#ventana_seguimiento_directoDireccionOrigen").html("<div style='width: 90%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;'>" + response[0].remitente + " | " + response[0].direccion + ", " + response[0].codigopostal + ", " + response[0].poblacion + "</div>" + xhtml);
                var money = parseFloat(response[0].precio);
                if (response[3] == "1") {
                    if (response[4] == "1") {
                        $("#ventana_seguimiento_directoPrecio").html(money.toFixed(2) + " €");
                    } else {
                        $("#ventana_seguimiento_directoPrecio").html("-- €");
                    }
                } else {
                    $("#ventana_seguimiento_directoPrecio").html("-- €");
                }
                $("#ventana_seguimiento_directoParadasDetalle").html(html);
                if (tipoDirecto == "FIJO") {
                    $("#ventana_seguimiento_directoPrecio").css("opacity", "0").children("div").hide();
                } else {
                    $("#ventana_seguimiento_directoPrecio").css("opacity", "1");
                }
                $("#boton_ventana_seguimiento_directoModificarParadas").attr("onclick", "modificarParadas(" + id + ")")
            },
            dataType: "json"
        });
    }

    var mapaMovilidad;
    var arrayMarkers = [];
    var markerChofer = "";
    var arrayResponse;
    var arrayAuxResponse;
    var indexY = 0;
    var currentY = 0;

    function abrir_ventana_movilidad(id) {
        $("#sombra").show();
        $('#cargando').show();
        $("#divMensajeroAsignadoDirecto").show();
        var data = {
            "id": id
        };
        //cargamos datos para ver la info del repartidor asignado.
        $.ajax({
            url: "carga_datos_chofer.php",
            data: data,
            type: "POST",
            success: function(response) {


                var htmlSpecial = "";
                //URL URL URL 
                htmlSpecial += '<div style="width: 100%;font-weight: 900;text-align: center;margin-top: 10px;">Mensajero asignado</div><div style="width: 40%;border-radius: 50%;height: 100%;float: left;">';
                htmlSpecial += '<div style="padding-top: 5px;padding-left: 10px;">';
                //htmlSpecial += `#${response.id}`;
                htmlSpecial += '#' + response.id;
                htmlSpecial += '</div>';
                htmlSpecial += '<img style="width: 80px;height: 80px;object-fit: cover;border-radius: 50%;margin-top: 0px;margin-left: 15px;" src="' + response.url + '"></div>';
                var nombre = response.nombre.toLowerCase();
                htmlSpecial += '<div style="width: 60%;float: left;margin-top: 20px;">' + capitalize(nombre) + '<p><div style="width: 25px;height: 25px;float: left;margin-right: 5px;"><img src="img/telefono_m.png" height="20px"></div>' + response.telefono + '</p><div id="localizadorMensajero" style="float: right;cursor:help;width: 100%" onclick="moverMapaCentroMensajero(' + response.id + ')"><img style="float: right; margin-right: 20px;" src="img/ubicacion2.png"></div></div>';
                $("#divMensajeroAsignadoDirecto").html(htmlSpecial);
                setTimeout(function() {
                    $(".mapboxgl-ctrl-bottom-left").css({
                        "margin-bottom": "5px",
                        "margin-left": "5px"
                    }).html("<img height='15px' src='img/logo.png'/>");
                    $(".mapboxgl-ctrl-bottom-right").html("");

                }, 400)
            },
            dataType: "json"
        });


        var markerOrigenDirecto;
        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
        mapaMovilidad = new mapboxgl.Map({
            container: 'mapaMovilidad',
            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b?optimize=true',
            center: [-3, 40],
            zoom: 4,
            minZoom: 4,
            interactive: true
        });
        mapaMovilidad.on('load', function() {

            var viewRoute = document.getElementById('verRutaDiv');

            mapaMovilidad.addSource('route', {
                type: 'geojson',
                data: nothing
            });

            mapaMovilidad.addLayer({
                id: 'routeline-active',
                type: 'line',
                source: 'route',
                layout: {
                    'line-join': 'round',
                    'line-cap': 'round'
                },
                paint: {
                    'line-color': 'silver',
                    'line-width': [
                        "interpolate",
                        ["linear"],
                        ["zoom"],
                        12, 3,
                        22, 12
                    ]
                }
            }, 'waterway-label');

            mapaMovilidad.addLayer({
                id: 'routearrows',
                type: 'symbol',
                source: 'route',
                layout: {
                    'symbol-placement': 'line',
                    'text-field': '▶',
                    'text-size': [
                        "interpolate",
                        ["linear"],
                        ["zoom"],
                        12, 24,
                        22, 60
                    ],
                    'symbol-spacing': [
                        "interpolate",
                        ["linear"],
                        ["zoom"],
                        12, 30,
                        22, 160
                    ],
                    'text-keep-upright': false
                },
                paint: {
                    'text-color': '#3887be',
                    'text-halo-color': 'hsl(55, 41%, 96%)',
                    'text-halo-width': 3
                }
            }, 'waterway-label');

            var datosDelDirecto = {
                "id": id
            };


            $.ajax({
                url: "cargar_datos_seguimiento_directo.php",
                data: datosDelDirecto,
                type: "POST",
                success: function(response) {
                    //console.log(response);
                    $("#ventana_movilidad_directo").show();
                    mapaMovilidad.resize();
                    //markerOrigenDirecto.setLngLat([response[2][0].longitud, response[2][0].latitud])
                    mapaMovilidad.flyTo({
                        center: [response[2][0].longitud, response[2][0].latitud],
                        zoom: 14,
                        bearing: 0,
                        speed: 1.5, // make the flying slow
                        curve: 1.5, // change the speed at which it zooms out
                        easing: function(t) {
                            return t;
                        }
                    });
                    var html = "";
                    html = "<div style='float: left; width: 470px; margin-top: 15px;'>";
                    html += "   <div style='float: left; width:100%;'>";
                    html += "       <div style='float: left; width: 100%;'>";
                    html += "           <span style='color: #29C1F0; font-size: 16px;font-weight: 900;float: left;margin-top: -2px;'>Origen &nbsp;&nbsp;</span><span style='float: left;'>" + response[2][0].destinatario + "</span>";
                    html += "           <div style='float: right; margin-left: 20px;'>";
                    html += "               <div style='height: 25px;width: 125px;float: right;margin-right: 25px;font-weight: 900;padding-top: 8px;text-align: center;margin-top: -7px;user-select: none; background-color: transparent; color: " + response[2][0].color + "; border: 1px solid " + response[2][0].color + "'>" + response[2][0].estado + "</div>"
                    html += "           </div>";
                    html += "       </div>";
                    html += "       <div style='float: left; width: 100%'>";
                    html += "           <span style='font-weight: 900'>Dirección: </span><span>" + response[2][0].direccion + ", " + response[2][0].codigopostal + ", " + response[2][0].poblacion + "</span>";
                    html += "       </div>";
                    html += "       <div style='float: left; width: 100%'>";
                    if (response[2][0].estado == "INCIDENCIA") {
                        html += "       <span style='font-weight: 900'>Incidencia: </span><span>" + response[2][0].incidencia + ", " + response[2][0].textolibre + "</span>";
                    }
                    if (response[2][0].estado == "FINALIZADO") {
                        var f = response[2][0].fecha;
                        f = f.split(" ");
                        var fecha = f[0];
                        fecha = fecha.split("-")[2] + "/" + fecha.split("-")[1] + "/" + fecha.split("-")[0] + " " + f[1];
                        html += "       <span style='font-weight: 900'>Finalizado: </span><span>" + fecha + "</span>";
                    }
                    html += "       </div>";
                    html += "       <div style='float: left; width: 100%'>";
                    html += "           <span style='font-weight: 900'>Bultos: </span><span>" + response[2][0].bultos + "</span>";
                    html += "       </div>";
                    if (response[2][0].estado == "FINALIZADO") {
                        html += "               <div style='margin-right: 25px;cursor:pointer;background-color: #29C1F0;height: 20px;width: 70px;float: right;color: white;border-radius: 13px;padding: 5px;margin-top: -5px;' onclick=\"window.open('http://area.impackta.com/POD_directos/pod.php?idParada=" + response[2][0].id + "&idDirecto=" + response[0].id + "');\"><img src='img/pod.png'><div style='float: right;margin-top: 2px;'>Ver POD</div></div>";
                    }
                    html += "   </div>";

                    html += "</div>";

                    var popup = new mapboxgl.Popup({
                        offset: 25
                    }).setHTML(html);
                    var el = document.createElement('div');
                    el.className = 'markerDO';
                    $(el).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");
                    var marker = new mapboxgl.Marker(el)
                        .setLngLat([response[2][0].longitud, response[2][0].latitud])
                        .setPopup(popup)
                        .addTo(mapaMovilidad);

                    arrayMarkers.push(marker);

                    for (var i = 0; i < response[1].length; i++) {
                        html = "<div style='float: left; width: 470px; margin-top: 15px;'>";
                        html += "   <div style='float: left; width:100%;'>";
                        html += "       <div style='float: left; width: 100%;'>";
                        html += "           <span style='color: #29C1F0; font-size: 16px;font-weight: 900;float: left;'>" + parseInt(i + 1) + ".</span><span style='float: left;'>" + response[1][i].destinatario + "</span>";
                        html += "           <div style='float: right; margin-left: 20px;'>";
                        if (response[1][i].estado == "FINALIZADO") {
                            $("#localizadorMensajero").hide();
                        } else {
                            $("#localizadorMensajero").show();
                        }
                        html += "               <div style='height: 25px;width: 125px;float: right;margin-right: 25px;font-weight: 900;padding-top: 8px;text-align: center;margin-top: -7px;user-select: none; background-color: transparent; color: " + response[1][i].color + "; border: 1px solid " + response[1][i].color + "'>" + response[1][i].estado + "</div>"
                        html += "           </div>";
                        html += "       </div>";
                        html += "       <div style='float: left; width: 100%'>";
                        html += "           <span style='font-weight: 900'>Dirección: </span><span>" + response[1][i].direccion + ", " + response[1][i].codigopostal + ", " + response[1][i].poblacion + "</span>";
                        html += "       </div>";
                        html += "       <div style='float: left; width: 100%'>";
                        if (response[1][i].estado == "INCIDENCIA") {
                            html += "       <span style='font-weight: 900'>Incidencia: </span><span>" + response[1][i].incidencia + ", " + response[1][i].textolibre + "</span>";
                        }
                        if (response[1][i].estado == "FINALIZADO") {
                            var f = response[1][i].fecha;
                            f = f.split(" ");
                            var fecha = f[0];
                            fecha = fecha.split("-")[2] + "/" + fecha.split("-")[1] + "/" + fecha.split("-")[0] + " " + f[1];
                            html += "       <span style='font-weight: 900'>Finalizado: </span><span>" + fecha + "</span>";
                        }
                        html += "       </div>";
                        html += "       <div style='float: left; width: 100%'>";
                        html += "           <span style='font-weight: 900'>Bultos: </span><span>" + response[1][i].bultos + "</span>";
                        html += "       </div>";
                        if (response[2][0].estado == "FINALIZADO") {
                            html += "               <div style='margin-right: 25px;cursor:pointer;background-color: #29C1F0;height: 20px;width: 70px;float: right;color: white;border-radius: 13px;padding: 5px;margin-top: -5px;' onclick=\"window.open('http://area.impackta.com/POD_directos/pod.php?idParada=" + response[1][i].id + "&idDirecto=" + response[0].id + "');\"><img src='img/pod.png'><div style='float: right;margin-top: 2px;'>Ver POD</div></div>";
                        }
                        html += "   </div>";

                        html += "</div>";

                        var popup = new mapboxgl.Popup({
                            offset: 25
                        }).setHTML(html);
                        var el = document.createElement('div');
                        el.className = 'markerD';
                        $(el).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -30px;text-align: center;border-radius: 50%;background-color: #29C1F0;width: 20px;margin-left: 5px;'>" + parseInt(i + 1) + "</div>");
                        var marker = new mapboxgl.Marker(el)
                            .setLngLat([response[1][i].longitud, response[1][i].latitud])
                            .setPopup(popup)
                            .addTo(mapaMovilidad);

                        arrayMarkers.push(marker);
                    }

                    //Cargamos la posicion de chofer
                    $.ajax({
                        url: "carga_posicion_chofer.php",
                        data: datosDelDirecto,
                        type: "POST",
                        success: function(response) {
                            $(".chofer").remove();
                            var el = document.createElement('div');
                            el.className = 'chofer';
                            var marker = new mapboxgl.Marker(el)
                                .setLngLat([response.longitud, response.latitud])
                                .addTo(mapaMovilidad);
                            markerChofer = marker;
                            // var newCoor = [];
                            arrayResponse = response.geometry;
                            arrayAuxResponse = response.geometry;

                            var routeGeoJSON = turf.featureCollection([turf.feature(response.geometry)]);
                            if (!response.geometry) {
                                routeGeoJSON = nothing;
                            } else {
                                mapaMovilidad.getSource('route')
                                    .setData(routeGeoJSON);
                            }
                            cargaRutaChofer();

                        },
                        dataType: "json"
                    });

                    $('#cargando').hide();
                    $('#sombra').show();

                },
                dataType: "json"
            });
        });
    }

    var coordRaw = [];
    var maxrequest = 0;

    function cargaRutaChofer() {
        var arrayDeCoordenadas = [];
        for (var y = 0; y < maxrequest; y++) {
            var temp = arrayResponse.coordinates.splice(y * 2, 2);
            $.ajax({
                async: false,
                url: "https://api.mapbox.com/matching/v5/mapbox/driving/" + temp.join(";") + "?geometries=geojson&radiuses=25;25&access_token=MAPBOX_ACCESS_TOKEN",
                success: function(response) {
                    var temp = response.matchings[0].geometry.coordinates;
                    arrayDeCoordenadas = arrayDeCoordenadas.concat(temp);
                    var objeto = {
                        coordinates: arrayDeCoordenadas,
                        type: "LineString"
                    }
                    var routeGeoJSON = turf.featureCollection([turf.feature(objeto)]);
                    mapaMovilidad.getSource('route')
                        .setData(routeGeoJSON);
                },
                dataType: "json"
            });
        }
    }

    function borrar_directo(id) {
        if (confirm("Seguro que desea eliminar el directo seleccionado?")) {
            var datos = {
                "id": id
            };
            //aqui lanzamos una comprobacion, para saber si tiene cargo o no elimiar el directo, cuando lo sepamos, avisamos al cliente para que confirme el cargo.
            $.ajax({
                url: "comprobar_eliminar_directo.php",
                data: datos,
                type: "POST",
                success: function(response) {
                    if (response[0] == "fijo") {
                        $.ajax({
                            url: "eliminar_directo_fijo.php",
                            data: datos,
                            type: "POST",
                            success: function(response) {
                                cargar_directos();
                                var tt = diaClickado.split("-");
                                compruebaSiHayServicio(tt[2], tt[1], tt[0]);
                                muestraCalendario();
                            },
                            dataType: "json"
                        });
                    } else {
                        if (response.CODE != "1") {
                            var estadoActual = response.CODE;
                            var price = parseFloat(response.PRICE);
                            if (confirm("Para completar esta accion, se aplicara un cargo de " + price.toFixed(2) + "€.\nDesea continuar?")) {
                                datos.confirm = true;
                                guardaRegistroClienteAceptaCargo(id, response.CODE, response.PRICE);
                                $.ajax({
                                    url: "eliminar_directo.php",
                                    data: datos,
                                    type: "POST",
                                    success: function(response) {
                                        if (response.status == "OK") {
                                            //ponemos el estado a FINALIZADO
                                            if (estadoActual == "-100") {
                                                $.ajax({
                                                    url: "finaliza_directo.php",
                                                    data: datos,
                                                    type: "POST",
                                                    success: function(response) {
                                                        console.log("Directo y paradas finalizado");
                                                    },
                                                    dataType: "json"
                                                });
                                            } else {
                                                $.ajax({
                                                    url: "anular_directo.php",
                                                    data: datos,
                                                    type: "POST",
                                                    success: function(response) {
                                                        console.log("Directo y paradas anulados");
                                                    },
                                                    dataType: "json"
                                                });
                                            }
                                            Swal.fire({
                                                text: "Directo borrado con éxito."
                                            });
                                            cargar_directos();
                                        } else {
                                            Swal.fire({
                                                text: response.error
                                            });
                                        }
                                    },
                                    dataType: "json"
                                });
                            }
                        } else {
                            $.ajax({
                                url: "eliminar_directo.php",
                                data: datos,
                                type: "POST",
                                success: function(response) {
                                    if (response.status == "OK") {
                                        Swal.fire({
                                            text: "Directo borrado con éxito."
                                        });
                                        cargar_directos();
                                    } else {
                                        Swal.fire({
                                            text: response.error
                                        });
                                    }
                                },
                                dataType: "json"
                            });
                        }
                    }
                },
                dataType: "json"
            });
        }
    }

    function mostrar_menu_directolinea(id, top, left, idRuta, textoInt, cp) {
        if (id != albaranOld) {
            var html = '';
            html = html + '<div class="arriba-derecha" id="menu_individual_albaran_opciones2" style="float:left; width:100%; background:#FFF">';
            html = html + '<div onclick="editarParadaDirecto(\'' + id + '\', false)" id="abrir_ventana_editar_lineadirecto"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 11px; width:30px; text-align:center"><img src="img/editar.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Editar parada</div></div>';
            html = html + '<div onclick="eliminarParadaDirecto(\'' + id + '\')" id="borrar_lineadirecto" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar parada</div></div>';
            html = html + '<div onclick="window.open(\'etiquetaLineaDirecto.php?id=' + id + '\');" id="menu_individual_imprimir_linea_directo"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Imprimir etiqueta</div></div>';
            html = html + '<div onclick="window.open(\'http://area.impackta.com/POD_directos/pod.php?idParada=' + id + '/&idDirecto=' + id + ');" id="menu_individual_ver_POD"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/pod.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Ver POD</div></div>';
            html = html + '</div>';

            top = top + 15;
            left = left - 165;

            document.getElementById('menu_individual_albaran').innerHTML = html;
            document.getElementById('menu_individual_albaran').style.top = top + "px";
            document.getElementById('menu_individual_albaran').style.left = left + "px";

            $('#menu_individual_albaran').fadeOut(0);
            $('#menu_individual_albaran').fadeIn();
            albaranOld = id;
        } else {
            $('#menu_individual_albaran').fadeOut();
            albaranOld = 0;
            document.getElementById('portapapeles').value = "";
        }

        $.ajax({
            url: "comprobar_edicion_directolinea.php",
            data: {
                "directo": id
            },
            type: "POST",
            success: function(response) {
                if (response.estado == "100" && response.update == "1") {
                    if (response.origen == "1") {
                        $("#abrir_ventana_editar_lineadirecto").css("color", "white");
                        $("#abrir_ventana_editar_lineadirecto").attr("onclick", "editar_origenDirecto(" + response.iddirecto + ",false)");
                        //impedimos que borren el origen! 
                        $("#borrar_lineadirecto").css("color", "silver");
                        $("#borrar_lineadirecto").attr("onclick", "");
                    } else {
                        $("#abrir_ventana_editar_lineadirecto").css("color", "white");
                        $("#abrir_ventana_editar_lineadirecto").attr("onclick", "editarParadaDirecto(" + response.id + ",false)");
                    }
                } else {
                    $("#abrir_ventana_editar_lineadirecto").css("color", "silver");
                    $("#abrir_ventana_editar_lineadirecto").attr("onclick", "");

                    $("#borrar_lineadirecto").css("color", "silver");
                    $("#borrar_lineadirecto").attr("onclick", "");
                }
                $("#menu_individual_ver_POD").attr("onclick", "window.open('http://area.impackta.com/POD_directos/pod.php?idParada=" + id + "&idDirecto=" + response.iddirecto + "');");
            },
            dataType: "json"
        })
    }

    function borrar_lineadirecto(id) {
        if (confirm("Seguro que desea eliminar la destino seleccionada?")) {
            var datos = {
                "id": id
            };
            $.ajax({
                url: "eliminar_directolinea.php",
                data: datos,
                type: "POST",
                success: function(response) {
                    if (response.status == "OK") {
                        Swal.fire({
                            text: "Destino borrado con éxito."
                        });
                        cargar_directos();
                    } else {
                        Swal.fire({
                            text: response.error
                        });
                    }
                },
                dataType: "json"
            });
        }
    }

    function modificarParadas(id) {
        $("#ventana_edicion_directo").attr("iddirecto", id);
        $("#sombra").show();
        $("#ventana_seguimiento_directo").hide();
        $("#ventana_edicion_directo").show();

        var datos = {
            "id": id
        };
        //cojo todos los datos que necesite.
        $.ajax({
            data: datos,
            type: "POST",
            url: 'cargar_datos_seguimiento_directo.php',
            success: function(response) {
                origen_edicion_lat = response[0].latitud;
                origen_edicion_lon = response[0].longitud;
                directo_proveedor_edicion = response[0].id_proveedor;
                var bult = 0;
                var html = "";
                for (var i = 0; i < response[1].length; i++) {
                    bult += parseInt(response[1][i].bultos);
                    html += "<div estado='" + response[1][i].estado + "' id='divMovEdicion_" + i + "'  style='float: left; width: 100%;' " + (response[1][i].estado == "GRABADO" ? "class='movible classOK'" : "class='NOmovible classOK'") + "nuevoEnvioCodigoDestinatario='" + response[1][i].id + "' nuevoEnvioDestinatario='" + response[1][i].destinatario + "' nuevoEnvioCp='" + response[1][i].codigopostal + "' nuevoEnvioPoblacion='" + response[1][i].poblacion + "' nuevoEnvioDireccion='" + response[1][i].direccion + "' nuevoEnvioTelefono='" + response[1][i].telefono + "' nuevoEnvioMovil='" + response[1][i].movil + "' nuevoEnvioEmail='" + response[1][i].email + "' nuevoEnvioObservaciones='" + response[1][i].observaciones + "' nuevoEnvioPais='" + response[1][i].pais + "' nuevoEnvioAvisoSMS='" + response[1][i].sms + "' nuevoEnvioAvisoEmail='" + response[1][i][11] + "'  nuevoEnvioIdDireccionHabitual='" + response[1][i].idDireccionHabitual + "' nuevoEnvioPersonaContacto='" + response[1][i].persona_contacto + "' posicion='{\"lat\":" + response[1][i].latitud + ",\"lon\": " + response[1][i].longitud + "}' numeroBultos='" + response[1][i].bultos + "' descripcionMercancia='" + response[1][i].descripcion_mercancia + "' distancia='" + response[1][i].distancia + "' tiempo='" + response[1][i].tiempo + "'>"
                    html += "   <div style='float: left; width: 5%; margin-top: 15px;'>";
                    html += "       <img class='movedor' style='cursor: grab; height: 23px' src='img/mover.png'>";
                    html += "   </div>";
                    html += "   <div style='float: left; width: 95%; margin-top: 15px;'>";
                    html += "       <div style='float: left; width: calc(80% - 20px); margin-left: 20px;'>";
                    html += "           <div style='float: left; width: 100%;margin-left: -20px;'>";
                    html += "               <span class='indicadorContador' style='color: #29C1F0; font-size: 16px;font-weight: 900'>" + parseInt(i + 1) + ". </span><span>" + response[1][i].destinatario + "</span>";
                    html += "           </div>";
                    html += "           <div style='float: left; width: 100%'>";
                    html += "               <span style='font-weight: 900'>Dirección: </span><span>" + response[1][i].direccion + ", " + response[1][i].codigopostal + ", " + response[1][i].poblacion + "</span>";
                    html += "           </div>";
                    html += "       </div>";
                    html += "       <div style='float: left; width:15%; margin-top: 25px;'>";
                    html += "           <div style='float: left;margin-top: -25px;user-select: none;'>";
                    html += "               <img style='margin-top: 10px;margin-left: 10px; cursor: pointer;' src='img/ver2.png' onclick='verParadaDirecto(" + response[1][i].id + ")'>";
                    if (response[1][i].estado == "GRABADO") {
                        html += "           <img style='margin-top: 10px;margin-left: 10px; cursor: pointer;' src='img/editar2.png' onclick='editarParadaDirecto(" + response[1][i].id + ")'>";
                        html += "           <img style='margin-top: 10px;margin-left: 10px; cursor: pointer;' src='img/eliminar2.png' onclick='eliminarParadaDirecto(" + response[1][i].id + ")'>";
                    }
                    html += "       </div>";
                    html += "   </div>";
                    html += "</div>";
                    html += "</div>"

                }
                cargar_servicios_directo_edicion(response[0].codigopostal, response[0].servicio, response[0].poblacion, response[0].direccion);
                $("#ventana_edicion_directoDireccionOrigen").html(response[0].remitente + " | " + response[0].direccion + ", " + response[0].codigopostal + ", " + response[0].poblacion);
                $("#icono_ventana_edicion_directoDireccionOrigen").attr("onclick", "editar_origenDirecto(" + response[0].id + ")")
                var fechaEspana = response[0].fecha_inicio.split("-");
                var selectHoras = "<div style='float:left; margin-left:65px;display:block'>";
                selectHoras += "     Franja horaria";
                selectHoras += "    <select class='select' type='text' name='horario_directoEdicion' id='horario_directoEdicion' style='width: 125px;'>";
                selectHoras += "        <option value='1'>09:00 - 09:30</option>";
                selectHoras += "        <option value='2'>09:30 - 10:00</option>";
                selectHoras += "        <option value='3'>10:00 - 10:30</option>";
                selectHoras += "        <option value='4'>10:30 - 11:00</option>";
                selectHoras += "        <option value='5'>11:00 - 11:30</option>";
                selectHoras += "        <option value='6'>11:30 - 12:00</option>";
                selectHoras += "        <option value='7'>12:00 - 12:30</option>";
                selectHoras += "        <option value='8'>12:30 - 13:00</option>";
                selectHoras += "        <option value='9'>13:00 - 13:30</option>";
                selectHoras += "        <option value='10'>13:30 - 14:00</option>";
                selectHoras += "        <option value='11'>14:00 - 14:30</option>";
                selectHoras += "        <option value='12'>14:30 - 15:00</option>";
                selectHoras += "        <option value='13'>15:00 - 15:30</option>";
                selectHoras += "        <option value='14'>15:30 - 16:00</option>";
                selectHoras += "        <option value='15'>16:00 - 16:30</option>";
                selectHoras += "        <option value='16'>16:30 - 17:00</option>";
                selectHoras += "        <option value='17'>17:00 - 17:30</option>";
                selectHoras += "        <option value='18'>17:30 - 18:00</option>";
                selectHoras += "        <option value='19'>18:00 - 18:30</option>";
                selectHoras += "        <option value='20'>18:30 - 19:00</option>";
                selectHoras += "    </select>";
                selectHoras += "</div>";
                inputHtml = "<input readonly='true' id='input_fecha_edicionDirecto' value='" + fechaEspana[2] + "/" + fechaEspana[1] + "/" + fechaEspana[0] + "' class='input_fecha solo_lectura' style='float: left;' >" + selectHoras;
                $("#ventana_edicion_directoFechaHoraEdicion").html(inputHtml);
                var temp2 = 0;
                var temp21 = 0;
                try {
                    temp2 = response[0].hora_min.split(":");
                    temp21 = response[0].hora_max.split(":");
                    $("#ventana_edicion_directoFechaHoraEdicion > div").show();
                    $("#ventana_edicion_directo > div:nth-child(7)").show();
                    $("#ventana_edicion_directo > div:nth-child(8)").show();
                    $("#ventana_edicion_directo").css("height", "655px");
                } catch (e) {
                    //peta por que es fijo
                    $("#ventana_edicion_directoFechaHoraEdicion > div").hide();
                    $("#ventana_edicion_directo > div:nth-child(7)").hide();
                    $("#ventana_edicion_directo > div:nth-child(8)").hide();
                    $("#ventana_edicion_directo").css("height", "525px");
                }

                $("#horario_directoEdicion").append("<option selected>" + temp2[0] + ":" + temp2[1] + " - " + temp21[0] + ":" + temp21[1] + "</option>");
                var d0 = new Date(response[0].fecha_inicio + " " + response[0].hora_min);
                var d1 = new Date();
                if (tipoDirecto == "FIJO") {

                } else {
                    if (response[0].estado == "GRABADO") {
                        //puedo modificar todo.
                        $("#horario_directoEdicion").removeAttr("disabled");
                        $("#input_fecha_edicionDirecto").removeAttr("disabled", "disabled");
                        $("#icono_ventana_edicion_directoDireccionOrigen").css("cursor", "pointer");
                        $("#serviciosEdicionDirecto").removeAttr("disabled");
                        $("#agregar_parada_directoEdicion").css("cursor", "pointer");

                        $("#input_fecha_edicionDirecto").datepicker({
                            closeText: 'Cerrar',
                            prevText: '&#x3c;Ant',
                            nextText: 'Sig&#x3e;',
                            currentText: 'Hoy',
                            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                            ],
                            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                                'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                            ],
                            dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                            dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                            weekHeader: 'Sm',
                            dateFormat: 'dd/mm/yy',
                            firstDay: 1,
                            isRTL: false,
                            showMonthAfterYear: false,
                            yearSuffix: '',
                            minDate: 0,
                            maxDate: "+10D"
                        });

                        $("#input_fecha_edicionDirecto").change(function() {
                            cambiar_fecha_hora_modificarDirecto(id);
                        })
                        $("#horario_directoEdicion").change(function() {
                            cambiar_fecha_hora_modificarDirecto(id);
                        })
                    } else if (response[0].estado == "PENDIENTE") {
                        //puedo modificar servicio y paradas.
                        $("#serviciosEdicionDirecto").removeAttr("disabled");
                        $("#agregar_parada_directoEdicion").css("cursor", "pointer");
                        //si  es la hora de salida, no puedo editar: origen y hora/fecha
                        if (d0 <= d1) {
                            $("#horario_directoEdicion").attr("disabled", "disabled");
                            $("#input_fecha_edicionDirecto").attr("disabled", "disabled");
                            //$("#serviciosEdicionDirecto").attr("disabled", "disabled");
                            $("#icono_ventana_edicion_directoDireccionOrigen").attr("onclick", "console.log('fuera de horario')");
                            $("#icono_ventana_edicion_directoDireccionOrigen").css("cursor", "not-allowed");
                        } else {
                            $("#horario_directoEdicion").removeAttr("disabled");
                            $("#input_fecha_edicionDirecto").removeAttr("disabled", "disabled");
                            // $("#serviciosEdicionDirecto").removeAttr("disabled");
                            $("#icono_ventana_edicion_directoDireccionOrigen").css("cursor", "pointer");
                            $("#input_fecha_edicionDirecto").datepicker({
                                closeText: 'Cerrar',
                                prevText: '&#x3c;Ant',
                                nextText: 'Sig&#x3e;',
                                currentText: 'Hoy',
                                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                                ],
                                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                                ],
                                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                                dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                                weekHeader: 'Sm',
                                dateFormat: 'dd/mm/yy',
                                firstDay: 1,
                                isRTL: false,
                                showMonthAfterYear: false,
                                yearSuffix: '',
                                minDate: 0,
                                maxDate: "+10D"
                            });

                            $("#input_fecha_edicionDirecto").change(function() {
                                cambiar_fecha_hora_modificarDirecto(id);
                            });
                            $("#horario_directoEdicion").change(function() {
                                cambiar_fecha_hora_modificarDirecto(id);
                            })
                        }
                    } else if (response[0].estado == "FINALIZADO") {
                        $("#horario_directoEdicion").attr("disabled", "disabled");
                        $("#input_fecha_edicionDirecto").attr("disabled", "disabled");
                        $("#icono_ventana_edicion_directoDireccionOrigen").attr("onclick", "console.log('fuera de horario')");
                        $("#icono_ventana_edicion_directoDireccionOrigen").css("cursor", "not-allowed");
                        $("#serviciosEdicionDirecto").attr("disabled", "disabled");
                        $("#agregar_parada_directoEdicion").attr("onclick", "console.log('fuera de horario')");
                        $("#agregar_parada_directoEdicion").css("cursor", "not-allowed");
                    } else {
                        $("#horario_directoEdicion").attr("disabled", "disabled");
                        $("#input_fecha_edicionDirecto").attr("disabled", "disabled");
                        $("#icono_ventana_edicion_directoDireccionOrigen").attr("onclick", "console.log('fuera de horario')");
                        $("#icono_ventana_edicion_directoDireccionOrigen").css("cursor", "not-allowed");
                        $("#serviciosEdicionDirecto").attr("disabled", "disabled");
                    }
                }



                // if ((d0 <= d1) || (response[0].estado != "GRABADO" && response[0].estado != "PENDIENTE")) {
                //     $("#horario_directoEdicion").attr("disabled", "disabled");
                //     $("#input_fecha_edicionDirecto").attr("disabled", "disabled");
                //     $("#serviciosEdicionDirecto").attr("disabled", "disabled");
                //     $("#icono_ventana_edicion_directoDireccionOrigen").attr("onclick", "console.log('fuera de horario')");
                //     $("#icono_ventana_edicion_directoDireccionOrigen").css("cursor", "not-allowed");
                // } else {
                //     $("#horario_directoEdicion").removeAttr("disabled");
                //     $("#input_fecha_edicionDirecto").removeAttr("disabled", "disabled");
                //     $("#serviciosEdicionDirecto").removeAttr("disabled");
                //     $("#icono_ventana_edicion_directoDireccionOrigen").css("cursor", "pointer");
                // }



                var money = parseFloat(response[0].precio);

                if (response[3] == "1") {
                    if (response[4] == "1") {
                        $("#ventana_edicion_directoPrecio").html(money.toFixed(2) + " €");
                    } else {
                        $("#ventana_edicion_directoPrecio").html("-- €");
                    }
                } else {
                    $("#ventana_edicion_directoPrecio").html("-- €");
                }


                $("#ventana_edicion_directoParadasDetalle").html(html);
                if (tipoDirecto == "FIJO") {
                    $("#ventana_edicion_directoPrecio").css("opacity", "0");
                    $("#horario_directoEdicion").hide().parent("div").hide();
                } else {
                    $("#ventana_edicion_directoPrecio").css("opacity", "1");
                    $("#horario_directoEdicion").show().parent("div").show();
                }
                $("#ventana_edicion_directoParadasDetalle").sortable({
                    handle: '.movedor',
                    cancel: '',
                    items: ".movible",
                    //placeholder: "marcado",
                    axis: "y",
                    classes: {
                        "ui-sortable-helper": "marcado"
                    },
                    sort: function(event, ui) {
                        $(".movible").css({
                            "margin-top": "15px",
                            "margin-bottom": "15px"
                            //"transition": "all .2s"
                        });
                    },
                    change: function(event, ui) {
                        //console.log("cambio");
                        //console.log("helper", ui.helper);
                        //console.log("item", ui.item);
                        //console.log("sender", ui.sender);

                    },
                    stop: function(event, ui) {
                        $(".movible").css({
                            "margin-top": "10px",
                            "margin-bottom": "0px"
                        });
                        $(".indicadorContador").each(function(i, el) {
                            $(this).html(i + 1 + ". ");
                        })
                        //actualizamos el array de destinos.
                        //obtenemos el orden actual
                        var ordenActual = [];
                        $("#ventana_edicion_directoParadasDetalle>div.classOK").each(function() {
                            var temp = [];
                            temp.push($(this).attr("nuevoEnvioCodigoDestinatario"));
                            temp.push($(this).attr("nuevoEnvioDestinatario"));
                            temp.push($(this).attr("nuevoEnvioCp"));
                            temp.push($(this).attr("nuevoEnvioPoblacion"));
                            temp.push($(this).attr("nuevoEnvioDireccion"));
                            temp.push($(this).attr("nuevoEnvioTelefono"));
                            temp.push($(this).attr("nuevoEnvioMovil"));
                            temp.push($(this).attr("nuevoEnvioEmail"));
                            temp.push($(this).attr("nuevoEnvioObservaciones"));
                            temp.push($(this).attr("nuevoEnvioPais"));
                            temp.push($(this).attr("nuevoEnvioAvisoSMS"));
                            temp.push($(this).attr("nuevoEnvioAvisoEmail"));
                            temp.push($(this).attr("nuevoEnvioIdDireccionHabitual"));
                            temp.push($(this).attr("nuevoEnvioPersonaContacto"));
                            temp.push($(this).attr("posicion"));
                            temp.push($(this).attr("exactitud"));
                            temp.push($(this).attr("numerobultos"));
                            temp.push($(this).attr("descripcionmercancia"));
                            temp.push($(this).attr("distancia"));
                            temp.push($(this).attr("tiempo"));

                            ordenActual.push(temp);
                        });
                        var array = [];
                        var datos = {
                            "id": id
                        };
                        $.ajax({
                            data: datos,
                            type: "POST",
                            url: 'cargar_directos_post_edicion.php',
                            success: function(response) {
                                array.push(response[0]);
                                for (var i = 0; i < ordenActual.length; i++) {
                                    array.push(ordenActual[i]);
                                }

                                recalcularDistancias(array)
                            },
                            dataType: "json"
                        });
                    }
                }).disableSelection();
                $("#boton_ventana_edicion_directoModificarParadas").attr("onclick", "modificarParadas(" + id + ")")
                cargarHorarioDisponibleEdicion(undefined, true, $("#serviciosEdicionDirecto option:selected").attr("id"));
                //$("#serviciosEdicionDirecto option[id='" + response[0].servicio + "']").attr("selected", "selected");
            },
            dataType: "json"
        });

    }

    function verParadaDirecto(id) {
        $("#ventana_ver_parada_directo").delay(300);
        $("#ventana_ver_parada_directo").show();
        $("#ventana_edicion_directo").fadeOut(100);
        var datos = {
            "id": id
        };
        //cojo todos los datos que necesite.
        $.ajax({
            data: datos,
            type: "POST",
            url: 'cargar_datos_edicion_directolineas.php',
            success: function(response) {
                $("#ver_parada_directo_destinatario").val(response[0][0].destinatario).attr("readonly", "true");
                $("#ver_parada_directo_contacto").val(response[0][0].persona_contacto).attr("readonly", "true");
                $("#ver_parada_directo_direccion").val(response[0][0].direccion).attr("readonly", "true");
                $("#ver_parada_directo_cp").val(response[0][0].codigopostal).attr("readonly", "true");
                $("#ver_parada_directo_poblacion").val(response[0][0].poblacion).attr("readonly", "true");
                $("#ver_parada_directo_telefono").val(response[0][0].telefono).attr("readonly", "true");
                $("#ver_parada_directo_movil").val(response[0][0].movil).attr("readonly", "true");
                $("#ver_parada_directo_email").val(response[0][0].email).attr("readonly", "true");
                $("#ver_parada_directo_observaciones").val(response[0][0].observaciones).attr("readonly", "true");
                $("#ver_parada_directo_numero_bultos").val(response[0][0].bultos).attr("readonly", "true");
                $("#ver_parada_directo_descripcion_mercancia").val(response[0][0].descripcion_mercancia).attr("readonly", "true");
                if (response[0][0].followup == "1") {
                    $("#ver_parada_directo_aviso_email").prop("checked", "true");
                }

                if (response[0][0].sms == "1") {
                    $("#ver_parada_directo_aviso_sms").prop("checked", "true");
                }

                $("#ver_parada_directo_aviso_email").attr("readonly", "true");
                $("#ver_parada_directo_aviso_sms").attr("readonly", "true");
            },
            dataType: "json"
        });
    }


    function verNuevoOrigen() {
        $("#sombra").show();
        $("#ventana_directoNuevo_origen").delay(300);
        $("#ventana_directoNuevo_origen").show();
        $("#editar_remitente_remitente_d").focus();

    }

    function editarParadaDirecto(id, vuelve) {
        $("#sombra").show();
        $("#ventana_editar_parada_directo").delay(300);
        $("#ventana_editar_parada_directo").show();
        $("#ventana_edicion_directo").fadeOut(100);

        if (vuelve == false) {
            //cambiamos la funcion de los botones para que no vuelva verser el menu de edicion de directo.
            $("#cerrarVentana_ventana_editar_parada_directo").attr("onclick", "$('#ventana_editar_parada_directo').fadeOut(300);$('#sombra').delay(300);$('#sombra').fadeOut(100);");
            $("#boton_cancelar_editar_parada").attr("onclick", "$('#ventana_editar_parada_directo').fadeOut(300);$('#sombra').delay(300);$('#sombra').fadeOut(100);");
        }

        var datos = {
            "id": id
        };
        //cojo todos los datos que necesite.
        $.ajax({
            data: datos,
            type: "POST",
            url: 'cargar_datos_edicion_directolineas.php',
            success: function(response) {
                $("#editar_parada_directo_destinatario").val(response[0][0].destinatario);
                $("#editar_parada_directo_contacto").val(response[0][0].persona_contacto);
                $("#editar_parada_directo_direccion").val(response[0][0].direccion);
                $("#editar_parada_directo_cp").val(response[0][0].codigopostal);
                $("#editar_parada_directo_poblacion").val(response[0][0].poblacion);
                $("#editar_parada_directo_telefono").val(response[0][0].telefono);
                $("#editar_parada_directo_movil").val(response[0][0].movil);
                $("#editar_parada_directo_email").val(response[0][0].email);
                $("#editar_parada_directo_observaciones").val(response[0][0].observaciones);
                $("#editar_parada_directo_numero_bultos").val(response[0][0].bultos);
                $("#editar_parada_directo_descripcion_mercancia").val(response[0][0].descripcion_mercancia);
                if (response[0][0].followup == "1") {
                    $("#editar_parada_directo_aviso_email").prop("checked", "true");
                }

                if (response[0][0].sms == "1") {
                    $("#editar_parada_directo_aviso_sms").prop("checked", "true");
                }
                $("#boton_editar_parada").attr("onclick", "editar_parada(" + id + ")")
            },
            dataType: "json"
        });
    }

    var destinosDirectoTemp;

    function editar_parada(id) {
        $("#cargando").show();
        //var codigo = document.getElementById('editar_parada_directo_codigo').value;
        var destinatario = document.getElementById('editar_parada_directo_destinatario').value;
        var cp = document.getElementById('editar_parada_directo_cp').value;
        var poblacion = document.getElementById('editar_parada_directo_poblacion').value;
        var direccion = document.getElementById('editar_parada_directo_direccion').value;
        var telefono = document.getElementById('editar_parada_directo_telefono').value;
        var movil = document.getElementById('editar_parada_directo_movil').value;
        var email = document.getElementById('editar_parada_directo_email').value;
        var observaciones = document.getElementById('editar_parada_directo_observaciones').value;
        var aviso_email = document.getElementById('editar_parada_directo_aviso_email').checked;
        var aviso_sms = document.getElementById('editar_parada_directo_aviso_sms').checked;
        //var guardar = document.getElementById('editar_parada_directo_guardar').checked;
        //var origen = 'listado_buscar_destinatario';
        var contacto = $('#editar_parada_directo_contacto').val();
        var pais = $('#editar_parada_directo_pais').val();
        var bultos = $('#editar_parada_directo_numero_bultos').val();
        var descripcionMercancia = $('#editar_parada_directo_descripcion_mercancia').val();

        var sigue = false;
        if (destinatario.trim().length > 0 && cp.trim().length > 0 && direccion.trim().length > 0 && movil.trim().length > 0) {
            sigue = true;
        }
        if (sigue) {
            var datos = {
                "id": id,
                "destinatario": destinatario,
                "cp": cp,
                "poblacion": poblacion,
                "direccion": direccion,
                "telefono": telefono,
                "movil": movil,
                "email": email,
                "observaciones": observaciones,
                "aviso_email": aviso_email,
                "aviso_sms": aviso_sms,
                "contacto": contacto,
                "pais": pais,
                "bultos": bultos,
                "descripcionMercancia": descripcionMercancia,
            };
            $.ajax({
                data: datos,
                type: "POST",
                url: 'editar_directolineas.php',
                success: function(response) {
                    //Creamos un array con los datos devueltos.
                    destinosDirectoTemp = response;
                    //calculamos datos de distancia etc...
                    for (var x = 0; x < destinosDirectoTemp.length; x++) {
                        var direccionOrigen = destinosDirectoTemp[x][4].replace(/[\/]+/g, "-");
                        var poblacionOrigen = destinosDirectoTemp[x][3].replace(/[\/]+/g, "-");
                        var nota = 0;
                        var latitud = '41';
                        var longitud = '2'
                        $.ajax({
                            async: false,
                            url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + destinosDirectoTemp[x][2] + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                            success: function(response) {
                                var coordenadas2 = response;
                                for (var i = 0; i < coordenadas2.features.length; i++) {
                                    if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                        nota = parseFloat(coordenadas2.features[i].relevance);
                                        latitud = coordenadas2.features[i].geometry.coordinates[1];
                                        longitud = coordenadas2.features[i].geometry.coordinates[0];
                                    }
                                }
                                destinosDirectoTemp[x][14] = '{"lat":' + latitud + ', "lon":' + longitud + '}';
                            },
                            dataType: "json"
                        });
                    }
                    recalcularDistancias(destinosDirectoTemp);
                    $("#sombra").hide();
                    $("#cargando").hide();
                    $("#ventana_edicion_directo").hide();
                    $("#ventana_editar_parada_directo").hide();
                    cargar_directos();
                },
                dataType: "json"
            });
        } else {
            Swal.fire({
                text: "Es obligatorio rellenar los campos:\n-Destinatario\n-Código postal y población\n-Dirección\n-Móvil"
            });
            $("#cargando").hide();
        }

    }

    function recalcularDistancias(datos) {
        var coordOrigen;
        var coordDestino;
        var kmtot = 0;
        var tiempotot = 0;
        var fechaTempString = datos[0][20];
        var fechaTempArray0 = fechaTempString.split(" ")[0];
        var fechaTempArray1 = fechaTempArray0.split("-");
        var fechaInicioDirecto = fechaTempArray1[2] + "/" + fechaTempArray1[1] + "/" + fechaTempArray1[0];
        var datosInicioDirectoLocal = {
            "fecha": fechaInicioDirecto,
            "hora": datos[0][21]
        };
        for (var i = 0; i < datos.length - 1; i++) {
            coordOrigen = JSON.parse(datos[i][14]);
            coordDestino = JSON.parse(datos[parseInt(i + 1)][14]);

            $.ajax({
                async: false,
                url: 'https://api.mapbox.com/directions/v5/mapbox/driving-traffic/' + coordOrigen.lon + ',' + coordOrigen.lat + ';' + coordDestino.lon + ',' + coordDestino.lat + '?geometries=geojson&access_token=MAPBOX_ACCESS_TOKEN',
                success: function(response) {
                    var kilometros = response.routes[0].distance / 1000;
                    var tiempo = response.routes[0].duration;
                    datos[parseInt(i + 1)][18] = kilometros;
                    datos[parseInt(i + 1)][19] = tiempo;
                    kmtot += parseFloat(kilometros);
                    tiempotot += parseFloat(tiempo);
                },
                dataType: "json"
            });
        }
        var dato = {
            "tarifa": "<?php echo $_SESSION["tarifa_directo"] ?>",
            "kms": kmtot * 1000,
            "paradas": datos.length - 1,
            "tiempo": tiempotot,
            "servicio": $("#serviciosEdicionDirecto option:selected").attr("id"),
            "latOrigen": origenLatitud,
            "lonOrigen": origenLongitud,
            "datosParadas": JSON.stringify(datos),
            "datosRecogidaDirecto": JSON.stringify(datosInicioDirectoLocal),
            "retorno": idaYvuelta,
            "proveedor": nuevoDirectoProveedor,
            "fuera_zona": origen_es_extraradio
        }

        $.ajax({
            url: 'precio.php',
            type: "GET",
            data: dato,
            success: function(response) {

                if (response.total == 0) {
                    $("#ventana_edicion_directoPrecio").html("N/D €");
                    Swal.fire({
                        text: "No existe precio para este servicio en su tarifa.\nConsulte con su gestora en Impackta."
                    });
                    $("#cargando").hide();
                    $("#sombra").hide();
                } else {
                    var dato = {
                        "paradas": datos,
                        "totalKm": kmtot,
                        "totalTiempo": tiempotot,
                        "precio": response.total,
                        "servicio": $("#serviciosEdicionDirecto option:selected").attr("id"),
                        "foren": response.foren_id
                    };
                    $.ajax({
                        url: 'update_directo.php',
                        type: "POST",
                        data: dato,
                        success: function(response) {
                            $("#ventana_editar_parada_directo").hide();
                            modificarParadas(response.id);
                            abrir_ventana_seguimiento_directo(response.id);
                            $("#ventana_seguimiento_directo").hide();
                            $("#cargando").hide();
                            cargar_directos();
                        },
                        dataType: "JSON"
                    });
                }
                if (tipoDirecto == "FIJO") {
                    $("#ventana_edicion_directoPrecio").css("opacity", "0");
                } else {
                    $("#ventana_edicion_directoPrecio").css("opacity", "1");
                }
            },
            dataType: "JSON"
        });
    }

    var serviciosDisponiblesEdicion;
    var fallo_serviciosDisponiblesEdicion = false;

    function cargar_servicios_directo_edicion(cp, idServicioPass, poblacion, direccion) {
        var datos = {
            "cp": cp,
            "poblacion": poblacion,
            "direccion": direccion,
            "origenLatitud": origenLatitud,
            "origenLongitud": origenLongitud
        };

        $.ajax({
            url: 'cargar_servicios_directo.php',
            data: datos,
            type: "POST",
            success: function(response) {
                if (response.length == 0) {
                    Swal.fire({
                        text: "Para este C.P. de origen, no existen vehiculos.\nPongase en contacto con su gestora Impackta."
                    });
                    fallo_serviciosDisponiblesEdicion = true;
                    $("#sombra").hide();
                } else {
                    serviciosDisponiblesEdicion = [];
                    //hacemos un objeto de servicios
                    for (var j = 0; j < response.servicios.length; j++) {
                        var temp = {};
                        temp.id = response.servicios[j][0];
                        temp.nombre = response.servicios[j][1];
                        temp.medidas = response.servicios[j][2];
                        temp.peso = response.servicios[j][3];
                        temp.capacidad = response.servicios[j][4];
                        temp.carga = response.servicios[j][5];
                        temp.descripcion = response.servicios[j][6];
                        //HARCODE
                        if (origen_es_extraradio == true && response.servicios[j][1] == "Bici") {

                        } else {
                            serviciosDisponiblesEdicion[response.servicios[j][0]] = temp;
                        }
                        //serviciosDisponiblesEdicion[response.servicios[j][0]] = temp;
                    }
                    //llenamos el combo
                    var html = "";
                    var i = 0;
                    for (var item in serviciosDisponiblesEdicion) {
                        var obj = serviciosDisponiblesEdicion[item];

                        html += "<option id='" + obj.id + "'>";

                        html += obj.nombre;
                        html += "</option>";
                        i++;
                    }
                    $("#serviciosEdicionDirecto").html(html);
                    $("#serviciosEdicionDirecto option[id='" + idServicioPass + "']").attr("selected", "selected");
                    fallo_serviciosDisponiblesEdicion = false;
                    nuevoDirectoProveedor = response.proveedor;
                }

            },
            dataType: "json"
        });
    }

    function editar_origenDirecto(id, ver) {
        $("#sombra").show();
        $("#ventana_edicion_directo").fadeOut(300);
        var datos = {
            "id": id
        };
        //cojo todos los datos que necesite.
        $.ajax({
            data: datos,
            type: "POST",
            url: 'cargar_datos_seguimiento_directo.php',
            success: function(response) {
                document.getElementById('directoEditar_remitente_remitente').value = response[0].remitente;
                document.getElementById('directoEditar_remitente_cp').value = response[0].codigopostal;
                document.getElementById('directoEditar_remitente_poblacion').value = response[0].poblacion;
                document.getElementById('directoEditar_remitente_direccion').value = response[0].direccion;
                if (response[0].telefono == undefined) {
                    response[0].telefono = "";
                }
                document.getElementById('directoEditar_remitente_telefono').value = response[0].telefono;
                if (response[0].email == undefined) {
                    response[0].email = "";
                }
                document.getElementById('directoEditar_remitente_email').value = response[0].email;
                $("#ventana_directoEditar_remitente").fadeIn(100);
                $("#ventana_directoEditar_remitente").attr("ver", "undefined");
                $("#ventana_directoEditar_remitente").attr("ver", ver);
                var a = $("#boton_directoEditar_remitente").attr("onclick");
                a = a.substring(a.length - 2, 0);
                a += ", " + id + ");"
                $("#boton_directoEditar_remitente").attr("onclick", a);
            },
            dataType: "json"
        });
    }

    function directoEditar_remitente(remitente, cp, poblacion, direccion, telefono, email, pais, id) {
        if (fallo_serviciosDisponiblesEdicion == true) {
            Swal.fire({
                text: "Para este C.P. de origen, no existen vehiculos.\nPongase en contacto con su gestora Impackta."
            });
        } else {
            if (remitente.trim().length == 0 || cp.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0 || telefono.trim().length == 0) {
                Swal.fire({
                    text: "Debe indicar:\n-Remitente\n-Código postal\n-Dirección\n-Teléfono"
                });
            } else {
                //nuevoDirectoOrigenId = Math.floor(Math.random() * 899999) + 100000;
                var editarDirectoOrigenId = id;
                var editarDirectoOrigen = document.getElementById('directoEditar_remitente_remitente').value;
                var editarDirectoCpOrigen = document.getElementById('directoEditar_remitente_cp').value;
                var editarDirectoPoblacionOrigen = document.getElementById('directoEditar_remitente_poblacion').value;
                var editarDirectoDireccionOrigen = document.getElementById('directoEditar_remitente_direccion').value;
                var editarDirectoTelefonoOrigen = document.getElementById('directoEditar_remitente_telefono').value;
                var editarDirectoEmailOrigen = document.getElementById('directoEditar_remitente_email').value;
                $('#ventana_directoEditar_remitente').fadeOut(300);

                var nota = 0;
                var latitud;
                var longitud;
                var direccionOrigen = editarDirectoDireccionOrigen.replace(/[\/]+/g, "-");
                //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");
                var poblacionOrigen = editarDirectoPoblacionOrigen.replace(/[\/]+/g, "-");
                $.ajax({
                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + editarDirectoCpOrigen + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                    success: function(response) {
                        var coordenadas2 = response;
                        for (var i = 0; i < coordenadas2.features.length; i++) {
                            if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                nota = parseFloat(coordenadas2.features[i].relevance);
                                latitud = coordenadas2.features[i].geometry.coordinates[1];
                                longitud = coordenadas2.features[i].geometry.coordinates[0];
                            }
                        }
                        actualizaOrigenDirecto(id, editarDirectoOrigen, editarDirectoCpOrigen, editarDirectoPoblacionOrigen, editarDirectoDireccionOrigen, editarDirectoTelefonoOrigen, editarDirectoEmailOrigen, latitud, longitud);
                    },
                    dataType: "json"
                });
            }
        }
        $("#sombra").hide();
    }

    function actualizaOrigenDirecto(id, editarDirectoOrigen, editarDirectoCpOrigen, editarDirectoPoblacionOrigen, editarDirectoDireccionOrigen, editarDirectoTelefonoOrigen, editarDirectoEmailOrigen, latitud, longitud) {
        var datos = {
            "id": id,
            "editarDirectoOrigen": editarDirectoOrigen,
            "editarDirectoCpOrigen": editarDirectoCpOrigen,
            "editarDirectoPoblacionOrigen": editarDirectoPoblacionOrigen,
            "editarDirectoDireccionOrigen": editarDirectoDireccionOrigen,
            "editarDirectoTelefonoOrigen": editarDirectoTelefonoOrigen,
            "editarDirectoEmailOrigen": editarDirectoEmailOrigen,
            "latitud": latitud,
            "longitud": longitud
        };

        $.ajax({
            url: 'editar_directo_origen.php',
            type: "POST",
            data: datos,
            success: function(response) {
                recalcularDistancias_desdeOrigen(response);
            },
            dataType: "json"
        });
    }

    function recalcularDistancias_desdeOrigen(datos) {
        var coordOrigen;
        var coordDestino;
        var kmtot = 0;
        var tiempotot = 0;
        var fechaTempString = datos[0][20];
        var fechaTempArray0 = fechaTempString.split(" ")[0];
        var fechaTempArray1 = fechaTempArray0.split("-");
        var fechaInicioDirecto = fechaTempArray1[2] + "/" + fechaTempArray1[1] + "/" + fechaTempArray1[0];
        var datosInicioDirectoLocal = {
            "fecha": fechaInicioDirecto,
            "hora": datos[0][21]
        };
        for (var i = 0; i < datos.length - 1; i++) {
            coordOrigen = JSON.parse(datos[i][14]);
            coordDestino = JSON.parse(datos[parseInt(i + 1)][14]);

            $.ajax({
                async: false,
                url: 'https://api.mapbox.com/directions/v5/mapbox/driving-traffic/' + coordOrigen.lon + ',' + coordOrigen.lat + ';' + coordDestino.lon + ',' + coordDestino.lat + '?geometries=geojson&access_token=MAPBOX_ACCESS_TOKEN',
                success: function(response) {
                    var kilometros = response.routes[0].distance / 1000;
                    var tiempo = response.routes[0].duration;
                    datos[parseInt(i + 1)][18] = kilometros;
                    datos[parseInt(i + 1)][19] = tiempo;
                    kmtot += parseFloat(kilometros);
                    tiempotot += parseFloat(tiempo);
                },
                dataType: "json"
            });
        }
        var dato = {
            "tarifa": "<?php echo $_SESSION["tarifa_directo"] ?>",
            "kms": kmtot * 1000,
            "paradas": datos.length - 1,
            "tiempo": tiempotot,
            "servicio": $("#serviciosEdicionDirecto option:selected").attr("id"),
            "latOrigen": origenLatitud,
            "lonOrigen": origenLongitud,
            "datosParadas": JSON.stringify(datos),
            "datosRecogidaDirecto": JSON.stringify(datosInicioDirectoLocal),
            "retorno": idaYvuelta,
            "proveedor": nuevoDirectoProveedor,
            "fuera_zona": origen_es_extraradio
        }

        $.ajax({
            url: 'precio.php',
            type: "GET",
            data: dato,
            success: function(response) {
                if (response.total == 0) {
                    $("#ventana_edicion_directoPrecio").html("N/D €");
                    Swal.fire({
                        text: "No existe precio para este servicio en su tarifa.\nConsulte con su gestora en Impackta."
                    });
                    $("#cargando").hide();
                    $("#sombra").hide();
                } else {
                    var dato = {
                        "paradas": datos,
                        "totalKm": kmtot,
                        "totalTiempo": tiempotot,
                        "precio": response.total,
                        "servicio": $("#serviciosEdicionDirecto option:selected").attr("id"),
                        "foren": response.foren_id
                    };
                    $.ajax({
                        url: 'update_directoEdicion.php',
                        type: "POST",
                        data: dato,
                        success: function(response) {
                            $("#ventana_editar_parada_directo").hide();
                            modificarParadas(response.id);
                            abrir_ventana_seguimiento_directo(response.id);
                            $("#ventana_seguimiento_directo").hide();
                            $("#cargando").hide();
                            cargar_directos();
                        },
                        dataType: "JSON"
                    });
                }
                if (tipoDirecto == "FIJO") {
                    $("#ventana_edicion_directoPrecio").css("opacity", "0");
                } else {
                    $("#ventana_edicion_directoPrecio").css("opacity", "1");
                }
            },
            dataType: "JSON"
        });
    }

    function eliminarParadaDirecto(id) {
        if (confirm("Desea elimiar este destino?") == true) {
            var dato = {
                "id": id
            };

            $.ajax({
                url: 'eliminar_directolinea.php',
                type: 'POST',
                data: dato,
                success: function(response) {
                    if (response.status == "OK") {

                        var dato = {
                            "id": response.iddirecto
                        };

                        $.ajax({
                            url: 'cargar_directos_post_edicion.php',
                            type: 'POST',
                            data: dato,
                            success: function(response) {
                                recalcularDistancias(response);
                                Swal.fire({
                                    text: "Destino borrado con éxito."
                                });
                            },
                            dataType: "JSON"
                        });
                    } else {
                        Swal.fire({
                            text: response.error
                        });
                    }
                },
                dataType: "JSON"
            });
        }
    }

    function agregarParadaEdicionDirecto() {
        var id = $("#ventana_edicion_directo").attr("iddirecto");
        $("#ventana_edicion_directo").hide();
        $("#ventana_nuevo_destino_directoEdicion").fadeIn(100);

    }

    function nueva_direccion_destinoEdicion(codigo, destinatario, cp, poblacion, direccion, telefono, movil, email, observaciones, aviso_email, aviso_sms, guardar, origen, contacto, pais, bultos, descripcionMercancia) {
        var destinosDirectoTemp = [];
        var latitud = '41';
        var longitud = '2';
        var nota = 0;
        //comprobamos que todos los datos obligatrorios esten
        var sigue = false;
        var idd = 0;
        if (destinatario.trim().length > 0 && cp.trim().length > 0 && direccion.trim().length > 0 && movil.trim().length > 0) {
            sigue = true;
        }
        if (sigue) {
            $("#ventana_nuevo_destino_directoEdicion").fadeOut();
            var temp = [];
            temp.push(codigo);
            temp.push(destinatario);
            temp.push(cp);
            temp.push(poblacion);
            temp.push(direccion);
            temp.push(telefono);
            temp.push(movil);
            temp.push(email);
            temp.push(observaciones);
            temp.push(pais);

            if (aviso_sms == true) {
                temp.push('S');
            } else {
                temp.push('N');
            }

            if (aviso_email == true) {
                temp.push('S');
            } else {
                temp.push('N');
            }

            //idd = Math.floor(Math.random() * 899999) + 100000;
            idd = randomId();

            temp.push(idd);
            temp.push(contacto);
            temp.push("posicion");
            temp.push("nota");
            //destinosDirecto.push(temp);

            var direccionOrigen = direccion.replace(/[\/]+/g, "-");
            //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");
            var poblacionOrigen = poblacion.replace(/[\/]+/g, "-");
            $.ajax({
                url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cp + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                success: function(response) {
                    var coordenadas2 = response;
                    for (var i = 0; i < coordenadas2.features.length; i++) {
                        if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                            nota = parseFloat(coordenadas2.features[i].relevance);
                            latitud = coordenadas2.features[i].geometry.coordinates[1];
                            longitud = coordenadas2.features[i].geometry.coordinates[0];
                        }
                    }
                    temp[14] = '{"lat":' + latitud + ',"lon":' + longitud + '}';
                    temp[15] = nota;
                    temp.push(bultos);
                    temp.push(descripcionMercancia);
                    //destinosDirectoTemp.push(temp);
                    var dato = {
                        "destino": temp,
                        "id": $("#ventana_edicion_directo").attr("iddirecto")
                    }

                    $.ajax({
                        url: 'nuevo_destino_edicionDirecto.php',
                        data: dato,
                        type: "POST",
                        success: function(response) {
                            response.push(temp);
                            recalcularDistancias(response);
                            $("#ventana_nuevo_destino_directoEdicion").fadeOut(100);
                            $("#ventana_edicion_directo").fadeIn(100);
                        },
                        dataType: "json"
                    });

                },
                dataType: "json"
            });
            $("#sombra").hide();
        } else {
            Swal.fire({
                text: "Es obligatorio rellenar los campos:\n-Destinatario\n-Código postal y población\n-Dirección\n-Móvil"
            });
        }
    }

    $(document).ready(function() {
        $(document).click(function(e) {
            if (e.target.id != 'menu_individual_albaran' && e.target.id != 'boton_mostrar_menu_individual_directo' && e.target.id != 'boton_mostrar_menu_individual_directolinea' && e.target.id != 'boton_mostrar_menu_individual_directo_td') {
                document.getElementById("menu_individual_albaran").style.display = 'none';
                albaranOld = 0;
            }
        });
    });
    cambiarAjustesRecogidaDirecto(0);

    //graba un registro en la base de datos con los datos del cliente que acepto el cargo de anulacion del directo.
    function guardaRegistroClienteAceptaCargo(id, code, price) {
        var datos = {
            "id": id,
            "code": code,
            "precio": price
        };
        $.ajax({
            url: 'guarda_registro_cargo_directo.php',
            data: datos,
            success: function() {
                console.log("registro guardado con exito!");
            },
            dataType: "json"
        });
    }

    function abreMapaDireccion(lat, lon, id) {
        $("#sombra2").show();
        $('#cargando').show();
        $("#divMensajeroAsignadoDirecto").hide();
        var markerOrigenDirecto;
        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
        mapaMovilidad = new mapboxgl.Map({
            container: 'mapaMovilidad',
            style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b?optimize=true',
            center: [lon, lat],
            zoom: 4,
            minZoom: 4,
            interactive: true
        });
        mapaMovilidad.on('load', function() {

            var viewRoute = document.getElementById('verRutaDiv');

            //                 viewRoute.onclick = function() {
            //                     maxrequest +=100;
            //                     cargaRutaChofer();
            //                 }
            $("div[origen=origen]").remove();

            var marker = document.createElement('div');
            marker.className = 'markerDO';
            $(marker).attr("origen", "origen");
            $(marker).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -21px;text-align: center;margin-left: -13px;border-radius: 10px;background-color: #29C1F0;width: 55px;'>Origen</div>");

            var popIp = new mapboxgl.Popup({
                offset: 25
            }).setHTML("<div id='divPopUpOrigen' style='font-family:negrita; margin-bottom:3px; font-size:14px;'>" + nuevoDirectoOrigen + "</div><div style='cursor:pointer; text-decoration: underline; color:#1AC1F0; font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif; margin-bottom:3px;'>" + nuevoDirectoDireccionOrigen + ", " + nuevoDirectoCpOrigen + "</div><div style='font-size:14px; font-family:cuerpo, Arial, Helvetica, sans-serif;'></div>");

            // Create a new marker
            markerOrigenDirecto = new mapboxgl.Marker(marker)
                .setLngLat([-3, 40])
                .setPopup(popIp)
                .addTo(mapaMovilidad);

            // mapaMovilidad.flyTo({
            //     center: [truckLocation[0], truckLocation[1]],
            //     zoom: 14,
            //     bearing: 0,
            //     speed: 1.5, // make the flying slow
            //     curve: 1.5, // change the speed at which it zooms out
            //     easing: function(t) {
            //         return t;
            //     }
            // });

            // Create a circle layer
            // mapaMovilidad.addLayer({
            //     id: 'warehouse',
            //     type: 'circle',
            //     source: {
            //         data: warehouse,
            //         type: 'geojson'
            //     }
            // });

            // Create a symbol layer on top of circle layer
            //            mapaAuxiliar.addLayer({
            //                id: 'warehouse-symbol',
            //                type: 'symbol',
            //                source: {
            //                    data: warehouse,
            //                    type: 'geojson'
            //                },
            //                layout: {
            //                    'icon-image': 'grocery-15',
            //                    'icon-size': 1
            //                },
            //                paint: {
            //                    'text-color': '#3887be'
            //                }
            //            });

            //            mapaAuxiliar.addLayer({
            //                id: 'dropoffs-symbol',
            //                type: 'symbol',
            //                source: {
            //                    data: dropoffs,
            //                    type: 'geojson'
            //                },
            //                layout: {
            //                    'icon-allow-overlap': true,
            //                    'icon-ignore-placement': true,
            //                    'icon-image': 'marker-15',
            //                }
            //            });

            mapaMovilidad.addSource('route', {
                type: 'geojson',
                data: nothing
            });

            mapaMovilidad.addLayer({
                id: 'routeline-active',
                type: 'line',
                source: 'route',
                layout: {
                    'line-join': 'round',
                    'line-cap': 'round'
                },
                paint: {
                    'line-color': 'silver',
                    'line-width': [
                        "interpolate",
                        ["linear"],
                        ["zoom"],
                        12, 3,
                        22, 12
                    ]
                }
            }, 'waterway-label');

            mapaMovilidad.addLayer({
                id: 'routearrows',
                type: 'symbol',
                source: 'route',
                layout: {
                    'symbol-placement': 'line',
                    'text-field': '▶',
                    'text-size': [
                        "interpolate",
                        ["linear"],
                        ["zoom"],
                        12, 24,
                        22, 60
                    ],
                    'symbol-spacing': [
                        "interpolate",
                        ["linear"],
                        ["zoom"],
                        12, 30,
                        22, 160
                    ],
                    'text-keep-upright': false
                },
                paint: {
                    'text-color': '#3887be',
                    'text-halo-color': 'hsl(55, 11%, 96%)',
                    'text-halo-width': 3
                }
            }, 'waterway-label');

            var datosDelDirecto = {
                "id": id
            };


            $.ajax({
                url: "cargar_datos_seguimiento_directo.php",
                data: datosDelDirecto,
                type: "POST",
                success: function(response) {
                    $("#ventana_movilidad_directo").show();
                    mapaMovilidad.resize();
                    markerOrigenDirecto.setLngLat([response[0].longitud, response[0].latitud])
                    mapaMovilidad.flyTo({
                        center: [lon, lat],
                        zoom: 14,
                        bearing: 0,
                        speed: 1.5, // make the flying slow
                        curve: 1.5, // change the speed at which it zooms out
                        easing: function(t) {
                            return t;
                        }
                    });
                    var html = "";
                    for (var i = 0; i < response[1].length; i++) {
                        html = "<div style='float: left; width: 400px; margin-top: 15px;'>";
                        html += "   <div style='float: left; width:100%;'>";
                        html += "       <div style='float: left; width: 100%;'>";
                        html += "           <span style='color: #29C1F0; font-size: 16px;font-weight: 900;float: left;'>" + parseInt(i + 1) + ".</span><span style='float: left;'>" + response[1][i].destinatario + "</span>";
                        html += "           <div style='float: right; margin-left: 20px;'>";
                        html += "               <div style='height: 25px;width: 125px;float: right;margin-right: 25px;font-weight: 900;padding-top: 8px;text-align: center;margin-top: -7px;user-select: none; background-color: transparent; color: " + response[1][i].color + "; border: 1px solid " + response[1][i].color + "'>" + response[1][i].estado + "</div>"
                        html += "           </div>";
                        html += "       </div>";
                        html += "       <div style='float: left; width: 100%'>";
                        html += "           <span style='font-weight: 900'>Dirección: </span><span>" + response[1][i].direccion + ", " + response[1][i].codigopostal + ", " + response[1][i].poblacion + "</span>";
                        html += "       </div>";
                        html += "       <div style='float: left; width: 100%'>";
                        if (response[1][i].estado == "INCIDENCIA") {
                            html += "       <span style='font-weight: 900'>Incidencia: </span><span>" + response[1][i].incidencia + ", " + response[1][i].textolibre + "</span>";
                        }
                        if (response[1][i].estado == "FINALIZADO") {
                            var f = response[1][i].fecha;
                            f = f.split(" ");
                            var fecha = f[0];
                            fecha = fecha.split("-")[2] + "/" + fecha.split("-")[1] + "/" + fecha.split("-")[0] + " " + f[1];
                            html += "       <span style='font-weight: 900'>Entregado: </span><span>" + fecha + "</span>";
                        }
                        html += "       </div>";
                        html += "       <div style='float: left; width: 100%'>";
                        html += "           <span style='font-weight: 900'>Bultos: </span><span>" + response[1][i].bultos + "</span>";
                        html += "       </div>";
                        html += "   </div>";

                        html += "</div>";

                        var popup = new mapboxgl.Popup({
                            offset: 25
                        }).setHTML(html);
                        var el = document.createElement('div');
                        el.className = 'markerD';
                        $(el).append("<div style='display: block;color: white;font-size: 15px;position: relative;top: -30px;text-align: center;border-radius: 50%;background-color: #29C1F0;width: 20px;margin-left: 5px;'>" + parseInt(i + 1) + "</div>");
                        var marker = new mapboxgl.Marker(el)
                            .setLngLat([response[1][i].longitud, response[1][i].latitud])
                            .setPopup(popup)
                            .addTo(mapaMovilidad);

                        arrayMarkers.push(marker);
                    }

                    //Cargamos la posicion de chofer
                    $.ajax({
                        url: "carga_posicion_chofer.php",
                        data: datosDelDirecto,
                        type: "POST",
                        success: function(response) {
                            var el = document.createElement('div');
                            el.className = 'chofer';
                            var marker = new mapboxgl.Marker(el)
                                .setLngLat([response.longitud, response.latitud])
                                .addTo(mapaMovilidad);
                            markerChofer = marker;
                            // var newCoor = [];
                            arrayResponse = response.geometry;
                            arrayAuxResponse = response.geometry;

                            var routeGeoJSON = turf.featureCollection([turf.feature(response.geometry)]);
                            if (!response.geometry) {
                                routeGeoJSON = nothing;
                            } else {
                                mapaMovilidad.getSource('route')
                                    .setData(routeGeoJSON);
                            }
                            //cargaRutaChofer();

                        },
                        dataType: "json"
                    });

                    $('#cargando').hide();
                    $('#sombra').show();

                },
                dataType: "json"
            });
        });
    }

    function capitalize(s) {
        if (typeof s !== 'string') {
            return ''
        }
        return s.charAt(0).toUpperCase() + s.slice(1)
    }

    function moverMapaCentroMensajero(idMensajero) {
        //Cargamos la posicion de chofer
        var data = {
            "id": idMensajero
        };
        $.ajax({
            url: "carga_posicion_actual_chofer.php",
            data: data,
            type: "POST",
            success: function(response) {
                if (response.longitud == null || response.latitud == null) {
                    Swal.fire({
                        text: "Sin posición GPS"
                    });
                } else {
                    var el = document.createElement('div');
                    el.className = 'chofer';
                    var marker = new mapboxgl.Marker(el)
                        .setLngLat([response.longitud, response.latitud])
                        .addTo(mapaMovilidad);
                    //centramos el mapa
                    mapaMovilidad.flyTo({
                        center: [response.longitud, response.latitud],
                        zoom: 14,
                        bearing: 0,
                        speed: 1.5, // make the flying slow
                        curve: 1.5, // change the speed at which it zooms out
                        easing: function(t) {
                            return t;
                        }
                    });
                }

            },
            dataType: "json"
        });
    }

    function cambiar_fecha_hora_modificarDirecto(iddirecto) {
        var dato = {
            "id": iddirecto
        };
        var datosR, kms2, tiempo2, lat2, lon2, fecha2;
        var h = $("#horario_directoEdicion option:selected").text().trim().split("-")[0].split(":")[0];
        var m = $("#horario_directoEdicion option:selected").text().trim().split("-")[0].split(":")[1];
        var s = 00;
        var y = $("#input_fecha_edicionDirecto").val().split("/")[2];
        var mes = $("#input_fecha_edicionDirecto").val().split("/")[1];
        var d = $("#input_fecha_edicionDirecto").val().split("/")[0];

        var cambioHoy = new Date(y, mes - 1, d, h, m, s);
        if (cambioHoy <= hoy) {
            Swal.fire({
                text: "No puede cambiar un directo a fechas inferiores a hoy"
            });
        } else {

            $.ajax({
                url: 'cargar_datos_seguimiento_directo.php',
                type: 'POST',
                data: dato,
                success: function(response) {
                    kms2 = response[0].totalKMS;
                    tiempo2 = response[0].totalTiempo;
                    lat2 = response[0].latitud;
                    lon2 = response[0].longitud;
                    fecha2 = {
                        fecha: $("#input_fecha_edicionDirecto").val(),
                        hora: $("#horario_directoEdicion option:selected").text().trim().split("-")[0]
                    };
                    $.ajax({
                        url: 'cargar_directos_post_edicion.php',
                        type: 'POST',
                        data: dato,
                        success: function(response) {


                            datosR = response;

                            var datos = {
                                "tarifa": "<?php echo $_SESSION["tarifa_directo"] ?>",
                                "kms": kms2 * 1000,
                                "paradas": datosR.length - 1,
                                "tiempo": tiempo2,
                                "servicio": $("#serviciosEdicionDirecto option:selected").attr("id"),
                                "latOrigen": lat2,
                                "lonOrigen": lon2,
                                "datosParadas": JSON.stringify(datosR),
                                "datosRecogidaDirecto": JSON.stringify(fecha2),
                                "retorno": false,
                                "proveedor": nuevoDirectoProveedor,
                                "fuera_zona": origen_es_extraradio
                            };

                            $.ajax({
                                url: 'precio.php',
                                type: "GET",
                                data: datos,
                                success: function(response) {
                                    foren_id = response.foren_id;
                                    if (foren_id == "-1") {
                                        //error
                                        Swal.fire({
                                            text: "Imposible modificar fecha/hora.\nConsulte con su gestora en Impackta."
                                        });
                                    } else {
                                        //ok, modifica update
                                        var total = response.total
                                        var dato_nuevos = {
                                            "id": iddirecto,
                                            "foren": foren_id,
                                            "fecha": fecha2.fecha,
                                            "hora": fecha2.hora,
                                            "precio": total
                                        };
                                        $.ajax({
                                            url: 'update_fecha_hora_directo.php',
                                            type: "POST",
                                            data: dato_nuevos,
                                            success: function(response1) {

                                                if (response.permiso_cliente_precio == "1") {
                                                    if (response.permiso_servicio_precio == "1") {
                                                        $("#ventana_edicion_directoPrecio").html(total.toFixed(2) + " €");
                                                    } else {
                                                        $("#ventana_edicion_directoPrecio").html("-- €");
                                                    }
                                                } else {
                                                    $("#ventana_edicion_directoPrecio").html("-- €");
                                                }
                                                if (tipoDirecto == "FIJO") {
                                                    $("#ventana_edicion_directoPrecio").css("opacity", "0");
                                                } else {
                                                    $("#ventana_edicion_directoPrecio").css("opacity", "1");
                                                }
                                                cargar_directos();
                                            },
                                            dataType: "JSON"
                                        });
                                    }
                                },
                                dataType: "JSON"
                            });
                        },
                        dataType: "JSON"
                    });
                },
                dataType: "JSON"
            });
        }
    }

    function pre_grabarNuevoDirecto() {
        //mostramos, si es necesario el formulario con el detalle. Obligamos a dar OK
        var requireConfirmation = false;
        var datoPermiso = {
            "servicio": servicioDirecto
        };
        $.ajax({
            url: "permiso_mostrar_precio.php",
            data: datoPermiso,
            type: "POST",
            success: function(response) {
                if (response.permiso_cliente_precio == "1") {
                    requireConfirmation = true;
                    if (response.permiso_servicio_precio == "1") {
                        requireConfirmation = true;
                    } else {
                        requireConfirmation = false;
                    }
                } else {
                    requireConfirmation = false;
                }

                if (requireConfirmation) {
                    //mostramos el formulario con el desglose de precios
                    muestraDetalle(foren_id);
                } else {
                    //grabarNuevoDirecto();
                }
            },
            dataType: "json"
        })
    }


    function marcarMapa() {
        $.ajax({
            url: "mostrar_zonas_directo.php",
            type: "POST",
            success: function(response) {
                //console.log(response);
                mapaAuxiliar.addSource("maine", {
                    "type": "geojson",
                    "data": {
                        "type": "FeatureCollection",
                        "features": response

                    }
                });
                mapaAuxiliar.addLayer({
                    "id": "maine",
                    "type": "fill",
                    "source": "maine",
                    "layout": {},
                    "paint": {
                        "fill-color": "#415",
                        "fill-opacity": 0.2,
                        "fill-outline-color": "rgba(0, 0, 0, 1)"
                    }
                });
            },
            dataType: "json"

        })

        $.ajax({
            url: "mostrar_zonas_directo2.php",
            type: "POST",
            success: function(response) {
                //console.log(response);
                mapaAuxiliar.addSource("maine2", {
                    "type": "geojson",
                    "data": {
                        "type": "FeatureCollection",
                        "features": response

                    }
                });
                mapaAuxiliar.addLayer({
                    "id": "maine2",
                    "type": "fill",
                    "source": "maine2",
                    "layout": {},
                    "paint": {
                        "fill-color": "#851",
                        "fill-opacity": 0.2,
                        "fill-outline-color": "rgba(0, 0, 0, 1)"
                    }
                });
            },
            dataType: "json"

        })
    }

    function cargarHorarioDisponible(es_a_futuro) {
        console.log(horaPHP);
        console.log(minutoPHP);

        $("#nuevo_directo_fecha").off("change");
        $("#nueva_recogida_horario1_desde1").html("");
        $.ajax({
            url: "cargar_horarios_disponibles.php",
            type: "POST",
            async: true,
            success: function(response) {
                horaPHP = response.hora;
                minutoPHP = response.minutos;
                var options = "";
                var contador = 0;

                if (es_a_futuro == true || origen_es_extraradio == true) {
                    for (var a = 0; a < response.horarios.length; a++) {
                        options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                        contador++;
                    }
                } else {
                    for (var a = 0; a < response.hoy.horarios.length; a++) {
                        var horaT = parseInt(response.hoy.control[a].split(":")[0]);
                        var minT = parseInt(response.hoy.control[a].split(":")[1]);
                        if ((horaPHP < horaT) || (horaPHP == horaT && minutoPHP < minT)) {
                            contador++;
                            options += "<option value='" + (a + 1) + "'>" + response.hoy.horarios[a] + "</option>";
                        }
                    }
                }

                //                    for (var a = 0; a < response.horarios.length; a++) {
                //                        var horaT = parseInt(response.control[a].split(":")[0]);
                //                        var minT = parseInt(response.control[a].split(":")[1]);
                //                        if (origen_es_extraradio == true) {
                //                            options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                //                        } else {
                //                            if (es_a_futuro == true) {
                //                                options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                //                                contador++;
                //                            } else {
                //                                if ((horaPHP < horaT) || (horaPHP == horaT && minutoPHP < minT)) {
                //                                    contador++;
                //                                    options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                //                                }
                //                            }
                //
                //                        }
                //                    }
                if (contador == 0 && origen_es_extraradio != true) {
                    cambiarAjustesRecogidaDirecto(1);
                    for (var a = 0; a < response.horarios.length; a++) {
                        contador++;
                        options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                    }
                    $("#fecha_hora_servicio_directo_programar").prop("checked", "checked");
                    $("#fecha_hora_servicio_directo_ahora").prop("disabled", "disabled");
                    $("#fecha_hora_servicio_directo_ahora").change(function() {
                        //nada
                    })
                    $("label[for=fecha_hora_servicio_directo_ahora]").css("color", "silver");
                    $("label[for=fecha_hora_servicio_directo_ahora]").css("cursor", "not-allowed");

                }
                $("#nueva_recogida_horario1_desde1").html(options);

                if (origen_es_extraradio == true) {
                    setTimeout(function() {
                        cambiarAjustesRecogidaDirecto(1);
                    }, 1000)

                    $("#nuevo_directo_fecha").datepicker("destroy");
                    $("#nuevo_directo_fecha").datepicker({
                        closeText: 'Cerrar',
                        prevText: '&#x3c;Ant',
                        nextText: 'Sig&#x3e;',
                        currentText: 'Hoy',
                        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                        ],
                        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                            'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                        ],
                        dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                        dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                        dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                        weekHeader: 'Sm',
                        dateFormat: 'dd/mm/yy',
                        firstDay: 1,
                        isRTL: false,
                        showMonthAfterYear: false,
                        yearSuffix: '',
                        minDate: "+1D",
                        maxDate: "+10D"
                    });
                    //var nuevaFecha = $('#nuevo_directo_fecha').datepicker('getDate', '+1d');
                    //nuevaFecha.setDate(nuevaFecha.getDate() + 1);
                    //$("#nuevo_directo_fecha").datepicker('setDate', nuevaFecha);
                    //$("#nueva_recogida_horario1_desde1").find('option:eq(0)').prop('selected', true);
                    $("#nueva_recogida_horario1_desde1 option").each(function(i, el) {
                        if ($(this).html() == datosRecogidaDirecto.hora) {
                            $(this).attr("selected", "selected");
                        }
                    });




                    /***************************************
                     *        FRANC PARCHE 29/07/20        * 
                     ***************************************/
                    datosRecogidaDirecto.hora = $("#nueva_recogida_horario1_desde1 option:selected").html();
                    //****************************************



                    $("#nuevo_directo_fecha").off("change");
                } else {
                    var ok = 0;
                    $("#nueva_recogida_horario1_desde1 option").each(function(i, el) {
                        if ($(this).html() == datosRecogidaDirecto.hora) {
                            $(this).attr("selected", "selected");
                            ok = 1;
                        }
                    });

                    if (ok == 0) {
                        $("#nueva_recogida_horario1_desde1 option:lt(0)").attr("selected", "selected");
                    }
                    datosRecogidaDirecto.hora = $("#nueva_recogida_horario1_desde1 option:selected").html();

                    $("#nuevo_directo_fecha").datepicker("destroy");
                    $("#nuevo_directo_fecha").datepicker({
                        closeText: 'Cerrar',
                        prevText: '&#x3c;Ant',
                        nextText: 'Sig&#x3e;',
                        currentText: 'Hoy',
                        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                        ],
                        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                            'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                        ],
                        dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                        dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                        dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                        weekHeader: 'Sm',
                        dateFormat: 'dd/mm/yy',
                        firstDay: 1,
                        isRTL: false,
                        showMonthAfterYear: false,
                        yearSuffix: '',
                        minDate: 0,
                        maxDate: "+10D"
                    });
                    if (contador > 0) {
                        $("#nuevo_directo_fecha").on({
                            change: function() {
                                //si la fecha seleccionada es mayor a hoy, printo todo el horario
                                var tiempoSeleccionado = $('#nuevo_directo_fecha').datepicker('getDate', '+1d');
                                if (parseInt(tiempoSeleccionado.yyyymmdd()) > parseInt(hoy.yyyymmdd())) {
                                    cargarHorarioDisponible(true);
                                } else {
                                    cargarHorarioDisponible();

                                }
                                //                                    setTimeout(function () {
                                //                                        datosRecogidaDirecto.hora = $("#nueva_recogida_horario1_desde1 option:selected").html();
                                //                                    }, 550);
                            }
                        });
                    }

                }
            },
            dataType: "json"
        });
    }

    function cargarHorarioDisponibleEdicion(es_a_futuro, edicion, servicio_param) {
        var extra = false;
        var hora_seleccionada = $("#horario_directoEdicion option:selected").html();
        servicioTemp = $("#serviciosEdicionDirecto option:selected").attr("id");
        if (edicion == true) {
            servicioTemp = servicio_param;
        }
        var parametros = {
            "origenLat": origen_edicion_lat,
            "origenLon": origen_edicion_lon,
            "proveedor": directo_proveedor_edicion,
            "servicio": servicioTemp
        };
        $.ajax({
            data: parametros,
            url: 'calcular_origen_extraradio.php',
            type: 'post',
            success: function(response) {
                extra = parseInt(response.es_extraradio);

                $("#horario_directoEdicion").html("");
                $.ajax({
                    url: "cargar_horarios_disponibles.php",
                    type: "POST",
                    success: function(response) {
                        var options = "";
                        var contador = 0;
                        for (var a = 0; a < response.horarios.length; a++) {
                            var horaT = parseInt(response.control[a].split(":")[0]);
                            var minT = parseInt(response.control[a].split(":")[1]);
                            if (extra == 1) {
                                options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                            } else {
                                if (es_a_futuro == true) {
                                    options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                                    contador++;
                                } else {
                                    if ((horaPHP < horaT) || (horaPHP == horaT && minutoPHP < minT)) {
                                        contador++;
                                        options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                                    }
                                }

                            }
                        }
                        if (contador == 0 && extra != 1) {
                            //cambiarAjustesRecogidaDirecto(1);
                            for (var a = 0; a < response.horarios.length; a++) {
                                contador++;
                                options += "<option value='" + (a + 1) + "'>" + response.horarios[a] + "</option>";
                            }
                            //                        $("#fecha_hora_servicio_directo_programar").prop("checked", "checked");
                            //                        $("#fecha_hora_servicio_directo_ahora").prop("disabled", "disabled");
                            //                        $("#fecha_hora_servicio_directo_ahora").change(function () {
                            //                            //nada
                            //                        })
                            //                        $("label[for=fecha_hora_servicio_directo_ahora]").css("color", "silver");
                            //                        $("label[for=fecha_hora_servicio_directo_ahora]").css("cursor", "not-allowed");

                        }
                        $("#horario_directoEdicion").html(options);

                        if (extra == 1) {
                            $("#input_fecha_edicionDirecto").datepicker("destroy");
                            $("#input_fecha_edicionDirecto").datepicker({
                                closeText: 'Cerrar',
                                prevText: '&#x3c;Ant',
                                nextText: 'Sig&#x3e;',
                                currentText: 'Hoy',
                                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                                ],
                                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                                ],
                                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                                dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                                weekHeader: 'Sm',
                                dateFormat: 'dd/mm/yy',
                                firstDay: 1,
                                isRTL: false,
                                showMonthAfterYear: false,
                                yearSuffix: '',
                                minDate: "+1D",
                                maxDate: "+10D"
                            });
                            //var nuevaFecha = $('#nuevo_directo_fecha').datepicker('getDate', '+1d');
                            //nuevaFecha.setDate(nuevaFecha.getDate() + 1);
                            //$("#nuevo_directo_fecha").datepicker('setDate', nuevaFecha);
                            //$("#nueva_recogida_horario1_desde1").find('option:eq(0)').prop('selected', true);
                            $("#horario_directoEdicion option").each(function(i, el) {

                                if ($(this).html().trim() == hora_seleccionada) {
                                    $(this).attr("selected", "selected").prop("selected", "selected");
                                }
                            });


                            //$("#nuevo_directo_fecha").off("change");
                        } else {
                            $("#horario_directoEdicion option").each(function(i, el) {
                                if ($(this).html() == hora_seleccionada) {
                                    $(this).attr("selected", "selected");
                                }
                            });
                            $("#fecha_hora_servicio_directo_ahora").removeAttr("disabled");
                            $("#fecha_hora_servicio_directo_ahora").removeProp("disabled");
                            $("label[for=fecha_hora_servicio_directo_ahora]").css({
                                "cursor": "pointer",
                                "color": "#636365"
                            });
                            $("#input_fecha_edicionDirecto").datepicker("destroy");
                            $("#input_fecha_edicionDirecto").datepicker({
                                closeText: 'Cerrar',
                                prevText: '&#x3c;Ant',
                                nextText: 'Sig&#x3e;',
                                currentText: 'Hoy',
                                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                                ],
                                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                                ],
                                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                                dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                                weekHeader: 'Sm',
                                dateFormat: 'dd/mm/yy',
                                firstDay: 1,
                                isRTL: false,
                                showMonthAfterYear: false,
                                yearSuffix: '',
                                minDate: 0,
                                maxDate: "+10D"
                            });
                            if (contador > 0) {
                                $("#input_fecha_edicionDirecto").on({
                                    change: function() {
                                        //si la fecha seleccionada es mayor a hoy, printo todo el horario
                                        var tiempoSeleccionado = $('#input_fecha_edicionDirecto').datepicker('getDate', '+1d');
                                        if (parseInt(tiempoSeleccionado.yyyymmdd()) > parseInt(hoy.yyyymmdd())) {
                                            cargarHorarioDisponibleEdicion(true);
                                        } else {
                                            cargarHorarioDisponibleEdicion();
                                        }
                                    }
                                });
                            }

                        }
                    },
                    dataType: "json"
                });




            },
            dataType: "JSON"
        });
    }

    Date.prototype.yyyymmdd = function() {
        var mm = this.getMonth() + 1; // getMonth() is zero-based
        var dd = this.getDate();

        return [this.getFullYear(),
            (mm > 9 ? '' : '0') + mm,
            (dd > 9 ? '' : '0') + dd
        ].join('');
    };

    //cuando keyup (!= enter) en buscador direcciones origen
    function buscar_origen_nuevo_envio(buscar, origen) {
        if (origen == "" || origen == undefined) {
            origen = nuevo_envio_origen;
        }
        var n = buscar.trim().length;
        var html = "";
        //direcciones de origen
        if (n > 1 && n < 5) {
            for (var i = 0; i < direccionesOrigen.length; i++) {
                html = html + "<div class='seleccion_lista' style='font-style: italic;' onclick=\"seleccionar_direccion_origen('" + direccionesOrigen[i][0] + "', '" + origen + "', true)\"><div style='float: left'>" + capitalize(direccionesOrigen[i][0]) + " - " + capitalize(direccionesOrigen[i][1]) + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + capitalize(direccionesOrigen[i][4]) + ", " + capitalize(direccionesOrigen[i][3]) + ")</div><div style='float: right;font-size: 10px'>(Direccion de origen)</div></div>"
            }
        } else {
            $("#" + origen).hide();
        }

        if (direccionesHabituales.length > 0) {
            if (n > 1) {
                var found = false;
                var i = 0;
                var contador = 0;
                while (i < direccionesHabituales.length && contador < 50) {
                    if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        var codigo = direccionesHabituales[i][1];
                        var nombre = direccionesHabituales[i][2];
                        var direccion = direccionesHabituales[i][3];
                        var poblacion = direccionesHabituales[i][4];
                        html = html + "<div class='seleccion_lista' onclick=\"seleccionar_direccion_origen('" + direccionesHabituales[i][0] + "', '" + origen + "', false)\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ", " + poblacion + ")</div></div>"
                        contador++;
                        found = true;
                    }
                    i++;
                }
            } else {
                document.getElementById(origen).style.display = "none";
            }

            if (html == "") {
                document.getElementById(origen).style.display = "none";
            } else {
                document.getElementById(origen).style.display = "block";
                document.getElementById(origen).innerHTML = html;
            }
        }

    }

    //cuando keyup (== enter) en buscador direcciones origen
    function seleccionar_origen_intro() {
        $("#editar_remitente_cp_d").focus();
    }

    function ponOrigenEscrito() {
        //IGDI-113-Directos
        guardaInfoBultos();

        var error = "";
        if ($("#editar_remitente_remitente_d").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Remitente' ";
        }
        if ($("#editar_remitente_cp_d").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Código postal' ";
        }
        if ($("#editar_remitente_poblacion_d").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Población' ";
        }
        if ($("#editar_remitente_direccion_d").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Dirección' ";
        }

        //IGDI-113 (Directos)
        if ($("#numeroBultosPaquete_d").val().trim().length == 0 && ($("#numeroBultosPalet_d").val().trim() == "" || parseInt($("#numeroBultosPalet_d").val()) == 0)) {
            error = "Debe informar por lo menos el campo de origen 'Nº Bultos'";
        }

        if ($("#pesoPaquetes_d").val().trim().length == 0 && $("#numeroBultosPaquete_d").val().trim().length > 0) {
            error = "Debe informar el campo de origen 'Peso total'";
        }

        if ($("#numeroBultosPalet_d").val().trim() == "" || parseInt($("#numeroBultosPalet_d").val()) == 0) {
            //nada, esta a 0 o en blanco y no sera necesario docuemntar nada mas.
        } else {
            //miramos si las alturas y los pesos estan documentados
            if ($("#todosPaletsIguales").is(":checked")) {
                if ($("#pesoPalets_d1").val().trim().length == 0 || $("#altoPalets_d1").val().trim().length == 0) {
                    error = "Debe informar el campo de origen 'Peso palet' y 'Altura palet'";
                }
            } else {
                for (let index = 0; index < arrayDeBultos.palets.cantidad; index++) {
                    if ($("#altoPalets_d" + (index + 1)).val().trim().length == 0 || $("#pesoPalets_d" + (index + 1)).val().trim().length == 0) {
                        error = "Debe informar el campo de origen 'Peso palet' y 'Altura palet'";
                    }
                }
            }
        }

        //IGDI-113 (Directos)
        if (!allowGrabarDirecto) {
            Swal.fire({
                text: "La mercancía supera las dimensiones permitidas o el peso maximo permitido para este servício</br>Para realizar un servício especial, por favor, póngase en contacto con:</br><a href='mailto:comercial@impackta.com'>comercial@impackta.com</a>"
            }).then((result) => {
                nuevo_envio_scroll(0, true);
                return;
            });
        }

        if (error != "") {
            Swal.fire({
                text: error
            }).then((result) => {
                nuevo_envio_scroll(0, true);
            });
        } else {
            seleccionar_direccion_origen();
            $("#editar_remitente_remitente_d_show").val($("#editar_remitente_direccion_d").val() + ", " + $("#editar_remitente_cp_d").val() + ", " + $("#editar_remitente_poblacion_d").val());
            $("#ventana_directoNuevo_origen").hide();
            $("#sombra").fadeOut(500);
        }
    }

    function subir_fichero_directo() {
        $('#cargando').fadeIn(100);

        var formData = new FormData(document.getElementById("formulario_importar_envios"));

        $.ajax({
            url: "subir_fichero_directo.php",
            type: "post",
            dataType: "html",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response[0] == true) {
                    importar_directo();
                } else {
                    Swal.fire({
                        text: "No se ha podido subir el fichero correctamente al servidor."
                    });
                }
            },
            dataType: "json"
        })
    }

    var paradas = {};
    var inicial = true;
    var finalizado = true;
    var pendiente = true;
    var incidencia = true;

    function modificar_fechas() {
        for (parada in paradas) {
            paradas[parada].marker.remove();
        }

        paradas = {};
    }

    function cargar_coordenadas_paradas() {

        var fecha = document.getElementById('filtro_fecha').value;

        var parametros = {
            "fecha": fecha,
            "tipo": tipoDirecto
        };

        $.ajax({
            data: parametros,
            url: 'config_mensajeros.php?tipo=json_paradas&id=<?php echo $_SESSION["idCliente"]; ?>',
            type: 'post',
            success: function(response) {
                for (i = 0; i < response.length; i++) {
                    var latitud = parseFloat(response[i][8]);
                    var longitud = parseFloat(response[i][9]);

                    if (paradas[response[i][0]] == undefined) {
                        var punto = "pendiente.png";
                        var color = "#ffc900";

                        punto = "punto_pendiente.png";

                        if (response[i][3].toUpperCase() == "FINALIZADO") {
                            punto = "punto_client.png";
                            color = "#b4d143";
                        } else if (response[i][3].toUpperCase() == "INCIDENCIA" || response[i][3].toUpperCase() == "ANULADO") {
                            punto = "punto_incidencia.png";
                            color = "#ea7777";
                        }

                        var el = document.createElement('div');
                        el.id = 'parada_' + response[i][0];
                        el.className = 'marker_filtro';
                        el.style.backgroundImage = "url('img/" + punto + "')";

                        var html = "<div style='float:left; width:470px;'>";
                        html += "<div style='float:left; width:100%;'>";
                        html += "<div style='float:left;'><strong style='font-weight: 900;'>" + response[i][4] + "</strong></div>";
                        html += "<div style='float:right; margin-left:20px; padding: 5px 10px 5px 10px; color:" + color + ";  border: 1px solid " + color + ";'><strong>" + response[i][3] + "</strong></div>";
                        html += "</div>";

                        html += "<div style='float:left; width:100%;'><strong style='font-weight: 900;'>Población: </strong>" + response[i][5] + ", " + response[i][6] + "</div>";
                        html += "<div style='float:left; width:100%;'><strong style='font-weight: 900;'>Dirección: </strong>" + response[i][7] + "</div>";
                        html += "<div style='float:left; width:100%;'><strong style='font-weight: 900;'>Telf. </strong>" + response[i][12] + "</div>";
                        html += "<div style='float:left; width:100%;'><strong style='font-weight: 900;'>Bultos: </strong>" + response[i][14] + "</div>";

                        html += "<div style='float:left; width:100%;'><strong style='font-weight: 900;'>" + response[i][3] + " </strong>" + response[i][13] + "</div>";
                        //html += "<div style='float:left; width:100%;'><strong style='font-weight: 900;'>Mensajero: </strong>" + response[i][11] + "</div>";

                        html += "</div>";

                        var popup = new mapboxgl.Popup({
                                offset: 40
                            })
                            .setHTML(html);
                        var marker = new mapboxgl.Marker(el);
                        marker.setLngLat([longitud, latitud]);
                        marker.addTo(mapaAuxiliar);
                        marker.setPopup(popup);

                        var temp = {};
                        temp.id = response[i][0];
                        temp.tipo = response[i][1];
                        temp.empresa = response[i][2];
                        temp.estado = response[i][3];
                        temp.remitente = response[i][4];
                        temp.cp = response[i][5];
                        temp.poblacion = response[i][6];
                        temp.direccion = response[i][7];
                        temp.latitud = response[i][8];
                        temp.longitud = response[i][9];
                        temp.idMensajero = response[i][10];
                        temp.mensajero = response[i][11];
                        temp.id_directo = response[i][15];
                        temp.marker = marker;
                        paradas[response[i][0]] = temp;
                    } else {
                        if (paradas[response[i][0]].estado != response[i][3]) {
                            var punto = "punto_pendiente.png";

                            if (response[i][3].toUpperCase() == "FINALIZADO") {
                                punto = "punto_client.png";
                            } else if (response[i][3].toUpperCase() == "INCIDENCIA" || response[i][3].toUpperCase() == "ANULADO") {
                                punto = "punto_incidencia.png";
                            }


                            var html = "<div><strong>" + response[i][4] + "</strong></div>";
                            html += "<div>" + response[i][5] + ", " + response[i][6] + "</div>";
                            html += "<div>" + response[i][7] + "</div>";

                            html += "<div>" + response[i][10] + " - " + response[i][11] + "</div>";
                            html += "<div>" + response[i][3] + "</div>";


                            var popup = new mapboxgl.Popup({
                                    offset: 40
                                })
                                .setHTML(html);


                            paradas[response[i][0]].marker.setPopup(popup);

                            document.getElementById("parada_" + response[i][0]).style.backgroundImage = "url('img/" + punto + "')";
                        }
                    }

                }

                if (inicial === true) {
                    inicial = false;
                    centrar_mapa();
                }

                //var html = '<select id="mensajero" name="mensajero" style="float:left;" onchange="estado_parada(this.value)">';
                //html += '<option value="0" ';

                //                    if(idMensajero == 0)
                //                    {
                //                        html += 'selected';
                //                    }

                //                    for (parada in paradas)
                //                    {                                        
                //                        var existe = false;
                //                        var i = 0;
                //
                //                        while(i<mensajeros.length && existe == false)
                //                        {
                //                            if(mensajeros[i][0] == paradas[parada].idMensajero)
                //                            {
                //                                existe = true;
                //                            }
                //
                //                            i = i + 1;
                //                        }
                //
                //
                //                        if(existe == false && paradas[parada].idMensajero != '')
                //                        {
                //                            var mensajero = new Array();
                //                            mensajero.push(paradas[parada].idMensajero);
                //                            mensajero.push(paradas[parada].mensajero);
                //
                //                            mensajeros.push(mensajero);
                //                        }                                                                                                 
                //                    }
                //
                //
                //                    html += '>Todos</option>';



                //                    for(i=0;i<mensajeros.length;i++)
                //                    {
                //
                //                        html += '<option value="'+ mensajeros[i][0] +'"';
                //
                //                        if(idMensajero == mensajeros[i][0])
                //                        {
                //                            html += 'selected';
                //                        }
                //
                //                        html += '>'+ mensajeros[i][1] +'</option>';          
                //
                //                    }
                //
                //
                //
                //
                //                    html += "</select>";
                //
                //
                //                    document.getElementById('select_mensajeros').innerHTML = html;



            },
            dataType: "json"
        });
    }

    function centrar_mapa() {
        var coordinates = new Array();
        var parada;
        for (parada in paradas) {
            if (document.getElementById("parada_" + paradas[parada].id).style.visibility == "visible" || document.getElementById("parada_" + paradas[parada].id).style.visibility == "") {
                var coordenada = new Array();
                coordenada.push(paradas[parada].marker._lngLat.lng);
                coordenada.push(paradas[parada].marker._lngLat.lat);

                coordinates.push(coordenada);
            }
        }

        if (coordinates.length > 1) {
            var coordinatesFit = coordinates;
            var bounds = coordinatesFit.reduce(function(bounds, coord) {
                return bounds.extend(coord);
            }, new mapboxgl.LngLatBounds(coordinatesFit[0], coordinatesFit[1]));

            mapaAuxiliar.fitBounds(bounds, {
                padding: 120
            });
        } else if (coordinates.length = 1) {
            mapaAuxiliar.flyTo({
                center: coordinates[0],
                zoom: 15
            });
        }
    }

    function estado_parada(id) {
        idMensajero = id;
        document.getElementById('filtro_finalizado').innerHTML = '<img src="img/desactivado.png" border="0">';
        document.getElementById('filtro_pendiente').innerHTML = '<img src="img/desactivado.png" border="0">';
        document.getElementById('filtro_incidencia').innerHTML = '<img src="img/desactivado.png" border="0">';

        if (finalizado == true) {
            document.getElementById('filtro_finalizado').innerHTML = '<img src="img/activado_finalizado.png" border="0">';
        }


        if (pendiente == true) {
            document.getElementById('filtro_pendiente').innerHTML = '<img src="img/activado_pendiente.png" border="0">';
        }


        if (incidencia == true) {
            document.getElementById('filtro_incidencia').innerHTML = '<img src="img/activado_incidencia.png" border="0">';
        }

        if (idMensajero == 0) {
            for (parada in paradas) {
                var mostrar = true;

                if (paradas[parada].estado.toUpperCase() == "FINALIZADO" && finalizado == false) {
                    mostrar = false;
                }

                if ((paradas[parada].estado.toUpperCase() == "INCIDENCIA" || paradas[parada].estado.toUpperCase() == "ANULADO") && incidencia == false) {
                    mostrar = false;
                }

                if (paradas[parada].estado.toUpperCase() != "INCIDENCIA" && paradas[parada].estado.toUpperCase() != "ANULADO" && paradas[parada].estado.toUpperCase() != "FINALIZADO" && pendiente == false) {
                    mostrar = false;
                }

                if (mostrar == true) {
                    document.getElementById("parada_" + paradas[parada].id).style.visibility = "visible";
                } else {
                    document.getElementById("parada_" + paradas[parada].id).style.visibility = "hidden";
                }
            }
        }
        centrar_mapa();
    }

    function modificar_id_directo_filtro() {
        var id = parseInt($("#filtro_id_directo").val());
        if ($("#filtro_id_directo").val() == "") {
            for (parada in paradas) {
                document.getElementById("parada_" + paradas[parada].id).style.visibility = "visible";
            }
        } else {
            for (parada in paradas) {
                var mostrar = false;

                if (paradas[parada].id_directo == id) {
                    mostrar = true;
                }

                if (mostrar == true) {
                    document.getElementById("parada_" + paradas[parada].id).style.visibility = "visible";
                } else {
                    document.getElementById("parada_" + paradas[parada].id).style.visibility = "hidden";
                }
            }
        }
        centrar_mapa();
    }

    function cambiaPestana(tipoPestana) {
        destinosDirecto_fijo = [];
        destinosDirecto = [];
        dibujarNuevoDestino_fijo();
        dibujarNuevoDestino();
        if (parseInt(tipoPestana) == 1) {
            $("#pestanaMd").removeClass("tab_seleccionado");
            $("#pestanaMd").addClass("tab_no_seleccionado");
            $("#pestanaPaP").addClass("tab_seleccionado");
            $("#pestanaPaP").removeClass("tab_no_seleccionado");
            tipoDirecto = "NORMAL";
            cargar_directos();
            $("#tituloCargarDirectos").html("Servicios directos esporádicos");
        } else if (parseInt(tipoPestana) == 2) {
            $("#pestanaMd").removeClass("tab_no_seleccionado");
            $("#pestanaMd").addClass("tab_seleccionado");
            $("#pestanaPaP").addClass("tab_no_seleccionado");
            $("#pestanaPaP").removeClass("tab_seleccionado");
            $("#tituloCargarDirectos").html("Servicios directos fijos");
            if (idaYvuelta) {
                toggleIdaYVuelta();
            }
            tipoDirecto = "FIJO";
            cargar_directos();
        }
        cargar_coordenadas_paradas();
        modificar_fechas();
        mostrarMenu(tipoPestana);
    }

    function mostrarMenu(tipoMenu) {
        if (parseInt(tipoMenu) == 1) {
            $("#nuevo_envio_paso_fijo").hide();
            $("#nuevo_envio_paso").show();
        } else if (parseInt(tipoMenu) == 2) {
            $("#nuevo_envio_paso_fijo").show();
            $("#nuevo_envio_paso").hide();
            compruebaServiciosContratados();
        }
    }

    function muestraMenuContrato() {
        $("#sombra").show();
        $("#contrata").show();
    }

    var array_dias_con_servicio = [];
    //comprueba si tenemos un servicio contratado, muestra el calendario si es asi.
    function compruebaServiciosContratados() {
        $.ajax({
            url: "carga_fechas_directos_fijos.php",
            success: function(response) {
                array_dias_con_servicio = response;
                if (array_dias_con_servicio.length > 0) {
                    muestraCalendario();
                }
            },
            dataType: "json"
        });
    }

    var nuevaRecogidaDia = <?php echo date("d") ?>;
    var nuevaRecogidaMes = <?php echo date("m") ?>;
    var nuevaRecogidaAno = <?php echo date("Y") ?>;
    var diaActual = <?php echo date("d") ?>;
    var mesActual = <?php echo date("m") ?>;
    var anoActual = <?php echo date("Y") ?>;

    function muestraCalendario() {
        crear_calendario(nuevaRecogidaMes, nuevaRecogidaAno);
        $("#divCalendario").show();
        $("#divCalendario_padre").show();
        $("#nuevo_envio_paso_fijo").hide();
    }


    function crear_calendario(mes, ano) {
        if (mes == 13) {
            mes = 1;
            ano = ano + 1;
        } else if (mes == 0) {
            mes = 12;
            ano = ano - 1;
        }

        m = mes;
        a = ano;

        //CALCULO EL DIA DE LA SEMANA DEL DIA 1 DEL MES SELECCIONADO
        var diaMinimo = new Date(ano, mes - 1, 1);
        var semana = diaMinimo.getDay();
        var meses = new Array("", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
        var diasMes = new Array("", 31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
        var diaMaximo = diasMes[mes];
        //SI EL AÑO ES BISIESTO FEBRERO TIENE 29 DIAS
        if (mes == 2 && (((ano % 4 == 0) && (ano % 100 != 0)) || (ano % 400 == 0))) {
            diaMaximo = 29;
        }
        if (semana == 0) {
            semana = 7;
        }
        var html = "";
        var diaSemana = 1;
        var d = 0;
        var aa, bb, cc;
        aa = "<div style='float:left; margin-bottom: 20px; font-family:\"negrita\"'><strong>" + meses[mes] + " " + ano + "</strong></div>";
        var x = mes - 1;
        bb = "<div style='float:left; width: 30px; text-align: center; margin-bottom: 20px; cursor:pointer' onclick='crear_calendario(" + x + "," + ano + ");'><img src='img/izq.png' width='10' height='17' /></div>";
        x = mes + 1;
        cc = "<div style='float:left; width: 30px; text-align: center; margin-bottom: 20px; cursor:pointer' onclick='crear_calendario(" + x + "," + ano + ");'><img src='img/der.png' width='10' height='17' /></div>";
        html += bb + aa + cc;
        html += "<div style='float:left; font-size:12px;'>";
        html += "<div style='float:left; width: 51px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>L</div>";
        html += "<div style='float:left; width: 51px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>M</div>";
        html += "<div style='float:left; width: 51px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>X</div>";
        html += "<div style='float:left; width: 51px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>J</div>";
        html += "<div style='float:left; width: 51px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>V</div>";
        html += "<div style='float:left; width: 51px; margin-bottom: 30px; text-align:center; color:#1ac1f0;'>S</div>";
        html += "<div style='float:left; width: 51px;  margin-bottom: 30px; text-align:center; color:#1ac1f0;'>D</div>";
        while (d < diaMaximo) {
            if (diaSemana == semana || d >= 1) {
                d = d + 1;
                html += "<div style='float:left; width: 51px; ";
                if (nuevaRecogidaAno == ano && nuevaRecogidaMes == mes && nuevaRecogidaDia == d) {
                    html += "margin-bottom:13px;'><div id='cal" + d + mes + ano + "' dia='" + d + "' mes='" + mes + "' ano='" + ano + "' fecha_americana='" + ano + "-" + mes + "-" + d + "' fecha_europea='" + d + "-" + mes + "-" + ano + "' class='redonda' style='background:#00C0F3; color:#FFF; text-align: center; margin-top: -2px; padding-top: 2px; height: 17px; margin-left: 14px;' onclick='compruebaSiHayServicio(" + d + "," + mes + "," + ano + ")'>" + d + "</div>";
                } else if (anoActual == ano && mesActual == mes && diaActual == d) {
                    html += "margin-bottom:18px;'><div id='cal" + d + mes + ano + "' dia='" + d + "' mes='" + mes + "' ano='" + ano + "' fecha_americana='" + ano + "-" + mes + "-" + d + "' fecha_europea='" + d + "-" + mes + "-" + ano + "' style='cursor:pointer; color:#1ac1f0; width: 100%; text-align: center; float:left;' onclick='nuevaRecogidaDia = " + d + "; nuevaRecogidaMes = " + mes + "; nuevaRecogidaAno = " + ano + "; crear_calendario(" + mes + "," + ano + ");compruebaSiHayServicio(" + d + "," + mes + "," + ano + ");'>" + d + "</div>";
                } else if ((anoActual < ano) || (anoActual == ano && mesActual < mes) || (anoActual == ano && mesActual == mes && diaActual <= d)) {
                    html += "margin-bottom:18px;'><div id='cal" + d + mes + ano + "' dia='" + d + "' mes='" + mes + "' ano='" + ano + "' fecha_americana='" + ano + "-" + mes + "-" + d + "' fecha_europea='" + d + "-" + mes + "-" + ano + "' style='cursor:pointer; width: 100%; text-align: center; float:left;' onclick='nuevaRecogidaDia = " + d + "; nuevaRecogidaMes = " + mes + "; nuevaRecogidaAno = " + ano + "; crear_calendario(" + mes + "," + ano + ");compruebaSiHayServicio(" + d + "," + mes + "," + ano + ");'>" + d + "</div>";
                } else {
                    html += "margin-bottom:18px;'><div id='cal" + d + mes + ano + "' dia='" + d + "' mes='" + mes + "' ano='" + ano + "' fecha_americana='" + ano + "-" + mes + "-" + d + "' fecha_europea='" + d + "-" + mes + "-" + ano + "' style='width: 100%; color:#969696; text-align: center; float:left;'>" + d + "</div>";
                }
                html += "</div>";
            } else {
                diaSemana = diaSemana + 1;
                html += "<div style='float:left; width: 51px; color:#000;  margin-bottom:5px;'>&nbsp;</div>";
            }
        }
        document.getElementById('divCalendario').innerHTML = html;
        for (var i = 0; i < array_dias_con_servicio.length; i++) {
            var t = array_dias_con_servicio[i].fecha.split("-");
            $("#cal" + parseInt(t[2]).toString() + parseInt(t[1]).toString() + parseInt(t[0]).toString()).css("font-weight", "900").css("text-decoration", "underline");
        }
    }
    var diaClickado = "";
    var idDiaClickado = 0;

    function compruebaSiHayServicio(d, m, a) {
        idDiaClickado = 0;
        if (d.toString().length == 1) {
            d = "0" + d;
        }
        if (m.toString().length == 1) {
            m = "0" + m;
        }
        var test = a + "-" + m + "-" + d;
        var found = false;
        for (var i = 0; i < array_dias_con_servicio.length; i++) {
            if (array_dias_con_servicio[i].fecha == test) {
                found = true;
                var t = array_dias_con_servicio[i].desde.split(":");
                var tt = array_dias_con_servicio[i].hasta.split(":");
                diaClickado = array_dias_con_servicio[i].fecha;
                muestraHorarioDeServicioFijo(t[0], t[1], tt[0], tt[1]);

                $.ajax({
                    url: "count_lineas_fijos.php",
                    data: {
                        "fecha": test
                    },
                    success: function(response) {
                        if (parseInt(response[0].total) > 0) {
                            $("#divAgregarDestinosAdiaSeleccionado").hide();
                            $("#textoAgregarDestinosAdiaSeleccionado").hide();
                            $("#divHorarioCalendario_directo_fijo").hide();
                            $("#divVerDestinosAdiaSeleccionado").show();
                            idDiaClickado = response[0].id;
                        } else {
                            $("#divAgregarDestinosAdiaSeleccionado").show();
                            $("#textoAgregarDestinosAdiaSeleccionado").show();
                            $("#divVerDestinosAdiaSeleccionado").hide();
                            $("#divHorarioCalendario_directo_fijo").show();

                        }
                        return 1;
                    },
                    dataType: "json"
                });
            }
        }
        if (found == false) {
            $("#divAgregarDestinosAdiaSeleccionado").hide();
            $("#textoAgregarDestinosAdiaSeleccionado").hide();
            $("#divHorarioCalendario_directo_fijo").hide();
            $("#divVerDestinosAdiaSeleccionado").hide();
        }
        //            $("#divHorarioCalendario_directo_fijo").hide();
        //            $("#divAgregarDestinosAdiaSeleccionado").hide();
        //            $("#textoAgregarDestinosAdiaSeleccionado").hide();
        //            $("#divVerDestinosAdiaSeleccionado").hide();
        //            $("#divDestinosFijo_padre").hide();
    }

    function muestraHorarioDeServicioFijo(hDesde, mDesde, hHasta, mHasta) {
        $("#divHorarioCalendario_directo_fijo").show();
        $("#divAgregarDestinosAdiaSeleccionado").show();
        $("#textoAgregarDestinosAdiaSeleccionado").show();
        $("#horario_hora_desde_directo_fijo").val(hDesde);
        $("#horario_minutos_desde_directo_fijo").val(mDesde);
        $("#horario_hora_hasta_directo_fijo").val(hHasta);
        $("#horario_minutos_hasta_directo_fijo").val(mHasta);
        //tenemos que consultar si diaClickado tiene ya direcciones o no, para poner un boton u otro
        //si tiene direcciones cambiar el check por un boton: ver/editar paradas
        //            var tieneDirecciones = 0; //esto viene de AJAX pasa por parametro el diaClickado
        //            if(tieneDirecciones){
        //                $("#divAgregarDestinosAdiaSeleccionado").hide();
        //                $("#textoAgregarDestinosAdiaSeleccionado").hide();
        //                $("#divVerDestinosAdiaSeleccionado").show();
        //            }
    }

    $("#divHorarioCalendario_directo_fijo").hide();
    $("#divAgregarDestinosAdiaSeleccionado").hide();
    $("#textoAgregarDestinosAdiaSeleccionado").hide();
    $("#divVerDestinosAdiaSeleccionado").hide();
    $("#divDestinosFijo_padre").hide();


    function toggleAddDirecciones() {
        $("#inputAgregarDestinosAdiaSeleccionado").attr("checked", "false").prop("checked", "false");
        destinosDirecto_fijo = [];
        dibujarNuevoDestino_fijo();
        $("#divCalendario_padre").hide();
        $("#divDestinosFijo_padre").show();
        var t = diaClickado.split("-");
        $("#textoFechaInicioRutaFijo").html(" " + t[2] + "/" + t[1] + "/" + t[0]);
    }


    //para las sugerencia de direcciones!
    //        mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
    //        var geocoder = new MapboxGeocoder({
    //            accessToken: mapboxgl.accessToken,
    //            //types: 'poi',
    //            language: 'es-ES',
    //            placeholder: 'Destino',
    //            render: function (item) {
    //                // extract the item's maki icon or use a default
    //                var maki = item.properties.maki || 'marker';
    //                var num = item.address;
    //                if(num == undefined){
    //                    num = "";
    //                }else{
    //                    num += ", ";
    //                }
    //                var lugar;
    //                for(var i = 1; i<item.context.length; i++){
    //                    var t = item.context[i].id; 
    //                    if(t.startsWith('place.')){
    //                        lugar = item.context[i].text;
    //                    }
    //                }
    //                var dir = item.text + ", " + num + " " + item.context[0].text + ", " + lugar;
    //                return (
    //                    "<div class='geocoder-dropdown-item'><img class='geocoder-dropdown-icon' src='https://unpkg.com/@mapbox/maki@6.1.0/icons/" +
    //                    maki +
    //                    "-15.svg'><span class='geocoder-dropdown-text'>" +
    //                    dir +
    //                    '</span></div>'
    //                );
    //            },
    //            mapboxgl: mapboxgl
    //        });
    //        document.getElementById('editar_remitente_direccion_dd').appendChild(geocoder.onAdd(mapaAuxiliar));
    //        $("#editar_remitente_direccion_dd div input").css({
    //            "background-color": "#F0F0F1",
    //            "outline": "none",
    //            "height": "26px",
    //            "padding-left": "10px",
    //            "padding-right": "10px",
    //            "font-family": "'cuerpo', 'cuerpoIE', Arial, Helvetica, sans-serif"
    //        });

    function abrir_nuevo_direccion_destino_fijo(origen) {
        $("#sombra").show();
        if (origen == "listado_buscar_destinatario") {
            //Cambiamos el titulo por edicion
            $("#ventana_nuevo_destino_directo div[class=ventana_titulo]").html("Nuevo destino");
            //cambio el texto del guardado (check)
            $("label[for=nuevo_destino_directo_guardar]").html("Guardar en mis contactos");
            //cambio la accion del boton.
            $("#boton_nueva_direccion_destino").attr("onclick", "nueva_direccion_destino_fijo(document.getElementById('nuevo_destino_directo_codigo').value, document.getElementById('nuevo_destino_directo_destinatario').value, document.getElementById('nuevo_destino_directo_cp').value, document.getElementById('nuevo_destino_directo_poblacion').value, document.getElementById('nuevo_destino_directo_direccion').value, document.getElementById('nuevo_destino_directo_telefono').value, document.getElementById('nuevo_destino_directo_movil').value, document.getElementById('nuevo_destino_directo_email').value, document.getElementById('nuevo_destino_directo_observaciones').value, document.getElementById('nuevo_destino_directo_aviso_email').checked, document.getElementById('nuevo_destino_directo_aviso_sms').checked, document.getElementById('nuevo_destino_directo_guardar').checked, 'listado_buscar_destinatario', $('#nuevo_destino_directo_contacto').val(), $('#nuevo_destino_directo_pais').val(), 0,$('#nuevo_destino_directo_observaciones').val())");
            //lo blanqueo por si acaso.
            document.getElementById('nuevo_destino_directo_codigo').value = "";
            document.getElementById('nuevo_destino_directo_destinatario').value = "";
            $("#nuevo_destino_directo_pais").val("ESPAÑA");
            document.getElementById('nuevo_destino_directo_cp').value = "";
            document.getElementById('nuevo_destino_directo_poblacion').value = "";
            document.getElementById('nuevo_destino_directo_direccion').value = "";
            document.getElementById('nuevo_destino_directo_telefono').value = "";
            document.getElementById('nuevo_destino_directo_movil').value = "";
            document.getElementById('nuevo_destino_directo_email').value = "";
            document.getElementById('nuevo_destino_directo_contacto').value = "";
            document.getElementById('nuevo_destino_directo_observaciones').value = "";
            document.getElementById('nuevo_destino_directo_aviso_email').checked = false;
            document.getElementById('nuevo_destino_directo_aviso_sms').checked = false;
            document.getElementById('nuevo_destino_directo_guardar').checked = false;

            $("#nuevo_destino_directo_observaciones").val("");

            $('#sombra').fadeIn(100);
            $('#ventana_nuevo_destino_directo').delay(100);
            $('#ventana_nuevo_destino_directo').fadeIn(300);
            $("#nuevo_destino_pais").val("ESPAÑA");
            setTimeout(function() {
                $("#nuevo_destino_destinatario").focus();
            }, 300);
        } else if (origen == "listado_formulario_buscar_destinatario") {
            document.getElementById('nuevo_envio_formulario_guardar').checked = true;
            document.getElementById('nuevo_envio_formulario_codigo_destinatario').style.display = 'block';
        }

        buscar_destinatario_nuevo_envio("", origen);
        setTimeout(function() {
            $("#nuevo_destino_directo_destinatario").focus();
        }, 500);


    }

    function nueva_direccion_destino_fijo(codigo, destinatario, cp, poblacion, direccion, telefono, movil, email, observaciones, aviso_email, aviso_sms, guardar, origen, contacto, pais, bultos, descripcionMercancia, id_linea, carga, estado, geo, llat, llon) {
        $("#boton_nueva_direccion_destino").attr("disabled", "disabled");
        muestraSombra();
        $("#sombra").show();
        var latitud = '41';
        var longitud = '2';
        var nota = 0;
        //comprobamos que todos los datos obligatrorios esten
        var sigue = false;
        var idd = 0;
        if (destinatario.trim().length > 0 && cp.trim().length > 0 && direccion.trim().length > 0 && movil.trim().length > 0) {
            sigue = true;
        }
        if (carga == true) {
            sigue = true;
        }

        //comprobamos si el id_linea esta en el array
        var indiceFound = -1;
        if (id_linea != undefined) {
            for (var xx = 0; xx < destinosDirecto_fijo.length; xx++) {
                if (destinosDirecto_fijo[xx].idlinea == id_linea) {
                    indiceFound = xx;
                }
            }
        }
        if (sigue) {
            $("#ventana_nuevo_destino_directo").fadeOut();
            var temp = [];
            temp.push(codigo);
            temp.push(destinatario);
            temp.push(cp);
            temp.push(poblacion);
            temp.push(direccion);
            temp.push(telefono);
            temp.push(movil);
            temp.push(email);
            temp.push(observaciones);
            temp.push(pais);

            if (aviso_sms == true) {
                temp.push('S');
            } else {
                temp.push('N');
            }

            if (aviso_email == true) {
                temp.push('S');
            } else {
                temp.push('N');
            }

            //idd = Math.floor(Math.random() * 899999) + 100000;
            idd = randomId();

            temp.push(idd);
            temp.push(contacto);
            temp.push("posicion");
            temp.push("nota");
            //destinosDirecto.push(temp);
            if (carga == true) {
                temp[14] = '{"lat":' + llat + ',"lon":' + llon + '}';
                temp[15] = 10;
                temp.push(bultos);
                temp.push(descripcionMercancia);
                if (id_linea != undefined) {
                    temp[30] = id_linea;
                }
                temp.estado = estado;
                temp.geo = geo;
                if (id_linea != undefined && indiceFound != -1) {
                    destinosDirecto_fijo[indiceFound] = temp;
                } else {
                    destinosDirecto_fijo.push(temp);
                }

                warehouseLocation = [longitud, latitud];
                newDropoff_fijo(longitud, latitud);
                updateDropoffs(dropoffs);
                setTimeout(function() {
                    newDropoff_fijo(origenLongitudFijo, origenLatitudFijo);
                }, 500)

                dibujarNuevoDestino_fijo();
                muestraSombra();
                $("#sombra").hide();
                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");

            } else if (guardar == false) {
                var direccionOrigen = direccion.replace(/[\/]+/g, "-");
                //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");
                var poblacionOrigen = poblacion.replace(/[\/]+/g, "-");
                $.ajax({
                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cp + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                    success: function(response) {
                        var coordenadas2 = response;
                        for (var i = 0; i < coordenadas2.features.length; i++) {
                            if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                nota = parseFloat(coordenadas2.features[i].relevance);
                                latitud = coordenadas2.features[i].geometry.coordinates[1];
                                longitud = coordenadas2.features[i].geometry.coordinates[0];
                            }
                        }
                        temp[14] = '{"lat":' + latitud + ',"lon":' + longitud + '}';
                        temp[15] = nota;
                        temp.push(bultos);
                        temp.push(descripcionMercancia);
                        if (id_linea != undefined) {
                            temp[30] = id_linea;
                        }
                        temp.estado = estado;
                        temp.geo = geo;
                        if (id_linea != undefined && indiceFound != -1) {
                            destinosDirecto_fijo[indiceFound] = temp;
                        } else {
                            destinosDirecto_fijo.push(temp);
                        }

                        warehouseLocation = [longitud, latitud];
                        newDropoff_fijo(longitud, latitud);
                        updateDropoffs(dropoffs);
                        setTimeout(function() {
                            newDropoff_fijo(origenLongitudFijo, origenLatitudFijo);
                        }, 500)

                        dibujarNuevoDestino_fijo();
                        muestraSombra();
                        $("#sombra").hide();
                        $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                        $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
                    },
                    dataType: "json"
                });
            } else {
                var direccionOrigen = direccion.replace(/[\/]+/g, "-");
                //direccionOrigen = direccionOrigen.replace(/[,]+/g, "");
                var poblacionOrigen = poblacion.replace(/[\/]+/g, "-");
                $.ajax({
                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cp + ',' + poblacionOrigen + '.json?country=ES&access_token=MAPBOX_ACCESS_TOKEN',
                    success: function(response) {
                        var coordenadas2 = response;
                        for (var i = 0; i < coordenadas2.features.length; i++) {
                            if (parseFloat(coordenadas2.features[i].relevance) > nota) {
                                nota = parseFloat(coordenadas2.features[i].relevance);
                                latitud = coordenadas2.features[i].geometry.coordinates[1];
                                longitud = coordenadas2.features[i].geometry.coordinates[0];
                            }
                        }

                        var parametros = {
                            "codigo": codigo,
                            "destinatario": destinatario,
                            "cp": cp,
                            "poblacion": poblacion,
                            "direccion": direccion,
                            "telefono": telefono,
                            "movil": movil,
                            "email": email,
                            "observaciones": observaciones,
                            "pais": pais,
                            "avisoSMS": aviso_sms,
                            "avisoEmail": aviso_email,
                            "latitud": latitud,
                            "longitud": longitud,
                            "personaContacto": contacto
                        };

                        $.ajax({
                            data: parametros,
                            url: 'nueva_direccion_habitual_directos.php',
                            type: 'post',
                            success: function(response) {
                                idd = response;
                                temp[12] = idd;
                                temp[14] = '{"lat":' + latitud + ',"lon":' + longitud + '}';
                                temp[15] = nota;
                                temp.push(bultos);
                                temp.push(descripcionMercancia);
                                if (id_linea != undefined) {
                                    temp[30] = id_linea;
                                }
                                temp.estado = estado;
                                temp.geo = geo;
                                if (id_linea != undefined && indiceFound != -1) {
                                    destinosDirecto_fijo[indiceFound] = temp;
                                } else {
                                    destinosDirecto_fijo.push(temp);
                                }
                                dibujarNuevoDestino_fijo();
                                cargar_direcciones_habituales();
                                $('#cargando').fadeOut(100);
                                $('#sombra').fadeOut(100);
                                $("#boton_nuevo_envio_siguiente_destino").css("margin-top", "27px");
                                $("#boton_nuevo_envio_atras_destino").css("margin-top", "27px");
                            }
                        });
                    },
                    dataType: "json"
                });
            }

            //muestraSombra();
            //                setTimeout(function () {
            //                    $("#sombra").fadeOut(400);
            //                }, 500)

        } else {
            Swal.fire({
                text: "Es obligatorio rellenar los campos:\n-Destinatario\n-Código postal y población\n-Dirección\n-Móvil"
            });
            $("#sombra").show();
        }
        setTimeout(function() {
            $("#boton_nueva_direccion_destino").removeAttr("disabled");
        }, 500)
    }

    function dibujarNuevoDestino_fijo(p) {
        var html = "";

        for (var i = 0; i < destinosDirecto_fijo.length; i++) {
            //var idd = Math.floor(Math.random() * 899999) + 100000;
            var idd = randomId();
            if (p == true) {
                idd = destinosDirecto_fijo[i][0];
            }

            html += "<div class='movible' id='div_destino_" + idd + "' orden='" + parseInt(i + 1) + "' style='float:left; width: 100%;margin-top: 10px;' nuevoEnvioCodigoDestinatario='" + destinosDirecto_fijo[i][0] + "' nuevoEnvioDestinatario='" + escape(destinosDirecto_fijo[i][1]) + "' nuevoEnvioCp='" + destinosDirecto_fijo[i][2] + "' nuevoEnvioPoblacion='" + escape(destinosDirecto_fijo[i][3]) + "' nuevoEnvioDireccion='" + escape(destinosDirecto_fijo[i][4]) + "' nuevoEnvioTelefono='" + destinosDirecto_fijo[i][5] + "' nuevoEnvioMovil='" + destinosDirecto_fijo[i][6] + "' nuevoEnvioEmail='" + destinosDirecto_fijo[i][7] + "' nuevoEnvioObservaciones='" + escape(destinosDirecto_fijo[i][8]) + "' nuevoEnvioPais='" + destinosDirecto_fijo[i][9] + "' nuevoEnvioAvisoSMS='" + destinosDirecto_fijo[i][10] + "' nuevoEnvioAvisoEmail='" + destinosDirecto_fijo[i][11] + "'  nuevoEnvioIdDireccionHabitual='" + destinosDirecto_fijo[i][12] + "' nuevoEnvioPersonaContacto='" + destinosDirecto_fijo[i][13] + "' posicion='" + destinosDirecto_fijo[i][14] + "' excactitud='" + destinosDirecto_fijo[i][15] + "' numeroBultos='" + destinosDirecto_fijo[i][16] + "' descripcionMercancia='" + escape(destinosDirecto_fijo[i][17]) + "' distancia='" + destinosDirecto_fijo[i][18] + "' tiempo='" + destinosDirecto_fijo[i][19] + "' id_linea='" + destinosDirecto_fijo[i][30] + "' estado='" + destinosDirecto_fijo[i].estado + "' geo='" + destinosDirecto_fijo[i].geo + "'><div class='indicadorContador' style='padding-top: 8px;float: left;width: 4%;background: aliceblue;height: 35px;margin-right: 1%;font-size: 20px;text-align: center;'>" + (i + 1) + "</div>";
            html += "<div style='float:left; width: 80%; padding: 10px; background-color: #f1f1f1;'>";
            html += "<img class='movedor' style='cursor: grab; height: 23px' src='img/mover.png'>";
            html += "<span style='margin-left: 5px;width: 84%;overflow: hidden;white-space: nowrap;text-overflow: ellipsis;display: inline-block;'><span id='geo_" + idd + "'";

            if (parseInt(destinosDirecto_fijo[i].geo) == 1) {
                html += "style='display:block; float:left'>";
            } else {
                html += "style='display:none; float:left'>";
            }

            html += "*</span>" + destinosDirecto_fijo[i][1] + " | " + destinosDirecto_fijo[i][2] + ", " + destinosDirecto_fijo[i][3] + "</span>";
            var coordenadas = destinosDirecto_fijo[i][14].split(",");
            var latt = coordenadas[0].split(":")[1];
            var lonn = coordenadas[1].split(":")[1];
            lonn = lonn.substring(0, lonn.length - 1);
            html += "<div style='float:right;cursor:pointer;' onclick='centrarMapa(" + latt + "," + lonn + ")'><img style='cursor:pointer;' src='img/punto_mapa.png' height='20px'/></div>";
            html += "</div>";
            if (destinosDirecto_fijo[i].estado == 'GRABADO' || destinosDirecto_fijo[i].estado == undefined) {
                html += "<div style='float:left;width: 9%;'><img style='margin-left: 10px; cursor: pointer;' src='img/editar2.png' onclick='editarDestinoDirecto(\"div_destino_" + idd + "\",true)'>";
                html += "<img style='margin-top: 4px;margin-left: 10px; cursor: pointer;' src='img/eliminar2.png' onclick='eliminarDestinoDirecto_fijo(\"div_destino_" + idd + "\")'></div>"
                html += "</div>";
            } else {
                //nada de momento
            }

        }
        html = htmlDireccionOrigen + html;
        html = html + htmlDireccionOrigenRetorno;

        $("#destinatarios_agregados_fijo").html(html).show();
        $("#divGrabarCambiosDestinos").show();
        $("#destinatarios_agregados_fijo").sortable({
            handle: '.movedor',
            cancel: '',
            items: ".movible",
            //placeholder: "marcado",
            axis: "y",
            classes: {
                "ui-sortable-helper": "marcado"
            },
            sort: function(event, ui) {
                $(".movible").css({
                    "margin-top": "15px",
                    "margin-bottom": "15px"
                    //"transition": "all .2s"
                });
            },
            change: function(event, ui) {
                //console.log("cambio");
                //console.log("helper", ui.helper);
                //console.log("item", ui.item);
                //console.log("sender", ui.sender);

            },
            stop: function(event, ui) {
                $(".movible").css({
                    "margin-top": "10px",
                    "margin-bottom": "0px"
                });
                $(".indicadorContador").each(function(i, el) {
                    $(this).html(i + 1);
                })
                //actualizamos el array de destinos.
                //obtenemos el orden actual
                var ordenActual = [];
                $("#destinatarios_agregados_fijo>div[class=movible]").each(function() {
                    var temp = [];
                    temp.push($(this).attr("nuevoEnvioCodigoDestinatario"));
                    temp.push(unescape($(this).attr("nuevoEnvioDestinatario")));
                    temp.push($(this).attr("nuevoEnvioCp"));
                    temp.push(unescape($(this).attr("nuevoEnvioPoblacion")));
                    temp.push(unescape($(this).attr("nuevoEnvioDireccion")));
                    temp.push($(this).attr("nuevoEnvioTelefono"));
                    temp.push($(this).attr("nuevoEnvioMovil"));
                    temp.push($(this).attr("nuevoEnvioEmail"));
                    temp.push(unescape($(this).attr("nuevoEnvioObservaciones")));
                    temp.push($(this).attr("nuevoEnvioPais"));
                    temp.push($(this).attr("nuevoEnvioAvisoSMS"));
                    temp.push($(this).attr("nuevoEnvioAvisoEmail"));
                    temp.push($(this).attr("nuevoEnvioIdDireccionHabitual"));
                    temp.push($(this).attr("nuevoEnvioPersonaContacto"));
                    temp.push($(this).attr("posicion"));
                    temp.push($(this).attr("exactitud"));
                    temp.push($(this).attr("numerobultos"));
                    temp.push(unescape($(this).attr("descripcionmercancia")));
                    temp.push($(this).attr("distancia"));
                    temp.push($(this).attr("tiempo"));
                    temp[30] = $(this).attr("id_linea");
                    ordenActual.push(temp);
                    ordenActual[ordenActual.length - 1].estado = $(this).attr("estado");
                    ordenActual[ordenActual.length - 1].geo = $(this).attr("geo");
                });
                destinosDirecto_fijo = ordenActual;
                actulizaDatosMapaAuxiliar_fijo();
                newDropoff_fijo(0, 0);
                setTimeout(function() {
                    newDropoff_fijo(origenLongitudFijo, origenLatitudFijo);
                }, 500)
            }
        }).disableSelection();

        actulizaDatosMapaAuxiliar_fijo();
        newDropoff_fijo(0, 0);
        setTimeout(function() {
            newDropoff_fijo(origenLongitud, origenLatitud);
        }, 500)
        $("#sombra").hide();
    }

    modificar_fechas();
    cargar_coordenadas_paradas();
    var idMensajero = 0;

    function grabaCambios() {
        var origenFijo = {
            "origen": nuevoDirectoOrigenFijo,
            "cpOrigen": nuevoDirectoCpOrigenFijo,
            "poblacionOrigen": nuevoDirectoPoblacionOrigenFijo,
            "direccionOrigen": nuevoDirectoDireccionOrigenFijo,
            "telefonoOrigen": nuevoDirectoTelefonoOrigenFijo,
            "emailOrigen": nuevoDirectoEmailOrigenFijo,
            "paisOrigen": nuevoDirectoPaisOrigenFijo,
            "latitud": origenLatitudFijo,
            "longitud": origenLongitudFijo
        }

        var mens;
        var llamadadaTrafico = 0;
        for (var i = 0; i < array_dias_con_servicio.length; i++) {
            if (array_dias_con_servicio[i].fecha == diaClickado) {
                mens = array_dias_con_servicio[i].idMensajero;
                llamadadaTrafico = array_dias_con_servicio[i].idTrafico;
            }
        }

        var param = {
            "origen": origenFijo,
            "destinos": destinosDirecto_fijo,
            "id": idDiaClickado,
            "dia": diaClickado,
            "mensajero": mens,
            "trafico": llamadadaTrafico
        };
        $.ajax({
            data: param,
            url: 'nuevo_directo_fijo.php',
            type: 'post',
            success: function(response) {
                destinosDirecto_fijo = [];
                dibujarNuevoDestino_fijo();
                var tt = diaClickado.split("-");
                compruebaSiHayServicio(tt[2], tt[1], tt[0]);
                muestraCalendario();
                cargar_directos();
            }
        });
    }

    function verDestinosDirectoFijo() {
        //cargamos las direcciones que ya estan en las lineas del directo
        //usamos la variable idDiaClickado
        $.ajax({
            url: "carga_editar_directo_fijo.php",
            data: {
                "id": idDiaClickado
            },
            success: function(response) {
                //destinos
                console.log(response);
                for (var i = 1; i < response.length; i++) {
                    nueva_direccion_destino_fijo(randomId(), response[i].destinatario, response[i].codigopostal, response[i].poblacion, response[i].direccion, response[i].telefono, response[i].movil, response[i].email, response[i].observaciones, 0, 0, false, "", response[i].contacto, "ESPAÑA", response[i].bultos, "", response[i].id_linea, true, response[i].estado, response[i].geo, response[i].latitud, response[i].longitud);
                }
                //origen
                try {
                    $("#editar_remitente_remitente_d_fijo").val(response[0].destinatario)
                    $("#editar_remitente_cp_d_fijo").val(response[0].codigopostal)
                    $("#editar_remitente_poblacion_d_fijo").val(response[0].poblacion)
                    $("#editar_remitente_direccion_d_fijo").val(response[0].direccion)
                } catch (e) {
                    console.log("e1");
                }

                ponOrigenEscrito_fijo();
                //actualizamos el mapa
                actulizaDatosMapaAuxiliar_fijo();
                newDropoff_fijo(0, 0);
                setTimeout(function() {
                    newDropoff_fijo(origenLongitud, origenLatitud);
                }, 500)
                dibujarNuevoDestino_fijo(true);
                $("#divCalendario_padre").hide();
                $("#divDestinosFijo_padre").show();
                var t = diaClickado.split("-");
                $("#textoFechaInicioRutaFijo").html(" " + t[2] + "/" + t[1] + "/" + t[0]);
                setTimeout(function() {
                    $("#sombra").hide();
                }, 500);
            },
            dataType: "json"
        });

    }

    function verNuevoOrigen_fijo() {
        $("#sombra").show();
        $("#ventana_directoNuevo_origen_fijo").delay(300);
        $("#ventana_directoNuevo_origen_fijo").show();
        $("#editar_remitente_remitente_d_fijo").focus();
    }

    function ponOrigenEscrito_fijo() {
        var error = "";
        if ($("#editar_remitente_remitente_d_fijo").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Remitente' ";
        }
        if ($("#editar_remitente_cp_d_fijo").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Código postal' ";
        }
        if ($("#editar_remitente_poblacion_d_fijo").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Población' ";
        }
        if ($("#editar_remitente_direccion_d_fijo").val().trim().length == 0) {
            error = "Debe informar el campo de origen 'Dirección' ";
        }

        if (error != "") {
            Swal.fire({
                text: error
            });
        } else {
            seleccionar_direccion_origen(undefined, "listado_buscar_direccionesDeOrigen_d_fijo");
            $("#editar_remitente_remitente_d_show_fijo").val($("#editar_remitente_direccion_d_fijo").val() + ", " + $("#editar_remitente_cp_d_fijo").val() + ", " + $("#editar_remitente_poblacion_d_fijo").val());
            $("#ventana_directoNuevo_origen_fijo").hide();
            actulizaDatosMapaAuxiliar_fijo();
            newDropoff_fijo(0, 0);
            setTimeout(function() {
                newDropoff_fijo(origenLongitud, origenLatitud);
            }, 500)
            $("#sombra").hide();
            setTimeout(function() {
                $("#sombra").hide();
            }, 200);
            setTimeout(function() {
                $("#sombra").hide();
            }, 400);
        }
    }

    function newDropoff_recalculo(coord, id) {
        coordinates = [];

        for (var i = 0; i < coord.length; i++) {

            lon = parseFloat(coord[i].lon);
            lat = parseFloat(coord[i].lat);
            temp = [lon, lat];
            coordinates.push(temp);
        }
        var url = 'https://api.mapbox.com/directions/v5/mapbox/driving/' + coordinates.join(';') + '?overview=full&steps=false&geometries=geojson&access_token=' + mapboxgl.accessToken;



        // Make a request to the Optimization API
        $.ajax({
            method: 'GET',
            url: url,
            async: false,
        }).done(function(data) {

            // Create a GeoJSON feature collection
            var routeGeoJSON = turf.featureCollection([turf.feature(data.routes[0].geometry)]);

            // If there is no route provided, reset
            if (!data.routes[0]) {
                routeGeoJSON = nothing;
            }
            //
            //                if (data.waypoints.length === 12) {
            //                    window.Swal.fire({                text:'Maximum number of points reached. Read more at docs.mapbox.com/api/navigation/#optimization.');
            //                }
            distanciaTotal = (data.routes[0].distance / 1000);
            tiempoTotal = (data.routes[0].duration);
            var numDestinos = $("td[id^=destinos" + id + "]").html();
            var n2 = secondsToHms(parseInt(tiempoTotal) + parseInt(numDestinos * 5 * 60));
            setTimeout(function() {
                $("#tdDuracion" + id).html(n2);
            }, 600)

            var param = {
                "id": id,
                "distancia": distanciaTotal,
                "tiempo": tiempoTotal
            };
            $.ajax({
                method: 'POST',
                url: 'update_datos_directo_fijo.php',
                data: param
            })
        });

    }

    //IGDI-113 (Directos)
    //variables globales que se usaran para: limitar servicios o impedir la grabacion del directo.

    /*tipoPeso = 0 --> se permite todos los servicios*/
    /*tipoPeso = 1 --> la furgo esta prohibida*/
    /*tipoPeso = 2 --> no hay servicio*/
    /*tipoPeso = 3 --> solo plataforma*/

    var tipoPeso = 0;

    //variable que nos indicara si podemos grabar el directo o no.
    var allowGrabarDirecto = true;

    var arrayDeBultos = {
        "bultos": {
            "cantidad": 0,
            "peso": 0
        },
        "palets": {
            "cantidad": 0,
            "medidas": []
        }
    }

    var nuevoDirectoObservacionesOrigen = "";
    var solicitaEmbalaje = false;
    var solicitaPaletizacion = false;
    var solicitaAyudante = false;

    //input de numero de palets
    $("#numeroBultosPalet_d").keyup(function(e) {
        var valor = $(this).val();

        if (valor == "") {
            valor = 0;
        }

        if (Number.isInteger(parseInt(valor))) {
            pintaPaletsRecogida(parseInt(valor));
        }

        //IGDI-351 check "todos palet son iguales" si + de 1
        if (valor > 1) {
            $("label[for=todosPaletsIguales]").show();
        } else {
            $("label[for=todosPaletsIguales]").hide();
        }
    })

    //input de numero de palets (recogida en parada)
    $("#numeroBultosPalet_dR").keyup(function(e) {
        var valor = $(this).val();

        if (valor == "") {
            valor = 0;
        }

        if (Number.isInteger(parseInt(valor))) {
            pintaPaletsRecogidaR(parseInt(valor));
        }

        //IGDI-351 check "todos palet son iguales" si + de 1
        if (valor > 1) {
            $("label[for=todosPaletsIgualesR]").show();
        } else {
            $("label[for=todosPaletsIgualesR]").hide();
        }
    })

    //variables que permite la multilinea o no (palets)
    var multilinea = true;

    //funcion que pinta tantas lineas de palet como indica
    function pintaPaletsRecogida(n) {
        //IGDI-354 no cambiar las lineas si no es necesario. Solo borrar/añadir las que hagan falta.
        //Corregimos temas de saltos de campo con varias lineas.
        //Comprobamos si es la misma cantidad.
        var cantidadActual = parseInt($("#pesoPalets_d1").attr("max"));

        //esto es para el for del final de la funcion.
        var cc = n;
        if (cc == 0) {
            cc = cantidadActual;
        }

        //solo hago cosas en caso que no sean iguales, de serlo, paso de todo y no hago nada.
        if ((cantidadActual != undefined && cantidadActual != parseInt(n)) || multilinea == false) {
            var html = "";
            debugger;
            if (multilinea) {
                for (let index = 0; index < n; index++) {
                    try {
                        html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultos.palets.medidas[index].peso) == true ? '' : arrayDeBultos.palets.medidas[index].peso}" max="${n}" type="text" name="pesoPalets_d" n="${index+1}" id="pesoPalets_d${index+1}" placeholder="Peso palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('altoPalets_d${index+1}').focus();}" />`;
                    } catch (error) {
                        html += `<input class="input solo_numeros" value="" max="${n}" type="text" name="pesoPalets_d" n="${index+1}" id="pesoPalets_d${index+1}" placeholder="Peso palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('altoPalets_d${index+1}').focus();}" />`;
                    }
                    try {
                        html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultos.palets.medidas[index].alto) == true ? '' : arrayDeBultos.palets.medidas[index].alto}" type="text" name="altoPalets_d" n="${index+1}" id="altoPalets_d${index+1}" placeholder="Alto palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {try {document.getElementById('pesoPalets_d${index+2}').focus();} catch (error) {document.getElementById('observacionesOrigen').focus();}}" />`
                    } catch (error) {
                        html += `<input class="input solo_numeros" value="" type="text" name="altoPalets_d" n="${index+1}" id="altoPalets_d${index+1}" placeholder="Alto palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {try {document.getElementById('pesoPalets_d${index+2}').focus();} catch (error) {document.getElementById('observacionesOrigen').focus();}}" />`
                    }
                }
            } else {
                index = 0;
                html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultos.palets.medidas[index].peso) == true ? '' : arrayDeBultos.palets.medidas[index].peso}" max="${index+1}" type="text" name="pesoPalets_d" n="${index+1}" id="pesoPalets_d${index+1}" placeholder="Peso palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('altoPalets_d${index+1}').focus();}" />`;
                html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultos.palets.medidas[index].alto) == true ? '' : arrayDeBultos.palets.medidas[index].alto}" type="text" name="altoPalets_d" n="${index+1}" id="altoPalets_d${index+1}" placeholder="Alto palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('observacionesOrigen').focus();}" />`
            }

            var t = [];
            for (let index = 0; index < cc; index++) {
                var tt = {
                    "alto": 0,
                    "peso": 0
                };
                if ($("#todosPaletsIguales").is(":checked")) {
                    tt.peso = parseInt($("#pesoPalets_d1").val());
                    tt.alto = parseInt($("#altoPalets_d1").val());
                } else {
                    tt.peso = parseInt($("#pesoPalets_d" + (index + 1)).val());
                    tt.alto = parseInt($("#altoPalets_d" + (index + 1)).val());
                }
                t.push(tt);
            }
            arrayDeBultos.palets.medidas = t;

            $("#contenidoPalets_d").html(html);
        }
    }

    var arrayDeBultosR = [];
    //funcion que pinta tantas lineas de palet como indica (en parada, recogida)
    function pintaPaletsRecogidaR(n) {
        //IGDI-354 no cambiar las lineas si no es necesario. Solo borrar/añadir las que hagan falta.
        //Corregimos temas de saltos de campo con varias lineas.
        //Comprobamos si es la misma cantidad.
        var cantidadActual = parseInt($("#pesoPalets_dR1").attr("max"));

        //esto es para el for del final de la funcion.
        var cc = n;
        if (cc == 0) {
            cc = cantidadActual;
        }

        //solo hago cosas en caso que no sean iguales, de serlo, paso de todo y no hago nada.
        if ((cantidadActual != undefined && cantidadActual != parseInt(n)) || multilinea == false) {
            var html = "";
            if (multilinea) {
                for (let index = 0; index < n; index++) {
                    try {
                        html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultosR[index].peso) == true ? '' : arrayDeBultosR[index].peso}" max="${n}" type="text" name="pesoPalets_dR" n="${index+1}" id="pesoPalets_dR${index+1}" placeholder="Peso palet ${index+1} (kg)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('RaltoPalets_d${index+1}').focus();}" />`;
                    } catch (error) {
                        html += `<input class="input solo_numeros" value="" max="${n}" type="text" name="pesoPalets_dR" n="${index+1}" id="pesoPalets_dR${index+1}" placeholder="Peso palet ${index+1} (kg)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('RaltoPalets_d${index+1}').focus();}" />`;
                    }

                    try {
                        html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultosR[index].alto) == true ? '' : arrayDeBultosR[index].alto}" type="text" name="RaltoPalets_d" n="${index+1}" id="RaltoPalets_d${index+1}" placeholder="Alto palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {try {document.getElementById('pesoPalets_dR${index+2}').focus();} catch (error) {document.getElementById('boton_nueva_direccion_destino').focus();}}" />`
                    } catch (error) {
                        html += `<input class="input solo_numeros" value="" type="text" name="RaltoPalets_d" n="${index+1}" id="RaltoPalets_d${index+1}" placeholder="Alto palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {try {document.getElementById('pesoPalets_dR${index+2}').focus();} catch (error) {document.getElementById('boton_nueva_direccion_destino').focus();}}" />`
                    }
                }
            } else {
                index = 0;
                html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultosR[index].peso) == true ? '' : arrayDeBultosR[index].peso}" max="${index+1}" type="text" name="pesoPalets_dR" n="${index+1}" id="pesoPalets_dR${index+1}" placeholder="Peso palet ${index+1} (kg)" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-right: 20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('RaltoPalets_d${index+1}').focus();}" />`;
                html += `<input class="input solo_numeros" value="${isNaN(arrayDeBultosR[index].alto) == true ? '' : arrayDeBultosR[index].alto}" type="text" name="RaltoPalets_d" n="${index+1}" id="RaltoPalets_d${index+1}" placeholder="Alto palet ${index+1} (cm)" style="width:calc(50% - 34px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {document.getElementById('todosPaletsIgualesR').focus();}" />`
            }

            var t = [];
            for (let index = 0; index < cc; index++) {
                var tt = {
                    "alto": 0,
                    "peso": 0
                };
                if ($("#todosPaletsIguales").is(":checked")) {
                    tt.peso = parseInt($("#pesoPalets_dR1").val());
                    tt.alto = parseInt($("#RaltoPalets_d1").val());
                } else {
                    tt.peso = parseInt($("#pesoPalets_dR" + (index + 1)).val());
                    tt.alto = parseInt($("#RaltoPalets_d" + (index + 1)).val());
                }
                t.push(tt);
            }
            arrayDeBultosR = t;
            console.log(t);

            $("#contenidoPalets_dR").html(html);
        }
    }

    //el check de "todos los palés son iguales"
    $("#todosPaletsIguales").change(function(e) {
        var checked = $("#todosPaletsIguales").is(":checked");
        if (checked) {
            multilinea = false;
        } else {
            multilinea = true;
        }
        pintaPaletsRecogida($("#numeroBultosPalet_d").val());
    });

    //el check de "todos los palés son iguales"
    $("#todosPaletsIgualesR").change(function(e) {
        var checked = $("#todosPaletsIgualesR").is(":checked");
        if (checked) {
            multilinea = false;
        } else {
            multilinea = true;
        }
        pintaPaletsRecogidaR($("#numeroBultosPalet_dR").val());
    });

    //el check del peso total (cuando sale de el)
    $("#pesoPaquetes_d").blur(function(e) {
        var value = parseInt($(this).val());
        if (value > 1000) {
            tipoPeso = 2;
            allowGrabarDirecto = false;
            Swal.fire({
                html: "La mercancía supera el máximo de peso permitido para este servício</br>Para realizar un servício especial, por favor, póngase en contacto con:</br><a href='mailto:comercial@impackta.com'>comercial@impackta.com</a>",
                onClose: () => {
                    $("#pesoPaquetes_d").focus();
                }
            });

        } else if (value > 500) {
            tipoPeso = 1;
            allowGrabarDirecto = true;
        } else {
            tipoPeso = 0;
            allowGrabarDirecto = true;
        }
    });

    //el check del peso total (cuando sale de el) (recogida en parada)
    $("#pesoPaquetes_dR").blur(function(e) {
        var value = parseInt($(this).val());
        if (value > 1000) {
            tipoPeso = 2;
            allowGrabarDirecto = false;
            Swal.fire({
                html: "La mercancía supera el máximo de peso permitido para este servício</br>Para realizar un servício especial, por favor, póngase en contacto con:</br><a href='mailto:comercial@impackta.com'>comercial@impackta.com</a>",
                onClose: () => {
                    $("#pesoPaquetes_dR").focus();
                }
            });

        } else if (value > 500) {
            tipoPeso = 1;
            allowGrabarDirecto = true;
        } else {
            tipoPeso = 0;
            allowGrabarDirecto = true;
        }
    });

    //el check de numero de palets
    $("#numeroBultosPalet_d").change(function(e) {
        var value = parseInt($(this).val());
        if (value > 6) {
            allowGrabarDirecto = false;
            Swal.fire({
                html: "La mercancía supera el máximo de bultos permitidos para este servício</br>Para realizar un servício especial, por favor, póngase en contacto con:</br><a href='mailto:comercial@impackta.com'>comercial@impackta.com</a>"
            });
            $("#numeroBultosPalet_d").val("1");
            pintaPaletsRecogida(1);
        } else {
            allowGrabarDirecto = true;
        }
    });

    //el check de numero de palets (recogida en parada)
    $("#numeroBultosPalet_dR").change(function(e) {
        var value = parseInt($(this).val());
        if (value > 6) {
            allowGrabarDirecto = false;
            Swal.fire({
                html: "La mercancía supera el máximo de bultos permitidos para este servício</br>Para realizar un servício especial, por favor, póngase en contacto con:</br><a href='mailto:comercial@impackta.com'>comercial@impackta.com</a>"
            });
            $("#numeroBultosPalet_dR").val("1");
            pintaPaletsRecogidaR(1);
        } else {
            allowGrabarDirecto = true;
        }
    });

    //input del alto de los palets
    $("input[name^='altoPalets_d']").change(function(e) {
        var value = parseInt($(this).val());
        if (value > 180) {
            allowGrabarDirecto = false;
            Swal.fire({
                html: "La mercancía supera las dimensiones permitidas para este servício</br>Para realizar un servício especial, por favor, póngase en contacto con:</br><a href='mailto:comercial@impackta.com'>comercial@impackta.com</a>"
            });
        } else {
            allowGrabarDirecto = true;
        }
    });

    //input del alto de los palets (recogida en parada)
    $("input[name^='RaltoPalets_d']").change(function(e) {
        var value = parseInt($(this).val());
        if (value > 180) {
            allowGrabarDirecto = false;
            Swal.fire({
                html: "La mercancía supera las dimensiones permitidas para este servício</br>Para realizar un servício especial, por favor, póngase en contacto con:</br><a href='mailto:comercial@impackta.com'>comercial@impackta.com</a>"
            });
        } else {
            allowGrabarDirecto = true;
        }
    });

    //para guardar la info adicional de los bultos
    function guardaInfoBultos() {
        arrayDeBultos.bultos.cantidad = parseInt($("#numeroBultosPaquete_d").val());
        arrayDeBultos.bultos.peso = parseInt($("#pesoPaquetes_d").val());
        if ($("#numeroBultosPalet_d").val() != "") {
            arrayDeBultos.palets.cantidad = parseInt($("#numeroBultosPalet_d").val());
        } else {
            arrayDeBultos.palets.cantidad = 0;
        }

        var t = [];

        for (let index = 0; index < arrayDeBultos.palets.cantidad; index++) {
            var tt = {
                "alto": 0,
                "peso": 0
            };
            if ($("#todosPaletsIguales").is(":checked")) {
                tt.peso = parseInt($("#pesoPalets_d1").val());
                tt.alto = parseInt($("#altoPalets_d1").val());
            } else {
                tt.peso = parseInt($("#pesoPalets_d" + (index + 1)).val());
                tt.alto = parseInt($("#altoPalets_d" + (index + 1)).val());
            }
            t.push(tt);
        }
        arrayDeBultos.palets.medidas = t;
    }

    //el input de "descargar toda la mercancia"
    $("#nuevo_destino_Descarga").change(function() {
        var value = $(this).is(":checked");
        if (!value) {
            muestraOpcionesDescarga();
        } else {
            ocultaOpcionesDescarga();
        }
    });

    //funcion que muestra las opciones de descarga de una parada.
    function muestraOpcionesDescarga() {
        $("#divOpcionesDescarga").slideDown();
    }

    //funcion que oculta las opciones de descarga de una parada.
    function ocultaOpcionesDescarga() {
        $("#divOpcionesDescarga").slideUp();
    }

    //el input para recoger mercancia
    $("#nuevo_destino_RecogerMercancia").change(function() {
        var value = $(this).is(":checked");
        if (value) {
            muestraOpcionesRecogida();
        } else {
            ocultaOpcionesRecogida();
        }
    })

    //funcion que muestra las opciones de recogida de una parada.
    function muestraOpcionesRecogida() {
        $("#divOpcionesRecogida").slideDown();
    }

    //funcion que oculta las opciones de recogida de una parada.
    function ocultaOpcionesRecogida() {
        $("#divOpcionesRecogida").slideUp();
    }

    //funcion que limipa las nuevas funcionalides del formulario de destino
    function limpiarFormularioNuevoDestino() {
        $("#numeroBultosPaquete_dR").val("");
        $("#pesoPaquetes_dR").val("");
        $("#numeroBultosPalet_dR").val("1");
        $("#numeroBultosPalet_dR").keyup();
        $("#numeroBultosPalet_dR").val("");
        $("#nuevo_destino_RecogerMercancia").removeAttr("checked");
        $("#nuevo_destino_RecogerMercancia").change();
        $("#nuevo_destino_Despaletizacion").removeAttr("checked");
        $("#nuevo_destino_Desembalaje").removeAttr("checked");
    }
</script>

<script>
    $(function() {
        $('input[name="fecha"]').daterangepicker({
            opens: 'center',
            "autoApply": true,
            "maxSpan": {
                "days": 31
            },
            locale: {
                "format": "DD/MM/YYYY",
                "applyLabel": "Seleccionar",
                "cancelLabel": "Cancelar",
                "daysOfWeek": [
                    "D",
                    "L",
                    "M",
                    "M",
                    "J",
                    "V",
                    "S",

                ],
                "monthNames": [
                    "Enero",
                    "Febrero",
                    "Marzo",
                    "Abril",
                    "Mayo",
                    "Junio",
                    "Julio",
                    "Agosto",
                    "Septiembre",
                    "Octubre",
                    "Noviembre",
                    "Diciembre"
                ],
                "firstDay": 1
            }
        }, function(start, end, label) {

            $("#albaranes_fecha_desde").attr("value", start.format('DD/MM/YYYY'));
            $("#albaranes_fecha_hasta").attr("value", end.format('DD/MM/YYYY'));
        });
    });
</script>


</html>