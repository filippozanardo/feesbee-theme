<?php

/**
 * Azienda, fiducia e pagine legali. Recensioni, sicurezza e testi legali sono segnaposto:
 * vanno compilati con dati reali (o dal consulente) prima di pubblicare.
 * Incluso da bin/seed-site.php.
 *
 * @var array<string, int> $faqTerms
 */

/* ------------------------------------------------------------------ fiducia */

fb_page(['title' => 'Sicurezza e dati', 'slug' => 'sicurezza', 'order' => 13, 'seo' => ['Sicurezza e protezione dei dati – Feesbee', 'Come Feesbee protegge le tue fatture e i dati dei tuoi clienti: server, backup, connessione cifrata e GDPR.']],
    fb_block('hero-minimal', [
        'title' => 'I tuoi dati fiscali, *al sicuro*.',
        'subtitle' => 'Trattiamo i documenti dei tuoi clienti con la stessa cura dei nostri. Qui trovi come, in concreto.',
        'breadcrumb' => true,
    ])
    . fb_block('security', [
        'eyebrow' => 'Sicurezza',
        'title' => 'Come proteggiamo *i tuoi dati*.',
        'text' => '[Ogni voce va compilata con dati verificati dal team tecnico prima di pubblicare.]',
        'items' => [
            ['title' => 'Server', 'text' => '[Dove sono ospitati i dati: provider e paese]'],
            ['title' => 'Backup', 'text' => '[Frequenza e durata dei backup]'],
            ['title' => 'Connessione cifrata', 'text' => "[HTTPS/TLS su tutto il sito e l'app: da confermare]"],
            ['title' => 'Verifica in due passaggi', 'text' => "Facoltativa per ogni utente, con app di autenticazione o codice via email, e codici di recupero."],
            ['title' => 'Ruoli e permessi', 'text' => "Ogni persona del team ha un ruolo: solo titolare e amministratori inviano allo SdI. Il commercialista vede in sola lettura."],
            ['title' => 'Accessi', 'text' => '[Chi del team può accedere ai dati e quando]'],
            ['title' => 'GDPR', 'text' => '[Ruolo di Bee Bee s.r.l., DPA disponibile su richiesta]'],
            ['title' => 'Pagamenti', 'text' => 'Abbonamento, ricariche e incassi online passano da Stripe: i dati della carta non li gestiamo noi.'],
        ],
    ])
    . fb_trust()
    . fb_block('values', [
        'title' => 'I tuoi documenti restano tuoi',
        'items' => [
            ['title' => 'Se non rinnovi', 'text' => 'Non puoi più usare i servizi, ma i documenti che hai caricato restano tuoi.'],
            ['title' => 'Esportazione', 'text' => "Dal profilo chiedi l'esportazione dei tuoi dati. [Formato e tempi: da confermare]"],
            ['title' => 'Chiusura', 'text' => "Il titolare può chiudere l'azienda: l'abbonamento si ferma e i dati restano per un periodo di attesa prima della rimozione. [Durate: da confermare con la privacy policy]"],
        ],
    ])
    . fb_block('cta-contact', [
        'title' => 'Domande sulla sicurezza?',
        'before' => 'Scrivi a',
        'email' => FB_MAIL,
        'after' => 'e ti risponde una persona del team.',
        'cta' => fb_link('Leggi la privacy policy', '/privacy-policy/'),
    ]));

fb_page(['title' => 'Integrazioni', 'slug' => 'integrazioni', 'order' => 14, 'seo' => ['Integrazioni: SdI, Camera di Commercio, Stripe – Feesbee', 'Feesbee è collegato ai servizi che servono per fatturare e incassare: Sistema di Interscambio, Camera di Commercio e Stripe. Sistema Tessera Sanitaria in arrivo.']],
    fb_block('hero-minimal', [
        'title' => 'Collegato ai servizi che *contano*.',
        'subtitle' => 'Le integrazioni che ti evitano di aprire altri siti: dallo SdI alla Camera di Commercio, fino agli incassi con Stripe.',
        'breadcrumb' => true,
    ])
    . fb_block('integrations', [
        'eyebrow' => 'Integrazioni',
        'title' => 'Cosa è già collegato',
        'items' => [
            ['title' => 'Sistema di Interscambio', 'text' => 'Invio e ricezione delle fatture elettroniche, tramite un intermediario accreditato.'],
            ['title' => 'Camera di Commercio', 'text' => 'Dati aziendali per le anagrafiche, visure, bilanci e affidabilità dei clienti.'],
            ['title' => 'Stripe', 'text' => 'Incasso online delle tue fatture, abbonamento e ricariche del wallet.'],
            ['title' => 'Sistema Tessera Sanitaria', 'text' => 'In arrivo: invio delle spese sanitarie.'],
        ],
    ])
    . fb_block('features-alternating', [
        'rows' => [
            ['eyebrow' => 'Camera di Commercio', 'title' => 'Scrivi la partita IVA, il resto arriva da solo.', 'text' => 'Ragione sociale, codice fiscale e sede arrivano dai dati camerali: crei un cliente in pochi secondi.', 'link' => fb_link('Scopri i clienti', '/funzionalita/clienti/')],
            ['eyebrow' => 'Stripe', 'title' => 'Il cliente paga, la fattura risulta incassata.', 'text' => 'Colleghi il tuo account Stripe: ogni fattura ha il suo «Paga ora», nel link e nel QR del PDF.', 'link' => fb_link("Scopri l'incasso online", '/funzionalita/incasso-online/')],
        ],
    ])
    . fb_block('cta-inline', [
        'title' => 'Ti serve un collegamento che non c\'è?',
        'text' => 'Dicci quale: molte funzioni nascono da una richiesta.',
        'cta' => fb_link('Scrivici', '/contatti/'),
    ]));

