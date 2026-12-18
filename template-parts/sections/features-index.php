<?php

/**
 * Sezione features-index — indice completo delle funzionalità per categoria (pagina /funzionalita/).
 * Senza colonne compilate: una colonna per gruppo con le pagine figlie di /funzionalita/.
 *
 * @var array<string, mixed> $args  columns (list<array{title, links: list<array{link, text}>}>)
 */

declare(strict_types=1);

use Feesbee\Support\View;

$f = static fn (string $slug, string $title, string $text): array => ['link' => ['url' => home_url("/funzionalita/{$slug}/"), 'title' => $title, 'target' => ''], 'text' => $text];
$p = View::props([
    'columns' => [
        ['title' => 'Fatturazione', 'links' => [
            $f('fatture-attive', 'Fatture attive', 'Crea e invia fatture elettroniche'),
            $f('fatture-passive', 'Fatture passive', 'Ricevi le fatture dei fornitori'),
            $f('documenti', 'Documenti', 'Preventivi, proforma, DDT, ordini'),
            $f('sistema-tessera-sanitaria', 'Sistema Tessera Sanitaria', 'Invio dei dati sanitari'),
            $f('personalizzazione', 'Personalizzazione', 'Il design dei tuoi documenti'),
        ]],
        ['title' => 'Anagrafiche e incassi', 'links' => [
            $f('clienti', 'Clienti', 'Dati dalla Camera di Commercio'),
            $f('fornitori', 'Fornitori', 'Creati dalle fatture ricevute'),
            $f('prodotti-e-servizi', 'Prodotti e servizi', 'Il catalogo per fatturare in fretta'),
            $f('wallet', 'Wallet', 'Credito per i servizi a consumo'),
            $f('calendario', 'Calendario', 'Le scadenze delle fatture'),
        ]],
        ['title' => 'Controllo', 'links' => [
            $f('dashboard', 'Dashboard', "La tua attività a colpo d'occhio"),
            $f('costi-e-ricavi', 'Costi e ricavi', 'Entrate e uscite sotto controllo'),
            $f('previsione-imposte', 'Previsione imposte', 'Stima quanto pagherai'),
            $f('report-clienti', 'Report clienti', 'Fatturato per cliente'),
            $f('report-fornitori', 'Report fornitori', 'Spese per fornitore'),
            $f('visure-e-bilanci', 'Visure e bilanci', 'Informazioni sulle aziende'),
        ]],
    ],
], $args);
?>
<section class="mx-auto max-w-7xl px-6 pb-24">
    <div class="grid gap-10 lg:grid-cols-3">
        <?php foreach ((array) $p['columns'] as $column) : ?>
            <div>
                <h2 class="border-b border-line pb-3 text-xl font-bold"><?= esc_html((string) ($column['title'] ?? '')) ?></h2>
                <ul class="mt-4 space-y-1">
                    <?php foreach ((array) ($column['links'] ?? []) as $row) :
                        $link = View::link($row['link'] ?? null);
                        if ($link === null) {
                            continue;
                        }
                        ?>
                        <li><a href="<?= esc_url($link['url']) ?>" class="block rounded-xl p-3 hover:bg-sand"<?= View::linkAttrs($link) ?>><span class="block font-semibold"><?= esc_html($link['title']) ?></span><span class="text-sm text-muted"><?= esc_html((string) ($row['text'] ?? '')) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>
