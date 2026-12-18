<?php

/**
 * Sezione cookie-banner — interfaccia del banner cookie (solo grafica: collegala al tuo sistema
 * di consenso). Rifiuta ha lo stesso peso di Accetta. Nell'editor è mostrata in linea.
 *
 * @var array<string, mixed> $args  title, text, policy (link), reject, customize, accept, is_preview
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Cookie',
    'text' => 'Usiamo cookie tecnici e, con il tuo consenso, cookie di misurazione.',
    'policy' => null,
    'reject' => 'Rifiuta',
    'customize' => 'Personalizza',
    'accept' => 'Accetta',
    'is_preview' => false,
], $args);
$id = wp_unique_id('cb-title-');
$position = $p['is_preview'] ? 'relative my-6' : 'fixed inset-x-4 bottom-4 z-50';
?>
<div class="<?= esc_attr($position) ?> mx-auto max-w-3xl rounded-2xl border border-line bg-white p-5 shadow-[0_20px_60px_rgba(31,29,26,0.2)] md:p-6" role="dialog" aria-labelledby="<?= esc_attr($id) ?>" data-dismissible="fb-cookie">
    <p id="<?= esc_attr($id) ?>" class="font-bold"><?= esc_html((string) $p['title']) ?></p>
    <p class="mt-1 text-sm text-stone-text"><?= esc_html((string) $p['text']) ?> <?= View::button($p['policy'], 'font-semibold text-ink underline', 'Cookie Policy', home_url('/cookie-policy/')) ?></p>
    <div class="mt-4 flex flex-wrap gap-2">
        <button type="button" class="btn-outline min-h-11 flex-1" data-dismiss><?= esc_html((string) $p['reject']) ?></button>
        <?php if ($p['customize'] !== '') : ?><button type="button" class="btn-outline min-h-11 flex-1" data-dismiss><?= esc_html((string) $p['customize']) ?></button><?php endif; ?>
        <button type="button" class="btn-dark min-h-11 flex-1" data-dismiss><?= esc_html((string) $p['accept']) ?></button>
    </div>
</div>
