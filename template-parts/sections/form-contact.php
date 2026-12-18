<?php

/**
 * Sezione form-contact — modulo contatti con riquadri informativi accanto. Arriva via email all'indirizzo dei moduli
 * (Feesbee → Impostazioni → Moduli). Con "Nome del modulo" e argomenti diversi serve per contatti, supporto, migrazione, candidature.
 *
 * @var array<string, mixed> $args  anchor, title, text, email, company, address, form_name, show_topics, topics, show_phone, button, success
 */

declare(strict_types=1);

use Feesbee\Forms\Forms;
use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'anchor' => '',
    'title' => 'Scrivici',
    'text' => 'Rispondiamo il prima possibile, di solito in giornata.',
    'email' => 'info@feesbee.com',
    'company' => Settings::companyLine(),
    'address' => '[Indirizzo della sede]',
    'form_name' => 'contatti',
    'show_topics' => true,
    'topics' => "Informazioni su Feesbee\nSupporto sull'uso della piattaforma\nMigrazione dati\nApertura partita IVA\nAltro",
    'show_phone' => true,
    'button' => 'Invia il messaggio',
    'success' => 'Grazie, abbiamo ricevuto il tuo messaggio.',
], $args);
$uid = $p['anchor'] !== '' ? sanitize_key((string) $p['anchor']) : wp_unique_id('fc-');
$input = 'mt-2 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base';
$topics = $p['show_topics'] ? View::lines($p['topics']) : [];
$email = (string) $p['email'];
?>
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-16 lg:grid-cols-2" id="<?= esc_attr($uid) ?>">
    <div>
        <h2 class="text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <p class="mt-5 text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
        <dl class="mt-8 grid gap-4">
            <?php if ($email !== '') : ?><div class="card p-6"><dt class="text-sm font-semibold text-muted"><?php esc_html_e('Email', 'feesbee'); ?></dt><dd class="mt-1 text-xl font-bold"><a href="<?= esc_url('mailto:' . antispambot($email)) ?>" class="underline underline-offset-4"><?= esc_html(antispambot($email)) ?></a></dd></div><?php endif; ?>
            <?php if ($p['company'] !== '' || $p['address'] !== '') : ?><div class="card p-6"><dt class="text-sm font-semibold text-muted"><?php esc_html_e('Società', 'feesbee'); ?></dt><dd class="mt-1 font-semibold"><?= esc_html((string) $p['company']) ?></dd><?php if ($p['address'] !== '') : ?><dd class="text-stone-text"><?= esc_html((string) $p['address']) ?></dd><?php endif; ?></div><?php endif; ?>
        </dl>
    </div>
    <form action="<?= esc_url(Forms::action()) ?>" method="post" class="card grid gap-5 p-6 md:p-8">
        <?= Forms::hidden((string) $p['form_name'], $uid) ?>
        <div class="grid gap-5 sm:grid-cols-2">
            <div><label for="<?= esc_attr($uid) ?>-nome" class="block text-sm font-semibold"><?php esc_html_e('Nome', 'feesbee'); ?></label><input id="<?= esc_attr($uid) ?>-nome" name="nome" autocomplete="name" required class="<?= esc_attr($input) ?>"></div>
            <div><label for="<?= esc_attr($uid) ?>-email" class="block text-sm font-semibold"><?php esc_html_e('Email', 'feesbee'); ?></label><input id="<?= esc_attr($uid) ?>-email" name="email" type="email" autocomplete="email" required class="<?= esc_attr($input) ?>"></div>
        </div>
        <?php if ($p['show_phone']) : ?><div><label for="<?= esc_attr($uid) ?>-tel" class="block text-sm font-semibold"><?php esc_html_e('Telefono', 'feesbee'); ?> <span class="font-normal text-muted"><?php esc_html_e('(facoltativo)', 'feesbee'); ?></span></label><input id="<?= esc_attr($uid) ?>-tel" name="telefono" type="tel" autocomplete="tel" class="<?= esc_attr($input) ?>"></div><?php endif; ?>
        <?php if ($topics !== []) : ?><div><label for="<?= esc_attr($uid) ?>-arg" class="block text-sm font-semibold"><?php esc_html_e('Argomento', 'feesbee'); ?></label><select id="<?= esc_attr($uid) ?>-arg" name="argomento" class="<?= esc_attr($input) ?>"><?php foreach ($topics as $topic) : ?><option><?= esc_html($topic) ?></option><?php endforeach; ?></select></div><?php endif; ?>
        <div><label for="<?= esc_attr($uid) ?>-msg" class="block text-sm font-semibold"><?php esc_html_e('Messaggio', 'feesbee'); ?></label><textarea id="<?= esc_attr($uid) ?>-msg" name="messaggio" rows="5" required class="mt-2 w-full rounded-xl border border-line bg-white px-4 py-3 text-base"></textarea></div>
        <?php View::component('form-consent'); ?>
        <?= Forms::captcha() ?>
        <button type="submit" class="btn-dark justify-self-start"><?= esc_html((string) $p['button']) ?></button>
        <?= Forms::notice($uid, (string) $p['success']) ?>
    </form>
</section>
