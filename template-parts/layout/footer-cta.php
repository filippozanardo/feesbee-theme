<?php

/**
 * Footer scuro con CTA integrata (sezione "footer-cta" della libreria).
 * Si attiva da Feesbee → Impostazioni → Footer → Stile del footer. Colonne e note legali dagli stessi menu del footer standard.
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
$title = (string) Settings::get('footer_cta_title', 'Pronto a *semplificare* la fatturazione?');
?>
<footer class="relative overflow-hidden bg-ink px-6 pt-20 pb-10 text-paper">
    <?php View::component('bee-mark', ['class' => 'pointer-events-none absolute -right-8 -bottom-24 h-96 w-auto fill-honey-500 opacity-[.07]']); ?>
    <div class="relative mx-auto max-w-7xl">
        <div class="flex flex-wrap items-end justify-between gap-8 border-b border-ink-700 pb-14">
            <h2 class="max-w-2xl text-4xl leading-[1.05] font-extrabold md:text-5xl"><?= View::headline($title, true) ?></h2>
            <a href="<?= esc_url(Settings::registerUrl()) ?>" class="btn-primary h-14 px-8 text-[17px]"><?= esc_html(Settings::ctaLabel()) ?></a>
        </div>
        <div class="<?= esc_attr('grid gap-10 pt-12 sm:grid-cols-2 ' . $colsClass) ?>">
            <div>
                <a href="<?= esc_url(home_url('/')) ?>" class="flex items-center gap-2.5 text-xl font-extrabold" aria-label="<?= esc_attr(get_bloginfo('name')) ?>, home">
                    <?php View::component('logo', ['class' => 'h-7 w-auto']); ?>
                </a>
                <p class="mt-4 max-w-xs text-muted-dark"><?= esc_html(Settings::footerClaim()) ?></p>
            </div>
            <?php foreach ($columns as $column) : ?>
                <div>
                    <p class="font-bold"><?= esc_html($column->title) ?></p>
                    <ul class="mt-4 space-y-2 text-muted-dark">
                        <?php foreach ($column->children as $link) : ?>
                            <li><a href="<?= esc_url($link->url) ?>" class="hover:text-paper"<?= $link->linkAttrs() ?>><?= esc_html($link->title) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-12 flex flex-wrap justify-between gap-4 border-t border-ink-700 pt-6 text-sm text-muted-dark">
            <span>© <?= esc_html(wp_date('Y')) ?> <?= esc_html(Settings::companyLine()) ?></span>
            <?php if ($legal !== []) : ?>
                <span class="flex gap-5">
                    <?php foreach ($legal as $link) : ?>
                        <a href="<?= esc_url($link->url) ?>" class="hover:text-paper"<?= $link->linkAttrs() ?>><?= esc_html($link->title) ?></a>
                    <?php endforeach; ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</footer>
