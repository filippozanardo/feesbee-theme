<?php

/**
 * Sezione features-bento — griglia a mosaico: una scheda grande (gialla, con immagine) e tre piccole.
 *
 * @var array<string, mixed> $args  title, big_title, big_text, image, cards (list<array{title, text}>: la 2ª è scura)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Un pannello, tutta la tua attività.',
    'big_title' => 'Fatturazione elettronica',
    'big_text' => 'Fatture attive e passive, preventivi, proforma, DDT e ordini, tutti collegati allo SDI.',
    'image' => 0,
    'cards' => [
        ['title' => 'Previsione imposte', 'text' => 'Forfettario, ordinario e società di capitali.'],
        ['title' => 'Tessera Sanitaria', 'text' => 'Invii in tempo reale o giornalieri.'],
        ['title' => 'Visure e bilanci', 'text' => 'A consumo, con il wallet.'],
    ],
], $args);
$styles = [
    ['box' => 'card p-6 md:col-span-2', 'text' => 'text-stone-text'],
    ['box' => 'rounded-2xl bg-ink p-6 text-paper', 'text' => 'text-muted-dark'],
    ['box' => 'card p-6', 'text' => 'text-stone-text'],
];
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 grid gap-4 md:grid-cols-4 md:grid-rows-2">
        <div data-brut class="flex flex-col justify-between rounded-2xl bg-honey-100 p-8 md:col-span-2 md:row-span-2">
            <div><h3 class="text-3xl font-bold"><?= esc_html((string) $p['big_title']) ?></h3><p class="mt-3 max-w-md text-lg"><?= esc_html((string) $p['big_text']) ?></p></div>
            <?= View::image($p['image'], '[Screenshot grande]', 'mt-8 aspect-[16/10] rounded-xl border border-honey-300 bg-white!') ?>
        </div>
        <?php foreach (array_slice(array_values((array) $p['cards']), 0, 3) as $i => $card) : ?>
            <div<?= $i === 1 ? ' data-brut' : '' ?> class="<?= esc_attr($styles[$i]['box']) ?>"><h3 class="text-xl font-bold"><?= esc_html((string) ($card['title'] ?? '')) ?></h3><p class="mt-2 <?= esc_attr($styles[$i]['text']) ?>"><?= esc_html((string) ($card['text'] ?? '')) ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
