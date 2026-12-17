<?php

/**
 * Sezione status-banner — avviso di servizio (es. rallentamenti SDI). Mostralo solo quando serve.
 *
 * @var array<string, mixed> $args  label, text, link
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'label' => 'Avviso',
    'text' => '[Lo SDI segnala rallentamenti: le fatture verranno consegnate appena il servizio torna regolare.]',
    'link' => null,
], $args);
?>
<div class="border-b border-honey-300 bg-honey-100 px-4 py-3 text-sm" role="status">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center"><span class="font-bold text-honey-800"><?= esc_html((string) $p['label']) ?></span><span><?= esc_html((string) $p['text']) ?></span><?= View::button($p['link'], 'font-semibold underline') ?></div>
</div>
