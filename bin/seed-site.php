<?php

/**
 * Crea (o aggiorna) le pagine del sito con i blocchi Feesbee e i copy dell'audit di dicembre 2026.
 * Solo per ambienti locali, con WP-CLI:
 *
 *   ddev wp eval-file wp-content/themes/feesbee-theme/bin/seed-site.php
 *
 * Rilanciarlo è sicuro: le pagine esistenti con lo stesso percorso vengono aggiornate
 * (il contenuto precedente resta nelle revisioni), FAQ e menu "Feesbee · …" vengono ricreati.
 * Le parti tra [parentesi quadre] sono da verificare prima di pubblicare.
 */

if (!defined('WP_CLI') || !WP_CLI) {
    exit('Esegui con: wp eval-file bin/seed-site.php' . PHP_EOL);
}
if (!function_exists('acf_get_local_json_files') && !function_exists('get_field')) {
    WP_CLI::error('Attiva Secure Custom Fields prima di lanciare lo script.');
}

const FB_REGISTER = 'https://app.feesbee.com/register';
const FB_MAIL = 'info@feesbee.com';

/* ------------------------------------------------------------------ helper */

/** @return array<string, array<string, mixed>> campi del gruppo del blocco, per nome */
function fb_fields(string $block): array
{
    static $cache = [];
    if (!isset($cache[$block])) {
        $file = get_template_directory() . '/acf-json/group_block_' . str_replace('-', '_', $block) . '.json';
        $group = json_decode((string) file_get_contents($file), true);
        $cache[$block] = [];
        foreach ($group['fields'] ?? [] as $field) {
            $cache[$block][$field['name']] = $field;
        }
    }

    return $cache[$block];
}

/**
 * Dati del blocco nel formato che salva ACF: nome => valore, _nome => chiave del campo;
 * i repeater diventati nome_0_sottocampo.
 *
 * @param array<string, array<string, mixed>> $fields
 * @param array<string, mixed> $values
 * @return array<string, mixed>
 */
function fb_flatten(array $fields, array $values, string $prefix = ''): array
{
    $data = [];
    foreach ($values as $name => $value) {
        if (!isset($fields[$name])) {
            WP_CLI::error("Campo sconosciuto: {$prefix}{$name}");
        }
        $field = $fields[$name];
        $key = $prefix . $name;
        if ($field['type'] === 'repeater') {
            $subs = [];
            foreach ($field['sub_fields'] as $sub) {
                $subs[$sub['name']] = $sub;
            }
            $rows = array_values((array) $value);
            $data[$key] = count($rows);
            $data['_' . $key] = $field['key'];
            foreach ($rows as $i => $row) {
                $data += fb_flatten($subs, $row, $key . '_' . $i . '_');
            }
            continue;
        }
        if (is_bool($value)) {
            $value = $value ? '1' : '0';
        }
        $data[$key] = $value;
        $data['_' . $key] = $field['key'];
    }

    return $data;
}

/** @param array<string, mixed> $values */
function fb_block(string $block, array $values = []): string
{
    $attrs = [
        'name' => 'feesbee/' . $block,
        'data' => (object) fb_flatten(fb_fields($block), $values),
        'mode' => 'preview',
    ];

    return '<!-- wp:feesbee/' . $block . ' ' . serialize_block_attributes($attrs) . " /-->\n\n";
}

/** @return array{title: string, url: string, target: string} */
function fb_link(string $title, string $url): array
{
    return ['title' => $title, 'url' => $url, 'target' => ''];
}

function fb_cta(array $values = []): string
{
    return fb_block('cta-band', $values);
}

/**
 * @param array{title: string, slug: string, parent?: string, order?: int, seo?: array{0: string, 1: string}} $page
 */
function fb_page(array $page, string $content): int
{
    $parentId = 0;
    if (!empty($page['parent'])) {
        $parent = get_page_by_path($page['parent']);
        $parentId = $parent ? $parent->ID : 0;
    }
    $path = ($page['parent'] ?? '') !== '' ? $page['parent'] . '/' . $page['slug'] : $page['slug'];
    $existing = get_page_by_path($path);

    $postarr = [
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => $page['title'],
        'post_name' => $page['slug'],
        'post_parent' => $parentId,
        'menu_order' => $page['order'] ?? 0,
        'post_content' => $content,
        'post_excerpt' => $page['seo'][1] ?? '',
    ];
    if ($existing) {
        $postarr['ID'] = $existing->ID;
        $id = wp_update_post(wp_slash($postarr), true);
    } else {
        $id = wp_insert_post(wp_slash($postarr), true);
    }
    if (is_wp_error($id)) {
        WP_CLI::error($page['title'] . ': ' . $id->get_error_message());
    }

    // Title e meta description per Yoast o Rank Math, se attivi.
    if (isset($page['seo'])) {
        [$seoTitle, $seoDesc] = $page['seo'];
        if (defined('WPSEO_VERSION')) {
            update_post_meta($id, '_yoast_wpseo_title', $seoTitle);
            update_post_meta($id, '_yoast_wpseo_metadesc', $seoDesc);
        }
        if (class_exists('RankMath')) {
            update_post_meta($id, 'rank_math_title', $seoTitle);
            update_post_meta($id, 'rank_math_description', $seoDesc);
        }
    }

    WP_CLI::log(($existing ? 'Aggiornata ' : 'Creata    ') . '/' . $path . '/');

    return (int) $id;
}

/* ------------------------------------------------------------------ opzioni */

update_field('footer_claim', 'Fatture elettroniche per forfettari, professionisti e PMI. Fatte bene, al primo invio.', 'option');
update_field('company_line', '© ' . wp_date('Y') . ' Feesbee è un prodotto di Bee Bee s.r.l. · P. IVA 11800570969', 'option');
update_field('cta_label', 'Prova gratis', 'option');
update_field('plans', [
    ['name' => 'Basic', 'description' => 'Per chi inizia o emette poche fatture al mese.', 'invoices' => "130 fatture [l'anno?]", 'price_month' => 4.99, 'price_year' => 53.99, 'features' => '', 'highlighted' => 0, 'cta' => fb_link('Prova Basic gratis', FB_REGISTER)],
    ['name' => 'Premium', 'description' => 'Per professionisti e piccole attività con un flusso costante di clienti.', 'invoices' => "260 fatture [l'anno?]", 'price_month' => 12.99, 'price_year' => 136.99, 'features' => '', 'highlighted' => 1, 'cta' => fb_link('Prova Premium gratis', FB_REGISTER)],
    ['name' => 'Advanced', 'description' => 'Per aziende con tante fatture e più persone al lavoro.', 'invoices' => "800 fatture [l'anno?]", 'price_month' => 21.99, 'price_year' => 223.99, 'features' => '', 'highlighted' => 0, 'cta' => fb_link('Prova Advanced gratis', FB_REGISTER)],
], 'option');
WP_CLI::log('Opzioni: footer, piani e prezzi');

/* ------------------------------------------------------------------ FAQ */

