@extends('layouts.app')

@section('content')
<div class="card shadow text-center p-4">
    <h3>Hasil Quiz {{ $category }}</h3>
    <p class="mt-3">
        Skor kamu: <strong>{{ $score }}</strong> dari <strong>{{ $total }}</strong> soal
    </p>

    <a href="/" class="btn btn-primary mt-3">🏠 Kembali ke Home</a>
    <a href="/quiz/{{ $category }}" class="btn btn-success mt-3">🔄 Coba Lagi</a>
</div>
@endsection
