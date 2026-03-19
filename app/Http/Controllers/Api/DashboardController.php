<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();

        $citasHoy = Cita::whereDate('fecha_hora_inicio', $hoy)->count();
        
        $totalPacientes = Cliente::count();
        $totalServicios = Servicio::count();

        $proximasCitas = Cita::with(['cliente', 'servicio'])
            ->whereDate('fecha_hora_inicio', '>=', $hoy)
            ->orderBy('fecha_hora_inicio', 'asc')
            ->take(5)
            ->get();

        return response()->json([
            'citasHoy' => $citasHoy,
            'totalPacientes' => $totalPacientes,
            'totalServicios' => $totalServicios,
            'proximasCitas' => $proximasCitas
        ]);
    }
}