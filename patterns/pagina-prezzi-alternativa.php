<?php
/**
 * Title: Pagina — Prezzi (variante)
 * Slug: feesbee/pagina-prezzi-alternativa
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-pricing, pricing-estimator, pricing-rows, guarantee, pricing-studio, rating-badge, faq, cta-centered.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="mx-auto max-w-4xl px-6 pt-14 pb-10 text-center md:pt-20">
  <p class="eyebrow">Prezzi</p>
  <h1 class="mt-4 text-4xl leading-[1.04] font-extrabold md:text-6xl">Un prezzo <mark class="hl">onesto</mark> per ogni attività</h1>
  <p class="mx-auto mt-5 max-w-2xl text-lg text-stone-text md:text-xl">Tutti i piani includono invio allo SDI e fatture passive. Provi 30 giorni gratis, poi scegli.</p>
  <ul class="mt-6 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm font-semibold text-stone-text"><li>✓ Nessun vincolo</li><li>✓ Nessuna carta per la prova</li><li>✓ Documenti tuoi anche se non rinnovi</li></ul>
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
<section class="mx-auto max-w-5xl px-6 py-20">
  <h2 class="text-3xl font-bold md:text-4xl">I piani</h2>
  <ul class="mt-8 divide-y divide-line rounded-2xl border border-line bg-white">
    <li class="grid gap-3 p-6 sm:grid-cols-[1fr_auto_auto] sm:items-center"><div><p class="text-lg font-bold">Basic</p><p class="text-sm text-muted">130 fatture · per freelance e professionisti</p></div><p class="font-semibold whitespace-nowrap">4,99 € / mese</p><a href="https://app.feesbee.com/register" class="btn-outline min-h-11">Prova</a></li>
    <li class="grid gap-3 bg-honey-50 p-6 sm:grid-cols-[1fr_auto_auto] sm:items-center"><div><p class="text-lg font-bold">Premium</p><p class="text-sm text-muted">260 fatture · anche costi e ricavi</p></div><p class="font-semibold whitespace-nowrap">12,99 € / mese</p><a href="https://app.feesbee.com/register" class="btn-primary min-h-11">Prova</a></li>
    <li class="grid gap-3 p-6 sm:grid-cols-[1fr_auto_auto] sm:items-center"><div><p class="text-lg font-bold">Advanced</p><p class="text-sm text-muted">800 fatture · gestione completa</p></div><p class="font-semibold whitespace-nowrap">21,99 € / mese</p><a href="https://app.feesbee.com/register" class="btn-outline min-h-11">Prova</a></li>
  </ul>
  <p class="mt-3 text-sm text-muted">Prezzi IVA esclusa. 30 giorni gratis.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-4xl px-6 py-12">
  <div class="flex flex-wrap items-center gap-6 rounded-2xl border-2 border-dashed border-honey-300 bg-honey-50 p-6 md:flex-nowrap md:p-8">
    <span class="flex size-16 shrink-0 items-center justify-center rounded-full bg-white text-honey-700" aria-hidden="true"><svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg></span>
    <div><h2 class="text-xl font-bold">Provi senza rischi</h2><p class="mt-1 text-stone-text">30 giorni gratis senza carta. Se poi non rinnovi, i documenti caricati restano tuoi.</p></div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-16">
  <div class="mx-auto grid max-w-7xl items-center gap-8 rounded-[24px] bg-ink p-8 text-paper md:p-12 lg:grid-cols-[1.4fr_1fr]">
    <div><h2 class="text-3xl font-bold md:text-4xl">Gestisci molti clienti o molte fatture?</h2><p class="mt-3 text-lg text-muted-dark">Per studi professionali e volumi alti prepariamo un piano su misura. [Condizioni da definire]</p></div>
    <div class="flex flex-wrap gap-3 lg:justify-end"><a href="/contatti/" class="btn-primary">Parliamone</a><a href="/a-chi-e-rivolto/commercialisti/" class="btn border-[1.5px] border-ink-700 text-paper hover:border-paper">Programma studi</a></div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="px-6 py-12">
  <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-6 rounded-2xl border border-line bg-white p-6 md:p-8">
    <div class="flex items-center gap-5">
      <p class="text-5xl font-extrabold tracking-tightest">[4,8]</p>
      <div><p class="text-honey-600" aria-hidden="true">★★★★★</p><p class="text-sm text-stone-text">[n] recensioni su Trustpilot</p></div>
    </div>
    <div class="flex flex-wrap gap-3"><a href="[LINK TRUSTPILOT]" class="btn-outline">Leggi le recensioni</a><a href="[LINK RECENSISCI]" class="btn-dark">Lascia la tua</a></div>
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
<section class="mx-auto max-w-3xl px-6 py-24 text-center">
  <h2 class="text-4xl font-extrabold md:text-5xl">Pronto quando <mark class="hl">lo sei tu</mark>.</h2>
  <p class="mt-4 text-lg text-stone-text">30 giorni gratis. Nessuna carta. Nessun vincolo.</p>
  <a href="https://app.feesbee.com/register" class="btn-primary mt-8 h-14 px-8 text-[17px]">Prova Feesbee</a>
</section>
<!-- /wp:html -->
