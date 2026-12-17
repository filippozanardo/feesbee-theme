<?php

/**
 * Sezione cta-centered — CTA minimale centrata, solo titolo e pulsante, senza sfondo.
 *
 * @var array<string, mixed> $args  title, text, cta
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Pronto quando *lo sei tu*.',
    'text' => '30 giorni gratis. Nessuna carta. Nessun vincolo.',
    'cta' => null,
], $args);
?>
<section class="mx-auto max-w-3xl px-6 py-24 text-center">
    <h2 class="text-4xl font-extrabold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <?php if ($p['text'] !== '') : ?><p class="mt-4 text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p><?php endif; ?>
    <?= View::button($p['cta'], 'btn-primary mt-8 h-14 px-8 text-[17px]', 'Prova Feesbee', Settings::registerUrl()) ?>
</section>
