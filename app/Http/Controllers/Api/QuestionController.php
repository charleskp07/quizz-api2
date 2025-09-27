<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\UserAnswer;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with('theme')->get();
        return response()->json(['questions' => $questions]);
    }

    public function getByTheme($themeId, Request $request)
    {
        $userId = $request->query('user_id');
        $questions = Question::where('theme_id', $themeId)->get();

        if ($userId) {
            $answeredQuestionIds = UserAnswer::where('user_id', $userId)
                ->whereIn('question_id', $questions->pluck('id'))
                ->pluck('question_id')
                ->toArray();

            foreach ($questions as $question) {
                $question->is_answered = in_array($question->id, $answeredQuestionIds);
            }
        }

        return response()->json(['questions' => $questions]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'theme_id' => 'required|exists:themes,id',
            'question' => 'required|string',
            'options' => 'required|array|min:2',
            'correct_answer' => 'required|integer|min:0'
        ]);

        $question = Question::create($request->all());
        return response()->json(['question' => $question], 201);
    }

    public function show($id)
    {
        $question = Question::with('theme')->findOrFail($id);
        return response()->json(['question' => $question]);
    }

    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        $request->validate([
            'theme_id' => 'required|exists:themes,id',
            'question' => 'required|string',
            'options' => 'required|array|min:2',
            'correct_answer' => 'required|integer|min:0'
        ]);

        $question->update($request->all());
        return response()->json(['question' => $question]);
    }

    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();
        return response()->json(['message' => 'Question supprimée avec succès']);
    }
}
