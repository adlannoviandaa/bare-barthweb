<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="h-screen flex font-sans overflow-hidden bg-[#DDE0D8]">
    <div class="hidden md:block w-1/2 h-full relative bg-stone-900 overflow-hidden" data-aos="fade-right" data-aos-duration="1500">
        <img src="https://i.pinimg.com/736x/89/88/57/8988571b73b5d90a8f400921eb46675b.jpg" alt="Perfume" class="absolute inset-0 w-full h-full object-cover object-center cinematic-zoom">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="absolute bottom-12 left-10 text-white z-10">
            <h1 id="register-title" class="font-display text-5xl font-extrabold tracking-tighter uppercase leading-[0.9] flex flex-col"></h1>
        </div>
    </div>
    <div class="w-full md:w-1/2 h-full flex items-center justify-center p-8 bg-[#DDE0D8] overflow-y-auto" data-aos="fade-left" data-aos-duration="1500">
        <div class="w-full max-w-md py-10">
            <a href="{{ route('home') }}" class="font-display font-bold text-3xl tracking-[0.15em] block text-center mb-8">BARE BARTH©</a>
            <h2 class="font-display font-bold text-2xl text-center mb-8 uppercase tracking-widest">DAFTAR AKUN</h2>
            <form action="{{ route('register.process') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2 font-bold font-display">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full border-b border-black/20 bg-transparent py-3 focus:outline-none focus:border-black transition font-sans">
                </div>
                <div class="mb-4">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2 font-bold font-display">Email</label>
                    <input type="email" name="email" required class="w-full border-b border-black/20 bg-transparent py-3 focus:outline-none focus:border-black transition font-sans">
                </div>
                <div class="mb-8">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-500 mb-2 font-bold font-display">Password</label>
                    <input type="password" name="password" required class="w-full border-b border-black/20 bg-transparent py-3 focus:outline-none focus:border-black transition font-sans">
                </div>
                <button type="submit" class="w-full bg-black text-white py-4 text-[10px] uppercase tracking-widest font-bold font-display hover:bg-gray-800 transition">Buat Akun</button>
            </form>
            <p class="text-center text-xs mt-8 text-gray-500 font-sans">Sudah punya akun? <a href="{{ route('login') }}" class="text-black font-bold hover:underline">Login di sini</a></p>
        </div>
    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
