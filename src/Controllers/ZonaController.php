<?php

namespace Vendor\GestionStands\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Vendor\GestionStands\Models\Zona;
use Vendor\GestionStands\Models\Reserva;

class ZonaController extends Controller
{
    public function index(Request $request)
    {
        $query = Zona::with('reservas');

        if ($request->has('plano_id')) {
            $query->where('plano_id', $request->plano_id);
        }

        $zonas = $query->get();

        return response()->json($zonas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'coordenadas' => 'required|array',
            'plano_id' => 'nullable|exists:planos,id'
        ]);

        $data = $request->only([
            'nombre', 'coordenadas', 'numero_local', 'importe', 'estado',
            'alquilada_a', 'alquilada_fecha', 'reserva_alquilada_id', 'plano_id'
        ]);

        $data['plano_id'] = $data['plano_id'] ?? 1;

        $zona = Zona::create($data);

        return response()->json(['ok' => true, 'id' => $zona->id]);
    }

    public function update(Request $request, Zona $zona)
    {
        $data = $request->only([
            'numero_local', 'importe', 'estado', 'alquilada_a', 'alquilada_fecha',
            'reserva_alquilada_id', 'coordenadas', 'plano_id'
        ]);

        if (isset($data['coordenadas'])) {
            $data['coordenadas'] = json_encode($data['coordenadas']);
        }

        $zona->update($data);

        return response()->json(['ok' => true]);
    }

    public function destroy(Zona $zona)
    {
        $zona->reservas()->delete();
        $zona->delete();

        return response()->json(['ok' => true]);
    }

    public function getReservas(Zona $zona)
    {
        $hoy = now()->toDateString();
        $reservas = $zona->reservas()
            ->where(function ($query) use ($hoy) {
                $query->whereNull('fecha_expiracion')
                      ->orWhere('fecha_expiracion', '>=', $hoy);
            })
            ->get();

        return response()->json($reservas);
    }
}