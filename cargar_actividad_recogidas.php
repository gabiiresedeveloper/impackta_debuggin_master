<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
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

            $departamentoLigado = " AND r.codigoDepartamento='" . $departamentos[$i][1] . "' ";
        }

        $i = $i + 1;
    }
}


//HOY
$fecha = date('Y-m-d');
//HOY FORMATO STR
$fechaStr = strtotime($fecha);
//- 1 MES FORMATO STR
$fechaIniStr = strtotime('-1 month', strtotime($fecha));
$fechaCurrentStr = $fechaIniStr;

//EN FORMATO FECHA
$fechaIni = date('Y-m-d', $fechaIniStr);
$fechaCurrent = $fechaIni;


$num = 0;



$consulta = "SELECT 
(SELECT e.nombreParaCliente FROM recogidasseguimiento rec JOIN estados e ON e.idEstado=rec.estado WHERE rec.idRecogida=r.idRecogida ORDER BY rec.fecha DESC LIMIT 1) as estado,
(SELECT rec.fecha FROM recogidasseguimiento rec WHERE rec.idRecogida=r.idRecogida ORDER BY rec.fecha DESC LIMIT 1) as fecha,
(SELECT e.color FROM recogidasseguimiento rec JOIN estados e ON e.idEstado=rec.estado WHERE rec.idRecogida=r.idRecogida ORDER BY rec.fecha DESC LIMIT 1) as color,
r.idRecogida, r.referencia, r.remitente, r.destinatario, s.nombre, r.poblacionOrigen, r.poblacionDestino  
FROM recogidas r 
JOIN recogidasseguimiento rs ON rs.idRecogida=r.idRecogida 
JOIN servicios s ON s.idServicio=r.servicio 
WHERE r.idCliente='".$idCliente."' AND r.fecha >='".$fechaCurrent."' 
AND r.destinatario <> 'ENVÍOS PARA DIFERENTES DESTINOS' ";


if ($_SESSION["recogidasGrupo"] == "1")
    $consulta .= " AND r.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";
else if ($_SESSION["recogidasUsuario"] == 1)
    $consulta .= " AND r.idUsuario='" . $_SESSION["idUsuario"] . "' ";


$consulta .= " GROUP by rs.idRecogida ORDER BY MAX(rs.fecha) DESC LIMIT 4 ";


//var_dump($consulta);
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $num = $num + 1;

    $estado = ucfirst(strtolower($pos[0]));
    
    $dia = substr($pos[1], 8, 2);
    $mes = substr($pos[1], 5, 2);
    $ano = substr($pos[1], 0, 4);
    $hora = substr($pos[1], 11, 5);
    
    $color = $pos[2];


    $fecha = $dia . "-" . $mes . "-" . $ano;

  
    ?>
    <div id="actividad_recogidas_<?php echo $num; ?>" style="float:left; width:357px;<?php
    if ($num % 2 != 0) {
        echo "margin-right: 40px;";
    }
    ?>">
        <div style="float:left; width:100%; background:<?php echo $color; ?>; padding-bottom:10px;">
            <div style="float:left; color:#FFF; width:100%;background:<?php echo $color; ?>;">
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 15px;cursor: pointer;text-decoration: underline;" onclick="abrir_ver_recogida('<?php echo $pos[3]; ?>')"><?php echo $pos[3]; ?></div>
                <div style="float:right; margin-top: 9px; margin-right:8px; border: 1px solid #FFF; padding:5px;"><?php echo $estado; ?></div>
            </div>
        </div>

        <div style="float:left; width:100%; background:#F0F0F1; margin-bottom:20px;">
            <div style="float: left; width: 100%; color:#29C1F0;margin-left: 10px;margin-top: 5px;">Ref:<span><?php
                    if ($pos[4] == "") {
                        echo " -";
                    } else {
                        echo $pos[4];
                    }
                    ?></span>
            </div>
            <div style="float:left; width:calc(50% - 10px);">
                <div style="float:left; margin-top:15px; margin-left:10px;"><img src="img/resumen_origen.png" width="20" height="16" /></div>
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 15px;">Origen</div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;"><?php echo $pos[5]; ?></div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $pos[8]; ?></div>
            </div>

            <div style="float:left; width:calc(50% - 10px); margin-left:20px;">
                <div style="float:left; margin-top:15px; margin-left:10px;"><img src="img/resumen_destino.png" width="19" height="15" /></div>
                <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; margin-top: 15px;">Destino</div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;"><?php echo $pos[6]; ?></div>
                <div style="float:left; margin-left:40px; margin-top: 8px; width:calc(100% - 40px); height: 16px; overflow: hidden;text-overflow: ellipsis;white-space: nowrap;"><?php echo $pos[9]; ?></div>
            </div>
            <div style="float:left; width:50%; margin-top:20px; margin-bottom:10px;">
                <div style="float:left; margin-left:10px; margin-top: 8px; background:#949599; color:#FFF; font-size:12px; font-family:'negrita', 'negritaIE'; padding-top:2px; padding-bottom:2px; padding-left:8px; padding-right:8px;"><?php echo $pos[7]; ?></div>
            </div>
            <div style="float:left; width:calc(50% - 10px); font-size:12px; padding-bottom:7px; text-align:right; margin-right:10px; color:#949599; margin-top:35px;"><?php echo $fecha . " - " . $hora . "h"; ?></div>
        </div>
    </div>
    <?php
    
}

if ($num == 0) {
    ?>
    <div style='float:left; width:100%; margin-top:125px; text-align:center'><img src='img/alerta3.png' width='79' height='79' /></div>
    <div style='float:left; width:100%; margin-top:25px; margin-bottom:10px; text-align:center; font-family:"negrita", "negritaIE"; font-size: 18px'>Aún no tienes actividad<br />de recogidas</div>
    <?php
}
?>
<div style="float: left;width: 100%;text-align: right;"><a href="recogidas.php#mostrar_albaranes">Ver todas las recogidas</a></div>