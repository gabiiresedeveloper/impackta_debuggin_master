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
        <title>Impackta - Contactos</title>
        <style>
            #tabla_direcciones_length{
                display:none;
            }


            #tabla_direcciones_filter{
                width:474px;
                margin-top: -21px;
            }


            #div_datos_nueva_direccion{
                width:500px;
            }


            #listado_nueva_direccion_buscar_pais{
                width:496px;
            }

            #nueva_direccion_pais{
                width:476px;
            }

            #nueva_direccion_destinatario{
                width:324px;
            }

            #nueva_direccion_contacto{
                width:476px;
            }

            #nueva_direccion_poblacion{
                width:324px;
            }

            #nueva_direccion_direccion{
                width:476px;
            }

            #nueva_direccion_telefono{
                width:217px;
            }

            #nueva_direccion_movil{
                width:217px;
            }

            #nueva_direccion_email{
                width:476px;
            }

            #nueva_direccion_observaciones{
                width:476px;
            }


            #mostrar_chart_estadisticas_direcciones2{
                width:calc(50% - 10px);
                margin-left:20px;
            }


            @media screen and (max-width: 1615px){	
                #div_nueva_direccion{
                    width:1151px;
                }

                #div_pantallas_nueva_direccion{
                    width:1151px;
                }

                #div_datos_nueva_direccion{
                    width:897px;
                }

                #div_datos_interes{
                    width:1151px;
                }

                #div_direcciones_habituales{
                    width:1151px;
                }


                #listado_nueva_direccion_buscar_pais{
                    width:890px;
                }

                #nueva_direccion_pais{
                    width:870px;
                }

                #nueva_direccion_destinatario{
                    width:720px;
                }

                #nueva_direccion_contacto{
                    width:870px;
                }

                #nueva_direccion_poblacion{
                    width:720px;
                }

                #nueva_direccion_direccion{
                    width:870px;
                }

                #nueva_direccion_telefono{
                    width:413px;
                }

                #nueva_direccion_movil{
                    width:413px;
                }

                #nueva_direccion_email{
                    width:870px;
                }

                #nueva_direccion_observaciones{
                    width:870px;
                }

                #mostrar_chart_estadisticas_direcciones2{
                    width:calc(50% - 130px);
                    margin-left:120px;
                }

            }


            @media screen and (max-width: 1210px){	
                #div_nueva_direccion{
                    width:754px;
                }

                #div_pantallas_nueva_direccion{
                    width:754px;
                }

                #div_datos_nueva_direccion{
                    width:500px;
                }

                #div_datos_interes{
                    width:754px;
                }

                #div_direcciones_habituales{
                    width:754px;
                }


                #listado_nueva_direccion_buscar_pais{
                    width:496px;
                }

                #nueva_direccion_pais{
                    width:476px;
                }

                #nueva_direccion_destinatario{
                    width:324px;
                }

                #nueva_direccion_contacto{
                    width:476px;
                }

                #nueva_direccion_poblacion{
                    width:324px;
                }

                #nueva_direccion_direccion{
                    width:476px;
                }

                #nueva_direccion_telefono{
                    width:217px;
                }

                #nueva_direccion_movil{
                    width:217px;
                }

                #nueva_direccion_email{
                    width:476px;
                }

                #nueva_direccion_observaciones{
                    width:476px;
                }


                #mostrar_chart_estadisticas_direcciones2{
                    width:calc(50% - 10px);
                    margin-left:20px;
                }
            }
        </style>
        <script>

            var paises = new Array();
            var poblaciones = new Array();
            var etiquetas = new Array();

            var etiquetasFiltros = new Array();


            var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];

            var nuevaDireccionEmail = "N";
            var nuevaDireccionSms = "N";
            var nuevaDireccionEtiqueta = new Array();
            var nuevaDireccionUsuarios = new Array();



            var editarDireccionEmail = "N";
            var editarDireccionSms = "N";
            var editarDireccionEtiqueta = new Array();


            /****************************************************************************
             CARGO TODOS LOS PAISES
             *****************************************************************************/

            function cargarTodosPaises() {
                $.ajax({
                    url: 'cargar_todos_paises.php',
                    success: function (response) {
                        paises = response;
                    }, dataType: "json"
                });
            }

            /****************************************************************************
             SCROLL NUEVA DIRECCION HABITUAL
             *****************************************************************************/

            function scroll_nueva_direccion(margen) {
                $("#nueva_direccion_scroll").animate({
                    marginLeft: margen + "%"
                }, 500);
            }

            /****************************************************************************
             CARGA USUARIOS NUEVA DIRECCION
             *****************************************************************************/

            function cargar_usuarios_nueva_direccion() {
                $("#cargando").show();
                $.ajax({
                    url: 'cargar_usuarios_tabla.php',
                    success: function (response) {
                        $("#mostrar_usuarios_nueva_direccion").html(response);
                        setTimeout(function () {
                            $("#cargando").fadeOut(400);
                        }, 1500);
                    }
                });
            }



            function seleccionar_usuario(user) {
                var existe = false;
                var i = 0;

                while (i < nuevaDireccionUsuarios.length && existe == false) {
                    if (nuevaDireccionUsuarios[i] == user) {
                        existe = true
                        nuevaDireccionUsuarios.splice(i, 1);
                    }

                    i = i + 1
                }


                if (existe == true) {
                    document.getElementById('tabla_usuarios_fila_' + user).style.backgroundColor = "";
                    document.getElementById('tabla_usuarios_fila_' + user).style.color = "";
                } else {
                    document.getElementById('tabla_usuarios_fila_' + user).style.backgroundColor = "#1AC1F0";
                    document.getElementById('tabla_usuarios_fila_' + user).style.color = "#FFF";

                    nuevaDireccionUsuarios.push(user);
                }
            }


            /****************************************************************************
             CARGO TODAS LAS POBLACIONES Y LAS GUARDO EN UN ARRAY
             *****************************************************************************/
            function cargarTodasPoblaciones() {
                $.ajax({
                    url: 'cargar_todas_poblaciones.php',
                    success: function (response) {
                        poblaciones = response;
                    }, dataType: "json"
                });
            }



            /**************************************************************
             *					CARGAR ETIQUETAS
             ***************************************************************/


            function cargar_etiquetas() {
                $.ajax({
                    url: 'cargar_etiquetas.php',
                    success: function (response) {
                        etiquetas = response;


                        for (i = 0; i < etiquetas.length; i++) {
                            var existe = false;
                            var a = 0;

                            while (a < etiquetasFiltros.length && existe == false) {
                                if (etiquetas[i][0] == etiquetasFiltros[a][0])
                                    existe = true;

                                a = a + 1;
                            }

                            if (existe == false) {
                                var eti = new Array();

                                eti.push(etiquetas[i][0]);
                                eti.push(etiquetas[i][1]);
                                eti.push(etiquetas[i][2]);
                                eti.push(true);

                                etiquetasFiltros.push(eti);
                            }
                        }

                        cargar_direcciones();

                    }, dataType: "json"
                });
            }




            /**************************************************************
             *					BUSCAR ETIQUETAS
             ***************************************************************/

            function buscar_etiqueta(buscar, origen) {
                var n = buscar.trim().length;

                var html = "";

                if (etiquetas.length > 0) {
                    if (n > 0) {
                        for (i = 0; i < etiquetas.length; i++) {
                            if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                                var nombre = etiquetas[i][1];

                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_etiqueta('" + i + "', '" + origen + "')\"><div style='float: left'>" + nombre + "</div></div>"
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
            }



            /**************************************************************
             *					SELECCIONAR ETIQUETA
             ***************************************************************/

            function seleccionar_etiqueta(buscar, origen) {
                var idEtiqueta = etiquetas[buscar][0];
                var nombre = etiquetas[buscar][1];
                var color = etiquetas[buscar][2];

                var existe = false;

                if (origen == 'listado_nueva_direccion_etiqueta') {
                    for (i = 0; i < nuevaDireccionEtiqueta.length; i++) {
                        if (nuevaDireccionEtiqueta[i][0] == idEtiqueta)
                            existe = true;
                    }
                } else if (origen == 'listado_editar_direccion_etiqueta') {
                    for (i = 0; i < editarDireccionEtiqueta.length; i++) {
                        if (editarDireccionEtiqueta[i][0] == idEtiqueta)
                            existe = true;
                    }
                }


                if (existe == false) {
                    var etiqueta = new Array();

                    etiqueta.push(idEtiqueta);
                    etiqueta.push(nombre);
                    etiqueta.push(color);



                    if (origen == 'listado_nueva_direccion_etiqueta') {
                        nuevaDireccionEtiqueta.push(etiqueta);
                        document.getElementById('nueva_direccion_etiquetas').value = '';
                    } else if (origen == 'listado_editar_direccion_etiqueta') {
                        document.getElementById('editar_direccion_etiquetas').value = '';
                        editarDireccionEtiqueta.push(etiqueta);
                    }
                }

                buscar_etiqueta("", origen);

                dibujar_etiqueta(origen);
            }




            /**************************************************************
             *					NUEVA ETIQUETA
             ***************************************************************/

            function nueva_etiqueta(nombre, origen) {
                var maximo = 15;
                var minimo = 0;

                var existe = false;
                var numEtiqueta = 0;

                for (i = 0; i < etiquetas.length; i++) {
                    if (etiquetas[i][1].toUpperCase() == nombre.toUpperCase()) {
                        existe = true;
                        numEtiqueta = i;
                    }
                }

                if (existe == false) {
                    if (origen == 'listado_nueva_direccion_etiqueta') {
                        for (i = 0; i < nuevaDireccionEtiqueta.length; i++) {
                            if (nuevaDireccionEtiqueta[i][1].toUpperCase() == nombre.toUpperCase()) {
                                existe = true;
                            }
                        }
                    } else if (origen == 'listado_editar_direccion_etiqueta') {
                        for (i = 0; i < editarDireccionEtiqueta.length; i++) {
                            if (editarDireccionEtiqueta[i][1].toUpperCase() == nombre.toUpperCase()) {
                                existe = true;
                            }
                        }
                    }


                    if (existe == false) {
                        var idEtiqueta = 0;
                        var nombre = nombre;
                        var color = colores[Math.floor(Math.random() * (maximo - minimo) + minimo)];

                        var etiqueta = new Array();

                        etiqueta.push(idEtiqueta);
                        etiqueta.push(nombre);
                        etiqueta.push(color);



                        if (origen == 'listado_nueva_direccion_etiqueta') {
                            nuevaDireccionEtiqueta.push(etiqueta);
                            document.getElementById('nueva_direccion_etiquetas').value = '';
                        } else if (origen == 'listado_editar_direccion_etiqueta') {
                            editarDireccionEtiqueta.push(etiqueta);
                            document.getElementById('editar_direccion_etiquetas').value = '';
                        }

                        buscar_etiqueta("", origen);

                        dibujar_etiqueta(origen);
                    }
                } else {
                    seleccionar_etiqueta(numEtiqueta, origen);
                }
            }



            /**************************************************************
             *					DIBUJAR ETIQUETA
             ***************************************************************/

            function dibujar_etiqueta(origen) {
                var html = '';


                if (origen == 'listado_nueva_direccion_etiqueta') {
                    for (i = nuevaDireccionEtiqueta.length - 1; i >= 0; i--) {
                        html = html + '<div class="etiqueta" style="background:#' + nuevaDireccionEtiqueta[i][2] + ';">';
                        html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;" onclick="menu_colores_etiqueta(' + i + ', event.pageY, event.pageX, \'' + origen + '\');">' + nuevaDireccionEtiqueta[i][1] + '</div>';
                        html = html + '<div style="float:left; margin-top:6px; margin-left:13px;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                        html = html + '</div>';
                    }

                    document.getElementById('nueva_direccion_etiquetas_listado').innerHTML = html;
                } else if (origen == 'listado_editar_direccion_etiqueta') {
                    for (i = editarDireccionEtiqueta.length - 1; i >= 0; i--) {
                        html = html + '<div class="etiqueta" style="background:#' + editarDireccionEtiqueta[i][2] + ';">';
                        html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;" onclick="menu_colores_etiqueta(' + i + ', event.pageY, event.pageX, \'' + origen + '\');">' + editarDireccionEtiqueta[i][1] + '</div>';
                        html = html + '<div style="float:left; margin-top:6px; margin-left:13px;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                        html = html + '</div>';
                    }

                    document.getElementById('editar_direccion_etiquetas_listado').innerHTML = html;
                }
            }



            /**************************************************************
             *					BORRAR ETIQUETA
             ***************************************************************/

            function borrar_etiqueta(num, origen) {
                if (origen == 'listado_nueva_direccion_etiqueta')
                    nuevaDireccionEtiqueta.splice(num, 1);
                else if (origen == 'listado_editar_direccion_etiqueta')
                    editarDireccionEtiqueta.splice(num, 1);

                dibujar_etiqueta(origen);
            }



            /**************************************************************
             *					MENU COLORES ETIQUETA
             ***************************************************************/

            var numOld = -1;

            function menu_colores_etiqueta(num, top, left, origen) {
                if (num != numOld) {
                    var html = '';
                    html = html + '<div style="float:left; margin-left: 10px;"><img src="img/triangulo3.png" width="14" height="7" /></div>';
                    html = html + '<div id="menu_individual_direccion_opciones" style="float:left; width:100%; background:#f0f0f1; padding-top:5px; padding-rigth:5px;">';

                    for (i = 0; i < colores.length; i++) {
                        html = html + '<div style="width:10px; height: 10px; float:left; margin-left:5px; margin-bottom:5px; cursor:pointer; background:#' + colores[i] + '" onclick="cambiar_color_etiqueta(' + num + ', \'' + colores[i] + '\', \'' + origen + '\');">&nbsp;</div>';
                    }

                    html = html + '</div>';

                    top = top + 15;
                    left = left - 10;


                    document.getElementById('menu_colores').innerHTML = html;
                    document.getElementById('menu_colores').style.top = top + "px";
                    document.getElementById('menu_colores').style.left = left + "px";

                    $('#menu_colores').fadeOut(0);
                    $('#menu_colores').fadeIn();

                    numOld = num;
                } else {
                    $('#menu_colores').fadeOut();
                    numOld = -1;
                }
            }




            /**************************************************************
             *					CAMBIAR COLOR
             ***************************************************************/

            function cambiar_color_etiqueta(num, color, origen) {
                menu_colores_etiqueta(num, 0, 0, origen);

                if (origen == 'listado_nueva_direccion_etiqueta')
                    nuevaDireccionEtiqueta[num][2] = color;
                else if (origen == 'listado_editar_direccion_etiqueta')
                    editarDireccionEtiqueta[num][2] = color;

                dibujar_etiqueta(origen);
            }




            /**************************************************************
             *				ESTADISTICAS DIRECCIONES
             ***************************************************************/

            function cargar_estadisticas_direcciones() {
                $.ajax({
                    url: 'cargar_estadisticas_direcciones.php',
                    success: function (response) {
                        $("#mostrar_estadisticas_direcciones").html(response);
                    }
                });
            }




            /**************************************************************
             *				DIRECCIONES HABITUALES
             ***************************************************************/

            function cargar_direcciones() {
                var parametros = {"etiquetas": JSON.stringify(etiquetasFiltros)};

                $.ajax({
                    data: parametros,
                    url: 'cargar_direcciones.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_direcciones").html(response);
                    }
                });
            }



            /**************************************************************
             *				NUEVA DIRECCION HABITUAL
             ***************************************************************/

            function guardar_nueva_direccion(destinatario, codigo, contacto, cp, poblacion, direccion, telefono, movil, email, observaciones, pais) {

                var paisCorrecto = false;

                var i = 0;

                while (i < paises.length && paisCorrecto == false) {
                    if (paises[i][0].toUpperCase() == pais.toUpperCase()) {
                        paisCorrecto = true;
                    }

                    i = i + 1;
                }


                expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                if (destinatario.trim().length == 0 || cp.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0 || pais.trim().length == 0) {
                    Swal.fire({
                        text: "Debe indicar un país, destinatario, código postal, población y dirección"});
                } else if (paisCorrecto == false) {
                    Swal.fire({
                        text: "El país indicado es incorrecto"});
                } else if (!expr.test(email) && email.trim().length > 0) {
                    Swal.fire({
                        text: "El email indicado es incorrecto"});
                } else {
                    var parametros = {"pais": pais, "destinatario": destinatario, "codigo": codigo, "contacto": contacto, "cp": cp, "poblacion": poblacion, "direccion": direccion, "telefono": telefono, "movil": movil, "email": email, "observaciones": observaciones, "aviso_email": nuevaDireccionEmail, "aviso_sms": nuevaDireccionSms, "etiquetas": JSON.stringify(nuevaDireccionEtiqueta), "usuarios": JSON.stringify(nuevaDireccionUsuarios)};

                    $.ajax({
                        data: parametros,
                        url: 'nueva_direccion_habitual.php',
                        type: 'post',
                        success: function (response) {

                            document.getElementById('boton_nuevo_contacto_guardar').style.display = 'none';
                            document.getElementById('nuevo_contacto_mensaje_grabado').style.display = 'block';


                            setTimeout(function () {
                                cargar_etiquetas();
                                cargar_estadisticas_direcciones();
                                cargar_usuarios_nueva_direccion();
                                scroll_nueva_direccion(0);

                                document.getElementById('nueva_direccion_pais').value = "ESPAÑA";
                                document.getElementById('nueva_direccion_destinatario').value = "";
                                document.getElementById('nueva_direccion_codigo').value = "";
                                document.getElementById('nueva_direccion_contacto').value = "";
                                document.getElementById('nueva_direccion_cp').value = "";
                                document.getElementById('nueva_direccion_poblacion').value = "";
                                document.getElementById('nueva_direccion_direccion').value = "";
                                document.getElementById('nueva_direccion_telefono').value = "";
                                document.getElementById('nueva_direccion_movil').value = "";
                                document.getElementById('nueva_direccion_email').value = "";
                                document.getElementById('nueva_direccion_observaciones').value = "";
                                document.getElementById('nueva_direccion_etiquetas').value = "";

                                document.getElementById('nueva_direccion_poblacion').readOnly = true;

                                nuevaDireccionEmail = "N";
                                nuevaDireccionSms = "N";
                                nuevaDireccionEtiqueta = new Array();
                                nuevaDireccionUsuarios = new Array();

                                document.getElementById('nueva_direccion_aviso_email').classList.remove('boton_redondeado_activado');
                                document.getElementById('nueva_direccion_aviso_email').className = 'boton_redondeado';

                                document.getElementById('nueva_direccion_aviso_sms').classList.remove('boton_redondeado_activado');
                                document.getElementById('nueva_direccion_aviso_sms').className = 'boton_redondeado';

                                dibujar_etiqueta('listado_nueva_direccion_etiqueta');

                                document.getElementById('nuevo_contacto_mensaje_grabado').style.display = 'none';
                                document.getElementById('boton_nuevo_contacto_guardar').style.display = 'block';
                            }, 3000);


                        }
                    });
                }
            }







            /**************************************************************
             *					BUSCAR POBLACION
             ***************************************************************/

            function buscar_poblacion(buscar, origen) {
                var n = buscar.trim().length;

                var html = "";

                if (n > 3) {

                    if (poblaciones.length > 0) {

                        for (i = 0; i < poblaciones.length; i++) {
                            if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0) {
                                var cp = poblaciones[i][2];
                                var nombre = poblaciones[i][1];

                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion('" + i + "', '" + origen + "')\"><div style='float: left'>" + cp + " - " + nombre + "</div></div>"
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



            /**************************************************************
             *					SELECCIONAR POBLACION
             ***************************************************************/

            function seleccionar_poblacion(buscar, origen) {
                cp = poblaciones[buscar][2];
                nombre = poblaciones[buscar][1];

                if (origen == "listado_nueva_direccion_poblacion") {
                    document.getElementById('nueva_direccion_cp').value = cp;
                    document.getElementById('nueva_direccion_poblacion').value = nombre;

                    document.getElementById('nueva_direccion_direccion').focus();
                } else if (origen == "listado_editar_direccion_poblacion") {
                    document.getElementById('editar_direccion_cp').value = cp;
                    document.getElementById('editar_direccion_poblacion').value = nombre;

                    document.getElementById('editar_direccion_direccion').focus();
                }

                buscar_poblacion("", origen);
            }


            /**************************************************************
             *					SELECCIONAR POBLACION INTRO
             ***************************************************************/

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
             *					MOSTRAR ETIQUETAS
             ***************************************************************/


            function mostrar_etiqueta(top, left) {
                dibujar_etiquetas_filtro();

                $('#etiquetas_filtros').fadeToggle();

                top = top + 15;
                left = left - document.getElementById('etiquetas_filtros').offsetWidth + 12;

                document.getElementById('etiquetas_filtros').style.top = top + "px";
                document.getElementById('etiquetas_filtros').style.left = left + "px";
            }


            function dibujar_etiquetas_filtro() {
                var html = "";

                for (i = 0; i < etiquetasFiltros.length; i++) {
                    if (etiquetasFiltros[i][3] == true)
                        html = html + '<div class="etiqueta" style="background:#' + etiquetasFiltros[i][2] + ';" onclick="cambiar_estado_etiqueta_filtro(' + i + ')">';
                    else
                        html = html + '<div class="etiqueta" style="background:#c8c9cb;"  onclick="cambiar_estado_etiqueta_filtro(' + i + ')">';

                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + etiquetasFiltros[i][1] + '</div>';
                    html = html + '</div>';
                }

                document.getElementById('etiquetas_filtros').innerHTML = html;
            }


            function cambiar_estado_etiqueta_filtro(etiqueta) {
                if (etiquetasFiltros[etiqueta][3] == true)
                    etiquetasFiltros[etiqueta][3] = false;
                else
                    etiquetasFiltros[etiqueta][3] = true;

                dibujar_etiquetas_filtro();
                cargar_direcciones();
            }
        </script>
    </head>

    <body>


        <div class="contenido">
            <div class="titulo_menu">Contactos</div>


            <div class="m" id="div_nueva_direccion" style="height:592px;">
                <div class="titulo">
                    <div style="float:left">Nueva dirección habitual</div>        	
                    <div style="float:right; display:none;">
                        <div onMouseMove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; cursor:pointer;"><img id="ayuda_nueva_direccion_i" src="img/info.png" width="20" height="20" /></div>
                    </div>


                </div>
                <div class="subrayado_titulo"></div>

                <div class="m" id="div_pantallas_nueva_direccion" style="float:left; overflow:hidden; margin-left: 0px;">

                    <div id="nueva_direccion_scroll" style="float:left; width:200%">
                        <div style="float:left; width:50%">
                            <div id="div_datos_nueva_direccion" style="float:left;">
                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">Datos del destinatario</div>

                                <input class="input" type="text" name="nueva_direccion_pais" id="nueva_direccion_pais" placeholder="País" style="float:left; margin-top:20px" value="ESPAÑA"  onKeyUp="if (event.keyCode == 13) {
                                            seleccionar_pais_intro(this.value, 'listado_nueva_direccion_buscar_pais')
                                        } else {
                                            buscar_paises(this.value, 'listado_nueva_direccion_buscar_pais');
                                        }"/>
                                <div id="listado_nueva_direccion_buscar_pais" class="listado_busquedas" style="float:left; margin-top: 66px; max-height: 256px; overflow: auto;"></div>

                                <input class="input" type="text" name="nueva_direccion_destinatario" id="nueva_direccion_destinatario" placeholder="Destinatario" style="float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nueva_direccion_codigo').focus();
                                        }"/>
                                <input class="input" type="text" name="nueva_direccion_codigo" id="nueva_direccion_codigo" placeholder="Cód. Dest." style="width:110px; float:left; margin-left:20px; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nueva_direccion_contacto').focus();
                                        }"/>

                                <input class="input" type="text" name="nueva_direccion_contacto" id="nueva_direccion_contacto" placeholder="Persona de contacto" style="float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nueva_direccion_cp').focus(); }"/>

                                <input class="input_buscar" type="text" name="nueva_direccion_cp" id="nueva_direccion_cp" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px" onKeyUp="
                                        if (event.keyCode == 13 && (document.getElementById('nueva_direccion_pais').value == 'ESPAÑA' || document.getElementById('nueva_direccion_pais').value == 'PORTUGAL' || document.getElementById('nueva_direccion_pais').value == 'ANDORRA')) {
                                            seleccionar_poblacion_intro(this.value, 'listado_nueva_direccion_poblacion')
                                        } else if (document.getElementById('nueva_direccion_pais').value == 'ESPAÑA' || document.getElementById('nueva_direccion_pais').value == 'PORTUGAL' || document.getElementById('nueva_direccion_pais').value == 'ANDORRA') {
                                            buscar_poblacion(this.value, 'listado_nueva_direccion_poblacion')
                                        }" 

                                       onBlur="if (document.getElementById('nueva_direccion_cp').value == '') {
                                                   document.getElementById('nueva_direccion_poblacion').value = '';
                                               }"/>
                                <input class="input" type="text" name="nueva_direccion_poblacion" id="nueva_direccion_poblacion" placeholder="Población" style="float:left; margin-left:20px; margin-top:20px" readonly="readonly"/>
                                <div id="listado_nueva_direccion_poblacion" class="listado_busquedas" style="float:left; width: 496px; margin-top: 216px; height: 340px; overflow: auto;"></div>

                                <input class="input" type="text" name="nueva_direccion_direccion" id="nueva_direccion_direccion" placeholder="Dirección" style="float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nueva_direccion_telefono').focus(); }"/>

                                <input class="input" type="text" name="nueva_direccion_telefono" id="nueva_direccion_telefono" placeholder="Teléfono" style="float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nueva_direccion_movil').focus(); }"/>
                                <input class="input" type="text" name="nueva_direccion_movil" id="nueva_direccion_movil" placeholder="Móvil" style="float:left; margin-left:20px; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nueva_direccion_email').focus(); }"/>

                                <input class="input" type="text" name="nueva_direccion_email" id="nueva_direccion_email" placeholder="E-mail" style="float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nueva_direccion_observaciones').focus(); }"/>

                                <input class="input" type="text" name="nueva_direccion_observaciones" id="nueva_direccion_observaciones" placeholder="Observaciones" style="float:left; margin-top:20px"/>

                            </div>
                            <div style="float:left; width:233px; margin-left:20px;">
                                <div style="float:left; width:100%;  font-family:'negrita', 'negritaIE'">Servicios activos</div>

                                <div id="nueva_direccion_aviso_email" class="boton_redondeado" style="float:left; margin-top:20px; width:180px;" onClick="if (nuevaDireccionEmail == 'N') {
                                            nuevaDireccionEmail = 'S'; document.getElementById('nueva_direccion_aviso_email').className = 'boton_redondeado_activado';
                                        } else {
                                            nuevaDireccionEmail = 'N';
                                            document.getElementById('nueva_direccion_aviso_email').classList.remove('boton_redondeado_activado');
                                            document.getElementById('nueva_direccion_aviso_email').className = 'boton_redondeado';
                                        }">Follow Up EMAIL</div>
                                <div id="nueva_direccion_aviso_sms" class="boton_redondeado" style="float:left; margin-top:20px; width:180px;" onClick="if (nuevaDireccionSms == 'N') {
                                            nuevaDireccionSms = 'S';
                                            document.getElementById('nueva_direccion_aviso_sms').className = 'boton_redondeado_activado'; } else {
                                            nuevaDireccionSms = 'N';
                                            document.getElementById('nueva_direccion_aviso_sms').classList.remove('boton_redondeado_activado');
                                            document.getElementById('nueva_direccion_aviso_sms').className = 'boton_redondeado';
                                        }">Follow Up SMS</div>

                                <div style="float:left; width:100%;  font-family:'negrita', 'negritaIE'; margin-top:72px;">Info. complementaria</div>
                                <input class="input_nuevo" type="text" name="nueva_direccion_etiquetas" id="nueva_direccion_etiquetas" placeholder="Tags" style="width:211px; float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                                            nueva_etiqueta(this.value, 'listado_nueva_direccion_etiqueta') } else {
                                            buscar_etiqueta(this.value, 'listado_nueva_direccion_etiqueta')
                                        }"/>
                                <div id="listado_nueva_direccion_etiqueta" class="listado_busquedas" style="float:left; width: 231px; margin-top: 266px; max-height: 160px; overflow: auto;"></div>

                                <div id="nueva_direccion_etiquetas_listado" style="float:left; width:100%; height:144px; overflow:auto; margin-top:20px;"></div>  

                                <?php
                                if ($_SESSION["contactosUsuarios"] == "0") {
                                    ?>
                                    <div style="float:right; margin-top:15px; cursor:pointer;" onClick="scroll_nueva_direccion(-100);">
                                        <div style="float:left;"><img src="img/user.png" width="18" height="20" /></div>
                                        <div style="float:left; margin-left:5px; margin-top:3px; text-decoration: underline; color: #1ac1f0;">Administrar permisos</div>   
                                    </div>       
                                    <?php
                                }
                                ?>
                            </div>
                        </div>

                        <div style="float:left; width:50%">                    	
                            <div style="float:left; cursor:pointer;" onClick="scroll_nueva_direccion(0);">
                                <div style="float:left;"><img src="img/flecha7.png" width="20" height="16" /></div>
                                <div style="float:left; margin-left:10px; text-decoration: underline; color: #1ac1f0;">Datos nueva dirección habitual</div>   
                            </div>

                            <div id="mostrar_usuarios_nueva_direccion" style="float:left; width:100%; margin-top:20px;"></div>
                        </div>
                    </div>	

                </div>


                <div id="nuevo_contacto_mensaje_grabado" style="float:left; width: 100%; background:#b4d143; color:#FFF; display:none">
                    <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                    <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Contacto guardado con éxito</div>
                </div>



                <button id="boton_nuevo_contacto_guardar" class="boton" style="float:right; margin-top: 2px;" onClick="guardar_nueva_direccion(document.getElementById('nueva_direccion_destinatario').value, document.getElementById('nueva_direccion_codigo').value, document.getElementById('nueva_direccion_contacto').value, document.getElementById('nueva_direccion_cp').value, document.getElementById('nueva_direccion_poblacion').value, document.getElementById('nueva_direccion_direccion').value, document.getElementById('nueva_direccion_telefono').value, document.getElementById('nueva_direccion_movil').value, document.getElementById('nueva_direccion_email').value, document.getElementById('nueva_direccion_observaciones').value, document.getElementById('nueva_direccion_pais').value);">Guardar</button>
            </div>


            <!-- Modificacion Francisco -->
            <div class="m" id="div_datos_interes" style="height:525px;">
                <div class="titulo">
                    <div style="float:left">Datos de interés</div>        	
                    <!-- De momentos no se vera ningun video.				
                    <div style="float:right; display:none;">
                                                            <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_datos_interes').fadeToggle(200);"><img id="ayuda_datos_interes_i" src="img/info.png" width="20" height="20" /></div>
                    
                                                            <div class="ayuda_videos" id="ayuda_datos_interes" style="display:none">
                                                                    <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                                    <div id="ayuda_datos_interes_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                            <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                            <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                                    </div>
                                                            </div>
                    
                                                    </div>-->


                </div>
                <div class="subrayado_titulo"></div>

                <div id="mostrar_estadisticas_direcciones" style="float:left; width:100%"></div>
                <div style="float:left; margin-top: 10px; width:calc(50% - 10px);">
                    <div style="float:left; width:100%;margin-top: 20px;  margin-bottom: 10px;font-family:'negrita', 'negritaIE'">Total envíos Vs. Envíos a dir. habituales</div>

                    <div id="botones-graficos" style="float: left; width: 100%; margin-left:3px; margin-bottom: 20px;">
                        <img id="icono1" src="img/lineas-no.png" style="cursor: pointer;display: none;" onClick="cambiarGraficoEnviosMensuales(1)">
                            <img id="icono10" src="img/lineas-activo.png" style="cursor: pointer;">

                                <img id="icono11" src="img/lineas_lleno-no.png" style="cursor: pointer;" onClick="cambiarGraficoEnviosMensuales(2)">
                                    <img id="icono100" src="img/lineas_lleno-activo.png" style="cursor: pointer;display: none;">

                                        <img id="icono101" src="img/barra-no.png" style="cursor: pointer;" onClick="cambiarGraficoEnviosMensuales(3)">
                                            <img id="icono110" src="img/barra-activa.png" style="cursor: pointer;display: none;">
                                                </div>

                                                <div style="float:left; width:100%; height: 255px;">

                                                    <canvas id="myChart"></canvas>
                                                    <div id="legend" style="float: left; width: 100%;" class="legend"></div>					
                                                </div>
                                                </div>

                                                <div id="mostrar_chart_estadisticas_direcciones2" style="float:left; margin-top:10px;">
                                                    <div style="float:left; width:100%;  margin-top: 20px;font-family:'negrita', 'negritaIE'">Dir. habituales según tags</div>

                                                    <div style="float:left; width:100%;margin-top: 10px;height: 255px;">

                                                        <div id="botones-graficos" style="float: left;width: 100%; margin-bottom:20px;">
                                                            <img onMouseMove="mostrar_title('Añadir/quitar tags grafico', event.pageY, event.pageX)" onMouseOut="ocultar_title();" id="icono111" src="img/control-etiquetas.png" style="cursor: pointer;" onClick="mostrar_etiquetas(event.pageY, event.pageX, 'etiquetas_filtros2');">
                                                        </div>

                                                        <canvas id="myChart1" style="height: 200px;"></canvas>					
                                                    </div>
                                                </div>


                                                </div>



                                                <div class="xl" id="div_direcciones_habituales">
                                                    <div class="titulo">
                                                        <div style="float:left">Direcciones habituales</div>        	
                                                        <!-- De moemento no se vera ningun video				
                                                        <div style="float:right; display:none;">
                                                                                                <div title="¿Cómo funciona?" style="float:left; cursor:pointer;" onClick="$('#ayuda_direcciones_habituales').fadeToggle(200);"><img id="ayuda_direcciones_habituales_i" src="img/info.png" width="20" height="20" /></div>
                                                        
                                                                                                <div class="ayuda_videos" id="ayuda_direcciones_habituales" style="display:none">
                                                                                                        <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                                                                                                        <div id="ayuda_direcciones_habituales_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                                                                                                                <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                                                                                                                <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                                                                                                        </div>
                                                                                                </div>
                                                        
                                                                                        </div>-->


                                                    </div>
                                                    <div class="subrayado_titulo"></div>

                                                    <div style="float:right">
                                                            <!--<div style="float:right; margin-left:20px; cursor:pointer; margin-top:3px;"><img src="img/exportar.png" width="15" height="15" /></div>-->
                                                        <div onMouseMove="mostrar_title('Tags', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:right; margin-left:20px; cursor:pointer;" onClick="mostrar_etiqueta(event.pageY, event.pageX);"><img src="img/etiqueta2.png" width="21" height="20" /></div>			
                                                    </div>



                                                    <div id="mostrar_direcciones" style="float:left; width:100%;"></div>   
                                                </div>
                                                </div>


                                                <div id="etiquetas_filtros" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; padding:10px; padding-bottom:0px; padding-right:0px; display:none; max-width: 400px;">

                                                </div>
                                                <div id="etiquetas_filtros2" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; padding:10px; padding-bottom:0px; padding-right:0px; display:none; max-width: 400px;">

                                                </div>
                                                <div id="menu_colores" style="float:left; position:absolute; z-index:1; width:80px; color:#FFF; display:none; z-index:5"></div>


                                                <?php include 'footer.php'; ?>
                                                </body>
                                                </html>
                                                <script>
                                                    cargar_estadisticas_direcciones();
                                                    cargar_etiquetas();
                                                    cargarTodasPoblaciones();
                                                    cargar_usuarios_nueva_direccion();
                                                    cargarTodosPaises();
                                                </script>
                                                <script type="text/javascript" src="js/Chart.js"></script>
                                                <script type="text/javascript">
                                                    /*
                                                     *Codigo Francisco
                                                     */
                                                    var myChart = undefined;
                                                    var chart2 = undefined;
                                                    //variables globales.
                                                    var MAX_ELEMENT = 12;
                                                    var CURRENT_ELEMENTS = 5;
                                                    var etiquetas_alfabeticas = Array();
                                                    var etiquetas_cantidad = Array();
                                                    var labels = [];
                                                    var datas = [];
                                                    //fin variables globales.
                                                    cargaGraficoEnviosMensuales();
                                                    cargaGraficoEtiquetas();


                                                    /*
                                                     @Nombre: cambiarGraficoEnviosMensuales(num)
                                                     @Param: num {1-3} 
                                                     @Descripcion: funcion que cambiara el aspecto del grafico.
                                                     @Return: -
                                                     @Fecha: 28/09/2017
                                                     */
                                                    function cambiarGraficoEnviosMensuales(num) {
                                                        myChart.destroy();
                                                        var ctx = document.getElementById('myChart').getContext('2d');

                                                        if (num == 1) {
                                                            $("#icono10").show();
                                                            $("#icono1").hide();

                                                            $("#icono100").hide();
                                                            $("#icono11").show();

                                                            $("#icono110").hide();
                                                            $("#icono101").show();

                                                            var data = [];
                                                            var data1 = [];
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
                                                                            pointRadius: '0',
                                                                        },
                                                                        {
                                                                            data: data1,
                                                                            backgroundColor: "rgb(26, 193, 240)",
                                                                            borderColor: "rgb(26, 193, 240)",
                                                                            fill: false,
                                                                            pointRadius: '0',
                                                                            label: "Envíos a dir. habituales",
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
                                                                                },
                                                                                gridLines: {
                                                                                    display: false
                                                                                }
                                                                            }]
                                                                    }
                                                                }
                                                            };
                                                            myChart = new Chart(ctx, config);

                                                            $.ajax({
                                                                url: 'dameTotalEnvios.php',
                                                                success: function (response) {
                                                                    for (var i = 0; i < response.length; i++) {
                                                                        v = response[i][1];
                                                                        f = response[i][0];
                                                                        data.push(v);
                                                                        labels.push(f);
                                                                    }
                                                                    myChart.update();
                                                                    $("#legend").html(myChart.generateLegend());
                                                                }, dataType: "json"
                                                            });
                                                            $.ajax({
                                                                url: 'dameTotalEnviosDH.php',
                                                                success: function (response) {
                                                                    for (var i = 0; i < response.length; i++) {
                                                                        v = response[i][1];
                                                                        data1.push(v);
                                                                    }
                                                                    myChart.update();
                                                                    $("#legend").html(myChart.generateLegend());
                                                                }, dataType: "json"
                                                            });

                                                        } else if (num == 2) {
                                                            $("#icono100").show();
                                                            $("#icono11").hide();

                                                            $("#icono10").hide();
                                                            $("#icono1").show();

                                                            $("#icono110").hide();
                                                            $("#icono101").show();
                                                            var ctx = document.getElementById('myChart').getContext('2d');
                                                            var data = [];
                                                            var data1 = [];
                                                            var labels = [];
                                                            var datasets = [];
                                                            var config = {
                                                                type: 'line',
                                                                data: {
                                                                    datasets: [{
                                                                            data: data,
                                                                            backgroundColor: "rgba(20, 138, 173,0.5)",
                                                                            borderColor: "rgba(20, 138, 173,0.5)",
                                                                            fill: true,
                                                                            label: "Total envíos",
                                                                            pointRadius: '0',
                                                                        },
                                                                        {
                                                                            data: data1,
                                                                            backgroundColor: "rgba(26, 193, 240,0.5)",
                                                                            borderColor: "rgba(26, 193, 240,0.5)",
                                                                            fill: true,
                                                                            pointRadius: '0',
                                                                            label: "Envíos a dir. habituales",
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
                                                                                },
                                                                                gridLines: {
                                                                                    display: false
                                                                                }
                                                                            }]
                                                                    }
                                                                }
                                                            };
                                                            myChart = new Chart(ctx, config);

                                                            $.ajax({
                                                                url: 'dameTotalEnvios.php',
                                                                success: function (response) {
                                                                    for (var i = 0; i < response.length; i++) {
                                                                        v = response[i][1];
                                                                        f = response[i][0];
                                                                        data.push(v);
                                                                        labels.push(f);
                                                                    }
                                                                    myChart.update();
                                                                    $("#legend").html(myChart.generateLegend());
                                                                }, dataType: "json"
                                                            });
                                                            $.ajax({
                                                                url: 'dameTotalEnviosDH.php',
                                                                success: function (response) {
                                                                    for (var i = 0; i < response.length; i++) {
                                                                        v = response[i][1];
                                                                        data1.push(v);
                                                                    }
                                                                    myChart.update();
                                                                    $("#legend").html(myChart.generateLegend());
                                                                }, dataType: "json"
                                                            });

                                                        } else if (num == 3) {
                                                            $("#icono110").show();
                                                            $("#icono101").hide();

                                                            $("#icono100").hide();
                                                            $("#icono11").show();

                                                            $("#icono10").hide();
                                                            $("#icono1").show();
                                                            var ctx = document.getElementById('myChart').getContext('2d');
                                                            var data = [];
                                                            var data1 = [];
                                                            var labels = [];
                                                            var datasets = [];
                                                            var config = {
                                                                type: 'bar',
                                                                data: {
                                                                    datasets: [{
                                                                            data: data,
                                                                            backgroundColor: "rgb(20, 138, 173)",
                                                                            borderColor: "rgb(20, 138, 173)",
                                                                            label: "Total envíos",
                                                                            pointRadius: '0',
                                                                        },
                                                                        {
                                                                            data: data1,
                                                                            backgroundColor: "rgb(26, 193, 240)",
                                                                            borderColor: "rgb(26, 193, 240)",
                                                                            pointRadius: '0',
                                                                            label: "Envíos a dir. habituales",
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
                                                                                },
                                                                                gridLines: {
                                                                                    display: false
                                                                                }
                                                                            }]
                                                                    }
                                                                }
                                                            };
                                                            myChart = new Chart(ctx, config);

                                                            $.ajax({
                                                                url: 'dameTotalEnvios.php',
                                                                success: function (response) {
                                                                    for (var i = 0; i < response.length; i++) {
                                                                        v = response[i][1];
                                                                        f = response[i][0];
                                                                        data.push(v);
                                                                        labels.push(f);
                                                                    }
                                                                    myChart.update();
                                                                    $("#legend").html(myChart.generateLegend());
                                                                }, dataType: "json"
                                                            });
                                                            $.ajax({
                                                                url: 'dameTotalEnviosDH.php',
                                                                success: function (response) {
                                                                    for (var i = 0; i < response.length; i++) {
                                                                        v = response[i][1];
                                                                        data1.push(v);
                                                                    }
                                                                    myChart.update();
                                                                    $("#legend").html(myChart.generateLegend());
                                                                }, dataType: "json"
                                                            });

                                                        }
                                                    }
                                                    ;

                                                    /*
                                                     @Nombre: cargaGraficoEnviosMensuales(tipo)
                                                     @Param: tipo {1-3} 
                                                     @Descripcion: funcion que consultara el numero de envios y envios con DH, lo pintara en la pagina. Segun 'tipo' pintara uno u otro. El grafico es en funcion de un mes.
                                                     @Return: -
                                                     @Fecha: 28/09/2017
                                                     */
                                                    function cargaGraficoEnviosMensuales() {
                                                        var ctx = document.getElementById('myChart').getContext('2d');
                                                        var data = [];
                                                        var data1 = [];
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
                                                                        label: "Total envíos",
                                                                        pointRadius: '0',
                                                                    },
                                                                    {
                                                                        data: data1,
                                                                        backgroundColor: "rgb(26, 193, 240)",
                                                                        borderColor: "rgb(26, 193, 240)",
                                                                        fill: false,
                                                                        pointRadius: '0',
                                                                        label: "Envíos a dir. habituales",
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
                                                                            },
                                                                            gridLines: {
                                                                                display: false
                                                                            }
                                                                        }]
                                                                }
                                                            }
                                                        };
                                                        //creamos el grafico vacio.
                                                        myChart = new Chart(ctx, config);

                                                        $.ajax({
                                                            url: 'dameTotalEnvios.php',
                                                            success: function (response) {
                                                                for (var i = 0; i < response.length; i++) {
                                                                    v = response[i][1];
                                                                    f = response[i][0];
                                                                    data.push(v);
                                                                    labels.push(f);
                                                                }
                                                                myChart.update();
                                                                $("#legend").html(myChart.generateLegend());
                                                            }, dataType: "json"
                                                        });
                                                        $.ajax({
                                                            url: 'dameTotalEnviosDH.php',
                                                            success: function (response) {
                                                                for (var i = 0; i < response.length; i++) {
                                                                    v = response[i][1];
                                                                    data1.push(v);
                                                                }
                                                                myChart.update();
                                                                $("#legend").html(myChart.generateLegend());
                                                            }, dataType: "json"
                                                        });
                                                    }
                                                    ;


                                                    /*
                                                     @Nombre: cargaGraficoEtiquetas()
                                                     @Param: - 
                                                     @Descripcion: funcion que consultara el numero de etiquetas y veces usada, lo mostrara en un grafico.
                                                     @Return: -
                                                     @Fecha: 02/10/2017
                                                     */
                                                    function cargaGraficoEtiquetas() {
                                                        var ctx = document.getElementById('myChart1').getContext('2d');
                                                        try {
                                                            $.ajax({
                                                                url: 'dameTotalEtiquetas.php',
                                                                success: function (response) {
                                                                    etiquetas_cantidad = response;
                                                                    console.log(response.length);
                                                                    labels = [];
                                                                    datas = [];
                                                                    for (var i = 0; i < response[0].length; i++) {
                                                                        datas.push(response[i][1]);
                                                                        labels.push(response[i][0]);
                                                                    }
                                                                    chart2 = new Chart(ctx, {
                                                                        type: 'radar',
                                                                        data: {
                                                                            labels: labels,
                                                                            datasets: [{
                                                                                    label: "Cantidad",
                                                                                    backgroundColor: 'rgba(26, 193, 240,0.5)',
                                                                                    borderColor: '#1ac1f0',
                                                                                    pointRadius: '0',
                                                                                    data: datas,
                                                                                    fill: true
                                                                                }]
                                                                        },
                                                                        options: {
                                                                            legend: {
                                                                                display: false
                                                                            },
                                                                            maintainAspectRatio: false,
                                                                            responsive: false,
                                                                            scale: {
                                                                                ticks: {
                                                                                    beginAtZero: true
                                                                                }
                                                                            }

                                                                        }
                                                                    });
                                                                }, dataType: "json"
                                                            });
                                                        } catch (e) {

                                                        }

                                                    }

                                                    /*
                                                     @Nombre: mostrar_etiquetas(top, left, id)
                                                     @Param: top (int), left (int), id (string) 
                                                     @Descripcion: funcion que mostrara etiquetas y permitira activarlas o desactivarlas.
                                                     @Return: -
                                                     @Fecha: 09/10/2017
                                                     */
                                                    function mostrar_etiquetas(top, left, id) {
                                                        dibujar_etiquetas_filtros(id);

                                                        $('#' + id).fadeToggle();

                                                        top = top + 15;
                                                        left = left - document.getElementById('etiquetas_filtros2').offsetWidth + 12;

                                                        $('#' + id).css({
                                                            "top": top + "px",
                                                            "left": left + "px"
                                                        });
                                                    }

                                                    /*
                                                     @Nombre: dibujar_etiquetas_filtros(id)
                                                     @Param: id (string) 
                                                     @Descripcion: funcion que dibujara las etiquetas.
                                                     @Return: -
                                                     @Fecha: 09/10/2017
                                                     */
                                                    function dibujar_etiquetas_filtros(id) {

                                                        etiquetas_alfabeticas = etiquetasFiltros.sort(function (a, b, c, d) {
                                                            if (a[1].toLowerCase() < b[1].toLowerCase())
                                                                return -1;
                                                            if (a[1].toLowerCase() > b[1].toLowerCase())
                                                                return 1;
                                                            return 0;
                                                        });
                                                        var content = "";
                                                        i = 0;
                                                        while (i < etiquetas_alfabeticas.length) {
                                                            if (etiquetas_alfabeticas[i][3] == true) {
                                                                content += '<div class="etiqueta" tipo="radar" num="' + i + '" estado="desactiva" id="etiqueta' + [i] + '" style="background:#c8c9cb;" onclick="cambiar_estado_etiqueta_radar(' + i + ')">';
                                                            }
                                                            content += '<div style="float:left; margin-top:3px; white-space: nowrap;">' + etiquetas_alfabeticas[i][1] + '</div>';
                                                            content += '</div>';
                                                            i++;
                                                        }

                                                        $("#" + id).html(content);

                                                        $("div[tipo='radar']").each(function (index, el) {
                                                            for (var i = 0; i < labels.length; i++) {
                                                                if (labels[i] == $(el).find("div").html()) {
                                                                    var num = $(el).attr("num");
                                                                    $(el).css({
                                                                        "background": '#' + etiquetas_alfabeticas[num][2]
                                                                    }).attr("estado", "activa");
                                                                }
                                                            }
                                                        });
                                                    }


                                                    /*
                                                     @Nombre: cambiar_estado_etiqueta_radar(id)
                                                     @Param: id (string) 
                                                     @Descripcion: funcion que cambiara el estado de una etiqueta.
                                                     @Return: -
                                                     @Fecha: 09/10/2017
                                                     */
                                                    function cambiar_estado_etiqueta_radar(id) {
                                                        var estado = $("#etiqueta" + id).attr("estado");
                                                        if (estado == "activa") {
                                                            if (CURRENT_ELEMENTS == 3) {
                                                                //nada
                                                            } else {
                                                                $("#etiqueta" + id).css({
                                                                    "background": "#c8c9cb"
                                                                }).attr("estado", "desactiva");
                                                                //quito el valor del grafico
                                                                for (var i = 0; i < datas.length; i++) {
                                                                    if (labels[i] == $("#etiqueta" + id).find("div").html()) {
                                                                        datas.splice(i, 1);
                                                                        labels.splice(i, 1);
                                                                    }
                                                                }
                                                                CURRENT_ELEMENTS--;
                                                            }
                                                        } else {
                                                            if (CURRENT_ELEMENTS == 12) {
                                                                //nada
                                                            } else {
                                                                $("#etiqueta" + id).css({
                                                                    "background": "#" + etiquetas_alfabeticas[id][2]
                                                                }).attr("estado", "activa");

                                                                //añado el valor al grafico
                                                                datas.push(etiquetas_cantidad[id][1]);
                                                                labels.push(etiquetas_cantidad[id][0]);
                                                                CURRENT_ELEMENTS++;
                                                            }
                                                        }
                                                        chart2.update();
                                                    }














                                                    /**************************************************************
                                                     *				PAISES
                                                     ***************************************************************/

                                                    function buscar_paises(buscar, origen) {
                                                        var n = buscar.trim().length;

                                                        var html = "";

                                                        if (paises.length > 0) {
                                                            if (n > 0) {
                                                                for (i = 0; i < paises.length; i++) {
                                                                    if (paises[i][0].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                                                                        html = html + "<div class='seleccion_lista' onclick=\"seleccionar_pais(" + i + ", '" + origen + "')\">" + paises[i][0] + "</div>"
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
                                                    }





                                                    function seleccionar_pais(num, origen) {
                                                        var pais = paises[num][0];

                                                        if (origen == "listado_nueva_direccion_buscar_pais") {
                                                            document.getElementById('nueva_direccion_pais').value = pais;
                                                            document.getElementById('nueva_direccion_destinatario').focus();


                                                            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA")
                                                                document.getElementById('nueva_direccion_poblacion').readOnly = true;
                                                            else
                                                                document.getElementById('nueva_direccion_poblacion').readOnly = false;


                                                            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                                                                document.getElementById('nueva_direccion_cp').value = "";
                                                                document.getElementById('nueva_direccion_poblacion').value = "";
                                                            }
                                                        } else if (origen == "listado_editar_direccion_buscar_pais") {
                                                            document.getElementById('editar_direccion_pais').value = pais;
                                                            document.getElementById('editar_direccion_destinatario').focus();


                                                            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA")
                                                                document.getElementById('editar_direccion_poblacion').readOnly = true;
                                                            else
                                                                document.getElementById('editar_direccion_poblacion').readOnly = false;


                                                            if (pais == "ESPAÑA" || pais == "PORTUGAL" || pais == "ANDORRA") {
                                                                document.getElementById('editar_direccion_cp').value = "";
                                                                document.getElementById('editar_direccion_poblacion').value = "";
                                                            }
                                                        }

                                                        buscar_paises("", origen);
                                                    }




                                                    function seleccionar_pais_intro(buscar, origen) {

                                                        var n = buscar.trim().length;

                                                        if (n > 0) {
                                                            var resultados = 0;
                                                            var i = 0;

                                                            var num = "";

                                                            while (i < paises.length && resultados <= 1) {
                                                                if (paises[i][0].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                                                                    num = i;

                                                                    resultados = resultados + 1
                                                                }

                                                                i = i + 1;
                                                            }

                                                            if (resultados == 1) {
                                                                seleccionar_pais(num, origen);
                                                            }
                                                        }
                                                    }


                                                    document.getElementById('nueva_direccion_pais').offsetHeight
                                                </script>
                                                <style type="text/css">

                                                    .legend {
                                                        list-style:none;
                                                        font-size: 10pt;
                                                        margin-left: -40px;
                                                        cursor: default;
                                                    }
                                                    .legend ul li{
                                                        list-style:none;
                                                        margin-bottom: 20px;
                                                        display: inline;
                                                        margin-left: 15px;
                                                    }
                                                    .legend ul li span{ 
                                                        width:20px; 
                                                        height:8px;
                                                        display:inline-block; 
                                                        margin-right:5px; 
                                                        border-radius: 15px;

                                                    }
                                                </style>