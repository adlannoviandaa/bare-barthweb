// ==========================================
// SCRIPT.JS — BARE BARTH (FINAL V13)
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // 0. FUNGSI NOTIFIKASI TOAST
    // ==========================================
    function showToast(message, type = 'success') {
        const existingToast = document.getElementById('toast-notification');
        if (existingToast) existingToast.remove();

        const toast = document.createElement('div');
        toast.id = 'toast-notification';

        let icon = 'fa-check-circle';
        if (type === 'error') icon = 'fa-circle-exclamation';

        toast.innerHTML = `
            <i class="fa-solid ${icon}"></i>
            <span>${message}</span>
        `;

        document.body.appendChild(toast);

        setTimeout(() => { toast.classList.add('show'); }, 50);

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    }

    // ==========================================
    // 1. LOGIKA KERANJANG BELANJA (CART)
    // ==========================================
    let cart = [];

    function addToCart(title, price, stock) {
        const existing = cart.find(item => item.title === title);
        if (existing) {
            if (existing.qty < stock) { existing.qty += 1; }
            else { showToast('Stok tidak mencukupi!', 'error'); return; }
        } else {
            cart.push({ title, price, qty: 1, stock });
        }
        updateCartUI();
        toggleCart(true);
    }

    function updateCartUI() {
        const countEl = document.getElementById('cart-count');
        const itemsEl = document.getElementById('cart-items');
        const totalEl = document.getElementById('cart-total');
        const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });

        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

        if (countEl) countEl.innerText = totalQty;
        if (totalEl) totalEl.innerText = formatter.format(totalPrice);
        if (!itemsEl) return;

        if (cart.length === 0) {
            itemsEl.innerHTML = '<p class="text-xs text-black/50 tracking-wider uppercase text-center py-8">Your shopping bag is empty.</p>';
            return;
        }

        itemsEl.innerHTML = cart.map((item, index) => `
            <div class="flex justify-between items-center bg-[#C5C9BE]/50 p-3 rounded mb-2">
                <div>
                    <h4 class="text-xs font-bold tracking-wider" style="font-family: Syne;">${item.title}</h4>
                    <p class="text-[10px] text-black/60">${formatter.format(item.price)} x ${item.qty}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="changeQty(${index}, -1)" class="w-5 h-5 bg-black/10 text-xs font-bold rounded flex items-center justify-center hover:bg-black/20">-</button>
                    <span class="text-xs font-bold">${item.qty}</span>
                    <button onclick="changeQty(${index}, 1)" class="w-5 h-5 bg-black/10 text-xs font-bold rounded flex items-center justify-center hover:bg-black/20">+</button>
                    <button onclick="removeItem(${index})" class="text-red-500 hover:text-red-700 ml-1"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        `).join('');
    }

    function changeQty(index, delta) {
        if (delta > 0 && cart[index].qty >= cart[index].stock) return showToast('Stok tidak mencukupi!', 'error');
        cart[index].qty += delta;
        if (cart[index].qty <= 0) cart.splice(index, 1);
        updateCartUI();
    }

    function removeItem(index) { cart.splice(index, 1); updateCartUI(); }

    function toggleCart(forceOpen = false) {
        const drawer = document.getElementById('cart-drawer');
        const panel = document.getElementById('cart-panel');
        const backdrop = document.getElementById('cart-backdrop');
        if (!drawer || !panel || !backdrop) return;

        const isOpen = !panel.classList.contains('translate-x-full');
        if (forceOpen || !isOpen) {
            drawer.classList.remove('pointer-events-none');
            panel.classList.remove('translate-x-full');
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
        } else {
            panel.classList.add('translate-x-full');
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0');
            setTimeout(() => { drawer.classList.add('pointer-events-none'); }, 300);
        }
    }

    function checkout() {
        if (cart.length === 0) return showToast('Your bag is empty!', 'error');
        const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        sessionStorage.setItem('cart_total', total);
        window.location.href = "/checkout";
    }

    // ==========================================
    // 2. QUICK VIEW
    // ==========================================
    function openModal(cardEl, title, price, desc, theme, num, stock) {
        const modalTitle = document.getElementById('modal-title');
        if (!modalTitle) return;
        document.getElementById('modal-title').innerText = title;
        document.getElementById('modal-desc').innerText = desc;
        document.getElementById('modal-num').innerText = num;
        document.getElementById('modal-stock').innerText = 'Stok Tersedia: ' + stock;
        const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 });
        document.getElementById('modal-price').innerText = formatter.format(price);
        const modalBtn = document.getElementById('modal-add-btn');
        modalBtn.onclick = function () { addToCart(title, price, stock); closeModal(); };
        if (stock <= 0) {
            modalBtn.disabled = true;
            modalBtn.innerText = 'Out of Stock';
            modalBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
        } else {
            modalBtn.disabled = false;
            modalBtn.innerText = 'Add to Shopping Bag';
            modalBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
        }
        const container = document.getElementById('modal-bottle-container');
        if (container && cardEl) {
            const originalSvg = cardEl.querySelector('.glass-bottle');
            if (originalSvg) {
                container.innerHTML = '';
                const clone = originalSvg.cloneNode(true);
                clone.classList.remove('w-48', 'h-64');
                clone.classList.add('w-40', 'h-56', 'modal-bottle');
                container.appendChild(clone);
            }
        }
        const modal = document.getElementById('product-modal');
        if (modal) { modal.classList.remove('hidden'); modal.classList.remove('modal-hidden'); modal.classList.add('flex'); }
    }

    function closeModal() {
        const modal = document.getElementById('product-modal');
        if (modal) {
            modal.classList.add('modal-hidden');
            setTimeout(() => { modal.classList.remove('flex'); modal.classList.add('hidden'); }, 300);
        }
    }

    // ==========================================
    // 3. RATING BINTANG (HALAMAN DETAIL)
    // ==========================================
    const detailStars = document.querySelectorAll('#star-rating i');
    const ratingInput = document.getElementById('rating-value');

    if (detailStars.length > 0 && ratingInput) {
        detailStars.forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                ratingInput.value = value;

                detailStars.forEach(s => {
                    s.classList.remove('fa-solid', 'active');
                    s.classList.add('fa-regular', 'text-gray-300');
                });

                for (let i = 0; i < value; i++) {
                    detailStars[i].classList.remove('fa-regular', 'text-gray-300');
                    detailStars[i].classList.add('fa-solid', 'active');
                }
            });
        });
    }

    // ==========================================
    // 4. AJAX KIRIM ULASAN & UPLOAD FOTO
    // ==========================================
    const detailReviewForm = document.querySelector('form[action*="/review/"]');
    if (detailReviewForm) {
        detailReviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerText;
            const ratingInput = form.querySelector('input[name="rating"]');

            if (!ratingInput || !ratingInput.value) {
                showToast('Silakan pilih rating bintang terlebih dahulu!', 'error');
                return;
            }

            submitBtn.innerText = 'Mengirim...';
            submitBtn.disabled = true;
            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let imageHtml = '';
                    if (data.review.image) {
                        imageHtml = `
                            <div class="mt-4">
                                <img src="${data.review.image}" alt="Review Image" class="w-32 h-32 object-cover rounded-lg border border-gray-200 shadow-sm cursor-pointer hover:scale-105 transition">
                            </div>
                        `;
                    }
                    const newReviewHtml = `
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-black/5 review-item" data-aos="fade-up">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500">
                                        ${data.review.name.charAt(0)}
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm">${data.review.name} (Anda)</p>
                                        <p class="text-[10px] text-gray-400">${data.review.date}</p>
                                    </div>
                                </div>
                                <div class="text-yellow-500">
                                    ${'★'.repeat(data.review.rating)}${'☆'.repeat(5 - data.review.rating)}
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed mt-4">${data.review.comment || 'Tidak ada komentar.'}</p>
                            ${imageHtml}
                        </div>
                    `;
                    const reviewList = document.querySelector('.space-y-6');
                    if (reviewList) reviewList.insertAdjacentHTML('afterbegin', newReviewHtml);

                    form.reset();
                    submitBtn.innerText = originalText;
                    submitBtn.disabled = false;

                    const stars = document.querySelectorAll('#star-rating i');
                    stars.forEach((s, index) => {
                        if (index < 5) {
                            s.classList.remove('fa-regular', 'text-gray-300');
                            s.classList.add('fa-solid', 'active');
                        }
                    });
                    if (document.getElementById('rating-value')) {
                        document.getElementById('rating-value').value = 5;
                    }
                    showToast('Ulasan berhasil dikirim!');
                }
            })
            .catch(error => {
                console.error(error);
                showToast('Gagal mengirim ulasan. Pastikan Anda sudah login.', 'error');
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
            });
        });
    }

    // ==========================================
    // 5. FUNGSI TOGGLE FAVORIT (WISHLIST)
    // ==========================================
    window.toggleFavorite = async function(productId, btnElement) {
        try {
            // Ambil CSRF Token dari meta tag di head
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (!csrfToken) {
                alert('CSRF Token tidak ditemukan. Pastikan meta tag csrf ada di head.');
                return;
            }

            const response = await fetch("/favorites/toggle", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ product_id: productId })
            });

            if (!response.ok) {
                if(response.status === 401 || response.status === 419) {
                    alert('Sesi login Anda telah habis. Silakan login ulang.');
                    return;
                }
                throw new Error('Network response was not ok');
            }

            const data = await response.json();
            const icon = btnElement.querySelector('i');

            if (data.status === 'added') {
                icon.classList.remove('fa-regular', 'text-gray-400');
                icon.classList.add('fa-solid', 'text-red-500');
                showToast('Ditambahkan ke favorit!');
            } else {
                icon.classList.remove('fa-solid', 'text-red-500');
                icon.classList.add('fa-regular', 'text-gray-400');
                showToast('Dihapus dari favorit.', 'info');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Gagal memproses favorit. Error: ' + error.message);
        }
    };

    // ==========================================
    // 6. ANIMASI TEKS
    // ==========================================
    const titleEl = document.getElementById("typewriter-hero-title");
    if (titleEl) {
        const lines = ["THE", "ESSENCE", "OF", "PRESENCE."];
        lines.forEach((txt) => {
            const div = document.createElement("div");
            div.classList.add("tw-line");
            div.textContent = txt;
            titleEl.appendChild(div);
        });
    }

    const heroTextEl = document.getElementById("typewriter-hero");
    if (heroTextEl) {
        const text = "BRINGING CLARITY AND CONNECTION BACK TO YOUR EVERYDAY RITUAL.";
        let index = 0;
        heroTextEl.innerText = "";
        heroTextEl.classList.add("typing-active");
        function typeHeroText() {
            if (index < text.length) {
                heroTextEl.innerText += text.charAt(index);
                index++;
                setTimeout(typeHeroText, 30);
            } else {
                heroTextEl.classList.remove("typing-active");
            }
        }
        setTimeout(typeHeroText, 3200);
    }

    const ritualTitleElement = document.getElementById("ritual-title");
    if (ritualTitleElement) {
        const text = ritualTitleElement.innerText.trim();
        ritualTitleElement.innerHTML = "";
        text.split("").forEach((char, index) => {
            if (char === " ") {
                ritualTitleElement.innerHTML += "&nbsp;";
            } else {
                const span = document.createElement("span");
                span.innerText = char;
                span.classList.add("wind-letter");
                span.style.animationDelay = `${index * 0.08}s`;
                ritualTitleElement.appendChild(span);
            }
        });
    }

    const originTitleElement = document.getElementById("origin-title");
    if (originTitleElement) {
        const text = originTitleElement.innerText.trim();
        originTitleElement.innerHTML = "";
        text.split("").forEach((char, index) => {
            if (char === " ") {
                originTitleElement.innerHTML += "&nbsp;";
            } else {
                const span = document.createElement("span");
                span.innerText = char;
                span.classList.add("earth-text");
                span.style.animationDelay = `${index * 0.1}s`;
                originTitleElement.appendChild(span);
            }
        });
    }

    const shopTextEl = document.getElementById("typewriter-text");
    if (shopTextEl) {
        const text = "ALL PRODUCTS";
        let index = 0;
        shopTextEl.innerText = "";
        function typeShopText() {
            if (index < text.length) {
                shopTextEl.innerText += text.charAt(index);
                index++;
                setTimeout(typeShopText, 150);
            }
        }
        typeShopText();
    }

    const essencesTitle = document.getElementById("essences-title");
    if (essencesTitle) {
        const text = "ESSENCES";
        essencesTitle.innerHTML = "";
        text.split("").forEach((char, index) => {
            const span = document.createElement("span");
            span.innerText = char;
            span.classList.add("reveal-letter");
            span.style.animationDelay = `${0.5 + (index * 0.15)}s`;
            essencesTitle.appendChild(span);
        });
    }

    const journalTitle = document.getElementById("journal-title");
    if (journalTitle) {
        const text = "JOURNAL";
        journalTitle.innerHTML = "";
        text.split("").forEach((char, index) => {
            const span = document.createElement("span");
            span.innerText = char;
            span.classList.add("reveal-letter");
            span.style.animationDelay = `${0.2 + (index * 0.1)}s`;
            journalTitle.appendChild(span);
        });
    }

    // ==========================================
    // 7. EXPOSE FUNCTIONS
    // ==========================================
    window.addToCart        = addToCart;
    window.updateCartUI     = updateCartUI;
    window.changeQty        = changeQty;
    window.removeItem       = removeItem;
    window.toggleCart       = toggleCart;
    window.checkout         = checkout;
    window.openModal        = openModal;
    window.closeModal       = closeModal;

    console.log("✅ script.js berhasil dimuat & siap.");
});
