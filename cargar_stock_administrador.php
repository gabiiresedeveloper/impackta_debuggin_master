<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"])) {
    exit();
}
?>
<style>
    .div_material_1 {
        margin-right: 20px;
    }

    .div_material_2 {
        margin-right: 20px;
    }

    .div_material_3 {
        margin-right: 20px;
    }

    .div_material_4 {
        margin-right: 0px;
    }

    .div_material_5 {
        margin-right: 20px;
    }

    .div_material_6 {
        margin-right: 20px;
    }

    .div_material_7 {
        margin-right: 20px;
    }

    .div_material_8 {
        margin-right: 0px;
    }

    .div_material_9 {
        margin-right: 20px;
    }

    .div_material_10 {
        margin-right: 20px;
    }

    .div_material_11 {
        margin-right: 20px;
    }

    .div_material_12 {
        margin-right: 0px;
    }


    @media screen and (max-width: 1615px) {
        .div_material_3 {
            margin-right: 0px;
        }

        .div_material_4 {
            margin-right: 20px;
        }

        .div_material_6 {
            margin-right: 0px;
        }

        .div_material_7 {
            margin-right: 20px;
        }

        .div_material_8 {
            margin-right: 20px;
        }

        .div_material_9 {
            margin-right: 0px;
        }
    }



    @media screen and (max-width: 1210px) {
        .div_material_2 {
            margin-right: 0px;
        }

        .div_material_3 {
            margin-right: 20px;
        }

        .div_material_4 {
            margin-right: 0px;
        }

        .div_material_8 {
            margin-right: 0px;
        }

        .div_material_9 {
            margin-right: 20px;
        }

        .div_material_10 {
            margin-right: 0px;
        }
    }
</style>
<?php
$idCliente = $_SESSION["idCliente"];

$buscar = $_POST["buscar"];
$seleccionPack = $_POST["seleccionPack"];
$desde = $_POST["desde"];
$hasta = $_POST["hasta"];
$columnaProducto = $_POST["columnaProducto"];

$filtro_etiquetas = json_decode($_POST["etiquetas"], true);




$consulta = "SELECT * FROM logisticamateriales WHERE idCliente = '$idCliente' LIMIT 1";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $num = $columnaProducto;


    $consulta = "SELECT * 
	FROM (
	SELECT tot2.identificadorBulto,
		   tot2.codigo,
		   tot2.nombre,
		   (
			 SELECT (
					  SELECT COUNT(*)
					  FROM logisticaentradaslineas lel
					  WHERE lel.identificadorBulto = tot2.identificadorBulto AND lel.fechaEntrada is NOT NULL AND lel.idLogisticaSalida IS NULL
					) -
					(
					  SELECT IFNULL((
									  SELECT SUM(lsl.cantidad)
									  FROM logisticasalidaslineas lsl
										   JOIN logisticasalidas ls ON ls.idLogisticaSalida = lsl.idLogisticaSalida
									  WHERE ls.estado <> 'Denegado' AND	lsl.identificadorBulto = tot2.identificadorBulto
							 ), 0)
					)
		   ) as stock,
		   tot2.imagen,
		   tot2.minimoStock,
		   tot2.maximoStock,
		   tot2.adjunto,
		   tot2.unidadesLogisticas,
		   tot2.bloqueado,
		   tot2.motivoBloqueo,
		   GROUP_CONCAT(CONCAT(ce.color,'||',ce.nombre)) as etiquetas,
                   tot2.unidadesBloqueo, 
                   (SELECT COUNT(*) FROM logisticamaterialesnotas lmn WHERE lmn.identificadorBulto=tot2.identificadorBulto) as notas 
	FROM (
		   SELECT lm.identificadorBulto,
				  lm.codigo,
				  lm.nombre,
				  lm.imagen,
				  lm.minimoStock,
				  lm.maximoStock,
				  lm.adjunto,
				  lm.unidadesLogisticas,
				  lm.bloqueado,
				  lm.motivoBloqueo,
                                  lm.unidadesBloqueo
		   FROM logisticaentradaslineas lel
				JOIN logisticamateriales lm ON lel.identificadorBulto = lm.identificadorBulto
		   WHERE lm.idCliente = '" . $idCliente . "' AND
				 lel.fechaEntrada is not NULL AND
				 lel.idLogisticaSalida is NULL
		   GROUP BY lm.identificadorBulto
		 ) as tot2
		 
		 LEFT JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto = tot2.identificadorBulto
		 LEFT JOIN clientesetiquetas ce ON lme.idEtiqueta = ce.idEtiqueta AND ce.idCliente = '" . $idCliente . "'
		 
		 GROUP by tot2.identificadorBulto
		 
		 
		 
		 UNION
		   
		   
		   
		   
		   
		   SELECT lm.identificadorBulto,
				  lm.codigo,
				  lm.nombre,
				  0,
				  lm.imagen,
				  lm.minimoStock,
				  lm.maximoStock,
				  lm.adjunto,
				  lm.unidadesLogisticas,
				  lm.bloqueado,
				  lm.motivoBloqueo, 
				  GROUP_CONCAT(CONCAT(ce.color,'||',ce.nombre)) as etiquetas,
                                  lm.unidadesBloqueo, 
                                  (SELECT COUNT(*) FROM logisticamaterialesnotas lmn WHERE lmn.identificadorBulto=lm.identificadorBulto) as notas 
		   FROM logisticamateriales lm         
		   LEFT JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto = lm.identificadorBulto
		 LEFT JOIN clientesetiquetas ce ON lme.idEtiqueta = ce.idEtiqueta AND ce.idCliente = '" . $idCliente . "'   
		   WHERE lm.idCliente = '" . $idCliente . "' AND
				 lm.estado = 'A'
				 
				 GROUP by lm.identificadorBulto
				 ) as tot ";



    $consulta_etiquetas = "";


    for ($i = 0; $i < count($filtro_etiquetas); $i++) {
        if ($filtro_etiquetas[$i][3] == 'true') {
            if (empty($consulta_etiquetas)) {
                $consulta .= " JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto = tot.identificadorBulto ";
                $consulta_etiquetas = " lme.idEtiqueta IN ('" . $filtro_etiquetas[$i][0] . "' ";
            } else {
                $consulta_etiquetas .= " ,'" . $filtro_etiquetas[$i][0] . "' ";
            }
        }
    }


    $consulta .= " WHERE 1=1 ";

    if (!empty($buscar)) {
        $consulta .= " AND (tot.codigo LIKE '%$buscar%' OR tot.nombre LIKE '%$buscar%') ";
    }




    if (!empty($consulta_etiquetas)) {
        $consulta_etiquetas .= " ) ";

        $consulta .= " AND " . $consulta_etiquetas;
    }







    $consulta .= " GROUP by tot.identificadorBulto ORDER BY tot.codigo ";


    $result = mysqli_query($link, $consulta);
    $count = $result->num_rows;


    $consulta .= " LIMIT $desde, $hasta";





    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $identificadorBulto = $pos[0];
        $nombre = $pos[2];
        $nombre = str_replace("'", "\'", $nombre);
        $imagen = $pos[4];
        $stock = $pos[3];

        $bloqueado = $pos[9];
        $motivoBloqueo = $pos[10];
        $unidadesBloqueo = $pos[12];

        $margen = 80;
