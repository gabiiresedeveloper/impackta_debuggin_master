<?php
include('connect.php');
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="css/styles.css?ver=<?php echo rand(); ?>">            
    </head>



    <style>
        body{
            background-image:url(devoluciones/img/fondo.png);
            color:#FFF;
            margin:0px;
        }
        a:link {
            color: #FFF;
            text-decoration: none;
        }
        a:visited {
            text-decoration: none;
            color: #FFF;
        }
        a:hover {
            text-decoration: none;
            color: #FFF;
        }
        a:active {
            text-decoration: none;
            color: #FFF;
        }
    </style>


    <body>

        <?php
        if (isset($_GET["albaran"]))
        {
            $albaran = $_GET["albaran"];


            $consulta2 = "SELECT anulado, inactivo FROM albaranes WHERE serviciocompleto='$albaran' AND servicio IN ('3500', '3600')";
            $resultDir2 = mysqli_query($link, $consulta2);
            if ($pos2 = mysqli_fetch_row($resultDir2))
            {
                $anulado = $pos2[0];
                $inactivo = $pos2[1];

                if ($anulado == "1")
                {
                    ?>

                    <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                        <div style="float:left; width: 100%; text-align: center;">El albarán ya esta anulado</div>
                    </div>

                    <?php
                } else
                {
                    if ($inactivo == "0")
                    {
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                            <div style="float:left; width: 100%; text-align: center;">El albarán esta activo</div>
                        </div>

                        <?php
                    } else
                    {
                        $consulta5 = "UPDATE albaranes SET anulado='1', inactivo='0', fechaAnulado=NOW(), usuarioAnulado='comercial'  WHERE serviciocompleto='$albaran'";
                        $resultDir5 = mysqli_query($link, $consulta5);
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                            <div style="float:left; width: 100%; text-align: center;">Albarán anulado correctamente</div>
                        </div>

                        <?php
                    }
                }
            } else
            {
                ?>

                <div class="ventana" id="ventana_etiquetas" style="width:400px; height: 16px; margin-top: -8px; margin-left:-200px; padding:15px; position:absolute; color:#444; display: block">
                    <div style="float:left; width: 100%; text-align: center;">El albarán que desea rechazar no existe en impackta</div>
                </div>

                <?php
            }
        } elseif (isset($_GET["recogida"]))
        {
            $recogida = $_GET["recogida"];


            $consulta2 = "SELECT anulado, inactivo FROM recogidas WHERE idRecogida='$recogida' AND servicio IN ('3500', '3600')";
            $resultDir2 = mysqli_query($link, $consulta2);
            if ($pos2 = mysqli_fetch_row($resultDir2))
            {
                $anulado = $pos2[0];
                $inactivo = $pos2[1];

                if ($anulado == "1")
                {
                    ?>

                    <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                        <div style="float:left; width: 100%; text-align: center;">La recogida ya esta anulada</div>
                    </div>

                    <?php
                } else
                {
                    if ($inactivo == "0")
                    {
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                            <div style="float:left; width: 100%; text-align: center;">La recogida esta activa</div>
                        </div>

                        <?php
                    } else
                    {
                        $consulta5 = "UPDATE recogidas SET anulado='1', inactivo='0', fechaAnulado=NOW(), usuarioAnulado='comercial' WHERE idRecogida='$recogida'";
                        $resultDir5 = mysqli_query($link, $consulta5);
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                            <div style="float:left; width: 100%; text-align: center;">Recogida anulada correctamente</div>
                        </div>

                        <?php
                    }
                }
            } else
            {
                ?>

                <div class="ventana" id="ventana_etiquetas" style="width:400px; height: 16px; margin-top: -8px; margin-left:-200px; padding:15px; position:absolute; color:#444; display: block">
                    <div style="float:left; width: 100%; text-align: center;">La recogida que desea rechazar no existe en impackta</div>
                </div>

                <?php
            }
        } else
        {
            header("Location: https://impackta.com");
        }
        ?>
    </body>
</html>