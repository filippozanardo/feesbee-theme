<?php

/**
 * Sezione cta-contact — fascia leggera "hai domande?" con contatti diretti.
 *
 * @var array<string, mixed> $args  title, before, email, after, cta
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Hai una domanda?',
    'before' => 'Scrivi a',
    'email' => 'info@feesbee.com',
    'after' => 'o usa il modulo: rispondiamo il prima possibile.',
    'cta' => null,
], $args);
?>
<section class="px-6 py-16">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 rounded-2xl bg-honey-100 p-8">
        <div><h2 class="text-2xl font-bold"><?= esc_html((string) $p['title']) ?></h2><p class="mt-1 text-stone-text"><?= esc_html((string) $p['before']) ?> <?php if ($p['email'] !== '') : ?><a href="mailto:<?= esc_attr(antispambot((string) $p['email'])) ?>" class="font-semibold text-ink underline"><?= esc_html(antispambot((string) $p['email'])) ?></a><?php endif; ?> <?= esc_html((string) $p['after']) ?></p></div>
        <?= View::button($p['cta'], 'btn-dark', 'Contattaci', home_url('/contatti/')) ?>
    </div>
</section>
