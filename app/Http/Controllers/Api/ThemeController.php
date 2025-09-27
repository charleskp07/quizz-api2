<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\Models\UserAnswer;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = Theme::with('phase')->get();
        return response()->json(['themes' => $themes]);
    }

    public function getByPhase($phaseId, Request $request)
    {
        $userId = $request->query('user_id');
        $themes = Theme::where('phase_id', $phaseId)
            ->with('questions')
            ->get();

        if ($userId) {
            foreach ($themes as $theme) {
                $answeredQuestions = UserAnswer::whereIn('question_id', $theme->questions->pluck('id'))
                    ->where('user_id', $userId)
                    ->count();

                $theme->total_questions = $theme->questions->count();
                $theme->answered_questions = $answeredQuestions;
                $theme->is_completed = $answeredQuestions === $theme->total_questions;
            }
        }

        return response()->json(['themes' => $themes]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'phase_id' => 'required|exists:phases,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $theme = Theme::create($request->all());
        return response()->json(['theme' => $theme], 201);
    }

    public function show($id)
    {
        $theme = Theme::with('phase', 'questions')->findOrFail($id);
        return response()->json(['theme' => $theme]);
    }

    public function update(Request $request, $id)
    {
        $theme = Theme::findOrFail($id);

        $request->validate([
            'phase_id' => 'required|exists:phases,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $theme->update($request->all());
        return response()->json(['theme' => $theme]);
    }

    public function destroy($id)
    {
        $theme = Theme::findOrFail($id);
        $theme->delete();
        return response()->json(['message' => 'Thème supprimé avec succès']);
    }
}
