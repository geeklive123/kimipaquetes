<svg {{ $attributes->merge(['viewBox' => '0 0 120 96', 'fill' => 'none', 'xmlns' => 'http://www.w3.org/2000/svg', 'aria-hidden' => 'true']) }}>
    <defs>
        <linearGradient id="kimyBoxTop" x1="18" y1="12" x2="98" y2="38" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#F7CF9B" />
            <stop offset="100%" stop-color="#E6A965" />
        </linearGradient>
        <linearGradient id="kimyBoxLeft" x1="16" y1="30" x2="62" y2="86" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#E8AD6C" />
            <stop offset="100%" stop-color="#CC8642" />
        </linearGradient>
        <linearGradient id="kimyBoxRight" x1="62" y1="36" x2="104" y2="84" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#CA8340" />
            <stop offset="100%" stop-color="#A66227" />
        </linearGradient>
    </defs>

    <!-- Soft ground shadow -->
    <ellipse cx="62" cy="84" rx="44" ry="8" fill="#241B30" fill-opacity="0.22" />

    <!-- Top face -->
    <polygon points="16,28 56,12 104,24 66,42" fill="url(#kimyBoxTop)" />

    <!-- Left face -->
    <polygon points="16,28 66,42 66,84 16,68" fill="url(#kimyBoxLeft)" />

    <!-- Right face -->
    <polygon points="66,42 104,24 104,66 66,84" fill="url(#kimyBoxRight)" />

    <!-- Center packing tape on top & left front flap -->
    <polygon points="34,20.8 46,16 86,26.8 74,32.2" fill="#D58E49" fill-opacity="0.72" />
    <polygon points="36,33.6 48,37 48,54 36,50.5" fill="#C47B36" fill-opacity="0.85" />

    <!-- Crisp edge highlight -->
    <polyline points="16,28 66,42 104,24" stroke="#FDE4BE" stroke-width="1.25" stroke-opacity="0.7" fill="none" />
    <line x1="66" y1="42" x2="66" y2="84" stroke="#9B5920" stroke-width="1" stroke-opacity="0.55" />

    <!-- Shipping barcode label on front-left corner -->
    <g transform="matrix(0.95, 0.27, 0, 1, 43, 60)">
        <rect x="0" y="0" width="17" height="12" rx="1.5" fill="#FFFFFF" fill-opacity="0.92" />
        <rect x="2.2" y="2.2" width="1.4" height="7.6" fill="#3B2A4A" />
        <rect x="4.4" y="2.2" width="0.9" height="7.6" fill="#3B2A4A" />
        <rect x="6.2" y="2.2" width="1.8" height="7.6" fill="#3B2A4A" />
        <rect x="9.0" y="2.2" width="0.9" height="7.6" fill="#3B2A4A" />
        <rect x="10.8" y="2.2" width="1.6" height="7.6" fill="#3B2A4A" />
        <rect x="13.4" y="2.2" width="1.2" height="7.6" fill="#3B2A4A" />
    </g>
</svg>
