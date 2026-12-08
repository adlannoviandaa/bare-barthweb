<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shop | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
    <style>
        #typewriter-text::after { content: "|"; animation: blink 0.7s infinite; margin-left: 5px; font-weight: 300; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    </style>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] overflow-x-hidden">
    @include('partials.navbar')
    <header class="max-w-[1800px] mx-auto px-4 md:px-12 py-16 text-center mt-10">
        <h1 id="typewriter-text" class="text-4xl md:text-5xl font-extrabold tracking-tighter uppercase min-h-[60px]" style="font-family: Syne;"></h1>
        <p class="text-xs text-black/60 tracking-wider uppercase mt-4">Explore our full botanical collection</p>
    </header>
    <section class="max-w-[1800px] mx-auto px-4 md:px-12 pb-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            @forelse($products as $product)
            <div class="group flex flex-col justify-between border-r border-black/10 pr-0 md:pr-8 last:border-r-0" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                <div>
                    <div class="flex justify-between items-center text-xs tracking-widest text-black/60 font-semibold mb-6" style="font-family: Syne;">
                        <span>{{ $product->number }} - <span class="uppercase text-[9px]">{{ $product->gender }}</span></span>
                        <span class="text-[10px] uppercase border border-black/20 px-2 py-0.5 rounded-full">EDP 100ML | Stok: {{ $product->stock }}</span>
                    </div>
                    <div class="bg-[#C5C9BE] rounded-xl p-8 mb-8 flex items-center justify-center h-[380px] relative overflow-hidden cursor-pointer product-card"
                         onclick="openModal(this, '{{ $product->name }}', {{ $product->price }}, '{{ addslashes($product->description) }}', '{{ $product->theme }}', '{{ $product->number }}', {{ $product->stock }})">
                        <!-- TOMBOL FAVORIT -->
                        <button onclick="event.stopPropagation(); toggleFavorite({{ $product->id }}, this)" class="absolute top-4 right-4 z-20 w-10 h-10 bg-white/80 backdrop-blur rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:scale-110 transition shadow-sm">
                            <i class="fa-regular fa-heart text-lg"></i>
                        </button>

                        @include('partials.bottle', ['theme' => $product->theme])
                        <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="bg-white text-black text-xs tracking-widest px-4 py-2 uppercase font-bold shadow-lg" style="font-family: Syne;">Quick View</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-baseline mb-2">
                        <h3 class="font-bold text-lg tracking-wider" style="font-family: Syne;">{{ $product->name }}</h3>
                        <span class="font-bold text-base">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-xs text-gray-500 mb-2 flex items-center space-x-1">
                        <span class="text-yellow-500 text-sm">★</span>
                        <span class="font-bold text-black">5.0</span>
                        <span>(1 ulasan)</span>
                    </div>
                    <p class="text-xs text-black/60 leading-relaxed font-light mb-6">{{ $product->description }}</p>
                </div>

                @if($product->stock > 0)
                    <div class="flex flex-col gap-2 mt-4">
                        <a href="{{ route('checkout.direct', $product->id) }}" class="w-full bg-black text-white py-3 text-xs tracking-[0.2em] uppercase hover:bg-gray-800 transition duration-300 font-semibold text-center" style="font-family: Syne;">Beli Sekarang</a>
                        <div class="flex items-center gap-2">
                            <button onclick="addToCart('{{ $product->name }}', {{ $product->price }}, {{ $product->stock }})" class="flex-1 border border-black py-3 text-xs tracking-[0.2em] uppercase hover:bg-black hover:text-white transition duration-300 font-semibold" style="font-family: Syne;">Add to Cart</button>
                            <a href="{{ route('product.detail', $product->id) }}" class="px-5 border border-black py-3 text-xs tracking-[0.2em] uppercase hover:bg-black hover:text-white transition duration-300 font-semibold flex items-center justify-center" style="font-family: Syne;">Detail</a>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2 mt-4">
                        <button disabled class="flex-1 border border-gray-400 text-gray-400 py-3 text-xs tracking-[0.2em] uppercase cursor-not-allowed bg-gray-200" style="font-family: Syne;">Out of Stock</button>
                        <a href="{{ route('product.detail', $product->id) }}" class="px-5 border border-gray-400 text-gray-400 py-3 text-xs tracking-[0.2em] uppercase cursor-not-allowed bg-gray-200" style="font-family: Syne;">Detail</a>
                    </div>
                @endif
            </div>
            @empty
            <div class="col-span-3 text-center py-10">
                <p class="text-lg font-bold">Data produk belum ada di database.</p>
            </div>
            @endforelse
        </div>
    </section>
    @include('partials.footer')

    <!-- MODAL QUICK VIEW -->
    <div id="product-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 modal-hidden">
        <div class="bg-[#DDE0D8] max-w-2xl w-full rounded-xl overflow-hidden shadow-2xl relative border border-black/20 modal-content">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-black text-xl hover:opacity-50 z-10 bg-white/50 w-8 h-8 rounded-full flex items-center justify-center transition-transform hover:rotate-90"><i class="fa-solid fa-xmark"></i></button>
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div id="modal-bottle-container" class="bg-[#C5C9BE] p-6 rounded-lg flex items-center justify-center h-80"></div>
                <div class="modal-text">
                    <span id="modal-num" class="text-xs font-display text-black/50 tracking-widest">001</span>
                    <h3 id="modal-title" class="font-display text-3xl font-bold tracking-wider mt-1 mb-2">TITLE</h3>
                    <p id="modal-price" class="font-display text-xl font-bold mb-2 text-black">Rp 1.200.000</p>
                    <p id="modal-stock" class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-6">Stok Tersedia: 10</p>
                    <p id="modal-desc" class="text-sm text-black/70 leading-relaxed mb-8">Description</p>
                    <button id="modal-add-btn" class="w-full bg-black text-white py-4 text-xs tracking-widest uppercase font-display hover:bg-stone-800 transition">Add to Shopping Bag</button>
                </div>
            </div>
        </div>
    </div>

    <!-- CART DRAWER -->
    <div id="cart-drawer" class="fixed inset-0 z-50 pointer-events-none">
        <div id="cart-backdrop" onclick="toggleCart()" class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300 pointer-events-none"></div>
        <div id="cart-panel" class="absolute top-0 right-0 max-w-md w-full h-full bg-[#DDE0D8] shadow-2xl p-6 transform translate-x-full transition-transform duration-300 pointer-events-auto flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-black/10 pb-4 mb-6">
                    <h3 class="font-bold text-lg tracking-widest" style="font-family: Syne;">YOUR BAG</h3>
                    <button onclick="toggleCart()" class="text-lg hover:opacity-50"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div id="cart-items" class="space-y-4 max-h-[60vh] overflow-y-auto pr-2">
                    <p class="text-xs text-black/50 tracking-wider uppercase text-center py-8">Your shopping bag is empty.</p>
                </div>
            </div>
            <div class="border-t border-black/10 pt-4">
                <div class="flex justify-between font-bold text-sm mb-4" style="font-family: Syne;"><span>TOTAL</span><span id="cart-total">Rp 0</span></div>
                <button onclick="checkout()" class="w-full bg-black text-white py-4 text-xs tracking-[0.2em] uppercase font-bold hover:bg-stone-800 transition" style="font-family: Syne;">Proceed to Checkout</button>
            </div>
        </div>
    </div>
    @include('partials.logout-modal')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true, offset: 50 });</script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
