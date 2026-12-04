<?php

/**
 * Selettore di stile per i visitatori (come nella libreria): normale / neobrutale leggero / pesante.
 * Si nasconde da Impostazioni Feesbee → Aspetto. Logica: assets/js/modules/style.js;
 * la scelta salvata viene riapplicata in <head> da Feesbee\Setup\ColorScheme.
 */

declare(strict_types=1);

use Feesbee\Support\Settings;

if (!Settings::styleSwitcher()) {
    return;
}

// Stile di partenza (quello scelto nelle impostazioni), usato finché il visitatore non ne sceglie un altro.
$feesbeeDefault = match (Settings::styleClass()) {
    'brut-light' => 'light',
    'brut-heavy' => 'heavy',
    default => 'normal',
};
$feesbeeStyles = [
    'normal' => __('Normale', 'feesbee'),
    'light' => __('Neobrutale leggero', 'feesbee'),
    'heavy' => __('Pesante', 'feesbee'),
];
?>
<div class="fixed bottom-4 left-4 z-50 flex items-center gap-1 rounded-full border border-line bg-white p-1 text-sm shadow-[0_10px_30px_rgba(31,29,26,0.15)]" role="group" aria-label="<?= esc_attr__('Stile del sito', 'feesbee') ?>" data-style-switcher data-default-style="<?= esc_attr($feesbeeDefault) ?>">
    <span class="px-2 font-semibold text-muted"><?php esc_html_e('Stile', 'feesbee'); ?></span>
    <?php foreach ($feesbeeStyles as $feesbeeKey => $feesbeeLabel) : ?>
        <button type="button" class="min-h-9 rounded-full px-3 font-semibold aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="<?= $feesbeeKey === $feesbeeDefault ? 'true' : 'false' ?>" data-style="<?= esc_attr($feesbeeKey) ?>"><?= esc_html($feesbeeLabel) ?></button>
    <?php endforeach; ?>
</div>
