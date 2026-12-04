<?php

/**
 * Paginazione degli archivi (stile article-list).
 */

declare(strict_types=1);

$links = paginate_links([
    'type' => 'array',
    'prev_text' => '←<span class="sr-only"> ' . esc_html__('Precedente', 'feesbee') . '</span>',
    'next_text' => '<span class="sr-only">' . esc_html__('Successiva', 'feesbee') . ' </span>→',
]);
if (!is_array($links) || $links === []) {
    return;
}
?>
<nav aria-label="<?= esc_attr__('Paginazione', 'feesbee') ?>">
    <ul class="flex flex-wrap items-center justify-center gap-2">
        <?php foreach ($links as $link) : ?>
            <li class="[&>*]:flex [&>*]:size-11 [&>*]:items-center [&>*]:justify-center [&>*]:rounded-full [&>*]:font-semibold [&>a:hover]:bg-sand [&>.current]:bg-ink [&>.current]:text-white"><?= wp_kses_post($link) ?></li>
        <?php endforeach; ?>
    </ul>
</nav>
