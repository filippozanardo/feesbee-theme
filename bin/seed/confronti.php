<?php

/**
 * Confronti con i concorrenti: Fatture in Cloud e Aruba Fatturazione Elettronica.
 * Incluso da bin/seed-site.php, dopo bin/seed/landing.php (che crea /confronti/).
 *
 * Regola: solo fatti letti sulle pagine ufficiali, con la data di verifica (FB_COMPARE_DATE).
 * Quello che non è stato confermato resta tra [parentesi quadre]. Niente loghi dei concorrenti,
 * niente toni polemici: diciamo anche dove l'alternativa è migliore.
 *
 * Fonti lette il 17/12/2026:
 * - Fatture in Cloud: https://www.fattureincloud.it/costo/ (piani, limiti documenti, FAQ della prova).
 * - Aruba: https://www.pec.it/acquista-fatturazione-elettronica.aspx, /modulo-documenti.aspx,
 *   /fatturazione-elettronica-regime-forfettario.aspx, /faq-fatturazione-elettronica-domande-frequenti.aspx.
 *   Sistema Tessera Sanitaria: non trovato in quelle pagine, quindi "da verificare".
 * Fonti lette il 18/12/2026:
 * - Aruba: https://www.pec.it/caratteristiche-fatturazione-elettronica.aspx (download singolo o massivo .pdf/.xml,
 *   anagrafiche estratte con report Excel), https://www.pec.it/modulo-incassi-e-pagamenti.aspx (9,90 € + IVA/anno
 *   per utente alla prima attivazione, 19,90 € al rinnovo), https://www.pec.it/fatturazione-elettronica-regime-forfettario.aspx
 *   ("calcolatore automatico delle imposte"; i contributi non sono citati).
 * - Fatture in Cloud: formati di esportazione non trovati su fattureincloud.it né sul centro assistenza, quindi "da verificare".
 */

const FB_COMPARE_DATE = '17/12/2026';

/** Prezzo in euro all'italiana: 4.99 → "4,99". */
function fb_euro(float $value): string
{
    return number_format($value, 2, ',', '.');
}

$fbPlans = array_values((array) get_field('plans', 'option'));
$fbFirstPlan = $fbPlans[0] ?? ['name' => 'Basic', 'price_month' => 0, 'price_year' => 0];
$fbFrom = 'da ' . fb_euro((float) $fbFirstPlan['price_month']) . ' € / mese + IVA';
$fbInvoices = implode(' · ', array_map(
    static fn (array $plan): string => $plan['name'] . ': ' . $plan['invoices'],
    $fbPlans,
));

