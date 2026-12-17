<?php

/**
 * Sezione cta-email — iscrizione con sola email (newsletter o aggiornamenti). L'iscrizione arriva via email
 * all'indirizzo dei moduli (Feesbee → Impostazioni → Moduli).
 *
 * @var array<string, mixed> $args  title, text, placeholder, button, success
 */

declare(strict_types=1);

use Feesbee\Forms\Forms;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Guide e novità, una volta al mese',
    'text' => 'Scadenze fiscali, novità di Feesbee e guide pratiche. Niente spam.',
    'placeholder' => 'nome@esempio.it',
    'button' => 'Iscriviti',
    'success' => 'Fatto! Ti scriveremo al prossimo invio.',
], $args);
$uid = wp_unique_id('ce-');
?>
<section class="px-6 py-20" id="<?= esc_attr($uid) ?>">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-8 rounded-2xl border border-line bg-white p-8 md:p-10">
        <div class="max-w-md"><h2 class="text-2xl font-bold md:text-3xl"><?= View::headline((string) $p['title']) ?></h2><p class="mt-2 text-stone-text"><?= esc_html((string) $p['text']) ?></p></div>
        <form action="<?= esc_url(Forms::action()) ?>" method="post" class="flex w-full max-w-md flex-wrap gap-3">
            <?= Forms::hidden('newsletter', $uid) ?>
            <?php // Turnstile su una riga sua, sopra email e pulsante, così la riga input+pulsante resta intatta. ?>
            <?= Forms::captcha() ?>
            <label for="<?= esc_attr($uid) ?>-email" class="sr-only"><?php esc_html_e('La tua email', 'feesbee'); ?></label>
            <input id="<?= esc_attr($uid) ?>-email" name="email" type="email" autocomplete="email" required placeholder="<?= esc_attr((string) $p['placeholder']) ?>" class="min-h-12 min-w-0 flex-1 rounded-full border border-line bg-paper px-5 text-base">
            <button type="submit" class="btn-dark"><?= esc_html((string) $p['button']) ?></button>
            <?= Forms::notice($uid, (string) $p['success']) ?>
        </form>
    </div>
</section>
