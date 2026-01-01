<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Option;

class QuizController extends Controller
{
    //
    // 🔹 الخطوة 1: إرسال الأسئلة للـ Frontend بدون الإجابات الصحيحة
    public function getQuestions()
    {
        // لا ترجع is_correct أبدًا
        $questions = Question::with(['options:id,question_id,text'])
            ->inRandomOrder()
            ->take(20)
            ->get(['id', 'title']);

        return response()->json($questions);
    }

    // 🔹 الخطوة 2: استقبال الإجابات من المستخدم وتصحيحها
    public function submitAnswers(Request $request)
    {
        $answers = $request->input('answers'); // {question_id: option_id}

        if (!is_array($answers) || empty($answers)) {
            return response()->json(['error' => 'No answers provided'], 400);
        }

        $score = 0;
        $total = count($answers);

        foreach ($answers as $questionId => $optionId) {
            $isCorrect = Option::where('id', $optionId)
                ->where('question_id', $questionId)
                ->where('is_correct', true)
                ->exists();

            if ($isCorrect) {
                $score++;
            }
        }

        return response()->json([
            'score' => $score,
            'total' => $total,
            'result' => "{$score}/{$total}"
        ]);
    }
}
