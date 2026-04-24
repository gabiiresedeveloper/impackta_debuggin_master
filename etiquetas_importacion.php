<?php

include('connect.php');



if ($_SESSION["idUsuario"] == false)

{

	header("Location: index.php");

}

	

$idCliente = $_SESSION["idCliente"];



$albaranes = json_decode($_GET["albaranes"], true);





$consulta="SELECT imprimirPdf, imprimirCalibracion FROM clientes WHERE idCliente='$idCliente'";

$resultImpr = mysqli_query($link,$consulta);

if ($roweti = mysqli_fetch_array($resultImpr))

{

	$imprimirPdf=$roweti['imprimirPdf'];

	$calibrar=$roweti['imprimirCalibracion'];

}



if($imprimirPdf=="N")

{

	

		header("Content-type: application/octet");
        $nombreetiqueta = Date("U");
	header("Content-Disposition: attachment; filename=\"$nombreetiqueta.tle\"");
	
	

	$razondel="SPEED EXPRESS S.L";

	$cifdel="B-63665087";

	

	$consulta="SELECT a.albaran, a.subAlbaran, a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, a.poblacionDestino, a.servicio, a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, a.telefonoDestino, a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.idCliente, a.aCargo, a.aOrigen, a.albaranPortugal, a.idProvincia FROM albaranes a JOIN agencias ag ON a.aDestino=ag.idAgencia WHERE a.idCliente='$idCliente' ";

	

	for($i=0;$i<count($albaranes);$i++)

	{

		$alb = substr($albaranes[$i],0,7);

		$subalb = substr($albaranes[$i],7,3);

		

		if($i==0)		

			$consulta=$consulta." AND ((a.albaran='$alb' AND a.subAlbaran='$subalb')";

		else

			$consulta=$consulta." OR (a.albaran='$alb' AND a.subAlbaran='$subalb')";

	}

	

	$consulta=$consulta.")";

			

	$texto="";

	

	//var_dump($consulta);

	$resultImpr = mysqli_query($link,$consulta);

	while ($roweti = mysqli_fetch_array($resultImpr))

	{		

		$albaran=$roweti[0];

		$subAlbaran=$roweti[1];

				

		$remitente=utf8_decode($roweti[2]);

		$direccionOrigen=utf8_decode($roweti[3]);

		$poblacionOrigen=utf8_decode($roweti[4]);

	

		$observaciones=utf8_decode($roweti[5]);

		$referencia=utf8_decode($roweti[6]);

	

		$destinatario=utf8_decode($roweti[7]);

		$direccionDestino=utf8_decode($roweti[8]);

		$poblacionDestino=utf8_decode($roweti[9]);

	

		$servicio=$roweti[10];

		$aDestino=$roweti[11];

		$codigoPostalDestino=$roweti[12];

	

		$sabado=$roweti[13];

		$retorno=$roweti[14];

	

		$fechaAlbaran=$roweti[15];

		$dia = substr($fechaAlbaran, 8, 2);

		$mes = substr($fechaAlbaran, 5, 2);

		$ano = substr($fechaAlbaran, 2, 2);

		$fechaAlbaran=$dia."/".$mes."/".$ano;

		

		$portes=$roweti[16];

		$importePortes=$roweti[17];

		

		$rembolso=$roweti[18];

		

		$bultos=$roweti[19];

		$peso=$roweti[20];

		

		$aDestinoNombre=utf8_decode($roweti[21]);

		

		$telefonoDestino=$roweti[22];

		

		$codigoPostalOrigen=$roweti[23];

		$telefonoOrigen=$roweti[24];

		

		$albaranCliente=$roweti[25];

		

		$cliente=$roweti[26];

		

		$aCargo=$roweti[27];

		$aOrigen=$roweti[28];

		

		$albaranPortugal=$roweti[29];

		

		$idProvincia = $roweti[30];

			

		//MAPEO EL SERVICIO

		$consulta1="SELECT mapeo FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='1'";

		$resultImpr1 = mysqli_query($link,$consulta1);

		if ($roweti1 = mysqli_fetch_array($resultImpr1))

		{

			$servicio=$roweti1[0];

		}

		else

		{

			$servicio="000";

		}

		

	

		//$ultimas=$bul;

		for($a=1;$a<=$bultos;$a++)

		{

		

			$texto = $texto. 'FK"*"'."\r\n";

			$texto = $texto. 'N'."\r\n";

			$texto = $texto. 'D11'."\r\n";

			$texto = $texto. 'S3'."\r\n";

			

			if($idCliente!='22290')

			{

				$texto = $texto. 'GG680,20,"TLCTT"'."\r\n";

			}

			

			$texto = $texto. 'A670,375,1,2,2,2,N,"'.$a.'/'.$bultos.'"'."\r\n";

			$texto = $texto. 'A630,370,1,2,2,2,N,"'.$fechaAlbaran.'"'."\r\n";

			

			$texto = $texto. 'A125,15,0,1,1,1,N,"'.$razondel.'"'."\r\n";

			$texto = $texto. 'A525,15,0,1,1,1,N,"'.$cifdel.'"'."\r\n";

			

			if(!empty($referencia))

			{

				//$texto = $texto. 'B670,40,1,1,2,2,40,N,"'.$referencia.'"'."\r\n";

			}

			$texto = $texto. 'A625,40,1,1,2,1,N,"'.$referencia.'"'."\r\n";

			

			$texto = $texto. 'LO578,30,20,525'."\r\n";

			$texto = $texto. 'A595,40,1,2,1,1,R,"DESTINATARIO"'."\r\n";

			$texto = $texto. 'A595,315,1,2,1,1,R,"T.DEST: '.$telefonoDestino.'"'."\r\n";

			$texto = $texto. 'A575,40,1,4,1,1,N,"'.$destinatario.'"'."\r\n";

	

			if(strlen($direccionDestino) > 37)

			{

				$texto = $texto. 'A540,40,1,3,1,1,N,"'.substr($direccionDestino, 0, 37).'"'."\r\n";

				

				if(strlen($direccionDestino) > 74)

				{

					$texto = $texto. 'A505,40,1,3,1,1,N,"'.substr($direccionDestino, 37, 37).'"'."\r\n";

				}

				else

				{

					$texto = $texto. 'A505,40,1,3,1,1,N,"'.substr($direccionDestino, 37, strlen($direccionDestino)-37).'"'."\r\n";

				}

			}

			else

			{

				$texto = $texto. 'A540,40,1,3,1,1,N,"'.$direccionDestino.'"'."\r\n";

			}

			

			

			if(strlen($poblacionDestino) > 20)

			{

				$texto = $texto. 'A470,40,1,1,4,2,N,"'.$codigoPostalDestino.' '.substr($poblacionDestino, 0, 20).'"'."\r\n";

				

				if(strlen($poblacionDestino) > 46)

				{

					$texto = $texto. 'A425,40,1,1,4,2,N,"'.substr($poblacionDestino, 20, 20).'"'."\r\n";

				}

				else

				{

					$texto = $texto. 'A425,40,1,1,4,2,N,"'.substr($poblacionDestino, 20, strlen($poblacionDestino)-20).'"'."\r\n";

				}

			}

			else

			{

				$texto = $texto. 'A470,40,1,1,4,2,N,"'.$codigoPostalDestino.' '.$poblacionDestino.'"'."\r\n";

			}

			

			$texto = $texto. 'LO358,30,20,525'."\r\n";

			$texto = $texto. 'A375,40,1,2,1,1,R,"REMITENTE"'."\r\n";

			$texto = $texto. 'A375,315,1,2,1,1,R,"T.REM: '.$telefonoOrigen.'"'."\r\n";

			$texto = $texto. 'A355,40,1,4,1,1,N,"'.$remitente.'"'."\r\n";

			$texto = $texto. 'A320,40,1,3,1,1,N,"'.$direccionOrigen.'"'."\r\n";

			$texto = $texto. 'A295,40,1,3,1,1,N,"'.$codigoPostalOrigen.' '.$poblacionOrigen.'"'."\r\n";

			

			

			$texto = $texto. 'LO253,30,20,525'."\r\n";

			$texto = $texto. 'A270,40,1,2,1,1,R,"OBSERVACIONES"'."\r\n";

			

			

			if(strlen($observaciones) > 43)

			{

				$texto = $texto. 'A250,40,1,2,2,1,N,"'.substr($observaciones, 0, 43).'"'."\r\n";

				

				if(strlen($observaciones) > 86)

				{

					$texto = $texto. 'A215,40,1,2,2,1,N,"'.substr($observaciones, 43, 43).'"'."\r\n";

				}

				else

				{

					$texto = $texto. 'A215,40,1,2,2,1,N,"'.substr($observaciones, 43, strlen($observaciones)-43).'"'."\r\n";

				}

			}

			else

			{

				$texto = $texto. 'A250,40,1,2,2,1,N,"'.$observaciones.'"'."\r\n";

			}

			

			

			$texto = $texto. 'LO130,30,50,145'."\r\n";

			$texto = $texto. 'LO180,30,2,525'."\r\n";

			$texto = $texto. 'LO155,30,2,525'."\r\n";

			

			

			$texto = $texto. 'A175,40,1,2,1,1,R,"CONTACTO"'."\r\n";

			$texto = $texto. 'A150,40,1,2,1,1,R,"ALB. REC:"'."\r\n";

			$texto = $texto. 'LO130,30,2,525'."\r\n";

			

			$texto = $texto. 'A150,410,1,3,1,1,N,"'.$cliente.'"'."\r\n";

			

			$texto = $texto. 'LO130,400,25,2'."\r\n";

			$texto = $texto. 'LO130,555,50,2'."\r\n";

			

			if($rembolso>0)

			{

				if(empty($albaranPortugal))

				{

					$texto = $texto. 'A340,575,1,3,1,1,N,"REEMB: '.$rembolso.' E"'."\r\n";

				}

				else

				{

					$texto = $texto. 'LS350,565,5,430,640'."\r\n";

					$texto = $texto. 'LS350,715,5,430,640'."\r\n";

					$texto = $texto. 'LO350,565,5,150'."\r\n";

					

					$texto = $texto. 'A395,610,1,1,1,1,N,"CONTRA"'."\r\n";

					$texto = $texto. 'A380,595,1,1,1,1,N,"REEMBOLSO"'."\r\n";

					$texto = $texto. 'A365,580,1,1,1,1,N,"REMBOUTSEMENT"'."\r\n";

					

					if($a==1)

					{

						$texto = $texto. 'A340,575,1,3,1,1,N,"REEMB: '.$rembolso.' E"'."\r\n";

					}

					else

					{

						$texto = $texto. 'A425,675,1,1,1,1,N,"Remessa a Cobrar"'."\r\n";

						$texto = $texto. 'A405,685,1,1,1,1,N,"Verifique '.$albaranPortugal.'"'."\r\n";

					}

				}

			}

			

			

			if($portes=="P")

			{

				$texto = $texto. 'A320,575,1,3,1,1,N,"P.PAGADOS"'."\r\n";

			}

			else

			{

				$texto = $texto. 'A320,575,1,3,1,1,N,"P.DEB"'."\r\n";

			}

			

			if($retorno=="S")

			{

				if(empty($albaranPortugal))

				{

					$texto = $texto. 'A280,575,1,3,2,2,N,"RT"'."\r\n";

				}

				else

				{

					$texto = $texto. 'A240,575,1,5,1,1,N,"BACK"'."\r\n";

				}

			}

			

			if($albaranCliente=="S")

			{

				if(empty($albaranPortugal))

				{

					$texto = $texto. 'A280,650,1,3,2,2,N,"EC"'."\r\n";

				}

				else

				{

					$texto = $texto. 'A300,575,1,5,1,1,N,"DDA"'."\r\n";

				}	

			}

			

			if($sabado=="S")

			{

				if(empty($albaranPortugal))

				{

					$texto = $texto. 'A280,725,1,3,2,2,N,"SB"'."\r\n";

				}

				else

				{

					$texto = $texto. 'A300,700,1,5,1,1,N,"SAB"'."\r\n";

				}

			}

			

			

			$texto = $texto. 'A165,575,1,3,1,1,N,"KG: '.$peso.'"'."\r\n";

			

			$texto = $texto. 'A120,20,1,5,2,1,N,"'.$aDestino.' '.$aDestinoNombre.'"'."\r\n";

			

			$ser=substr($servicio, 0, 2);

			

			if(empty($albaranPortugal))

			{

				$texto = $texto. 'A790,350,1,4,3,3,N,"'.$servicio.'"'."\r\n";

			}

			else

			{

				

				$texto = $texto. 'A790,350,1,4,3,3,N,"'.$ser.'"'."\r\n";

			}

			

			

			

			$bul=$a;

			

			if(strlen($bul)==1)

			{

				$bul='00'.$bul;

			}

			elseif(strlen($bul)==2)

			{

				$bul='0'.$bul;

			}

			

			

			if(!empty($albaranPortugal))

			{

				$texto = $texto. 'A600,725,1,1,1,1,N,"OBJETO PERTENCENTE A REMESSA '.$albaranPortugal.'"'."\r\n";

				

				if($a==1)

				{

					$texto = $texto. 'B435,1130,3,3,2,6,150,N,"'.$albaranPortugal.'"'."\r\n";

					$texto = $texto. 'A430,900,1,3,1,1,N,"'.$albaranPortugal.'"'."\r\n";

				}

				else

				{

					$albPt=substr($albaranPortugal, 2, 8);

					

					$albPt=$albPt+$a-1;

					

					for($x=strlen($albPt);$x<8;$x++)

					{

						$albPt="0".$albPt;

					}

					

					$total=0;

					$pos9=0;

					

					$inicio=substr($albaranPortugal, 0, 2);

					$pos1=substr($albPt, 0, 1);

					$pos2=substr($albPt, 1, 1);

					$pos3=substr($albPt, 2, 1);

					$pos4=substr($albPt, 3, 1);

					$pos5=substr($albPt, 4, 1);

					$pos6=substr($albPt, 5, 1);

					$pos7=substr($albPt, 6, 1);

					$pos8=substr($albPt, 7, 1);

					

					$pos1 = $pos1 * 8;

					$pos2 = $pos2 * 6;

					$pos3 = $pos3 * 4;

					$pos4 = $pos4 * 2;

					$pos5 = $pos5 * 3;

					$pos6 = $pos6 * 5;

					$pos7 = $pos7 * 9;

					$pos8 = $pos8 * 7;

					

					$total = $pos1 + $pos2 + $pos3 + $pos4 + $pos5 + $pos6 + $pos7 + $pos8;

					

					$total = $total % 11;

					

					if($total==0)

						$pos9=5;

					elseif($total==1)

						$pos9=0;

					else

						$pos9=11-$total;

						

					$albPt=$inicio.$albPt.$pos9."PT";

					

					$texto = $texto. 'B435,1130,3,3,2,6,150,N,"'.$albPt.'"'."\r\n";

					$texto = $texto. 'A430,900,1,3,1,1,N,"'.$albPt.'"'."\r\n";

				}

			}

			

			

			for($i=strlen($codigoPostalDestino);$i<=4;$i++)

				$codigoPostalDestino="0".$codigoPostalDestino;

			

			$texto = $texto. 'A625,620,1,3,1,1,N,"Exped. '.$aCargo.'-'.$aOrigen.'-'.$albaran.$subAlbaran.'-'.$bul.'"'."\r\n";

			

			$texto = $texto. 'B635,1130,3,1,3,6,160,N,"'.$aCargo.$aOrigen.$albaran.$subAlbaran.$bul.'"'."\r\n";

					

			$texto = $texto. 'A135,820,1,1,1,1,N,"Direccionamiento: '.$aDestino.'-'.$codigoPostalDestino.'-'.$ser.'-1"'."\r\n";

			

			$texto = $texto. 'B145,1130,3,2,3,6,230,N,"'.$aDestino.$codigoPostalDestino.$ser.'1"'."\r\n";

			

			if($idProvincia=="07" || $idProvincia=="22" || $idProvincia=="25" || $idProvincia=="46")

				$texto  .= 'LO30,900,80,250'."\r\n";

			

			$texto = $texto. 'P1'."\r\n";

			

			if($calibrar==true)

			{

				$actualizarWidget="UPDATE clientes SET imprimirCalibracion='0' WHERE idCliente='$idCliente'";

				$result = mysqli_query($link,$actualizarWidget);



				

				$texto = $texto. 'q719'."\r\n";

				$texto = $texto. 'Q1192'."\r\n";

				$texto = $texto. 'R000,000'."\r\n";

			}

		}

	}

	

	echo $texto;

}

