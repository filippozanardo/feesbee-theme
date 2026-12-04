<?php

/**
 * Sezione error-404 — pagina non trovata con link rapidi.
 *
 * @var array<string, mixed> $args
 */

declare(strict_types=1);
?>
<section class="mx-auto flex min-h-[70vh] max-w-3xl flex-col items-center justify-center px-6 py-24 text-center">
    <p class="text-8xl font-extrabold tracking-tightest">4<span class="text-honey-600" aria-hidden="true">0</span>4</p>
    <h1 class="mt-6 text-4xl font-extrabold md:text-5xl">Questa pagina è <mark class="hl">volata via</mark>.</h1>
    <p class="mt-4 text-lg text-stone-text">Il link potrebbe essere vecchio o sbagliato. Prova da qui:</p>
    <ul class="mt-8 flex flex-wrap justify-center gap-3">
        <li><a href="<?= esc_url(home_url('/')) ?>" class="btn-dark">Home</a></li>
        <li><a href="<?= esc_url(home_url('/funzionalita/')) ?>" class="btn-outline">Funzionalità</a></li>
        <li><a href="<?= esc_url(home_url('/prezzi/')) ?>" class="btn-outline">Prezzi</a></li>
        <li><a href="<?= esc_url(home_url('/contatti/')) ?>" class="btn-outline">Contatti</a></li>
    </ul>
    <div class="mt-10 w-full max-w-md"><?php get_search_form(); ?></div>
</section>
