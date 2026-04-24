<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}

$idFollowUp = $_POST["idFollowUp"];
?>

<div style="position:absolute; margin-top:55px; margin-left:402px; display:none;" id="divProvincia17"><img src="img/map/Girona.png" width="42" height="35" /></div>
<div style="position:absolute; margin-top:62px; margin-left:389px; display:none;" id="divProvincia08"><img src="img/map/Barcelona.png" width="42" height="42" /></div>
<div style="position:absolute; margin-top:45px; margin-left:364px; display:none;" id="divProvincia25"><img src="img/map/Lleida.png" width="42" height="55" /></div>
<div style="position:absolute; margin-top:87px; margin-left:361px; display:none;" id="divProvincia43"><img src="img/map/Tarragona.png" width="44" height="41" /></div>

<div style="position:absolute; margin-top:41px; margin-left:334px; display:none;" id="divProvincia22"><img src="img/map/Huesca.png" width="42" height="57" /></div>
<div style="position:absolute; margin-top:45px; margin-left:296px; display:none;" id="divProvincia50"><img src="img/map/Zaragoza.png" width="71" height="68" /></div>
<div style="position:absolute; margin-top:95px; margin-left:307px; display:none;" id="divProvincia44"><img src="img/map/teruel.png" width="60" height="55" /></div>

<div style="position:absolute; margin-top:27px; margin-left:292px; display:none;" id="divProvincia31"><img src="img/map/Navarra.png" width="46" height="51" /></div>

<div style="position:absolute; margin-top:25px; margin-left:286px; display:none;" id="divProvincia20"><img src="img/map/Guipuzcoa.png" width="29" height="22" /></div>
<div style="position:absolute; margin-top:21px; margin-left:266px; display:none;" id="divProvincia48"><img src="img/map/Vizcaya.png" width="29" height="19" /></div>
<div style="position:absolute; margin-top:33px; margin-left:273px; display:none;" id="divProvincia01"><img src="img/map/Alava.png" width="29" height="24" /></div>

<div style="position:absolute; margin-top:49px; margin-left:276px; display:none;" id="divProvincia26"><img src="img/map/La Rioja.png" width="38" height="29" /></div>




<div style="position:absolute; margin-top:18px; margin-left:230px; display:none;" id="divProvincia39"><img src="img/map/Cantabria.png" width="47" height="34" /></div>
<div style="position:absolute; margin-top:14px; margin-left:170px; display:none;" id="divProvincia33"><img src="img/map/Asturias.png" width="72" height="29" /></div>

<div style="position:absolute; margin-top:10px; margin-left:149px; display:none;" id="divProvincia27"><img src="img/map/Lugo.png" width="34" height="54" /></div>
<div style="position:absolute; margin-top:10px; margin-left:116px; display:none;" id="divProvincia15"><img src="img/map/La corunna.png" width="44" height="43" /></div>
<div style="position:absolute; margin-top:43px; margin-left:125px; display:none;" id="divProvincia36"><img src="img/map/Pontevedra.png" width="29" height="37" /></div>
<div style="position:absolute; margin-top:52px; margin-left:139px; display:none;" id="divProvincia32"><img src="img/map/Orense.png" width="46" height="27" /></div>

<div style="position:absolute; margin-top:33px; margin-left:173px; display:none;" id="divProvincia24"><img src="img/map/Leon.png" width="66" height="41" /></div>
<div style="position:absolute; margin-top:37px; margin-left:225px; display:none;" id="divProvincia34"><img src="img/map/Palencia.png" width="32" height="47" /></div>
<div style="position:absolute; margin-top:33px; margin-left:242px; display:none;" id="divProvincia09"><img src="img/map/Burgos.png" width="41" height="61" /></div>
<div style="position:absolute; margin-top:63px; margin-left:214px; display:none;" id="divProvincia47"><img src="img/map/Valladolid.png" width="42" height="45" /></div>
<div style="position:absolute; margin-top:65px; margin-left:174px; display:none;" id="divProvincia49"><img src="img/map/Zamora.png" width="48" height="40" /></div>    
<div style="position:absolute; margin-top:69px; margin-left:266px; display:none;" id="divProvincia42"><img src="img/map/Soria.png" width="51" height="40" /></div>
<div style="position:absolute; margin-top:86px; margin-left:234px; display:none;" id="divProvincia40"><img src="img/map/Segovia.png" width="41" height="36" /></div>
<div style="position:absolute; margin-top:102px; margin-left:240px; display:none;" id="divProvincia28"><img src="img/map/Madrid.png" width="42" height="45" /></div>
<div style="position:absolute; margin-top:102px; margin-left:207px; display:none;" id="divProvincia05"><img src="img/map/Avila.png" width="43" height="39" /></div>
<div style="position:absolute; margin-top:94px; margin-left:178px; display:none;" id="divProvincia37"><img src="img/map/Salamanca.png" width="49" height="42" /></div>

