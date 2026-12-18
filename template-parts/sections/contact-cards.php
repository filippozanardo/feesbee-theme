<?php

/**
 * Sezione contact-cards — canali di contatto in schede (informazioni, supporto, migrazione).
 *
 * @var array<string, mixed> $args  items (list<array{title, text, link}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'items' => [
        ['title' => 'Informazioni', 'text' => 'Prima di iniziare, per capire se Feesbee fa per te.', 'link' => ['url' => 'mailto:info@feesbee.com', 'title' => 'info@feesbee.com']],
        ['title' => 'Supporto', 'text' => 'Se usi già Feesbee e ti serve aiuto.', 'link' => ['url' => home_url('/supporto/'), 'title' => 'Apri una richiesta']],
        ['title' => 'Migrazione', 'text' => 'Arrivi da un altro software.', 'link' => ['url' => home_url('/migrazione-dati/'), 'title' => 'Richiedi la migrazione']],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-16">
    <div class="grid gap-4 md:grid-cols-3">
        <?php foreach ((array) $p['items'] as $item) : ?>
            <div class="card p-7"><h2 class="text-lg font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h2><p class="mt-2 text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p><?= View::button($item['link'] ?? null, 'mt-4 inline-block font-semibold underline') ?></div>
        <?php endforeach; ?>
    </div>
</section>
