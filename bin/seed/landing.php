<?php

/**
 * Landing per le campagne (template con header e footer ridotti) e pagine di confronto.
 * Incluso da bin/seed-site.php.
 *
 * @var array<string, int> $faqTerms
 */

/* ------------------------------------------------------------------ FAQ delle landing */

$faqTerms += fb_faqs(['forfettari' => 'Forfettari', 'sanitari' => 'Operatori sanitari', 'migrazione' => 'Migrazione'], [
    'forfettari' => [
        ['Il forfettario deve fare la fattura elettronica?', "Sì: dal 1° gennaio 2024 l'obbligo vale per tutti i forfettari, senza soglie di ricavi. Verifica con il commercialista eventuali eccezioni (per esempio le prestazioni sanitarie verso persone fisiche)."],
        ['Che natura IVA metto in fattura da forfettario?', 'Di norma N2.2 (operazioni non soggette), con il riferimento alla legge 190/2014. Verifica con il commercialista il tuo caso.'],
        ['Devo mettere la marca da bollo?', "Sì, 2 € sulle fatture senza IVA sopra 77,47 €. Sulla fattura elettronica si indica il bollo virtuale e si paga con F24 ogni trimestre."],
        ['Feesbee calcola le tasse del forfettario?', 'Sì, nei piani Pro e Business: la previsione imposte stima reddito, imposta sostitutiva e contributi dai tuoi dati. È una stima, non sostituisce il commercialista.'],
        ['Quanto costa?', 'Da 4,99 € al mese + IVA (Basic), 12,99 € con report e previsione imposte (Pro). 30 giorni di prova gratuita, senza carta.'],
    ],
    'sanitari' => [
        ['Posso già inviare i dati al Sistema Tessera Sanitaria?', "Non ancora: l'invio al Sistema TS è in arrivo. Lasciaci l'email e ti avvisiamo appena è attivo."],
        ['Mi servirà un secondo software per il Sistema TS?', "No: l'idea è registrare la prestazione una volta e usarla per la fattura e per l'invio."],
        // Fonte: art. 10-bis DL 119/2018 nel testo in vigore dal 13/6/2025 al 31/12/2026 (senza più termine annuale),
        // esteso a chi non invia al Sistema TS dall'art. 9-bis, c. 2, DL 135/2018. Dal 1/1/2027 l'articolo è abrogato
        // dal D.Lgs. 19/1/2026 n. 10 (regola 2027 non verificata). Letto il 18/12/2026 su
        // https://www.normattiva.it/uri-res/N2Ls?urn:nir:stato:decreto.legge:2018-10-23;119~art10bis!vig=2026-06-30
        ['Le fatture ai pazienti vanno allo SdI?', "No. Nel 2026 le fatture per prestazioni sanitarie a persone fisiche non si possono emettere come fattura elettronica tramite lo SdI: si fanno in carta o in PDF, fuori dallo SdI. Il divieto vale anche per chi non invia i dati al Sistema TS. Le fatture ad aziende e professionisti passano invece dallo SdI. Per il 2027 verifica con il commercialista."],
        ['Intanto posso usare Feesbee?', 'Sì, per le fatture elettroniche verso aziende, enti e altri professionisti: invio allo SdI, incassi e solleciti funzionano già.'],
    ],
    'migrazione' => [
        ['Come funziona la migrazione assistita?', "La migrazione la seguiamo noi. Scrivici quale software usi: valutiamo cosa si può portare in Feesbee e, se per il tuo caso serve un costo, te lo diciamo prima di iniziare. In alternativa importi da solo, dall'app, le fatture XML e le anagrafiche di clienti e prodotti."],
        ['Da quali software importate?', 'Da qualsiasi software che esporti le fatture in XML (anche ZIP o .p7m) e le anagrafiche in CSV o Excel: puoi farlo da solo. Per il resto scrivici il nome e verifichiamo.'],
        ['Cosa si può portare in Feesbee?', 'Clienti, prodotti e storico delle fatture. Per altri dati dipende dal gestionale di partenza: chiedici e verifichiamo.'],
        ['Posso usare Feesbee mentre migrate i dati?', 'Sì: le fatture importate entrano come archivio o come bozze, e intanto puoi fatturare.'],
    ],
]);

