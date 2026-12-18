<?php

/**
 * Sezione glossary — glossario con indice alfabetico. Verifica le definizioni.
 * Voci dal blocco; se vuoto, dal CPT "glossario" (titolo, riassunto, link alla voce); altrimenti quelle della libreria.
 *
 * @var array<string, mixed> $args  items (list<array{term, definition, link}>), link_label
 */

declare(strict_types=1);

use Feesbee\PostTypes\Glossario;
use Feesbee\Support\View;

$p = View::props([
    'items' => [],
    'link_label' => 'Approfondisci',
], $args);
$items = [];
foreach ((array) $p['items'] as $item) {
    $link = View::link($item['link'] ?? null);
    $items[] = ['term' => (string) ($item['term'] ?? ''), 'definition' => (string) ($item['definition'] ?? ''), 'url' => $link['url'] ?? ''];
}
if ($items === []) {
    foreach (get_posts(['post_type' => Glossario::NAME, 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC', 'no_found_rows' => true]) as $entry) {
        $items[] = ['term' => get_the_title($entry), 'definition' => get_the_excerpt($entry), 'url' => (string) get_permalink($entry)];
    }
}
if ($items === []) {
    foreach (['Bollo virtuale', 'Codice destinatario', 'Natura IVA', 'Nota di credito', 'Reverse charge', "Ritenuta d'acconto", 'SDI (Sistema di Interscambio)', 'Split payment'] as $term) {
        $items[] = ['term' => $term, 'definition' => '[Definizione verificata.]', 'url' => ''];
    }
}
$letters = [];
foreach ($items as $item) {
    $letter = mb_strtoupper(mb_substr(remove_accents($item['term']), 0, 1));
    $letters[$letter][] = $item;
}
ksort($letters);
$base = wp_unique_id('g-');
?>
<section class="mx-auto max-w-5xl px-6 py-16">
    <nav aria-label="<?php esc_attr_e('Indice alfabetico', 'feesbee'); ?>" class="flex flex-wrap gap-1.5">
        <?php foreach (array_keys($letters) as $letter) : ?><a href="#<?= esc_attr($base . '-' . strtolower((string) $letter)) ?>" class="flex size-10 items-center justify-center rounded-lg border border-line font-bold hover:border-ink"><?= esc_html((string) $letter) ?></a><?php endforeach; ?>
    </nav>
    <dl class="mt-10 space-y-10">
        <?php foreach ($letters as $letter => $entries) : ?>
            <div id="<?= esc_attr($base . '-' . strtolower((string) $letter)) ?>" class="scroll-mt-28"><p class="text-4xl font-extrabold text-honey-700" aria-hidden="true"><?= esc_html((string) $letter) ?></p>
                <?php foreach ($entries as $entry) : ?>
                    <div class="mt-4 border-t border-line pt-4"><dt class="text-xl font-bold"><?= esc_html($entry['term']) ?></dt><dd class="mt-2 leading-relaxed text-stone-text"><?= esc_html($entry['definition']) ?><?php if ($entry['url'] !== '') : ?> <a href="<?= esc_url($entry['url']) ?>" class="font-semibold text-ink underline"><?= esc_html((string) $p['link_label']) ?></a><?php endif; ?></dd></div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </dl>
</section>
