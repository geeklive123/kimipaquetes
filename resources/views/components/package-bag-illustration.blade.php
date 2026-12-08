@props([
    'visualKey' => null,
    'size' => 'md',
])

@php
    $key = is_string($visualKey) ? trim($visualKey) : '';
    $sizeClasses = match ($size) {
        'xs' => 'h-8 w-8',
        'sm' => 'h-12 w-12',
        'lg' => 'h-20 w-20',
        'xl' => 'h-24 w-24',
        default => 'h-16 w-16',
    };
    $uid = 'bag-' . substr(md5($key . '-' . uniqid('', true)), 0, 8);
@endphp

@switch($key)
    @case('small-pink-bag')
        {{-- Bolsa pequeña rosada: plástico con asas superiores y rayas verticales rosadas y blancas --}}
        <svg {{ $attributes->merge(['class' => $sizeClasses]) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <clipPath id="{{ $uid }}-clip">
                    <path d="M36 42C36 42 33 52 32 68C31 85 33 97 38 100C45 103 75 103 82 100C87 97 89 85 88 68C87 52 84 42 84 42L77 42L75 26C75 23 71 22 69 24L67 44C64 46 56 46 53 44L51 24C49 22 45 23 45 26L43 42H36Z" />
                </clipPath>
            </defs>
            <ellipse cx="60" cy="106" rx="26" ry="5" fill="#43216D" fill-opacity="0.12" />
            <g clip-path="url(#{{ $uid }}-clip)">
                <rect x="28" y="20" width="64" height="86" fill="#FFF7FB" />
                <rect x="31" y="20" width="7" height="86" fill="#E36BAE" />
                <rect x="44" y="20" width="7" height="86" fill="#E36BAE" />
                <rect x="57" y="20" width="7" height="86" fill="#E36BAE" />
                <rect x="70" y="20" width="7" height="86" fill="#E36BAE" />
                <rect x="83" y="20" width="7" height="86" fill="#E36BAE" />
                <path d="M32 68C44 74 76 74 88 68V104H32V68Z" fill="#B83B82" fill-opacity="0.12" />
                <path d="M36 48C46 52 54 51 60 49" stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.65" stroke-linecap="round" />
            </g>
            <path d="M36 42C36 42 33 52 32 68C31 85 33 97 38 100C45 103 75 103 82 100C87 97 89 85 88 68C87 52 84 42 84 42L77 42L75 26C75 23 71 22 69 24L67 44C64 46 56 46 53 44L51 24C49 22 45 23 45 26L43 42H36Z" stroke="#B83B82" stroke-width="2.2" stroke-linejoin="round" />
            <path d="M46 56C47 72 47 86 45 96" stroke="#FFFFFF" stroke-width="1.6" stroke-opacity="0.55" stroke-linecap="round" />
            <path d="M74 56C73 72 73 86 75 96" stroke="#9D2E76" stroke-width="1.4" stroke-opacity="0.22" stroke-linecap="round" />
        </svg>
        @break

    @case('kraft-bag')
        {{-- Bolsa kraft: papel marrón claro con pliegues de papel y asas retorcidas --}}
        <svg {{ $attributes->merge(['class' => $sizeClasses]) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="60" cy="107" rx="32" ry="5.5" fill="#43216D" fill-opacity="0.12" />
            {{-- Asas de papel kraft --}}
            <path d="M46 37V26C46 19.5 51.5 15 60 15C68.5 15 74 19.5 74 26V37" stroke="#9E6E42" stroke-width="3.2" stroke-linecap="round" />
            <path d="M49 37V27C49 22 53.5 18.5 60 18.5C66.5 18.5 71 22 71 27V37" stroke="#C99A6B" stroke-width="1.4" stroke-linecap="round" />
            {{-- Cuerpo principal de papel --}}
            <path d="M31 35H89L93 100C93.2 102.2 91.5 104 89.3 104H30.7C28.5 104 26.8 102.2 27 100L31 35Z" fill="#D2A273" stroke="#8C5D34" stroke-width="2.2" stroke-linejoin="round" />
            {{-- Fuelle lateral derecho (profundidad) --}}
            <path d="M82 35H89L93 100C93.2 102.2 91.5 104 89.3 104H81L82 35Z" fill="#B78353" />
            {{-- Doblez superior y pliegues de papel --}}
            <path d="M31 35H89L87.5 43H32.5L31 35Z" fill="#DFB68A" stroke="#8C5D34" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M81 35L85 69L81 104" stroke="#8C5D34" stroke-width="1.5" stroke-opacity="0.55" stroke-linejoin="round" />
            <path d="M37 47L34 99" stroke="#F4D7B5" stroke-width="1.8" stroke-opacity="0.55" stroke-linecap="round" />
            <path d="M44 86L75 86" stroke="#9E6E42" stroke-width="1.4" stroke-opacity="0.4" stroke-linecap="round" />
            <path d="M34 103L44 86M79 103L75 86" stroke="#9E6E42" stroke-width="1.4" stroke-opacity="0.35" stroke-linecap="round" />
            {{-- Refuerzo de asas --}}
            <rect x="43" y="34" width="6" height="5" rx="1.5" fill="#9E6E42" />
            <rect x="71" y="34" width="6" height="5" rx="1.5" fill="#9E6E42" />
        </svg>
        @break

    @case('medium-black-bag')
        {{-- Bolsa negra mediana: plástico negro con proporciones medianas --}}
        <svg {{ $attributes->merge(['class' => $sizeClasses]) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="60" cy="107" rx="30" ry="5.5" fill="#43216D" fill-opacity="0.14" />
            <path d="M31 38C31 38 27 52 26 70C25 88 28 100 35 103C44 106 76 106 85 103C92 100 95 88 94 70C93 52 89 38 89 38L81 38L79 20C79 17 74 16 72 18L69 40C65 43 55 43 51 40L48 18C46 16 41 17 41 20L39 38H31Z" fill="#232328" stroke="#111114" stroke-width="2.2" stroke-linejoin="round" />
            {{-- Brillos suaves de plástico --}}
            <path d="M36 48C33 62 33 80 37 94" stroke="#52525C" stroke-width="3" stroke-linecap="round" />
            <path d="M44 50C42 64 43 79 45 92" stroke="#3E3E47" stroke-width="2" stroke-linecap="round" />
            <path d="M84 48C87 63 87 80 83 94" stroke="#141418" stroke-width="3" stroke-linecap="round" />
            <path d="M49 45C56 49 64 49 71 45" stroke="#4B4B55" stroke-width="1.8" stroke-linecap="round" />
            <path d="M37 86C50 92 70 92 83 86" stroke="#3A3A43" stroke-width="1.8" stroke-linecap="round" />
        </svg>
        @break

    @case('large-green-bag')
        {{-- Bolsa grande verde: plástico con rayas verticales verdes y blancas y proporciones grandes --}}
        <svg {{ $attributes->merge(['class' => $sizeClasses]) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <clipPath id="{{ $uid }}-clip">
                    <path d="M23 34C23 34 18 50 17 71C16 91 20 103 28 106C39 109 81 109 92 106C100 103 104 91 103 71C102 50 97 34 97 34L88 34L85 15C85 12 79 11 77 13L73 37C67 41 53 41 47 37L43 13C41 11 35 12 35 15L32 34H23Z" />
                </clipPath>
            </defs>
            <ellipse cx="60" cy="110" rx="38" ry="5.5" fill="#43216D" fill-opacity="0.13" />
            <g clip-path="url(#{{ $uid }}-clip)">
                <rect x="14" y="10" width="92" height="102" fill="#F4FBF6" />
                <rect x="17" y="10" width="9" height="102" fill="#238548" />
                <rect x="34" y="10" width="9" height="102" fill="#238548" />
                <rect x="51" y="10" width="9" height="102" fill="#238548" />
                <rect x="68" y="10" width="9" height="102" fill="#238548" />
                <rect x="85" y="10" width="9" height="102" fill="#238548" />
                <rect x="100" y="10" width="8" height="102" fill="#238548" />
                <path d="M17 74C36 82 84 82 103 74V110H17V74Z" fill="#166534" fill-opacity="0.14" />
            </g>
            <path d="M23 34C23 34 18 50 17 71C16 91 20 103 28 106C39 109 81 109 92 106C100 103 104 91 103 71C102 50 97 34 97 34L88 34L85 15C85 12 79 11 77 13L73 37C67 41 53 41 47 37L43 13C41 11 35 12 35 15L32 34H23Z" stroke="#166534" stroke-width="2.2" stroke-linejoin="round" />
            <path d="M30 47C29 66 29 85 32 98" stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.6" stroke-linecap="round" />
            <path d="M90 47C91 66 91 85 88 98" stroke="#14532D" stroke-width="1.6" stroke-opacity="0.24" stroke-linecap="round" />
        </svg>
        @break

    @case('extra-large-black-bag')
        {{-- Bolsa negra extra grande: plástico negro con mayor volumen visual --}}
        <svg {{ $attributes->merge(['class' => $sizeClasses]) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="60" cy="112" rx="44" ry="5.5" fill="#43216D" fill-opacity="0.16" />
            <path d="M16 30C16 30 10 49 9 73C8 95 13 106 23 109C36 112 84 112 97 109C107 106 112 95 111 73C110 49 104 30 104 30L94 30L90 11C90 8 84 7 81 9L76 34C69 38 51 38 44 34L39 9C36 7 30 8 30 11L26 30H16Z" fill="#18181C" stroke="#09090B" stroke-width="2.2" stroke-linejoin="round" />
            {{-- Pliegues y brillo de gran volumen --}}
            <path d="M22 43C18 61 18 82 23 99" stroke="#484852" stroke-width="3.4" stroke-linecap="round" />
            <path d="M34 45C31 64 32 82 35 98" stroke="#32323A" stroke-width="2.2" stroke-linecap="round" />
            <path d="M86 45C89 64 88 82 85 98" stroke="#2B2B33" stroke-width="2.2" stroke-linecap="round" />
            <path d="M98 43C102 61 102 82 97 99" stroke="#0D0D10" stroke-width="3.2" stroke-linecap="round" />
            <path d="M43 40C53 45 67 45 77 40" stroke="#4A4A55" stroke-width="2" stroke-linecap="round" />
            <path d="M26 91C44 98 76 98 94 91" stroke="#35353F" stroke-width="2" stroke-linecap="round" />
            {{-- Insignia discreta XL de escala visual --}}
            <rect x="47" y="64" width="26" height="16" rx="8" fill="#FFFFFF" fill-opacity="0.12" stroke="#FFFFFF" stroke-opacity="0.28" stroke-width="1.2" />
            <text x="60" y="75.5" text-anchor="middle" fill="#F4F4F5" font-family="ui-sans-serif, system-ui, sans-serif" font-size="9.5" font-weight="800" letter-spacing="0.06em">XL</text>
        </svg>
        @break

    @default
        {{-- Ilustración genérica de bolsa para categorías personalizadas o sin clave visual --}}
        <svg {{ $attributes->merge(['class' => $sizeClasses]) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="60" cy="107" rx="30" ry="5.5" fill="#43216D" fill-opacity="0.12" />
            <path d="M45 38V26C45 19.5 51 15 60 15C69 15 75 19.5 75 26V38" stroke="#43216D" stroke-width="3.2" stroke-linecap="round" />
            <path d="M31 36H89L93 99C93.2 101.8 91 104 88.2 104H31.8C29 104 26.8 101.8 27 99L31 36Z" fill="#EDE4F7" stroke="#6B3A94" stroke-width="2.2" stroke-linejoin="round" />
            <path d="M31 36H89L87.5 45H32.5L31 36Z" fill="#D875AD" fill-opacity="0.32" />
            <path d="M38 52L35 96" stroke="#FFFFFF" stroke-width="2.2" stroke-opacity="0.7" stroke-linecap="round" />
            <circle cx="60" cy="72" r="11" fill="#43216D" fill-opacity="0.12" />
            <path d="M55 72L58.5 75.5L65.5 68.5" stroke="#43216D" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
@endswitch
