@extends('layouts.app')

@section('content')
<style>
    /* 🌙 Tema Gelap (aktif saat FUN Mode) */
    body.fun-mode {
        background-color: #121212 !important;
        color: #e0e0e0 !important;
        transition: background-color 0.3s, color 0.3s;
    }

    body.fun-mode .question-block {
        background-color: #1e1e1e !important;
        border-color: #333 !important;
        color: #f5f5f5 !important;
    }

    body.fun-mode .form-check-label {
        color: #ddd !important;
    }

    body.fun-mode .btn-primary {
        background-color: #007bff !important;
        border-color: #007bff !important;
    }

    /* ✨ Tema Default (terang) */
    .question-block {
        transition: background-color 0.3s, color 0.3s;
    }
</style>

<h3 class="mb-4 text-center">Latihan Soal {{ $category }}</h3>

<!-- Mode FUN -->
<div class="d-flex justify-content-end mb-3">
    <label class="form-check-label me-2 fw-bold">Mode FUN</label>
    <input type="checkbox" id="funModeSwitch" class="form-check-input">
</div>

<form method="POST" action="/quiz/{{ $category }}/submit">
    @csrf

    @foreach($questions as $index => $q)
        @php
            // Ambil semua opsi (A–E), hilangkan yang kosong
            $options = collect([
                'A' => $q->option_a,
                'B' => $q->option_b,
                'C' => $q->option_c,
                'D' => $q->option_d,
                'E' => $q->option_e,
            ])->filter();

            // Acak urutan opsi agar tidak selalu sama
            $shuffled = $options->shuffle();
        @endphp

        <div class="mb-4 p-3 border rounded bg-white shadow-sm question-block">
            <p><strong>{{ $index + 1 }}. {{ $q->question_text }}</strong></p>

            @foreach($shuffled as $letter => $text)
                <div class="form-check">
                    <input class="form-check-input answer-option"
                           type="radio"
                           name="answer[{{ $q->id }}]"
                           value="{{ $text }}"
                           data-correct="{{ $q['option_'.strtolower($q->correct_answer)] }}">
                    <label class="form-check-label">{{ $text }}</label>
                </div>
            @endforeach

            <div class="mt-2 feedback fw-bold"></div>
        </div>
    @endforeach

    <button type="submit" class="btn btn-primary w-100">Kumpulkan Jawaban</button>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
    const funSwitch = document.getElementById("funModeSwitch");

    funSwitch?.addEventListener("change", () => {
        const allOptions = document.querySelectorAll(".answer-option");

        // 🌙 Aktifkan / Matikan tema gelap
        document.body.classList.toggle("fun-mode", funSwitch.checked);

        if (funSwitch.checked) {
            allOptions.forEach(opt => {
                opt.addEventListener("change", () => {
                    const parent = opt.closest(".question-block");
                    const feedback = parent.querySelector(".feedback");
                    const correctText = opt.getAttribute("data-correct").trim();
                    const selectedText = opt.nextElementSibling.textContent.trim();

                    if (selectedText === correctText) {
                        feedback.textContent = "✅ Benar!";
                        feedback.classList.remove("text-danger");
                        feedback.classList.add("text-success");
                    } else {
                        feedback.textContent = "❌ Salah! Jawaban benar: " + correctText;
                        feedback.classList.remove("text-success");
                        feedback.classList.add("text-danger");
                    }
                });
            });
        } else {
            // Reset feedback jika Mode FUN dimatikan
            document.querySelectorAll(".feedback").forEach(f => {
                f.textContent = "";
                f.classList.remove("text-success", "text-danger");
            });
        }
    });
});
</script>
@endpush
