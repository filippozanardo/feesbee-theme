<?php

/**
 * Sezione steps — passi numerati. Per "come funziona", migrazione, onboarding.
 *
 * @var array<string, mixed> $args  eyebrow, title (*parola* = evidenziatore), steps (list<array{title:string, text:string}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props([
    'eyebrow' => 'Come funziona',
    'title' => 'Operativo in tre passi',
    'steps' => [
        ['title' => "Crea l'account", 'text' => 'Ti registri in un minuto e scegli il tuo regime fiscale.'],
        ['title' => 'Porta i tuoi dati', 'text' => 'Importi clienti e catalogo, o chiedi a noi la migrazione.'],
        ['title' => 'Invia la prima fattura', 'text' => 'La compili, la controlli e la mandi allo SdI.'],
    ],
], $args);
$steps = array_values((array) $props['steps']);
$grid = count($steps) >= 4 ? 'md:grid-cols-2 lg:grid-cols-4' : 'md:grid-cols-3';
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <?php if ($props['eyebrow'] !== '') : ?>
        <p class="eyebrow"><?= esc_html((string) $props['eyebrow']) ?></p>
    <?php endif; ?>
    <h2 class="mt-3 max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $props['title']) ?></h2>
    <ol class="mt-12 grid gap-6 <?= esc_attr($grid) ?>">
        <?php foreach ($steps as $i => $step) : ?>
            <li class="relative card p-8">
                <span class="flex size-12 items-center justify-center rounded-full bg-honey-100 text-xl font-extrabold text-honey-800"><?= (int) $i + 1 ?></span>
                <h3 class="mt-6 text-xl font-bold"><?= esc_html((string) ($step['title'] ?? '')) ?></h3>
                <?php if (($step['text'] ?? '') !== '') : ?>
                    <p class="mt-2 leading-relaxed text-stone-text"><?= esc_html((string) $step['text']) ?></p>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
