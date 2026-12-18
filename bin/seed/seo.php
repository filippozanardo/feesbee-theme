<?php

/**
 * Rank Math SEO: impostazioni del plugin, parola chiave principale delle pagine,
 * title e meta description di articoli e voci del glossario.
 * Title e description delle pagine stanno nella chiave 'seo' di fb_page(), il noindex in 'noindex'.
 * Incluso da bin/seed-site.php; senza Rank Math attivo non fa nulla.
 */

if (!class_exists('RankMath')) {
    WP_CLI::log('Rank Math non attivo: impostazioni SEO saltate');

    return;
}

/* ------------------------------------------------------------------ impostazioni */

/** @param array<string, mixed> $values */
$fbRankMath = static function (string $group, array $values): void {
    $option = 'rank-math-options-' . $group;
    $current = get_option($option, []);
    update_option($option, array_replace(is_array($current) ? $current : [], $values));
};

$fbPageId = static fn (string $path): int => ($page = get_page_by_path($path)) ? $page->ID : 0;

// Moduli: niente redirect, monitor 404, Content AI, IndexNow, WooCommerce & co.
update_option('rank_math_modules', ['link-counter', 'analytics', 'seo-analysis', 'sitemap', 'rich-snippet', 'local-seo', 'acf']);

$fbRankMath('general', [
    'breadcrumbs' => 'on',
    'breadcrumbs_separator' => '/',
    'breadcrumbs_home' => 'on',
    'breadcrumbs_home_label' => 'Home',
    'breadcrumbs_archive_format' => 'Archivio: %s',
    'breadcrumbs_search_format' => 'Risultati per %s',
    'breadcrumbs_404_label' => 'Pagina non trovata',
    'breadcrumbs_blog_page' => 'on',
    'attachment_redirect_urls' => 'on',
    'attachment_redirect_default' => home_url('/'),
    'strip_category_base' => 'off',
    'new_window_external_links' => 'off',
    'nofollow_external_links' => 'off',
    'frontend_seo_score' => 'off',
]);

$fbRankMath('titles', [
    'title_separator' => '–',
    'capitalize_titles' => 'off',
    // Knowledge Graph: Organization.
    'knowledgegraph_type' => 'company',
    'knowledgegraph_name' => 'Feesbee',
    'website_name' => 'Feesbee',
    // Da WP-CLI is_ssl() è falso: lo schema lo prendiamo da home_url().
    'knowledgegraph_logo' => set_url_scheme(get_theme_file_uri('assets/images/logo/feesbee-logo.svg'), (string) wp_parse_url(home_url(), PHP_URL_SCHEME)),
    'knowledgegraph_logo_id' => 0,
    'local_business_type' => 'Organization',
    'url' => 'https://feesbee.com',
    'email' => FB_MAIL,
    'organization_description' => 'Feesbee è il software online di fatturazione elettronica per forfettari, professionisti e PMI, prodotto da Bee Bee s.r.l.',
    'additional_info' => [
        ['type' => 'legalName', 'value' => 'Bee Bee s.r.l.'],
        ['type' => 'vatID', 'value' => 'IT11800570969'],
    ],
    'local_seo_about_page' => $fbPageId('chi-siamo'),
    'local_seo_contact_page' => $fbPageId('contatti'),
    'open_graph_image' => '',
    'twitter_card_type' => 'summary_large_image',
    // Archivi: niente autore né data; tassonomie vuote e ricerca fuori dall'indice.
    'disable_author_archives' => 'on',
    'disable_date_archives' => 'on',
    'noindex_empty_taxonomies' => 'on',
    'noindex_search' => 'on',
    'noindex_archive_subpages' => 'on',
    // Tipi di contenuto.
    'pt_page_title' => '%title% %sep% %sitename%',
    'pt_page_description' => '%excerpt%',
    'pt_page_default_rich_snippet' => 'off',
    'pt_post_title' => '%title% %sep% %sitename%',
    'pt_post_description' => '%excerpt%',
    'pt_post_default_rich_snippet' => 'article',
    'pt_post_default_article_type' => 'BlogPosting',
    'pt_glossario_title' => '%title% %sep% %sitename%',
    'pt_glossario_description' => '%excerpt%',
    'pt_glossario_default_rich_snippet' => 'article',
    'pt_glossario_default_article_type' => 'Article',
    // Novità: segnaposto, fuori dall'indice finché non ci sono contenuti veri.
    'pt_novita_custom_robots' => 'on',
    'pt_novita_robots' => ['noindex', 'follow'],
    'pt_novita_default_rich_snippet' => 'off',
    'pt_attachment_custom_robots' => 'on',
    'pt_attachment_robots' => ['noindex'],
    'tax_category_title' => '%term% %sep% %sitename%',
    'tax_category_robots' => ['index'],
    'tax_post_tag_custom_robots' => 'on',
    'tax_post_tag_robots' => ['noindex'],
]);

