<?php
/**
 * Title: Pagina — Home (variante ricca)
 * Slug: feesbee/pagina-home-completa
 * Categories: feesbee-pagine
 * Description: Pagina completa: status-banner, hero-floating-cards, logos-strip, features-tabs-vertical, before-after, features-cards-image, reviews-carousel, pricing-estimator, faq, cta-image, cookie-banner.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<div class="border-b border-honey-300 bg-honey-100 px-4 py-3 text-sm" role="status">
  <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center"><span class="font-bold text-honey-800">Avviso</span><span>[Lo SDI segnala rallentamenti: le fatture verranno consegnate appena il servizio torna regolare.]</span><a href="[link]" class="font-semibold underline">Dettagli</a></div>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 py-16 md:py-24 lg:grid-cols-2">
  <div>
    <h1 class="text-5xl leading-[1.02] font-extrabold md:text-6xl">La fattura parte. Tu torni <mark class="hl">al tuo lavoro</mark>.</h1>
    <p class="mt-6 max-w-xl text-lg leading-relaxed text-stone-text">Feesbee invia allo SDI, segue le notifiche e ti avvisa solo quando serve.</p>
    <div class="mt-8 flex flex-wrap gap-3"><a href="https://app.feesbee.com/register" class="btn-primary h-14 px-7 text-[17px]">Prova gratis 30 giorni</a><a href="/funzionalita/" class="btn-outline h-14 px-7 text-[17px]">Come funziona</a></div>
  </div>
  <div class="relative pb-10 pl-6">
    <div class="flex aspect-[4/3] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot, 1200×900]</div>
    <div class="absolute -bottom-2 left-0 w-64 animate-float rounded-2xl border border-line bg-white p-4 shadow-[0_20px_50px_rgba(31,29,26,0.12)]">
      <p class="flex items-center gap-2 text-sm font-semibold"><span class="size-2.5 animate-pulse-soft rounded-full bg-ok-fg" aria-hidden="true"></span>Fattura 46/2026 consegnata</p>
      <p class="mt-1 text-xs text-muted">Ricevuta SDI disponibile · esempio</p>
    </div>
    <div class="absolute top-6 -right-2 animate-float rounded-2xl [animation-delay:-3s] bg-ink p-4 text-paper shadow-[0_20px_50px_rgba(31,29,26,0.2)]">
      <p class="text-xs text-muted-dark">Da mettere da parte per le tasse</p>
      <p class="mt-1 text-2xl font-extrabold text-honey-400">[1.950 €]</p>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-14">
  <p class="text-center text-sm font-semibold text-muted">[Scelto da professionisti e aziende in tutta Italia]</p>
  <ul class="mx-auto mt-8 flex max-w-6xl flex-wrap items-center justify-center gap-x-12 gap-y-6">
    <li class="flex h-10 w-32 items-center justify-center rounded bg-sand text-xs text-muted">[logo]</li>
    <li class="flex h-10 w-32 items-center justify-center rounded bg-sand text-xs text-muted">[logo]</li>
    <li class="flex h-10 w-32 items-center justify-center rounded bg-sand text-xs text-muted">[logo]</li>
    <li class="flex h-10 w-32 items-center justify-center rounded bg-sand text-xs text-muted">[logo]</li>
    <li class="flex h-10 w-32 items-center justify-center rounded bg-sand text-xs text-muted">[logo]</li>
  </ul>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <h2 class="text-4xl font-bold md:text-5xl">Un pannello per tutto</h2>
  <div class="mt-12 grid gap-8 lg:grid-cols-[300px_1fr]">
    <div class="flex flex-col gap-2" role="tablist" aria-label="Aree di Feesbee" aria-orientation="vertical">
      <button type="button" role="tab" id="tv-tab-1" aria-controls="tv-panel-1" aria-selected="true" class="rounded-xl border border-line bg-white p-4 text-left aria-selected:border-ink aria-selected:bg-honey-50" data-tab><span class="block font-bold">Fatture</span><span class="text-sm text-muted">Attive, passive, documenti</span></button>
      <button type="button" role="tab" id="tv-tab-2" aria-controls="tv-panel-2" aria-selected="false" tabindex="-1" class="rounded-xl border border-line bg-white p-4 text-left aria-selected:border-ink aria-selected:bg-honey-50" data-tab><span class="block font-bold">Anagrafiche</span><span class="text-sm text-muted">Clienti, fornitori, catalogo</span></button>
      <button type="button" role="tab" id="tv-tab-3" aria-controls="tv-panel-3" aria-selected="false" tabindex="-1" class="rounded-xl border border-line bg-white p-4 text-left aria-selected:border-ink aria-selected:bg-honey-50" data-tab><span class="block font-bold">Controllo</span><span class="text-sm text-muted">Dashboard, report, imposte</span></button>
    </div>
    <div>
      <div id="tv-panel-1" role="tabpanel" aria-labelledby="tv-tab-1"><div class="flex aspect-[16/10] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot fatture]</div></div>
      <div id="tv-panel-2" role="tabpanel" aria-labelledby="tv-tab-2" hidden><div class="flex aspect-[16/10] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot anagrafiche]</div></div>
      <div id="tv-panel-3" role="tabpanel" aria-labelledby="tv-tab-3" hidden><div class="flex aspect-[16/10] items-center justify-center rounded-[22px] border border-line bg-sand text-muted">[Screenshot controllo]</div></div>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-sand px-6 py-24">
  <div class="mx-auto max-w-6xl">
    <h2 class="text-center text-4xl font-bold md:text-5xl">La tua settimana, prima e dopo</h2>
    <div class="mt-12 grid gap-4 md:grid-cols-2">
      <div class="rounded-2xl border border-line bg-white p-8"><p class="text-sm font-bold tracking-wide text-muted uppercase">Prima</p><ul class="mt-5 space-y-3 text-stone-text"><li>— Fatture rifatte copiando la precedente</li><li>— XML dei fornitori sparsi tra mail e cartelle</li><li>— A giugno scopri quante tasse devi pagare</li><li>— Il commercialista ti chiede i documenti</li></ul></div>
      <div class="rounded-2xl bg-ink p-8 text-paper"><p class="text-sm font-bold tracking-wide text-honey-400 uppercase">Con Feesbee</p><ul class="mt-5 space-y-3"><li>✓ Cliente e catalogo pronti, fattura in un minuto</li><li>✓ Fatture passive tutte in un posto</li><li>✓ La stima delle tasse sempre aggiornata</li><li>✓ Documenti scaricabili quando servono</li></ul></div>
    </div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-24">
  <h2 class="max-w-3xl text-4xl font-bold md:text-5xl">Tre cose che Feesbee fa meglio</h2>
  <div class="mt-12 grid gap-4 md:grid-cols-3">
    <a href="/funzionalita/fatture-attive/" class="card group overflow-hidden hover:border-ink"><div class="flex aspect-[4/3] items-center justify-center bg-sand text-muted">[Immagine 800×600]</div><div class="p-7"><h3 class="text-xl font-bold">Fatture in pochi secondi</h3><p class="mt-2 text-stone-text">Cliente, righe, totali: il resto lo calcola Feesbee.</p><span class="mt-4 inline-block font-semibold group-hover:underline">Scopri →</span></div></a>
    <a href="/funzionalita/fatture-passive/" class="card group overflow-hidden hover:border-ink"><div class="flex aspect-[4/3] items-center justify-center bg-sand text-muted">[Immagine 800×600]</div><div class="p-7"><h3 class="text-xl font-bold">Fornitori in automatico</h3><p class="mt-2 text-stone-text">Le fatture ricevute creano da sole l'anagrafica.</p><span class="mt-4 inline-block font-semibold group-hover:underline">Scopri →</span></div></a>
    <a href="/funzionalita/previsione-imposte/" class="card group overflow-hidden hover:border-ink"><div class="flex aspect-[4/3] items-center justify-center bg-sand text-muted">[Immagine 800×600]</div><div class="p-7"><h3 class="text-xl font-bold">Tasse senza sorprese</h3><p class="mt-2 text-stone-text">La stima si aggiorna a ogni fattura.</p><span class="mt-4 inline-block font-semibold group-hover:underline">Scopri →</span></div></a>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="bg-sand px-6 py-24" data-carousel>
  <div class="mx-auto max-w-7xl">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <h2 class="text-4xl font-bold md:text-5xl">Le parole di chi usa Feesbee</h2>
      <div class="flex gap-2">
        <button type="button" class="flex size-12 items-center justify-center rounded-full border border-line bg-white hover:border-ink" aria-label="Recensione precedente" data-carousel-prev><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
        <button type="button" class="flex size-12 items-center justify-center rounded-full border border-line bg-white hover:border-ink" aria-label="Recensione successiva" data-carousel-next><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
      </div>
    </div>
    <ul class="mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4 [scrollbar-width:thin]" tabindex="0" aria-label="Recensioni" data-carousel-track>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
      <li class="card min-w-0 shrink-0 basis-[85%] snap-start p-7 sm:basis-[45%] lg:basis-[31%]"><p class="text-honey-600" aria-label="5 stelle su 5">★★★★★</p><blockquote class="mt-4 text-lg leading-relaxed">“[Recensione reale]”</blockquote><p class="mt-6 text-sm"><span class="font-semibold">[Nome]</span> · <span class="text-muted">[Professione]</span></p></li>
    </ul>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-4xl px-6 py-20">
  <div class="rounded-[24px] border border-line bg-white p-6 md:p-10" data-plan-estimator>
    <h2 class="text-3xl font-bold">Quale piano fa per te?</h2>
    <label for="pe-n" class="mt-6 block font-semibold">Quante fatture emetti all'anno? <output for="pe-n" class="ml-2 text-honey-700" data-plan-count>100</output></label>
    <input id="pe-n" type="range" min="0" max="1000" step="10" value="100" class="mt-4 w-full accent-[#1F1D1A]" data-plan-range>
    <div class="mt-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-sand p-6">
      <div><p class="text-sm text-muted">Ti consigliamo</p><p class="text-3xl font-extrabold" data-plan-name>Basic</p><p class="text-stone-text" data-plan-note>Fino a 130 fatture</p></div>
      <p class="text-right"><span class="text-4xl font-extrabold tracking-tightest" data-plan-price>4,99 €</span><span class="block text-sm text-muted">al mese + IVA</span></p>
    </div>
    <!-- Piani letti da JS: modifica qui -->
    <script type="application/json" data-plan-table>[{"name":"Basic","max":130,"price":"4,99 €"},{"name":"Premium","max":260,"price":"12,99 €"},{"name":"Advanced","max":800,"price":"21,99 €"}]</script>
    <p class="mt-4 text-sm text-muted" data-plan-over hidden>Oltre 800 fatture? <a href="/contatti/" class="font-semibold text-ink underline">Scrivici</a> per un piano su misura.</p>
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
  <div class="mx-auto grid max-w-7xl items-center overflow-hidden rounded-[28px] bg-honey-100 md:grid-cols-2">
    <div class="p-8 md:p-14">
      <h2 class="text-4xl leading-[1.05] font-extrabold">Meno tempo sulle fatture, <mark class="hl">più tempo per i clienti</mark>.</h2>
      <a href="https://app.feesbee.com/register" class="btn-dark mt-8 h-14 px-8 text-[17px]">Inizia gratis</a>
    </div>
    <div class="flex min-h-64 items-center justify-center self-stretch bg-white/50 text-muted">[Foto o illustrazione]</div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<div class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-3xl rounded-2xl border border-line bg-white p-5 shadow-[0_20px_60px_rgba(31,29,26,0.2)] md:p-6" role="dialog" aria-labelledby="cb-title" data-dismissible="fb-cookie">
  <p id="cb-title" class="font-bold">Cookie</p>
  <p class="mt-1 text-sm text-stone-text">Usiamo cookie tecnici e, con il tuo consenso, cookie di misurazione. <a href="[/cookie-policy]" class="font-semibold text-ink underline">Cookie Policy</a></p>
  <div class="mt-4 flex flex-wrap gap-2">
    <button type="button" class="btn-outline min-h-11 flex-1" data-dismiss>Rifiuta</button>
    <button type="button" class="btn-outline min-h-11 flex-1" data-dismiss>Personalizza</button>
    <button type="button" class="btn-dark min-h-11 flex-1" data-dismiss>Accetta</button>
  </div>
</div>
<!-- /wp:html -->
