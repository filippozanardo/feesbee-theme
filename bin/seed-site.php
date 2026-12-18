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
/** Area Studio per i commercialisti. [URL da confermare] */
const FB_STUDIO = 'https://app.feesbee.com/studio';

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
 * @param array{title: string, slug: string, parent?: string, order?: int, seo?: array{0: string, 1: string}, template?: string, noindex?: bool, status?: string} $page
 *        template: 'landing' = header e footer ridotti (page-templates/landing.php);
 *        noindex: esclusa dai motori di ricerca (meta _feesbee_noindex, vedi Setup\Robots).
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
        'post_status' => $page['status'] ?? 'publish',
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

    update_post_meta($id, '_wp_page_template', ($page['template'] ?? '') === 'landing' ? 'page-templates/landing.php' : 'default');
    if (!empty($page['noindex'])) {
        update_post_meta($id, '_feesbee_noindex', '1');
    } else {
        delete_post_meta($id, '_feesbee_noindex');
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
    // Rank Math: noindex anche nel suo meta, così la pagina esce dalla sitemap.
    if (class_exists('RankMath')) {
        if (!empty($page['noindex'])) {
            update_post_meta($id, 'rank_math_robots', ['noindex', 'follow']);
        } else {
            delete_post_meta($id, 'rank_math_robots');
        }
    }

    WP_CLI::log(($existing ? 'Aggiornata ' : 'Creata    ') . '/' . $path . '/');

    return (int) $id;
}

/* ------------------------------------------------------------------ opzioni */

update_field('footer_claim', 'Fatture elettroniche per forfettari, professionisti e PMI. Fatte bene, al primo invio.', 'option');
update_field('company_line', '© ' . wp_date('Y') . ' Feesbee è un prodotto di Bee Bee s.r.l. · P. IVA 11800570969', 'option');
update_field('cta_label', 'Prova gratis', 'option');
// Piani come nel catalogo dell'app (config/feesbee-plans.php): Basic, Pro, Business. Prezzi: [da confermare, TASK-094].
update_field('plans', [
    ['name' => 'Basic', 'description' => 'Per iniziare: fatture, documenti, scadenze e pagamenti.', 'invoices' => "130 fatture elettroniche l'anno", 'price_month' => 4.99, 'price_year' => 53.99, 'features' => "Fatture attive e passive\nPreventivi, proforma, ordini e DDT\nScadenze, solleciti e incasso online\nAccesso del commercialista\n1 membro del team", 'highlighted' => 0, 'cta' => fb_link('Prova Basic gratis', FB_REGISTER)],
    ['name' => 'Pro', 'description' => 'Più controllo: report e previsione imposte.', 'invoices' => "260 fatture elettroniche l'anno", 'price_month' => 12.99, 'price_year' => 136.99, 'features' => "Tutto quello che c'è in Basic\nReport su costi, ricavi, clienti e fornitori\nPrevisione imposte\nFino a 5 membri del team", 'highlighted' => 1, 'cta' => fb_link('Prova Pro gratis', FB_REGISTER)],
    ['name' => 'Business', 'description' => 'Per attività strutturate, con più persone al lavoro.', 'invoices' => "800 fatture elettroniche l'anno", 'price_month' => 21.99, 'price_year' => 223.99, 'features' => "Tutto quello che c'è in Pro\nFino a 10 membri del team\n[Riconciliazione bancaria e API: in arrivo]", 'highlighted' => 0, 'cta' => fb_link('Prova Business gratis', FB_REGISTER)],
], 'option');
WP_CLI::log('Opzioni: footer, piani e prezzi');

/* ------------------------------------------------------------------ FAQ */

/**
 * Crea o aggiorna le FAQ (CPT faq) per categoria; restituisce gli id dei termini per slug.
 *
 * @param array<string, string> $names slug => nome della categoria
 * @param array<string, list<array{0: string, 1: string}>> $faqs slug => [domanda, risposta]
 * @return array<string, int>
 */
function fb_faqs(array $names, array $faqs): array
{
    $terms = [];
    foreach ($names as $slug => $name) {
        $term = get_term_by('slug', $slug, 'faq_categoria');
        if (!$term) {
            $created = wp_insert_term($name, 'faq_categoria', ['slug' => $slug]);
            $terms[$slug] = is_wp_error($created) ? 0 : (int) $created['term_id'];
        } else {
            $terms[$slug] = (int) $term->term_id;
        }
    }
    foreach ($faqs as $slug => $items) {
        foreach ($items as $order => [$question, $answer]) {
            $existing = get_posts([
                'post_type' => 'faq',
                'title' => $question,
                'post_status' => 'any',
                'numberposts' => -1,
                'tax_query' => [['taxonomy' => 'faq_categoria', 'terms' => $terms[$slug]]],
            ]);
            $id = wp_insert_post(wp_slash([
                'ID' => $existing ? $existing[0]->ID : 0,
                'post_type' => 'faq',
                'post_status' => 'publish',
                'post_title' => $question,
                'post_content' => "<!-- wp:paragraph -->\n<p>" . esc_html($answer) . "</p>\n<!-- /wp:paragraph -->",
                'menu_order' => $order,
            ]));
            wp_set_object_terms((int) $id, [$terms[$slug]], 'faq_categoria');
        }
        // Domande non più nell'elenco (testo cambiato o rimosso): nel cestino, recuperabili.
        $keep = array_column($items, 0);
        foreach (get_posts(['post_type' => 'faq', 'post_status' => 'publish', 'numberposts' => -1, 'tax_query' => [['taxonomy' => 'faq_categoria', 'terms' => $terms[$slug]]]]) as $stale) {
            if (!in_array($stale->post_title, $keep, true)) {
                wp_trash_post($stale->ID);
            }
        }
    }
    WP_CLI::log('FAQ: ' . array_sum(array_map('count', $faqs)) . ' domande in ' . count($faqs) . ' categorie');

    return $terms;
}

/**
 * Crea o aggiorna un contenuto (articolo o CPT) cercandolo per slug.
 *
 * @param array{type: string, title: string, slug: string, excerpt?: string, content: string, categories?: list<int>, date?: string, sticky?: bool, status?: string} $post
 */
function fb_post(array $post): int
{
    $existing = get_posts(['post_type' => $post['type'], 'name' => $post['slug'], 'post_status' => 'any', 'numberposts' => 1]);
    $postarr = [
        'ID' => $existing ? $existing[0]->ID : 0,
        'post_type' => $post['type'],
        'post_status' => $post['status'] ?? 'publish',
        'post_title' => $post['title'],
        'post_name' => $post['slug'],
        'post_excerpt' => $post['excerpt'] ?? '',
        'post_content' => $post['content'],
    ];
    if (isset($post['date'])) {
        $postarr['post_date'] = $post['date'];
        $postarr['post_date_gmt'] = get_gmt_from_date($post['date']);
    }
    $id = wp_insert_post(wp_slash($postarr), true);
    if (is_wp_error($id)) {
        WP_CLI::error($post['title'] . ': ' . $id->get_error_message());
    }
    if (isset($post['categories'])) {
        wp_set_post_categories($id, $post['categories']);
    }
    if (isset($post['sticky'])) {
        $post['sticky'] ? stick_post($id) : unstick_post($id);
    }

    return (int) $id;
}

/** Paragrafi e titoli in blocchi core, da testo semplice: righe "## Titolo", "- voce", il resto paragrafi. */
function fb_prose(string $text): string
{
    $out = '';
    $list = [];
    $flush = static function () use (&$list, &$out): void {
        if ($list !== []) {
            $out .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode('', array_map(static fn (string $li): string => "<!-- wp:list-item -->\n<li>{$li}</li>\n<!-- /wp:list-item -->", $list)) . "</ul>\n<!-- /wp:list -->\n\n";
            $list = [];
        }
    };
    foreach (preg_split('/\n\s*\n|\n(?=## |- )/', trim($text)) ?: [] as $chunk) {
        $chunk = trim($chunk);
        if ($chunk === '') {
            continue;
        }
        if (str_starts_with($chunk, '- ')) {
            $list[] = wp_kses_post(substr($chunk, 2));
            continue;
        }
        $flush();
        if (str_starts_with($chunk, '## ')) {
            $out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html(substr($chunk, 3)) . "</h2>\n<!-- /wp:heading -->\n\n";
        } else {
            $out .= "<!-- wp:paragraph -->\n<p>" . wp_kses_post($chunk) . "</p>\n<!-- /wp:paragraph -->\n\n";
        }
    }
    $flush();

    return $out;
}

