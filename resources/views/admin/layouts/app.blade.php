<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Admin BARE BARTH</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>

    <style>
        @keyframes modalPop {
            0% { transform: scale(0.95); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-modal-pop {
            animation: modalPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col fixed h-full z-20">
        <div class="h-20 flex items-center px-8 border-b border-gray-100">
            <a href="{{ route('admin.dashboard') }}" class="font-display font-extrabold text-xl tracking-widest text-black">BARE BARTH</a>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Menu</p>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 text-black font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-black font-medium' }}">
                <i class="fa-solid fa-border-all w-5 text-center"></i> Dashboard
            </a>

            <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.orders') ? 'bg-gray-100 text-black font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-black font-medium' }}">
                <i class="fa-solid fa-receipt w-5 text-center"></i> Pesanan
            </a>

            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.users') ? 'bg-gray-100 text-black font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-black font-medium' }}">
                <i class="fa-solid fa-user w-5 text-center"></i> Pengguna
            </a>

            <!-- MENU LAPORAN (BARU) -->
            <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.reports') ? 'bg-gray-100 text-black font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-black font-medium' }}">
                <i class="fa-solid fa-chart-line w-5 text-center"></i> Laporan
            </a>

            <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-8 mb-3">Katalog</p>

            <a href="{{ route('admin.product.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-colors {{ request()->routeIs('admin.product.*') ? 'bg-gray-100 text-black font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-black font-medium' }}">
                <i class="fa-solid fa-box w-5 text-center"></i> Tambah Produk
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-white border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-50 hover:text-black transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Toko
            </a>
        </div>
    </aside>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col md:ml-64 min-h-screen">

        <!-- NAVBAR ATAS -->
        <header class="h-20 bg-white border-b border-gray-200 px-8 flex items-center justify-between sticky top-0 z-10">
            <h1 class="text-xl font-bold text-black" style="font-family: Syne;">@yield('page-title')</h1>

            <div class="flex items-center gap-4">
                <span class="text-sm font-medium text-gray-500 hidden md:block">{{ Auth::user()->name ?? 'Admin' }}</span>
                <div class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center font-bold text-sm">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="w-px h-6 bg-gray-300 mx-1"></div>

                <button onclick="openLogoutModal()" class="text-xs font-bold text-gray-500 hover:text-red-600 transition uppercase tracking-wider">
                    Logout
                </button>
            </div>
        </header>

        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>

    <!-- MODAL LOGOUT -->
    <div id="logout-modal" class="fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl p-8 text-center animate-modal-pop relative">
            <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-power-off text-2xl text-red-500"></i>
            </div>
            <h2 class="text-xl font-bold text-black mb-2" style="font-family: Syne;">Konfirmasi Logout</h2>
            <p class="text-sm text-gray-500 mb-8 leading-relaxed">Apakah Anda yakin ingin keluar dari halaman Admin?</p>

            <div class="flex gap-3">
                <button onclick="closeLogoutModal()" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-200 transition">
                    Batal
                </button>
                <form action="{{ route('logout') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-black text-white py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-red-600 transition">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal() {
            const modal = document.getElementById('logout-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeLogoutModal() {
            const modal = document.getElementById('logout-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        const modalBg = document.getElementById('logout-modal');
        modalBg.addEventListener('click', function(e) {
            if (e.target === this) closeLogoutModal();
        });
    </script>

</body>
</html>
