<?php
/**
 * app/helpers/icons.php
 * Purpose: reusable inline SVG icons. These are real vector graphics drawn
 * with CSS-friendly "currentColor" strokes, so no icon font, CDN or JavaScript
 * library is needed and every icon inherits the colour of its surrounding text.
 */

/** Render a named icon. Unknown names render nothing (fail silently). */
function icon(string $name, string $class = 'icon'): string
{
    static $paths = [
        'cross'          => '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/>',
        'menu'           => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'x'              => '<path d="M6 6l12 12M18 6L6 18"/>',
        'search'         => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.6-3.6"/>',
        'cart'           => '<circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h2.6l2.2 12h11.4l2.2-8H6.2"/>',
        'user'           => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.4-4 4.2-6 8-6s6.6 2 8 6"/>',
        'user-plus'      => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c1-3.6 3.2-5.5 6.5-5.5 1 0 1.9.2 2.7.6"/><path d="M18 8v8M14 12h8"/>',
        'users'          => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c1-3.6 3.3-5.5 6.5-5.5s5.5 1.9 6.5 5.5"/><path d="M16 5.2a3.5 3.5 0 0 1 0 6.6M17 14.7c2.3.6 3.9 2.4 4.5 5.3"/>',
        'home'           => '<path d="M3 11l9-8 9 8"/><path d="M5.5 9.5V21h13V9.5"/><path d="M10 21v-6h4v6"/>',
        'pill'           => '<rect x="2.6" y="8" width="18.8" height="8" rx="4" transform="rotate(-40 12 12)"/><path d="M8 8l8 8"/>',
        'truck'          => '<path d="M2 6h12v10H2z"/><path d="M14 9h4l4 4v3h-8z"/><circle cx="6.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/>',
        'clipboard-check'=> '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2.5h6V4"/><path d="M8.5 12l2.2 2.2 4.8-4.8"/>',
        'shield-check'   => '<path d="M12 2l8 3v6c0 5-3.4 9.2-8 11-4.6-1.8-8-6-8-11V5z"/><path d="M8.5 12l2.3 2.3 4.7-4.7"/>',
        'box'            => '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/>',
        'file-text'      => '<path d="M6 2h8l4 4v16H6z"/><path d="M14 2v5h4"/><path d="M9 12h6M9 16h6"/>',
        'dashboard'      => '<rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="5" rx="1"/><rect x="13" y="10" width="8" height="11" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/>',
        'logout'         => '<path d="M10 4H5v16h5"/><path d="M14 8l4 4-4 4"/><path d="M18 12H9"/>',
        'login'          => '<path d="M14 4h5v16h-5"/><path d="M10 8L6 12l4 4"/><path d="M6 12h9"/>',
        'arrow-left'     => '<path d="M20 12H4"/><path d="M10 6l-6 6 6 6"/>',
        'arrow-right'    => '<path d="M4 12h16"/><path d="M14 6l6 6-6 6"/>',
        'chevron-right'  => '<path d="M9 5l7 7-7 7"/>',
        'trash'          => '<path d="M4 7h16"/><path d="M9 7V4h6v3"/><path d="M6 7l1 14h10l1-14"/><path d="M10 11v6M14 11v6"/>',
        'plus'           => '<path d="M12 5v14M5 12h14"/>',
        'check'          => '<path d="M5 12l4 4 10-10"/>',
        'refresh'        => '<path d="M20 11a8 8 0 1 0-2.3 6.3"/><path d="M20 4v7h-7"/>',
        'map-pin'        => '<path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
        'clock'          => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'edit'           => '<path d="M4 20h4l11-11-4-4L4 16z"/><path d="M13 7l4 4"/>',
    ];

    if (!isset($paths[$name])) {
        return '';
    }

    return '<svg class="' . e($class) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" '
         . 'width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" '
         . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
         . $paths[$name] . '</svg>';
}
