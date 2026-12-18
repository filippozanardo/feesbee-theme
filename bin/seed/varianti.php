<?php

/**
 * Varianti delle pagine principali, per confrontare impaginazioni diverse con gli stessi copy.
 * Pubblicate ma fuori dai menu e con noindex; elencate nella pagina /varianti/.
 * Incluso da bin/seed-site.php.
 *
 * @var array<string, int> $faqTerms
 */

$variants = [];
$variant = static function (array $page, string $content, string $what) use (&$variants): void {
    $page += ['parent' => 'varianti', 'noindex' => true];
    fb_page($page, $content);
    $variants[] = [$page['title'], '/varianti/' . $page['slug'] . '/', $what];
};

// Il genitore va creato prima dei figli; il contenuto (elenco) si aggiorna in fondo.
fb_page(['title' => 'Varianti', 'slug' => 'varianti', 'order' => 90, 'noindex' => true], fb_block('hero-minimal', ['title' => 'Varianti']));

/* ------------------------------------------------------------------ home */

$variant(['title' => 'Home · video e percorso', 'slug' => 'home-video', 'order' => 1],
    fb_block('hero-video', [
        'badge' => 'Per forfettari, professionisti e PMI',
        'title' => 'Fatture elettroniche giuste al *primo invio*.',
        'text' => "Crei la fattura, Feesbee calcola IVA e totali e la invia allo SdI. Poi ti dice com'è andata.",
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'demo_label' => 'Guarda la demo',
        'points' => "30 giorni gratis\nNessuna installazione\nImportiamo noi i tuoi dati",
        'fallback' => '[Video demo da caricare: nel frattempo resta questo riquadro]',
    ])
    . fb_trust()
    . fb_block('how-it-works-path', [
        'title' => 'Ogni fattura fa lo stesso viaggio. *Lo segui da qui.*',
        'steps' => [
            ['label' => '01 · cliente', 'title' => 'Scrivi la partita IVA', 'text' => "L'anagrafica arriva dalla Camera di Commercio."],
            ['label' => '02 · righe', 'title' => 'Prodotti dal catalogo', 'text' => 'Imponibile, IVA e totale calcolati mentre compili.'],
            ['label' => '03 · sdi', 'title' => 'Parte in un clic', 'text' => 'Segui lo stato della fattura dalla dashboard.'],
            ['label' => '04 · incasso', 'title' => 'Il calendario ti avvisa', 'text' => 'Vedi cosa scade e cosa è già in ritardo.'],
        ],
    ])
    . fb_block('features-tabs', [
        'title' => 'Una piattaforma, *quattro lavori*.',
        'tabs' => [
            ['tab' => 'Fatture', 'title' => 'Crei, controlli, invii.', 'text' => 'Fatture attive allo SdI e fatture dei fornitori che arrivano da sole. Le bozze restano salvate finché non sei pronto.'],
            ['tab' => 'Documenti', 'title' => 'Prima della fattura.', 'text' => 'Preventivi, proforma, DDT e ordini con gli stessi dati di clienti e prodotti.'],
            ['tab' => 'Numeri', 'title' => 'Come sta andando.', 'text' => 'Dashboard, costi e ricavi, report clienti e fornitori: tutto calcolato dalle tue fatture.'],
            ['tab' => 'Tasse', 'title' => "Prima dell'F24.", 'text' => 'Stima di reddito, imposte e contributi per forfettario, ordinario e società di capitali.'],
        ],
    ])
    . fb_block('use-cases', [
        'eyebrow' => 'Per chi è',
        'title' => 'Fatto per chi fattura, non per chi fa il *contabile*.',
        'cards' => [
            ['title' => 'Professionisti e forfettari', 'text' => 'Fatture, incassi e stima delle tasse del forfettario.', 'link' => fb_link('Scopri', '/per-chi-e/professionisti-e-forfettari/')],
            ['title' => 'PMI e startup', 'text' => 'Tutto il ciclo commerciale, dal preventivo al margine.', 'link' => fb_link('Scopri', '/per-chi-e/pmi-e-startup/')],
            ['title' => 'Operatori sanitari', 'text' => 'Fatture ai pazienti e Sistema Tessera Sanitaria.', 'link' => fb_link('Scopri', '/per-chi-e/operatori-sanitari/')],
        ],
    ])
    . fb_block('pricing-rows', ['title' => 'Tre piani. Cambia solo *quante fatture* fai.', 'button' => 'Prova gratis', 'note' => 'Prezzi al mese, IVA esclusa. 30 giorni gratis, senza vincoli.'])
    . fb_block('faq', ['title' => 'Domande prima di iniziare', 'category' => $faqTerms['generali'], 'limit' => 6])
    . fb_block('cta-centered', [
        'title' => 'La tua prossima fattura, *fatta bene*.',
        'text' => 'Prova Feesbee gratis per 30 giorni, con tutte le funzioni attive.',
        'cta' => fb_link('Inizia la prova gratuita', FB_REGISTER),
    ]),
    'Hero con video, percorso della fattura, tab, piani in righe, FAQ.');

