<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <script type="text/javascript" charset="utf-8">
            $(document).ready(function () {
                $('#tabla_centros_coste').DataTable({
                    paging: false,
                    scrollX: true,
                    scrollY: "195px",
                });
            });



            function seleccionar_centro_coste_listado(origen, num) {
                seleccionar_centro_coste(num, origen);

                $('#ventana_centros_coste').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);

            }
        </script>

        <style>
            #tabla_centros_coste_filter{
                width:calc(100% - 20px);
                margin-bottom:20px;
            }
        </style>	

        <?php
        $idCliente = $_SESSION["idCliente"];
        $origen = $_POST["origen"];
        ?>

        <table id="tabla_centros_coste" cellspacing="0" cellpadding="0" width="100%">
            <thead>
                <tr class="header" style="text-align:left">
                    <!--<th style="min-width:80px;" id="tabla_centros_coste_codigo">Código</th>-->
                    <th style="min-width:525px;" id="tabla_centros_coste_nombre">Centro de coste</th>
<!--                    <th style="min-width:120px;" id="tabla_centros_coste_direccion">Dirección</th>
                    <th style="min-width:80px;" id="tabla_centros_coste_poblacion">Población</th>
                    <th style="min-width:40px;" id="tabla_centros_coste_cp">C.P.</th>-->
                </tr>
            </thead>
            <tbody>

                <?php
                $centros_de_coste = [];
                $consulta = "SELECT idCentrocoste, codigo, nombre, direccion, poblacion, codigoPostal, telefono, email, pais FROM `centroscoste` WHERE idCliente='" . $idCliente . "' AND estado='A'";
                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($centros_de_coste, $pos);
                }

                for ($i = 0; $i < count($centros_de_coste); $i++) {
                    ?>
                    <tr bgcolor="#f0f0f1" style="border-bottom: 1px solid #949599; cursor:pointer" onclick="seleccionar_centro_coste_listado('<?php echo $origen; ?>', <?php echo $i; ?>)">
                        <!--<td><?php echo $centros_de_coste[$i][1]; ?></td>-->
                        <td><?php echo $centros_de_coste[$i][2]; ?></td>  
<!--                        <td><?php echo $centros_de_coste[$i][3]; ?></td>        
                        <td><?php echo $centros_de_coste[$i][4]; ?></td>
                        <td><?php echo $centros_de_coste[$i][5]; ?></td>-->
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
