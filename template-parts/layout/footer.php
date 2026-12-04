<?php

/**
 * Footer del sito (sezione "footer" della libreria).
 * Colonne: menu "Footer — colonne", voci di primo livello = titoli, figli = link.
 * Note legali: menu "Footer — note legali".
 */

declare(strict_types=1);

use Feesbee\Navigation\Menu;
use Feesbee\Support\Settings;
use Feesbee\Support\View;

$columns = Menu::tree('footer');
$legal = Menu::tree('legal');
$colsClass = match (count($columns)) {
    0, 1 => 'lg:grid-cols-[2fr_1fr]',
    2 => 'lg:grid-cols-[2fr_1fr_1fr]',
    3 => 'lg:grid-cols-[2fr_1fr_1fr_1fr]',
    default => 'lg:grid-cols-[2fr_1fr_1fr_1fr_1fr]',
};
?>
<footer class="border-t border-line px-6 pt-16 pb-10">
    <div class="mx-auto grid max-w-7xl gap-10 sm:grid-cols-2 <?= esc_attr($colsClass) ?>">
        <div>
            <a href="<?= esc_url(home_url('/')) ?>" class="flex items-center gap-2.5 text-xl font-extrabold" aria-label="<?= esc_attr(get_bloginfo('name')) ?>, home">
                <?php View::component('logo', ['class' => 'h-7 w-auto']); ?>
            </a>
            <p class="mt-4 max-w-xs text-stone-text"><?= esc_html(Settings::footerClaim()) ?></p>
        </div>
        <?php foreach ($columns as $column) : ?>
            <div>
                <p class="font-bold"><?= esc_html($column->title) ?></p>
                <ul class="mt-4 space-y-2 text-stone-text">
                    <?php foreach ($column->children as $link) : ?>
                        <li><a href="<?= esc_url($link->url) ?>" class="hover:text-ink"<?= $link->linkAttrs() ?>><?= esc_html($link->title) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mx-auto mt-12 flex max-w-7xl flex-wrap justify-between gap-4 border-t border-line pt-6 text-sm text-muted">
        <span>© <?= esc_html(wp_date('Y')) ?> <?= esc_html(Settings::companyLine()) ?></span>
        <?php if ($legal !== []) : ?>
            <span class="flex gap-5">
                <?php foreach ($legal as $link) : ?>
                    <a href="<?= esc_url($link->url) ?>" class="hover:text-ink"<?= $link->linkAttrs() ?>><?= esc_html($link->title) ?></a>
                <?php endforeach; ?>
            </span>
        <?php endif; ?>
    </div>
</footer>
