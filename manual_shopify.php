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
            <div class="titulo_menu">Manual Shopify</div>

            <div class="xl" id="div_pedidos" style="min-height: calc(100vh - 286px);">


                <div class="titulo">
                    <div style="float:left; margin-bottom: 20px;">Descubre lo fácil que es conectar tu tienda de Shopify a impackta siguiendo estos sencillos pasos.</div>                   
                </div>




                <div style="width:100%; float:left; margin-top: 10px;">        
                    <div class="bola_numero" style="margin-top: -5px;">1</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Crear aplicación en Shopify
                    </div>
                </div>

                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <video width="100%" controls>
                    <source src="./img/manuales_ecommerce/Shopify_1_de_3.mp4" type="video/mp4">
                        No puede ver videos con su actual navegador.
                    </video>
                </div>


                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">2</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Crear servicios en Shopify
                    </div>
                </div>

                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <video width="100%" controls>
                    <source src="./img/manuales_ecommerce/Shopify_2_de_3.mp4" type="video/mp4">
                        No puede ver videos con su actual navegador.
                    </video>
                </div>




                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">3</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Crear tienda en impackta y vincularla con Shopify
                    </div>
                </div>

                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <video width="100%" controls>
                    <source src="./img/manuales_ecommerce/Shopify_3_de_3.mp4" type="video/mp4">
                        No puede ver videos con su actual navegador.
                    </video>
                </div>



                

                <div style="width:100%; float:left; margin-top: 30px; text-align: center;">  
                    <button class="boton" onclick="window.location.href = 'administracion.php?tipo=nuevo_shopify';">Vincular tienda</button>
                </div>
            </div>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>