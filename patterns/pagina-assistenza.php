<?php
/**
 * Title: Pagina — Centro assistenza
 * Slug: feesbee/pagina-assistenza
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-search, help-categories, faq, cta-contact.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="bg-honey-50 px-6 pt-10 pb-16 md:pt-14">
  <div class="mx-auto max-w-3xl text-center">
    <h1 class="text-4xl leading-[1.04] font-extrabold md:text-6xl">Come possiamo aiutarti?</h1>
    <p class="mt-4 text-lg text-stone-text">Cerca tra domande frequenti, guide e tutorial.</p>
    <form action="[/cerca]" method="get" role="search" class="mt-8 flex gap-2 rounded-full border border-line bg-white p-1.5 shadow-[0_10px_40px_rgba(31,29,26,0.06)]">
      <label for="hs-q" class="sr-only">Cerca</label>
      <input id="hs-q" name="q" type="search" placeholder="Es. fattura scartata, nota di credito, bollo…" class="min-h-12 min-w-0 flex-1 rounded-full px-5 text-base outline-none" data-faq-search>
      <button type="submit" class="btn-dark">Cerca</button>
    </form>
    <p class="mt-4 text-sm text-muted">Più cercati: <a href="#" class="underline">fattura scartata</a> · <a href="#" class="underline">forfettario e bollo</a> · <a href="#" class="underline">migrazione dati</a></p>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-7xl px-6 py-16">
  <h2 class="text-3xl font-bold">Sfoglia per argomento</h2>
  <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <a href="[link]" class="card group p-7 hover:border-ink"><h3 class="text-lg font-bold">Primi passi</h3><p class="mt-2 text-stone-text">Account, regime fiscale, prima fattura.</p><p class="mt-4 text-sm font-semibold text-honey-700">[n] articoli →</p></a>
    <a href="[link]" class="card group p-7 hover:border-ink"><h3 class="text-lg font-bold">Fatture e SDI</h3><p class="mt-2 text-stone-text">Invio, notifiche, scarti, note di credito.</p><p class="mt-4 text-sm font-semibold text-honey-700">[n] articoli →</p></a>
    <a href="[link]" class="card group p-7 hover:border-ink"><h3 class="text-lg font-bold">Fatture passive</h3><p class="mt-2 text-stone-text">Ricezione, codice destinatario, pagamenti.</p><p class="mt-4 text-sm font-semibold text-honey-700">[n] articoli →</p></a>
    <a href="[link]" class="card group p-7 hover:border-ink"><h3 class="text-lg font-bold">Tasse e report</h3><p class="mt-2 text-stone-text">Previsione imposte, costi e ricavi.</p><p class="mt-4 text-sm font-semibold text-honey-700">[n] articoli →</p></a>
    <a href="[link]" class="card group p-7 hover:border-ink"><h3 class="text-lg font-bold">Tessera Sanitaria</h3><p class="mt-2 text-stone-text">Prestazioni e invii al Sistema TS.</p><p class="mt-4 text-sm font-semibold text-honey-700">[n] articoli →</p></a>
    <a href="[link]" class="card group p-7 hover:border-ink"><h3 class="text-lg font-bold">Account e pagamenti</h3><p class="mt-2 text-stone-text">Piani, wallet, fatture di Feesbee.</p><p class="mt-4 text-sm font-semibold text-honey-700">[n] articoli →</p></a>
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
<section class="px-6 py-16">
  <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-6 rounded-2xl bg-honey-100 p-8">
    <div><h2 class="text-2xl font-bold">Hai una domanda?</h2><p class="mt-1 text-stone-text">Scrivi a <a href="mailto:info@feesbee.com" class="font-semibold text-ink underline">info@feesbee.com</a> o usa il modulo: rispondiamo il prima possibile.</p></div>
    <a href="/contatti/" class="btn-dark">Contattaci</a>
  </div>
</section>
<!-- /wp:html -->
