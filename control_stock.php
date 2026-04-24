<?php
include 'menu_izquierda.php';
include 'menu_superior.php';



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



if ($_SESSION["tipoUsuario"] == "Usuario") {
    header("Location: control_stock_usuario.php");
}


$fechaActualSemana = date('N');

if ($fechaActualSemana == 0) {
    $fechaActual = date('d/m/Y', strtotime("+2 day"));
} elseif ($fechaActualSemana == 6 || $fechaActualSemana == 5) {
    $fechaActual = date('d/m/Y', strtotime("+3 day"));
} else {
    $fechaActual = date('d/m/Y', strtotime("+1 day"));
}


$fechaActualBloqueo = date("d/m/Y");


$servicioPredeterminado = $_SESSION["servicioPredeterminado"];
$servicios = $_SESSION["servicios"];

if ($_SESSION["idCliente"] == "17170") {
?>
    <script>
        cambiar_vista('vista_listado', 'vista_imagenes');
    </script>
<?php
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <script type="text/javascript" src="js/Chart.js"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Control de stock</title>
    <style>
        #fotoPerfil {
            height: 90px;
            width: 90px;
            background-repeat: no-repeat;
            background-position: 50%;
            border-radius: 50%;
            background-size: 100% auto;
            cursor: pointer;
        }


        #tabla_productos_length {
            display: none;
        }

        #tabla_productos_filter {
            width: 474px;
            margin-top: -40px;
            margin-bottom: 20px;
        }



        #contratar_logistica {
            width: 1548px;
            float: left;
            height: 925px;
            margin-left: 40px;
            background-image: url(img/logistica-1548.jpg);
            background-repeat: no-repeat;
            background-position: center;
            display: none;
        }


        @media screen and (max-width: 1615px) {
            #div_stock {
                width: 1151px;
            }

            #div_nuevo_pack {
                width: 1151px;
            }


            #contratar_logistica {
                width: 1151px;
                height: 688px;
                background-image: url(img/logistica-1151.jpg);
                display: none;
            }


            #div_confirmar_carrito {

                width: 1151px;

            }
        }


        @media screen and (max-width: 1210px) {
            #div_stock {
                width: 754px;
            }

            #div_nuevo_pack {
                width: 754px;
            }


            #contratar_logistica {
                width: 754px;
                height: 451px;
                background-image: url(img/logistica-754.jpg);
                display: none;
            }


            #div_confirmar_carrito {

                width: 754px;

            }
        }
    </style>
    <script>
        $(document).ready(function() {

            $(window).scroll(function() {
                var fromTop = $(window).scrollTop();

                if (fromTop > 165) {
                    document.getElementById('stock_buscar').style.position = "fixed";
                    document.getElementById('stock_buscar').style.marginTop = "-163px";

                    document.getElementById('listado_buscar_producto').style.position = "fixed";
                    document.getElementById('listado_buscar_producto').style.marginTop = "-133px";
                } else {
                    document.getElementById('stock_buscar').style.position = "";
                    document.getElementById('stock_buscar').style.marginTop = "";

                    document.getElementById('listado_buscar_producto').style.position = "";
                    document.getElementById('listado_buscar_producto').style.marginTop = "30px";
                }
            });
        });







        $(function() {

            $("#nueva_salida_fecha").datepicker({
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
                minDate: 0,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: '',
                beforeShowDay: noExcursion

            });





            $("#bloquear_producto_desde").datepicker({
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
                minDate: 0,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: '',
                beforeShowDay: noExcursion

            });



            $("#bloquear_producto_hasta").datepicker({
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
                minDate: 0,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: '',
                beforeShowDay: noExcursion

            });

        });



        function noExcursion(date) {
            var day = date.getDay();
            // aqui indicamos el numero correspondiente a los dias que ha de bloquearse (el 0 es Domingo, 1 Lunes, etc...) en el ejemplo bloqueo todos menos los lunes y jueves.
            return [(day != 0), ''];
        };



        var usuarios = new Array();
        var grupos = new Array();
        var etiquetas = new Array();
        var direccionesHabituales = new Array();
        var poblaciones = new Array();


        var destinatarios = new Array();


        var stock = new Array();

        var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];


        var pedido = new Array();

        var editarProductoEtiqueta = new Array();
        var editarPackEtiqueta = new Array();
        var nuevoPackEtiqueta = new Array();



        var departamentos = <?php echo json_encode($_SESSION['departamentos']); ?>;
        var departamentoObligatorio = <?php echo $_SESSION['departamentoObligatorio']; ?>;
        var departamentoLigado = "<?php echo $_SESSION["idDepartamento"]; ?>";
        var nuevoPedidoDepartamento = "";



        var nuevoPack = new Array();
        var seleccionPack = false;


        var columnaProducto = 1;



        var etiquetas_filtro = new Array();



        /**************************************************************
         *				DIRECCIONES DESTINO
         ***************************************************************/


        function cargar_direcciones_habituales() {
            $('#cargando').fadeIn(100);

            $.ajax({
                url: 'cargar_direcciones_habituales.php',
                success: function(response) {
                    direccionesHabituales = response;
                    cargarTodasPoblaciones();
                },
                dataType: "json"
            });
        }



        /****************************************************************************
         CARGO TODAS LAS POBLACIONES Y LAS GUARDO EN UN ARRAY
         *****************************************************************************/
        function cargarTodasPoblaciones() {
            $.ajax({
                url: 'cargar_todas_poblaciones.php',
                success: function(response) {
                    poblaciones = response;
                    cargar_etiquetas();
                },
                dataType: "json"
            });
        }


        /****************************************************************************
         CARGO STOCK EN ARRAY
         *****************************************************************************/
        function cargar_stock_busqueda() {
            var parametros = {
                "seleccionPack": seleccionPack
            };

            $.ajax({
                data: parametros,
                url: 'cargar_stock.php',
                type: 'post',
                success: function(response) {
                    stock = response;
                    $("#mostrar_stock").html('');
                    columnaProducto = 1;
                    let idCliente = '<?php echo $_SESSION["idCliente"]; ?>';
                    if (idCliente === '17170') {
                        cambiar_vista('vista_listado', 'vista_imagenes')
                    } else {
                        cargar_stock(0, 40)
                    }
                },
                dataType: "json"
            });
        }



        /**************************************************************
         *						STOCK
         ***************************************************************/

        function cargar_stock(desde, hasta) {
            $('#cargando').fadeIn(100);

            var buscar = document.getElementById('stock_buscar').value;

            var parametros = {
                "buscar": buscar,
                "seleccionPack": seleccionPack,
                "desde": desde,
                "hasta": hasta,
                "columnaProducto": columnaProducto,
                "etiquetas": JSON.stringify(etiquetas_filtro)
            };

            $.ajax({
                data: parametros,
                url: 'cargar_stock_administrador.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_stock").append(response);
                    $('#cargando').fadeOut(100);
                }
            });
        }




        function cargar_stock_tabla() {
            $('#cargando').fadeIn(100);

            var parametros = {
                "seleccionPack": seleccionPack,
                "etiquetas": JSON.stringify(etiquetas_filtro)
            };

            $.ajax({
                data: parametros,
                url: 'cargar_stock_tabla_administrador.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_stock_tabla").html(response);
                    $('#cargando').fadeOut(100);
                }
            });
        }



        /**************************************************************
         *						CAMBIAR VISTA
         ***************************************************************/

        function cambiar_vista(visible, ocultar) {

            document.getElementById(ocultar).style.display = "none";
            document.getElementById(visible).style.display = "block";

            document.getElementById('vista_stock').style.backgroundColor = "#FFF";
            document.getElementById('vista_stock').style.borderColor = "#FFF";

            document.getElementById('vista_admin_stock').style.backgroundColor = "#FFF";
            document.getElementById('vista_admin_stock').style.borderColor = "#FFF";


            if (visible == "vista_imagenes") {
                $("#mostrar_stock").html('');
                columnaProducto = 1;
                cargar_stock(0, 40);

                document.getElementById('vista_stock').style.backgroundColor = "#cfeefb";
                document.getElementById('vista_stock').style.borderColor = "#1ac1f0";
            } else {
                cargar_stock_tabla();

                document.getElementById('vista_admin_stock').style.backgroundColor = "#cfeefb";
                document.getElementById('vista_admin_stock').style.borderColor = "#1ac1f0";
            }


            document.getElementById('stock_buscar').value = "";
        }


        /**************************************************************
         *					CARGAR ETIQUETAS
         ***************************************************************/


        function cargar_etiquetas() {
            $('#cargando').fadeIn(100);

            $.ajax({
                url: 'cargar_etiquetas.php',
                success: function(response) {
                    etiquetas = response;
                    cargar_stock_busqueda();

                },
                dataType: "json"
            });
        }




        function cargar_etiquetas_filtro() {
            $.ajax({
                url: 'cargar_etiquetas.php',
                success: function(response) {

                    for (i = 0; i < response.length; i++) {
                        var eti = new Array();

                        eti.push(response[i][0]);
                        eti.push(response[i][1]);
                        eti.push(response[i][2]);
                        eti.push(false);

                        etiquetas_filtro.push(eti);
                    }

                    dibujar_etiquetas_filtro();
                    dibujar_etiquetas_filtro_tabla();

                },
                dataType: "json"
            });
        }




        function dibujar_etiquetas_filtro(buscar = '') {

            var html = '';

            for (i = 0; i < etiquetas_filtro.length; i++) {
                var mostrar = false;

                if (buscar.trim().length === 0) {
                    mostrar = true;
                } else {
                    if (etiquetas_filtro[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        mostrar = true;
                    }
                }


                if (mostrar === true) {
                    html = html + '<div class="etiqueta" style="background:#';


                    if (etiquetas_filtro[i][3] === true) {
                        html = html + etiquetas_filtro[i][2] + '; ';
                    } else {
                        html = html + 'c8c9cb; ';
                    }



                    html = html + ' cursor:pointer;" onclick="estado_etiqueta_filtro(' + i + ');"><div style="float:left; margin-top:3px;  white-space: nowrap;">' + etiquetas_filtro[i][1] + '</div></div>';
                }
            }


            document.getElementById('etiquetas_filtros_mostrar').innerHTML = html;
        }





        function dibujar_etiquetas_filtro_tabla(buscar = '') {

            var html = '';

            for (i = 0; i < etiquetas_filtro.length; i++) {
                var mostrar = false;

                if (buscar.trim().length === 0) {
                    mostrar = true;
                } else {
                    if (etiquetas_filtro[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        mostrar = true;
                    }
                }


                if (mostrar === true) {
                    html = html + '<div class="etiqueta" style="background:#';


                    if (etiquetas_filtro[i][3] === true) {
                        html = html + etiquetas_filtro[i][2] + '; ';
                    } else {
                        html = html + 'c8c9cb; ';
                    }



                    html = html + ' cursor:pointer;" onclick="estado_etiqueta_filtro(' + i + ');"><div style="float:left; margin-top:3px;  white-space: nowrap;">' + etiquetas_filtro[i][1] + '</div></div>';
                }
            }


            document.getElementById('etiquetas_filtros_tabla_mostrar').innerHTML = html;
        }




        function estado_etiqueta_filtro(i) {
            if (etiquetas_filtro[i][3] === true) {
                etiquetas_filtro[i][3] = false;
            } else {
                etiquetas_filtro[i][3] = true;
            }

            dibujar_etiquetas_filtro(document.getElementById('etiquetas_filtros_buscar').value);
            dibujar_etiquetas_filtro_tabla(document.getElementById('etiquetas_filtros_tabla_buscar').value);
        }


        /**************************************************************
         *						NUEVO PEDIDO
         ***************************************************************/
        function anadir_material(cantidad, id, tipo, nombre, imagen) {

            if (seleccionPack == false) {
                $('#cargando').fadeIn(100);

                var parametros = {
                    "id": id,
                    "cantidad": cantidad,
                    "tipo": tipo,
                    "pedido": JSON.stringify(pedido)
                };

                let value = 0;

                for (let item of pedido) {
                    if (item[0] === 'pack' && item[1] === id) {
                        value = item[4];
                        break;
                    }
                }

                if (tipo === 'pack') {
                    parametros = {
                        ...parametros,
                        cantidadCarrito: value
                    }
                }

                $.ajax({
                    data: parametros,
                    url: 'comprobar_stock.php',
                    type: 'post',
                    success: function(response) {
                        if (response[0] == false) {
                            if (tipo == "producto") {
                                Swal.fire({
                                    text: "No hay stock suficiente"
                                });
                            } else {
                                Swal.fire({
                                    html: "No hay stock suficiente:<br/>" + response[1]
                                });
                            }
                        } else if (response[0] == true) {
                            if (response[4] == 1 && tipo == "producto") {
                                Swal.fire({
                                    html: "Producto bloqueado: " + response[5] + "<br/>Cantidad bloqueada: " + response[6]
                                });
                            } else if (response[5] == 1 && tipo == "pack") {
                                Swal.fire({
                                    html: "Producto bloqueado: <br/>" + response[6]
                                });
                            } else {
                                var i = 0;
                                var encontrado = false;

                                while (i < pedido.length && encontrado == false) {
                                    if (pedido[i][1] == id && pedido[i][0] == tipo) {
                                        encontrado = true;
                                        cantidad = parseInt(pedido[i][4]) + parseInt(cantidad);
                                        pedido[i][4] = cantidad;
                                    }

                                    i = i + 1;
                                }

                                if (encontrado == false) {
                                    var nuevo = new Array();
                                    if (tipo == "producto") {
                                        nuevo.push(tipo);
                                        nuevo.push(id);
                                        nuevo.push(response[1]);
                                        nuevo.push(response[2]);
                                        nuevo.push(parseInt(cantidad));
                                        nuevo.push(response[3]);
                                    } else {
                                        nuevo.push(tipo);
                                        nuevo.push(id);
                                        nuevo.push(response[1]);
                                        nuevo.push(response[2]);
                                        nuevo.push(parseInt(cantidad));
                                        nuevo.push(response[3]);

                                        var packs = response[4];
                                        var p = new Array();

                                        for (i = 0; i < packs.length; i++) {
                                            var nuevo2 = packs[i];
                                            var resultado = new Array();

                                            resultado.push(nuevo2[0]);
                                            resultado.push(nuevo2[1]);
                                            resultado.push(nuevo2[2]);
                                            resultado.push(parseInt(nuevo2[3]));
                                            resultado.push(nuevo2[4]);

                                            p.push(resultado);
                                        }
                                        nuevo.push(p);
                                    }
                                    pedido.push(nuevo);
                                }
                                dibujar_carrito();
                                dibujar_resumen();
                            }
                        }
                        $('#cargando').fadeOut(100);
                    },
                    dataType: "json"
                });
            } else {
                var i = 0;
                var encontrado = false;

                while (i < nuevoPack.length && encontrado == false) {
                    if (nuevoPack[i][0] == id) {
                        encontrado = true;
                        cantidad = parseInt(nuevoPack[i][1]) + parseInt(cantidad);
                        nuevoPack[i][1] = cantidad;
                    }
                    i = i + 1;
                }


                if (encontrado == false) {
                    var nuevo = new Array();

                    nuevo.push(id);
                    nuevo.push(cantidad);
                    nuevo.push(nombre);
                    nuevo.push(imagen);
                    nuevo.push(false);
                    nuevoPack.push(nuevo);
                }

                dibujar_nuevo_pack();
            }
        }

        function eliminar_material(i) {
            pedido.splice(i, 1);

            dibujar_carrito();
            dibujar_resumen();

            if (document.getElementById('div_confirmar_carrito').style.display == "block" && pedido.length == 0) {
                document.getElementById('div_stock').style.display = 'block';
                document.getElementById('div_confirmar_carrito').style.display = 'none';
            }
        }




        function dibujar_carrito() {

            if (pedido.length > 0) {
                var html = '<div style="width:100%; float:left; overflow: auto; max-height: calc(100vh - 370px);">';

                for (i = 0; i < pedido.length; i++) {
                    html = html + '<div style="width:100%; float:left; margin-bottom:20px;">';

                    if (pedido[i][0] == "producto")
                        html = html + '<div style="width:calc(100% - 70px); float:left; font-family:\'negrita\', \'negritaIE\'; font-size:12px;">' + pedido[i][3] + '</div>';
                    else
                        html = html + '<div style="width:calc(100% - 70px); float:left; font-family:\'negrita\', \'negritaIE\'; font-size:12px;">Pack: ' + pedido[i][3] + '</div>';


                    html = html + '<div style="width:50px; float:left; font-size:12px;">x ' + pedido[i][4] + '</div>';
                    html = html + '<div style="float:left; margin-top:-2px; cursor:pointer;" onclick="eliminar_material(' + i + ')"><img src="img/eliminar2.png" width="20" height="20" /></div>';

                    if (pedido[i][0] == "pack") {
                        var packs = pedido[i][6];

                        for (x = 0; x < packs.length; x++) {
                            html = html + '<div style="width:calc(100% - 92px); float:left; font-size:12px; margin-left:20px; margin-top:5px;">' + packs[x][2] + '</div>';
                            html = html + '<div style="width:50px; float:left; font-size:12px; margin-top:5px;">' + packs[x][3] + ' x pack</div>';
                        }
                    }

                    html = html + '</div>';
                }


                html = html + '</div>';

                html = html + '<button class="boton" style="float:right; margin-top:20px;" onclick="mostrar_resumen();">Finalizar pedido</button>';


                document.getElementById('mostrar_carrito').innerHTML = html;

                if (document.getElementById('div_confirmar_carrito').style.display == "none")
                    document.getElementById('div_carrito').style.display = "block";
            } else {
                document.getElementById('div_carrito').style.display = "none";
            }
        }




        function nuevo_pedido_scroll_menu() {

            if (document.getElementById('div_carrito').style.marginRight == "" || document.getElementById('div_carrito').style.marginRight == "-2px") {
                $("#div_carrito").animate({
                    marginRight: "-379px"
                }, 500);

                document.getElementById('flecha_menu').style.transform = "rotate(180deg)";
            } else {
                $("#div_carrito").animate({
                    marginRight: "-2px"
                }, 500);

                document.getElementById('flecha_menu').style.transform = "rotate(0deg)";
            }
        }


        function mostrar_resumen() {
            document.getElementById('div_carrito').style.display = "none";
            document.getElementById('div_stock').style.display = 'none';
            document.getElementById('div_confirmar_carrito').style.display = 'block';
        }




        function dibujar_resumen() {
            var html = '<div style="float:left; width:100%; font-family:\'negrita\', \'negritaIE\'; margin-top:30px; margin-bottom:10px;">Contenido</div>';

            html = html + '<div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>';

            for (i = 0; i < pedido.length; i++) {
                html = html + '<div style="width:100%; float:left;">';


                html = html + '<div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; ';

                if (pedido[i][5] != "") {
                    if (pedido[i][0] == "producto")
                        html = html + 'background-image:url(https://www.impackta.com/myImpackta/img/producto/' + pedido[i][5] + ')';
                    else
                        html = html + 'background-image:url(https://www.impackta.com/myImpackta/img/packs/' + pedido[i][5] + ')';
                }

                html = html + '"></div>';



                html = html + '<div style="width:calc(100% - 220px); float:left; margin-left:10px;">';

                if (pedido[i][0] == "producto")
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 17px;">' + pedido[i][3] + '</div>';
                else
                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 17px;">Pack: ' + pedido[i][3] + '</div>';


                html = html + '<div style="float:left; margin-top: 17px; margin-left:30px;">' + pedido[i][2] + '</div>';

                html = html + '</div>';


                html = html + '<input class="input solo_numeros" type="number" name="nuevo_pedido_unidades_resumen_' + i + '" id="nuevo_pedido_unidades_resumen_' + i + '" valor_inicial="' + pedido[i][4] + '" onblur="editar_cantidad(this.value, \'' + pedido[i][1] + '\', \'' + pedido[i][0] + '\', ' + i + ');" min="1" style="width:60px; float:left; margin-top: 10px;" value="' + pedido[i][4] + '"/>';
                html = html + '<div style="float:left; margin-top:15px; cursor:pointer; margin-left:20px;" onclick="eliminar_material(' + i + ')"><img src="img/eliminar2.png" width="20" height="20" /></div>';

                html = html + '</div>';


                if (pedido[i][0] == "pack") {
                    var packs = pedido[i][6];

                    for (x = 0; x < packs.length; x++) {
                        html = html + '<div style="width:calc(100% - 240px); float:left; margin-left:110px; margin-top:5px;">';

                        html = html + '<div style="float:left; font-size:12px;">' + packs[x][2] + '</div>';
                        html = html + '<div style="float:left; font-size:12px; margin-left: 30px;">' + packs[x][1] + '</div>';

                        html = html + '</div>';

                        html = html + '<div style="width:50px; float:left; font-size:12px; margin-top:5px;">' + packs[x][3] + ' x pack</div>';
                    }
                }


                html = html + '<div style="float:left; width:100%; height:1px; background:#c8c9cb; margin-bottom:9px;  margin-top:9px;"></div>';
            }

            document.getElementById('confirmar_carrito_contenido').innerHTML = html;
        }



        /**************************************************************
         *				BUSQUEDA DESTINATARIOS
         ***************************************************************/


        function buscar_destinatario(buscar, origen) {
            var n = buscar.trim().length;

            var html = "";

            if (direccionesHabituales.length > 0) {
                if (n > 1) {
                    for (i = 0; i < direccionesHabituales.length; i++) {
                        if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            var codigo = direccionesHabituales[i][1];
                            var nombre = direccionesHabituales[i][2];
                            var direccion = direccionesHabituales[i][3];

                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_destinatario('" + i + "', '" + origen + "')\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ")</div></div>"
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



        function seleccionar_destinatario(num, origen) {

            var codigo = direccionesHabituales[num][1];
            var destinatario = direccionesHabituales[num][2];
            var direccion = direccionesHabituales[num][3];
            var poblacion = direccionesHabituales[num][4];
            var codigoPostal = direccionesHabituales[num][5];
            var telefono = direccionesHabituales[num][6];
            var email = direccionesHabituales[num][7];
            var movil = direccionesHabituales[num][8];


            document.getElementById('nuevo_pedido_buscar_destinatario').value = destinatario;
            document.getElementById('nuevo_pedido_cp_destino').value = codigoPostal;
            document.getElementById('nuevo_pedido_poblacion_destino').value = poblacion;
            document.getElementById('nuevo_pedido_direccion_destino').value = direccion;
            document.getElementById('nuevo_pedido_telefono_destino').value = telefono;
            document.getElementById('nuevo_pedido_movil_destino').value = movil;
            document.getElementById('nuevo_pedido_email_destino').value = email;

            buscar_destinatario("", origen);
        }




        /**************************************************************
         *				BUSQUEDA POBLACIONES
         ***************************************************************/

        function buscar_poblacion_nuevo_envio(buscar, origen) {
            var n = buscar.trim().length;

            var html = "";

            if (n > 3) {
                for (i = 0; i < poblaciones.length; i++) {
                    if (origen == "listado_buscar_seleccion_poblacion" || origen == "listado_consolidar_buscar_origen" || origen == "listado_consolidar_buscar_destino" || origen == "listado_editar_albaran_buscar_origen" || origen == "listado_editar_albaran_buscar_destino") {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0 || poblaciones[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
                        }
                    } else {
                        if (poblaciones[i][2].toUpperCase().indexOf(buscar.toUpperCase()) == 0) {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_poblacion(" + i + ", '" + origen + "')\">" + poblaciones[i][2] + " - " + poblaciones[i][1] + "</div>"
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

            if (origen == "listado_formulario_buscar_codigo_postal_destino") {
                document.getElementById('nuevo_pedido_cp_destino').value = codigo;
                document.getElementById('nuevo_pedido_poblacion_destino').value = nombre;

                document.getElementById('nuevo_pedido_direccion_destino').focus();
            } else if (origen == "listado_oficina_buscar_destino") {
                document.getElementById('editar_oficina_cp').value = codigo;
                document.getElementById('editar_oficina_poblacion').value = nombre;

                document.getElementById('editar_oficina_direccion').focus();
            }

            buscar_poblacion_nuevo_envio("", origen);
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
         *						ABRIR VENTANA POBLACIONES
         ***************************************************************/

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
                    text: "Indique que población o código postal desea buscar"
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





        /**************************************************************
         *					CANCELAR PEDIDO
         ***************************************************************/


        function cancelar_pedido() {
            document.getElementById('nuevo_pedido_buscar_destinatario').value = "";
            document.getElementById('nuevo_pedido_cp_destino').value = "";
            document.getElementById('nuevo_pedido_poblacion_destino').value = "";
            document.getElementById('nuevo_pedido_direccion_destino').value = "";
            document.getElementById('nuevo_pedido_telefono_destino').value = "";
            document.getElementById('nuevo_pedido_movil_destino').value = "";
            document.getElementById('nuevo_pedido_email_destino').value = "";

            document.getElementById('nuevo_pedido_referencia').value = "";
            document.getElementById('nuevo_pedido_observaciones').value = "";
            document.getElementById('nuevo_pedido_observaciones_pedido').value = "";

            document.getElementById('nuevo_pedido_hora_desde').value = "";
            document.getElementById('nuevo_pedido_minuto_desde').value = "";
            document.getElementById('nuevo_pedido_hora_hasta').value = "";
            document.getElementById('nuevo_pedido_minuto_hasta').value = "";

            document.getElementById('nuevo_pedido_departamento_nombre').value = "";
            nuevoPedidoDepartamento = '';



            document.getElementById('file_nueva_salida').value = "";
            document.getElementById('file_nueva_salida_id').value = "";


            pedido = new Array();
            destinatarios = new Array();


            document.getElementById('div_carrito').style.display = "none";
            document.getElementById('div_stock').style.display = 'block';
            document.getElementById('div_confirmar_carrito').style.display = 'none';

            document.getElementById('entrega_otro_destino').style.display = 'none';
            document.getElementById('entrega_masivo').style.display = 'none';
            document.getElementById('entrega_mi_oficina').style.display = 'block';

            document.getElementById('div_horario_especifico').style.display = 'none';
            document.getElementById('boton_tipo_servicio').style.display = 'none';
            document.getElementById('div_tipo_de_servicio').style.display = 'block';
            document.getElementById('boton_horario_especifico').style.display = 'block';

            document.getElementById('nuevo_pedido_mi_oficina').checked = true;
            document.getElementById('nuevo_pedido_otro_destino').checked = false;
            document.getElementById('nuevo_pedido_masivo').checked = false;



            if (departamentoLigado != "") {
                var encontrada = false
                var i = 0;

                while (i < departamentos.length && encontrada == false) {
                    if (departamentos[i][0] == departamentoLigado) {
                        encontrada = true;

                        document.getElementById('nuevo_pedido_departamento_nombre').value = departamentos[i][2];
                        nuevoPedidoDepartamento = departamentos[i][1];

                        document.getElementById('nuevo_pedido_departamento_nombre').readOnly = true
                    }

                    i = i + 1;
                }
            }


            calcular_fecha_prevista();
            cargar_direcciones_habituales_masivo();
        }


        function editar_cantidad(cantidad, id, tipo, num) {

            var valor_inicial = document.getElementById('nuevo_pedido_unidades_resumen_' + num).getAttribute("valor_inicial");

            if (cantidad != valor_inicial) {
                cantidad = cantidad - valor_inicial;


                $('#cargando').fadeIn(100);

                var parametros = {
                    "id": id,
                    "cantidad": cantidad,
                    "tipo": tipo,
                    "pedido": JSON.stringify(pedido)
                };

                $.ajax({
                    data: parametros,
                    url: 'comprobar_stock.php',
                    type: 'post',
                    success: function(response) {

                        if (response[0] == false) {
                            Swal.fire({
                                text: "No hay stock suficiente"
                            });
                            document.getElementById('nuevo_pedido_unidades_resumen_' + num).value = valor_inicial;
                        } else {
                            document.getElementById('nuevo_pedido_unidades_resumen_' + num).setAttribute("valor_inicial", parseInt(cantidad) + parseInt(valor_inicial));


                            var i = 0;
                            var encontrado = false;

                            while (i < pedido.length && encontrado == false) {
                                if (pedido[i][1] == id && pedido[i][0] == tipo) {
                                    encontrado = true;

                                    cantidad = parseInt(pedido[i][4]) + parseInt(cantidad);

                                    pedido[i][4] = cantidad;
                                }

                                i = i + 1;
                            }

                            if (encontrado == false) {
                                var nuevo = new Array();

                                if (tipo == "producto") {
                                    nuevo.push(tipo);
                                    nuevo.push(id);
                                    nuevo.push(response[1]);
                                    nuevo.push(response[2]);
                                    nuevo.push(parseInt(cantidad));
                                    nuevo.push(response[3]);
                                } else {
                                    nuevo.push(tipo);
                                    nuevo.push(id);
                                    nuevo.push(response[1]);
                                    nuevo.push(response[2]);
                                    nuevo.push(parseInt(cantidad));
                                    nuevo.push(response[3]);

                                    var packs = response[4];
                                    var p = new Array();


                                    for (i = 0; i < packs.length; i++) {
                                        var nuevo2 = packs[i];
                                        var resultado = new Array();

                                        resultado.push(nuevo2[0]);
                                        resultado.push(nuevo2[1]);
                                        resultado.push(nuevo2[2]);
                                        resultado.push(parseInt(nuevo2[3]));
                                        resultado.push(nuevo2[4]);

                                        p.push(resultado);
                                    }

                                    nuevo.push(p);
                                }

                                pedido.push(nuevo);
                            }


                            dibujar_carrito();
                        }

                        $('#cargando').fadeOut(100);
                    },
                    dataType: "json"
                });
            }
        }



        /**************************************************************
         *					GRABAR PEDIDO
         ***************************************************************/


        function grabar_pedido(destinatario, codigoPostal, poblacion, direccion, telefono, movil, email, servicio, observaciones, referencia, tipo, fecha, observaciones_pedido, hora_desde, minuto_desde, hora_hasta, minuto_hasta, observaciones_masivo, followup) {

            var errores = "";


            if (tipo == "otro" && (destinatario.trim().length == 0 || codigoPostal.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0)) {
                errores = "Indique un destinatario, un codigo postal y una direccion de destino\n";
            } else if (departamentoObligatorio == 1 && nuevoPedidoDepartamento == '') {
                errores = errores + "Debe indicar un departamento obligatoriamente.\n";
            } else if (tipo == "masivo" && destinatarios.length == 0) {
                errores = "Para envíos a múltiples destinos debe indicar como mínimo un destino\n";
            } else if (document.getElementById('div_horario_especifico').style.display == 'block') {
                if (hora_desde.trim().length == 0 || minuto_desde.trim().length == 0 || hora_hasta.trim().length == 0 || minuto_hasta.trim().length == 0) {
                    errores = errores + 'Debe indicar un horario para su entrega con horario especifico\n';
                } else {
                    hora_desde = parseInt(hora_desde);
                    minuto_desde = parseInt(minuto_desde);
                    hora_hasta = parseInt(hora_hasta);
                    minuto_hasta = parseInt(minuto_hasta);

                    if (isNaN(hora_desde) || isNaN(minuto_desde) || isNaN(hora_hasta) || isNaN(minuto_hasta) || minuto_desde > 59 || minuto_hasta > 59) {
                        errores = errores + "El horario indicado es incorrecto\n";
                    } else {
                        if ((hora_hasta - hora_desde < 2) || (hora_hasta - hora_desde == 2 && minuto_desde > minuto_hasta)) {
                            errores = errores + "Debe dejar un margen mínimo de 2 horas\n";
                        } else {
                            if ((hora_desde < 9 || hora_hasta > 19) || (hora_hasta == 19 && minuto_hasta > 0)) {
                                errores = errores + "El horario especifico debe estar comprendido entre las 09:00 y las 19:00\n";
                            }
                        }
                    }
                }
            } else {
                hora_desde = '';
                minuto_desde = '';
                hora_hasta = '';
                minuto_hasta = '';
            }


            if (errores == "") {
                $('#cargando').fadeIn(100);



                if (tipo == "masivo") {
                    var parametros = {
                        "servicio": servicio,
                        "observaciones": observaciones_masivo,
                        "referencia": referencia,
                        "fecha": fecha,
                        "pedido": JSON.stringify(pedido),
                        "observaciones_pedido": observaciones_pedido,
                        "hora_desde": hora_desde,
                        "minuto_desde": minuto_desde,
                        "hora_hasta": hora_hasta,
                        "minuto_hasta": minuto_hasta,
                        "departamento": nuevoPedidoDepartamento,
                        "followup": followup,
                        "destinatarios": JSON.stringify(destinatarios)
                    }


                    $.ajax({
                        data: parametros,
                        url: 'nueva_salida_masivo.php',
                        type: 'post',
                        success: function(response) {
                            console.log(response);

                            if (response[0] == true) {
                                if (document.getElementById('file_nueva_salida').value != "") {
                                    document.getElementById('file_nueva_salida_id').value = response[1];

                                    var formData = new FormData(document.getElementById("formulario_nueva_salida"));

                                    $.ajax({
                                        url: "nueva_salida_adjunto.php",
                                        type: "post",
                                        dataType: "html",
                                        data: formData,
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        success: function(response) {

                                            document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                                            document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                                            document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                                            document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';


                                            setTimeout(function() {
                                                document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                                document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                                document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                                document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';

                                                cancelar_pedido();

                                                $("#mostrar_stock").html('');
                                                columnaProducto = 1;
                                                cargar_stock(0, 40);
                                                cargar_stock_tabla();


                                            }, 3000);
                                        }
                                    });
                                } else {
                                    document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                                    document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                                    document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                                    document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';


                                    setTimeout(function() {
                                        document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                        document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                        document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                        document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';

                                        cancelar_pedido();

                                        $("#mostrar_stock").html('');
                                        columnaProducto = 1;
                                        cargar_stock(0, 40);
                                        cargar_stock_tabla();


                                    }, 3000);
                                }
                            } else {
                                Swal.fire({
                                    text: response[1]
                                });
                            }

                            $('#cargando').fadeOut(100);


                        },
                        dataType: "json"
                    });
                } else {
                    var parametros = {
                        "destinatario": destinatario,
                        "codigoPostal": codigoPostal,
                        "poblacion": poblacion,
                        "direccion": direccion,
                        "telefono": telefono,
                        "movil": movil,
                        "email": email,
                        "servicio": servicio,
                        "observaciones": observaciones,
                        "referencia": referencia,
                        "tipo": tipo,
                        "fecha": fecha,
                        "pedido": JSON.stringify(pedido),
                        "observaciones_pedido": observaciones_pedido,
                        "hora_desde": hora_desde,
                        "minuto_desde": minuto_desde,
                        "hora_hasta": hora_hasta,
                        "minuto_hasta": minuto_hasta,
                        "departamento": nuevoPedidoDepartamento,
                        "followup": followup
                    }

                    $.ajax({
                        data: parametros,
                        url: 'nueva_salida.php',
                        type: 'post',
                        success: function(response) {


                            if (response[0] == true) {
                                if (document.getElementById('file_nueva_salida').value != "") {
                                    document.getElementById('file_nueva_salida_id').value = response[2];

                                    var formData = new FormData(document.getElementById("formulario_nueva_salida"));

                                    $.ajax({
                                        url: "nueva_salida_adjunto.php",
                                        type: "post",
                                        dataType: "html",
                                        data: formData,
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        success: function(response) {
                                            document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                                            document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                                            document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                                            document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';


                                            setTimeout(function() {
                                                document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                                document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                                document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                                document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';

                                                cancelar_pedido();

                                                $("#mostrar_stock").html('');
                                                columnaProducto = 1;
                                                cargar_stock(0, 40);
                                                cargar_stock_tabla();

                                            }, 3000);
                                        }
                                    });
                                } else {

                                    document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                                    document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                                    document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                                    document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';


                                    setTimeout(function() {
                                        document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                        document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                        document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                        document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';

                                        cancelar_pedido();

                                        $("#mostrar_stock").html('');
                                        columnaProducto = 1;
                                        cargar_stock(0, 40);
                                        cargar_stock_tabla();

                                    }, 3000);
                                }


                            } else {
                                Swal.fire({
                                    text: response[1]
                                });
                            }

                            $('#cargando').fadeOut(100);

                        },
                        dataType: "json"
                    });
                }
            } else {
                Swal.fire({
                    text: errores
                });
            }
        }





        /**************************************************************
         *					ABRIR DETALLE PRODUCTO
         ***************************************************************/

        function abrir_detalle_producto(id) {
            $('#sombra').fadeIn(100);

            var parametros = {
                "id": id
            };

            $.ajax({
                data: parametros,
                url: 'cargar_producto.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_detalle_producto").html(response);

                    $('#ventana_detalle_producto').delay(100);
                    $('#ventana_detalle_producto').fadeIn(300);

                }
            });
        }




        /**************************************************************
         *					ABRIR EDITAR PRODUCTO
         ***************************************************************/

        function abrir_editar_producto(id) {
            $('#ventana_detalle_producto').fadeOut(100);

            editarProductoEtiqueta = new Array();

            var parametros = {
                "id": id,
                "etiquetas": JSON.stringify(etiquetas)
            };

            $.ajax({
                data: parametros,
                url: 'cargar_editar_producto.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_editar_producto").html(response);

                    $('#ventana_editar_producto').delay(100);
                    $('#ventana_editar_producto').fadeIn(300);


                    $('body').animate({
                        scrollTop: 0
                    }, 300);
                    $('html').animate({
                        scrollTop: 0
                    }, 300);

                }
            });
        }





        /**************************************************************
         *					ABRIR DETALLE PACK
         ***************************************************************/

        function abrir_detalle_pack(id) {
            $('#sombra').fadeIn(100);

            var parametros = {
                "id": id
            };

            $.ajax({
                data: parametros,
                url: 'cargar_pack.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_detalle_pack").html(response);

                    $('#ventana_detalle_pack').delay(100);
                    $('#ventana_detalle_pack').fadeIn(300);

                }
            });
        }



        /**************************************************************
         *					ABRIR EDITAR PACK
         ***************************************************************/

        function abrir_editar_pack(id) {
            $('#ventana_detalle_pack').fadeOut(100);

            editarPackEtiqueta = new Array();

            var parametros = {
                "id": id,
                "etiquetas": JSON.stringify(etiquetas)
            };

            $.ajax({
                data: parametros,
                url: 'cargar_editar_pack.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_editar_pack").html(response);

                    $('#ventana_editar_pack').delay(100);
                    $('#ventana_editar_pack').fadeIn(300);

                }
            });
        }




        /**************************************************************
         *					ABRIR NUEVO PACK
         ***************************************************************/

        function abrir_nuevo_pack() {
            $('#sombra').fadeIn(100);
            $('#ventana_nuevo_pack').delay(100);
            $('#ventana_nuevo_pack').fadeIn(300);
        }



        function aceptar_info_nuevo_pack(codigo, nombre, descripcion) {
            if (codigo.trim().length == 0 || nombre.trim().length == 0) {
                Swal.fire({
                    text: "Indique un código y un nombre para el nuevo pack"
                });
            } else {
                seleccionPack = true;
                cargar_stock_busqueda();
                cargar_stock_tabla();


                document.getElementById('mostrar_nuevo_pack_nombre').innerHTML = codigo + " - " + nombre;
                document.getElementById('div_nuevo_pack').style.display = 'block';

                document.getElementById('boton_nuevo_pack').style.display = 'none';

                $('#ventana_nuevo_pack').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);
            }
        }


        function cancelar_pack() {
            seleccionPack = false;
            cargar_stock_busqueda();
            cargar_stock_tabla();


            $('#ventana_nuevo_pack').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);

            document.getElementById('nuevo_pack_nombre').value = "";
            document.getElementById('nuevo_pack_codigo').value = "";
            document.getElementById('nuevo_pack_descripcion').value = "";
            borrar_imagen_nuevo_pack();
            nuevoPackEtiqueta.splice(0, nuevoPackEtiqueta.length);
            document.getElementById('nuevo_pack_etiquetas_listado').innerHTML = "";
            document.getElementById('mostrar_productos_pack').innerHTML = "";

            document.getElementById('boton_nuevo_pack').style.display = 'block';

            document.getElementById('div_nuevo_pack').style.display = 'none';

            document.getElementById('nuevo_pack_nombre').checked;
        }


        function nuevo_pack_editar_cantidad(i, num) {
            nuevoPack[i][1] = num;
        }



        function nuevo_pack_marcar_packaging(i, estado) {
            nuevoPack[i][4] = estado;
        }

        function nuevo_pack_eliminar_producto(i) {
            nuevoPack.splice(i, 1);

            dibujar_nuevo_pack();
        }


        function dibujar_nuevo_pack() {
            var html = "";

            for (i = 0; i < nuevoPack.length; i++) {
                html = html + '<div style="float:left; width:220px; background:#FFF; margin-left:20px; margin-bottom:20px;">';
                html = html + '<div style="position:absolute; margin-top: 5px; margin-left: 195px; cursor:pointer" onclick="nuevo_pack_eliminar_producto(' + i + ')"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                html = html + '<div style="float:left; width:100%; height:80px; background-repeat: no-repeat; background-size: contain; background-position: 50%; ';

                if (nuevoPack[i][3] == "")
                    html = html + 'background-image:url(img/sin_imagen.png)">';
                else
                    html = html + 'background-image:url(https://www.impackta.com/myImpackta/img/producto/' + nuevoPack[i][3] + ')">';

                html = html + '</div>';

                html = html + '<div style="float:left; width:180px; margin-left:10px; overflow:hidden; margin-top:10px; font-family:\'negrita\', \'negritaIE\'; height: 18px;">' + nuevoPack[i][2] + '</div>';

                html = html + '<input class="input solo_numeros" type="number" min="1" style="width:60px; float:left; margin-left:10px; margin-top:10px; margin-bottom:10px;" value="' + nuevoPack[i][1] + '" onchange="nuevo_pack_editar_cantidad(' + i + ', this.value)"/>';

                html = html + '<div style="float:left; width:110px; margin-left:10px; font-size: 12px; margin-top: 16px;"><input type="checkbox" ';

                if (nuevoPack[i][4] == true)
                    html = html + ' checked="checked" ';


                html = html + ' name="nuevo_pack_packaging_' + i + '" id="nuevo_pack_packaging_' + i + '" onchange="nuevo_pack_marcar_packaging(' + i + ', document.getElementById(\'nuevo_pack_packaging_' + i + '\').checked);"/><label class="label" style="width:90px;" for="nuevo_pack_packaging_' + i + '">Este producto es el packaging</label></div>';

                html = html + '</div>';
            }


            document.getElementById('mostrar_productos_pack').innerHTML = html;
        }


        /**********************************************************
         *					IMAGEN NUEVO PACK
         **********************************************************/

        function archivo_nuevo_pack(evt) {
            var files = evt.target.files;

            if (files.length == 1) {
                //Solo admitimos imágenes.
                if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg')) {
                    if (files[0].size > 2000000) {
                        Swal.fire({
                            text: "La imagen debe ocupar menos de 2Mb"
                        });
                        borrar_imagen_nuevo_pack();
                    } else {
                        var reader = new FileReader();

                        reader.onload = (function(theFile) {
                            return function(e) {
                                document.getElementById("previsualizacion_imagen_nuevo_pack").style.backgroundImage = "url('" + e.target.result + "')";
                                document.getElementById("previsualizacion_imagen_nuevo_pack").innerHTML = "";

                                document.getElementById("boton_borrar_imagen_nuevo_pack").style.display = "block";
                            };
                        })(files[0]);

                        reader.readAsDataURL(files[0]);

                    }
                } else {
                    Swal.fire({
                        text: "Solo puede seleccionar imágenes .png y .jpg"
                    });
                    borrar_imagen_nuevo_pack();
                }
            } else {
                borrar_imagen_nuevo_pack();
            }
        }


        function borrar_imagen_nuevo_pack() {
            document.getElementById('file_imagen_nuevo_pack').value = "";
            document.getElementById("previsualizacion_imagen_nuevo_pack").innerHTML = '<div style="float:left; width:100%; text-align:center; margin-top:85px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div><div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>';
            document.getElementById("boton_borrar_imagen_nuevo_pack").style.display = "none";
            document.getElementById("previsualizacion_imagen_nuevo_pack").style.backgroundImage = "";
        }



        function nuevo_pack(codigo, nombre, descripcion) {
            var packaging = 0;

            for (i = 0; i < nuevoPack.length; i++) {
                if (nuevoPack[i][4] == true)
                    packaging = packaging + 1;
            }


            if (nuevoPack.length == 0) {
                Swal.fire({
                    text: "Añada que productos se incluyen en el nuevo pack"
                });
            } else if (packaging > 1) {
                Swal.fire({
                    text: "Ha indicado más de un producto de packaging"
                });
            } else {
                var parametros = {
                    "codigo": codigo,
                    "nombre": nombre,
                    "descripcion": descripcion,
                    "etiquetas": JSON.stringify(nuevoPackEtiqueta),
                    "productos": JSON.stringify(nuevoPack)
                };

                $.ajax({
                    data: parametros,
                    url: 'nuevo_pack.php',
                    type: 'post',
                    success: function(response) {

                        var id = response;

                        var formulario = new FormData(document.getElementById("formulario_nueva_imagen_pack"));

                        $.ajax({
                            url: "nuevo_pack_imagen.php?id=" + id,
                            type: "post",
                            dataType: "html",
                            data: formulario,
                            cache: false,
                            contentType: false,
                            processData: false,
                            success: function(response) {
                                cancelar_pack();
                            }
                        });
                    }
                });
            }
        }







        /**************************************************************
         *				BUSQUEDA PRODUCTOS
         ***************************************************************/


        function buscar_producto(buscar, origen) {
            var n = buscar.trim().length;

            var html = "";

            if (stock.length > 0) {
                if (n > 1) {
                    for (i = 0; i < stock.length; i++) {
                        if (stock[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || stock[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            var codigo = stock[i][1];
                            var nombre = stock[i][2];

                            if (stock[i][0] == "producto")
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_producto('" + i + "', '" + origen + "')\"><div style='float: left'>" + codigo + " - " + nombre + "</div></div>"
                            else if (stock[i][0] == "pack")
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_producto('" + i + "', '" + origen + "')\"><div style='float: left'>" + codigo + " - Pack " + nombre + "</div></div>"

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



        function seleccionar_producto(num, origen) {
            var nombre = stock[num][2];

            document.getElementById('stock_buscar').value = nombre;

            $("#mostrar_stock").html('');
            columnaProducto = 1;
            cargar_stock(0, 40);

            buscar_producto("", origen);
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

            if (origen == 'listado_editar_producto_etiqueta') {
                for (i = 0; i < editarProductoEtiqueta.length; i++) {
                    if (editarProductoEtiqueta[i][0] == idEtiqueta)
                        existe = true;
                }
            } else if (origen == 'listado_editar_pack_etiqueta') {
                for (i = 0; i < editarPackEtiqueta.length; i++) {
                    if (editarPackEtiqueta[i][0] == idEtiqueta)
                        existe = true;
                }
            } else if (origen == 'listado_nuevo_pack_etiqueta') {
                for (i = 0; i < nuevoPackEtiqueta.length; i++) {
                    if (nuevoPackEtiqueta[i][0] == idEtiqueta)
                        existe = true;
                }
            }


            if (existe == false) {
                var etiqueta = new Array();

                etiqueta.push(idEtiqueta);
                etiqueta.push(nombre);
                etiqueta.push(color);



                if (origen == 'listado_editar_producto_etiqueta') {
                    editarProductoEtiqueta.push(etiqueta);
                    document.getElementById('editar_producto_etiquetas').value = '';
                } else if (origen == 'listado_editar_pack_etiqueta') {
                    document.getElementById('editar_pack_etiquetas').value = '';
                    editarPackEtiqueta.push(etiqueta);
                } else if (origen == 'listado_nuevo_pack_etiqueta') {
                    document.getElementById('nuevo_pack_etiquetas').value = '';
                    nuevoPackEtiqueta.push(etiqueta);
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
                if (origen == 'listado_editar_producto_etiqueta') {
                    for (i = 0; i < editarProductoEtiqueta.length; i++) {
                        if (editarProductoEtiqueta[i][1].toUpperCase() == nombre.toUpperCase()) {
                            existe = true;
                        }
                    }
                } else if (origen == 'listado_editar_pack_etiqueta') {
                    for (i = 0; i < editarPackEtiqueta.length; i++) {
                        if (editarPackEtiqueta[i][1].toUpperCase() == nombre.toUpperCase()) {
                            existe = true;
                        }
                    }
                } else if (origen == 'listado_nuevo_pack_etiqueta') {
                    for (i = 0; i < nuevoPackEtiqueta.length; i++) {
                        if (nuevoPackEtiqueta[i][1].toUpperCase() == nombre.toUpperCase()) {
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



                    if (origen == 'listado_editar_producto_etiqueta') {
                        editarProductoEtiqueta.push(etiqueta);
                        document.getElementById('editar_producto_etiquetas').value = '';
                    } else if (origen == 'listado_editar_pack_etiqueta') {
                        editarPackEtiqueta.push(etiqueta);
                        document.getElementById('editar_pack_etiquetas').value = '';
                    } else if (origen == 'listado_nuevo_pack_etiqueta') {
                        nuevoPackEtiqueta.push(etiqueta);
                        document.getElementById('nuevo_pack_etiquetas').value = '';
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


            if (origen == 'listado_editar_producto_etiqueta') {
                for (i = editarProductoEtiqueta.length - 1; i >= 0; i--) {
                    html = html + '<div class="etiqueta" style="background:#' + editarProductoEtiqueta[i][2] + ';">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;" onclick="menu_colores_etiqueta(' + i + ', event.pageY, event.pageX, \'' + origen + '\');">' + editarProductoEtiqueta[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('editar_producto_etiquetas_listado').innerHTML = html;
            } else if (origen == 'listado_editar_pack_etiqueta') {
                for (i = editarPackEtiqueta.length - 1; i >= 0; i--) {
                    html = html + '<div class="etiqueta" style="background:#' + editarPackEtiqueta[i][2] + ';">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;" onclick="menu_colores_etiqueta(' + i + ', event.pageY, event.pageX, \'' + origen + '\');">' + editarPackEtiqueta[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('editar_pack_etiquetas_listado').innerHTML = html;
            } else if (origen == 'listado_nuevo_pack_etiqueta') {
                for (i = nuevoPackEtiqueta.length - 1; i >= 0; i--) {
                    html = html + '<div class="etiqueta" style="background:#' + nuevoPackEtiqueta[i][2] + ';">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;" onclick="menu_colores_etiqueta(' + i + ', event.pageY, event.pageX, \'' + origen + '\');">' + nuevoPackEtiqueta[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('nuevo_pack_etiquetas_listado').innerHTML = html;
            }
        }



        /**************************************************************
         *					BORRAR ETIQUETA
         ***************************************************************/

        function borrar_etiqueta(num, origen) {
            if (origen == 'listado_editar_producto_etiqueta')
                editarProductoEtiqueta.splice(num, 1);
            else if (origen == 'listado_editar_pack_etiqueta')
                editarPackEtiqueta.splice(num, 1);
            else if (origen == 'listado_nuevo_pack_etiqueta')
                nuevoPackEtiqueta.splice(num, 1);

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

            if (origen == 'listado_editar_producto_etiqueta')
                editarProductoEtiqueta[num][2] = color;
            else if (origen == 'listado_editar_pack_etiqueta')
                editarPackEtiqueta[num][2] = color;
            else if (origen == 'listado_nuevo_pack_etiqueta')
                nuevoPackEtiqueta[num][2] = color;

            dibujar_etiqueta(origen);
        }









        /**********************************************************
         *						NUEVO PERMISO
         **********************************************************/

        function abrir_nuevo_permiso(id) {
            $('#sombra2').fadeIn(100);

            document.getElementById('nuevo_permiso_id').value = id;

            var parametros = {
                "id": id
            };

            $.ajax({
                data: parametros,
                url: 'cargar_usuarios_grupos_permisos.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_usuarios").html(response);


                    $('#ventana_nuevo_permiso').delay(100);
                    $('#ventana_nuevo_permiso').fadeIn(300);
                }
            });
        }



        function nuevo_permiso(id, limite, tipo) {
            if (usuarios.length == 0 && grupos.length == 0) {
                Swal.fire({
                    text: "Debe seleccionar mínimo un usuario y/o un grupo para crear un nuevo permiso"
                });
            } else {
                var parametros = {
                    "id": id,
                    "limite": limite,
                    "tipo": tipo,
                    "usuarios": JSON.stringify(usuarios),
                    "grupos": JSON.stringify(grupos)
                };

                $.ajax({
                    data: parametros,
                    url: 'nuevo_permiso.php',
                    type: 'post',
                    success: function(response) {

                        $('#ventana_nuevo_permiso').fadeOut(300);
                        $('#sombra2').delay(300);
                        $('#sombra2').fadeOut(100);

                        abrir_editar_producto(id);

                    }
                });
            }
        }




        /**********************************************************
         *						PERMISOS USUARIOS
         **********************************************************/


        function seleccionar_usuario(user) {
            var existe = false;
            var i = 0;

            while (i < usuarios.length && existe == false) {
                if (usuarios[i] == user) {
                    existe = true
                    usuarios.splice(i, 1);
                }

                i = i + 1
            }


            if (existe == true) {
                document.getElementById('tabla_usuarios_nuevo_permiso_fila_' + user).style.backgroundColor = "";
                document.getElementById('tabla_usuarios_nuevo_permiso_fila_' + user).style.color = "";
            } else {
                document.getElementById('tabla_usuarios_nuevo_permiso_fila_' + user).style.backgroundColor = "#1AC1F0";
                document.getElementById('tabla_usuarios_nuevo_permiso_fila_' + user).style.color = "#FFF";

                usuarios.push(user);
            }
        }


        function borrar_permiso(limite, tipo, id) {
            if (confirm('¿Seguro que desea borrar el permiso indicado?')) {
                var parametros = {
                    "limite": limite,
                    "tipo": tipo,
                    "id": id
                };

                $.ajax({
                    data: parametros,
                    url: 'borrar_permiso.php',
                    type: 'post',
                    success: function(response) {
                        abrir_editar_producto(id);
                    }
                });
            }
        }



        function abrir_editar_permiso(limite, tipo, id) {
            $('#sombra2').fadeIn(100);

            document.getElementById('editar_permiso_id').value = id;
            document.getElementById('editar_permiso_limite').value = limite;
            document.getElementById('editar_permiso_tipo').value = tipo;

            document.getElementById('editar_permiso_limite_anterior').value = limite;
            document.getElementById('editar_permiso_tipo_anterior').value = tipo;


            var parametros = {
                "limite": limite,
                "tipo": tipo,
                "id": id
            }

            $.ajax({
                data: parametros,
                url: 'permiso_ver_usuarios.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_usuarios_editar").html(response);

                    $('#ventana_editar_permiso').delay(100);
                    $('#ventana_editar_permiso').fadeIn(300);
                }
            });
        }




        function editar_permiso(id, limite, tipo, limite_anterior, tipo_anterior) {
            var parametros = {
                "id": id,
                "limite": limite,
                "tipo": tipo,
                "limite_anterior": limite_anterior,
                "tipo_anterior": tipo_anterior
            };

            $.ajax({
                data: parametros,
                url: 'editar_permiso.php',
                type: 'post',
                success: function(response) {

                    $('#ventana_editar_permiso').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);

                    abrir_editar_producto(id);

                }
            });
        }



        /**********************************************************
         *						PERMISOS GRUPOS
         **********************************************************/

        function seleccionar_grupo(group) {
            var existe = false;
            var i = 0;

            while (i < grupos.length && existe == false) {
                if (grupos[i] == group) {
                    existe = true
                    grupos.splice(i, 1);
                }

                i = i + 1
            }


            if (existe == true) {
                document.getElementById('tabla_grupos_nuevo_permiso_fila_' + group).style.backgroundColor = "";
                document.getElementById('tabla_grupos_nuevo_permiso_fila_' + group).style.color = "";
            } else {
                document.getElementById('tabla_grupos_nuevo_permiso_fila_' + group).style.backgroundColor = "#1AC1F0";
                document.getElementById('tabla_grupos_nuevo_permiso_fila_' + group).style.color = "#FFF";

                grupos.push(group);
            }
        }


        function borrar_permiso_grupo(limite, tipo, id) {
            if (confirm('¿Seguro que desea borrar el permiso indicado?')) {
                var parametros = {
                    "limite": limite,
                    "tipo": tipo,
                    "id": id
                };

                $.ajax({
                    data: parametros,
                    url: 'borrar_permiso_grupo.php',
                    type: 'post',
                    success: function(response) {
                        abrir_editar_producto(id);
                    }
                });
            }
        }



        function abrir_editar_permiso_grupo(limite, tipo, id) {
            $('#sombra2').fadeIn(100);

            document.getElementById('editar_permiso_grupo_id').value = id;
            document.getElementById('editar_permiso_grupo_limite').value = limite;
            document.getElementById('editar_permiso_grupo_tipo').value = tipo;

            document.getElementById('editar_permiso_grupo_limite_anterior').value = limite;
            document.getElementById('editar_permiso_grupo_tipo_anterior').value = tipo;


            var parametros = {
                "limite": limite,
                "tipo": tipo,
                "id": id
            }

            $.ajax({
                data: parametros,
                url: 'permiso_ver_grupos.php',
                type: 'post',
                success: function(response) {
                    $("#mostrar_grupos_editar").html(response);

                    $('#ventana_editar_permiso_grupo').delay(100);
                    $('#ventana_editar_permiso_grupo').fadeIn(300);
                }
            });
        }




        function editar_permiso_grupo(id, limite, tipo, limite_anterior, tipo_anterior) {
            var parametros = {
                "id": id,
                "limite": limite,
                "tipo": tipo,
                "limite_anterior": limite_anterior,
                "tipo_anterior": tipo_anterior
            };

            $.ajax({
                data: parametros,
                url: 'editar_permiso_grupo.php',
                type: 'post',
                success: function(response) {

                    $('#ventana_editar_permiso_grupo').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);

                    abrir_editar_producto(id);

                }
            });
        }









        function abrir_editar_oficina() {
            $('#sombra').fadeIn(100);
            $('#ventana_editar_oficina').delay(100);
            $('#ventana_editar_oficina').fadeIn(300);
        }



        function editar_oficina(destinatario, cp, poblacion, direccion, telefono, email, observaciones) {
            if (destinatario.length == 0 && cp.length == 0 && poblacion.length == 0 && direccion.length == 0) {
                Swal.fire({
                    text: "Debe indicar un destinatario, código postal, población y dirección"
                });
            } else {
                var parametros = {
                    "destinatario": destinatario,
                    "cp": cp,
                    "poblacion": poblacion,
                    "direccion": direccion,
                    "telefono": telefono,
                    "email": email,
                    "observaciones": observaciones
                };

                $.ajax({
                    data: parametros,
                    url: 'editar_oficina.php',
                    type: 'post',
                    success: function(response) {

                        $('#ventana_editar_oficina').fadeOut(300);
                        $('#sombra').delay(300);
                        $('#sombra').fadeOut(100);


                        document.getElementById('info_oficina_destinatario').innerHTML = '<strong>Destinatario: </strong>' + destinatario;
                        document.getElementById('info_oficina_poblacion').innerHTML = '<strong>Población: </strong>' + cp + ', ' + poblacion;
                        document.getElementById('info_oficina_direccion').innerHTML = '<strong>Dirección: </strong>' + direccion;
                        document.getElementById('info_oficina_telefono').innerHTML = '<strong>Teléfono: </strong>' + telefono + '<strong> | Email: </strong> ' + email;
                        document.getElementById('info_oficina_observaciones').innerHTML = '<strong>Observaciones: </strong>' + observaciones;
                    }
                });
            }
        }
    </script>
</head>

<body>



    <!-- BLOQUEAR PRODUCTO -->
    <div class="ventana" id="ventana_bloquear_producto" style="width:434px; height:284px; margin-left:-217px; margin-top:-142px; padding:15px; z-index:5">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Bloquear producto</div>
            <div class="ventana_close" onClick="$('#ventana_bloquear_producto').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>


        <div style="float:left; margin-top: 7px;">Bloquear producto del </div>
        <input class="input_fecha" type="text" name="bloquear_producto_desde" id="bloquear_producto_desde" style="width:100px; float:left; margin-left:15px; margin-bottom: 1px;" value="<?php echo $fechaActualBloqueo; ?>" />
        <div style="float:left; margin-top: 7px; margin-left:10px;"> al </div>
        <input class="input_fecha" type="text" name="bloquear_producto_hasta" id="bloquear_producto_hasta" style="width:100px; float:left; margin-left:15px; margin-bottom: 1px;" value="<?php echo $fechaActualBloqueo; ?>" />

        <div style="float:left; margin-top: 17px;">Unidades</div>
        <input class="input solo_numeros" type="number" name="bloquear_producto_unidades" id="bloquear_producto_unidades" style="width:100px; float:left; margin-left:15px; margin-top: 10px; margin-bottom: 1px;" value='1' />

        <textarea class="input" name="bloquear_producto_motivo" id="bloquear_producto_motivo" style="width:409px; height:70px; margin-top:20px;" placeholder="Motivo"></textarea>

        <button class="boton" style="float:right; margin-top: 20px; margin-left:20px;" onClick="$('#ventana_bloquear_producto').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);">Cancelar</button>
        <button class="boton" style="float:right; margin-top: 20px;" onClick="bloquear_producto(document.getElementById('bloquear_producto_motivo').value, document.getElementById('bloquear_producto_desde').value, document.getElementById('bloquear_producto_hasta').value, document.getElementById('bloquear_producto_unidades').value);">Aceptar</button>
    </div>




    <!-- DESBLOQEUAR PRODUCTO -->
    <div class="ventana" id="ventana_desbloquear_producto" style="width:390px; height:215px; margin-left:-195px; margin-top:-107px; padding:15px; z-index:5">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Desbloquear producto</div>
            <div class="ventana_close" onClick="$('#ventana_desbloquear_producto').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="desbloquear_producto_fechas" style="float:left; width:100%;"></div>

        <textarea class="input" name="desbloquear_producto_motivo" id="desbloquear_producto_motivo" style="width:368px; height:70px; border: 0px; margin-top:10px;" readonly="readonly"></textarea>

        <button class="boton" style="float:right; margin-top: 20px; margin-left:20px;" onClick="$('#ventana_desbloquear_producto').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);">Cancelar</button>
        <button class="boton" style="float:right; margin-top: 20px;" onClick="desbloquear_producto();">Aceptar</button>
    </div>





    <!-- NOTAS PRODUCTO -->
    <div class="ventana" id="ventana_nueva_nota" style="width:390px; height:193px; margin-left:-195px; margin-top:-97px; padding:15px; z-index:5">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Nueva nota</div>
            <div class="ventana_close" onClick="$('#ventana_nueva_nota').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <textarea class="input" name="nueva_nota" id="nueva_nota" style="width:368px; height:70px;" placeholder="Notas"></textarea>


        <button class="boton" style="float:right; margin-top: 20px; margin-left:20px;" onClick="$('#ventana_nueva_nota').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);">Cancelar</button>
        <button class="boton" style="float:right; margin-top: 20px;" onClick="nueva_nota(document.getElementById('nueva_nota').value);">Aceptar</button>
    </div>






    <!-- DETALLE PRODUCTO -->
    <div class="ventana" id="ventana_detalle_producto" style="width:650px; height:383px; margin-left:-325px; margin-top:-190px; padding:15px;">

        <div id="mostrar_detalle_producto" style="float:left; width:100%;"></div>
    </div>



    <!-- EDITAR PRODUCTO -->
    <div class="ventana" id="ventana_editar_producto" style="width:720px; margin-left:-360px; margin-top:-360px; padding:15px; position:absolute;">
        <div style="float:left; width:100%">
            <div class="ventana_close" onClick="$('#ventana_editar_producto').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="mostrar_editar_producto" style="float:left; width:100%;"></div>
    </div>



    <!-- DETALLE PACK -->
    <div class="ventana" id="ventana_detalle_pack" style="width:650px; height:550px; margin-left:-325px; margin-top:-300px; padding:15px;">

        <div id="mostrar_detalle_pack" style="float:left; width:100%;"></div>
    </div>



    <!-- EDITAR PACK -->
    <div class="ventana" id="ventana_editar_pack" style="width:650px; height:395px; margin-left:-325px; margin-top:-200px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Editar pack</div>
            <div class="ventana_close" onClick="$('#ventana_editar_pack').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div id="mostrar_editar_pack" style="float:left; width:100%;"></div>
    </div>



    <!-- NUEVO PACK -->
    <div class="ventana" id="ventana_nuevo_pack" style="width:650px; height:395px; margin-left:-325px; margin-top:-200px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Nuevo pack</div>
            <div class="ventana_close" onClick="$('#ventana_nuevo_pack').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <div style="float:left; width:390px;">
            <input class="input" type="text" name="nuevo_pack_nombre" id="nuevo_pack_nombre" placeholder="Nombre" style="width:368px; float:left;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('nuevo_pack_codigo').focus();
                        }" />
            <input class="input" type="text" name="nuevo_pack_codigo" id="nuevo_pack_codigo" placeholder="Código" style="width:368px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                            document.getElementById('nuevo_pack_descripcion').focus();
                        }" />

            <textarea class="input" name="nuevo_pack_descripcion" id="nuevo_pack_descripcion" style="width:368px; height:70px; margin-top:20px;" placeholder="Descripción"></textarea>

            <input class="input_nuevo" type="text" name="nuevo_pack_etiquetas" id="nuevo_pack_etiquetas" placeholder="Tags" style="width:368px; float:left; margin-top:20px" onKeyUp="if (event.keyCode == 13) {
                            nueva_etiqueta(this.value, 'listado_nuevo_pack_etiqueta')
                        } else {
                            buscar_etiqueta(this.value, 'listado_nuevo_pack_etiqueta')
                        }" />
            <div id="listado_nuevo_pack_etiqueta" class="listado_busquedas" style="float:left; width: 388px; margin-top: 50px; max-height: 160px; overflow: auto;"></div>

        </div>

        <div id="boton_borrar_imagen_nuevo_pack" style="float: right; cursor: pointer; margin-left: 618px; margin-top: 50px; position: absolute; display:none" onClick="borrar_imagen_nuevo_pack();"><img src="img/eliminar2.png" width="20" height="20" /></div>

        <div id="previsualizacion_imagen_nuevo_pack" onClick="$('#file_imagen_nuevo_pack').click();" style="background:#FFF; float:left; width:240px; height:240px; margin-left:20px; background-repeat: no-repeat; background-size: contain; background-position: 50%; cursor:pointer;">
            <div style="float:left; width:100%; text-align:center; margin-top:85px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
            <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>
        </div>


        <div id="nuevo_pack_etiquetas_listado" style="float:left; width: 100%; height:40px; overflow:auto; margin-top:10px;"></div>



        <button class="boton" style="float:right; margin-left:20px; margin-top:20px;" onClick="aceptar_info_nuevo_pack(document.getElementById('nuevo_pack_codigo').value, document.getElementById('nuevo_pack_nombre').value, document.getElementById('nuevo_pack_descripcion').value);">Añadir producto</button>
        <button class="boton_rojo" style="float:right; margin-left:20px; margin-top:20px;" onClick="cancelar_pack();">Cancelar pack</button>
    </div>





    <!-- NUEVO PERMISO -->
    <div class="ventana" id="ventana_nuevo_permiso" style="width:500px; height:527px; margin-left:-250px; margin-top:-260px; padding:15px; z-index:5"">
            <div style=" float:left; width:100%">
        <div class="ventana_titulo">Nuevo permiso</div>
        <div class="ventana_close" onClick="$('#ventana_nuevo_permiso').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
    </div>

    <input type="text" name="nuevo_permiso_id" id="nuevo_permiso_id" style="display:none;" />

    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 7px;">Límite</div>
    <input class="input solo_numeros" type="number" name="nuevo_permiso_limite" id="nuevo_permiso_limite" min="1" style="width:60px; float:left; margin-left:10px;" value="1" />

    <select class="select" name="nuevo_permiso_tipo" id="nuevo_permiso_tipo" style="float:left; width:344px; margin-left:20px;">
        <option style="background:#1ac1f0; color:#FFF" value="Diario">Diario</option>
        <option style="background:#1ac1f0; color:#FFF" value="Semanal">Semanal</option>
        <option style="background:#1ac1f0; color:#FFF" value="Mensual">Mensual</option>
        <option style="background:#1ac1f0; color:#FFF" value="Anual">Anual</option>
    </select>

    <div id="mostrar_usuarios" style="width:100%; float:left; height:375px; margin-bottom:20px; margin-top:20px;"></div>

    <button class="boton" style="float:right; margin-left:20px;" onClick="$('#ventana_nuevo_permiso').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);">Cancelar</button>
    <button class="boton" style="float:right; margin-left:20px;" onClick="nuevo_permiso(document.getElementById('nuevo_permiso_id').value, document.getElementById('nuevo_permiso_limite').value, document.getElementById('nuevo_permiso_tipo').value)">Aceptar</button>
    </div>



    <!-- EDITAR PERMISO -->
    <div class="ventana" id="ventana_editar_permiso" style="width:500px; height:500px; margin-left:-250px; margin-top:-250px; padding:15px; z-index:5"">
            <div style=" float:left; width:100%">
        <div class="ventana_titulo">Editar permiso</div>
        <div class="ventana_close" onClick="$('#ventana_editar_permiso').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
    </div>

    <input type="text" name="editar_permiso_id" id="editar_permiso_id" style="display:none;" />
    <input type="text" name="editar_permiso_limite_anterior" id="editar_permiso_limite_anterior" style="display:none;" />
    <input type="text" name="editar_permiso_tipo_anterior" id="editar_permiso_tipo_anterior" style="display:none;" />

    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 7px;">Límite</div>
    <input class="input solo_numeros" type="number" name="editar_permiso_limite" id="editar_permiso_limite" min="1" style="width:60px; float:left; margin-left:10px;" value="1" />

    <select class="select" name="editar_permiso_tipo" id="editar_permiso_tipo" style="float:left; width:344px; margin-left:20px;">
        <option style="background:#1ac1f0; color:#FFF" value="Diario">Diario</option>
        <option style="background:#1ac1f0; color:#FFF" value="Semanal">Semanal</option>
        <option style="background:#1ac1f0; color:#FFF" value="Mensual">Mensual</option>
        <option style="background:#1ac1f0; color:#FFF" value="Anual">Anual</option>
    </select>


    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-top:30px;">Usuarios</div>

    <div id="mostrar_usuarios_editar" style="float:left; width:100%; height:305px; margin-bottom:20px; margin-top:20px;">&nbsp;</div>

    <button class="boton" style="float:right; margin-left:20px;" onClick="$('#ventana_editar_permiso').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);">Cancelar</button>
    <button class="boton" style="float:right; margin-left:20px;" onClick="editar_permiso(document.getElementById('editar_permiso_id').value, document.getElementById('editar_permiso_limite').value, document.getElementById('editar_permiso_tipo').value, document.getElementById('editar_permiso_limite_anterior').value, document.getElementById('editar_permiso_tipo_anterior').value)">Aceptar</button>
    </div>




    <!-- EDITAR PERMISO GRUPO-->
    <div class="ventana" id="ventana_editar_permiso_grupo" style="width:500px; height:500px; margin-left:-250px; margin-top:-250px; padding:15px; z-index:5"">
            <div style=" float:left; width:100%">
        <div class="ventana_titulo">Editar permiso</div>
        <div class="ventana_close" onClick="$('#ventana_editar_permiso_grupo').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
    </div>

    <input type="text" name="editar_permiso_grupo_id" id="editar_permiso_grupo_id" style="display:none;" />
    <input type="text" name="editar_permiso_grupo_limite_anterior" id="editar_permiso_grupo_limite_anterior" style="display:none;" />
    <input type="text" name="editar_permiso_grupo_tipo_anterior" id="editar_permiso_grupo_tipo_anterior" style="display:none;" />

    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 7px;">Límite</div>
    <input class="input solo_numeros" type="number" name="editar_permiso_grupo_limite" id="editar_permiso_grupo_limite" min="1" style="width:60px; float:left; margin-left:10px;" value="1" />

    <select class="select" name="editar_permiso_grupo_tipo" id="editar_permiso_grupo_tipo" style="float:left; width:344px; margin-left:20px;">
        <option style="background:#1ac1f0; color:#FFF" value="Diario">Diario</option>
        <option style="background:#1ac1f0; color:#FFF" value="Semanal">Semanal</option>
        <option style="background:#1ac1f0; color:#FFF" value="Mensual">Mensual</option>
        <option style="background:#1ac1f0; color:#FFF" value="Anual">Anual</option>
    </select>


    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-top:30px;">Grupos</div>

    <div id="mostrar_grupos_editar" style="float:left; width:100%; height:305px; margin-bottom:20px; margin-top:20px;">&nbsp;</div>

    <button class="boton" style="float:right; margin-left:20px;" onClick="$('#ventana_editar_permiso_grupo').fadeOut(300);
                    $('#sombra2').delay(300);
                    $('#sombra2').fadeOut(100);">Cancelar</button>
    <button class="boton" style="float:right; margin-left:20px;" onClick="editar_permiso_grupo(document.getElementById('editar_permiso_grupo_id').value, document.getElementById('editar_permiso_grupo_limite').value, document.getElementById('editar_permiso_grupo_tipo').value, document.getElementById('editar_permiso_grupo_limite_anterior').value, document.getElementById('editar_permiso_grupo_tipo_anterior').value)">Aceptar</button>
    </div>








    <!-- EDITAR MI OFICINA -->
    <div class="ventana" id="ventana_editar_oficina" style="width:600px; height:330px; margin-left:-300px; margin-top:-165px; padding:15px;">
        <div style="float:left; width:100%">
            <div class="ventana_titulo">Editar mi oficina</div>
            <div class="ventana_close" onClick="$('#ventana_editar_oficina').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div>
        </div>

        <input class="input" type="text" name="editar_oficina_destinatario" id="editar_oficina_destinatario" placeholder="Destinatario" style="width:580px; float:left; margin-bottom:20px;" value="<?php echo $_SESSION["forzarRecogidaRemitente"]; ?>" onKeyUp="if (event.keyCode == 13) {
                        document.getElementById('editar_oficina_cp').focus();
                    }" />

        <input class="input_buscar" type="text" name="editar_oficina_cp" id="editar_oficina_cp" placeholder="Código postal" style="width:110px; float:left; margin-bottom:20px;" onKeyDown="if (event.keyCode == 9) {
                        document.getElementById('listado_oficina_buscar_destino').style.display = 'none';
                    }" onKeyUp="if (event.keyCode == 8) {
                                document.getElementById('editar_oficina_poblacion').value = '';
                                buscar_poblacion_nuevo_envio(this.value, 'listado_oficina_buscar_destino')
                            } else if (event.keyCode == 13) {
                                seleccionar_poblacion_intro(this.value, 'listado_oficina_buscar_destino')
                            } else {
                                buscar_poblacion_nuevo_envio(this.value, 'listado_oficina_buscar_destino')
                            }" onBlur="if (document.getElementById('editar_oficina_cp').value == '') {
                                        document.getElementById('editar_oficina_poblacion').value = ''
                                    }" value="<?php echo $_SESSION["forzarRecogidaCodigoPostal"]; ?>" />
        <input class="input" type="text" name="editar_oficina_poblacion" id="editar_oficina_poblacion" placeholder="Población" style="width:400px; float:left; margin-bottom:20px; margin-left:20px;" ´ readonly="readonly" value="<?php echo $_SESSION["forzarRecogidaPoblacion"]; ?>" />
        <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:9px; margin-left:10px; cursor:pointer;" onClick="abrir_poblaciones('listado_oficina_buscar_destino')"><img src="img/listado.png" width="15" height="13" /></div>
        <div id="listado_oficina_buscar_destino" class="listado_busquedas" style="float:left; width: 572px; margin-top: 121px; max-height: 204px; overflow: auto;"></div>


        <input class="input" type="text" name="editar_oficina_direccion" id="editar_oficina_direccion" placeholder="Dirección" style="width:580px; float:left; margin-bottom:20px;" value="<?php echo $_SESSION["forzarRecogidaDireccion"]; ?>" onKeyUp="if (event.keyCode == 13) {
                        document.getElementById('editar_oficina_telefono').focus();
                    }" />
        <input class="input" type="text" name="editar_oficina_telefono" id="editar_oficina_telefono" placeholder="Teléfono" style="width:110px; float:left; margin-bottom:20px;" value="<?php echo $_SESSION["forzarRecogidaTelefono"]; ?>" onKeyUp="if (event.keyCode == 13) {
                        document.getElementById('editar_oficina_email').focus();
                    }" />
        <input class="input" type="text" name="editar_oficina_email" id="editar_oficina_email" placeholder="Email" style="width:426px; float:left; margin-bottom:20px; margin-left:20px;" value="<?php echo $_SESSION["forzarRecogidaEmail"]; ?>" onKeyUp="if (event.keyCode == 13) {
                        document.getElementById('editar_oficina_observaciones').focus();
                    }" />
        <input class="input" type="text" name="editar_oficina_observaciones" id="editar_oficina_observaciones" placeholder="Observaciones" style="width:580px; float:left; margin-bottom:20px;" value="<?php echo $_SESSION["forzarRecogidaObservaciones"]; ?>" />


        <button class="boton" style="float:right; margin-left:20px;" onClick="$('#ventana_editar_oficina').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);">Cancelar</button>
        <button class="boton" style="float:right; margin-left:20px;" onClick="editar_oficina(document.getElementById('editar_oficina_destinatario').value, document.getElementById('editar_oficina_cp').value, document.getElementById('editar_oficina_poblacion').value, document.getElementById('editar_oficina_direccion').value, document.getElementById('editar_oficina_telefono').value, document.getElementById('editar_oficina_email').value, document.getElementById('editar_oficina_observaciones').value)">Aceptar</button>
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








    <div class="contenido">
        <div class="titulo_menu">Control de Stock</div>



        <div id="contratar_logistica"></div>



        <div class="xl" id="div_confirmar_carrito" style="display:none;">
            <div class="titulo">
                <div style="float:left">Confirmar pedido</div>

            </div>
            <div class="subrayado_titulo"></div>

            <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'">¿Donde enviamos el pedido?</div>
            <div style="float:left; width:100%; margin-top:20px;">
                <div style="float:left"><input type="radio" id="nuevo_pedido_mi_oficina" name="nuevo_pedido_destino" value="oficina" checked><label for="nuevo_pedido_mi_oficina" onClick="document.getElementById('entrega_otro_destino').style.display = 'none';
                            document.getElementById('entrega_masivo').style.display = 'none';
                            document.getElementById('entrega_mi_oficina').style.display = 'block';">Mi oficina</label></div>

                <div style="float:left; margin-left:10px; cursor:pointer;" onClick="abrir_editar_oficina();" onMouseMove="mostrar_title('Editar dirección', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/editar2.png" width="19" height="19" /></div>

                <div style="float:left; margin-left:40px;"><input type="radio" id="nuevo_pedido_otro_destino" name="nuevo_pedido_destino" value="otro"><label for="nuevo_pedido_otro_destino" onClick="document.getElementById('entrega_mi_oficina').style.display = 'none';
                            document.getElementById('entrega_masivo').style.display = 'none';
                            document.getElementById('entrega_otro_destino').style.display = 'block';">Otro destino</label></div>

                <?php
                if ($_SESSION["permisoLogisticaMasivo"] == "1") {
                ?>
                    <div style="float:left; margin-left:40px;"><input type="radio" id="nuevo_pedido_masivo" name="nuevo_pedido_destino" value="masivo"><label for="nuevo_pedido_masivo" onClick="document.getElementById('entrega_mi_oficina').style.display = 'none';
                                document.getElementById('entrega_otro_destino').style.display = 'none';
                                document.getElementById('entrega_masivo').style.display = 'block';">Multiples destinos</label></div>
                <?php
                } else {
                ?>
                    <input type="radio" id="nuevo_pedido_masivo" name="nuevo_pedido_destino" value="masivo">
                <?php
                }
                ?>
            </div>


            <div style="float:left; width:100%; margin-top:20px;">
                <input class="input_buscar" type="text" name="nuevo_pedido_departamento_nombre" id="nuevo_pedido_departamento_nombre" placeholder="Departamento" <?php
                                                                                                                                                                    if ($_SESSION["idDepartamento"] != '') {
                                                                                                                                                                    ?> disabled="disabled" <?php } ?> style="width:448px; float:left;" onKeyDown="if (event.keyCode == 9) {
                                    document.getElementById('listado_buscar_departamento').style.display = 'none';
                                }" onKeyUp="if (event.keyCode == 8) {
                                            nuevoPedidoDepartamento = '';
                                            buscar_departamento(this.value, 'listado_buscar_departamento');
                                        } else {
                                            buscar_departamento(this.value, 'listado_buscar_departamento')
                                        }" onBlur="if (nuevoPedidoDepartamento == '') {
                                                    document.getElementById('nuevo_pedido_departamento_nombre').value = '';
                                                }" />
                <div onMouseMove="mostrar_title('Departamentos', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:8px; margin-left:10px; cursor:pointer;" onClick="if (departamentoLigado == '') {
                                abrir_departamentos('listado_buscar_departamento');
                            }"><img src="img/listado.png" width="15" height="13" /></div>
                <div id="listado_buscar_departamento" class="listado_busquedas" style="float:left; width: 468px; margin-top: 30px; max-height: 298px; overflow: auto;"></div>
            </div>


            <div id="entrega_mi_oficina" style="float:left; width:100%;">
                <div style="float:left; width:100%; margin-top:20px;" id="info_oficina_destinatario"><strong>Destinatario:</strong> <?php echo $_SESSION["forzarRecogidaRemitente"]; ?></div>
                <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_poblacion"><strong>Población:</strong> <?php echo $_SESSION["forzarRecogidaCodigoPostal"] . ", " . $_SESSION["forzarRecogidaPoblacion"]; ?></div>
                <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_direccion"><strong>Dirección:</strong> <?php echo $_SESSION["forzarRecogidaDireccion"]; ?></div>
                <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_telefono"><strong>Teléfono:</strong> <?php echo $_SESSION["forzarRecogidaTelefono"] . " <strong>| Email:</strong> " . $_SESSION["forzarRecogidaEmail"]; ?></div>
                <div style="float:left; width:100%; margin-top:5px;" id="info_oficina_observaciones"><strong>Observaciones:</strong> <?php echo $_SESSION["forzarRecogidaObservaciones"]; ?></div>
            </div>



            <div id="entrega_otro_destino" style="float:left; width:100%; display:none">


                <div style="float:left; width:754px; margin-top:20px;">
                    <input class="input_buscar" type="text" name="nuevo_pedido_buscar_destinatario" id="nuevo_pedido_buscar_destinatario" maxlength="50" placeholder="Destinatario" style="width:731px; float:left;" onKeyDown="if (event.keyCode == 9) {
                                    document.getElementById('listado_buscar_destinatario').style.display = 'none';
                                }" onKeyUp="if (event.keyCode == 13) {
                                            document.getElementById('nuevo_pedido_cp_destino').focus();
                                            buscar_destinatario('', 'listado_buscar_destinatario')
                                        } else {
                                            buscar_destinatario(this.value, 'listado_buscar_destinatario')
                                        }" />
                    <div id="listado_buscar_destinatario" class="listado_busquedas" style="float:left; width: 751px; margin-top:30px; max-height: 256px; overflow: auto;"></div>

                    <input class="input_buscar" type="text" name="nuevo_pedido_cp_destino" id="nuevo_pedido_cp_destino" maxlength="10" placeholder="Código Postal" style="width:110px; float:left; margin-top:20px;" onKeyDown="if (event.keyCode == 9) {
                                    document.getElementById('listado_formulario_buscar_codigo_postal_destino').style.display = 'none';
                                }" onKeyUp="if (event.keyCode == 8) {
                                            document.getElementById('nuevo_pedido_poblacion_destino').value = '';
                                            buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_destino')
                                        } else if (event.keyCode == 13) {
                                            seleccionar_poblacion_intro(this.value, 'listado_formulario_buscar_codigo_postal_destino')
                                        } else {
                                            buscar_poblacion_nuevo_envio(this.value, 'listado_formulario_buscar_codigo_postal_destino')
                                        }" onBlur="if (document.getElementById('nuevo_pedido_cp_destino').value == '') {
                                                    document.getElementById('nuevo_pedido_poblacio_destino').value = ''
                                                }" />

                    <input class="input" type="text" name="nuevo_pedido_poblacion_destino" id="nuevo_pedido_poblacion_destino" maxlength="50" placeholder="Población" style="width:255px; float:left; margin-left:20px; margin-top:20px;" readonly="readonly" />
                    <div onMouseMove="mostrar_title('Buscar población', event.pageY, event.pageX)" onMouseOut="ocultar_title();" style="float:left; margin-top:28px; margin-left:10px; cursor:pointer;" onClick="abrir_poblaciones('listado_formulario_buscar_codigo_postal_destino')"><img src="img/listado.png" width="15" height="13" /></div>
                    <div id="listado_formulario_buscar_codigo_postal_destino" class="listado_busquedas" style="float:left; width: 427px; margin-top: 80px; max-height: 204px; overflow: auto;"></div>

                    <input class="input" type="text" name="nuevo_pedido_direccion_destino" id="nuevo_pedido_direccion_destino" maxlength="80" placeholder="Dirección" style="width:256px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                    document.getElementById('nuevo_pedido_telefono_destino').focus();
                                }" />

                    <input class="input" type="text" name="nuevo_pedido_telefono_destino" id="nuevo_pedido_telefono_destino" maxlength="20" placeholder="Teléfono" style="width:110px; float:left; margin-top:20px;" onKeyUp="if (event.keyCode == 13) {
                                    document.getElementById('nuevo_pedido_movil_destino').focus();
                                }" />
                    <input class="input" type="text" name="nuevo_pedido_movil_destino" id="nuevo_pedido_movil_destino" maxlength="20" placeholder="Móvil" style="width:110px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                    document.getElementById('nuevo_pedido_email_destino').focus();
                                }" />

                    <input class="input" type="text" name="nuevo_pedido_email_destino" id="nuevo_pedido_email_destino" maxlength="100" placeholder="Email" style="width:426px; float:left; margin-top:20px; margin-left:20px;" onKeyUp="if (event.keyCode == 13) {
                                    document.getElementById('nuevo_pedido_observaciones').focus();
                                }" />

                    <input class="input" type="text" name="nuevo_pedido_observaciones" id="nuevo_pedido_observaciones" maxlength="100" placeholder="Observaciones" style="width:731px; float:left; margin-top:20px;" />

                </div>
            </div>







            <div id="entrega_masivo" style="float:left; width:100%; display:none">
                <div style="float:left; width:100%; margin-top:20px;">
                    <input class="input" type="text" name="nuevo_pedido_masivo_observaciones" id="nuevo_pedido_masivo_observaciones" placeholder="Observaciones" style="width:731px; float:left;">
                </div>

                <div id="mostrar_direcciones_habituales" style="float:left; width:100%; margin-top:20px;"></div>
            </div>








            <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:20px;">Entrega</div>

            <div style="float:left; width:100%; margin-top:20px;">
                <input class="input" type="text" name="nuevo_pedido_referencia" id="nuevo_pedido_referencia" placeholder="Referencia" style="width:253px; float:left;" />

                <div style="float:left; margin-top: 7px; margin-left:20px;"><strong>Fecha de entrega: </strong></div>
                <input class="input_fecha" type="text" name="nueva_salida_fecha" id="nueva_salida_fecha" style="width:100px; float:left; margin-left:10px; margin-bottom: 1px;" value="<?php echo $fechaActual; ?>" onChange="calcular_fecha_prevista();" />
            </div>


            <div style="float:left; width:307px; margin-top: 20px;"><input type="checkbox" name="nueva_salida_followup" id="nueva_salida_followup" autocomplete="nope"><label class="label" style="width: 85px; color: rgb(99, 99, 101); display: block;" for="nueva_salida_followup">Follow up</label></div>


            <div style="float:left; width:100%; margin-top:20px;">
                <div id="div_tipo_de_servicio" style="float:left; display:block;">
                    <select class="select" name="nuevo_pedido_servicio" id="nuevo_pedido_servicio" style="float:left; width:176px;" onChange="calcular_fecha_prevista();">
                        <?php
                        for ($i = 0; $i < count($servicios); $i++) {
                        ?><option <?php
                                    if ($servicioPredeterminado == $servicios[$i][0]) {
                                    ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0]; ?>"><?php echo $servicios[$i][1]; ?></option><?php
                                                                                                                                                                                            }
                                                                                                                                                                                                ?>
                    </select>
                </div>






                <div id="div_horario_especifico" style="float:left; display:none">
                    <div style="float:left; border:1px solid #c8c9cb;">
                        <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15"></div>
                        <input class="solo_numeros" type="text" name="nuevo_pedido_hora_desde" id="nuevo_pedido_hora_desde" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                                        document.getElementById('nuevo_pedido_minuto_desde').focus();
                                    }" style="width:19px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
                        <div style="float:left; margin-top: 5px;">:</div>
                        <input class="solo_numeros" type="text" name="nuevo_pedido_minuto_desde" id="nuevo_pedido_minuto_desde" maxlength="2" placeholder="mm" onKeyUp="if (this.value.length == 2) {
                                            document.getElementById('nuevo_pedido_hora_hasta').focus();
                                        }" style="width:23px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
                    </div>

                    <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>

                    <div style="float:left; border:1px solid #c8c9cb;">
                        <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15"></div>
                        <input class="solo_numeros" type="text" name="nuevo_pedido_hora_hasta" id="nuevo_pedido_hora_hasta" maxlength="2" placeholder="HH" onKeyUp="if (this.value.length == 2) {
                                                    document.getElementById('nuevo_pedido_minuto_hasta').focus();
                                                }" style="width:19px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
                        <div style="float:left; margin-top: 5px;">:</div>
                        <input class="solo_numeros" type="text" name="nuevo_pedido_minuto_hasta" id="nuevo_pedido_minuto_hasta" maxlength="2" placeholder="mm" style="width:23px; float:left; border: 0px" onBlur="calcular_fecha_prevista();">
                    </div>
                </div>






                <div id="boton_horario_especifico" style="float:left; width: 170px; color: rgb(26, 193, 240); margin-top: 7px; cursor:pointer; margin-left:20px;" onClick="document.getElementById('div_tipo_de_servicio').style.display = 'none';
                                                        document.getElementById('boton_horario_especifico').style.display = 'none';
                                                        document.getElementById('div_horario_especifico').style.display = 'block';
                                                        document.getElementById('boton_tipo_servicio').style.display = 'block';
                                                        calcular_fecha_prevista();">Indicar horario especifico</div>


                <div id="boton_tipo_servicio" style="float:left; width: 170px; color: rgb(26, 193, 240); margin-top: 7px; cursor:pointer; margin-left:20px; display:none" onClick=" document.getElementById('div_horario_especifico').style.display = 'none';
                                                        document.getElementById('boton_tipo_servicio').style.display = 'none';
                                                        document.getElementById('div_tipo_de_servicio').style.display = 'block';
                                                        document.getElementById('boton_horario_especifico').style.display = 'block';
                                                        calcular_fecha_prevista();">Seleccionar tipo de servicio</div>
            </div>







            <div id="fecha_prevista_entrega" style="float:left; width:100%; margin-top:20px; font-weight:bold; height:16px;"></div>







            <div style="float:left; width:100%; margin-top:20px;">
                <textarea class="input" name="nuevo_pedido_observaciones_pedido" id="nuevo_pedido_observaciones_pedido" style="width:514px; height:50px;" placeholder="Observaciones pedido"></textarea>
            </div>





            <div id="seleccionar_fichero_nuevo_pedido" style="width: 531px; height: 105px; padding-top: 10px; border: 2px dashed rgb(200, 201, 203); margin-top: 20px; float: left; cursor: pointer; display: block;" onClick="$('#file_nueva_salida').click();">
                <div style="float:left; width:100%; text-align:center"><img src="img/nuevo_fichero.png" width="62" height="76"></div>
                <div style="float:left; width:100%; text-align:center; margin-bottom:20px; font-size: 12px; margin-top:10px;">Adjuntar documentación al pedido (opcional)</div>
            </div>


            <div id="fichero_seleccionado_nuevo_pedido" style="width:536px; height: 48px; padding-top:10px; background:#F0F0F1; margin-top:20px; float:left; display:none"></div>






            <div id="confirmar_carrito_contenido" style="float:left; width:100%"></div>


            <div id="nuevo_pedido_mensaje_grabado" style="float:left; width: 100%; background:#b4d143; margin-top:58px; color:#FFF; display:none">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Pedido realizado con éxito</div>
            </div>




            <button id="boton_nuevo_pedido_finalizar" class="boton" style="float:right; margin-top: 60px; margin-left:20px;" onClick="grabar_pedido(document.getElementById('nuevo_pedido_buscar_destinatario').value, document.getElementById('nuevo_pedido_cp_destino').value, document.getElementById('nuevo_pedido_poblacion_destino').value, document.getElementById('nuevo_pedido_direccion_destino').value, document.getElementById('nuevo_pedido_telefono_destino').value, document.getElementById('nuevo_pedido_movil_destino').value, document.getElementById('nuevo_pedido_email_destino').value, document.getElementById('nuevo_pedido_servicio').value, document.getElementById('nuevo_pedido_observaciones').value, document.getElementById('nuevo_pedido_referencia').value, $('input[name=\'nuevo_pedido_destino\']:checked').val(), document.getElementById('nueva_salida_fecha').value, document.getElementById('nuevo_pedido_observaciones_pedido').value, document.getElementById('nuevo_pedido_hora_desde').value, document.getElementById('nuevo_pedido_minuto_desde').value, document.getElementById('nuevo_pedido_hora_hasta').value, document.getElementById('nuevo_pedido_minuto_hasta').value, document.getElementById('nuevo_pedido_masivo_observaciones').value, document.getElementById('nueva_salida_followup').checked)">Finalizar pedido</button>



            <button id="boton_nuevo_pedido_mas_articulos" class="boton" style="float:right; margin-top: 60px;" onClick="document.getElementById('div_stock').style.display = 'block';
                                                        document.getElementById('div_carrito').style.display = 'block';
                                                        document.getElementById('div_confirmar_carrito').style.display = 'none';">Añadir más artículos</button>


            <button id="boton_nuevo_pedido_cancelar" class="boton_rojo" style="float:left; margin-top: 60px;" onClick="cancelar_pedido();">Cancelar pedido</button>

        </div>







        <div class="xl" id="div_nuevo_pack" style="display:none;">
            <div class="titulo">
                <div style="float:left">Nuevo pack</div>
                <div style="float:right;">
                    <div style="float:left; cursor:pointer; display:none"><img id="ayuda_confirmar_carrito_i" src="img/info.png" width="20" height="20" /></div>
                </div>


            </div>
            <div class="subrayado_titulo"></div>

            <div style="float:left; width:100%; background:#f0f0f1; padding-bottom:20px;">
                <div id="mostrar_nuevo_pack_nombre" style="float:left; width:calc(100% - 20px); font-family:'negrita', 'negritaIE'; font-size:18px; margin-left:20px; margin-top:20px;"></div>
                <div style="float:left; width:calc(100% - 20px); margin-left:20px; margin-top:15px;">Los artículos que selecciones se añadirán a este nuevo pack</div>

                <div id="mostrar_productos_pack" style="float:left; width:100%; margin-top:20px"></div>

                <div style="float:left; margin-top:15px; margin-left:20px; text-decoration:underline; color:#1ac1f0; cursor:pointer" onClick="abrir_nuevo_pack();">Editar info del pack</div>

                <button class="boton" style="float:right; margin-top: 20px; margin-left:20px; margin-right:20px;" onClick="nuevo_pack(document.getElementById('nuevo_pack_codigo').value, document.getElementById('nuevo_pack_nombre').value, document.getElementById('nuevo_pack_descripcion').value);">Confirmar pack</button>
                <button class="boton_rojo" style="float:right; margin-top: 20px;" onClick="cancelar_pack();">Cancelar pack</button>
            </div>
        </div>







        <div class="xl" id="div_stock">

            <div style="float: left; width: 100%; margin-bottom: 20px;">
                <div id="vista_stock" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;" onclick="cambiar_vista('vista_imagenes', 'vista_listado');">Stock</div>
                <div id="vista_admin_stock" style="float:left; margin-left: 20px; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #fff; border: solid 1px #fff; cursor: pointer;" onclick="cambiar_vista('vista_listado', 'vista_imagenes');">Admin stock</div>
            </div>

            <div id="vista_imagenes" style="float:left; width:100%;">
                <div style="width:100%; float:left; margin-bottom:30px;">
                    <input class="input_buscar" type="text" name="stock_buscar" id="stock_buscar" style="float:left; width:474px; background-color:#FFF;" onKeyUp="if (event.keyCode == 13) {
                                                                        buscar_producto('', 'listado_buscar_producto');
                                                                        $('#mostrar_stock').html('');
                                                                        columnaProducto = 1;
                                                                        cargar_stock(0, 40);
                                                                    } else {
                                                                        buscar_producto(this.value, 'listado_buscar_producto')
                                                                    }" />


                    <div id="listado_buscar_producto" class="listado_busquedas" style="float:left; width: 494px; margin-top:30px; max-height: 256px; overflow: auto;"></div>


                    <div onmousemove="mostrar_title('Tags', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-left:20px; cursor:pointer;margin-top: 5px;" onclick="if (document.getElementById('etiquetas_filtros').style.display == 'none') {
                                                                        document.getElementById('etiquetas_filtros').style.display = 'block'
                                                                    } else {
                                                                        document.getElementById('etiquetas_filtros').style.display = 'none'
                                                                    }"><img src="img/etiqueta2.png" width="21" height="20"></div>

                    <div id="etiquetas_filtros" style="position: absolute; z-index: 1; background: rgb(99, 99, 101); color: rgb(240, 241, 241); padding: 10px 0px 0px 10px; width: 340px; margin-left: 190px; margin-top: 30px; display: none;">

                        <input class="input_buscar" type="text" name="etiquetas_filtros_buscar" id="etiquetas_filtros_buscar" style="float:left; width:310px; background-color:#FFF;" onkeyup="dibujar_etiquetas_filtro(this.value);
                                                                       " />

                        <div id="etiquetas_filtros_mostrar" style="margin-bottom: 20px; margin-top: 20px; float: left; width: 100%; max-height: calc(100vh - 458px); overflow: auto;"></div>

                        <button class="boton_blanco" style="float:right; margin-right: 10px; margin-bottom: 10px;" onclick="$('#mostrar_stock').html('');
                                                                        columnaProducto = 1;
                                                                        cargar_stock(0, 40);
                                                                        cargar_stock_tabla();
                                                                        document.getElementById('etiquetas_filtros').style.display = 'none';">Buscar</button>
                    </div>



                    <button id="boton_nuevo_pack" class="boton" style="float:right;" onClick="abrir_nuevo_pack();">Nuevo pack</button>
                </div>

                <div id="mostrar_stock"></div>
            </div>



            <div id="vista_listado" style="float:left; width:100%; display:none">


                <button id="boton_nuevo_pedido_cancelar" class="boton" style="float:right;" onClick="abrir_nuevo_pack();">Nuevo pack</button>




                <div onmousemove="mostrar_title('Tags', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-left:516px; cursor:pointer;margin-top: 5px;" onclick="if (document.getElementById('etiquetas_filtros_tabla').style.display == 'none') {
                                                                    document.getElementById('etiquetas_filtros_tabla').style.display = 'block'
                                                                } else {
                                                                    document.getElementById('etiquetas_filtros_tabla').style.display = 'none'
                                                                }"><img src="img/etiqueta2.png" width="21" height="20"></div>

                <div id="etiquetas_filtros_tabla" style="position: absolute; z-index: 1; background: rgb(99, 99, 101); color: rgb(240, 241, 241); padding: 10px 0px 0px 10px; width: 340px; margin-left: 190px; margin-top: 30px; display: none;">

                    <input class="input_buscar" type="text" name="etiquetas_filtros_tabla_buscar" id="etiquetas_filtros_tabla_buscar" style="float:left; width:310px; background-color:#FFF;" onkeyup="dibujar_etiquetas_filtro_tabla(this.value);
                                                                   " />

                    <div id="etiquetas_filtros_tabla_mostrar" style="margin-bottom: 20px; margin-top: 20px; float: left; width: 100%; max-height: calc(100vh - 458px); overflow: auto;"></div>

                    <button class="boton_blanco" style="float:right; margin-right: 10px; margin-bottom: 10px;" onclick="$('#mostrar_stock').html('');
                                                                    columnaProducto = 1;
                                                                    cargar_stock(0, 40);
                                                                    cargar_stock_tabla();
                                                                    document.getElementById('etiquetas_filtros_tabla').style.display = 'none';">Buscar</button>
                </div>



                <div onmousemove="mostrar_title('Exportar a excel', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; margin-left:13px; cursor:pointer;margin-top: 7px;" onclick="exportar_stock_excel();"><img src="img/exportar.png" width="15" height="15"></div>



                <div id="mostrar_stock_tabla"></div>
            </div>
        </div>





        <div class="s" id="div_carrito" style="display:none; position:fixed; margin-top:184px; margin-left:50px; background:#FFF; padding:10px; border:solid; border-color:#A9A9AB; border-width:2px; right:-2px;">
            <div id="nuevo_pedido_flecha" onClick="nuevo_pedido_scroll_menu();" style="width: 17px;	background: #FFF; padding-top: 5px; padding-bottom: 5px; padding-left: 8px; float: left; cursor: pointer; position: absolute;	margin-left: -37px;	border-top: 2px solid #A9A9AB; border-bottom: 2px solid #A9A9AB; border-left: 2px solid #A9A9AB; margin-top:-12px;"><img id="flecha_menu" src="img/flecha6.png" width="10" height="15"></div>
            <div class="titulo">
                <div style="float:left">Nuevo pedido</div>
                <div style="float:right;">
                    <div style="float:left; cursor:pointer; display:none" onClick="$('#ayuda_carrito').fadeToggle(200);"><img id="ayuda_carrito_i" src="img/info.png" width="20" height="20" /></div>

                    <div class="ayuda_videos" id="ayuda_carrito" style="display:none">
                        <div style="margin-left:325px;"><img src="img/triangulo.png" width="30" height="15" /></div>
                        <div id="ayuda_carrito_cuadrado" style="background:#636365; color:#f0f1f1; width:360px; height:240px;">
                            <div style="margin-top:13px; float:left; margin-left:10px; font-weight: normal;">¡Gestiona tus albaranes de forma sencilla!</div>
                            <iframe style="margin-left:10px; margin-top:14px;" width="340" height="190" src="https://www.youtube.com/embed/wRdey0U7HZM" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>

                </div>


            </div>
            <div class="subrayado_titulo"></div>

            <div id="mostrar_carrito"></div>
        </div>

    </div>


    <div id="etiquetas_filtros" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; padding:10px; padding-bottom:0px; padding-right:0px; display:none; max-width: 400px;"></div>
    <div id="menu_colores" style="float:left; position:absolute; z-index:1; width:80px; color:#FFF; display:none; z-index:5"></div>

    <form enctype="multipart/form-data" id="formulario_nueva_imagen_pack" style="display:none;" method="post">
        <input type="file" id="file_imagen_nuevo_pack" name="file_imagen_nuevo_pack" nombre="" />
    </form>



    <form enctype="multipart/form-data" id="formulario_nueva_salida" method="post" style="display:none;">
        <input type="file" id="file_nueva_salida" name="file_nueva_salida" nombre="" />
        <input type="text" id="file_nueva_salida_id" name="file_nueva_salida_id" value="" />
    </form>

    <?php include 'footer.php'; ?>