// Ogni domanda compare una volta sola, in una sola categoria: la pagina /faq/ le mostra tutte insieme
// (e lo schema FAQPage non deve avere doppioni). Prova e vincoli stanno in "prezzi", il Sistema TS in "sanitari".
$faqs = [
    'generali' => [
        ['Serve la carta di credito per la prova?', 'No. La prova parte quando registri la tua azienda; la carta serve solo quando scegli un piano.'],
        ['Devo installare qualcosa?', 'No, Feesbee funziona dal browser su computer, tablet e smartphone.'],
        ['Serve la firma digitale?', 'No, basta registrarsi.'],
        ['Come passo a Feesbee da un altro software?', 'Importi da solo le fatture XML (anche in ZIP o firmate .p7m) e clienti e prodotti da CSV o Excel. Se preferisci, il trasloco lo facciamo noi.'],
        ['Il mio commercialista può vedere le fatture?', "Sì, gratis e su ogni piano: lo inviti da Impostazioni › Commercialista e lui vede fatture e documenti nella sua area Studio."],
        ["Chi c'è dietro Feesbee?", 'Bee Bee s.r.l., fondata da un commercialista e da uno sviluppatore.'],
    ],
    'fatturazione' => [
        ['Feesbee invia le fatture allo SdI?', 'Sì, le trasmetti direttamente dalla piattaforma e ne segui lo stato.'],
        ['Ricevo anche le fatture dei fornitori?', 'Sì, arrivano in Feesbee in automatico, con XML, PDF e allegati. Il fornitore viene creato dai dati della fattura.'],
        ['Va bene per il regime forfettario?', 'Sì: natura IVA e bollo si impostano una volta e valgono per le nuove fatture. La previsione imposte (piani Pro e Business) supporta forfettario, ordinario e società di capitali.'],
        ['Posso creare preventivi e DDT?', 'Sì: preventivi, proforma, ordini e DDT, in tutti i piani. Il preventivo si manda con un link, il cliente lo accetta online e tu lo converti in fattura.'],
        ['Posso fare note di credito?', 'Sì: da una fattura accettata dallo SdI crei la nota di credito in un clic, totale o parziale.'],
        ['Posso far pagare le fatture online?', 'Sì, con il tuo account Stripe: il cliente paga dal link della fattura o dal QR nel PDF, e il pagamento si registra da solo. Nel PDF puoi mettere anche il QR per il bonifico.'],
        ['Feesbee manda i solleciti di pagamento?', 'Sì, a mano o in automatico a 7, 15 e 30 giorni dalla scadenza. Si fermano da soli quando la fattura è pagata.'],
        ['Le fatture sono conservate a norma?', "[Da confermare: la conservazione a norma passa dall'intermediario SdI. Durata e condizioni da confermare prima di pubblicare.]"],
        ['Posso mettere il mio logo sulle fatture?', 'Sì: logo, colore e tre modelli tra cui scegliere.'],
    ],
    'prezzi' => [
        ['Quanto dura la prova gratuita?', '30 giorni gratis, senza carta. Durante la prova puoi inviare fino a 30 fatture allo SdI; report e previsione imposte si attivano con i piani Pro e Business.'],
        ["Le fatture del piano sono all'anno o al mese?", "All'anno, e contano gli invii allo SdI (le autofatture no). Con l'abbonamento mensile ogni mese ricevi un dodicesimo della quota; con l'annuale la ricevi tutta subito."],
        ['Cosa succede se supero le fatture del mio piano?', 'Compri un pacchetto da 10, 50 o 100 invii, oppure passi al piano superiore. Hai anche 5 invii di tolleranza. I pacchetti valgono fino alla fine del periodo di abbonamento.'],
        ['Posso cambiare piano?', 'Sì. Gli invii già accreditati restano; la quota del nuovo piano vale dal periodo successivo.'],
        ['Il commercialista paga qualcosa?', "No. L'accesso dello studio è gratuito, è incluso in ogni piano e non occupa un posto utente."],
        ["Cos'è l'add-on AI?", "Un componente aggiuntivo, mensile o annuale, valido su qualsiasi piano: l'assistente risponde sui tuoi numeri, prepara bozze di fattura da testo o dalla voce e registra le spese da una foto. [Prezzo da definire]"],
        ['Dopo la prova sono vincolato?', 'No. Se non rinnovi non puoi più usare i servizi, ma i documenti che hai caricato restano tuoi.'],
    ],
];
$faqTerms = fb_faqs(['generali' => 'Generali', 'fatturazione' => 'Fatturazione', 'prezzi' => 'Prezzi'], $faqs);

/* ------------------------------------------------------------------ blocchi ricorrenti */

// Solo fatti già nei copy approvati; quello che non è verificato resta tra parentesi quadre.
const FB_TRUST = "Invio allo SdI incluso in ogni piano\nNessuna installazione: funziona dal browser\nPagamenti dei servizi con Stripe\nAssistenza in italiano, da persone\n[Dati su server in UE: da verificare]";

function fb_trust(): string
{
    return fb_block('trust-strip', ['items' => FB_TRUST]);
}

function fb_guarantee(): string
{
    return fb_block('guarantee', [
        'title' => 'Provi senza rischi',
        'text' => '30 giorni gratis, senza carta. Se poi non rinnovi, i documenti che hai caricato restano tuoi.',
    ]);
}

/**
 * Righe della tabella di confronto: fatture incluse dalle opzioni "Piani e prezzi", poi le funzioni comuni.
 *
 * @return list<array{feature: string, plan1: string, plan2: string, plan3: string}>
 */
function fb_plan_rows(): array
{
    $plans = array_values((array) get_field('plans', 'option'));
    $col = static fn (int $i, string $key): string => (string) ($plans[$i][$key] ?? '');

    return [
        ['feature' => 'Fatture elettroniche incluse', 'plan1' => $col(0, 'invoices'), 'plan2' => $col(1, 'invoices'), 'plan3' => $col(2, 'invoices')],
        ['feature' => 'Membri del team', 'plan1' => '1', 'plan2' => 'fino a 5', 'plan3' => 'fino a 10'],
        ['feature' => 'Fatture attive e passive, invio allo SdI', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Preventivi, ordini, proforma, DDT', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Note di credito, autofatture, fatture ricorrenti', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Scadenze, solleciti e incasso online', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Clienti, fornitori, catalogo, registro spese', 'plan1' => '✓', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Accesso del commercialista', 'plan1' => 'gratis', 'plan2' => 'gratis', 'plan3' => 'gratis'],
        ['feature' => 'Report su costi, ricavi, clienti e fornitori', 'plan1' => '—', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Previsione imposte', 'plan1' => '—', 'plan2' => '✓', 'plan3' => '✓'],
        ['feature' => 'Riconciliazione bancaria e API', 'plan1' => '—', 'plan2' => '—', 'plan3' => '[in arrivo]'],
        ['feature' => 'Pacchetti di invii in più', 'plan1' => '10, 50 o 100', 'plan2' => '10, 50 o 100', 'plan3' => '10, 50 o 100'],
        ['feature' => 'Assistente AI', 'plan1' => 'add-on', 'plan2' => 'add-on', 'plan3' => 'add-on'],
        ['feature' => 'Visure, bilanci, affidabilità clienti', 'plan1' => 'a consumo', 'plan2' => 'a consumo', 'plan3' => 'a consumo'],
    ];
}

/** @return array<string, mixed> campi del modulo demo, uguali in /richiedi-demo/ e nelle varianti */
function fb_demo_form(): array
{
    return [
        'title' => 'Ti mostriamo Feesbee *sul tuo caso*.',
        'text' => 'Una videochiamata con una persona del team: guardiamo insieme come faresti le tue fatture. [Durata: da definire]',
        'points' => "Nessun impegno
Risposte sul tuo regime fiscale
Se arrivi da un altro gestionale, parliamo anche di migrazione",
        'activities' => "Libero professionista o forfettario
PMI o startup
Operatore sanitario
Studio commercialista
Altro",
        'slots' => "Mattina
Pomeriggio
[Sera]",
        'button' => 'Prenota la demo',
        'success' => 'Grazie! Ti scriviamo per fissare il giorno.',
    ];
}

/** @return array<string, mixed> calcolatore del forfettario: esempio di un professionista (coefficiente 78%) */
function fb_calculator_fields(): array
{
    return [
        'revenue' => 30000,
        'coefficient' => 78,
        'rate' => '15',
        'inps' => 26.07,
        'ateco_note' => 'Dipende dal codice ATECO: 78% per le attività professionali. Vedi la tabella dei coefficienti.',
        // Fonte: INPS, circolare n. 8 del 3/2/2026, par. 2 (26,07% = 25% IVS + 0,72% + 0,35% ISCRO), letta il 18/12/2026:
        // https://www.inps.it/content/dam/inps-site/it/scorporati/circolari-e-messaggi/2026/02/Circolare_15153/Allegati/16573_Circolare-numero-8-del-03-02-2026.pdf
        'inps_note' => "Gestione separata INPS: 26,07% nel 2026 per i professionisti senza cassa (circolare INPS n. 8/2026). Artigiani, commercianti e casse professionali hanno regole diverse.",
        'disclaimer' => 'Stima indicativa, non sostituisce il commercialista. In Feesbee la previsione si aggiorna da sola con le tue fatture.',
        'cta' => fb_link('Prova Feesbee gratis', FB_REGISTER),
    ];
}

/** @return array<string, mixed> roadmap: solo quello che è già nei copy approvati, il resto da compilare */
function fb_roadmap_fields(): array
{
    return [
        'title' => 'A cosa stiamo lavorando',
        'released' => "Area Studio per i commercialisti, gratuita su invito del cliente
Note di credito in un clic e autofatture TD16–TD29
Fatture ricorrenti e solleciti automatici
Incasso online con Stripe e QR per il bonifico
Preventivi accettati online, anche con la firma
Import di fatture XML e anagrafiche da Excel",
        'progress' => "Invio al Sistema Tessera Sanitaria
Fattura differita da più DDT",
        'planned' => "App installabile sul telefono, con le ricevute dalla fotocamera
Firma del DDT alla consegna
Riconciliazione bancaria",
        'note' => "Hai un'idea? Molte funzioni nascono da una richiesta.",
        'note_link' => fb_link('Scrivici', '/contatti/'),
    ];
}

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
    . fb_trust()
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
            ['icon' => 'wallet', 'title' => 'Incasso online', 'text' => 'Il cliente paga dal link o dal QR nel PDF, con Stripe. Il pagamento si registra da solo.', 'link' => fb_link("Scopri l'incasso online", '/funzionalita/incasso-online/')],
            ['icon' => 'send', 'title' => 'Solleciti automatici', 'text' => 'A 7, 15 e 30 giorni dalla scadenza, con il tuo testo. Si fermano quando il cliente paga.', 'link' => fb_link('Scopri i solleciti', '/funzionalita/solleciti-di-pagamento/')],
            ['icon' => 'percent', 'title' => 'Previsione imposte', 'text' => 'Stima di reddito, imposte e contributi dai tuoi dati, per forfettari, ordinari e società. Nei piani Pro e Business.', 'link' => fb_link('Scopri la previsione imposte', '/funzionalita/previsione-imposte/')],
            ['icon' => 'search', 'title' => 'Visure e bilanci', 'text' => 'Visure camerali e bilanci delle aziende con cui lavori, senza uscire da Feesbee. Paghi solo quello che richiedi.', 'link' => fb_link('Scopri visure e bilanci', '/funzionalita/visure-e-bilanci/')],
        ],
    ])
    . fb_block('content-split', [
        'eyebrow' => 'Cambi gestionale?',
        'title' => 'Porti con te clienti, fatture e catalogo. Il trasloco lo facciamo noi.',
        'text' => "Importi da solo le fatture XML e il file Excel dei clienti, oppure ci mandi l'export del tuo software e il nostro team lo importa a mano. Ritrovi lo storico al primo accesso.",
        'items' => "Fatture XML, ZIP e .p7m\nClienti e prodotti da CSV o Excel\nOppure lo facciamo noi, a mano",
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
            ['icon' => 'heart', 'title' => 'Operatori sanitari', 'text' => "L'invio delle spese al Sistema Tessera Sanitaria è in arrivo. Lascia l'email e ti avvisiamo.", 'link' => fb_link('Operatori sanitari', '/per-chi-e/operatori-sanitari/')],
            ['icon' => 'files', 'title' => 'Studi commercialisti', 'text' => "Il cliente ti invita, tu vedi gratis fatture e documenti di tutti i tuoi clienti in un'unica area.", 'link' => fb_link('Studi commercialisti', '/per-chi-e/commercialisti/')],
        ],
    ])
    . fb_block('content-split', [
        'title' => 'Tre piani, *prezzi chiari*.',
        'text' => 'Basic da 4,99 €, Pro da 12,99 €, Business da 21,99 € al mese + IVA. Tutti con 30 giorni gratis, senza carta e senza vincoli.',
        'items' => "Basic · 4,99 € al mese · 130 fatture l'anno\nPro · 12,99 € al mese · 260 fatture l'anno, report e previsione imposte\nBusiness · 21,99 € al mese · 800 fatture l'anno, fino a 10 membri del team",
        'link' => fb_link('Confronta i piani', '/prezzi/'),
        'link_style' => 'button',
    ])
    . fb_guarantee()
    . fb_block('stats', [
        'items' => [
            ['label' => 'Fatture inviate al mese [dato reale da verificare]', 'value' => '[0.000]'],
            ['label' => 'Fatture ricevute al mese [dato reale da verificare]', 'value' => '[0.000]'],
            ['label' => 'Attività che usano Feesbee [dato reale da verificare]', 'value' => '[000]'],
            ['label' => 'Di prova gratuita, senza carta', 'value' => '30 giorni'],
        ],
        'last_dark' => true,
    ])
    . fb_block('faq', ['title' => 'Domande prima di iniziare', 'category' => $faqTerms['generali'], 'limit' => 6])
    . fb_block('blog-cards', ['title' => 'Dalle guide', 'limit' => 3])
    . fb_cta());

