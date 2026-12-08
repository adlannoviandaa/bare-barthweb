<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Produk | Admin BARE BARTH©</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }
    </script>
</head>
<body class="bg-gray-50 flex h-screen font-sans overflow-hidden text-gray-800">

    <!-- SIDEBAR ADMIN -->
    <aside class="w-64 bg-[#1A1A1A] text-white flex flex-col h-full flex-shrink-0">
        <div class="h-20 flex items-center px-8 border-b border-white/10">
            <h2 class="font-display font-bold text-xl tracking-[0.15em]">BARE BARTH</h2>
        </div>

        <nav class="flex-1 py-6 px-4 space-y-2 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-gray-400 hover:bg-white/5 hover:text-white px-4 py-3 rounded-lg transition">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.orders') }}" class="flex items-center space-x-3 text-gray-400 hover:bg-white/5 hover:text-white px-4 py-3 rounded-lg transition">
                <i class="fa-solid fa-box w-5 text-center"></i> <span>Pesanan</span>
            </a>
            <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 text-gray-400 hover:bg-white/5 hover:text-white px-4 py-3 rounded-lg transition">
                <i class="fa-solid fa-users w-5 text-center"></i> <span>Pengguna</span>
            </a>
            <a href="{{ route('admin.product.create') }}" class="flex items-center space-x-3 bg-white/10 text-white px-4 py-3 rounded-lg transition">
                <i class="fa-solid fa-plus w-5 text-center"></i> <span>Tambah Produk</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 text-gray-400 hover:text-white px-4 py-2 text-sm transition">
                <i class="fa-solid fa-store w-5 text-center"></i> <span>Ke Toko</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">@csrf
                <button class="flex items-center space-x-3 text-red-400 hover:text-red-300 px-4 py-2 text-sm w-full text-left transition">
                    <i class="fa-solid fa-sign-out-alt w-5 text-center"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8 md:p-12 overflow-y-auto">
        <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="font-display text-2xl font-bold mb-8">{{ isset($product) ? 'EDIT' : 'TAMBAH' }} PRODUK</h2>

            <form action="{{ isset($product) ? route('admin.product.update', $product->id) : route('admin.product.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nama Produk</label>
                        <input type="text" name="name" value="{{ $product->name ?? '' }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ $product->price ?? '' }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Kategori</label>
                        <input type="text" name="category" value="{{ $product->category ?? '' }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Warna Botol (Theme)</label>
                        <select name="theme" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition bg-white">
                            <option value="teal" {{ (isset($product) && $product->theme == 'teal') ? 'selected' : '' }}>Teal (Hijau Gelap)</option>
                            <option value="amber" {{ (isset($product) && $product->theme == 'amber') ? 'selected' : '' }}>Amber (Cokelat)</option>
                            <option value="obsidian" {{ (isset($product) && $product->theme == 'obsidian') ? 'selected' : '' }}>Obsidian (Hitam)</option>
                            <option value="emerald" {{ (isset($product) && $product->theme == 'emerald') ? 'selected' : '' }}>Emerald (Hijau Zamrud)</option>
                            <option value="bronze" {{ (isset($product) && $product->theme == 'bronze') ? 'selected' : '' }}>Bronze (Perunggu)</option>
                            <option value="burgundy" {{ (isset($product) && $product->theme == 'burgundy') ? 'selected' : '' }}>Burgundy (Merah Anggur)</option>
                            <option value="rosewood" {{ (isset($product) && $product->theme == 'rosewood') ? 'selected' : '' }}>Rosewood (Merah Kayu)</option>
                            <option value="chestnut" {{ (isset($product) && $product->theme == 'chestnut') ? 'selected' : '' }}>Chestnut (Cokelat Gelap)</option>
                            <option value="sapphire" {{ (isset($product) && $product->theme == 'sapphire') ? 'selected' : '' }}>Sapphire (Biru)</option>
                            <option value="charcoal" {{ (isset($product) && $product->theme == 'charcoal') ? 'selected' : '' }}>Charcoal (Abu Gelap)</option>
                            <option value="plum" {{ (isset($product) && $product->theme == 'plum') ? 'selected' : '' }}>Plum (Ungu)</option>
                            <option value="caramel" {{ (isset($product) && $product->theme == 'caramel') ? 'selected' : '' }}>Caramel (Karamel)</option>
                            <option value="forest" {{ (isset($product) && $product->theme == 'forest') ? 'selected' : '' }}>Forest (Hijau Hutan)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nomor (001)</label>
                        <input type="text" name="number" value="{{ $product->number ?? '' }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Stok</label>
                        <input type="number" name="stock" value="{{ $product->stock ?? '' }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Gender</label>
                        <select name="gender" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition bg-white">
                            <option value="men" {{ (isset($product) && $product->gender == 'men') ? 'selected' : '' }}>Men</option>
                            <option value="women" {{ (isset($product) && $product->gender == 'women') ? 'selected' : '' }}>Women</option>
                            <option value="unisex" {{ (isset($product) && $product->gender == 'unisex') ? 'selected' : '' }}>Unisex</option>
                        </select>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Deskripsi</label>
                    <textarea name="description" rows="3" required class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:border-black transition">{{ $product->description ?? '' }}</textarea>
                </div>

                <div class="flex space-x-4">
                    <button type="submit" class="flex-1 bg-black text-white py-3 text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-gray-800 transition">Simpan</button>
                    <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center border border-gray-300 text-gray-700 py-3 text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-gray-100 transition">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
