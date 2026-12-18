<?php

/**
 * Sezione video-testimonial — testimonianza video con trascrizione breve.
 *
 * @var array<string, mixed> $args  video_url, poster, quote, name, role, transcript
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'video_url' => '',
    'poster' => 0,
    'quote' => '[Frase chiave della testimonianza.]',
    'name' => '[Nome]',
    'role' => '[Professione, città]',
    'transcript' => '[Trascrizione]',
], $args);
$poster = (int) $p['poster'] > 0 ? (string) wp_get_attachment_image_url((int) $p['poster'], 'large') : '';
?>
<section class="mx-auto grid max-w-7xl items-center gap-10 px-6 py-24 lg:grid-cols-[1.4fr_1fr]">
    <?php if ($p['video_url'] !== '') : ?>
        <div class="overflow-hidden rounded-[22px] bg-ink"><video class="aspect-video w-full" controls preload="none"<?= $poster !== '' ? ' poster="' . esc_url($poster) . '"' : '' ?>><source src="<?= esc_url((string) $p['video_url']) ?>" type="video/mp4"></video></div>
    <?php else : ?>
        <div class="flex aspect-video items-center justify-center rounded-[22px] bg-ink text-muted-dark"><?php esc_html_e('[Video testimonianza, con sottotitoli]', 'feesbee'); ?></div>
    <?php endif; ?>
    <div>
        <p class="text-honey-600" aria-hidden="true">★★★★★</p>
        <blockquote class="mt-4 text-2xl leading-snug font-bold">“<?= esc_html((string) $p['quote']) ?>”</blockquote>
        <p class="mt-6"><span class="font-semibold"><?= esc_html((string) $p['name']) ?></span> · <span class="text-muted"><?= esc_html((string) $p['role']) ?></span></p>
        <?php if ($p['transcript'] !== '') : ?>
            <details class="mt-6 text-sm text-stone-text"><summary class="cursor-pointer font-semibold text-ink"><?php esc_html_e('Leggi la trascrizione', 'feesbee'); ?></summary><?= View::paragraphs((string) $p['transcript'], 'mt-2') ?></details>
        <?php endif; ?>
    </div>
</section>
