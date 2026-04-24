<?php
include('../connect.php');

//PRFP-25
//Necesitamos devolver los campos GENERA_RECOGIDA y KM para saber si tenemos que cambiar las pantallas de grabacion.
//Cargamos el array cargado en comprobacion_login.php
$direccionesOrigen = $_SESSION["direccionesOrigen"];

if(isset($_POST["uid"]))
{
    $uid = $_POST["uid"];
    
    
    $respuesta = array();

    //PRFP-25
    //Agregamos campos al select.
    $sql = "SELECT dho.idDireccionHabitual, dho.remitente, dho.poblacion, dho.direccion, dho.predeterminado, dho.codigoPostal, dho.telefono, dho.email, dho.pais, (SELECT e.idAgencia FROM empresasrutasagencias e WHERE e.idRuta = '6' AND e.idEmpresa = dho.idEmpresa) as aOrigen
    FROM direccioneshabitualesorigen dho 
    JOIN clientes c ON c.idCliente=dho.idCliente 
    WHERE (c.uidasmgls = ? OR c.`526uidasmgsl` = ?) AND dho.idCliente = ? ORDER BY dho.predeterminado DESC";
    $sentencia = $link->prepare($sql);
    $sentencia->bind_param('sss', $uid, $uid, $_SESSION["idCliente"]);
    $sentencia->execute();

    $sentencia->bind_result($idOrigen, $remitente, $poblacion, $direccion, $predeterminado, $codigoPostal, $telefono, $email, $pais, $aOrigen);


    while ($sentencia->fetch())
    {
        $origenes = array();
                
        array_push($origenes, $idOrigen);
        array_push($origenes, $remitente);
        array_push($origenes, $poblacion);
        array_push($origenes, $direccion);
        array_push($origenes, $predeterminado);
        
        //PRFP-25
        //Recorremos el array
        //Agremamos los campos GENERA_RECOGIDA y KM
        //calculamos el indice de la direccion actual
        $key = 0;
        for ($i=0; $i < count($direccionesOrigen); $i++) { 
            if($direccionesOrigen[$i][0] == $idOrigen){
                $key = $i;
            }
        }
        //agregamos los campos que necesitamos
        array_push($origenes, $direccionesOrigen[$key][11]); //genera_recogida
        array_push($origenes, intval($direccionesOrigen[$key][12])); //kms

        //agregamos los nuevos campos del select
        array_push($origenes, $codigoPostal);
        array_push($origenes, $telefono);
        array_push($origenes, $email);
        array_push($origenes, $pais);
        array_push($origenes, $aOrigen);

        array_push($respuesta, $origenes);
    }

    $sentencia->close();
}

echo json_encode($respuesta);

?>