<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Saya | BARE BARTH</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen flex flex-col">

    @include('partials.navbar')

    <main class="flex-1 max-w-4xl mx-auto w-full px-4 md:px-12 py-16">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold uppercase tracking-tight" style="font-family: Syne;">Profil Saya</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola informasi akun, alamat, dan keamanan Anda.</p>
            </div>
            <a href="{{ route('user.orders') }}" class="bg-black text-white px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                Pesanan Saya
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-sm font-bold border border-green-200">
                <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-black/5 p-8 md:p-10">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                <!-- INFO PRIBADI -->
                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 border-b pb-2">1. Informasi Pribadi</h3>

                <div class="mb-4">
                    <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ $user->name }}" required class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" required class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">No. Telepon</label>
                        <input type="text" name="phone" value="{{ $user->phone ?? '' }}" placeholder="0812xxxx" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans">
                    </div>
                </div>

                <!-- ALAMAT PENGIRIMAN -->
                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 border-b pb-2 mt-8">2. Alamat Pengiriman</h3>

                <div class="space-y-4 mb-8">
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">Alamat Jalan (Nama Jalan, No. Rumah, RT/RW)</label>
                        <input type="text" name="street_address" value="{{ $user->street_address ?? '' }}" placeholder="Contoh: Jl. Ibrahin No. 12, RT 01/RW 02" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">Kota / Kabupaten</label>
                            <input type="text" name="city" value="{{ $user->city ?? '' }}" placeholder="Contoh: Bandung" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">Kode Pos</label>
                            <input type="text" name="postal_code" value="{{ $user->postal_code ?? '' }}" placeholder="Contoh: 4321" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans text-sm">
                        </div>
                    </div>
                </div>

                <!-- GANTI PASSWORD -->
                <h3 class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 border-b pb-2 mt-8">3. Keamanan (Opsional)</h3>
                <p class="text-xs text-gray-500 mb-4">Biarkan kosong jika Anda tidak ingin mengubah password.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">Password Baru</label>
                        <input type="password" name="password" placeholder="••••••••" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-gray-700 mb-1 font-bold font-display">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black transition font-sans">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-black text-white px-8 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition shadow-lg shadow-black/10">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
