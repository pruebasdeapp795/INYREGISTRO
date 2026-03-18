<?php

namespace App\Http\Controllers;

use App\Models\ProduccionRegistro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function datos()
    {
        return view('dashboard.datos');
    }

    public function estatusTurno()
    {
        return view('dashboard.estatus_turno');
    }

    public function registros()
    {
        return view('dashboard.registros');
    }

    public function getEstatusTurnoData(Request $request)
    {
        $fecha = $request->get('fecha', date('Y-m-d'));
        $turno = $request->get('turno');

        $query = ProduccionRegistro::with(['supervisor', 'baseIny'])
            ->where('fecha', $fecha);
        
        if ($turno) {
            $query->where('turno', $turno);
        }

        // Get latest record for each inyectora for that day/shift
        $registros = $query->orderBy('hora', 'desc')->get()->unique('inyectora');

        // Map values to ensure we have technical data from snapshots or base_iny
        $data = $registros->values()->map(function($reg) {
            $bi = $reg->baseIny;
            return array_merge($reg->toArray(), [
                'sap_cod' => $bi->sap_cod ?? '--',
                'diametro' => $bi->diametro ?? '--',
                'peso_rama_kg' => $bi->peso_rama_kg ?? 0,
                // Calculations can be done here or in JS
            ]);
        });

        return response()->json($data);
    }

    public function getRegistrosData(Request $request)
    {
        // This could be a filtered version of all records
        $query = ProduccionRegistro::with(['supervisor', 'baseIny']);
        
        if ($request->has('fecha_inicio')) {
            $query->where('fecha', '>=', $request->fecha_inicio);
        }
        if ($request->has('fecha_fin')) {
            $query->where('fecha', '<=', $request->fecha_fin);
        }

        return response()->json($query->orderBy('fecha', 'desc')->orderBy('hora', 'desc')->get());
    }
}
