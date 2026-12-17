<?php

/**
 * Sezione security — sicurezza e affidabilità. Compila solo con informazioni verificate.
 *
 * @var array<string, mixed> $args  eyebrow, title, text, items (list<array{title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'eyebrow' => 'Sicurezza',
    'title' => 'I tuoi dati fiscali sono *al sicuro*.',
    'text' => 'Trattiamo i documenti dei clienti con la stessa cura dei nostri.',
    'items' => [
        ['title' => 'Server', 'text' => '[Dove sono ospitati i dati: provider e paese]'],
        ['title' => 'Backup', 'text' => '[Frequenza e durata dei backup]'],
        ['title' => 'Connessione cifrata', 'text' => "[HTTPS/TLS su tutto il sito e l'app]"],
        ['title' => 'GDPR', 'text' => '[Ruolo di Bee Bee s.r.l., DPA disponibile su richiesta]'],
    ],
], $args);
?>
<section class="bg-ink px-6 py-24 text-paper">
    <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-[1fr_1.4fr]">
        <div>
            <?php if ($p['eyebrow'] !== '') : ?><p class="eyebrow text-honey-400!"><?= esc_html((string) $p['eyebrow']) ?></p><?php endif; ?>
            <h2 class="mt-3 text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title'], dark: true) ?></h2>
            <p class="mt-5 text-lg text-muted-dark"><?= esc_html((string) $p['text']) ?></p>
        </div>
        <dl class="grid gap-4 sm:grid-cols-2">
            <?php foreach ((array) $p['items'] as $item) : ?>
                <div class="rounded-2xl border border-ink-700 bg-ink-800 p-6"><dt class="font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></dt><dd class="mt-2 text-muted-dark"><?= esc_html((string) ($item['text'] ?? '')) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
