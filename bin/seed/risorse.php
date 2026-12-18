<?php

/**
 * Risorse: voci del glossario, novità, articoli del blog e pagine /risorse/…
 * I contenuti fiscali sono aggiornati al 2026 per quanto ne sappiamo: ognuno rimanda al commercialista.
 * Incluso da bin/seed-site.php.
 */

const FB_CHECK = 'Verifica sempre il tuo caso con il commercialista: le regole cambiano e ci sono eccezioni.';

/* ------------------------------------------------------------------ glossario (CPT) */

$glossary = [
    ['sdi', 'SdI (Sistema di Interscambio)', "La piattaforma dell'Agenzia delle Entrate che riceve le fatture elettroniche, le controlla e le consegna al destinatario.", "Ogni fattura elettronica passa dallo SdI. Se supera i controlli viene consegnata e ricevi una ricevuta di consegna; se no, ricevi una notifica di scarto con un codice che spiega l'errore. Lo SdI risponde di norma entro 5 giorni."],
    ['codice-destinatario', 'Codice destinatario', 'Il codice di 7 caratteri che dice allo SdI dove consegnare la fattura: il software o l\'intermediario scelto dal cliente.', "Se il cliente non ha un codice destinatario si indica 0000000 e, se c'è, la sua PEC. Con 0000000 e senza PEC la fattura resta comunque disponibile al cliente nella sua area riservata del sito dell'Agenzia delle Entrate. Per la Pubblica Amministrazione si usa invece il codice univoco ufficio, di 6 caratteri."],
    ['pec', 'PEC', "La posta elettronica certificata: un canale alternativo al codice destinatario per ricevere le fatture elettroniche.", "Chi riceve le fatture via PEC le trova come allegati XML, da aprire con un visualizzatore. Con un codice destinatario le fatture arrivano invece direttamente nel software scelto."],
    ['bollo-virtuale', 'Bollo virtuale', "L'imposta di bollo da 2 € sulle fatture elettroniche senza IVA di importo superiore a 77,47 €.", "Si applica alle operazioni senza IVA: esenti, non imponibili, escluse e alle fatture dei forfettari. Sulla fattura elettronica si indica il bollo virtuale; l'importo si paga con F24 ogni trimestre, sulla base del calcolo che l'Agenzia delle Entrate mette a disposizione nell'area riservata. " . FB_CHECK],
    ['natura-iva', 'Natura IVA', "Il codice (da N1 a N7) che spiega perché una riga della fattura non ha l'IVA.", "Esempi: N2.2 per le operazioni non soggette, tipico dei forfettari; N3 per le non imponibili; N4 per le esenti; N6 per il reverse charge, con sottocodici per i diversi casi. Una riga con aliquota zero senza natura viene scartata dallo SdI. " . FB_CHECK],
    ['reverse-charge', 'Reverse charge (inversione contabile)', "Il meccanismo per cui l'IVA non la addebita chi vende, ma la versa chi compra.", "Chi emette la fattura non applica l'IVA e indica la natura N6 con il riferimento normativo. Chi la riceve integra la fattura con l'IVA e la registra sia negli acquisti sia nelle vendite. Riguarda per esempio alcuni servizi nel settore edile, la cessione di rottami e gli acquisti di servizi da fornitori esteri. " . FB_CHECK],
    ['split-payment', 'Split payment (scissione dei pagamenti)', "Il meccanismo per cui la Pubblica Amministrazione e alcune società pagano al fornitore solo l'imponibile e versano l'IVA direttamente all'Erario.", "La fattura riporta l'IVA, con l'indicazione della scissione dei pagamenti. Non si applica ai compensi dei professionisti soggetti a ritenuta d'acconto. " . FB_CHECK],
    ['ritenuta-acconto', "Ritenuta d'acconto", "La parte del compenso che il cliente trattiene e versa al Fisco per conto del professionista, come anticipo sulle sue imposte.", "Per i professionisti è di norma il 20% dell'imponibile, quando il cliente è un sostituto d'imposta (un'azienda o un altro professionista). I forfettari non la subiscono: in fattura indicano che il compenso non è soggetto a ritenuta. " . FB_CHECK],
    ['nota-di-credito', 'Nota di credito', 'Il documento che annulla o riduce, in tutto o in parte, una fattura già emessa.', "Si usa per correggere una fattura consegnata: uno sconto dopo l'emissione, un reso, un importo sbagliato. Nella fattura elettronica è il tipo documento TD04 e fa riferimento alla fattura che corregge. Una fattura scartata dallo SdI invece non va stornata: si riemette."],
    ['regime-forfettario', 'Regime forfettario', "Il regime fiscale agevolato per le persone fisiche con ricavi o compensi fino a 85.000 € l'anno: un'imposta sostitutiva al posto di IRPEF e addizionali, niente IVA in fattura.", "Il reddito si calcola applicando ai ricavi il coefficiente di redditività del proprio codice ATECO, poi si tolgono i contributi versati. Sul risultato si paga l'imposta sostitutiva del 15%, o del 5% per i primi cinque anni di una nuova attività che rispetta i requisiti. Oltre 85.000 € si esce dal regime dall'anno dopo, oltre 100.000 € subito. " . FB_CHECK],
    ['coefficiente-redditivita', 'Coefficiente di redditività', "La percentuale dei ricavi che nel regime forfettario è considerata reddito, fissata per gruppi di codici ATECO.", "Va dal 40% all'86%. Per esempio il 78% per le attività professionali, scientifiche, tecniche, sanitarie e di istruzione, l'86% per costruzioni e attività immobiliari, il 67% per le altre attività economiche. Sui 30.000 € di un professionista con coefficiente 78% il reddito lordo è 23.400 €. " . FB_CHECK],
    ['esterometro-td17-td19', 'Esterometro (TD17, TD18, TD19)', "La comunicazione delle operazioni con l'estero, che dal 2022 passa dallo SdI con specifici tipi documento.", "Chi riceve una fattura da un fornitore estero la integra o emette un'autofattura: TD17 per i servizi dall'estero, TD18 per i beni da Paesi UE, TD19 per i beni già in Italia acquistati da un soggetto non residente. L'invio va fatto entro il 15 del mese successivo a quello in cui si riceve il documento. " . FB_CHECK],
    ['conservazione-sostitutiva', 'Conservazione sostitutiva', "L'archiviazione digitale con valore legale delle fatture elettroniche, al posto della carta.", "Le fatture vanno conservate in modo che restino integre e leggibili per almeno 10 anni. L'Agenzia delle Entrate offre un servizio gratuito di conservazione a chi aderisce dall'area riservata; molti software la includono. In Feesbee la conservazione è fatta tramite A-Cube e dura 10 anni, anche se non rinnovi l'abbonamento: le copie si chiedono a noi. " . FB_CHECK],
    ['fattura-differita', 'Fattura differita', "La fattura unica che raggruppa le consegne o le prestazioni di un mese, emessa entro il 15 del mese successivo.", "Ogni operazione deve essere documentata, per esempio da un DDT. Nella fattura elettronica è il tipo documento TD24 e la data è quella dell'ultima operazione del mese. " . FB_CHECK],
    ['sistema-tessera-sanitaria', 'Sistema Tessera Sanitaria', "La piattaforma pubblica a cui medici, dentisti, psicologi, fisioterapisti e altri operatori sanitari trasmettono le spese sanitarie dei pazienti.", "I dati servono a precompilare la dichiarazione dei redditi dei pazienti, che possono opporsi all'invio. Dalle spese del 2025 l'invio è annuale: per le spese pagate nel 2026 i dati vanno trasmessi entro il 1° febbraio 2027 (le correzioni entro l'8 febbraio). " . FB_CHECK],
    // Fonte: Sistema TS, calendario spese 2026 (v. 1.0 del 5/1/2026, DM 29/10/2025) e pagina normativa, letti il 18/12/2026:
    // https://sistemats1.sanita.finanze.it/portale/spese-sanitarie-normativa
];
foreach ($glossary as [$slug, $title, $definition, $text]) {
    fb_post([
        'type' => 'glossario',
        'title' => $title,
        'slug' => $slug,
        'excerpt' => $definition,
        'content' => fb_prose($definition . "\n\n" . $text),
    ]);
}
WP_CLI::log('Glossario: ' . count($glossary) . ' voci');

