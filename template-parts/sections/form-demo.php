<?php

/**
 * Sezione form-demo — richiesta di una demo guidata con scelta del momento. Arriva via email all'indirizzo dei moduli.
 *
 * @var array<string, mixed> $args  title, text, points, activities, slots, button, success
 */

declare(strict_types=1);

use Feesbee\Forms\Forms;
use Feesbee\Support\View;

$p = View::props([
    'title' => 'Ti mostriamo Feesbee in 20 minuti',
    'text' => 'Una videochiamata con chi sviluppa Feesbee: guardiamo insieme il tuo caso e rispondiamo alle domande.',
    'points' => "Gratuita e senza impegno\nSul tuo regime e i tuoi documenti\nValutiamo anche la migrazione dei dati",
    'activities' => "Forfettario\nProfessionista in ordinario\nPMI o startup\nOperatore sanitario\nStudio commercialista",
    'slots' => "Mattina\nPomeriggio\nDopo le 18",
    'button' => 'Prenota la demo',
    'success' => "Grazie! Ti scriviamo per fissare l'orario.",
], $args);
$uid = wp_unique_id('fd-');
$input = 'mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base';
$slots = View::lines($p['slots']);
?>
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-16 lg:grid-cols-2" id="<?= esc_attr($uid) ?>">
    <div>
        <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <p class="mt-5 text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
        <ul class="mt-8 space-y-3"><?php foreach (View::lines($p['points']) as $point) : ?><li class="flex gap-3"><?= View::check() ?><?= esc_html($point) ?></li><?php endforeach; ?></ul>
    </div>
    <form action="<?= esc_url(Forms::action()) ?>" method="post" class="card grid gap-5 p-6 md:p-8">
        <?= Forms::hidden('demo', $uid) ?>
        <div class="grid gap-5 sm:grid-cols-2">
            <div><label for="<?= esc_attr($uid) ?>-nome" class="block text-sm font-semibold"><?php esc_html_e('Nome', 'feesbee'); ?></label><input id="<?= esc_attr($uid) ?>-nome" name="nome" autocomplete="name" required class="<?= esc_attr($input) ?>"></div>
            <div><label for="<?= esc_attr($uid) ?>-email" class="block text-sm font-semibold"><?php esc_html_e('Email', 'feesbee'); ?></label><input id="<?= esc_attr($uid) ?>-email" name="email" type="email" autocomplete="email" required class="<?= esc_attr($input) ?>"></div>
        </div>
        <div><label for="<?= esc_attr($uid) ?>-tipo" class="block text-sm font-semibold"><?php esc_html_e('La tua attività', 'feesbee'); ?></label><select id="<?= esc_attr($uid) ?>-tipo" name="attivita" class="<?= esc_attr($input) ?>"><?php foreach (View::lines($p['activities']) as $activity) : ?><option><?= esc_html($activity) ?></option><?php endforeach; ?></select></div>
        <?php if ($slots !== []) : ?>
            <fieldset><legend class="text-sm font-semibold"><?php esc_html_e('Quando preferisci?', 'feesbee'); ?></legend>
                <div class="<?= esc_attr('mt-2 grid gap-2 ' . (['grid-cols-1', 'grid-cols-2', 'grid-cols-3', 'grid-cols-2 sm:grid-cols-4'][min(4, count($slots)) - 1])) ?>">
                    <?php foreach ($slots as $i => $slot) : ?><label class="flex min-h-12 cursor-pointer items-center justify-center rounded-xl border border-line text-center text-sm font-semibold has-checked:border-ink has-checked:bg-honey-50"><input type="radio" name="quando" value="<?= esc_attr($slot) ?>" class="sr-only"<?= $i === 0 ? ' checked' : '' ?>><?= esc_html($slot) ?></label><?php endforeach; ?>
                </div>
            </fieldset>
        <?php endif; ?>
        <?php View::component('form-consent'); ?>
        <?= Forms::captcha() ?>
        <button type="submit" class="btn-dark justify-self-start"><?= esc_html((string) $p['button']) ?></button>
        <?= Forms::notice($uid, (string) $p['success']) ?>
    </form>
</section>
