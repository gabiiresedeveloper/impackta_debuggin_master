<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <script type="text/javascript" charset="utf-8">
            $(document).ready(function () {
                $('#tabla_productos').DataTable({
                    paging: true,
                    scrollX: true,
                    "order": [[1, "asc"]], //ordena la busqueda por la fecha
                    columnDefs: [
                        {targets: 6, "orderable": false, },
                        {targets: 7, "orderable": false, },
                        {targets: 8, "orderable": false, },
                        {targets: 9, "orderable": false, }
                    ]
                });
            });





            function desactivar_producto(id) {

                if (confirm("¿Seguro que desea desactivar el producto seleccionado?"))
                {
                    var parametros = {"id": id};

                    $.ajax({
                        data: parametros,
                        url: 'desactivar_producto.php',
                        type: 'post',
                        success: function (response) {
                            if (response[0] == false)
                            {
                                Swal.fire({
  text: "No ha sido posible desactivar el producto seleccionado."});
                            }
                            else
                            {
                                columnaProducto = 1;
                                cargar_stock(0, 40);
                                cargar_stock_tabla();
                            }
                        }, dataType: "json"
                    });
                }

            }
        </script>


        <?php
        $idCliente = $_SESSION["idCliente"];

        $seleccionPack = $_POST["seleccionPack"];

        $filtro_etiquetas = json_decode($_POST["etiquetas"], true);
        ?>


        <table id="tabla_productos" cellspacing="0" cellpadding="0" width="100%">
            <thead>
                <tr class="header" style="text-align:left">
                    <th id="tabla_productos_pack" width="30">Pack</th>
                    <th id="tabla_productos_codigo">Código</th>
                    <th id="tabla_productos_nombre">Nombre</th>
                    <th id="tabla_productos_stock">Stock</th>
                    <th id="tabla_productos_stock_min">Stock MIN</th>
                    <th id="tabla_productos_stock_max">Stock MÁX</th>
                    <th id="tabla_productos_tags">Tags</th>
                    <th id="tabla_productos_unidades" style="width:80px;">Unidades</th>
                    <th id="tabla_productos_anadir" style="width:130px;"></th>
                    <th id="tabla_productos_desativar"></th>
                </tr>
            </thead>
            <tbody>

                <?php
                $consulta = "SELECT *
                FROM (
                       SELECT mec.identificadorBulto,
                              mec.codigo,
                              mec.nombre,
                              mec.stock,
                              mec.imagen,
                              mec.adjunto,
                              mec.bloqueado,
                              mec.motivoBloqueo,
                              GROUP_CONCAT(CONCAT(ce.color, '||', ce.nombre)) as etiquetas,
                              mec.minimoStock, 
                              mec.maximoStock,
                              mec.unidadesBloqueo
                       FROM (
                              SELECT lm.identificadorBulto,
                                     lm.codigo,
                                     lm.nombre,
                                     (COUNT(*) -
                                     (
                                       SELECT IFNULL((
                                                       SELECT SUM(lsl.cantidad)
                                                       FROM logisticasalidaslineas lsl
                                                            JOIN logisticasalidas ls ON
                                                             ls.idLogisticaSalida =
                                                              lsl.idLogisticaSalida
                                                       WHERE ls.estado <> 'Denegado' AND
                                                             lsl.identificadorBulto =
                                                              lel.identificadorBulto
                                              ), 0)
                                     )) as stock,
                                     lm.imagen,
                                     lm.adjunto,
                                     lm.bloqueado,
                                     lm.motivoBloqueo, 
                                     lm.minimoStock, 
                                     lm.maximoStock,
                                     lm.unidadesBloqueo
                              FROM logisticaentradaslineas lel
                                   JOIN logisticamateriales lm ON lel.identificadorBulto =
                                    lm.identificadorBulto
                              WHERE lm.idCliente = '" . $idCliente . "' AND
                                    lel.fechaEntrada is not NULL AND
                                    lel.idLogisticaSalida is NULL
                              GROUP BY lm.identificadorBulto
                            ) as mec
                            LEFT JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto
                             = mec.identificadorBulto
                            LEFT JOIN clientesetiquetas ce ON lme.idEtiqueta = ce.idEtiqueta AND
                             ce.idCliente = '" . $idCliente . "'
                       GROUP by mec.identificadorBulto
                       UNION
                       SELECT lm.identificadorBulto,
                              lm.codigo,
                              lm.nombre,
                              0,
                              lm.imagen,
                              lm.adjunto,
                              lm.bloqueado,
                              lm.motivoBloqueo,
                              GROUP_CONCAT(CONCAT(ce.color, '||', ce.nombre)) as etiquetas, 
                              lm.minimoStock, 
                              lm.maximoStock, 
                              lm.unidadesBloqueo
                       FROM logisticamateriales lm
                            LEFT JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto
                             = lm.identificadorBulto
                            LEFT JOIN clientesetiquetas ce ON lme.idEtiqueta = ce.idEtiqueta AND
                             ce.idCliente = '" . $idCliente . "'
                       WHERE lm.idCliente = '" . $idCliente . "' AND
                             lm.estado = 'A'
                       group by lm.identificadorBulto
                     ) as tot
                ";




                for ($i = 0; $i < count($filtro_etiquetas); $i++)
                {
                    if ($filtro_etiquetas[$i][3] == 'true')
                    {
                        if (empty($consulta_etiquetas))
                        {
                            $consulta .= " JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto = tot.identificadorBulto ";
                            $consulta_etiquetas = " lme.idEtiqueta IN ('" . $filtro_etiquetas[$i][0] . "' ";
                        } else
                        {
                            $consulta_etiquetas .= " ,'" . $filtro_etiquetas[$i][0] . "' ";
                        }
                    }
                }


                if (!empty($consulta_etiquetas))
                {
                    $consulta_etiquetas .= " ) ";

                    $consulta .= " WHERE " . $consulta_etiquetas;
                }

                $consulta .= " GROUP by tot.identificadorBulto ";



                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result))
                {
                    $identificadorBulto = $pos[0];
                    $nombre = $pos[2];
                    $nombre = str_replace("'", "\'", $nombre);
                    $imagen = $pos[4];
                    $stock = $pos[3];

                    $bloqueado = $pos[6];
                    $motivoBloqueo = $pos[7];
                    
                    $unidadesBloqueo = $pos[11];
                    
                    
                    $fuenteMin = "";
                    $fuenteMax = "";
                    
                    if($pos[9] > 0 && $pos[3]<$pos[9])
                    {
                       $fuenteMin = 'font-weight: bold; color: #d41c28;'; 
                    }
                    
                    
                    if($pos[10] > 0 && $pos[3]>$pos[10] && empty($fuenteMin))
                    {
                       $fuenteMax = 'font-weight: bold; color: #784a9a;';  
                    }
                    
                    ?>
                    <tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;">
                        <td align="center"><input type="checkbox"/><label class="label"></label></td>
                        <td style="white-space:nowrap;"><?php echo $pos[1]; ?></td>
                        <td style="white-space:nowrap;">
                            <?php
                            if (!empty($pos[5]))
                            {
                                ?>
                                <div style="float:left; margin-right:10px; cursor:pointer;" onMouseMove="mostrar_title('Descargar adjunto', event.pageY, event.pageX)" onMouseOut="ocultar_title();" onclick="window.open('http://impackta.com/myImpackta/adjunto/producto/<?php echo $pos[5]; ?>')"><img src="img/adjunto2.png" width="18" height="20" /></div>
                                <?php
                            }
                            ?>

                            <div style="color:#1ac1f0; cursor:pointer; text-decoration:underline; float:left;" onclick="abrir_detalle_producto('<?php echo $pos[0]; ?>')"><?php echo $pos[2]; ?></div></td>  
                        <td style="white-space:nowrap; <?php echo $fuenteMin.$fuenteMax;?>"><?php echo $pos[3]; ?></td>  

                        <td style="white-space:nowrap;"><?php echo $pos[9]; ?></td>  
                        <td style="white-space:nowrap;"><?php echo $pos[10]; ?></td>  

                        <td style="white-space:nowrap;">
                            <?php
                            if (!empty($pos[8]))
                                $etiquetas = explode(",", $pos[8]);
                            else
                                $etiquetas = array();




                            for ($i = 0; $i < count($etiquetas); $i++)
                            {
                                $eti = explode("||", $etiquetas[$i]);
                                ?><div class="etiqueta" style="background:#<?php echo $eti[0]; ?>; cursor:default"><div style="float:left; margin-top:3px;  white-space: nowrap;"><?php echo $eti[1]; ?></div></div><?php
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($bloqueado == 1 && $stock <= $unidadesBloqueo)
                            {
                                ?>
                                <img src="img/bloqueado.png" width="20" height="20" /> Producto bloqueado
                                <?php
                            } else
                            {
                                ?>
                                <input class="input solo_numeros" type="number" name="nuevo_pedido_tabla_unidades_<?php echo $pos[0]; ?>" id="nuevo_pedido_tabla_unidades_<?php echo $pos[0]; ?>" min="1" max="<?php echo $pos[3]; ?>" style="width:60px; float:left;" value="1"/>
                                <?php
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($bloqueado == 1 && $stock <= $unidadesBloqueo)
                            {
                                echo $motivoBloqueo;
                            } else
                            {
                                ?>
                                <button class="boton" style="float:left" onclick="anadir_material(document.getElementById('nuevo_pedido_tabla_unidades_<?php echo $pos[0]; ?>').value, '<?php echo $identificadorBulto; ?>', 'producto', '<?php echo $nombre; ?>', '<?php echo $imagen; ?>');">Añadir</button>
                                <?php
                            }
                            ?>
                        </td>


                        <td>
                            <?php
                            if($pos[3] == 0 && $pos[9]>0){
                                ?><button class="boton_rojo" style="float:left;height: 30px; width: 115px;" onclick="desactivar_producto('<?php echo $pos[0];?>');">Desactivar</button>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }



                if ($seleccionPack == "false")
                {
                    /*                     * ***************************************************************
                     *
                     *                         PACKS
                     *
                     * *************************************************************** */



                    $consulta = "SELECT lp.idPack, lp.codigo, lp.nombre, lp.imagen, SUM(lm.bloqueado) 
                            FROM logisticapacks lp 
                            JOIN logisticapackslineas lpl ON lpl.idPack=lp.idPack 
                            JOIN logisticamateriales lm ON lpl.identificadorBulto=lm.identificadorBulto ";


                    $consulta_etiquetas = "";


                    for ($i = 0; $i < count($filtro_etiquetas); $i++)
                    {
                        if ($filtro_etiquetas[$i][3] == 'true')
                        {
                            if (empty($consulta_etiquetas))
                            {
                                $consulta .= " JOIN logisticapacksetiquetas lpe ON lpe.idPack = lp.idPack ";
                                $consulta_etiquetas = " lpe.idEtiqueta IN ('" . $filtro_etiquetas[$i][0] . "' ";
                            } else
                            {
                                $consulta_etiquetas .= " ,'" . $filtro_etiquetas[$i][0] . "' ";
                            }
                        }
                    }



                    $consulta .= " WHERE lp.idCliente='$idCliente' AND lp.anulado='0'  ";



                    if (!empty($consulta_etiquetas))
                    {
                        $consulta_etiquetas .= " ) ";

                        $consulta .= " AND " . $consulta_etiquetas;
                    }


                    $consulta .= " GROUP BY lp.idpack  ";


                    $result = mysqli_query($link, $consulta);
                    while ($pos = mysqli_fetch_array($result))
                    {
                        $idPack = $pos[0];
                        $bloqueado = $pos[4];
                        ?>
                        <tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;">
                            <td align="center"><input type="checkbox" checked="checked"/><label class="label"></label><div style="display:none">.</div></td>
                            <td style="white-space:nowrap;"><?php echo $pos[1]; ?></td>
                            <td style="white-space:nowrap;"><div style="color:#1ac1f0; cursor:pointer; text-decoration:underline;" onclick="abrir_detalle_pack('<?php echo $pos[0]; ?>')"><?php echo $pos[2]; ?></div></td>
                            <td>&nbsp;</td>  
                            <td>&nbsp;</td>  
                            <td>&nbsp;</td>  
                            <td style="white-space:nowrap;">
                                <?php
                                $consulta2 = "SELECT ce.nombre, ce.color FROM logisticapacksetiquetas lpe JOIN clientesetiquetas ce ON ce.idEtiqueta=lpe.idEtiqueta WHERE lpe.idPack='$idPack'";
                                $result2 = mysqli_query($link, $consulta2);
                                while ($pos2 = mysqli_fetch_array($result2))
                                {
                                    ?><div class="etiqueta" style="background:#<?php echo $pos2[1]; ?>; cursor:default; white-space:nowrap;"><div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos2[0]; ?></div></div><?php
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if ($bloqueado == 1)
                                {
                                    ?>
                                    <img src="img/bloqueado.png" width="20" height="20" /> Pack bloqueado
                                    <?php
                                } else
                                {
                                    ?>
                                    <input class="input solo_numeros" type="number" name="nuevo_pedido_tabla_pack_unidades_<?php echo $pos[0]; ?>" id="nuevo_pedido_tabla_pack_unidades_<?php echo $pos[0]; ?>" min="1" max="<?php echo $pos[3]; ?>" style="width:60px; float:left;" value="1"/>
                                    <?php
                                }
                                ?>

                            </td>
                            <td>
                                <?php
                                if ($bloqueado == 1)
                                {
                                    ?>
                                    El pack está compuesto por algún articulo bloqueado
                                    <?php
                                } else
                                {
                                    ?>
                                    <button class="boton" style="float:left" onclick="anadir_material(document.getElementById('nuevo_pedido_tabla_pack_unidades_<?php echo $pos[0]; ?>').value, '<?php echo $idPack; ?>', 'pack');">Añadir</button>
                                    <?php
                                }
                                ?>            
                            </td>


                            <td></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
