<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Campos que permitimos llenar masivamente
    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'notas',
    ];

    // Relación: Un cliente tiene muchas citas
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}