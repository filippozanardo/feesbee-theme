<?php

/**
 * Sezione testimonial-single — una sola citazione grande. Solo da cliente reale con consenso.
 *
 * @var array<string, mixed> $args  quote, name, role, photo
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'quote' => '[Una frase vera di un cliente che racconta un risultato concreto.]',
    'name' => '[Nome Cognome]',
    'role' => '[Professione, città]',
    'photo' => 0,
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-24 text-center">
    <figure>
        <blockquote class="text-3xl leading-snug font-bold md:text-4xl">“<?= esc_html((string) $p['quote']) ?>”</blockquote>
        <figcaption class="mt-8 flex items-center justify-center gap-4">
            <?= View::image($p['photo'], '[foto]', 'size-14 shrink-0 rounded-full p-0! text-xs', 'thumbnail') ?>
            <span class="text-left"><span class="block font-semibold"><?= esc_html((string) $p['name']) ?></span><span class="text-muted"><?= esc_html((string) $p['role']) ?></span></span>
        </figcaption>
    </figure>
</section>
