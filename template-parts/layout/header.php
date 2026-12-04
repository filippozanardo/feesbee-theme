<?php

/**
 * Header del sito (sezione "header" della libreria): mega menu desktop + menu mobile.
 * Le voci arrivano dal menu "Menu principale": vedi Feesbee\Navigation\Menu per la struttura.
 * Interazioni: assets/js/modules/ui.js (data-header, data-mega, data-mobile-toggle).
 */

declare(strict_types=1);

use Feesbee\Navigation\Menu;
use Feesbee\Navigation\MenuItem;
use Feesbee\Support\Settings;
use Feesbee\Support\View;

$menu = Menu::tree('primary');
$chevron = '<svg class="size-4 transition-transform" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 8l5 5 5-5"/></svg>';
?>
<header class="sticky top-0 z-50 border-b border-transparent bg-paper/90 backdrop-blur" data-header>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-4">
        <a href="<?= esc_url(home_url('/')) ?>" class="flex items-center gap-2.5 text-[22px] font-extrabold" aria-label="<?= esc_attr(get_bloginfo('name')) ?>, home">
            <?php View::component('logo'); ?>
        </a>

        <?php if ($menu !== []) : ?>
            <nav class="hidden items-center gap-1 lg:flex" aria-label="<?= esc_attr__('Principale', 'feesbee') ?>">
                <?php foreach ($menu as $item) : ?>
                    <?php if ($item->hasChildren()) : ?>
                        <button type="button" class="flex min-h-11 items-center gap-1 rounded-full px-4 font-medium hover:bg-sand<?= $item->current ? ' text-honey-700' : '' ?>" aria-expanded="false" aria-controls="mega-<?= (int) $item->id ?>" data-mega="mega-<?= (int) $item->id ?>">
                            <?= esc_html($item->title) ?>
                            <?= $chevron ?>
                        </button>
                    <?php else : ?>
                        <a href="<?= esc_url($item->url) ?>" class="flex min-h-11 items-center rounded-full px-4 font-medium hover:bg-sand"<?= $item->linkAttrs() ?>><?= esc_html($item->title) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <div class="flex items-center gap-2">
            <?php View::component('theme-toggle'); ?>
            <a href="<?= esc_url(Settings::loginUrl()) ?>" class="hidden min-h-11 items-center rounded-full px-4 font-semibold hover:bg-sand sm:flex"><?php esc_html_e('Accedi', 'feesbee'); ?></a>
            <a href="<?= esc_url(Settings::registerUrl()) ?>" class="btn-dark hidden sm:inline-flex"><?= esc_html(Settings::ctaLabel()) ?></a>
            <?php if ($menu !== []) : ?>
                <button type="button" class="flex size-11 items-center justify-center rounded-full hover:bg-sand lg:hidden" aria-label="<?= esc_attr__('Apri il menu', 'feesbee') ?>" aria-expanded="false" aria-controls="mobile-menu" data-mobile-toggle>
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php foreach ($menu as $item) : ?>
        <?php if ($item->hasChildren()) : ?>
            <?php get_template_part('template-parts/layout/mega-panel', null, ['item' => $item]); ?>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($menu !== []) : ?>
        <div id="mobile-menu" class="hidden max-h-[calc(100dvh-76px)] overflow-y-auto border-t border-line bg-white px-6 pb-8 lg:hidden">
            <?php foreach ($menu as $item) : ?>
                <?php if ($item->hasChildren()) : ?>
                    <details class="border-b border-line py-2">
                        <summary class="flex min-h-12 cursor-pointer items-center font-semibold"><?= esc_html($item->title) ?></summary>
                        <div class="grid grid-cols-2 gap-1 pb-3 text-[15px]">
                            <?php
                            // Mobile: tutte le voci foglia del pannello, in due colonne.
                            $leaves = [];
                            foreach ($item->children as $child) {
                                if ($child->hasClass('mega-promo')) {
                                    continue;
                                }
                                array_push($leaves, ...($child->hasChildren() ? $child->children : [$child]));
                            }
                            /** @var list<MenuItem> $leaves */
                            foreach ($leaves as $leaf) : ?>
                                <a href="<?= esc_url($leaf->url) ?>" class="rounded-lg p-2 hover:bg-sand<?= $leaf->hasClass('mega-footer') ? ' col-span-2 font-semibold underline' : '' ?>" data-mobile-close<?= $leaf->linkAttrs() ?>><?= esc_html($leaf->title) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php else : ?>
                    <a href="<?= esc_url($item->url) ?>" class="flex min-h-14 items-center border-b border-line font-semibold" data-mobile-close<?= $item->linkAttrs() ?>><?= esc_html($item->title) ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php View::component('theme-toggle', ['variant' => 'switch']); ?>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <a href="<?= esc_url(Settings::loginUrl()) ?>" class="btn-outline"><?php esc_html_e('Accedi', 'feesbee'); ?></a>
                <a href="<?= esc_url(Settings::registerUrl()) ?>" class="btn-primary"><?= esc_html(Settings::ctaLabel()) ?></a>
            </div>
        </div>
    <?php endif; ?>
</header>
