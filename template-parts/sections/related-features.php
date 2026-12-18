<?php

/**
 * Sezione related-features — funzioni collegate, in fondo alle pagine funzionalità.
 *
 * @var array<string, mixed> $args  title, cards (list<array{title, text, link}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$c = static fn (string $title, string $text, string $slug): array => ['title' => $title, 'text' => $text, 'link' => ['url' => home_url("/funzionalita/{$slug}/"), 'title' => '', 'target' => '']];
$p = View::props([
    'title' => 'Funziona bene insieme a',
    'cards' => [
        $c('Clienti', 'Dati dalla Camera di Commercio', 'clienti'),
        $c('Prodotti e servizi', 'Il catalogo per fatturare in fretta', 'prodotti-e-servizi'),
        $c('Calendario', 'Le scadenze delle fatture', 'calendario'),
    ],
], $args);
?>
<section class="bg-sand px-6 py-20">
    <div class="mx-auto max-w-7xl">
        <h2 class="text-3xl font-bold"><?= View::headline((string) $p['title']) ?></h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <?php foreach ((array) $p['cards'] as $card) :
                $link = View::link($card['link'] ?? null);
                $tag = $link !== null ? 'a' : 'div';
                ?>
                <<?= $tag ?><?= $link !== null ? ' href="' . esc_url($link['url']) . '"' . View::linkAttrs($link) : '' ?> class="card p-6<?= $link !== null ? ' hover:border-ink' : '' ?>"><p class="text-lg font-bold"><?= esc_html((string) ($card['title'] ?? '')) ?></p><p class="mt-2 text-stone-text"><?= esc_html((string) ($card['text'] ?? '')) ?></p></<?= $tag ?>>
            <?php endforeach; ?>
        </div>
    </div>
</section>
