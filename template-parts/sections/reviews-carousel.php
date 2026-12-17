<?php

/**
 * Sezione reviews-carousel — recensioni in un carosello con frecce (anche da tastiera). Solo recensioni reali.
 *
 * @var array<string, mixed> $args  title, items (list<array{text, name, role, stars}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$sample = ['text' => '[Recensione reale]', 'name' => '[Nome]', 'role' => '[Professione]', 'stars' => 5];
$p = View::props([
    'title' => 'Le parole di chi usa Feesbee',
    'items' => [$sample, $sample, $sample, $sample],
], $args);
$arrow = static fn (string $d): string => '<svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="' . $d . '"/></svg>';
?>
<section class="bg-sand px-6 py-24" data-carousel>
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
            <div class="flex gap-2">
                <button type="button" class="flex size-12 items-center justify-center rounded-full border border-line bg-white hover:border-ink" aria-label="<?php esc_attr_e('Recensione precedente', 'feesbee'); ?>" data-carousel-prev><?= $arrow('M15 6l-6 6 6 6') ?></button>
                <button type="button" class="flex size-12 items-center justify-center rounded-full border border-line bg-white hover:border-ink" aria-label="<?php esc_attr_e('Recensione successiva', 'feesbee'); ?>" data-carousel-next><?= $arrow('M9 6l6 6-6 6') ?></button>
            </div>
        </div>
        <ul class="mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4 [scrollbar-width:thin]" tabindex="0" aria-label="<?php esc_attr_e('Recensioni', 'feesbee'); ?>" data-carousel-track>
            <?php foreach ((array) $p['items'] as $item) :
                View::component('review', ['item' => $item, 'class' => 'card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]', 'quote' => 'mt-4 text-lg leading-relaxed', 'tag' => 'li']);
            endforeach; ?>
        </ul>
    </div>
</section>
