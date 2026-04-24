<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <script type="text/javascript" charset="utf-8">
            $(document).ready(function () {
                $('#tabla_usuarios_grupo').DataTable({
                    paging: false,
                    scrollX: false,
                    scrollY: "250px",
                    "order": [[0, "desc"]],
                    columnDefs: [
                        {targets: 2, "orderable": false}
                    ]
                });
                $("#input_tabla_usuarios_grupo_filter").attr("placeholder", "Codigo, nombre, etc..").css({
                    "width": "474px",
                    "margin-bottom": "40px"
                });
            });


            function borrar_usuario(grupo, usuario) {
                if (confirm("¿Seguro que desea eliminar el usuarios?")) {
                    var parametros = {"idGrupo": grupo, "idUsuario": usuario};

                    $.ajax({
                        data: parametros,
                        url: 'borrar_usuario_grupo.php',
                        type: 'post',
                        success: function (response) {
                            cargar_usuarios_grupo(grupo);
                        }
                    });
                }
            }
        </script>
        <style>
            #tabla_usuarios_filter{
                display:none;
            }
        </style>

<?php
$idGrupo = $_POST["idGrupo"];
?>





        <table id="tabla_usuarios_grupo" cellspacing="0" cellpadding="0" width="100%">
            <thead>
                <tr class="header" style="text-align:left">
                    <th id="tabla_usuarios_grupo_codigo">Código</th>
                    <th id="tabla_usuarios_grupo_nombre">Nombre</th>
                    <th id="tabla_usuarios_grupo_eliminar">&nbsp;</th>
                </tr>
            </thead>
            <tbody>


<?php
$consulta = "SELECT cu.idUsuario, cu.codigo, cu.nombre, cu.apellidos FROM clientesusuarios cu JOIN clientesusuariosgrupos cg ON cg.idUsuario=cu.idUsuario WHERE idGrupo='$idGrupo'";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    ?>
                    <tr style="border-bottom: 1px solid #949599;">
                        <td><?php echo $pos[1]; ?></td>
                        <td><?php echo $pos[2] . " " . $pos[3]; ?></td>          
                        <td width="30px" align="right"><div style="cursor:pointer;" onclick="borrar_usuario('<?php echo $idGrupo; ?>', '<?php echo $pos[0]; ?>');"><img src="img/eliminar2.png" width="20" height="20" /></div></td>          
                    </tr>
    <?php
}
?>
            </tbody>
        </table>