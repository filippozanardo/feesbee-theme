<?php

/**
 * Sezione content-split — titolo, testo ed elenco con spunte, con immagine affiancata (facoltativa).
 * La sezione "jolly": dettaglio che conta, migrazione, "in ogni momento sai", chi siamo.
 * Senza immagine: testo a sinistra, elenco in una scheda a destra.
 *
 * @var array<string, mixed> $args  eyebrow, title (*parola* = evidenziatore), text (paragrafi separati da riga vuota),
 *                                  items (list<string>), link, link_style (text|button), image (id), image_first (bool),
 *                                  background (none|sand|dark), is_preview
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props([
    'eyebrow' => '',
    'title' => '[Titolo della sezione]',
    'text' => '[Due o tre frasi. Una sola idea per sezione.]',
    'items' => [],
    'link' => null,
    'link_style' => 'text',
    'image' => 0,
    'image_first' => false,
    'background' => 'none',
    'is_preview' => false,
], $args);

$dark = $props['background'] === 'dark';
$link = View::link($props['link']);
$imageId = (int) $props['image'];
$items = array_values(array_filter(array_map('trim', (array) $props['items']), static fn (string $s): bool => $s !== ''));
$paragraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', (string) $props['text']) ?: [])));
$withMedia = $imageId > 0 || ($props['is_preview'] && $items === []);
$hasAside = $withMedia || $items !== [];

$sectionClass = match ($props['background']) {
    'dark' => 'bg-ink px-6 py-24 text-paper',
    'sand' => 'bg-sand px-6 py-24',
    default => 'px-6 py-20',
};
$textClass = $dark ? 'text-muted-dark' : 'text-stone-text';
$checkClass = $dark ? 'mt-1 size-5 shrink-0 text-honey-400' : 'mt-1 size-5 shrink-0 text-honey-700';
?>
<section class="<?= esc_attr($sectionClass) ?>">
    <div class="mx-auto grid max-w-7xl items-center gap-12<?= $hasAside ? ' lg:grid-cols-2' : '' ?>">
        <div class="<?= $hasAside ? '' : 'max-w-3xl' ?><?= $withMedia && $props['image_first'] ? ' lg:order-2' : '' ?>">
            <?php if ($props['eyebrow'] !== '') : ?>
                <p class="eyebrow mb-3<?= $dark ? ' text-honey-400!' : '' ?>"><?= esc_html((string) $props['eyebrow']) ?></p>
            <?php endif; ?>
            <h2 class="text-3xl font-bold md:text-5xl"><?= View::headline((string) $props['title'], dark: $dark) ?></h2>
            <?php foreach ($paragraphs as $paragraph) : ?>
                <p class="mt-5 text-lg leading-relaxed <?= $textClass ?>"><?= nl2br(esc_html($paragraph)) ?></p>
            <?php endforeach; ?>
            <?php if ($withMedia && $items !== []) : ?>
                <ul class="mt-6 space-y-3 text-[17px]">
                    <?php foreach ($items as $item) : ?>
                        <li class="flex gap-3"><?php View::component('icon', ['name' => 'check', 'class' => $checkClass]); ?><?= esc_html($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <?php if ($link !== null && $link['title'] !== '') : ?>
                <?php if ($props['link_style'] === 'button') : ?>
                    <a href="<?= esc_url($link['url']) ?>" class="<?= $dark ? 'btn-primary' : 'btn-dark' ?> mt-8 h-14 px-7 text-[17px]"<?= View::linkAttrs($link) ?>><?= esc_html($link['title']) ?></a>
                <?php else : ?>
                    <a href="<?= esc_url($link['url']) ?>" class="mt-6 inline-block font-semibold underline underline-offset-4"<?= View::linkAttrs($link) ?>><?= esc_html($link['title']) ?> →</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if ($imageId > 0) : ?>
            <figure data-brut class="aspect-[4/3] overflow-hidden rounded-[22px] border border-line bg-sand<?= $props['image_first'] ? ' lg:order-1' : '' ?>">
                <?= wp_get_attachment_image($imageId, 'large', false, [
                    'class' => 'size-full object-cover',
                    'sizes' => '(min-width: 1024px) 600px, 100vw',
                ]) ?>
            </figure>
        <?php elseif ($withMedia) : ?>
            <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand p-8 text-center text-muted<?= $props['image_first'] ? ' lg:order-1' : '' ?>">
                <?= esc_html__('[Scegli un\'immagine dalla libreria Media, 1200×900, oppure aggiungi un elenco]', 'feesbee') ?>
            </div>
        <?php elseif ($items !== []) : ?>
            <div data-brut class="<?= $dark ? 'rounded-2xl border border-ink-700 bg-ink-800' : 'card' ?> p-8">
                <ul class="space-y-3 text-[17px]">
                    <?php foreach ($items as $item) : ?>
                        <li class="flex gap-3"><?php View::component('icon', ['name' => 'check', 'class' => $checkClass]); ?><?= esc_html($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</section>
