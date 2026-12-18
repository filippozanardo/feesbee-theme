<?php

/**
 * Sezione cta-sticky-bar — barra fissa in fondo allo schermo, chiudibile (una per pagina).
 * Nell'editor è mostrata in linea.
 *
 * @var array<string, mixed> $args  text, note, cta, is_preview
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'text' => 'Prova Feesbee gratis per 30 giorni',
    'note' => '· da 4,99 € al mese',
    'cta' => null,
    'is_preview' => false,
], $args);
$position = $p['is_preview'] ? 'relative' : 'fixed inset-x-0 bottom-0 z-40';
?>
<div class="<?= esc_attr($position) ?> border-t border-line bg-white/95 px-4 py-3 shadow-[0_-10px_30px_rgba(31,29,26,0.08)] backdrop-blur"<?= $p['is_preview'] ? '' : ' data-sticky-cta' ?>>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
        <p class="text-sm font-semibold md:text-base"><?= esc_html((string) $p['text']) ?> <?php if ($p['note'] !== '') : ?><span class="hidden font-normal text-muted sm:inline"><?= esc_html((string) $p['note']) ?></span><?php endif; ?></p>
        <div class="flex items-center gap-2">
            <?= View::button($p['cta'], 'btn-primary min-h-11 px-5', 'Inizia ora', Settings::registerUrl()) ?>
            <button type="button" class="flex size-11 items-center justify-center rounded-full hover:bg-sand" aria-label="<?= esc_attr__('Chiudi la barra', 'feesbee') ?>" data-sticky-close><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </div>
    </div>
</div>
