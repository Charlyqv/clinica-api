<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'duracion_minutos',
        'precio',
    ];

    // Relación: Un servicio tiene muchas citas
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}