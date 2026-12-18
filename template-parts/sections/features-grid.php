<?php

/**
 * Sezione features-grid — schede con icona, titolo e testo; ogni scheda può essere un link.
 * Per funzioni in evidenza, "cosa fa", pubblici, indice funzionalità.
 *
 * @var array<string, mixed> $args  eyebrow, title (*parola* = evidenziatore), text, link, columns (2|3|4),
 *                                  cards (list<array{icon:string, title:string, text:string, link:mixed}>), background (none|sand)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props([
    'eyebrow' => '',
    'title' => 'Tutto quello che ti serve, niente che non userai.',
    'text' => '',
    'link' => null,
    'columns' => 3,
    'background' => 'none',
    'cards' => [
        ['icon' => 'document', 'title' => 'Fatture attive', 'text' => 'Crei, controlli e invii allo SdI.', 'link' => '/funzionalita/fatture-attive/'],
        ['icon' => 'inbox', 'title' => 'Fatture passive', 'text' => 'Le fatture dei fornitori entrano da sole.', 'link' => '/funzionalita/fatture-passive/'],
        ['icon' => 'chart', 'title' => 'Dashboard', 'text' => 'La tua attività in una schermata.', 'link' => '/funzionalita/dashboard/'],
    ],
], $args);
$link = View::link($props['link']);
$grid = match ((int) $props['columns']) {
    2 => 'sm:grid-cols-2',
    4 => 'sm:grid-cols-2 lg:grid-cols-4',
    default => 'sm:grid-cols-2 lg:grid-cols-3',
};
$hasHeader = $props['title'] !== '' || $props['eyebrow'] !== '';
// Senza titolo di sezione le card sono il primo livello sotto l'h1: h2, per non saltare livelli.
$cardTag = $props['title'] !== '' ? 'h3' : 'h2';
?>
<section class="<?= $props['background'] === 'sand' ? 'bg-sand px-6 py-24' : 'px-6 py-20' ?>">
    <div class="mx-auto max-w-7xl">
        <?php if ($hasHeader) : ?>
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <?php if ($props['eyebrow'] !== '') : ?>
                        <p class="eyebrow"><?= esc_html((string) $props['eyebrow']) ?></p>
                    <?php endif; ?>
                    <?php if ($props['title'] !== '') : ?>
                        <h2 class="mt-3 max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $props['title']) ?></h2>
                    <?php endif; ?>
                    <?php if ($props['text'] !== '') : ?>
                        <p class="mt-4 max-w-2xl text-lg leading-relaxed text-stone-text"><?= esc_html((string) $props['text']) ?></p>
                    <?php endif; ?>
                </div>
                <?php if ($link !== null && $link['title'] !== '') : ?>
                    <a href="<?= esc_url($link['url']) ?>" class="font-semibold underline underline-offset-4"<?= View::linkAttrs($link) ?>><?= esc_html($link['title']) ?> →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="<?= $hasHeader ? 'mt-12 ' : '' ?>grid gap-4 <?= esc_attr($grid) ?>">
            <?php foreach ((array) $props['cards'] as $card) :
                $cardLink = View::link($card['link'] ?? null);
                $tag = $cardLink !== null ? 'a' : 'div';
                ?>
                <<?= $tag ?> <?php if ($cardLink !== null) : ?>href="<?= esc_url($cardLink['url']) ?>"<?= View::linkAttrs($cardLink) ?> <?php endif; ?>class="card p-7<?= $cardLink !== null ? ' hover:border-ink' : '' ?>">
                    <?php if (($card['icon'] ?? '') !== '') : ?>
                        <span class="flex size-11 items-center justify-center rounded-xl bg-honey-100 text-honey-800"><?php View::component('icon', ['name' => $card['icon']]); ?></span>
                    <?php endif; ?>
                    <<?= $cardTag ?> class="<?= ($card['icon'] ?? '') !== '' ? 'mt-5 ' : '' ?>text-xl font-bold"><?= esc_html((string) ($card['title'] ?? '')) ?></<?= $cardTag ?>>
                    <?php if (($card['text'] ?? '') !== '') : ?>
                        <p class="mt-2 leading-relaxed text-stone-text"><?= esc_html((string) $card['text']) ?></p>
                    <?php endif; ?>
                </<?= $tag ?>>
            <?php endforeach; ?>
        </div>
    </div>
</section>
