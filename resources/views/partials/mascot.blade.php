{{-- Kiko, maskot kera LinguEdu. Gambar asli (SVG), animasinya ada di public/css/mascot.css. --}}
<svg class="kiko {{ $class ?? '' }}" viewBox="0 0 240 240" role="img" aria-label="Kiko, maskot kera LinguEdu" xmlns="http://www.w3.org/2000/svg">
    <ellipse class="kiko__shadow" cx="120" cy="226" rx="56" ry="7" fill="#1e1b4b" opacity=".18" />
    <g class="kiko__all">
        {{-- ekor --}}
        <path class="kiko__tail" d="M162 188c34 6 50-18 38-38-9-15-30-8-25 7" fill="none" stroke="#7c3aed" stroke-width="11" stroke-linecap="round" />
        {{-- kaki --}}
        <ellipse cx="98" cy="217" rx="20" ry="10" fill="#f472b6" />
        <ellipse cx="142" cy="217" rx="20" ry="10" fill="#f472b6" />
        {{-- badan --}}
        <path d="M76 178c0-28 20-46 44-46s44 18 44 46c0 26-18 40-44 40s-44-14-44-40z" fill="#8b5cf6" />
        <ellipse cx="120" cy="184" rx="27" ry="28" fill="#fbcfe8" />
        {{-- tangan kiri --}}
        <path d="M82 160c-16 6-24 20-20 34" fill="none" stroke="#7c3aed" stroke-width="14" stroke-linecap="round" />
        <circle cx="62" cy="196" r="9" fill="#f472b6" />
        {{-- tangan kanan, melambai --}}
        <g class="kiko__wave">
            <path d="M158 160c18-2 28-16 30-32" fill="none" stroke="#7c3aed" stroke-width="14" stroke-linecap="round" />
            <circle cx="189" cy="124" r="10" fill="#f472b6" />
        </g>
        <g class="kiko__head">
            {{-- telinga --}}
            <circle cx="52" cy="88" r="24" fill="#8b5cf6" /><circle cx="52" cy="88" r="13" fill="#f9a8d4" />
            <circle cx="188" cy="88" r="24" fill="#8b5cf6" /><circle cx="188" cy="88" r="13" fill="#f9a8d4" />
            {{-- kepala dan jambul --}}
            <path d="M112 30c-8-14 2-24 12-18-2 4 0 7 5 6 9-1 12 9 3 15z" fill="#ec4899" />
            <path d="M120 26c42 0 70 27 70 63s-30 59-70 59-70-23-70-59 28-63 70-63z" fill="#8b5cf6" />
            {{-- wajah --}}
            <path d="M120 66c10-14 48-14 50 18 1 12-5 18-5 26 0 20-20 32-45 32s-45-12-45-32c0-8-6-14-5-26 2-32 40-32 50-18z" fill="#fbcfe8" />
            <circle cx="84" cy="112" r="9" fill="#f472b6" opacity=".55" />
            <circle cx="156" cy="112" r="9" fill="#f472b6" opacity=".55" />
            {{-- mata --}}
            <g class="kiko__eyes">
                <ellipse cx="97" cy="89" rx="10" ry="13" fill="#2e1065" /><circle cx="101" cy="84" r="4" fill="#fff" />
                <ellipse cx="143" cy="89" rx="10" ry="13" fill="#2e1065" /><circle cx="147" cy="84" r="4" fill="#fff" />
            </g>
            <path d="M114 105q6 5 12 0" fill="none" stroke="#be185d" stroke-width="4" stroke-linecap="round" />
            {{-- mulut: senyum, dan terbuka saat berbicara --}}
            <path class="kiko__smile" d="M102 119q18 17 36 0" fill="none" stroke="#831843" stroke-width="4.5" stroke-linecap="round" />
            <g class="kiko__talk">
                <ellipse cx="120" cy="124" rx="13" ry="10" fill="#831843" />
                <ellipse cx="120" cy="129" rx="7" ry="4" fill="#fb7185" />
            </g>
            @if ($headset ?? false)
                <path d="M46 84c0-44 32-70 74-70s74 26 74 70" fill="none" stroke="#312e81" stroke-width="8" stroke-linecap="round" />
                <rect x="36" y="74" width="22" height="34" rx="11" fill="#4f46e5" />
                <rect x="182" y="74" width="22" height="34" rx="11" fill="#4f46e5" />
                <path d="M47 106c2 24 18 34 38 33" fill="none" stroke="#312e81" stroke-width="5" stroke-linecap="round" />
                <circle cx="88" cy="139" r="6" fill="#ec4899" />
            @endif
        </g>
    </g>
</svg>
