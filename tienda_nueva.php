<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Configuración Impackta</title>
    <link rel="shortcut icon" type="image/png" href="img/logo_prestashop.png" />


    <script>
        var tipo_tienda = '';

        function limpiar_formulario_nueva_tienda() {
            document.getElementById("nombre").value = '';
            document.getElementById("api").value = '';
            document.getElementById("idCliente").value = '';
            document.getElementById("password").value = '';
            document.getElementById("url").value = '';
            document.getElementById("secret").value = '';
            document.getElementById("carrier_10").value = '';
            document.getElementById("carrier_14").value = '';
            document.getElementById("carrier_19").value = '';
            document.getElementById("carrier_48C").value = '';
            document.getElementById("carrier_3300").value = '';
            document.getElementById("carrier_3400").value = '';
            document.getElementById("carrier_024").value = '';
            document.getElementById("contrareembolso").value = '';
            document.getElementById("albaran_seguimiento").value = 'Impackta';
            document.getElementById("peso").value = 1;
            document.getElementById("bultos").value = 1;
            document.getElementById("followup_email").checked = false;
            document.getElementById("followup_sms").checked = false;
            document.getElementById("imprimir").checked = true;
            document.getElementById("url").placeholder = "Url tienda";
        }

        function grabar_configuracion() {
            $('#cargando').fadeIn(100);

            var nombre = document.getElementById("nombre").value;
            var api = document.getElementById("api").value;
            var idCliente = document.getElementById("idCliente").value;
            var password = document.getElementById("password").value;
            var url = document.getElementById("url").value;
            var secret = document.getElementById("secret").value;
            var carrier_10 = document.getElementById("carrier_10").value;
            var carrier_14 = document.getElementById("carrier_14").value;
            var carrier_19 = document.getElementById("carrier_19").value;
            var carrier_48C = document.getElementById("carrier_48C").value;
            var carrier_3300 = document.getElementById("carrier_3300").value;
            var carrier_3400 = document.getElementById("carrier_3400").value;
            var carrier_024 = document.getElementById("carrier_024").value;
            var peso = document.getElementById("peso").value;
            var bultos = document.getElementById("bultos").value;
            var followup_email = document.getElementById("followup_email").checked;
            var followup_sms = document.getElementById("followup_sms").checked;
            var imprimir = document.getElementById("imprimir").checked;
            var contrareembolso = document.getElementById("contrareembolso").value;
            var albaran_seguimiento = document.getElementById("albaran_seguimiento").value;

            if (peso == 0 || bultos == 0 || peso.trim().length == 0 || bultos.trim().length == 0) {
                $('#cargando').fadeOut(100);
                Swal.fire({
                    text: "Debe indicar un valor superior a 0 en peso y bultos"
                });
            } else {
                var parametros = {
                    "nombre": nombre,
                    "api": api,
                    "idCliente": idCliente,
                    "password": password,
                    "url": url,
                    "secret": secret,
                    "carrier_10": carrier_10,
                    "carrier_14": carrier_14,
                    "carrier_19": carrier_19,
                    "carrier_48C": carrier_48C,
                    "carrier_3400": carrier_3400,
                    carrier_3300,
                    carrier_024,
                    "peso": peso,
                    "bultos": bultos,
                    "followup_email": followup_email,
                    "followup_sms": followup_sms,
                    "tipo_tienda": tipo_tienda,
                    "imprimir": imprimir,
                    "contrareembolso": contrareembolso,
                    "albaran_seguimiento": albaran_seguimiento
                };
                $.ajax({
                    data: parametros,
                    url: 'config_ecommerce.php?tipo=nueva_tienda',
                    type: 'post',
                    success: function(response) {
                        cargar_tiendas();
                    }
                });
            }
        }


        function seleccionar_tienda(tienda) {
            tipo_tienda = tienda;
            limpiar_formulario_nueva_tienda();

            document.getElementById("selector_tienda").style.display = 'none';
            document.getElementById('configuracion_nueva_tienda').style.display = 'block';


            document.getElementById('div_secret').style.display = 'none';
            document.getElementById('div_password').style.display = 'none';
            document.getElementById('div_idcliente').style.display = 'none';


            document.getElementById('imagen_shopify').style.display = 'none';
            document.getElementById('imagen_prestashop').style.display = 'none';
            document.getElementById('imagen_woocommerce').style.display = 'none';
            document.getElementById('imagen_amazon').style.display = 'none';
            document.getElementById('imagen_aliexpress').style.display = 'none';
            document.getElementById('imagen_ebay').style.display = 'none';
            document.getElementById('seguimiento_prestashop').style.display = 'none';


            document.getElementById('imagen_' + tienda).style.display = 'block';

            document.getElementById("datos_tiendas").style.display = 'block';
            document.getElementById("mapeo_servicios").style.display = 'block';
            document.getElementById("formulario_integracion").style.display = 'block';
            document.getElementById('volver_integraciones').style.display = 'none';


            if (tienda == 'prestashop') {
                document.getElementById('div_password').style.display = 'none';
                document.getElementById('div_idcliente').style.display = 'block';
                document.getElementById('seguimiento_prestashop').style.display = 'block';
                document.getElementById('url').placeholder = "https://mitienda.com/index.php?fc=module&module=impackta&controller=api";
            } else if (tienda == 'woocommerce') {
                document.getElementById('div_password').style.display = 'none';
                document.getElementById('url').placeholder = "https://mitienda.com/wp-content/plugins/impackta/portal";
            } else if (tienda == 'shopify') {
                document.getElementById('div_secret').style.display = 'block';
                document.getElementById('url').placeholder = "mitienda.myshopify.com";
            } else if (tienda == 'aliexpress') {
                document.getElementById("datos_tiendas").style.display = 'none';
                document.getElementById("mapeo_servicios").style.display = 'none';
            } else if (tienda == 'amazon') {
                document.getElementById("datos_tiendas").style.display = 'none';
                document.getElementById("mapeo_servicios").style.display = 'none';
                document.getElementById("formulario_integracion").style.display = 'none';
                document.getElementById('volver_integraciones').style.display = 'block';
            } else if (tienda == 'ebay') {
                document.getElementById("datos_tiendas").style.display = 'none';
            }
        }
    </script>
