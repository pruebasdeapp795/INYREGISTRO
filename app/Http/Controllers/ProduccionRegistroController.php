<?php

namespace App\Http\Controllers;

use App\Models\ProduccionRegistro;
use App\Models\User;
use App\Models\BaseIny;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduccionRegistroController extends Controller
{
    public function index()
    {
        return ProduccionRegistro::with(['supervisor', 'baseIny'])->latest()->get();
    }

    public function getFormData()
    {
        return response()->json([
            'supervisores' => User::where('is_supervisor', true)->get(['id', 'name', 'alias']),
            'materiales' => DB::table('listas')->whereNotNull('materiales')->pluck('materiales'),
            'inyectoras' => DB::table('listas')->whereNotNull('inyectoras')->pluck('inyectoras'),
            'estatus' => DB::table('listas')->whereNotNull('estatus')->pluck('estatus'),
            'turnos' => DB::table('listas')->whereNotNull('turno')->pluck('turno'),
            'causales' => DB::table('listas')->whereNotNull('categoria_causal')->pluck('categoria_causal'),
            'modelos' => DB::table('listas')->whereNotNull('modelo')->pluck('modelo'),
        ]);
    }

    public function findBaseIny($cod_molde)
    {
        $baseIny = BaseIny::where('cod_del_molde', $cod_molde)->first();
        if (!$baseIny) {
            return response()->json(['message' => 'Molde no encontrado'], 404);
        }
        return response()->json($baseIny);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required',
            'turno' => 'required',
            'supervisor_id' => 'required|exists:users,id',
            'inyectora' => 'required',
            'modelo' => 'nullable',
            'estatus_inyectora' => 'required',
            'base_iny_id' => 'required|exists:base_iny,id',
            'cod_molde' => 'required',
            'cav_operativas' => 'required|numeric',
            'peso_real_pieza_kg' => 'required|numeric',
            'ciclo_real_seg' => 'required|numeric',
            'material' => 'required',
            'observacion' => 'nullable',
            // Snapshot fields
            'cavidades_estandar' => 'nullable|numeric',
            'peso_estandar_kg' => 'nullable|numeric',
            'ciclo_estandar_seg' => 'nullable|numeric',
            'producto' => 'nullable',
            'familia' => 'nullable',
        ]);

        $registro = ProduccionRegistro::create($data);
        return response()->json($registro->load(['supervisor', 'baseIny']), 201);
    }

    public function update(Request $request, $id)
    {
        $registro = ProduccionRegistro::findOrFail($id);
        $registro->update($request->all());
        return response()->json($registro->load(['supervisor', 'baseIny']));
    }

    public function destroy($id)
    {
        ProduccionRegistro::destroy($id);
        return response()->json(['success' => true]);
    }
}