/* ------------------------------------------------------------------ landing */

fb_page(['title' => 'Landing', 'slug' => 'lp', 'order' => 91, 'noindex' => true],
    fb_block('hero-minimal', [
        'title' => 'Landing di campagna',
        'subtitle' => 'Pagine per gli annunci, con header e footer ridotti. Non sono nei menu.',
        'breadcrumb' => false,
    ])
    . fb_block('related-features', [
        'title' => 'Le landing',
        'cards' => [
            ['title' => 'Prova gratis', 'text' => 'Generica, per le campagne di brand.', 'link' => fb_link('Apri', '/lp/prova-gratis/')],
            ['title' => 'Forfettari', 'text' => 'Fatture e tasse del regime forfettario.', 'link' => fb_link('Apri', '/lp/forfettari/')],
            ['title' => 'Operatori sanitari', 'text' => 'Lista d\'attesa per il Sistema Tessera Sanitaria.', 'link' => fb_link('Apri', '/lp/operatori-sanitari/')],
            ['title' => 'Passa a Feesbee', 'text' => 'Migrazione dal vecchio gestionale.', 'link' => fb_link('Apri', '/lp/passa-a-feesbee/')],
        ],
    ]));

fb_page(['title' => 'Prova Feesbee gratis', 'slug' => 'prova-gratis', 'parent' => 'lp', 'noindex' => true, 'order' => 1, 'template' => 'landing', 'seo' => ['Prova Feesbee gratis per 30 giorni – Fatturazione elettronica', 'Fatture elettroniche allo SdI, fatture dei fornitori, report e previsione imposte. 30 giorni gratis con tutte le funzioni, da 4,99 € al mese.']],
    fb_block('hero-form', [
        'badge' => '30 giorni gratis, senza carta',
        'title' => 'La tua prima fattura elettronica, *oggi*.',
        'text' => 'Crei la fattura, Feesbee calcola IVA e totali e la invia allo SdI. Le fatture dei fornitori arrivano da sole.',
        'points' => "Funziona dal browser, niente da installare\nNon serve la firma digitale\nSe non rinnovi, i documenti restano tuoi",
        'form_title' => 'Inizia la prova gratuita',
        'form_text' => '30 giorni gratis, senza carta. Fino a 30 fatture allo SdI durante la prova.',
        'button' => 'Crea il tuo account',
        'terms' => fb_link('Termini e condizioni', '/termini-e-condizioni/'),
        'privacy' => fb_link('Privacy', '/privacy-policy/'),
    ])
    . fb_trust()
    . fb_block('steps', [
        'eyebrow' => 'In quattro passaggi',
        'title' => "Dalla bozza all'incasso, in un *posto solo*.",
        'steps' => [
            ['title' => 'Aggiungi il cliente', 'text' => 'Scrivi la partita IVA: i dati arrivano dalla Camera di Commercio.'],
            ['title' => 'Compila la fattura', 'text' => 'Prodotti dal tuo catalogo, IVA e totali calcolati.'],
            ['title' => 'Invia allo SdI', 'text' => 'Un clic, e segui lo stato della fattura dalla dashboard.'],
            ['title' => 'Incassa', 'text' => 'Il calendario ti mostra cosa scade e cosa è già in ritardo.'],
        ],
    ])
    . fb_block('features-icon-list', [
        'title' => 'Cosa trovi dentro',
        'items' => [
            ['title' => 'Fatture attive e passive', 'text' => 'Invii allo SdI e ricevi dai fornitori.'],
            ['title' => 'Preventivi e documenti', 'text' => 'Proforma, DDT e ordini con gli stessi dati.'],
            ['title' => 'Incassi', 'text' => 'Pagamento online, QR per il bonifico e solleciti automatici.'],
            ['title' => 'Report e previsione imposte', 'text' => 'Nei piani Pro e Business, per forfettario, ordinario e società.'],
        ],
    ])
    . fb_block('pricing-rows', ['title' => 'Dopo la prova, scegli il piano', 'button' => 'Prova gratis', 'note' => "Prezzi al mese, IVA esclusa. Fatture incluse all'anno. Report e previsione imposte da Pro."])
    . fb_guarantee()
    . fb_block('faq', ['title' => 'Domande prima di iniziare', 'category' => $faqTerms['generali'], 'limit' => 6])
    . fb_block('cta-sticky-bar', [
        'text' => 'Prova Feesbee gratis per 30 giorni',
        'note' => 'Da 4,99 € al mese + IVA dopo la prova',
        'cta' => fb_link('Inizia ora', FB_REGISTER),
    ]));

