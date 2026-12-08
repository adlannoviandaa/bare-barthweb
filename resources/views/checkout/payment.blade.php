<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran | BARE BARTH</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>

    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-lg w-full border border-black/5 p-8 md:p-10 relative">

        <a href="{{ route('user.orders') }}" class="absolute top-6 right-6 text-gray-400 hover:text-black transition text-xl">
            <i class="fa-solid fa-xmark"></i>
        </a>

        <div class="text-center mb-8 mt-2">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mb-2">Selesaikan Pembayaran</p>
            <h1 class="text-3xl font-extrabold uppercase tracking-tight" style="font-family: Syne;">Pesanan #{{ $order->id }}</h1>
        </div>

        <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 mb-6">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Produk yang Dibeli</p>
            <div class="space-y-4">
                @forelse($items as $item)
                <div class="flex items-center gap-4 border-b border-gray-200 pb-3 last:border-0 last:pb-0">
                    <div class="w-12 h-16 bg-[#C5C9BE] rounded flex items-center justify-center p-1 shrink-0">
                        @include('partials.bottle', ['theme' => $item['theme'] ?? 'sage'])
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-sm text-black">{{ $item['name'] }}</h4>
                        <p class="text-xs text-gray-500">{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>
                </div>
                @empty
                <div class="text-gray-500 italic text-sm py-2">Data produk tidak tersedia.</div>
                @endforelse
            </div>
        </div>

        <div class="text-center mb-8 bg-[#DDE0D8]/50 p-6 rounded-xl border border-black/10">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Total Tagihan</p>
            <h2 class="text-4xl font-extrabold text-[#1A1A1A]">Rp {{ number_format($order->total, 0, ',', '.') }}</h2>
        </div>

        <button id="pay-button" class="w-full bg-[#1A1A1A] text-white py-4 text-xs uppercase tracking-[0.2em] font-bold rounded-xl hover:bg-gray-800 transition shadow-lg shadow-black/20 mb-4 flex items-center justify-center gap-2">
            <i class="fa-solid fa-shield-halved text-gray-400"></i> Bayar Sekarang
        </button>

        <p class="text-center text-[10px] text-gray-400 leading-relaxed">
            Pembayaran aman diproses oleh <strong>Midtrans</strong>.
        </p>
    </div>

    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function(){
            snap.pay('{{ $order->snap_token }}', {
                onSuccess: function(result){
                    // ARAHKAN KE HALAMAN SUKSES (BUKAN KE DETAIL PESANAN)
                    window.location.href = "{{ route('checkout.success', $order->id) }}";
                },
                onPending: function(result){
                    // ARAHKAN KE HALAMAN SUKSES JUGA
                    window.location.href = "{{ route('checkout.success', $order->id) }}";
                },
                onError: function(result){
                    alert("Pembayaran gagal!");
                }
            });
        };
    </script>
</body>
</html>
