<?php

/**
 * Sezione callouts — riquadri informativi per articoli e guide: nota, consiglio, attenzione, da evitare.
 *
 * @var array<string, mixed> $args  items (list<array{type, title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'items' => [
        ['type' => 'nota', 'title' => 'Nota.', 'text' => '[Informazione utile in più.]'],
        ['type' => 'consiglio', 'title' => 'Consiglio.', 'text' => '[Un modo per fare prima.]'],
        ['type' => 'attenzione', 'title' => 'Attenzione.', 'text' => '[Scadenza o errore frequente.]'],
        ['type' => 'errore', 'title' => 'Da evitare.', 'text' => '[Cosa può causare uno scarto o una sanzione.]'],
    ],
], $args);
$styles = [
    'nota' => ['rounded-xl border border-line bg-sand', 'font-bold', 'i', '', 'note'],
    'consiglio' => ['rounded-xl border border-honey-300 bg-honey-50', 'font-bold text-honey-700', '★', '', 'note'],
    'attenzione' => ['rounded-xl border border-honey-600 bg-honey-100', 'font-bold text-honey-800', '!', '', 'note'],
    'errore' => ['rounded-xl border border-err-fg/30 bg-err-bg', 'font-bold text-err-fg', '×', 'text-err-fg', 'alert'],
];
?>
<section class="mx-auto max-w-3xl space-y-4 px-6 py-12">
    <?php foreach ((array) $p['items'] as $item) :
        [$box, $iconClass, $icon, $textClass, $role] = $styles[(string) ($item['type'] ?? 'nota')] ?? $styles['nota'];
        ?>
        <div class="<?= esc_attr('flex gap-4 p-5 ' . $box) ?>" role="<?= esc_attr($role) ?>"><span class="<?= esc_attr($iconClass) ?>" aria-hidden="true"><?= esc_html($icon) ?></span><p<?= $textClass !== '' ? ' class="' . esc_attr($textClass) . '"' : '' ?>><?php if (!empty($item['title'])) : ?><strong><?= esc_html((string) $item['title']) ?></strong> <?php endif; ?><?= esc_html((string) ($item['text'] ?? '')) ?></p></div>
    <?php endforeach; ?>
</section>
