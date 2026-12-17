<?php

/**
 * Sezione features-tabs — tour a schede su fondo scuro (tastiera: frecce sinistra/destra).
 *
 * @var array<string, mixed> $args  title, tabs (list<array{tab, title, text, image}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'title' => 'Dalla bozza alla consegna, in *quattro passi*.',
    'tabs' => [
        ['tab' => '1 · Crea', 'title' => 'Scrivi la fattura come una mail', 'text' => 'Scegli il cliente, aggiungi le righe dal catalogo: IVA, bollo e totali si calcolano mentre scrivi.', 'image' => 0],
        ['tab' => '2 · Controlla', 'title' => 'Controlla prima di inviare', 'text' => "Totali, IVA, bollo e dati del cliente sotto gli occhi prima dell'invio. [Controllo AI: quando è pronto]", 'image' => 0],
        ['tab' => '3 · Invia', 'title' => 'Un clic e va allo SDI', 'text' => 'Feesbee invia la fattura e segue ogni notifica. Se viene scartata, ti spiega perché.', 'image' => 0],
    ],
], $args);
$uid = wp_unique_id('ft-');
$tabs = array_values((array) $p['tabs']);
?>
<section class="bg-ink px-6 py-24 text-paper">
    <div class="mx-auto max-w-7xl">
        <h2 class="max-w-3xl text-4xl leading-[1.05] font-bold md:text-5xl"><?= View::headline((string) $p['title'], dark: true) ?></h2>
        <div class="mt-10 flex flex-wrap gap-2" role="tablist" aria-label="<?= esc_attr(wp_strip_all_tags(str_replace('*', '', (string) $p['title']))) ?>">
            <?php foreach ($tabs as $i => $tab) : ?>
                <button type="button" role="tab" id="<?= esc_attr("{$uid}-tab-{$i}") ?>" aria-controls="<?= esc_attr("{$uid}-panel-{$i}") ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i > 0 ? ' tabindex="-1"' : '' ?> class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab><?= esc_html((string) ($tab['tab'] ?? '')) ?></button>
            <?php endforeach; ?>
        </div>
        <?php foreach ($tabs as $i => $tab) : ?>
            <div id="<?= esc_attr("{$uid}-panel-{$i}") ?>" role="tabpanel" aria-labelledby="<?= esc_attr("{$uid}-tab-{$i}") ?>"<?= $i > 0 ? ' hidden' : '' ?> class="mt-8 grid items-center gap-10 lg:grid-cols-2">
                <div><h3 class="text-3xl font-bold"><?= esc_html((string) ($tab['title'] ?? '')) ?></h3><p class="mt-4 text-lg leading-relaxed text-muted-dark"><?= esc_html((string) ($tab['text'] ?? '')) ?></p></div>
                <?= View::image($tab['image'] ?? 0, sprintf('[Screenshot passo %d]', $i + 1), 'aspect-[4/3] rounded-2xl bg-ink-800! text-muted-dark') ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>