fb_page(['title' => 'Roadmap', 'slug' => 'roadmap', 'order' => 15, 'seo' => ['Roadmap di Feesbee: a cosa stiamo lavorando', 'Le funzioni già rilasciate, quelle in sviluppo e quelle in programma. Proponi la tua idea.']],
    fb_block('hero-minimal', [
        'title' => 'A cosa stiamo *lavorando*.',
        'subtitle' => 'Cosa è uscito, cosa è in sviluppo e cosa viene dopo. Le priorità cambiano con le richieste di chi usa Feesbee.',
        'breadcrumb' => true,
    ])
    . fb_block('roadmap', fb_roadmap_fields())
    . fb_block('cta-email', [
        'title' => 'Ti avvisiamo quando *esce*.',
        'text' => 'Una mail quando rilasciamo qualcosa di nuovo.',
        'placeholder' => 'nome@esempio.it',
        'button' => 'Avvisami',
        'success' => 'Fatto! Ti scriviamo alla prossima novità.',
    ]));

fb_page(['title' => 'Recensioni', 'slug' => 'opinioni', 'order' => 16, 'noindex' => true, 'seo' => ['Recensioni e opinioni su Feesbee', 'Cosa dice chi usa Feesbee per le fatture elettroniche.']],
    fb_block('hero-minimal', [
        'title' => 'Cosa dice chi usa *Feesbee*.',
        'subtitle' => '[Pagina da pubblicare solo con recensioni reali e verificabili. Finché ci sono segnaposto resta fuori dai menu e con noindex.]',
        'breadcrumb' => true,
    ])
    . fb_block('rating-badge', [
        'score' => '[4,8]',
        'count_text' => '[n] recensioni su [piattaforma]',
        'read_link' => fb_link('[Leggi tutte le recensioni]', '#'),
        'write_link' => fb_link('[Scrivi una recensione]', '#'),
    ])
    . fb_block('reviews', [
        'title' => 'Le parole di chi usa Feesbee',
        'items' => [
            ['text' => '[Testo della recensione reale]', 'name' => '[Nome]', 'role' => '[Professione, città]', 'stars' => 5],
            ['text' => '[Testo della recensione reale]', 'name' => '[Nome]', 'role' => '[Professione, città]', 'stars' => 5],
            ['text' => '[Testo della recensione reale]', 'name' => '[Nome]', 'role' => '[Professione, città]', 'stars' => 5],
        ],
    ])
    . fb_block('case-study', [
        'eyebrow' => 'Storie di clienti',
        'title' => '[Nome], [professione]: “[il risultato in una frase]”',
        'before' => '[Situazione prima]',
        'with' => '[Cosa usa di Feesbee]',
        'result' => '[Risultato misurato]',
    ])
    . fb_block('testimonial-single', [
        'quote' => '[Una frase vera di un cliente che racconta un risultato concreto.]',
        'name' => '[Nome Cognome]',
        'role' => '[Professione, città]',
    ])
    . fb_cta());

/* ------------------------------------------------------------------ demo */

