<?php

/**
 * Sezione article-featured — articolo in evidenza grande, per la testata del blog.
 * Articolo scelto nel blocco, altrimenti il primo in evidenza (sticky), altrimenti l'ultimo pubblicato.
 *
 * @var array<string, mixed> $args  post (id), label
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'post' => 0,
    'label' => 'Leggi la guida',
], $args);
$id = is_object($p['post']) ? (int) $p['post']->ID : (int) $p['post'];
if ($id <= 0) {
    $sticky = array_map('intval', (array) get_option('sticky_posts', []));
    $found = get_posts(['posts_per_page' => 1, 'post__in' => $sticky ?: [0], 'no_found_rows' => true, 'fields' => 'ids']);
    $found = $found !== [] ? $found : get_posts(['posts_per_page' => 1, 'no_found_rows' => true, 'fields' => 'ids', 'ignore_sticky_posts' => true]);
    $id = (int) ($found[0] ?? 0);
}
$article = $id > 0 ? get_post($id) : null;
if ($article instanceof WP_Post) {
    $url = (string) get_permalink($article);
    $minutes = max(1, (int) round(str_word_count(wp_strip_all_tags($article->post_content)) / 200));
    $meta = (get_the_category($article->ID)[0]->name ?? __('Guida', 'feesbee')) . ' · ' . sprintf(__('%d min', 'feesbee'), $minutes);
    $datetime = (string) get_the_date('Y-m-d', $article);
    $date = (string) get_the_date('', $article);
    $title = get_the_title($article);
    $excerpt = get_the_excerpt($article);
    $thumb = (int) get_post_thumbnail_id($article);
} else {
    $url = '#';
    $meta = 'Guida · 3 min';
    $datetime = '2026-04-02';
    $date = '2 aprile 2026';
    $title = 'Software fatturazione elettronica: come scegliere quello giusto';
    $excerpt = '[Estratto di una o due righe.]';
    $thumb = 0;
}
?>
<section class="mx-auto max-w-7xl px-6 py-10">
    <a href="<?= esc_url($url) ?>" class="grid overflow-hidden rounded-[24px] border border-line bg-white hover:border-ink md:grid-cols-2">
        <?php if ($thumb > 0) : ?>
            <figure class="aspect-[4/3] overflow-hidden md:aspect-auto"><?= wp_get_attachment_image($thumb, 'large', false, ['class' => 'size-full object-cover']) ?></figure>
        <?php else : ?>
            <div class="flex aspect-[4/3] items-center justify-center bg-honey-100 text-honey-800 md:aspect-auto"><?php esc_html_e('[Immagine di copertina, 1200×900]', 'feesbee'); ?></div>
        <?php endif; ?>
        <div class="flex flex-col justify-center p-8 md:p-12">
            <p class="text-sm text-muted"><?= esc_html($meta) ?> · <time datetime="<?= esc_attr($datetime) ?>"><?= esc_html($date) ?></time></p>
            <h2 class="mt-4 text-3xl leading-tight font-bold md:text-4xl"><?= esc_html($title) ?></h2>
            <?php if ($excerpt !== '') : ?><p class="mt-4 text-lg text-stone-text"><?= esc_html($excerpt) ?></p><?php endif; ?>
            <span class="mt-6 font-semibold underline underline-offset-4"><?= esc_html((string) $p['label']) ?></span>
        </div>
    </a>
</section>