</body>

</html>
<script>
    cargar_direcciones_habituales();
    cargar_etiquetas_filtro();

    document.getElementById('file_imagen_nuevo_pack').addEventListener('change', archivo_nuevo_pack, false);
    document.getElementById('file_nueva_salida').addEventListener('change', archivo_nuevo_pedido, false);



    function calcular_fecha_prevista() {
        var fecha = document.getElementById('nueva_salida_fecha').value;
        var res = fecha.split("/");
        var meses = ["", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

        var mes = parseInt(res[1]);

        var servicio = document.getElementById('nuevo_pedido_servicio').value;

        var horaDesde = document.getElementById('nuevo_pedido_hora_desde').value;
        var minutoDesde = document.getElementById('nuevo_pedido_minuto_desde').value;

        var horaHasta = document.getElementById('nuevo_pedido_hora_hasta').value;
        var minutoHasta = document.getElementById('nuevo_pedido_minuto_hasta').value;


        var html = '';


        if (document.getElementById('div_tipo_de_servicio').style.display == 'block') {
            if (servicio == '48C') {
                var fecha1 = new Date(res[1] + '/' + res[0] + '/' + res[2]);

                if (fecha1.getUTCDay() == 4)
                    fecha1.setDate(fecha1.getDate() + 4);
                else
                    fecha1.setDate(fecha1.getDate() + 2);

                html = 'La fecha prevista de entrega es del  ' + res[0] + ' de ' + meses[mes] + ' al ' + fecha1.getDate() + ' de ' + meses[(fecha1.getMonth() + 1)] + ' de 09:00 a 19:00';
            } else if (servicio == '3800') {
                var fecha1 = new Date(res[1] + '/' + res[0] + '/' + res[2]);
                fecha1.setDate(fecha1.getDate() + 1);

                html = 'La fecha prevista de entrega es del  ' + res[0] + ' de ' + meses[mes] + ' al ' + fecha1.getDate() + ' de ' + meses[(fecha1.getMonth() + 1)] + ' de 09:00 a 19:00';
            } else if (servicio == '008' || servicio == '63S') {
                html = 'Podra pasar a recoger el paquete a partir del ' + res[0] + ' de ' + meses[mes] + '. De 09:00 a 14:00 y de 16:00 a 19:00';
            } else if (servicio == '010' || servicio == '10S') {
                html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 08:00 a 10:00';
            } else if (servicio == '014' || servicio == '14S') {
                html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 08:00 a 14:00';
            } else if (servicio == '016' || servicio == '66S') {
                html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 16:00 a 19:00';
            } else if (servicio == '019' || servicio == '19S' || servicio == '3700') {
                html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de 09:00 a 19:00';
            }
        } else {
            html = 'La fecha prevista de entrega es el ' + res[0] + ' de ' + meses[mes] + ' de ' + horaDesde + ':' + minutoDesde + ' a ' + horaHasta + ':' + minutoHasta + '';
        }

        document.getElementById('fecha_prevista_entrega').innerHTML = html;
    }











    /**************************************************************
     *				DEPARTAMENTOS
     ***************************************************************/

    function buscar_departamento(buscar, origen) {
        var n = buscar.trim().length;

        var html = "";

        if (departamentos.length > 0) {
            if (n > 0) {
                for (i = 0; i < departamentos.length; i++) {
                    if (departamentos[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || departamentos[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                        html = html + "<div class='seleccion_lista' onclick=\"seleccionar_departamento(" + i + ", '" + origen + "')\">" + departamentos[i][1] + " - " + departamentos[i][2] + "</div>"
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





    function seleccionar_departamento(num, origen) {
        var codigo = departamentos[num][1];
        var nombre = departamentos[num][2];

        document.getElementById('nuevo_pedido_departamento_nombre').value = nombre;

        nuevoPedidoDepartamento = codigo;

        buscar_departamento("", origen);
    }





    function abrir_departamentos(origen) {
        $('#sombra').fadeIn(100);

        var parametros = {
            "origen": origen
        }

        $.ajax({
            data: parametros,
            url: 'cargar_departamentos.php',
            type: 'post',
            success: function(response) {
                $("#mostrar_departamentos").html(response);

                $('#ventana_departamentos').delay(100);
                $('#ventana_departamentos').fadeIn(300);
            }
        });
    }





    cancelar_pedido();



















    /**************************************************************
     *				DIRECCIONES DESTINO
     ***************************************************************/


    function cargar_direcciones_habituales_masivo() {
        $('#cargando').fadeIn(100);

        $.ajax({
            url: 'cargar_direcciones_masivo.php',
            success: function(response) {
                $("#mostrar_direcciones_habituales").html(response);
            }
        });
    }



















    /**************************************************************
     *					ARCHIVO ADJUNTO PEDIDO
     ***************************************************************/

    function archivo_nuevo_pedido(evt) {
        var files = evt.target.files;

        if (files.length == 1) {
            var extension = files[0]['name'].split(".");

            var error = "";


            if (files[0].size > 5000000) {
                Swal.fire({
                    text: "El fichero que intenta importar no puede ocupar mas de 5 Mb."
                });
                document.getElementById('fichero_seleccionado_nuevo_pedido').style.display = "none";
                document.getElementById('seleccionar_fichero_nuevo_pedido').style.display = "block";
            } else {
                document.getElementById('seleccionar_fichero_nuevo_pedido').style.display = "none";

                var html = "";
                html = html + '<div style="float:left; width:25px; margin-left:20px;"><img src="img/adjunto.png" width="25" height="35" /></div>';
                html = html + '<div style="float:left; width:410px; margin-left:20px; margin-top:10px;">' + files[0]['name'] + '</div>';
                html = html + '<div onmousemove="mostrar_title(\'Eliminar\', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:left; width:20px; margin-left:20px; cursor:pointer; margin-top: 9px;" onclick="borrar_archivo_nuevo_pedido();"><img src="img/eliminar2.png" width="20" height="20" /></div>';

                document.getElementById('fichero_seleccionado_nuevo_pedido').innerHTML = html;

                document.getElementById('fichero_seleccionado_nuevo_pedido').style.display = "block";
            }
        } else {
            document.getElementById('fichero_seleccionado_nuevo_pedido').style.display = "none";
            document.getElementById('seleccionar_fichero_nuevo_pedido').style.display = "block";
        }
    }



    function borrar_archivo_nuevo_pedido() {
        document.getElementById('fichero_seleccionado_nuevo_pedido').style.display = "none";
        document.getElementById('seleccionar_fichero_nuevo_pedido').style.display = "block";

        document.getElementById('file_nuevo_pedido').value = "";
    }






    function exportar_stock_excel() {

        var get = ''

        for (i = 0; i < etiquetas_filtro.length; i++) {
            if (etiquetas_filtro[i][3] === true) {
                get += etiquetas_filtro[i][0] + ';';
            }
        }

        window.open('excel_stock.php?etiquetas=' + get);
    }
</script>
<?php
if (isset($_GET["edicion"])) {
    $id = $_GET["edicion"];
?>
    <script>
        mostrar_resumen();
        var parametros = {
            "id": "<?= $id ?>"
        };
        $.ajax({
            url: 'salidas_controller.php?funcion=getDatosByIdSalida',
            data: parametros,
            type: 'POST',
            success: function(response) {
                //marcamos el checkbox y cambiamos la pagina al formulario "otro destino"
                $("#nuevo_pedido_otro_destino").click()
                document.getElementById('entrega_mi_oficina').style.display = 'none';
                document.getElementById('entrega_masivo').style.display = 'none';
                document.getElementById('entrega_otro_destino').style.display = 'block';
                for (let index = 0; index < response.data.pedido.productos.length; index++) {
                    const element = response.data.pedido.productos[index];
                    var p = [];
                    p.push("producto");
                    p.push(element.identificador);
                    p.push(element.codigoProducto);
                    p.push(element.nombreProducto);
                    p.push(element.cantidadProducto);
                    p.push(element.cantidadProducto);
                    pedido.push(p);
                }
                for (let index = 0; index < response.data.pedido.packs.length; index++) {
                    const element = response.data.pedido.packs[index];
                    var p = [];
                    p.push("pack");
                    p.push(element.idPack);
                    p.push(element.codigoPack);
                    p.push(element.nombrePack);
                    p.push(element.cantidad);
                    p.push(element.imagenPack);
                    var subP = [];
                    for (let index2 = 0; index2 < response.data.pedido.packs[index].productosPack.length; index2++) {
                        const element = response.data.pedido.packs[index].productosPack[index2];
                        let t = [];
                        t.push(element.identificadorBulto);
                        t.push(element.codigo);
                        t.push(element.nombreProductoPack);
                        t.push(element.cantidadProductoPack);
                        t.push(element.imagen);
                        subP.push(t);
                    }
                    p.push(subP);
                    pedido.push(p);
                }
                dibujar_resumen();
                $("#nuevo_pedido_departamento_nombre").val(response.data.envio.nombreDepartamento);
                //el codigo de departamento, no el id.
                nuevoPedidoDepartamento = response.data.envio.codigoDepartamento;
                $("#nuevo_pedido_buscar_destinatario").val(response.data.envio.destinatario);
                $("#nuevo_pedido_cp_destino").val(response.data.envio.codigoPostal);
                $("#nuevo_pedido_poblacion_destino").val(response.data.envio.poblacion);
                $("#nuevo_pedido_direccion_destino").val(response.data.envio.direccion);
                $("#nuevo_pedido_telefono_destino").val(response.data.envio.telefono);
                $("#nuevo_pedido_movil_destino").val(response.data.envio.movil);
                $("#nuevo_pedido_email_destino").val(response.data.envio.email);
                $("#nuevo_pedido_observaciones").val(response.data.envio.observaciones);
                $("#nuevo_pedido_referencia").val(response.data.envio.referencia);
                var fechaAmericana = response.data.envio.fecha.split(" ")[0];
                var fecha = fechaAmericana.split("-")[2] + "/" + fechaAmericana.split("-")[1] + "/" + fechaAmericana.split("-")[0]
                $("#nueva_salida_fecha").val(fecha);
                //$("#nuevo_pedido_servicio").val(response.data.envio.servicio);
                //para marcar el servicio
                let optionServicios = $('#nuevo_pedido_servicio  option');
                for (let index = 0; index < optionServicios.length; index++) {
                    const element = optionServicios[index];
                    if (element.text == response.data.envio.servicio) {
                        $(element).attr("selected", "selected")
                    }
                }
                if (parseInt(response.data.envio.followUp) == 1) {
                    $("#nueva_salida_followup").attr("checked", true);
                } else {
                    $("#nueva_salida_followup").removeAttr("checked");
                }

                $("#nuevo_pedido_observaciones_pedido").val(response.data.envio.observacionesPedido);
                dibujar_carrito();
                var funcion = "editarPedido(document.getElementById('nuevo_pedido_buscar_destinatario').value, document.getElementById('nuevo_pedido_cp_destino').value, document.getElementById('nuevo_pedido_poblacion_destino').value, document.getElementById('nuevo_pedido_direccion_destino').value, document.getElementById('nuevo_pedido_telefono_destino').value, document.getElementById('nuevo_pedido_movil_destino').value, document.getElementById('nuevo_pedido_email_destino').value, document.getElementById('nuevo_pedido_servicio').value, document.getElementById('nuevo_pedido_observaciones').value, document.getElementById('nuevo_pedido_referencia').value, $('input[name=\"nuevo_pedido_destino\"]:checked').val(), document.getElementById('nueva_salida_fecha').value, document.getElementById('nuevo_pedido_observaciones_pedido').value, document.getElementById('nuevo_pedido_hora_desde').value, document.getElementById('nuevo_pedido_minuto_desde').value, document.getElementById('nuevo_pedido_hora_hasta').value, document.getElementById('nuevo_pedido_minuto_hasta').value, document.getElementById('nuevo_pedido_masivo_observaciones').value, document.getElementById('nueva_salida_followup').checked, '<?= $id ?>')";
                $("#boton_nuevo_pedido_finalizar").attr("onclick", funcion);

                console.log(response);
            },
            dataType: 'JSON'
        });

        function editarPedido(destinatario, codigoPostal, poblacion, direccion, telefono, movil, email, servicio, observaciones, referencia, tipo, fecha, observaciones_pedido, hora_desde, minuto_desde, hora_hasta, minuto_hasta, observaciones_masivo, followup, idPedido) {
            //restauramos la funcionalidad original del boton
            var funcionOriginal = "grabar_pedido(document.getElementById('nuevo_pedido_buscar_destinatario').value, document.getElementById('nuevo_pedido_cp_destino').value, document.getElementById('nuevo_pedido_poblacion_destino').value, document.getElementById('nuevo_pedido_direccion_destino').value, document.getElementById('nuevo_pedido_telefono_destino').value, document.getElementById('nuevo_pedido_movil_destino').value, document.getElementById('nuevo_pedido_email_destino').value, document.getElementById('nuevo_pedido_servicio').value, document.getElementById('nuevo_pedido_observaciones').value, document.getElementById('nuevo_pedido_referencia').value, $('input[name=\"nuevo_pedido_destino\"]:checked').val(), document.getElementById('nueva_salida_fecha').value, document.getElementById('nuevo_pedido_observaciones_pedido').value, document.getElementById('nuevo_pedido_hora_desde').value, document.getElementById('nuevo_pedido_minuto_desde').value, document.getElementById('nuevo_pedido_hora_hasta').value, document.getElementById('nuevo_pedido_minuto_hasta').value, document.getElementById('nuevo_pedido_masivo_observaciones').value, document.getElementById('nueva_salida_followup').checked)";
            $("#boton_nuevo_pedido_finalizar").attr("onclick", funcionOriginal);

            //para los errores.
            var errores = "";

            if (tipo == "otro" && (destinatario.trim().length == 0 || codigoPostal.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0)) {
                errores = "Indique un destinatario, un codigo postal y una direccion de destino\n";
            } else if (departamentoObligatorio == 1 && nuevoPedidoDepartamento == '') {
                errores = errores + "Debe indicar un departamento obligatoriamente.\n";
            } else if (tipo == "masivo" && destinatarios.length == 0) {
                errores = "Para envíos a múltiples destinos debe indicar como mínimo un destino\n";
            } else if (document.getElementById('div_horario_especifico').style.display == 'block') {
                if (hora_desde.trim().length == 0 || minuto_desde.trim().length == 0 || hora_hasta.trim().length == 0 || minuto_hasta.trim().length == 0) {
                    errores = errores + 'Debe indicar un horario para su entrega con horario especifico\n';
                } else {
                    hora_desde = parseInt(hora_desde);
                    minuto_desde = parseInt(minuto_desde);
                    hora_hasta = parseInt(hora_hasta);
                    minuto_hasta = parseInt(minuto_hasta);

                    if (isNaN(hora_desde) || isNaN(minuto_desde) || isNaN(hora_hasta) || isNaN(minuto_hasta) || minuto_desde > 59 || minuto_hasta > 59) {
                        errores = errores + "El horario indicado es incorrecto\n";
                    } else {
                        if ((hora_hasta - hora_desde < 2) || (hora_hasta - hora_desde == 2 && minuto_desde > minuto_hasta)) {
                            errores = errores + "Debe dejar un margen mínimo de 2 horas\n";
                        } else {
                            if ((hora_desde < 9 || hora_hasta > 19) || (hora_hasta == 19 && minuto_hasta > 0)) {
                                errores = errores + "El horario especifico debe estar comprendido entre las 09:00 y las 19:00\n";
                            }
                        }
                    }
                }
            } else {
                hora_desde = '';
                minuto_desde = '';
                hora_hasta = '';
                minuto_hasta = '';
            }


            if (errores == "") {
                $('#cargando').fadeIn(100);



                if (tipo == "masivo") {
                    var parametros = {
                        "servicio": servicio,
                        "observaciones": observaciones_masivo,
                        "referencia": referencia,
                        "fecha": fecha,
                        "pedido": JSON.stringify(pedido),
                        "observaciones_pedido": observaciones_pedido,
                        "hora_desde": hora_desde,
                        "minuto_desde": minuto_desde,
                        "hora_hasta": hora_hasta,
                        "minuto_hasta": minuto_hasta,
                        "departamento": nuevoPedidoDepartamento,
                        "followup": followup,
                        "destinatarios": JSON.stringify(destinatarios)
                    }


                    $.ajax({
                        data: parametros,
                        url: 'nueva_salida_masivo.php',
                        type: 'post',
                        success: function(response) {
                            console.log(response);

                            if (response[0] == true) {
                                if (document.getElementById('file_nueva_salida').value != "") {
                                    document.getElementById('file_nueva_salida_id').value = response[1];

                                    var formData = new FormData(document.getElementById("formulario_nueva_salida"));

                                    $.ajax({
                                        url: "nueva_salida_adjunto.php",
                                        type: "post",
                                        dataType: "html",
                                        data: formData,
                                        cache: false,
                                        contentType: false,
                                        processData: false,
                                        success: function(response) {

                                            document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                                            document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                                            document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                                            document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';


                                            setTimeout(function() {
                                                document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                                document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                                document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                                document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';

                                                cancelar_pedido();

                                                $("#mostrar_stock").html('');
                                                columnaProducto = 1;
                                                cargar_stock(0, 40);
                                                cargar_stock_tabla();


                                            }, 3000);
                                        }
                                    });
                                } else {
                                    document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                                    document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                                    document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                                    document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';


                                    setTimeout(function() {
                                        document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                        document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                        document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                        document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';

                                        cancelar_pedido();

                                        $("#mostrar_stock").html('');
                                        columnaProducto = 1;
                                        cargar_stock(0, 40);
                                        cargar_stock_tabla();


                                    }, 3000);
                                }
                            } else {
                                Swal.fire({
                                    text: response[1]
                                });
                            }

                            $('#cargando').fadeOut(100);


                        },
                        dataType: "json"
                    });
                } else {
                    var parametros = {
                        "destinatario": destinatario,
                        "codigoPostal": codigoPostal,
                        "poblacion": poblacion,
                        "direccion": direccion,
                        "telefono": telefono,
                        "movil": movil,
                        "email": email,
                        "servicio": servicio,
                        "observaciones": observaciones,
                        "referencia": referencia,
                        "tipo": tipo,
                        "fecha": fecha,
                        "pedido": JSON.stringify(pedido),
                        "observaciones_pedido": observaciones_pedido,
                        "hora_desde": hora_desde,
                        "minuto_desde": minuto_desde,
                        "hora_hasta": hora_hasta,
                        "minuto_hasta": minuto_hasta,
                        "departamento": nuevoPedidoDepartamento,
                        "followup": followup,
                        "idPedido": idPedido
                    }

                    $.ajax({
                        data: parametros,
                        url: 'editar_nueva_salida.php',
                        type: 'post',
                        success: function(response) {


                            if (response[0] == true) {
                                document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'none';
                                document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'none';
                                document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'none';
                                document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'block';


                                setTimeout(function() {
                                    document.getElementById('nuevo_pedido_mensaje_grabado').style.display = 'none';
                                    document.getElementById('boton_nuevo_pedido_finalizar').style.display = 'block';
                                    document.getElementById('boton_nuevo_pedido_cancelar').style.display = 'block';
                                    document.getElementById('boton_nuevo_pedido_mas_articulos').style.display = 'block';

                                    cancelar_pedido();

                                    $("#mostrar_stock").html('');
                                    columnaProducto = 1;
                                    cargar_stock(0, 40);
                                    cargar_stock_tabla();

                                }, 3000);
                            } else {
                                Swal.fire({
                                    text: response[1]
                                });
                            }
                            $('#cargando').fadeOut(100);
                        },
                        dataType: "json"
                    });
                }
            } else {
                Swal.fire({
                    text: errores
                });
            }
        }
    </script>
<?php
}

?>