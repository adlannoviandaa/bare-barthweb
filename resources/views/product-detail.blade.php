<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} | BARE BARTH</title>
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

    <!-- DETAIL PRODUK -->
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">

            <!-- GAMBAR BOTOL -->
            <div class="bg-[#C5C9BE] rounded-2xl p-12 flex items-center justify-center h-[500px] shadow-sm border border-black/5" data-aos="fade-right">
                @include('partials.bottle', ['theme' => $product->theme])
            </div>

            <!-- INFO PRODUK -->
            <div data-aos="fade-left">
                <div class="flex items-center space-x-2 text-xs tracking-widest text-gray-500 mb-2 font-display">
                    <span>{{ $product->number }}</span>
                    <span>-</span>
                    <span class="uppercase">{{ $product->gender }}</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tighter uppercase mb-4" style="font-family: Syne;">{{ $product->name }}</h1>

                <p class="text-2xl font-bold mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                <div class="flex items-center space-x-6 mb-6">
                    <div class="flex items-center space-x-1">
                        <span class="text-yellow-500 text-lg">★</span>
                        <span class="font-bold">{{ number_format($avgRating ?? 5.0, 1) }}</span>
                        <span class="text-sm text-gray-500">({{ $reviews->count() }} ulasan)</span>
                    </div>
                    <div class="text-sm text-gray-500">
                        <i class="fa-solid fa-box mr-1"></i> {{ $product->stock }} stok tersedia
                    </div>
                </div>

                <p class="text-sm text-gray-600 leading-relaxed mb-8">{{ $product->description }}</p>

                <!-- TOMBOL AKSI (BELI SEKARANG & KERANJANG) -->
                <div class="flex flex-col md:flex-row gap-3 mb-8">
                    @if($product->stock > 0)
                        <!-- Tombol Beli Sekarang -->
                        <a href="{{ route('checkout.direct', $product->id) }}" class="flex-1 bg-[#1A1A1A] text-white py-4 text-xs uppercase tracking-[0.2em] font-bold hover:bg-gray-800 transition text-center rounded">
                            Beli Sekarang
                        </a>

                        <!-- Tombol Tambah ke Keranjang -->
                        <button onclick="addToCart('{{ $product->name }}', {{ $product->price }}, {{ $product->stock }})" class="flex-1 border border-black py-4 text-xs uppercase tracking-[0.2em] font-bold hover:bg-black hover:text-white transition rounded">
                            Tambah ke Keranjang
                        </button>
                    @else
                        <button disabled class="w-full bg-gray-300 text-gray-500 py-4 text-xs uppercase tracking-[0.2em] font-bold cursor-not-allowed rounded">Stok Habis</button>
                    @endif
                </div>

                <!-- FORM ULASAN -->
                @auth
                    <div class="border-t border-black/10 pt-8 mt-8">
                        <h3 class="font-display text-lg font-bold mb-4">Beri Ulasan</h3>
                        @if(session('success'))
                            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-xs">{{ session('success') }}</div>
                        @endif
                        <form action="{{ route('review.store', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-6 text-center">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Rating</label>
                                <div class="flex justify-center space-x-2 text-4xl cursor-pointer" id="star-rating">
                                    <i class="fa-regular fa-star text-gray-300 transition duration-200" data-value="1"></i>
                                    <i class="fa-regular fa-star text-gray-300 transition duration-200" data-value="2"></i>
                                    <i class="fa-regular fa-star text-gray-300 transition duration-200" data-value="3"></i>
                                    <i class="fa-regular fa-star text-gray-300 transition duration-200" data-value="4"></i>
                                    <i class="fa-regular fa-star text-gray-300 transition duration-200" data-value="5"></i>
                                </div>
                                <input type="hidden" name="rating" id="rating-value" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Komentar</label>
                                <textarea name="comment" rows="3" placeholder="Ceritakan pengalaman Anda..." class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-black text-sm"></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Upload Foto (Opsional)</label>
                                <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-black text-sm bg-white">
                            </div>

                            <button type="submit" class="w-full bg-black text-white py-3 text-[10px] uppercase tracking-widest font-bold rounded hover:bg-gray-800 transition">Kirim Ulasan</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </section>

    <!-- DAFTAR ULASAN -->
    <section class="max-w-[1400px] mx-auto px-4 md:px-12 pb-32">
        <h2 class="text-2xl font-bold uppercase mb-8 border-b border-black/10 pb-4" style="font-family: Syne;">Ulasan Pembeli</h2>

        <div class="space-y-6">
            @forelse($reviews as $review)
            <div class="bg-white p-6 rounded-xl shadow-sm border border-black/5 review-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500">
                            {{ substr($review->user->name ?? 'A', 0, 1) }}
                        </div>
                        <div>
                            <p class="font-bold text-sm">{{ $review->user->name ?? 'Anonim' }}</p>
                            <p class="text-[10px] text-gray-400">{{ $review->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="text-yellow-500">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating) ★ @else ☆ @endif
                        @endfor
                    </div>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed mt-4">{{ $review->comment ?? 'Tidak ada komentar.' }}</p>

                @if($review->image)
                    <div class="mt-4">
                        <img src="{{ asset('storage/'.$review->image) }}" alt="Review Image" class="w-32 h-32 object-cover rounded-lg border border-gray-200 shadow-sm cursor-pointer hover:scale-105 transition">
                    </div>
                @endif
            </div>
            @empty
            <p class="text-center text-gray-500 py-10">Belum ada ulasan untuk produk ini. Jadilah yang pertama!</p>
            @endforelse
        </div>
    </section>

    @include('partials.footer')
    @include('partials.logout-modal')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 50 });</script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