$faqTerms = [];
foreach (['Generali' => 'generali', 'Fatturazione' => 'fatturazione', 'Prezzi' => 'prezzi'] as $name => $slug) {
    $term = get_term_by('slug', $slug, 'faq_categoria');
    if (!$term) {
        $created = wp_insert_term($name, 'faq_categoria', ['slug' => $slug]);
        $faqTerms[$slug] = is_wp_error($created) ? 0 : (int) $created['term_id'];
    } else {
        $faqTerms[$slug] = (int) $term->term_id;
    }
}
$faqs = [
    'generali' => [
        ['Quanto dura la prova gratuita?', '30 giorni, con tutte le funzioni attive.'],
        ['Serve la carta di credito per la prova?', '[Da confermare: no.]'],
        ['Devo installare qualcosa?', 'No, Feesbee funziona dal browser su computer, tablet e smartphone.'],
        ['Serve la firma digitale?', 'No, basta registrarsi.'],
        ['Dopo la prova sono vincolato?', 'No. Se non rinnovi non puoi più usare i servizi, ma i tuoi documenti restano tuoi.'],
        ['Come passo a Feesbee da un altro software?', 'Registrati e richiedi la migrazione: importiamo noi clienti, fatture e catalogo.'],
        ["Chi c'è dietro Feesbee?", 'Bee Bee s.r.l., fondata da un commercialista e da uno sviluppatore.'],
    ],
    'fatturazione' => [
        ['Feesbee invia le fatture allo SdI?', 'Sì, le trasmetti direttamente dalla piattaforma e ne segui lo stato.'],
        ['Ricevo anche le fatture dei fornitori?', 'Sì, arrivano in Feesbee in automatico e puoi scaricarne il PDF ministeriale.'],
        ['Va bene per il regime forfettario?', 'Sì. La previsione imposte supporta forfettario, ordinario e società di capitali.'],
        ['Posso creare preventivi e DDT?', 'Sì: preventivi, proforma, DDT e ordini.'],
        ['Posso inviare i dati al Sistema Tessera Sanitaria?', 'Sì, in tempo reale o una volta al giorno.'],
        ['Le fatture sono conservate a norma?', '[Da confermare: conservazione sostitutiva inclusa? Per quanti anni?]'],
        ['Posso mettere il mio logo sulle fatture?', 'Sì, con logo, colore e template a scelta.'],
    ],
    'prezzi' => [
        ['Quanto dura la prova gratuita?', '30 giorni, con tutte le funzioni attive.'],
        ['Devo installare qualcosa?', 'No. Feesbee funziona dal browser, su computer, tablet e smartphone.'],
        ['Dopo la prova sono vincolato?', 'No. Se non rinnovi non puoi più usare i servizi, ma i documenti che hai caricato restano tuoi.'],
        ['Serve la firma digitale?', 'No, basta registrarsi.'],
        ['Cosa succede se supero le fatture del mio piano?', '[Da definire: passaggio al piano superiore o pacchetto extra.]'],
        ['Posso cambiare piano?', '[Da confermare: sì, in qualsiasi momento dalle impostazioni.]'],
        ['Uso già un altro software. Come passo a Feesbee?', 'Registrati e richiedi la migrazione: importiamo noi clienti, fatture e catalogo.'],
    ],
];
foreach ($faqs as $slug => $items) {
    foreach ($items as $order => [$question, $answer]) {
        $existing = get_posts([
            'post_type' => 'faq',
            'title' => $question,
            'post_status' => 'any',
            'numberposts' => -1,
            'tax_query' => [['taxonomy' => 'faq_categoria', 'terms' => $faqTerms[$slug]]],
        ]);
        $id = wp_insert_post(wp_slash([
            'ID' => $existing ? $existing[0]->ID : 0,
            'post_type' => 'faq',
            'post_status' => 'publish',
            'post_title' => $question,
            'post_content' => "<!-- wp:paragraph -->\n<p>" . esc_html($answer) . "</p>\n<!-- /wp:paragraph -->",
            'menu_order' => $order,
        ]));
        wp_set_object_terms((int) $id, [$faqTerms[$slug]], 'faq_categoria');
    }
}
WP_CLI::log('FAQ: ' . array_sum(array_map('count', $faqs)) . ' domande in 3 categorie');

/* ------------------------------------------------------------------ home */

$home = fb_page(['title' => 'Home', 'slug' => 'home', 'seo' => ['Software fatturazione elettronica per forfettari e PMI – Feesbee', 'Crea e invia fatture elettroniche allo SdI, ricevi quelle dei fornitori e stima le imposte. Prova Feesbee gratis per 30 giorni.']],
    fb_block('hero-invoice', [
        'badge' => 'Per forfettari, professionisti e PMI',
        'title' => 'Fatture elettroniche giuste al *primo invio*.',
        'text' => 'Crei la fattura, Feesbee calcola IVA e totali e la invia allo SdI. Le fatture dei fornitori arrivano da sole, e sai sempre quanto hai incassato e quante tasse ti aspettano.',
        'cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'show_demo' => true,
        'note' => 'Da 4,99 € al mese + IVA · Funziona dal browser, niente da installare',
    ])
    . fb_block('steps', [
        'eyebrow' => '',
        'title' => "Dalla bozza all'incasso, in un *posto solo*.",
        'steps' => [
            ['title' => 'Aggiungi il cliente', 'text' => 'Scrivi la partita IVA: i dati arrivano dalla Camera di Commercio.'],
            ['title' => 'Compila la fattura', 'text' => 'Prodotti dal tuo catalogo, IVA e totali calcolati.'],
            ['title' => "Invia allo SdI", 'text' => 'Un clic, e segui lo stato della fattura dalla dashboard.'],
            ['title' => 'Incassa', 'text' => 'Il calendario ti mostra cosa scade e cosa è già in ritardo.'],
        ],
    ])
    . fb_block('features-grid', [
        'title' => 'Tutto quello che ti serve, niente che non userai.',
        'link' => fb_link('Tutte le funzionalità', '/funzionalita/'),
        'columns' => '3',
        'cards' => [
            ['icon' => 'document', 'title' => 'Fatture attive', 'text' => 'Crei, controlli e invii allo SdI. Le bozze restano salvate finché non sei pronto.', 'link' => fb_link('Scopri le fatture attive', '/funzionalita/fatture-attive/')],
            ['icon' => 'inbox', 'title' => 'Fatture passive', 'text' => 'Le fatture dei fornitori entrano da sole. Le apri, scarichi il PDF e segni quando le hai pagate.', 'link' => fb_link('Scopri le fatture passive', '/funzionalita/fatture-passive/')],
            ['icon' => 'chart', 'title' => 'Dashboard', 'text' => 'Fatturato, fatture inviate e ricevute, andamento mese per mese: tutto nella prima schermata.', 'link' => fb_link('Scopri la dashboard', '/funzionalita/dashboard/')],
            ['icon' => 'percent', 'title' => 'Previsione imposte', 'text' => 'Stima di reddito, imposte e contributi dai tuoi dati, per forfettari, ordinari e società.', 'link' => fb_link('Scopri la previsione imposte', '/funzionalita/previsione-imposte/')],
            ['icon' => 'pie', 'title' => 'Report clienti', 'text' => 'Chi ti fa guadagnare di più, chi paga in ritardo, quanto devi ancora incassare.', 'link' => fb_link('Scopri i report', '/funzionalita/report-clienti/')],
            ['icon' => 'search', 'title' => 'Visure e bilanci', 'text' => 'Visure camerali e bilanci delle aziende con cui lavori, senza uscire da Feesbee. Paghi solo quello che richiedi.', 'link' => fb_link('Scopri visure e bilanci', '/funzionalita/visure-e-bilanci/')],
        ],
    ])
    . fb_block('content-split', [
        'eyebrow' => 'Cambi gestionale?',
        'title' => 'Porti con te clienti, fatture e catalogo. Il trasloco lo facciamo noi.',
        'text' => "Ci mandi l'export del tuo software attuale, il nostro team controlla i dati e li importa a mano. Ritrovi lo storico al primo accesso.",
        'items' => "Anagrafiche clienti\nStorico fatture\nProdotti e servizi",
        'link' => fb_link('Come funziona la migrazione', '/migrazione-dati/'),
        'background' => 'sand',
    ])
    . fb_block('features-grid', [
        'title' => 'Fatto per chi fattura, non per chi fa il contabile.',
        'text' => 'Feesbee si adatta al tuo regime e al tuo lavoro.',
        'columns' => '4',
        'cards' => [
            ['icon' => 'briefcase', 'title' => 'Professionisti e forfettari', 'text' => 'Fatture, incassi e stima delle tasse del regime forfettario, senza fogli Excel.', 'link' => fb_link('Professionisti e forfettari', '/per-chi-e/professionisti-e-forfettari/')],
            ['icon' => 'users', 'title' => 'PMI e startup', 'text' => "Preventivi, DDT, fatture attive e passive e report su costi e ricavi per tutta l'azienda.", 'link' => fb_link('PMI e startup', '/per-chi-e/pmi-e-startup/')],
            ['icon' => 'heart', 'title' => 'Operatori sanitari', 'text' => 'Fatture ai pazienti e invio delle spese al Sistema Tessera Sanitaria dallo stesso posto.', 'link' => fb_link('Operatori sanitari', '/per-chi-e/operatori-sanitari/')],
            ['icon' => 'files', 'title' => 'Studi commercialisti', 'text' => 'In arrivo: accesso ai documenti dei clienti e report pronti. Entra nel programma Early Adopter.', 'link' => fb_link('Studi commercialisti', '/per-chi-e/commercialisti/')],
        ],
    ])
    . fb_block('content-split', [
        'title' => 'Tre piani. Cambia solo *quante fatture* fai.',
        'text' => 'Basic da 4,99 €, Premium da 12,99 €, Advanced da 21,99 € al mese + IVA. Tutti con 30 giorni gratis e senza vincoli.',
        'items' => "Basic · 4,99 € al mese · 130 fatture\nPremium · 12,99 € al mese · 260 fatture\nAdvanced · 21,99 € al mese · 800 fatture",
        'link' => fb_link('Confronta i piani', '/prezzi/'),
        'link_style' => 'button',
    ])
    . fb_cta());

