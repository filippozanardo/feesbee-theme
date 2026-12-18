<?php

/**
 * Sezione announcement-bar — barra sottile per novità o promozioni (mettila come primo blocco della pagina).
 *
 * @var array<string, mixed> $args  label, text, link
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'label' => 'Novità',
    'text' => "[Testo dell'annuncio: es. nuova funzione o promo]",
    'link' => null,
], $args);
?>
<div class="bg-ink px-4 py-2.5 text-center text-sm text-paper">
    <?php if ($p['label'] !== '') : ?><span class="pill mr-2 bg-honey-500 text-on-honey"><?= esc_html((string) $p['label']) ?></span><?php endif; ?><?= esc_html((string) $p['text']) ?> <?= View::button($p['link'], 'ml-1 font-semibold text-honey-400 underline underline-offset-4', 'Scopri di più', '#') ?>
</div>
