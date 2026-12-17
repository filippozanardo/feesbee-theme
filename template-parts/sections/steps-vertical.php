<?php

/**
 * Sezione steps-vertical — passi in verticale con linea di collegamento. L'ultimo passo è color miele.
 *
 * @var array<string, mixed> $args  title, items (list<array{title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Come inviare la prima fattura',
    'items' => [
        ['title' => 'Aggiungi il cliente', 'text' => 'Scrivi la partita IVA: i dati si compilano da soli.'],
        ['title' => 'Compila le righe', 'text' => 'Scegli dal catalogo o scrivi descrizione e prezzo.'],
        ['title' => 'Controlla i totali', 'text' => 'IVA, bollo e ritenute già calcolati.'],
        ['title' => 'Invia allo SDI', 'text' => 'Segui lo stato fino alla consegna.'],
    ],
], $args);
$items = array_values((array) $p['items']);
$last = count($items) - 1;
?>
<section class="mx-auto max-w-3xl px-6 py-20">
    <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
    <ol class="mt-10">
        <?php foreach ($items as $i => $item) : ?>
            <li class="<?= esc_attr($i === $last ? 'relative flex gap-5' : 'relative flex gap-5 pb-10') ?>">
                <?php if ($i !== $last) : ?><span class="absolute top-12 bottom-0 left-[21px] w-0.5 bg-line" aria-hidden="true"></span><?php endif; ?>
                <span class="<?= esc_attr($i === $last ? 'relative flex size-11 shrink-0 items-center justify-center rounded-full bg-honey-500 font-bold text-on-honey' : 'relative flex size-11 shrink-0 items-center justify-center rounded-full bg-ink font-bold text-honey-400') ?>"><?= $i + 1 ?></span>
                <div class="pt-2"><h3 class="font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-1 text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p></div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
