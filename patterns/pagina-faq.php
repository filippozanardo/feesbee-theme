<?php
/**
 * Title: Pagina — FAQ
 * Slug: feesbee/pagina-faq
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-search, faq-categories, cta-contact.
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
  <div class="grid gap-12 lg:grid-cols-[240px_1fr]">
    <nav aria-label="Categorie" class="lg:sticky lg:top-28 lg:self-start">
      <label for="faq-filter" class="sr-only">Filtra le domande</label>
      <input id="faq-filter" type="search" placeholder="Filtra le domande…" class="mb-4 min-h-12 w-full rounded-xl border border-line bg-white px-4 text-base" data-faq-search>
      <ul class="flex flex-wrap gap-2 lg:flex-col">
        <li><a href="#faq-prova" class="block rounded-xl border border-line px-4 py-2.5 font-semibold hover:border-ink">Prova e abbonamento</a></li>
        <li><a href="#faq-uso" class="block rounded-xl border border-line px-4 py-2.5 font-semibold hover:border-ink">Uso della piattaforma</a></li>
        <li><a href="#faq-fe" class="block rounded-xl border border-line px-4 py-2.5 font-semibold hover:border-ink">Fatturazione elettronica</a></li>
      </ul>
    </nav>
    <div class="space-y-14" data-faq-list>
      <section id="faq-prova" class="scroll-mt-28" data-faq-group>
        <h2 class="text-2xl font-bold">Prova e abbonamento</h2>
        <div class="mt-4 divide-y divide-line border-y border-line">
          <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Quanto dura la prova gratuita?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">30 giorni, con accesso a tutti i servizi.</p></details>
          <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Dopo la prova sono vincolato?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No. Se non rinnovi non puoi più usare i servizi, ma non perdi i documenti caricati.</p></details>
          <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Posso cambiare piano?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">[Da confermare.]</p></details>
        </div>
      </section>
      <section id="faq-uso" class="scroll-mt-28" data-faq-group>
        <h2 class="text-2xl font-bold">Uso della piattaforma</h2>
        <div class="mt-4 divide-y divide-line border-y border-line">
          <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Devo installare qualcosa?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No, ti basta un browser.</p></details>
          <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Serve una firma digitale?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">No, basta l'iscrizione.</p></details>
        </div>
      </section>
      <section id="faq-fe" class="scroll-mt-28" data-faq-group>
        <h2 class="text-2xl font-bold">Fatturazione elettronica</h2>
        <div class="mt-4 divide-y divide-line border-y border-line">
          <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Le fatture arrivano davvero allo SDI?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">Sì, tramite un intermediario accreditato, con notifiche e ricevuta di consegna.</p></details>
          <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-bold">Va bene se sono forfettario?<span class="text-2xl transition-transform group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 leading-relaxed text-stone-text">Sì: documenti e previsione imposte supportano forfettario, ordinario e società di capitali.</p></details>
        </div>
      </section>
      <p hidden class="rounded-xl bg-sand p-6 text-stone-text" data-faq-empty>Nessuna domanda trovata. <a href="/contatti/" class="font-semibold text-ink underline">Scrivici</a>.</p>
    </div>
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