$fbRankMath('sitemap', [
    'items_per_page' => 200,
    'include_images' => 'on',
    'authors_sitemap' => 'off',
    'html_sitemap' => 'off',
    'pt_page_sitemap' => 'on',
    'pt_post_sitemap' => 'on',
    'pt_glossario_sitemap' => 'on',
    'pt_novita_sitemap' => 'off',
    'pt_attachment_sitemap' => 'off',
    'tax_category_sitemap' => 'on',
    'tax_post_tag_sitemap' => 'off',
    'tax_faq_categoria_sitemap' => 'off',
]);
update_option('rank_math_is_configured', true);
WP_CLI::log('Rank Math: moduli e impostazioni');

/* ------------------------------------------------------------------ parola chiave delle pagine */

$keywords = [
    'home' => 'software fatturazione elettronica',
    'funzionalita' => 'funzionalità fatturazione elettronica',
    'funzionalita/fatture-attive' => 'fatture elettroniche attive',
    'funzionalita/fatture-passive' => 'fatture passive',
    'funzionalita/documenti' => 'preventivi proforma ddt',
    'funzionalita/sistema-tessera-sanitaria' => 'sistema tessera sanitaria',
    'funzionalita/clienti' => 'anagrafica clienti partita iva',
    'funzionalita/fornitori' => 'gestione fornitori',
    'funzionalita/prodotti-e-servizi' => 'catalogo prodotti e servizi',
    'funzionalita/personalizzazione' => 'fattura con logo',
    'funzionalita/dashboard' => 'dashboard fatturazione',
    'funzionalita/costi-e-ricavi' => 'costi e ricavi',
    'funzionalita/report-clienti' => 'report clienti',
    'funzionalita/report-fornitori' => 'report fornitori',
    'funzionalita/previsione-imposte' => 'previsione imposte',
    'funzionalita/calendario' => 'calendario scadenze incassi',
    'funzionalita/visure-e-bilanci' => 'visura camerale',
    'funzionalita/wallet' => 'wallet',
    'funzionalita/note-di-credito-e-autofatture' => 'nota di credito elettronica',
    'funzionalita/incasso-online' => 'incasso online fatture',
    'funzionalita/solleciti-di-pagamento' => 'sollecito di pagamento fattura',
    'funzionalita/fatture-ricorrenti' => 'fatture ricorrenti',
    'funzionalita/registro-spese' => 'registro spese',
    'funzionalita/importazione-dati' => 'importare fatture xml',
    'funzionalita/team-e-ruoli' => 'fatturazione elettronica multiutente',
    'funzionalita/assistente-ai' => 'assistente ai fatturazione',
    'funzionalita/affidabilita-clienti' => 'affidabilità clienti credit score',
    'per-chi-e' => 'software fatturazione',
    'per-chi-e/professionisti-e-forfettari' => 'fatturazione elettronica forfettari',
    'per-chi-e/pmi-e-startup' => 'fatturazione elettronica pmi',
    'per-chi-e/operatori-sanitari' => 'sistema tessera sanitaria software',
    'per-chi-e/commercialisti' => 'area commercialista fatture clienti',
    'prezzi' => 'prezzi software fatturazione elettronica',
    'migrazione-dati' => 'cambiare software fatturazione',
    'chi-siamo' => 'chi siamo',
    'lavora-con-noi' => 'lavora con noi',
    'contatti' => 'contatti',
    'supporto' => 'assistenza',
    'faq' => 'domande frequenti fatturazione elettronica',
    'guide' => 'guide fatturazione elettronica',
    'risorse' => 'risorse fatturazione elettronica',
    'risorse/glossario' => 'glossario fatturazione elettronica',
    'risorse/novita' => 'novità feesbee',
    'risorse/scadenzario-fiscale' => 'scadenzario fiscale',
    'risorse/calcolatore-forfettario' => 'calcolatore forfettario',
    'risorse/guida-forfettario' => 'guida regime forfettario',
    'risorse/webinar' => 'webinar fatturazione elettronica',
    'sicurezza' => 'sicurezza dei dati',
    'integrazioni' => 'integrazioni',
    'roadmap' => 'roadmap',
    'richiedi-demo' => 'demo software fatturazione',
    'confronti' => 'alternative software fatturazione',
    'confronti/feesbee-vs-portale-agenzia-entrate' => 'fatture e corrispettivi agenzia entrate',
    'confronti/feesbee-vs-excel' => 'fatture con excel',
    'confronti/feesbee-vs-fatture-in-cloud' => 'alternativa fatture in cloud',
    'confronti/feesbee-vs-aruba' => 'alternativa aruba fatturazione elettronica',
    'privacy-policy' => 'privacy policy',
    'cookie-policy' => 'cookie policy',
    'termini-e-condizioni' => 'termini e condizioni',
];
foreach ($keywords as $path => $keyword) {
    $id = $fbPageId($path);
    if ($id === 0) {
        WP_CLI::warning("SEO: pagina /{$path}/ non trovata");
        continue;
    }
    update_post_meta($id, 'rank_math_focus_keyword', $keyword);
}

/* ------------------------------------------------------------------ articoli */

