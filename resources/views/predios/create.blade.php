
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Predio</title>

    <style>
        .mapa {
            border: 1px solid black;
            margin-top: 10px;
            height: 300px;
            width: 100%;
        }

        .campo {
            margin-bottom: 15px;
        }

        input {
            padding: 7px;
            margin: 5px;
        }

        button {
            padding: 10px 20px;
            margin-top: 20px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>Nuevo Predio</h1>

    <form action="{{ route('predios.store') }}" method="POST">
        

        @csrf

        <div class="campo">
            <b>Identificación:</b>
            <input type="text" name="identificacion"
                   required>
        </div>

        <div class="campo">
            <b>Propietario:</b>
            <input type="text" name="propietario"
                   required>
        </div>

        <div class="campo">
            <b>Dirección:</b>
            <input type="text" name="direccion"
                   required>
        </div>

        <div class="campo">
            <b>Área (m²):</b>
            <input type="number" step="any"
                   name="area" required>
        </div>

        <div class="campo">
            <b>Avalúo ($):</b>
            <input type="number" step="any"
                   name="avaluo" required>
        </div>


        <!-- COORDENADA 1 -->
        <h3>Coordenada 1</h3>

        <b>Latitud:</b>
        <input type="number" step="any"
               id="latitud1" name="latitud1" required>

        <b>Longitud:</b>
        <input type="number" step="any"
               id="longitud1" name="longitud1" required>

        <div id="mapa1" class="mapa"></div>


        <!-- COORDENADA 2 -->
        <h3>Coordenada 2</h3>

        <b>Latitud:</b>
        <input type="number" step="any"
               id="latitud2" name="latitud2" required>

        <b>Longitud:</b>
        <input type="number" step="any"
               id="longitud2" name="longitud2" required>

        <div id="mapa2" class="mapa"></div>


        <!-- COORDENADA 3 -->
        <h3>Coordenada 3</h3>

        <b>Latitud:</b>
        <input type="number" step="any"
               id="latitud3" name="latitud3" required>

        <b>Longitud:</b>
        <input type="number" step="any"
               id="longitud3" name="longitud3" required>

        <div id="mapa3" class="mapa"></div>


        <!-- COORDENADA 4 -->
        <h3>Coordenada 4</h3>

        <b>Latitud:</b>
        <input type="number" step="any"
               id="latitud4" name="latitud4" required>

        <b>Longitud:</b>
        <input type="number" step="any"
               id="longitud4" name="longitud4" required>

        <div id="mapa4" class="mapa"></div>


        <button type="submit">Guardar Predio</button>

    </form>


    <script>

        function initMaps() {

            for (let i = 1; i <= 4; i++) {

                const latitudeInput =
                    document.getElementById('latitud' + i);

                const longitudeInput =
                    document.getElementById('longitud' + i);

                // Coordenadas iniciales de Latacunga
                const defaultPosition = {
                    lat: -0.9346,
                    lng: -78.6155
                };

                const latitude = parseFloat(latitudeInput.value);
                const longitude = parseFloat(longitudeInput.value);

                const position = {
                    lat: Number.isFinite(latitude)
                        ? latitude : defaultPosition.lat,

                    lng: Number.isFinite(longitude)
                        ? longitude : defaultPosition.lng
                };


                // Crear mapa
                const map = new google.maps.Map(
                    document.getElementById('mapa' + i),
                    {
                        center: position,
                        zoom: 17,
                        mapTypeId: google.maps.MapTypeId.ROADMAP
                    }
                );


                // Crear marcador
                const marker = new google.maps.Marker({
                    position: position,
                    map: map,
                    title: 'Predio ' + i,
                    draggable: true
                });


                // Mostrar coordenadas iniciales
                latitudeInput.value = position.lat;
                longitudeInput.value = position.lng;


                // Actualizar coordenadas al mover marcador
                marker.addListener('dragend', function(event) {

                    latitudeInput.value =
                        event.latLng.lat();

                    longitudeInput.value =
                        event.latLng.lng();

                });


                // Actualizar marcador al cambiar los inputs
                function updateMarker() {

                    const lat = parseFloat(latitudeInput.value);
                    const lng = parseFloat(longitudeInput.value);

                    if (
                        Number.isFinite(lat) &&
                        Number.isFinite(lng) &&
                        lat >= -90 && lat <= 90 &&
                        lng >= -180 && lng <= 180
                    ) {

                        const newPosition = {
                            lat: lat,
                            lng: lng
                        };

                        marker.setPosition(newPosition);
                        map.setCenter(newPosition);

                    }
                }

                latitudeInput.addEventListener(
                    'change', updateMarker
                );

                longitudeInput.addEventListener(
                    'change', updateMarker
                );

            }

        }

    </script>


    <!-- API DE GOOGLE MAPS -->
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBsRws7ccNJRlDHCSXOVuYXZj_a_QniQSE&callback=initMaps">
    </script>

</body>
</html>
