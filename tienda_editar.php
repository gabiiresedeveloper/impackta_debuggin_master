<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Configuración Impackta</title>
    <link rel="shortcut icon" type="image/png" href="img/logo_prestashop.png" />


    <script>
        function generar_secreto_compartido_editar() {
            var api = document.getElementById("api_editar").value;
            var password = document.getElementById("password_editar").value;
            var url = document.getElementById("url_editar").value;

            $.ajax({
                data: {
                    "api": api,
                    "password": password,
                    "url": url
                },
                url: 'config_ecommerce.php?tipo=shopify_secret',
                type: 'post',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        document.getElementById("secret_editar").value = response.secret;
                        Swal.fire({
                            text: "Secreto compartido cargado correctamente."
                        });
                    } else {
                        Swal.fire({
                            text: response.message
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        text: "No se pudo obtener el secreto compartido."
                    });
                }
            });
        }

        function editar_tienda() {
            $('#cargando').fadeIn(100);
            var nombre = document.getElementById("nombre_editar").value;
            var api = document.getElementById("api_editar").value;
            var idCliente = document.getElementById("idCliente_editar").value;
            var password = document.getElementById("password_editar").value;
            var url = document.getElementById("url_editar").value;
            var secret = document.getElementById("secret_editar").value;
            var carrier_10 = document.getElementById("carrier_10_editar").value;
            var carrier_14 = document.getElementById("carrier_14_editar").value;
            var carrier_19 = document.getElementById("carrier_19_editar").value;
            var carrier_48C = document.getElementById("carrier_48C_editar").value;
            var carrier_3400 = document.getElementById("carrier_3400_editar").value;
            var carrier_3300 = "";
            var carrier_024 = document.getElementById("carrier_024_editar").value;
            var peso = document.getElementById("peso_editar").value;
            var bultos = document.getElementById("bultos_editar").value;
            var followup_email = document.getElementById("followup_email_editar").checked;
            var followup_sms = document.getElementById("followup_sms_editar").checked;
            var imprimir = document.getElementById("imprimir_editar").checked;
            var contrareembolso = document.getElementById("contraarembolso_editar").value;
            var albaran_seguimiento = document.getElementById("albaran_seguimiento_editar").value;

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
                    "idEcommerce": idEcommerce,
                    "imprimir": imprimir,
                    "contrareembolso": contrareembolso,
                    "albaran_seguimiento": albaran_seguimiento
                };

                $.ajax({
                    data: parametros,
                    url: 'config_ecommerce.php?tipo=editar_tienda',
                    type: 'post',
                    success: function(response) {
                        cargar_tiendas();
                    }
                });
            }
        }
    </script>
</head>

