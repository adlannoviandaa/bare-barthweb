<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-md w-full border border-black/5 p-10 text-center relative">

        <!-- Ikon Sukses (Animasi) -->
        <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
            <i class="fa-solid fa-check-circle text-5xl text-green-500"></i>
        </div>

        <h1 class="text-3xl font-extrabold uppercase tracking-tight mb-3" style="font-family: Syne;">Pembayaran<br>Berhasil</h1>
        <p class="text-sm text-gray-500 leading-relaxed mb-8">
            Terima kasih! Pembayaran pesanan Anda telah kami terima. Silakan tunggu konfirmasi dan proses pengiriman dari Admin.
        </p>

        <div class="bg-gray-50 rounded-xl p-5 border border-gray-200 mb-8">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor Pesanan</p>
            <p class="text-lg font-bold text-black">#{{ $order_id }}</p>
        </div>

        <!-- Tombol Aksi -->
        <a href="{{ route('home') }}" class="block w-full bg-[#1A1A1A] text-white py-4 text-xs uppercase tracking-[0.2em] font-bold rounded-xl hover:bg-gray-800 transition shadow-lg mb-3">
            Kembali ke Beranda
        </a>

        <a href="{{ route('user.orders') }}" class="block w-full bg-transparent border border-gray-300 text-gray-600 py-4 text-xs uppercase tracking-[0.2em] font-bold rounded-xl hover:bg-gray-50 transition">
            Lihat Pesanan Saya
        </a>

    </div>

</body>
</html>
