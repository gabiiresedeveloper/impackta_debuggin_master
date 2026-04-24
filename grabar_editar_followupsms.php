<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$nombreUsuario = $_SESSION["nombreUsuario"];


$id = $_POST["id"];
$nombre = $_POST["nombre"];
$remitente = $_POST["remitente"];
$estado = $_POST["estado"];
$texto = $_POST["texto"];
$activo = $_POST["activo"];

$fechaInicio = $_POST["fechaInicio"];
$fechaFinal = $_POST["fechaFinal"];
$provincias = json_decode($_POST["provincias"], true);
$etiquetas = json_decode($_POST["etiquetas"], true);
$paises = json_decode($_POST["paises"], true);
$referencias = json_decode($_POST["referencias"], true);
$departamentos = json_decode($_POST["departamentos"], true);
$etiquetasEnvio = json_decode($_POST["etiquetasEnvio"], true);
$servicios = json_decode($_POST["servicios"], true);


if($activo=="true")
{
    $activo = '1';
}
 else
{
    $activo = '0';
}


$nombre = str_replace("'", "''", $nombre);
$estado = str_replace("'", "''", $estado);
$remitente = str_replace("'", "''", $remitente);
$texto = str_replace("'", "''", $texto);
		
	


$consulta="UPDATE followupsms SET idEstado='$estado', nombre='$nombre', remitente='$remitente', texto='$texto' ";

if(empty($fechaInicio))
	$consulta = $consulta.", fechaDesde=NULL";
else
	$consulta = $consulta.", fechaDesde='$fechaInicio'";
	
if(empty($fechaFinal))
	$consulta = $consulta.", fechaHasta=NULL";
else
	$consulta = $consulta.", fechaHasta='$fechaFinal'";
	
	
$consulta = $consulta.", activo='$activo', usuarioModificacion='$nombreUsuario', fechaModificacion=NOW() WHERE idFollowUp='$id'";
$result = mysqli_query($link,$consulta);




$consulta = "DELETE FROM followupsmsetiquetas WHERE idFollowUp = '$id'";
$result = mysqli_query($link,$consulta);

$consulta = "DELETE FROM followupsmsetiquetasenvio WHERE idFollowUp = '$id'";
$result = mysqli_query($link,$consulta);

$consulta = "DELETE FROM followupsmspaises WHERE idFollowUp = '$id'";
$result = mysqli_query($link,$consulta);

$consulta = "DELETE FROM followupsmsservicios WHERE idFollowUp = '$id'";
$result = mysqli_query($link,$consulta);

$consulta = "DELETE FROM followupsmsdepartamento WHERE idFollowUp = '$id'";
$result = mysqli_query($link,$consulta);

$consulta = "DELETE FROM followupsmsreferencia WHERE idFollowUp = '$id'";
$result = mysqli_query($link,$consulta);

$consulta = "DELETE FROM followupsmsmapa WHERE idFollowUp = '$id'";
$result = mysqli_query($link,$consulta);




			
	
//AÑADO ETIQUETAS
for($i=0; $i < count($etiquetas); $i++)
{		
        $eti = $etiquetas[$i];

        $consulta="INSERT INTO followupsmsetiquetas(idFollowUp, idEtiqueta) VALUES ('$id', '$eti[0]')";
        $result = mysqli_query($link,$consulta);
}





//AÑADO ETIQUETAS ENVIO
for($i=0; $i < count($etiquetasEnvio); $i++)
{		
        $eti = $etiquetasEnvio[$i];

        $consulta="INSERT INTO followupsmsetiquetasenvio(idFollowUp, idEtiqueta) VALUES ('$id', '$eti[0]')";
        $result = mysqli_query($link,$consulta);
}






//AÑADO PAISES
for($i=0; $i < count($paises); $i++)
{		
        $p = $paises[$i][0];

        $consulta="INSERT INTO followupsmspaises(idFollowUp, pais) VALUES ('$id', '$p')";
        $result = mysqli_query($link,$consulta);
}



//AÑADO servicios
for($i=0; $i < count($servicios); $i++)
{		
        $p = $servicios[$i][1];

        $consulta="INSERT INTO followupsmsservicios(idFollowUp, idServicio) VALUES ('$id', '$p')";
        $result = mysqli_query($link,$consulta);
}




