<?php

/**
 * Sezione founder — chi c'è dietro Feesbee: foto, storia breve, contatto.
 *
 * @var array<string, mixed> $args  photo, eyebrow, title, text, name, role, cta
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'photo' => 0,
    'eyebrow' => 'Chi siamo',
    'title' => 'Dietro Feesbee ci sono persone vere.',
    'text' => "[Due o tre frasi: chi sei, perché hai creato Feesbee, cosa ti sta a cuore. Se scrivi all'assistenza, rispondi tu.]",
    'name' => '[Nome Cognome]',
    'role' => 'Fondatore, Bee Bee s.r.l.',
    'cta' => null,
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <div class="grid items-center gap-12 rounded-[28px] border border-line bg-white p-8 md:p-14 lg:grid-cols-[320px_1fr]">
        <?= View::image($p['photo'], '[Foto, 640×640]', 'aspect-square rounded-2xl', 'medium_large') ?>
        <div>
            <p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p>
            <h2 class="mt-3 text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
            <?= View::paragraphs((string) $p['text'], 'mt-5 text-lg leading-relaxed text-stone-text') ?>
            <p class="mt-6 font-semibold"><?= esc_html((string) $p['name']) ?> · <span class="font-normal text-muted"><?= esc_html((string) $p['role']) ?></span></p>
            <?= View::button($p['cta'], 'btn-outline mt-6', 'Scrivici', home_url('/contatti/')) ?>
        </div>
    </div>
</section>
