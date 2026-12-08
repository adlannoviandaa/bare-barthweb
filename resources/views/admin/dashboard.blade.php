@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Ringkasan')

@section('content')
    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-gray-200">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Total Pendapatan</p>
            <h3 class="text-3xl font-extrabold text-black">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-200">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Total Pesanan</p>
            <h3 class="text-3xl font-extrabold text-black">{{ $totalOrders ?? 0 }}</h3>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-200">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Total Produk</p>
            <h3 class="text-3xl font-extrabold text-black">{{ $totalProducts ?? 0 }}</h3>
        </div>
    </div>

    <!-- Tabel Pesanan Terbaru -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="font-bold text-black text-sm uppercase tracking-wider">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders') }}" class="text-xs font-semibold text-gray-500 hover:text-black transition">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-[10px] uppercase tracking-widest text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-bold">Order ID</th>
                        <th class="px-6 py-4 font-bold">Pembeli</th>
                        <th class="px-6 py-4 font-bold">Total</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentOrders ?? [] as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-semibold text-black">#{{ $order->id }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $order->user->name ?? 'User Dihapus' }}</td>
                        <td class="px-6 py-4 font-semibold text-black">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($order->status == 'success')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-800 uppercase tracking-wider">Lunas</span>
                            @elseif($order->status == 'pending')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-800 uppercase tracking-wider">Menunggu</span>
                            @elseif($order->status == 'shipped')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 uppercase tracking-wider">Dikirim</span>
                            @elseif($order->status == 'completed')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-800 uppercase tracking-wider">Selesai</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800 uppercase tracking-wider">Gagal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <!-- MENGARAH KE ADMIN.ORDERS.SHOW (BUKAN USER) -->
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-semibold text-black hover:underline">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada pesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
