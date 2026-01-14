<?php

namespace Vendor\GestionStands\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Vendor\GestionStands\Models\Reserva;

class ReservaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'zona_id' => 'required|exists:zonas,id',
            'nombre_cliente' => 'required|string',
            'fecha' => 'required|date',
            'fecha_expiracion' => 'nullable|date',
            'confirmado' => 'boolean'
        ]);

        $reserva = Reserva::create($request->all());

        return response()->json(['ok' => true]);
    }

    public function confirmar(Reserva $reserva)
    {
        $reserva->update(['confirmado' => true]);

        return response()->json(['ok' => true]);
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return response()->json(['ok' => true]);
    }
}