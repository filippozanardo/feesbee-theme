# Tema WordPress Feesbee

Tema custom del sito Feesbee, costruito sulla **libreria template v4** (HTML + Tailwind 4) e su un'architettura a servizi PSR-4 in `src/` (namespace `Feesbee\`).

## Requisiti

| | |
|---|---|
| PHP | 8.3+ (costanti tipizzate, readonly, first-class callable) |
| WordPress | 6.8+ (script modules, block.json v3) |
| ACF PRO | 6.6+ (blocchi ACF v3, pagine opzioni) |
| Node | 22+ |
| Composer | 2+ (solo per gli strumenti di sviluppo: senza `vendor/` il tema usa un autoload di riserva) |

## Avvio

```bash
npm install
composer install          # PHPStan + PHPCS
npm run dev               # Vite con HMR (crea dist/hot, il tema carica gli asset dal dev server)
npm run build             # produzione: dist/ con hash + manifest
```

Controlli PHP: `composer check` (PHPCS PSR-12 + PHPStan livello 6 con stub WordPress e ACF).

Deploy: `npm ci && npm run build && composer install --no-dev -o`, poi carica tutto tranne `node_modules/`, `assets/css`, `assets/js`, file di configurazione dev.

## Struttura

```
functions.php              bootstrap: requisiti, autoload, Theme::boot()
src/                       namespace Feesbee\ (PSR-4)
  Theme.php                elenco dei servizi (ognuno implementa Contracts\Service::register())
  Config.php               costanti (text domain, URL app, namespace blocchi) e percorsi
  Setup/                   supporti tema, menu, pulizia <head>, sicurezza, editor
  Assets/                  Vite (manifest + dev server) e caricamento CSS/JS
  PostTypes/ Taxonomies/   CPT faq, glossario, novita, recensione + tassonomia faq_categoria
  Acf/                     JSON sync, pagine opzioni, registrazione automatica dei blocchi
  Navigation/              menu WordPress → albero di MenuItem per mega menu e footer
  Support/                 View (sezioni, titoli con evidenziatore, link ACF), Settings (opzioni)
template-parts/
  layout/                  header, header-minimal, mega-panel, footer, footer-minimal
  sections/                UNA SEZIONE DELLA LIBRERIA PER FILE (stesso nome di dist/sezioni/*.html)
  components/              logo, simbolo ape, breadcrumb, scheda articolo, paginazione
blocks/<nome>/             blocco ACF: block.json + render.php → chiama template-parts/sections/<nome>.php
acf-json/                  field group versionati (opzioni, piani e prezzi, un gruppo per blocco)
assets/css/app.css         tema Tailwind della libreria (src/input.css) + font self-hosted + classi WP
assets/js/                 app.js (entry) e modules/ (ui.js = app.js della libreria, toc.js)
theme.json                 palette e font Feesbee nell'editor, niente colori/dimensioni libere
```

## Decisioni prese

- **Le sezioni della libreria sono la fonte di verità.** Ogni sezione diventa `template-parts/sections/<nome>.php` con i suoi default; i blocchi ACF e i template PHP la richiamano con `View::section('<nome>', [...])`. Così la stessa sezione si usa nell'editor (blocco) e nei template (archivi, single, 404).
- **Pagine composte con i blocchi ACF** (Gutenberg) invece del Flexible Content: categoria "Feesbee" in cima, blocchi core limitati a quelli utili per il testo. `page.php` mostra i blocchi così come sono; senza blocchi Feesbee usa titolo + `prose prose-feesbee`.
- **Vite + @tailwindcss/vite** al posto di Webpack/Tailwind CLI: build più veloce, HMR, manifest con hash. JS caricato come modulo (`wp_enqueue_script_module`), niente jQuery sul frontend.
- **Font self-hosted** (Fontsource) al posto di Google Fonts: nessun dato verso terzi.
- **Mega menu dal pannello Menu** di WordPress, senza walker: `Navigation\Menu` crea un albero e i template lo rendono con il markup della libreria (vedi sotto).
- **Dati condivisi in Impostazioni Feesbee** (ACF options): link Accedi/Prova gratis, testo CTA, dati societari, piani e prezzi (da riusare in tutte le sezioni `pricing-*`).
- **CPT dalla tabella del README della libreria:** `faq` + `faq_categoria`, `glossario` (una pagina per voce), `novita`, `recensione` (solo recensioni reali).

## Mega menu: come si configura

Aspetto → Menu → posizione **Menu principale**. Attiva "Classi CSS" e "Descrizione" nelle Impostazioni schermata.

- Voce di 1° livello con figli → pulsante che apre il pannello. Classe CSS: `mega-columns` (default), `mega-cards` o `mega-links`.
- 2° livello in `mega-columns`: titolo di colonna (eyebrow) con i link di 3° livello; la Descrizione fa da sottotitolo.
- Classi sulle voci di 2° livello: `mega-promo` (scheda scura "Nuovo"), `mega-footer` (barra grigia in fondo, la Descrizione è il testo), `mega-highlight` (scheda burro, es. Commercialisti).
- Il menu mobile si genera da solo dallo stesso menu.

Footer: posizione **Footer — colonne** (1° livello = titolo colonna, figli = link) e **Footer — note legali**.

## Aggiungere una sezione della libreria

1. Copia l'HTML da `feesbee-libreria-template-v4/dist/sezioni/<nome>.html` in `template-parts/sections/<nome>.php`.
2. Sostituisci i testi con `$props[...]` e metti i default in `View::props([...], $args ?? [])`. Titoli: `View::headline()` (`*parola*` → evidenziatore). Link: `View::link()`.
3. Se serve nell'editor: crea `blocks/<nome>/block.json` + `render.php` (copia da `blocks/cta-band/`) e il field group in ACF con regola "Blocco è uguale a …" (verrà salvato in `acf-json/`).
4. Le classi Tailwind scritte nei PHP sono rilevate in automatico (`@source` in `app.css`). Le classi composte dinamicamente vanno scritte intere nel codice.

Sezioni già portate: `hero-invoice`, `hero-minimal`, `cta-band`, `faq`, `blog-cards`, `error-404` (+ header, header-minimal, footer, footer-minimal).

## Attributi JS (assets/js/modules/ui.js)

Ognuno si attiva solo se presente: `data-mega` mega menu · `data-mobile-toggle` menu mobile · `data-video-open`/`data-video-dialog` video · `role="tablist"`+`data-tab` schede · `data-billing`/`data-price-*` prezzi · `data-sticky-cta` barra fissa · `form[data-form]` conferma moduli · `data-faq-search`/`data-faq-list` filtro FAQ · `data-filter`/`data-category` filtro articoli · `data-chapter` capitoli video · `data-calc` calcolatore · `data-carousel` carosello · `data-dismissible`/`data-dismiss` elementi chiudibili · `data-plan-estimator` stima del piano · `data-toc` indice articolo.

## Regola del giallo (dalla libreria)

`honey-500` solo su logo, pulsante principale, tab attiva e piccole etichette. Superfici ampie: `honey-100`/`honey-50` oppure `ink`. Testo giallo su chiaro: `honey-700`; su `ink`: `honey-400`. Evidenziatore: massimo 1 per titolo, 2-3 per pagina.
