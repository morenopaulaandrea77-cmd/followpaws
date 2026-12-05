<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $fillable = [
        'mascota_nombre',
        'fecha',
        'hora',
        'motivo',
        'veterinario',
        'estado',
    ];
}