fb_page(['title' => 'Fatturazione elettronica per forfettari', 'slug' => 'forfettari', 'parent' => 'lp', 'noindex' => true, 'order' => 2, 'template' => 'landing', 'seo' => ['Fatture elettroniche per forfettari da 4,99 € al mese – Feesbee', 'Fattura in due minuti, bollo e natura IVA giusti, e la stima delle tasse del forfettario sempre aggiornata. Prova gratis per 30 giorni.']],
    fb_block('hero-split', [
        'eyebrow' => 'Regime forfettario',
        'title' => 'Fatturi in due minuti e sai *quante tasse* ti aspettano.',
        'text' => 'Fatture allo SdI, clienti dalla partita IVA e una stima sempre aggiornata di imposta sostitutiva e contributi.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'note' => 'Da 4,99 € al mese + IVA · Niente da installare',
    ])
    . fb_block('problem-solution', [
        'title' => 'Le cose che ti fanno perdere tempo, *risolte*.',
        'rows' => [
            ['problem' => 'Non sai quanto mettere da parte per le tasse.', 'solution' => 'La previsione imposte (piani Pro e Business) stima imposta sostitutiva e contributi dai tuoi incassi.'],
            ['problem' => "Ti chiedi ogni volta che natura IVA mettere e se serve il bollo.", 'solution' => 'Natura IVA e bollo si impostano una volta nelle impostazioni e valgono per ogni nuova fattura. Il bollo lo calcola Feesbee.'],
            ['problem' => 'Le fatture dei fornitori arrivano per PEC, in XML illeggibile.', 'solution' => 'Arrivano in Feesbee da sole, leggibili e con il PDF.'],
        ],
    ])
    . fb_block('calculator-forfettario', fb_calculator_fields())
    . fb_block('callouts', [
        'items' => [
            ['type' => 'consiglio', 'title' => 'Bollo virtuale', 'text' => 'Sulle fatture senza IVA sopra 77,47 € va il bollo da 2 €. Si paga con F24 ogni trimestre.'],
            ['type' => 'attenzione', 'title' => 'Soglia degli 85.000 €', 'text' => "Oltre 85.000 € di ricavi si esce dal forfettario dall'anno dopo; oltre 100.000 € si esce subito. Verifica con il commercialista."],
        ],
    ])
    . fb_block('faq', ['title' => 'Domande dei forfettari', 'category' => $faqTerms['forfettari'], 'limit' => 6])
    . fb_block('cta-stamp', [
        'stamp' => 'Forfettario',
        'text' => 'Prova Feesbee 30 giorni e guarda la tua stima delle tasse con i tuoi dati.',
        'cta' => fb_link('Inizia la prova gratuita', FB_REGISTER),
    ]));

// Il Sistema TS è in arrivo (TASK-017): la landing raccoglie i contatti, non manda alla prova.
fb_page(['title' => 'Sistema TS per operatori sanitari: in arrivo', 'slug' => 'operatori-sanitari', 'parent' => 'lp', 'noindex' => true, 'order' => 3, 'template' => 'landing', 'seo' => ['Fatture e Sistema Tessera Sanitaria: in arrivo – Feesbee', "Per medici, dentisti, psicologi e fisioterapisti: l'invio al Sistema TS da Feesbee è in arrivo. Lascia l'email, ti avvisiamo."]],
    fb_block('hero-audience', [
        'title' => 'Fatture e Sistema Tessera Sanitaria, presto in *un solo software*.',
        'text' => "Stiamo lavorando all'invio delle spese sanitarie al Sistema TS da Feesbee. Non è ancora attivo: lasciaci l'email e ti avvisiamo per primo.",
        'primary' => fb_link('Avvisami', '#avvisami'),
        'secondary' => fb_link('Cosa stiamo costruendo', '#come-funzionera'),
        'audience_label' => 'Per',
        'audience' => "Medici\nDentisti\nPsicologi\nFisioterapisti\nAltri operatori sanitari",
        'breadcrumb' => false,
    ])
    . fb_block('steps-vertical', [
        'title' => 'Come funzionerà',
        'items' => [
            ['title' => 'Registri la prestazione', 'text' => 'Una volta sola, per la fattura e per il Sistema TS.'],
            ['title' => 'Feesbee invia i dati', 'text' => 'Senza un secondo programma. [Modalità e tempi di invio: da definire]'],
            ['title' => 'Controlli lo storico', 'text' => 'Sai cosa hai trasmesso e quando, se il paziente o il commercialista te lo chiedono.'],
        ],
    ])
    . fb_block('faq', ['title' => 'Domande frequenti', 'category' => $faqTerms['sanitari'], 'limit' => 6])
    . fb_sts_waitlist());

