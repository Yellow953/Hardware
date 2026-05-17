<?php

if (! function_exists('svgi')) {
    function svgi(string $name, int $size = 18, float $sw = 1.5): string
    {
        $paths = [
            'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
            'cart'    => '<path d="M3 4h2l2.4 12.2a2 2 0 0 0 2 1.8h8.2a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="9" cy="21" r="1.4"/><circle cx="18" cy="21" r="1.4"/>',
            'heart'   => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
            'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
            'close'   => '<path d="m6 6 12 12"/><path d="m18 6-12 12"/>',
            'plus'    => '<path d="M12 5v14"/><path d="M5 12h14"/>',
            'minus'   => '<path d="M5 12h14"/>',
            'arrow'   => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
            'arrow_se'=> '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
            'check'   => '<path d="m5 12 5 5L20 7"/>',
            'star'    => '<path d="m12 2 3 7 7 .6-5.3 4.6L18 22l-6-3.5L6 22l1.3-7.8L2 9.6 9 9z" fill="currentColor" stroke="none"/>',
            'truck'   => '<rect x="1" y="6" width="14" height="11" rx="1"/><path d="M15 9h4l3 3v5h-7"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>',
            'shield'  => '<path d="M12 3 4 6v5c0 5 3.5 9 8 11 4.5-2 8-6 8-11V6l-8-3z"/>',
            'headset' => '<path d="M3 12a9 9 0 1 1 18 0"/><path d="M3 12v4a3 3 0 0 0 3 3"/><path d="M21 12v4a3 3 0 0 1-3 3h-2"/>',
            'card'    => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
            'lock'    => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
            'refresh' => '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>',
            'chevron' => '<path d="m9 6 6 6-6 6"/>',
            'globe'   => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18a14 14 0 0 1 0-18"/>',
        ];

        $p = $paths[$name] ?? '';

        return '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="'.$sw.'" stroke-linecap="round" stroke-linejoin="round">'.$p.'</svg>';
    }
}

if (! function_exists('starsHtml')) {
    function starsHtml(float $rating, int $size = 12): string
    {
        $full = (int) floor($rating);
        $out  = '<span style="display:inline-flex;gap:2px">';

        for ($i = 0; $i < 5; $i++) {
            $color = $i < $full ? '#E8B43A' : 'var(--line-2)';
            $out  .= '<span style="color:'.$color.'">'.svgi('star', $size, 0).'</span>';
        }

        return $out.'</span>';
    }
}
