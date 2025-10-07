@extends('layouts.main')

@section('content')
<section class="hero min-h-screen flex flex-col lg:flex-row items-center justify-between bg-gradient-to-b from-white to-gray-100 px-6 lg:px-20">
    <div class="hero-inner animate-fadeUp max-w-xl">
        <h1 class="hero-title text-4xl md:text-5xl font-bold mb-4 leading-snug">
            <span class="accent">Tentang</span> 
            <span class="accent">SMK Telkom</span> 
            Purwokerto
        </h1>

        <p class="hero-sub text-gray-700 text-lg md:text-xl mb-4 animate-delay-1">
            SMK Telkom Purwokerto merupakan sekolah menengah kejuruan di bawah naungan Yayasan Pendidikan Telkom
            yang berfokus pada bidang Teknologi Informasi dan Komunikasi.
        </p>

        <p class="hero-quote italic text-gray-500 animate-delay-2">
            “Mencetak generasi unggul, berkarakter, dan siap menghadapi tantangan era digital.”
        </p>
    </div>

    <div class="hero-image animate-fadeUp">
        <img src="{{ asset('image/smk.jpg') }}" alt="Gedung SMK Telkom Purwokerto" class="hero-img floating">
    </div>
</section>

<style>
/* Layout utama */
.hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 100vh;
    background: linear-gradient(to bottom, #fff, #f9fafb);
    padding: 0 8%;
}

/* Warna aksen merah */
.accent {
    color: #b91c1c !important;
}

/* Hero image style */
.hero-image {
    flex-shrink: 0;
    margin-left: 80px;
}

/* Bentuk organik */
.hero-img {
    width: 580px;
    height: auto;
    border-radius: 50% 50% 45% 55% / 60% 40% 60% 40%;
    filter: drop-shadow(0 15px 25px rgba(0,0,0,0.15));
    transition: transform 0.5s ease, filter 0.5s ease;
}

/* Hover efek */
.hero-img:hover {
    transform: scale(1.05);
    filter: drop-shadow(0 20px 30px rgba(0,0,0,0.25));
}

/* 🔥 Floating animasi versi fix (lebih cepat & naik-turun lebih jauh) */
@keyframes floating {
  0%   { transform: translateY(0); }
  25%  { transform: translateY(-25px); } /* naik lebih tinggi */
  50%  { transform: translateY(0); }
  75%  { transform: translateY(20px); }  /* turun lebih jauh */
  100% { transform: translateY(0); }
}
.floating {
  animation: floating 3s cubic-bezier(0.65, 0, 0.35, 1) infinite; /* lebih cepat & smooth */
}

/* Fade up buat teks */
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
