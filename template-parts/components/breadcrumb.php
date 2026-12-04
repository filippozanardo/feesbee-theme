<?php

/**
 * Percorso semplice: Home / [genitori della pagina] / pagina corrente.
 * Se usi Yoast o Rank Math, sostituiscilo con il loro breadcrumb (stesse classi).
 *
 * @var array<string, mixed> $args  current: testo della voce corrente
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props(['current' => wp_get_document_title()], $args ?? []);
$ancestors = is_page() ? array_reverse(get_post_ancestors((int) get_queried_object_id())) : [];
?>
<nav aria-label="<?= esc_attr__('Percorso', 'feesbee') ?>" class="text-sm text-muted">
    <ol class="flex flex-wrap gap-2">
        <li><a href="<?= esc_url(home_url('/')) ?>" class="hover:text-ink">Home</a></li>
        <?php foreach ($ancestors as $ancestorId) : ?>
            <li aria-hidden="true">/</li>
            <li><a href="<?= esc_url((string) get_permalink($ancestorId)) ?>" class="hover:text-ink"><?= esc_html(get_the_title($ancestorId)) ?></a></li>
        <?php endforeach; ?>
        <li aria-hidden="true">/</li>
        <li aria-current="page" class="text-ink"><?= esc_html((string) $props['current']) ?></li>
    </ol>
</nav>
