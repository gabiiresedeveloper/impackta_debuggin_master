<?php
include 'menu_izquierda.php';
include 'menu_superior.php';



if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I")
{
    if ($_SESSION["calificacionCliente"] == "M")
    {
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
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Ecommerce</title>
        <style>
            
            
            
            .bola_numero{
                float: left; 
                background: #1AC1F0; 
                font-size: 18px; 
                font-weight: bold; 
                border-radius: 50%; 
                color: #FFF; 
                width: 21px; 
                text-align: center;
                padding: 2px;
            }

            @media screen and (max-width: 1615px){	
                #div_pedidos{
                    width:1151px;
                }
            }


            @media screen and (max-width: 1210px){	
                #div_pedidos{
                    width:754px;
                }
            }

        </style>
    </head>

    <body>


        <div class="contenido">
            <div class="titulo_menu">Manual Prestashop versión 1.7</div>

            <div class="xl" id="div_pedidos" style="min-height: calc(100vh - 286px);">
                
                <div class="titulo">
                    <div style="float:left; margin-bottom: 20px;">Descubre lo fácil que es conectar tu tienda de Prestashop a impackta siguiendo estos sencillos pasos.</div>                   
                </div>
                
                
                <div style="width:100%; float:left; margin-top: 10px;">        
                    <div class="bola_numero" style="margin-top: -5px;">1</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Clica <strong style="cursor: pointer;" onclick="window.open('https://impackta.com/descargas/prestashop/impackta.zip');">aquí</strong> para descargar el modulo.</div>
                </div>
                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">2</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Accede a la administración de tu página de Prestashop y entra en Módulos/Gestor de módulos.<br/>
                        Clica en el botón "Subir un módulo" que encuentras en la parte superior derecha y selecciona el fichero descargado en el Paso 1.  Una vez seleccionado empezará la instalación del módulo.
                    </div>
                </div>
                
                
                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_01.gif" width="100%" border="0">
                </div>
                
                
                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">3</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Para configurar las zonas/países válidos para cada tipo de servicio accede a Internacional/Ubicaciones Geográficas.<br/>
                        Crea 3 zonas nuevas, España, Portugal y Andorra, haciendo clic en el botón "Añadir nueva zona" para ir añadiendo cada una de ellas.</div>
                </div>
                
                                                                               
                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_02.gif" width="100%" border="0">
                </div>
                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">3</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">En el apartado "Países" de la misma pantalla busca España y haz clic en "Modificar".<br/>Cambia la zona "Europe" por "España". Repitiendo este paso para Portugal y Andorra.</div>
                </div>
                                
                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_03.gif" width="100%" border="0">
                </div>
                
                
                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">4</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Accede a Transporte/Transportistas para editar los tipos de transportistas para cada país.<br/>
                        Empieza por el servicio "Impackta 10 horas" haz clic en "Modificar".<br/>
                        En la pestaña "Localización de destino y gastos de envío" en "Rangos" deja solo marcada la zona España.</div>
                </div>
                
                
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 10px;">Realiza el mismo paso para los demás servicios de Impackta con las siguientes configuraciones:</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">•	Impackta 14 horas</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbspo Rango</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp• España</div>
                
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">•	Impackta 24 horas</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbspo Rango</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp• España</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp• Andorra</div>
                
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">•	Impackta Economy</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbspo Rango</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp• España</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp• Andorra</div>
                
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">•	Impackta Euro Parcel</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbspo Rango</div>
                <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp• Europa</div>
                
                
                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_04.gif" width="100%" border="0">
                </div>
                
                
                                                                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">5</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Accede al nuevo apartado Pedidos/Impackta para indicar tu código de cliente de Impackta y haz clic en "Generar" para que aparezca el código GUID. Guarda la configuración.</div>
                </div>

                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_05.gif" width="100%" border="0">
                </div>
                
                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">6</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Ahora, dentro del área cliente de impackta, accede a Mi cuenta/Configuración/Ecommerce y haz clic en el icono de Prestashop para crear una nueva tienda.</div>                    
                </div>

                <div style="width:40%; margin-left: 30%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_06.png" width="100%" border="0">
                </div>



                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">7</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Rellena los datos del “Paso 2. Configura la tienda” para poder acceder a la API: anota un nombre identificativo de tu tienda, la clave API generada en el punto 5 y escribe la url de la tienda seguida del siguiente texto /modules/impackta/portal. Por ejemplo: https://mitienda.com/modules/impackta/portal</div>                    
                </div>

                <div style="width:40%; margin-left: 30%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_07.png" width="100%" border="0">
                </div>



                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">8</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">En el apartado “Selección de servicio” anota el nombre que escogiste en tu tienda para cada servicio de envíos.<br/>Por ejemplo, si en tu tienda el servicio 24 horas figura como “Envío al día siguiente”, en este caso en el campo “Impackta 24 horas” debes anotar “Envío al día siguiente”.</div>                    
                </div>

                <div style="width:30%; margin-left: 35%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_08.png" width="100%" border="0">
                </div>



                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">9</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">En el apartado “Seguimiento” indica qué número de albarán quieres tener informado en tu tienda al grabar un envío: el de impackta o el de GLS</div>                    
                </div>

                <div style="width:30%; margin-left: 35%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_09.png" width="100%" border="0">
                </div>


                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">10</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">En el último apartado “Datos de envíos predeterminados” tienes la opción de escoger la información por defecto que aparecerá en tus envíos: peso de cada envío, número de bultos, activación del Followup email y/o sms y por último, si quieres imprimir automáticamente la etiqueta al generar los envíos. Recuerda hacer clic en “Guardar” para crear tu nueva integración.</div>                    
                </div>

                <div style="width:35%; margin-left: 30%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/prestashop_10.png" width="100%" border="0">
                </div>

                <div style="width:100%; float:left; margin-top: 30px; text-align: center;">  
                    <button class="boton" onclick="window.location.href = 'administracion.php?tipo=nuevo_prestashop';">Vincular tienda</button>
                </div>
                
            </div>
       
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>