$fbConfrontiFaqs = fb_faqs(
    ['confronto-fatture-in-cloud' => 'Confronto Fatture in Cloud', 'confronto-aruba' => 'Confronto Aruba'],
    [
        'confronto-fatture-in-cloud' => [
            ['Feesbee costa meno di Fatture in Cloud?', 'Dipende dal piano. Fatture in Cloud parte da 4 € al mese + IVA il primo anno con il piano Forfettari, riservato al regime forfettario (poi 8 €); gli altri piani vanno da 14 a 51 € al mese + IVA, fatturati una volta l\'anno. Feesbee parte da ' . fb_euro((float) $fbFirstPlan['price_month']) . ' € al mese + IVA. Guarda anche quante fatture ti servono: Fatture in Cloud conta insieme i documenti emessi e ricevuti.'],
            ['Posso provare l\'invio allo SdI durante la prova?', 'Nella prova di 31 giorni di Fatture in Cloud la fatturazione elettronica non è attiva: i documenti si possono creare ma non inviare né ricevere. La prova di Feesbee dura 30 giorni, senza carta, e puoi inviare allo SdI fino a 30 fatture.'],
            ['Il Sistema Tessera Sanitaria è incluso?', "In Fatture in Cloud è incluso dal piano Premium. In Feesbee l'invio al Sistema TS è in arrivo: ti avvisiamo quando è disponibile."],
            ['Come passo da Fatture in Cloud a Feesbee?', 'Importi da solo le fatture in XML (anche ZIP o .p7m) e clienti e prodotti da CSV o Excel, oppure ci scrivi e valutiamo insieme una migrazione assistita. [Formati di esportazione da Fatture in Cloud: da verificare]'],
        ],
        'confronto-aruba' => [
            ['Aruba costa meno di Feesbee?', 'Per la sola fatturazione sì: Aruba costa 29,90 € + IVA l\'anno con fatture illimitate (1 GB di spazio incluso), mentre il piano ' . $fbFirstPlan['name'] . ' di Feesbee costa ' . fb_euro((float) $fbFirstPlan['price_year']) . ' € + IVA l\'anno. Se però ti servono preventivi, ordini e DDT, in Aruba si aggiunge il Modulo Documenti (19,90 € + IVA l\'anno al rinnovo); in Feesbee sono già inclusi.'],
            ['I primi 3 mesi di Aruba sono una prova gratuita?', 'No: costano 1 € + IVA, poi il servizio si rinnova ogni anno a 29,90 € + IVA. Gratis c\'è una demo, in cui i dati non vengono salvati e le fatture non vengono inviate. Feesbee si prova gratis per 30 giorni, senza carta e con l\'invio allo SdI.'],
            ['Cosa succede alle fatture se non rinnovo?', 'In Aruba la conservazione a norma è inclusa per la durata del contratto: se non rinnovi, per 60 giorni puoi solo consultare e scaricare i documenti, poi i dati vengono cancellati. In Feesbee la conservazione a norma è fatta tramite A-Cube: se non rinnovi, le fatture restano conservate per 10 anni. Non c\'è un\'area per consultarle, ma puoi chiederci una copia quando ti serve.'],
            ['Come passo da Aruba a Feesbee?', 'Da Aruba scarichi le fatture in XML, anche tutte insieme, e le anagrafiche con un report Excel. In Feesbee importi le fatture XML (anche ZIP o .p7m) e clienti e prodotti da CSV o Excel, oppure ci scrivi e valutiamo insieme una migrazione assistita.'],
        ],
    ],
);

/* ------------------------------------------------------------------ Fatture in Cloud */

