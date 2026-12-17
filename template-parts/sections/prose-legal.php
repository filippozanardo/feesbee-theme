<?php

/**
 * Sezione prose-legal — testo legale (privacy, cookie, termini) con data di aggiornamento.
 * Data: dal blocco, altrimenti l'ultima modifica della pagina.
 *
 * @var array<string, mixed> $args  content (html), updated (Ymd)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'content' => '<h2>1. [Titolo della sezione]</h2><p>[Testo legale fornito dal consulente.]</p><h2>2. [Titolo della sezione]</h2><p>[Testo.]</p><ul><li>[Voce]</li><li>[Voce]</li></ul>',
    'updated' => '',
], $args);
$postId = (int) get_the_ID();
$time = $p['updated'] !== '' ? (strtotime((string) $p['updated']) ?: 0) : ($postId > 0 ? (int) get_post_modified_time('U', false, $postId) : 0);
?>
<article class="mx-auto max-w-3xl px-6 pb-24">
    <?php if ($time > 0) : ?><p class="text-sm text-muted"><?php esc_html_e('Ultimo aggiornamento:', 'feesbee'); ?> <time datetime="<?= esc_attr(wp_date('Y-m-d', $time)) ?>"><?= esc_html(wp_date((string) get_option('date_format'), $time)) ?></time></p><?php endif; ?>
    <div class="prose prose-feesbee mt-8 max-w-none"><?= wp_kses_post((string) $p['content']) ?></div>
</article>
