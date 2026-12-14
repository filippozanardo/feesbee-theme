<?php

/**
 * Sezione cta-band — banda scura con titolo e due pulsanti. Chiusura standard di ogni pagina.
 *
 * @var array<string, mixed> $args  title (*parola* = evidenziatore), text, primary, secondary
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$props = View::props([
    'title' => 'La *prossima fattura* falla con Feesbee.',
    'text' => '30 giorni gratis con tutte le funzioni. Se non rinnovi, i tuoi documenti restano tuoi.',
    'primary' => null,
    'secondary' => null,
], $args);
$primary = View::link($props['primary']) ?? ['url' => Settings::registerUrl(), 'title' => 'Prova gratis 30 giorni', 'target' => ''];
$secondary = View::link($props['secondary']) ?? ['url' => home_url('/prezzi/'), 'title' => 'Vedi i prezzi', 'target' => ''];
?>
<section class="px-6 py-24">
    <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[28px] bg-ink px-8 py-16 text-center text-paper md:py-20">
        <?php View::component('bee-mark', ['class' => 'pointer-events-none absolute -right-8 -bottom-24 h-96 w-auto fill-honey-500 opacity-[.07]']); ?>
        <h2 class="mx-auto max-w-3xl text-4xl leading-[1.05] font-extrabold md:text-6xl"><?= View::headline((string) $props['title'], dark: true) ?></h2>
        <?php if ($props['text'] !== '') : ?>
            <p class="mx-auto mt-4 max-w-xl text-lg text-muted-dark"><?= esc_html((string) $props['text']) ?></p>
        <?php endif; ?>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="<?= esc_url($primary['url']) ?>" class="btn-primary h-14 px-8 text-[17px]"<?= View::linkAttrs($primary) ?>><?= esc_html($primary['title']) ?></a>
            <a href="<?= esc_url($secondary['url']) ?>" class="btn h-14 border-[1.5px] border-ink-700 px-8 text-[17px] text-paper hover:border-paper"<?= View::linkAttrs($secondary) ?>><?= esc_html($secondary['title']) ?></a>
        </div>
    </div>
</section>
