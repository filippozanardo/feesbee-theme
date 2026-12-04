<?php

/**
 * Modulo di ricerca (stile hero-search).
 */

declare(strict_types=1);

$feesbeeId = wp_unique_id('search-');
?>
<form role="search" method="get" action="<?= esc_url(home_url('/')) ?>" class="flex items-center gap-2 rounded-full border border-line bg-white p-1.5 pl-5 focus-within:border-ink">
    <label for="<?= esc_attr($feesbeeId) ?>" class="sr-only"><?php esc_html_e('Cerca', 'feesbee'); ?></label>
    <input id="<?= esc_attr($feesbeeId) ?>" type="search" name="s" value="<?= esc_attr(get_search_query()) ?>" placeholder="<?= esc_attr__('Cerca nel sito…', 'feesbee') ?>" class="min-w-0 flex-1 bg-transparent py-2 outline-none">
    <button type="submit" class="btn-dark min-h-11 px-5"><?php esc_html_e('Cerca', 'feesbee'); ?></button>
</form>
