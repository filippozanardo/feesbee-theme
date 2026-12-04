<?php

/**
 * Footer ridotto (sezione "footer-minimal"): solo note legali, per le landing.
 */

declare(strict_types=1);

use Feesbee\Navigation\Menu;
use Feesbee\Support\Settings;
?>
<footer class="border-t border-line px-6 py-8 text-sm text-muted">
    <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-4">
        <span>© <?= esc_html(wp_date('Y')) ?> <?= esc_html(Settings::companyLine()) ?></span>
        <span class="flex gap-5">
            <?php foreach (Menu::tree('legal') as $link) : ?>
                <a href="<?= esc_url($link->url) ?>" class="hover:text-ink"<?= $link->linkAttrs() ?>><?= esc_html($link->title) ?></a>
            <?php endforeach; ?>
        </span>
    </div>
</footer>
