@extends('admin.layouts.app')

@section('title', 'Pesanan')
@section('page-title', 'Manajemen Pesanan')

@section('content')
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-[10px] uppercase tracking-widest text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-bold">Order ID</th>
                        <th class="px-6 py-4 font-bold">Pembeli</th>
                        <th class="px-6 py-4 font-bold">Total Tagihan</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-semibold text-black">#{{ $order->id }}</td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-black">{{ $order->user->name ?? 'User Dihapus' }}</p>
                            <p class="text-xs text-gray-500">{{ $order->user->email ?? '-' }}</p>
                        </td>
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
                        <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <!-- MENGARAH KE ADMIN.ORDERS.SHOW (BUKAN USER) -->
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-block bg-black text-white px-4 py-2 text-[10px] font-bold uppercase tracking-wider hover:bg-gray-800 transition rounded-lg">
                                Proses Pesanan
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada pesanan masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
