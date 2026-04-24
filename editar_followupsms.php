<?php
include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");

$idFollowUp = $_GET["idFollowUp"];
$idCliente = $_SESSION["idCliente"];


$consulta = "SELECT idEstado, nombre, remitente, fechaDesde, fechaHasta, texto FROM followupsms WHERE idCliente='" . $_SESSION["idCliente"] . "' AND idFollowUp='$idFollowUp'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
    $idEstado = $pos[0];
    $nombre = $pos[1];
    $remitente = $pos[2];
    $fechaDesde = $pos[3];
    $fechaHasta = $pos[4];
    $texto = $pos[5];


    if (empty($fechaDesde))
    {
        $nuevoFollowUpDesdeDia = 0;
        $nuevoFollowUpDesdeMes = 0;
        $nuevoFollowUpDesdeAno = 0;
    } else
    {
        $nuevoFollowUpDesdeDia = substr($fechaDesde, 8, 2);
        $nuevoFollowUpDesdeMes = substr($fechaDesde, 5, 2);
        $nuevoFollowUpDesdeAno = substr($fechaDesde, 0, 4);
    }


    if (empty($fechaHasta))
    {
        $nuevoFollowUpHastaDia = 0;
        $nuevoFollowUpHastaMes = 0;
        $nuevoFollowUpHastaAno = 0;
    } else
    {
        $nuevoFollowUpHastaDia = substr($fechaHasta, 8, 2);
        $nuevoFollowUpHastaMes = substr($fechaHasta, 5, 2);
        $nuevoFollowUpHastaAno = substr($fechaHasta, 0, 4);
    };
} else
{
    ?>
    <script>
        window.location.href = 'followup.php';
    </script>
    <?php
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <!-- AC-22/AC-30 -->
        <script src="js/customSelect.js"></script>
        <script type="text/javascript" src="js/daterangepicker_followup.js"></script>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Nuevo follow-up</title>
        <style>


            #nuevo_follow_up_paso_1{
                width:1151px;
            }

          

            #mapa_peninsula{
                width: 100%;                
            }



            #div_destino_nacional{
                float:left;
                width:500px;
                margin-left: 20px;
                margin-bottom: 30px;
            }


            #div_destino_internacional{
                float:left;
                width:390px;
                margin-left: 20px;
                margin-bottom: 30px;
            }



            #listado_nuevo_followup_departamento{
                width: 754px;
            }

            #listado_nuevo_followup_etiqueta{
                width: 754px;
            }

            #listado_nuevo_followup_etiqueta_envio{
                width: 754px;
            }

            @media screen and (max-width: 1615px){	
                #div_nuevo_followup{
                    width:1151px;
                }

                #nuevo_follow_up_paso_1{
                    width:100%;
                }

                #nuevo_follow_up_paso_1_img{
                    display:none;
                }

               
                #div_destino_internacional{
                    margin-left: 0px;

                }

                #listado_nuevo_followup_departamento{
                    width: 557px;
                }


                #listado_nuevo_followup_etiqueta{
                    width: 557px;
                }

                #listado_nuevo_followup_etiqueta_envio{
                    width: 557px;
                }
            }


            @media screen and (max-width: 1210px){	
                #div_nuevo_followup{
                    width:754px;
                }

               
                .subrayado_menu_followup{
                    display:none;
                }

                             
                #div_destino_nacional{
                    margin-left: 0px;
                }


                #listado_nuevo_followup_departamento{
                    width: 361px;
                }


                #listado_nuevo_followup_etiqueta{
                    width: 361px;
                }

                #listado_nuevo_followup_etiqueta_envio{
                    width: 361px;
                }
            }
            /* AC-24/AC-30 */
            .nuevo_followup_tienda_ecommerce-b{
                width: 300px;
            }
            .nuevo_followup_tienda_ecommerce-a{
                color: white;
                background: #1ac1f0;
            }

            .nuevo_followup_tienda_ecommerce-select-box{
                margin-top : 20px;
                border: 1px solid #c8c9cb;
                color: #636365;
                font-size: 14px;
            }
            .nuevo_followup_tienda_ecommerce-select-box li{
                font-size: 14px;
                margin-top: 5px;
            }

            .daterangepicker{
                /*left:350px !important;*/
                position: relative !important;
                left: 0 !important;
                top: 10px !important;
                width: 565px; 
                max-width: 100%;
            } 
        </style>
        <script>
            
            var idFollowUp = "<?php echo $idFollowUp; ?>";

            var paises = new Array();
            var nuevoFollowUpPaises = new Array();          

            var nuevoFollowUpDesdeDia = <?php echo $nuevoFollowUpDesdeDia ?>;
            var nuevoFollowUpDesdeMes = <?php echo $nuevoFollowUpDesdeMes ?>;
            var nuevoFollowUpDesdeAno = <?php echo $nuevoFollowUpDesdeAno ?>;

            var nuevoFollowUpHastaDia = <?php echo $nuevoFollowUpHastaDia ?>;
            var nuevoFollowUpHastaMes = <?php echo $nuevoFollowUpHastaMes ?>;
            var nuevoFollowUpHastaAno = <?php echo $nuevoFollowUpHastaAno ?>;

            var estado = <?php echo $idEstado; ?>;


            var nuevoFollowUpEtiquetasEnvio = new Array();
            var nuevoFollowUpEtiquetas = new Array();
            var provincias = new Array();



            var nuevoFollowUpReferencias = new Array();
            var nuevoFollowUpDepartamentos = new Array();
            var nuevoFollowUpServicios = new Array();
            //AC-24/AC-30
            var nuevoFollowUpTiendas = [];


            var departamentos = <?php echo json_encode($_SESSION['departamentos']); ?>;



            var servicios = <?php echo json_encode($_SESSION['servicios']); ?>;
            //AC-24/AC-30
            var tiendas;
            var ser = new Array();
            ser.push("3300");
            ser.push("EUROSMALL PARCEL");
            servicios.push(ser);
            
            ser = new Array();
            ser.push("3400");
            ser.push("EUROPARCEL");
            servicios.push(ser);


            var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];
            var etiquetas = new Array();

            var diaActual = <?php echo date("d") ?>;
            var mesActual = <?php echo date("m") ?>;
            var anoActual = <?php echo date("Y") ?>;


            //AC-24/AC-30
            $(document).ready(function () {
                $("#nuevo_followup_tienda_ecommerce").IconSelectBox(true);
                $(".nuevo_followup_tienda_ecommerce-a li").click(function (){
                    buscarTienda($(this).attr("id_"));
                })
            });

            /**********************************************************
             *						SCROLL
             **********************************************************/

            function nuevo_followup_scroll(margen) {
                var error = "";

                if (margen == -101)
                {
                    $("#rangePicker").click();
                }
                else if (margen == -201)
                {
                    if ((nuevoFollowUpDesdeDia == 0 && nuevoFollowUpHastaDia != 0) || (nuevoFollowUpDesdeDia != 0 && nuevoFollowUpHastaDia == 0))
                    {
                        error = "Si desea activar el follow-up en un periodo debe indicar una fecha de desde y hasta";
                    }
                    else
                    {

                        document.getElementById("flecha_siguiente").style.display = 'none';

                        document.getElementById("boton_nuevo_follow_up_finalizar").style.display = 'block';
                        document.getElementById("boton_nuevo_follow_up_borrador").style.display = 'block';                       
                    }
                }

                if (error == "")
                {

                    if (margen != -201)
                    {
                        document.getElementById('flecha_siguiente').style.display = 'block';
                    }

                    $("#nuevo_follow_up_pasos").animate({
                        marginLeft: margen + "%"
                    }, 500);


                    $("html, body").animate({scrollTop: 0}, 500);
                }
                else
                {
                    Swal.fire({
                        text: error});
                }
            }


            /**********************************************************
             *						PASO 1
             **********************************************************/

            function comprobar_campos_1() {
                var nombre = document.getElementById('nuevo_followup_nombre').value;
                var remitente = document.getElementById('nuevo_followup_remitente').value;
                
                    
                var ta = $("#nuevo_followup_remitente");
                letras = ta.val().replace(/ /g, "");
                ta.val(letras);
                 
                

                if (nombre.trim().length > 0 && remitente.trim().length > 0 && estado != 0)
                {
                    document.getElementById('boton_nuevo_follow_up_paso_1').disabled = false;
                    document.getElementById('flecha_siguiente').style.display = 'block';
                }
                else
                {
                    document.getElementById('boton_nuevo_follow_up_paso_1').disabled = true;
                    document.getElementById('flecha_siguiente').style.display = 'none';
                }
            }


            function seleccionar_estado(e) {
                if (estado != 0)
                {
                    document.getElementById('nuevo_followup_estado_' + estado).style.background = "";
                    document.getElementById('nuevo_followup_estado_' + estado).style.color = "";
                    document.getElementById('nuevo_followup_estado_' + estado).style.borderColor = "";
                }

                estado = e;

                document.getElementById('nuevo_followup_estado_' + estado).style.background = "#0d7491"
                document.getElementById('nuevo_followup_estado_' + estado).style.color = "#FFF";
                document.getElementById('nuevo_followup_estado_' + estado).style.borderColor = "#0d7491";

                comprobar_campos_1();
            }

            /**********************************************************
             *						MAPA
             **********************************************************/

            function activar(nom) {
                document.getElementById('div' + nom).style.display = 'block';
                document.getElementById('nombreProvinciaMapa').style.display = 'block';

                nom = nom.replace("_", " ");
                nom = nom.replace("Coruna", "Coruña");
                nom = nom.replace("Santa Cruz_de_Tenerife", "Santa Cruz de Tenerife");

                document.getElementById('nombreProvinciaMapa').innerHTML = nom;
            }



            function desactivar(nom) {
                var salir = false;
                var i = 0;

                while (salir == false && i < provincias.length)
                {
                    if (provincias[i] == nom)
                    {
                        salir = true;
                    }
                    i = i + 1;
                }

                if (salir == false)
                {
                    document.getElementById('div' + nom).style.display = 'none';
                }

                document.getElementById('nombreProvinciaMapa').style.display = 'none';
            }




            function anadirProvincia(nom) {
                var salir = false;
                var i = 0;

                //COMPRUEBO SI LA POBLACION YA ESTA MARCADA	
                while (salir == false && i < provincias.length)
                {
                    if (provincias[i] == nom)
                    {
                        //SI ESTA MARCADA LA BORRO
                        salir = true;
                        provincias.splice(i, 1);

                        document.getElementById('divresumen' + nom).style.display = 'none';
                        desactivar(nom);
                    }
                    i = i + 1;
                }

                //SI NO ESTA MARCADA LA INSERTO AL ARRAY
                if (salir == false)
                {
                    provincias.push(nom);

                    var res = document.getElementById('muestraProvinciasSeleccionadas').innerHTML;

                    var maximo = 15;
                    var minimo = 0;
                    var color = colores[Math.floor(Math.random() * (maximo - minimo) + minimo)];

                    var nom = provincias[provincias.length - 1];

                    var nombre = nom;
                    nombre = nombre.replace("_", " ");
                    nombre = nombre.replace("Coruna", "Coruña");
                    nombre = nombre.replace("Santa Cruz_de_Tenerife", "Santa Cruz de Tenerife");

                    res = res + '<div id="divresumen' + nom + '" class="etiqueta" style="background:#' + color + '; cursor: default;">';
                    res = res + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nombre + '</div>';
                    res = res + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="anadirProvincia(\'' + nom + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    res = res + '</div>';

                    document.getElementById('muestraProvinciasSeleccionadas').innerHTML = res
                }
            }




            /**************************************************************
             *					CARGAR ETIQUETAS
             ***************************************************************/

            function cargar_etiquetas() {
                $.ajax({
                    url: 'cargar_etiquetas.php',
                    success: function (response) {
                        etiquetas = response;
                    }, dataType: "json"
                });
            }




            /**************************************************************
             *					BUSCAR ETIQUETAS
             ***************************************************************/

            function buscar_etiqueta(buscar, origen) {
                var n = buscar.trim().length;

                var html = "";

                if (etiquetas.length > 0)
                {
                    if (n > 0)
                    {
                        for (i = 0; i < etiquetas.length; i++)
                        {
                            if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            {
                                var nombre = etiquetas[i][1];

                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_etiqueta('" + i + "', '" + origen + "')\"><div style='float: left'>" + nombre + "</div></div>"
                            }
                        }
                    }
                    else
                    {
                        document.getElementById(origen).style.display = "none";
                    }


                    if (html == "")
                    {
                        document.getElementById(origen).style.display = "none";
                    }
                    else
                    {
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


                if (origen == "listado_nuevo_followup_etiqueta")
                {
                    for (i = 0; i < nuevoFollowUpEtiquetas.length; i++)
                    {
                        if (nuevoFollowUpEtiquetas[i][0] == idEtiqueta)
                            existe = true;
                    }


                    if (existe == false)
                    {
                        var etiqueta = new Array();

                        etiqueta.push(idEtiqueta);
                        etiqueta.push(nombre);
                        etiqueta.push(color);

                        nuevoFollowUpEtiquetas.push(etiqueta);
                        document.getElementById('nuevo_followup_etiquetas').value = '';
                    }
                }
                else if (origen == "listado_nuevo_followup_etiqueta_envio")
                {
                    for (i = 0; i < nuevoFollowUpEtiquetasEnvio.length; i++)
                    {
                        if (nuevoFollowUpEtiquetasEnvio[i][0] == idEtiqueta)
                            existe = true;
                    }


                    if (existe == false)
                    {
                        var etiqueta = new Array();

                        etiqueta.push(idEtiqueta);
                        etiqueta.push(nombre);
                        etiqueta.push(color);

                        nuevoFollowUpEtiquetasEnvio.push(etiqueta);
                        document.getElementById('nuevo_followup_etiquetas_envio').value = '';
                    }
                }


                buscar_etiqueta("", origen);

                dibujar_etiqueta(origen);
            }





            /**************************************************************
             *					DIBUJAR ETIQUETA
             ***************************************************************/

            function dibujar_etiqueta(origen) {
                var html = '';

                if (origen == "listado_nuevo_followup_etiqueta")
                {
                    for (i = nuevoFollowUpEtiquetas.length - 1; i >= 0; i--)
                    {
                        html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpEtiquetas[i][2] + '; cursor: default;">';
                        html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpEtiquetas[i][1] + '</div>';
                        html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                        html = html + '</div>';
                    }

                    document.getElementById('mostrarEtiquetas').innerHTML = html;
                }
                else if (origen == "listado_nuevo_followup_etiqueta_envio")
                {
                    for (i = nuevoFollowUpEtiquetasEnvio.length - 1; i >= 0; i--)
                    {
                        html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpEtiquetasEnvio[i][2] + '; cursor: default;">';
                        html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpEtiquetasEnvio[i][1] + '</div>';
                        html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                        html = html + '</div>';
                    }

                    document.getElementById('mostrarEtiquetasEnvio').innerHTML = html;
                }



            }



            /**************************************************************
             *					BORRAR ETIQUETA
             ***************************************************************/

            function borrar_etiqueta(num, origen) {
                if (origen == "listado_nuevo_followup_etiqueta")
                {
                    nuevoFollowUpEtiquetas.splice(num, 1);
                }
                else if (origen == "listado_nuevo_followup_etiqueta_envio")
                {
                    nuevoFollowUpEtiquetasEnvio.splice(num, 1);
                }


                dibujar_etiqueta(origen);
            }



            

            /**********************************************************
             *						CALENDARIO
             **********************************************************/

            function grabar_followup(nombre, remitente, texto, borrador) {

                //$('#sombra').fadeIn(100);

                var fechaInicio = "";
                var fechaFinal = "";

                var error = "";

                if (nuevoFollowUpDesdeDia != 0)
                    fechaInicio = nuevoFollowUpDesdeAno + "/" + nuevoFollowUpDesdeMes + "/" + nuevoFollowUpDesdeDia;

                if (nuevoFollowUpHastaDia != 0)
                    fechaFinal = nuevoFollowUpHastaAno + "/" + nuevoFollowUpHastaMes + "/" + nuevoFollowUpHastaDia;


                if (texto.trim().length == 0) {
                    error += "Debe indicar que texto desea enviar en los sms";
                }

                var num = texto.indexOf("%linkSeguimiento%");                
                
                if (num > -1)
                {
                    
                    var texto2 = texto.substr(num + 17, texto.length - num - 17);
                    
                    num = texto2.indexOf("%linkSeguimiento%");
                    
                    if (num > -1)
                    {
                        error += "Ha indicado más de una vez el link de seguimiento";
                    }
                }
                
                
                if(error == "")
                {         
                    //AC-24/AC-30
                    //agregamos parametro.           
                    var parametros = {"id": idFollowUp, "nombre": nombre, "remitente": remitente, "texto": texto, "estado": estado, "activo": borrador, "fechaInicio": fechaInicio, "fechaFinal": fechaFinal, "provincias": JSON.stringify(provincias), "etiquetas": JSON.stringify(nuevoFollowUpEtiquetas), "paises": JSON.stringify(nuevoFollowUpPaises), "referencias": JSON.stringify(nuevoFollowUpReferencias), "departamentos": JSON.stringify(nuevoFollowUpDepartamentos), "etiquetasEnvio": JSON.stringify(nuevoFollowUpEtiquetasEnvio), "servicios": JSON.stringify(nuevoFollowUpServicios), "idTiendas": nuevoFollowUpTiendas};


                    $.ajax({
                        data: parametros,
                        url: 'grabar_editar_followupsms.php',
                        type: 'post',
                        success: function (response) {
                            setTimeout(() => {
                                window.location.href = 'followup.php';    
                            }, 2500);
                        }

                    });
            
                }
                else
                {
                    Swal.fire({text: error});
                }
                
                
                
            }







            function atras() {
                var margen = document.getElementById("nuevo_follow_up_pasos").style.marginLeft;

                document.getElementById("boton_nuevo_follow_up_finalizar").style.display = 'none';
                document.getElementById("boton_nuevo_follow_up_borrador").style.display = 'none';

                if (margen == "" || margen == "0%")
                {
                    window.location.href = 'followup.php'
                    document.getElementById("flecha_siguiente").style.display = 'block';
                }
                else if (margen == "-101%")
                {
                    nuevo_followup_scroll(0);
                }
                else if (margen == "-201%")
                {
                    nuevo_followup_scroll(-101);
                }
            }


            function siguiente() {
                var margen = document.getElementById("nuevo_follow_up_pasos").style.marginLeft;

                if (margen == "" || margen == "0%")
                {
                    nuevo_followup_scroll(-101);
                }
                else if (margen == "-101%")
                {
                    nuevo_followup_scroll(-201);

                    document.getElementById("flecha_siguiente").style.display = 'none';

                    document.getElementById("boton_nuevo_follow_up_finalizar").style.display = 'block';
                    document.getElementById("boton_nuevo_follow_up_borrador").style.display = 'block';
                }
            }






            /**************************************************************
             *				PAISES
             ***************************************************************/


            function cargarTodosPaises() {
                $.ajax({
                    url: 'cargar_todos_paises.php',
                    success: function (response) {
                        paises = response;
                    }, dataType: "json"
                });
            }


            function buscar_pais(buscar) {
                var n = buscar.trim().length;

                var html = "";

                if (paises.length > 0)
                {
                    if (n > 0)
                    {
                        for (i = 0; i < paises.length; i++)
                        {
                            if (paises[i][0].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            {
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_pais(" + i + ")\">" + paises[i][0] + "</div>"
                            }
                        }
                    } else
                    {
                        document.getElementById('listado_nuevo_followup_paises').style.display = "none";
                    }



                    if (html == "")
                    {
                        document.getElementById('listado_nuevo_followup_paises').style.display = "none";
                    } else
                    {
                        document.getElementById('listado_nuevo_followup_paises').style.display = "block";
                        document.getElementById('listado_nuevo_followup_paises').innerHTML = html;
                    }
                }
            }





            function seleccionar_pais(num) {
                var pais = paises[num][0].toUpperCase();

                var existe = false;
                var i = 0;

                while (i < nuevoFollowUpPaises.length && existe == false)
                {
                    if (pais.toUpperCase() == nuevoFollowUpPaises[i][0].toUpperCase())
                    {
                        existe = true;
                    }

                    i = i + 1;
                }

                if (existe == false)
                {
                    var p = new Array();
                    var c = Math.floor(Math.random() * 15);

                    p.push(pais.toUpperCase());
                    p.push(colores[c]);

                    nuevoFollowUpPaises.push(p);

                    dibujar_paises();
                }


                document.getElementById('nuevo_followup_paises').value = "";
                document.getElementById('nuevo_followup_paises').focus();
                buscar_pais("");
            }



            function dibujar_paises() {
                var html = '';

                for (i = nuevoFollowUpPaises.length - 1; i >= 0; i--)
                {
                    html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpPaises[i][1] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpPaises[i][0] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_pais(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrarPaises').innerHTML = html;
            }


            function borrar_pais(num) {
                nuevoFollowUpPaises.splice(num, 1);

                dibujar_paises();
            }
            $(function() {
                
                
                if (nuevoFollowUpDesdeDia != 0){
                    desde = nuevoFollowUpDesdeDia + "/" + nuevoFollowUpDesdeMes + "/" + nuevoFollowUpDesdeAno;
                    hasta = nuevoFollowUpHastaDia + "/" + nuevoFollowUpHastaMes + "/" + nuevoFollowUpHastaAno;
                }else{
                    desde = moment();
                    hasta = moment();
                }
                
                $('input[name="fecha"]').daterangepicker({
                    opens: 'center',
                    "startDate": desde,
                    "endDate": hasta,
                    "autoApply": true,
                    locale:{
                        "format" : "DD/MM/YYYY",
                        "applyLabel" : "Seleccionar",
                        "cancelLabel" : "Cancelar",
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
                    
                    desde = start.format('DD/MM/YYYY');
                    hasta = end.format('DD/MM/YYYY');
                    
                    desde = desde.split('/');
                    hasta = hasta.split('/');

                    nuevoFollowUpDesdeDia = desde[0];
                    nuevoFollowUpDesdeMes = desde[1];
                    nuevoFollowUpDesdeAno = desde[2];

                    nuevoFollowUpHastaDia = hasta[0];
                    nuevoFollowUpHastaMes = hasta[1];
                    nuevoFollowUpHastaAno = hasta[2];


                    console.log(nuevoFollowUpDesdeDia + "-" + nuevoFollowUpDesdeMes + "-" + nuevoFollowUpDesdeAno);
                    console.log(nuevoFollowUpHastaDia + "-" + nuevoFollowUpHastaMes + "-" + nuevoFollowUpHastaAno);
                });

            
            });
        </script>
    </head>

    <body>




        <div id="contenido" class="contenido">
            <div class="titulo_menu">Follow up</div>



            <div class="xl" id="div_nuevo_followup">
                <div class="titulo">
                    <div style="float:left">Nuevo Follow-up</div>        	
                    <div style="float:right;">

                        <div style="float:left;cursor:pointer" onclick="atras();" onmousemove="mostrar_title('Atrás', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/flecha7.png" width="20" height="16" /></div>   

                        <div id="flecha_siguiente" style="float:left; margin-left:10px;cursor:pointer; display:none;" onclick="siguiente();" onmousemove="mostrar_title('Siguiente', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/flecha.png" width="20" height="16" /></div>   

                        <button class="boton" style="float:left; margin-top: -20px; margin-left: 20px; display: none" id="boton_nuevo_follow_up_finalizar" onclick="grabar_followup(document.getElementById('nuevo_followup_nombre').value, document.getElementById('nuevo_followup_remitente').value, document.getElementById('nuevo_followup_texto').value, true);">Activar</button>

                        <button class="boton" style="float:left; margin-top: -20px; margin-left: 20px; display: none" id="boton_nuevo_follow_up_borrador" onclick="grabar_followup(document.getElementById('nuevo_followup_nombre').value, document.getElementById('nuevo_followup_remitente').value, document.getElementById('nuevo_followup_texto').value, false);">Guardar borrador</button>


                        <div style="float:left; margin-left:20px; cursor:pointer" onclick="window.open('https://impackta.com/ayuda-followup/')" onmousemove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/info.png" width="20" height="20" /></div>          
                    </div>


                </div>
                <div class="subrayado_titulo"></div>

                <div style="float:left; width:100%; overflow:hidden">
                    <div id="nuevo_follow_up_pasos" style="float:left; width:300%;">
                        <div style="float:left; width:33%">
                            <div id="nuevo_follow_up_paso_1" style="float:left;">
                                <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%">1. Configura tu notificación</div>
                                <input class="input" type="text" name="nuevo_followup_nombre" id="nuevo_followup_nombre" placeholder="Nombre de la campaña" style="width:calc(100% - 22px); float:left; margin-top:20px;" value="<?php echo $nombre; ?>" onkeyup="comprobar_campos_1();"/>
                                <div style="float:left; width:100%; margin-top:5px;">Este nombre es de uso interno, no lo verá el destinatario. Ej: "Campaña Navidad".</div>

                                <input class="input" type="text" name="nuevo_followup_remitente" id="nuevo_followup_remitente" placeholder="Remitente" style="width:calc(100% - 22px); float:left; margin-top:20px;" value="<?php echo $remitente; ?>" onkeyup="comprobar_campos_1();" maxlength="10"/>
                                <div style="float:left; width:100%; margin-top:5px;">Elije un nombre que el destinatario identifique fácilmente, eso facilitará que el SMS sea leído. <span style="font-style: oblique;">* No puede contener espacios y tiene un máximo de 10 caracteres</span></div>

                                <div style="float:left; width:100%; margin-top:20px;">Asigna la notificación a un estado de envío.</div>

                                <div style="width:100%; float:left;">
                                    <div style="float:left; width:462px; margin-top:10px;">
                                        <div id="nuevo_followup_estado_1" class="boton_redondeado" style="float:left; margin-right:20px;" onclick="seleccionar_estado(1);">En tránsito</div>
                                        <div id="nuevo_followup_estado_10" class="boton_redondeado" style="float:left; margin-right:20px;" onclick="seleccionar_estado(10);">En aduana</div>
                                        <div id="nuevo_followup_estado_11" class="boton_redondeado" style="float:left; margin-right:20px;" onclick="seleccionar_estado(11);">En agencia</div>
                                    </div>
                                    <div style="float:left; width:462px; margin-top:10px;">
                                        <div id="nuevo_followup_estado_2" class="boton_redondeado" style="float:left; margin-right:20px;" onclick="seleccionar_estado(2);">En reparto</div>
                                        <div id="nuevo_followup_estado_3" class="boton_redondeado" style="float:left; margin-right:20px;" onclick="seleccionar_estado(3);">Entregado</div>
                                        <div id="nuevo_followup_estado_4" class="boton_redondeado" style="float:left; margin-right:20px;" onclick="seleccionar_estado(4);">Incidencia</div>
                                    </div>
                                    <!-- AC-24/AC-29 -->
                                    <div style="float:left; width:180px; margin-top:10px;">
                                        <div id="nuevo_followup_estado_13" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(13);">Parcel Shop</div>
                                    </div>
                                </div>


                                <button class="boton" id="boton_nuevo_follow_up_paso_1" style="float:right; margin-top: 50px; margin-right:1px; margin-left:20px;" disabled="disabled" onclick="nuevo_followup_scroll(-101)">Siguiente</button>
                                <button class="boton" style="float:right; margin-top: 50px; margin-right:1px;" onclick="window.location.href = 'followup.php'">Atrás</button>
                            </div>

                            <div id="nuevo_follow_up_paso_1_img" style="float:left; width:357px; margin-left: 20px; margin-top: 65px; text-align:center"><img src="img/nuevo_followup.png" width="309" height="162" /></div>
                        </div>


                        <div style="float:left; width:33%; margin-left:1%">

                            <div style="float:left; width:600px; margin-bottom: 30px;">
                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom: 20px;">Fechas</div>
                                <div style="float:left; width:100%">Selecciona una fecha o periodo durante el que estará activo este follow-up, sino indica un periodo estará activo indefinidamente</div>
                                <div class="rangeContainer" id="rangeContainer">
                                    <input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker" style="width:543px; float:left; margin-top: 20px; max-width: 100%;"/>
                                </div>
                            </div>


                            <div id="div_destino_nacional">

                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom: 20px;">Destino nacional</div>
                                <div style="float:left; width:100%;">Selecciona las provincias donde quieres que se envíe este Follow-up, sino selecciona ninguna se enviará a todas ellas</div>

                                <div id="mapa_peninsula" style="float:left; margin-top:40px;">
                                    <div style="position:absolute; margin-top:55px; margin-left:402px; display:none;" id="divGirona"><img src="img/map/Girona.png" width="42" height="35" /></div>
                                    <div style="position:absolute; margin-top:62px; margin-left:389px; display:none;" id="divBarcelona"><img src="img/map/Barcelona.png" width="42" height="42" /></div>
                                    <div style="position:absolute; margin-top:45px; margin-left:364px; display:none;" id="divLleida"><img src="img/map/Lleida.png" width="42" height="55" /></div>
                                    <div style="position:absolute; margin-top:87px; margin-left:361px; display:none;" id="divTarragona"><img src="img/map/Tarragona.png" width="44" height="41" /></div>

                                    <div style="position:absolute; margin-top:40px; margin-left:334px; display:none;" id="divHuesca"><img src="img/map/Huesca.png" width="42" height="57" /></div>
                                    <div style="position:absolute; margin-top:45px; margin-left:296px; display:none;" id="divZaragoza"><img src="img/map/Zaragoza.png" width="71" height="68" /></div>
                                    <div style="position:absolute; margin-top:95px; margin-left:307px; display:none;" id="divTeruel"><img src="img/map/teruel.png" width="60" height="55" /></div>

                                    <div style="position:absolute; margin-top:37px; margin-left:334px; display:none;" id="divHuesca"><img src="img/map/Huesca.png" width="42" height="57" /></div>
                                    <div style="position:absolute; margin-top:45px; margin-left:296px; display:none;" id="divZaragoza"><img src="img/map/Zaragoza.png" width="71" height="68" /></div>
                                    <div style="position:absolute; margin-top:46px; margin-left:307px; display:none;" id="divTeruel"><img src="img/map/teruel.png" width="60" height="55" /></div>

                                    <div style="position:absolute; margin-top:27px; margin-left:292px; display:none;" id="divNavarra"><img src="img/map/Navarra.png" width="46" height="51" /></div>

                                    <div style="position:absolute; margin-top:24px; margin-left:286px; display:none;" id="divGuipúzcua"><img src="img/map/Guipuzcoa.png" width="29" height="22" /></div>
                                    <div style="position:absolute; margin-top:21px; margin-left:266px; display:none;" id="divVizcaya"><img src="img/map/Vizcaya.png" width="29" height="19" /></div>
                                    <div style="position:absolute; margin-top:33px; margin-left:273px; display:none;" id="divÁlava"><img src="img/map/Alava.png" width="29" height="24" /></div>

                                    <div style="position:absolute; margin-top:49px; margin-left:276px; display:none;" id="divLa_Rioja"><img src="img/map/La Rioja.png" width="38" height="29" /></div>

                                    <div style="position:absolute; margin-top:18px; margin-left:230px; display:none;" id="divCantabria"><img src="img/map/Cantabria.png" width="47" height="34" /></div>
                                    <div style="position:absolute; margin-top:14px; margin-left:170px; display:none;" id="divAsturias"><img src="img/map/Asturias.png" width="72" height="29" /></div>
                                    <div style="position:absolute; margin-top:10px; margin-left:149px; display:none;" id="divLugo"><img src="img/map/Lugo.png" width="34" height="54" /></div>
                                    <div style="position:absolute; margin-top:10px; margin-left:116px; display:none;" id="divLa_Coruna"><img src="img/map/La corunna.png" width="44" height="43" /></div>
                                    <div style="position:absolute; margin-top:43px; margin-left:125px; display:none;" id="divPontevedra"><img src="img/map/Pontevedra.png" width="29" height="37" /></div>
                                    <div style="position:absolute; margin-top:52px; margin-left:139px; display:none;" id="divOurense"><img src="img/map/Orense.png" width="46" height="27" /></div>
                                    <div style="position:absolute; margin-top:33px; margin-left:173px; display:none;" id="divLeón"><img src="img/map/Leon.png" width="66" height="41" /></div>
                                    <div style="position:absolute; margin-top:37px; margin-left:225px; display:none;" id="divPalencia"><img src="img/map/Palencia.png" width="32" height="47" /></div>
                                    <div style="position:absolute; margin-top:33px; margin-left:242px; display:none;" id="divBurgos"><img src="img/map/Burgos.png" width="41" height="61" /></div>
                                    <div style="position:absolute; margin-top:63px; margin-left:214px; display:none;" id="divValladolid"><img src="img/map/Valladolid.png" width="42" height="45" /></div>
                                    <div style="position:absolute; margin-top:65px; margin-left:174px; display:none;" id="divZamora"><img src="img/map/Zamora.png" width="48" height="40" /></div>    
                                    <div style="position:absolute; margin-top:69px; margin-left:266px; display:none;" id="divSoria"><img src="img/map/Soria.png" width="51" height="40" /></div>
                                    <div style="position:absolute; margin-top:86px; margin-left:234px; display:none;" id="divSegovia"><img src="img/map/Segovia.png" width="41" height="36" /></div>
                                    <div style="position:absolute; margin-top:102px; margin-left:240px; display:none;" id="divMadrid"><img src="img/map/Madrid.png" width="42" height="45" /></div>
                                    <div style="position:absolute; margin-top:102px; margin-left:207px; display:none;" id="divÁvila"><img src="img/map/Avila.png" width="43" height="39" /></div>
                                    <div style="position:absolute; margin-top:94px; margin-left:178px; display:none;" id="divSalamanca"><img src="img/map/Salamanca.png" width="49" height="42" /></div>

                                    <div style="position:absolute; margin-top:95px; margin-left:263px; display:none;" id="divGuadalajara"><img src="img/map/Guadalajara.png" width="54" height="44" /></div>
                                    <div style="position:absolute; margin-top:118px; margin-left:275px; display:none;" id="divCuenca"><img src="img/map/Cuenca.png" width="55" height="49" /></div>
                                    <div style="position:absolute; margin-top:124px; margin-left:159px; display:none;" id="divCáceres"><img src="img/map/Caceres.png" width="72" height="51" /></div>
                                    <div style="position:absolute; margin-top:129px; margin-left:218px; display:none;" id="divToledo"><img src="img/map/Toledo.png" width="66" height="39" /></div>
                                    <div style="position:absolute; margin-top:115px; margin-left:335px; display:none;" id="divCastellón"><img src="img/map/Castellon.png" width="36" height="43" /></div>
                                    <div style="position:absolute; margin-top:142px; margin-left:315px; display:none;" id="divValencia"><img src="img/map/Valencia.png" width="43" height="46" /></div>   


                                    <div style="position:absolute; margin-top:176px; margin-left:325px; display:none;" id="divAlicante"><img src="img/map/Alicante.png" width="40" height="43" /></div>
                                    <div style="position:absolute; margin-top:160px; margin-left:281px; display:none;" id="divAlbacete"><img src="img/map/Albaccete.png" width="54" height="51" /></div>
                                    <div style="position:absolute; margin-top:184px; margin-left:294px; display:none;" id="divMurcia"><img src="img/map/Murcia.png" width="46" height="50" /></div>
                                    <div style="position:absolute; margin-top:156px; margin-left:224px; display:none;" id="divCiudad_Real"><img src="img/map/Ciudad real.png" width="66" height="44" /></div>
                                    <div style="position:absolute; margin-top:159px; margin-left:169px; display:none;" id="divBadajoz"><img src="img/map/Badajoz.png" width="68" height="55" /></div>
                                    <div style="position:absolute; margin-top:184px; margin-left:211px; display:none;" id="divCórdoba"><img src="img/map/Cordoba.png" width="42" height="53" /></div>  

                                    <div style="position:absolute; margin-top:202px; margin-left:185px; display:none;" id="divSevilla"><img src="img/map/Sevilla.png" width="53" height="47" /></div>
                                    <div style="position:absolute; margin-top:190px; margin-left:242px; display:none;" id="divJaén"><img src="img/map/Jaen.png" width="55" height="41" /></div>
                                    <div style="position:absolute; margin-top:203px; margin-left:242px; display:none;" id="divGranada"><img src="img/map/Granada.png" width="56" height="49" /></div>
                                    <div style="position:absolute; margin-top:207px; margin-left:274px; display:none;" id="divAlmería"><img src="img/map/Almeria.png" width="43" height="48" /></div>
                                    <div style="position:absolute; margin-top:241px; margin-left:190px; display:none;" id="divCádiz"><img src="img/map/Cadiz.png" width="37" height="36" /></div>
                                    <div style="position:absolute; margin-top:231px; margin-left:212px; display:none;" id="divMálaga"><img src="img/map/malaga.png" width="49" height="35" /></div>   


                                    <div style="position:absolute; margin-top:279px; margin-left:212px; display:none;" id="divCeuta"><img src="img/map/Ceuta.png" width="12" height="13" /></div>
                                    <div style="position:absolute; margin-top:297px; margin-left:280px; display:none;" id="divMelilla"><img src="img/map/Melilla.png" width="9" height="12" /></div>
                                    <div style="position:absolute; margin-top:200px; margin-left:163px; display:none;" id="divHuelva"><img src="img/map/Huelva.png" width="37" height="49" /></div>
                                    <div style="position:absolute; margin-top:134px; margin-left:386px; display:none;" id="divBaleares"><img src="img/map/Baleares.png" width="85" height="57" /></div>               	


                                    <div style="position:absolute; margin-top:272px; margin-left:32px; display:none;" id="divSanta_Cruz_de_Tenerife"><img src="img/map/tenerife.png" width="55" height="39" /></div>
                                    <div style="position:absolute; margin-top:262px; margin-left:93px; display:none;" id="divLas_Palmas"><img src="img/map/las_palmas.png" width="66" height="47" /></div>   

                                    <div style="position:relative;">
                                        <img src="img/map/Mapa.png" width="481" height="320" border="0" usemap="#Map" />
                                        <map name="Map" id="Map">
                                            <area shape="poly" id="Girona" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="407,61,424,61,429,57,433,57,438,57,440,61,442,64,440,68,439,70,439,72,441,75,441,79,436,82,433,84,429,87,426,83,424,82,420,82,418,81,417,78,418,74,420,72,419,68,417,67,412,66,410,65" />
                                            <area shape="poly" id="Barcelona" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="427,87,421,88,410,100,404,101,399,100,391,89,391,85,393,81,397,79,399,77,399,67,401,64,408,63,412,66,418,68,418,71,418,74,417,79,420,83,424,83,427,83"/>
                                            <area shape="poly" id="Lleida" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="402,63,394,56,385,47,373,47,372,72,366,79,365,98,377,98,389,88,391,84,394,81,397,80,399,76,398,67,400,64"/>
                                            <area shape="poly" id="Tarragona" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="389,88,402,102,396,105,384,105,378,112,379,117,381,120,377,124,367,124,364,120,364,114,361,109,364,104,365,98,377,98,385,92"/>

                                            <area shape="poly" id="Huesca" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="372,47,343,47,336,41,335,75,355,94,364,94,365,79,372,72"/>
                                            <area shape="poly" id="Zaragoza" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="335,46,322,58,322,74,318,77,310,76,309,86,305,91,299,93,298,98,302,103,308,105,315,112,323,105,338,105,341,98,346,97,349,99,356,107,364,106,365,94,354,94,334,75"/>
                                            <area shape="poly" id="Teruel" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="314,113,314,122,307,128,322,141,329,144,334,147,337,147,336,142,340,137,347,131,348,122,348,117,353,116,356,118,359,120,364,119,362,112,362,107,354,106,345,97,341,98,337,105,324,105,319,107,315,111"/>

                                            <area shape="poly" id="Navarra" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="334,39,324,39,313,28,299,41,299,47,294,52,296,58,302,59,307,60,308,64,308,69,308,74,315,76,321,75,322,67,323,56,333,47,335,43"/>

                                            <area shape="poly" id="Guipúzcua" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="312,28,308,25,304,27,301,29,293,28,292,37,291,41,298,43,309,32"/>
                                            <area shape="poly" id="Vizcaya" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="267,34,280,35,285,39,291,38,292,28,288,23,283,22,274,28,270,30"/>
                                            <area shape="poly" id="Álava" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="274,36,276,40,275,44,274,47,276,51,282,51,285,53,289,55,294,55,295,51,299,47,298,42,291,38,284,38,278,35"/>

                                            <area shape="poly" id="La_Rioja" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="279,51,277,55,276,62,277,69,280,74,286,75,291,74,294,71,298,71,301,74,304,76,306,76,307,71,307,67,307,64,305,60,301,59,296,58,293,55,286,55,283,52,281,51"/>
                                            <area shape="poly" id="Cantabria" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="274,27,269,24,263,20,255,20,250,21,247,24,240,24,240,28,234,31,232,34,233,38,239,38,242,39,248,46,253,50,257,49,258,45,256,41,256,37,260,35,264,35,267,33,271,30"/>
                                            <area shape="poly" id="Asturias" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="241,23,217,24,212,21,208,16,204,16,200,20,171,19,173,36,178,40,185,41,210,40,215,36,229,35,233,32,238,30,241,28,242,25"/>
                                            <area shape="poly" id="Lugo" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="157,11,157,22,151,29,150,54,156,60,163,61,173,59,174,52,176,49,180,42,171,36,171,19,162,12"/>
                                            <area shape="poly" id="La_Coruna" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="155,12,137,27,120,28,118,29,117,34,117,39,129,52,134,47,140,47,145,45,150,45,151,29,156,24,157,16"/>
                                            <area shape="poly" id="Pontevedra" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="130,51,130,66,126,72,126,78,134,70,140,68,140,63,141,56,146,55,151,54,150,45,142,44,138,47,133,48"/>
                                            <area shape="poly" id="Ourense" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="142,57,140,68,146,75,153,76,176,76,176,73,179,69,182,66,181,60,176,54,174,57,170,61,164,62,157,60,151,56,147,55,142,56"/>
                                            <area shape="poly" id="León" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="182,67,200,67,206,71,214,71,215,66,220,64,228,63,230,60,231,48,232,41,234,39,231,35,222,35,214,35,210,40,181,40,179,44,174,51,176,55,181,58,182,62"/>
                                            <area shape="poly" id="Palencia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="235,39,230,43,230,52,230,62,227,64,226,67,227,73,229,76,235,78,239,80,242,82,248,82,254,79,254,72,248,67,243,60,243,55,244,51,247,49,250,48,241,40,238,39"/>
                                            <area shape="poly" id="Burgos" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="273,35,260,35,255,38,257,42,258,46,256,48,253,49,249,49,244,51,243,57,244,62,251,69,253,72,254,76,253,80,251,83,252,88,258,92,262,90,266,87,271,82,279,73,277,67,277,58,277,53,278,51,274,49,274,45,276,42,275,38,273,37"/>
                                            <area shape="poly" id="Valladolid" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="215,70,219,74,219,88,219,102,223,105,234,105,237,102,239,97,242,94,248,93,252,90,251,83,250,82,243,83,241,81,238,79,234,78,230,77,227,73,226,70,226,66,223,64,219,64,215,65"/>
                                            <area shape="poly" id="Zamora" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="177,76,187,77,194,82,196,88,192,94,190,98,196,102,207,103,218,101,219,91,219,73,213,72,204,70,199,68,183,67,178,71"/>
                                            <area shape="poly" id="Soria" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="279,74,268,85,267,90,269,95,273,98,277,98,281,98,284,101,290,106,297,107,303,105,303,104,298,100,298,96,299,93,302,91,306,89,308,87,310,81,310,76,305,77,302,74,296,71,295,71,290,76,284,76,283,74"/>
                                            <area shape="poly" id="Segovia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="253,90,248,94,241,94,239,99,237,103,236,106,240,113,245,119,248,119,250,114,260,104,265,103,272,96,267,92,267,87,260,92,256,92"/>
                                            <area shape="poly" id="Madrid" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="260,105,248,117,248,123,244,127,242,130,243,134,248,136,254,135,256,137,259,141,260,145,265,145,267,142,270,141,276,141,279,136,274,132,273,126,272,124,266,117,267,110,266,104"/>
                                            <area shape="poly" id="Ávila" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="225,106,224,114,221,119,218,121,216,124,216,127,212,128,209,129,209,133,213,137,219,138,226,139,231,137,235,132,240,131,244,127,247,123,247,120,242,117,239,111,236,107,230,106"/>
                                            <area shape="poly" id="Salamanca" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="189,96,179,105,179,134,186,134,191,129,194,126,200,129,204,132,210,130,214,126,217,122,224,115,224,107,219,103,216,102,209,104,197,103,193,101"/>
                                            <area shape="poly" id="Guadalajara" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="266,103,266,117,271,124,274,129,274,132,278,136,283,134,294,123,298,119,301,121,308,128,311,126,315,121,314,112,312,108,306,104,302,106,297,107,289,106,282,99,274,98,271,97,269,100"/>
                                            <area shape="poly" id="Cuenca" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="275,142,281,148,282,162,287,165,311,164,316,162,317,157,322,152,324,145,322,141,309,128,299,119,292,124,280,138"/>
                                            <area shape="poly" id="Cáceres" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="179,135,179,148,175,152,168,152,161,152,159,156,164,163,170,168,174,164,179,164,185,166,190,172,199,172,218,171,227,161,223,155,218,150,220,138,210,135,208,132,203,131,197,127,192,127,186,133"/>
                                            <area shape="poly" id="Toledo" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="219,140,219,150,228,161,234,157,244,157,249,158,255,166,265,165,272,160,280,160,281,150,277,144,274,141,270,141,267,143,264,146,260,145,258,141,256,136,251,135,244,135,243,133,241,130,236,132,230,137,226,139,223,139"/>
                                            <area shape="poly" id="Castellón" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="369,124,368,131,346,154,337,147,337,140,348,130,348,117,352,117,357,118,362,120,365,121"/>
                                            <area shape="poly" id="Valencia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="323,143,324,147,322,152,320,154,316,159,316,163,322,164,325,164,326,167,326,170,324,172,324,177,329,179,331,180,334,183,339,185,344,185,349,179,351,176,347,169,347,154,338,148,330,146,327,144"/>
                                            <area shape="poly" id="Alicante" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="332,182,330,187,328,190,327,194,325,197,328,200,329,204,330,210,336,215,338,206,341,201,348,194,354,192,359,188,363,183,358,180,353,178,349,179,344,182,342,186,337,185"/>
                                            <area shape="poly" id="Albacete" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="286,165,285,169,282,175,282,178,284,182,285,183,286,187,285,191,285,192,290,193,292,196,294,198,296,208,302,202,307,198,311,197,315,197,318,191,320,186,323,186,327,188,329,189,332,184,331,180,328,178,323,177,324,173,326,169,325,165,319,164,315,163,311,166,294,166"/>
                                            <area shape="poly" id="Murcia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="296,209,299,212,303,214,305,219,306,222,313,230,318,228,323,224,332,223,337,222,335,216,329,209,329,204,326,200,327,197,328,191,327,188,322,185,318,189,318,193,316,196,313,198,308,198,303,200,300,204"/>
                                            <area shape="poly" id="Ciudad_Real" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="229,161,232,164,233,167,233,169,230,173,228,176,228,180,227,183,225,186,230,189,237,192,240,195,244,197,248,196,264,196,269,194,271,192,277,192,284,191,285,186,285,183,282,180,281,177,282,175,284,172,285,167,283,164,280,161,279,160,273,160,270,160,268,165,262,166,258,167,252,164,249,161,245,157,234,157,231,159"/>
                                            <area shape="poly" id="Badajoz" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="171,169,172,201,177,202,181,205,184,207,189,207,192,209,196,212,200,211,201,208,203,203,206,204,211,206,213,206,215,203,215,199,214,195,222,186,227,185,229,179,230,174,234,169,232,164,228,162,222,166,214,172,189,172,186,167,182,165,176,164,173,165"/>
                                            <area shape="poly" id="Córdoba" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="213,206,215,212,214,215,213,218,214,222,218,222,224,219,225,221,227,226,229,229,233,230,234,231,239,234,243,235,247,229,250,226,247,221,243,216,244,208,246,204,243,197,231,188,224,186,219,188,214,195,215,201"/>
                                            <area shape="poly" id="Sevilla" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="197,213,194,216,188,217,186,221,189,226,191,228,190,238,191,243,197,244,201,247,205,244,209,243,223,241,228,238,234,235,234,232,229,227,224,222,219,221,215,222,213,219,214,215,215,211,209,203,202,204,201,210"/>
                                            <area shape="poly" id="Jaén" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="250,227,256,228,259,224,264,222,267,219,271,219,274,220,279,220,281,216,281,207,285,204,289,204,293,206,293,200,292,196,288,192,283,192,269,193,265,196,252,196,244,197,245,200,245,204,244,210,243,215,247,222"/>
                                            <area shape="poly" id="Granada" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="249,228,244,233,244,236,246,239,249,243,252,244,256,246,258,247,258,249,272,249,275,249,276,239,277,234,280,230,286,229,293,226,295,217,294,208,289,203,283,204,281,209,280,216,280,220,275,221,269,217,265,221,260,223,256,227,252,229"/>
                                            <area shape="poly" id="Almería" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="277,249,281,251,285,254,290,250,294,248,297,249,300,250,306,247,309,242,310,236,313,231,304,221,303,214,297,211,295,211,295,219,294,224,286,229,281,231,278,232,275,238,275,245"/>
                                            <area shape="poly" id="Cádiz" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="192,244,192,256,199,265,207,273,213,275,216,269,216,265,218,263,214,258,215,253,217,251,221,249,224,246,223,243,214,242,206,243,202,247,197,245"/>
                                            <area shape="poly" id="Málaga" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="220,263,225,259,234,259,238,256,243,250,255,250,256,247,247,241,243,237,240,234,236,233,233,235,228,237,223,240,222,244,222,248,215,251,213,255,215,259"/>
                                            <area shape="poly" id="Ceuta" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="213,283,213,288,218,290,223,290,222,285,219,280,216,281"/>
                                            <area shape="poly" id="Melilla" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="285,299,280,302,281,307,286,309,288,306,287,301"/>
                                            <area shape="poly" id="Huelva" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="164,235,164,215,169,209,171,205,171,202,177,202,182,204,185,206,189,207,192,209,195,212,197,214,193,217,188,217,187,221,187,224,190,228,191,230,191,237,191,245,182,236,175,235"/>



                                            <area shape="poly" id="Baleares" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="393,190,391,186,391,184,387,181,386,178,389,174,393,172,397,172,398,175,397,180,396,182,397,187,396,190"/>
                                            <area shape="poly" id="Baleares" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="412,153,426,138,431,136,434,136,436,139,435,143,433,146,435,150,437,152,442,150,443,148,448,149,450,153,448,157,440,165,435,167,428,164,426,159,424,157,418,157,415,160,412,157"/>
                                            <area shape="poly" id="Baleares" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="455,147,460,150,465,151,469,149,467,143,464,140,459,138,455,139,452,142"/>


                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="33,305,37,302,40,302,42,303,43,307,40,309,35,310"/>
                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="37,278,37,284,40,287,44,287,47,285,47,279,46,275,43,273,39,274"/>
                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="56,296,59,300,61,297,61,294,57,292"/>
                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="65,289,71,287,75,284,77,281,82,280,85,283,85,286,82,291,80,293,79,296,74,300,69,299,66,295"/>
                                            <area shape="poly" id="Las_Palmas" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="93,301,94,297,101,295,105,293,109,296,110,300,109,305,105,307,98,307,93,305"/>
                                            <area shape="poly" id="Las_Palmas" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="128,289,132,285,138,283,142,278,146,277,149,278,149,283,144,288,138,294,132,295,127,292"/>
                                            <area shape="poly" id="Las_Palmas" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="145,275,144,269,148,265,152,263,156,264,157,269,155,273,149,276"/>
                                        </map>
                                    </div>

                                    <div id="nombreProvinciaMapa" style="float:right; width:160px; background:#1ac1f0; color:#FFF; padding:5px; margin-top: -31px; display:none; text-align:center"></div>
                                </div> 


                                <div id="provincias_seleccionadas" style="float:left; width: 100%;">
                                    <div style='float:left; text-decoration:underline; margin-top: 40px; width: 100%;'>Solo a envíos en las provincias:</div>
                                    <div id="muestraProvinciasSeleccionadas" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>

                            </div>


                            <div id="div_destino_internacional">
                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%;">Destino internacional</div>
                                <div style="float:left; width:100%; margin-top:20px;">Indica a que paises deseas enciar tu Follow Up.</div>

                                <div style="float:left; width:100%;">
                                    <input class="input_buscar" type="text" name="nuevo_followup_paises" id="nuevo_followup_paises" placeholder="País" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_pais(this.value)"/>
                                    <div id="listado_nuevo_followup_paises" class="listado_busquedas" style="float:left; width: 388px;; margin-top: 50px;"></div>
                                </div>

                                <div id="mostrarPaises" style="float: left; width: 100%; margin-top:20px;"></div>

                            </div>


                            <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%;">Otros filtros</div>


                            <div style="float: left; width: 100%">
                                <div style="float: left; width: calc(50% - 10px);">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a albaranes con referencia</div>
                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_referencia" id="nuevo_followup_referencia" placeholder="Referencia" style="width:calc(100% - 22px); float:left; margin-top:20px" 
                                               onKeyUp="if (event.keyCode == 13) {
                                                           buscar_referencia(this.value)
                                                       }"/>
                                    </div>	

                                    <div id="mostrarReferencias" style="float: left; width: 100%; margin-top:20px;"></div>	
                                </div>


                                <div style="float: left; width: calc(50% - 10px); margin-left: 20px;">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a albaranes con departamento</div>
                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_departamento" id="nuevo_followup_departamento" placeholder="Departamento" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_departamento(this.value)"/>
                                        <div id="listado_nuevo_followup_departamento" class="listado_busquedas" style="float:left; margin-top: 50px; max-height:180px; overflow:auto;"></div>
                                    </div>

                                    <div id="mostrarDepartamentos" style="float: left; width: 100%; margin-top:20px;"></div>	
                                </div>
                            </div>




                            <div style="float: left; width: 100%">
                                <div style="float: left; width: calc(50% - 10px);">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a contactos que contengan:</div>

                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_etiquetas" id="nuevo_followup_etiquetas" placeholder="Tags" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_etiqueta(this.value, 'listado_nuevo_followup_etiqueta')"/>
                                        <div id="listado_nuevo_followup_etiqueta" class="listado_busquedas" style="float:left; margin-top: 50px;"></div>
                                    </div>

                                    <div id="mostrarEtiquetas" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>


                                <div style="float: left; width: calc(50% - 10px); margin-left: 20px;">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a envíos que contengan:</div>

                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_etiquetas_envio" id="nuevo_followup_etiquetas_envio" placeholder="Tags" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_etiqueta(this.value, 'listado_nuevo_followup_etiqueta_envio')"/>
                                        <div id="listado_nuevo_followup_etiqueta_envio" class="listado_busquedas" style="float:left;  margin-top: 50px;"></div>
                                    </div>

                                    <div id="mostrarEtiquetasEnvio" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>
                            </div>





                            <div style="float: left; width: 100%">
                                <div style="float: left; width: calc(50% - 10px);">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a envíos que contengan los siguientes tipos de servicio:</div>

                                    <div style="float:left; width:100%;">

                                        <select class="select" name="nuevo_followup_servicios" id="nuevo_followup_servicios" style="float:left; width:100%; margin-top:20px" onchange="buscar_servicio(this.value)">
                                            <option style="background:#1ac1f0; color:#FFF" value="0">Tipo de servicio</option>
                                            <?php
                                            $servicios = $_SESSION["servicios"];

                                            for ($i = 0; $i < count($servicios); $i++)
                                            {
                                                ?><option style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0]; ?>"><?php echo $servicios[$i][1]; ?></option><?php
                                            }
                                            ?>
                                            
                                            <option style="background:#1ac1f0; color:#FFF" value="3300">EUROSMALL PARCEL</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3400">EUROPARCEL</option>
                                            
                                        </select>
                                    </div>

                                    <div id="mostrarServicios" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>
                                <!-- AC-24/AC-30 -->
                                <div style="float: left; width: calc(50% - 10px); margin-left: 20px;">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a envíos que sean de las siguientes tiendas:</div>
                                    <div style="float:left; width:100%;">
                                        <select class="select" name="nuevo_followup_tienda_ecommerce" id="nuevo_followup_tienda_ecommerce" style="float:left; width:100%; margin-top:20px" onchange="buscarTienda(this.value)">
                                            <option style="background:#1ac1f0; color:#FFF" value="0"><img src="img/nueva_imagen.png">Lista de tiendas</option>
                                            <?php
                                            $tiendas = $_SESSION["ecommerce"];
                                            ?>
                                                <script>
                                                    tiendas = [];
                                                </script>
                                            <?php
                                            foreach ($tiendas as $key => $value) {
                                                foreach ($value as $keyV => $valueV) {
                                                    ?>
                                                        <option style="background:#1ac1f0; color:#FFF" class="selectBlanco" data-icon="img/<?=$key?>_mini.png" idTienda="<?=$keyV?>" value="<?=$keyV?>"><?=$tiendas[$key][$keyV]['nombre']?></option>
                                                        <script>
                                                            var t = {};
                                                            t.nombre = "<?=$tiendas[$key][$keyV]['nombre']?>";
                                                            t.id = "<?=$keyV?>";
                                                            t.tipoTienda =  "<?=$key?>";
                                                            tiendas.push(t);
                                                        </script>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div id="mostrarTiendaEcommerce" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>
                            </div>




                            <button class="boton" style="float:right; margin-top: 50px; margin-right:1px; margin-left:20px;" onclick="nuevo_followup_scroll(-201)">Siguiente</button>
                            <button class="boton" style="float:right; margin-top: 50px; margin-right:1px;" onclick="nuevo_followup_scroll(0)">Atrás</button>
                        </div>













                        <div style="float:left; width:33%">
                            
                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:calc(100% - 342px); margin-bottom: 20px;">Mensaje</div>
                                
                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:322px; margin-bottom: 20px; margin-left: 20px;">Previsualización</div>

                                
                                <div style="float:left; width:calc(100% - 342px);">
                                    <input class="input" type="text" name="nuevo_followup_texto" onkeyup="previsualizacion();" id="nuevo_followup_texto" placeholder="¡Gracias por comprar en Impackta, puedes seguir tu pedido aquí!"  value="<?php echo $texto;?>" style="width: calc(100% - 70px); float:left;"/>
                                    <div style="float:left; margin-left: 10px; font-weight: 900; margin-top: 6px;" id="caracteres_sms">(75)</div>
                                    <div style="float:left; width:100%; margin-top:5px; margin-bottom: 20px;">Escribe el mensaje que recibirán tus clientes.</div>
                                    
                                    <button class="boton" style="float: left;" onclick="add_link();">Añadir link seguimiento</button>
                                    <button class="boton" style="float: left; margin-left: 20px;" onclick="add_link_gls();">Añadir link seguimiento GLS</button>
                                    <button class="boton" style="float: left; margin-left: 20px;" onclick="add_devolucion();">Añadir link devolución</button>
                                    <button class="boton" style="float: left; margin-left: 20px;" onclick="add_reembolso();">Añadir importe reembolso</button>
                                </div>

                                
                                
                                <div style="float: left; width: 322px; height: 640px; margin-left: 20px; background-image: url('img/preview_sms.jpg');">
                                    <div id="previsualizacion_sms" style="float:left; margin-top: 145px; margin-left: 45px;">
                                        <div style="float:left; width:100%"><div style="float:left;"><img src="img/superior_sms.png" border="0"></div></div>
                                        <div style="float:left; width:100%"><div style="float:left;"><img src="img/inferior_sms.png" border="0"></div></div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <script>
            cargar_etiquetas();
            cargarTodosPaises();

            seleccionar_estado(estado);
            previsualizacion();
            
            var total_mensaje = 75;
            
            function add_link(){
                
                
                if (document.getElementById('nuevo_followup_texto').value.indexOf("%linkDevolucion%") === -1 && document.getElementById('nuevo_followup_texto').value.indexOf("%seguimientoGLS%") === -1)
                {
                    if (document.getElementById('nuevo_followup_texto').value.indexOf("%linkSeguimiento%") === -1)
                    {
                        document.getElementById('nuevo_followup_texto').value = document.getElementById('nuevo_followup_texto').value + ' %linkSeguimiento% ';
                        previsualizacion();
                        document.getElementById('nuevo_followup_texto').focus();
                    }
                    else
                    {
                        Swal.fire({text: "Solo puede añadir una vez el link de seguimiento"});
                    }
                }
                else
                {
                    Swal.fire({text: "Solo puede enviar en el mismo SMS un link"});
                }
                
            }
            
            
            
            function add_devolucion(){
                
                if (document.getElementById('nuevo_followup_texto').value.indexOf("%linkSeguimiento%") === -1 && document.getElementById('nuevo_followup_texto').value.indexOf("%seguimientoGLS%") === -1)
                {
                    if (document.getElementById('nuevo_followup_texto').value.indexOf("%linkDevolucion%") === -1)
                    {
                        document.getElementById('nuevo_followup_texto').value = document.getElementById('nuevo_followup_texto').value + ' %linkDevolucion% ';
                        previsualizacion();
                        document.getElementById('nuevo_followup_texto').focus();
                    }
                    else
                    {
                        Swal.fire({text: "Solo puede añadir una vez el link de devolución"});
                    }
                }
                else
                {
                    Swal.fire({text: "Solo puede enviar en el mismo SMS un link"});
                }
                
            }
            
            
            
            
            
            function add_link_gls(){
                
                if (document.getElementById('nuevo_followup_texto').value.indexOf("%linkSeguimiento%") === -1 && document.getElementById('nuevo_followup_texto').value.indexOf("%linkDevolucion%") === -1)
                {
                    if (document.getElementById('nuevo_followup_texto').value.indexOf("%seguimientoGLS%") === -1)
                    {
                        document.getElementById('nuevo_followup_texto').value = document.getElementById('nuevo_followup_texto').value + ' %seguimientoGLS% ';
                        previsualizacion();
                        document.getElementById('nuevo_followup_texto').focus();
                    }
                    else
                    {
                        Swal.fire({text: "Solo puede añadir una vez el link de seguimiento de GLS"});
                    }
                }
                else
                {
                    Swal.fire({text: "Solo puede enviar en el mismo SMS un link"});
                }
                
            }
            
            
            
            
             function add_reembolso(){                
                document.getElementById('nuevo_followup_texto').value = document.getElementById('nuevo_followup_texto').value + ' %reembolso% ';
                previsualizacion();
                document.getElementById('nuevo_followup_texto').focus();                   
            }
            
            

            function previsualizacion(){
                var texto = document.getElementById('nuevo_followup_texto').value;                
                var texto_largura = document.getElementById('nuevo_followup_texto').value;
                var texto_preview = document.getElementById('nuevo_followup_texto').value;
                
                
                    
                if (texto_largura.indexOf("%linkSeguimiento%") > -1)
                {
                    texto_preview = texto_preview.replace('%linkSeguimiento%', '<span onclick="window.open(\'http://impackta.com/sms/?id=1234567890\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/sms/?id=1234567890</span>');
                    texto_largura = texto_largura.replace('%linkSeguimiento%', '');                   
                }
                
                
                
                if (texto.indexOf("%linkDevolucion%") > -1)
                {
                    texto_preview = texto_preview.replace('%linkDevolucion%', '<span onclick="window.open(\'http://impackta.com/dev/?id=123456789012345\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/dev/?id=123456789012345</span>');
                    texto_largura = texto_largura.replace('%linkDevolucion%', '');      
                }
                
                
                
                if (texto.indexOf("%seguimientoGLS%") > -1)
                {
                    texto_preview = texto_preview.replace('%seguimientoGLS%', '<span onclick="window.open(\'http://impackta.com/gls/?id=1234567890\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/gls/?id=1234567890</span>');
                    texto_largura = texto_largura.replace('%seguimientoGLS%', '');      
                }
                
                
                if (texto.indexOf("%reembolso%") > -1)
                {
                    texto_preview = texto_preview.replace('%reembolso%', '27.56€');
                    texto_largura = texto_largura.replace('%reembolso%', '');      
                }
                
                
                
                if(total_mensaje == undefined)
                {
                    total_mensaje = 75;
                }



                var quedan = total_mensaje - texto_largura.length;
          
                                                                                                                                                                                
                if(texto_largura.length > total_mensaje)
                {                    
                    if (texto.indexOf("%linkSeguimiento%") > -1)
                    {
                        texto = texto.substr(0, 98);
                    }
                    else
                    {
                        texto = texto.substr(0, total_mensaje);
                    }
                                        
                    document.getElementById('nuevo_followup_texto').value = texto;                    
                    quedan = 0;
                }
                
                
                
                
                if(texto_preview.length > 0)
                {
                    texto_preview = texto_preview + ' BAJA: <span onclick="window.open(\'http://impackta.com/unsuscribe\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/unsuscribe</span>';
                }
                
                
                
                
                var html = '<div style="float:left; width:100%"><div style="float:left;"><img src="img/superior_sms.png" border="0"></div></div>';
                html += '<div style="float:left; width:100%; margin-left: 5px;"><div style="float:left; width: 150px; background:#E6E5EB; word-break: break-all; padding-left: 5px; padding-right: 5px; color:#000">' + texto_preview + '</div></div>';
                html += '<div style="float:left; width:100%"><div style="float:left;"><img src="img/inferior_sms.png" border="0"></div></div>';
                
                
                document.getElementById('previsualizacion_sms').innerHTML = html;
                document.getElementById('caracteres_sms').innerHTML = "(" + quedan + ")";
            }







            function buscar_departamento(buscar) {
                var n = buscar.trim().length;

                var html = "";

                if (departamentos.length > 0)
                {
                    if (n > 0)
                    {
                        for (i = 0; i < departamentos.length; i++)
                        {
                            if (departamentos[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || departamentos[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            {
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_departamento(" + i + ")\">" + departamentos[i][1] + " - " + departamentos[i][2] + "</div>"
                            }
                        }
                    }
                    else
                    {
                        document.getElementById('listado_nuevo_followup_departamento').style.display = "none";
                    }



                    if (html == "")
                    {
                        document.getElementById('listado_nuevo_followup_departamento').style.display = "none";
                    }
                    else
                    {
                        document.getElementById('listado_nuevo_followup_departamento').style.display = "block";
                        document.getElementById('listado_nuevo_followup_departamento').innerHTML = html;
                    }
                }
            }





            function seleccionar_departamento(num, origen) {
                var codigo = departamentos[num][1];
                var nombre = departamentos[num][2];


                var existe = false;
                var i = 0;

                while (i < nuevoFollowUpDepartamentos.length && existe == false)
                {
                    if (num == nuevoFollowUpDepartamentos[i][3])
                    {
                        existe = true;
                    }

                    i = i + 1;
                }


                if (existe == false)
                {
                    var dept = new Array();
                    var c = Math.floor(Math.random() * 15);

                    dept.push(colores[c]);
                    dept.push(codigo);
                    dept.push(nombre);
                    dept.push(num);

                    nuevoFollowUpDepartamentos.push(dept);
                }


                dibujar_departamentos();


                document.getElementById('nuevo_followup_departamento').value = "";
                document.getElementById('nuevo_followup_departamento').focus();
                buscar_departamento("");
            }




            function dibujar_departamentos() {
                var html = '';

                for (i = nuevoFollowUpDepartamentos.length - 1; i >= 0; i--)
                {
                    html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpDepartamentos[i][0] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpDepartamentos[i][2] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_departamento(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrarDepartamentos').innerHTML = html;
            }


            function borrar_departamento(num) {
                nuevoFollowUpDepartamentos.splice(num, 1);

                dibujar_departamentos();
            }










            function buscar_referencia(ref) {

                var existe = false;
                var i = 0;

                while (i < nuevoFollowUpReferencias.length && existe == false)
                {
                    if (ref == nuevoFollowUpReferencias[i][1])
                    {
                        existe = true;
                    }

                    i = i + 1;
                }


                if (existe == false)
                {
                    var referencia = new Array();
                    var c = Math.floor(Math.random() * 15);

                    referencia.push(colores[c]);
                    referencia.push(ref);

                    nuevoFollowUpReferencias.push(referencia);
                }


                dibujar_referencias();


                document.getElementById('nuevo_followup_referencia').value = "";
                document.getElementById('nuevo_followup_referencia').focus();
            }




            function dibujar_referencias() {
                var html = '';

                for (i = nuevoFollowUpReferencias.length - 1; i >= 0; i--)
                {
                    html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpReferencias[i][0] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpReferencias[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_referencia(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrarReferencias').innerHTML = html;
            }


            function borrar_referencia(num) {
                nuevoFollowUpReferencias.splice(num, 1);

                dibujar_referencias();
            }














            function buscar_servicio(serv) {

                var existe = false;
                var i = 0;

                while (i < nuevoFollowUpServicios.length && existe == false)
                {
                    if (serv == nuevoFollowUpServicios[i][1])
                    {
                        existe = true;
                    }

                    i = i + 1;
                }


                if (existe == false)
                {

                    var nombre = "";

                    for (x = 0; x < servicios.length; x++)
                    {
                        if (servicios[x][0] == serv)
                        {
                            nombre = servicios[x][1];
                        }
                    }

                    var servicio = new Array();
                    var c = Math.floor(Math.random() * 15);

                    servicio.push(colores[c]);
                    servicio.push(serv);
                    servicio.push(nombre);

                    nuevoFollowUpServicios.push(servicio);
                }


                dibujar_servicios();


                document.getElementById('nuevo_followup_servicios').value = "0";
            }




            function dibujar_servicios() {
                var html = '';

                for (i = nuevoFollowUpServicios.length - 1; i >= 0; i--)
                {

                    html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpServicios[i][0] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpServicios[i][2] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_servicio(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrarServicios').innerHTML = html;
            }


            function borrar_servicio(num) {
                nuevoFollowUpServicios.splice(num, 1);

                dibujar_servicios();
            }
            
            
            
            
            
            
            
            
            
            /**************************************************************
         *					CARGAR ETIQUETA EDICION ETIQUETA
         ***************************************************************/
        function cargar_etiqueta(idEtiqueta, nombre, color) {
            var etiqueta = new Array();

            etiqueta.push(idEtiqueta);
            etiqueta.push(nombre);
            etiqueta.push(color);

            nuevoFollowUpEtiquetas.push(etiqueta);

            dibujar_etiqueta("listado_nuevo_followup_etiqueta");
        }




        function cargar_etiqueta_envio(idEtiqueta, nombre, color) {
            var etiqueta = new Array();

            etiqueta.push(idEtiqueta);
            etiqueta.push(nombre);
            etiqueta.push(color);

            nuevoFollowUpEtiquetasEnvio.push(etiqueta);

            dibujar_etiqueta("listado_nuevo_followup_etiqueta_envio");
        }

        </script>
        
        <?php
        $consulta = "SELECT idProvincia FROM followupsmsmapa WHERE idFollowUp='$idFollowUp'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            if ($pos[0] == "25")
            {
                $pro = "Lleida";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "17")
            {
                $pro = "Girona";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "08")
            {
                $pro = "Barcelona";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "43")
            {
                $pro = "Tarragona";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "22")
            {
                $pro = "Huesca";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "50")
            {
                $pro = "Zaragoza";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "44")
            {
                $pro = "Teruel";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "12")
            {
                $pro = "Castellón";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "46")
            {
                $pro = "Valencia";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "03")
            {
                $pro = "Alicante";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "30")
            {
                $pro = "Murcia";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "21")
            {
                $pro = "Huelva";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "11")
            {
                $pro = "Cádiz";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "41")
            {
                $pro = "Sevilla";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "14")
            {
                $pro = "Córdoba";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "23")
            {
                $pro = "Jaén";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "29")
            {
                $pro = "Málaga";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "18")
            {
                $pro = "Granada";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "04")
            {
                $pro = "Almería";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "28")
            {
                $pro = "Madrid";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "10")
            {
                $pro = "Cáceres";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "06")
            {
                $pro = "Badajoz";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "45")
            {
                $pro = "Toledo";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "13")
            {
                $pro = "Ciudad_Real";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "02")
            {
                $pro = "Albacete";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "16")
            {
                $pro = "Cuenca";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "19")
            {
                $pro = "Guadalajara";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "42")
            {
                $pro = "Soria";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "09")
            {
                $pro = "Burgos";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "34")
            {
                $pro = "Palencia";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "40")
            {
                $pro = "Segovia";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "05")
            {
                $pro = "Ávila";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "47")
            {
                $pro = "Valladolid";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "49")
            {
                $pro = "Zamora";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "37")
            {
                $pro = "Salamanca";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "24")
            {
                $pro = "León";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "90")
            {
                $pro = "Andorra";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "26")
            {
                $pro = "La_Rioja";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "31")
            {
                $pro = "Navarra";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "20")
            {
                $pro = "Guipúzcua";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "48")
            {
                $pro = "Vizcaya";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "01")
            {
                $pro = "Álava";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "39")
            {
                $pro = "Cantabria";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "33")
            {
                $pro = "Asturias";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "27")
            {
                $pro = "Lugo";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "15")
            {
                $pro = "La_Coruña";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "36")
            {
                $pro = "Pontevedra";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "32")
            {
                $pro = "Ourense";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "07")
            {
                $pro = "Baleares";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "35")
            {
                $pro = "Las_Palmas";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "38")
            {
                $pro = "Santa_Cruz_de_Tenerife";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "91")
            {
                $pro = "Portugal";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "51")
            {
                $pro = "Ceuta";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            } elseif ($pos[0] == "52")
            {
                $pro = "Melilla";
                ?>
                <script>
                    anadirProvincia('<?php echo $pro; ?>');
                    activar('<?php echo $pro; ?>');
                </script>
                <?php
            }
        }

        

        $consulta = "SELECT fe.idEtiqueta, ce.nombre, ce.color FROM followupsmsetiquetas fe JOIN clientesetiquetas ce ON fe.idEtiqueta=ce.idEtiqueta WHERE idFollowUp='$idFollowUp'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            ?>
            <script>
                cargar_etiqueta('<?php echo $pos[0]; ?>', '<?php echo $pos[1]; ?>', '<?php echo $pos[2]; ?>');
            </script>
            <?php
        }






        $consulta = "SELECT fe.idEtiqueta, ce.nombre, ce.color FROM followupsmsetiquetasenvio fe JOIN clientesetiquetas ce ON fe.idEtiqueta=ce.idEtiqueta WHERE idFollowUp='$idFollowUp'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            ?>
            <script>
                cargar_etiqueta_envio('<?php echo $pos[0]; ?>', '<?php echo $pos[1]; ?>', '<?php echo $pos[2]; ?>');
            </script>
            <?php
        }





        $consulta = "SELECT pais FROM followupsmspaises WHERE idFollowUp='$idFollowUp'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            ?>
            <script>
                var p = new Array();
                var c = Math.floor(Math.random() * 15);

                p.push('<?php echo $pos[0]; ?>');
                p.push(colores[c]);

                nuevoFollowUpPaises.push(p);

                dibujar_paises();
            </script>
            <?php
        }









        $consulta = "SELECT referencia FROM followupsmsreferencia WHERE idFollowUp='$idFollowUp'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            ?>
            <script>
                var r = new Array();
                var c = Math.floor(Math.random() * 15);


                r.push(colores[c]);
                r.push('<?php echo $pos[0]; ?>');

                nuevoFollowUpReferencias.push(r);

                dibujar_referencias();
            </script>
            <?php
        }









        $consulta = "SELECT d.nombre, d.codigo FROM followupsmsdepartamento fd JOIN departamentos d ON d.codigo=fd.departamento WHERE fd.idFollowUp='$idFollowUp' AND d.idCliente='$idCliente'";

        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            ?>
            <script>
                var d = new Array();
                var c = Math.floor(Math.random() * 15);

                var nombre = '<?php echo $pos[0]; ?>';
                var codigo = '<?php echo $pos[1]; ?>';


                var existe = false;
                var i = 0;

                while (i < departamentos.length && existe == false)
                {
                    if (departamentos[i][1] == codigo && departamentos[i][2])
                    {
                        existe = true;

                        d.push(colores[c]);
                        d.push(codigo);
                        d.push(nombre);
                        d.push(i);

                        nuevoFollowUpDepartamentos.push(d);
                    }

                    i = i + 1;
                }


                dibujar_departamentos();
            </script>
            <?php
        }









        $consulta = "SELECT fs.idServicio, s.nombre FROM followupsmsservicios fs JOIN servicios s ON fs.idServicio=s.idServicio WHERE fs.idFollowUp='$idFollowUp'";

        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            ?>
            <script>
                var d = new Array();
                var c = Math.floor(Math.random() * 15);

                var nombre = '<?php echo $pos[1]; ?>';
                var codigo = '<?php echo $pos[0]; ?>';


                var existe = false;
                var i = 0;

                while (i < servicios.length && existe == false)
                {
                    if (servicios[i][0] == codigo)
                    {
                        existe = true;

                        d.push(colores[c]);
                        d.push(codigo);
                        d.push(nombre);

                        nuevoFollowUpServicios.push(d);
                    }

                    i = i + 1;
                }


                dibujar_servicios();
            </script>
            <?php
        }
        ?>
        <script>
            //AC-24/AC-30
            function buscarTienda(tienda) {
                if(tienda == 0){
                    return;
                }
                var existe = false;
                var i = 0;

                while (i < nuevoFollowUpTiendas.length && existe == false){
                    if (tienda == nuevoFollowUpTiendas[i][1]){
                        existe = true;
                    }
                    i = i + 1;
                }

                if (existe == false){
                    var nombre = "";
                    for (x = 0; x < tiendas.length; x++){
                        if (tiendas[x].id == tienda){
                            nombre = tiendas[x].nombre;
                        }
                    }

                    var tiendaSeleccionada = new Array();
                    var c = Math.floor(Math.random() * 15);
                    tiendaSeleccionada.push(colores[c]);
                    tiendaSeleccionada.push(tienda);
                    tiendaSeleccionada.push(nombre);
                    nuevoFollowUpTiendas.push(tiendaSeleccionada);
                }
                dibujarTienda();
                //document.getElementById('nuevo_followup_tienda_ecommerce').value = "0";
                $(".nuevo_followup_tienda_ecommerce-a li:nth-child(1)").click();
                $(".nuevo_followup_tienda_ecommerce-b").hide();
            }

            function dibujarTienda() {
                var html = '';
                for (i = nuevoFollowUpTiendas.length - 1; i >= 0; i--){
                    html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpTiendas[i][0] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpTiendas[i][2] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrarTienda(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }
                document.getElementById('mostrarTiendaEcommerce').innerHTML = html;
            }

            function borrarTienda(num) {
                nuevoFollowUpTiendas.splice(num, 1);
                dibujarTienda();
            }

            function cargarTiendasGuardadas(){
                var parametros = {"idFollowup": <?=$idFollowUp?>};
                $.ajax({
                    data: parametros,
                    url: 'cargar_follow_ecommerce_sms.php',
                    type: 'post',
                    success: function (response) {
                        nuevoFollowUpTiendas = response;
                        dibujarTienda();
                        console.log("voy")
                    }, dataType: "json"
                });
            }
            cargarTiendasGuardadas();
        </script>
        <?php include 'footer.php'; ?>
    </body>
</html>