/* ------------------------------------------------------------------ funzionalità */

$groups = [
    'Fatturare' => [
        ['fatture-attive', 'Fatture attive', 'Crea e invia allo SdI', 'document',
            ['Fatture elettroniche: crea e invia allo SdI – Feesbee', 'Crea fatture elettroniche, calcola IVA e totali in automatico e inviale allo SdI in un clic. Bozze, archivio e stato di ogni fattura.'],
            'Crea la fattura, controllala, inviala. *Fine.*',
            'Scegli cliente e prodotti, Feesbee calcola imponibile e IVA e trasmette la fattura allo SdI. Nessun passaggio fuori dalla piattaforma.',
            ['Clienti e prodotti si scelgono da elenco, non si riscrivono', 'Imponibile, IVA e totale calcolati mentre compili', 'Salvi in bozza e invii quando sei sicuro'],
            ["Sai sempre a che punto è.", "Ogni fattura mostra il suo stato. L'archivio si filtra per periodo e la trovi in due secondi anche tra un anno."]],
        ['fatture-passive', 'Fatture passive', 'Ricevi le fatture dei fornitori', 'inbox',
            ['Fatture passive: ricevi le fatture dei fornitori – Feesbee', 'Le fatture elettroniche dei fornitori arrivano in Feesbee in automatico. Scarica il PDF ministeriale e segna quelle pagate.'],
            'Le fatture dei fornitori arrivano *da sole*.',
            'Niente PEC da controllare né file XML da aprire. Le fatture ricevute entrano in Feesbee e sono subito leggibili.',
            ['Ricevi le fatture elettroniche in automatico', 'Le apri in chiaro e scarichi il PDF ministeriale', 'Segni quali hai letto e quali hai pagato'],
            ['Sai cosa devi ancora pagare.', 'Un filtro e vedi solo le fatture da saldare. Il fornitore viene creato in automatico dai dati della fattura.']],
        ['documenti', 'Documenti', 'Preventivi, proforma, DDT e ordini', 'files',
            ['Preventivi, proforma, DDT e ordini online – Feesbee', 'Crea preventivi, proforma, DDT e ordini con gli stessi dati di clienti e prodotti che usi in fattura. Tutto lo storico in un posto.'],
            'Preventivi, proforma, DDT e ordini. Con gli *stessi dati* della fattura.',
            "Prima della fattura c'è quasi sempre un preventivo. Crealo in Feesbee e non riscrivi niente quando arriva il momento di fatturare.",
            ['Preventivi, proforma, documenti di trasporto e ordini', 'Cliente e prodotti presi dalle tue anagrafiche', 'Storico dei documenti collegato a ogni cliente'],
            ['Dalla proposta alla fattura, senza ricopiare.', 'I dati inseriti nel preventivo restano disponibili quando fatturi.']],
        ['sistema-tessera-sanitaria', 'Sistema Tessera Sanitaria', 'Invia le spese sanitarie', 'heart',
            ['Invio spese sanitarie al Sistema TS – Feesbee', 'Trasmetti le spese sanitarie al Sistema Tessera Sanitaria da Feesbee, in tempo reale o una volta al giorno, con lo storico degli invii.'],
            'Le spese sanitarie al Sistema TS, dallo *stesso posto* in cui fatturi.',
            'Registri la prestazione, Feesbee prepara i dati e li trasmette al Sistema Tessera Sanitaria. Niente secondo software, niente doppio inserimento.',
            ['Invio in tempo reale o una volta al giorno', 'Dati preparati nel formato richiesto dal sistema', 'Storico di tutte le trasmissioni'],
            ['Controlli cosa hai inviato.', 'Ogni comunicazione resta in archivio: la ritrovi se il paziente o il commercialista te la chiedono.']],
    ],
    'Organizzare' => [
        ['clienti', 'Clienti', 'Anagrafiche dalla partita IVA', 'users',
            ['Anagrafica clienti automatica da partita IVA – Feesbee', 'Scrivi partita IVA o ragione sociale e Feesbee compila l\'anagrafica con i dati della Camera di Commercio. Meno errori in fattura.'],
            'Scrivi la partita IVA. Al resto *pensiamo noi*.',
            'Ragione sociale, codice fiscale e sede arrivano dalla Camera di Commercio. Crei un cliente in pochi secondi e senza errori di battitura.',
            ['Ricerca per partita IVA o denominazione', 'Anagrafica compilata con i dati camerali', 'Storico dei documenti di ogni cliente'],
            ['Meno fatture scartate.', '[Da confermare] Molti scarti dello SdI nascono da dati anagrafici sbagliati. Partire dai dati ufficiali li evita.']],
        ['fornitori', 'Fornitori', 'Creati dalle fatture ricevute', 'truck',
            ['Anagrafica fornitori automatica dalle fatture – Feesbee', 'I fornitori si creano da soli quando ricevi una fattura elettronica: dati sempre uguali al documento, nessun inserimento a mano.'],
            'I fornitori si creano *da soli*.',
            "Quando ricevi una fattura, Feesbee crea l'anagrafica del fornitore con i dati del documento. Tu non scrivi niente.",
            ['Anagrafica creata alla prima fattura ricevuta', 'Dati identici a quelli del documento originale', 'Tutte le fatture del fornitore in un elenco'],
            ['Dati che non si sporcano.', "L'anagrafica nasce dalla fattura e resta allineata: niente modifiche accidentali."]],
        ['prodotti-e-servizi', 'Prodotti e servizi', 'Il tuo catalogo, sempre pronto', 'box',
            ['Catalogo prodotti e servizi per le fatture – Feesbee', 'Salva prodotti e servizi con descrizione, prezzo e aliquota IVA e inseriscili in fatture e preventivi con un clic.'],
            'Scrivi il prezzo una volta, usalo in *ogni fattura*.',
            'Salva prodotti e servizi con descrizione, prezzo e aliquota IVA. Li richiami mentre compili fatture e preventivi.',
            ['Nome, descrizione, prezzo e aliquota IVA per ogni voce', 'Inserimento rapido in fatture, preventivi e documenti', 'Prezzi e descrizioni uguali in ogni documento'],
            ['Meno righe da riscrivere.', 'Se fatturi spesso le stesse cose, il catalogo ti fa risparmiare minuti a ogni fattura.']],
        ['personalizzazione', 'Personalizzazione', 'Logo e colori sui documenti', 'palette',
            ['Personalizza fatture e preventivi con il tuo logo – Feesbee', 'Aggiungi logo e colore del tuo brand a fatture, preventivi e proforma. Scegli il template e vedi l\'anteprima in tempo reale.'],
            'Fatture e preventivi con il tuo logo e i *tuoi colori*.',
            'Scegli il template, carichi il logo, imposti il colore. Ogni documento che mandi ai clienti parla della tua attività.',
            ['Logo e colore principale', 'Template per fatture, preventivi, proforma e altri documenti', 'Anteprima in tempo reale'],
            ['Imposti una volta, vale per tutti.', 'Lo stile si applica in automatico a ogni nuovo documento.']],
    ],
    'Capire i numeri' => [
        ['dashboard', 'Dashboard', 'La tua attività in una schermata', 'chart',
            ['Dashboard di fatturazione in tempo reale – Feesbee', 'Fatture inviate e ricevute, fatturato e andamento mensile nella prima schermata di Feesbee. Filtri per periodo e grafici chiari.'],
            'Come sta andando la tua attività, *appena entri*.',
            'Fatture inviate e ricevute, totale fatturato e andamento mese per mese nella prima schermata.',
            ['Fatturato e numero di fatture nel periodo', "Grafico dell'andamento mensile", 'Codice destinatario sempre a portata di mano'],
            ["Le anomalie saltano all'occhio.", 'Un mese sotto la media lo vedi subito, non a fine anno.']],
        ['costi-e-ricavi', 'Costi e ricavi', 'Margine e saldo di cassa', 'trend',
            ['Report costi e ricavi della tua attività – Feesbee', 'Fatturato, costi, margine, incassi e saldo di cassa in un solo report, calcolati dalle tue fatture attive e passive.'],
            'Quanto hai guadagnato *davvero*, non solo quanto hai fatturato.',
            'Il report Costi e ricavi mette insieme fatture emesse e ricevute e ti mostra margine, incassi e saldo di cassa.',
            ['Fatturato, costi e margine operativo', 'Incassi, pagamenti e saldo di cassa', 'Grafici mese per mese, filtro per periodo ed export'],
            ['Economico e finanziario, insieme.', 'Vedi sia quanto hai fatturato sia quanto è entrato davvero in cassa.']],
        ['report-clienti', 'Report clienti', 'Chi paga e chi no', 'pie',
            ['Report clienti: fatturato e pagamenti – Feesbee', 'Scopri quanto fattura ogni cliente, chi paga in ritardo e quanto devi ancora incassare. Filtri per cliente e periodo, export dei dati.'],
            'Chi ti fa guadagnare. E chi ti fa *aspettare*.',
            'Fatturato per cliente, fatture pagate, da pagare e scadute, in grafici e tabelle che leggi in un minuto.',
            ['Fatturato e distribuzione per cliente', 'Stato di ogni fattura: pagata, da pagare, scaduta', 'Filtri per cliente e periodo, export dei dati'],
            ['Sai chi sollecitare.', 'Le fatture scadute sono in evidenza, cliente per cliente.']],
        ['report-fornitori', 'Report fornitori', 'Dove vanno le spese', 'chart',
            ['Report fornitori: spese e pagamenti – Feesbee', 'Quanto spendi con ogni fornitore e quali fatture devi ancora pagare. Grafici, tabelle, filtri per periodo ed export.'],
            'Dove vanno i tuoi soldi, *fornitore per fornitore*.',
            'Le fatture ricevute diventano un report: quanto spendi con chi, cosa è pagato e cosa è in scadenza.',
            ['Totale speso per fornitore', 'Fatture pagate, da pagare e scadute', 'Filtri per fornitore e periodo, export dei dati'],
            ["Costi a colpo d'occhio.", 'Capisci in un grafico dove si concentrano le spese.']],
        ['previsione-imposte', 'Previsione imposte', "Le tasse prima dell'F24", 'percent',
            ['Calcolo e previsione imposte per forfettari e società – Feesbee', 'Stima reddito, imposte, contributi e guadagno netto dai dati delle tue fatture. Per regime forfettario, ordinario e società di capitali.'],
            "Sai quanto pagherai *prima che arrivi* l'F24.",
            'Feesbee usa fatture e costi registrati per stimare reddito, imposte e contributi in base al tuo regime fiscale.',
            ['Regime forfettario, ordinario e società di capitali', 'Stima di reddito, imposte, contributi e guadagno netto', 'Aggiungi costi esterni e contributi già versati'],
            ['Il tuo guadagno netto, oggi.', "Non aspetti la dichiarazione per sapere quanto ti resta in tasca. Ricorda: è una stima, non sostituisce il commercialista."]],
        ['calendario', 'Calendario', 'Scadenze e incassi attesi', 'calendar',
            ['Scadenzario fatture e incassi – Feesbee', 'Le scadenze delle fatture emesse finiscono in automatico nel calendario: vedi gli incassi attesi e le fatture già scadute.'],
            'Ogni scadenza al suo giorno, *senza segnarla tu*.',
            'Le date di pagamento delle fatture emesse finiscono nel calendario in automatico. Vedi cosa sta per entrare e cosa è già in ritardo.',
            ['Scadenze prese dalle fatture, in automatico', 'Incassi previsti nei prossimi giorni e mesi', 'Fatture scadute in evidenza'],
            ['Meno ritardi che ti sfuggono.', 'Un pagamento mancato lo vedi il giorno dopo, non a fine trimestre.']],
    ],
    'Servizi extra' => [
        ['visure-e-bilanci', 'Visure e bilanci', 'Documenti camerali on demand', 'search',
            ['Visure camerali e bilanci online – Feesbee', "Cerca un'azienda e richiedi visura camerale, visura storica o bilancio da Feesbee. Paghi solo i documenti che scarichi, nessun abbonamento."],
            'Visure e bilanci quando ti servono. *Paghi solo quelli.*',
            "Cerchi l'azienda per nome, partita IVA o codice fiscale e richiedi il documento senza uscire da Feesbee.",
            ['Visura camerale ordinaria e storica', 'Bilanci e altri documenti societari', 'Pagamento a consumo con il wallet'],
            ['Prima di lavorare con qualcuno, guardalo.', 'Controlla un nuovo cliente o fornitore in due minuti, senza un servizio esterno.']],
        ['wallet', 'Wallet', 'Credito prepagato per i servizi', 'wallet',
            ['Wallet prepagato per i servizi – Feesbee', 'Ricarica il credito con Stripe e usalo per visure, bilanci e altri servizi a consumo. Saldo e movimenti sempre visibili.'],
            'Un credito prepagato per i *servizi a consumo*.',
            'Ricarichi una volta con Stripe e usi il credito per visure, bilanci e gli altri servizi di Feesbee.',
            ['Ricarica con carta tramite Stripe', 'Credito per visure, bilanci e servizi integrati', 'Storico di ricariche e utilizzi, saldo aggiornato'],
            ['Nessuna sorpresa.', 'Spendi solo il credito che hai caricato.']],
    ],
];