else

{

	require('code128.php');

	$pdf = new PDF_Code128('L','mm',array(100,150));

	

	$consulta="SELECT a.albaran, a.subAlbaran, a.remitente, a.direccionOrigen, a.poblacionOrigen, a.observaciones, a.referencia, a.destinatario, a.direccionDestino, a.poblacionDestino, a.servicio, a.aDestino, a.codigoPostalDestino, a.sabado, a.retorno, a.fecha, a.portes, a.importePortes, a.rembolso, a.bultos, a.peso, ag.nombre, a.telefonoDestino, a.codigoPostalOrigen, a.telefonoOrigen, a.albaranCliente, a.idCliente, a.aCargo, a.aOrigen, a.albaranPortugal FROM albaranes a JOIN agencias ag ON a.aDestino=ag.idAgencia WHERE a.idCliente='$idCliente' ";

	

	for($i=0;$i<count($albaranes);$i++)

	{

		$alb = substr($albaranes[$i],0,7);

		$subalb = substr($albaranes[$i],7,3);

		

		if($i==0)		

			$consulta=$consulta." AND ((a.albaran='$alb' AND a.subAlbaran='$subalb')";

		else

			$consulta=$consulta." OR (a.albaran='$alb' AND a.subAlbaran='$subalb')";

	}

	

	$consulta=$consulta.")";

	

	$resultImpr = mysqli_query($link,$consulta);

	while ($roweti = mysqli_fetch_array($resultImpr))

	{

		$albaran=$roweti[0];

		$subAlbaran=$roweti[1];

		$remitente=utf8_decode($roweti[2]);

		$direccionOrigen=utf8_decode($roweti[3]);

		$poblacionOrigen=utf8_decode($roweti[4]);

	

		$observaciones=utf8_decode($roweti[5]);

		$referencia=utf8_decode($roweti[6]);

	

		$destinatario=utf8_decode($roweti[7]);

		$direccionDestino=utf8_decode($roweti[8]);

		$poblacionDestino=utf8_decode($roweti[9]);

	

		$servicio=$roweti[10];

		$aDestino=$roweti[11];

		$codigoPostalDestino=$roweti[12];

	

		$sabado=$roweti[13];

		$retorno=$roweti[14];

	

		$fechaAlbaran=$roweti[15];

		$dia = substr($fechaAlbaran, 8, 2);

		$mes = substr($fechaAlbaran, 5, 2);

		$ano = substr($fechaAlbaran, 2, 2);

		$fechaAlbaran=$dia."/".$mes."/".$ano;

		

		$portes=$roweti[16];

		$importePortes=$roweti[17];

		

		$rembolso=$roweti[18];

		

		$bultos=$roweti[19];

		$peso=$roweti[20];

		

		$aDestinoNombre=utf8_decode($roweti[21]);

		

		$telefonoDestino=$roweti[22];

		

		$codigoPostalOrigen=$roweti[23];

		$telefonoOrigen=$roweti[24];

		

		$albaranCliente=$roweti[25];

		

		$cliente=$roweti[26];

		

		$aCargo=$roweti[27];

		$aOrigen=$roweti[28];

		

		$albaranPortugal=$roweti[29];

			

		//MAPEO EL SERVICIO

		$consulta1="SELECT mapeo FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='1'";

		$resultImpr1 = mysqli_query($link,$consulta1);

		if ($roweti1 = mysqli_fetch_array($resultImpr1))

		{

			$servicio=$roweti1[0];

		}

		else

		{

			$servicio="000";

		}

		

		for($a=1;$a<=$bultos;$a++)

		{			

			$pdf->AddPage();

	

			//LOGO ETIQUETA

			$pdf->Image('logoetiqueta.jpg',5,3,50);

			

			//FUENTE FONDOS BLANCOS

			$pdf->SetFont('Courier','B',8);

			$pdf->SetTextColor(255);

			

			$pdf->Rect(5,25,65,2.8, 'F');

			$pdf->Text(6,27.2,'DESTINATARIO:');

			$pdf->Text(40,27.2,'T.DEST: '.$telefonoDestino);

			

			

			$pdf->Rect(5,54,65,2.8, 'F');

			$pdf->Text(6,56.2,'REMITENTE:');

			$pdf->Text(40,56.2,'T.REM: '.$telefonoOrigen);

			

			

			$pdf->Rect(5,67,65,2.8, 'F');

			$pdf->Text(6,69.2,'OBSERVACIONES:');

			

			

			$pdf->Rect(5,78,17,2.8, 'F');

			$pdf->Rect(5,78,65,2.8);

			$pdf->Text(6,80,'CONTACTO:');

			

			

			$pdf->Rect(5,80.8,17,2.8, 'F');

			$pdf->Rect(5,80.8,65,2.8);

			$pdf->Rect(5,80.8,45,2.8);

			$pdf->Text(6,83,'ALB.REC:');

			

			//TEXTO EN NEGRO

			$pdf->SetTextColor(0);

			

			//CLIENTE

			$pdf->Text(51,83,'CL: '.$cliente);

			

			//FUENTE SERVICIO

			$pdf->SetFont('Times','B',30);

			

			//SERVICIO SIN LETRA

			$ser=substr($servicio, 0, 2);

			

			//SERVICIO

			if(empty($albaranPortugal))

			{

				$pdf->Text(48,9,$servicio);

			}

			else

			{

				$pdf->Text(48,9,$ser);

			}

			

			

			

			

			//FUENTE REFERENCIA

			$pdf->SetFont('Courier','',8);

			

			//REFERENCIA

			$pdf->Text(6,24,'REF: '.$referencia);

			

			//FUENTE FECHA BULTOS

			$pdf->SetFont('Courier','B',14);

			

			//FECHA

			$pdf->Text(47,24,$fechaAlbaran);

			

			//BULTOS

			$bul=$a;

			

			if(strlen($bul)==1)

			{

				$bul='00'.$bul;

			}

			elseif(strlen($bul)==2)

			{

				$bul='0'.$bul;

			}

			

			$pdf->Text(47,19,$a."/".$bultos);

			

			//FUENTE REMITENTE Y DESTINATARIO

			$pdf->SetFont('Courier','B',10);

			

			//DESTINATARIO

			if(strlen($destinatario)>30)

			{

				$destinatario1=substr($destinatario, 0, 30);

				$destinatario2=substr($destinatario, 31, 30);

				$pdf->Text(6,30.5,$destinatario1);

				$pdf->Text(6,33.5,$destinatario2);

			}

			else

			{

				$pdf->Text(6,30.5,$destinatario);

			}

			//REMITENTE

			$pdf->Text(6,59.5,$remitente);

			

			//FUENTE DIRECCIONES, OBSERVACIONES, PESO, PORTES, REEMBOLSO Y CODIGO DE BARRAS

			$pdf->SetFont('Courier','',10);

			

			//DIRECCION DESTINATARIO

			if(strlen($direccionDestino)>30)

			{

				$direccionDestino1=substr($direccionDestino, 0, 30);

				$direccionDestino2=substr($direccionDestino, 31, 30);

				$pdf->Text(6,37,$direccionDestino1);

				$pdf->Text(6,40.5,$direccionDestino2);

			}

			else

			{

				$pdf->Text(6,37,$direccionDestino);

			}

			

			//DIRECCION REMITENTE

			$direccionOrigen=substr($direccionOrigen, 0, 30);

			$pdf->Text(6,62.7,$direccionOrigen);

			

			//CP Y POBLACION REMITENTE

			$cpPoblaOrigen = $codigoPostalOrigen." ".$poblacionOrigen;

			$direccicpPoblaOrigenonOrigen=substr($cpPoblaOrigen, 0, 30);

			$pdf->Text(6,66,$cpPoblaOrigen); // POBLACION Y CP REMITENTE

			

			

			//OBSERVACIONES

			if(strlen($observaciones)>30)

			{

				$observaciones1=substr($observaciones, 0, 30);

				$observaciones2=substr($observaciones, 31, 30);

				$pdf->Text(6,72.5,$observaciones1);

				$pdf->Text(6,76,$observaciones2);

			}

			else

			{

				$pdf->Text(6,72.5,$observaciones);

			}

			

			

			//FUENTE NUMERO ALBARAN, PESO, REEMBOLSO, Y PORTES

			$pdf->SetFont('Courier','',9);

			

			//PESO

			$pdf->Text(72,82,'KG: '.$peso);

			

			//REEMBOLSO

			if($rembolso>0)

			{

				if(empty($albaranPortugal))

				{

					$pdf->Text(72,60,'REEMB: '.$rembolso);

				}

				else

				{

					$pdf->SetFont('Courier','B',7);

					$pdf->Line(72,57,95,57);

					$pdf->Line(72,57,83,48);

					$pdf->Line(95,57,83,48);

					

					$pdf->Text(79,52.5,'CONTRA');

					$pdf->Text(76.5,54.5,'REEMBOLSO');

					$pdf->Text(73.5,56.6,'REMBOUTSEMENT');

					

					if($a==1)

					{

						$pdf->SetFont('Courier','',9);

						$pdf->Text(72,60,'REEMB: '.$rembolso);

					}

					else

					{

						$pdf->SetFont('Courier','',6);

						$pdf->Text(90,50,'Remessa a Cobrar');

						$pdf->Text(92,53,'Verifique '.$albaranPortugal);

					}

				}

				

			}

			

			$pdf->SetFont('Courier','',9);

			

			//PORTES

			if($portes=="P")

			{

				$pdf->Text(72,63,'P.PAGADOS');

			}

			else

			{

				$pdf->Text(72,63,'P.DEB');

			}

			

		

			

			//CODIGO DE BARRAS

			$pdf->Text(75,24,'Exped. '.$aOrigen."-".$aCargo."-".$albaran.$subAlbaran."-".$bul);

			

			//FUENTE POBLACION DESTINO

			$pdf->SetFont('Courier','B',15);

			

			//CP Y POBLACION DESTINO

			if(strlen($poblacionDestino)>14)

			{

				$pdf->Text(6,47,$codigoPostalDestino);

				$pdf->Text(6,52,$poblacionDestino);

			}

			else

			{

				$pdf->Text(6,47,$codigoPostalDestino." ".$poblacionDestino);

			}

			

			//FUENTE AVISOS, RT, SB, EC

			$pdf->SetFont('Courier','B',20);

			

			//CON RETORNO

			if($retorno=="S")

			{

				if(empty($albaranPortugal))

				{

					$pdf->Text(72,70,'RT');

				}

				else

				{

					$pdf->Text(72,77,'BACK');

				} 

			}

			

			//ENTREGA SABADO

			if($sabado=="S")

			{

				if(empty($albaranPortugal))

				{

					$pdf->Text(88,70,'SB'); 

				}

				else

				{

					$pdf->Text(86,70,'SAB');

				}

			}

			

			// ALBARAN CLIENTE

			if($albaranCliente=="S")

			{

				if(empty($albaranPortugal))

				{

					$pdf->Text(80,70,'EC');  

				}

				else

				{

					$pdf->Text(72,70,'DDA');  

				}

			}

					

			

			//FUENTE AGENCIA DESTINO

			$pdf->SetFont('Courier','B',26);

			

			//SERVICIO

			$pdf->Text(5,95,$aDestino." ".$aDestinoNombre);

			

			//FUENTE DIRECCIONAMIENTO

			$pdf->SetFont('Courier','',6);

			

						

			for($i=strlen($codigoPostalDestino);$i<=4;$i++)

				$codigoPostalDestino="0".$codigoPostalDestino;



						

			

			

			//COGIDO DE BARRAS

			$code=$aOrigen.$aCargo.$albaran.$subAlbaran.$bul;

			$pdf->Code128(68,1,$code,81,19);

			

			

			

			//DIRECCIONAMIENTO

			$pdf->Text(100,87,'Direccionamiento: '.$aDestino.'-'.$codigoPostalDestino.'-'.$ser.'-1');

			

					

			

			if (is_numeric($codigoPostalDestino))

			{

				//CODIGO DE BARRAS DIRECCIONAMIENTO

				$pdf->i25(100,55,$aDestino.$codigoPostalDestino.$ser.'1');	

			}

			else

			{

				$cp="";

				

				$longitud = strlen($codigoPostalDestino);

				

				for ($i=0; $i<=$longitud; $i++)

				{

					$current=substr($codigoPostalDestino,$i,1);

					

					if (is_numeric($current))

					{

						$cp = $cp.$current;

					}

				}

								

				//CODIGO DE BARRAS DIRECCIONAMIENTO

				$pdf->i25(100,55,$aDestino.$cp.$ser.'1');	

			}

			

			

			

			//CODIGO DE BARRAS PORTUGAL

			if(!empty($albaranPortugal))

			{

				$pdf->SetFont('Courier','B',7);

				$pdf->Text(90,27,'OBJETO PERTENECE A REMESSA '.$albaranPortugal);

				

				$pdf->SetFont('Courier','B',9);

				

				if($a==1)

				{

					$pdf->Code128(74,28,$albaranPortugal,75,19);

					$pdf->Text(120,50,$albaranPortugal);

				}

				else

				{										

					$albPt=substr($albaranPortugal, 2, 8);

					

					$albPt=$albPt+$a-2;

					

									

					for($x=strlen($albPt);$x<8;$x++)

					{

						$albPt="0".$albPt;

					}

					

					$total=0;

					$pos9=0;

					

					$inicio=substr($albaranPortugal, 0, 2);

					$pos1=substr($albPt, 0, 1);

					$pos2=substr($albPt, 1, 1);

					$pos3=substr($albPt, 2, 1);

					$pos4=substr($albPt, 3, 1);

					$pos5=substr($albPt, 4, 1);

					$pos6=substr($albPt, 5, 1);

					$pos7=substr($albPt, 6, 1);

					$pos8=substr($albPt, 7, 1);

					

					$pos1 = $pos1 * 8;

					$pos2 = $pos2 * 6;

					$pos3 = $pos3 * 4;

					$pos4 = $pos4 * 2;

					$pos5 = $pos5 * 3;

					$pos6 = $pos6 * 5;

					$pos7 = $pos7 * 9;

					$pos8 = $pos8 * 7;

					

					$total = $pos1 + $pos2 + $pos3 + $pos4 + $pos5 + $pos6 + $pos7 + $pos8;

					

					

					$total = $total % 11;			

					

					if($total==0)

						$pos9=5;

					elseif($total==1)

						$pos9=0;

					else

						$pos9=11-$total;

						

						

					$albPt=$inicio.$albPt.$pos9."PT";

					

					$pdf->Code128(74,28,$albPt,75,19);

					$pdf->Text(120,50,$albPt);

					

				}

			}

		}

	}

	

	$pdf->Output();

}

?>