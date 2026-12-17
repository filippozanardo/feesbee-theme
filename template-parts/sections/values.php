<?php

/**
 * Sezione values — tre principi o valori. Per chi siamo o lavora con noi.
 *
 * @var array<string, mixed> $args  title, items (list<array{title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'In cosa crediamo',
    'items' => [
        ['title' => 'Semplice prima di tutto', 'text' => '[Se una funzione richiede un manuale, va rifatta.]'],
        ['title' => 'Prezzi chiari', 'text' => '[Nessun costo nascosto, nessun vincolo.]'],
        ['title' => 'Persone vere', 'text' => "[All'assistenza risponde chi costruisce il prodotto.]"],
    ],
], $args);
?>
<section class="bg-sand px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <div class="mt-10 grid gap-4 md:grid-cols-3">
            <?php foreach ((array) $p['items'] as $item) : ?>
                <div class="card p-8"><h3 class="text-xl font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-2 text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
