<?php

/**
 * Sezione faq — domande a fisarmonica con colonna laterale.
 * Le domande arrivano dal CPT "faq" (filtrabili per categoria) oppure da $args['items'].
 *
 * @var array<string, mixed> $args  title, text, category (term id|0), limit, items (list<array{q:string,a:string}>)
 */

declare(strict_types=1);

use Feesbee\PostTypes\Faq;
use Feesbee\Support\View;
use Feesbee\Taxonomies\FaqCategoria;

$props = View::props([
    'title' => 'Domande frequenti',
    'text' => '',
    'category' => 0,
    'limit' => 6,
    'items' => null,
], $args ?? []);

$items = is_array($props['items']) ? $props['items'] : [];
if ($items === []) {
    $query = [
        'post_type' => Faq::NAME,
        'posts_per_page' => (int) $props['limit'],
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'no_found_rows' => true,
    ];
    if ((int) $props['category'] > 0) {
        $query['tax_query'] = [['taxonomy' => FaqCategoria::NAME, 'terms' => (int) $props['category']]];
    }
    foreach (get_posts($query) as $faq) {
        $items[] = ['q' => get_the_title($faq), 'a' => apply_filters('the_content', $faq->post_content)];
    }
}

if ($items === []) {
    return;
}
?>
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-24 lg:grid-cols-[1fr_2fr]">
    <div>
        <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $props['title']) ?></h2>
        <?php if ($props['text'] !== '') : ?>
            <div class="mt-4 text-stone-text [&_a]:font-semibold [&_a]:text-ink [&_a]:underline"><?= wp_kses_post((string) $props['text']) ?></div>
        <?php endif; ?>
    </div>
    <div class="divide-y divide-line border-y border-line">
        <?php foreach ($items as $i => $item) : ?>
            <details class="group py-5"<?= $i === 0 ? ' open' : '' ?>>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold"><?= esc_html((string) $item['q']) ?><span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary>
                <div class="mt-3 leading-relaxed text-stone-text"><?= wp_kses_post((string) $item['a']) ?></div>
            </details>
        <?php endforeach; ?>
    </div>
</section>
