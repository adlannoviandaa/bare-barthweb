<!-- MODAL KONFIRMASI LOGOUT -->
<div id="logout-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-[#DDE0D8] max-w-sm w-full rounded-xl overflow-hidden shadow-2xl relative border border-black/20 p-8 text-center">
        <i class="fa-solid fa-right-from-bracket text-4xl text-black/40 mb-6"></i>
        <h3 class="font-display text-2xl font-bold mb-2">Konfirmasi Logout</h3>
        <p class="text-sm text-gray-600 mb-8">Apakah Anda yakin ingin keluar dari akun BARE BARTH?</p>
        <div class="flex space-x-3">
            <button onclick="closeLogoutModal()" class="flex-1 border border-black text-black py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-gray-200 transition">Batal</button>
            <button onclick="prosesLogout()" class="flex-1 bg-black text-white py-3 text-[10px] uppercase tracking-widest font-bold hover:bg-red-800 transition">Ya, Logout</button>
        </div>
    </div>
</div>
