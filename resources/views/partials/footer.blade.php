<footer class="bg-stone-900 text-white border-t border-white/10 py-16 px-6 lg:px-12">
    <div class="max-w-[1800px] mx-auto grid grid-cols-1 md:grid-cols-4 gap-10">
        <div>
            <h4 class="font-display font-bold text-xl tracking-widest mb-4">BARE BARTH©</h4>
            <p class="text-xs text-stone-400 leading-relaxed font-light">
                High-end botanical fragrance house crafting slow-distilled mineral scents for contemporary living.
            </p>
        </div>
        <div>
            <h5 class="font-display text-xs tracking-widest uppercase text-stone-400 mb-4 font-bold">Navigation</h5>
            <ul class="space-y-2 text-xs font-light text-stone-300 tracking-wider">
                <li><a href="{{ route('essences') }}" class="hover:text-white transition">Essences Collection</a></li>
                <li><a href="{{ route('ritual') }}" class="hover:text-white transition">The Daily Ritual</a></li>
                <li><a href="{{ route('origin') }}" class="hover:text-white transition">Botanical Origins</a></li>
                <li><a href="{{ route('journal') }}" class="hover:text-white transition">Journal & Press</a></li>
            </ul>
        </div>
        <div>
            <h5 class="font-display text-xs tracking-widest uppercase text-stone-400 mb-4 font-bold">Client Care</h5>
            <ul class="space-y-2 text-xs font-light text-stone-300 tracking-wider">
                <li><a href="#" class="hover:text-white transition">Shipping & Returns</a></li>
                <li><a href="#" class="hover:text-white transition">Sample Sets</a></li>
                <li><a href="#" class="hover:text-white transition">Contact Atelier</a></li>
                <li><a href="#" class="hover:text-white transition">Stockists</a></li>
            </ul>
        </div>
        <div>
            <h5 class="font-display text-xs tracking-widest uppercase text-stone-400 mb-4 font-bold">Newsletter</h5>
            <p class="text-xs text-stone-400 mb-4">Receive private invitations to limited batch releases.</p>
            <form onsubmit="event.preventDefault(); alert('Thank you for joining BARE BARTH.');" class="flex border-b border-white/40 pb-1">
                <input type="email" placeholder="ENTER YOUR EMAIL" class="bg-transparent text-xs text-white placeholder:text-stone-500 focus:outline-none w-full tracking-widest uppercase">
                <button type="submit" class="text-xs uppercase font-bold tracking-widest hover:text-stone-400">Join</button>
            </form>
        </div>
    </div>
    <div class="max-w-[1800px] mx-auto border-t border-white/10 mt-12 pt-8 flex flex-col sm:flex-row justify-between text-[10px] text-stone-500 tracking-widest uppercase">
        <p>© 2026 BARE BARTH INC. ALL RIGHTS RESERVED.</p>
        <p>DESIGNED FOR UAS E-COMMERCE LARAVEL PROJECT</p>
    </div>
</footer>
