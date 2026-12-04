<?php

/**
 * Header ridotto (sezione "header-minimal"): solo logo e CTA, per le landing di campagna.
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;
?>
<header class="border-b border-line bg-paper" data-header>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-4">
        <a href="<?= esc_url(home_url('/')) ?>" class="flex items-center" aria-label="<?= esc_attr(get_bloginfo('name')) ?>, home">
            <?php View::component('logo'); ?>
        </a>
        <a href="<?= esc_url(Settings::registerUrl()) ?>" class="btn-primary"><?= esc_html(Settings::ctaLabel()) ?></a>
    </div>
</header>
