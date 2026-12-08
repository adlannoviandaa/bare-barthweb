@extends('admin.layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
    <div class="bg-white border border-gray-200 rounded-xl max-w-4xl p-8">
        <form action="{{ route('admin.product.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-sm">
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nomor</label>
                    <input type="text" name="number" value="{{ $product->number }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Gender</label>
                    <select name="gender" class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-sm bg-white">
                        <option value="Unisex" {{ $product->gender == 'Unisex' ? 'selected' : '' }}>Unisex</option>
                        <option value="Male" {{ $product->gender == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ $product->gender == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ $product->price }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Stok</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-sm">
                </div>
            </div>

            <!-- PILIHAN WARNA TEMA (DIPERBANYAK) -->
            <div class="mb-8 p-6 bg-gray-50 rounded-xl border border-gray-200">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-4">Pilih Warna Botol</label>
                <div class="grid grid-cols-6 md:grid-cols-8 gap-4">
                    @php
                        $themes = [
                            // Basic & Earthy
                            'sage' => '#A1B39E',
                            'teal' => '#3E6B65',
                            'amber' => '#B25E38',
                            'orange' => '#D97A4F',
                            'obsidian' => '#111212',
                            'emerald' => '#2E6948',
                            'bronze' => '#8C7853',
                            'burgundy' => '#6C1E2B',
                            'rosewood' => '#65000B',
                            'sapphire' => '#154487',
                            'charcoal' => '#36454F',
                            'plum' => '#4B1E4B',
                            'caramel' => '#AF6E4D',
                            'forest' => '#228B22',

                            // Warna Baru (Aesthetic & Premium)
                            'midnight' => '#191970',
                            'mocha' => '#4E3B31',
                            'terracotta' => '#C15A42',
                            'moss' => '#4A5D23',
                            'ocean' => '#1C6B8A',
                            'lavender' => '#967BB6',
                            'dusty_rose' => '#C08A8A',
                            'mustard' => '#D4AF37',
                            'slate' => '#708090',
                            'ivory' => '#E8E1CE',
                            'crimson' => '#8B0000',
                            'olive' => '#556B2F',
                            'cobalt' => '#0047AB',
                            'mauve' => '#B784A7',
                            'sand' => '#C2B280',
                            'onyx' => '#353839',
                            'sage_light' => '#C5C9BE',
                            'wine' => '#722F37',
                        ];
                    @endphp

                    @foreach($themes as $name => $color)
                    <label class="cursor-pointer group relative flex flex-col items-center">
                        <input type="radio" name="theme" value="{{ $name }}" class="peer sr-only" {{ $product->theme == $name ? 'checked' : '' }} required>
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-full border-2 border-gray-300 peer-checked:border-black peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-black transition-all shadow-sm" style="background-color: {{ $color }};"></div>
                        <span class="block text-center text-[9px] font-bold text-gray-500 uppercase tracking-wider mt-2 group-hover:text-black peer-checked:text-black transition-colors">{{ $name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Deskripsi</label>
                <textarea name="description" rows="4" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-sm">{{ $product->description }}</textarea>
            </div>

            <button type="submit" class="bg-black text-white px-8 py-3 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-gray-800 transition w-full">Perbarui Produk</button>
        </form>
    </div>
@endsection