fb_page(['title' => 'Richiedi una demo', 'slug' => 'richiedi-demo', 'order' => 18, 'seo' => ['Richiedi una demo di Feesbee', 'Una videochiamata con una persona del team: ti mostriamo Feesbee sul tuo caso, senza impegno.']],
    fb_block('hero-minimal', [
        'title' => 'Vedi Feesbee *sul tuo caso*.',
        'subtitle' => 'Preferisci provare da solo? La prova gratuita dura 30 giorni, senza carta.',
        'breadcrumb' => true,
    ])
    . fb_block('form-demo', fb_demo_form())
    . fb_block('steps', [
        'eyebrow' => 'Dopo la richiesta',
        'title' => 'Cosa succede *dopo*.',
        'steps' => [
            ['title' => 'Ti scriviamo', 'text' => 'Per fissare giorno e ora. [Entro quanto: da definire]'],
            ['title' => 'Ci colleghiamo', 'text' => 'Ti mostriamo Feesbee partendo dal tuo lavoro.'],
            ['title' => 'Decidi tu', 'text' => 'Se vuoi provarlo, attivi i 30 giorni gratis.'],
        ],
    ])
    . fb_block('faq', ['title' => 'Domande prima di iniziare', 'category' => $faqTerms['generali'], 'limit' => 5]));

fb_page(['title' => 'Grazie', 'slug' => 'grazie', 'order' => 19, 'noindex' => true],
    fb_block('thank-you', [
        'title' => 'Grazie, *ci siamo*.',
        'text' => 'Abbiamo ricevuto la tua richiesta e ti rispondiamo entro [X] giorni lavorativi. Nel frattempo:',
        'items' => [
            ['title' => 'Leggi le guide', 'text' => 'Fatturazione elettronica spiegata semplice', 'link' => fb_link('Guide', '/guide/')],
            ['title' => 'Domande frequenti', 'text' => 'Le risposte più rapide', 'link' => fb_link('Domande frequenti', '/faq/')],
            ['title' => 'Prova Feesbee', 'text' => '30 giorni gratis', 'link' => fb_link('Prova gratis', FB_REGISTER)],
        ],
    ]));

/* ------------------------------------------------------------------ legali */

/** @param list<string> $sections */
function fb_legal(array $sections): string
{
    $html = '<p><strong>[Testo fornito dal consulente. Questa pagina contiene solo la struttura: non pubblicare senza il testo definitivo.]</strong></p>';
    foreach ($sections as $i => $title) {
        $html .= '<h2>' . ($i + 1) . '. ' . esc_html($title) . '</h2><p>[Testo fornito dal consulente]</p>';
    }

    return fb_block('prose-legal', ['content' => $html]);
}

$legalHero = static fn (string $title): string => fb_block('hero-minimal', ['title' => $title, 'subtitle' => 'Feesbee è un prodotto di Bee Bee s.r.l. · P. IVA 11800570969', 'breadcrumb' => true]);

$privacyId = fb_page(['title' => 'Privacy policy', 'slug' => 'privacy-policy', 'order' => 30, 'seo' => ['Privacy policy – Feesbee', 'Come Bee Bee s.r.l. tratta i dati personali di chi visita il sito e usa Feesbee.']],
    $legalHero('Privacy policy') . fb_legal([
        'Titolare del trattamento',
        'Quali dati raccogliamo',
        'Perché li trattiamo e su quale base giuridica',
        'Dati delle fatture e dei clienti degli utenti',
        'Per quanto tempo li conserviamo',
        'A chi li comunichiamo (fornitori e responsabili del trattamento)',
        'Trasferimenti fuori dallo Spazio economico europeo',
        'I tuoi diritti',
        'Moduli del sito e protezione anti-spam (Cloudflare Turnstile)',
        'Contatti e aggiornamenti di questa informativa',
    ]));
update_option('wp_page_for_privacy_policy', $privacyId);

fb_page(['title' => 'Cookie policy', 'slug' => 'cookie-policy', 'order' => 31, 'seo' => ['Cookie policy – Feesbee', 'Quali cookie usa il sito di Feesbee e come gestire le tue preferenze.']],
    $legalHero('Cookie policy') . fb_legal([
        'Cosa sono i cookie',
        'Cookie tecnici',
        'Cookie di terze parti',
        'Come gestire le preferenze',
        'Aggiornamenti',
    ]));

fb_page(['title' => 'Termini e condizioni', 'slug' => 'termini-e-condizioni', 'order' => 32, 'seo' => ['Termini e condizioni del servizio – Feesbee', 'Le condizioni di uso del servizio Feesbee.']],
    $legalHero('Termini e condizioni') . fb_legal([
        'Oggetto del servizio',
        'Registrazione e account',
        'Prova gratuita',
        'Piani, prezzi e pagamenti',
        'Wallet e servizi a consumo',
        'Obblighi dell\'utente',
        'Disponibilità del servizio',
        'Responsabilità',
        'Durata, rinnovo e recesso',
        'Dati dopo la cessazione',
        'Legge applicabile e foro competente',
    ]));
