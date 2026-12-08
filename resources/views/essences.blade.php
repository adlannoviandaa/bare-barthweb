<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essences | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] overflow-x-hidden">
    @include('partials.navbar')
    <section class="relative h-[70vh] w-full overflow-hidden bg-stone-900 flex items-center justify-center">
        <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=2000&auto=format&fit=crop" alt="Essences" class="absolute inset-0 w-full h-full object-cover opacity-40 filter grayscale hero-bg">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="relative z-10 text-center px-4 w-full">
            <p class="text-xs tracking-[0.4em] uppercase font-bold text-white/60 mb-6 reveal-letter" style="animation-delay: 0.2s;">The Raw Materials</p>
            <h1 id="essences-title" class="text-6xl md:text-8xl lg:text-9xl font-extrabold text-[#DDE0D8] uppercase tracking-tighter drop-shadow-2xl flex justify-center flex-wrap" style="font-family: Syne;"></h1>
            <div class="gold-line mt-6"></div>
        </div>
    </section>
    <section class="max-w-4xl mx-auto px-6 py-24 text-center">
        <h2 class="text-2xl md:text-4xl font-light italic leading-relaxed text-black/80 mb-8" style="font-family: Syne;" data-aos="fade-up">"Scent is the invisible architecture of memory."</h2>
        <p class="text-sm md:text-base text-gray-600 leading-loose text-justify columns-1 md:columns-2 gap-10" data-aos="fade-up" data-aos-delay="200">
            Di BARE BARTH, kami percaya bahwa parfum yang hebat dimulai dari bahan baku yang luar biasa. Kami menjelajahi hutan, menggali mineral, dan memanen resin untuk menemukan bahan-bahan paling murni.
        </p>
    </section>
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-start">
            <div class="group essence-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-xl h-[450px] mb-6 shadow-lg relative bg-stone-200">
                    <img src="https://i.pinimg.com/736x/a6/fb/e0/a6fbe0a48788faf8317adef73f3a9335.jpg" alt="Minerals" class="w-full h-full object-cover filter grayscale essence-img">
                </div>
                <h3 class="text-2xl font-bold mb-2" style="font-family: Syne;">01. MINERAL</h3>
                <p class="text-xs text-gray-500 leading-relaxed text-justify">Memberikan dasar yang kuat dan tahan lama. Catatan mineral menghadirkan nuansa sejuk, bersih, dan sedikit asin.</p>
            </div>
            <div class="group essence-card" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-xl h-[450px] mb-6 shadow-lg relative bg-stone-200">
                    <img src="https://i.pinimg.com/736x/53/c4/39/53c439a5f33bd205ed1bd792762369ff.jpg" alt="Wood" class="w-full h-full object-cover essence-img">
                </div>
                <h3 class="text-2xl font-bold mb-2" style="font-family: Syne;">02. WOOD & BARK</h3>
                <p class="text-xs text-gray-500 leading-relaxed text-justify">Jantung dari koleksi kami. Diekstraksi dari pohon cedar, vetiver, dan cendana. Memberikan kehangatan dan struktur maskulin.</p>
            </div>
            <div class="group essence-card" data-aos="fade-up" data-aos-delay="300">
                <div class="overflow-hidden rounded-xl h-[450px] mb-6 shadow-lg relative bg-stone-200">
                    <img src="https://i.pinimg.com/736x/53/56/1c/53561c88c7e0846fbba0152dd25f7394.jpg" alt="Amber" class="w-full h-full object-cover essence-img">
                </div>
                <h3 class="text-2xl font-bold mb-2" style="font-family: Syne;">03. WARM AMBER</h3>
                <p class="text-xs text-gray-500 leading-relaxed text-justify">Resin kuno yang memberikan aroma manis, balsamic, dan sensual. Amber bertindak sebagai jembatan yang menyatukan seluruh elemen.</p>
            </div>
            <div class="group essence-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-xl h-[450px] mb-6 shadow-lg relative bg-stone-200">
                    <img src="https://i.pinimg.com/736x/9a/06/82/9a0682d5102194c573fb7403e4926747.jpg" alt="Floral" class="w-full h-full object-cover essence-img">
                </div>
                <h3 class="text-2xl font-bold mb-2" style="font-family: Syne;">04. FLORAL</h3>
                <p class="text-xs text-gray-500 leading-relaxed text-justify">Bunga mawar, melati, dan ylang-ylang dipanen pada pagi hari untuk menangkap aroma paling segar dan romantis.</p>
            </div>
            <div class="group essence-card" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-xl h-[450px] mb-6 shadow-lg relative bg-stone-200">
                    <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=1000&auto=format&fit=crop" alt="Spice" class="w-full h-full object-cover essence-img">
                </div>
                <h3 class="text-2xl font-bold mb-2" style="font-family: Syne;">05. SPICE</h3>
                <p class="text-xs text-gray-500 leading-relaxed text-justify">Kayu manis, cengkih, dan kapulaga. Rempah-rempah ini menambahkan kehangatan yang menggoda dan sentuhan pedas sensual.</p>
            </div>
            <div class="group essence-card" data-aos="fade-up" data-aos-delay="300">
                <div class="overflow-hidden rounded-xl h-[450px] mb-6 shadow-lg relative bg-stone-200">
                    <img src="https://images.unsplash.com/photo-1557800636-894a64c1696f?q=80&w=1000&auto=format&fit=crop" alt="Citrus" class="w-full h-full object-cover essence-img">
                </div>
                <h3 class="text-2xl font-bold mb-2" style="font-family: Syne;">06. CITRUS</h3>
                <p class="text-xs text-gray-500 leading-relaxed text-justify">Bergamot, lemon, dan jeruk purut. Aroma yang cerah dan menyegarkan, memberikan energi positif pada *top notes*.</p>
            </div>
            <div class="group essence-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-xl h-[450px] mb-6 shadow-lg relative bg-stone-200">
                    <img src="https://i.pinimg.com/1200x/0f/5f/dd/0f5fdd87c43153ad2ce8acecd27bc68a.jpg" alt="Musk" class="w-full h-full object-cover essence-img">
                </div>
                <h3 class="text-2xl font-bold mb-2" style="font-family: Syne;">07. MUSK & RESIN</h3>
                <p class="text-xs text-gray-500 leading-relaxed text-justify">Memberikan aroma yang lembut, hangat, dan sensual. Sering digunakan sebagai *base notes* untuk ketahanan ekstra.</p>
            </div>
        </div>
    </section>
    @include('partials.footer')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1200, once: true, offset: 50 });</script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
