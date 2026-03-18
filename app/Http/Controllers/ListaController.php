<?php

namespace App\Http\Controllers;

use App\Models\Lista;
use Illuminate\Http\Request;

class ListaController extends Controller
{
    public function index()
    {
        return Lista::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'materiales' => 'nullable|string',
            'inyectoras' => 'nullable|string',
            'estatus' => 'nullable|string',
            'turno' => 'nullable|string',
            'dias' => 'nullable|string',
            'categoria_causal' => 'nullable|string',
            'modelo' => 'nullable|string',
        ]);

        return Lista::create($validated);
    }

    public function update(Request $request, $id)
    {
        $lista = Lista::findOrFail($id);
        
        $validated = $request->validate([
            'materiales' => 'nullable|string',
            'inyectoras' => 'nullable|string',
            'estatus' => 'nullable|string',
            'turno' => 'nullable|string',
            'dias' => 'nullable|string',
            'categoria_causal' => 'nullable|string',
            'modelo' => 'nullable|string',
        ]);

        $lista->update($validated);
        return $lista;
    }

    public function destroy($id)
    {
        $lista = Lista::findOrFail($id);
        $lista->delete();
        return response()->json(['message' => 'Eliminado correctamente']);
    }
}
