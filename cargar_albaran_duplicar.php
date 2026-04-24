<?php
include('connect.php');
$albaran = $_POST['albaran'];
$response = [];
$consulta = 'SELECT 
                codigoDepartamento, 
                remitente, 
                codigopostalorigen, 
                poblacionorigen, 
                direccionorigen, 
                telefonoorigen, 
                emailorigen, 
                destinatario, 
                codigopostaldestino, 
                poblaciondestino, 
                direcciondestino, 
                telefonodestino, 
                emaildestino, 
                movildestino, 
                servicio, 
                peso, 
                bultos, 
                observaciones, 
                rembolso, 
                retorno, 
                sabado, 
                albarancliente, 
                avisosms, 
                avisoemaildestino, 
                avisoemailorigen, 
                gestionorigen, 
                gestiondestino, 
                anticipo, 
                paisdestino, 
                paisorigen, 
                despaletizar, 
                citaprevia, 
                trampilla, 
                centrocoste,
                valor,
                descripcionmercancia
            from albaranes 
            WHERE serviciocompleto ="' . $albaran . '"';
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_assoc($result)) {
    $response = $pos;
}

echo json_encode($response);
