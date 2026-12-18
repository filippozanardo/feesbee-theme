<?php

/**
 * Sezione comparison — tabella "Feesbee contro [alternativa]". Compila solo con dati verificati.
 *
 * @var array<string, mixed> $args  title, text, competitor, rows (list<array{feature, feesbee, other}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Feesbee a confronto',
    'text' => 'Dati verificati il [data] sui siti ufficiali.',
    'competitor' => '[Alternativa]',
    'rows' => [
        ['feature' => 'Prezzo di partenza', 'feesbee' => '4,99 € / mese', 'other' => '[x €]'],
        ['feature' => 'Prova gratuita', 'feesbee' => '30 giorni', 'other' => '[…]'],
        ['feature' => 'Fatture passive automatiche', 'feesbee' => '✓', 'other' => '[…]'],
        ['feature' => 'Previsione imposte', 'feesbee' => '✓', 'other' => '[…]'],
        ['feature' => 'Sistema Tessera Sanitaria', 'feesbee' => 'in arrivo', 'other' => '[…]'],
        ['feature' => 'Migrazione dati fatta da noi', 'feesbee' => '✓', 'other' => '[…]'],
    ],
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-20">
    <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
    <?php if ($p['text'] !== '') : ?><p class="mt-3 text-stone-text"><?= esc_html((string) $p['text']) ?></p><?php endif; ?>
    <div class="mt-8 overflow-x-auto rounded-2xl border border-line bg-white">
        <table class="w-full min-w-[560px] text-left">
            <thead><tr class="border-b border-line"><th scope="col" class="p-4"><span class="sr-only"><?php esc_html_e('Voce', 'feesbee'); ?></span></th><th scope="col" class="border-b-4 border-honey-500 bg-honey-50 p-4 text-center font-bold">Feesbee</th><th scope="col" class="p-4 text-center font-bold"><?= esc_html((string) $p['competitor']) ?></th></tr></thead>
            <tbody class="[&_td]:p-4 [&_td]:text-center [&_th]:p-4 [&_th]:font-medium [&_tr]:border-b [&_tr]:border-sand-2">
                <?php foreach (array_values((array) $p['rows']) as $r => $row) : ?>
                    <tr><th scope="row"><?= esc_html((string) ($row['feature'] ?? '')) ?></th><td class="bg-honey-50<?= $r === 0 ? ' font-semibold' : '' ?>"><?= esc_html((string) ($row['feesbee'] ?? '')) ?></td><td><?= esc_html((string) ($row['other'] ?? '')) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
