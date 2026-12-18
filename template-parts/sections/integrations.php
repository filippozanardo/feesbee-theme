<?php

/**
 * Sezione integrations — servizi con cui Feesbee lavora. Solo integrazioni reali, con i loghi ufficiali.
 *
 * @var array<string, mixed> $args  eyebrow, title, items (list<array{logo, title, text}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$p = View::props([
    'eyebrow' => 'Integrazioni',
    'title' => 'Collegato ai servizi che contano',
    'items' => [
        ['logo' => 0, 'title' => 'Sistema di Interscambio', 'text' => 'Invio e ricezione delle fatture elettroniche, tramite intermediario accreditato.'],
        ['logo' => 0, 'title' => 'Sistema Tessera Sanitaria', 'text' => 'Invio delle spese sanitarie, in tempo reale o giornaliero.'],
        ['logo' => 0, 'title' => 'Camera di Commercio', 'text' => 'Dati aziendali per le anagrafiche, visure e bilanci.'],
        ['logo' => 0, 'title' => 'Stripe', 'text' => 'Ricariche del wallet e pagamenti sicuri.'],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 py-24">
    <?php if ($p['eyebrow'] !== '') : ?><p class="eyebrow"><?= esc_html((string) $p['eyebrow']) ?></p><?php endif; ?>
    <h2 class="mt-3 max-w-3xl text-4xl font-bold md:text-5xl"><?= View::headline((string) $p['title']) ?></h2>
    <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ((array) $p['items'] as $item) : ?>
            <div class="card p-7">
                <?php if ((int) ($item['logo'] ?? 0) > 0) : ?>
                    <?= wp_get_attachment_image((int) $item['logo'], 'thumbnail', false, ['class' => 'size-12 rounded-xl object-contain']) ?>
                <?php else : ?>
                    <div class="flex size-12 items-center justify-center rounded-xl bg-sand text-xs font-bold text-muted">[logo]</div>
                <?php endif; ?>
                <h3 class="mt-5 text-lg font-bold"><?= esc_html((string) ($item['title'] ?? '')) ?></h3><p class="mt-2 text-stone-text"><?= esc_html((string) ($item['text'] ?? '')) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
