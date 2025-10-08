@extends('layouts.app')

@section('content')
<div class="text-end mb-3">
    <label class="form-check-label me-2">🌙 Mode Gelap</label>
    <input type="checkbox" id="darkModeSwitch" class="form-check-input">
</div>

<div class="row">
    <!-- Card Tambah Soal -->
    <div class="col-md-4">
        <div class="card shadow text-center">
            <div class="card-body">
                <h5 class="card-title">Tambah Soal</h5>
                <p class="card-text">Input soal baru untuk latihan CPNS.</p>
                <a href="/questions/create" class="btn btn-primary">➕ Tambah</a>
            </div>
        </div>
    </div>

    <!-- Card TWK -->
    <div class="col-md-4">
        <div class="card shadow text-center">
            <div class="card-body">
                <h5 class="card-title">TWK</h5>
                <p class="card-text">Tes Wawasan Kebangsaan</p>
                <a href="/quiz/TWK" class="btn btn-success">Mulai</a>
            </div>
        </div>
    </div>

    <!-- Card TIU -->
    <div class="col-md-4">
        <div class="card shadow text-center">
            <div class="card-body">
                <h5 class="card-title">TIU</h5>
                <p class="card-text">Tes Intelegensi Umum</p>
                <a href="/quiz/TIU" class="btn btn-success">Mulai</a>
            </div>
        </div>
    </div>

    <!-- Card TKP -->
    <div class="col-md-4 mt-3">
        <div class="card shadow text-center">
            <div class="card-body">
                <h5 class="card-title">TKP</h5>
                <p class="card-text">Tes Karakteristik Pribadi</p>
                <a href="/quiz/TKP" class="btn btn-success">Mulai</a>
            </div>
        </div>
    </div>
</div>

<style>
.dark-mode {
    background-color: #0d1b2a !important; /* biru gelap */
    color: #ffffff !important;
}
.dark-mode .card {
    background-color: #1b263b !important;
    color: #ffffff !important;
}
.dark-mode .btn-primary {
    background-color: #007bff !important;
}
.dark-mode .btn-success {
    background-color: #28a745 !important;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const body = document.body;
    const switchBtn = document.getElementById("darkModeSwitch");

    if(localStorage.getItem("darkMode") === "on"){
        body.classList.add("dark-mode");
        switchBtn.checked = true;
    }

    switchBtn.addEventListener("change", () => {
        if(switchBtn.checked){
            body.classList.add("dark-mode");
            localStorage.setItem("darkMode", "on");
        } else {
            body.classList.remove("dark-mode");
            localStorage.setItem("darkMode", "off");
        }
    });
});
</script>
@endsection
