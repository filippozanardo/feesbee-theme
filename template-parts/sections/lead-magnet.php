<?php

/**
 * Sezione lead-magnet — risorsa scaricabile in cambio dell'email (guida PDF, checklist).
 * L'email arriva all'indirizzo dei moduli (Feesbee → Impostazioni → Moduli); dopo l'invio compare il link al file.
 *
 * @var array<string, mixed> $args  cover, eyebrow, title, points, placeholder, button, success, file (url), file_label
 */

declare(strict_types=1);

use Feesbee\Forms\Forms;
use Feesbee\Support\View;

$p = View::props([
    'cover' => 0,
    'eyebrow' => 'Guida gratuita · PDF',
    'title' => '[La guida completa al regime forfettario]',
    'points' => "[Cosa impari]\n[Cosa impari]\n[Cosa impari]",
    'placeholder' => 'nome@esempio.it',
    'button' => 'Scarica gratis',
    'success' => 'Grazie! Ecco la tua guida.',
    'file' => '',
    'file_label' => 'Scarica il PDF',
], $args);
$uid = wp_unique_id('lm-');
$sent = Forms::status($uid) === 'inviato';
?>
<section class="px-6 py-24" id="<?= esc_attr($uid) ?>">
    <div class="mx-auto grid max-w-6xl items-center gap-10 rounded-[28px] bg-honey-100 p-8 md:p-14 lg:grid-cols-[1fr_1.2fr]">
        <?= View::image($p['cover'], '[Copertina della guida]', 'mx-auto aspect-[3/4] w-56 rounded-lg bg-white shadow-[0_20px_50px_rgba(31,29,26,0.15)]', 'medium_large') ?>
        <div>
            <p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p>
            <h2 class="mt-3 text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2>
            <ul class="mt-5 space-y-2 text-stone-text"><?php foreach (View::lines($p['points']) as $point) : ?><li>✓ <?= esc_html($point) ?></li><?php endforeach; ?></ul>
            <form action="<?= esc_url(Forms::action()) ?>" method="post" class="mt-6 flex flex-wrap gap-3">
                <?= Forms::hidden('lead-magnet: ' . wp_strip_all_tags((string) $p['title']), $uid) ?>
                <?php // Turnstile su una riga sua, sopra email e pulsante, così la riga input+pulsante resta intatta. ?>
                <?= Forms::captcha() ?>
                <label for="<?= esc_attr($uid) ?>-email" class="sr-only"><?php esc_html_e('La tua email', 'feesbee'); ?></label>
                <input id="<?= esc_attr($uid) ?>-email" name="email" type="email" autocomplete="email" required placeholder="<?= esc_attr((string) $p['placeholder']) ?>" class="min-h-12 min-w-0 flex-1 rounded-full border border-line bg-white px-5 text-base">
                <button type="submit" class="btn-dark"><?= esc_html((string) $p['button']) ?></button>
                <?= Forms::notice($uid, (string) $p['success']) ?>
                <?php if ($sent && $p['file'] !== '') : ?><a href="<?= esc_url((string) $p['file']) ?>" class="btn-primary" download><?= esc_html((string) $p['file_label']) ?></a><?php endif; ?>
            </form>
        </div>
    </div>
</section>