<body>

    <div id="configuracion" style="float: left; width: calc(100% - 20px); margin-top: 80px; margin-left: 10px;">
        <div id="imagen_shopify_editar" style="float: left; width: 100%; text-align: center; display: none;">
            <img src="img/shopify.png" border="0" height="60px">
        </div>
        <div id="imagen_prestashop_editar" style="float: left; width: 100%; text-align: center; display: none;">
            <img src="img/prestashop.png" border="0" height="100px">
        </div>
        <div id="imagen_woocommerce_editar" style="float: left; width: 100%; text-align: center; display: none;">
            <img src="img/woocommerce.png" border="0" height="60px">
        </div>
        <div id="imagen_amazon_editar" style="float: left; width: 100%; text-align: center; display: none;">
            <img src="img/amazon.png" border="0" height="60px">
        </div>
        <div id="imagen_aliexpress_editar" style="float: left; width: 100%; text-align: center; display: none;">
            <img src="img/aliexpress.png" border="0" height="60px">
        </div>
        <div id="imagen_ebay_editar" style="float: left; width: 100%; text-align: center; display: none;">
            <img src="img/ebay.png" border="0" height="60px">
        </div>
        <div style="float:left; width: 503px; margin-left: calc(50% - 250px); margin-top: 20px; margin-bottom: 20px;">
            <div style="float:left; margin-top: 6px; margin-bottom: 5px; width: 100%;">Nombre: </div>
            <input class="input" type="text" name="nombre_editar" id="nombre_editar" style="width:425px;" placeholder="Nombre" />

            <div id="datos_tiendas_editar" style="float: left; width: 100%">
                <div style="float:left; margin-top: 6px; margin-bottom: 5px; width: 100%;">Clave API: </div>
                <input class="input" type="text" name="api_editar" id="api_editar" style="width:425px;" placeholder="Clave API" />

                <div id="div_password_editar" style="float: left; width: 100%">
                    <div style="float:left; margin-top: 10px; margin-bottom: 5px; width: 100%;">Contraseña: </div>
                    <input class="input" type="text" name="password_editar" id="password_editar" style="width:425px;" placeholder="Contraseña" />
                </div>

                <div style="float:left; margin-top: 10px; margin-bottom: 5px; width: 100%;">Url tienda: </div>
                <input class="input" type="text" name="url_editar" id="url_editar" style="width:425px;" placeholder="Url tienda" />

                <div id="div_idcliente_editar" style="float: left; width: 100%; ">
                    <div style="float:left; margin-top: 10px; margin-bottom: 5px;">Codigo cliente: </div>
                    <input class="input" type="text" name="idCliente_editar" id="idCliente_editar" style="width:425px;" placeholder="Codigo cliente" />
                </div>

                <button type="button" id="boton_secreto_editar" class="boton-secreto" style="display: none;" onclick="generar_secreto_compartido_editar();">Generar Secreto Compartido</button>
                
                <div id="div_secret_editar" style="float: left; width: 100%">
                    <div style="float:left; margin-top: 10px; margin-bottom: 5px; width: 100%;">Secreto compartido: </div>
                    <input class="input" type="text" name="secret_editar" id="secret_editar" style="width:425px;background-color: #dfdfdf;" placeholder="Secreto compartido" readonly="readonly"/>
                </div>
                
            </div>

            <div id="mapeo_servicios_editar" style="float: left; width: 100%">
                <div style="float:left; width: 100%; margin-top: 20px; font-size: 16px; font-weight: bold;">Selección de servicio</div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta 10 horas: </div>
                    <input class="input" type="text" name="carrier_10_editar" id="carrier_10_editar" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta 14 horas: </div>
                    <input class="input" type="text" name="carrier_14_editar" id="carrier_14_editar" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta 24 horas: </div>
                    <input class="input" type="text" name="carrier_19_editar" id="carrier_19_editar" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta Economy: </div>
                    <input class="input" type="text" name="carrier_48C_editar" id="carrier_48C_editar" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Impackta Euro Parcel: </div>
                    <input class="input" type="text" name="carrier_3400_editar" id="carrier_3400_editar" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <!-- <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 175px; margin-bottom: 5px;">Impackta Euro small Parcel: </div>
                    <input class="input" type="text" name="carrier_3300_editar" id="carrier_3300_editar" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div> -->

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 175px; margin-bottom: 5px;">Impackta 24/48 horas: </div>
                    <input class="input" type="text" name="carrier_024_editar" id="carrier_024_editar" style="width:425px;" placeholder="Escribe el nombre del servicio de tu tienda" />
                </div>

                <div style="float:left; width: 100%; margin-top: 10px;">
                    <div style="float:left; margin-top: 6px; width: 135px; margin-bottom: 5px;">Contrareembolso: </div>
                    <input class="input" type="text" name="contraarembolso_editar" id="contraarembolso_editar" style="width:425px;" placeholder="Escribe la forma de pago contrareembolso de tu tienda" />
                </div>
            </div>



            <div id="seguimiento_prestashop_editar" style="float: left;">
                <div style="float:left; width: 100%; margin-top: 20px; font-size: 16px; font-weight: bold;">Seguimiento</div>

                <div style="float: left; width: 100%; margin-top: 20px;">
                    <select class="select" name="albaran_seguimiento_editar" id="albaran_seguimiento_editar" style="float:left; width:110px;">
                        <option style="background:#1ac1f0; color:#FFF" value="Impackta">Impackta</option>
                        <option style="background:#1ac1f0; color:#FFF" value="GLS">GLS</option>
                    </select>
                </div>
            </div>



            <div style="float:left; width: 100%; margin-top: 20px; font-size: 16px; font-weight: bold;">Datos de envíos predeterminados</div>

            <div style="float: left; width: 100%; margin-top: 20px;">
                <div style="float:left; margin-top: 6px;">Peso: </div>
                <input class="input" type="number" name="peso_editar" id="peso_editar" step='1' value="1" style="width:80px; margin-left: 20px; float: left;" placeholder="Peso" />

                <div style="float:left; margin-top: 6px; margin-left: 20px;">Bultos: </div>
                <input class="input" type="number" name="bultos_editar" id="bultos_editar" value="1" style="width:80px; margin-left: 20px; float: left;" placeholder="Bultos" />
            </div>


            <div style="float: left; width: 100%; margin-top: 20px;">

                <div class="onoffswitch">
                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="followup_email_editar" checked="" />
                    <label class="onoffswitch-label" for="followup_email_editar">
                        <span class="onoffswitch-inner"></span>
                        <span class="onoffswitch-switch"></span>
                    </label>
                </div>

                <div style="float:left; margin-top: 3px; margin-left: 10px; margin-right: 30px;">Followup email: </div>


                <div class="onoffswitch">
                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="followup_sms_editar" checked="" />
                    <label class="onoffswitch-label" for="followup_sms_editar">
                        <span class="onoffswitch-inner"></span>
                        <span class="onoffswitch-switch"></span>
                    </label>
                </div>

                <div style="float:left; margin-top: 3px; margin-left: 10px;">Followup SMS: </div>
            </div>


            <div style="float: left; width: 100%; margin-top: 20px;">
                <div class="onoffswitch">
                    <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="imprimir_editar" checked="" />
                    <label class="onoffswitch-label" for="imprimir_editar">
                        <span class="onoffswitch-inner"></span>
                        <span class="onoffswitch-switch"></span>
                    </label>
                </div>

                <div style="float:left; margin-top: 3px; margin-left: 10px;">Auto imprimir: </div>

                <div style="float:left; margin-top: 4px; margin-left: 10px; font-size: 12px; font-style: italic;">(Generar la etiqueta automáticamente al crear el envío)</div>
            </div>

            <button class="boton" style="float: right; margin-top: 20px;" onclick="editar_tienda();">Guardar</button>
            <button class="boton_rojo" style="float: right; margin-top: 20px; margin-right: 20px;" onclick="cargar_tiendas();">Cancelar</button>
        </div>

    </div>
</body>

</html>
