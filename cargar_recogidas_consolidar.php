<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
?>

<script>

    var tipoPlantilla = "<?php echo $_SESSION['tipoPlantillaRecogida']; ?>";

    function borrar_recogida_consolidar(recogida) {


        if (confirm("¿Seguro que desea eliminar la recogida " + recogida + "?")) {
            $('#cargando').fadeIn(100);

            var parametros = {"recogida": recogida};

            $.ajax({
                data: parametros,
                url: 'borrar_recogida_consolidar.php',
                type: 'post',
                success: function (response) {
                    cargar_recogidas_consolidar();
                    $('#cargando').fadeOut(100);
                }
            });
        }
    }


    function abrir_consolidar_recogida(recogida) {
        var parametros = {"recogida": recogida};

        $.ajax({
            data: parametros,
            url: 'cargar_recogida_consolidar.php',
            type: 'post',
            success: function (response) {
                $("#datos_consolidar_recogida").html(response);

                $('body').animate({scrollTop: 0}, 300);

                $('#sombra').fadeIn(100);
                $('#ventana_consolidar_recogida').delay(100);
                $('#ventana_consolidar_recogida').fadeIn(300);
            }
        });
    }


    function archivo_importacion(evt) {
        var files = evt.target.files;

        if (files.length == 1) {
            var extension = files[0]['name'].split(".");

            var error = "";

            if (tipoPlantilla == "")
                error = "No se ha detectado ninguna plantilla de importación de recogidas";
            else if (tipoPlantilla == "Excel" && (extension[extension.length - 1].toUpperCase() != 'XLS' && extension[extension.length - 1].toUpperCase() != 'XLSX'))
                error = "Su tipo de plantilla solo acepta ficheros excel [.xls, .xlsx]";
            else if (tipoPlantilla == "Texto" && extension[extension.length - 1].toUpperCase() != 'TXT')
                error = "Su tipo de plantilla solo acepta ficheros de texto [.txt]";
            else if (tipoPlantilla == "CSV" && extension[extension.length - 1].toUpperCase() != 'CSV')
                error = "Su tipo de plantilla solo acepta ficheros csv [.csv]";


            if (files[0].size > 5000000) {
                error = "El fichero que intenta importar no puede ocupar más de 5 Mb.";
            }


            if (error == "") {
                if (tipoPlantilla == "Excel")
                    document.getElementById('tipo_fichero_importar_recogida').innerHTML = '<img src="img/excel.png" width="66" height="80" />';
                else if (tipoPlantilla == "Texto")
                    document.getElementById('tipo_fichero_importar_recogida').innerHTML = '<img src="img/texto.png" width="66" height="80" />';


                document.getElementById('nombre_fichero_importar_recogida').innerHTML = files[0]['name'];
                ;
                document.getElementById('seleccionado_fichero_importar_recogida').style.display = "block";
                document.getElementById('seleccionar_fichero_importar_recogida').style.display = "none";
                document.getElementById('boton_importar_fichero').style.display = "block";
            } else {
                Swal.fire({
                    text: error});
                document.getElementById('seleccionado_fichero_importar_recogida').style.display = "none";
                document.getElementById('seleccionar_fichero_importar_recogida').style.display = "block";
                document.getElementById('boton_importar_fichero').style.display = "none";
            }
        } else {
            document.getElementById('seleccionado_fichero_importar_recogida').style.display = "none";
            document.getElementById('seleccionar_fichero_importar_recogida').style.display = "block";
            document.getElementById('boton_importar_fichero').style.display = "none";
        }
    }



    function subir_fichero_recogida() {
        $('#cargando').fadeIn(100);

        var formData = new FormData(document.getElementById("formulario_importar_recogidas"));

        $.ajax({
            url: "subir_fichero_recogidas.php",
            type: "post",
            dataType: "html",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response[0] == true) {
                    importar_recogidas();
                    document.getElementById('importar_recogida_fichero').value = '';
                } else {
                    Swal.fire({
                        text: "No se ha podido subir el fichero correctamente al servidor."});
                    $('#cargando').fadeOut(100);
                }
            }, dataType: "json"
        })
    }


    function importar_recogidas() {
        $.ajax({
            url: 'importar_recogidas.php',
            success: function (response) {
                if (response[0] == response[1]) {
                    var html = "";

                    html = html + '<div style="float:left; width: 100%; background:#b4d143; color:#FFF;">';
                    html = html + '<div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>';
                    html = html + '<div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">' + response[0] + ' recogidas procesadas correctamente</div>';
                    html = html + '</div>';

                    $("#mostrar_recogidas_consolidar").html(html);

                    setTimeout(function () {
                        cargar_recogidas_consolidar(); }, 3000);
                } else {
                    cargar_recogidas_consolidar();
                }


                cargar_recogidas();

                $('#cargando').fadeOut(100);

            }, dataType: "json"
        });
    }
</script>


