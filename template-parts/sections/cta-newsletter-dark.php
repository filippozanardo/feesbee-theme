<?php

/**
 * Sezione cta-newsletter-dark — iscrizione newsletter su fondo scuro con promessa chiara.
 * L'iscrizione arriva via email all'indirizzo dei moduli (Feesbee → Impostazioni → Moduli).
 *
 * @var array<string, mixed> $args  title, text, placeholder, button, success
 */

declare(strict_types=1);

use Feesbee\Forms\Forms;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Le scadenze fiscali, prima che arrivino',
    'text' => 'Un promemoria al mese con le scadenze per partite IVA e le novità sulla fatturazione elettronica.',
    'placeholder' => 'nome@esempio.it',
    'button' => 'Iscrivimi',
    'success' => 'Fatto! Ti scriveremo al prossimo invio.',
], $args);
$uid = wp_unique_id('cnd-');
?>
<section class="px-6 py-20" id="<?= esc_attr($uid) ?>">
    <div class="mx-auto max-w-5xl rounded-[28px] bg-ink p-8 text-paper md:p-14">
        <h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title'], dark: true) ?></h2>
        <p class="mt-3 max-w-xl text-muted-dark"><?= esc_html((string) $p['text']) ?></p>
        <form action="<?= esc_url(Forms::action()) ?>" method="post" class="mt-8 flex max-w-lg flex-wrap gap-3">
            <?= Forms::hidden('newsletter', $uid) ?>
            <?php // Turnstile su una riga sua, sopra email e pulsante, così la riga input+pulsante resta intatta. ?>
            <?= Forms::captcha() ?>
            <label for="<?= esc_attr($uid) ?>-email" class="sr-only"><?php esc_html_e('La tua email', 'feesbee'); ?></label>
            <input id="<?= esc_attr($uid) ?>-email" name="email" type="email" autocomplete="email" required placeholder="<?= esc_attr((string) $p['placeholder']) ?>" class="min-h-12 min-w-0 flex-1 rounded-full border border-ink-700 bg-ink-800 px-5 text-base text-paper placeholder:text-muted-dark">
            <button type="submit" class="btn-primary"><?= esc_html((string) $p['button']) ?></button>
            <?= Forms::notice($uid, (string) $p['success']) ?>
        </form>
    </div>
</section>
