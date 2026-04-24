<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}


$id = $_POST["id"];
$etiquetas = json_decode($_POST["etiquetas"], true);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <script>
            var borrarImagenProducto = false;
            var borrarAdjuntoProducto = false;
            var identificadorBulto = '<?php echo $id; ?>';




            function editar_producto(codigo, nombre, descripcion, stockMinimo, stockMaximo) {
                console.log(identificadorBulto);
                if (codigo.trim().length == 0 || nombre.trim().length == 0)
                {
                    Swal.fire({
  text: "Indique un código y un nombre para el producto que desea editar"});
                }
                else
                {
                    var parametros = {"id": identificadorBulto, "codigo": codigo, "nombre": nombre, "descripcion": descripcion, "stockMinimo": stockMinimo, "stockMaximo": stockMaximo, "borrarImagen": borrarImagenProducto, "borrarAdjunto": borrarAdjuntoProducto, "etiquetas": JSON.stringify(editarProductoEtiqueta)};

                    $.ajax({
                        data: parametros,
                        url: 'editar_producto.php',
                        type: 'post',
                        success: function (response) {

                            var formulario = new FormData(document.getElementById("formulario_editar_imagen_producto"));

                            $.ajax({
                                url: "editar_producto_imagen.php?id=" + identificadorBulto,
                                type: "post",
                                dataType: "html",
                                data: formulario,
                                cache: false,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    $('#ventana_editar_producto').fadeOut(300);
                                    $('#sombra').delay(300);
                                    $('#sombra').fadeOut(100);
                                    cargar_stock_busqueda();
                                    cargar_stock_tabla();
                                }
                            });
                        }
                    });
                }
            }





            /**********************************************************
             *						IMAGEN
             **********************************************************/

            function archivo_producto(evt) {
                var files = evt.target.files;

                if (files.length == 1)
                {
                    //Solo admitimos imágenes.
                    if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg'))
                    {
                        if (files[0].size > 2000000)
                        {
                            Swal.fire({
  text: "La imagen debe ocupar menos de 2Mb"});
                            borrar_imagen_producto();
                        }
                        else
                        {
                            var reader = new FileReader();

                            reader.onload = (function (theFile) {
                                return function (e) {
                                    document.getElementById("previsualizacion_imagen_producto").style.backgroundImage = "url('" + e.target.result + "')";
                                    document.getElementById("previsualizacion_imagen_producto").innerHTML = "";

                                    document.getElementById("boton_borrar_imagen_producto").style.display = "block";
                                };
                            })(files[0]);

                            reader.readAsDataURL(files[0]);

                        }
                    }
                    else
                    {
                        Swal.fire({
  text: "Solo puede seleccionar imágenes .png y .jpg"});
                        borrar_imagen_producto();
                    }
                }
                else
                {
                    borrar_imagen_producto();
                }
            }


            function borrar_imagen_producto() {
                document.getElementById('file_imagen_producto').value = "";
                document.getElementById("previsualizacion_imagen_producto").innerHTML = '<div style="float:left; width:100%; text-align:center; margin-top:85px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div><div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>';
                document.getElementById("boton_borrar_imagen_producto").style.display = "none";
                document.getElementById("previsualizacion_imagen_producto").style.backgroundImage = "";
                borrarImagenProducto = true;
            }




            /**********************************************************
             *						ADJUNTO
             **********************************************************/

            function adjunto_producto(evt) {
                var files = evt.target.files;

                if (files.length == 1)
                {
                    if (files[0].size > 5000000)
                    {
                        Swal.fire({
  text: "El fichero adjunto debe ocupar menos de 5Mb"});
                        borrar_adjunto_producto();
                    }
                    else
                    {
                        document.getElementById("editar_producto_anadir_adjunto").style.display = "none";
                        document.getElementById("editar_producto_borrar_adjunto").style.display = "block";
                    }
                }
                else
                {
                    borrar_adjunto_producto();
                }
            }


            function borrar_adjunto_producto() {
                document.getElementById('file_adjunto_producto').value = "";
                document.getElementById("editar_producto_borrar_adjunto").style.display = "none";
                document.getElementById("editar_producto_anadir_adjunto").style.display = "block";
                borrarAdjuntoProducto = true;
            }




            function abrir_bloquear_producto() {
                $('#sombra2').fadeIn(100);
                $('#ventana_bloquear_producto').delay(100);
                $('#ventana_bloquear_producto').fadeIn(300);
            }



            function bloquear_producto(motivo, desde, hasta, unidades) {
                if (motivo.trim().length == 0 || unidades.trim().length == 0 || unidades == 0)
                {
                    Swal.fire({
  text: "Debe indicar un motivo y cuantas unidades para poder bloquar el producto seleccionado"});
                }
                else
                {
                    var parametros = {"id": identificadorBulto, "motivo": motivo, "desde": desde, "hasta": hasta, "unidades": unidades};

                    $.ajax({
                        data: parametros,
                        url: 'bloquear_producto.php',
                        type: 'post',
                        success: function (response) {

                            abrir_editar_producto(identificadorBulto);

                            $("#mostrar_stock").html('');
                            columnaProducto = 1;
                            cargar_stock(0, 40);
                            cargar_stock_tabla();

                            document.getElementById('bloquear_producto_motivo').value = "";

                            $('#ventana_bloquear_producto').fadeOut(300);
                            $('#sombra2').delay(300);
                            $('#sombra2').fadeOut(100);

                        }
                    });
                }
            }



            function desbloquear_producto() {
                var parametros = {"id": identificadorBulto};

                $.ajax({
                    data: parametros,
                    url: 'desbloquear_producto.php',
                    type: 'post',
                    success: function (response) {

                        abrir_editar_producto(identificadorBulto);


                        $("#mostrar_stock").html('');
                        columnaProducto = 1;
                        cargar_stock(0, 40);
                        cargar_stock_tabla();


                        $('#ventana_desbloquear_producto').fadeOut(300);
                        $('#sombra2').delay(300);
                        $('#sombra2').fadeOut(100);

                    }
                });
            }






            function abrir_desbloquear_producto() {
                $('#sombra2').fadeIn(100);


                var parametros = {"id": identificadorBulto};

                $.ajax({
                    data: parametros,
                    url: 'cargar_producto2.php',
                    type: 'post',
                    success: function (response) {


                        document.getElementById('desbloquear_producto_fechas').innerHTML = 'Bloqueadas ' + response[14] + ' unidades del ' + response[12] + ' al ' + response[13];
                        document.getElementById('desbloquear_producto_motivo').value = response[11];

                        $('#ventana_desbloquear_producto').delay(100);
                        $('#ventana_desbloquear_producto').fadeIn(300);
                    }, dataType: "json"
                });

            }




            function cargar_notas() {

                var parametros = {"id": identificadorBulto}

                $.ajax({
                    data: parametros,
                    url: 'cargar_notas_producto.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_notas").html(response);

                        scroll_datos_edicion(-100);
                    }
                });
            }



            function scroll_datos_edicion(margen) {

                if (margen == -100)
                    document.getElementById('boton_borrar_imagen_producto').style.display = 'none';
                else
                    document.getElementById('boton_borrar_imagen_producto').style.display = 'block';


                $("#div_datos_edicion").animate({
                    marginLeft: margen + "%"
                }, 500);

            }



            function abrir_nueva_nota() {
                $('#sombra2').fadeIn(100);
                $('#ventana_nueva_nota').delay(100);
                $('#ventana_nueva_nota').fadeIn(300);
            }



            function nueva_nota(nota) {
                if (nota.trim().length == 0)
                {
                    Swal.fire({
  text: "Debe indicar una nota"});
                }
                else
                {
                    var parametros = {"id": identificadorBulto, "nota": nota}

                    $.ajax({
                        data: parametros,
                        url: 'nueva_nota.php',
                        type: 'post',
                        success: function (response) {
                            cargar_notas();

                            $('#ventana_nueva_nota').fadeOut(300);
                            $('#sombra2').delay(300);
                            $('#sombra2').fadeOut(100);

                            document.getElementById('nueva_nota').value = '';
                        }
                    });
                }
            }
        </script>









        <?php
        $consulta = "SELECT lm.identificadorBulto, lm.codigo, lm.nombre, lm.minimoStock, lm.maximoStock, lm.imagen, lm.descripcion, lm.adjunto, lm.bloqueado, lm.motivoBloqueo, DATE_FORMAT(lm.fechaBloqueo, '%d-%m-%Y'), DATE_FORMAT(lm.fechaDesbloqueo, '%d-%m-%Y'), lm.unidadesBloqueo FROM logisticamateriales lm WHERE lm.identificadorBulto='$id'";

        $result = mysqli_query($link, $consulta);

        if ($pos = mysqli_fetch_array($result))
        {
            ?>  
            <div style="float:left; width:100%; overflow:hidden;">

                <div class="ventana_titulo" style="float: left; width: 100%;margin-bottom: 0px;"><?php echo $pos[2]; ?></div>
                <div class="subrayado_titulo"></div>

                <div id="div_datos_edicion" style="float:left; width:200%">
                    <div style="float:left; width:50%;">
                        <div style="float:left; width:100%;">
                            <div style="float:left; width:458px;"> 

                                <input class="input" type="text" name="editar_producto_nombre" id="editar_producto_nombre" placeholder="Nombre" value="<?php echo $pos[2]; ?>" style="width:437px; float:left;" onkeyup="if (event.keyCode == 13) {
                                            document.getElementById('editar_producto_codigo').focus();
                                        }"/>

                                <input class="input" type="text" name="editar_producto_codigo" id="editar_producto_codigo" placeholder="Código" value="<?php echo $pos[1]; ?>" style="width:90px; float:left; margin-top:20px;" onkeyup="if (event.keyCode == 13) {
                                            document.getElementById('editar_producto_descripcion').focus();
                                        }"/>





                                <div style="float:left; font-family:'negrita', 'negritaIE';margin-top: 28px; font-size:12px; margin-left: 15px">Stock MIN</div>

                                <input class="input solo_numeros" type="number" name="editar_producto_stock_minimo" id="editar_producto_stock_minimo" min="0" style="width:60px; margin-top: 20px; float:left; margin-left:10px;" value="<?php echo $pos[3]; ?>"/>







                                <div style="float:left; font-family:'negrita', 'negritaIE';margin-top: 28px; margin-left:15px; font-size:12px;">Stock MAX</div>

                                <input class="input solo_numeros" type="number" name="editar_producto_stock_maximo" id="editar_producto_stock_maximo" min="0" style="width:60px; margin-top: 20px; float:right; margin-left:10px;" value="<?php echo $pos[4]; ?>"/>





                                <textarea class="input" name="editar_producto_descripcion" id="editar_producto_descripcion" style="width:436px; height:119px; margin-top:20px;" placeholder="Descripción"><?php echo $pos[6]; ?></textarea> 


                                
                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:20px;">Info. complemetaria</div>


                                <input class="input_nuevo" type="text" name="editar_producto_etiquetas" id="editar_producto_etiquetas" placeholder="Tags" style="width:436px; float:left; margin-top:20px" onkeyup="if (event.keyCode == 13) {
                                            nueva_etiqueta(this.value, 'listado_editar_producto_etiqueta')
                                        } else {
                                            buscar_etiqueta(this.value, 'listado_editar_producto_etiqueta')
                                        }"/>

                                <div id="listado_editar_producto_etiqueta" class="listado_busquedas" style="float:left; width: 456px; margin-top: 86px; max-height: 160px; overflow: auto;"></div>

                                <div id="editar_producto_etiquetas_listado" style="float:left; width: 458px; height:125px; overflow:auto; margin-top:10px;"></div>              

                            </div>





                            <?php
                            if (!empty($pos[5]))
                            {
                                ?><div id="boton_borrar_imagen_producto" style="float: right; cursor: pointer; margin-left: 690px; margin-top: 10px; position: absolute;" onclick="borrar_imagen_producto();" onMouseMove="mostrar_title('Eliminar imagen', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/eliminar2.png" width="20" height="20" /></div><?php
                            }
                            ?>



                            <div style="float:left; width:240px; margin-left:20px;">

                                <div id="previsualizacion_imagen_producto" onclick="$('#file_imagen_producto').click();" style="background:#FFF; float:left; width:240px; height:240px; background-repeat: no-repeat; background-size: contain; background-position: 50%; cursor:pointer; <?php if (!empty($pos[5]))
                        { ?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos[5]; ?>); <?php } ?>">    

    <?php
    if (empty($pos[5]))
    {
        ?>

                                        <div style="float:left; width:100%; text-align:center; margin-top:85px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>

                                        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>    

                                        <?php
                                    }
                                    ?>

                                </div>  




                                <div id="editar_producto_historial" class="boton_redondeado" style="float:left; margin-top:20px; width:180px;margin-left: 30px;" onclick="window.open('historial_producto.php?id=<?php echo $id; ?>')">Historial producto</div>


                                <div id="editar_producto_anadir_adjunto" class="boton_redondeado" style="float:left; margin-top:10px; width:180px;margin-left: 30px; <?php if (!empty($pos[7]))
                                { ?> display:none; <?php } ?>" onclick="$('#file_adjunto_producto').click();">Adjuntar documento</div>


                                <div id="editar_producto_borrar_adjunto" class="boton_redondeado" style="float:left; margin-top:10px; width:180px;margin-left: 30px; <?php if (empty($pos[7]))
                                { ?> display:none; <?php } ?>" onclick="borrar_adjunto_producto();">Borrar adjunto</div>                                    


                                <div id="editar_producto_bloquear" class="boton_redondeado" style="float:left; margin-top:10px; width:180px;margin-left: 30px; <?php if ($pos[8] == "1" || ($pos[8] == "0" && !empty($pos[10]) && !empty($pos[11])))
                                { ?> display:none; <?php } ?>" onclick="abrir_bloquear_producto();">Bloquear producto</div>                                    


                                <div id="editar_producto_desbloquear" class="boton_redondeado" style="float:left; margin-top:10px; width:180px;margin-left: 30px; <?php if ($pos[8] == "0" && empty($pos[10]) && empty($pos[11]))
                                { ?> display:none; <?php } ?>" onmousemove="mostrar_title('<?php echo "Bloqueadas ".$pos[12]." unidades del " . $pos[10] . " al " . $pos[11] . "<br/>" . $pos[9]; ?>', event.pageY, event.pageX)" onmouseout="ocultar_title();" onclick="abrir_desbloquear_producto();">Desbloquear producto</div>                                    


                                <div id="editar_producto_notas" class="boton_redondeado" style="float:left; margin-top:10px; width:180px;margin-left: 30px;" onclick="cargar_notas();">Asignar notas al artículo</div>                                                           


                                <div id="editar_producto_nuevo_permiso" class="boton_redondeado" style="float:left; margin-top:10px; width:180px;margin-left: 30px;" onclick="abrir_nuevo_permiso('<?php echo $id; ?>');">Asignar permisos</div>                                                           

                            </div>
                        </div>





                        <div style="float:left; width:50%; font-family:'negrita', 'negritaIE';">Permisos</div>                                                                                       



    <?php
    $num = 1;



    $consulta2 = "SELECT limite, tipo FROM logisticamaterialespermisos WHERE identificadorBulto='$id' GROUP BY identificadorBulto, limite, tipo";

    $result2 = mysqli_query($link, $consulta2);

    while ($pos2 = mysqli_fetch_array($result2))
    {
        ?>

                            <div style="float:left; width:100%; background:#1AC1F0; color:#FFF; margin-top:10px;">

                                <div style="float:left; margin-top:10px; margin-left:10px; font-family:'negrita', 'negritaIE'">Limite usuario <?php echo $num; ?></div>

                                <div style="float:left; margin-top:10px; margin-left:30px; margin-bottom: 10px;"><?php echo $pos2[0]; ?> unidades - <?php echo $pos2[1]; ?></div>



                                <div style="float:right; margin-left:10px; margin-top:8px; cursor:pointer; margin-right:10px;" onclick="borrar_permiso('<?php echo $pos2[0]; ?>', '<?php echo $pos2[1]; ?>', '<?php echo $pos[0]; ?>')"><img src="img/eliminar.png" width="20" height="20" /></div>

                                <div style="float:right; margin-top:8px; cursor:pointer" onclick="abrir_editar_permiso('<?php echo $pos2[0]; ?>', '<?php echo $pos2[1]; ?>', '<?php echo $pos[0]; ?>')"><img src="img/editar.png" width="19" height="19" /></div>



                                

                                

                            </div>

        <?php
        $num = $num + 1;
    }









    $consulta2 = "SELECT limite, tipo FROM logisticamaterialespermisosgrupo WHERE identificadorBulto='$id' GROUP BY identificadorBulto, limite, tipo";

    $result2 = mysqli_query($link, $consulta2);

    while ($pos2 = mysqli_fetch_array($result2))
    {
        ?>

                            <div style="float:left; width:100%; background:#1AC1F0; color:#FFF; margin-top:10px;">

                                <div style="float:left; width:550px; margin-top:10px; margin-left:10px; font-family:'negrita', 'negritaIE'">Limite grupo <?php echo $num; ?></div>





                                <div style="float:right; margin-left:10px; margin-top:10px; cursor:pointer; margin-right:10px;" onclick="borrar_permiso_grupo('<?php echo $pos2[0]; ?>', '<?php echo $pos2[1]; ?>', '<?php echo $pos[0]; ?>')"><img src="img/eliminar.png" width="20" height="20" /></div>

                                <div style="float:right; margin-top:10px; cursor:pointer" onclick="abrir_editar_permiso_grupo('<?php echo $pos2[0]; ?>', '<?php echo $pos2[1]; ?>', '<?php echo $pos[0]; ?>')"><img src="img/editar.png" width="19" height="19" /></div>



                                <div style="float:left; margin-top:10px; margin-left:10px;"><?php echo $pos2[0]; ?> unidades</div>

                                <div style="float:left; margin-top:10px; margin-left:20px; margin-bottom:10px;"><?php echo $pos2[1]; ?></div>

                            </div>

        <?php
        $num = $num + 1;
    }
    ?>



                        <div style="float:left; width:100%; margin-top:20px;">

                            <button class="boton" style="float:right; margin-left:20px;" onclick="$('#ventana_editar_producto').fadeOut(300);
                                    $('#sombra').delay(300);
                                    $('#sombra').fadeOut(100);">Cancelar</button>

                            <button class="boton" style="float:right; margin-left:20px;" onclick="editar_producto(document.getElementById('editar_producto_codigo').value, document.getElementById('editar_producto_nombre').value, getElementById('editar_producto_descripcion').value, document.getElementById('editar_producto_stock_minimo').value, document.getElementById('editar_producto_stock_maximo').value);">Aceptar</button>

                        </div>
                    </div>




                    <div style="float:left; width:50%;">
                        <div style="float:left; cursor:pointer; margin-bottom:20px;" onclick="scroll_datos_edicion(0);">
                            <div style="float:left;"><img src="img/flecha7.png" width="20" height="16"></div>
                            <div style="float:left; margin-left:10px; text-decoration: underline; color: #1ac1f0;">Datos producto</div>   
                        </div>

                        <!--
                        <div style="float:left; width:100%; margin-top:20px;">Añade una nueva nota</div>                
                        <textarea class="input" name="nueva_nota" id="nueva_nota" style="width:625px; height:50px; margin-top:20px;" placeholder="Nota"></textarea>                
                        <button class="boton" style="float:right; margin-top: 20px;" onclick="nueva_nota(document.getElementById('nueva_nota').value);">Guardar</button>-->

                        <button class="boton" style="float:right; margin-right:1px;" onclick="abrir_nueva_nota();">Nueva nota</button>

                        <div id="mostrar_notas" style="float:left; width:100%; height:425px;"></div>
                    </div>

                </div>        
            </div>

    <?php
}



$consulta2 = "SELECT ce.idEtiqueta FROM logisticamaterialesetiquetas lme JOIN clientesetiquetas ce ON ce.idEtiqueta=lme.idEtiqueta WHERE lme.identificadorBulto='$id'";

$result2 = mysqli_query($link, $consulta2);

while ($pos2 = mysqli_fetch_array($result2))
{

    for ($i = 0; $i < count($etiquetas); $i++)
    {

        if ($etiquetas[$i][0] == $pos2[0])
        {
            ?>

                    <script>

                        seleccionar_etiqueta(<?php echo $i; ?>, 'listado_editar_producto_etiqueta');

                    </script>

                    <?php
                }
            }
        }
        ?>







        <form enctype="multipart/form-data" id="formulario_editar_imagen_producto" style="display:none;" method="post">

            <input type="file" id="file_imagen_producto" name="file_imagen_producto" nombre=""/>

            <input type="file" id="file_adjunto_producto" name="file_adjunto_producto" nombre=""/>

        </form>



        <script>

            document.getElementById('file_imagen_producto').addEventListener('change', archivo_producto, false);

            document.getElementById('file_adjunto_producto').addEventListener('change', adjunto_producto, false);

        </script>