<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
	exit();
}
?>
<style>
    .div_material_1{
        margin-right:20px;
    }

    .div_material_2{
        margin-right:20px;
    }

    .div_material_3{
        margin-right:0px;
    }

    .div_material_4{
        margin-right:20px;
    }

    .div_material_5{
        margin-right:20px;
    }

    .div_material_6{
        margin-right:0px;
    }


    @media screen and (max-width: 1615px){			
        .div_material_2{
            margin-right:0px;
        }

        .div_material_3{
            margin-right:20px;
        }

        .div_material_4{
            margin-right:0px;
        }

        .div_material_6{
            margin-right:0px;
        }
    }
</style>
<?php
$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];

$desde = $_POST["desde"];
$hasta = $_POST["hasta"];
$columnaProducto = $_POST["columnaProducto"];

$buscar = $_POST["buscar"];

$filtro_etiquetas = json_decode($_POST["etiquetas"], true);

$etiquetas_filtros = array();
$filtroEtiquetasFiltros = false;

$idGrupo = 0;
$num = $columnaProducto;


$tieneMaterial = false;


$consulta = "SELECT * FROM logisticamateriales WHERE idCliente = '$idCliente' LIMIT 1";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result))
{
    //COMPRUEBO SI EL USUARIO PERTENECE A UN GRUPO
    $consulta = "SELECT idGrupo FROM clientesusuariosgrupos WHERE idUsuario='$idUsuario'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result))
    {
        $idGrupo = $pos[0];
        //SI PERTENECE A UN GRUPO BUSCO LOS TAGS FILTRADOS PARA ESE GRUPO
        $consulta = "SELECT idEtiqueta FROM logisticagrupoetiquetas WHERE idGrupo='$idGrupo'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            $filtroEtiquetasFiltros = true;

            array_push($etiquetas_filtros, $pos[0]);
        }
    } else
    {
        //COMPRUEBO SI EL USUARIO TIENE FILTROS POR TAGS
        $consulta = "SELECT idEtiqueta FROM logisticausuarioetiquetas WHERE idUsuario='$idUsuario'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            $filtroEtiquetasFiltros = true;

            array_push($etiquetas_filtros, $pos[0]);
        }
    }



    $count = "SELECT tot2.identificadorBulto,
       tot2.codigo,
       tot2.nombre,
       (
         SELECT (
                  SELECT COUNT(*)
                  FROM logisticaentradaslineas lel
                  WHERE lel.identificadorBulto = tot2.identificadorBulto AND
                        lel.fechaEntrada is NOT NULL AND
                        lel.idLogisticaSalida IS NULL
                ) -
                (
                  SELECT IFNULL((
                                  SELECT SUM(lsl.cantidad)
                                  FROM logisticasalidaslineas lsl
                                       JOIN logisticasalidas ls ON
                                        ls.idLogisticaSalida =
                                         lsl.idLogisticaSalida
                                  WHERE ls.estado <> 'Denegado' AND
                                        lsl.identificadorBulto =
                                         tot2.identificadorBulto
                         ), 0)
                )
       ) as stock,
       tot2.imagen,
       tot2.minimoStock,
       tot2.maximoStock,
       tot2.limite,
       tot2.tipo,
       tot2.adjunto,
       tot2.unidadesLogisticas,
	   tot2.bloqueado,
	   tot2.motivoBloqueo,
           tot2.unidadesBloqueo
