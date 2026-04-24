<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
    exit();
}



if ($_SESSION['demo'] == "true" || $_SESSION['demo'] == true) {
    $foto = "img/foto_perfil_pred_1.png";
?>
    <div style="float:left; width:50%;">
        <div style="float:left; font-size:18px; font-family:'negrita', 'negritaIE'; border-bottom: 2px solid #636365; margin-bottom:20px; padding-bottom:5px; text-align:center; width:70%;">Equipo comercial</div>
        <div style="float:left; width:100%; margin-bottom:40px;">
            <div style="float:left; width:80px; height: 80px; background-repeat: no-repeat; background-position: 50%; border-radius: 50%; background-size: 100% auto; background-image: url(<?php echo $foto; ?>);"></div>
            <div style="float:left; width:260px; margin-left:20px; font-size:18px; font-family:'negrita', 'negritaIE';">Lorena Lopez</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px;">Gestor</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px; font-size:16px;">comercial@impackta.com</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px;">936 898 470 - 1104</div>
        </div>
        <div style="float:left; width:100%; margin-bottom:40px;">
            <div style="float:left; width:80px; height: 80px; background-repeat: no-repeat; background-position: 50%; border-radius: 50%; background-size: 100% auto; background-image: url(<?php echo $foto; ?>);"></div>
            <div style="float:left; width:260px; margin-left:20px; font-size:18px; font-family:'negrita', 'negritaIE';">Mireia Fernandez</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px;">Gestor</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px; font-size:16px;">comercial@impackta.com</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px;">936 898 470 - 1112</div>
        </div>
    </div>

    <?php
    $foto = "img/foto_perfil_pred_0.png";
    ?>
    <div style="float:left; width:50%;">
        <div style="float:left; font-size:18px; font-family:'negrita', 'negritaIE'; border-bottom: 2px solid #636365; margin-bottom:20px; padding-bottom:5px; text-align:center; width:70%;">Equipo operativo</div>
        <div style="float:left; width:100%; margin-bottom:40px;">
            <div style="float:left; width:80px; height: 80px; background-repeat: no-repeat; background-position: 50%; border-radius: 50%; background-size: 100% auto; background-image: url(<?php echo $foto; ?>);"></div>
            <div style="float:left; width:260px; margin-left:20px; font-size:18px; font-family:'negrita', 'negritaIE';">Pedro Lopez</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px;">ATC</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px; font-size:16px;">cliente@impackta.com</div>
            <div style="float:left; width:260px; margin-left:20px; margin-top:10px;">825 787 470 - 1201</div>
        </div>
    </div>
<?php
} else {
    $idCliente = $_SESSION["idCliente"];
    $link3 = new mysqli($ip, "crm2022", "#H0OxrJ8BLg3", "crm", "3308");
    $link3->set_charset("utf8");



?>
    <div style="float:left; width:50%;">
        <div style="float:left; font-size:18px; font-family:'negrita', 'negritaIE'; border-bottom: 2px solid #636365; margin-bottom:20px; padding-bottom:5px; text-align:center; width:70%;">Equipo comercial</div>
        <?php


        $consulta = "SELECT u.nombre, u.tipo, u.email, u.telefono, u.extension, u.idUsuario FROM gestorescomerciales gc JOIN usuarios u ON u.idUsuario=gc.idUsuario JOIN clientes c ON gc.idCliente=c.idCliente WHERE c.codigo='$idCliente'";
        $result = mysqli_query($link3, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $foto = "http://area.impackta.com:8080/crm/img/usuarios/" . $pos[5] . ".jpg";
            //$foto = "http://10.2.232.13:8080/crm/img/usuarios/".$pos[5].".jpg";
        ?>
            <!--SUSANA https://impackta.freshdeMAPBOX_ACCESS_TOKEN/a/tickets/9823 -->
            <div style="float:left; width:100%; margin-bottom:40px;">
                <div style="float:left; width:260px; margin-left:20px; margin-top:10px; font-size:16px;">comercial@impackta.com</div>
                <div style="float:left; width:260px; margin-left:20px; margin-top:10px;"><?php echo $pos[3]; ?></div>
            </div>
        <?php
        }
        ?>
    </div>

    <div style="float:left; width:50%;">
        <div style="float:left; font-size:18px; font-family:'negrita', 'negritaIE'; border-bottom: 2px solid #636365; margin-bottom:20px; padding-bottom:5px; text-align:center; width:70%;">Equipo operativo</div>

        <?php


        $consulta = "SELECT u.nombre, u.tipo, u.email, u.telefono, u.extension, u.idUsuario FROM gestorescliente gc JOIN usuarios u ON u.idUsuario=gc.idUsuario JOIN clientes c ON gc.idCliente=c.idCliente WHERE c.codigo='$idCliente'";
        $result = mysqli_query($link3, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $foto = "http://area.impackta.com:8080/crm/img/usuarios/" . $pos[5] . ".jpg";
            //$foto = "http://10.2.232.13:8080/crm/img/usuarios/".$pos[5].".jpg";

        ?>



            <div style="float:left; width:100%; margin-bottom:40px;">
                <div style="float:left; width:80px; height: 80px; background-repeat: no-repeat; background-position: 50%; border-radius: 50%; background-size: 100% auto; background-image: url(<?php echo $foto; ?>);"></div>
                <div style="float:left; width:260px; margin-left:20px; font-size:18px; font-family:'negrita', 'negritaIE';"><?php echo $pos[0]; ?></div>
                <div style="float:left; width:260px; margin-left:20px; margin-top:10px;"><?php echo $pos[1]; ?></div>
                <div style="float:left; width:260px; margin-left:20px; margin-top:10px; font-size:16px;">cliente@impackta.com</div>
                <div style="float:left; width:260px; margin-left:20px; margin-top:10px;"><?php echo $pos[3] . " - " . $pos[4]; ?></div>
            </div>






        <?php
        }
        ?>


    </div>
<?php
}
?>