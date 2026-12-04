<?php

/**
 * Sezione hero-minimal — percorso, titolo e sottotitolo.
 * Per pagine di servizio, confronti, legali, chi siamo, archivi.
 *
 * @var array<string, mixed> $args  title, subtitle, breadcrumb (bool)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$props = View::props([
    'title' => get_the_title(),
    'subtitle' => '',
    'breadcrumb' => true,
], $args ?? []);
?>
<section class="mx-auto max-w-7xl px-6 pt-10 pb-12 md:pt-14">
    <?php if ($props['breadcrumb']) : ?>
        <?php View::component('breadcrumb', ['current' => wp_strip_all_tags((string) $props['title'])]); ?>
    <?php endif; ?>
    <h1 class="mt-10 max-w-4xl text-4xl leading-[1.04] font-extrabold md:text-6xl"><?= View::headline((string) $props['title']) ?></h1>
    <?php if ($props['subtitle'] !== '') : ?>
        <p class="mt-5 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl"><?= esc_html((string) $props['subtitle']) ?></p>
    <?php endif; ?>
</section>
