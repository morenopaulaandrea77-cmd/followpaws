<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacuna extends Model
{
    protected $fillable = [
        'mascota_nombre',
        'vacuna',
        'ultima_aplicacion',
        'proxima_dosis',
        'estado',
    ];
}