@extends('layouts.main')

@section('content')
<section class="hero min-h-screen flex flex-col lg:flex-row items-center justify-between bg-gradient-to-b from-white to-gray-100 px-6 lg:px-20">
    <div class="hero-inner animate-fadeUp max-w-xl">
        <h1 class="hero-title text-4xl md:text-5xl font-bold mb-4 leading-snug">
            <span class="accent">Leading</span> in 
            <span class="accent">Achievement</span> and 
            <span class="accent">Attitude.</span>
        </h1>

        <p class="hero-sub text-gray-700 text-lg md:text-xl mb-4 animate-delay-1">
            SMK Telkom Purwokerto merupakan sekolah kejuruan terbaik di Banyumas
        </p>

        <p class="hero-quote italic text-gray-500 animate-delay-2">
            “Think Success — Sukses adalah bisa dan bermanfaat bagi orang lain.”
        </p>
    </div>

    <div class="hero-image animate-fadeUp">
        <img src="{{ asset('image/siswa.png') }}" alt="Siswa SMK Telkom" class="hero-img">
    </div>
</section>

<style>
/* Hero layout */
.hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 100vh;
    background: linear-gradient(to bottom, #fff, #f9fafb);
    padding: 0 8%;
}

/* Biar teks merah ga ketimpa */
.accent {
    color: #b91c1c !important;  /* 🔴 paksa warna merah Telkom */
}

/* Hero image */
.hero-image {
    flex-shrink: 0;
    margin-left: 80px;
}

.hero-img {
    width: 600px; /* ✅ lebih besar */
    height: auto;
    border-radius: 1.2rem;
    filter: drop-shadow(0 15px 25px rgba(0,0,0,0.15));
    transition: transform 0.3s ease;
}

.hero-img:hover {
    transform: scale(1.05);
}

/* Animasi teks */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fadeUp { animation: fadeUp 1s ease-out forwards; }
.animate-delay-1 {
    animation: fadeUp 1.2s ease-out forwards;
    animation-delay: 0.3s;
    opacity: 0;
}
.animate-delay-2 {
    animation: fadeUp 1.2s ease-out forwards;
    animation-delay: 0.6s;
    opacity: 0;
}

/* Responsif */
@media (max-width: 768px) {
    .hero {
        flex-direction: column;
        text-align: center;
        padding: 60px 20px;
    }
    .hero-image {
        margin-left: 0;
        margin-top: 30px;
    }
    .hero-img {
        width: 320px;
    }
}
</style>
@endsection
