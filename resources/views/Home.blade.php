@extends('layouts.app')

@section('content')
<div class="bg-black text-zinc-100 min-h-screen selection:bg-[#ccff00] selection:text-black" x-data="{ selectedCourt: null }">

    <nav class="flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
    </nav>

    <header class="max-w-5xl mx-auto px-6 pt-20 pb-16 text-center">
        <h1 class="text-5xl md:text-7xl font-neon leading-tight mb-6 bg-gradient-to-b from-white to-zinc-500 bg-clip-text text-transparent">
            E-RESERVE<br> <span class="text-[#ccff00]">BOOKING LAPANGAN.</span>
        </h1>
        <p class="text-zinc-400 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
            Sistem reservasi lapangan yang memudahkan Anda memesan arena favorit dengan cepat dan aman. Nikmati pengalaman booking yang mulus tanpa hambatan.
        </p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ route('admins.index') }}" class="px-8 py-4 bg-[#ccff00] text-black font-bold rounded-full hover:shadow-[0_0_20px_rgba(204,255,0,0.3)] transition-all">
                Mulai Reservasi
            </a>
        </div>
    </header>




</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;400;600&display=swap');

    .font-neon {
        font-family: 'Orbitron', sans-serif;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    /* Smooth Scroll */
    html {
        scroll-behavior: smooth;
    }

    /* Custom Gradient Text */
    .lime-gradient {
        background: linear-gradient(180deg, #ccff00 0%, #99cc00 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endsection