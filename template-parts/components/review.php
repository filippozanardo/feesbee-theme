<?php

/**
 * Componente review — stelle, citazione, nome e ruolo. Usato da reviews e reviews-carousel.
 *
 * @var array<string, mixed> $args  item (array{text, name, role, stars}), class, quote, tag ('figure'|'li')
 */

declare(strict_types=1);

$item = (array) ($args['item'] ?? []);
$tag = ($args['tag'] ?? 'figure') === 'li' ? 'li' : 'figure';
$stars = max(1, min(5, (int) ($item['stars'] ?? 5)));
$name = (string) ($item['name'] ?? '');
$role = (string) ($item['role'] ?? '');
?>
<<?= $tag ?> class="<?= esc_attr((string) ($args['class'] ?? '')) ?>">
    <p class="text-honey-600" aria-label="<?= esc_attr(sprintf(__('%d stelle su 5', 'feesbee'), $stars)) ?>"><?= esc_html(str_repeat('★', $stars) . str_repeat('☆', 5 - $stars)) ?></p>
    <blockquote class="<?= esc_attr((string) ($args['quote'] ?? '')) ?>">“<?= esc_html((string) ($item['text'] ?? '')) ?>”</blockquote>
    <<?= $tag === 'figure' ? 'figcaption' : 'p' ?> class="mt-6 text-sm"><span class="font-semibold"><?= esc_html($name) ?></span><?php if ($role !== '') : ?> · <span class="text-muted"><?= esc_html($role) ?></span><?php endif; ?></<?= $tag === 'figure' ? 'figcaption' : 'p' ?>>
</<?= $tag ?>>
