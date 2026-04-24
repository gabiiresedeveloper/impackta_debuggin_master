<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$albaran=$_POST['recogida'];

$consult = "SELECT se.estado, e.nombreParaCliente, s.diasTransito, DATE_FORMAT(a.fecha, '%d-%m-%Y'), a.codigoPostalDestino, a.paisdestino, 
a.poblacionDestino, a.poblacionOrigen, a.aOrigen, a.aDestino, a.idRecogida  
FROM recogidasseguimiento se 
JOIN estados e ON e.idEstado=se.estado 
JOIN recogidas a ON a.idrecogida=se.idRecogida 
JOIN servicios s ON s.idServicio=a.servicio 
WHERE (se.idRecogida='$albaran' OR CONCAT(a.albaran, a.subAlbaran)='$albaran') AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','90','12','13') 
ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1";


//var_dump($consult);
$result = mysqli_query($link, $consult);
if ($pos = mysqli_fetch_array($result)) {
    $estado = $pos[0];
    $nombreEstado = $pos[1];
    $diasTransito = $pos[2];
    $fechaEnvio = $pos[3];
    $cp = $pos[4];
    $pais = $pos[5];
    
    $idRecogida = $pos[10];
	
	$poblacionOrigen = $pos[7];
	$poblacionDestino = $pos[6];
	
	$aOrigen = $pos[8];
	$aDestino = $pos[9];
	
	
	if($estado=="90")
	{
		$estado = 'R5';
		$nombreEstado = "No realizada";
	}
	

    if ($estado == 'R0') {
        ?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:40px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>

        <?php
    } else if ($estado == 'R3') {
        ?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:40px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>

        <?php
    } else if ($estado == 'R4') {
        ?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:40px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>

        <?php
    } else if ($estado == '1') {
        ?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:40px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>

        <?php
    } else if ($estado == '11') {
        ?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

                <div class="linea" style="width:40px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>

        <?php
    } else if ($estado == '2') {
        ?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:40px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px;"></div>            
                <div class="redonda" style="background:#f0f0f1;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px;">Entregado</div>

        </div>

        <?php
    } else if ($estado == '3') {
        ?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:43px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

                <div class="linea" style="width:40px;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px;"></div>            
                <div class="redonda" style="background:#00C0F3;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; font-family:'negrita', 'negritaIE'">Entregado</div>

        </div>

        <?php
    }
	else
	{
		?>
        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div style="float:left; width:40px;">&nbsp;</div>            
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">Grabada</div>        
        </div>


        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>            
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">Recogiendose</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>            
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">Realizada</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>            
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">En tránsito</div>
        </div>



        <div style="float:left; width:108px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>            
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">En agencia</div>
        </div>

        <div style="float:left; width:105px;">   
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:43px; border-bottom: 1px solid #C8C9CB;"></div>            
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

                <div class="linea" style="width:40px; border-bottom: 1px solid #C8C9CB;"></div>
            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">En reparto</div>
        </div>



        <div style="float:left; width:105px;">
            <div style="float:left; width:100%; margin-top:15px;">
                <div class="linea" style="width:50px; border-bottom: 1px solid #C8C9CB;"></div>            
                <div class="redonda" style="background:#f0f0f1; border: 1px solid #C8C9CB;"></div>

            </div>

            <div style="float:left; width:100%; text-align:center; margin-top:15px; color:#C8C9CB;">Entregado</div>

        </div>
        <?php
	}
    ?>
    <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:20px;"></div>
    
    <div style="float:left; font-family:'negrita', 'negritaIE'; width:130px; overflow:hidden; height:17px;">Población origen:</div>        
    <div style="float:left; margin-left:5px; width:600px; overflow:hidden; height:20px;"><?php echo $poblacionOrigen; ?></div>

    <div style="float:left; font-family:'negrita', 'negritaIE'; width:134px; overflow:hidden; height:17px;">Población destino:</div>        
    <div style="float:left; margin-left:5px; width:600px; overflow:hidden; height:20px;"><?php echo $poblacionDestino; ?></div>

    
    <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:10px;"></div>
	
    <?php
	
	$altura = "height: 115px;";
	$sinDatos = 0;
	
	
    $consult = "SELECT idAgencia, nombre, codigoPostal, poblacion, direccion, telefono, email FROM agencias WHERE idAgencia='$aOrigen'";
    $result = mysqli_query($link, $consult);
    if ($pos = mysqli_fetch_array($result))
	{
        
		if(!empty($pos[2]) || !empty($pos[3]) || !empty($pos[4]))
		{	
			?>        		               
			<div style="float:left; width:50%;">
				<div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; overflow:hidden; height:17px;">Delegación de origen</div>
		
				<div style="float:left; margin-top:12px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>
				<div style="float:left; margin-left:10px; width:calc(100% - 30px); overflow:hidden; height:32px; margin-top:12px;"><?php echo $pos[4] . ". " . $pos[2] . ", " . $pos[3]; ?></div>
		
				<div style="float:left; margin-top:12px;"><img src="img/telefono2.png" width="19" height="19" /></div>
				<div style="float:left; margin-left:10px; width:calc(100% - 30px); overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[5]; ?></div>
		
				<div style="float:left; margin-top:15px;"><img src="img/email2.png" width="20" height="12" /></div>
				<div style="float:left; margin-left:10px; width:calc(100% - 30px); overflow:hidden; height:20px; margin-top:12px;"><?php echo $pos[6]; ?></div>
			</div>
					
			<?php
		}
		else
		{
			$sinDatos = $sinDatos + 1;
		}
	}
	?>
    
    
    
    
    <?php
    $consult = "SELECT idAgencia, nombre, codigoPostal, poblacion, direccion, telefono, email FROM agencias WHERE idAgencia='$aDestino'";
    $result = mysqli_query($link, $consult);
    if ($pos = mysqli_fetch_array($result))
	{
        if(!empty($pos[2]) || !empty($pos[3]) || !empty($pos[4]))
		{		
			?>					
			<div style="float:left; width:50%;">
				<div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; overflow:hidden; height:17px;">Delegación de destino</div>
		
				<div style="float:left; margin-top:12px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>
				<div style="float:left; margin-left:10px; width:calc(100% - 30px); overflow:hidden; height:32px; margin-top:12px;"><?php echo $pos[4] . ". " . $pos[2] . ", " . $pos[3]; ?></div>
		
				<div style="float:left; margin-top:12px;"><img src="img/telefono2.png" width="19" height="19" /></div>
				<div style="float:left; margin-left:10px; width:calc(100% - 30px); overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[5]; ?></div>
		
				<div style="float:left; margin-top:15px;"><img src="img/email2.png" width="20" height="12" /></div>
				<div style="float:left; margin-left:10px; width:calc(100% - 30px); overflow:hidden; height:20px; margin-top:12px;"><?php echo $pos[6]; ?></div>
			</div>
						
			<?php
		}
		else
		{
			$sinDatos = $sinDatos + 1;
		}
	}
	
	
	if($sinDatos == 2)
	{
		$altura = "height: 268px;";
	}
	else
	{
		?>
        <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:10px;"></div>
        <?php
	}
	?>
    
    
    
    
    
    

    <div style="float:left; width: 100%;">
        <div style="float:left; font-family:'negrita', 'negritaIE'; overflow:hidden; height:17px;">Estado: </div>
        <div style="float:left; margin-left:5px; width:600px; overflow:hidden; height:20px;"><?php echo $nombreEstado; ?></div>
    </div>

    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; overflow:hidden; height:17px; margin-top:10px;">Seguimiento</div>


    <div style="float:left; width:100%; <?php echo $altura;?> overflow:auto;">


        <?php
        //CALCULAR FECHA REPARTO

        $fechaReparto = $fechaEnvio;
        $diaSemana = date("N", strtotime($fechaReparto));

        $modificada = false;


        //echo "<div style='float:left; width:100%;'>Dias de transito: ".$diasTransito."</div>";
        //echo "<div style='float:left; width:100%;'>Fecha emision: ".$fechaEnvio."</div>";


        for ($i = 0; $i < $diasTransito; $i++) {
            if ($modificada == false) {
                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                $diaSemana = date("N", strtotime($fechaReparto));
            } else {
                $modificada = false;
                $i = $i - 1;
            }


            //SI ES SABADO LE SUMO 2 DIAS Y SI ES DOMINGO 1 PARA QUE EL SIGUIENTE DIA DE REPARTO SEA LUNEA
            if ($diaSemana == 6) {
                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                $diaSemana = date("N", strtotime($fechaReparto));
            } else if ($diaSemana == 0) {
                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                $diaSemana = date("N", strtotime($fechaReparto));
            }


            $dia = substr($fechaReparto, 0, 2);
            $mes = substr($fechaReparto, 3, 2);
            $ano = substr($fechaReparto, 6, 4);
            $fechaFestivoBBDD = $ano . "/" . $mes . "/" . $dia;


            //echo "<div style='float:left; width:100%;'>1. Siguiente dia de reparto: ".$fechaReparto."</div>";


            $consult = "SELECT codigopostal FROM festivos WHERE pais='$pais' AND fecha='$fechaFestivoBBDD' AND (codigopostal like '%X%' OR codigopostal='$cp') GROUP BY codigopostal";
            $result = mysqli_query($link, $consult);
            while ($pos = mysqli_fetch_array($result)) {
                if ($modificada == false) {

                    $cpFestivo = $pos[0];

                    if ($cpFestivo == $cp) {
                        //echo "<div style='float:left; width:100%;'>El ".$fechaReparto." es festivo en ".$cpFestivo."</div>";


                        $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                        $diaSemana = date("N", strtotime($fechaReparto));

                        if ($diaSemana == 6) {
                            $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                            $diaSemana = date("N", strtotime($fechaReparto));
                        } else if ($diaSemana == 0) {
                            $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                            $diaSemana = date("N", strtotime($fechaReparto));
                        }


                        //echo "<div style='float:left; width:100%;'>2. Siguiente dia de reparto: ".$fechaReparto."</div>";

                        $modificada = true;
                    } else {
                        if ($cpFestivo == "XXXXX" || $cpFestivo == "XXXX") {
                            //echo "<div style='float:left; width:100%;'>El ".$fechaReparto." es festivo en ".$cpFestivo."</div>";


                            $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                            $diaSemana = date("N", strtotime($fechaReparto));

                            if ($diaSemana == 6) {
                                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                                $diaSemana = date("N", strtotime($fechaReparto));
                            } else if ($diaSemana == 0) {
                                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                                $diaSemana = date("N", strtotime($fechaReparto));
                            }


                            //echo "<div style='float:left; width:100%;'>2. Siguiente dia de reparto: ".$fechaReparto."</div>";

                            $modificada = true;
                        } else {
                            $cpFestivo = str_replace("X", "", $cpFestivo);
                            $cpCortado = substr($cp, 0, strlen($cpFestivo));

                            if ($cpFestivo == $cpCortado) {
                                //echo "<div style='float:left; width:100%;'>El ".$fechaReparto." es festivo en ".$cpFestivo."</div>";


                                $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                                $diaSemana = date("N", strtotime($fechaReparto));

                                if ($diaSemana == 6) {
                                    $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 2 days"));
                                    $diaSemana = date("N", strtotime($fechaReparto));
                                } else if ($diaSemana == 0) {
                                    $fechaReparto = date("d-m-Y", strtotime($fechaReparto . "+ 1 days"));
                                    $diaSemana = date("N", strtotime($fechaReparto));
                                }


                                //echo "<div style='float:left; width:100%;'>2. Siguiente dia de reparto: ".$fechaReparto."</div>";

                                $modificada = true;
                            }
                        }
                    }
                }
            }
        }





        $consult = "SELECT se.estado, e.nombreParaCliente, DATE_FORMAT(se.fecha, '%d-%m-%Y'), i.nombre, i.noMostrar, i.diasTransito, DATE_FORMAT(se.fecha, '%H:%i') 
		FROM recogidasseguimiento se 
		JOIN estados e ON e.idEstado=se.estado 
		LEFT JOIN incidencias i ON i.idIncidencia=se.incidencia 
		WHERE se.idrecogida='$idRecogida' 
		GROUP BY se.estado, se.fecha 
		ORDER BY se.fecha DESC";
        $result = mysqli_query($link, $consult);
        while ($pos = mysqli_fetch_array($result)) {
            $idEstado = $pos[0];
            $estado = $pos[1];
            $fecha = $pos[2];
            $hora = $pos[6];
            $incidencia = $pos[3];
            $noMostrar = $pos[4];
            $incidenciaDiasTransito = $pos[5];
			
			
			if($idEstado == "90")
			{
				$idEstado = "R5";
				$estado = "No realizada";
			}
			
			
			
			if ($idEstado == "4") 
			{
				$estado = $incidencia;

				if ($noMostrar == "0") 
				{
					if ($incidenciaDiasTransito == "1") {
						$diaIncidencia = substr($fecha, 0, 2);
						$mesIncidencia = substr($fecha, 3, 2);
						$anoIncidencia = substr($fecha, 6, 4);

						$diaReparto = substr($fechaReparto, 0, 2);
						$mesReparto = substr($fechaReparto, 3, 2);
						$anoReparto = substr($fechaReparto, 6, 4);

						if (($anoIncidencia < $anoReparto) || ($anoIncidencia == $anoReparto && $mesIncidencia < $mesReparto) || ($anoIncidencia == $anoReparto && $mesIncidencia == $mesReparto && $diaIncidencia < $diaReparto)) 
						{
							$noMostrar = "1";
						}
					} 
					else 
					{
						$noMostrar = "0";
					}
				} 
				else 
				{
					$noMostrar == "1";
				}
			} 
			else 
			{
				$noMostrar = "0";
			}



			if ($noMostrar == "0") {
				?>
				<div style="float:left; width:100%; overflow:hidden; height:17px; margin-top:10px; <?php if ($idEstado == "4") { ?> color:#ea7777; <?php } ?>"><?php echo $fecha . " " . $hora . " - " . $estado; ?></div>
				<?php
			}

            
        }
        ?>
    </div>
    <?php
} else {
    ?>
    <div style="float:left; width:100%; text-align:center">
        <img style="margin-top:10px;" src="img/info5.png" width="79" height="79" /><br /><br />
        El envío seleccionado aún no tiene ningún estado
    </div>
    <?php
}
?>