<div style="position:absolute; margin-top:95px; margin-left:263px; display:none;" id="divProvincia19"><img src="img/map/Guadalajara.png" width="54" height="44" /></div>
<div style="position:absolute; margin-top:118px; margin-left:275px; display:none;" id="divProvincia16"><img src="img/map/Cuenca.png" width="55" height="49" /></div>
<div style="position:absolute; margin-top:124px; margin-left:159px; display:none;" id="divProvincia10"><img src="img/map/Caceres.png" width="72" height="51" /></div>
<div style="position:absolute; margin-top:129px; margin-left:218px; display:none;" id="divProvincia45"><img src="img/map/Toledo.png" width="66" height="39" /></div>
<div style="position:absolute; margin-top:115px; margin-left:335px; display:none;" id="divProvincia12"><img src="img/map/Castellon.png" width="36" height="43" /></div>
<div style="position:absolute; margin-top:142px; margin-left:315px; display:none;" id="divProvincia46"><img src="img/map/Valencia.png" width="43" height="46" /></div>   


<div style="position:absolute; margin-top:176px; margin-left:325px; display:none;" id="divProvincia03"><img src="img/map/Alicante.png" width="40" height="43" /></div>
<div style="position:absolute; margin-top:160px; margin-left:281px; display:none;" id="divProvincia02"><img src="img/map/Albaccete.png" width="54" height="51" /></div>
<div style="position:absolute; margin-top:184px; margin-left:294px; display:none;" id="divProvincia30"><img src="img/map/Murcia.png" width="46" height="50" /></div>
<div style="position:absolute; margin-top:156px; margin-left:224px; display:none;" id="divProvincia13"><img src="img/map/Ciudad real.png" width="66" height="44" /></div>
<div style="position:absolute; margin-top:159px; margin-left:169px; display:none;" id="divProvincia06"><img src="img/map/Badajoz.png" width="68" height="55" /></div>
<div style="position:absolute; margin-top:184px; margin-left:211px; display:none;" id="divProvincia14"><img src="img/map/Cordoba.png" width="42" height="53" /></div>  

<div style="position:absolute; margin-top:202px; margin-left:185px; display:none;" id="divProvincia41"><img src="img/map/Sevilla.png" width="53" height="47" /></div>
<div style="position:absolute; margin-top:190px; margin-left:242px; display:none;" id="divProvincia23"><img src="img/map/Jaen.png" width="55" height="41" /></div>
<div style="position:absolute; margin-top:203px; margin-left:242px; display:none;" id="divProvincia18"><img src="img/map/Granada.png" width="56" height="49" /></div>
<div style="position:absolute; margin-top:207px; margin-left:274px; display:none;" id="divProvincia04"><img src="img/map/Almeria.png" width="43" height="48" /></div>
<div style="position:absolute; margin-top:241px; margin-left:190px; display:none;" id="divProvincia11"><img src="img/map/Cadiz.png" width="37" height="36" /></div>
<div style="position:absolute; margin-top:231px; margin-left:212px; display:none;" id="divProvincia29"><img src="img/map/malaga.png" width="49" height="35" /></div>   


<div style="position:absolute; margin-top:279px; margin-left:212px; display:none;" id="divProvincia51"><img src="img/map/Ceuta.png" width="12" height="13" /></div>
<div style="position:absolute; margin-top:297px; margin-left:280px; display:none;" id="divProvincia52"><img src="img/map/Melilla.png" width="9" height="12" /></div>
<div style="position:absolute; margin-top:200px; margin-left:163px; display:none;" id="divProvincia21"><img src="img/map/Huelva.png" width="37" height="49" /></div>
<div style="position:absolute; margin-top:134px; margin-left:386px; display:none;" id="divProvincia07"><img src="img/map/Baleares.png" width="85" height="57" /></div>
<div style="position:absolute; margin-top:50px; margin-left:394px; display:none;" id="divProvincia90"><img src="img/map/Andorra.png" width="14" height="14" /></div>
<div style="position:absolute; margin-top:66px; margin-left:56px; display:none;" id="divProvincia94"><img src="img/map/Portugal.png" width="143" height="179" /></div>                        	


<div style="position:absolute; margin-top:272px; margin-left:32px; display:none;" id="divProvincia38"><img src="img/map/tenerife.png" width="55" height="39" /></div>
<div style="position:absolute; margin-top:262px; margin-left:93px; display:none;" id="divProvincia35"><img src="img/map/las_palmas.png" width="66" height="47" /></div>       


<img src="img/map/Mapa.png" width="481" height="320" border="0" />  

<div style="float:left; position: absolute; width:100%; height: 110px; overflow: auto; margin-top:20px;">
	<div style="margin-bottom:20px;">Sólo a envíos en las provincias</div>
<?php	
$colores = array("9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a");
	
$consulta="SELECT fm.idProvincia, p.nombre FROM followupsmsmapa fm, provincias p WHERE p.idProvincia=fm.idProvincia AND idFollowUp='$idFollowUp'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{
	$rand = rand(0,14);
	?>
    <div class="etiqueta" style="background:#<?php echo $colores[$rand];?>; cursor: default;">
		<div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos[1];?></div>
	</div>
    
    
    
    <script>
	var prov = "<?php echo $pos[0];?>";
	
	if(prov!='91')
		document.getElementById('<?php echo "divProvincia".$pos[0];?>').style.display = "block";
	</script>
    <?php
}
?>
</div>