fb_page(['title' => 'Passa a Feesbee', 'slug' => 'passa-a-feesbee', 'parent' => 'lp', 'noindex' => true, 'order' => 4, 'template' => 'landing', 'seo' => ['Cambia software di fatturazione senza perdere i dati – Feesbee', 'Importi da solo fatture XML e anagrafiche, oppure ci scrivi e la migrazione la seguiamo noi.']],
    fb_block('hero-split', [
        'eyebrow' => 'Cambi gestionale?',
        'title' => 'Cambia gestionale senza ricominciare *da zero*.',
        'text' => "La migrazione la seguiamo noi: ci dici quale software usi, valutiamo cosa si può portare in Feesbee e, se per il tuo caso serve un costo, te lo diciamo prima di iniziare. Oppure importi da solo, dall'app, fatture XML e anagrafiche.",
        'primary' => fb_link('Richiedi la migrazione', '#richiesta-migrazione'),
        'note' => 'Migrazione seguita da noi, su richiesta',
    ])
    . fb_block('how-it-works-path', [
        'title' => 'Il trasloco, *passo per passo*.',
        'steps' => [
            ['label' => '01 · ci scrivi', 'title' => 'Da dove parti', 'text' => 'Compili il modulo con il nome del tuo software.'],
            ['label' => '02 · guardiamo', 'title' => 'Cosa si può importare', 'text' => 'Verifichiamo i dati che puoi esportare e, se serve un costo, te lo diciamo prima.'],
            ['label' => '03 · importiamo', 'title' => 'Ci pensiamo noi', 'text' => 'La migrazione la seguiamo noi, fino alla fine.'],
            ['label' => '04 · fatto', 'title' => 'Fatturi da Feesbee', 'text' => 'Clienti, prodotti e storico sono dove ti servono.'],
        ],
    ])
    . fb_block('content-split', [
        'title' => 'Non tutto dipende da noi. *Te lo diciamo subito.*',
        'text' => "Ogni gestionale esporta i dati in modo diverso: cosa si può portare dipende anche da quello che il tuo permette di esportare. Lo guardiamo insieme prima di iniziare. L'import da solo, dall'app, resta sempre a disposizione.",
        'background' => 'dark',
    ])
    . fb_block('faq', ['title' => 'Domande sulla migrazione', 'category' => $faqTerms['migrazione'], 'limit' => 6])
    . fb_block('form-contact', [
        'anchor' => 'richiesta-migrazione',
        'title' => 'Richiedi la migrazione',
        'text' => 'Dicci quale software usi oggi: ti rispondiamo con cosa possiamo importare e, se serve, con il costo.',
        'form_name' => 'migrazione (landing)',
        'show_topics' => false,
        'button' => 'Richiedi la migrazione',
        'success' => 'Grazie! Ti scriviamo con cosa possiamo importare e, se serve, con il costo.',
    ]));

/* ------------------------------------------------------------------ confronti */

