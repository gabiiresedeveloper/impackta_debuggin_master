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
            function cargar_mapa(lat, lon) {
                
                
                var longitud = parseFloat(lon);                
                var latitud = parseFloat(lat);
                
                
                var coordenada = new Array();
                coordenada.push(longitud);
                coordenada.push(latitud);
                

                var center = coordenada;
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


                var html = "<div style='font-size:12px; width:140px;'>ParcelShop</div>";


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


            }
        </script>


        <?php
        $albaran = $_POST["albaran"];

        $consulta = "SELECT parcelShop, latitud, longitud
FROM seguimientointernacionales 
WHERE serviciocompleto='$albaran'";

        $result = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_array($result))
        {
            $latitud = $pos[1];
            $longitud = $pos[2];
            ?>
            <div style="float:left; width:280px;">
            <?php echo $pos[0]; ?>
            </div>

            <div id="mapa_agencias" style="float:left; width:300px; margin-left:20px; height: 225px; overflow:hidden;">
            </div>

            <script>
                cargar_mapa('<?php echo $latitud; ?>', '<?php echo $longitud; ?>');
        </script>
        <?php
        }
        ?>