/* ------------------------------------------------------------------ funzionalità */

// Funzioni verificate sul codice dell'app (dicembre 2026). Quello che non c'è ancora è marcato "in arrivo".
$groups = [
    'Fatturare' => [
        ['fatture-attive', 'Fatture attive', 'Crea e invia allo SdI', 'document',
            ['Fatture elettroniche: crea e invia allo SdI – Feesbee', 'Crea fatture elettroniche, calcola IVA, bollo, cassa e ritenuta in automatico e inviale allo SdI in un clic. Bozze, archivio e stato di ogni fattura.'],
            'Crea la fattura, controllala, inviala. *Fine.*',
            'Scegli cliente e prodotti, Feesbee calcola imponibile, IVA, bollo, cassa e ritenuta e trasmette la fattura allo SdI. Nessun passaggio fuori dalla piattaforma.',
            ['Clienti e prodotti si scelgono da elenco, non si riscrivono', 'IVA, bollo, cassa previdenziale e ritenuta calcolati mentre compili', 'Salvi in bozza e invii quando sei sicuro'],
            ['Sai sempre a che punto è.', "Ogni fattura mostra il suo stato SdI. L'archivio si filtra per periodo e per tag, e la trovi in due secondi anche tra un anno."]],
        ['fatture-passive', 'Fatture passive', 'Ricevi le fatture dei fornitori', 'inbox',
            ['Fatture passive: ricevi le fatture dei fornitori – Feesbee', 'Le fatture elettroniche dei fornitori arrivano in Feesbee in automatico, con XML, PDF e allegati. Le categorizzi e segni quelle pagate.'],
            'Le fatture dei fornitori arrivano *da sole*.',
            'Niente PEC da controllare né file XML da aprire. Le fatture ricevute entrano in Feesbee e sono subito leggibili.',
            ['Ricevi le fatture elettroniche in automatico', 'Le apri in chiaro e scarichi XML, PDF e allegati', 'Le dividi per categoria e segni quali hai pagato'],
            ['Sai cosa devi ancora pagare.', 'Un filtro e vedi solo le fatture da saldare. Il fornitore viene creato in automatico dai dati della fattura.']],
        ['documenti', 'Documenti', 'Preventivi, proforma, DDT e ordini', 'files',
            ['Preventivi, proforma, DDT e ordini online – Feesbee', 'Crea preventivi, proforma, ordini e DDT, mandali con un link e fai accettare il preventivo online, anche con la firma. Poi lo converti in fattura.'],
            'Preventivi, proforma, DDT e ordini. Con gli *stessi dati* della fattura.',
            "Prima della fattura c'è quasi sempre un preventivo. Crealo in Feesbee, mandalo con un link e convertilo in fattura quando il cliente dice sì.",
            ['Preventivi, proforma, ordini e documenti di trasporto', 'Conversione in fattura senza ricopiare', 'Link per il cliente: accetta o rifiuta il preventivo online, anche con la firma'],
            ['Il sì del cliente, messo agli atti.', "Quando il cliente accetta il preventivo dal link, Feesbee salva data, ora e firma come prova. Il link scade e si può revocare."]],
        ['note-di-credito-e-autofatture', 'Note di credito e autofatture', 'Storni e reverse charge', 'check',
            ['Note di credito e autofatture elettroniche – Feesbee', 'Crea la nota di credito da una fattura in un clic, totale o parziale. Autofatture TD16–TD29 per reverse charge e acquisti dall\'estero, senza consumare invii.'],
            'Note di credito e autofatture, *senza manuale*.',
            "Da una fattura accettata dallo SdI crei la nota di credito in un clic. Per reverse charge e acquisti dall'estero c'è una schermata dedicata alle autofatture.",
            ['Nota di credito totale o parziale, collegata alla fattura', 'Autofatture TD16–TD19, TD21–TD23, TD27–TD29', 'Autofattura creata dalla fattura passiva, con una serie separata'],
            ['Le autofatture non consumano invii.', 'Partono allo SdI come le altre fatture, ma non scalano la quota del tuo piano.']],
        ['sistema-tessera-sanitaria', 'Sistema Tessera Sanitaria', 'In arrivo', 'heart',
            ['Sistema Tessera Sanitaria: in arrivo su Feesbee', "L'invio delle spese sanitarie al Sistema TS da Feesbee è in arrivo. Lascia la tua email: ti avvisiamo quando è attivo."],
            'Il Sistema TS su Feesbee è *in arrivo*.',
            "Stiamo lavorando all'invio delle spese sanitarie al Sistema Tessera Sanitaria, dallo stesso posto in cui fatturi. Lascia la tua email e ti avvisiamo quando è attivo.",
            ['Prestazione registrata una volta, per la fattura e per il Sistema TS', 'Invio senza un secondo software', 'Storico delle comunicazioni'],
            ['Quando arriva?', "[Data da definire.] Oggi Feesbee non invia ancora i dati al Sistema TS: se sei un operatore sanitario e fatturi a persone fisiche, aspetta l'attivazione."]],
    ],
    'Incassare' => [
        ['incasso-online', 'Incasso online', 'Il cliente paga con un clic', 'wallet',
            ['Incasso online delle fatture con Stripe – Feesbee', 'Fai pagare le fatture online: il cliente paga dal link o dal QR nel PDF, con Stripe. Nel PDF anche il QR per il bonifico. Il pagamento si registra da solo.'],
            'Le tue fatture, *pagate con un clic*.',
            'Colleghi il tuo account Stripe e ogni fattura ha il suo «Paga ora», nel link e nel QR del PDF. Il pagamento si registra da solo sulla fattura.',
            ['Pagamento con carta dal link della fattura o dal QR nel PDF', 'QR per il bonifico SEPA nel PDF e nelle email', 'Incasso registrato in automatico sulla fattura'],
            ['Soldi sul tuo conto, non sul nostro.', "L'incasso passa dal tuo account Stripe: Feesbee registra solo che la fattura è pagata. Le commissioni le applica Stripe: per le carte standard europee 1,5% + 0,25 € a pagamento, per le altre carte di più (vedi stripe.com/it/pricing)."]],
        // Fonte: tariffe standard Stripe per l'Italia, lette il 18/12/2026: https://stripe.com/it/payments/pricing
        ['solleciti-di-pagamento', 'Solleciti di pagamento', 'Promemoria a chi non paga', 'send',
            ['Solleciti di pagamento automatici per le fatture – Feesbee', 'Feesbee manda i solleciti ai clienti in ritardo: a mano o in automatico a 7, 15 e 30 giorni dalla scadenza. Si fermano quando la fattura è pagata.'],
            'I solleciti li manda Feesbee. *Tu no.*',
            'Una fattura scade e non è pagata? Feesbee scrive al cliente a 7, 15 e 30 giorni, con il tuo testo. Se preferisci, lo mandi tu con un clic.',
            ['Solleciti automatici a 7, 15 e 30 giorni dalla scadenza', 'Promemoria prima della scadenza, se lo vuoi', 'Si fermano da soli quando arriva il pagamento'],
            ['Ogni cliente ha la sua regola.', "Puoi sospendere i solleciti o escludere un cliente. Ogni email resta nello storico della fattura."]],
        ['fatture-ricorrenti', 'Fatture ricorrenti', 'Canoni e abbonamenti', 'clock',
            ['Fatture ricorrenti automatiche – Feesbee', 'Canoni mensili, abbonamenti, affitti: rendi ricorrente una fattura e Feesbee prepara la bozza a ogni periodo, con le date aggiornate.'],
            'Lo stesso canone ogni mese? *Si prepara da solo.*',
            'Rendi ricorrente una fattura: a ogni periodo Feesbee prepara la bozza con le date giuste. Tu controlli e la invii.',
            ['Bozza pronta a ogni periodo, con le date aggiornate', 'Recupero dei periodi saltati', 'Pausa automatica se manca il cliente o il modello'],
            ['Niente parte senza di te.', "Feesbee prepara solo la bozza: l'invio allo SdI resta una tua scelta, fattura per fattura."]],
        ['calendario', 'Calendario', 'Scadenze e incassi attesi', 'calendar',
            ['Scadenzario fatture e incassi – Feesbee', 'Le scadenze delle fatture emesse e ricevute finiscono in automatico nel calendario, con promemoria: incassi attesi, pagamenti e fatture scadute.'],
            'Ogni scadenza al suo giorno, *senza segnarla tu*.',
            'Le date di pagamento delle fatture emesse e ricevute finiscono nel calendario in automatico. Vedi cosa sta per entrare, cosa devi pagare e cosa è in ritardo.',
            ['Scadenze prese dalle fatture, in automatico', 'Scadenze tue, con promemoria che puoi spegnere', 'Fatture scadute in evidenza'],
            ['Meno ritardi che ti sfuggono.', 'Un pagamento mancato lo vedi il giorno dopo, non a fine trimestre.']],
    ],
    'Organizzare' => [
        ['clienti', 'Clienti', 'Anagrafiche dalla partita IVA', 'users',
            ['Anagrafica clienti automatica da partita IVA – Feesbee', 'Scrivi partita IVA o ragione sociale e Feesbee compila l\'anagrafica con i dati della Camera di Commercio. Meno errori in fattura.'],
            'Scrivi la partita IVA. Al resto *pensiamo noi*.',
            'Ragione sociale, codice fiscale e sede arrivano dalla Camera di Commercio. Crei un cliente in pochi secondi e senza errori di battitura.',
            ['Ricerca per partita IVA o denominazione', 'Anagrafica compilata con i dati camerali', 'Storico dei documenti di ogni cliente'],
            ['Meno fatture scartate.', 'Molti scarti dello SdI nascono da dati anagrafici sbagliati. Partire dai dati ufficiali li evita.']],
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
            ['Nome, descrizione, prezzo e aliquota IVA per ogni voce', 'Inserimento rapido in fatture, preventivi e documenti', 'Import del catalogo da CSV o Excel'],
            ['Meno righe da riscrivere.', 'Se fatturi spesso le stesse cose, il catalogo ti fa risparmiare minuti a ogni fattura.']],
        ['registro-spese', 'Registro spese', 'Scontrini e ricevute in ordine', 'files',
            ['Registro spese con allegati – Feesbee', 'Registra spese e ricevute con gli allegati, condividile con il commercialista ed esportale in CSV o ZIP. Con l\'add-on AI la spesa si registra da una foto.'],
            'Le spese senza fattura, *finalmente in ordine*.',
            'Scontrini, ricevute, abbonamenti: li registri con l\'allegato e li ritrovi quando servono. Il commercialista li vede, se li condividi.',
            ['Spese con allegati, separate dalle fatture', 'Export in CSV o ZIP', 'Condivisione con il commercialista, revocabile'],
            ['Dalla foto alla spesa.', "Con l'add-on AI fotografi lo scontrino e Feesbee compila la spesa, fornitore compreso. Tu controlli e salvi."]],
        ['importazione-dati', 'Importazione dati', 'Da altri software, anche da solo', 'inbox',
            ['Importa fatture XML e anagrafiche da Excel – Feesbee', 'Importa le fatture elettroniche in XML, ZIP o .p7m e clienti e prodotti da CSV o Excel. Senza doppioni e con un esito per ogni riga.'],
            'Porta i tuoi dati in Feesbee, *anche da solo*.',
            'Carichi le fatture XML del vecchio software e il file Excel dei clienti: Feesbee li importa senza doppioni. Se preferisci, lo facciamo noi.',
            ['Fatture XML, ZIP e firmate .p7m', 'Clienti e prodotti da CSV, XLSX o XLS, con abbinamento delle colonne', 'Niente doppioni, esito riga per riga'],
            ['Archivio o bozze, decidi tu.', "Le fatture importate entrano come archivio storico o come bozze da completare. L'originale resta conservato com'era."]],
        ['team-e-ruoli', 'Team e ruoli', 'Più persone, permessi chiari', 'users',
            ['Utenti e ruoli per fatturare in team – Feesbee', 'Invita i colleghi in Feesbee con ruoli diversi: amministratore, membro o visualizzatore. Solo chi può invia le fatture allo SdI. Accesso con verifica in due passaggi.'],
            'Lavorate in tanti, *ognuno con il suo ruolo*.',
            'Inviti i colleghi e scegli cosa può fare ognuno: chi prepara le fatture, chi le invia allo SdI, chi guarda soltanto.',
            ['Ruoli Amministratore, Membro e Visualizzatore', 'Solo titolare e amministratori inviano allo SdI', 'Verifica in due passaggi facoltativa per ogni utente'],
            ['Il commercialista non conta.', 'Lo studio ha un accesso suo, gratuito, e non occupa un posto utente del piano. Utenti: 1 in Basic, fino a 5 in Pro, fino a 10 in Business.']],
        ['personalizzazione', 'Personalizzazione', 'Logo e colori sui documenti', 'palette',
            ['Personalizza fatture e preventivi con il tuo logo – Feesbee', 'Aggiungi logo e colore del tuo brand a fatture, preventivi e proforma. Scegli tra tre modelli e vedi l\'anteprima.'],
            'Fatture e preventivi con il tuo logo e i *tuoi colori*.',
            'Scegli il modello, carichi il logo, imposti il colore. Ogni documento che mandi ai clienti parla della tua attività.',
            ['Logo e colore principale', 'Tre modelli per fatture, preventivi, proforma e altri documenti', 'QR per il bonifico nel PDF, se lo vuoi'],
            ['Imposti una volta, vale per tutti.', 'Lo stile si applica in automatico a ogni nuovo documento.']],
    ],
    'Capire i numeri' => [
        ['dashboard', 'Dashboard', 'La tua attività in una schermata', 'chart',
            ['Dashboard di fatturazione – Feesbee', 'Fatture inviate e ricevute, fatturato, andamento mensile e invii rimasti nel piano nella prima schermata di Feesbee.'],
            'Come sta andando la tua attività, *appena entri*.',
            'Fatture inviate e ricevute, totale fatturato e andamento mese per mese nella prima schermata.',
            ['Fatturato e numero di fatture nel periodo', "Grafico dell'andamento mensile", 'Invii allo SdI usati e rimasti nel piano'],
            ["Le anomalie saltano all'occhio.", 'Un mese sotto la media lo vedi subito, non a fine anno.']],
        ['costi-e-ricavi', 'Costi e ricavi', 'Margine e saldo di cassa', 'trend',
            ['Report costi e ricavi della tua attività – Feesbee', 'Fatturato, costi, margine, incassi e saldo di cassa in un solo report, calcolati dalle tue fatture attive e passive. Nei piani Pro e Business.'],
            'Quanto hai guadagnato *davvero*, non solo quanto hai fatturato.',
            'Il report Costi e ricavi mette insieme fatture emesse e ricevute e ti mostra margine, incassi e saldo di cassa.',
            ['Fatturato, costi e margine operativo', 'Incassi, pagamenti e saldo di cassa', 'Grafici mese per mese e filtro per periodo'],
            ['Economico e finanziario, insieme.', 'Vedi sia quanto hai fatturato sia quanto è entrato davvero in cassa.']],
        ['report-clienti', 'Report clienti', 'Chi paga e chi no', 'pie',
            ['Report clienti: fatturato e pagamenti – Feesbee', 'Scopri quanto fattura ogni cliente, chi paga in ritardo e quanto devi ancora incassare. Filtri per cliente e periodo. Nei piani Pro e Business.'],
            'Chi ti fa guadagnare. E chi ti fa *aspettare*.',
            'Fatturato per cliente, fatture pagate, da pagare e scadute, in grafici e tabelle che leggi in un minuto.',
            ['Fatturato e distribuzione per cliente', 'Stato di ogni fattura: pagata, da pagare, scaduta', 'Filtri per cliente e periodo'],
            ['Sai chi sollecitare.', 'Le fatture scadute sono in evidenza, cliente per cliente.']],
        ['report-fornitori', 'Report fornitori', 'Dove vanno le spese', 'chart',
            ['Report fornitori: spese e pagamenti – Feesbee', 'Quanto spendi con ogni fornitore e quali fatture devi ancora pagare. Grafici, tabelle e filtri per periodo. Nei piani Pro e Business.'],
            'Dove vanno i tuoi soldi, *fornitore per fornitore*.',
            'Le fatture ricevute diventano un report: quanto spendi con chi, cosa è pagato e cosa è in scadenza.',
            ['Totale speso per fornitore', 'Fatture pagate, da pagare e scadute', 'Filtri per fornitore e periodo'],
            ["Costi a colpo d'occhio.", 'Capisci in un grafico dove si concentrano le spese.']],
        ['previsione-imposte', 'Previsione imposte', "Le tasse prima dell'F24", 'percent',
            ['Calcolo e previsione imposte per forfettari e società – Feesbee', 'Stima reddito, imposte, contributi e guadagno netto dalle tue fatture. Per forfettario, ordinario e società di capitali. Nei piani Pro e Business.'],
            "Sai quanto pagherai *prima che arrivi* l'F24.",
            'Feesbee usa fatture e costi registrati per stimare reddito, imposte e contributi in base al tuo regime fiscale.',
            ['Regime forfettario, ordinario e società di capitali', 'Stima di reddito, imposte, contributi e guadagno netto', 'Aggiungi costi esterni e contributi già versati'],
            ['Il tuo guadagno netto, oggi.', "Non aspetti la dichiarazione per sapere quanto ti resta in tasca. Ricorda: è una stima, non sostituisce il commercialista."]],
        ['assistente-ai', 'Assistente AI', 'Chiedi ai tuoi numeri', 'sparkle',
            ['Assistente AI per la fatturazione – Feesbee', "L'add-on AI di Feesbee risponde sui tuoi numeri, prepara bozze di fattura da testo o dalla voce e registra le spese da una foto. Tu approvi sempre."],
            'Chiedi a Feesbee. *Risponde con i tuoi numeri.*',
            "Quanto ho fatturato a marzo? Chi mi deve ancora pagare? L'assistente legge i tuoi dati e risponde. E prepara bozze di fattura da un messaggio o dalla voce.",
            ['Domande su fatture, scadenze, spese e incassi, con grafici', 'Bozza di fattura da testo o dettatura, con anteprima', 'Spesa registrata dalla foto dello scontrino'],
            ['Niente parte senza il tuo ok.', "L'assistente prepara, tu approvi: nessuna fattura viene creata o inviata da sola. È un add-on mensile o annuale. [Prezzo da definire]"]],
    ],
    'Servizi extra' => [
        ['visure-e-bilanci', 'Visure e bilanci', 'Documenti camerali on demand', 'search',
            ['Visure camerali e bilanci online – Feesbee', "Cerca un'azienda e richiedi visura camerale, visura storica o bilancio da Feesbee. Paghi solo i documenti che scarichi, nessun abbonamento."],
            'Visure e bilanci quando ti servono. *Paghi solo quelli.*',
            "Cerchi l'azienda per nome, partita IVA o codice fiscale e richiedi il documento senza uscire da Feesbee.",
            ['Visura camerale ordinaria e storica', 'Bilanci e altri documenti societari', 'Pagamento a consumo con il wallet o con la carta'],
            ['Prima di lavorare con qualcuno, guardalo.', 'Controlla un nuovo cliente o fornitore in due minuti, senza un servizio esterno.']],
        ['affidabilita-clienti', 'Affidabilità clienti', 'Il semaforo prima di fatturare', 'shield',
            ['Affidabilità dei clienti: il credit score in fattura – Feesbee', "Controlla l'affidabilità di un cliente con il semaforo del credit score e ricevi un avviso se cambia. A consumo, con il wallet o con la carta."],
            'Prima di lavorare con un cliente, *guarda il semaforo*.',
            'Dalla scheda del cliente richiedi il credit score: verde, giallo o rosso. Se è a rischio, te lo ricordiamo quando prepari preventivo o fattura.',
            ['Semaforo di affidabilità nella scheda del cliente', 'Avviso in preventivi, proforma, ordini e fatture', 'Monitoraggio annuale, con avviso se il semaforo cambia'],
            ['Paghi solo quando lo chiedi.', 'Il prezzo lo vedi prima di confermare. Il monitoraggio dura 12 mesi, senza rinnovo automatico. [Prezzi: da indicare]']],
        ['wallet', 'Wallet', 'Credito prepagato per i servizi', 'wallet',
            ['Wallet prepagato per i servizi – Feesbee', 'Ricarica il credito con Stripe e usalo per visure, bilanci, affidabilità clienti e pacchetti di invii. Saldo e movimenti sempre visibili.'],
            'Un credito prepagato per i *servizi a consumo*.',
            'Ricarichi con Stripe e usi il credito per visure, bilanci, affidabilità dei clienti e pacchetti di invii in più.',
            ['Ricarica con carta tramite Stripe', '[Ricarica automatica quando il saldo scende: da confermare]', 'Storico di ricariche e utilizzi, saldo aggiornato'],
            ['Nessuna sorpresa.', 'Spendi solo il credito che hai caricato.']],
    ],
];

