<?php

/**
 * Programma partner per gli studi commercialisti e casi di studio.
 * Incluso da bin/seed-site.php.
 *
 * /partner-commercialisti/ è diverso da /programma-early-adopter/: l'Early Adopter è per chi vuole
 * costruire con noi l'area studio, il programma partner è per chi porta i propri clienti su Feesbee.
 * Le due pagine si linkano a vicenda.
 *
 * I casi di studio sono segnaposto: nomi, numeri e citazioni tra [parentesi quadre], pagine noindex
 * finché non ci sono storie vere, raccontate con il consenso del cliente.
 */

$fbPartnerFaqs = fb_faqs(['partner' => 'Programma partner'], [
    'partner' => [
        ['Quanto costa entrare nel programma partner?', '[Da confermare: la partecipazione è gratuita.]'],
        ['Come funzionano le commissioni?', '[Condizioni e commissioni: da definire.]'],
        ['I miei clienti devono cambiare software da soli?', 'No: la migrazione di clienti, fatture e catalogo la facciamo noi, per ogni cliente che passa a Feesbee.'],
        ['Che differenza c\'è con il programma Early Adopter?', 'Il programma Early Adopter è per gli studi che vogliono provare per primi l\'area studio e aiutarci a costruirla. Il programma partner è per gli studi che consigliano Feesbee ai propri clienti. Si può partecipare a entrambi.'],
        ['Posso vedere le fatture dei miei clienti in Feesbee?', 'Lo strumento per gli studi è in sviluppo con il programma Early Adopter. Oggi il cliente può scaricare fatture attive e passive e il PDF ministeriale e mandartele.'],
    ],
]);

/* ------------------------------------------------------------------ partner */

fb_page(['title' => 'Programma partner per commercialisti', 'slug' => 'partner-commercialisti', 'order' => 21, 'seo' => ['Programma partner per studi commercialisti – Feesbee', 'Consiglia Feesbee ai clienti del tuo studio: fatture in ordine, previsione imposte e migrazione dei dati fatta da noi. Scopri il programma e candidati.']],
    fb_block('hero-split', [
        'eyebrow' => 'Per gli studi commercialisti',
        'title' => 'Clienti con le fatture *in ordine*, senza rincorrerli.',
        'text' => 'Il programma partner è per gli studi che consigliano Feesbee ai propri clienti: forfettari, professionisti e piccole imprese. Il passaggio dei dati lo facciamo noi.',
        'primary' => fb_link('Diventa partner', '#candidatura-partner'),
        'secondary' => fb_link('Programma Early Adopter', '/programma-early-adopter/'),
        'note' => '[Condizioni e commissioni: da definire]',
    ])
    . fb_block('features-grid', [
        'eyebrow' => 'Per lo studio',
        'title' => 'Cosa ci guadagna *lo studio*.',
        'columns' => '3',
        'cards' => [
            ['icon' => 'inbox', 'title' => 'Fatture in un posto solo', 'text' => 'Attive e passive arrivano in Feesbee: il cliente scarica tutto, anche il PDF ministeriale, senza cercare tra le email.'],
            ['icon' => 'send', 'title' => 'Meno fatture scartate', 'text' => 'Anagrafiche compilate dalla partita IVA e invio allo SdI con lo stato sempre visibile.'],
            ['icon' => 'percent', 'title' => 'Clienti che sanno quante tasse avranno', 'text' => 'La previsione imposte si aggiorna con ogni fattura: meno sorprese a giugno, meno telefonate allo studio.'],
            ['icon' => 'truck', 'title' => 'Migrazione fatta da noi', 'text' => 'Ogni cliente che passa a Feesbee ci manda i dati: clienti, fatture e catalogo li importiamo noi.'],
            ['icon' => 'chat', 'title' => 'Un referente per lo studio', 'text' => '[Referente dedicato e canale diretto: da definire]'],
            ['icon' => 'wallet', 'title' => 'Condizioni per lo studio', 'text' => '[Commissioni o sconti per i clienti dello studio: da definire]'],
        ],
    ])
    . fb_block('steps', [
        'eyebrow' => 'Come funziona',
        'title' => 'Tre passi, *nessun vincolo*.',
        'steps' => [
            ['title' => 'Ti candidi', 'text' => 'Compili il modulo qui sotto con i dati dello studio. Ti scriviamo per conoscerci. [Entro quanto: da definire]'],
            ['title' => 'Presenti Feesbee ai clienti', 'text' => 'Con [il tuo link o codice partner e i materiali pronti: da definire]. Ogni cliente prova gratis per 30 giorni.'],
            ['title' => 'Noi pensiamo al resto', 'text' => 'Migrazione dei dati e assistenza in italiano ai tuoi clienti. [Riepilogo periodico per lo studio: da definire]'],
        ],
    ])
    . fb_block('features-checklist-dark', [
        'left_title' => 'Cosa offriamo',
        'left' => "Migrazione dei dati per ogni cliente\nAssistenza in italiano, da persone\n[Condizioni economiche per lo studio: da definire]\n[Materiali per presentare Feesbee: da definire]",
        'right_title' => 'Cosa ti chiediamo',
        'right' => "Consigliare Feesbee ai clienti a cui serve davvero\nDirci cosa manca per lavorare meglio con lo studio\n[Altri requisiti: da definire]",
    ])
    . fb_block('content-split', [
        'title' => 'Vuoi costruire con noi l\'area studio?',
        'text' => 'Se oltre a consigliare Feesbee vuoi provare per primo gli strumenti per gli studi, entra anche nel programma Early Adopter.',
        'link' => fb_link('Scopri il programma Early Adopter', '/programma-early-adopter/'),
        'link_style' => 'button',
        'background' => 'sand',
    ])
    . fb_block('form-contact', [
        'anchor' => 'candidatura-partner',
        'title' => 'Diventa partner di Feesbee.',
        'text' => 'Scrivici il nome dello studio, quanti clienti seguite e che tipo di attività (forfettari, professionisti, imprese). Ti rispondiamo noi.',
        'form_name' => 'partner',
        'show_topics' => false,
        'show_phone' => true,
        'button' => 'Invia la candidatura',
        'success' => 'Grazie! Ti scriviamo per i prossimi passi.',
    ])
    . fb_block('faq', ['title' => 'Domande sul programma partner', 'category' => $fbPartnerFaqs['partner'], 'limit' => 10]));