fb_page(['title' => 'Confronti', 'slug' => 'confronti', 'order' => 20, 'seo' => ['Feesbee a confronto con le alternative', 'Feesbee a confronto con il portale dell\'Agenzia delle Entrate, Excel, Fatture in Cloud e Aruba: cosa cambia, con dati verificati e senza toni polemici.']],
    fb_block('hero-minimal', [
        'title' => 'Feesbee a *confronto*.',
        'subtitle' => 'Cosa cambia rispetto a quello che probabilmente usi oggi. Confronti onesti: dove l\'alternativa basta, lo diciamo.',
        'breadcrumb' => true,
    ])
    . fb_block('use-cases', [
        'eyebrow' => 'Confronti',
        'title' => 'Da dove parti?',
        'cards' => [
            ['title' => 'Feesbee o il portale dell\'Agenzia delle Entrate', 'text' => 'Il servizio gratuito basta per poche fatture. Ecco quando conviene altro.', 'link' => fb_link('Leggi il confronto', '/confronti/feesbee-vs-portale-agenzia-entrate/')],
            ['title' => 'Feesbee o Excel', 'text' => 'Il foglio di calcolo non invia allo SdI e non ti avvisa delle scadenze.', 'link' => fb_link('Leggi il confronto', '/confronti/feesbee-vs-excel/')],
            ['title' => 'Feesbee o Fatture in Cloud', 'text' => 'Piani, documenti inclusi e prova gratuita, con i dati del sito ufficiale.', 'link' => fb_link('Leggi il confronto', '/confronti/feesbee-vs-fatture-in-cloud/')],
            ['title' => 'Feesbee o Aruba', 'text' => 'Aruba costa meno per la sola fattura. Ecco quando conviene Feesbee.', 'link' => fb_link('Leggi il confronto', '/confronti/feesbee-vs-aruba/')],
            ['title' => 'Feesbee o un altro gestionale', 'text' => 'Se cambi, porti con te i tuoi dati.', 'link' => fb_link('Come funziona la migrazione', '/migrazione-dati/')],
        ],
    ])
    . fb_cta());

