<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal | BARE BARTH</title>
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
    <section class="max-w-[1400px] mx-auto px-6 pt-24 pb-16 text-center" data-aos="fade-up">
        <h1 id="journal-title" class="text-6xl md:text-8xl font-extrabold uppercase tracking-tighter mb-4 flex justify-center flex-wrap" style="font-family: Syne;"></h1>
        <p class="text-xs md:text-sm tracking-[0.3em] uppercase font-bold text-gray-500">Stories, Science & The Art of Scent</p>
    </section>
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 pb-24">
        <a href="{{ route('journal.article', 1) }}" class="bg-[#1A1A1A] text-white rounded-xl overflow-hidden grid grid-cols-1 lg:grid-cols-2 shadow-2xl block group" data-aos="fade-up">
            <div class="h-[400px] lg:h-auto overflow-hidden">
                <img src="https://i.pinimg.com/736x/d0/9d/b1/d09db174bf0ad9ab3bcd58600cb042db.jpg" alt="Featured Article" class="w-full h-full object-cover group-hover:scale-105 transition duration-1000 ease-out">
            </div>
            <div class="p-10 md:p-16 flex flex-col justify-center">
                <span class="text-[10px] uppercase tracking-[0.3em] text-gray-400 mb-4">Featured Story</span>
                <h2 class="text-3xl md:text-5xl font-bold mb-6 leading-tight" style="font-family: Syne;">The Art of Slow Distillation</h2>
                <p class="text-sm md:text-base text-gray-300 leading-relaxed mb-8">Parfum bukanlah sekadar campuran alkohol dan minyak. Ia adalah struktur arsitektural yang dibangun dari *top notes*, *heart notes*, dan *base notes*.</p>
                <span class="inline-block border-b border-white pb-1 text-xs uppercase tracking-widest font-bold group-hover:opacity-50 transition w-max">Read The Article <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform inline-block"></i></span>
            </div>
        </a>
    </section>
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 pb-32">
        <div class="flex justify-between items-end border-b border-black/10 pb-4 mb-12">
            <h2 class="text-2xl font-bold uppercase" style="font-family: Syne;">Latest Entries</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <a href="{{ route('journal.article', 1) }}" class="group cursor-pointer block" data-aos="fade-up">
                <div class="overflow-hidden rounded-lg h-[350px] mb-6">
                    <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?q=80&w=800&auto=format&fit=crop" alt="Article" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                </div>
                <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">March 12, 2026</p>
                <h3 class="text-xl font-bold mb-3 leading-snug group-hover:text-gray-600 transition" style="font-family: Syne;">The Art of Slow Distillation</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Why we choose patience over speed when extracting the most volatile botanical oils from rare barks and resins.</p>
            </a>
            <a href="{{ route('journal.article', 2) }}" class="group cursor-pointer block" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-lg h-[350px] mb-6">
                    <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=800&auto=format&fit=crop" alt="Article" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                </div>
                <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">February 28, 2026</p>
                <h3 class="text-xl font-bold mb-3 leading-snug group-hover:text-gray-600 transition" style="font-family: Syne;">Mineral Notes in Modern Perfumery</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Exploring the contrast between earthy, grounded minerals and the bright, green luminosity of nature.</p>
            </a>
            <a href="{{ route('journal.article', 3) }}" class="group cursor-pointer block" data-aos="fade-up" data-aos-delay="300">
                <div class="overflow-hidden rounded-lg h-[350px] mb-6">
                    <img src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=800&auto=format&fit=crop" alt="Article" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                </div>
                <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">February 15, 2026</p>
                <h3 class="text-xl font-bold mb-3 leading-snug group-hover:text-gray-600 transition" style="font-family: Syne;">The Psychology of Scent Memory</h3>
                <p class="text-sm text-gray-600 leading-relaxed">How the olfactory bulb connects directly to the limbic system, making scent the most powerful trigger of memory.</p>
            </a>
        </div>
    </section>
    <section class="bg-[#1A1A1A] py-24 text-center px-6">
        <i class="fa-solid fa-quote-left text-4xl text-white/20 mb-6"></i>
        <h3 class="text-2xl md:text-4xl font-light italic text-white max-w-4xl mx-auto leading-relaxed" style="font-family: Syne;" data-aos="zoom-in">"Journalism is the art of translating the invisible world of scent into words."</h3>
        <p class="text-[10px] uppercase tracking-[0.3em] text-white/50 mt-8" style="font-family: Syne;">— The BARE BARTH Editorial Team</p>
    </section>
    @include('partials.footer')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 50 });</script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