/* ------------------------------------------------------------------ casi di studio (segnaposto, noindex) */

$fbCases = [
    'professionista-forfettario' => [
        'title' => 'Caso di studio: professionista in regime forfettario',
        'segment' => 'Professionista in regime forfettario',
        'audience' => '/per-chi-e/professionisti-e-forfettari/',
    ],
    'piccola-impresa' => [
        'title' => 'Caso di studio: piccola impresa',
        'segment' => 'Piccola impresa',
        'audience' => '/per-chi-e/pmi-e-startup/',
    ],
    'operatore-sanitario' => [
        'title' => 'Caso di studio: operatore sanitario',
        'segment' => 'Operatore sanitario',
        'audience' => '/per-chi-e/operatori-sanitari/',
    ],
];

fb_page(['title' => 'Casi di studio', 'slug' => 'casi-di-studio', 'order' => 22, 'noindex' => true, 'seo' => ['Casi di studio: chi usa Feesbee – Feesbee', 'Le storie di professionisti, piccole imprese e operatori sanitari che fanno le fatture con Feesbee: com\'era prima e cosa è cambiato.']],
    fb_block('hero-minimal', [
        'title' => 'Chi usa Feesbee, *raccontato da loro*.',
        'subtitle' => '[Storie vere, pubblicate con il consenso dei clienti: in arrivo.]',
        'breadcrumb' => true,
    ])
    . fb_block('use-cases', [
        'eyebrow' => 'Casi di studio',
        'title' => 'Storie di clienti',
        'cards' => array_values(array_map(
            static fn (string $slug, array $case): array => [
                'title' => $case['segment'],
                'text' => '[Nome], [professione]: [il risultato in una frase].',
                'link' => fb_link('Leggi la storia', '/casi-di-studio/' . $slug . '/'),
            ],
            array_keys($fbCases),
            $fbCases,
        )),
    ])
    . fb_cta());

$fbCaseOrder = 0;
foreach ($fbCases as $slug => $case) {
    fb_page(['title' => $case['title'], 'slug' => $slug, 'parent' => 'casi-di-studio', 'order' => ++$fbCaseOrder, 'noindex' => true, 'seo' => [$case['title'] . ' – Feesbee', '[Nome], [professione]: com\'erano le fatture prima di Feesbee e cosa è cambiato. [Descrizione da scrivere con la storia vera.]']],
        fb_block('hero-minimal', [
            'title' => '[Nome], [professione]: *[il risultato in una frase]*.',
            'subtitle' => $case['segment'] . ' · [Città] · [Cliente dal mese anno]',
            'breadcrumb' => true,
        ])
        . fb_block('case-study', [
            'eyebrow' => $case['segment'],
            'title' => '[Nome], [professione]: “[il risultato in una frase]”',
            'before' => '[Com\'era prima: strumento usato, problema]',
            'with' => '[Funzioni di Feesbee usate]',
            'result' => '[−0 ore al mese]',
            'link' => fb_link('Feesbee per chi fa questo lavoro', $case['audience']),
        ])
        . fb_block('stats', [
            'items' => [
                ['label' => 'Fatture al mese', 'value' => '[00]'],
                ['label' => 'Tempo risparmiato', 'value' => '[0 ore]'],
                ['label' => 'Fatture scartate', 'value' => '[0]'],
                ['label' => 'Con Feesbee da', 'value' => '[0 mesi]'],
            ],
            'last_dark' => true,
        ])
        . fb_block('steps', [
            'eyebrow' => 'Com\'è andata',
            'title' => 'Dal [vecchio strumento] a Feesbee.',
            'steps' => [
                ['title' => '[Il problema]', 'text' => '[Cosa non funzionava prima, con le sue parole.]'],
                ['title' => '[Il passaggio]', 'text' => '[Come è avvenuta la migrazione e quanto è durata.]'],
                ['title' => '[Il risultato]', 'text' => '[Cosa è cambiato, con un numero vero.]'],
            ],
        ])
        . fb_block('testimonial-single', [
            'quote' => '[Una frase vera del cliente che racconta un risultato concreto.]',
            'name' => '[Nome Cognome]',
            'role' => '[Professione, città]',
        ])
        . fb_cta());
}
