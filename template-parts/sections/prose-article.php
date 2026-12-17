<?php

/**
 * Sezione prose-article — corpo di un articolo o guida con indice laterale, testo tipografico e autore.
 * L'indice si costruisce dai titoli H2 del testo. Autore e data: dal blocco, altrimenti dalla pagina.
 *
 * @var array<string, mixed> $args  content (html), toc_title, show_toc, author, updated (Ymd), show_author
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'content' => "<p class=\"lead\">[Paragrafo d'apertura: il problema in due frasi e cosa trova chi legge.]</p>"
        . '<h2>Perché una fattura viene scartata</h2><p>[Testo. Usa paragrafi brevi, elenchi e tabelle quando aiutano.]</p><ul><li>[Punto]</li><li>[Punto]</li><li>[Punto]</li></ul>'
        . '<h2>Cosa fare subito</h2><p>[Testo.]</p><blockquote>[Nota importante o citazione normativa.]</blockquote>'
        . '<h2>Come evitarlo la prossima volta</h2><p>[Testo.]</p>',
    'toc_title' => 'In questa guida',
    'show_toc' => true,
    'author' => '',
    'updated' => '',
    'show_author' => true,
], $args);

$toc = [];
$content = (string) preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/is', static function (array $m) use (&$toc): string {
    $text = trim(wp_strip_all_tags($m[2]));
    preg_match('/\sid="([^"]+)"/', $m[1], $existing);
    $id = $existing[1] ?? sanitize_title($text);
    $toc[] = ['id' => $id, 'text' => $text];

    return isset($existing[1]) ? $m[0] : '<h2 id="' . esc_attr($id) . '"' . $m[1] . '>' . $m[2] . '</h2>';
}, (string) $p['content']);
$showToc = $p['show_toc'] && count($toc) > 1;

$postId = (int) get_the_ID();
$author = (string) $p['author'];
if ($author === '' && $postId > 0) {
    $author = (string) get_the_author_meta('display_name', (int) get_post_field('post_author', $postId));
}
$author = $author !== '' ? $author : '[Autore]';
$initials = mb_strtoupper(implode('', array_map(static fn (string $w): string => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($author, '[] ')) ?: [], 0, 2))));
$time = $p['updated'] !== '' ? (strtotime((string) $p['updated']) ?: 0) : ($postId > 0 ? (int) get_post_modified_time('U', false, $postId) : 0);
?>
<article class="<?= esc_attr('mx-auto grid max-w-7xl gap-12 px-6 pb-20' . ($showToc ? ' lg:grid-cols-[220px_1fr]' : '')) ?>">
    <?php if ($showToc) : ?>
        <nav aria-label="<?php esc_attr_e('Indice', 'feesbee'); ?>" class="hidden text-sm lg:sticky lg:top-28 lg:block lg:self-start">
            <p class="font-bold"><?= esc_html((string) $p['toc_title']) ?></p>
            <ol class="mt-4 space-y-2 text-stone-text"><?php foreach ($toc as $item) : ?><li><a href="#<?= esc_attr($item['id']) ?>" class="hover:text-ink"><?= esc_html($item['text']) ?></a></li><?php endforeach; ?></ol>
        </nav>
    <?php endif; ?>
    <div class="<?= esc_attr('prose prose-lg prose-feesbee max-w-3xl' . ($showToc ? '' : ' mx-auto')) ?>">
        <?= wp_kses_post($content) ?>
        <?php if ($p['show_author']) : ?>
            <div class="not-prose mt-10 flex items-center gap-4 border-t border-line pt-6">
                <span class="flex size-12 items-center justify-center rounded-full bg-ink font-extrabold text-honey-400" aria-hidden="true"><?= esc_html($initials) ?></span>
                <div><p class="font-semibold"><?= esc_html($author) ?></p><?php if ($time > 0) : ?><p class="text-sm text-muted"><?php esc_html_e('Aggiornato il', 'feesbee'); ?> <time datetime="<?= esc_attr(wp_date('Y-m-d', $time)) ?>"><?= esc_html(wp_date((string) get_option('date_format'), $time)) ?></time></p><?php endif; ?></div>
            </div>
        <?php endif; ?>
    </div>
</article>
