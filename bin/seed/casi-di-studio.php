<?php

/**
 * Casi di studio. Incluso da bin/seed-site.php.
 *
 * Sono segnaposto: nomi, numeri e citazioni tra [parentesi quadre], pagine noindex
 * finché non ci sono storie vere, raccontate con il consenso del cliente.
 */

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
