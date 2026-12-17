<?php

/**
 * Sezione changelog — novità con data ed etichetta, per la pagina "Novità".
 * Voci dal blocco; se vuoto, dal CPT "novita" (titolo, riassunto, immagine in evidenza); altrimenti quelle della libreria.
 *
 * @var array<string, mixed> $args  items (list<array{date, label, title, text, image}>), limit
 */

declare(strict_types=1);

use Feesbee\PostTypes\Novita;
use Feesbee\Support\View;

$p = View::props([
    'items' => [],
    'limit' => 10,
], $args);
$items = [];
foreach ((array) $p['items'] as $item) {
    $time = strtotime((string) ($item['date'] ?? '')) ?: 0;
    $items[] = ['time' => $time, 'label' => (string) ($item['label'] ?? 'nuovo'), 'title' => (string) ($item['title'] ?? ''), 'text' => (string) ($item['text'] ?? ''), 'image' => (int) ($item['image'] ?? 0), 'placeholder' => ''];
}
if ($items === []) {
    foreach (get_posts(['post_type' => Novita::NAME, 'posts_per_page' => max(1, (int) $p['limit']), 'no_found_rows' => true]) as $entry) {
        $items[] = ['time' => (int) get_post_time('U', false, $entry), 'label' => 'nuovo', 'title' => get_the_title($entry), 'text' => get_the_excerpt($entry), 'image' => (int) get_post_thumbnail_id($entry), 'placeholder' => ''];
    }
}
if ($items === []) {
    $items = [
        ['time' => 0, 'date' => '[1 dicembre 2026]', 'label' => 'nuovo', 'title' => '[Nome della novità]', 'text' => '[Cosa cambia per chi usa Feesbee, in due o tre frasi.]', 'image' => 0, 'placeholder' => '[Screenshot o GIF]'],
        ['time' => 0, 'date' => '[15 novembre 2026]', 'label' => 'migliorato', 'title' => '[Miglioramento]', 'text' => '[Descrizione breve.]', 'image' => 0, 'placeholder' => ''],
        ['time' => 0, 'date' => '[1 novembre 2026]', 'label' => 'corretto', 'title' => '[Correzione]', 'text' => '[Descrizione breve.]', 'image' => 0, 'placeholder' => ''],
    ];
}
$labels = [
    'nuovo' => ['Nuovo', 'bg-honey-100 text-honey-800', 'bg-honey-500'],
    'migliorato' => ['Migliorato', 'bg-ok-bg text-ok-fg', 'bg-ink'],
    'corretto' => ['Corretto', 'bg-sand text-stone-text', 'bg-line'],
];
$last = count($items) - 1;
?>
<section class="mx-auto max-w-3xl px-6 pb-20">
    <ol class="relative border-l-2 border-line">
        <?php foreach ($items as $i => $item) :
            [$label, $pill, $dot] = $labels[$item['label']] ?? $labels['nuovo'];
            ?>
            <li class="<?= esc_attr($i === $last ? 'relative pl-8' : 'relative pb-12 pl-8') ?>">
                <span class="<?= esc_attr('absolute top-1.5 -left-[9px] size-4 rounded-full border-4 border-paper ' . $dot) ?>"></span>
                <p class="text-sm text-muted"><?php if ($item['time'] > 0) : ?><time datetime="<?= esc_attr(wp_date('Y-m-d', $item['time'])) ?>"><?= esc_html(wp_date((string) get_option('date_format'), $item['time'])) ?></time><?php else : ?><?= esc_html((string) ($item['date'] ?? '')) ?><?php endif; ?> · <span class="<?= esc_attr('pill ' . $pill) ?>"><?= esc_html($label) ?></span></p>
                <h2 class="mt-2 text-2xl font-bold"><?= esc_html($item['title']) ?></h2>
                <?php if ($item['text'] !== '') : ?><p class="mt-3 leading-relaxed text-stone-text"><?= esc_html($item['text']) ?></p><?php endif; ?>
                <?php if ($item['image'] > 0 || $item['placeholder'] !== '') : ?><div class="mt-5"><?= View::image($item['image'], $item['placeholder'], 'aspect-[16/9] rounded-xl border border-line', 'large') ?></div><?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
