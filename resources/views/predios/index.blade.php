<h1>Listado de predios</h1>

<ul>
    @foreach ($predios as $predio)
    <li>({{ $predio->propietario }}) - {{ $predio->avaluo }}</li>
    @endforeach

</ul>