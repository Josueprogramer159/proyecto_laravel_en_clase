<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


//INCLUIR LA SIGUIENTE IMPORTACION PARA PODER USAR LA CLASE DB
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Predio extends Model
{
    USE HasFactory;

    protected $fillable =[
        
        'identificacion',
        'propietario',
        'direccion',
        'area',
        'avaluo',
        'latitud1',
        'longitud1',
        'latitud2',
        'longitud2',
        'latitud3',
        'longitud3',
        'latitud4',
        'longitud4'
        
    ];
}
