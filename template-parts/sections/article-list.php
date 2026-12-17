<?php

/**
 * Sezione article-list — elenco articoli con filtro per categoria e paginazione. Per l'archivio del blog.
 * Gli articoli sono quelli pubblicati; il filtro usa le loro categorie (JS in ui.js, data-filter).
 *
 * @var array<string, mixed> $args  per_page, show_filter, exclude_sticky
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'per_page' => 9,
    'show_filter' => true,
    'exclude_sticky' => true,
], $args);
$paged = max(1, (int) ($_GET['pagina'] ?? 1)); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$query = new WP_Query([
    'posts_per_page' => max(1, (int) $p['per_page']),
    'paged' => $paged,
    'ignore_sticky_posts' => true,
    'post__not_in' => $p['exclude_sticky'] ? array_map('intval', (array) get_option('sticky_posts', [])) : [],
]);
$cards = [];
$categories = [];
foreach ($query->posts as $article) {
    if (!$article instanceof WP_Post) {
        continue;
    }
    $cat = get_the_category($article->ID)[0] ?? null;
    if ($cat) {
        $categories[$cat->slug] = $cat->name;
    }
    $minutes = max(1, (int) round(str_word_count(wp_strip_all_tags($article->post_content)) / 200));
    $cards[] = ['url' => (string) get_permalink($article), 'slug' => $cat->slug ?? '', 'meta' => ($cat->name ?? __('Guida', 'feesbee')) . ' · ' . sprintf(__('%d min', 'feesbee'), $minutes), 'title' => get_the_title($article)];
}
if ($cards === []) {
    foreach ([['guide', 'Guida · 2 min', 'Fattura elettronica e PDF: differenze e cosa cambia davvero'], ['fisco', 'Fisco · 3 min', "Reverse charge: cos'è e come funziona (spiegato semplice)"], ['novita', 'Novità · 1 min', '[Titolo di una novità del prodotto]']] as [$slug, $meta, $title]) {
        $cards[] = ['url' => '#', 'slug' => $slug, 'meta' => $meta, 'title' => $title];
    }
    $categories = ['guide' => 'Guide', 'fisco' => 'Fisco', 'novita' => 'Novità'];
}
$pages = (int) $query->max_num_pages;
$pageUrl = static fn (int $n): string => (string) add_query_arg('pagina', $n > 1 ? $n : false);
$pill = 'min-h-11 rounded-full border border-line px-4 font-semibold aria-pressed:border-ink aria-pressed:bg-ink aria-pressed:text-white';
?>
<section class="mx-auto max-w-7xl px-6 py-10">
    <?php if ($p['show_filter'] && count($categories) > 1) : ?>
        <div class="flex flex-wrap gap-2" role="group" aria-label="<?php esc_attr_e('Filtra per categoria', 'feesbee'); ?>">
            <button type="button" class="<?= esc_attr($pill) ?>" aria-pressed="true" data-filter="all"><?php esc_html_e('Tutti', 'feesbee'); ?></button>
            <?php foreach ($categories as $slug => $name) : ?><button type="button" class="<?= esc_attr($pill) ?>" aria-pressed="false" data-filter="<?= esc_attr((string) $slug) ?>"><?= esc_html($name) ?></button><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($cards as $card) : ?>
            <a href="<?= esc_url($card['url']) ?>" class="card flex flex-col p-6 hover:border-ink" data-category="<?= esc_attr($card['slug']) ?>"><span class="text-sm text-muted"><?= esc_html($card['meta']) ?></span><h3 class="mt-3 text-lg leading-snug font-bold"><?= esc_html($card['title']) ?></h3><span class="mt-auto pt-6 font-semibold text-honey-700"><?php esc_html_e('Leggi →', 'feesbee'); ?></span></a>
        <?php endforeach; ?>
    </div>
    <?php if ($pages > 1) : ?>
        <nav aria-label="<?php esc_attr_e('Pagine', 'feesbee'); ?>" class="mt-12 flex flex-wrap justify-center gap-2">
            <?php if ($paged > 1) : ?><a href="<?= esc_url($pageUrl($paged - 1)) ?>" class="flex min-h-11 items-center rounded-full border border-line px-4 font-semibold hover:border-ink"><?php esc_html_e('← Precedente', 'feesbee'); ?></a><?php endif; ?>
            <?php for ($n = 1; $n <= $pages; $n++) : ?>
                <a href="<?= esc_url($pageUrl($n)) ?>"<?= $n === $paged ? ' aria-current="page"' : '' ?> class="<?= esc_attr($n === $paged ? 'flex size-11 items-center justify-center rounded-full bg-ink font-semibold text-white' : 'flex size-11 items-center justify-center rounded-full border border-line font-semibold hover:border-ink') ?>"><?= $n ?></a>
            <?php endfor; ?>
            <?php if ($paged < $pages) : ?><a href="<?= esc_url($pageUrl($paged + 1)) ?>" class="flex min-h-11 items-center rounded-full border border-line px-4 font-semibold hover:border-ink"><?php esc_html_e('Successiva →', 'feesbee'); ?></a><?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
