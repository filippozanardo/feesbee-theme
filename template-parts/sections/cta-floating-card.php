<?php

/**
 * Sezione cta-floating-card — piccola scheda fissa in basso a destra, chiudibile. Nell'editor è in linea.
 *
 * @var array<string, mixed> $args  title, text, cta, is_preview
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Ti serve una mano a scegliere?',
    'text' => 'Prenota 20 minuti con chi sviluppa Feesbee.',
    'cta' => null,
    'is_preview' => false,
], $args);
$position = $p['is_preview'] ? 'relative my-6 ml-auto mr-6' : 'fixed right-4 bottom-4 z-40';
?>
<aside class="<?= esc_attr($position) ?> w-[min(340px,calc(100vw-32px))] rounded-2xl border border-line bg-white p-5 shadow-[0_20px_50px_rgba(31,29,26,0.15)]" data-dismissible="fb-float">
    <button type="button" class="absolute top-2 right-2 flex size-10 items-center justify-center rounded-full hover:bg-sand" aria-label="<?= esc_attr__('Chiudi', 'feesbee') ?>" data-dismiss><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    <p class="pr-8 font-bold"><?= esc_html((string) $p['title']) ?></p>
    <p class="mt-1 text-sm text-stone-text"><?= esc_html((string) $p['text']) ?></p>
    <?= View::button($p['cta'], 'btn-dark mt-4 min-h-11 w-full', 'Prenota una demo', home_url('/demo/')) ?>
</aside>
