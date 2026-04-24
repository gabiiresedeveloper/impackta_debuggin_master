<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idFollowUp = $_POST["idFollowUp"];

$consulta="SELECT texto FROM followupsms WHERE idFollowUp='$idFollowUp'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
    $texto = $pos[0];
    
    $texto = str_replace("%linkSeguimiento%", '<span onclick="window.open(\'http://impackta.com/sms/?id=1234567890\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/sms/?id=1234567890</span>', $texto);
    $texto = str_replace("%linkDevolucion%", '<span onclick="window.open(\'http://impackta.com/dev/?id=123456789012345\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/dev/?id=123456789012345</span>', $texto);
    $texto = $texto.' BAJA: <span onclick="window.open(\'http://impackta.com/unsuscribe\')" style="text-decoration:underline; color:#0D7491; cursor:pointer; ">http://impackta.com/unsuscribe</span>';
    
    
    ?>
    <div style="float: left; width: 322px; height: 640px; background-image: url('img/preview_sms.jpg');">
        <div id="previsualizacion_sms" style="float:left; margin-top: 145px; margin-left: 45px;">
            <div style="float:left; width:100%"><div style="float:left;"><img src="img/superior_sms.png" border="0"></div></div>
            <div style="float:left; width:100%; margin-left: 5px;"><div style="float:left; width: 150px; background:#E6E5EB; word-break: break-all; padding-left: 5px; padding-right: 5px; color:#000"><?php echo $texto;?></div></div>
            <div style="float:left; width:100%"><div style="float:left;"><img src="img/inferior_sms.png" border="0"></div></div>
        </div>
    </div>
    <?php
}
?>