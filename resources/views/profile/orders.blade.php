<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Pesanan | BARE BARTH©</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen">

    <!-- NAVBAR PARTIAL (STAY) -->
    @include('partials.navbar')

    <!-- KONTEN RIWAYAT -->
    <div class="max-w-4xl mx-auto py-20 px-6">
        <h1 class="font-display text-3xl font-bold mb-8 border-b border-black/10 pb-4">RIWAYAT PESANAN</h1>

        <div class="bg-white rounded-xl shadow-sm border border-black/5 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr class="text-gray-500 uppercase text-[10px] tracking-widest">
                        <th class="p-4 font-bold">ID Pesanan</th>
                        <th class="p-4 font-bold">Tanggal</th>
                        <th class="p-4 font-bold">Total</th>
                        <th class="p-4 font-bold">Status</th>
                        <th class="p-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr class="border-b">
                        <td class="p-4 font-bold">#{{ $order->id }}</td>
                        <td class="p-4">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="p-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="p-4">
                            @if($order->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Menunggu Pembayaran</span>
                            @elseif($order->status == 'paid')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Diproses (Dibayar)</span>
                            @elseif($order->status == 'processing')
                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Dikemas</span>
                            @elseif($order->status == 'shipped')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Dikirim</span>
                            @elseif($order->status == 'completed')
                                <span class="bg-gray-800 text-white px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Selesai</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <a href="{{ route('user.order.detail', $order->id) }}" class="text-[10px] uppercase font-bold text-black border-b border-black pb-0.5 hover:opacity-50 transition">Lihat Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500 text-sm">Belum ada pesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
