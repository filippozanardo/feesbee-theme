<?php

/**
 * Sezione author-box — riquadro autore a fine articolo (E-E-A-T per la SEO).
 * Vuoto = autore della pagina (nome, biografia, avatar e archivio di WordPress).
 *
 * @var array<string, mixed> $args  photo, name, bio, link
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'photo' => 0,
    'name' => '',
    'bio' => '',
    'link' => null,
], $args);
$authorId = (int) get_post_field('post_author', (int) get_the_ID());
$name = (string) $p['name'] ?: ($authorId > 0 ? (string) get_the_author_meta('display_name', $authorId) : '[Nome Cognome]');
$bio = (string) $p['bio'] ?: ($authorId > 0 ? (string) get_the_author_meta('description', $authorId) : '') ?: '[Ruolo e competenza in una riga.]';
$fallbackUrl = $authorId > 0 ? (string) get_author_posts_url($authorId) : '#';
?>
<section class="mx-auto max-w-3xl px-6 py-10">
    <div class="flex flex-wrap items-center gap-5 rounded-2xl border border-line bg-white p-6">
        <?php if ((int) $p['photo'] > 0) : ?>
            <?= View::image($p['photo'], '', 'size-16 shrink-0 rounded-full', 'thumbnail') ?>
        <?php elseif ($authorId > 0 && get_avatar_url($authorId)) : ?>
            <?= get_avatar($authorId, 64, '', '', ['class' => 'size-16 shrink-0 rounded-full']) ?>
        <?php else : ?>
            <span class="flex size-16 items-center justify-center rounded-full bg-sand text-xs text-muted">[foto]</span>
        <?php endif; ?>
        <div class="min-w-0 flex-1"><p class="text-sm text-muted"><?php esc_html_e('Scritto da', 'feesbee'); ?></p><p class="text-lg font-bold"><?= esc_html($name) ?></p><p class="text-stone-text"><?= esc_html($bio) ?></p></div>
        <?= View::button($p['link'], 'font-semibold underline underline-offset-4', 'Altri articoli', $fallbackUrl) ?>
    </div>
</section>
