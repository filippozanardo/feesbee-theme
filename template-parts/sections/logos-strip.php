<?php

/**
 * Sezione logos-strip — fascia di loghi. Solo con permesso dei titolari dei marchi.
 *
 * @var array<string, mixed> $args  title, logos (list<int> id della libreria Media)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => '[Scelto da professionisti e aziende in tutta Italia]',
    'logos' => [0, 0, 0, 0, 0],
], $args);
?>
<section class="px-6 py-14">
    <p class="text-center text-sm font-semibold text-muted"><?= esc_html((string) $p['title']) ?></p>
    <ul class="mx-auto mt-8 flex max-w-6xl flex-wrap items-center justify-center gap-x-12 gap-y-6">
        <?php foreach ((array) $p['logos'] as $logo) :
            $id = is_array($logo) ? (int) ($logo['ID'] ?? $logo['id'] ?? 0) : (int) $logo;
            ?>
            <li><?= $id > 0
                ? wp_get_attachment_image($id, 'medium', false, ['class' => 'h-10 w-auto max-w-40 object-contain opacity-70 grayscale transition hover:opacity-100 hover:grayscale-0 dark:invert'])
                : '<span class="flex h-10 w-32 items-center justify-center rounded bg-sand text-xs text-muted">[logo]</span>' ?></li>
        <?php endforeach; ?>
    </ul>
</section>
