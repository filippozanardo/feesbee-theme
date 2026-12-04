<?php
/**
 * Title: Pagina — Home classica
 * Slug: feesbee/pagina-home-classica
 * Categories: feesbee-pagine
 * Description: Pagina completa: announcement-bar, hero-video, trust-strip, features-grid, features-tabs, features-alternating, reviews, pricing-cards, founder, faq, cta-band.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<div class="bg-ink px-4 py-2.5 text-center text-sm text-paper">
  <span class="pill mr-2 bg-honey-500 text-on-honey">Novità</span>[Testo dell'annuncio: es. nuova funzione o promo] <a href="[link]" class="ml-1 font-semibold text-honey-400 underline underline-offset-4">Scopri di più</a>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 pt-16 text-center md:pt-24">
  <p class="inline-flex rounded-full bg-honey-100 px-3.5 py-1.5 text-sm font-semibold text-honey-800">Per forfettari, professionisti e PMI</p>
  <h1 class="mx-auto mt-6 max-w-4xl text-5xl leading-[1.02] font-extrabold md:text-7xl">Fatture elettroniche giuste al <mark class="hl">primo invio</mark>.</h1>
  <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-stone-text md:text-xl">Crei la fattura, Feesbee la controlla e la invia allo SDI, poi ti dice com'è andata. Clienti, documenti e imposte in un unico pannello.</p>
  <div class="mt-8 flex flex-wrap justify-center gap-3">
    <a href="https://app.feesbee.com/register" class="btn-primary h-14 px-7 text-[17px]">Prova gratis 30 giorni</a>
    <button type="button" class="btn-outline h-14 px-7 text-[17px]" data-video-open>
      <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
      Guarda la demo
    </button>
  </div>
  <ul class="mt-5 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm text-muted">
    <li>✓ 30 giorni gratis</li><li>✓ Nessuna carta richiesta</li><li>✓ Importiamo i tuoi dati</li>
  </ul>
  <div class="mx-auto mt-12 mb-24 max-w-6xl overflow-hidden rounded-[22px] border border-line bg-white text-left shadow-[0_40px_100px_rgba(31,29,26,0.14)]">
    <div class="flex items-center gap-2 border-b border-line bg-sand px-4 py-3" aria-hidden="true">
      <span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span><span class="size-3 rounded-full bg-line"></span>
      <span class="ml-3 rounded-md bg-white px-3 py-1 text-xs text-muted">app.feesbee.com</span>
    </div>
    <div class="relative aspect-[16/9] bg-sand-2">
      <div class="absolute inset-0 flex items-center justify-center p-8 text-center text-muted">[Fallback se il video non carica: screenshot o mockup HTML del pannello]</div>
      <video class="absolute inset-0 size-full object-cover" autoplay muted loop playsinline preload="metadata" poster="https://feesbee.com/wp-content/uploads/2026/04/hero-image.png" data-hero-video>
        <source src="https://feesbee.com/wp-content/uploads/2026/03/demo.mp4" type="video/mp4">
      </video>
      <button type="button" class="absolute right-4 bottom-4 flex min-h-11 items-center gap-2 rounded-full bg-ink/90 px-4 text-sm font-semibold text-white hover:bg-ink" data-video-open>
        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
        Guarda con audio
      </button>
    </div>
  </div>
</section>
<!-- Dialog del video: una sola volta per pagina, serve a tutti i pulsanti [data-video-open] -->
<dialog class="m-auto w-[min(1100px,calc(100vw-32px))] rounded-2xl bg-ink p-0 backdrop:bg-ink/80" data-video-dialog aria-label="Demo di Feesbee">
  <div class="flex justify-end p-2"><button type="button" class="flex size-11 items-center justify-center rounded-full text-white hover:bg-ink-700" aria-label="Chiudi la demo" data-video-close>
    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div>
  <video class="aspect-video w-full" controls preload="none" poster="https://feesbee.com/wp-content/uploads/2026/04/hero-image.png" data-modal-video>
    <source src="https://feesbee.com/wp-content/uploads/2026/03/demo.mp4" type="video/mp4">
  </video>
</dialog>
<!-- /wp:html -->

<!-- wp:html -->
<section class="border-y border-line bg-white px-6 py-6">
  <ul class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-10 gap-y-3 text-sm font-semibold text-stone-text">
    <li>Invio allo SDI tramite intermediario accreditato</li>
    <li>Pagamenti sicuri con Stripe</li>
    <li>Nessuna installazione</li>
    <li>Assistenza in italiano</li>
    <li>[Dati su server in UE: verifica]</li>
  </ul>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <div class="flex flex-wrap items-end justify-between gap-6">
    <div><p class="eyebrow">Funzionalità</p><h2 class="mt-3 max-w-2xl text-4xl font-bold md:text-5xl">Tutto quello che ti serve, niente che non userai.</h2></div>
    <a href="/funzionalita/" class="font-semibold underline underline-offset-4">Vedi tutte le funzionalità →</a>
  </div>
  <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <a href="/funzionalita/fatture-attive/" class="card p-7 hover:border-ink">
      <span class="flex size-11 items-center justify-center rounded-xl bg-honey-100 text-honey-800" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h4"/></svg></span>
      <h3 class="mt-5 text-xl font-bold">Fatture attive</h3><p class="mt-2 leading-relaxed text-stone-text">Crei e invii allo SDI in pochi secondi, e segui ogni notifica.</p>
    </a>
    <a href="/funzionalita/fatture-passive/" class="card p-7 hover:border-ink">
      <span class="flex size-11 items-center justify-center rounded-xl bg-honey-100 text-honey-800" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 13l3-8h10l3 8v6H4zM4 13h5l1 2h4l1-2h5"/></svg></span>
      <h3 class="mt-5 text-xl font-bold">Fatture passive</h3><p class="mt-2 leading-relaxed text-stone-text">Le fatture dei fornitori arrivano da sole, già archiviate.</p>
    </a>
    <a href="/funzionalita/dashboard/" class="card p-7 hover:border-ink">
      <span class="flex size-11 items-center justify-center rounded-xl bg-honey-100 text-honey-800" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span>
      <h3 class="mt-5 text-xl font-bold">Dashboard</h3><p class="mt-2 leading-relaxed text-stone-text">Fatturato, incassi e scadenze a colpo d'occhio.</p>
    </a>
    <a href="/funzionalita/previsione-imposte/" class="card p-7 hover:border-ink">
      <span class="flex size-11 items-center justify-center rounded-xl bg-honey-100 text-honey-800" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 19L19 5M7.5 9a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM16.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/></svg></span>
      <h3 class="mt-5 text-xl font-bold">Previsione imposte</h3><p class="mt-2 leading-relaxed text-stone-text">Sai in anticipo quanto mettere da parte per le tasse.</p>
    </a>
    <a href="/funzionalita/report-clienti/" class="card p-7 hover:border-ink">
      <span class="flex size-11 items-center justify-center rounded-xl bg-honey-100 text-honey-800" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3a9 9 0 109 9h-9zM15 3.5A9 9 0 0120.5 9H15z"/></svg></span>
      <h3 class="mt-5 text-xl font-bold">Report clienti e fornitori</h3><p class="mt-2 leading-relaxed text-stone-text">Chi ti fa guadagnare di più e dove vanno le spese.</p>
    </a>
    <a href="/funzionalita/visure-e-bilanci/" class="card p-7 hover:border-ink">
      <span class="flex size-11 items-center justify-center rounded-xl bg-honey-100 text-honey-800" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 18a7 7 0 100-14 7 7 0 000 14zM21 21l-5-5"/></svg></span>
      <h3 class="mt-5 text-xl font-bold">Visure e bilanci</h3><p class="mt-2 leading-relaxed text-stone-text">Controlli un cliente prima di lavorarci.</p>
    </a>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-ink px-6 py-24 text-paper">
  <div class="mx-auto max-w-7xl">
    <h2 class="max-w-3xl text-4xl leading-[1.05] font-bold md:text-5xl">Dalla bozza alla consegna, in <mark class="hl hl-dark">quattro passi</mark>.</h2>
    <div class="mt-10 flex flex-wrap gap-2" role="tablist" aria-label="Come funziona">
      <button type="button" role="tab" id="ft-tab-1" aria-controls="ft-panel-1" aria-selected="true" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>1 · Crea</button>
      <button type="button" role="tab" id="ft-tab-2" aria-controls="ft-panel-2" aria-selected="false" tabindex="-1" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>2 · Controlla</button>
      <button type="button" role="tab" id="ft-tab-3" aria-controls="ft-panel-3" aria-selected="false" tabindex="-1" class="min-h-12 rounded-full border border-ink-700 px-5 font-semibold aria-selected:border-honey-500 aria-selected:bg-honey-500 aria-selected:text-on-honey" data-tab>3 · Invia</button>
    </div>
    <div id="ft-panel-1" role="tabpanel" aria-labelledby="ft-tab-1" class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Scrivi la fattura come una mail</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Scegli il cliente, aggiungi le righe dal catalogo: IVA, bollo e totali si calcolano mentre scrivi.</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 1]</div>
    </div>
    <div id="ft-panel-2" role="tabpanel" aria-labelledby="ft-tab-2" hidden class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Controlla prima di inviare</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Totali, IVA, bollo e dati del cliente sotto gli occhi prima dell'invio. [Controllo AI: quando è pronto]</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 2]</div>
    </div>
    <div id="ft-panel-3" role="tabpanel" aria-labelledby="ft-tab-3" hidden class="mt-8 grid items-center gap-10 lg:grid-cols-2">
      <div><h3 class="text-3xl font-bold">Un clic e va allo SDI</h3><p class="mt-4 text-lg leading-relaxed text-muted-dark">Feesbee invia la fattura e segue ogni notifica. Se viene scartata, ti spiega perché.</p></div>
      <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-ink-800 p-8 text-center text-muted-dark">[Screenshot passo 3]</div>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl space-y-24 px-6 py-24">
  <div class="grid items-center gap-12 lg:grid-cols-2">
    <div>
      <p class="eyebrow">Fatture passive</p>
      <h2 class="mt-3 text-3xl font-bold md:text-5xl">Le fatture dei fornitori arrivano da sole</h2>
      <p class="mt-5 text-lg leading-relaxed text-stone-text">Entrano in Feesbee in automatico: le apri, scarichi il PDF ministeriale e segni quando le hai pagate.</p>
      <a href="/funzionalita/fatture-passive/" class="mt-6 inline-block font-semibold underline underline-offset-4">Scopri le fatture passive →</a>
    </div>
    <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand p-8 text-center text-muted">[Screenshot fatture passive, 1200×900]</div>
  </div>
  <div class="grid items-center gap-12 lg:grid-cols-2">
    <div class="lg:order-2">
      <p class="eyebrow">Previsione imposte</p>
      <h2 class="mt-3 text-3xl font-bold md:text-5xl">Sai quanto pagherai prima che arrivi l'F24</h2>
      <p class="mt-5 text-lg leading-relaxed text-stone-text">Da fatture e costi Feesbee stima reddito, imposte e contributi, per forfettari, ordinari e società di capitali.</p>
      <a href="/funzionalita/previsione-imposte/" class="mt-6 inline-block font-semibold underline underline-offset-4">Scopri la previsione imposte →</a>
    </div>
    <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand p-8 text-center text-muted lg:order-1">[Screenshot previsione imposte, 1200×900]</div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-sand px-6 py-24">
  <div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <h2 class="text-4xl font-bold md:text-5xl">Cosa dice chi usa Feesbee</h2>
      <a href="[LINK TRUSTPILOT]" class="font-semibold underline underline-offset-4">Tutte le recensioni su Trustpilot →</a>
    </div>
    <div class="mt-10 grid gap-4 md:grid-cols-3">
      <figure class="card flex flex-col p-7"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 flex-1 text-lg leading-relaxed">“[Testo della recensione reale]”</blockquote><figcaption class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione, città]</span></figcaption></figure>
      <figure class="card flex flex-col p-7"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 flex-1 text-lg leading-relaxed">“[Testo della recensione reale]”</blockquote><figcaption class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione, città]</span></figcaption></figure>
      <figure class="card flex flex-col p-7"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 flex-1 text-lg leading-relaxed">“[Testo della recensione reale]”</blockquote><figcaption class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione, città]</span></figcaption></figure>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-sand px-6 py-24">
  <div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div><h2 class="text-4xl font-bold md:text-5xl">Prezzi chiari, <mark class="hl">niente sorprese</mark></h2><p class="mt-3 text-lg text-stone-text">30 giorni gratis su ogni piano. Prezzi IVA esclusa.</p></div>
      <div class="inline-flex rounded-full border border-line bg-white p-1" role="group" aria-label="Periodo di fatturazione">
        <button type="button" class="min-h-11 rounded-full px-5 font-semibold aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="true" data-billing="monthly">Mensile</button>
        <button type="button" class="min-h-11 rounded-full px-5 font-semibold aria-pressed:bg-ink aria-pressed:text-white" aria-pressed="false" data-billing="yearly">Annuale</button>
      </div>
    </div>
    <div class="mt-10 grid gap-4 lg:grid-cols-3">
      <div class="card flex flex-col p-8">
        <h3 class="text-xl font-bold">Basic</h3><p class="mt-2 text-stone-text">Per freelance e professionisti che vogliono fatturare senza pensieri.</p>
        <p class="mt-6"><span class="text-5xl font-extrabold tracking-tightest" data-price-monthly="4,99 €" data-price-yearly="53,99 €">4,99 €</span> <span class="text-muted" data-period>/ mese</span></p>
        <a href="https://app.feesbee.com/register" class="btn-dark mt-6">Prova gratis</a>
        <ul class="mt-7 space-y-2.5 text-[15px]"><li class="font-semibold">130 fatture</li><li>Preventivi, ordini, proforma, DDT</li><li>Clienti e fornitori</li><li>Report e simulazione imposte</li></ul>
      </div>
      <div data-brut class="relative flex flex-col rounded-2xl bg-ink p-8 text-paper">
        <span class="pill absolute -top-3 left-8 bg-honey-500 text-on-honey">[Il più scelto]</span>
        <h3 class="text-xl font-bold">Premium</h3><p class="mt-2 text-muted-dark">Per chi vuole controllare anche costi e ricavi.</p>
        <p class="mt-6"><span class="text-5xl font-extrabold tracking-tightest" data-price-monthly="12,99 €" data-price-yearly="136,99 €">12,99 €</span> <span class="text-muted-dark" data-period>/ mese</span></p>
        <a href="https://app.feesbee.com/register" class="btn-primary mt-6">Prova gratis</a>
        <ul class="mt-7 space-y-2.5 text-[15px]"><li class="font-semibold">260 fatture</li><li>Tutto quello che c'è in Basic</li><li>[Cosa aggiunge]</li></ul>
      </div>
      <div class="card flex flex-col p-8">
        <h3 class="text-xl font-bold">Advanced</h3><p class="mt-2 text-stone-text">Per aziende che vogliono strumenti avanzati.</p>
        <p class="mt-6"><span class="text-5xl font-extrabold tracking-tightest" data-price-monthly="21,99 €" data-price-yearly="223,99 €">21,99 €</span> <span class="text-muted" data-period>/ mese</span></p>
        <a href="https://app.feesbee.com/register" class="btn-dark mt-6">Prova gratis</a>
        <ul class="mt-7 space-y-2.5 text-[15px]"><li class="font-semibold">800 fatture</li><li>Tutto quello che c'è in Premium</li><li>[Cosa aggiunge]</li></ul>
      </div>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <div class="grid items-center gap-12 rounded-[28px] border border-line bg-white p-8 md:p-14 lg:grid-cols-[320px_1fr]">
    <div class="flex aspect-square items-center justify-center rounded-2xl bg-sand text-center text-muted">[Foto, 640×640]</div>
    <div>
      <p class="eyebrow">Chi siamo</p>
      <h2 class="mt-3 text-3xl font-bold md:text-4xl">Dietro Feesbee ci sono persone vere.</h2>
      <p class="mt-5 text-lg leading-relaxed text-stone-text">[Due o tre frasi: chi sei, perché hai creato Feesbee, cosa ti sta a cuore. Se scrivi all'assistenza, rispondi tu.]</p>
      <p class="mt-6 font-semibold">[Nome Cognome] · <span class="font-normal text-muted">Fondatore, Bee Bee s.r.l.</span></p>
      <a href="/contatti/" class="btn-outline mt-6">Scrivici</a>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto grid max-w-7xl gap-12 px-6 py-24 lg:grid-cols-[1fr_2fr]">
  <div>
    <h2 class="text-4xl font-bold md:text-5xl">Domande frequenti</h2>
    <p class="mt-4 text-stone-text">Non trovi la risposta? <a href="/contatti/" class="font-semibold text-ink underline">Scrivici</a>.</p>
  </div>
  <div class="divide-y divide-line border-y border-line">
    <details class="group py-5" open><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Quanto dura la prova gratuita?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">30 giorni, con accesso a tutti i servizi.</p></details>
    <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Dopo la prova sono vincolato?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No. Se non rinnovi non puoi più usare i servizi, ma non perdi i documenti caricati.</p></details>
    <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Devo installare qualcosa?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No, ti basta un browser su computer, tablet o smartphone.</p></details>
    <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Serve una firma digitale?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No, basta l'iscrizione.</p></details>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-24">
  <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[28px] bg-ink px-8 py-16 text-center text-paper md:py-20">
    <svg class="pointer-events-none absolute -right-8 -bottom-24 h-96 w-auto fill-honey-500 opacity-[.07]" viewBox="-2 -2 62 145" aria-hidden="true"><path d="M52,.29C46.13,8.71,6.58,65.66,3,71.72c-3.9,6.54-3.83,13.55-.55,22.07s26,46.89,27.89,46.81,14.47-36.68,17.94-45.42c3.57-9-1.25-19.49-3.3-23.07a.83.83,0,0,0-1.44,0C40.42,77.55,28.75,98.23,27.35,100s-5-5.16-5.81-7.47C19.6,86.85,19.79,84.48,21,82.1c3-6,24.71-36.18,33-48.32C61.09,23.31,55,5.2,53.17.43A.68.68,0,0,0,52,.29Z"/></svg>
    <h2 class="mx-auto max-w-3xl text-4xl leading-[1.05] font-extrabold md:text-6xl">La <mark class="hl hl-dark">prossima fattura</mark>, falla con Feesbee.</h2>
    <p class="mx-auto mt-4 max-w-xl text-lg text-muted-dark">30 giorni gratis, nessuna carta richiesta.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="https://app.feesbee.com/register" class="btn-primary h-14 px-8 text-[17px]">Prova gratis 30 giorni</a>
      <a href="/prezzi/" class="btn h-14 border-[1.5px] border-ink-700 px-8 text-[17px] text-paper hover:border-paper">Vedi i prezzi</a>
    </div>
  </div>
</section>
<!-- /wp:html -->
