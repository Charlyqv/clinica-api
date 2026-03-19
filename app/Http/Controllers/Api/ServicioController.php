<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        // Traemos todos los servicios, contamos cuántas citas los han usado y ordenamos alfabéticamente
        $servicios = Servicio::withCount('citas')->orderBy('nombre', 'asc')->get();
        return response()->json($servicios);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion_minutos' => 'required|integer|min:15',
            'precio' => 'nullable|numeric|min:0',
        ]);

        $servicio = Servicio::create($request->all());
        $servicio->citas_count = 0; // Inicializamos para la vista
        
        return response()->json($servicio, 201);
    }

    public function update(Request $request, Servicio $servicio)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion_minutos' => 'required|integer|min:15',
            'precio' => 'nullable|numeric|min:0',
        ]);

        $servicio->update($request->all());
        $servicio->loadCount('citas');
        
        return response()->json($servicio);
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return response()->json(['mensaje' => 'Servicio eliminado correctamente']);
    }
}