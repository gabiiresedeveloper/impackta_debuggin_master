<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$periodo = $_POST["periodo"];
$usuario = $_POST["usuario"];


switch ($periodo)
{
    case "encurso":
        $consulta = "SELECT COUNT(*) as num, codigo, nombre, imagen 
        FROM logisticasalidas ls 
        JOIN logisticaentradaslineas lel ON ls.idLogisticaSalida=lel.idLogisticaSalida 
        JOIN logisticamateriales lm ON lm.identificadorBulto = lel.identificadorBulto 
        WHERE ls.idCliente = '$idCliente' AND ls.fecha between DATE_FORMAT(NOW(), '%Y-%m-01') AND NOW() AND ls.estado='REALIZADA' ";

        if ($usuario != '0')
        {
            $consulta .= " AND ls.idUsuario = '$usuario'";
        }


        $consulta .= " GROUP by lel.identificadorBulto 
        ORDER BY num 
        DESC";

        break;
    case "mesanterior":
        $fecha = date('Y-m-j');
        $nuevafecha = strtotime('-1 month', strtotime($fecha));
        $fechaDesde = date('Y-m-01', $nuevafecha);
        $fechaHasta = date('Y-m-31', $nuevafecha);


        $consulta = "SELECT COUNT(*) as num, codigo, nombre, imagen 
        FROM logisticasalidas ls 
        JOIN logisticaentradaslineas lel ON ls.idLogisticaSalida=lel.idLogisticaSalida 
        JOIN logisticamateriales lm ON lm.identificadorBulto = lel.identificadorBulto 
        WHERE ls.idCliente = '$idCliente' AND ls.fecha between '$fechaDesde' AND '$fechaHasta' AND ls.estado='REALIZADA' ";

        if ($usuario != '0')
        {
            $consulta .= " AND ls.idUsuario = '$usuario'";
        }

        $consulta .= " GROUP by lel.identificadorBulto 
        ORDER BY num 
        DESC";

        break;
    case "mesanterior3":
        $d = strtotime("-1 Months");
        $currentMes = date("Y-m", $d);

        $d = strtotime("-4 Months");
        $currentMes3 = date("Y-m", $d);


        $consulta = "SELECT COUNT(*) as num, codigo, nombre, imagen 
        FROM logisticasalidas ls 
        JOIN logisticaentradaslineas lel ON ls.idLogisticaSalida=lel.idLogisticaSalida 
        JOIN logisticamateriales lm ON lm.identificadorBulto = lel.identificadorBulto 
        WHERE ls.idCliente = '$idCliente' AND ls.fecha between '$currentMes3-01' AND '$currentMes-31' AND ls.estado='REALIZADA' ";

        if ($usuario != '0')
        {
            $consulta .= " AND ls.idUsuario = '$usuario'";
        }

        $consulta .= " GROUP by lel.identificadorBulto 
        ORDER BY num 
        DESC";



        break;
    case "anoactual":
        $currentMes = date("Y");

        $consulta = "SELECT COUNT(*) as num, codigo, nombre, imagen 
        FROM logisticasalidas ls 
        JOIN logisticaentradaslineas lel ON ls.idLogisticaSalida=lel.idLogisticaSalida 
        JOIN logisticamateriales lm ON lm.identificadorBulto = lel.identificadorBulto 
        WHERE ls.idCliente = '$idCliente' AND ls.fecha between '$currentMes-01-01' AND NOW()  AND ls.estado='REALIZADA' ";

        if ($usuario != '0')
        {
            $consulta .= " AND ls.idUsuario = '$usuario'";
        }

        $consulta .= " GROUP by lel.identificadorBulto 
        ORDER BY num 
        DESC";


        break;
    case "anoanterior":
        $currentMes = date("Y");

        $d = strtotime("-1 Years");
        $currentMes3 = date("Y", $d);

        $consulta = "SELECT COUNT(*) as num, codigo, nombre, imagen 
        FROM logisticasalidas ls 
        JOIN logisticaentradaslineas lel ON ls.idLogisticaSalida=lel.idLogisticaSalida 
        JOIN logisticamateriales lm ON lm.identificadorBulto = lel.identificadorBulto 
        WHERE ls.idCliente = '$idCliente' AND ls.fecha between '$currentMes3-01-01' AND '$currentMes-12-31'  AND ls.estado='REALIZADA' ";

        if ($usuario != '0')
        {
            $consulta .= " AND ls.idUsuario = '$usuario'";
        }

        $consulta .= " GROUP by lel.identificadorBulto 
        ORDER BY num 
        DESC";


        break;
}


$num = 0;

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result))
{
    $num += 1;
    ?>
    <div style="float:left; width:100%; margin-top:15px;">
        <div style="float:left; font-family:'negrita', 'negritaIE'; font-size:20px; margin-top:13px; width: 80px; text-align:center;"><?php echo $pos[0]; ?></div>
        <div style="width:80px; height:50px; float:left; background-repeat: no-repeat; background-size: contain; background-position: 50%; margin-left:20px; background-color:#FFF; <?php
        if (!empty($pos[3]))
        {
            ?> background-image:url(https://www.impackta.com/myImpackta/img/producto/<?php echo $pos[3]; ?>) <?php
             } else
             {
                 ?> background-image:url(img/sin_imagen.png) <?php } ?>"></div>
        <div style="float:left; font-family:'negrita', 'negritaIE'; width:calc(100% - 200px); margin-left:20px; overflow:hidden; height:16px;"><?php echo $pos[1]; ?></div>
        <div style="float:left; width:calc(100% - 200px); margin-left:20px; margin-top:10px; overflow:hidden; height:16px;"><?php echo $pos[2]; ?></div>
    </div>
    <?php
}



if ($num == 0)
{
    ?>
    <div style="float:left; width:100%; margin-top:130px; text-align: center;"><img src="img/alerta3.png" width="79" height="79"></div>
    <div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center; font-family:&quot;negrita&quot;; font-size: 18px">No hay datos que mostrar</div>
    <?php
}
?>