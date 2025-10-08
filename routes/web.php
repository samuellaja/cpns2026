<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\QuestionController;

Route::get('/', function () {
    return view('home');
});

// Tambah soal
Route::get('/questions/create', [QuestionController::class, 'create']);
Route::post('/questions', [QuestionController::class, 'store']);

// Latihan soal per kategori
Route::get('/quiz/{category}', [QuestionController::class, 'quiz']);


// Quiz: proses jawaban (POST)
Route::post('/quiz/{category}/submit', [QuestionController::class, 'submitQuiz']);