$variant(['title' => 'Home · scura e distintiva', 'slug' => 'home-scura', 'order' => 2],
    fb_block('hero-dark', [
        'badge' => 'Fatturazione elettronica per partite IVA',
        'title' => 'Meno burocrazia. *Più tempo* per il tuo lavoro.',
        'text' => 'Fatture allo SdI, fornitori, documenti e previsione delle tasse in un unico pannello. Da 4,99 € al mese + IVA.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ])
    . fb_block('manifesto', [
        'text' => 'La fattura elettronica non dovrebbe essere un lavoro. Dovrebbe partire, arrivare e *farsi dimenticare*. Feesbee esiste per questo: per toglierti il pensiero e *ridarti il tempo* per fare il tuo mestiere.',
    ])
    . fb_block('problem-solution', [
        'title' => 'Prima e dopo Feesbee',
        'rows' => [
            ['problem' => "Ricopi i dati del cliente dalla visura, e una cifra sbagliata ti costa uno scarto.", 'solution' => "Scrivi la partita IVA: l'anagrafica arriva dalla Camera di Commercio."],
            ['problem' => 'Le fatture dei fornitori sono sparse tra PEC, email e cartelle.', 'solution' => 'Arrivano in Feesbee da sole, leggibili e con il PDF ministeriale.'],
            ['problem' => 'Scopri quante tasse devi pagare quando arriva l\'F24.', 'solution' => 'La previsione imposte te lo dice durante l\'anno, dai tuoi dati.'],
        ],
    ])
    . fb_block('features-checklist-dark', [
        'left_title' => 'Cosa fa Feesbee',
        'left' => "Fatture attive e passive allo SdI\nPreventivi, proforma, DDT e ordini\nClienti dalla partita IVA\nReport su costi, ricavi, clienti e fornitori\nPrevisione imposte per il tuo regime\nInvio al Sistema Tessera Sanitaria",
        'right_title' => 'Cosa non ti chiede',
        'right' => "Nessuna installazione\nNessuna firma digitale\nNessun vincolo dopo la prova\nNessun trasloco dei dati: lo facciamo noi",
    ])
    . fb_block('pricing-receipt', [
        'title' => 'Il conto, *tutto qui*.',
        'text' => 'Tre piani: cambia solo quante fatture fai. 30 giorni gratis, nessun vincolo, e se non rinnovi i tuoi documenti restano tuoi.',
        'cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'header' => 'FEESBEE · LISTINO',
        'subheader' => 'al mese, IVA esclusa',
        'extras' => [
            ['label' => 'Prova gratuita', 'value' => '30 gg'],
            ['label' => 'Firma digitale', 'value' => 'non serve'],
            ['label' => 'Migrazione dati', 'value' => 'la facciamo noi'],
        ],
        'footer' => 'grazie e buon lavoro',
    ])
    . fb_block('cta-stamp', [
        'stamp' => 'Pronta da inviare',
        'text' => 'La tua prossima fattura. Prova Feesbee 30 giorni, con tutte le funzioni.',
        'cta' => fb_link('Inizia ora', FB_REGISTER),
    ])
    . fb_block('cta-newsletter-dark', [
        'title' => 'Fisco e fatture, *spiegati semplice*.',
        'text' => 'Una mail quando pubblichiamo una guida nuova o cambia una regola che ti riguarda. [Frequenza da definire]',
        'placeholder' => 'nome@esempio.it',
        'button' => 'Iscriviti',
        'success' => 'Fatto! Ti scriviamo alla prossima guida.',
    ]),
    'Hero scuro, manifesto, prima/dopo, checklist scura, listino a scontrino, timbro, newsletter.');

/* ------------------------------------------------------------------ prezzi */

$variant(['title' => 'Prezzi · scontrino e stima', 'slug' => 'prezzi-scontrino', 'order' => 3],
    fb_block('hero-pricing', [
        'eyebrow' => 'Prezzi',
        'title' => 'Un prezzo *onesto* per ogni attività.',
        'text' => 'Tutti i piani includono invio allo SdI e fatture passive. Provi 30 giorni gratis, poi scegli.',
        'points' => "Nessun vincolo\nTutte le funzioni in ogni piano\nDocumenti tuoi anche se non rinnovi",
    ])
    . fb_block('pricing-receipt', [
        'title' => 'Il conto, *tutto qui*.',
        'text' => 'Cambia solo quante fatture fai. Il resto è uguale per tutti.',
        'cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'header' => 'FEESBEE · LISTINO',
        'subheader' => 'al mese, IVA esclusa',
        'extras' => [
            ['label' => 'Prova gratuita', 'value' => '30 gg'],
            ['label' => 'Visure e bilanci', 'value' => 'a consumo'],
            ['label' => 'Migrazione dati', 'value' => 'la facciamo noi'],
        ],
        'footer' => 'grazie e buon lavoro',
    ])
    . fb_block('pricing-estimator', [
        'title' => 'Quale piano fa per te?',
        'label' => "Quante fatture emetti all'anno? [Limite annuale o mensile: da confermare]",
        'start' => 100,
        'over_text' => 'Oltre %s fatture?',
        'over_link' => fb_link('Scrivici', '/contatti/'),
    ])
    . fb_guarantee()
    . fb_block('faq', ['title' => 'Prima di iniziare', 'category' => $faqTerms['prezzi'], 'limit' => 10])
    . fb_block('cta-stamp', [
        'stamp' => 'Prova gratuita',
        'text' => '30 giorni con tutte le funzioni. Scegli il piano dopo.',
        'cta' => fb_link('Inizia ora', FB_REGISTER),
    ]),
    'Hero prezzi, listino a scontrino, stima del piano, garanzia, FAQ, timbro.');

$variant(['title' => 'Prezzi · tabella e confronto', 'slug' => 'prezzi-tabella', 'order' => 4],
    fb_block('hero-minimal', [
        'title' => 'Tre piani. Cambia solo *quante fatture* fai.',
        'subtitle' => 'Basic da 4,99 €, Premium da 12,99 €, Advanced da 21,99 € al mese + IVA. Tutti con 30 giorni gratis e senza vincoli.',
        'breadcrumb' => false,
    ])
    . fb_block('pricing-table', [
        'title' => 'Confronta i piani',
        'rows' => fb_plan_rows(),
        'note' => 'Prezzi IVA esclusa. Annuale: risparmi fino al 15%.',
    ])
    . fb_block('comparison-cards', [
        'title' => 'Mensile o annuale?',
        'left_title' => 'Mensile',
        'left_items' => "Paghi mese per mese\nCambi piano quando vuoi [da confermare]\nAdatto se stai iniziando",
        'right_title' => 'Annuale',
        'right_items' => "Risparmi fino al 15%\nUn solo pagamento l'anno\nAdatto se fatturi con regolarità",
    ])
    . fb_block('pricing-addons', [
        'title' => 'Servizi a consumo',
        'text' => 'Li paghi solo quando ti servono, con il credito del wallet (ricarica tramite Stripe).',
        'items' => [
            ['title' => 'Visura camerale', 'text' => 'Ordinaria, in PDF', 'price' => '[x,xx €]'],
            ['title' => 'Visura camerale storica', 'text' => 'Con le variazioni nel tempo', 'price' => '[x,xx €]'],
            ['title' => 'Bilancio aziendale', 'text' => 'Ultimo bilancio depositato', 'price' => '[x,xx €]'],
            ['title' => 'Migrazione dati', 'text' => 'Fatta a mano dal nostro team', 'price' => '[Gratis / x €]'],
        ],
    ])
    . fb_block('pricing-studio', [
        'title' => 'Gestisci molti clienti o molte fatture?',
        'text' => "Per volumi alti stiamo preparando un piano su misura. [Condizioni da definire] Sei un commercialista? L'area Studio per seguire i tuoi clienti è gratuita.",
        'primary' => fb_link('Scrivici', '/contatti/'),
        'secondary' => fb_link('Area Studio per commercialisti', '/per-chi-e/commercialisti/'),
    ])
    . fb_block('faq', ['title' => 'Prima di iniziare', 'category' => $faqTerms['prezzi'], 'limit' => 10])
    . fb_block('cta-two-paths', [
        'left_title' => 'Parti da zero',
        'left_text' => 'Ti registri e fai la prima fattura oggi.',
        'left_cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'right_title' => 'Arrivi da un altro gestionale',
        'right_text' => 'Importiamo noi clienti, fatture e catalogo.',
        'right_cta' => fb_link('Richiedi la migrazione', '/migrazione-dati/'),
    ]),
    'Tabella dei piani, mensile/annuale, servizi a consumo, piano studi, FAQ, due strade.');

/* ------------------------------------------------------------------ funzionalità */

$variant(['title' => 'Funzionalità · tab e bento', 'slug' => 'funzionalita-tab', 'order' => 5],
    fb_block('hero-split', [
        'eyebrow' => 'Funzionalità',
        'title' => 'Tutto quello che serve per fatturare, *e niente di più*.',
        'text' => 'Ogni funzione nasce da una domanda vera: quanto ho fatturato, chi mi deve pagare, quante tasse avrò.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ])
    . fb_block('features-bento', [
        'title' => 'Un pannello, tutta la tua attività.',
        'big_title' => 'Fatturazione elettronica',
        'big_text' => 'Fatture attive e passive, preventivi, proforma, DDT e ordini, tutti nello stesso posto e collegati allo SdI.',
        'cards' => [
            ['title' => 'Previsione imposte', 'text' => 'Forfettario, ordinario e società di capitali.'],
            ['title' => 'Tessera Sanitaria', 'text' => 'Invii in tempo reale o giornalieri.'],
            ['title' => 'Visure e bilanci', 'text' => 'A consumo, con il wallet.'],
            ['title' => 'Report', 'text' => 'Costi, ricavi, clienti e fornitori.'],
        ],
    ])
    . fb_block('features-tabs-vertical', [
        'title' => 'Dalla bozza all\'incasso',
        'tabs' => [
            ['title' => 'Clienti dalla partita IVA', 'text' => 'Dati dalla Camera di Commercio, niente da ricopiare.'],
            ['title' => 'Fattura in pochi passaggi', 'text' => 'Prodotti dal catalogo, IVA e totali calcolati.'],
            ['title' => 'Invio allo SdI', 'text' => 'Un clic, e segui lo stato dalla dashboard.'],
            ['title' => 'Scadenze nel calendario', 'text' => 'Vedi cosa sta per entrare e cosa è in ritardo.'],
        ],
    ])
    . fb_block('features-sticky', [
        'eyebrow' => 'Capire i numeri',
        'title' => 'Quanto hai guadagnato *davvero*.',
        'text' => 'Le fatture che fai e quelle che ricevi diventano report che leggi in un minuto.',
        'cta' => fb_link('Scopri i report', '/funzionalita/costi-e-ricavi/'),
        'items' => [
            ['title' => 'Costi e ricavi', 'text' => 'Fatturato, costi, margine e saldo di cassa.'],
            ['title' => 'Report clienti', 'text' => 'Chi ti fa guadagnare e chi paga in ritardo.'],
            ['title' => 'Report fornitori', 'text' => 'Dove vanno le spese, fornitore per fornitore.'],
            ['title' => 'Previsione imposte', 'text' => 'Reddito, imposte e contributi stimati dai tuoi dati.'],
        ],
    ])
    . fb_block('related-features', [
        'title' => 'Da vedere anche',
        'cards' => [
            ['title' => 'Sistema Tessera Sanitaria', 'text' => 'Per gli operatori sanitari.', 'link' => fb_link('Scopri', '/funzionalita/sistema-tessera-sanitaria/')],
            ['title' => 'Personalizzazione', 'text' => 'Logo e colori sui documenti.', 'link' => fb_link('Scopri', '/funzionalita/personalizzazione/')],
            ['title' => 'Migrazione dati', 'text' => 'Il trasloco lo facciamo noi.', 'link' => fb_link('Scopri', '/migrazione-dati/')],
        ],
    ])
    . fb_cta(),
    'Hero split, bento, tab verticali, sezione sticky, funzioni correlate.');

/* ------------------------------------------------------------------ contatti */

$variant(['title' => 'Contatti · schede e demo', 'slug' => 'contatti-demo', 'order' => 6],
    fb_block('hero-minimal', [
        'title' => 'Scrivici, ti risponde *una persona*.',
        'subtitle' => 'Scegli il canale giusto: ti rispondiamo entro [X] giorni lavorativi.',
        'breadcrumb' => false,
    ])
    . fb_block('contact-cards', [
        'items' => [
            ['title' => 'Informazioni', 'text' => 'Prima di iniziare, per capire se Feesbee fa per te.', 'link' => fb_link(FB_MAIL, 'mailto:' . FB_MAIL)],
            ['title' => 'Supporto', 'text' => 'Se usi già Feesbee e ti serve aiuto.', 'link' => fb_link('Apri una richiesta', '/supporto/')],
            ['title' => 'Migrazione', 'text' => 'Arrivi da un altro software.', 'link' => fb_link('Richiedi la migrazione', '/migrazione-dati/')],
        ],
    ])
    . fb_block('form-demo', fb_demo_form())
    . fb_block('cta-contact', [
        'title' => 'Preferisci la mail?',
        'before' => 'Scrivi a',
        'email' => FB_MAIL,
        'after' => 'e ti rispondiamo noi.',
        'cta' => fb_link('Vai al supporto', '/supporto/'),
    ]),
    'Schede contatto, modulo demo, contatto via email.');

/* ------------------------------------------------------------------ elenco */

fb_page(['title' => 'Varianti', 'slug' => 'varianti', 'order' => 90, 'noindex' => true],
    fb_block('hero-minimal', [
        'title' => 'Varianti di pagina',
        'subtitle' => 'Impaginazioni alternative delle pagine principali, con gli stessi testi. Non sono nei menu e non sono indicizzate: servono per scegliere.',
        'breadcrumb' => false,
    ])
    . fb_block('related-features', [
        'title' => 'Le varianti',
        'cards' => array_map(static fn (array $v): array => ['title' => $v[0], 'text' => $v[2], 'link' => fb_link('Apri la variante', $v[1])], $variants),
    ]));
