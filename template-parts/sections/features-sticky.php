<?php

/**
 * Sezione features-sticky — titolo fisso a sinistra mentre scorre una lista di funzioni a destra.
 *
 * @var array<string, mixed> $args  eyebrow, title, text, cta, items (list<array{title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\Settings;
use Feesbee\Support\View;

$p = View::props([
    'eyebrow' => 'Perché Feesbee',
    'title' => 'Fatto per chi non vuole pensare alla burocrazia.',
    'text' => 'Ogni funzione nasce da una domanda che ci fanno i clienti.',
    'cta' => null,
    'items' => [
        ['title' => '“Quanto devo mettere da parte per le tasse?”', 'text' => 'La previsione imposte stima reddito, imposte e contributi in base al tuo regime.'],
        ['title' => '“Il cliente mi ha pagato?”', 'text' => 'Il calendario delle scadenze e il report clienti ti mostrano cosa è da incassare e cosa è scaduto.'],
        ['title' => '“Devo inserire a mano tutti i dati del cliente?”', 'text' => 'No: scrivi la partita IVA e i dati arrivano dalla Camera di Commercio.'],
        ['title' => '“Dove trovo le fatture dei fornitori?”', 'text' => 'Arrivano da sole nelle fatture passive, con il PDF ministeriale pronto.'],
    ],
], $args);
?>
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-24 lg:grid-cols-[1fr_1.3fr]">
    <div class="lg:sticky lg:top-28 lg:self-start">
        <?php if ($p['eyebrow'] !== '') : ?><p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p><?php endif; ?>
        <h2 class="mt-3 text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
        <p class="mt-5 text-lg text-stone-text"><?= esc_html((string) $p['text']) ?></p>
        <?= View::button($p['cta'], 'btn-primary mt-8', 'Prova gratis', Settings::registerUrl()) ?>
    </div>
    <div class="space-y-4">
        <?php foreach ((array) $p['items'] as $item) : ?>
            <div class="card p-8"><h3 class="text-xl font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-2 leading-relaxed text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
