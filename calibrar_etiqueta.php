<?php

header("Content-type: application/octet");
header("Content-Disposition: attachment; filename=\"my-data.tle\"");

$texto  = 'q719'."\r\n";
$texto  .= 'Q1192'."\r\n";
$texto  .= 'R000,000'."\r\n";

		
$texto  .= 'FK"*"'."\r\n";
$texto  .= 'N'."\r\n";
$texto  .= 'D11'."\r\n";
$texto  .= 'S5'."\r\n";

$texto  .= 'GG680,20,"TLCTT"'."\r\n";


$texto  .= 'A670,375,1,2,2,2,N,"X/X"'."\r\n";
$texto  .= 'A630,370,1,2,2,2,N,"XX/XX/XX"'."\r\n";

$texto  .= 'A125,15,0,1,1,1,N,"IMPACKTA"'."\r\n";
$texto  .= 'A525,15,0,1,1,1,N,""'."\r\n";

$texto  .= 'LO578,30,20,525'."\r\n";
$texto  .= 'A595,40,1,2,1,1,R,"DESTINATARIO"'."\r\n";
$texto  .= 'A595,315,1,2,1,1,R,"T.DEST:"'."\r\n";
$texto  .= 'A575,40,1,4,1,1,N,"XXXXX XXXXXXXXXX"'."\r\n";

$texto  .= 'A540,40,1,3,1,1,N,"XXXXX XXXXXX XXXXXXXX"'."\r\n";
$texto  .= 'A470,40,1,1,4,2,N,"XXXXX XXXXXXXXXXXXXX"'."\r\n";


$texto  .= 'LO358,30,20,525'."\r\n";
$texto  .= 'A375,40,1,2,1,1,R,"REMITENTE"'."\r\n";
$texto  .= 'A375,315,1,2,1,1,R,"T.REM:"'."\r\n";
$texto  .= 'A355,40,1,4,1,1,N,"XXXXX XXX XXXXXXXX"'."\r\n";
$texto  .= 'A320,40,1,3,1,1,N,"XXXXXXX XXXXXXXX XX X"'."\r\n";
$texto  .= 'A295,40,1,3,1,1,N,"XXXXX XXXXXXXXX XX XXXXX"'."\r\n";


$texto  .= 'LO253,30,20,525'."\r\n";
$texto  .= 'A270,40,1,2,1,1,R,"OBSERVACIONES"'."\r\n";


$texto  .= 'LO130,30,50,145'."\r\n";
$texto  .= 'LO180,30,2,525'."\r\n";
$texto  .= 'LO155,30,2,525'."\r\n";


$texto  .= 'A175,40,1,2,1,1,R,"CONTACTO"'."\r\n";
$texto  .= 'A150,40,1,2,1,1,R,"ALB. REC:"'."\r\n";
$texto  .= 'LO130,30,2,525'."\r\n";

$texto  .= 'A150,410,1,3,1,1,N,"XXXXX"'."\r\n";

$texto  .= 'LO130,400,25,2'."\r\n";
$texto  .= 'LO130,555,50,2'."\r\n";


$texto  .= 'A165,575,1,3,1,1,N,"KG:"'."\r\n";

$texto  .= 'A120,20,1,5,2,1,N,"XXXXXX XXXXXXXXXXXXXX XX"'."\r\n";

$texto  .= 'A790,350,1,4,3,3,N,"XXX"'."\r\n";

$texto  .= 'A625,620,1,3,1,1,N,"Exped. 000000-000000-0000000000-000"'."\r\n";

$texto  .= 'B635,1130,3,1,3,6,160,N,"0000000000000000000000000"'."\r\n";
		
$texto  .= 'A135,820,1,1,1,1,N,"Direccionamiento: 000000-00000-00-0"'."\r\n";

$texto  .= 'B145,1130,3,2,3,6,230,N,"00000000000000"'."\r\n";

$texto  .= 'P1'."\r\n";

echo $texto;
?>