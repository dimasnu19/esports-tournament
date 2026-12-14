@php
    $iconSize = $size ?? 54;
    $iconClass = $class ?? 'icon';
@endphp

@switch($role)
    @case('roamer')
        {{-- Ikon MLBB Roamer: Perisai Bersayap (Winged Shield Emblem) --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="{{ $iconSize }}" height="{{ $iconSize }}"
            class="{{ $iconClass }}" fill="none" aria-hidden="true">
            <!-- Sayap Pelindung Kiri & Kanan -->
            <path d="M16 20L6 15L9 25L16 27" fill="#F59E0B" opacity="0.9"/>
            <path d="M48 20L58 15L55 25L48 27" fill="#F59E0B" opacity="0.9"/>
            <path d="M15 29L8 27L12 34L17 35" fill="#FBBF24" opacity="0.8"/>
            <path d="M49 29L56 27L52 34L47 35" fill="#FBBF24" opacity="0.8"/>
            <!-- Badan Perisai Utama -->
            <path d="M32 9L50 15.5V30.5C50 42.2 42.2 51.2 32 56C21.8 51.2 14 42.2 14 30.5V15.5L32 9Z"
                fill="#0F172A" stroke="#D97706" stroke-width="2.5" stroke-linejoin="round"/>
            <!-- Bagian Dalam Perisai -->
            <path d="M32 13.5L45.5 18.5V30.2C45.5 39.4 39.6 46.8 32 51V13.5Z" fill="#1E293B"/>
            <!-- Emblem Berlian & Garis Pelindung Tengah -->
            <path d="M32 21L39 29L32 41L25 29L32 21Z" fill="#FBBF24" stroke="#FEF3C7" stroke-width="1.4" stroke-linejoin="round"/>
            <path d="M32 24.5L35.5 29L32 36L28.5 29L32 24.5Z" fill="#0F172A"/>
        </svg>
    @break

    @case('mid-laner')
        {{-- Ikon MLBB Mid Laner: Peta 3 Lane dengan Jalur Diagonal Tengah Menyala --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="{{ $iconSize }}" height="{{ $iconSize }}"
            class="{{ $iconClass }}" fill="none" aria-hidden="true">
            <!-- Bingkai Map Land of Dawn -->
            <rect x="10" y="10" width="44" height="44" rx="8" fill="#0F172A" stroke="#1E293B" stroke-width="2"/>
            <!-- Jalur Sisi Atas-Kiri & Bawah-Kanan (Meredup) -->
            <path d="M18 35V18H35" stroke="#475569" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M29 46H46V29" stroke="#475569" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            <!-- Jalur Mid Lane Diagonal (Aktif / Menyala) -->
            <path d="M17 47L47 17" stroke="#38BDF8" stroke-width="7.5" stroke-linecap="round"/>
            <path d="M17 47L47 17" stroke="#E0F2FE" stroke-width="2.5" stroke-linecap="round"/>
            <!-- Simpul Base Kiri-Bawah & Kanan-Atas -->
            <circle cx="17" cy="47" r="4.5" fill="#0284C7" stroke="#E0F2FE" stroke-width="1.8"/>
            <circle cx="47" cy="17" r="4.5" fill="#0284C7" stroke="#E0F2FE" stroke-width="1.8"/>
            <!-- Inti Kristal Tengah Mid -->
            <path d="M32 25.5L38.5 32L32 38.5L25.5 32L32 25.5Z" fill="#0EA5E9" stroke="#FFFFFF" stroke-width="1.6"/>
        </svg>
    @break

    @case('gold-laner')
        {{-- Ikon MLBB Gold Laner: Peta 3 Lane dengan Jalur Kanan-Bawah (Gold Lane) & Koin Emas --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="{{ $iconSize }}" height="{{ $iconSize }}"
            class="{{ $iconClass }}" fill="none" aria-hidden="true">
            <!-- Bingkai Map Land of Dawn -->
            <rect x="10" y="10" width="44" height="44" rx="8" fill="#0F172A" stroke="#1E293B" stroke-width="2"/>
            <!-- Jalur EXP & Mid (Meredup) -->
            <path d="M18 35V18H35" stroke="#475569" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M19 45L45 19" stroke="#475569" stroke-width="4" stroke-linecap="round"/>
            <!-- Jalur Gold Lane Kanan-Bawah (Aktif / Emas) -->
            <path d="M26 46H46V26" stroke="#F59E0B" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M26 46H46V26" stroke="#FEF08A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            <!-- Koin Gold Lane di Sudut Kanan-Bawah -->
            <circle cx="45" cy="45" r="8" fill="#D97706" stroke="#FEF08A" stroke-width="2"/>
            <path d="M45 40.5L48.5 45L45 49.5L41.5 45L45 40.5Z" fill="#FEF08A"/>
        </svg>
    @break

    @case('exp-laner')
        {{-- Ikon MLBB EXP Laner: Peta 3 Lane dengan Jalur Kiri-Atas (EXP Lane) & Emblem Blade --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="{{ $iconSize }}" height="{{ $iconSize }}"
            class="{{ $iconClass }}" fill="none" aria-hidden="true">
            <!-- Bingkai Map Land of Dawn -->
            <rect x="10" y="10" width="44" height="44" rx="8" fill="#0F172A" stroke="#1E293B" stroke-width="2"/>
            <!-- Jalur Mid & Gold (Meredup) -->
            <path d="M19 45L45 19" stroke="#475569" stroke-width="4" stroke-linecap="round"/>
            <path d="M29 46H46V29" stroke="#475569" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            <!-- Jalur EXP Lane Kiri-Atas (Aktif / Oranye-Merah Fighter) -->
            <path d="M18 38V18H38" stroke="#F97316" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M18 38V18H38" stroke="#FFEDD5" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            <!-- Emblem EXP / Bintang Pertempuran di Sudut Kiri-Atas -->
            <circle cx="19" cy="19" r="8" fill="#EA580C" stroke="#FFEDD5" stroke-width="2"/>
            <path d="M19 14L20.8 17.5L24.2 19L20.8 20.5L19 24L17.2 20.5L13.8 19L17.2 17.5L19 14Z" fill="#FFF7ED"/>
        </svg>
    @break

    @case('jungler')
        {{-- Ikon MLBB Jungler: Bilah Retribution / Cakar Hutan Silang --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="{{ $iconSize }}" height="{{ $iconSize }}"
            class="{{ $iconClass }}" fill="none" aria-hidden="true">
            <!-- Lingkaran Latar Emblem Jungle -->
            <circle cx="32" cy="32" r="24" fill="#0F172A" stroke="#10B981" stroke-width="2.2"/>
            <!-- Bilah Cakar Kiri Melengkung -->
            <path d="M17 44C17 29 24 18 39 13C33 21 31 28 33 36L23 47L17 44Z"
                fill="#10B981" stroke="#A7F3D0" stroke-width="1.5" stroke-linejoin="round"/>
            <!-- Bilah Cakar Kanan Melengkung (Menyilang) -->
            <path d="M47 44C47 29 40 18 25 13C31 21 33 28 31 36L41 47L47 44Z"
                fill="#059669" stroke="#D1FAE5" stroke-width="1.5" stroke-linejoin="round"/>
            <!-- Inti Retribution / Taring Tengah -->
            <path d="M32 25L37.5 34L32 45L26.5 34L32 25Z" fill="#34D399" stroke="#ECFDF5" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M32 47V52" stroke="#A7F3D0" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
    @break

    @default
        {{-- Ikon MLBB All Role / Flex: Bintang Multi-Lane & Panah Fleksibilitas --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="{{ $iconSize }}" height="{{ $iconSize }}"
            class="{{ $iconClass }}" fill="none" aria-hidden="true">
            <!-- Lingkaran Latar Flex -->
            <circle cx="32" cy="32" r="24" fill="#0F172A" stroke="#6366F1" stroke-width="2.2"/>
            <!-- Busur Panah Rotasi Flex Atas & Bawah -->
            <path d="M17 24C20.5 16.8 28.2 13.5 36.2 15.2C39.6 15.9 42.6 17.7 45 20.2"
                stroke="#A5B4FC" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M46 15.5L46.2 21.2L40.5 21" stroke="#A5B4FC" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M47 40C43.5 47.2 35.8 50.5 27.8 48.8C24.4 48.1 21.4 46.3 19 43.8"
                stroke="#FBBF24" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M18 48.5L17.8 42.8L23.5 43" stroke="#FBBF24" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <!-- Bintang 4 Penjuru All-Lane di Tengah -->
            <path d="M32 17.5L36.2 27.8L46.5 32L36.2 36.2L32 46.5L27.8 36.2L17.5 32L27.8 27.8L32 17.5Z"
                fill="#818CF8" stroke="#EEF2FF" stroke-width="1.6" stroke-linejoin="round"/>
            <circle cx="32" cy="32" r="3.6" fill="#FBBF24"/>
        </svg>
@endswitch
