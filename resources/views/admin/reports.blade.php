@extends('admin.layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan Penjualan')

@section('content')
    <!-- CSS KHUSUS UNTUK MODE CETAK -->
    <style>
        @media print {
            aside, header, .no-print { display: none !important; }
            body { background: white !important; }
            main { padding: 0 !important; margin: 0 !important; width: 100% !important; }
            .md\:ml-64 { margin-left: 0 !important; }
            .bg-white { border: none !important; box-shadow: none !important; }

            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 30px;
            }
            .print-header h1 { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
            .print-header p { font-size: 12px; color: #666; }
        }
        .print-header { display: none; }
    </style>

    <!-- HEADER CETAK -->
    <div class="print-header">
        <h1>LAPORAN PENJUALAN BARE BARTH</h1>
        <p>Dicetak pada: {{ date('d F Y, H:i') }}</p>
        @if($startDate || $endDate)
        <p>Periode: {{ $startDate ?? 'Awal' }} s/d {{ $endDate ?? 'Akhir' }}</p>
        @endif
    </div>

    <!-- Tombol Cetak -->
    <div class="flex justify-between items-center mb-6 no-print">
        <div>
            <h2 class="text-2xl font-extrabold uppercase text-black" style="font-family: Syne;">Ringkasan Pendapatan</h2>
            <p class="text-sm text-gray-500 mt-1">Data laporan penjualan dan transaksi sukses.</p>
        </div>
        <button onclick="window.print()" class="bg-black text-white px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition shadow-lg flex items-center gap-2">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
    </div>

    <!-- PANEL FILTER -->
    <div class="bg-white p-6 rounded-xl border border-gray-200 mb-8 no-print">
        <form action="{{ route('admin.reports') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="w-full border border-gray-300 p-3 rounded-lg text-sm focus:outline-none focus:border-black">
            </div>

            <div class="flex-1 min-w-[200px]">
                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="w-full border border-gray-300 p-3 rounded-lg text-sm focus:outline-none focus:border-black">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-black text-white px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                    Filter
                </button>
                <a href="{{ route('admin.reports') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-200 transition flex items-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-gray-200">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Total Pendapatan (Sesuai Filter)</p>
            <h3 class="text-3xl font-extrabold text-black">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-200">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Total Transaksi (Sesuai Filter)</p>
            <h3 class="text-3xl font-extrabold text-black">{{ $totalTransactions ?? 0 }}</h3>
        </div>
        <div class="bg-white p-6 rounded-xl border border-gray-200">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Rata-rata Transaksi</p>
            <h3 class="text-3xl font-extrabold text-black">Rp {{ number_format($averageOrderValue ?? 0, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50 no-print">
            <h2 class="font-bold text-black text-sm uppercase tracking-wider">Riwayat Transaksi Sukses</h2>
            <span class="text-xs font-bold text-gray-500 bg-white px-3 py-1 rounded-full border border-gray-200">{{ $successfulOrders->count() }} Transaksi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-white text-[10px] uppercase tracking-widest text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold">Order ID</th>
                        <th class="px-6 py-4 font-bold">Pembeli</th>
                        <th class="px-6 py-4 font-bold text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($successfulOrders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4 font-semibold text-black">#{{ $order->id }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $order->user->name ?? 'User Dihapus' }}</td>
                        <td class="px-6 py-4 font-bold text-green-600 text-right">+ Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">Belum ada transaksi sukses pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 font-bold text-black border-t border-gray-200">
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-right uppercase tracking-wider text-xs">Total Keseluruhan</td>
                        <td class="px-6 py-4 text-right text-lg">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
