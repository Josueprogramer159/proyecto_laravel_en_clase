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
        //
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
