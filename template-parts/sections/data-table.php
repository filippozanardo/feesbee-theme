<?php

/**
 * Sezione data-table — tabella di dati per guide (codici natura, scadenze, aliquote). Scorrevole su telefono.
 * Colonne e righe con le celle separate da "|"; la prima cella di ogni riga è in grassetto.
 *
 * @var array<string, mixed> $args  title, caption, columns, rows, source
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => '[Titolo della tabella]',
    'caption' => '[Descrizione della tabella]',
    'columns' => '[Colonna] | [Colonna] | [Colonna]',
    'rows' => "[Valore] | [Valore] | [Valore]\n[Valore] | [Valore] | [Valore]\n[Valore] | [Valore] | [Valore]",
    'source' => 'Fonte: [fonte ufficiale], aggiornata il [data].',
], $args);
$cells = static fn (string $line): array => array_map('trim', explode('|', $line));
$columns = $cells((string) $p['columns']);
?>
<section class="mx-auto max-w-5xl px-6 py-16">
    <?php if ($p['title'] !== '') : ?><h2 class="text-2xl font-bold md:text-3xl"><?= View::headline((string) $p['title']) ?></h2><?php endif; ?>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-line bg-white">
        <table class="w-full min-w-[560px] text-left">
            <?php if ($p['caption'] !== '') : ?><caption class="sr-only"><?= esc_html((string) $p['caption']) ?></caption><?php endif; ?>
            <thead class="bg-sand"><tr><?php foreach ($columns as $column) : ?><th scope="col" class="p-4 font-semibold"><?= esc_html($column) ?></th><?php endforeach; ?></tr></thead>
            <tbody class="[&_td]:p-4 [&_tr]:border-t [&_tr]:border-sand-2">
                <?php foreach (View::lines($p['rows']) as $line) : ?>
                    <tr><?php foreach ($cells($line) as $i => $cell) : ?><td<?= $i === 0 ? ' class="font-semibold"' : '' ?>><?= esc_html($cell) ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($p['source'] !== '') : ?><p class="mt-3 text-sm text-muted"><?= esc_html((string) $p['source']) ?></p><?php endif; ?>
</section>
