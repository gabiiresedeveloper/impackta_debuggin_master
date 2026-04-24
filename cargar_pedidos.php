<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$consulta="SELECT idMaterialPedido, fecha, estado FROM materialpedidos WHERE idCliente='$idCliente' ORDER BY idMaterialPedido DESC LIMIT 10";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{			
	$id = $pos[0];
	
	$dia = substr($pos[1],8,2);
	$mes = substr($pos[1],5,2);
	$ano = substr($pos[1],0,4);
	
	$fecha= $dia."-".$mes."-".$ano;
	
	?>
	<div style="width:100%; float:left; color:#FFF; <?php if($pos[2]=="Pendiente"){ ?> background:#ffd32e <?php }elseif($pos[2]=="Aceptado"){?> background:#b4d143 <?php }else{?> background:#ea7777 <?php }?>">
        <div style="float:left; margin-top:13px; margin-left:10px;"><img src="img/fecha2.png" width="18" height="20" /></div>
        <div style="float:left; margin-top:15px; margin-left:15px; font-family:'negrita', 'negritaIE'"><?php echo $fecha;?></div>
        <div style="float:right; margin-right:10px; margin-top:5px; margin-bottom:5px;"><div style="border: 1px solid #FFF; padding:7px; float:left;"><div style="float:left; display:inline"><?php echo $pos[2];?></div></div></div>
    </div>
    
    <div style="width:100%; float:left; color:#FFF; background:#f0f0f1; margin-bottom:20px; color:#636365; padding-top:20px;">
    	<?php
		
		$totales = 0;
		
        $consulta2="SELECT m.descripcion, mpl.cantidad, mpl.precio, mpl.por_dto FROM material m JOIN materialpedidoslineas mpl ON m.idMaterial=mpl.idMaterial WHERE idMaterialPedido='$id'";
        $result2 = mysqli_query($link,$consulta2);
        while ($pos2 = mysqli_fetch_array($result2))
        {
            if ($pos2[3] == 0){
                $total = $pos2[1] * $pos2[2];
            }else{
                $precioDescuento = ($pos2[3]/100) * $pos2[2];
                $total = $pos2[2] - $precioDescuento;
            }
			
			$totales = $totales + $total;
			?>
            <div style="float:left; width:100%; margin-bottom:10px">
                <div style="float:left; margin-left:10px; width:30px; text-align:right"><?php echo $pos2[1];?></div>
                <div style="float:left; margin-left:10px; width:150px; text-overflow: ellipsis;  white-space: nowrap;"><?php echo $pos2[0];?></div>
                <?php
                    if ($pos2[3] != 0){
                        ?>
                            <div style="float:left; margin-left:10px; width:60px; text-align:right; text-decoration:line-through;"><?php echo $pos2[2] * $pos2[1] ."€";?></div>
                            <div style="float:left; margin-left:10px; width:60px; text-align:right"><?php echo $total."€";?></div>
                        <?php
                    }else{
                        ?>
                            <div style="float:left; margin-left:10px; width:60px;">&nbsp;</div>
                            <div style="float:left; margin-left:10px; width:60px; text-align:right"><?php echo $total."€";?></div>
                        <?php
                    }
                ?>
            </div>
            
            
            <?php
        }
		?>
        <div style="float:left; width:60px; height:1px; margin-top:5px; background:#979797; margin-left: 280px;"></div>
        <div style="float:left; width:60px; margin-top:5px; margin-left: 280px; text-align:right; margin-bottom:15px;"><?php echo $totales."€";?></div>
    </div>
    <?php
}
?>