fb_page(['title' => 'Feesbee o Fatture in Cloud', 'slug' => 'feesbee-vs-fatture-in-cloud', 'parent' => 'confronti', 'order' => 3, 'seo' => ['Feesbee o Fatture in Cloud? Prezzi e funzioni a confronto', 'Feesbee e Fatture in Cloud a confronto: prezzi dei piani, documenti inclusi, prova gratuita, Sistema Tessera Sanitaria. Dati verificati sul sito ufficiale.']],
    fb_block('hero-versus', [
        'eyebrow' => 'Alternativa a Fatture in Cloud',
        'title' => 'Fatture in Cloud o Feesbee? *Dipende da cosa ti serve.*',
        'competitor' => 'Fatture in Cloud',
        'competitor_text' => 'Un gestionale completo e molto diffuso, di TeamSystem: cinque piani, dal Forfettari al Complete. Nei piani più alti aggiunge magazzino, corrispettivi, RiBa e più utenti.',
        'feesbee_text' => 'Preventivi, proforma e DDT in tutti i piani, report e previsione imposte, e la migrazione dei dati fatta dal nostro team.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ])
    . fb_block('comparison', [
        'title' => 'Fianco a fianco',
        'text' => 'Dati di Fatture in Cloud verificati il ' . FB_COMPARE_DATE . ' sul sito ufficiale (fattureincloud.it/costo). Prezzi + IVA. Le voci tra [parentesi quadre] sono da verificare.',
        'competitor' => 'Fatture in Cloud',
        'rows' => [
            ['feature' => 'Prezzo di partenza', 'feesbee' => $fbFrom, 'other' => '4 € / mese il primo anno, poi 8 € (piano Forfettari, solo regime forfettario); gli altri piani 14, 25, 29 o 51 € / mese'],
            ['feature' => 'Pagamento', 'feesbee' => 'mensile o annuale', 'other' => 'annuale, più 1 € + IVA (carta o PayPal) o 2,50 € + IVA (bonifico) a pagamento'],
            ['feature' => 'Documenti inclusi', 'feesbee' => $fbInvoices, 'other' => '100, 100, 400, 800 o 3.000 l\'anno, emessi e ricevuti insieme'],
            ['feature' => 'Prova gratuita', 'feesbee' => '30 giorni senza carta, fino a 30 invii allo SdI', 'other' => '31 giorni senza carta, ma senza fatturazione elettronica'],
            ['feature' => 'Invio e ricezione SdI', 'feesbee' => '✓', 'other' => '✓'],
            ['feature' => 'Preventivi, proforma, DDT', 'feesbee' => '✓ in tutti i piani', 'other' => '✓ in tutti i piani'],
            ['feature' => 'Sistema Tessera Sanitaria', 'feesbee' => 'in arrivo', 'other' => 'dal piano Premium'],
            ['feature' => 'Tasse del forfettario', 'feesbee' => 'previsione imposte (Pro e Business): forfettario, ordinario, società', 'other' => 'limite ricavi e calcolo della tassazione per i forfettari'],
            ['feature' => 'Incasso online delle fatture', 'feesbee' => '✓ con Stripe e QR per il bonifico, in tutti i piani', 'other' => 'con TS Pay'],
            ['feature' => 'Solleciti di pagamento', 'feesbee' => '✓ automatici a 7, 15 e 30 giorni', 'other' => '[da verificare]'],
            ['feature' => 'Conservazione a norma', 'feesbee' => 'tramite A-Cube, 10 anni anche senza rinnovo', 'other' => 'inclusa (tramite TS Digital)'],
            ['feature' => 'Magazzino, corrispettivi, RiBa', 'feesbee' => '[da verificare]', 'other' => 'dal piano Premium o Premium Plus'],
            ['feature' => 'Collegamento con il commercialista', 'feesbee' => '✓ gratuito per lo studio, su invito del cliente', 'other' => '✓'],
            ['feature' => 'Cambio di software', 'feesbee' => "import di XML e anagrafiche dall'app, o migrazione assistita su richiesta", 'other' => 'import di fatture, documenti e anagrafiche'],
            ['feature' => 'Da smartphone', 'feesbee' => 'dal browser [app installabile: in arrivo]', 'other' => 'app iOS, Android e HarmonyOS'],
        ],
    ])
    . fb_block('comparison-cards', [
        'title' => 'Quale fa per te?',
        'left_title' => 'Fatture in Cloud fa per te se',
        'left_items' => "Ti servono magazzino, corrispettivi o RiBa\nVuoi un'app nativa sul telefono\nTi serve il Sistema Tessera Sanitaria oggi\nIl tuo commercialista lavora già su Fatture in Cloud",
        'right_title' => 'Feesbee ti conviene se',
        'right_items' => "Sei forfettario o professionista e vuoi sapere quante tasse avrai\nVuoi preventivi, proforma e DDT in ogni piano\nVuoi provare l'invio allo SdI prima di pagare\nVuoi dare al commercialista un accesso gratuito",
    ])
    . fb_block('faq', ['title' => 'Domande sul confronto', 'category' => $fbConfrontiFaqs['confronto-fatture-in-cloud'], 'limit' => 10])
    . fb_block('cta-two-paths', [
        'left_title' => 'Parti da zero',
        'left_text' => 'Ti registri e fai la prima fattura oggi.',
        'left_cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'right_title' => 'Arrivi da Fatture in Cloud',
        'right_text' => 'Importi da solo fatture e anagrafiche, o ci scrivi per una migrazione assistita.',
        'right_cta' => fb_link('Richiedi la migrazione', '/migrazione-dati/'),
    ]));

/* ------------------------------------------------------------------ Aruba */

fb_page(['title' => 'Feesbee o Aruba Fatturazione Elettronica', 'slug' => 'feesbee-vs-aruba', 'parent' => 'confronti', 'order' => 4, 'seo' => ['Feesbee o Aruba Fatturazione Elettronica? Il confronto', 'Feesbee e Aruba Fatturazione Elettronica a confronto: prezzo, fatture incluse, moduli aggiuntivi, conservazione, prova. Dati verificati sul sito ufficiale.']],
    fb_block('hero-versus', [
        'eyebrow' => 'Alternativa ad Aruba Fatturazione Elettronica',
        'title' => 'Aruba o Feesbee? *Due modi diversi di fatturare.*',
        'competitor' => 'Aruba Fatturazione Elettronica',
        'competitor_text' => 'Costa poco e non ha limiti di fatture: 29,90 € + IVA l\'anno, con i primi 3 mesi a 1 € + IVA. Le funzioni in più si aggiungono con moduli a pagamento.',
        'feesbee_text' => 'Preventivi, proforma e DDT già inclusi, report e previsione imposte, e la migrazione dei dati fatta dal nostro team.',
        'primary' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'secondary' => fb_link('Vedi i prezzi', '/prezzi/'),
    ])
    . fb_block('comparison', [
        'title' => 'Fianco a fianco',
        'text' => 'Dati di Aruba verificati il ' . FB_COMPARE_DATE . ' sul sito ufficiale (pec.it, pagine Fatturazione Elettronica, Modulo Documenti e FAQ). Prezzi + IVA. Le voci tra [parentesi quadre] sono da verificare.',
        'competitor' => 'Aruba',
        'rows' => [
            ['feature' => 'Prezzo', 'feesbee' => $fbFrom, 'other' => '29,90 € l\'anno; i primi 3 mesi 1 €'],
            ['feature' => 'Fatture incluse', 'feesbee' => $fbInvoices, 'other' => 'illimitate, con 1 GB di spazio (ampliabile a pagamento)'],
            ['feature' => 'Prova', 'feesbee' => '30 giorni gratis senza carta, fino a 30 invii allo SdI', 'other' => 'demo gratuita senza salvataggio né invio; poi 3 mesi a 1 €'],
            ['feature' => 'Invio e ricezione SdI', 'feesbee' => '✓', 'other' => '✓'],
            ['feature' => 'Preventivi, ordini, proforma, DDT', 'feesbee' => '✓ inclusi', 'other' => 'con il Modulo Documenti: 19,90 € l\'anno al rinnovo'],
            ['feature' => 'Scadenzario, incassi e pagamenti', 'feesbee' => 'calendario, solleciti automatici e incasso online con Stripe', 'other' => 'con il Modulo Incassi e pagamenti: 9,90 € l\'anno per utente alla prima attivazione, poi 19,90 €'],
            ['feature' => 'Tasse del forfettario', 'feesbee' => 'previsione imposte (Pro e Business): forfettario, ordinario, società', 'other' => 'dashboard con il limite di ricavi e calcolo automatico delle imposte'],
            ['feature' => 'Sistema Tessera Sanitaria', 'feesbee' => 'in arrivo', 'other' => '[da verificare]'],
            ['feature' => 'Conservazione a norma', 'feesbee' => 'tramite A-Cube, 10 anni anche senza rinnovo (copie su richiesta)', 'other' => 'inclusa per la durata del contratto; senza rinnovo, 60 giorni in sola consultazione'],
            ['feature' => 'Accesso del commercialista', 'feesbee' => 'gratuito, su invito del cliente (area Studio)', 'other' => 'gratuito, con Supervisore360'],
            ['feature' => 'Cambio di software', 'feesbee' => "import di XML e anagrafiche dall'app, o migrazione assistita su richiesta", 'other' => 'import massivo di fatture e anagrafiche'],
            ['feature' => 'Da smartphone', 'feesbee' => 'dal browser', 'other' => 'app gratuita'],
        ],
    ])
    . fb_block('comparison-cards', [
        'title' => 'Quale fa per te?',
        'left_title' => 'Aruba fa per te se',
        'left_items' => "Fai tante fatture e vuoi spendere il meno possibile\nTi servono solo la fattura e l'invio allo SdI\nIl tuo commercialista usa già Supervisore360",
        'right_title' => 'Feesbee ti conviene se',
        'right_items' => "Vuoi preventivi, proforma e DDT senza moduli in più\nVuoi incassi online e solleciti automatici\nVuoi report e stima delle tasse aggiornati dalle tue fatture (da Pro)\nVuoi provare l'invio allo SdI gratis per 30 giorni",
    ])
    . fb_block('faq', ['title' => 'Domande sul confronto', 'category' => $fbConfrontiFaqs['confronto-aruba'], 'limit' => 10])
    . fb_block('cta-two-paths', [
        'left_title' => 'Parti da zero',
        'left_text' => 'Ti registri e fai la prima fattura oggi.',
        'left_cta' => fb_link('Prova gratis 30 giorni', FB_REGISTER),
        'right_title' => 'Arrivi da Aruba',
        'right_text' => 'Importi da solo fatture e anagrafiche, o ci scrivi per una migrazione assistita.',
        'right_cta' => fb_link('Richiedi la migrazione', '/migrazione-dati/'),
    ]));
