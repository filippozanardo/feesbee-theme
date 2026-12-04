<?php
/**
 * Title: Faq categories
 * Slug: feesbee/faq-categories
 * Categories: feesbee-contenuti
 * Description: FAQ con categorie laterali e filtro di ricerca istantaneo (collegato a hero-search o al campo interno).
 * Keywords: feesbee, faq, categories
 * Viewport Width: 1280
 */
?>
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