/** Righe in più nell'hero di alcune funzionalità: piano richiesto o stato. */
$featureNotes = [
    'costi-e-ricavi' => 'Nei piani Pro e Business',
    'report-clienti' => 'Nei piani Pro e Business',
    'report-fornitori' => 'Nei piani Pro e Business',
    'previsione-imposte' => 'Nei piani Pro e Business',
    'assistente-ai' => 'Add-on mensile o annuale, su qualsiasi piano',
    'sistema-tessera-sanitaria' => 'In arrivo · [data da definire]',
];
/** Funzioni non ancora disponibili: niente "Prova gratis", c'è la lista d'attesa. */
$comingSoon = ['sistema-tessera-sanitaria'];

/** Modulo "avvisami" per il Sistema TS, finché l'invio non è attivo. */
function fb_sts_waitlist(): string
{
    return fb_block('form-contact', [
        'anchor' => 'avvisami',
        'title' => 'Ti avvisiamo quando il *Sistema TS* è attivo.',
        'text' => "Lasciaci nome, email e la tua professione: ti scriviamo appena l'invio al Sistema Tessera Sanitaria è disponibile in Feesbee.",
        'form_name' => 'attesa sistema ts',
        'show_topics' => false,
        'button' => 'Avvisami',
        'success' => 'Grazie! Ti scriviamo appena è attivo.',
    ]);
}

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
        $cards[] = ['icon' => 'sparkle', 'title' => 'Altro in arrivo', 'text' => 'Scopri cosa stiamo costruendo →', 'link' => fb_link('Altro in arrivo', '/roadmap/')];
    }
    $indexContent .= fb_block('features-grid', ['eyebrow' => $groupName, 'title' => '', 'columns' => '4', 'cards' => $cards]);
}
$indexContent .= fb_block('integrations', [
    'eyebrow' => 'Collegamenti',
    'title' => 'Collegato ai servizi che *contano*.',
    'items' => [
        ['title' => 'Sistema di Interscambio', 'text' => 'Invio e ricezione delle fatture elettroniche, tramite un intermediario accreditato.'],
        ['title' => 'Camera di Commercio', 'text' => 'Dati aziendali per le anagrafiche, visure, bilanci e affidabilità dei clienti.'],
        ['title' => 'Stripe', 'text' => 'Incasso online delle tue fatture e ricariche del wallet.'],
        ['title' => 'Sistema Tessera Sanitaria', 'text' => 'In arrivo: invio delle spese sanitarie.'],
    ],
])
    . fb_trust();
