<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout | BARE BARTH</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%231A1A1A'/><text x='50' y='50' font-size='60' font-family='Syne, sans-serif' font-weight='800' fill='%23DDE0D8' text-anchor='middle' dominant-baseline='central'>B</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'] } } } }</script>
</head>
<body class="font-sans antialiased bg-[#DDE0D8] text-[#1A1A1A] min-h-screen flex flex-col">

    @include('partials.navbar')

    <main class="flex-1 max-w-5xl mx-auto w-full px-4 md:px-12 py-16">
        <h1 class="text-3xl font-extrabold uppercase mb-8" style="font-family: Syne;">Checkout</h1>

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @csrf
            <input type="hidden" name="product_id" id="form_product_id" value="{{ request('product_id') }}">
            <input type="hidden" name="total" id="input-total" value="0">
            <input type="hidden" name="shipping_cost" id="shipping-cost" value="0">

            <!-- KIRI: Alamat & Pengiriman -->
            <div class="md:col-span-2 space-y-6">
                <!-- FORM ALAMAT -->
                <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-black/5">
                    <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-black" style="font-family: Syne;">Alamat Pengiriman</h2>

                    <div class="mb-4">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Nama Penerima</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black text-sm">
                    </div>

                    <div class="space-y-4 mb-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Alamat Jalan</label>
                            <input type="text" name="street_address" id="street_address" value="{{ Auth::user()->street_address ?? '' }}" placeholder="Contoh: Jl. Ibrahin No. 12" required class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black text-sm">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Kota / Kabupaten</label>
                                <input type="text" name="city" id="city" value="{{ Auth::user()->city ?? '' }}" placeholder="Ketik Kota Anda..." required oninput="updateShippingOptions()" class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Kode Pos</label>
                                <input type="text" name="postal_code" value="{{ Auth::user()->postal_code ?? '' }}" placeholder="Contoh: 4321" required class="w-full border-b border-black/20 bg-transparent py-2 focus:outline-none focus:border-black text-sm">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="address" id="full-address" value="">
                </div>

                <!-- METODE PENGIRIMAN -->
                <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-black/5">
                    <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-black" style="font-family: Syne;">Pilih Ekspedisi</h2>

                    <div id="shipping-warning" class="bg-yellow-50 text-yellow-700 p-3 rounded mb-4 text-xs border border-yellow-200">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i> Silakan isi **Kota/Kabupaten** terlebih dahulu.
                    </div>

                    <div id="shipping-options" class="space-y-3 hidden"></div>
                </div>
            </div>

            <!-- KANAN: Ringkasan Pesanan -->
            <div class="md:col-span-1">
                <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-black/5 sticky top-24">
                    <h2 class="font-bold text-sm uppercase tracking-wider mb-4 border-b pb-2 text-black" style="font-family: Syne;">Ringkasan Pesanan</h2>

                    <div id="checkout-items" class="space-y-4 mb-4 max-h-[300px] overflow-y-auto custom-scrollbar">
                        <p class="text-center text-gray-500 text-sm py-4">Memuat produk...</p>
                    </div>

                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal Produk</span>
                            <span id="subtotal-text">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span id="shipping-text">Rp 0</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg pt-2 border-t border-gray-200 mt-2 text-black">
                            <span>Total</span>
                            <span id="total-text">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" id="submit-btn" class="w-full bg-black text-white py-4 text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-gray-800 transition mt-6 shadow-lg shadow-black/10" disabled>
                        Proses Pembayaran
                    </button>
                </div>
            </div>
        </form>
    </main>

    @include('partials.footer')

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
            let subtotalHarga = 0;
            const container = document.getElementById('checkout-items');

            // 1. Ambil ID Produk dari URL (jika ada)
            const urlParams = new URLSearchParams(window.location.search);
            const productId = urlParams.get('product_id');

            // 2. Ambil data keranjang dari sessionStorage (jika tidak ada ID di URL)
            let cartItems = JSON.parse(sessionStorage.getItem('cart') || '[]');

            // 3. Tentukan strategi render
            if (productId) {
                // Jika ada ID, tembak API untuk mengambil data produk (Anti-Gagal)
                fetch(`/api/products/${productId}`)
                    .then(res => res.json())
                    .then(product => {
                        renderCheckout([{
                            name: product.name,
                            price: product.price,
                            qty: 1
                        }]);
                    })
                    .catch(err => {
                        container.innerHTML = '<p class="text-center text-red-500 text-sm py-4">Gagal memuat produk.</p>';
                    });
            } else if (cartItems.length > 0) {
                // Jika tidak ada ID, pakai data dari keranjang
                renderCheckout(cartItems);
            } else {
                container.innerHTML = '<p class="text-center text-gray-500 text-sm py-4">Keranjang kosong.</p>';
            }

            // Fungsi Render Produk
            function renderCheckout(items) {
                subtotalHarga = 0;
                container.innerHTML = items.map(item => {
                    const subtotal = item.price * item.qty;
                    subtotalHarga += subtotal;
                    return `
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-bold text-sm text-black">${item.name}</p>
                                <p class="text-xs text-gray-500">${item.qty} x ${formatter.format(item.price)}</p>
                            </div>
                            <p class="font-bold text-sm text-black">${formatter.format(subtotal)}</p>
                        </div>
                    `;
                }).join('');
                document.getElementById('subtotal-text').innerText = formatter.format(subtotalHarga);
            }

            // Fungsi Ongkir & Total
            window.updateShippingOptions = function() {
                const cityInput = document.getElementById('city').value.toLowerCase();
                const optionsContainer = document.getElementById('shipping-options');
                const warning = document.getElementById('shipping-warning');
                const submitBtn = document.getElementById('submit-btn');
                const fullAddressInput = document.getElementById('full-address');

                const street = document.getElementById('street_address').value;
                const postal = document.querySelector('input[name="postal_code"]').value;
                fullAddressInput.value = `${street}, ${document.getElementById('city').value} ${postal}`;

                let baseCost = 15000;
                if (cityInput.includes('jakarta')) baseCost = 10000;
                else if (cityInput.includes('bandung')) baseCost = 12000;
                else if (cityInput.includes('surabaya')) baseCost = 18000;
                else if (cityInput.includes('medan') || cityInput.includes('makassar')) baseCost = 25000;
                else if (cityInput.includes('papua') || cityInput.includes('jayapura')) baseCost = 45000;

                if (cityInput.length < 3) {
                    optionsContainer.classList.add('hidden');
                    warning.classList.remove('hidden');
                    submitBtn.disabled = true;
                    document.getElementById('shipping-text').innerText = formatter.format(0);
                    updateTotal(0);
                    return;
                }

                optionsContainer.classList.remove('hidden');
                warning.classList.add('hidden');
                submitBtn.disabled = false;

                const couriers = [
                    { id: 'jne_reg', name: 'JNE REG', estimasi: '2-3 Hari', cost: baseCost },
                    { id: 'jnt_reg', name: 'J&T Express', estimasi: '2-4 Hari', cost: baseCost + 1000 },
                    { id: 'sicepat_reg', name: 'SiCepat REG', estimasi: '2-3 Hari', cost: baseCost + 2000 },
                    { id: 'anteraja', name: 'AnterAja', estimasi: '2-4 Hari', cost: baseCost + 1500 },
                    { id: 'ninja', name: 'Ninja Xpress', estimasi: '3-5 Hari', cost: baseCost + 500 },
                    { id: 'pos_indonesia', name: 'POS Indonesia', estimasi: '3-6 Hari', cost: baseCost + 3000 }
                ];

                optionsContainer.innerHTML = couriers.map((courier, index) => {
                    const isChecked = index === 0 ? 'checked' : '';
                    return `
                        <label class="flex justify-between items-center p-4 border ${isChecked ? 'border-black bg-gray-50' : 'border-gray-200'} rounded-lg cursor-pointer hover:bg-gray-50 transition">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping" value="${courier.name} - ${courier.estimasi}" data-cost="${courier.cost}" ${isChecked} onchange="handleSelectCourier(this, ${courier.cost})" class="accent-black w-4 h-4">
                                <div>
                                    <span class="text-sm font-bold block text-black">${courier.name}</span>
                                    <span class="text-[10px] text-gray-500">${courier.estimasi}</span>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-black">${formatter.format(courier.cost)}</span>
                        </label>
                    `;
                }).join('');

                updateTotal(baseCost);
            };

            window.handleSelectCourier = function(radioElement, cost) {
                const labels = document.querySelectorAll('#shipping-options label');
                labels.forEach(l => {
                    l.classList.remove('border-black', 'bg-gray-50');
                    l.classList.add('border-gray-200');
                });
                const parentLabel = radioElement.closest('label');
                parentLabel.classList.remove('border-gray-200');
                parentLabel.classList.add('border-black', 'bg-gray-50');
                updateTotal(cost);
            };

            window.updateTotal = function(shippingCost) {
                const grandTotal = subtotalHarga + shippingCost;
                document.getElementById('shipping-text').innerText = formatter.format(shippingCost);
                document.getElementById('total-text').innerText = formatter.format(grandTotal);
                document.getElementById('input-total').value = grandTotal;
                document.getElementById('shipping-cost').value = shippingCost;
            };

            // Cek jika kota sudah terisi saat halaman dimuat
            if (document.getElementById('city').value.length >= 3) {
                updateShippingOptions();
            }
        });
    </script>
</body>
</html>
