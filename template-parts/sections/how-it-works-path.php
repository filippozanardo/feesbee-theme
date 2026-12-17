<?php

/**
 * Sezione how-it-works-path — le 4 tappe della fattura lungo il percorso tratteggiato del "volo".
 *
 * @var array<string, mixed> $args  title, steps (list<array{label, title, text}>: 4 tappe, la 3ª scura, la 4ª verde)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Ogni fattura fa lo stesso viaggio. *Lo seguiamo noi.*',
    'steps' => [
        ['label' => '01 · scrivi', 'title' => 'Cliente, righe, fatto', 'text' => 'Dati dalla Camera di Commercio, prezzi dal tuo catalogo.'],
        ['label' => '02 · controlla', 'title' => 'Bollo, IVA, ritenute', 'text' => 'Calcolati in base al tuo regime, il bollo aggiunto quando serve.'],
        ['label' => '03 · sdi', 'title' => 'Parte in un clic', 'text' => 'Segui ogni notifica. Se viene scartata, ti spieghiamo il codice.'],
        ['label' => '04 · consegnata', 'title' => 'Ricevuta in archivio', 'text' => 'La ricevuta di consegna resta salvata con la fattura.'],
    ],
], $args);
$styles = [
    ['li' => 'card p-6', 'label' => 'text-honey-700', 'text' => 'text-stone-text', 'brut' => false],
    ['li' => 'card p-6 md:mt-14', 'label' => 'text-honey-700', 'text' => 'text-stone-text', 'brut' => false],
    ['li' => 'rounded-2xl bg-ink p-6 text-paper md:mt-3', 'label' => 'text-honey-400', 'text' => 'text-muted-dark', 'brut' => true],
    ['li' => 'relative rounded-2xl bg-ok-bg p-6 md:mt-16', 'label' => 'text-ok-fg', 'text' => 'text-ok-fg', 'brut' => true],
];
$steps = array_slice(array_values((array) $p['steps']), 0, 4);
?>
<section class="bg-sand px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <h2 class="max-w-3xl text-4xl leading-[1.05] font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <div class="relative mt-14">
            <svg class="pointer-events-none absolute inset-x-0 top-0 hidden h-24 w-full text-ink md:block" viewBox="0 0 1150 160" preserveAspectRatio="none" aria-hidden="true"><path class="flight" d="M 40 60 C 200 -10, 300 140, 440 70 S 700 0, 820 80 S 1020 150, 1120 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-dasharray="2 12" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>
            <ol class="relative grid gap-5 md:grid-cols-4 md:pt-24">
                <?php foreach ($steps as $i => $step) :
                    $s = $styles[$i] ?? $styles[0];
                    ?>
                    <li<?= $s['brut'] ? ' data-brut' : '' ?> class="<?= esc_attr($s['li']) ?>">
                        <p class="font-mono text-sm font-semibold <?= esc_attr($s['label']) ?>"><?= esc_html((string) ($step['label'] ?? '')) ?></p>
                        <h3 class="mt-3 text-xl font-bold"><?= esc_html((string) ($step['title'] ?? '')) ?></h3>
                        <p class="mt-2 leading-relaxed <?= esc_attr($s['text']) ?>"><?= esc_html((string) ($step['text'] ?? '')) ?></p>
                        <?php if ($i === 3) : ?>
                            <?php View::component('bee-mark', ['class' => 'absolute -top-14 right-2 h-10 w-auto rotate-[28deg] fill-honey-500']); ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</section>
