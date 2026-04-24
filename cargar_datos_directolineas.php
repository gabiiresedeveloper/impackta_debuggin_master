<table id="tabla_directos_lineas" cellspacing="0" cellpadding="0" width="100%">
    <thead>
        <tr class="header" style="text-align:left;color: white; background: gray;user-select: none;">
            <th id="tabla_directo_linea_icono" style="width: 0px;"></th>
            <th id="tabla_directo_linea_icono2" style="width: 58px;max-width: 58px;"></th>
            <th id="tabla_directo_linea_estado">Estado</th>
            <th id="tabla_directo_linea_fecha">Fecha Estado</th>
            <th id="tabla_directo_linea_prioridad">Prioridad</th>
            <th id="tabla_directo_linea_destinatario">Destinatario</th>
            <th id="tabla_directo_linea_direccion">Dirección</th>
            <th id="tabla_directo_linea_poblacion">Población</th>
            <th id="tabla_directo_linea_cp">Código postal</th>
            <th id="tabla_directo_linea_menu"></th>
        </tr>
    </thead>
    <tbody>
        <?php
        include('connect.php');

        if ($_SESSION["idUsuario"] == false) {
            header("Location: index.php");
        }

        $id = intval($_POST["id"]);

        $consulta = "SELECT (
                            SELECT CONCAT(ee.nombreParaCliente, ';', DATE_FORMAT(dlee.fecha,
                            '%d-%m-%Y %H:%i'), ';', ee.color)
                            FROM `directolineasestado` dlee
                                JOIN estados ee ON dlee.estado = ee.idEstado
                            WHERE dl.`id` = dlee.iddirectolinea
                            ORDER by dlee.fecha DESC
                            LIMIT 1
                            ),
                        dl.`id`    ,
                        dl.`prioridad`,
                        dl.`destinatario`,
                        dl.`direccion`,
                        dl.`poblacion`,
                        dl.`codigopostal`
                    FROM `directolineas` dl
                    WHERE dl.`iddirecto` = $id AND
                    anulado = '0'
                    GROUP BY dl.`id`";
        $result = mysqli_query($link, $consulta);
        //var_dump($consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $dato = split(";", $pos[0]);
            $estadoMomento = $dato[0];
            $fechaEstado = $dato[1];
            $colorMomento = $dato[2];
            ?>

            <tr class="trDato" bgcolor="#FFFFFF" style="background: aliceblue;" prioridad="<?php echo $pos[2] ?>" id="<?php echo 'tabla_directoslinea_fila_' . $pos[1]; ?>" idd="<?php echo $pos[1]; ?>" estado="cerrado">
                <td style="white-space:nowrap;width: 0px;"><img src="img/flecha-derecha.png" height="25px" style="opacity:0"/></td>
                <td style="white-space:nowrap;width: 0px;"><img src="img/flecha-derecha.png" height="25px"  style="opacity:0"/></td>
                <td style="white-space:nowrap;"><?php if (!empty($pos[0])) { ?><div style="border: 1px solid <?php echo $colorMomento; ?>; color:<?php echo $colorMomento; ?>; padding:7px; float:left;">
                            <div style="float:left; white-space:nowrap;"><?php echo $estadoMomento; ?></div>
                        </div><?php } ?></td>
                <td style="white-space:nowrap;"><?php echo $fechaEstado; ?></td>
                <td style="white-space:nowrap;"><?php echo $pos[2]; ?></td>
                <td style="white-space:nowrap;"><?php echo $pos[3]; ?></td>
                <td style="white-space:nowrap;"><?php echo $pos[4]; ?></td>
                <td style="white-space:nowrap;"><?php echo $pos[5]; ?></td>
                <td style="white-space:nowrap;"><?php echo $pos[6]; ?></td>
<!--                <php
                if ($pos[2] == "0") {
                    ?>
                    <td align="right"><img id="boton_mostrar_menu_individual_directolinea" style="cursor:not-allowed;" onclick="" src="img/menu2.png" width="5" height="20" /></td>
                    <php
                } else {
                    >-->
                    <td align="right"><img id="boton_mostrar_menu_individual_directolinea" style="cursor:pointer;" onclick="mostrar_menu_directolinea(<?php echo $pos[1]; ?>, event.pageY, event.pageX);" src="img/menu2.png" width="5" height="20" /></td>
<!--                        <php
                    }
                    >-->

            </tr>
            <?php
        }
        ?>

    </tbody>
</table>
<!-- <div id="menu_individual_albaran2" style="float:left; position:absolute; z-index:1; width:210px; color:#FFF; display:none;"></div> -->
<script>
    $(document).ready(function () {

        $('#tabla_directos_lineas').DataTable({
            paging: false,
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                leftColumns: 0,
                rightColumns: 1
            },
            "order": [
                [4, "asc"]
            ], //ordena la busqueda por la fecha
            columnDefs: [{
                    type: 'dd-mm-yyyy',
                    targets: 3
                },
                {
                    targets: [0, 1, 9],
                    "orderable": false
                }
            ]
        });

        $("#tabla_directo_linea_estado, #tabla_directo_linea_fecha, #tabla_directo_linea_prioridad, #tabla_directo_linea_destinatario, #tabla_directo_linea_direccion, #tabla_directo_linea_poblacion, #tabla_directo_linea_cp").click(function () {
            $(".trDato").css("height", "50px");
            $("#tabla_directos_lineas_info").html("");
            $(".DTFC_ScrollWrapper").css("height", "auto");

        })
    });
</script>