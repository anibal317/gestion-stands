<?php

namespace Vendor\GestionStands\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'zona_id', 'nombre_cliente', 'fecha', 'fecha_expiracion', 'confirmado'
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_expiracion' => 'date',
        'confirmado' => 'boolean'
    ];

    public function zona()
    {
        return $this->belongsTo(Zona::class);
    }
}