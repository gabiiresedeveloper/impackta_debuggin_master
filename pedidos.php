<?php
include 'menu_izquierda.php';
include 'menu_superior.php';


if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
    if ($_SESSION["calificacionCliente"] == "M") {
        ?>
        <script>
            Swal.fire({
  text: "Servicio inactivo, consulte con el departamento de administración de Impackta"});
        </script>
        <?php
    }
    ?>
    <script>
        window.location = "administracion.php";
    </script>
    <?php
}


$fechaActual = date("d/m/Y");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Control de stock</title>
        <style>


            .div_origen_1{
                margin-right:20px;
                width:366px;
            }

            .div_origen_2{
                margin-right:20px;
                width:366px;
            }

            .div_origen_3{
                margin-right:0px;
                width:366px;
            }

            .div_origen_4{
                margin-right:20px;
                width:366px;
            }

            .div_origen_5{
                margin-right:20px;
                width:366px;
            }

            .div_origen_6{
                margin-right:0px;
                width:366px;
            }


            #div_nuevo_origen{
                width:760px;
            }


            @media screen and (max-width: 1615px){	
                #div_material{
                    width:754px;
                }

                #div_confirmar_carrito{
                    width:754px;
                }


                .div_origen_1{
                    width:363px;
                }

                .div_origen_2{
                    margin-right:0px;
                    width:363px;
                }

                .div_origen_3{
                    margin-right:20px;
                    width:363px;
                }

                .div_origen_4{
                    margin-right:0px;
                    width:363px;
                }

                .div_origen_5{
                    width:363px;
                }

                .div_origen_6{
                    margin-right:0px;
                    width:363px;
                }

                #div_nuevo_origen{
                    width:754px;
                }
            }


            @media screen and (max-width: 1210px){	
                #div_material{
                    width:357px;
                }

                #div_confirmar_carrito{
                    width:357px;
                }

                .div_origen_1{
                    margin-right:0px;
                    width:353px;
                }

                .div_origen_2{
                    width:353px;
                }

                .div_origen_3{
                    width:353px;
                }

                .div_origen_4{
                    width:353px;
                }

                .div_origen_5{
                    margin-right:0px;
                    width:353px;
                }

                .div_origen_6{
                    width:353px;
                }

                #div_nuevo_origen{
                    width:357px;
                }
            }
        </style>
        <script>


            var direccionesOrigen = <?php echo json_encode($_SESSION['direccionesOrigen']); ?>;
            var poblaciones = new Array();
            var pedido = new Array();
            var direccionOrigen = 0;


            $(document).ready(function () {
                $(document).click(function (e) {
                    if (document.getElementById('ayuda_material').style.display == "none") {
                    } else {
                        if (e.target.id != 'ayuda_material_i' && e.target.id != 'ayuda_material_cuadrado')
                            $('#ayuda_material').fadeToggle();
                    }


                    if (document.getElementById('ayuda_pedidos').style.display == "none") {
                    } else {
                        if (e.target.id != 'ayuda_pedidos_i' && e.target.id != 'ayuda_pedidos_cuadrado')
                            $('#ayuda_pedidos').fadeToggle();
                    }

                    if (document.getElementById('ayuda_carrito').style.display == "none") {
                    } else {
                        if (e.target.id != 'ayuda_carrito_i' && e.target.id != 'ayuda_carrito_cuadrado')
                            $('#ayuda_carrito').fadeToggle();
                    }


                    if (document.getElementById('div_confirmar_carrito').style.display == "none") {
                    } else {
                        if (e.target.id != 'confirmar_carrito_i' && e.target.id != 'confirmar_carrito_cuadrado')
                            $('#confirmar_carrito').fadeToggle();
                    }
                });
            });



            /****************************************************************************
             CARGO TODAS LAS POBLACIONES Y LAS GUARDO EN UN ARRAY
             *****************************************************************************/
            function cargarTodasPoblaciones() {
                $.ajax({
                    url: 'cargar_todas_poblaciones.php',
                    success: function (response) {
                        poblaciones = response;
                        estadoCarga++;
                    }, dataType: "json"
                });
            }



            function cargar_material() {
                $.ajax({
                    url: 'cargar_material.php',
                    success: function (response) {
                        $("#mostrar_material").html(response);
                        estadoCarga++;
                    }
                });
            }


            function cargar_pedidos() {
                $.ajax({
                    url: 'cargar_pedidos.php',
                    success: function (response) {
                        $("#mostrar_pedidos").html(response);
                        estadoCarga++;
                    }
                });
            }



            /**************************************************************
             *				DIRECCIONES ORIGEN
             ***************************************************************/

            function dibujar_origenes() {
                document.getElementById('div_nuevo_origen').style.display = 'none';
                document.getElementById('boton_nuevo_origen').style.display = 'block'

                var num = 1;

                var html = "";

                for (i = 0; i < direccionesOrigen.length; i++) {
                    if ((direccionesOrigen[i][7] == 1 && direccionOrigen == 0) || direccionOrigen == direccionesOrigen[i][0]) {
                        html = html + '<div id="direccion_origen_' + i + '" class="div_origen_' + num + '" style="background:#f0f0f1; height: 100px; margin-bottom: 20px; float:left; border: 2px solid #1ac1f0;">';
                        direccionOrigen = direccionesOrigen[i][0];
                    } else {
                        html = html + '<div id="direccion_origen_' + i + '" class="div_origen_' + num + '" style="background:#f0f0f1; height: 100px; margin-bottom: 20px; float:left; border: 2px solid #f0f0f1; cursor:pointer" onclick="seleccionar_direccion_origen(' + direccionesOrigen[i][0] + ');">';
                    }

                    html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: calc(100% - 55px); height: 16px; overflow: hidden;">' + direccionesOrigen[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: calc(100% - 55px); height: 35px; overflow: hidden;">' + direccionesOrigen[i][4] + ', ' + direccionesOrigen[i][3] + '</div>';
                    html = html + '</div>';

                    num = num + 1;

                    if (num == 7)
                        num = 1;
                }

                document.getElementById('mostrar_direcciones_origen').innerHTML = html;
                document.getElementById('mostrar_direcciones_origen').style.cursor = "default";
                document.getElementById('mostrar_direcciones_origen').onclick = "";
                estadoCarga++;
            }



            function seleccionar_direccion_origen(direccion) {

                for (i = 0; i < direccionesOrigen.length; i++) {
                    if (direccionOrigen == direccionesOrigen[i][0]) {
                        document.getElementById('direccion_origen_' + i).style.borderColor = "#f0f0f1";
                    }

                    if (direccion == direccionesOrigen[i][0]) {
                        document.getElementById('direccion_origen_' + i).style.borderColor = "#1ac1f0";
                        direccionOrigen = direccion;
                    }
                }

                dibujar_origenes();
            }


            function cargar_otra_direccion() {
                document.getElementById('boton_nuevo_origen').style.display = 'none';
                document.getElementById('div_nuevo_origen').style.display = 'block'

                var num = 1;

                var html = "";

                for (i = 0; i < direccionesOrigen.length; i++) {

                    html = html + '<div id="direccion_origen_' + i + '" class="div_origen_' + num + '" style="background:#f0f0f1; height: 100px; margin-bottom: 20px; float:left; border: 2px solid #f0f0f1; opacity:0.5;">';
                    html = html + '<div style="float:left; position: absolute; width: 360px; height: 100px;" onmouseover="$(\'#direccion_origen_' + i + '\').animate({ opacity: 1 }, 500);" onmouseout="$(\'#direccion_origen_' + i + '\').animate({ opacity: 0.5 }, 500);"></div>';
                    html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width: calc(100% - 55px); height: 16px; overflow: hidden;">' + direccionesOrigen[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width: calc(100% - 55px); height: 35px; overflow: hidden;">' + direccionesOrigen[i][4] + ', ' + direccionesOrigen[i][3] + '</div>';
                    html = html + '</div>';

                    num = num + 1;

                    if (num == 7)
                        num = 1;
                }

                document.getElementById('mostrar_direcciones_origen').innerHTML = html;
                document.getElementById('mostrar_direcciones_origen').style.cursor = "pointer";
                document.getElementById('mostrar_direcciones_origen').onclick = function () {
                    dibujar_origenes();
                };
            }






            /**************************************************************
             *				BUSQUEDA POBLACIONES
             ***************************************************************/

            function buscar_poblacion(buscar, origen) {
                var n = buscar.trim().length;

                var html = "";

                if (n > 3) {
                    for (i = 0; i < poblaciones.length; i++) {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0) {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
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


                if (origen == "listado_buscar_codigo_postal_origen") {
                    document.getElementById('nuevo_origen_cp').value = codigo;
                    document.getElementById('nuevo_origen_poblacion').value = nombre;

                    document.getElementById('nuevo_origen_direccion').focus();
                }

                buscar_poblacion("", origen);
            }





            function seleccionar_poblacion_intro(buscar, origen) {
                var n = buscar.trim().length;

                if (n > 3) {
                    var resultados = 0;
                    var i = 0;

                    var num = "";

                    while (i < poblaciones.length && resultados <= 1) {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0) {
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



            /**************************************************************
             *				NUEVO PEDIDO
             ***************************************************************/

            function anadir_material(id, nombre, imagen, cobrar, precio, unidades, alquilar, descuento) {
                if (unidades < 1) {
                    Swal.fire({
  text: "Las unidades no pueden ser menor a 1"});
                } else {
                    var existe = false;
                    var i = 0;

                    var nuevo = new Array();

                    while (existe == false && i < pedido.length) {
                        if (parseInt(id) == parseInt(pedido[i][0]) && alquilar == pedido[i][5]) {
                            existe = true;

                            nuevo = pedido[i];

                            nuevo[4] = parseInt(nuevo[4]) + parseInt(unidades);
                        }
                        i = i + 1;
                    }

                    if (existe == false) {
                        nuevo.push(parseInt(id));
                        nuevo.push(nombre);
                        nuevo.push(imagen);

                        if (cobrar == "S")
                            nuevo.push(parseFloat(precio));
                        else
                            nuevo.push(0);

                        nuevo.push(parseInt(unidades));
                        nuevo.push(alquilar);
                        nuevo.push(descuento);

                        pedido.push(nuevo);
                    }
                }


                dibujar_carrito();
            }


            function borrar_material(i, resumen) {
                pedido.splice(i, 1);

                dibujar_carrito();

                if (resumen == true)
                    mostrar_resumen();

                ocultar_title();

                if (pedido.length == 0) {
                    document.getElementById('div_material').style.display = 'block';
                    document.getElementById('div_confirmar_carrito').style.display = 'none';
                }
            }


            function dibujar_carrito() {
                if (pedido.length == 0) {
                    document.getElementById('div_carrito').style.display = "none";
                } else {
                    var html = "";
                    var totales = 0;

                    for (i = 0; i < pedido.length; i++) {
                        var total = 0;
                        if (pedido[i][6] == 0){
                            total = pedido[i][3] * pedido[i][4];
                        }else{
                            var precioDescuento = (pedido[i][6]/100) * pedido[i][3];
                            precioDescuento = pedido[i][3] - precioDescuento;
                            total = precioDescuento * pedido[i][4];
                        }
                        
                        total = Math.round(total * 100) / 100
                        totales = totales + total;

                        html = html + '<div style="display:flex; justify-content:space-around; text-align:right;margin:5px 0; align-items:center;">'
                        html = html +'<span style=" width:20px;font-size:12px;">' + pedido[i][4] + ' <span style=""font-size:14px;>x</span></span>';
                        html = html +'<span style="text-align:left; width:180px; font-size:12px; font-family:\'negrita\', \'negritaIE\'; text-overflow: ellipsis;  white-space: nowrap; overflow:hidden;"">' + pedido[i][1] + '</span>';
                        if (pedido[i][6] != 0){
                            html = html +'<span style="font-size:12px; width:40px; text-decoration: line-through;">' + pedido[i][3] * pedido[i][4] + '€</span>';
                        }else{
                            html = html + '<span style="width:40px;"></span>';
                        }
                        html = html +'<span style="font-size:12px; width:40px;">' + total + '€</span>';
                        html = html +'<div onmousemove="mostrar_title(\'Eliminar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style=" width:20px; cursor:pointer;" onclick="borrar_material(' + i + ', false)"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                        html = html +'</div>'
                        
                    }

                    html = html + '<div style="float:left; margin-top:12px; width:50px; height:2px; background:#c8c9cb; margin-left: 274px;"></div>';

                    html = html + '<div style="float:left; margin-top:12px; width:50px; margin-left: 273px; font-size:18px; font-family:\'negrita\', \'negritaIE\'; text-align:right;">' + totales + '€</div>';

                    html = html + '<button class="boton" style="float:right; margin-top: 80px; margin-bottom:10px;" onclick="mostrar_resumen();">Finalizar pedido</button>';

                    document.getElementById('mostrar_carrito').innerHTML = html;
                    document.getElementById('div_carrito').style.display = "block";
                }
            }


            function mostrar_resumen() {
                var html = "";
                var totales = 0;

                for (i = 0; i < pedido.length; i++) {
                    if (pedido[i][6] == 0){
                            total = pedido[i][3] * pedido[i][4];
                    }else{
                        var precioDescuento = (pedido[i][6]/100) * pedido[i][3];
                        precioDescuento = pedido[i][3] - precioDescuento;
                        total = precioDescuento * pedido[i][4];
                    }
                    total = Math.round(total * 100) / 100
                    totales = totales + total;

                    html = html + '<div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>';

                    html = html + '<div style="float:left; width:100%;">';
                    html = html + '<div style="float:left; width:80px;"><img width="80" src="https://www.impackta.com/myImpackta/img/material/' + pedido[i][2] + '"></div>';
                    html = html + '<div class="contenido_nombre_producto" style="float:left; margin-left:15px; margin-top: 17px;">' + pedido[i][1] + '</div>';

                    html = html + '<div style="float:left; width:322px; margin-top: 10px; margin-left: 40px;">';
                    if (pedido[i][6] != 0){
                        html = html + '<div style="float:left; width:60px; text-align:right; margin-top: 8px; text-decoration:line-through;">' + pedido[i][3] * pedido[i][4] + '€</div>';
                        html = html + '<div style="float:left; width:60px; text-align:right; margin-top: 8px;">' + total + '€</div>';
                    }else{
                        html = html + '<div style="float:left; width:60px;margin-top: 8px;"></div>';
                        html = html + '<div style="float:left; width:60px; text-align:right; margin-top: 8px;">' + pedido[i][3] + '€</div>';
                    }
                    
                    html = html + '<input class="input solo_numeros" type="number" name="nuevo_pedido_unidades_resumen_' + i + '" id="nuevo_pedido_unidades_resumen_' + i + '" min="1" style="width:60px; float:left; margin-left:20px;" value="' + pedido[i][4] + '" onchange="editar_cantidad(' + i + ', this.value);"/>';
                    html = html + '<div style="float:left; width:60px; text-align:right; margin-top: 8px;">' + total + '€</div>';
                    html = html + '<div onmousemove="mostrar_title(\'Eliminar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:20px; margin-left:20px; cursor:pointer; margin-top: 6px;" onclick="borrar_material(' + i + ', true)"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                    html = html + '</div>';

                    html = html + '</div>';
                }

                html = html + '<div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>';

                html = html + '<div style="float:right; width:100%;">';
                html = html + '<div style="float:right; width:100px; text-align:right; font-size:26px; font-family:\'negrita\', \'negritaIE\';">' + totales + '€</div>';
                html = html + '<div style="float:right; width:40px; text-align:right; margin-top: 12px;">Total: </div>';
                html = html + '</div>';


                document.getElementById('mostrar_contenido').innerHTML = html;

                document.getElementById('div_carrito').style.display = "none";
                document.getElementById('div_material').style.display = 'none';
                document.getElementById('div_confirmar_carrito').style.display = 'block';
            }



            function editar_cantidad(i, unidades) {
                pedido[i][4] = parseInt(unidades);

                mostrar_resumen();
            }



            function grabar_pedido(destinatario, cp, poblacion, direccion, telefono, email, guardar) {
                if (document.getElementById('div_nuevo_origen').style.display == "block" && (destinatario.trim().length == 0 || cp.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0)) {
                    Swal.fire({
                        text: "Si es una nueva dirección de origen debe indicar el destinatario, código postal, población y dirección"
                    });
                } else {
                    if (document.getElementById('div_nuevo_origen').style.display == "block"){
                        direccionOrigen = 0;
                    }

                    //IACI-27 (gif carga)
                    $("#cargando").show();

                    var parametros = {"destinatario": destinatario, "cp": cp, "poblacion": poblacion, "direccion": direccion, "telefono": telefono, "email": email, "guardar": guardar, "direccionOrigen": direccionOrigen, "pedido": JSON.stringify(pedido)};

                    $.ajax({
                        data: parametros,
                        url: 'nuevo_pedido.php',
                        type: 'post',
                        success: function (response) {

                            document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                            document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                            document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                            document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';

                            setTimeout(function () {
                                document.getElementById('nuevo_origen_remitente').value = "";
                                document.getElementById('nuevo_origen_cp').value = "";
                                document.getElementById('nuevo_origen_poblacion').value = "";
                                document.getElementById('nuevo_origen_direccion').value = "";
                                document.getElementById('nuevo_origen_telefono').value = "";
                                document.getElementById('nuevo_origen_email').value = "";

                                pedido = new Array();
                                direccionOrigen = 0;
                                cargar_material();
                                dibujar_origenes();
                                cargar_pedidos();


                                document.getElementById('div_carrito').style.display = "none";
                                document.getElementById('div_material').style.display = 'block';
                                document.getElementById('div_confirmar_carrito').style.display = 'none';

                                document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';
                                document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                //IACI-27 (gif carga)
                                $("#cargando").hide();
                            }, 3000);
                        }
                    });
                }
            }



            function cancelar_pedido() {
                document.getElementById('nuevo_origen_remitente').value = "";
                document.getElementById('nuevo_origen_cp').value = "";
                document.getElementById('nuevo_origen_poblacion').value = "";
                document.getElementById('nuevo_origen_direccion').value = "";
                document.getElementById('nuevo_origen_telefono').value = "";
                document.getElementById('nuevo_origen_email').value = "";

                pedido = new Array();
                direccionOrigen = 0;
                cargar_material();
                dibujar_origenes();
                cargar_pedidos();


                document.getElementById('div_carrito').style.display = "none";
                document.getElementById('div_material').style.display = 'block';
                document.getElementById('div_confirmar_carrito').style.display = 'none';

                document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
            }
        </script>
    </head>

    <body>
        <div class="contenido">
            <div class="titulo_menu">Packaging</div>


            <div class="l" id="div_confirmar_carrito" style="display:none;">
                <div class="titulo">
                    <div style="float:left">Confirmar carrito</div>        	
<!--                    <div style="float:right; display:none;">
                        <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_confirmar_carrito').fadeToggle(200);"><img id="ayuda_confirmar_carrito_i" src="img/info.png" width="20" height="20" /></div>

                        <div class="ayuda_videos" id="ayuda_confirmar_carrito" style="display:none">
                            <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                            <div id="ayuda_confirmar_carrito_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                            </div>
                        </div>

                    </div>-->
                </div>

                <div class="subrayado_titulo"></div>

                <div style="width:100%; float:left; font-family:'negrita', 'negritaIE'; margin-bottom:18px;">¿Donde enviamos el pedido?</div>
                <div id="mostrar_direcciones_origen" style="float:left; width:100%"></div>



                <div id="boton_nuevo_origen" style="float:left; width:100%;">
                    <div style="float:left; cursor:pointer" onClick="cargar_otra_direccion();">
                        <div style="float:left;"><img src="img/nuevo_2.png" width="20" height="20" /></div>
                        <div style="float:left; text-decoration:underline; color:#1ac1f0; margin-left:12px; margin-top:1px;">Enviar a otra dirección</div>
                    </div>
                </div>


                <div id="div_nuevo_origen" style="float:left; display:none">
                    <input class="input" type="text" name="nuevo_origen_remitente" id="nuevo_origen_remitente" placeholder="Remitente" style="width:calc(100% - 22px); float:left; margin-top: 20px;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('nuevo_origen_cp').focus();
                        }"/>
                    <input class="input_buscar" type="text" name="nuevo_origen_cp" id="nuevo_origen_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 8) {
                        document.getElementById('nuevo_origen_poblacion').value = '';
                        buscar_poblacion(this.value, 'listado_buscar_codigo_postal_origen');
                    } else if (event.keyCode == 13) {
                        seleccionar_poblacion_intro(this.value, 'listado_buscar_codigo_postal_origen')
                    } else {
                        buscar_poblacion(this.value, 'listado_buscar_codigo_postal_origen')
                    }" onBlur="if (document.getElementById('nuevo_origen_cp').value == '') {
                                document.getElementById('nuevo_origen_poblacion').value = ''; }"/>
                    <input class="input" type="text" name="nuevo_origen_poblacion" id="nuevo_origen_poblacion" placeholder="Población" style="width:calc(100% - 175px); float:left; margin-left:20px; margin-top:20px;" readonly="readonly"/>
                    <div id="listado_buscar_codigo_postal_origen" class="listado_busquedas" style="float:left; width: 341px; margin-top: 100px;"></div>

                    <input class="input" type="text" name="nuevo_origen_direccion" id="nuevo_origen_direccion" placeholder="Dirección" style="width:calc(100% - 22px); float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('nuevo_origen_telefono').focus(); }"/>

                    <input class="input" type="text" name="nuevo_origen_telefono" id="nuevo_origen_telefono" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('nuevo_origen_email').focus(); }"/>

                    <input class="input" type="text" name="nuevo_origen_email" id="nuevo_origen_email" placeholder="Email" style="width:calc(100% - 175px); margin-left:20px; float:left; margin-top:20px;"/>

                    <div style="float:left; margin-top:20px; width:100%; text-align:right"><input type="checkbox" name="nuevo_origen_guardar" id="nuevo_origen_guardar" /><label class="label" style="width:235px;" for="nuevo_origen_guardar">Guardar como nuevo origen habitual</label></div>
                </div>


                <div style="width:100%; float:left; font-family:'negrita', 'negritaIE'; margin-bottom:10px; margin-top:35px;">Contenido</div>

                <div id="mostrar_contenido" style="float:left; width:100%"></div>

                <div id="nuevo_pedido_mensaje_grabado" style="float:left; width: 100%; background:#b4d143; margin-top:58px; color:#FFF; display:none">
                    <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                    <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Pedido realizado con éxito</div>
                </div>

                <button id="boton_nuevo_pedido_finalizar" class="boton" style="float:right; margin-top: 60px; margin-left:20px;" onClick="grabar_pedido(document.getElementById('nuevo_origen_remitente').value, document.getElementById('nuevo_origen_cp').value, document.getElementById('nuevo_origen_poblacion').value, document.getElementById('nuevo_origen_direccion').value, document.getElementById('nuevo_origen_telefono').value, document.getElementById('nuevo_origen_email').value, document.getElementById('nuevo_origen_guardar').checked)">Finalizar pedido</button>
                <button id="boton_nuevo_pedido_mas_articulos" class="boton" style="float:right; margin-top: 60px;" onClick="dibujar_carrito();
                        document.getElementById('div_material').style.display = 'block';
                        document.getElementById('div_carrito').style.display = 'block';
                        document.getElementById('div_confirmar_carrito').style.display = 'none';">Añadir más artículos</button>
                <button id="boton_nuevo_pedido_cancelar" class="boton_rojo" style="float:left; margin-top: 60px;" onClick="cancelar_pedido();">Cancelar pedido</button>

            </div>




            <div class="l" id="div_material">
                <div class="titulo">
                    <div style="float:left">Material</div>        	
<!--                    <div style="float:right; display:none;">
                        <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_material').fadeToggle(200);"><img id="ayuda_material_i" src="img/info.png" width="20" height="20" /></div>

                        <div class="ayuda_videos" id="ayuda_material" style="display:none">
                            <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                            <div id="ayuda_material_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                            </div>
                        </div>

                    </div>-->


                </div>
                <div class="subrayado_titulo"></div>

                <div id="mostrar_material" style="float:left; width:100%;"></div>
            </div>





            <div class="s">
                <div class="s" id="div_carrito" style="margin-left:0px; display:none;">
                    <div class="titulo">
                        <div style="float:left">Carrito</div>
<!--                        <div style="float:right; display:none;">
                            <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_carrito').fadeToggle(200);"><img id="ayuda_carrito_i" src="img/info.png" width="20" height="20" /></div>

                            <div class="ayuda_videos" id="ayuda_carrito" style="display:none">
                                <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                <div id="ayuda_carrito_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                    <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                    <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                </div>
                            </div>

                        </div>-->


                    </div>
                    <div class="subrayado_titulo"></div>

                    <div id="mostrar_carrito" style="float:left; width:100%;"></div>
                </div>





                <div class="s" id="div_pedidos" style="margin-left:0px;">
                    <div class="titulo">
                        <div style="float:left">Pedidos</div>        	
<!--                        <div style="float:right; display:none;">
                            <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_pedidos').fadeToggle(200);"><img id="ayuda_pedidos_i" src="img/info.png" width="20" height="20" /></div>

                            <div class="ayuda_videos" id="ayuda_pedidos" style="display:none">
                                <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                <div id="ayuda_pedidos_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                    <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                    <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                </div>
                            </div>

                        </div>-->


                    </div>
                    <div class="subrayado_titulo"></div>

                    <div id="mostrar_pedidos" style="float:left; width:100%;"></div>
                </div>
            </div>
        </div>

<?php include 'footer.php'; ?>
    </body>
</html>
<script>
    //IACI-27 (gif carga)
    var estadoCarga = 0;
    var timer = setInterval(() => {
        if(estadoCarga != 4){ 
            $("#cargando").show();
        }else{
            $("#cargando").hide();
            clearInterval(timer);
        }
    }, 250);
    cargar_material();
    dibujar_origenes();
    cargar_pedidos();
    cargarTodasPoblaciones();
</script>