<?php
include('../connect.php');


$respuesta = array();


//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_POST["uid"]) && isset($_POST["id_order"]))
{
    $uid = $_POST["uid"];
    $id_order = $_POST["id_order"];
    
    
        
    if(!empty($uid) && !empty($id_order))
    {

        if ($_SESSION['demo'] == "true" || $_SESSION['demo'] == true) {

            array_push($respuesta, 'https://impackta.com/version3/img/pod_demo.jpg');
        }
        else
        {
            $sql = "SELECT ap.serviciocompleto, c.idCliente  
            FROM clientes c 
            JOIN albaranes_ecommerce ap ON ap.idCliente=c.idCliente 
            WHERE (c.uidasmgls = ? OR c.`526uidasmgsl` = ?) AND ap.idEcommerce = ?";
            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('sss', $uid, $uid, $id_order);
            $sentencia->execute();

            $sentencia->bind_result($serviciocompleto, $idCliente);


            if ($sentencia->fetch())
            {
                $sentencia->close();                               
                
                $consulta = "SELECT link FROM path_al_pod WHERE albimpackta = '$serviciocompleto' group by link";
                $resultEnca = mysqli_query($link, $consulta);

                while ($pos = mysqli_fetch_array($resultEnca)) {
                    array_push($respuesta, $pos[0]);
                }
                
            }   
            else
            {
                $sentencia->close();      

                //PRFP-16
                //consultamos la tabla recogidas_ecommerce

                $sql = "SELECT concat(r.albaran, r.subalbaran) from recogidas_ecommerce re join recogidas r on re.idRecogida = r.idRecogida  where re.idEcommerce = ?";
                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('s', $id_order);
                $sentencia->execute();
                $sentencia->bind_result($serviciocompleto);

                if($sentencia->fetch()){
                    
                    $consulta = "SELECT link FROM path_al_pod WHERE albimpackta = '$serviciocompleto' group by link";
                    $resultEnca = mysqli_query($link, $consulta);
        
                    while ($pos = mysqli_fetch_array($resultEnca)) {
                        array_push($respuesta, $pos[0]);
                    }

                }

                $sentencia->close();
            }
        }
    }
}



echo json_encode($respuesta);
?> 