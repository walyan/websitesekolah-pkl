@extends('layouts.main')

@section('content')
<section class="program-section">
    <div class="program-container">
        <h2 class="program-title">Program Keahlian</h2>

        <div class="program-grid">
            <!-- RPL -->
            <div class="program-card">
                <img src="{{ asset('image/rpl.png') }}" alt="RPL" class="program-img">
                <h3 class="program-name">Rekayasa Perangkat Lunak (RPL)</h3>
                <p class="program-desc">
                    Fokus pada software development, pemrograman, dan pembuatan aplikasi berbasis web maupun mobile.
                </p>
            </div>

            <!-- TKJ -->
            <div class="program-card">
                <img src="{{ asset('image/tkj.png') }}" alt="TKJ" class="program-img">
                <h3 class="program-name">Teknik Komputer & Jaringan (TKJ)</h3>
                <p class="program-desc">
                    Fokus pada jaringan komputer, server, dan infrastruktur teknologi informasi (IT).
                </p>
            </div>

            <!-- TJA -->
            <div class="program-card">
                <img src="{{ asset('image/tja.png') }}" alt="TJA" class="program-img">
                <h3 class="program-name">Teknik Jaringan Akses (TJA)</h3>
                <p class="program-desc">
                    Fokus pada jaringan fiber optik, sistem komunikasi data, dan teknologi akses jaringan.
                </p>
            </div>
        </div>
    </div>
</section>

<style>
/* === Section === */
.program-section {
    min-height: 100vh; /* biar footer poll di bawah */
    background: linear-gradient(to bottom, #fff, #f9fafb);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 100px 0;
}

/* === Container === */
.program-container {
    max-width: 1300px;
    margin: 0 auto;
    text-align: center;
    padding: 0 20px;
}

/* === Title === */
.program-title {
    font-size: 2.8rem;
    font-weight: 700;
    color: #b91c1c;
    margin-bottom: 80px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* === Grid layout === */
.program-grid {
    display: flex;
    justify-content: center;
    align-items: stretch;
    gap: 60px; /* 🔥 jarak antar card */
    flex-wrap: wrap;
}

/* === Card === */
.program-card {
    background: #fff;
    width: 370px; /* 🔥 lebih besar */
    height: 500px; /* 🔥 lebih tinggi */
    border-radius: 22px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 30px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: all 0.4s ease;
}

.program-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 18px 30px rgba(0,0,0,0.15);
}

/* === Image === */
.program-img {
    width: 230px; /* 🔥 diperbesar */
    height: 230px;
    object-fit: cover;
    border-radius: 18px;
    margin-bottom: 25px;
    transition: transform 0.3s ease;
}

.program-card:hover .program-img {
    transform: scale(1.05);
}

/* === Text === */
.program-name {
    font-size: 1.3rem;
    font-weight: 600;
    color: #222;
    margin-bottom: 12px;
}

.program-desc {
    font-size: 1rem;
    color: #555;
    line-height: 1.7;
}

/* === Responsive === */
@media (max-width: 992px) {
    .program-grid {
        gap: 40px;
    }
}
@media (max-width: 768px) {
    .program-card {
        width: 100%;
        max-width: 370px;
    }
    .program-img {
        width: 200px;
        height: 200px;
    }
}
</style>
@endsection
