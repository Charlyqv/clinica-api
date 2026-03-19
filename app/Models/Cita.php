<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Cita extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'servicio_id',
        'fecha_hora_inicio',
        'fecha_hora_fin',
        'estado',
        'notas',
    ];

    // Convertimos estos campos automáticamente a objetos de fecha
    protected $casts = [
        'fecha_hora_inicio' => 'datetime',
        'fecha_hora_fin' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d\TH:i:s'); 
    }

    // Relación: Una cita pertenece a un solo cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Relación: Una cita pertenece a un solo servicio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }
}