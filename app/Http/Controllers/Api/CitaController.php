<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Servicio;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Devuelve todas las citas para pintarlas en el calendario
     */
    public function index()
    {
        // El método with() hace "Eager Loading" (Carga ansiosa). 
        // Trae la cita y, de una vez, los datos de su cliente y servicio.
        $citas = Cita::with(['cliente', 'servicio'])->get();
        
        return response()->json($citas);
    }

    /**
     * Recibe los datos de React y guarda la nueva cita
     */
    public function store(Request $request)
    {
        // 1. Validamos que React nos mande todo lo necesario
        $request->validate([
            'paciente' => 'required|string',
            'servicio' => 'required|string',
            'duracion_minutos' => 'required|integer',
            'fecha_hora_inicio' => 'required|date',
            'fecha_hora_fin' => 'required|date',
        ]);

        // 2. Buscamos al cliente por nombre, o lo creamos si es su primera vez
        $cliente = Cliente::firstOrCreate(
            ['nombre' => $request->paciente]
        );

        // 3. Buscamos el servicio, o lo registramos en el catálogo
        $servicio = Servicio::firstOrCreate(
            ['nombre' => $request->servicio],
            ['duracion_minutos' => $request->duracion_minutos, 'precio' => 0] // Valores por defecto si se crea
        );

        // 4. Creamos la cita uniendo los IDs
        $cita = Cita::create([
            'cliente_id' => $cliente->id,
            'servicio_id' => $servicio->id,
            'fecha_hora_inicio' => $request->fecha_hora_inicio,
            'fecha_hora_fin' => $request->fecha_hora_fin,
            'estado' => 'pendiente'
        ]);

        // 5. Devolvemos la cita recién creada (cargando sus relaciones) con un código HTTP 201 (Created)
        return response()->json($cita->load(['cliente', 'servicio']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Actualiza una cita existente (PUT)
     */
    public function update(Request $request, Cita $cita)
    {
        $request->validate([
            'paciente' => 'required|string',
            'servicio' => 'required|string',
            'duracion_minutos' => 'required|integer',
            'fecha_hora_inicio' => 'required|date',
            'fecha_hora_fin' => 'required|date',
        ]);

        // Buscamos o creamos al cliente y servicio (igual que al guardar)
        $cliente = Cliente::firstOrCreate(['nombre' => $request->paciente]);
        $servicio = Servicio::firstOrCreate(
            ['nombre' => $request->servicio],
            ['duracion_minutos' => $request->duracion_minutos, 'precio' => 0]
        );

        // Actualizamos la cita que Laravel ya encontró automáticamente por su ID
        $cita->update([
            'cliente_id' => $cliente->id,
            'servicio_id' => $servicio->id,
            'fecha_hora_inicio' => $request->fecha_hora_inicio,
            'fecha_hora_fin' => $request->fecha_hora_fin,
        ]);

        return response()->json($cita->load(['cliente', 'servicio']));
    }

    /**
     * Elimina una cita (DELETE)
     */
    public function destroy(Cita $cita)
    {
        $cita->delete();
        return response()->json(['mensaje' => 'Cita eliminada correctamente']);
    }
}