fb_page(['title' => "Feesbee o il portale dell'Agenzia delle Entrate", 'slug' => 'feesbee-vs-portale-agenzia-entrate', 'parent' => 'confronti', 'order' => 1, 'seo' => ["Feesbee o il portale Fatture e Corrispettivi dell'Agenzia delle Entrate?", 'Il servizio gratuito dell\'Agenzia delle Entrate basta per poche fatture. Ecco cosa aggiunge Feesbee: anagrafiche, report, scadenze e previsione imposte.']],
    fb_block('hero-versus', [
        'eyebrow' => "Alternativa al portale dell'Agenzia delle Entrate",
        'title' => 'Il portale gratuito o Feesbee? *Dipende da quante fatture fai.*',
        'competitor' => 'Fatture e Corrispettivi',
        // Fonte: Agenzia delle Entrate, guida "La fattura elettronica e i servizi gratuiti dell'Agenzia delle Entrate"
        // (dicembre 2025), letta il 18/12/2026: https://www.agenziaentrate.gov.it/portale/documents/d/guest/guida_fattura_elettronica_dicembre_2025
        'competitor_text' => "È gratuito e ufficiale, e l'Agenzia stessa lo indica per chi emette poche fatture. Controlla la partita IVA del cliente e salva i clienti in una rubrica.",
        'feesbee_text' => 'Clienti dalla partita IVA, catalogo, fatture passive leggibili, report, scadenze e stima delle tasse nello stesso posto.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ])
    . fb_block('comparison', [
        'title' => 'Fianco a fianco',
        'text' => 'Dati del portale verificati il 18/12/2026 sulla guida dell\'Agenzia delle Entrate (dicembre 2025). Le voci tra [parentesi quadre] sono da verificare.',
        'competitor' => 'Portale AdE',
        'rows' => [
            ['feature' => 'Prezzo', 'feesbee' => 'da 4,99 € / mese + IVA', 'other' => 'gratuito'],
            ['feature' => 'Invio allo SdI', 'feesbee' => '✓', 'other' => '✓'],
            ['feature' => 'Anagrafica dalla partita IVA', 'feesbee' => '✓', 'other' => 'controlla che la partita IVA esista; i dati del cliente li scrivi tu e li salvi in rubrica'],
            ['feature' => 'Catalogo prodotti e servizi', 'feesbee' => '✓', 'other' => '[da verificare]'],
            ['feature' => 'Preventivi, proforma, DDT', 'feesbee' => '✓', 'other' => '[da verificare]'],
            ['feature' => 'Report su costi, ricavi, clienti', 'feesbee' => '✓', 'other' => '[da verificare]'],
            ['feature' => 'Previsione imposte', 'feesbee' => '✓', 'other' => '[da verificare]'],
            ['feature' => 'Logo e template sui documenti', 'feesbee' => '✓', 'other' => '[da verificare]'],
        ],
    ])
    . fb_block('comparison-cards', [
        'title' => 'Quale fa per te?',
        'left_title' => 'Il portale può bastare se',
        'left_items' => "Fai poche fatture l'anno\nHai sempre gli stessi due o tre clienti\nI conti li tiene tutti il commercialista",
        'right_title' => 'Feesbee ti conviene se',
        'right_items' => "Fatturi ogni settimana\nVuoi sapere quanto hai incassato e quante tasse avrai\nVuoi preventivi e fatture con il tuo logo\nRicevi molte fatture dai fornitori",
    ])
    . fb_block('content-split', [
        'title' => 'Non devi scegliere per sempre.',
        'text' => 'Le fatture inviate allo SdI restano disponibili anche nel portale dell\'Agenzia delle Entrate. Prova Feesbee per 30 giorni e decidi dopo.',
        'background' => 'sand',
        'link' => fb_link('Inizia la prova gratuita', FB_REGISTER),
        'link_style' => 'button',
    ])
    . fb_cta());

fb_page(['title' => 'Feesbee o Excel', 'slug' => 'feesbee-vs-excel', 'parent' => 'confronti', 'order' => 2, 'seo' => ['Fatture con Excel o con un software? Feesbee a confronto', 'Excel non invia allo SdI, non riceve le fatture dei fornitori e non ti avvisa delle scadenze. Ecco cosa cambia con Feesbee.']],
    fb_block('hero-versus', [
        'eyebrow' => 'Alternativa a Excel',
        'title' => 'Tieni i conti su Excel? Ecco cosa *ti stai perdendo*.',
        'competitor' => 'Excel o Fogli Google',
        'competitor_text' => 'Flessibile e già pronto, ma la fattura elettronica va comunque generata e inviata altrove, e ogni formula è una cosa in più da controllare.',
        'feesbee_text' => 'Fattura, invio allo SdI, incassi, scadenze e tasse calcolati dagli stessi dati, senza ricopiare.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Tutte le funzionalità', '/funzionalita/'),
    ])
    . fb_block('comparison', [
        'title' => 'Fianco a fianco',
        'text' => 'Excel è un foglio di calcolo, non un software di fatturazione: il confronto è sul lavoro da fare, non sul programma.',
        'competitor' => 'Excel',
        'rows' => [
            ['feature' => 'Fattura elettronica in XML', 'feesbee' => '✓', 'other' => '—'],
            ['feature' => 'Invio allo SdI', 'feesbee' => '✓', 'other' => '—'],
            ['feature' => 'Fatture dei fornitori in automatico', 'feesbee' => '✓', 'other' => '—'],
            ['feature' => 'Scadenze e incassi nel calendario', 'feesbee' => '✓', 'other' => 'a mano'],
            ['feature' => 'Report su costi e ricavi', 'feesbee' => '✓', 'other' => 'con le formule'],
            ['feature' => 'Previsione imposte', 'feesbee' => '✓', 'other' => 'con le formule'],
            ['feature' => 'Libertà di personalizzare tutto', 'feesbee' => 'documenti e template', 'other' => '✓'],
        ],
    ])
    . fb_block('before-after', [
        'title' => 'Un mese di fatture',
        'before_label' => 'Con Excel',
        'before' => "Ricopi i dati del cliente\nGeneri l'XML con un altro strumento\nLo carichi sul portale\nAggiorni il foglio a mano\nControlli chi ha pagato riga per riga",
        'after_label' => 'Con Feesbee',
        'after' => "Scrivi la partita IVA\nCompili e invii allo SdI\nIl report si aggiorna da solo\nIl calendario ti dice chi è in ritardo",
    ])
    . fb_block('cta-two-paths', [
        'left_title' => 'Parti da zero',
        'left_text' => 'Ti registri e fai la prima fattura oggi.',
        'left_cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'right_title' => 'Hai già un foglio con i clienti',
        'right_text' => "Lo importi da solo dall'app: clienti e prodotti da CSV o Excel.",
        'right_cta' => fb_link('Come si importa', '/funzionalita/importazione-dati/'),
    ]));
