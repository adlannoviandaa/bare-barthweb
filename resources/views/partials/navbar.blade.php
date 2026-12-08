<header class="sticky top-0 z-40 bg-[#DDE0D8] border-b border-black/10 px-4 md:px-8 py-4 transition-all">
    <div class="max-w-[1800px] mx-auto flex items-center justify-between">

        <!-- KIRI: LOGO BARE -->
        <div class="w-1/4 flex justify-start">
            <a href="{{ route('home') }}" class="font-display font-bold text-2xl tracking-[0.15em] hover:opacity-70 transition text-black">BARE</a>
        </div>

        <!-- TENGAH: MENU NAVIGASI -->
        <nav class="hidden lg:flex w-2/4 justify-center items-center space-x-1 xl:space-x-2 text-[10px] tracking-[0.2em] font-medium uppercase font-display text-black/60">
            <a href="{{ route('home') }}" class="hover:text-black transition px-2">HOME</a>
            <span class="text-black/20">|</span>
            <a href="{{ route('essences') }}" class="hover:text-black transition px-2">ESSENCES</a>
            <span class="text-black/20">|</span>
            <a href="{{ route('ritual') }}" class="hover:text-black transition px-2">RITUAL</a>
            <span class="text-black/20">|</span>
            <a href="{{ route('origin') }}" class="hover:text-black transition px-2">ORIGIN</a>
            <span class="text-black/20">|</span>
            <a href="{{ route('journal') }}" class="hover:text-black transition px-2">JOURNAL</a>
            <span class="text-black/20">|</span>
            <a href="{{ route('shop') }}" class="hover:text-black transition px-2">SHOP</a>
        </nav>

        <!-- KANAN: USER MENU & CART -->
        <div class="w-1/4 flex justify-end items-center space-x-3 lg:space-x-4 flex-nowrap">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-[10px] uppercase font-bold tracking-widest border border-black px-3 py-1 text-black hover:bg-black hover:text-white transition whitespace-nowrap">Admin</a>
                @else
                    <!-- MENU FAVORIT DITAMBAHKAN DI SINI -->
                    <a href="{{ route('favorites.index') }}" class="text-[10px] uppercase font-bold tracking-widest text-black hover:opacity-50 whitespace-nowrap">Favorit</a>

                    <a href="{{ route('profile') }}" class="text-[10px] uppercase font-bold tracking-widest text-black hover:opacity-50 whitespace-nowrap">Profil</a>
                    <a href="{{ route('user.orders') }}" class="text-[10px] uppercase font-bold tracking-widest text-black hover:opacity-50 whitespace-nowrap">Pesanan</a>
                @endif

                <!-- TOMBOL LOGOUT -->
                <button type="button" onclick="openLogoutModal()" class="text-[10px] uppercase font-bold tracking-widest text-red-600 hover:opacity-50 whitespace-nowrap">Logout</button>
            @else
                <a href="{{ route('login') }}" class="text-[10px] uppercase font-bold tracking-widest border border-black px-3 py-1.5 text-black hover:bg-black hover:text-white transition whitespace-nowrap">Login</a>
                <a href="{{ route('register') }}" class="text-[10px] uppercase font-bold tracking-widest bg-black text-white px-3 py-1.5 hover:bg-gray-800 transition whitespace-nowrap">Daftar</a>
            @endauth

            @if(!auth()->check() || auth()->user()->role !== 'admin')
                <button onclick="toggleCart()" class="relative flex items-center space-x-1 hover:opacity-70 transition ml-1">
                    <i class="fa-solid fa-bag-shopping text-base text-black"></i>
                    <span id="cart-count" class="bg-black text-white text-[9px] w-4 h-4 rounded-full flex items-center justify-center font-bold">0</span>
                </button>
            @endif

            <a href="{{ route('home') }}" class="font-display font-bold text-xl lg:text-2xl tracking-[0.15em] text-black whitespace-nowrap ml-2">BARTH©</a>
        </div>
    </div>
</header>

{{-- MODAL KONFIRMASI LOGOUT --}}
<div id="logout-modal" class="fixed inset-0 z-[999] hidden items-center justify-center p-4">
    <div id="logout-backdrop" class="absolute inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>
    <div id="logout-box" class="relative bg-[#DDE0D8] max-w-sm w-full rounded-2xl shadow-2xl border border-black/10 p-8 text-center transform scale-90 opacity-0 transition-all duration-300 ease-out">
        <div class="mx-auto w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mb-6 animate-pulse">
            <i class="fa-solid fa-right-from-bracket text-2xl text-red-600"></i>
        </div>
        <h3 class="font-display text-2xl font-bold mb-2 text-[#1A1A1A]" style="font-family: Syne;">Konfirmasi Logout</h3>
        <p class="text-sm text-gray-600 mb-8 leading-relaxed">Apakah Anda yakin ingin keluar dari akun <span class="font-bold">BARE BARTH</span>?</p>
        <div class="flex space-x-3">
            <button type="button" onclick="closeLogoutModal()" class="flex-1 border border-black text-black py-3 text-[10px] uppercase tracking-widest font-bold rounded-lg hover:bg-gray-200 transition duration-200">Batal</button>
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full bg-black text-white py-3 text-[10px] uppercase tracking-widest font-bold rounded-lg hover:bg-red-700 transition duration-200">Ya, Logout</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        const modal = document.getElementById('logout-modal');
        const backdrop = document.getElementById('logout-backdrop');
        const box = document.getElementById('logout-box');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100');
            box.classList.remove('scale-90', 'opacity-0');
            box.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeLogoutModal() {
        const modal = document.getElementById('logout-modal');
        const backdrop = document.getElementById('logout-backdrop');
        const box = document.getElementById('logout-box');
        if (!modal) return;
        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
        box.classList.remove('scale-100', 'opacity-100');
        box.classList.add('scale-90', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    document.addEventListener('click', function (e) {
        const modal = document.getElementById('logout-modal');
        if (modal && !modal.classList.contains('hidden') && e.target === modal) {
            closeLogoutModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('logout-modal');
            if (modal && !modal.classList.contains('hidden')) {
                closeLogoutModal();
            }
        }
    });
</script>
