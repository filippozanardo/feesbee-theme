<?php

/**
 * Sezione use-cases — casi d'uso per professione, con link alle pagine target.
 *
 * @var array<string, mixed> $args  eyebrow, title, cards (list<array{title, text, link}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$c = static fn (string $title, string $text, string $path): array => ['title' => $title, 'text' => $text, 'link' => ['url' => home_url($path), 'title' => '', 'target' => '']];
$p = View::props([
    'eyebrow' => 'Per chi è',
    'title' => 'Feesbee si adatta al tuo lavoro',
    'cards' => [
        $c('Freelance e consulenti', 'Fatture veloci e stima delle tasse da forfettario.', '/per-chi-e/professionisti-e-forfettari/'),
        $c('Sanitari', 'Fatture e invii al Sistema TS insieme.', '/per-chi-e/operatori-sanitari/'),
        $c('PMI e startup', 'Preventivi, DDT, costi e ricavi.', '/per-chi-e/pmi-e-startup/'),
        $c('Commercialisti', "Accesso gratuito ai documenti dei clienti.", '/per-chi-e/commercialisti/'),
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <?php if ($p['eyebrow'] !== '') : ?><p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p><?php endif; ?>
    <h2 class="mt-3 text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ((array) $p['cards'] as $card) :
            $link = View::link($card['link'] ?? null);
            $tag = $link !== null ? 'a' : 'div';
            ?>
            <<?= $tag ?><?= $link !== null ? ' href="' . esc_url($link['url']) . '"' . View::linkAttrs($link) : '' ?> class="card p-6<?= $link !== null ? ' hover:border-ink' : '' ?>"><p class="text-lg font-bold"><?= esc_html((string) ($card['title'] ?? '')) ?></p><p class="mt-2 text-sm text-stone-text"><?= esc_html((string) ($card['text'] ?? '')) ?></p></<?= $tag ?>>
        <?php endforeach; ?>
    </div>
</section>
