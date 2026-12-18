<?php

/**
 * Sezione thank-you — conferma dopo un modulo o una registrazione, con i prossimi passi.
 *
 * @var array<string, mixed> $args  title, text, items (list<array{title, text, link}>)
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Grazie, *ci siamo*.',
    'text' => 'Abbiamo ricevuto la tua richiesta e ti rispondiamo entro [un giorno lavorativo]. Nel frattempo:',
    'items' => [
        ['title' => 'Leggi le guide', 'text' => 'Fatturazione elettronica spiegata semplice', 'link' => ['url' => home_url('/guide-aggiornamenti/'), 'title' => '']],
        ['title' => 'Domande frequenti', 'text' => 'Le risposte più rapide', 'link' => ['url' => home_url('/faq/'), 'title' => '']],
        ['title' => 'Prova Feesbee', 'text' => '30 giorni gratis', 'link' => ['url' => Settings::registerUrl(), 'title' => '']],
    ],
], $args);
?>
<section class="mx-auto flex min-h-[60vh] max-w-3xl flex-col items-center justify-center px-6 py-24 text-center">
    <span class="flex size-16 items-center justify-center rounded-full bg-ok-bg text-ok-fg" aria-hidden="true"><svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span>
    <h1 class="mt-6 text-4xl font-extrabold md:text-5xl"><?= View::headline((string) $p['title']) ?></h1>
    <p class="mt-4 max-w-xl text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
    <?php if ((array) $p['items'] !== []) : ?>
        <ul class="mt-8 grid w-full gap-3 text-left sm:grid-cols-3">
            <?php foreach ((array) $p['items'] as $item) :
                $link = View::link($item['link'] ?? null) ?? ['url' => '#', 'title' => '', 'target' => ''];
                ?>
                <li><a href="<?= esc_url($link['url']) ?>"<?= View::linkAttrs($link) ?> class="card block p-5 hover:border-ink"><span class="font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></span><span class="mt-1 block text-sm text-muted"><?= esc_html((string) ($item['text'] ?? '')) ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
