# Feesbee: materiali da creare per il sito

Questo è l'elenco di screenshot, video, immagini e file che mancano al sito. Ogni voce dice cosa mostrare, in che formato e dove va.

## Regole per tutti i materiali

- **Dati finti ma realistici.** Niente dati di clienti veri. Gli screenshot si fanno dall'app con i dati del `MarketingDemoSeeder` (repository `feesbee`, TASK-097): azienda «Mario Rossi Studio», Treviso, regime ordinario (RF01). Per le schermate del forfettario serve una seconda azienda demo in RF19 [da aggiungere al seeder]. I nomi di clienti e fornitori devono essere chiaramente inventati: prima di usarli, controlla che non siano aziende reali. Usa importi credibili, da 180 € a 4.500 €, e partite IVA di test.
- **Screenshot.** Ogni screenshot va fatto in due versioni, una chiara e una scura, perché il sito ha la modalità scura. Esporta a 2× in PNG come master e in WebP (qualità 80) per il sito. Finestra del browser senza barra degli indirizzi. Nessun cursore, salvo nei video.
- **Proporzioni dei blocchi.** I blocchi `hero-split`, `features-alternating` e `content-split` usano immagini 4:3 (2400×1800 master, 1600×1200 sul sito). `features-screenshot-callouts` usa il 16:8 (2400×1200). I video usano il 16:9.
- **Nomi dei file.** `fb-<id>-<chiaro|scuro>.webp`, per esempio `fb-s01-chiaro.webp`.
- **Priorità.** P1 = serve per il lancio. P2 = subito dopo il lancio. P3 = quando c'è tempo.
- **Funzioni non ancora pronte.** Niente screenshot del Sistema Tessera Sanitaria finché non esiste nell'app. Lo stesso vale per la riconciliazione bancaria, le API e l'app installabile.

## 1. Marchio, favicon e immagini di condivisione

