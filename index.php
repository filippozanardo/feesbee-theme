<?php

/**
 * Template di riserva e archivio articoli (blog, categorie, ricerca).
 */

declare(strict_types=1);

use Feesbee\Support\View;

get_header();

$feesbeeTitle = match (true) {
    is_search() => sprintf(__('Risultati per "%s"', 'feesbee'), get_search_query()),
    is_home() && (int) get_option('page_for_posts') > 0 => get_the_title((int) get_option('page_for_posts')),
    is_archive() => wp_strip_all_tags(get_the_archive_title()),
    default => __('Guide e aggiornamenti', 'feesbee'),
};

View::section('hero-minimal', [
    'title' => $feesbeeTitle,
    'subtitle' => is_archive() ? wp_strip_all_tags(get_the_archive_description()) : '',
]);
?>
<section class="mx-auto max-w-7xl px-6 pb-24">
    <?php if (have_posts()) : ?>
        <div class="grid gap-4 md:grid-cols-3">
            <?php while (have_posts()) : the_post(); ?>
                <?php View::component('post-card', ['post' => get_post()]); ?>
            <?php endwhile; ?>
        </div>
        <div class="mt-12">
            <?php View::component('pagination'); ?>
        </div>
    <?php else : ?>
        <p class="text-lg text-stone-text"><?php esc_html_e('Nessun contenuto trovato.', 'feesbee'); ?></p>
    <?php endif; ?>
</section>
<?php
get_footer();
