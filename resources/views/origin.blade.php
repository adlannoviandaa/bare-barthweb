<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Origin | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#E8EAE3] text-[#1A1A1A] overflow-x-hidden">
    @include('partials.navbar')
    <section class="relative h-[70vh] w-full overflow-hidden flex items-end pb-16">
        <img src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2000&auto=format&fit=crop" alt="Botanical Origins" class="absolute inset-0 w-full h-full object-cover mix-blend-multiply opacity-60 bg-earth">
        <div class="absolute inset-0 bg-gradient-to-t from-[#E8EAE3] via-[#E8EAE3]/20 to-transparent"></div>
        <div class="relative z-10 w-full text-center px-4" data-aos="fade-up">
            <p class="text-xs tracking-[0.3em] uppercase font-bold text-black/60 mb-4 reveal-letter" style="animation-delay: 0.2s;">From The Earth</p>
            <h1 id="origin-title" class="text-6xl md:text-8xl font-extrabold text-[#1A1A1A] uppercase tracking-tighter drop-shadow-md" style="font-family: Syne;">ORIGIN</h1>
        </div>
    </section>
    <section class="max-w-4xl mx-auto px-6 py-24 text-center">
        <h2 class="text-2xl md:text-4xl font-light italic leading-relaxed text-black/80 mb-8" style="font-family: Syne;" data-aos="fade-up">"Rooted in the earth, distilled with patience."</h2>
        <p class="text-sm md:text-base text-gray-700 leading-loose text-justify columns-1 md:columns-2 gap-10" data-aos="fade-up" data-aos-delay="200">
            Kami tidak sekadar menciptakan parfum; kami memanen alam. Setiap botol BARE BARTH dimulai dari perjalanan ke pelosok dunia, bekerja sama dengan para petani dan penyuling lokal untuk mendapatkan bahan baku paling murni.
        </p>
    </section>
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
            <div class="group origin-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/1200x/62/c9/d2/62c9d27e07b5e67c8d7a8eecbb354176.jpg" alt="France" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">01. Grasse, France</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Floral Heart</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Dikenal sebagai ibu kota parfum dunia. Kami bekerja sama dengan perkebunan keluarga di dataran tinggi Grasse untuk memanen bunga mawar dan melati pada fajar.</p>
            </div>
            <div class="group origin-card mt-0 md:mt-24" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/1200x/12/96/12/12961246526d02aeee784811b331ac3d.jpg" alt="Indonesia" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">02. Sulawesi, Indonesia</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Woody Base</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Di kedalaman hutan hujan tropis, kami menemukan Vetiver dan Cendana dengan kualitas terbaik. Akar-akar ini dipanen secara berkelanjutan.</p>
            </div>
            <div class="group origin-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/736x/b6/43/7a/b6437a15ae15cca4f64580fd4de3a1d5.jpg" alt="Madagascar" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">03. Madagascar</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Vanilla Island</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Pulau terisolasi yang menjadi rumah bagi Vanilla planifolia dan Cengkih. Iklim mikro yang unik menghasilkan vanila dengan profil aroma yang lebih kaya.</p>
            </div>
            <div class="group origin-card mt-0 md:mt-24" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/1200x/38/c4/37/38c437b95c42c351c9d3b64a4456f6fe.jpg" alt="Italy" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">04. Tuscany, Italy</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Citrus Grove</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Perbukitan Tuscany yang cerah memberikan jeruk bergamot dan lemon dengan kualitas terbaik. Dipanen di pagi hari untuk menangkap kesegaran sitrus.</p>
            </div>
            <div class="group origin-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/736x/30/b1/85/30b18583eff2aebc78fb84b58d08a4f9.jpg" alt="India" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">05. Tamil Nadu, India</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Sacred Woods</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Sumber dari kayu cendana (Sandalwood) paling suci di dunia. Dipanen dengan ritual tradisional setelah pohon berusia puluhan tahun.</p>
            </div>
            <div class="group origin-card mt-0 md:mt-24" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/1200x/7a/3a/0e/7a3a0eac0197aecc5fa9a3a4220d0579.jpg" alt="Morocco" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">06. Atlas Mountains, Morocco</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Resin & Spice</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Di kaki pegunungan Atlas, kami memanen Labdanum dan Myrrh. Resin-resin ini memberikan aroma balsamic yang hangat dan oriental.</p>
            </div>
            <div class="group origin-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/1200x/97/d2/71/97d271548ecc8d0750d5cf53160e6f9c.jpg" alt="Sri Lanka" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">07. Sri Lanka</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Spice Island</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Dikenal sebagai penghasil kayu manis (Cinnamon) terbaik. Kami menggunakan kulit kayu manis asli Ceylon yang memiliki aroma manis dan halus.</p>
            </div>
            <div class="group origin-card mt-0 md:mt-24" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/736x/7a/e0/54/7ae054d59b22834044e42b587c99f23c.jpg" alt="Egypt" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">08. Nile Delta, Egypt</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Ancient Floral</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Lembah Sungai Nil telah menjadi sumber bunga Jasmine dan Lotus selama ribuan tahun. Dipanen pada malam hari saat aromanya paling kuat.</p>
            </div>
            <div class="group origin-card" data-aos="fade-up">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/736x/ff/50/aa/ff50aaf8b673e14764dbfd402a58e36a.jpg" alt="Brazil" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">09. Amazon, Brazil</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Green Heart</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Hutan hujan Amazon adalah paru-paru dunia dan sumber dari berbagai macam bahan baku eksotis. Kami memanfaatkan kayu Rosewood dan biji Tonka.</p>
            </div>
            <div class="group origin-card mt-0 md:mt-24" data-aos="fade-up" data-aos-delay="150">
                <div class="overflow-hidden rounded-lg h-[500px] mb-6">
                    <img src="https://i.pinimg.com/1200x/9f/c1/39/9fc139aa6396d4a063eccdc66c7f2882.jpg" alt="Australia" class="w-full h-full object-cover origin-img">
                </div>
                <div class="flex justify-between items-baseline border-b border-black/10 pb-2 mb-4">
                    <h3 class="text-2xl font-bold uppercase" style="font-family: Syne;">10. Tasmania, Australia</h3>
                    <span class="text-xs tracking-widest uppercase font-bold text-gray-500">The Clean Air</span>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed text-justify">Udara yang bersih dan tanah yang kaya di Tasmania menghasilkan Lavender dan Boronia dengan kualitas luar biasa.</p>
            </div>
        </div>
    </section>
    <section class="bg-[#1A1A1A] py-24 text-center px-6">
        <i class="fa-solid fa-quote-left text-4xl text-white/20 mb-6"></i>
        <h3 class="text-2xl md:text-4xl font-light italic text-white max-w-4xl mx-auto leading-relaxed" style="font-family: Syne;" data-aos="zoom-in">"We don't just take from the earth. We listen to it, respect it, and preserve it for generations to come."</h3>
        <p class="text-[10px] uppercase tracking-[0.3em] text-white/50 mt-8" style="font-family: Syne;">— Sustainability Pledge</p>
    </section>
    @include('partials.footer')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1200, once: true, offset: 50 });</script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
