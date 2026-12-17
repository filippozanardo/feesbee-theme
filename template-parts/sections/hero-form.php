<?php

/**
 * Sezione hero-form — hero con modulo di registrazione a destra (invia all'app). Per landing di campagna.
 *
 * @var array<string, mixed> $args  badge, title, text, points, form_title, form_text, button, terms, privacy
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'badge' => '[Offerta della campagna: es. 30 giorni gratis]',
    'title' => 'Il software di fatturazione elettronica per forfettari da *4,99 € al mese*.',
    'text' => 'Fatture allo SDI, fatture dei fornitori e previsione delle tasse. Senza installare niente, senza firma digitale.',
    'points' => "Diciture e bollo del forfettario già impostati\nSai in anticipo quante tasse pagherai\nTi portiamo noi i dati dal vecchio software",
    'form_title' => 'Inizia la prova gratuita',
    'form_text' => '30 giorni, nessuna carta richiesta.',
    'button' => "Crea l'account gratis",
    'terms' => null,
    'privacy' => null,
], $args);
$uid = wp_unique_id('hf-');
$terms = View::link($p['terms']) ?? ['url' => home_url('/termini/'), 'title' => 'Termini', 'target' => ''];
$privacy = View::link($p['privacy']) ?? ['url' => (get_privacy_policy_url() ?: home_url('/privacy-policy/')), 'title' => 'Privacy Policy', 'target' => ''];
$input = 'mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base';
?>
<section class="bg-ink px-6 py-16 text-paper md:py-24">
    <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.1fr_1fr]">
        <div>
            <?php if ($p['badge'] !== '') : ?>
                <p class="inline-flex rounded-full bg-honey-500 px-3.5 py-1.5 text-sm font-semibold text-on-honey"><?= esc_html((string) $p['badge']) ?></p>
            <?php endif; ?>
            <h1 class="mt-6 text-4xl leading-[1.03] font-extrabold md:text-6xl"><?= View::headline((string) $p['title'], dark: true) ?></h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-muted-dark"><?= esc_html((string) $p['text']) ?></p>
            <ul class="mt-8 space-y-3 text-[17px]">
                <?php foreach (View::lines($p['points']) as $point) : ?>
                    <li class="flex gap-3"><?= View::check('mt-1 size-5 shrink-0 text-honey-400') ?><?= esc_html($point) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <form data-brut action="<?= esc_url(Settings::registerUrl()) ?>" method="get" class="rounded-2xl bg-paper p-6 text-ink md:p-8">
            <h2 class="text-2xl font-bold"><?= esc_html((string) $p['form_title']) ?></h2>
            <p class="mt-1 text-stone-text"><?= esc_html((string) $p['form_text']) ?></p>
            <div class="mt-6 grid gap-4">
                <div><label for="<?= esc_attr($uid) ?>-nome" class="block text-sm font-semibold">Nome</label><input id="<?= esc_attr($uid) ?>-nome" name="name" autocomplete="name" required class="<?= $input ?>"></div>
                <div><label for="<?= esc_attr($uid) ?>-email" class="block text-sm font-semibold">Email</label><input id="<?= esc_attr($uid) ?>-email" name="email" type="email" autocomplete="email" required class="<?= $input ?>"></div>
                <div><label for="<?= esc_attr($uid) ?>-regime" class="block text-sm font-semibold">Regime fiscale</label><select id="<?= esc_attr($uid) ?>-regime" name="regime" class="<?= $input ?>"><option>Forfettario</option><option>Ordinario</option><option>Società</option></select></div>
                <button type="submit" class="btn-primary h-14 text-[17px]"><?= esc_html((string) $p['button']) ?></button>
                <p class="text-center text-xs text-muted">Registrandoti accetti i <a href="<?= esc_url($terms['url']) ?>" class="underline"><?= esc_html($terms['title']) ?></a> e la <a href="<?= esc_url($privacy['url']) ?>" class="underline"><?= esc_html($privacy['title']) ?></a>.</p>
            </div>
        </form>
    </div>
</section>