fb_page(['title' => 'Funzionalità', 'slug' => 'funzionalita', 'order' => 1, 'seo' => ['Funzionalità del software di fatturazione elettronica – Feesbee', 'Fatture attive e passive, note di credito, incasso online, solleciti, report, previsione imposte, visure e bilanci: tutte le funzioni di Feesbee in una pagina.']],
    $indexContent . fb_cta());

// Sezioni in più su alcune funzionalità, perché le pagine non sembrino tutte uguali.
$featureExtras = [
    'fatture-attive' => fb_block('how-it-works-path', [
        'title' => 'Ogni fattura fa lo stesso viaggio. *Lo segui da qui.*',
        'steps' => [
            ['label' => '01 · scrivi', 'title' => 'Cliente, righe, fatto', 'text' => 'Dati dalla Camera di Commercio, prezzi dal tuo catalogo.'],
            ['label' => '02 · controlla', 'title' => 'IVA e totali', 'text' => 'Imponibile, IVA, bollo, cassa e ritenuta calcolati mentre compili.'],
            ['label' => '03 · sdi', 'title' => 'Parte in un clic', 'text' => 'La fattura va allo SdI e ne segui lo stato dalla dashboard.'],
            ['label' => '04 · incassa', 'title' => 'Pagata, anche online', 'text' => 'Link di pagamento, QR per il bonifico e solleciti automatici.'],
        ],
    ])
        . fb_block('sdi-error-codes', [
            'title' => 'Fattura scartata? *Ecco i codici più frequenti.*',
            'text' => "Quando lo SdI scarta una fattura risponde con un codice. Questi sono tra i più comuni e cosa vogliono dire. [Spiegazione dei codici dentro Feesbee: da verificare]",
            'codes' => [
                ['code' => '00404', 'title' => 'Fattura duplicata', 'text' => 'Lo SdI ha già ricevuto una fattura con lo stesso numero, data e partita IVA. Controlla di non averla già inviata.'],
                ['code' => '00305', 'title' => 'Partita IVA del cliente non valida', 'text' => "La partita IVA del cliente non risulta in Anagrafe tributaria. Verifica il numero e correggi l'anagrafica."],
                ['code' => '00311', 'title' => 'Codice destinatario non valido', 'text' => 'Il codice destinatario non è registrato. Chiedi al cliente il codice corretto o usa 0000000 con la PEC.'],
                ['code' => '00400', 'title' => 'Natura IVA mancante', 'text' => "Una riga ha aliquota zero ma manca il codice Natura (N1–N7) che spiega perché l'IVA non c'è."],
            ],
            // Fonte: Agenzia delle Entrate, circolare 13/E del 2/7/2018, par. 1.6, letta il 18/12/2026:
            // https://www.agenziaentrate.gov.it/portale/documents/20143/297470/Circolare+n+13+del+02+luglio+2018_Circolare_13_02072018.pdf/da0b0db7-64eb-ac7b-c925-4fdbc776279d
            'note' => "Fonte: specifiche tecniche del Sistema di Interscambio. Una fattura scartata si considera non emessa: l'Agenzia delle Entrate consiglia di inviarla di nuovo entro 5 giorni dalla notifica di scarto, con la stessa data e lo stesso numero (circolare 13/E del 2018).",
        ]),
    'previsione-imposte' => fb_block('cta-inline', [
        'title' => 'Vuoi solo fare due conti?',
        'text' => 'Il calcolatore del forfettario ti dà una stima in 30 secondi, senza registrarti.',
        'cta' => fb_link('Apri il calcolatore', '/risorse/calcolatore-forfettario/'),
    ]),
    'sistema-tessera-sanitaria' => fb_sts_waitlist(),
    'dashboard' => fb_block('features-screenshot-callouts', [
        'title' => 'Cosa vedi appena entri',
        'points' => [
            ['title' => 'Fatturato del periodo', 'text' => 'Il totale delle fatture emesse, filtrabile per periodo.', 'x' => 18, 'y' => 22],
            ['title' => 'Andamento mensile', 'text' => 'Il grafico mese per mese.', 'x' => 62, 'y' => 48],
            ['title' => 'Invii del piano', 'text' => 'Quanti invii allo SdI hai usato e quanti ne restano.', 'x' => 80, 'y' => 16],
        ],
    ]),
    'incasso-online' => fb_block('steps', [
        'eyebrow' => 'Come funziona',
        'title' => 'Tre passi, *una volta sola*.',
        'steps' => [
            ['title' => 'Colleghi Stripe', 'text' => 'Da Impostazioni › Incassi online, con il tuo account Stripe.'],
            ['title' => 'Mandi la fattura', 'text' => 'Nel link e nel PDF compare «Paga ora», con il QR.'],
            ['title' => 'Il cliente paga', 'text' => 'Il pagamento si registra da solo e la fattura risulta incassata.'],
        ],
    ]),
    'assistente-ai' => fb_block('cta-inline', [
        'title' => 'I dati restano tuoi.',
        'text' => "L'assistente vede solo i dati della tua azienda e solo quelli che il tuo ruolo può vedere. [Fornitore AI e trattamento dei dati: vedi privacy policy, da completare]",
        'cta' => fb_link('Sicurezza e dati', '/sicurezza/'),
    ]),
    'team-e-ruoli' => fb_block('cta-inline', [
        'title' => 'E il commercialista?',
        'text' => "Ha un'area tutta sua, gratuita: vede fatture e documenti senza occupare un posto utente.",
        'cta' => fb_link('Area Studio per commercialisti', '/per-chi-e/commercialisti/'),
    ]),
    'visure-e-bilanci' => fb_block('pricing-addons', [
        'title' => 'Paghi solo quello che scarichi',
        'text' => 'Con il credito del wallet o con la carta. Nessun abbonamento in più.',
        'items' => [
            ['title' => 'Visura camerale', 'text' => 'Ordinaria, in PDF', 'price' => '[x,xx €]'],
            ['title' => 'Visura camerale storica', 'text' => 'Con le variazioni nel tempo', 'price' => '[x,xx €]'],
            ['title' => 'Bilancio aziendale', 'text' => 'Ultimo bilancio depositato', 'price' => '[x,xx €]'],
        ],
    ]),
];

$order = 0;
foreach ($groups as $groupName => $features) {
    foreach ($features as [$slug, $title, $subtitle, $icon, $seo, $h1, $sub, $does, $detail]) {
        $soon = in_array($slug, $comingSoon, true);
        fb_page(['title' => $title, 'slug' => $slug, 'parent' => 'funzionalita', 'order' => ++$order, 'seo' => $seo],
            fb_block('hero-split', [
                'eyebrow' => $soon ? 'In arrivo' : $groupName,
                'breadcrumb' => true,
                'title' => $h1,
                'text' => $sub,
                'primary' => $soon ? fb_link('Avvisami', '#avvisami') : fb_link('Prova gratis 30 giorni', FB_REGISTER),
                'secondary' => $soon ? fb_link('Cosa fa già Feesbee', '/funzionalita/') : fb_link('Vedi i prezzi', '/prezzi/'),
                'note' => $featureNotes[$slug] ?? '',
            ])
            . fb_block('features-grid', [
                'eyebrow' => $soon ? 'Cosa farà' : 'Cosa fa',
                'title' => '',
                'columns' => '3',
                'background' => 'sand',
                'cards' => array_map(static fn (string $point): array => ['icon' => 'check', 'title' => $point], $does),
            ])
            . fb_block('features-alternating', [
                'rows' => [['eyebrow' => $soon ? 'A che punto siamo' : 'Il dettaglio che conta', 'title' => $detail[0], 'text' => $detail[1], 'image' => '']],
            ])
            . ($featureExtras[$slug] ?? '')
            . ($soon ? '' : fb_cta()));
    }
}