<!-- CONSOLIDAR RECOGIDA -->
<div class="ventana" id="ventana_consolidar_recogida" style="width:535px; margin-left:-270px; margin-top:-390px; padding:15px; position: absolute;">
    <div style="float:left; width:100%"><div class="ventana_titulo">Solucionar error en recogida</div><div class="ventana_close" onclick="$('#ventana_consolidar_recogida').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

    <div style="float:left">La recogida contiene información incorrecta o incompleta, por favor rellena los campos marcados en rojo con la información correcta para poder procesarlos.</div>

    <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>

    <div id="datos_consolidar_recogida" style="float:left; width:100%"></div>
</div>

<?php
$idCliente = $_SESSION["idCliente"];
$fechaActual = date("Y/m/d");
$existe = false;


$consulta2 = "SELECT COUNT(*) FROM recogidaserror WHERE idCliente='" . $idCliente . "' AND fechaRegistro>='$fechaActual 00:00:00'";
$resultDir2 = mysqli_query($link, $consulta2);
if ($pos2 = mysqli_fetch_row($resultDir2)) {
    if ($pos2[0] > 0) {
        $existe = true;
        ?>
        <div style="float:left; width:100%; background:#ea7777; color:#FFF;">
            <div style="float:left; margin-left:16px; margin-top:14px"><img src="img/alerta.png" width="20" height="20" /></div>
            <div style="float:left; width:85%; margin-top: 15px; margin-left:10px; margin-bottom:14px;">Se encontraron <?php echo $pos2[0]; ?> errores en la importación de recogidas</div>
        </div>

        <div style="float:left; width:100%; margin-top:28px; font-family:'negrita', 'negritaIE'"><div style="float:left">Errores</div></div>
        <div style="float:left; width:100%; height:343px; overflow:auto;">
        <?php
        $consulta = "SELECT idRecogida FROM recogidaserror WHERE idCliente='" . $idCliente . "' AND fechaRegistro>='$fechaActual 00:00:00'";
        $resultDir = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_row($resultDir)) {
            ?>
                <div style="float:left; width:100%; margin-top:10px; height:40px; background:#f0f0f1;">
                    <div style="float:left; margin-top:10px; margin-left:18px;">Recogida <?php echo $pos[0]; ?></div>


                    <div onmousemove="mostrar_title('Eliminar', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right; cursor:pointer; margin-left: 10px; margin-right:10px; margin-top: 10px;" onclick="borrar_recogida_consolidar('<?php echo $pos[0]; ?>');"><img src="img/eliminar2.png" width="20" height="20" /></div>
                    <div onmousemove="mostrar_title('Solucionar errores', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right; cursor:pointer; margin-top: 10px;" onclick="abrir_consolidar_recogida('<?php echo $pos[0]; ?>');"><img src="img/consolidar.png" width="19" height="19" /></div>
                </div>
            <?php
        }
        ?>
        </div>
            <?php
        }
    }

    if ($existe == false) {
        ?>
    <div id="seleccionar_fichero_importar_recogida" style="width:calc(100% - 4px); height: 450px; border: 2px dashed #c8c9cb; float:left; cursor:pointer;" onclick="$('#importar_recogida_fichero').click();">
        <div style="float:left; width:100%; text-align:center; margin-top:120px;"><img src="img/nuevo_fichero.png" width="62" height="76" /></div>
        <div style="float:left; width:100%; text-align:center; font-family:'negrita', 'negritaIE'; margin-top:17px;">Añadir lista de recogidas</div>
        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Puedes automatizar tus recogidas importando</div>
        <div style="float:left; width:100%; text-align:center; margin-top:5px;">archivos .xls, .xlsx y .txt</div>
    </div>

    <div id="seleccionado_fichero_importar_recogida" style="width:100%; height: 232px; padding-top:10px; margin-bottom: 170px; float:left; text-align: center; background:#f0f0f1; display:none;">
        <div onmousemove="mostrar_title('Eliminar', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right; cursor:pointer; margin-right:10px;" onclick="document.getElementById('importar_recogida_fichero').value = ''; document.getElementById('seleccionado_fichero_importar_recogida').style.display = 'none'; document.getElementById('seleccionar_fichero_importar_recogida').style.display = 'block'; document.getElementById('boton_importar_fichero').style.display = 'none'"><img src="img/eliminar2.png" width="20" height="20" /></div>
        <div id="tipo_fichero_importar_recogida" style="float:left; width: 100%; text-align: center; margin-top:20px"></div>
        <div id="nombre_fichero_importar_recogida" style="float:left; width: 100%; text-align: center; margin-top:20px"></div>
    </div>

    <form enctype="multipart/form-data" id="formulario_importar_recogidas" method="post">
        <input type="file" name="importar_recogida_fichero" id="importar_recogida_fichero" style="display:none;"/>
    </form>

    <button id="boton_importar_fichero" class="boton" style="float:right; display:none;" onclick="subir_fichero_recogida();">Procesar</button>   

    <script>
        document.getElementById('importar_recogida_fichero').addEventListener('change', archivo_importacion, false);
    </script>
    <?php
}
?>