?>
        <div class="div_material_<?php echo $num; ?>" style="float:left; width:367px; margin-bottom:40px;">
            <div style="float:left; position:absolute; cursor:pointer; margin-left:330px; margin-top:10px;" onclick="window.open('https://www.impackta.com/myImpackta/img/producto/<?php echo $pos[4]; ?>');"><img src="img/lupa.png" width="29" height="20" /></div>
            <div onclick="abrir_detalle_producto('<?php echo $pos[0]; ?>')" style="float:left; width:100%; height:200px; background-repeat: no-repeat; background-size: contain; background-position: 50%; cursor:pointer; <?php
                                                                                                                                                                                                                            if (!empty($pos[4])) {
                                                                                                                                                                                                                            ?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos[4] . "?ver=" . rand(); ?>); <?php
                                                                                                                                                                                                                                                                                                                                                } else {
                                                                                                                                                                                                                                                                                                                                                    ?>  background-image:url(img/sin_imagen.png) <?php } ?>">
            </div>

            <div style="float:left; width:100%; background:#f0f0f1">
                <?php
                if (!empty($pos[7])) {
                    $margen = $margen + 32;
                ?>
                    <div style="float:left; margin-top:11px; margin-left:10px; margin-right:5px; cursor:pointer;" onMouseMove="mostrar_title('Descargar adjunto', event.pageY, event.pageX)" onMouseOut="ocultar_title();" onclick="window.open('https://impackta.com/myImpackta/adjunto/producto/<?php echo $pos[7]; ?>')"><img src="img/adjunto2.png" width="18" height="20" /></div>
                <?php
                }
                ?>



                <?php
                if ($pos[13] > 0) {
                    $margen = $margen + 32;
                ?>
                    <div style="float:left; margin-top:11px; margin-left:10px; margin-right:5px;" onMouseMove="mostrar_title('<?php echo $pos[13]; ?> nota/s', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/notas.png" height="20" /></div>
                <?php
                }
                ?>



                <div style="float:left; width:calc(100% - <?php echo $margen; ?>px); font-family:'negrita', 'negritaIE'; margin-top:15px; margin-left:10px; overflow:hidden; height: 16px;"><?php echo $pos[2]; ?></div>


                <div style="float:left; width: 45px; color: rgb(26, 193, 240); margin-top: 15px; margin-left: 20px; cursor:pointer" onclick="abrir_detalle_producto('<?php echo $pos[0]; ?>')">+ info</div>
                <div style="float:left; width:100%; margin-top:10px; margin-left:10px;">
                    <div style="float:left;"><?php echo "Ref. " . $pos[1]; ?></div>
                    <?php
                    if ($pos[8] > 1) {
                    ?><div style="float:left; margin-left:10px; background:#1ac1f0; color:#FFF; padding-left:3px; padding-right:3px;"><?php echo "Cajas de " . $pos[8] . " un"; ?></div><?php
                                                                                                                                                                                    }
                                                                                                                                                                                        ?>
                </div>

                <div style="float:left; width:100%;margin-top:10px;">
                    <div style="float:left; width:50px; margin-left:10px; font-size:12px;"><?php echo $stock; ?>un</div>
                    <?php
                    if ($pos[6] > 0) {
                        $minimo = $pos[5];
                        $maximo = $pos[6];
                        $largo = ($stock * 297) / $maximo;

                        $color = "#1AC1F0";

                        if ($stock <= $minimo)
                            $color = "#EA7777";
                        elseif ($stock > $maximo) {
                            $color = "#784a9a";
                            $largo = 297;
                        } elseif ($stock == $maximo)
                            $color = "#b4d143";


                        if ($color == "#1AC1F0") {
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


                <div style="float:left; width:calc(100% - 10px); margin-top:20px; margin-left:10px; height:30px; overflow:auto;">
                    <?php
                    if (!empty($pos[11]))
                        $etiquetas = explode(",", $pos[11]);
                    else
                        $etiquetas = array();




                    for ($i = 0; $i < count($etiquetas); $i++) {
                        $eti = explode("||", $etiquetas[$i]);
                    ?><div class="etiqueta" style="background:#<?php echo $eti[0]; ?>; cursor:default">
                            <div style="float:left; margin-top:3px;  white-space: nowrap;"><?php echo $eti[1]; ?></div>
                        </div><?php
                            }
                                ?>
                </div>

                <?php

                if ($bloqueado == 1 && $stock <= $unidadesBloqueo) {
                ?>
                    <div style="width:calc(100% - 20px); height:50px; background:#f0f0f1; float:left; padding-left:10px; padding-right:10px;">
                        <strong>Producto bloqueado: </strong><?php echo $motivoBloqueo; ?>
                    </div>
                <?php
                } else {
                ?>
                    <button class="boton" style="float:right; margin-left:20px; margin-right:10px; margin-bottom:10px;" onclick="anadir_material(document.getElementById('nuevo_pedido_unidades_<?php echo $pos[0]; ?>').value, '<?php echo $identificadorBulto; ?>', 'producto', '<?php echo $nombre; ?>', '<?php echo $imagen; ?>');">Añadir</button>
                    <input class="input solo_numeros" type="number" name="nuevo_pedido_unidades_<?php echo $pos[0]; ?>" id="nuevo_pedido_unidades_<?php echo $pos[0]; ?>" min="1" max="<?php echo $pos[3]; ?>" style="width:60px; float:right; margin-top: 5px;" value="1" />
                <?php
                }
                ?>
            </div>
        </div>
        <?php
        $num = $num + 1;

        if ($num == 13)
            $num = 1;
    }



    if ($seleccionPack == "false" && $desde == 0) {
        /*         * ***************************************************************
         *
         *                         PACKS
         *
         * *************************************************************** */



        $consulta = "SELECT lp.idPack, lp.codigo, lp.nombre, lp.imagen, SUM(lm.bloqueado) 
                FROM logisticapacks lp 
                JOIN logisticapackslineas lpl ON lpl.idPack=lp.idPack 
                JOIN logisticamateriales lm ON lpl.identificadorBulto=lm.identificadorBulto ";


        $consulta_etiquetas = "";


        for ($i = 0; $i < count($filtro_etiquetas); $i++) {
            if ($filtro_etiquetas[$i][3] == 'true') {
                if (empty($consulta_etiquetas)) {
                    $consulta .= " JOIN logisticapacksetiquetas lpe ON lpe.idPack = lp.idPack ";
                    $consulta_etiquetas = " lpe.idEtiqueta IN ('" . $filtro_etiquetas[$i][0] . "' ";
                } else {
                    $consulta_etiquetas .= " ,'" . $filtro_etiquetas[$i][0] . "' ";
                }
            }
        }


        $consulta .= "  WHERE lp.idCliente='$idCliente' AND lp.anulado='0' ";

        if (!empty($buscar)) {
            $consulta .= " AND (lp.codigo LIKE '%$buscar%' OR lp.nombre LIKE '%$buscar%') ";
        }



        if (!empty($consulta_etiquetas)) {
            $consulta_etiquetas .= " ) ";

            $consulta .= " AND " . $consulta_etiquetas;
        }
        $consulta .= " GROUP BY lp.idPack ";

        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $idPack = $pos[0];
            $bloqueado = $pos[4];
        ?>
            <div class="div_material_<?php echo $num; ?>" style="float:left; width:367px; margin-bottom:40px;">
                <div style="float:left; position:absolute; cursor:pointer; margin-left:330px; margin-top:10px;" onclick="window.open('https://www.impackta.com/myImpackta/img/packs/<?php echo $pos[3]; ?>');"><img src="img/lupa.png" width="29" height="20" /></div>
                <div onclick="abrir_detalle_pack('<?php echo $pos[0]; ?>')" style="float:left; width:100%; height:200px; background-repeat: no-repeat; background-size: contain; background-position: 50%; cursor:pointer; <?php
                                                                                                                                                                                                                            if (!empty($pos[3])) {
                                                                                                                                                                                                                            ?> background-image:url(https://www.impackta.com/myImpackta/img/packs/<?php echo $pos[3] . "?ver=" . rand(); ?>); <?php
                                                                                                                                                                                                                                                                                                                                            } else {
                                                                                                                                                                                                                                                                                                                                                ?> background-image:url(img/sin_imagen.png) <?php } ?>"></div>

                <div style="float:left; width:100%; background:#f0f0f1;">
                    <div style="float:left; width:calc(100% - 60px); font-family:'negrita', 'negritaIE'; margin-top:15px; margin-left:10px; overflow:hidden;    height: 16px;">Pack <?php echo $pos[2]; ?></div>
                    <div style="float:left; width: 45px; color: rgb(26, 193, 240); margin-top: 15px; cursor:pointer" onclick="abrir_detalle_pack('<?php echo $pos[0]; ?>')">+ info</div>
                    <div style="float:left; width:100%; margin-top:10px; margin-left:10px;"><?php echo $pos[1]; ?></div>

                    <div style="float:left; width:calc(100% - 10px); margin-top:10px; margin-left:10px; height:30px; overflow:auto;">
                        <?php
                        $consulta2 = "SELECT ce.nombre, ce.color FROM logisticapacksetiquetas lpe JOIN clientesetiquetas ce ON ce.idEtiqueta=lpe.idEtiqueta WHERE lpe.idPack='$idPack'";
                        $result2 = mysqli_query($link, $consulta2);
                        while ($pos2 = mysqli_fetch_array($result2)) {
                        ?><div class="etiqueta" style="background:#<?php echo $pos2[1]; ?>; cursor:default">
                                <div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos2[0]; ?></div>
                            </div><?php
                                }
                                if ($bloqueado == 1) {
                                ?>
                                    <div style="width:calc(100% - 20px); padding-left:10px; padding-right:10px; height:25px; float:left;"><strong>El pack está compuesto por algún articulo bloqueado</strong></div>
                                <?php
                                }
                                ?>
                    </div>


                    <button class="boton" style="float:right; margin-left:20px; margin-right:10px; margin-bottom:10px;" onclick="anadir_material(document.getElementById('nuevo_pedido_pack_unidades_<?php echo $pos[0]; ?>').value, '<?php echo $idPack; ?>', 'pack');">Añadir</button>
                    <input class="input solo_numeros" type="number" name="nuevo_pedido_pack_unidades_<?php echo $pos[0]; ?>" id="nuevo_pedido_pack_unidades_<?php echo $pos[0]; ?>" min="1" max="<?php echo $pos[3]; ?>" style="width:60px; float:right; margin-top: 5px;" value="1" />
                </div>

                <div style="float:left; width:100%; background:#ffc900; color:#FFF; padding-bottom:7px;">
                    <div style="float:left; margin-left:15px; margin-top:8px;"><img src="img/alerta.png" width="20" height="20" /></div>
                    <div style="float:left; margin-left:15px; margin-top:10px;">Limitado según contenido</div>
                </div>
            </div>
        <?php
            $num = $num + 1;

            if ($num == 13)
                $num = 1;
        }
    }


    if ($hasta < $count) {
        $desde = $hasta;
        $hasta = $hasta + 40;
        ?>
        <button id="boton_cargar_mas_<?php echo $desde; ?>" class="boton" style="float:left; width:100%;" onclick="document.getElementById('boton_cargar_mas_<?php echo $desde; ?>').style.display = 'none';
                cargar_stock(<?php echo $desde; ?>, <?php echo $hasta; ?>);">Cargar más productos</button>
    <?php
    }
    ?>
    <script>
        columnaProducto = <?php echo $num; ?>;
    </script>
<?php
} else {
?>
    <script>
        document.getElementById('div_stock').style.display = "none";
        document.getElementById('contratar_logistica').style.display = "block";
    </script>

<?php
}
?>