FROM (
       SELECT lel.identificadorBulto,
              lm.codigo,
              lm.nombre,
              lm.imagen,
              lm.minimoStock,
              lm.maximoStock,
              lmp.limite,
              lmp.tipo,
              lm.adjunto,
              lm.unidadesLogisticas,
                lm.bloqueado, 
                lm.motivoBloqueo,
                lm.unidadesBloqueo
       FROM logisticaentradaslineas lel
            JOIN logisticamateriales lm ON lel.identificadorBulto =
             lm.identificadorBulto ";



    $consulta = "SELECT tot2.identificadorBulto,
       tot2.codigo,
       tot2.nombre,
       (
         SELECT (
                  SELECT COUNT(*)
                  FROM logisticaentradaslineas lel
                  WHERE lel.identificadorBulto = tot2.identificadorBulto AND
                        lel.fechaEntrada is NOT NULL AND
                        lel.idLogisticaSalida IS NULL
                ) -
                (
                  SELECT IFNULL((
                                  SELECT SUM(lsl.cantidad)
                                  FROM logisticasalidaslineas lsl
                                       JOIN logisticasalidas ls ON
                                        ls.idLogisticaSalida =
                                         lsl.idLogisticaSalida
                                  WHERE ls.estado <> 'Denegado' AND
                                        lsl.identificadorBulto =
                                         tot2.identificadorBulto
                         ), 0)
                )
       ) as stock,
       tot2.imagen,
       tot2.minimoStock,
       tot2.maximoStock,
       tot2.limite,
       tot2.tipo,
       tot2.adjunto,
       tot2.unidadesLogisticas,
	   tot2.bloqueado,
	   tot2.motivoBloqueo,
           tot2.unidadesBloqueo           
FROM (
       SELECT lel.identificadorBulto,
              lm.codigo,
              lm.nombre,
              lm.imagen,
              lm.minimoStock,
              lm.maximoStock,
              IFNULL(lmp.limite, -1) as limite,
              lmp.tipo,
              lm.adjunto,
              lm.unidadesLogisticas, 
			  lm.bloqueado,
			  lm.motivoBloqueo,
                          lm.unidadesBloqueo
       FROM logisticaentradaslineas lel
            JOIN logisticamateriales lm ON lel.identificadorBulto =
             lm.identificadorBulto ";


    $consultaFiltro = "";


    $consultaFiltro = $consultaFiltro . " LEFT JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto=lm.identificadorBulto LEFT JOIN clientesetiquetas ce ON lme.idEtiqueta=ce.idEtiqueta AND ce.idCliente='$idCliente'";

    $consultaFiltro = $consultaFiltro . " LEFT JOIN logisticamaterialespermisos lmp ON lmp.identificadorBulto=lm.identificadorBulto AND lmp.idUsuario='$idUsuario' ";

    $consultaFiltro = $consultaFiltro . " WHERE lm.idCliente = '$idCliente' AND lel.fechaEntrada is not NULL AND lel.idLogisticaSalida is NULL ";


    $entran = "";

    if ($filtroEtiquetasFiltros == true)
    {
        for ($i = 0; $i < count($etiquetas_filtros); $i++)
        {
            if ($i == 0)
                $entran = " AND(lme.idEtiqueta='" . $etiquetas_filtros[$i] . "'";
            else
                $entran = $entran . " OR lme.idEtiqueta='" . $etiquetas_filtros[$i] . "'";
        }

        $entran = $entran . ")";

        $consultaFiltro = $consultaFiltro . " " . $entran;
    }



    if (!empty($buscar))
    {
        $consultaFiltro = $consultaFiltro . " AND (lm.codigo LIKE '%$buscar%' OR lm.nombre LIKE '%$buscar%' OR ce.nombre LIKE '%$buscar%') ";
    }

    $consultaFiltro .= " GROUP BY lel.identificadorBulto ORDER BY lm.codigo) as tot2 ";








    $consulta_etiquetas = "";


    for ($i = 0; $i < count($filtro_etiquetas); $i++)
    {
        if ($filtro_etiquetas[$i][3] == 'true')
        {
            if (empty($consulta_etiquetas))
            {
                $consultaFiltro .= " JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto = tot2.identificadorBulto ";
                $consulta_etiquetas = " WHERE lme.idEtiqueta IN ('" . $filtro_etiquetas[$i][0] . "' ";
            } else
            {
                $consulta_etiquetas .= " ,'" . $filtro_etiquetas[$i][0] . "' ";
            }
        }
    }



    if (!empty($consulta_etiquetas))
    {
        $consulta_etiquetas .= " ) ";

        $consultaFiltro .= $consulta_etiquetas;
    }





    $consultaFiltro .= " HAVING stock > 0 ";


    $count = $count . $consultaFiltro;

    $consultaFiltro = $consultaFiltro . "  LIMIT $desde, $hasta";

    $consulta = $consulta . $consultaFiltro;


    $result = mysqli_query($link, $count);
    $count = $result->num_rows;
    
    
    
    

    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result))
    {
        $identificadorBulto = $pos[0];
        $stock = $pos[3];
        $tieneMaterial = true;



        $bloqueado = $pos[11];
        $motivoBloqueo = $pos[12];
        $unidadesBloqueo = $pos[13];



        if (!empty($buscar))
        {
            $consulta5 = "SELECT COUNT(*) FROM logisticamaterialesetiquetas lme JOIN clientesetiquetas ce ON ce.idEtiqueta=lme.idEtiqueta WHERE lme.identificadorBulto='$identificadorBulto' AND ce.nombre LIKE '%$buscar%'";
            $result5 = mysqli_query($link, $consulta5);
            while ($pos5 = mysqli_fetch_array($result5))
            {
                $te = $pos5[0];

                if ($te > 1)
                    $stock = $stock / $te;
            }
        }
        ?>
        <div class="div_material_<?php echo $num; ?>" style="float:left; width:367px; margin-bottom:40px;">
            <div style="float:left; position:absolute; cursor:pointer; margin-left:330px; margin-top:10px;" onclick="window.open('https://www.impackta.com/myImpackta/img/producto/<?php echo $pos[4]; ?>');"><img src="img/lupa.png" width="29" height="20" /></div>
            <div onclick="abrir_detalle_producto('<?php echo $pos[0]; ?>')" style="float:left; width:100%; height:200px; background-repeat: no-repeat; background-size: contain; background-position: 50%; cursor:pointer; <?php
            if (!empty($pos[4]))
            {
                ?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos[4] . "?ver=" . rand(); ?>); <?php
                 } else
                 {
                     ?>  background-image:url(img/sin_imagen.png) <?php } ?>"></div>

            <div style="float:left; width:100%; background:#f0f0f1">
                <?php
                if (!empty($pos[9]))
                {
                    ?>
                    <div style="float:left; margin-top:11px; margin-left:10px; margin-right:5px; cursor:pointer;" onMouseMove="mostrar_title('Descargar adjunto', event.pageY, event.pageX)" onMouseOut="ocultar_title();" onclick="window.open('https://impackta.com/myImpackta/adjunto/producto/<?php echo $pos[9]; ?>')"><img src="img/adjunto2.png" width="18" height="20" /></div>
                    <?php
                }
                ?>

                <div style="float:left; width:calc(100% - 95px); font-family:'negrita', 'negritaIE'; margin-top:15px; margin-left:10px; overflow:hidden; height: 16px;"><?php echo $pos[2]; ?></div>

                <?php
                if (empty($pos[9]))
                {
                    ?>
                    <div style="float:left; width:30px;">&nbsp;</div>
                    <?php
                }
                ?>

                <div style="float:left; width: 45px; color: rgb(26, 193, 240); margin-top: 15px; cursor:pointer" onclick="abrir_detalle_producto('<?php echo $pos[0]; ?>')">+ info</div>
                <div style="float:left; width:100%; margin-top:10px; margin-left:10px;">
                    <div style="float:left;"><?php echo "Ref. " . $pos[1]; ?></div>
                    <?php
                    if ($pos[10] > 1)
                    {
                        ?><div style="float:left; margin-left:10px; background:#1ac1f0; color:#FFF; padding-left:3px; padding-right:3px;"><?php echo "Cajas de " . $pos[10] . " un"; ?></div><?php
                    }
                    ?>
                </div>



                <div style="float:left; width:100%;margin-top:10px;">
                    <div style="float:left; width:50px; margin-left:10px; font-size:12px;"><?php echo $stock; ?>un</div>
                    <?php
                    if ($pos[6] > 0)
                    {
                        $minimo = $pos[5];
                        $maximo = $pos[6];
                        $largo = ($stock * 297) / $maximo;

                        $color = "#1AC1F0";

                        if ($stock <= $minimo)
                            $color = "#EA7777";
                        elseif ($stock > $maximo)
                        {
                            $color = "#784a9a";
                            $largo = 297;
                        } elseif ($stock == $maximo)
                            $color = "#b4d143";


                        if ($color == "#1AC1F0")
                        {
                            $media = ($stock * 100) / $maximo;

                            if ($media < 25)
                                $color = "#ffc900";
                        }
                        ?>
                        <div style="float:left; width:297px; background:#C8C9CB; height:10px; margin-top: 3px;">
                            <div style="float:left; height:10px; width:<?php echo $largo; ?>px; background:<?php echo $color; ?>"></div>
                        </div>
                        <?php
                    }
                    ?>
                </div>




                <?php
                $message = false;

                if ($bloqueado == 0)
                {
                    if ($idGrupo != 0)
                    {
                        $consulta2 = "SELECT limite, tipo FROM logisticamaterialespermisosgrupo WHERE identificadorBulto='$identificadorBulto' AND idGrupo='$idGrupo'";
                        $result2 = mysqli_query($link, $consulta2);
                        if ($pos2 = mysqli_fetch_array($result2))
                        {
                            $message = true;
                            ?>
                            <div style = "float:left; width:100%;margin-top:10px; background:#1ac1f0; color:#FFF;">
                                <div style = "float:left; margin-left: 10px; padding-top: 3px; padding-bottom: 3px;"><img src = "img/alerta.png" width = "20" height = "20"></div>
                                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left: 10px; margin-top: 4px;"><?php echo 'Limitado ' . $pos2[0] . " " . $pos2[1]; ?></div>
                            </div>                                      
                            <?php
                        }
                    } else
                    {
                        if ($pos[7] >= 0)
                        {
                            $message = true;
                            ?>
                            <div style = "float:left; width:100%;margin-top:10px; background:#1ac1f0; color:#FFF;">
                                <div style = "float:left; margin-left: 10px; padding-top: 3px; padding-bottom: 3px;"><img src = "img/alerta.png" width = "20" height = "20"></div>
                                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left: 10px; margin-top: 4px;"><?php echo 'Limitado ' . $pos[7] . " " . $pos[8]; ?></div>
                            </div> 
                            <?php
                        }
                    }
                }


                if ($message == false)
                {
                    ?>
                    <div style = "float:left; width:100%;margin-top:10px; height: 26px;">  </div> 
                    <?php
                }
                ?>




                <div style = "float:left; width:calc(100% - 10px); margin-top:10px; margin-left:10px; height:30px; overflow:auto;">
                    <?php
                    $consulta2 = "SELECT ce.nombre, ce.color FROM logisticamaterialesetiquetas lme JOIN clientesetiquetas ce ON ce.idEtiqueta=lme.idEtiqueta WHERE lme.identificadorBulto='$identificadorBulto'";
                    $result2 = mysqli_query($link, $consulta2);
                    while ($pos2 = mysqli_fetch_array($result2))
                    {
                        ?><div class="etiqueta" style="background:#<?php echo $pos2[1]; ?>; cursor:default"><div style="float:left; margin-top:3px"><?php echo $pos2[0]; ?></div></div><?php
                    }
                    ?>
                </div>



                <?php
                               
                if ($bloqueado == 1 && $stock <= $unidadesBloqueo)
                {
                    ?>
                    <div style="width:calc(100% - 20px); height:50px; background:#f0f0f1; float:left; padding-left:10px; padding-right:10px;">
                        <strong>Producto bloqueado: </strong><?php echo $motivoBloqueo; ?>
                    </div>
                    <?php
                }
                else {
                    ?>
                    <button class="boton" style="float:right; margin-left:20px; margin-right:10px; margin-bottom:10px;" onclick="anadir_material(document.getElementById('nuevo_pedido_unidades_<?php echo $pos[0]; ?>').value, '<?php echo $identificadorBulto; ?>', 'producto');">Añadir</button>
                    <input class="input solo_numeros" type="number" name="nuevo_pedido_unidades_<?php echo $pos[0]; ?>" id="nuevo_pedido_unidades_<?php echo $pos[0]; ?>" min="1" max="<?php echo $pos[3]; ?>" style="width:60px; float:left; margin-left: 10px; margin-top: 5px;" value="1"/>
                    <?php
                }
                
                ?>




            </div>
        </div>
        <?php
        $num = $num + 1;

        if ($num == 7)
            $num = 1;
    }



    /*     * ***************************************************************
     *
     *                         PACKS
     *
     * *************************************************************** */


    if ($desde == 0)
    {

        $consulta = "SELECT lp.idPack, lp.codigo, lp.nombre, lp.imagen, SUM(lm.bloqueado) FROM logisticapacks lp JOIN logisticapackslineas lpl ON lpl.idPack=lp.idPack JOIN logisticamateriales lm ON lpl.identificadorBulto=lm.identificadorBulto";

        if ($filtroEtiquetasFiltros == true && empty($buscar))
        {
            $consulta = $consulta . " JOIN logisticapacksetiquetas lpe ON lp.idPack=lpe.idPack ";
        } else if (!empty($buscar))
        {
            $consulta = $consulta . " LEFT JOIN logisticapacksetiquetas lpe ON lp.idPack=lpe.idPack LEFT JOIN clientesetiquetas ce ON lpe.idEtiqueta=ce.idEtiqueta AND ce.idCliente='$idCliente'";
        }

        $consulta = $consulta . "  WHERE lp.idCliente='$idCliente' AND lp.anulado='0' ";


        $entran = "";

        if ($filtroEtiquetasFiltros == true)
        {
            for ($i = 0; $i < count($etiquetas_filtros); $i++)
            {
                if ($i == 0)
                    $entran = " AND (lpe.idEtiqueta='" . $etiquetas_filtros[$i] . "'";
                else
                    $entran = $entran . " OR lpe.idEtiqueta='" . $etiquetas_filtros[$i] . "'";
            }

            $entran = $entran . ")";

            $consulta = $consulta . " " . $entran;
        }



        if (!empty($buscar))
        {
            $consulta = $consulta . " AND (lp.codigo LIKE '%$buscar%' OR lp.nombre LIKE '%$buscar%') ";
        }


        $consulta = $consulta . " GROUP BY lp.idPack ";



        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result))
        {
            $tieneMaterial = true;

            $idPack = $pos[0];

            $bloqueado = $pos[4];
            ?>
            <div class="div_material_<?php echo $num; ?>" style="float:left; width:367px; margin-bottom:40px;">
                <div style="float:left; position:absolute; cursor:pointer; margin-left:330px; margin-top:10px;" onclick="window.open('https://www.impackta.com/myImpackta/img/packs/<?php echo $pos[3]; ?>');"><img src="img/lupa.png" width="29" height="20" /></div>
                <div onclick="abrir_detalle_pack('<?php echo $pos[0]; ?>')" style="float:left; width:100%; height:200px; background-repeat: no-repeat; background-size: contain; background-position: 50%; cursor:pointer; <?php
                if (!empty($pos[3]))
                {
                    ?> background-image:url(https://www.impackta.com/myImpackta/img/packs/<?php echo $pos[3] . "?ver=" . rand(); ?>); <?php
                     } else
                     {
                         ?> background-image:url(img/sin_imagen.png) <?php } ?>"></div>

                <div style="float:left; width:100%; background:#f0f0f1;">
                    <div style="float:left; width:calc(100% - 60px); font-family:'negrita', 'negritaIE'; margin-top:15px; margin-left:10px; overflow:hidden;    height: 16px;">Pack <?php echo $pos[2]; ?></div>
                    <div style="float:left; width: 45px; color: rgb(26, 193, 240); margin-top: 15px; cursor:pointer" onclick="abrir_detalle_pack('<?php echo $pos[0]; ?>')">+ info</div>
                    <div style="float:left; width:100%; margin-top:10px; margin-left:10px;"><?php echo $pos[1]; ?></div>




                    <div style="float:left; width:100%;margin-top:35px; background:#1ac1f0; color:#FFF;">
                        <div style="float:left; margin-left: 10px; padding-top: 3px; padding-bottom: 3px;"><img src="img/alerta.png" width="20" height="20"></div>
                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left: 10px; margin-top: 4px;">Limitado según contenido</div>
                    </div>




                    <div style="float:left; width:calc(100% - 10px); margin-top:10px; margin-left:10px; height:30px; overflow:auto;">
                        <?php
                        $consulta2 = "SELECT ce.nombre, ce.color FROM logisticapacksetiquetas lpe JOIN clientesetiquetas ce ON ce.idEtiqueta=lpe.idEtiqueta WHERE lpe.idPack='$idPack'";
                        $result2 = mysqli_query($link, $consulta2);
                        while ($pos2 = mysqli_fetch_array($result2))
                        {
                            ?><div class="etiqueta" style="background:#<?php echo $pos2[1]; ?>; cursor:default"><div style="float:left; margin-top:3px"><?php echo $pos2[0]; ?></div></div><?php
                        }
                        ?>
                    </div>



                    <?php
                    if ($bloqueado == 1)
                    {
                        ?>
                        <div style="width:calc(100% - 20px); padding-left:10px; padding-right:10px; height:50px; float:left;"><strong>El pack está compuesto por algún articulo bloqueado</strong></div>
                        <?php
                    } else
                    {
                        ?>
                        <button class="boton" style="float:right; margin-left:20px; margin-right:10px; margin-bottom:10px;" onclick="anadir_material(document.getElementById('nuevo_pedido_pack_unidades_<?php echo $pos[0]; ?>').value, '<?php echo $idPack; ?>', 'pack');">Añadir</button>
                        <input class="input solo_numeros" type="number" name="nuevo_pedido_pack_unidades_<?php echo $pos[0]; ?>" id="nuevo_pedido_pack_unidades_<?php echo $pos[0]; ?>" min="1" max="<?php echo $pos[3]; ?>" style="width:60px; float:left; margin-left: 10px; margin-top: 5px;" value="1"/>
                        <?php
                    }
                    ?>





                </div>               
            </div>
            <?php
            $num = $num + 1;

            if ($num == 7)
                $num = 1;
        }
    }



    if ($tieneMaterial == false)
    {
        ?>
        <script>
            var html = "<div style='float:left; width:100%; margin-top:125px; text-align:center'><img src='img/alerta3.png' width='79' height='79' /></div>";
            html = html + "<div style='float:left; width:100%; margin-top:25px; margin-bottom:10px; text-align:center; font-family:\"negrita\"; font-size: 18px'>No hay stock<br />de ningún producto</div>";

            document.getElementById('mostrar_stock').innerHTML = html;
        </script>
        <?php
    } else
    {
        if ($hasta < $count)
        {
            $desde = $hasta;
            $hasta = $hasta + 40;
            ?>
            <button id="boton_cargar_mas_<?php echo $desde; ?>" class="boton" style="float:left; width:100%;" onclick="document.getElementById('boton_cargar_mas_<?php echo $desde; ?>').style.display = 'none';
                                cargar_stock(<?php echo $desde; ?>, <?php echo $hasta; ?>);">Cargar más productos</button>
                    <?php
                }
                ?>
        <script>
            columnaProducto =<?php echo $num; ?>;
        </script>
        <?php
    }
} else
{
    ?>
    <script>
        document.getElementById('div_stock').style.display = "none";
        document.getElementById('div_pedidos').style.display = "none";
        document.getElementById('contratar_logistica').style.display = "block";
    </script>    
    <?php
}
?>