</head>

<body>


    <div id="selector_tienda" style="float: left; width: 100%;">
        <div style="float:left; width: 100%; margin-top: 20px; font-size: 16px; font-weight: bold; text-align: center">Añadir nueva tienda.</div>

        <div style="float: left; width: 100%; margin-top: 50px; text-align: center;">
            <img style="cursor: pointer;" onclick="seleccionar_tienda('shopify');" src="img/shopify.png" border="0" height="60px">
        </div>

        <div style="float: left; width: 100%; margin-top: 50px; text-align: center;">
            <img style="cursor: pointer;" onclick="seleccionar_tienda('prestashop');" src="img/prestashop.png" border="0" height="100px">
        </div>

        <div style="float: left; width: 100%; margin-top: 50px; text-align: center;">
            <img style="cursor: pointer;" onclick="seleccionar_tienda('woocommerce');" src="img/woocommerce.png" border="0" height="60px">
        </div>

        <div style="float: left; width: 100%; margin-top: 50px; text-align: center;">
            <img style="cursor: pointer;" onclick="seleccionar_tienda('amazon');" src="img/amazon.png" border="0" height="60px">
        </div>


        <div style="float: left; width: 100%; margin-top: 50px; text-align: center;">
            <img style="cursor: pointer;" onclick="seleccionar_tienda('aliexpress');" src="img/aliexpress.png" border="0" height="60px">
        </div>

        <div style="float: left; width: 100%; margin-top: 50px; text-align: center;">
            <img style="cursor: pointer;" onclick="seleccionar_tienda('ebay');" src="img/ebay.png" border="0" height="60px">
        </div>
    </div>


    <div id="configuracion_nueva_tienda" style="float: left; width: calc(100% - 20px); margin-top: 10px; margin-left: 10px; display: none;">


        <div id="imagen_shopify" style="float: left; width: 503px; margin-left: calc(50% - 250px); display: none;">
            <div style="float: left; width: 100%; margin-bottom: 20px; text-align: center;"><img src="img/shopify.png" border="0" height="60px"></div>
            <div style="float: left; width: 100%; margin-bottom: 20px; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">PASO 1. INSTALA EL MÓDULO DE IMPACKTA EN TU TIENDA</div>
            <div style="float: left; width: 100%; margin-bottom: 20px;">Para ayudarte a integrar tu tienda puedes descargar el siguiente manual</div>
            <div style="float: left; width: 100%;"><button class="buttonManual" onclick="window.open('manual_shopify.php', '_blank').focus();">Descargar Manual</button></div>
            <div style="float: left; width: 100%; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">PASO 2. CONFIGURA LA TIENDA</div>
        </div>

        <div id="imagen_prestashop" style="float: left; width: 503px; margin-left: calc(50% - 250px); display: none;">
            <div style="float: left; width: 100%; margin-bottom: 20px; text-align: center;"><img src="img/prestashop.png" border="0" height="100px"></div>
            <div style="float: left; width: 100%; margin-bottom: 20px; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">PASO 1. INSTALA EL MÓDULO DE IMPACKTA EN TU TIENDA</div>
            <div style="float: left; width: 100%; margin-bottom: 20px;">Para ayudarte a integrar tu tienda puedes descargar el siguiente manual</div>
            <div style="float: left; width: 100%;"><button class="buttonManual" onclick="window.open('manual_prestashop.php', '_blank').focus();">Descargar Manual</button></div>
            <div style="float: left; width: 100%; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">PASO 2. CONFIGURA LA TIENDA</div>
        </div>

        <div id="imagen_woocommerce" style="float: left; width: 503px; margin-left: calc(50% - 250px); display: none;">
            <div style="float: left; width: 100%; margin-bottom: 20px; text-align: center;"><img src="img/woocommerce.png" border="0" height="60px"></div>
            <div style="float: left; width: 100%; margin-bottom: 20px; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">PASO 1. INSTALA EL MÓDULO DE IMPACKTA EN TU TIENDA</div>
            <div style="float: left; width: 100%; margin-bottom: 20px;">Para ayudarte a integrar tu tienda puedes descargar el siguiente manual</div>
            <div style="float: left; width: 100%;"><button class="buttonManual" onclick="window.open('manual_woocommerce.php', '_blank').focus();">Descargar Manual</button></div>
            <div style="float: left; width: 100%; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">PASO 2. CONFIGURA LA TIENDA</div>
        </div>


        <div id="imagen_amazon" style="float: left; width: 503px; margin-left: calc(50% - 250px); display: none;">
            <div style="float: left; width: 100%; margin-bottom: 20px; text-align: center;"><img src="img/amazon.png" border="0" height="60px"></div>
            <div style="float: left; width: 100%; margin-bottom: 20px; margin-top: 20px; text-align: center;">La integración de amazon no está disponible en estos momentos.</div>
        </div>


        <div id="imagen_aliexpress" style="float: left; width: 503px; margin-left: calc(50% - 250px); display: none;">
            <div style="float: left; width: 100%; margin-bottom: 20px; text-align: center;"><img src="img/aliexpress.png" border="0" height="60px"></div>
            <div style="float: left; width: 100%; margin-bottom: 20px; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">CONFIGURA LA TIENDA</div>
            <div style="float: left; width: 100%; margin-bottom: 20px;">Para ayudarte a integrar tu tienda puedes descargar el siguiente manual</div>
            <div style="float: left; width: 100%;"><button class="buttonManual" onclick="window.open('manual_aliexpress.php', '_blank').focus();">Descargar Manual</button></div>
        </div>


        <div id="imagen_ebay" style="float: left; width: 503px; margin-left: calc(50% - 250px); display: none;">
            <div style="float: left; width: 100%; margin-bottom: 20px; text-align: center;"><img src="img/ebay.png" border="0" height="60px"></div>
            <div style="float: left; width: 100%; margin-bottom: 20px; font-family: 'negrita','negritaIE', Arial Black, Gadget, sans-serif;">CONFIGURA LA TIENDA</div>
            <div style="float: left; width: 100%; margin-bottom: 20px;">Para ayudarte a integrar tu tienda puedes descargar el siguiente manual</div>
            <div style="float: left; width: 100%;"><button class="buttonManual" onclick="window.open('manual_ebay.php', '_blank').focus();">Descargar Manual</button></div>
        </div>


        <div id="formulario_integracion" style="float:left; width: 503px; margin-left: calc(50% - 250px); margin-top: 20px; margin-bottom: 20px;">
            <div style="float:left; margin-bottom: 5px; width: 100%;">Nombre: </div>
            <input class="input" type="text" name="nombre" id="nombre" style="width:425px;" placeholder="Nombre" />


            <div id="datos_tiendas" style="float: left; width: 100%">
                <div style="float:left; margin-top: 6px; margin-bottom: 5px;">Clave API: </div>
                <input class="input" type="text" name="api" id="api" style="width:425px;" placeholder="Clave API" />

                <div id="div_password" style="float: left; width: 100%">
                    <div style="float:left; margin-top: 10px; margin-bottom: 5px;">Contraseña: </div>
                    <input class="input" type="text" name="password" id="password" style="width:425px;" placeholder="Contraseña" />
                </div>

                <div style="float:left; margin-top: 10px; margin-bottom: 5px;">Url tienda: </div>
                <input class="input" type="text" name="url" id="url" style="width:425px;" placeholder="Url tienda" />

                <div id="div_idcliente" style="float: left; width: 100%; display: none;">
                    <div style="float:left; margin-top: 10px; margin-bottom: 5px;">Codigo cliente: </div>
                    <input class="input" type="text" name="idCliente" id="idCliente" style="width:425px;" placeholder="Codigo cliente" />
                </div>

                <div id="div_secret" style="float: left; width: 100%">
                    <div style="float:left; margin-top: 10px; margin-bottom: 5px;">Secreto compartido: </div>
                    <input class="input" type="text" name="secret" id="secret" style="width:425px;" placeholder="Secreto compartido" />
                </div>
            </div>

            <div id="mapeo_servicios" style="float: left; width: 100%">
                <div style="float:left; width: 100%; margin-top: 20px; font-size: 16px; font-weight: bold;">Selección de servicio</div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta 10 horas: </div>
                    <input class="input" type="text" name="carrier_10" id="carrier_10" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta 14 horas: </div>
                    <input class="input" type="text" name="carrier_14" id="carrier_14" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta 24 horas: </div>
                    <input class="input" type="text" name="carrier_19" id="carrier_19" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta Economy: </div>
                    <input class="input" type="text" name="carrier_48C" id="carrier_48C" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 175px; margin-bottom: 5px;">Impackta Euro small Parcel: </div>
                    <input class="input" type="text" name="carrier_3300" id="carrier_3300" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 175px; margin-bottom: 5px;">Impackta 24/48 horas: </div>
                    <input class="input" type="text" name="carrier_024" id="carrier_024" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta Euro Parcel: </div>
                    <input class="input" type="text" name="carrier_3400" id="carrier_3400" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Contrareembolso: </div>
                    <input class="input" type="text" name="contrareembolso" id="contrareembolso" style="width:425px;" placeholder="Escribe la forma de pago contrareembolso de tu tienda" />
                </div>
            </div>


            <div id="seguimiento_prestashop" style="float: left;">
                <div style="float:left; width: 100%; margin-top: 20px; font-size: 16px; font-weight: bold;">Seguimiento</div>

                <div style="float: left; width: 100%; margin-top: 20px;">
                    <select class="select" name="albaran_seguimiento" id="albaran_seguimiento" style="float:left; width:110px;">
                        <option style="background:#1ac1f0; color:#FFF" value="Impackta">Impackta</option>
                        <option style="background:#1ac1f0; color:#FFF" value="GLS">GLS</option>
                    </select>
                </div>
            </div>


            <div style="float:left; width: 100%; margin-top: 20px; font-size: 16px; font-weight: bold;">Datos de envíos predeterminados</div>

            <div style="float: left; width: 100%; margin-top: 20px;">
                <div style="float:left; margin-top: 6px;">Peso: </div>
                <input class="input" type="number" name="peso" id="peso" step='1' value="1" style="width:80px; margin-left: 20px; float: left;" placeholder="Peso" />

                <div style="float:left; margin-top: 6px; margin-left: 20px;">Bultos: </div>
                <input class="input" type="number" name="bultos" id="bultos" value="1" style="width:80px; margin-left: 20px; float: left;" placeholder="Bultos" />
            </div>


            <div style="float: left; width: 100%; margin-top: 20px;">

                <div class="onoffswitch">
                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="followup_email" />
                    <label class="onoffswitch-label" for="followup_email">
                        <span class="onoffswitch-inner"></span>
                        <span class="onoffswitch-switch"></span>
                    </label>
                </div>

                <div style="float:left; margin-top: 3px; margin-left: 10px; margin-right: 30px;">Followup email: </div>



                <div class="onoffswitch">
                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="followup_sms" />
                    <label class="onoffswitch-label" for="followup_sms">
                        <span class="onoffswitch-inner"></span>
                        <span class="onoffswitch-switch"></span>
                    </label>
                </div>

                <div style="float:left; margin-top: 3px; margin-left: 10px;">Followup SMS: </div>
            </div>


            <div style="float: left; width: 100%; margin-top: 20px;">
                <div class="onoffswitch">
                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="imprimir" checked="" />
                    <label class="onoffswitch-label" for="imprimir">
                        <span class="onoffswitch-inner"></span>
                        <span class="onoffswitch-switch"></span>
                    </label>
                </div>

                <div style="float:left; margin-top: 3px; margin-left: 10px;">Auto imprimir: </div>

                <div style="float:left; margin-top: 4px; margin-left: 10px; font-size: 12px; font-style: italic;">(Generar la etiqueta automáticamente al crear el envío)</div>
            </div>

            <button class="boton" style="float: right; margin-top: 20px;" onclick="grabar_configuracion();">Guardar</button>
            <button class="boton_rojo" style="float: right; margin-top: 20px; margin-right: 20px;" onclick="cargar_tiendas();">Cancelar</button>
        </div>

        <div id="volver_integraciones" style="float:left; width: 503px; margin-left: calc(50% - 250px); display: none;">
            <button class="boton" style="float: right; margin-top: 20px;" onclick="cargar_tiendas();">Volver a integraciones</button>
        </div>


    </div>
</body>

</html>
