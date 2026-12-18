<?php

/**
 * Sezione help-categories — griglia di categorie del centro assistenza, con numero di articoli.
 *
 * @var array<string, mixed> $args  title, items (list<array{title, text, count, link}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Sfoglia per argomento',
    'items' => [
        ['title' => 'Primi passi', 'text' => 'Account, regime fiscale, prima fattura.', 'count' => '[n] articoli'],
        ['title' => 'Fatture e SDI', 'text' => 'Invio, notifiche, scarti, note di credito.', 'count' => '[n] articoli'],
        ['title' => 'Fatture passive', 'text' => 'Ricezione, codice destinatario, pagamenti.', 'count' => '[n] articoli'],
        ['title' => 'Tasse e report', 'text' => 'Previsione imposte, costi e ricavi.', 'count' => '[n] articoli'],
        ['title' => 'Tessera Sanitaria', 'text' => 'Prestazioni e invii al Sistema TS.', 'count' => '[n] articoli'],
        ['title' => 'Account e pagamenti', 'text' => 'Piani, wallet, fatture di Feesbee.', 'count' => '[n] articoli'],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-16">
    <h2 class="text-3xl font-bold"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ((array) $p['items'] as $item) :
            $link = View::link($item['link'] ?? null) ?? ['url' => '#', 'title' => '', 'target' => ''];
            ?>
            <a href="<?= esc_url($link['url']) ?>"<?= View::linkAttrs($link) ?> class="card group p-7 hover:border-ink"><h3 class="text-lg font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-2 text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p><?php if (!empty($item['count'])) : ?><p class="mt-4 text-sm font-semibold text-honey-700"><?= esc_html((string) $item['count']) ?> →</p><?php endif; ?></a>
        <?php endforeach; ?>
    </div>
</section>
