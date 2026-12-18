<?php

/**
 * Sezione sdi-error-codes — i codici di scarto SDI spiegati semplice.
 * Verifica codici e descrizioni sulle specifiche tecniche SDI vigenti.
 *
 * @var array<string, mixed> $args  title, text, codes (list<array{code, title, text}>), note
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Fattura scartata? *Ti diciamo perché.*',
    'text' => 'Lo SDI risponde con un codice. Feesbee lo traduce e ti indica cosa correggere. Alcuni dei più frequenti:',
    'codes' => [
        ['code' => '00404', 'title' => 'Fattura duplicata', 'text' => '[Spiegazione verificata e cosa fare.]'],
        ['code' => '00305', 'title' => 'Partita IVA del cliente non valida', 'text' => '[Spiegazione verificata e cosa fare.]'],
        ['code' => '00311', 'title' => 'Codice destinatario non valido', 'text' => '[Spiegazione verificata e cosa fare.]'],
        ['code' => '00400', 'title' => 'Natura IVA mancante con aliquota zero', 'text' => '[Spiegazione verificata e cosa fare.]'],
    ],
    'note' => 'Fonte: specifiche tecniche del Sistema di Interscambio. [Verifica codici e descrizioni prima di pubblicare.]',
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-24">
    <h2 class="text-4xl leading-[1.05] font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <p class="mt-4 max-w-2xl text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
    <ul class="mt-10 divide-y divide-line rounded-2xl border border-line bg-white">
        <?php foreach ((array) $p['codes'] as $row) : ?>
            <li class="grid gap-3 p-5 sm:grid-cols-[110px_1fr] sm:items-baseline"><span class="code-chip justify-self-start text-base"><?= esc_html((string) ($row['code'] ?? '')) ?></span><div><p class="font-bold"><?= esc_html((string) ($row['title'] ?? '')) ?></p><p class="text-stone-text"><?= esc_html((string) ($row['text'] ?? '')) ?></p></div></li>
        <?php endforeach; ?>
    </ul>
    <?php if ($p['note'] !== '') : ?>
        <p class="mt-4 text-sm text-muted"><?= esc_html((string) $p['note']) ?></p>
    <?php endif; ?>
</section>
