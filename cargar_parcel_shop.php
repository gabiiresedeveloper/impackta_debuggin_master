<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />



<script>
function cargar_mapa(direccion, pais, iso){
	direccion = direccion.replace(/[\/]+/g, "-");
	pais = pais.replace(/[\/]+/g, "-");
	
	$.ajax({					
		url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccion + ','+ pais +'.json?country='+ iso +'&access_token=MAPBOX_ACCESS_TOKEN',
		success: function (response) {		
		
			var geo = response;	
				
			
			var center = geo.features[0].geometry.coordinates;
			var zoom = 12;
				
													
				
			//nuevo mapas FCO
			mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';
			var map = new mapboxgl.Map({
				container: 'mapa_agencias',
				style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
				center: center,
				zoom: zoom,
				minZoom: 4,
				interactive: true
			});
			
			
			
			map.addControl(new MapboxGeocoder({
				accessToken: mapboxgl.accessToken,
				mapboxgl: mapboxgl
			}));
			
			
			
			var longitud = parseFloat(geo.features[0].geometry.coordinates[0]);
			var latitud = parseFloat(geo.features[0].geometry.coordinates[1]);
			
			
			var html = "<div style='font-size:12px; width:140px;'>"+ geo.features[0].place_name +"</div>";
			
			
			// create the popup
			var popup = new mapboxgl.Popup({offset: 25})
					.setHTML(html);
					
					
			var geojson = {
				type: 'FeatureCollection',
				features: [{
						type: 'Feature',
						geometry: {
							type: 'Point',
							coordinates: [longitud, latitud]
						},
						properties: {
							title: 'Origen',
							description: 'Origen del envio'
						}
					}]
			};
			
			
			//nuevo mapas FCO
			// add markers to map
			geojson.features.forEach(function (marker) {
				// create a HTML element for each feature
				var el = document.createElement('div');
				el.className = 'marker';
				/*el.id = 'marker_' + i;
				el.addEventListener('click', function(){
					
					console.log(el.id);
					
					});*/
				
				
				// make a marker for each feature and add to the map
				new mapboxgl.Marker(el)
						.setLngLat(marker.geometry.coordinates)
						.setPopup(popup)
						.addTo(map);
			});
			
			
			
		}, dataType: "json"
	});			
			
}
</script>


<?php

$albaran = $_POST["albaran"];

$consulta="SELECT nombre, direccion, horario FROM seguimiento_parcelshop WHERE serviciocompleto='$albaran'";

$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	$pais = "España";
	$iso = "ES";
	$direccion = $pos[1];
	
	?>
	<div style="float:left; width:280px;">
    	<div style="float:left; width:100%; font-weight:bold"><?php echo $pos[0];?></div>
        <div style="float:left; width:100%; margin-top:5px;"><?php echo $pos[1];?></div>
        <div style="float:left; width:100%; margin-top:5px;"><?php echo $pos[2];?></div>
    </div>
    
    <div id="mapa_agencias" style="float:left; width:300px; margin-left:20px; height: 225px; overflow:hidden;">
    </div>
	<?php
}


$direccion = str_replace("'", "\'", $direccion);
?>

<script>
cargar_mapa('<?php echo $direccion;?>', '<?php echo $pais;?>', '<?php echo $iso;?>');
</script>
