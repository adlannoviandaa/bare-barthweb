<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Favorit Saya | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen flex flex-col">

    @include('partials.navbar')

    <main class="flex-1 max-w-[1200px] mx-auto w-full px-4 md:px-12 py-16">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold uppercase tracking-tight" style="font-family: Syne;">Favorit Saya</h1>
                <p class="text-sm text-gray-500 mt-1">Produk yang Anda simpan untuk dibeli nanti.</p>
            </div>
            <a href="{{ route('shop') }}" class="text-xs font-bold uppercase tracking-widest border border-black px-6 py-2 hover:bg-black hover:text-white transition">Lanjut Belanja</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($favorites as $fav)
            <div class="bg-white rounded-xl shadow-sm border border-black/5 p-6 flex flex-col justify-between group">
                <div>
                    <div class="h-48 bg-[#C5C9BE] rounded-lg flex items-center justify-center mb-6 relative overflow-hidden">
                        @include('partials.bottle', ['theme' => $fav->product->theme])

                        <!-- Tombol Hapus dari Favorit -->
                        <button onclick="toggleFavorite({{ $fav->product->id }}, this)" class="absolute top-3 right-3 w-8 h-8 bg-white/80 backdrop-blur rounded-full flex items-center justify-center text-red-500 hover:scale-110 transition shadow-sm">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <h3 class="font-bold text-lg mb-1" style="font-family: Syne;">{{ $fav->product->name }}</h3>
                    <p class="font-bold text-gray-600 mb-6">Rp {{ number_format($fav->product->price, 0, ',', '.') }}</p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('product.detail', $fav->product->id) }}" class="flex-1 text-center bg-black text-white py-3 rounded text-[10px] uppercase tracking-widest font-bold hover:bg-gray-800 transition">Lihat Detail</a>
                    <a href="{{ route('checkout.direct', $fav->product->id) }}" class="flex-1 text-center border border-black py-3 rounded text-[10px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition">Beli</a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-20 bg-white rounded-xl border border-black/5">
                <i class="fa-regular fa-heart text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 font-bold">Belum ada produk favorit.</p>
                <p class="text-sm text-gray-400 mt-2">Klik ikon hati pada produk untuk menyimpannya di sini.</p>
            </div>
            @endforelse
        </div>
    </main>

    @include('partials.footer')
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