$indexContent = fb_block('hero-minimal', [
    'title' => 'Tutto quello che serve per fatturare, *e niente di più*.',
    'subtitle' => 'Ogni funzione nasce da una domanda vera: quanto ho fatturato, chi mi deve pagare, quante tasse avrò. Eccole, divise per quello che devi fare.',
    'breadcrumb' => true,
]);
$groupNames = array_keys($groups);
foreach ($groups as $groupName => $features) {
    $cards = [];
    foreach ($features as [$slug, $title, $subtitle, $icon]) {
        $cards[] = ['icon' => $icon, 'title' => $title, 'text' => $subtitle, 'link' => fb_link($title, '/funzionalita/' . $slug . '/')];
    }
    if ($groupName === end($groupNames)) {
        $cards[] = ['icon' => 'sparkle', 'title' => 'Altro in arrivo', 'text' => 'Scopri cosa stiamo costruendo →', 'link' => fb_link('Altro in arrivo', '/guide/')];
    }
    $indexContent .= fb_block('features-grid', ['eyebrow' => $groupName, 'title' => '', 'columns' => '4', 'cards' => $cards]);
}
fb_page(['title' => 'Funzionalità', 'slug' => 'funzionalita', 'order' => 1, 'seo' => ['Funzionalità del software di fatturazione elettronica – Feesbee', 'Fatture attive e passive, documenti, Tessera Sanitaria, report, previsione imposte, visure e bilanci: tutte le funzioni di Feesbee in una pagina.']],
    $indexContent . fb_cta());

