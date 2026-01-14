<?php

namespace Vendor\GestionStands\Models;

use Illuminate\Database\Eloquent\Model;

class Plano extends Model
{
    protected $fillable = ['nombre', 'imagen_url', 'fecha_creacion', 'es_predeterminado'];

    public function zonas()
    {
        return $this->hasMany(Zona::class);
    }
}