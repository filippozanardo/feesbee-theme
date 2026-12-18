<?php

/**
 * Sezione features-cards-image — tre schede grandi con immagine in alto, ognuna un link.
 *
 * @var array<string, mixed> $args  title, cards (list<array{image, title, text, link}>), more (testo del link nella scheda)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Tre cose che Feesbee fa meglio',
    'more' => 'Scopri →',
    'cards' => [
        ['image' => 0, 'title' => 'Fatture in pochi secondi', 'text' => 'Cliente, righe, totali: il resto lo calcola Feesbee.', 'link' => ['url' => home_url('/funzionalita/fatture-attive/'), 'title' => '', 'target' => '']],
        ['image' => 0, 'title' => 'Fornitori in automatico', 'text' => "Le fatture ricevute creano da sole l'anagrafica.", 'link' => ['url' => home_url('/funzionalita/fatture-passive/'), 'title' => '', 'target' => '']],
        ['image' => 0, 'title' => 'Tasse senza sorprese', 'text' => 'La stima si aggiorna a ogni fattura.', 'link' => ['url' => home_url('/funzionalita/previsione-imposte/'), 'title' => '', 'target' => '']],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 grid gap-4 md:grid-cols-3">
        <?php foreach ((array) $p['cards'] as $card) :
            $link = View::link($card['link'] ?? null);
            $tag = $link !== null ? 'a' : 'div';
            ?>
            <<?= $tag ?><?= $link !== null ? ' href="' . esc_url($link['url']) . '"' . View::linkAttrs($link) : '' ?> class="card group overflow-hidden<?= $link !== null ? ' hover:border-ink' : '' ?>">
                <?= View::image($card['image'] ?? 0, '[Immagine 800×600]', 'aspect-[4/3]', 'card') ?>
                <div class="p-7">
                    <h3 class="text-xl font-bold"><?= esc_html((string) ($card['title'] ?? '')) ?></h3>
                    <p class="mt-2 text-stone-text"><?= esc_html((string) ($card['text'] ?? '')) ?></p>
                    <?php if ($link !== null && $p['more'] !== '') : ?><span class="mt-4 inline-block font-semibold group-hover:underline"><?= esc_html($link['title'] !== '' ? $link['title'] . ' →' : (string) $p['more']) ?></span><?php endif; ?>
                </div>
            </<?= $tag ?>>
        <?php endforeach; ?>
    </div>
</section>
