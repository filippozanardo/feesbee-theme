<?php

/**
 * Sezione hero-video — hero centrato con video demo in loop e pulsante "Guarda la demo"
 * (apre il dialog con audio).
 *
 * @var array<string, mixed> $args  badge, title, text, primary, demo_label, points, video_url, poster (id), fallback
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'badge' => 'Per forfettari, professionisti e PMI',
    'title' => 'Fatture elettroniche giuste al *primo invio*.',
    'text' => "Crei la fattura, Feesbee la controlla e la invia allo SDI, poi ti dice com'è andata. Clienti, documenti e imposte in un unico pannello.",
    'primary' => null,
    'demo_label' => 'Guarda la demo',
    'points' => "30 giorni gratis\nNessuna carta richiesta\nImportiamo i tuoi dati",
    'video_url' => 'https://feesbee.com/wp-content/uploads/2026/03/demo.mp4',
    'poster' => 0,
    'fallback' => '[Fallback se il video non carica: screenshot o mockup HTML del pannello]',
], $args);
$poster = (int) $p['poster'] > 0 ? (string) wp_get_attachment_image_url((int) $p['poster'], 'full') : 'https://feesbee.com/wp-content/uploads/2026/04/hero-image.png';
$play = '<svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>';
?>
<section class="mx-auto max-w-7xl px-6 pt-16 text-center md:pt-24">
    <?php if ($p['badge'] !== '') : ?>
        <p class="inline-flex rounded-full bg-honey-100 px-3.5 py-1.5 text-sm font-semibold text-honey-800"><?= esc_html((string) $p['badge']) ?></p>
    <?php endif; ?>
    <h1 class="mx-auto mt-6 max-w-4xl text-5xl leading-[1.02] font-extrabold md:text-7xl"><?= View::headline((string) $p['title']) ?></h1>
    <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl"><?= esc_html((string) $p['text']) ?></p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <?= View::button($p['primary'], 'btn-primary h-14 px-7 text-[17px]', 'Prova gratis 30 giorni', Settings::registerUrl()) ?>
        <?php if ($p['demo_label'] !== '') : ?>
            <button type="button" class="btn-outline h-14 px-7 text-[17px]" data-video-open><?= $play ?> <?= esc_html((string) $p['demo_label']) ?></button>
        <?php endif; ?>
    </div>
    <ul class="mt-5 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm text-muted">
        <?php foreach (View::lines($p['points']) as $point) : ?><li>✓ <?= esc_html($point) ?></li><?php endforeach; ?>
    </ul>
    <div data-brut class="mx-auto mt-12 mb-24 max-w-6xl overflow-hidden rounded-[22px] border border-line bg-white text-left shadow-[0_40px_100px_rgba(31,29,26,0.14)]">
        <div class="flex items-center gap-2 border-b border-line bg-sand px-4 py-3" aria-hidden="true">
            <span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span>
            <span class="ml-3 rounded-md bg-white px-3 py-1 text-xs text-muted">app.feesbee.com</span>
        </div>
        <div class="relative aspect-[16/9] bg-sand-2">
            <div class="absolute inset-0 flex items-center justify-center p-8 text-center text-muted"><?= esc_html((string) $p['fallback']) ?></div>
            <?php if ($p['video_url'] !== '') : ?>
                <video class="absolute inset-0 size-full object-cover" autoplay muted loop playsinline preload="metadata" poster="<?= esc_url($poster) ?>" data-hero-video>
                    <source src="<?= esc_url((string) $p['video_url']) ?>" type="video/mp4">
                </video>
                <button type="button" class="absolute right-4 bottom-4 flex min-h-11 items-center gap-2 rounded-full bg-ink/90 px-4 text-sm font-semibold text-white hover:bg-ink" data-video-open>
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
                    <?php esc_html_e('Guarda con audio', 'feesbee'); ?>
                </button>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php View::component('video-dialog', ['video' => (string) $p['video_url'], 'poster' => $poster]); ?>
