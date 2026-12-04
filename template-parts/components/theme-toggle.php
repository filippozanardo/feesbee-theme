<?php

/**
 * Pulsante tema chiaro/scuro (come nella libreria). Si nasconde da Impostazioni Feesbee → Aspetto.
 * Logica: assets/js/modules/theme.js; script anti-lampo: Feesbee\Setup\ColorScheme.
 *
 * @var array<string, mixed> $args  variant: "icon" (sole/luna nell'header) | "switch" (interruttore nel menu mobile)
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

if (!Settings::darkModeToggle()) {
    return;
}

$props = View::props(['variant' => 'icon'], $args ?? []);
$labelDark = __('Tema scuro', 'feesbee');
$labelLight = __('Tema chiaro', 'feesbee');
?>
<?php if ($props['variant'] === 'switch') : ?>
<button type="button" class="flex min-h-14 w-full items-center justify-between border-b border-line font-semibold" aria-pressed="false" data-theme-toggle><span><?= esc_html($labelDark) ?></span><span class="relative h-7 w-12 rounded-full bg-sand-2 transition-colors dark:bg-honey-500" aria-hidden="true"><span class="absolute top-1 left-1 size-5 rounded-full bg-ink shadow transition-transform dark:translate-x-5 dark:bg-on-honey"></span></span></button>
<?php else : ?>
<button type="button" class="flex size-11 items-center justify-center rounded-full hover:bg-sand" aria-label="<?= esc_attr($labelDark) ?>" data-label-dark="<?= esc_attr($labelDark) ?>" data-label-light="<?= esc_attr($labelLight) ?>" aria-pressed="false" title="<?= esc_attr__('Tema chiaro / scuro', 'feesbee') ?>" data-theme-toggle><svg class="size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg><svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg></button>
<?php endif; ?>
