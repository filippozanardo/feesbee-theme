<?php

/**
 * Sezione hero-split — titolo a sinistra, immagine (o anteprima del pannello) a destra.
 * Per pagine funzionalità e target.
 *
 * @var array<string, mixed> $args  eyebrow, title (*parola* = evidenziatore), text, primary, secondary, note,
 *                                  breadcrumb (bool), image (id allegato), is_preview
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$props = View::props([
    'eyebrow' => '',
    'title' => get_the_title(),
    'text' => '',
    'primary' => null,
    'secondary' => null,
    'note' => '',
    'breadcrumb' => true,
    'image' => 0,
    'is_preview' => false,
], $args);
$primary = View::link($props['primary']) ?? ['url' => Settings::registerUrl(), 'title' => 'Prova gratis 30 giorni', 'target' => ''];
$secondary = View::link($props['secondary']);
$imageId = (int) $props['image'];
?>
<section class="mx-auto grid max-w-7xl items-center gap-12 px-6 pt-10 pb-20 md:pt-16 lg:grid-cols-[1fr_1.1fr]">
    <div>
        <?php if ($props['breadcrumb']) : ?>
            <?php View::component('breadcrumb', ['current' => get_the_title()]); ?>
        <?php endif; ?>
        <?php if ($props['eyebrow'] !== '') : ?>
            <p class="eyebrow <?= $props['breadcrumb'] ? 'mt-8' : '' ?>"><?= esc_html((string) $props['eyebrow']) ?></p>
        <?php endif; ?>
        <h1 class="mt-4 text-4xl leading-[1.04] font-extrabold md:text-6xl"><?= View::headline((string) $props['title']) ?></h1>
        <?php if ($props['text'] !== '') : ?>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text"><?= esc_html((string) $props['text']) ?></p>
        <?php endif; ?>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="<?= esc_url($primary['url']) ?>" class="btn-primary h-14 px-7 text-[17px]"<?= View::linkAttrs($primary) ?>><?= esc_html($primary['title']) ?></a>
            <?php if ($secondary !== null && $secondary['title'] !== '') : ?>
                <a href="<?= esc_url($secondary['url']) ?>" class="btn-outline h-14 px-7 text-[17px]"<?= View::linkAttrs($secondary) ?>><?= esc_html($secondary['title']) ?></a>
            <?php endif; ?>
        </div>
        <?php if ($props['note'] !== '') : ?>
            <p class="mt-5 text-sm text-muted"><?= esc_html((string) $props['note']) ?></p>
        <?php endif; ?>
    </div>
    <?php if ($imageId > 0) : ?>
        <figure data-brut class="overflow-hidden rounded-[22px] border border-line bg-white shadow-[0_40px_100px_rgba(31,29,26,0.12)]">
            <?= wp_get_attachment_image($imageId, 'large', false, [
                'class' => 'h-auto w-full',
                'sizes' => '(min-width: 1024px) 680px, 100vw',
                'fetchpriority' => 'high',
                'loading' => 'eager',
            ]) ?>
        </figure>
    <?php else : ?>
        <div data-brut class="overflow-hidden rounded-[22px] border border-line bg-white shadow-[0_40px_100px_rgba(31,29,26,0.12)]">
            <div class="flex items-center gap-2 border-b border-line bg-sand px-4 py-3" aria-hidden="true"><span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span></div>
            <div class="flex aspect-[4/3] items-center justify-center bg-sand p-8 text-center text-muted">
                <?= $props['is_preview']
                    ? esc_html__('[Scegli uno screenshot dalla libreria Media, 1600×1200]', 'feesbee')
                    : esc_html__('[Screenshot, 1600×1200]', 'feesbee') ?>
            </div>
        </div>
    <?php endif; ?>
</section>