$order = 0;
foreach ($groups as $groupName => $features) {
    foreach ($features as [$slug, $title, $subtitle, $icon, $seo, $h1, $sub, $does, $detail]) {
        fb_page(['title' => $title, 'slug' => $slug, 'parent' => 'funzionalita', 'order' => ++$order, 'seo' => $seo],
            fb_block('hero-split', [
                'eyebrow' => $groupName,
                'breadcrumb' => true,
                'title' => $h1,
                'text' => $sub,
                'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
                'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
            ])
            . fb_block('features-grid', [
                'eyebrow' => 'Cosa fa',
                'title' => '',
                'columns' => '3',
                'background' => 'sand',
                'cards' => array_map(static fn (string $point): array => ['icon' => 'check', 'title' => $point], $does),
            ])
            . fb_block('features-alternating', [
                'rows' => [['eyebrow' => 'Il dettaglio che conta', 'title' => $detail[0], 'text' => $detail[1], 'image' => '']],
            ])
            . fb_cta());
    }
}

/* ------------------------------------------------------------------ per chi è */

fb_page(['title' => 'Per chi è', 'slug' => 'per-chi-e', 'order' => 2],
    fb_block('hero-minimal', [
        'title' => 'Fatto per chi fattura, non per chi fa il *contabile*.',
        'subtitle' => 'Feesbee si adatta al tuo regime e al tuo lavoro.',
        'breadcrumb' => true,
    ])
    . fb_block('features-grid', [
        'title' => '',
        'columns' => '2',
        'cards' => [
            ['icon' => 'briefcase', 'title' => 'Professionisti e forfettari', 'text' => 'Fatture, incassi e stima delle tasse del regime forfettario, senza fogli Excel.', 'link' => fb_link('Professionisti e forfettari', '/per-chi-e/professionisti-e-forfettari/')],
            ['icon' => 'users', 'title' => 'PMI e startup', 'text' => "Preventivi, DDT, fatture attive e passive e report su costi e ricavi per tutta l'azienda.", 'link' => fb_link('PMI e startup', '/per-chi-e/pmi-e-startup/')],
            ['icon' => 'heart', 'title' => 'Operatori sanitari', 'text' => 'Fatture ai pazienti e invio delle spese al Sistema Tessera Sanitaria dallo stesso posto.', 'link' => fb_link('Operatori sanitari', '/per-chi-e/operatori-sanitari/')],
            ['icon' => 'files', 'title' => 'Studi commercialisti', 'text' => 'In arrivo: accesso ai documenti dei clienti e report pronti. Entra nel programma Early Adopter.', 'link' => fb_link('Studi commercialisti', '/per-chi-e/commercialisti/')],
        ],
    ])
    . fb_cta());

/** @param list<array{0: string, 1: string, 2: string}> $points icona, titolo, testo */
function fb_points(string $title, array $points, string $bg = 'none'): string
{
    return fb_block('features-grid', [
        'title' => $title,
        'columns' => '2',
        'background' => $bg,
        'cards' => array_map(static fn (array $p): array => ['icon' => $p[0], 'title' => $p[1], 'text' => $p[2]], $points),
    ]);
}

