<?php

/**
 * Sezione breadcrumb-bar — percorso a tutta larghezza (Home / genitori / pagina), sotto l'header
 * quando l'hero non lo include.
 *
 * @var array<string, mixed> $args  current (testo della voce corrente; vuoto = titolo della pagina)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props(['current' => get_the_title()], $args);
$ancestors = array_reverse(get_post_ancestors((int) get_the_ID()));
?>
<nav aria-label="<?= esc_attr__('Percorso', 'feesbee') ?>" class="border-b border-line bg-white px-6 py-3 text-sm text-muted">
    <ol class="mx-auto flex max-w-7xl flex-wrap gap-2">
        <li><a href="<?= esc_url(home_url('/')) ?>" class="hover:text-ink">Home</a></li>
        <?php foreach ($ancestors as $ancestorId) : ?>
            <li aria-hidden="true">/</li>
            <li><a href="<?= esc_url((string) get_permalink($ancestorId)) ?>" class="hover:text-ink"><?= esc_html(get_the_title($ancestorId)) ?></a></li>
        <?php endforeach; ?>
        <li aria-hidden="true">/</li>
        <li aria-current="page" class="text-ink"><?= esc_html((string) $p['current']) ?></li>
    </ol>
</nav>
