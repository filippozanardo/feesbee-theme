<?php

/**
 * Sezione feature-spotlight — una sola funzione grande su fondo scuro, con punti e immagine.
 *
 * @var array<string, mixed> $args  badge, title, text, points (una per riga), cta, image
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'badge' => 'In evidenza',
    'title' => 'Visure e bilanci, dentro Feesbee',
    'text' => "Prima di lavorare con un'azienda, controlli visura e bilancio senza uscire dal pannello. Paghi solo i documenti che richiedi.",
    'points' => "Ricerca per nome, partita IVA o codice fiscale\nVisura ordinaria, storica e bilancio\nPagamento con il credito del wallet",
    'cta' => null,
    'image' => 0,
], $args);
?>
<section class="bg-ink px-6 py-24 text-paper">
    <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-2">
        <div>
            <?php if ($p['badge'] !== '') : ?><span class="pill bg-honey-500 text-on-honey"><?= esc_html((string) $p['badge']) ?></span><?php endif; ?>
            <h2 class="mt-5 text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title'], dark: true) ?></h2>
            <p class="mt-5 text-lg text-muted-dark"><?= esc_html((string) $p['text']) ?></p>
            <ul class="mt-6 space-y-2"><?php foreach (View::lines($p['points']) as $point) : ?><li>✓ <?= esc_html($point) ?></li><?php endforeach; ?></ul>
            <?= View::button($p['cta'], 'btn-primary mt-8', 'Scopri di più', home_url('/funzionalita/visure-e-bilanci/')) ?>
        </div>
        <?= View::image($p['image'], '[Screenshot]', 'aspect-[4/3] rounded-[22px] border border-ink-700 bg-ink-800! text-muted-dark') ?>
    </div>
</section>
