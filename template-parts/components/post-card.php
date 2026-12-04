<?php

/**
 * Scheda articolo (blog-cards, archivi).
 *
 * @var array{post: \WP_Post} $args
 */

declare(strict_types=1);

$article = $args['post'];
$minutes = max(1, (int) round(str_word_count(wp_strip_all_tags($article->post_content)) / 200));
$category = get_the_category($article->ID)[0]->name ?? __('Guida', 'feesbee');
?>
<a href="<?= esc_url((string) get_permalink($article)) ?>" class="card flex flex-col p-6 hover:border-ink">
    <span class="text-sm text-muted"><?= esc_html($category) ?> · <?= esc_html(sprintf(_n('%d min', '%d min', $minutes, 'feesbee'), $minutes)) ?></span>
    <h3 class="mt-3 text-lg leading-snug font-bold"><?= esc_html(get_the_title($article)) ?></h3>
    <span class="mt-auto pt-6 font-semibold text-honey-700"><?php esc_html_e('Leggi →', 'feesbee'); ?></span>
</a>
