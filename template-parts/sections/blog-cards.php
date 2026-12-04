<?php

/**
 * Sezione blog-cards — ultimi articoli. Per home, fine articolo, pagine funzionalità.
 *
 * @var array<string, mixed> $args  title, limit, category (term id|0), exclude (post id)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props([
    'title' => 'Dalle guide',
    'limit' => 3,
    'category' => 0,
    'exclude' => 0,
], $args ?? []);

$articles = get_posts([
    'posts_per_page' => (int) $props['limit'],
    'cat' => (int) $props['category'],
    'post__not_in' => array_filter([(int) $props['exclude']]),
    'no_found_rows' => true,
    'ignore_sticky_posts' => true,
]);
if ($articles === []) {
    return;
}
$archive = (int) get_option('page_for_posts') ? (string) get_permalink((int) get_option('page_for_posts')) : home_url('/');
?>
<section class="mx-auto max-w-7xl px-6 py-20">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $props['title']) ?></h2>
        <a href="<?= esc_url($archive) ?>" class="font-semibold underline underline-offset-4"><?php esc_html_e('Tutte le guide →', 'feesbee'); ?></a>
    </div>
    <div class="mt-8 grid gap-4 md:grid-cols-3">
        <?php foreach ($articles as $article) : ?>
            <?php View::component('post-card', ['post' => $article]); ?>
        <?php endforeach; ?>
    </div>
</section>
