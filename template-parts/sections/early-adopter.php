<?php

/**
 * Sezione early-adopter — programma Early Adopter per commercialisti: cosa è in sviluppo e perché partecipare.
 *
 * @var array<string, mixed> $args  badge, title, items (list<array{status, title, text}>), cta
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'badge' => 'Programma Early Adopter',
    'title' => 'Costruiamo gli strumenti per gli studi, insieme a voi.',
    'items' => [
        ['status' => 'In arrivo', 'title' => 'Documenti dei clienti', 'text' => 'Fatture e documenti consultabili dallo studio.'],
        ['status' => 'In arrivo', 'title' => 'Report per cliente', 'text' => "La situazione di ognuno in un colpo d'occhio."],
        ['status' => 'In arrivo', 'title' => 'Informazioni in ordine', 'text' => 'Niente più allegati sparsi.'],
        ['status' => 'In arrivo', 'title' => 'Collaborazione', 'text' => 'Meno mail tra studio e cliente.'],
    ],
    'cta' => null,
], $args);
?>
<section class="bg-honey-50 px-6 py-24">
    <div class="mx-auto max-w-7xl">
        <p class="inline-flex rounded-full bg-ink px-3.5 py-1.5 text-sm font-semibold text-paper"><?= esc_html((string) $p['badge']) ?></p>
        <h2 class="mt-5 max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ((array) $p['items'] as $item) : ?>
                <div class="card p-6"><?php if (!empty($item['status'])) : ?><span class="pill bg-honey-100 text-honey-800"><?= esc_html((string) $item['status']) ?></span><?php endif; ?><h3 class="mt-4 font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-2 text-sm text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p></div>
            <?php endforeach; ?>
        </div>
        <?= View::button($p['cta'], 'btn-dark mt-10', 'Partecipa al programma', '#partecipa') ?>
    </div>
</section>
