<?php

/**
 * Pannello del mega menu per una voce di primo livello.
 * Layout scelto con le Classi CSS della voce: mega-columns (default) | mega-cards | mega-links.
 *
 * @var array{item: \Feesbee\Navigation\MenuItem} $args
 */

declare(strict_types=1);

use Feesbee\Navigation\MenuItem;

$item = $args['item'];
$layout = $item->megaLayout();

$promo = array_values(array_filter($item->children, static fn (MenuItem $c): bool => $c->hasClass('mega-promo')));
$footer = array_values(array_filter($item->children, static fn (MenuItem $c): bool => $c->hasClass('mega-footer')));
$main = array_values(array_filter(
    $item->children,
    static fn (MenuItem $c): bool => !$c->hasClass('mega-promo') && !$c->hasClass('mega-footer'),
));

$cols = count($main);
$gridCols = match ($layout) {
    'mega-cards' => 'sm:grid-cols-2 lg:grid-cols-4',
    'mega-links' => 'sm:grid-cols-3 lg:grid-cols-5',
    default => $promo !== [] ? 'lg:grid-cols-[1fr_1fr_1fr_300px]' : ($cols >= 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3'),
};
$gap = match ($layout) {
    'mega-cards' => 'gap-4 py-10',
    'mega-links' => 'gap-2 py-8',
    default => 'gap-10 py-10',
};
?>
<div id="mega-<?= (int) $item->id ?>" class="absolute inset-x-0 top-full hidden border-y border-line bg-white shadow-[0_30px_60px_rgba(31,29,26,0.10)]" data-mega-panel>
    <div class="mx-auto grid max-w-7xl <?= esc_attr($gap) ?> px-6 <?= esc_attr($gridCols) ?>">
        <?php foreach ($main as $child) : ?>
            <?php if ($layout === 'mega-columns' && $child->hasChildren()) : ?>
                <div>
                    <p class="eyebrow mb-4"><?= esc_html($child->title) ?></p>
                    <ul class="space-y-1">
                        <?php foreach ($child->children as $link) : ?>
                            <li>
                                <a href="<?= esc_url($link->url) ?>" class="block rounded-xl p-3 hover:bg-sand" data-close-mega<?= $link->linkAttrs() ?>>
                                    <span class="block font-semibold"><?= esc_html($link->title) ?></span>
                                    <?php if ($link->description !== '') : ?>
                                        <span class="text-sm text-muted"><?= esc_html($link->description) ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif ($layout === 'mega-links') : ?>
                <a href="<?= esc_url($child->url) ?>" class="rounded-xl p-4 font-semibold hover:bg-sand" data-close-mega<?= $child->linkAttrs() ?>><?= esc_html($child->title) ?></a>
            <?php else : ?>
                <?php $highlight = $child->hasClass('mega-highlight'); ?>
                <a href="<?= esc_url($child->url) ?>" class="<?= $highlight ? 'rounded-2xl border border-honey-300 bg-honey-100' : 'card' ?> p-6 hover:border-ink" data-close-mega<?= $child->linkAttrs() ?>>
                    <p class="font-bold"><?= esc_html($child->title) ?></p>
                    <?php if ($child->description !== '') : ?>
                        <p class="mt-2 text-sm <?= $highlight ? 'text-ink/80' : 'text-muted' ?>"><?= esc_html($child->description) ?></p>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php foreach ($promo as $card) : ?>
            <a href="<?= esc_url($card->url) ?>" class="flex flex-col justify-between rounded-2xl bg-ink p-6 text-white hover:text-white" data-close-mega<?= $card->linkAttrs() ?>>
                <div>
                    <span class="pill bg-honey-500 text-on-honey"><?php esc_html_e('Nuovo', 'feesbee'); ?></span>
                    <p class="mt-4 text-xl font-bold"><?= esc_html($card->title) ?></p>
                    <?php if ($card->description !== '') : ?>
                        <p class="mt-2 text-sm leading-relaxed text-muted-dark"><?= esc_html($card->description) ?></p>
                    <?php endif; ?>
                </div>
                <span class="mt-6 font-semibold text-honey-400"><?php esc_html_e('Scopri di più →', 'feesbee'); ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php foreach ($footer as $bar) : ?>
        <div class="border-t border-line bg-sand">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-4 text-sm">
                <span class="text-stone-text"><?= esc_html($bar->description) ?></span>
                <a href="<?= esc_url($bar->url) ?>" class="font-semibold underline underline-offset-4" data-close-mega<?= $bar->linkAttrs() ?>><?= esc_html($bar->title) ?> →</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
