<?php

/**
 * Dialog del video demo: serve a tutti i pulsanti [data-video-open] della pagina (una volta per pagina).
 *
 * @var array<string, mixed> $args  video (URL), poster (URL)
 */

declare(strict_types=1);

use Feesbee\Support\View;

if (!empty($GLOBALS['feesbee_video_dialog'])) {
    return;
}
$GLOBALS['feesbee_video_dialog'] = true;

$props = View::props(['video' => '', 'poster' => ''], $args);
?>
<dialog class="m-auto w-[min(1100px,calc(100vw-32px))] rounded-2xl bg-ink p-0 backdrop:bg-ink/80" data-video-dialog aria-label="<?= esc_attr__('Demo di Feesbee', 'feesbee') ?>">
    <div class="flex justify-end p-2"><button type="button" class="flex size-11 items-center justify-center rounded-full text-white hover:bg-ink-700" aria-label="<?= esc_attr__('Chiudi la demo', 'feesbee') ?>" data-video-close>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div>
    <video class="aspect-video w-full" controls preload="none"<?= $props['poster'] !== '' ? ' poster="' . esc_url((string) $props['poster']) . '"' : '' ?> data-modal-video>
        <source src="<?= esc_url((string) $props['video']) ?>" type="video/mp4">
    </video>
</dialog>