//AÑADO departamentos
for($i=0; $i < count($departamentos); $i++)
{		
        $p = $departamentos[$i][1];

        $consulta="INSERT INTO followupsmsdepartamento(idFollowUp, departamento) VALUES ('$id', '$p')";
        $result = mysqli_query($link,$consulta);
}




//AÑADO referencia
for($i=0; $i < count($referencias); $i++)
{		
        $p = $referencias[$i][1];

        $consulta="INSERT INTO followupsmsreferencia(idFollowUp, referencia) VALUES ('$id', '$p')";
        $result = mysqli_query($link,$consulta);
}




//AÑADO EL MAPEO GEOGRAFICO
for($i=0; $i < count($provincias); $i++)
{
        if($provincias[$i]=="Lleida")
        {
                $pro = "25";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Girona")
        {
                $pro = "17";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Barcelona")
        {
                $pro = "08";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Tarragona")
        {
                $pro = "43";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Huesca")
        {
                $pro = "22";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Zaragoza")
        {
                $pro = "50";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Teruel")
        {
                $pro = "44";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Castellón")
        {
                $pro = "12";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Valencia")
        {
                $pro = "46";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Alicante")
        {
                $pro = "03";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Murcia")
        {
                $pro = "30";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Huelva")
        {
                $pro = "21";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Cádiz")
        {
                $pro = "11";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Sevilla")
        {
                $pro = "41";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Córdoba")
        {
                $pro = "14";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Jaén")
        {
                $pro = "23";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Málaga")
        {
                $pro = "29";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Granada")
        {
                $pro = "18";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Almería")
        {
                $pro = "04";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Madrid")
        {
                $pro = "28";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Cáceres")
        {
                $pro = "10";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Badajoz")
        {
                $pro = "06";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Toledo")
        {
                $pro = "45";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Ciudad_Real")
        {
                $pro = "13";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Albacete")
        {
                $pro = "02";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Cuenca")
        {
                $pro = "16";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Guadalajara")
        {
                $pro = "19";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Soria")
        {
                $pro = "42";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Burgos")
        {
                $pro = "09";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Palencia")
        {
                $pro = "34";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Segovia")
        {
                $pro = "40";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Ávila")
        {
                $pro = "05";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Valladolid")
        {
                $pro = "47";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Zamora")
        {
                $pro = "49";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Salamanca")
        {
                $pro = "37";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="León")
        {
                $pro = "24";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Andorra")
        {
                $pro = "90";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="La_Rioja")
        {
                $pro = "26";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Navarra")
        {
                $pro = "31";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Guipúzcua")
        {
                $pro = "20";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Vizcaya")
        {
                $pro = "48";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Álava")
        {
                $pro = "01";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Cantabria")
        {
                $pro = "39";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Asturias")
        {
                $pro = "33";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Lugo")
        {
                $pro = "27";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="La_Coruna")
        {
                $pro = "15";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }		
        elseif($provincias[$i]=="Pontevedra")
        {
                $pro = "36";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Ourense")
        {
                $pro = "32";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }		
        elseif($provincias[$i]=="Baleares")
        {
                $pro = "07";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Las_Palmas")
        {
                $pro = "35";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Santa_Cruz_de_Tenerife")
        {
                $pro = "38";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Portugal")
        {
                $pro = "91";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);

                $pro = "94";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Ceuta")
        {
                $pro = "51";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
        elseif($provincias[$i]=="Melilla")
        {
                $pro = "52";
                $consulta="INSERT INTO followupsmsmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
                $result = mysqli_query($link,$consulta);
        }
}

  //cogemos el parametro
  $idTiendas = $_POST["idTiendas"];

  //borro los registros previos, por si existia alguno (solo funciona en caso de la edicion)
  $sentencia = $link->prepare("DELETE FROM 
                                  followupsmsecommerce
                          WHERE idFollowUp = ?");
  $sentencia->bind_param("s", $id);
  $sentencia->execute();
  $sentencia->close();

  //grabo los registros.
  for ($i = 0; $i < count($idTiendas); $i++) {
          $sentencia = $link->prepare("REPLACE INTO 
                                          followupsmsecommerce
                                  (idFollowUp, idEcommerce) 
                                  VALUES(?, ?)");
          $element = $idTiendas[$i];
          $sentencia->bind_param("ss", $id, $element[1]);
          $sentencia->execute();
  }

  try {
          $sentencia->close();
  } catch (error $e) {
          //no se lanzo ninguna query.
  }




echo $id;
?>