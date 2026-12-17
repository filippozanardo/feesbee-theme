<?php

/**
 * Crea (o aggiorna) la pagina privata "Catalogo blocchi": tutti i blocchi Feesbee con i testi di esempio,
 * raggruppati per categoria, per vederli e confrontarli. Solo per ambienti locali, con WP-CLI:
 *
 *   ddev wp eval-file wp-content/themes/feesbee-theme/bin/seed-catalog.php
 *
 * La pagina è privata: la vedono solo gli amministratori collegati.
 */

if (!defined('WP_CLI') || !WP_CLI) {
    exit('Esegui con: wp eval-file bin/seed-catalog.php' . PHP_EOL);
}

$labels = [
    'feesbee-distintivi' => 'Distintivi',
    'feesbee-struttura' => 'Struttura',
    'feesbee-hero' => 'Hero',
    'feesbee-funzionalita' => 'Funzionalità',
    'feesbee-cta' => 'CTA',
    'feesbee-prezzi' => 'Prezzi e confronto',
    'feesbee-fiducia' => 'Fiducia e azienda',
    'feesbee-contenuti' => 'Contenuti e assistenza',
    'feesbee-strumenti' => 'Strumenti e moduli',
];
// Blocchi fissi sullo schermo: in fondo, per non coprire gli altri.
$last = ['cookie-banner', 'cta-sticky-bar', 'cta-floating-card'];

$groups = array_fill_keys(array_keys($labels), []);
$tail = [];
foreach (glob(get_template_directory() . '/blocks/*/block.json') ?: [] as $file) {
    $meta = json_decode((string) file_get_contents($file), true);
    $name = basename(dirname($file));
    if (in_array($name, $last, true)) {
        $tail[] = $meta;
        continue;
    }
    $groups[$meta['category'] ?? 'feesbee-contenuti'][] = $meta;
}

$block = static fn (array $meta): string => '<!-- wp:heading {"level":3,"className":"mx-auto max-w-7xl px-6 pt-10 text-sm font-semibold text-muted"} --><h3 class="wp-block-heading mx-auto max-w-7xl px-6 pt-10 text-sm font-semibold text-muted">' . esc_html($meta['title'] . ' · ' . $meta['name']) . "</h3><!-- /wp:heading -->\n\n"
    . '<!-- wp:' . $meta['name'] . ' ' . serialize_block_attributes(['name' => $meta['name'], 'data' => (object) [], 'mode' => 'preview']) . " /-->\n\n";

$content = '';
$count = 0;
foreach ($groups as $category => $blocks) {
    if ($blocks === []) {
        continue;
    }
    usort($blocks, static fn (array $a, array $b): int => strcmp($a['title'], $b['title']));
    $content .= '<!-- wp:heading {"className":"mx-auto max-w-7xl border-t-4 border-honey-500 px-6 pt-8 text-3xl font-extrabold"} --><h2 class="wp-block-heading mx-auto max-w-7xl border-t-4 border-honey-500 px-6 pt-8 text-3xl font-extrabold">' . esc_html($labels[$category] . ' (' . count($blocks) . ')') . "</h2><!-- /wp:heading -->\n\n";
    foreach ($blocks as $meta) {
        $content .= $block($meta);
        $count++;
    }
}
foreach ($tail as $meta) {
    $content .= $block($meta);
    $count++;
}

$existing = get_page_by_path('catalogo-blocchi');
$postarr = [
    'post_type' => 'page',
    'post_status' => 'private',
    'post_title' => 'Catalogo blocchi',
    'post_name' => 'catalogo-blocchi',
    'post_content' => $content,
];
if ($existing) {
    $postarr['ID'] = $existing->ID;
}
$id = $existing ? wp_update_post(wp_slash($postarr), true) : wp_insert_post(wp_slash($postarr), true);
if (is_wp_error($id)) {
    WP_CLI::error($id->get_error_message());
}
WP_CLI::success(sprintf('Catalogo blocchi: %d blocchi → %s', $count, get_permalink($id)));
