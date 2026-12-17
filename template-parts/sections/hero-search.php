<?php

/**
 * Sezione hero-search — titolo con barra di ricerca. Per centro assistenza, FAQ, guide, glossario.
 * Il campo filtra all'istante le FAQ della pagina (data-faq-search) e, inviato, cerca nel sito.
 *
 * @var array<string, mixed> $args  title, text, placeholder, popular (list<array{link}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Come possiamo aiutarti?',
    'text' => 'Cerca tra domande frequenti, guide e tutorial.',
    'placeholder' => 'Es. fattura scartata, nota di credito, bollo…',
    'popular_label' => 'Più cercati:',
    'popular' => [
        ['link' => ['title' => 'fattura scartata', 'url' => '#', 'target' => '']],
        ['link' => ['title' => 'forfettario e bollo', 'url' => '#', 'target' => '']],
        ['link' => ['title' => 'migrazione dati', 'url' => '#', 'target' => '']],
    ],
], $args);
$id = wp_unique_id('hs-q-');
$links = array_values(array_filter(array_map(static fn ($row) => View::link($row['link'] ?? null), (array) $p['popular'])));
?>
<section class="bg-honey-50 px-6 pt-10 pb-16 md:pt-14">
    <div class="mx-auto max-w-3xl text-center">
        <h1 class="text-4xl leading-[1.04] font-extrabold md:text-6xl"><?= View::headline((string) $p['title']) ?></h1>
        <p class="mt-4 text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
        <form action="<?= esc_url(home_url('/')) ?>" method="get" role="search" class="mt-8 flex gap-2 rounded-full border border-line bg-white p-1.5 shadow-[0_10px_40px_rgba(31,29,26,0.06)]">
            <label for="<?= esc_attr($id) ?>" class="sr-only"><?php esc_html_e('Cerca', 'feesbee'); ?></label>
            <input id="<?= esc_attr($id) ?>" name="s" type="search" placeholder="<?= esc_attr((string) $p['placeholder']) ?>" class="min-h-12 min-w-0 flex-1 rounded-full px-5 text-base outline-none" data-faq-search>
            <button type="submit" class="btn-dark"><?php esc_html_e('Cerca', 'feesbee'); ?></button>
        </form>
        <?php if ($links !== []) : ?>
            <p class="mt-4 text-sm text-muted"><?= esc_html((string) $p['popular_label']) ?>
                <?php foreach ($links as $i => $link) : ?><?= $i > 0 ? ' · ' : ' ' ?><a href="<?= esc_url($link['url']) ?>" class="underline"<?= View::linkAttrs($link) ?>><?= esc_html($link['title']) ?></a><?php endforeach; ?>
            </p>
        <?php endif; ?>
    </div>
</section>
