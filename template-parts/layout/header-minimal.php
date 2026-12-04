<?php

/**
 * Header ridotto (sezione "header-minimal"): logo e link di accesso, per le landing di campagna
 * (meno vie di fuga: la CTA è nella pagina).
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;
?>
<header class="border-b border-line bg-paper" data-header>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-4">
        <a href="<?= esc_url(home_url('/')) ?>" class="flex items-center gap-2.5 text-[22px] font-extrabold" aria-label="<?= esc_attr(get_bloginfo('name')) ?>, home">
            <?php View::component('logo'); ?>
        </a>
        <div class="flex items-center gap-2">
            <?php View::component('theme-toggle'); ?>
            <a href="<?= esc_url(Settings::loginUrl()) ?>" class="font-semibold underline underline-offset-4"><?php esc_html_e('Hai già un account? Accedi', 'feesbee'); ?></a>
        </div>
    </div>
</header>