/* ------------------------------------------------------------------ novità (CPT) */

// Novità: funzioni già nell'app (dicembre 2026). Date = completamento nello sviluppo, [da allineare alla data di lancio].
$updates = [
    ['note-di-credito-in-un-clic', 'Note di credito in un clic', "Da una fattura accettata dallo SdI crei la nota di credito già collegata, totale o parziale. Per reverse charge e acquisti dall'estero ci sono le autofatture TD16–TD29, che non consumano invii.", '2026-12-01 09:00:00'],
    ['incasso-online-con-stripe', 'Incasso online con Stripe', 'Colleghi il tuo account Stripe e ogni fattura ha il suo «Paga ora», nel link e nel QR del PDF. Il pagamento si registra da solo. Nel PDF puoi mettere anche il QR per il bonifico.', '2026-11-30 09:00:00'],
    ['solleciti-e-fatture-ricorrenti', 'Solleciti automatici e fatture ricorrenti', "I solleciti partono da soli a 7, 15 e 30 giorni dalla scadenza e si fermano quando il cliente paga. Le fatture ricorrenti preparano la bozza a ogni periodo: l'invio resta a te.", '2026-11-26 09:00:00'],
    ['preventivi-accettati-online', 'Preventivi accettati online', "Mandi il preventivo con un link: il cliente lo accetta o lo rifiuta online, anche con la firma. Feesbee salva data, ora e firma come prova.", '2026-11-27 09:00:00'],
    ['import-xml-e-anagrafiche', 'Import di fatture XML e anagrafiche da Excel', 'Importi da solo le fatture XML, ZIP e firmate .p7m, e clienti e prodotti da CSV o Excel. Niente doppioni, esito riga per riga.', '2026-11-27 09:00:00'],
    ['area-studio-commercialisti', 'Area Studio per i commercialisti', "Il cliente invita il commercialista da Impostazioni › Commercialista: lo studio vede gratis fatture e documenti di tutti i suoi clienti in un'unica area.", '2026-11-04 09:00:00'],
];
// Segnaposto delle prime versioni: nel cestino.
foreach (['novita-placeholder-1', 'novita-placeholder-2', 'novita-placeholder-3'] as $fbOldSlug) {
    foreach (get_posts(['post_type' => 'novita', 'name' => $fbOldSlug, 'post_status' => 'publish', 'numberposts' => 1]) as $fbOld) {
        wp_trash_post($fbOld->ID);
    }
}
foreach ($updates as [$slug, $title, $text, $date]) {
    fb_post(['type' => 'novita', 'title' => $title, 'slug' => $slug, 'excerpt' => $text, 'content' => fb_prose($text), 'date' => $date]);
}
WP_CLI::log('Novità: ' . count($updates) . ' segnaposto');

