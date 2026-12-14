<?php

/**
 * Sezione features-alternating — righe testo + immagine alternate a sinistra/destra.
 * Per raccontare 2-4 funzioni in dettaglio (home, pagine funzionalità).
 *
 * @var array<string, mixed> $args  items (list<array{eyebrow:string, title:string, text:string, link:mixed, image:int}>),
 *                                  image_first (prima riga con immagine a sinistra), is_preview (editor)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props([
    'items' => [
        [
            'eyebrow' => 'Fatture passive',
            'title' => 'Le fatture dei fornitori arrivano da sole',
            'text' => 'Entrano in Feesbee in automatico: le apri, scarichi il PDF ministeriale e segni quando le hai pagate.',
            'link' => ['url' => '/funzionalita/fatture-passive/', 'title' => 'Scopri le fatture passive', 'target' => ''],
            'image' => 0,
        ],
        [
            'eyebrow' => 'Previsione imposte',
            'title' => "Sai quanto pagherai prima che arrivi l'F24",
            'text' => 'Da fatture e costi Feesbee stima reddito, imposte e contributi, per forfettari, ordinari e società di capitali.',
            'link' => ['url' => '/funzionalita/previsione-imposte/', 'title' => 'Scopri la previsione imposte', 'target' => ''],
            'image' => 0,
        ],
    ],
    'image_first' => false,
    'is_preview' => false,
], $args);
?>
<section class="mx-auto max-w-7xl space-y-24 px-6 py-24">
    <?php foreach ((array) $props['items'] as $i => $item) :
        // Righe alternate: di default testo a sinistra nella prima riga, poi si inverte.
        $imageLeft = ($i % 2 === 1) !== (bool) $props['image_first'];
        $link = View::link($item['link'] ?? null);
        $imageId = (int) ($item['image'] ?? 0);
        ?>
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div<?= $imageLeft ? ' class="lg:order-2"' : '' ?>>
                <?php if (($item['eyebrow'] ?? '') !== '') : ?>
                    <p class="eyebrow"><?= esc_html((string) $item['eyebrow']) ?></p>
                <?php endif; ?>
                <h2 class="mt-3 text-3xl font-bold md:text-5xl"><?= View::headline((string) $item['title']) ?></h2>
                <?php if (($item['text'] ?? '') !== '') : ?>
                    <p class="mt-5 text-lg leading-relaxed text-stone-text"><?= esc_html((string) $item['text']) ?></p>
                <?php endif; ?>
                <?php if ($link !== null && $link['title'] !== '') : ?>
                    <a href="<?= esc_url($link['url']) ?>" class="mt-6 inline-block font-semibold underline underline-offset-4"<?= View::linkAttrs($link) ?>><?= esc_html($link['title']) ?> →</a>
                <?php endif; ?>
            </div>
            <?php if ($imageId > 0) : ?>
                <figure data-brut class="aspect-[4/3] overflow-hidden rounded-[22px] border border-line bg-sand<?= $imageLeft ? ' lg:order-1' : '' ?>">
                    <?= wp_get_attachment_image($imageId, 'large', false, [
                        'class' => 'size-full object-cover',
                        'sizes' => '(min-width: 1024px) 600px, 100vw',
                    ]) ?>
                </figure>
            <?php else : ?>
                <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand p-8 text-center text-muted<?= $imageLeft ? ' lg:order-1' : '' ?>"<?= $props['is_preview'] ? '' : ' aria-hidden="true"' ?>>
                    <?= $props['is_preview']
                        ? esc_html__('[Scegli un\'immagine dalla libreria Media, 1200×900]', 'feesbee')
                        : esc_html(sprintf('[Screenshot %s, 1200×900]', strtolower((string) ($item['eyebrow'] ?? '')))) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>
