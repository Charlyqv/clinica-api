<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::withCount('citas')->orderBy('nombre', 'asc')->get();
        return response()->json($clientes);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            // Los demás campos son opcionales
        ]);

        $cliente = Cliente::create($request->all());
        
        // Retornamos el cliente recién creado con el contador en 0 para que la tabla en React no falle
        $cliente->citas_count = 0; 
        
        return response()->json($cliente, 201);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $cliente->update($request->all());
        
        // Recargamos el contador de citas antes de devolverlo
        $cliente->loadCount('citas');
        
        return response()->json($cliente);
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return response()->json(['mensaje' => 'Paciente eliminado correctamente']);
    }
}