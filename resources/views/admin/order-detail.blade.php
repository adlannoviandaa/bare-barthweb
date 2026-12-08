@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . $order->id)

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Info Pembeli & Pesanan -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-6 relative">
                <div class="flex justify-between items-start mb-4 border-b pb-4">
                    <h2 class="font-bold text-lg text-black" style="font-family: Syne;">Informasi Pembeli</h2>
                    @if($order->status == 'success')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Lunas</span>
                    @elseif($order->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Menunggu Verifikasi</span>
                    @elseif($order->status == 'shipped')
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Dikirim</span>
                    @elseif($order->status == 'completed')
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded text-xs font-bold uppercase tracking-wider">Selesai</span>
                    @endif
                </div>
                <p class="text-sm mb-2"><strong>Nama:</strong> {{ $order->user->name ?? 'User Dihapus' }}</p>
                <p class="text-sm mb-2"><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
                <p class="text-sm mb-2"><strong>Tanggal Order:</strong> {{ $order->created_at->format('d F Y, H:i') }}</p>
                <hr class="my-4">
                <p class="text-sm mb-2"><strong>Alamat Pengiriman:</strong><br> {{ $order->shipping_address }}</p>
                <!-- MENGGUNAKAN 'shipping' -->
                <p class="text-sm"><strong>Metode Pengiriman:</strong><br> {{ $order->shipping }}</p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h2 class="font-bold text-lg mb-4 border-b pb-4 text-black" style="font-family: Syne;">Rincian Biaya</h2>
                <div class="flex justify-between text-sm mb-2 text-gray-600"><span>Subtotal Produk</span><span>Rp {{ number_format($order->total - 15000, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-sm mb-2 text-gray-600"><span>Biaya Pengiriman</span><span>Rp 15.000</span></div>
                <div class="flex justify-between font-bold text-xl mt-4 border-t pt-4 text-black"><span>Total Tagihan</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
            </div>
        </div>

        <!-- Kolom Kanan: Bukti Pembayaran & Form Status -->
        <div class="space-y-6">
            <!-- Bukti Transfer -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-gray-700">Bukti Pembayaran</h2>
                @if($order->payment_proof)
                    <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank">
                        <img src="{{ asset('storage/'.$order->payment_proof) }}" class="w-full rounded-lg border border-gray-300 mb-4 hover:opacity-80 transition cursor-pointer" title="Klik untuk memperbesar">
                    </a>
                    <p class="text-[10px] text-green-600 font-bold text-center mb-2"><i class="fa-solid fa-check-circle"></i> Pembeli sudah mengunggah bukti</p>
                @else
                    <div class="w-full h-32 bg-gray-100 rounded-lg border border-dashed border-gray-300 flex items-center justify-center mb-4">
                        <p class="text-xs text-gray-400 italic text-center px-4">Pembeli belum mengunggah bukti transfer.</p>
                    </div>
                @endif
            </div>

            <!-- Form Ubah Status -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-gray-700">Proses Pesanan</h2>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Ubah Status Menjadi:</label>
                    <select name="status" class="w-full border border-gray-300 p-3 rounded-lg text-sm mb-4 focus:outline-none focus:border-black bg-gray-50">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran / Verifikasi</option>
                        <option value="success" {{ $order->status == 'success' ? 'selected' : '' }}>Lunas (Pembayaran Sesuai)</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Sedang Dikirim</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Pesanan Selesai</option>
                        <option value="failed" {{ $order->status == 'failed' ? 'selected' : '' }}>Gagal / Batal</option>
                    </select>
                    <button type="submit" class="w-full bg-black text-white py-3 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition shadow-lg">
                        Simpan Status
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-gray-500 hover:text-black transition flex items-center justify-center">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection
