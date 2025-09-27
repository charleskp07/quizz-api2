<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\User;
use App\Models\UserAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnswerController extends Controller
{
    public function submitAnswers(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.selected_answer' => 'required|integer|min:0'
        ]);

        $user = User::findOrFail($request->user_id);
        $totalPointsEarned = 0;

        DB::beginTransaction();

        try {
            foreach ($request->answers as $answerData) {
                $question = Question::with('theme.phase')->findOrFail($answerData['question_id']);

                // Vérifier si l'utilisateur a déjà répondu à cette question
                $existingAnswer = UserAnswer::where('user_id', $user->id)
                    ->where('question_id', $question->id)
                    ->first();

                if ($existingAnswer) {
                    continue; // Passer à la question suivante
                }

                $isCorrect = $answerData['selected_answer'] == $question->correct_answer;
                $pointsEarned = $isCorrect ? $question->theme->phase->points_per_question : 0;

                UserAnswer::create([
                    'user_id' => $user->id,
                    'question_id' => $question->id,
                    'selected_answer' => $answerData['selected_answer'],
                    'is_correct' => $isCorrect,
                    'points_earned' => $pointsEarned
                ]);

                $totalPointsEarned += $pointsEarned;
            }

            // Mettre à jour le total des points de l'utilisateur
            $user->increment('total_points', $totalPointsEarned);

            DB::commit();

            return response()->json([
                'message' => 'Réponses enregistrées avec succès',
                'points_earned' => $totalPointsEarned,
                'total_points' => $user->fresh()->total_points,
                'phase_points' => $user->fresh()->getPhasePoints()
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Erreur lors de l\'enregistrement'], 500);
        }
    }

    public function getUserStats($userId)
    {
        $user = User::findOrFail($userId);
        $phasePoints = $user->getPhasePoints();

        return response()->json([
            'user' => $user,
            'phase_points' => $phasePoints
        ]);
    }

    public function resetUserProgress(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($request->user_id);

        UserAnswer::where('user_id', $user->id)->delete();
        $user->update(['total_points' => 0]);

        return response()->json(['message' => 'Progression réinitialisée avec succès']);
    }
}
