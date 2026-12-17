<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//Importacon del modelo predio

use App\Models\Predio;

class PredioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Consultando todos los clientes
        //SELECT * FROM PREDIOS, ORM DE LARAVEL CON ELOQUENT JUSTO ABAJO
        $predios=Predio::all();
        return view('predios.index',compact('predios'));

       

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('predios.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'identificacion' => 'required|unique:predios|max:255',
            'propietario' => 'required|max:255',
            'direccion' => 'required|max:255',
            'area' => 'required|max:255',
            'avaluo' => 'required|max:255',
            'latitud1' => 'required|numeric',
            'longitud1' => 'required|numeric',
            'latitud2' => 'required|numeric',
            'longitud2' => 'required|numeric',
            'latitud3' => 'required|numeric',
            'longitud3' => 'required|numeric',
            'latitud4' => 'required|numeric',
            'longitud4' => 'required|numeric'
        ]);
        Predio::create($datosValidados);
        return redirect()->route('predios.index')->with('success', 'Predio creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
