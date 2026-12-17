<?php

/**
 * Sezione stats — tre o quattro numeri chiave. L'ultimo può essere scuro. Solo numeri reali.
 *
 * @var array<string, mixed> $args  items (list<array{label, value}>), last_dark
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'items' => [
        ['label' => 'Fatture inviate al mese', 'value' => '[0.000]'],
        ['label' => 'Fatture ricevute al mese', 'value' => '[0.000]'],
        ['label' => 'Attività che usano Feesbee', 'value' => '[000]'],
        ['label' => 'Prova gratuita', 'value' => '30 giorni'],
    ],
    'last_dark' => true,
], $args);
$items = array_values((array) $p['items']);
$last = count($items) - 1;
?>
<section class="mx-auto max-w-7xl px-6 py-20">
    <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($items as $i => $item) :
            $dark = $i === $last && $p['last_dark'];
            ?>
            <div class="<?= esc_attr($dark ? 'rounded-2xl bg-ink p-7 text-paper' : 'card p-7') ?>"><dt class="<?= esc_attr($dark ? 'text-sm font-semibold text-muted-dark' : 'text-sm font-semibold text-muted') ?>"><?= esc_html((string) ($item['label'] ?? '')) ?></dt><dd class="mt-2 text-5xl font-extrabold tracking-tightest"><?= esc_html((string) ($item['value'] ?? '')) ?></dd></div>
        <?php endforeach; ?>
    </dl>
</section>