/* ------------------------------------------------------------------ per chi è */

fb_page(['title' => 'Per chi è', 'slug' => 'per-chi-e', 'order' => 2, 'seo' => ['Per chi è Feesbee: forfettari, PMI, sanitari e studi', 'Feesbee si adatta al tuo regime e al tuo lavoro: professionisti e forfettari, PMI e startup, operatori sanitari e studi commercialisti. Scopri cosa fa per te.']],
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
            ['icon' => 'heart', 'title' => 'Operatori sanitari', 'text' => "L'invio delle spese al Sistema Tessera Sanitaria è in arrivo. Lascia l'email e ti avvisiamo.", 'link' => fb_link('Operatori sanitari', '/per-chi-e/operatori-sanitari/')],
            ['icon' => 'files', 'title' => 'Studi commercialisti', 'text' => "Il cliente ti invita, tu vedi gratis fatture e documenti di tutti i tuoi clienti in un'unica area.", 'link' => fb_link('Studi commercialisti', '/per-chi-e/commercialisti/')],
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
        ['percent', 'Tasse senza sorprese', 'La previsione imposte (piani Pro e Business) stima quanto dovrai versare, regime forfettario compreso.'],
    ])
    . fb_block('content-split', [
        'title' => 'In ogni momento sai:',
        'text' => '',
        'items' => "quanto hai fatturato quest'anno\nquanto è entrato davvero\nquali fatture aspettano ancora il pagamento\nquanto metterai da parte per le tasse",
        'background' => 'sand',
    ])
    . fb_block('content-split', [
        'title' => 'Lo usano consulenti, freelance, sviluppatori, designer e professionisti sanitari.',
        'text' => "Se emetti fatture con la tua partita IVA, Feesbee è pensato per te. Se lavori in ambito sanitario, l'invio al Sistema TS è in arrivo.",
        'link' => fb_link('Inizia la prova gratuita', FB_REGISTER),
        'link_style' => 'button',
    ])
    . fb_block('cta-inline', [
        'title' => 'Quante tasse paghi da forfettario?',
        'text' => 'Fai una stima in 30 secondi con il calcolatore gratuito.',
        'cta' => fb_link('Apri il calcolatore', '/risorse/calcolatore-forfettario/'),
    ])
    . fb_guarantee()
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
        ['send', 'Incassi e solleciti', 'Pagamento online dalla fattura, solleciti automatici e scadenze in calendario.'],
        ['shield', 'Team e ruoli', 'Più persone al lavoro, e solo chi può invia allo SdI.'],
    ])
    . fb_block('content-split', [
        'title' => 'I numeri che chiede il tuo socio, senza chiederli al commercialista:',
        'text' => '',
        'items' => "fatturato e costi del periodo\nmargine operativo e saldo di cassa\nclienti che pagano in ritardo\nfornitori su cui spendi di più\n(report nei piani Pro e Business)",
        'background' => 'sand',
    ])
    . fb_block('content-split', [
        'title' => 'Per piccole imprese, startup, società di servizi, agenzie e studi.',
        'text' => "Il piano Business include 800 fatture l'anno e fino a 10 membri del team, con ruoli diversi: chi prepara le fatture, chi le invia, chi guarda soltanto.",
        'link' => fb_link('Confronta i piani', '/prezzi/'),
        'link_style' => 'button',
    ])
    . fb_block('cta-two-paths', [
        'left_title' => 'Parti da zero',
        'left_text' => 'Ti registri, imposti i dati aziendali e fai la prima fattura oggi.',
        'left_cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'right_title' => 'Arrivi da un altro gestionale',
        'right_text' => 'Ci mandi i dati, li importiamo noi: clienti, fatture e catalogo.',
        'right_cta' => fb_link('Richiedi la migrazione', '/migrazione-dati/'),
    ])
    . fb_trust()
    . fb_cta());

// Il Sistema TS non è ancora nell'app (TASK-017, post-lancio): la pagina raccoglie i contatti.
fb_page(['title' => 'Operatori sanitari', 'slug' => 'operatori-sanitari', 'parent' => 'per-chi-e', 'order' => 3, 'seo' => ['Fatture e Sistema Tessera Sanitaria: in arrivo – Feesbee', "Per medici, dentisti, psicologi e fisioterapisti: l'invio delle spese al Sistema Tessera Sanitaria da Feesbee è in arrivo. Lascia l'email, ti avvisiamo."]],
    fb_block('hero-split', [
        'eyebrow' => 'In arrivo',
        'title' => 'Fatture e Sistema Tessera Sanitaria, presto in *un solo software*.',
        'text' => "Stiamo lavorando all'invio delle spese sanitarie al Sistema TS da Feesbee. Oggi non è ancora attivo: lasciaci l'email e ti avvisiamo appena puoi usarlo.",
        'primary' => fb_link('Avvisami', '#avvisami'),
        'secondary' => fb_link('Cosa fa già Feesbee', '/funzionalita/'),
        'note' => '[Data di attivazione: da definire]',
    ])
    . fb_points('Cosa stiamo costruendo', [
        ['files', 'Una registrazione sola', 'La prestazione serve per la fattura e per il Sistema TS.'],
        ['heart', 'Invio al Sistema TS', 'Dalla piattaforma, senza un secondo programma.'],
        ['calendar', 'Storico degli invii', 'Sai cosa hai trasmesso e quando.'],
        ['users', 'Commercialista collegato', 'Vede fatture e documenti nella sua area Studio, gratis.'],
    ])
    . fb_block('content-split', [
        'title' => 'Fatturi anche ad aziende ed enti?',
        'text' => "Per le fatture elettroniche verso aziende, enti e altri professionisti Feesbee funziona già oggi, con invio allo SdI, incassi e solleciti.",
        'link' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'link_style' => 'button',
        'background' => 'sand',
    ])
    . fb_sts_waitlist());

$fbStudioFaqs = fb_faqs(['commercialisti' => 'Commercialisti'], [
    'commercialisti' => [
        ["L'area Studio è gratuita?", "Sì. Per lo studio non c'è nessun abbonamento e nessun costo. Il collegamento con il commercialista è incluso in tutti i piani del cliente, anche Basic."],
        ['Devo usare Feesbee per lo studio?', "No. Non serve che tu faccia le fatture con Feesbee: ti basta un account Studio gratuito per consultare i dati dei clienti che ti invitano."],
        ['Quanti clienti posso seguire?', 'Quanti vuoi: uno studio può seguire un numero illimitato di clienti. Ogni azienda cliente collega un solo studio.'],
        ['Posso modificare le fatture dei miei clienti?', "No: di base l'accesso è in sola lettura. Vedi e scarichi fatture, documenti e allegati, ma non modifichi i dati del cliente. [In arrivo, da confermare: se il cliente lo autorizza, potrai anche operare per suo conto.]"],
        ['Come si interrompe il collegamento?', "Lo decide il cliente, da Impostazioni › Commercialista: l'invito vale 7 giorni e si può revocare in qualsiasi momento. [Scollegare lo studio dopo l'accettazione: da confermare.]"],
        ['Posso far lavorare i miei collaboratori?', "Sì. Dall'area Studio inviti i collaboratori dello studio e scegli il ruolo: Editor o Viewer."],
        ['Il mio cliente non usa ancora Feesbee. Come fa?', 'Lo prova gratis per 30 giorni, senza carta, e i dati del vecchio gestionale li importa da solo o li importiamo noi. Poi ti invita dalle impostazioni.'],
    ],
]);

