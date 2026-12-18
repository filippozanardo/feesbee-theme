<?php

/**
 * Sezione team-grid — persone del team. Solo persone reali, con il loro consenso.
 *
 * @var array<string, mixed> $args  title, people (list<array{photo, name, role}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Le persone di Feesbee',
    'people' => [
        ['photo' => 0, 'name' => '[Nome]', 'role' => '[Ruolo]'],
        ['photo' => 0, 'name' => '[Nome]', 'role' => '[Ruolo]'],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ((array) $p['people'] as $person) : ?>
            <li><?= View::image($person['photo'] ?? 0, '[foto]', 'aspect-square rounded-2xl', 'medium_large') ?><p class="mt-4 font-bold"><?= esc_html((string) ($person['name'] ?? '')) ?></p><p class="text-sm text-muted"><?= esc_html((string) ($person['role'] ?? '')) ?></p></li>
        <?php endforeach; ?>
    </ul>
</section>
