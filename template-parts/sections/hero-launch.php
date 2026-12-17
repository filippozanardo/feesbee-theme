<?php

/**
 * Sezione hero-launch — annuncio di una novità del prodotto: etichetta, titolo, video o immagine.
 *
 * @var array<string, mixed> $args  badge, badge_link, title, text, image, video_url
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'badge' => 'Nuovo',
    'badge_link' => null,
    'title' => '[Titolo del lancio: il beneficio in una frase]',
    'text' => '[Cosa cambia per chi usa Feesbee, in due righe.]',
    'image' => 0,
    'video_url' => '',
], $args);
$badgeLink = View::link($p['badge_link']) ?? ['url' => home_url('/novita/'), 'title' => '[Nome della novità]', 'target' => ''];
?>
<section class="bg-honey-50 px-6 pt-16 pb-20 md:pt-24">
    <div class="mx-auto max-w-5xl text-center">
        <a href="<?= esc_url($badgeLink['url']) ?>" class="inline-flex items-center gap-2 rounded-full border border-honey-300 bg-white py-1 pr-4 pl-1 text-sm font-semibold hover:border-ink"<?= View::linkAttrs($badgeLink) ?>><span class="pill bg-honey-500 text-on-honey"><?= esc_html((string) $p['badge']) ?></span><?= esc_html($badgeLink['title']) ?> →</a>
        <h1 class="mt-6 text-5xl leading-[1.02] font-extrabold md:text-6xl"><?= View::headline((string) $p['title']) ?></h1>
        <p class="mx-auto mt-5 max-w-2xl text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
        <div data-brut class="mx-auto mt-10 max-w-4xl overflow-hidden rounded-[22px] border border-line bg-white">
            <?php if ($p['video_url'] !== '') : ?>
                <video class="aspect-video w-full" controls preload="metadata"<?= (int) $p['image'] > 0 ? ' poster="' . esc_url((string) wp_get_attachment_image_url((int) $p['image'], 'large')) . '"' : '' ?>><source src="<?= esc_url((string) $p['video_url']) ?>"></video>
            <?php else : ?>
                <?= View::image($p['image'], '[Video o GIF della novità]', 'aspect-video bg-white!') ?>
            <?php endif; ?>
        </div>
    </div>
</section>
