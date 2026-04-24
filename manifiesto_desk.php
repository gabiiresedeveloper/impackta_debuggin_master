<?php
if(isset($_GET["idCliente"]) && isset($_GET["idTrafico"]))
{
    require_once 'global.php';
    $link = new mysqli($ip, $user, $pass, $bbdd);   
    $link->set_charset("utf8");


    $idCliente = $_GET["idCliente"];
    $idTrafico = $_GET["idTrafico"];



    $consulta = 'SELECT DATE_FORMAT(NOW(), "%d/%m/%Y %H:%i:%s")';
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $fechaHoy = $pos[0];
    } else {
        $fechaHoy = date("d/m/Y H:i:s");
    }



    $alb = 1;

    $altura = 21;

    $max = 43;



    $totalAlb = 0;

    $totalReemb = 0;

    $totalBul = 0;

    $totalPeso = 0;



    $direccionRecogida = "";
    $horarioTrafico = "";
    $nombreCliente = "";





    $consulta = "SELECT dho.remitente, dho.codigoPostal, dho.poblacion, dho.direccion, t.horaDesde, t.horaLimite, c.nombre 
    FROM direccioneshabitualesorigen dho 
    JOIN trafico t ON dho.idDireccionHabitual=t.idOrigen 
    JOIN clientes c ON t.idCliente=c.idCliente 
    WHERE t.idTrafico='$idTrafico'";

    $resultMani = mysqli_query($link, $consulta);

    if ($pos = mysqli_fetch_array($resultMani)) {

        $direccionRecogida = $pos[0] . ". " . $pos[1] . ", " . $pos[2] . ". " . $pos[3];
        $horarioTrafico = "Recoger de " . $pos[4] . " a " . $pos[5];
        $nombreCliente = $pos[6];
    }







    require('code128.php');

    $pdf = new PDF_Code128('L', 'mm', 'A4');







    //CAPTURO TODOS LOS ALBARANES DE LA LLAMADA DE TRAFICO INDICADA PARA IMPRIMIR EL TRAFICO

    $consulta = "SELECT a.albaran, a.subAlbaran, a.servicio, a.destinatario, a.direccionDestino, a.poblacionDestino, a.codigoPostalDestino, a.rembolso, a.bultos, a.peso, a.codigoDepartamento, a.retorno, a.referencia, a.portes, mar.albruta  
    FROM albaranes a 
    JOIN traficolineas tl ON tl.albaran=a.albaran AND tl.subAlbaran=a.subAlbaran 
    LEFT JOIN matchingalbruta mar ON mar.albmyimpackta=a.serviciocompleto 
    WHERE a.anulado='0' AND a.idCliente='$idCliente' AND tl.idTrafico='$idTrafico' ";




    if($idCliente != '28024' && $idCliente != '28411')
    {
        $consulta.= " AND a.inactivo='0' ";
    }


    $consulta.= " GROUP BY a.serviciocompleto ";


    $resultMani = mysqli_query($link, $consulta);

    while ($pos = mysqli_fetch_array($resultMani)) {

        $destinatario = $pos['destinatario'];

        $direccion = $pos['direccionDestino'];

        $poblacion = $pos['poblacionDestino'];

        
        $destinatario = substr($destinatario, 0, 22);

        $direccion = substr($direccion, 0, 31);

        $poblacion = substr($poblacion, 0, 18);



        if ($alb == 1 || $alb == $max) {

            $alb = 1;

            $pdf->AddPage();

            $pdf->SetFont('Courier', '', 25);

            $pdf->Text(120, 12, 'MANIFIESTO');



            $pdf->SetFont('Courier', '', 9);

            $pdf->Text(10, 10, 'Cliente: ' . $idCliente . " - " . utf8_decode($nombreCliente));

            $pdf->Text(10, 14, 'Fecha: ' . $fechaHoy . " | " . $horarioTrafico);



            if($idCliente != "50128")
            {
                $pdf->Text(10, 18, 'Recogida: ' . $direccionRecogida);
            }
        


            $pdf->Rect(10, 20, 23, 4);

            if($idCliente == "50128")
            {
                $pdf->Text(11, 23, 'SPEDIZIONE');
            }
            else
            {
                $pdf->Text(11, 23, '  ALBARAN');
            }

            
            $pdf->Rect(33, 20, 41, 4);

            if($idCliente == "50128")
            {
                $pdf->Text(48, 23, 'SERVIZI');
            }
            else
            {
                $pdf->Text(48, 23, 'SERVICIO');
            }
            

            $pdf->Rect(74, 20, 44, 4);

            if($idCliente == "50128")
            {
                $pdf->Text(85, 23, ' NOMINATIVO');
            }
            else
            {
                $pdf->Text(85, 23, 'DESTINATARIO');
            }
            

            $pdf->Rect(118, 20, 61, 4);

            if($idCliente == "50128")
            {
                $pdf->Text(140, 23, 'INDIRIZZO');
            }
            else
            {
                $pdf->Text(140, 23, 'DIRECCION');
            }

            $pdf->Rect(179, 20, 31, 4);


            if($idCliente == "50128")
            {
                $pdf->Text(187, 23, ' LOCALITA');
            }
            else
            {
                $pdf->Text(187, 23, 'POBLACION');
            }

            $pdf->Rect(210, 20, 11, 4);

            if($idCliente == "50128")
            {
                $pdf->Text(214, 23, 'ZP');
            }
            else
            {
                $pdf->Text(214, 23, 'CP');
            }

            $pdf->Rect(221, 20, 10.5, 4);

            $pdf->Text(221.5, 23, 'REEMB');

            $pdf->Rect(231.5, 20, 8, 4);

            $pdf->Text(232.5, 23, 'BUL');

            $pdf->Rect(239.5, 20, 9, 4);

            $pdf->Text(238, 23, ' PESO');

    //        $pdf->Rect(227, 20, 8, 4);
    //        $pdf->Text(228, 23, 'DEP');

            $pdf->Rect(248.5, 20, 5, 4);

            $pdf->Text(249, 23, 'RT');

            $pdf->Rect(253.5, 20, 21, 4);

            if($idCliente == "50128")
            {
                $pdf->Text(254.5, 23, 'REFERIMENTI');
            }
            else
            {
                $pdf->Text(254.5, 23, 'REFERENCIA');
            }

            $pdf->Rect(274.5, 20, 5, 4);

            $pdf->Text(275, 23, 'PR');



            $pdf->Code128(200, 5, $idTrafico, 50, 10);





            $altura = 24;
        }



        $pdf->Rect(10, $altura, 23, 4);

        $pdf->Rect(33, $altura, 41, 4);

        $pdf->Rect(74, $altura, 44, 4);

        $pdf->Rect(118, $altura, 61, 4);

        $pdf->Rect(179, $altura, 31, 4);

        $pdf->Rect(210, $altura, 11, 4);

        $pdf->Rect(221, $altura, 10.5, 4);

        $pdf->Rect(231.5, $altura, 8, 4);

        $pdf->Rect(239.5, $altura, 9, 4);

        //$pdf->Rect(227, $altura, 8, 4);

        $pdf->Rect(248.5, $altura, 5, 4);

        $pdf->Rect(253.5, $altura, 21, 4);

        $pdf->Rect(274.5, $altura, 5, 4);



        if($idCliente == "50128")
        {
            $pdf->Text(11, $altura + 3, "WW".$pos['albruta']);
        }
        else
        {                
            $pdf->Text(11, $altura + 3, $pos['albaran'] . "/" . $pos['subAlbaran']);   
        }

        

        $consulta = "select nombre from servicios where idServicio ='" . $pos['servicio'] . "'";

        $resul = mysqli_query($link, $consulta);

        if ($poss = mysqli_fetch_array($resul)) {

            $descripcion = $poss['nombre'];
        }



        ////////////////HC////////////////////////////////////////////////////////
        //SI ESTAMOS HABLANDO DE UNO DE LOS SERVICIOS NUEVOS QUE PONGA EL NOMBRE/

        if ($pos['servicio'] == '3100' || $pos['servicio'] == '3200' || $pos['servicio'] == '3300' || $pos['servicio'] == '3400' || $pos['servicio'] == '3500' || $pos['servicio'] == '3600') {

            $consulta = "select nombre from serviciosinternacional where idServicio =" . $pos['servicio'];

            $resul = mysqli_query($link, $consulta);

            if ($poss = mysqli_fetch_array($resul)) {

                $descripcion = $poss['nombre'];
            }
        }



        $pdf->Text(34, $altura + 3, $descripcion);

        $pdf->Text(74.5, $altura + 3, utf8_decode($destinatario));

        $pdf->Text(118.5, $altura + 3, utf8_decode($direccion));

        $pdf->Text(179.5, $altura + 3, utf8_decode($poblacion));

        $pdf->Text(210.5, $altura + 3, $pos['codigoPostalDestino']);

        $pdf->Text(221.5, $altura + 3, $pos['rembolso']);

        $pdf->Text(232, $altura + 3, $pos['bultos']);

        $pdf->Text(240, $altura + 3, $pos['peso']);

        //$pdf->Text(228, $altura + 3, $pos['codigoDepartamento']);

        $pdf->Text(249, $altura + 3, $pos['retorno']);

        $pdf->Text(254, $altura + 3, $pos['referencia']);

        $pdf->Text(275, $altura + 3, $pos['portes']);





        $altura = $altura + 4;



        $alb = $alb + 1;



        $totalAlb = $totalAlb + 1;

        $totalReemb = $totalReemb + $pos['rembolso'];

        $totalBul = $totalBul + $pos['bultos'];

        $totalPeso = $totalPeso + $pos['peso'];
        
    }



    $pdf->Rect(221, $altura, 10.5, 4);

    $pdf->Rect(231.5, $altura, 8, 4);

    $pdf->Rect(239.5, $altura, 9, 4);

    $pdf->Rect(248.5, $altura, 31, 4);



    $pdf->Text(221.1, $altura + 3, $totalReemb);

    $pdf->Text(231.6, $altura + 3, $totalBul);

    $pdf->Text(239.6, $altura + 3, $totalPeso);

    $pdf->Text(248.6, $altura + 3, 'Total Alb.:' . $totalAlb);



    $pdf->Output();
}
else
{
    echo "No se ha recibido idCliente e idTrafico";
}


?> 