| ID | Tipo | Contenuto | Formato | Dove va | Priorità |
| --- | --- | --- | --- | --- | --- |
| B01 | Logo | Logo Feesbee in PNG, dall'SVG esistente (`assets/images/logo/feesbee-logo.svg`), fondo trasparente | 1200×300 PNG e 600×150 PNG | Rank Math › Titoli e meta › Logo, schema Organization | P1 |
| B02 | Logo | Marchio (solo l'ape) in quadrato, per i profili social e Google | 512×512 PNG, fondo `#F5B800` e fondo trasparente | Rank Math › Local SEO, profili social | P1 |
| B03 | Icona | Set di favicon: `favicon.ico` (16/32/48), `apple-touch-icon.png`, icona 192 e 512 per il manifest | ICO, PNG 180×180, 192×192, 512×512 | Impostazioni › Generali › Icona del sito (oggi c'è solo `favicon.svg`) | P1 |
| B04 | Immagine OG | Immagine di condivisione di base: logo, il claim «Fatture elettroniche giuste al primo invio.», sfondo chiaro della libreria e la mascotte ape | 1200×630 PNG/JPG, sotto 300 KB | Rank Math › Titoli e meta › Immagine Open Graph predefinita | P1 |
| B05 | Immagine OG | Prezzi: «Basic 4,99 € · Pro 12,99 € · Business 21,99 € al mese + IVA» con «30 giorni gratis, senza carta» | 1200×630 | `/prezzi/` (Rank Math › Social della pagina) | P2 |
| B06 | Immagine OG | Commercialisti: «Le fatture di tutti i tuoi clienti, in un'unica area. Gratis.» con un pezzo della dashboard Studio | 1200×630 | `/per-chi-e/commercialisti/` | P1 |
| B07 | Immagine OG | Funzionalità: sei icone (fattura, incasso, sollecito, report, imposte, visure) e «Tutto quello che serve per fatturare» | 1200×630 | `/funzionalita/` e, se manca un'immagine propria, le sue sottopagine | P2 |
| B08 | Immagine OG | Confronti: «Feesbee o Fatture in Cloud?» e «Feesbee o Aruba?», senza i loghi dei concorrenti | 1200×630 (due file) | `/confronti/feesbee-vs-…/` | P2 |
| B09 | Immagine OG | Forfettario: «Quante tasse paghi da forfettario?» con il calcolatore | 1200×630 | `/risorse/calcolatore-forfettario/`, `/lp/forfettari/` | P2 |
| B10 | Immagine OG | Sistema TS in arrivo: «Sistema Tessera Sanitaria: in arrivo su Feesbee» | 1200×630 | `/per-chi-e/operatori-sanitari/`, `/funzionalita/sistema-tessera-sanitaria/` | P3 |

## 2. Screenshot principali (hero)

| ID | Tipo | Contenuto: schermata, stato e dati | Formato | Dove va | Priorità |
| --- | --- | --- | --- | --- | --- |
| S01 | Screenshot | Dashboard dell'azienda demo: fatturato dell'anno (circa 38.400 €), grafico mensile con 12 barre, widget degli invii (per esempio 47 usati su 130), ultime fatture con stati SdI misti (consegnata, accettata, scartata) | 2400×1200 (16:8), chiaro e scuro | `/funzionalita/dashboard/`, blocco `features-screenshot-callouts`. Punti: fatturato (18,22), andamento (62,48), invii del piano (80,16) | P1 |
| S02 | Screenshot | Modifica di una fattura: un cliente demo, tre righe dal catalogo, totali con IVA, bollo e ritenuta visibili, pulsante «Invia allo SdI» | 2400×1800 (4:3) | `/funzionalita/fatture-attive/` (immagine dell'hero), home (variante) | P1 |
| S03 | Screenshot | Elenco delle fatture attive: filtri per periodo e per tag, colonna stato SdI con badge colorati, una riga «Incassata, da emettere entro» | 2400×1800 | `/funzionalita/fatture-attive/`, `features-alternating` | P1 |
| S04 | Screenshot | Elenco delle fatture passive: fornitori demo, categorie, colonna «Pagata/Da pagare», scheda aperta con anteprima del PDF | 2400×1800 | `/funzionalita/fatture-passive/` | P1 |
| S05 | Screenshot | Dashboard dell'area Studio: KPI (scadenze, pagamenti scaduti, passive da controllare, problemi SdI) e 5–8 clienti demo nell'elenco | 2400×1800 | `/per-chi-e/commercialisti/` (hero, oggi senza immagine) | P1 |
| S06 | Screenshot | Previsione imposte di un forfettario: ricavi, coefficiente 78%, imposta sostitutiva al 15%, contributi, netto stimato | 2400×1800 | `/funzionalita/previsione-imposte/`, `/per-chi-e/professionisti-e-forfettari/` | P1 |

## 3. Screenshot delle funzioni (righe «Il dettaglio che conta»)

Ogni pagina in `/funzionalita/…/` ha una riga `features-alternating` con l'immagine vuota. Formato di tutti gli screenshot di questa sezione: 4:3, 2400×1800 master, chiaro e scuro.

| ID | Contenuto: schermata, stato e dati | Pagina | Priorità |
| --- | --- | --- | --- |
| F01 | Preventivo con il link pubblico aperto come lo vede il cliente: pulsanti «Accetta» e «Rifiuta» e il riquadro della firma disegnata | `/funzionalita/documenti/` | P1 |
| F02 | Nota di credito appena creata da una fattura, con il collegamento alla fattura d'origine in evidenza | `/funzionalita/note-di-credito-e-autofatture/` | P2 |
| F03 | Schermata delle autofatture: TD17 da un fornitore estero demo (per esempio con sede in Irlanda) | `/funzionalita/note-di-credito-e-autofatture/` | P3 |
| F04 | PDF della fattura con il riquadro «Paga ora», il QR di Stripe e il QR del bonifico SEPA | `/funzionalita/incasso-online/` | P1 |
| F05 | Impostazioni › Incassi online con l'account Stripe collegato (stato «Attivo», nessun dato sensibile visibile) | `/funzionalita/incasso-online/` | P2 |
| F06 | Impostazioni dei solleciti: interruttori a 7, 15 e 30 giorni e anteprima del testo dell'email | `/funzionalita/solleciti-di-pagamento/` | P1 |
| F07 | Fattura ricorrente: frequenza mensile, prossima bozza il giorno 1 e storico dei periodi | `/funzionalita/fatture-ricorrenti/` | P2 |
| F08 | Calendario del mese con incassi attesi (verde), pagamenti (blu) e una scadenza fiscale | `/funzionalita/calendario/` | P1 |
| F09 | Ricerca del cliente per partita IVA, con l'anagrafica compilata dalla Camera di Commercio | `/funzionalita/clienti/` | P1 |
| F10 | Scheda del fornitore creata da una fattura passiva, con l'elenco delle sue fatture | `/funzionalita/fornitori/` | P3 |
| F11 | Catalogo prodotti e servizi: cinque voci con prezzo e aliquota | `/funzionalita/prodotti-e-servizi/` | P3 |
| F12 | Registro spese: elenco con allegati (icona) e la scheda di uno scontrino con foto | `/funzionalita/registro-spese/` | P2 |
| F13 | Importazioni: esito di un file ZIP (12 fatture importate, 1 doppione saltato) e abbinamento delle colonne di un file Excel | `/funzionalita/importazione-dati/`, `/migrazione-dati/` | P1 |
| F14 | Impostazioni › Membri: tre utenti con ruoli Amministratore, Membro e Visualizzatore, più la riga del commercialista | `/funzionalita/team-e-ruoli/` | P2 |
| F15 | Design documenti: modelli Torino, Milano e Bologna affiancati, con logo e colore dell'azienda demo | `/funzionalita/personalizzazione/` | P2 |
| F16 | Report Costi e ricavi: grafico ricavi/costi, margine e saldo di cassa | `/funzionalita/costi-e-ricavi/` | P2 |
| F17 | Report clienti: grafico a torta per cliente e tabella delle fatture scadute | `/funzionalita/report-clienti/` | P2 |
| F18 | Report fornitori: barre della spesa per fornitore | `/funzionalita/report-fornitori/` | P3 |
| F19 | Chat dell'assistente AI: la domanda «Quanto ho fatturato nel primo trimestre?», la risposta con un grafico e l'anteprima di una bozza di fattura da approvare | `/funzionalita/assistente-ai/` | P2 |
| F20 | Scheda del cliente con il semaforo di affidabilità (verde) e l'avviso giallo dentro un preventivo | `/funzionalita/affidabilita-clienti/` | P2 |
| F21 | Visure: ricerca di un'azienda demo, elenco dei documenti con i prezzi e storico | `/funzionalita/visure-e-bilanci/` | P2 |
| F22 | Wallet: saldo, ultime ricariche e utilizzi | `/funzionalita/wallet/` | P3 |
| F23 | Area Studio, dettaglio di un cliente: fatture emesse e ricevute con lo stato SdI e i pulsanti per scaricare XML e PDF | `/per-chi-e/commercialisti/` (riga dopo «Cosa vedi») | P1 |
| F24 | Impostazioni › Commercialista del cliente: il modulo d'invito con l'email e l'invito in attesa (scade tra 7 giorni) | `/per-chi-e/commercialisti/` («Come funziona») | P1 |

## 4. Video

| ID | Tipo | Contenuto | Formato | Dove va | Priorità |
| --- | --- | --- | --- | --- | --- |
| V01 | Video demo | Demo di 3 minuti divisa in capitoli: 0:00 registrazione e prova senza carta; 0:25 cliente dalla partita IVA; 0:45 fattura e invio allo SdI; 1:20 fatture passive; 1:45 incasso online e solleciti; 2:15 dashboard e previsione imposte; 2:40 invito al commercialista. Voce in italiano e sottotitoli in un file `.vtt` | 1920×1080 MP4 (H.264), sotto 40 MB, poster 1920×1080 | `/richiedi-demo/`, blocco `video-section` in home o in `/funzionalita/`, YouTube | P1 |
| V02 | Clip | Dalla bozza allo SdI: compilazione e invio, fino allo stato «Consegnata». 10–15 secondi, senza audio, in loop | 1600×1200 MP4/WebM sotto 3 MB, più GIF di riserva | `/funzionalita/fatture-attive/` | P2 |
| V03 | Clip | Il cliente paga dal link: si apre «Paga ora», arriva il pagamento e la fattura diventa «Incassata». 10 secondi | 1600×1200 MP4/WebM | `/funzionalita/incasso-online/` | P2 |
| V04 | Clip | Il preventivo viene accettato online con la firma, poi diventa fattura. 12 secondi | 1600×1200 MP4/WebM | `/funzionalita/documenti/` | P2 |
| V05 | Clip | Invito al commercialista: l'email inserita, lo studio che accetta e il cliente che compare nella sua dashboard. 15 secondi | 1600×1200 MP4/WebM | `/per-chi-e/commercialisti/` | P1 |
| V06 | Clip | Spesa da foto con l'AI: foto dello scontrino, spesa compilata, salvataggio. 10 secondi | 1080×1350 (4:5) e 1600×1200 | `/funzionalita/assistente-ai/`, `/funzionalita/registro-spese/`, social | P2 |
| V07 | Clip | Import di un file ZIP di fatture con l'esito riga per riga. 10 secondi | 1600×1200 | `/funzionalita/importazione-dati/` | P3 |
| V08 | Video breve | Formato verticale per social e annunci: «La tua prima fattura elettronica in 60 secondi» | 1080×1920 MP4, 30–60 secondi | Campagne, `/lp/prova-gratis/` | P2 |
| V09 | Video | Sistema TS: **da girare solo quando la funzione esiste** | 1920×1080 | `/funzionalita/sistema-tessera-sanitaria/` | P3 |
| V10 | Video | Registrazione del webinar «Feesbee in 30 minuti», con capitoli | 1920×1080 | `/risorse/webinar/` (`video-section` con capitoli) | P3 |

## 5. Foto e persone

| ID | Tipo | Contenuto | Formato | Dove va | Priorità |
| --- | --- | --- | --- | --- | --- |
| P01 | Foto | Ritratto del fondatore commercialista: luce naturale e sfondo neutro o caldo, in linea con il colore miele del marchio | 1280×1280 JPG (1:1) | `/chi-siamo/`, blocco `founder` | P1 |
| P02 | Foto | Ritratti del team, ognuno 1:1 con la stessa luce e lo stesso sfondo | 1280×1280 ciascuno | `/chi-siamo/`, blocco `team-grid` | P2 |
| P03 | Foto | Foto di gruppo o di lavoro (scrivania, schermo con Feesbee, niente dati veri) | 2400×1800 (4:3) | `/chi-siamo/`, `/lavora-con-noi/` | P3 |
| P04 | Foto | Casi di studio: un professionista forfettario, una piccola impresa e un operatore sanitario. **Solo clienti veri, con il loro consenso scritto.** Le pagine restano noindex fino ad allora | 1600×1200 ciascuna, più un ritratto 400×400 per la citazione | `/casi-di-studio/…`, blocchi `case-study` e `testimonial-single` | P3 |
| P05 | Foto | Commercialista in studio con lo schermo dell'area Studio (modello o foto vera, con liberatoria) | 2400×1800 | `/per-chi-e/commercialisti/`, B06 | P2 |

## 6. Illustrazioni e icone

| ID | Tipo | Contenuto | Formato | Dove va | Priorità |
| --- | --- | --- | --- | --- | --- |
| I01 | Illustrazione | Il viaggio della fattura: bozza › SdI › consegnata › incassata, nello stile della libreria (neobrutale, bordo scuro, miele) | SVG | `/funzionalita/fatture-attive/` (`how-it-works-path`), home | P2 |
| I02 | Illustrazione | Il cliente invita, lo studio accede: due schermi collegati da una freccia «invito» | SVG | `/per-chi-e/commercialisti/` (steps) | P2 |
| I03 | Illustrazione | Operatori sanitari, versione «in arrivo»: un cantiere con l'ape e il simbolo del Sistema TS stilizzato | SVG | `/per-chi-e/operatori-sanitari/` | P3 |
| I04 | Icone | Loghi per il blocco `integrations`: SdI/Agenzia delle Entrate (solo testo, non usare marchi senza permesso), Camera di Commercio (generico), Stripe (kit ufficiale per i partner) | SVG 48×48 | `/integrazioni/`, `/funzionalita/` | P2 |
| I05 | Illustrazione | Pagina 404 e stati vuoti: l'ape che cerca | SVG | Template 404 | P3 |

## 7. PDF e documenti

| ID | Tipo | Contenuto | Formato | Dove va | Priorità |
| --- | --- | --- | --- | --- | --- |
| D01 | Guida PDF | «Guida al regime forfettario 2026»: requisiti, coefficienti, calcolo delle tasse, fattura e bollo, scadenze, con un rimando a Feesbee. Contenuti fiscali da far rivedere al commercialista | PDF A4, 12–20 pagine, sotto 5 MB | `/risorse/guida-forfettario/`, campo `file` del blocco `lead-magnet` | P2 |
| D02 | Copertina | Copertina della guida D01 | 900×1200 (3:4) PNG | `lead-magnet` › `cover` | P2 |
| D03 | PDF | Fattura di esempio (azienda demo) nei tre modelli Torino, Milano e Bologna, con i QR | PDF e PNG 1240×1754 | `/funzionalita/personalizzazione/`, materiali per la stampa | P3 |
| D04 | PDF | Scheda di una pagina per i commercialisti: cos'è l'area Studio, i tre passi e le FAQ. Da mandare ai clienti che vogliono invitare il loro studio | PDF A4, 1 pagina | `/per-chi-e/commercialisti/` (link «Scarica la scheda») | P2 |

## 8. Da non creare finché la funzione non esiste

- Screenshot e video del Sistema Tessera Sanitaria (TASK-017, dopo il lancio).
- Riconciliazione bancaria e API del piano Business: oggi sono nel listino dell'app ma non sono implementate.
- App installabile sul telefono (PWA) e ricevute dalla fotocamera (TASK-084).
- Firma del DDT alla consegna (TASK-091) e fattura differita da più DDT (TASK-076).
