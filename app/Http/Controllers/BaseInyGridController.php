<?php

namespace App\Http\Controllers;

use App\Models\BaseIny;
use Illuminate\Http\Request;

class BaseInyGridController extends Controller
{
    /**
     * Display the blade view containing the data grid.
     */
    public function grid()
    {
        return view('base_iny_grid');
    }

    /**
     * Return all records for the grid.
     */
    public function index()
    {
        return response()->json(BaseIny::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $baseIny = BaseIny::create($request->all());

        return response()->json($baseIny);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $baseIny = BaseIny::findOrFail($id);

        // The data grid cell edit will send { "field_name": "new_value" }
        // We validate and update based on the request content.
        $baseIny->update($request->all());
        $baseIny->refresh(); // Ensure calculated fields are fresh from DB

        return response()->json($baseIny);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $baseIny = BaseIny::findOrFail($id);
        $baseIny->delete();

        return response()->json(['success' => true]);
    }
}
