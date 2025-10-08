@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah Soal Baru</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="/questions">
            @csrf

            {{-- Jenis Soal --}}
            <div class="mb-3">
                <label class="form-label">Jenis Soal</label>
                <select name="category" class="form-select" required>
                    <option value="">-- Pilih Jenis Soal --</option>
                    <option value="TWK">TWK (Tes Wawasan Kebangsaan)</option>
                    <option value="TIU">TIU (Tes Intelegensi Umum)</option>
                    <option value="TKP">TKP (Tes Karakteristik Pribadi)</option>
                </select>
            </div>

            {{-- Teks Soal --}}
            <div class="mb-3">
                <label class="form-label">Soal</label>
                <textarea name="question_text" class="form-control" rows="4" required></textarea>
            </div>

            {{-- Pilihan Jawaban --}}
            <div class="mb-3">
                <label class="form-label">Pilihan Jawaban</label>
                <input type="text" name="option_a" class="form-control mb-2" placeholder="Jawaban A" required>
                <input type="text" name="option_b" class="form-control mb-2" placeholder="Jawaban B" required>
                <input type="text" name="option_c" class="form-control mb-2" placeholder="Jawaban C" required>
                <input type="text" name="option_d" class="form-control mb-2" placeholder="Jawaban D" required>
                <input type="text" name="option_e" class="form-control mb-2" placeholder="Jawaban E (opsional)">
            </div>

            {{-- Jawaban Benar --}}
            <div class="mb-3">
                <label class="form-label">Jawaban Benar</label>
                <select name="correct_answer" class="form-select" required>
                    <option value="">-- Pilih Jawaban Benar --</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                </select>
            </div>

            {{-- Tombol Simpan --}}
            <button type="submit" class="btn btn-primary">
                💾 Simpan Soal
            </button>
        </form>
    </div>
</div>
@endsection
