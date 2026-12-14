<?php

/**
 * Icona a tratto (24×24) per le schede delle sezioni. Nomi disponibili in ICONS.
 *
 * @var array<string, mixed> $args  name, class
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props(['name' => 'check', 'class' => 'size-5'], $args);

$feesbeeIcons = [
    'document' => 'M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h4',
    'inbox' => 'M4 13l3-8h10l3 8v6H4zM4 13h5l1 2h4l1-2h5',
    'files' => 'M8 7V3h9l4 4v11h-4M4 7h9l4 4v10H4zM13 7v4h4',
    'heart' => 'M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z',
    'users' => 'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21a7 7 0 0114 0M16 3.5a4 4 0 010 7M22 21a7 7 0 00-4-6.3',
    'truck' => 'M3 6h11v10H3zM14 10h4l3 3v3h-7M7 19a2 2 0 100-4 2 2 0 000 4zM17 19a2 2 0 100-4 2 2 0 000 4z',
    'box' => 'M21 8l-9-5-9 5 9 5 9-5zM3 8v8l9 5 9-5V8M12 13v8',
    'palette' => 'M12 3a9 9 0 000 18c1.5 0 2-1 2-2s-1-1.5-1-2.5 1-1.5 2-1.5h2a4 4 0 004-4c0-4.4-4-8-9-8zM7.5 11h.01M10 7h.01M15 7h.01',
    'chart' => 'M4 20V10M10 20V4M16 20v-7M22 20H2',
    'trend' => 'M3 17l6-6 4 4 8-8M15 7h6v6',
    'pie' => 'M12 3a9 9 0 109 9h-9zM15 3.5A9 9 0 0120.5 9H15z',
    'percent' => 'M5 19L19 5M7.5 9a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM16.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z',
    'calendar' => 'M4 6h16v15H4zM4 10h16M8 3v4M16 3v4M8 14h2M14 14h2M8 17h2',
    'search' => 'M11 18a7 7 0 100-14 7 7 0 000 14zM21 21l-5-5',
    'wallet' => 'M3 7h16v13H3zM3 7l12-4v4M15 13h4',
    'send' => 'M4 12l16-8-6 16-3-7zM11 13l9-9',
    'clock' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 2',
    'shield' => 'M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6z M9 12l2 2 4-4',
    'chat' => 'M4 5h16v11H9l-5 4z',
    'briefcase' => 'M3 7h18v13H3zM8 7V4h8v3M3 13h18',
    'sparkle' => 'M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5L18 18M6 18l2.5-2.5M15.5 8.5L18 6',
    'check' => 'M5 12l5 5 9-10',
];
$feesbeePath = $feesbeeIcons[(string) $props['name']] ?? $feesbeeIcons['check'];
?>
<svg class="<?= esc_attr((string) $props['class']) ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="<?= esc_attr($feesbeePath) ?>"/></svg>
