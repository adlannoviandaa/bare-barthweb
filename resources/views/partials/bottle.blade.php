@php
    $t = strtolower($theme ?? 'sage');

    // Palet warna disesuaikan dengan gaya "Frosted Glass"
    $palettes = [
        'sage'     => ['light' => '#DCE3D5', 'mid' => '#A1B39E', 'dark' => '#5C6B5A', 'cap' => '#0A0A0A'],
        'teal'     => ['light' => '#8DB3AB', 'mid' => '#3E6B65', 'dark' => '#183330', 'cap' => '#0A0A0A'],
        'amber'    => ['light' => '#F2C3A7', 'mid' => '#B25E38', 'dark' => '#5A2811', 'cap' => '#0A0A0A'],
        'orange'   => ['light' => '#F2C3A7', 'mid' => '#B25E38', 'dark' => '#5A2811', 'cap' => '#0A0A0A'],
        'obsidian' => ['light' => '#8A8D8D', 'mid' => '#3D4040', 'dark' => '#111212', 'cap' => '#000000'],
        'emerald'  => ['light' => '#8EC7A8', 'mid' => '#2E6948', 'dark' => '#0D261C', 'cap' => '#0A0A0A'],
        'bronze'   => ['light' => '#E6D3B3', 'mid' => '#8C7853', 'dark' => '#3B2C1C', 'cap' => '#0A0A0A'],
        'burgundy' => ['light' => '#E09BA5', 'mid' => '#6C1E2B', 'dark' => '#2E0A12', 'cap' => '#0A0A0A'],
        'rosewood' => ['light' => '#D98A9A', 'mid' => '#65000B', 'dark' => '#350006', 'cap' => '#0A0A0A'],
        'chestnut' => ['light' => '#C8A68F', 'mid' => '#5C4033', 'dark' => '#2E2019', 'cap' => '#0A0A0A'],
        'sapphire' => ['light' => '#8FAEE6', 'mid' => '#154487', 'dark' => '#07285A', 'cap' => '#0A0A0A'],
        'charcoal' => ['light' => '#9CA6B0', 'mid' => '#36454F', 'dark' => '#1A2228', 'cap' => '#000000'],
        'plum'     => ['light' => '#C493C4', 'mid' => '#4B1E4B', 'dark' => '#250F25', 'cap' => '#0A0A0A'],
        'caramel'  => ['light' => '#F2CAA5', 'mid' => '#AF6E4D', 'dark' => '#573724', 'cap' => '#0A0A0A'],
        'forest'   => ['light' => '#94C994', 'mid' => '#228B22', 'dark' => '#104410', 'cap' => '#0A0A0A'],
    ];

    $c = $palettes[$t] ?? $palettes['sage'];
    $uid = 'bot' . substr(md5($t . uniqid()), 0, 8); // Unique ID unik per botol
@endphp

<svg class="glass-bottle w-48 h-64 drop-shadow-2xl" viewBox="0 0 200 320" fill="none" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <!-- 1. Gradasi Badan Botol (Efek Kaca dari kiri terang ke kanan gelap) -->
        <linearGradient id="body-{{ $uid }}" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%"   stop-color="{{ $c['light'] }}" stop-opacity="0.9"/>
            <stop offset="30%"  stop-color="{{ $c['mid'] }}" stop-opacity="0.85"/>
            <stop offset="85%"  stop-color="{{ $c['dark'] }}" stop-opacity="0.95"/>
            <stop offset="100%" stop-color="{{ $c['dark'] }}"/>
        </linearGradient>

        <!-- 2. Highlight Vertikal (Pantulan cahaya studio) -->
        <linearGradient id="highlight-{{ $uid }}" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="10%"  stop-color="#FFFFFF" stop-opacity="0.6"/>
            <stop offset="25%"  stop-color="#FFFFFF" stop-opacity="0.0"/>
            <stop offset="75%"  stop-color="#FFFFFF" stop-opacity="0.0"/>
            <stop offset="90%"  stop-color="#FFFFFF" stop-opacity="0.2"/>
        </linearGradient>

        <!-- 3. Gradasi Tutup Bola (Solid Black Glossy) -->
        <radialGradient id="cap-{{ $uid }}" cx="35%" cy="35%" r="65%">
            <stop offset="0%"   stop-color="#333333"/>
            <stop offset="50%"  stop-color="{{ $c['cap'] }}"/>
            <stop offset="95%"  stop-color="#000000"/>
        </radialGradient>

        <!-- 4. Bayangan Bawah Botol -->
        <radialGradient id="floor-{{ $uid }}" cx="50%" cy="50%" r="50%">
            <stop offset="0%"   stop-color="#000000" stop-opacity="0.5"/>
            <stop offset="100%" stop-color="#000000" stop-opacity="0"/>
        </radialGradient>
    </defs>

    <!-- ===== BAYANGAN LANTAI ===== -->
    <ellipse cx="100" cy="305" rx="75" ry="10" fill="url(#floor-{{ $uid }})"/>

    <!-- ===== BADAN BOTOL (Frosted Glass) ===== -->
    <!-- Bentuk dasar botol (pundak membulat lebar) TANPA TEKS -->
    <path d="M 35 135
             Q 35 100 75 100
             L 125 100
             Q 165 100 165 135
             L 165 290
             Q 165 300 155 300
             L 45 300
             Q 35 300 35 290 Z"
          fill="url(#body-{{ $uid }})"/>

    <!-- Layer Pantulan Cahaya -->
    <path d="M 35 135 Q 35 100 75 100 L 125 100 Q 165 100 165 135 L 165 290 Q 165 300 155 300 L 45 300 Q 35 300 35 290 Z"
          fill="url(#highlight-{{ $uid }})"/>

    <!-- Stroke tipis di pinggir kiri/kanan untuk ketebalan kaca -->
    <path d="M 35 135 Q 35 100 75 100 L 125 100 Q 165 100 165 135 L 165 290 Q 165 300 155 300 L 45 300 Q 35 300 35 290 Z"
          fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="2"/>

    <!-- ===== LEHER BOTOL ===== -->
    <rect x="78" y="75" width="44" height="35" fill="url(#body-{{ $uid }})"/>
    <rect x="78" y="75" width="44" height="35" fill="url(#highlight-{{ $uid }})"/>

    <!-- ===== TUTUP BOTOL (BOLA KACA HITAM PEJAL) ===== -->
    <!-- Leher penopang tutup -->
    <rect x="72" y="65" width="56" height="12" rx="2" fill="{{ $c['cap'] }}"/>
    <rect x="72" y="65" width="56" height="12" rx="2" fill="url(#highlight-{{ $uid }})"/>

    <!-- Bola Utama -->
    <circle cx="100" cy="38" r="32" fill="url(#cap-{{ $uid }})"/>

    <!-- Pantulan cahaya utama (Atas Kiri) -->
    <ellipse cx="80" cy="20" rx="16" ry="8" fill="#FFFFFF" opacity="0.4" transform="rotate(-30 80 20)" filter="blur(1px)"/>
    <ellipse cx="76" cy="16" rx="6" ry="3" fill="#FFFFFF" opacity="0.8" transform="rotate(-30 76 16)"/>

    <!-- Pantulan cahaya sekunder (Bawah Kanan) -->
    <path d="M 110 55 Q 125 60 130 45" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" opacity="0.2" filter="blur(1px)"/>
</svg>
