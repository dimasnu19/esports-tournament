@php
    $iconSize = (int) ($size ?? 56);
    $iconClass = trim(($class ?? 'icon') . ' rounded-circle');
    $roleImages = [
        'roamer' => ['file' => 'assets/landing/img/roles/roam.jpg', 'alt' => 'Roamer'],
        'mid-laner' => ['file' => 'assets/landing/img/roles/mid.jpg', 'alt' => 'Mid Laner'],
        'gold-laner' => ['file' => 'assets/landing/img/roles/gold.jpg', 'alt' => 'Gold Laner'],
        'exp-laner' => ['file' => 'assets/landing/img/roles/exp.jpg', 'alt' => 'EXP Laner'],
        'jungler' => ['file' => 'assets/landing/img/roles/jungler.jpg', 'alt' => 'Jungler'],
        'all-flex' => ['file' => 'assets/landing/img/roles/flex.jpeg', 'alt' => 'All Role / Flex'],
    ];
    $selected = $roleImages[$role] ?? $roleImages['all-flex'];
@endphp

<img src="{{ asset($selected['file']) }}"
    width="{{ $iconSize }}"
    height="{{ $iconSize }}"
    alt="{{ $selected['alt'] }}"
    class="{{ $iconClass }}"
    style="width: {{ $iconSize }}px; height: {{ $iconSize }}px; object-fit: cover; object-position: center; display: block;">