fb_page(['title' => 'Studi commercialisti', 'slug' => 'commercialisti', 'parent' => 'per-chi-e', 'order' => 4, 'seo' => ['Area Studio gratuita per commercialisti – Feesbee', "Il tuo cliente ti invita e tu accedi gratis a fatture, documenti e spese di tutti i tuoi clienti in un'unica area. Nessun abbonamento per lo studio."]],
    fb_block('hero-split', [
        'eyebrow' => 'Per gli studi commercialisti',
        'title' => 'Le fatture di tutti i tuoi clienti, *in un\'unica area*.',
        'text' => "Il tuo cliente ti invita, tu accedi gratis a fatture e documenti di tutti i tuoi clienti in un'unica area: l'area Studio di Feesbee. Niente più file chiesti via email.",
        'primary' => fb_link("Accedi all'area Studio", FB_STUDIO),
        'secondary' => fb_link('Hai domande? Scrivici', '#domande-studio'),
        'note' => 'Gratis per lo studio · Nessun abbonamento · Clienti illimitati',
    ])
    . fb_block('steps', [
        'eyebrow' => 'Come funziona',
        'title' => 'Tre passi, *zero costi*.',
        'steps' => [
            ['title' => 'Il cliente ti invita', 'text' => "Da Impostazioni › Commercialista inserisce la tua email. L'invito vale 7 giorni e può revocarlo quando vuole."],
            ['title' => "Crei l'account Studio gratis", 'text' => "Apri l'invito, crei il tuo account Studio (o entri con quello che hai già) e accetti."],
            ['title' => 'Vedi fatture e documenti', 'text' => 'Il cliente compare nella tua area Studio, insieme a tutti gli altri clienti che ti hanno invitato.'],
        ],
    ])
    . fb_block('features-grid', [
        'eyebrow' => 'Cosa vedi',
        'title' => 'Quello che ti serve, *senza chiederlo*.',
        'columns' => '3',
        'cards' => [
            ['icon' => 'chart', 'title' => 'Una dashboard per tutti i clienti', 'text' => 'Scadenze, pagamenti scaduti, fatture passive da controllare e problemi con lo SdI, cliente per cliente.'],
            ['icon' => 'document', 'title' => 'Fatture emesse e ricevute', 'text' => 'Per ogni cliente, con lo stato dello SdI sempre visibile.'],
            ['icon' => 'files', 'title' => 'Documenti e spese', 'text' => 'Quello che il cliente registra in Feesbee, in ordine e consultabile quando ti serve.'],
            ['icon' => 'inbox', 'title' => 'XML, PDF e allegati', 'text' => 'Scarichi i file originali che ti servono per la contabilità.'],
            ['icon' => 'shield', 'title' => 'In sola lettura', 'text' => 'Di base vedi e scarichi, senza toccare i dati del cliente.'],
            ['icon' => 'users', 'title' => 'Collaboratori dello studio', 'text' => 'Inviti i colleghi e scegli il ruolo: Editor o Viewer.'],
        ],
    ])
    . fb_block('content-split', [
        'eyebrow' => 'Per il tuo cliente',
        'title' => 'Incluso in ogni piano, *anche Basic*.',
        'text' => 'Collegare il commercialista non costa nulla in più e non occupa un utente del piano: lo studio ha un accesso suo.',
        'items' => "Disponibile su Basic, Pro e Business\nNon occupa un posto utente\nUn solo studio collegato per azienda\nInvito revocabile in qualsiasi momento",
        'link' => fb_link('Vedi i piani', '/prezzi/'),
        'background' => 'sand',
    ])
    . fb_block('faq', ['title' => 'Domande degli studi', 'category' => $fbStudioFaqs['commercialisti'], 'limit' => 10])
    . fb_block('form-contact', [
        'anchor' => 'domande-studio',
        'title' => "Hai una domanda sull'area Studio?",
        'text' => 'Scrivici: ti risponde una persona del team. Feesbee è nato da un commercialista e da uno sviluppatore.',
        'form_name' => 'commercialisti',
        'show_topics' => false,
        'show_phone' => true,
        'button' => 'Invia la domanda',
        'success' => 'Grazie! Ti rispondiamo al più presto.',
    ])
    . fb_cta([
        'title' => 'Sei un cliente? *Invita il tuo commercialista*.',
        'text' => 'Lo colleghi gratis da Impostazioni › Commercialista, su qualsiasi piano. Non hai ancora Feesbee? Provalo 30 giorni.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ]));

/*
 * Programma partner ed Early Adopter: non esistono più (niente commissioni, l'area Studio c'è già).
 * Le pagine e le FAQ già create vanno nel cestino (recuperabili); rilanciare non fa nulla.
 */
foreach (['partner-commercialisti', 'programma-early-adopter'] as $fbOldPath) {
    $fbOld = get_page_by_path($fbOldPath);
    if ($fbOld && $fbOld->post_status !== 'trash') {
        wp_trash_post($fbOld->ID);
        WP_CLI::log("Nel cestino /{$fbOldPath}/");
    }
}
$fbOldTerm = get_term_by('slug', 'partner', 'faq_categoria');
if ($fbOldTerm) {
    foreach (get_posts(['post_type' => 'faq', 'post_status' => 'publish', 'numberposts' => -1, 'tax_query' => [['taxonomy' => 'faq_categoria', 'terms' => $fbOldTerm->term_id]]]) as $fbOldFaq) {
        wp_trash_post($fbOldFaq->ID);
    }
}

/* ------------------------------------------------------------------ prezzi e migrazione */

fb_page(['title' => 'Prezzi', 'slug' => 'prezzi', 'order' => 3, 'seo' => ['Prezzi software fatturazione elettronica da 4,99 € – Feesbee', 'Tre piani da 4,99 €, 12,99 € e 21,99 € al mese + IVA. Stesse funzioni, cambia il numero di fatture. 30 giorni gratis, nessun vincolo.']],
    fb_block('pricing-cards', [
        'title' => 'Tre piani, *prezzi chiari*.',
        'heading_h1' => true,
        'text' => "Provi gratis per 30 giorni, senza carta, poi scegli. Le fatture incluse sono all'anno. Annuale: risparmi fino al 15%.",
        'includes_title' => 'In tutti i piani',
        'includes' => "Fatture elettroniche attive e passive\nNote di credito e autofatture\nPreventivi, ordini, proforma e DDT\nFatture ricorrenti, solleciti e incasso online\nClienti, fornitori, catalogo e registro spese\nAccesso gratuito del commercialista\nPersonalizzazione dei documenti",
        'note' => "Ti servono più fatture? Pacchetti da 10, 50 o 100 invii. Visure, bilanci e affidabilità clienti si pagano a consumo. L'assistente AI è un add-on.",
    ])
    . fb_trust()
    . fb_block('pricing-table', [
        'title' => 'Confronta i piani',
        'rows' => fb_plan_rows(),
        'note' => 'Prezzi IVA esclusa. Le fatture incluse sono invii allo SdI in un anno; le autofatture non contano. Durante la prova: fino a 30 invii.',
    ])
    . fb_guarantee()
    . fb_block('pricing-studio', [
        'title' => 'Gestisci molti clienti o molte fatture?',
        'text' => "Per volumi alti stiamo preparando un piano su misura. [Condizioni da definire] Sei un commercialista? L'area Studio per seguire i tuoi clienti è gratuita.",
        'primary' => fb_link('Scrivici', '/contatti/'),
        'secondary' => fb_link('Area Studio per commercialisti', '/per-chi-e/commercialisti/'),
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

$migrationMail = '#richiesta-migrazione';
fb_page(['title' => 'Migrazione dati', 'slug' => 'migrazione-dati', 'order' => 4, 'seo' => ['Cambia software di fatturazione senza perdere i dati – Feesbee', 'Passa a Feesbee dal tuo gestionale attuale: importiamo noi clienti, storico fatture e catalogo prodotti. Richiedi la migrazione.']],
    fb_block('hero-split', [
        'title' => 'Cambia gestionale senza ricominciare *da zero*.',
        'text' => 'Importi da solo le fatture XML e il file Excel dei clienti, oppure ci dici quale software usi e trasferiamo noi clienti, fatture e catalogo. Al primo accesso trovi già lo storico.',
        'primary' => fb_link('Richiedi la migrazione', $migrationMail),
        'secondary' => fb_link('Importa da solo', '/funzionalita/importazione-dati/'),
        'note' => '[Gratuita / inclusa nei piani: da confermare] · [Tempo medio: X giorni lavorativi]',
    ])
    . fb_points('Cosa portiamo in Feesbee', [
        ['users', 'Clienti', 'Le anagrafiche, pronte per le prossime fatture.'],
        ['document', 'Fatture', 'Lo storico, consultabile come prima.'],
        ['box', 'Prodotti e servizi', 'Il catalogo con prezzi e aliquote.'],
        ['search', 'Altri dati', 'Dipende dal tuo gestionale: chiedici e verifichiamo.'],
        ['inbox', 'Fai da te', 'Fatture XML, ZIP o .p7m e anagrafiche da CSV o Excel, senza doppioni.'],
        ['check', 'Numerazione che continua', 'Serie e numeri proseguono da dove eri rimasto. [Per le migrazioni fatte dal team: da confermare]'],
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
    . fb_block('form-contact', [
        'anchor' => 'richiesta-migrazione',
        'title' => 'Richiedi la migrazione',
        'text' => 'Dicci quale software usi oggi: ti rispondiamo con cosa possiamo importare e i tempi.',
        'form_name' => 'migrazione',
        'show_topics' => false,
        'button' => 'Richiedi la migrazione',
        'success' => 'Grazie! Ti scriviamo con cosa possiamo importare e i tempi.',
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
    . fb_block('founder', [
        'eyebrow' => "Chi c'è dietro",
        'title' => 'Dietro Feesbee ci sono *persone vere*.',
        'text' => "[Due o tre frasi del fondatore: chi è, perché ha creato Feesbee, cosa gli sta a cuore. Testo da scrivere con lui.]",
        'name' => '[Nome Cognome]',
        'role' => '[Ruolo], Bee Bee s.r.l.',
        'cta' => fb_link('Scrivici', '/contatti/'),
    ])
    . fb_block('team-grid', [
        'title' => 'Le persone di Feesbee',
        'people' => [
            ['name' => '[Nome Cognome]', 'role' => '[Commercialista, cofondatore]'],
            ['name' => '[Nome Cognome]', 'role' => '[Sviluppatore, cofondatore]'],
        ],
    ])
    . fb_block('timeline', [
        'title' => 'La nostra storia',
        'items' => [
            ['year' => '[Anno]', 'title' => "L'idea", 'text' => '[Il problema visto ogni giorno in studio: fatture sbagliate, software complicati.]'],
            ['year' => '[Anno]', 'title' => 'Il lancio', 'text' => '[Prima versione e primi clienti.]'],
            ['year' => '[Anno]', 'title' => 'Oggi', 'text' => '[Dove siamo e cosa arriva.]'],
        ],
    ])
    . fb_block('values', [
        'title' => 'Come prendiamo le decisioni',
        'items' => [
            ['title' => 'Semplice prima di tutto', 'text' => 'Se una funzione serve a pochi e complica la vita a tutti, non la facciamo.'],
            ['title' => 'Una persona risponde', 'text' => 'Ai messaggi rispondiamo noi, non un bot.'],
            ['title' => 'I tuoi dati sono tuoi', 'text' => 'Se non rinnovi, i documenti che hai caricato restano tuoi.'],
            ['title' => 'Costruito con chi lo usa', 'text' => 'Molte funzioni nascono da una richiesta di un utente.'],
        ],
    ])
    . fb_block('stats', [
        'items' => [
            ['label' => 'Anno di fondazione', 'value' => '[0000]'],
            ['label' => 'Persone nel team', 'value' => '[0]'],
            ['label' => 'Attività che usano Feesbee', 'value' => '[000]'],
            ['label' => 'Sede', 'value' => '[Città]'],
        ],
        'last_dark' => false,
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
    . fb_block('careers', [
        'title' => 'Posizioni aperte',
        'show_jobs' => false,
        'jobs' => [],
        'empty_text' => 'Nessuna posizione aperta in questo momento. Candidature spontanee a',
        'email' => FB_MAIL,
    ])
    . fb_block('values', [
        'title' => 'Come si lavora qui',
        'items' => [
            ['title' => 'Team piccolo', 'text' => 'Ognuno vede il prodotto intero, non un pezzo.'],
            ['title' => 'Vicino a chi lo usa', 'text' => 'Le richieste degli utenti arrivano a chi sviluppa.'],
            ['title' => '[Remoto / sede]', 'text' => '[Come e dove lavoriamo: da completare.]'],
        ],
    ])
    . fb_block('form-contact', [
        'title' => 'Invia candidatura',
        'text' => 'Raccontaci chi sei, cosa sai fare e cosa ti piacerebbe costruire. Aggiungi il link al tuo CV o profilo.',
        'form_name' => 'candidatura',
        'topics' => "Sviluppo\nDesign\nFisco e contabilità\nAltro",
        'button' => 'Invia candidatura',
        'success' => 'Grazie! Leggiamo ogni candidatura e ti rispondiamo.',
    ]));

fb_page(['title' => 'Contatti', 'slug' => 'contatti', 'order' => 7, 'seo' => ['Contatti – Feesbee', 'Scrivi a info@feesbee.com o usa il modulo: ti rispondiamo entro [X] giorni lavorativi. Per assistenza sull\'uso, vai alla pagina Supporto.']],
    fb_block('hero-minimal', [
        'title' => 'Scrivici, ti risponde *una persona*.',
        'subtitle' => 'Domande sul prodotto, sui prezzi o sulla migrazione: ti rispondiamo entro [X] giorni lavorativi.',
        'breadcrumb' => true,
    ])
    . fb_block('contact-cards', [
        'items' => [
            ['title' => 'Informazioni', 'text' => 'Prima di iniziare, per capire se Feesbee fa per te.', 'link' => fb_link(FB_MAIL, 'mailto:' . FB_MAIL)],
            ['title' => 'Supporto', 'text' => 'Se usi già Feesbee e ti serve aiuto.', 'link' => fb_link('Apri una richiesta', '/supporto/')],
            ['title' => 'Migrazione', 'text' => 'Arrivi da un altro software.', 'link' => fb_link('Richiedi la migrazione', '/migrazione-dati/')],
        ],
    ])
    . fb_block('form-contact', [
        'title' => 'Scrivici',
        'text' => 'Sei già cliente e hai un problema? Vai al supporto: è più veloce.',
        'email' => FB_MAIL,
        'company' => 'Bee Bee s.r.l. · P. IVA 11800570969',
        'address' => '[Indirizzo della sede legale]',
        'form_name' => 'contatti',
    ])
    . fb_block('cta-inline', [
        'title' => 'Preferisci vederlo dal vivo?',
        'text' => 'Prenota una demo: ti mostriamo Feesbee sul tuo caso.',
        'cta' => fb_link('Richiedi una demo', '/richiedi-demo/'),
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
        'items' => "l'uso della piattaforma\ndubbi sulla fatturazione elettronica e sulle fatture scartate\nla migrazione dei dati dal tuo vecchio gestionale\nl'apertura della partita IVA [verificare se è un servizio offerto e a quali condizioni]\n\nSe usi già Feesbee, puoi aprire una richiesta anche dall'app, dal menu Assistenza.",
    ])
    . fb_block('form-contact', [
        'title' => 'Raccontaci di cosa hai bisogno',
        'text' => "Scegli l'argomento e scrivi due righe. Ti ricontattiamo con la risposta o con i passi da fare.",
        'email' => FB_MAIL,
        'form_name' => 'supporto',
        'topics' => "Uso della piattaforma\nFatture scartate o dubbi sulla fatturazione elettronica\nMigrazione dati\nApertura partita IVA\nAltro",
        'button' => 'Scrivi al supporto',
    ]));

fb_page(['title' => 'Domande frequenti', 'slug' => 'faq', 'order' => 9, 'seo' => ['Domande frequenti su Feesbee e fatturazione elettronica', 'Prova gratuita, prezzi, SdI, fatture passive, incassi, commercialista e migrazione: le risposte alle domande più comuni su Feesbee.']],
    fb_block('hero-minimal', [
        'title' => 'Domande frequenti',
        'subtitle' => 'Non trovi la risposta? Scrivici in fondo alla pagina.',
        'breadcrumb' => true,
    ])
    . fb_block('faq', ['title' => 'Generali', 'category' => $faqTerms['generali'], 'limit' => 20])
    . fb_block('faq', ['title' => 'Fatturazione', 'category' => $faqTerms['fatturazione'], 'limit' => 20])
    . fb_block('faq', ['title' => 'Piani e prezzi', 'category' => $faqTerms['prezzi'], 'limit' => 20])
    . fb_block('content-split', [
        'title' => 'Non trovi la risposta?',
        'text' => 'Scrivici: ti risponde una persona.',
        'link' => fb_link('Scrivici', '/contatti/'),
        'link_style' => 'button',
        'background' => 'sand',
    ]));

// noindex finché le guide sono "in arrivo".
fb_page(['title' => "Guide all'uso", 'slug' => 'guide-all-uso', 'order' => 10, 'noindex' => true, 'seo' => ["Guide all'uso di Feesbee", "Le guide passo passo per usare Feesbee: la prima fattura, i clienti dalla partita IVA, dashboard e report, logo e template. Se ti blocchi, scrivici."]],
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

/* ------------------------------------------------------------------ altre pagine (bin/seed/) */

require __DIR__ . '/seed/landing.php';
require __DIR__ . '/seed/confronti.php';
require __DIR__ . '/seed/risorse.php';
require __DIR__ . '/seed/azienda.php';
require __DIR__ . '/seed/varianti.php';
require __DIR__ . '/seed/casi-di-studio.php';
require __DIR__ . '/seed/seo.php';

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
    // Il pannello ha quattro colonne: i servizi extra vanno sotto "Capire i numeri" e alcune voci restano solo nella pagina indice.
    if ($groupName === 'Servizi extra') {
        continue;
    }
    if ($groupName === 'Capire i numeri') {
        $groupName = 'Numeri e servizi';
        $features = array_merge($features, $groups['Servizi extra']);
    }
    $features = array_filter($features, static fn (array $f): bool => !in_array($f[0], ['fornitori', 'report-fornitori', 'wallet', 'personalizzazione', 'calendario'], true));
    $featureColumns[] = [$groupName, '#', '', array_map(static fn (array $f): array => [$f[1], 'funzionalita/' . $f[0]], array_values($features))];
}
$featureColumns[] = ['Tutte le funzionalità', 'funzionalita', 'mega-footer'];
$audiences = [
    ['Professionisti e forfettari', 'per-chi-e/professionisti-e-forfettari', '', [], 'Fatture, incassi e tasse del forfettario'],
    ['PMI e startup', 'per-chi-e/pmi-e-startup', '', [], 'Tutto il ciclo commerciale, in ordine'],
    ['Operatori sanitari', 'per-chi-e/operatori-sanitari', '', [], 'Sistema Tessera Sanitaria: in arrivo'],
    ['Studi commercialisti', 'per-chi-e/commercialisti', '', [], 'Area Studio gratuita su invito del cliente'],
];

fb_menu('Feesbee · Principale', 'primary', [
    ['Funzionalità', 'funzionalita', 'mega-columns', $featureColumns],
    ['Per chi è', 'per-chi-e', 'mega-cards', array_merge($audiences, [
        ['Arrivi da un altro software?', 'migrazione-dati', 'mega-footer', [], 'Il trasloco di clienti, fatture e catalogo lo facciamo noi.'],
    ])],
    ['Prezzi', 'prezzi'],
    ['Cambia gestionale', 'migrazione-dati'],
    ['Risorse', 'risorse', 'mega-columns', [
        ['Impara', '#', '', [
            ['Guide', 'guide', '', [], 'Fatture e fisco, spiegati semplice'],
            ['Glossario', 'risorse/glossario', '', [], 'I termini in due righe'],
            ['Scadenzario fiscale', 'risorse/scadenzario-fiscale', '', [], 'Le date da segnare'],
            ['Calcolatore forfettario', 'risorse/calcolatore-forfettario', '', [], 'Le tasse in 30 secondi'],
            ['Guida gratuita al forfettario', 'risorse/guida-forfettario', '', [], 'In PDF'],
        ]],
        ['Aiuto', '#', '', [
            ['Domande frequenti', 'faq'],
            ['Supporto', 'supporto'],
            ["Guide all'uso", 'guide-all-uso'],
            ['Richiedi una demo', 'richiedi-demo'],
            ['Webinar ed eventi', 'risorse/webinar'],
        ]],
        ['Azienda', '#', '', [
            ['Chi siamo', 'chi-siamo'],
            ['Sicurezza e dati', 'sicurezza'],
            ['Integrazioni', 'integrazioni'],
            ['Novità e roadmap', 'risorse/novita'],
            ['Lavora con noi', 'lavora-con-noi'],
        ]],
        ['Area Studio per commercialisti', 'per-chi-e/commercialisti', 'mega-promo', [], 'Il cliente ti invita, tu vedi gratis fatture e documenti di tutti i tuoi clienti.'],
        ['Confronti', 'confronti', 'mega-footer', [], 'Feesbee o Fatture in Cloud? O Aruba, il portale AdE, Excel?'],
    ]],
]);
fb_menu('Feesbee · Footer', 'footer', [
    ['Software', '#', '', [
        ['Funzionalità', 'funzionalita'],
        ['Prezzi', 'prezzi'],
        ['Cambia gestionale', 'migrazione-dati'],
        ['Integrazioni', 'integrazioni'],
        ['Sicurezza e dati', 'sicurezza'],
        ['Novità', 'risorse/novita'],
        ['Roadmap', 'roadmap'],
    ]],
    ['Per chi è', '#', '', array_map(static fn (array $a): array => [$a[0], $a[1]], $audiences)],
    ['Risorse', '#', '', [
        ['Guide', 'guide'],
        ['Glossario', 'risorse/glossario'],
        ['Scadenzario fiscale', 'risorse/scadenzario-fiscale'],
        ['Calcolatore forfettario', 'risorse/calcolatore-forfettario'],
        ['Confronti', 'confronti'],
        ['Casi di studio', 'casi-di-studio'],
        ['Domande frequenti', 'faq'],
        ['Supporto', 'supporto'],
    ]],
    ['Azienda', '#', '', [
        ['Chi siamo', 'chi-siamo'],
        ['Lavora con noi', 'lavora-con-noi'],
        ['Richiedi una demo', 'richiedi-demo'],
        ['Contatti', 'contatti'],
    ]],
]);
fb_menu('Feesbee · Note legali', 'legal', [
    ['Privacy policy', 'privacy-policy'],
    ['Cookie policy', 'cookie-policy'],
    ['Termini e condizioni', 'termini-e-condizioni'],
]);

// Bozza di pagina senza titolo (ID 10, una prova del pattern cta-image fatta a mano): nel cestino, recuperabile.
$fbEmptyDraft = get_post(10);
if ($fbEmptyDraft instanceof WP_Post && $fbEmptyDraft->post_type === 'page' && $fbEmptyDraft->post_status === 'draft'
    && trim($fbEmptyDraft->post_title) === '') {
    wp_trash_post($fbEmptyDraft->ID);
    WP_CLI::log('Bozza senza titolo (ID 10) nel cestino');
}

update_field('footer_style', 'cta', 'option');
WP_CLI::log('Impostazioni: footer con CTA');

flush_rewrite_rules(false);
WP_CLI::success('Sito creato. Le parti tra [parentesi quadre] sono da verificare.');
