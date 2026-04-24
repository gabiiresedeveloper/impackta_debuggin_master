<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
    exit();
}

$idCliente = $_SESSION["idCliente"];

$departamentoLigado = "";

if (!empty($_SESSION["idDepartamento"])) {
    $departamentos = $_SESSION["departamentos"];

    $encontrada = false;
    $i = 0;

    while ($i < count($departamentos) && $encontrada == false) {
        if ($departamentos[$i][0] == $_SESSION["idDepartamento"]) {
            $encontrada = true;
            $departamentoLigado = " AND a.codigoDepartamento='" . $departamentos[$i][1] . "' ";
        }
        $i = $i + 1;
    }
}


//HOY
$fecha = date('Y-m-d');
//HOY FORMATO STR
$fechaStr = strtotime($fecha);
//- 1 MES FORMATO STR
$fechaIniStr = strtotime('-1 week', strtotime($fecha));
$fechaCurrentStr = $fechaIniStr;

//EN FORMATO FECHA
$fechaIni = date('Y-m-d', $fechaIniStr);
$fechaCurrent = $fechaIni;

$num = 0;

$consulta = "SELECT  
(SELECT e.nombreParaCliente FROM seguimientoestados rec JOIN estados e ON e.idEstado=rec.estado WHERE rec.serviciocompleto=a.serviciocompleto ORDER BY rec.fecha DESC LIMIT 1) as estado,
(SELECT rec.fecha FROM seguimientoestados rec WHERE rec.serviciocompleto=a.serviciocompleto ORDER BY rec.fecha DESC LIMIT 1) as fecha,
(SELECT e.color FROM seguimientoestados rec JOIN estados e ON e.idEstado=rec.estado WHERE rec.serviciocompleto=a.serviciocompleto ORDER BY rec.fecha DESC LIMIT 1) as color,
a.serviciocompleto, a.referencia, a.remitente, a.destinatario, s.nombre, a.poblacionOrigen, a.poblacionDestino  
from albaranes a
join seguimientoestados se on se.serviciocompleto = a.serviciocompleto
JOIN servicios s ON s.idServicio=a.servicio 
WHERE a.idCliente='".$idCliente."' AND a.fecha >='".$fechaCurrent."' 
AND se.estado IN ('100', '1', '11', '2', '3', '5', '7', '71', '9')  AND a.tipo IN ('E', 'Y', 'P', 'Q') ";


if ($_SESSION["enviosGrupo"] == "1") {
    $consulta = $consulta . " AND a.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";
} else if ($_SESSION["enviosUsuario"] == 1) {
    $consulta = $consulta . " AND a.idUsuario='" . $_SESSION["idUsuario"] . "' ";
}
$consulta = $consulta . "  GROUP by se.serviciocompleto ORDER BY MAX(se.fecha) DESC  LIMIT 4";


$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $num = $num + 1;
    $estado = $pos[0];
    $fecha = $pos[1];
    $color = $pos[2];
    $albaran = $pos[3];
    $referencia = $pos[4];
    $remitente = $pos[5];
    $destinatario = $pos[6];
    $servicio = $pos[7];
    $poblacionOrigen = $pos[8];
    $poblacionDestino = $pos[9];
    $dia = substr($fecha, 8, 2);
    $mes = substr($fecha, 5, 2);
    $ano = substr($fecha, 0, 4);
    $hora = substr($fecha, 11, 5);
    $fecha = $dia . "-" . $mes . "-" . $ano;
    ?>
    <div id="actividad_envios_<?php echo $num; ?>" style="float:left; width:357px;<?php
    if ($num % 2 != 0) {
        echo "margin-right: 40px;";
    }
    ?>">
        <div style="background-color:<?php echo $color; ?>;">
            <div style="float:left; color:#FFF; width:100%;background-color:<?php echo $color; ?>;padding-bottom:10px;">
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 15px;cursor: pointer;text-decoration: underline;" onclick="abrir_editar_albaran('<?php echo $albaran; ?>')"><?php echo $albaran; ?></div>
                <div style="float:right; margin-top: 9px; margin-right:8px; border: 1px solid #FFF; padding:5px;"><?php echo $estado; ?></div>
            </div>
        </div>

        <div style="float:left; width:100%; background:#F0F0F1; margin-bottom:20px;">
            <div style="float: left; width: 100%; color:#29C1F0;margin-left: 10px;margin-top: 5px;">Ref:<span><?php
                    if ($referencia == "") {
                        echo " -";
                    } else {
                        echo $referencia;
                    }
                    ?></span></div>
            <div style="float:left; width:calc(50% - 10px);">
                <div style="float:left; margin-top:15px; margin-left:10px;"><img src="img/resumen_origen.png" width="20" height="16" /></div>
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 15px;">Origen</div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;"><?php echo $remitente; ?></div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $poblacionOrigen; ?></div>
            </div>

            <div style="float:left; width:calc(50% - 10px); margin-left:20px;">
                <div style="float:left; margin-top:15px; margin-left:10px;"><img src="img/resumen_destino.png" width="19" height="15" /></div>
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 15px;">Destino</div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;"><?php echo $destinatario; ?></div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $poblacionDestino; ?></div>
            </div>


            <div style="float:left; width:50%; margin-top:20px; margin-bottom:10px;">
                <div style="float:left; margin-left:10px; margin-top: 8px; background:#949599; color:#FFF; font-size:12px; font-family:'negrita', 'negritaIE'; padding-top:2px; padding-bottom:2px; padding-left:8px; padding-right:8px;"><?php echo $servicio; ?></div>
            </div>

            <div style="float:left; width:calc(50% - 10px); font-size:12px; padding-bottom:7px; text-align:right; margin-right:10px; color:#949599; margin-top:35px;"><?php echo $fecha . " - " . $hora . "h"; ?></div>
        </div>
    </div>

    <?php
}

if ($num == 0) {
    ?>
    <div style='float:left; width:100%; margin-top:125px; text-align:center'><img src='img/alerta3.png' width='79' height='79' /></div>
    <div style='float:left; width:100%; margin-top:25px; margin-bottom:10px; text-align:center; font-family:"negrita", "negritaIE"; font-size: 18px'>Aún no tienes actividad<br />de envíos</div>
    <?php
}
?>
<div style="float: left;width: 100%;text-align: right;"><a href="envios.php#mostrar_albaranes">Ver todos los envíos</a></div>