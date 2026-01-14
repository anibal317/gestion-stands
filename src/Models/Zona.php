<?php

namespace Vendor\GestionStands\Models;

use Illuminate\Database\Eloquent\Model;

class Zona extends Model
{
    protected $fillable = [
        'nombre', 'coordenadas', 'numero_local', 'importe', 'estado',
        'alquilada_a', 'alquilada_fecha', 'reserva_alquilada_id', 'plano_id'
    ];

    protected $casts = [
        'coordenadas' => 'array',
        'alquilada_fecha' => 'datetime',
        'importe' => 'decimal:2'
    ];

    public function plano()
    {
        return $this->belongsTo(Plano::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}