fb_page(['title' => 'Professionisti e forfettari', 'slug' => 'professionisti-e-forfettari', 'parent' => 'per-chi-e', 'order' => 1, 'seo' => ['Fatturazione elettronica per forfettari e professionisti – Feesbee', 'Fatture elettroniche, incassi e stima delle tasse del regime forfettario in un unico posto. Da 4,99 € al mese, 30 giorni gratis.']],
    fb_block('hero-split', [
        'title' => 'Fatturi in due minuti e sai *quante tasse* ti aspettano.',
        'text' => 'Per chi lavora in proprio: fatture allo SdI, clienti dalla partita IVA e una stima sempre aggiornata di imposte e contributi.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ])
    . fb_points('Le quattro cose che fai ogni mese, più veloci.', [
        ['document', 'Fatture in pochi passaggi', 'Scegli cliente e servizio, invia allo SdI, la fattura resta in archivio.'],
        ['users', 'Clienti dalla partita IVA', 'I dati arrivano dalla Camera di Commercio, tu non ricopi niente.'],
        ['calendar', 'Incassi sotto controllo', 'Dashboard e calendario ti dicono chi ha pagato e chi no.'],
        ['percent', 'Tasse senza sorprese', 'La previsione imposte stima quanto dovrai versare, regime forfettario compreso.'],
    ])
    . fb_block('content-split', [
        'title' => 'In ogni momento sai:',
        'text' => '',
        'items' => "quanto hai fatturato quest'anno\nquanto è entrato davvero\nquali fatture aspettano ancora il pagamento\nquanto metterai da parte per le tasse",
        'background' => 'sand',
    ])
    . fb_block('content-split', [
        'title' => 'Lo usano consulenti, freelance, sviluppatori, designer e professionisti sanitari.',
        'text' => "Se emetti fatture con la tua partita IVA, Feesbee è pensato per te. Se il tuo lavoro è in ambito sanitario, c'è anche l'invio al Sistema TS.",
        'link' => fb_link('Inizia la prova gratuita', FB_REGISTER),
        'link_style' => 'button',
    ])
    . fb_cta());

fb_page(['title' => 'PMI e startup', 'slug' => 'pmi-e-startup', 'parent' => 'per-chi-e', 'order' => 2, 'seo' => ['Fatturazione elettronica per PMI e startup – Feesbee', 'Fatture attive e passive, preventivi, DDT, clienti, fornitori e report su costi e ricavi per la tua azienda. Prova Feesbee 30 giorni gratis.']],
    fb_block('hero-split', [
        'title' => "Fatture, documenti e numeri dell'azienda in *un solo strumento*.",
        'text' => "Dal preventivo all'incasso, dalle fatture dei fornitori al margine del mese. Senza fogli Excel che non si parlano.",
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Confronta i piani', '/prezzi/'),
    ])
    . fb_points('Tutto il ciclo commerciale, in ordine.', [
        ['send', 'Fatture attive e passive', 'Invii allo SdI e ricevi dai fornitori nello stesso posto.'],
        ['files', 'Documenti commerciali', 'Preventivi, ordini, proforma e DDT con gli stessi dati della fattura.'],
        ['users', 'Clienti e fornitori', 'Anagrafiche dalla partita IVA o create dalle fatture ricevute.'],
        ['box', 'Catalogo', 'Prodotti e servizi con prezzo e IVA, pronti da inserire.'],
    ])
    . fb_block('content-split', [
        'title' => 'I numeri che chiede il tuo socio, senza chiederli al commercialista:',
        'text' => '',
        'items' => "fatturato e costi del periodo\nmargine operativo e saldo di cassa\nclienti che pagano in ritardo\nfornitori su cui spendi di più",
        'background' => 'sand',
    ])
    . fb_block('content-split', [
        'title' => 'Per piccole imprese, startup, società di servizi, agenzie e studi.',
        'text' => 'Il piano Advanced include fino a 800 fatture: abbastanza per la maggior parte delle piccole aziende.',
        'link' => fb_link('Confronta i piani', '/prezzi/'),
        'link_style' => 'button',
    ])
    . fb_cta());

fb_page(['title' => 'Operatori sanitari', 'slug' => 'operatori-sanitari', 'parent' => 'per-chi-e', 'order' => 3, 'seo' => ['Fatture e invio al Sistema Tessera Sanitaria – Feesbee', 'Per medici, dentisti, psicologi e fisioterapisti: fatture e invio delle spese al Sistema Tessera Sanitaria dallo stesso software.']],
    fb_block('hero-split', [
        'title' => 'Fatture e Sistema Tessera Sanitaria, in *un solo software*.',
        'text' => 'Registri la prestazione una volta. Feesbee la usa per la fattura e per l\'invio al Sistema TS, in tempo reale o a fine giornata.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ])
    . fb_points('Meno tempo sulle comunicazioni obbligatorie.', [
        ['files', 'Prestazioni in archivio', 'Le registri in Feesbee e restano consultabili.'],
        ['heart', 'Invio al Sistema TS', 'Diretto dalla piattaforma, senza un secondo programma.'],
        ['clock', 'Quando vuoi tu', 'In tempo reale o tutti insieme a fine giornata.'],
        ['calendar', 'Storico degli invii', 'Sai cosa hai trasmesso e quando.'],
    ])
    . fb_block('content-split', [
        'title' => 'Lo usano medici, dentisti, psicologi, fisioterapisti e altri operatori sanitari.',
        'text' => '',
        'background' => 'sand',
    ])
    . fb_cta(['title' => "Prova l'invio al *Sistema TS* gratis per 30 giorni."]));

fb_page(['title' => 'Studi commercialisti', 'slug' => 'commercialisti', 'parent' => 'per-chi-e', 'order' => 4, 'seo' => ['Feesbee per commercialisti: programma Early Adopter', "Stiamo costruendo gli strumenti per gli studi: accesso ai documenti dei clienti e report pronti. Entra nel programma Early Adopter."]],
    fb_block('hero-split', [
        'eyebrow' => 'In sviluppo',
        'title' => 'I documenti dei tuoi clienti, *senza rincorrerli*.',
        'text' => "Stiamo costruendo l'area studio di Feesbee: fatture e report dei clienti consultabili quando ti servono. Cerchiamo studi che la provino per primi.",
        'primary' => fb_link('Candida il tuo studio', 'mailto:' . FB_MAIL . '?subject=Early%20Adopter%20studi'),
    ])
    . fb_points('Cosa stiamo costruendo', [
        ['files', 'Documenti dei clienti', 'Fatture e documenti consultabili senza email o chiavette.'],
        ['chart', 'Report pronti', 'La situazione economica del cliente in una schermata.'],
        ['box', 'Dati in ordine', 'Fatture, documenti e report organizzati per cliente.'],
        ['chat', 'Collaborazione', 'Meno scambi di file, più informazioni condivise.'],
    ])
    . fb_block('content-split', [
        'title' => 'Cosa ottieni come Early Adopter',
        'text' => '',
        'items' => "accesso in anteprima alle funzioni per gli studi\nun canale diretto con chi sviluppa il prodotto\nvoce in capitolo su cosa costruiamo prima",
        'background' => 'sand',
    ])
    . fb_block('content-split', [
        'title' => 'Feesbee è nato da un commercialista e da uno sviluppatore.',
        'text' => "Per questo vogliamo costruire l'area studio insieme a chi la userà ogni giorno.\n\n[Modulo da collegare] Nome e cognome · Studio · Email · Telefono (facoltativo) · Quanti clienti seguite? · Cosa vorresti da Feesbee?",
        'link' => fb_link('Candida il tuo studio', 'mailto:' . FB_MAIL . '?subject=Early%20Adopter%20studi'),
        'link_style' => 'button',
        'background' => 'dark',
    ]));

/* ------------------------------------------------------------------ prezzi e migrazione */

fb_page(['title' => 'Prezzi', 'slug' => 'prezzi', 'order' => 3, 'seo' => ['Prezzi software fatturazione elettronica da 4,99 € – Feesbee', 'Tre piani da 4,99 €, 12,99 € e 21,99 € al mese + IVA. Stesse funzioni, cambia il numero di fatture. 30 giorni gratis, nessun vincolo.']],
    fb_block('pricing-cards', [
        'title' => 'Tre piani. Cambia solo *quante fatture* fai.',
        'heading_h1' => true,
        'text' => 'Tutte le funzioni sono incluse in ogni piano. Provi gratis per 30 giorni, poi scegli. Annuale: risparmi fino al 15%.',
        'includes_title' => 'In tutti i piani',
        'includes' => "Fatture elettroniche attive e passive\nPreventivi, ordini, proforma e DDT\nClienti e fornitori\nProdotti e servizi\nReport e statistiche\nPrevisione imposte\nPersonalizzazione dei documenti",
        'note' => 'Visure e bilanci si pagano a consumo con il wallet. Migrazione dati dal tuo vecchio gestionale: la facciamo noi.',
    ])
    . fb_block('faq', ['title' => 'Prima di iniziare', 'category' => $faqTerms['prezzi'], 'limit' => 10])
    . fb_block('content-split', [
        'title' => 'Hai un dubbio sui piani?',
        'text' => 'Scrivici e ti aiutiamo a scegliere quello giusto.',
        'link' => fb_link('Scrivici', '/contatti/'),
        'link_style' => 'button',
        'background' => 'sand',
    ])
    . fb_cta());

$migrationMail = 'mailto:' . FB_MAIL . '?subject=Richiesta%20migrazione';
fb_page(['title' => 'Migrazione dati', 'slug' => 'migrazione-dati', 'order' => 4, 'seo' => ['Cambia software di fatturazione senza perdere i dati – Feesbee', 'Passa a Feesbee dal tuo gestionale attuale: importiamo noi clienti, storico fatture e catalogo prodotti. Richiedi la migrazione.']],
    fb_block('hero-split', [
        'title' => 'Cambia gestionale senza ricominciare *da zero*.',
        'text' => 'Ci dici quale software usi, noi trasferiamo clienti, fatture e catalogo in Feesbee. Al primo accesso trovi già tutto lo storico.',
        'primary' => fb_link('Richiedi la migrazione', $migrationMail),
        'note' => '[Gratuita / inclusa nei piani: da confermare] · [Tempo medio: X giorni lavorativi]',
    ])
    . fb_points('Cosa portiamo in Feesbee', [
        ['users', 'Clienti', 'Le anagrafiche, pronte per le prossime fatture.'],
        ['document', 'Fatture', 'Lo storico, consultabile come prima.'],
        ['box', 'Prodotti e servizi', 'Il catalogo con prezzi e aliquote.'],
        ['search', 'Altri dati', 'Dipende dal tuo gestionale: chiedici e verifichiamo.'],
    ])
    . fb_block('steps', [
        'eyebrow' => '',
        'title' => 'Come funziona',
        'steps' => [
            ['title' => 'Ci racconti da dove parti', 'text' => 'Compili il modulo con il nome del tuo software.'],
            ['title' => 'Controlliamo i dati', 'text' => 'Verifichiamo cosa si può importare e prepariamo il trasferimento.'],
            ['title' => 'Ritrovi tutto in Feesbee', 'text' => 'Ti avvisiamo quando i dati sono pronti.'],
        ],
    ])
    . fb_block('content-split', [
        'title' => 'Lo fa una persona, *non uno script*.',
        'text' => "Ogni migrazione la segue il nostro team, a mano. È più lento di un import automatico, ma controlliamo che ogni dato arrivi al posto giusto.",
        'background' => 'dark',
    ])
    . fb_block('content-split', [
        'title' => 'Richiedi la migrazione',
        'text' => "Ti rispondiamo con cosa possiamo importare e i tempi.\n\n[Modulo da collegare: per ora il pulsante apre una mail.]",
        'link' => fb_link('Richiedi la migrazione', $migrationMail),
        'link_style' => 'button',
    ])
    . fb_cta());

/* ------------------------------------------------------------------ azienda e risorse */

fb_page(['title' => 'Chi siamo', 'slug' => 'chi-siamo', 'order' => 5, 'seo' => ['Chi siamo: la storia di Feesbee', 'Feesbee nasce da un commercialista e da uno sviluppatore stanchi di software di fatturazione complicati. Ecco chi siamo e come lavoriamo.']],
    fb_block('hero-minimal', [
        'title' => 'Un commercialista e uno sviluppatore. *Stanchi* dei soliti gestionali.',
        'subtitle' => 'Feesbee nasce da una domanda semplice: perché fare una fattura deve essere così complicato?',
        'breadcrumb' => true,
    ])
    . fb_block('content-split', [
        'eyebrow' => 'La storia',
        'title' => 'Due punti di vista sullo stesso problema.',
        'text' => "Uno di noi progetta prodotti digitali. L'altro lavora ogni giorno con le fatture dei suoi clienti, e vede gli stessi errori ripetersi. Confrontando i software che c'erano, li abbiamo trovati complicati e lontani da chi li usa davvero. Così abbiamo deciso di costruirne uno diverso.",
    ])
    . fb_block('content-split', [
        'title' => "Chi c'è dietro",
        'text' => '[Nome Cognome, ruolo] e [Nome Cognome, ruolo]. Feesbee è un prodotto di Bee Bee s.r.l. [foto]',
        'background' => 'sand',
    ])
    . fb_block('content-split', [
        'eyebrow' => 'Come lavoriamo',
        'title' => 'Costruito con chi lo usa.',
        'text' => "Molte funzioni di Feesbee nascono da una richiesta di un utente. Leggiamo ogni messaggio e decidiamo cosa costruire dopo partendo da lì.",
        'link' => fb_link('Prova Feesbee gratis', FB_REGISTER),
        'link_style' => 'button',
    ]));

fb_page(['title' => 'Lavora con noi', 'slug' => 'lavora-con-noi', 'order' => 6, 'seo' => ['Lavora con noi – Feesbee', 'Non abbiamo posizioni aperte, ma siamo sempre felici di conoscere sviluppatori, designer e persone che conoscono il fisco. Mandaci il CV.']],
    fb_block('hero-minimal', [
        'title' => 'Nessuna posizione aperta. Ma *scrivici* lo stesso.',
        'subtitle' => 'Feesbee è un progetto piccolo e in crescita. Quando cerchiamo qualcuno, partiamo da chi ci ha già scritto. Raccontaci cosa sai fare e cosa ti piacerebbe costruire.',
        'breadcrumb' => true,
    ])
    . fb_block('content-split', [
        'title' => 'Invia candidatura',
        'text' => '[Modulo da collegare: per ora il pulsante apre una mail.]',
        'link' => fb_link('Invia candidatura', 'mailto:' . FB_MAIL . '?subject=Candidatura'),
        'link_style' => 'button',
        'background' => 'sand',
    ]));

fb_page(['title' => 'Contatti', 'slug' => 'contatti', 'order' => 7, 'seo' => ['Contatti – Feesbee', 'Scrivi a info@feesbee.com o usa il modulo: ti rispondiamo entro [X] giorni lavorativi. Per assistenza sull\'uso, vai alla pagina Supporto.']],
    fb_block('hero-minimal', [
        'title' => 'Scrivici, ti risponde *una persona*.',
        'subtitle' => 'Domande sul prodotto, sui prezzi o sulla migrazione: ti rispondiamo entro [X] giorni lavorativi.',
        'breadcrumb' => true,
    ])
    . fb_block('features-grid', [
        'title' => '',
        'columns' => '2',
        'cards' => [
            ['icon' => 'chat', 'title' => FB_MAIL, 'text' => 'Scrivici per domande su prodotto, prezzi e migrazione.', 'link' => fb_link(FB_MAIL, 'mailto:' . FB_MAIL)],
            ['icon' => 'shield', 'title' => 'Sei già cliente e hai un problema?', 'text' => 'Vai al supporto →', 'link' => fb_link('Supporto', '/supporto/')],
        ],
    ]));

fb_page(['title' => 'Supporto', 'slug' => 'supporto', 'order' => 8, 'seo' => ['Assistenza e supporto – Feesbee', "Aiuto sull'uso di Feesbee, sulla fatturazione elettronica, sulla migrazione dati e sull'apertura della partita IVA. Scrivici dal modulo."]],
    fb_block('hero-minimal', [
        'title' => 'Ti aiutiamo con Feesbee, *e non solo*.',
        'subtitle' => 'Se hai un problema con la piattaforma o un dubbio sulla fatturazione elettronica, scrivici. Rispondiamo noi, non un bot.',
        'breadcrumb' => true,
    ])
    . fb_block('content-split', [
        'title' => 'Possiamo aiutarti con',
        'text' => '',
        'items' => "l'uso della piattaforma\ndubbi sulla fatturazione elettronica e sulle fatture scartate\nla migrazione dei dati dal tuo vecchio gestionale\nl'apertura della partita IVA [verificare se è un servizio offerto e a quali condizioni]",
    ])
    . fb_block('content-split', [
        'title' => 'Raccontaci di cosa hai bisogno',
        'text' => "Scegli l'argomento e scrivi due righe. Ti ricontattiamo con la risposta o con i passi da fare.",
        'link' => fb_link('Scrivi al supporto', 'mailto:' . FB_MAIL . '?subject=Supporto'),
        'link_style' => 'button',
        'background' => 'sand',
    ]));

fb_page(['title' => 'Domande frequenti', 'slug' => 'faq', 'order' => 9, 'seo' => ['Domande frequenti su Feesbee e fatturazione elettronica', 'Prova gratuita, prezzi, SdI, fatture passive, Sistema Tessera Sanitaria e migrazione: le risposte alle domande più comuni su Feesbee.']],
    fb_block('hero-minimal', [
        'title' => 'Domande frequenti',
        'subtitle' => 'Non trovi la risposta? Scrivici in fondo alla pagina.',
        'breadcrumb' => true,
    ])
    . fb_block('faq', ['title' => 'Generali', 'category' => $faqTerms['generali'], 'limit' => 20])
    . fb_block('faq', ['title' => 'Fatturazione', 'category' => $faqTerms['fatturazione'], 'limit' => 20])
    . fb_block('content-split', [
        'title' => 'Non trovi la risposta?',
        'text' => 'Scrivici: ti risponde una persona.',
        'link' => fb_link('Scrivici', '/contatti/'),
        'link_style' => 'button',
        'background' => 'sand',
    ]));

fb_page(['title' => "Guide all'uso", 'slug' => 'guide-all-uso', 'order' => 10],
    fb_block('hero-minimal', [
        'title' => "Guide all'uso",
        'subtitle' => 'Stiamo scrivendo le guide passo passo. Intanto, se ti blocchi, scrivici: ti rispondiamo noi.',
        'breadcrumb' => true,
    ])
    . fb_block('content-split', [
        'title' => 'Prime guide in arrivo',
        'text' => '',
        'items' => "Come creare e inviare la prima fattura\nCome aggiungere un cliente dalla partita IVA\nCome leggere dashboard e report\nCome impostare logo e template",
        'link' => fb_link('Scrivi al supporto', '/supporto/'),
        'link_style' => 'button',
    ]));

$blog = fb_page(['title' => 'Guide sulla fatturazione elettronica', 'slug' => 'guide', 'order' => 11, 'seo' => ['Guide sulla fatturazione elettronica – Feesbee', 'Guide pratiche su fatturazione elettronica, scarti SdI, note di credito, reverse charge e fatture senza IVA, oltre alle novità di Feesbee.']], '');

update_option('show_on_front', 'page');
update_option('page_on_front', $home);
update_option('page_for_posts', $blog);
WP_CLI::log('Lettura: Home come pagina iniziale, /guide/ come pagina articoli');

/* ------------------------------------------------------------------ menu */

/**
 * @param list<array{0: string, 1: string|int, 2?: string, 3?: list<mixed>, 4?: string}> $items titolo, pagina (percorso) o URL, classi, figli, descrizione
 */
function fb_menu(string $name, string $location, array $items): void
{
    $menu = wp_get_nav_menu_object($name);
    if ($menu) {
        wp_delete_nav_menu($menu->term_id);
    }
    $menuId = (int) wp_create_nav_menu($name);
    $add = static function (array $items, int $parent) use (&$add, $menuId): void {
        foreach ($items as $i => $item) {
            [$title, $target] = $item;
            $page = is_string($target) && !str_contains($target, ':') && !str_starts_with($target, '#') ? get_page_by_path($target) : null;
            $args = [
                'menu-item-title' => $title,
                'menu-item-status' => 'publish',
                'menu-item-parent-id' => $parent,
                'menu-item-position' => $i + 1,
                'menu-item-classes' => $item[2] ?? '',
                'menu-item-description' => $item[4] ?? '',
            ];
            $args += $page
                ? ['menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID]
                : ['menu-item-type' => 'custom', 'menu-item-url' => (string) $target];
            $id = (int) wp_update_nav_menu_item($menuId, 0, $args);
            if (!empty($item[3])) {
                $add($item[3], $id);
            }
        }
    };
    $add($items, 0);
    $locations = get_theme_mod('nav_menu_locations', []);
    $locations[$location] = $menuId;
    set_theme_mod('nav_menu_locations', $locations);
    WP_CLI::log("Menu: {$name}");
}

$featureColumns = [];
foreach ($groups as $groupName => $features) {
    $featureColumns[] = [$groupName, '#', '', array_map(static fn (array $f): array => [$f[1], 'funzionalita/' . $f[0]], $features)];
}
$featureColumns[] = ['Tutte le funzionalità', 'funzionalita', 'mega-footer'];
$audiences = [
    ['Professionisti e forfettari', 'per-chi-e/professionisti-e-forfettari', '', [], 'Fatture, incassi e tasse del forfettario'],
    ['PMI e startup', 'per-chi-e/pmi-e-startup', '', [], 'Tutto il ciclo commerciale, in ordine'],
    ['Operatori sanitari', 'per-chi-e/operatori-sanitari', '', [], 'Fatture e Sistema Tessera Sanitaria'],
    ['Studi commercialisti', 'per-chi-e/commercialisti', '', [], 'Programma Early Adopter'],
];

fb_menu('Feesbee · Principale', 'primary', [
    ['Funzionalità', 'funzionalita', 'mega-columns', $featureColumns],
    ['Per chi è', 'per-chi-e', 'mega-cards', $audiences],
    ['Prezzi', 'prezzi'],
    ['Cambia gestionale', 'migrazione-dati'],
    ['Risorse', '#', 'mega-links', [
        ['Guide', 'guide'],
        ["Guide all'uso", 'guide-all-uso'],
        ['Domande frequenti', 'faq'],
        ['Supporto', 'supporto'],
    ]],
]);
fb_menu('Feesbee · Footer', 'footer', [
    ['Prodotto', '#', '', [
        ['Funzionalità', 'funzionalita'],
        ['Prezzi', 'prezzi'],
        ['Cambia gestionale', 'migrazione-dati'],
        ['Guide', 'guide'],
    ]],
    ['Per chi è', '#', '', array_map(static fn (array $a): array => [$a[0], $a[1]], $audiences)],
    ['Aiuto', '#', '', [
        ['Domande frequenti', 'faq'],
        ['Supporto', 'supporto'],
        ['Contatti', 'contatti'],
    ]],
    ['Feesbee', '#', '', [
        ['Chi siamo', 'chi-siamo'],
        ['Lavora con noi', 'lavora-con-noi'],
    ]],
]);
$privacy = (int) get_option('wp_page_for_privacy_policy');
fb_menu('Feesbee · Note legali', 'legal', array_values(array_filter([
    $privacy ? ['Privacy policy', get_page_uri($privacy)] : null,
    get_page_by_path('cookie-policy') ? ['Cookie policy', 'cookie-policy'] : null,
])));

flush_rewrite_rules(false);
WP_CLI::success('Sito creato. Le parti tra [parentesi quadre] sono da verificare.');
