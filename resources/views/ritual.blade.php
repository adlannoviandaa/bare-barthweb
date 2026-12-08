<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ritual | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#1A1A1A] text-[#DDE0D8] overflow-x-hidden">
    @include('partials.navbar')
    <section class="relative h-[60vh] w-full overflow-hidden flex items-center justify-center">
        <img src="https://i.pinimg.com/1200x/73/59/f2/7359f2e4708ba69a6765073ee94ee815.jpg" alt="Ritual" class="absolute inset-0 w-full h-full object-cover opacity-30 filter grayscale">
        <div class="relative z-10 text-center px-4" data-aos="fade-up">
            <p class="text-xs tracking-[0.3em] uppercase font-bold text-white/50 mb-4">The Daily Practice</p>
            <h1 id="ritual-title" class="text-6xl md:text-8xl font-extrabold text-[#DDE0D8] uppercase tracking-tighter drop-shadow-xl" style="font-family: Syne;">RITUAL</h1>
        </div>
    </section>
    <section class="max-w-4xl mx-auto px-6 py-24 text-center">
        <h2 class="text-2xl md:text-4xl font-light italic leading-relaxed text-white/90 mb-8" style="font-family: Syne;" data-aos="fade-up">"Applying fragrance is not a step, it is a mindful pause."</h2>
        <p class="text-sm md:text-base text-gray-400 leading-loose text-justify columns-1 md:columns-2 gap-10" data-aos="fade-up" data-aos-delay="200">
            Parfum bukanlah sekadar aksesori, melainkan sebuah atmosfer. Cara Anda mengaplikasikannya akan menentukan seberapa lama aroma tersebut bertahan dan bagaimana ia berinteraksi dengan kimia tubuh Anda. Untuk mendapatkan hasil maksimal dari komposisi BARE BARTH, ikuti panduan ritual di bawah ini.
        </p>
    </section>
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 pb-24">
        <h3 class="text-2xl md:text-3xl font-bold uppercase mb-12 border-b border-white/20 pb-4 text-white" style="font-family: Syne;" data-aos="fade-right">The Art of Application</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="p-8 border border-white/10 rounded-lg hover:bg-white/5 transition" data-aos="fade-up">
                <i class="fa-solid fa-location-dot text-3xl mb-6 text-white/40"></i>
                <h4 class="text-xl font-bold mb-4 text-white">1. Pulse Points</h4>
                <p class="text-sm text-gray-400 leading-relaxed">Semprotkan pada titik-titik nadi Anda: pergelangan tangan, leher, belakang telinga, dan lipatan siku. Di area ini, pembuluh darah berada dekat dengan permukaan kulit dan memancarkan panas alami yang membantu menyebarkan aroma secara optimal.</p>
            </div>
            <div class="p-8 border border-white/10 rounded-lg hover:bg-white/5 transition" data-aos="fade-up" data-aos-delay="150">
                <i class="fa-solid fa-spa text-3xl mb-6 text-white/40"></i>
                <h4 class="text-xl font-bold mb-4 text-white">2. Moisturized Skin</h4>
                <p class="text-sm text-gray-400 leading-relaxed">Kulit yang lembap menahan aroma jauh lebih lama daripada kulit kering. Sebelum menyemprotkan parfum, gunakan pelembap tanpa pewarna atau oleskan sedikit petroleum jelly pada area yang akan disemprot.</p>
            </div>
            <div class="p-8 border border-white/10 rounded-lg hover:bg-white/5 transition" data-aos="fade-up" data-aos-delay="300">
                <i class="fa-solid fa-wand-magic-sparkles text-3xl mb-6 text-white/40"></i>
                <h4 class="text-xl font-bold mb-4 text-white">3. Spray from a Distance</h4>
                <p class="text-sm text-gray-400 leading-relaxed">Jaga jarak sekitar 15-20 cm dari kulit saat menyemprotkan. Semprotkan secara merata. Untuk aroma yang lebih lembut, Anda bisa menyemprotkannya ke udara lalu berjalan melewati kabut parfum tersebut.</p>
            </div>
        </div>
    </section>
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 pb-32">
        <h3 class="text-2xl md:text-3xl font-bold uppercase mb-12 border-b border-white/20 pb-4 text-white" style="font-family: Syne;" data-aos="fade-right">The Taboos</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="flex items-start space-x-6" data-aos="fade-up">
                <div class="text-red-500 text-2xl mt-1"><i class="fa-solid fa-xmark"></i></div>
                <div>
                    <h4 class="text-lg font-bold mb-2 text-white">Jangan Digosok (Do Not Rub)</h4>
                    <p class="text-sm text-gray-400 leading-relaxed">Ini adalah kesalahan paling umum. Menggosok pergelangan tangan setelah menyemprotkan parfum akan "memecah" molekul parfum dan mempercepat penguapan *top notes*. Biarkan parfum meresap dan mengering dengan sendirinya.</p>
                </div>
            </div>
            <div class="flex items-start space-x-6" data-aos="fade-up" data-aos-delay="150">
                <div class="text-red-500 text-2xl mt-1"><i class="fa-solid fa-xmark"></i></div>
                <div>
                    <h4 class="text-lg font-bold mb-2 text-white">Jangan Disemprotkan ke Pakaian Berbahan Sutra</h4>
                    <p class="text-sm text-gray-400 leading-relaxed">Kandungan alkohol dalam parfum dapat merusak serat kain yang halus dan meninggalkan noda kuning permanen. Jika ingin aroma menempel di pakaian, semprotkan pada lapisan dalam atau bagian kain yang tidak terlihat.</p>
                </div>
            </div>
            <div class="flex items-start space-x-6" data-aos="fade-up">
                <div class="text-red-500 text-2xl mt-1"><i class="fa-solid fa-xmark"></i></div>
                <div>
                    <h4 class="text-lg font-bold mb-2 text-white">Jangan Menyimpan di Kamar Mandi</h4>
                    <p class="text-sm text-gray-400 leading-relaxed">Perubahan suhu dan kelembapan yang ekstrem di kamar mandi dapat merusak struktur kimia parfum. Simpan botol di tempat yang sejuk, kering, dan jauh dari sinar matahari langsung (seperti di dalam kotaknya).</p>
                </div>
            </div>
            <div class="flex items-start space-x-6" data-aos="fade-up" data-aos-delay="150">
                <div class="text-red-500 text-2xl mt-1"><i class="fa-solid fa-xmark"></i></div>
                <div>
                    <h4 class="text-lg font-bold mb-2 text-white">Jangan Menggunakan Terlalu Banyak</h4>
                    <p class="text-sm text-gray-400 leading-relaxed">Hidung manusia cepat beradaptasi dengan bau. Anda mungkin tidak menyadari sudah menggunakan terlalu banyak parfum. Cukup 2-3 semprotan sudah lebih dari cukup untuk menemani aktivitas harian Anda.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-[#DDE0D8] py-24 text-center px-6">
        <h2 class="text-3xl md:text-4xl font-extrabold text-[#1A1A1A] uppercase mb-8" style="font-family: Syne;" data-aos="fade-up">Begin Your Ritual</h2>
        <a href="{{ route('home') }}#shop" class="inline-block bg-black text-white px-10 py-4 text-[10px] uppercase tracking-[0.2em] font-bold hover:bg-stone-800 transition" data-aos="fade-up" data-aos-delay="200">Choose Your Scent</a>
    </section>
    @include('partials.footer')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 50 });</script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
