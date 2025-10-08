<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function create()
    {
        return view('questions.create');
    }

    public function store(Request $request)
    {
$request->validate([
    'category' => 'required',
    'question_text' => 'required',
    'option_a' => 'required',
    'option_b' => 'required',
    'option_c' => 'required',
    'option_d' => 'required',
    'option_e' => 'nullable',
    'correct_answer' => 'required|in:A,B,C,D,E',
]);


        Question::create($request->all());

        return redirect()->back()->with('success', 'Soal berhasil ditambahkan!');
    }

    public function quiz($category)
    {
        // Ambil soal random sesuai kategori
        $questions = Question::where('category', $category)
                    ->inRandomOrder()
                    ->limit(30)
                    ->get();

        return view('questions.quiz', compact('questions', 'category'));
    }

    public function submitQuiz(Request $request, $category)
    {
        $answers = $request->input('answer', []);
        $score = 0;

        foreach ($answers as $questionId => $userAnswer) {
            $question = Question::find($questionId);

            if ($question && $userAnswer === $question->correct_answer) {
                $score++;
            }
        }

        return view('questions.result', [
            'score' => $score,
            'total' => count($answers),
            'category' => $category
        ]);
    }
}
