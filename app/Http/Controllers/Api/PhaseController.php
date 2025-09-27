<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Phase;
use Illuminate\Http\Request;

class PhaseController extends Controller
{

    public function index()
    {
        $phases = Phase::with('themes')->orderBy('order')->get();
        return response()->json(['phases' => $phases]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'points_per_question' => 'required|integer|min:1',
            'order' => 'integer|min:0'
        ]);

        $phase = Phase::create($request->all());
        return response()->json(['phase' => $phase], 201);
    }

    public function show($id)
    {
        $phase = Phase::with('themes.questions')->findOrFail($id);
        return response()->json(['phase' => $phase]);
    }

    public function update(Request $request, $id)
    {
        $phase = Phase::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'points_per_question' => 'required|integer|min:1',
            'order' => 'integer|min:0'
        ]);

        $phase->update($request->all());
        return response()->json(['phase' => $phase]);
    }

    public function destroy($id)
    {
        $phase = Phase::findOrFail($id);
        $phase->delete();
        return response()->json(['message' => 'Phase supprimée avec succès']);
    }
}