/* ------------------------------------------------------------------ articoli */

$cats = [];
foreach (['guide' => 'Guide', 'fisco' => 'Fisco', 'novita' => 'Novità'] as $slug => $name) {
    $term = get_term_by('slug', $slug, 'category');
    $cats[$slug] = $term ? (int) $term->term_id : (int) wp_insert_term($name, 'category', ['slug' => $slug])['term_id'];
}
// Gli articoli di esempio di WordPress non devono comparire nelle liste.
foreach (['ciao-mondo', 'hello-world'] as $sample) {
    $found = get_posts(['name' => $sample, 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1]);
    if ($found) {
        wp_update_post(['ID' => $found[0]->ID, 'post_status' => 'draft']);
    }
}
$samplePage = get_page_by_path('pagina-di-esempio');
if ($samplePage && $samplePage->post_status === 'publish') {
    wp_update_post(['ID' => $samplePage->ID, 'post_status' => 'draft']);
}

$posts = [
    ['fattura-elettronica-e-pdf', 'Fattura elettronica e PDF: differenze e cosa cambia davvero', 'guide', '2026-12-10 09:00:00', false,
        'La fattura vera è il file XML che passa dallo SdI. Il PDF è solo una copia di cortesia: comodo da leggere, ma senza valore fiscale.',
        "La fattura vera è il file XML che passa dallo SdI. Il PDF è solo una copia di cortesia: comodo da leggere, ma senza valore fiscale.

## Cos'è la fattura elettronica

È un file XML nel formato FatturaPA, con dentro gli stessi dati di una fattura di carta: chi vende, chi compra, cosa, quanto e con quale IVA. Il file non si manda per email: si trasmette al Sistema di Interscambio (SdI), che lo controlla e lo consegna al cliente.

## E il PDF?

Il PDF è una rappresentazione leggibile dello stesso documento. Puoi mandarlo al cliente per comodità, ma per il Fisco conta solo l'XML consegnato dallo SdI. Se il PDF e l'XML non coincidono, vale l'XML.

## Chi deve emettere la fattura elettronica

Dal 1° gennaio 2024 l'obbligo vale per quasi tutte le partite IVA, forfettari compresi. Restano eccezioni, per esempio alcune prestazioni sanitarie verso persone fisiche.

## Cosa cambia per il cliente privato

Il privato senza partita IVA non ha un codice destinatario: in fattura si indica 0000000. Il cliente la trova nella sua area riservata del sito dell'Agenzia delle Entrate, e tu gli mandi il PDF come copia di cortesia.

## In pratica

- Compili la fattura nel software
- Il software genera l'XML e lo invia allo SdI
- Lo SdI la consegna, o la scarta con un codice
- Tu mandi il PDF al cliente, se vuoi

" . FB_CHECK],
    ['notifiche-sdi-fattura-scartata', 'Notifiche dello SdI: cosa vogliono dire e cosa fare se la fattura è scartata', 'guide', '2026-12-03 09:00:00', false,
        "Ricevuta di consegna, mancata consegna, scarto: ogni notifica dello SdI dice una cosa diversa. E una fattura scartata non è mai stata emessa.",
        "Ricevuta di consegna, mancata consegna, scarto: ogni notifica dello SdI dice una cosa diversa. E una fattura scartata non è mai stata emessa.

## Ricevuta di consegna

La fattura ha superato i controlli ed è arrivata al canale del cliente. È tutto a posto.

## Mancata consegna

La fattura ha superato i controlli ma lo SdI non è riuscito a recapitarla, per esempio perché il cliente non ha un codice destinatario né una PEC. La fattura è comunque emessa ed è disponibile al cliente nella sua area riservata: avvisalo e mandagli una copia.

## Notifica di scarto

La fattura non ha superato i controlli e per il Fisco non esiste. Lo SdI indica un codice di errore. Alcuni dei più frequenti:

- 00404: fattura duplicata, già inviata con lo stesso numero e data
- 00305: partita IVA del cliente non valida
- 00311: codice destinatario non valido
- 00400: aliquota zero senza il codice Natura

## Cosa fare dopo uno scarto

Correggi l'errore e invia di nuovo la fattura entro 5 giorni dalla notifica. Puoi mantenere lo stesso numero e la stessa data. Non serve una nota di credito: la fattura scartata non è mai stata emessa.

" . FB_CHECK],
    ['reverse-charge-spiegato-semplice', "Reverse charge: cos'è e come funziona (spiegato semplice)", 'fisco', '2026-11-26 09:00:00', true,
        "Con il reverse charge l'IVA non la addebita chi vende ma la versa chi compra. Ecco quando si applica e come si fa la fattura.",
        "Con il reverse charge, o inversione contabile, l'IVA non la addebita chi vende ma la versa chi compra. Il risultato per l'Erario è lo stesso: cambia solo chi fa i conti.

## Quando si applica

- Alcuni servizi nel settore edile resi da subappaltatori
- Pulizia, demolizione, installazione di impianti e completamento di edifici
- Cessione di rottami e di alcuni materiali
- Acquisti di servizi da fornitori esteri

L'elenco completo è nell'articolo 17 del DPR 633/1972 e cambia nel tempo.

## Se emetti la fattura

Non applichi l'IVA. Sulla riga indichi la natura N6 con il sottocodice del caso e il riferimento normativo.

## Se ricevi la fattura

Integri la fattura con l'IVA e la registri sia negli acquisti sia nelle vendite: così l'imposta si annulla. Per le operazioni interne l'integrazione si può trasmettere allo SdI con il tipo documento TD16.

## E i forfettari?

Il forfettario che compra in reverse charge deve integrare la fattura e versare l'IVA, perché non può detrarla.

" . FB_CHECK],
    // 26,07% gestione separata 2026: circolare INPS n. 8 del 3/2/2026, par. 2, letta il 18/12/2026:
    // https://www.inps.it/content/dam/inps-site/it/scorporati/circolari-e-messaggi/2026/02/Circolare_15153/Allegati/16573_Circolare-numero-8-del-03-02-2026.pdf
    ['tasse-regime-forfettario-esempio', 'Regime forfettario: come si calcolano le tasse, con un esempio', 'fisco', '2026-11-19 09:00:00', false,
        'Ricavi per coefficiente, meno i contributi, per l\'aliquota. Ecco il calcolo delle tasse del forfettario passo per passo, con i numeri.',
        "Nel forfettario le tasse si calcolano in tre passi: ricavi per coefficiente, meno i contributi, per l'aliquota. Vediamolo con un esempio.

## 1. Il reddito: ricavi per coefficiente

Ogni codice ATECO ha un coefficiente di redditività. Per le attività professionali è il 78%. Con 30.000 € di compensi incassati, il reddito lordo è 30.000 × 78% = 23.400 €.

## 2. Meno i contributi versati

Dal reddito si tolgono i contributi previdenziali versati nell'anno. Se per esempio hai versato 5.000 €, il reddito imponibile è 18.400 €.

## 3. L'imposta sostitutiva

Sul reddito imponibile si applica il 15%, o il 5% per i primi cinque anni se l'attività è nuova e rispetta i requisiti. Con il 15%: 18.400 × 15% = 2.760 €.

## E i contributi?

Si calcolano sul reddito lordo (23.400 € nell'esempio) con l'aliquota della tua cassa o della gestione INPS. Per la gestione separata INPS, nel 2026, è il 26,07% per i professionisti senza altra cassa. Artigiani e commercianti hanno regole diverse e possono chiedere una riduzione.

## Le soglie da ricordare

- Fino a 85.000 € di ricavi resti nel forfettario
- Oltre 85.000 € esci dall'anno successivo
- Oltre 100.000 € esci subito, dall'operazione che supera la soglia

Vuoi i tuoi numeri? Prova il <a href=\"/risorse/calcolatore-forfettario/\">calcolatore del forfettario</a>.

L'esempio è semplificato e non considera acconti, saldi e casi particolari. " . FB_CHECK],
    // Rinvio sotto i 5.000 €: art. 17, c. 1-bis, DL 124/2019, letto il 18/12/2026:
    // https://www.normattiva.it/uri-res/N2Ls?urn:nir:stato:decreto.legge:2019-10-26;124~art17!vig=2026-06-30
    ['bollo-fatture-elettroniche', 'Imposta di bollo sulle fatture elettroniche: quando va e come si paga', 'fisco', '2026-11-12 09:00:00', false,
        'Due euro sulle fatture senza IVA sopra 77,47 €, pagati con F24 ogni trimestre. Ecco quando serve il bollo e le scadenze.',
        "Il bollo da 2 € va sulle fatture senza IVA di importo superiore a 77,47 €. Sulle fatture elettroniche non si applica una marca: si indica il bollo virtuale e lo si paga con F24.

## Quando serve

- Fatture dei forfettari sopra 77,47 €
- Operazioni esenti, non imponibili o escluse da IVA sopra la stessa soglia

Se la fattura ha anche righe con IVA, il bollo serve solo se le righe senza IVA superano 77,47 €.

## Come si paga

L'Agenzia delle Entrate calcola l'importo dalle fatture inviate allo SdI e lo mette a disposizione nell'area riservata. Si paga con F24, trimestre per trimestre, con i codici tributo da 2521 a 2524.

## Le scadenze

- Primo trimestre: entro il 31 maggio
- Secondo trimestre: entro il 30 settembre
- Terzo trimestre: entro il 30 novembre
- Quarto trimestre: entro il 28 febbraio dell'anno dopo

Se il bollo del primo trimestre è inferiore a 5.000 €, puoi pagarlo insieme a quello del secondo, entro il 30 settembre. Se primo e secondo trimestre insieme restano sotto i 5.000 €, puoi pagarli con il terzo, entro il 30 novembre.

## Posso farlo pagare al cliente?

Sì, il bollo si può addebitare al cliente in fattura: non è soggetto a IVA.

" . FB_CHECK],
    ['migrazione-dati-la-facciamo-noi', 'Cambiare gestionale senza perdere i dati: la migrazione la facciamo noi', 'novita', '2026-11-05 09:00:00', false,
        'Se arrivi da un altro software ci mandi i dati e li importiamo noi, a mano: clienti, storico fatture e catalogo.',
        "Cambiare software di fatturazione spaventa per un motivo: lo storico. Per questo la migrazione la facciamo noi.

## Cosa portiamo in Feesbee

- Le anagrafiche dei clienti
- Lo storico delle fatture
- Il catalogo di prodotti e servizi

Altri dati dipendono da cosa permette di esportare il tuo gestionale: chiedici e verifichiamo.

## Se preferisci fare da solo

Le fatture in XML (anche in ZIP o firmate .p7m) e le anagrafiche di clienti e prodotti in CSV o Excel le importi tu, dalla sezione Importazioni: Feesbee evita i doppioni e ti dà un esito riga per riga.

## Come funziona

Ci dici quale software usi, controlliamo cosa si può importare e prepariamo il trasferimento. Ogni migrazione la segue una persona del team, a mano: è più lento di un import automatico, ma controlliamo che ogni dato arrivi al posto giusto.

## Quanto costa e quanto ci vuole

[Costo e tempi medi: da confermare.]

<a href=\"/migrazione-dati/\">Richiedi la migrazione</a>."],
];
foreach ($posts as [$slug, $title, $cat, $date, $sticky, $excerpt, $body]) {
    fb_post([
        'type' => 'post',
        'title' => $title,
        'slug' => $slug,
        'excerpt' => $excerpt,
        'content' => fb_prose($body),
        'categories' => [$cats[$cat]],
        'date' => $date,
        'sticky' => $sticky,
    ]);
}
WP_CLI::log('Articoli: ' . count($posts) . ' in Guide, Fisco, Novità');

/* ------------------------------------------------------------------ pagine risorse */

fb_page(['title' => 'Risorse', 'slug' => 'risorse', 'order' => 12, 'seo' => ['Risorse su fatturazione elettronica e fisco – Feesbee', 'Glossario, scadenzario fiscale, calcolatore del forfettario, guide e novità: tutto quello che serve per fatturare senza dubbi.']],
    fb_block('hero-search', [
        'title' => 'Fatture e fisco, *spiegati semplice*.',
        'text' => 'Guide, glossario, scadenze e strumenti gratuiti. Se non trovi quello che cerchi, scrivici.',
        'placeholder' => 'Cerca una guida o un termine…',
        'popular_label' => 'Più cercati:',
        'popular' => [
            ['link' => fb_link('Regime forfettario', '/glossario/regime-forfettario/')],
            ['link' => fb_link('Reverse charge', '/guide/reverse-charge-spiegato-semplice/')],
            ['link' => fb_link('Bollo virtuale', '/glossario/bollo-virtuale/')],
        ],
    ])
    . fb_block('help-categories', [
        'title' => 'Sfoglia per argomento',
        'items' => [
            ['title' => 'Guide', 'text' => 'Fatturazione elettronica, passo per passo.', 'count' => 'Articoli', 'link' => fb_link('Guide', '/guide/')],
            ['title' => 'Glossario', 'text' => 'I termini di fattura e fisco in due righe.', 'count' => count($glossary) . ' voci', 'link' => fb_link('Glossario', '/risorse/glossario/')],
            ['title' => 'Scadenzario fiscale', 'text' => 'Le date da segnare in calendario.', 'count' => '2026', 'link' => fb_link('Scadenzario', '/risorse/scadenzario-fiscale/')],
            ['title' => 'Calcolatore forfettario', 'text' => 'Una stima delle tasse in 30 secondi.', 'count' => 'Gratis', 'link' => fb_link('Calcolatore', '/risorse/calcolatore-forfettario/')],
            ['title' => 'Guida al forfettario', 'text' => 'La guida gratuita in PDF.', 'count' => 'PDF', 'link' => fb_link('Guida', '/risorse/guida-forfettario/')],
            ['title' => 'Novità di Feesbee', 'text' => 'Cosa è cambiato nel prodotto.', 'count' => 'Aggiornamenti', 'link' => fb_link('Novità', '/risorse/novita/')],
            ['title' => 'Webinar ed eventi', 'text' => 'Incontri gratuiti su fatture e fisco.', 'count' => 'Calendario', 'link' => fb_link('Eventi', '/risorse/webinar/')],
            ['title' => "Guide all'uso", 'text' => 'Come si usa Feesbee.', 'count' => 'In arrivo', 'link' => fb_link("Guide all'uso", '/guide-all-uso/')],
        ],
    ])
    . fb_block('article-featured', ['label' => 'Leggi la guida'])
    . fb_block('cta-email', [
        'title' => 'Una guida nuova, *una mail*.',
        'text' => 'Ti scriviamo quando pubblichiamo una guida o cambia una regola che ti riguarda.',
        'placeholder' => 'nome@esempio.it',
        'button' => 'Iscriviti',
        'success' => 'Fatto! Ti scriviamo alla prossima guida.',
    ]));

fb_page(['title' => 'Glossario', 'slug' => 'glossario', 'parent' => 'risorse', 'order' => 1, 'seo' => ['Glossario della fatturazione elettronica e del fisco – Feesbee', "SdI, codice destinatario, natura IVA, reverse charge, split payment, bollo virtuale, regime forfettario: i termini spiegati in due righe."]],
    fb_block('hero-minimal', [
        'title' => 'Glossario',
        'subtitle' => 'I termini della fatturazione elettronica e del fisco, spiegati in due righe. ' . FB_CHECK,
        'breadcrumb' => true,
    ])
    . fb_block('glossary', ['link_label' => 'Approfondisci'])
    . fb_block('cta-inline', [
        'title' => 'Manca un termine?',
        'text' => 'Scrivici e lo aggiungiamo.',
        'cta' => fb_link('Scrivici', '/contatti/'),
    ]));

fb_page(['title' => 'Novità', 'slug' => 'novita', 'parent' => 'risorse', 'order' => 2, 'seo' => ['Novità e aggiornamenti di Feesbee', 'Le nuove funzioni, i miglioramenti e le correzioni di Feesbee, in ordine di data.']],
    fb_block('hero-minimal', [
        'title' => 'Novità di *Feesbee*',
        'subtitle' => 'Cosa abbiamo aggiunto, migliorato e corretto. Molte novità nascono da una richiesta di chi usa Feesbee.',
        'breadcrumb' => true,
    ])
    . fb_block('changelog', ['limit' => 10])
    . fb_block('roadmap', fb_roadmap_fields())
    . fb_cta());

fb_page(['title' => 'Scadenzario fiscale', 'slug' => 'scadenzario-fiscale', 'parent' => 'risorse', 'order' => 3, 'seo' => ['Scadenzario fiscale 2026 per partite IVA e forfettari – Feesbee', 'Le principali scadenze fiscali ricorrenti per partite IVA e forfettari: F24, IVA, bollo sulle fatture elettroniche, dichiarazioni. Da verificare con il commercialista.']],
    fb_block('hero-minimal', [
        'title' => 'Scadenzario *fiscale*',
        'subtitle' => 'Le scadenze ricorrenti per partite IVA e forfettari. Le date possono slittare per proroghe o festivi: ' . lcfirst(FB_CHECK),
        'breadcrumb' => true,
    ])
    . fb_block('deadlines', [
        'title' => 'Ogni mese',
        'items' => [
            ['day' => '16', 'month' => 'ogni mese', 'title' => 'F24: ritenute e IVA mensile', 'who' => "Chi versa ritenute come sostituto d'imposta; chi liquida l'IVA ogni mese", 'tag' => 'Ordinario', 'tag_style' => 'sand'],
            ['day' => '15', 'month' => 'ogni mese', 'title' => 'Fatture differite del mese prima', 'who' => 'Chi documenta le consegne con DDT', 'tag' => 'Tutti', 'tag_style' => 'honey'],
            ['day' => '15', 'month' => 'ogni mese', 'title' => 'Integrazioni TD17, TD18, TD19', 'who' => 'Chi riceve fatture da fornitori esteri', 'tag' => 'Tutti', 'tag_style' => 'honey'],
        ],
        'note' => 'Se la scadenza cade di sabato o festivo slitta al primo giorno lavorativo. Fonte: Agenzia delle Entrate. ' . FB_CHECK,
    ])
    . fb_block('deadlines', [
        'title' => 'Bollo sulle fatture elettroniche',
        'items' => [
            ['day' => '31', 'month' => 'maggio', 'title' => 'Bollo del 1° trimestre', 'who' => 'Codice tributo 2521', 'tag' => 'Forfettari e operazioni senza IVA', 'tag_style' => 'honey'],
            ['day' => '30', 'month' => 'settembre', 'title' => 'Bollo del 2° trimestre', 'who' => 'Codice tributo 2522', 'tag' => 'Forfettari e operazioni senza IVA', 'tag_style' => 'honey'],
            ['day' => '30', 'month' => 'novembre', 'title' => 'Bollo del 3° trimestre', 'who' => 'Codice tributo 2523', 'tag' => 'Forfettari e operazioni senza IVA', 'tag_style' => 'honey'],
            ['day' => '28', 'month' => 'febbraio', 'title' => 'Bollo del 4° trimestre', 'who' => "Codice tributo 2524, dell'anno prima", 'tag' => 'Forfettari e operazioni senza IVA', 'tag_style' => 'honey'],
        ],
        // Fonte rinvio bollo: art. 17, c. 1-bis, DL 124/2019 (soglia 5.000 € dal DL 73/2022), testo in vigore fino al 31/12/2026,
        // letto il 18/12/2026: https://www.normattiva.it/uri-res/N2Ls?urn:nir:stato:decreto.legge:2019-10-26;124~art17!vig=2026-06-30
        'note' => 'Sotto i 5.000 € il bollo del 1° trimestre si può pagare entro il 30 settembre, e quello dei primi due entro il 30 novembre. ' . FB_CHECK,
    ])
    // 30 giugno: art. 17, c. 1, DPR 435/2001, letto il 18/12/2026:
    // https://www.normattiva.it/uri-res/N2Ls?urn:nir:presidente.repubblica:decreto:2001-12-07;435~art17!vig=2026-06-30
    . fb_block('data-table', [
        'title' => 'Le scadenze annuali principali',
        'caption' => 'Scadenze fiscali annuali per partite IVA e forfettari',
        'columns' => 'Quando | Cosa | Chi',
        'rows' => "16 marzo | Saldo IVA dell'anno prima (o rateizzato) | Chi ha l'IVA a debito, non i forfettari\n16 marzo | Certificazione Unica (CU) | Sostituti d'imposta\n30 aprile | Dichiarazione IVA | Chi ha la partita IVA in regime ordinario\n30 giugno | Saldo e primo acconto delle imposte | Tutti, forfettari compresi (salvo proroghe: controlla il calendario dell'anno)\n31 ottobre | Dichiarazione dei redditi | Tutti\n30 novembre | Secondo acconto delle imposte | Tutti, forfettari compresi",
        'source' => 'Fonte: Agenzia delle Entrate. Date ricorrenti, soggette a proroghe: verifica il calendario ufficiale del 2026 con il commercialista.',
    ])
    . fb_block('cta-inline', [
        'title' => 'Le scadenze delle tue fatture, in automatico.',
        'text' => 'Il calendario di Feesbee ti mostra gli incassi attesi e le fatture scadute.',
        'cta' => fb_link('Scopri il calendario', '/funzionalita/calendario/'),
    ]));

fb_page(['title' => 'Calcolatore forfettario', 'slug' => 'calcolatore-forfettario', 'parent' => 'risorse', 'order' => 4, 'seo' => ['Calcolatore tasse regime forfettario 2026 – Feesbee', "Stima in 30 secondi imposta sostitutiva e contributi del regime forfettario: inserisci i ricavi, il coefficiente ATECO e l'aliquota."]],
    fb_block('hero-minimal', [
        'title' => 'Quante tasse paghi *da forfettario*?',
        'subtitle' => 'Inserisci i ricavi, il coefficiente del tuo codice ATECO e l\'aliquota: la stima è immediata e non serve registrarsi.',
        'breadcrumb' => true,
    ])
    . fb_block('calculator-forfettario', fb_calculator_fields())
    . fb_block('data-table', [
        'title' => 'Coefficienti di redditività per gruppo ATECO',
        'caption' => 'Coefficienti di redditività del regime forfettario',
        'columns' => 'Attività | Coefficiente',
        'rows' => "Attività professionali, scientifiche, tecniche, sanitarie, di istruzione, finanziarie e assicurative | 78%\nCostruzioni e attività immobiliari | 86%\nIntermediari del commercio | 62%\nCommercio ambulante di prodotti non alimentari | 54%\nIndustrie alimentari e delle bevande | 40%\nCommercio all'ingrosso e al dettaglio | 40%\nCommercio ambulante di prodotti alimentari e bevande | 40%\nAlloggio e ristorazione | 40%\nAltre attività economiche | 67%",
        'source' => 'Fonte: legge 190/2014, allegato 4, e successive modifiche. Verifica il tuo codice ATECO con il commercialista.',
    ])
    . fb_block('callouts', [
        'items' => [
            ['type' => 'nota', 'title' => 'Come si calcola', 'text' => "Reddito = ricavi × coefficiente. Imposta = (reddito − contributi versati) × aliquota. I contributi si calcolano sul reddito."],
            ['type' => 'consiglio', 'title' => 'Aliquota al 5%', 'text' => "Per i primi cinque anni di una nuova attività, se rispetti i requisiti. Altrimenti è il 15%."],
            ['type' => 'attenzione', 'title' => 'È una stima', 'text' => 'Non considera acconti, saldi, riduzioni contributive e casi particolari. ' . FB_CHECK],
        ],
    ])
    . fb_block('blog-cards', ['title' => 'Per approfondire', 'category' => $cats['fisco'], 'limit' => 3])
    . fb_cta(['title' => 'La stima, *aggiornata da sola* con le tue fatture.', 'text' => 'In Feesbee la previsione imposte usa i tuoi incassi veri. Prova gratis per 30 giorni.']));

fb_page(['title' => 'Guida gratuita al regime forfettario', 'slug' => 'guida-forfettario', 'parent' => 'risorse', 'order' => 5, 'seo' => ['Guida gratuita al regime forfettario (PDF) – Feesbee', 'Requisiti, soglie, calcolo delle tasse, fattura elettronica e bollo: la guida gratuita al regime forfettario in PDF.']],
    fb_block('lead-magnet', [
        'eyebrow' => 'Guida gratuita · PDF',
        'title' => 'La guida al *regime forfettario*.',
        'points' => "Requisiti e soglie: quando entri e quando esci\nCome si calcolano imposta sostitutiva e contributi\nFattura elettronica, natura IVA e bollo\n[Indice definitivo: da completare con il PDF]",
        'placeholder' => 'nome@esempio.it',
        'button' => 'Scarica gratis',
        'success' => 'Grazie! Ecco la tua guida.',
        'file_label' => 'Scarica il PDF',
    ])
    . fb_block('callouts', [
        'items' => [
            ['type' => 'nota', 'title' => '[PDF da caricare]', 'text' => '[Carica il file nel blocco: il pulsante di download compare dopo l\'invio del modulo.]'],
        ],
    ])
    . fb_block('blog-cards', ['title' => 'Intanto, leggi', 'category' => $cats['fisco'], 'limit' => 3]));

fb_page(['title' => 'Webinar ed eventi', 'slug' => 'webinar', 'parent' => 'risorse', 'order' => 6, 'seo' => ['Webinar gratuiti su fatturazione elettronica e fisco – Feesbee', 'Incontri online gratuiti su fattura elettronica, regime forfettario e uso di Feesbee.']],
    fb_block('hero-minimal', [
        'title' => 'Webinar ed *eventi*',
        'subtitle' => 'Incontri online gratuiti su fatture e fisco, con domande dal vivo. [Calendario da definire]',
        'breadcrumb' => true,
    ])
    . fb_block('event-card', [
        'time' => '[ore 18:00]',
        'badge' => 'Webinar gratuito',
        'title' => '[Fattura elettronica per forfettari: gli errori più comuni]',
        'text' => '[Di cosa si parla, in una riga. Data da definire.]',
        'cta' => fb_link('[Iscriviti]', '#iscrizione-webinar'),
    ])
    . fb_block('event-card', [
        'time' => '[ore 18:00]',
        'badge' => 'Demo dal vivo',
        'title' => '[Feesbee in 30 minuti]',
        'text' => '[Una demo guidata con domande. Data da definire.]',
        'cta' => fb_link('[Iscriviti]', '#iscrizione-webinar'),
    ])
    . fb_block('video-section', [
        'title' => '[Registrazione del webinar precedente]',
        'chapters' => [
            ['title' => '[Introduzione]', 'time' => '0:00'],
            ['title' => '[Capitolo]', 'time' => '[0:00]'],
        ],
    ])
    . fb_block('cta-newsletter-dark', [
        'title' => 'Ti avvisiamo al *prossimo incontro*.',
        'text' => 'Una mail quando fissiamo un webinar. Niente altro.',
        'placeholder' => 'nome@esempio.it',
        'button' => 'Avvisami',
        'success' => 'Fatto! Ti scriviamo quando fissiamo la data.',
    ]));
