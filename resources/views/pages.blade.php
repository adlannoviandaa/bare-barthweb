<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | BARE BARTH©</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] overflow-x-hidden">

    @include('partials.navbar')

    <section class="relative h-[60vh] w-full overflow-hidden bg-stone-900">
        @php
            $images = [
                'essences' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?q=80&w=2000&auto=format&fit=crop',
                'ritual' => 'https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=2000&auto=format&fit=crop',
                'origin' => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2000&auto=format&fit=crop',
                'journal' => 'https://images.unsplash.com/photo-1542848284-1dbbba2e4475?q=80&w=2000&auto=format&fit=crop',
            ];
            $currentImage = $images[strtolower($title)] ?? 'https://images.unsplash.com/photo-1509631179647-0177331693ae?q=80&w=2000&auto=format&fit=crop';
        @endphp
        <img src="{{ $currentImage }}" alt="{{ $title }}" class="w-full h-full object-cover opacity-60 filter grayscale-[20%]">
        <div class="absolute inset-0 bg-gradient-to-t from-[#DDE0D8] via-transparent to-black/30"></div>
        <div class="absolute bottom-12 left-0 w-full text-center z-10 px-4">
            <h1 class="text-6xl md:text-8xl font-extrabold text-[#1A1A1A] uppercase tracking-tighter drop-shadow-md" style="font-family: Syne;" data-aos="fade-up">{{ $title }}</h1>
            <p class="text-xs tracking-[0.3em] uppercase font-bold text-black/50 mt-4" data-aos="fade-up" data-aos-delay="200">BARE BARTH ATELIER</p>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-24 text-center">
        <i class="fa-solid fa-leaf text-3xl text-black/20 mb-8" data-aos="zoom-in"></i>
        <h2 class="text-2xl md:text-4xl font-light italic leading-relaxed text-black/80 mb-12" style="font-family: Syne;" data-aos="fade-up">"We believe scent is not an accessory but a presence that lives with you long after the moment has passed."</h2>
        <div class="text-sm md:text-base text-gray-600 leading-loose text-justify columns-1 md:columns-2 gap-10" data-aos="fade-up" data-aos-delay="200">
            <p class="mb-6">Setiap esensi diekstraksi secara perlahan dari akar, kulit kayu, daun, dan resin yang dipilih pada tahap paling ekspresifnya. Didistilasi dengan presisi dan kesabaran untuk mempertahankan kompleksitas alaminya.</p>
            <p class="mb-6">Komposisi kami dibangun di sekitar kontras dan kedalaman, di mana kegelapan mineral bertemu dengan luminositas hijau dan catatan amber hangat larut ke dalam kejernihan kayu yang tenang.</p>
            <p class="mb-6">Ini bukan sekadar parfum sebagai dekorasi, melainkan parfum sebagai atmosfer, sebagai memori, sebagai ritual.</p>
            <p>Jelajahi koleksi kami dan temukan aroma yang paling mewakili kehadiran Anda di setiap momen berharga.</p>
        </div>
        <div class="mt-20" data-aos="fade-up" data-aos-delay="400">
            <a href="{{ route('home') }}#shop" class="inline-block bg-black text-white px-10 py-4 text-[10px] uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition">Discover The Collection</a>
        </div>
    </section>

    @include('partials.footer')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 50 });</script>
</body>
</html>
