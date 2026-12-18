<?php

/**
 * Sezione deadlines — scadenzario fiscale del mese. Aggiorna ogni mese da fonti ufficiali.
 *
 * @var array<string, mixed> $args  title, archive, items (list<array{day, month, title, who, tag, tag_style}>), note
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Scadenze di [mese anno]',
    'archive' => null,
    'items' => [
        ['day' => '[16]', 'month' => '[mese]', 'title' => '[Adempimento]', 'who' => '[Chi riguarda]', 'tag' => '[Tutti / Forfettari]', 'tag_style' => 'honey'],
        ['day' => '[30]', 'month' => '[mese]', 'title' => '[Adempimento]', 'who' => '[Chi riguarda]', 'tag' => '[Ordinario]', 'tag_style' => 'sand'],
    ],
    'note' => 'Verifica sempre con il tuo commercialista. Fonte: [Agenzia delle Entrate].',
], $args);
?>
<section class="mx-auto max-w-5xl px-6 py-16">
    <div class="flex flex-wrap items-end justify-between gap-4"><h2 class="text-3xl font-bold md:text-4xl"><?= View::headline((string) $p['title']) ?></h2><?= View::button($p['archive'], 'font-semibold underline underline-offset-4', 'Mesi precedenti', '#') ?></div>
    <ol class="mt-8 space-y-3">
        <?php foreach ((array) $p['items'] as $item) : ?>
            <li class="grid gap-4 rounded-2xl border border-line bg-white p-5 sm:grid-cols-[90px_1fr_auto] sm:items-center">
                <p class="text-center"><span class="block text-3xl font-extrabold"><?= esc_html((string) ($item['day'] ?? '')) ?></span><span class="text-sm text-muted"><?= esc_html((string) ($item['month'] ?? '')) ?></span></p>
                <div><p class="font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></p><p class="text-sm text-stone-text"><?= esc_html((string) ($item['who'] ?? '')) ?></p></div>
                <?php if (!empty($item['tag'])) : ?><span class="<?= esc_attr(($item['tag_style'] ?? 'honey') === 'sand' ? 'pill bg-sand text-stone-text' : 'pill bg-honey-100 text-honey-800') ?>"><?= esc_html((string) $item['tag']) ?></span><?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
    <?php if ($p['note'] !== '') : ?><p class="mt-4 text-sm text-muted"><?= esc_html((string) $p['note']) ?></p><?php endif; ?>
</section>
