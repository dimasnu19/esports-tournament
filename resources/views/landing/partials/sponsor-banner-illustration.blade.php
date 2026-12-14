@switch($type)
    @case('dana')
        {{-- Ilustrasi Sponsor 1: Dompet Digital DANA & Piala Turnamen MLBB --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="100%" height="100%" fill="none" aria-hidden="true">
            <!-- Kartu Dompet Digital -->
            <rect x="8" y="22" width="44" height="32" rx="7" fill="#0F172A" stroke="#7DD3FC" stroke-width="2.2"/>
            <rect x="8" y="30" width="44" height="8" fill="#0284C7"/>
            <rect x="35" y="42" width="12" height="7" rx="2.5" fill="#38BDF8"/>
            <circle cx="17" cy="45.5" r="3" fill="#FBBF24"/>
            <!-- Aksen Piala / Perisai Turnamen MLBB -->
            <path d="M56 14L70 19.5V31C70 40.5 64 47.5 56 51.5C48 47.5 42 40.5 42 31V19.5L56 14Z"
                fill="#1E3A8A" stroke="#FBBF24" stroke-width="2.2" stroke-linejoin="round"/>
            <path d="M56 22L58.8 27.6L65 28.5L60.5 32.8L61.6 39L56 36.1L50.4 39L51.5 32.8L47 28.5L53.2 27.6L56 22Z"
                fill="#FBBF24"/>
            <!-- Koin Pembayaran Instan -->
            <circle cx="22" cy="14" r="6" fill="#FBBF24" stroke="#FEF3C7" stroke-width="1.6"/>
            <path d="M22 11V17M19.5 14H24.5" stroke="#0F172A" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
    @break

    @case('codashop')
        {{-- Ilustrasi Sponsor 2: Diamond MLBB & Kilat Top-Up Instan --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="100%" height="100%" fill="none" aria-hidden="true">
            <!-- Diamond Utama MLBB -->
            <path d="M26 18H54L66 33L40 64L14 33L26 18Z" fill="#0EA5E9" stroke="#E0F2FE" stroke-width="2.2" stroke-linejoin="round"/>
            <path d="M14 33H66" stroke="#BAE6FD" stroke-width="1.8"/>
            <path d="M26 18L31 33L40 64L49 33L54 18" stroke="#E0F2FE" stroke-width="1.8" stroke-linejoin="round"/>
            <path d="M31 33L40 18L49 33" fill="#38BDF8" opacity="0.75"/>
            <!-- Ikon Kilat Top-Up Cepat -->
            <path d="M58 10L48 25H56L52 38L66 21H57L58 10Z" fill="#FBBF24" stroke="#FEF9C3" stroke-width="1.6" stroke-linejoin="round"/>
            <!-- Kilau Bintang Promo -->
            <path d="M16 14L18 19L23 21L18 23L16 28L14 23L9 21L14 19L16 14Z" fill="#FDE047"/>
            <circle cx="64" cy="54" r="4" fill="#A5B4FC"/>
        </svg>
    @break

    @default
        {{-- Ilustrasi Sponsor 3: Headset Pro & Controller Gaming Partner --}}
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="100%" height="100%" fill="none" aria-hidden="true">
            <!-- Headset Pro Gaming -->
            <path d="M18 40V32C18 19.8 27.8 10 40 10C52.2 10 62 19.8 62 32V40"
                stroke="#F8FAFC" stroke-width="4" stroke-linecap="round"/>
            <rect x="12" y="35" width="10" height="19" rx="5" fill="#F43F5E" stroke="#FFE4E6" stroke-width="1.8"/>
            <rect x="58" y="35" width="10" height="19" rx="5" fill="#F43F5E" stroke="#FFE4E6" stroke-width="1.8"/>
            <path d="M22 50C26 57 32 59 38 59" stroke="#FBBF24" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="40" cy="59" r="3" fill="#FBBF24"/>
            <!-- Controller / Gear Esport Tengah -->
            <rect x="27" y="35" width="26" height="16" rx="8" fill="#0F172A" stroke="#CBD5E1" stroke-width="1.8"/>
            <path d="M34 40V46M31 43H37" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
            <circle cx="45" cy="41.5" r="1.7" fill="#FBBF24"/>
            <circle cx="48.5" cy="44.5" r="1.7" fill="#FB7185"/>
            <!-- Sinyal Low Ping Anti-Lag -->
            <path d="M33 24C37 21 43 21 47 24" stroke="#FBBF24" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M36 28C38.5 26 41.5 26 44 28" stroke="#34D399" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
@endswitch