$articles = [
    'fattura-elettronica-e-pdf' => ['Fattura elettronica e PDF: differenze e cosa cambia', 'La fattura vera è il file XML che passa dallo SdI; il PDF è solo una copia di cortesia, comoda da leggere ma senza valore fiscale. Ecco cosa cambia davvero.', 'fattura elettronica pdf'],
    'notifiche-sdi-fattura-scartata' => ['Notifiche SdI e fattura scartata: cosa fare', "Ricevuta di consegna, mancata consegna, scarto: cosa vuol dire ogni notifica dello SdI e cosa fare quando la fattura elettronica viene scartata.", 'fattura scartata sdi'],
    'reverse-charge-spiegato-semplice' => ["Reverse charge: cos'è e come funziona, spiegato semplice", "Con il reverse charge l'IVA non la addebita chi vende ma la versa chi compra. Quando si applica, come si fa la fattura e quale natura IVA indicare.", 'reverse charge'],
    'tasse-regime-forfettario-esempio' => ['Tasse del forfettario: come si calcolano, con un esempio', "Ricavi per coefficiente di redditività, meno i contributi, per l'aliquota del 5% o del 15%: il calcolo delle tasse del forfettario passo per passo.", 'calcolo tasse forfettario'],
    'bollo-fatture-elettroniche' => ['Bollo sulle fatture elettroniche: quando va e come si paga', 'Due euro sulle fatture senza IVA sopra 77,47 €, pagati con F24 ogni trimestre: quando serve il bollo virtuale sulla fattura elettronica e le scadenze.', 'bollo fattura elettronica'],
    'migrazione-dati-la-facciamo-noi' => ['Cambiare gestionale senza perdere i dati – Feesbee', 'Se arrivi da un altro software ci mandi i dati e li importiamo noi, a mano: clienti, storico fatture e catalogo prodotti. Ecco come funziona la migrazione.', 'cambiare gestionale'],
];
foreach ($articles as $slug => [$title, $description, $keyword]) {
    $found = get_posts(['post_type' => 'post', 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1]);
    if (!$found) {
        WP_CLI::warning("SEO: articolo {$slug} non trovato");
        continue;
    }
    update_post_meta($found[0]->ID, 'rank_math_title', $title);
    update_post_meta($found[0]->ID, 'rank_math_description', $description);
    update_post_meta($found[0]->ID, 'rank_math_focus_keyword', $keyword);
}

/* ------------------------------------------------------------------ categorie */

$categories = [
    'guide' => ['Guide alla fatturazione elettronica – Feesbee', 'Guide pratiche sulla fattura elettronica: la differenza tra XML e PDF, le notifiche dello SdI e cosa fare quando una fattura viene scartata.'],
    'fisco' => ['Fisco per partite IVA e forfettari – Feesbee', 'Articoli sul fisco spiegati in modo semplice: reverse charge, tasse del regime forfettario con un esempio, imposta di bollo sulle fatture elettroniche.'],
    'novita' => ['Novità di Feesbee', 'Le novità di Feesbee raccontate nel blog: nuovi servizi e cambiamenti, come la migrazione dei dati dal tuo vecchio gestionale fatta da noi.'],
];
foreach ($categories as $slug => [$title, $description]) {
    $term = get_term_by('slug', $slug, 'category');
    if ($term) {
        update_term_meta($term->term_id, 'rank_math_title', $title);
        update_term_meta($term->term_id, 'rank_math_description', $description);
    }
}

/* ------------------------------------------------------------------ glossario */

// Description = definizione della voce; questa è troppo lunga per lo snippet.
$glossaryDescriptions = [
    'regime-forfettario' => "Il regime fiscale agevolato per le persone fisiche con ricavi fino a 85.000 € l'anno: un'imposta sostitutiva al posto dell'IRPEF e niente IVA in fattura.",
];
foreach (get_posts(['post_type' => 'glossario', 'post_status' => 'publish', 'numberposts' => -1]) as $entry) {
    $term = trim((string) preg_replace('/\s*\(.*\)$/', '', $entry->post_title));
    $title = $entry->post_title . ": cos'è – Glossario Feesbee";
    if (mb_strlen($title) > 60) {
        $title = $term . ": cos'è – Glossario Feesbee";
    }
    $description = $glossaryDescriptions[$entry->post_name] ?? $entry->post_excerpt;
    if (mb_strlen($description) < 120) {
        $description .= ' Spiegato in breve nel glossario di Feesbee.';
    }
    update_post_meta($entry->ID, 'rank_math_title', $title);
    update_post_meta($entry->ID, 'rank_math_description', $description);
    update_post_meta($entry->ID, 'rank_math_focus_keyword', mb_strtolower($term));
}

WP_CLI::log('Rank Math: parole chiave, articoli e glossario');

// Sitemap rigenerata: le pagine nuove entrano, quelle noindex escono.
if (class_exists('\RankMath\Sitemap\Cache')) {
    \RankMath\Sitemap\Cache::invalidate_storage();
    WP_CLI::log('Rank Math: cache della sitemap svuotata');
}
