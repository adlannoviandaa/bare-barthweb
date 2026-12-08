<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article | BARE BARTH©</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] overflow-x-hidden">

    @include('partials.navbar')

    @php
        $articles = [
            '1' => [
                'title' => 'The Art of Slow Distillation',
                'date' => 'March 12, 2026',
                'image' => 'https://i.pinimg.com/736x/d0/9d/b1/d09db174bf0ad9ab3bcd58600cb042db.jpg',
                'content' => 'Dalam dunia yang bergerak cepat, BARE BARTH memilih jalan yang berbeda: penyulingan lambat. Metode ini bukan hanya tentang mempertahankan kualitas, tetapi juga menghormati proses alam. Kami membiarkan waktu bekerja, mengekstraksi minyak esensial setetes demi setetes, memastikan bahwa setiap molekul aroma yang rapuh tetap utuh. Hasilnya adalah parfum yang memiliki kedalaman, kompleksitas, dan jiwa yang tidak bisa ditiru oleh proses industri modern.'
            ],
            '2' => [
                'title' => 'Mineral Notes in Modern Perfumery',
                'date' => 'February 28, 2026',
                'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?q=80&w=2000&auto=format&fit=crop',
                'content' => 'Mengapa aroma batu, tanah, dan logam begitu memikat? Catatan mineral menghadirkan nuansa yang dingin, bersih, namun sangat membumi. Dalam parfum modern, mineral notes sering digunakan untuk memberikan kontras dengan aroma bunga yang manis atau kayu yang hangat. Ini menciptakan ilusi aroma yang seolah-olah berasal dari lanskap yang keras namun indah—seperti pantai berbatu atau pegunungan bersalju. Di BARE BARTH, kami mengeksplorasi batas antara alam dan sains melalui catatan mineral ini.'
            ],
            '3' => [
                'title' => 'The Psychology of Scent Memory',
                'date' => 'February 15, 2026',
                'image' => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=2000&auto=format&fit=crop',
                'content' => 'Bau adalah indera yang paling dekat dengan pusat memori di otak (hippocampus) dan emosi (amygdala). Inilah mengapa mencium aroma tertentu bisa langsung membawa kita kembali ke masa lalu—ke rumah nenek, ke pelukan pertama, atau ke liburan yang tak terlupakan. Memahami psikologi aroma adalah kunci dalam meracik parfum. Kami tidak hanya menciptakan wewangian; kami menciptakan jangkar memori yang akan Anda bawa seumur hidup.'
            ]
        ];

        $article = $articles[$id] ?? $articles['1'];
    @endphp

    <article class="max-w-3xl mx-auto py-20 px-6">
        <a href="{{ route('journal') }}" class="text-[10px] uppercase tracking-widest font-bold text-gray-500 hover:text-black mb-8 inline-block">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Journal
        </a>

        <div class="text-center mb-12" data-aos="fade-up">
            <p class="text-[10px] uppercase tracking-[0.3em] font-bold text-gray-500 mb-4">{{ $article['date'] }}</p>
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6" style="font-family: Syne;">{{ $article['title'] }}</h1>
            <div class="w-16 h-1 bg-black mx-auto"></div>
        </div>

        <div class="rounded-xl overflow-hidden mb-12" data-aos="zoom-in">
            <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full h-auto object-cover">
        </div>

        <div class="prose prose-lg text-gray-700 leading-loose text-justify" data-aos="fade-up">
            <p class="mb-6 first-letter:text-5xl first-letter:font-bold first-letter:float-left first-letter:mr-2 first-letter:mt-1">{{ $article['content'] }}</p>
            <p class="mb-6">Kami percaya bahwa parfum adalah seni yang hidup. Ia berubah seiring waktu, berinteraksi dengan kimia kulit Anda, dan menciptakan jejak yang unik. Itulah mengapa setiap botol BARE BARTH dirancang bukan hanya untuk dinikmati saat disemprotkan, tetapi untuk menjadi bagian dari perjalanan Anda.</p>
            <p>Terus ikuti jurnal kami untuk menjelajahi lebih dalam dunia aroma, sains di balik parfum, dan kisah-kisah di balik setiap tetes esensi yang kami ciptakan.</p>
        </div>

        <div class="border-t border-black/10 mt-16 pt-8 flex justify-between items-center">
            <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Share this article</p>
            <div class="flex space-x-4">
                <a href="#" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="w-10 h-10 border border-black rounded-full flex items-center justify-center hover:bg-black hover:text-white transition"><i class="fa-brands fa-facebook-f"></i></a>
            </div>
        </div>
    </article>

    @include('partials.footer')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 50 });</script>
</body>
</html>
