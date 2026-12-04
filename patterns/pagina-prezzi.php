<?php
/**
 * Title: Pagina — Prezzi
 * Slug: feesbee/pagina-prezzi
 * Categories: feesbee-pagine
 * Description: Pagina completa: hero-pricing, pricing-cards, features-icon-list, pricing-table, pricing-addons, faq, cta-two-paths.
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
<section class="mx-auto max-w-5xl px-6 py-20">
  <h2 class="text-3xl font-bold md:text-4xl">Incluso in ogni piano</h2>
  <ul class="mt-8 grid gap-x-10 gap-y-5 sm:grid-cols-2">
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Invio allo SDI</p><p class="text-stone-text">Con notifiche e ricevute di consegna.</p></div></li>
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Fatture passive</p><p class="text-stone-text">Ricevute in automatico.</p></div></li>
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Preventivi, proforma, DDT, ordini</p><p class="text-stone-text">Tutti i documenti commerciali.</p></div></li>
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Clienti dalla Camera di Commercio</p><p class="text-stone-text">Anagrafiche compilate da sole.</p></div></li>
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Report e dashboard</p><p class="text-stone-text">Fatturato, incassi, clienti, fornitori.</p></div></li>
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Simulazione imposte</p><p class="text-stone-text">Forfettario, ordinario, società.</p></div></li>
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Documenti personalizzati</p><p class="text-stone-text">Logo, colori e template.</p></div></li>
    <li class="flex gap-4"><svg class="mt-0.5 size-6 shrink-0 text-honey-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><div><p class="font-bold">Assistenza in italiano</p><p class="text-stone-text">Ti risponde chi sviluppa Feesbee.</p></div></li>
  </ul>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-5xl px-6 py-24">
  <h2 class="text-3xl font-bold md:text-4xl">Confronta i piani</h2>
  <div class="mt-8 overflow-x-auto rounded-2xl border border-line bg-white">
    <table class="w-full min-w-[560px] text-left">
      <thead><tr class="border-b border-line"><th scope="col" class="p-4 font-semibold">Cosa include</th><th scope="col" class="p-4 text-center font-bold">Basic</th><th scope="col" class="border-b-4 border-honey-500 bg-honey-50 p-4 text-center font-bold">Premium</th><th scope="col" class="p-4 text-center font-bold">Advanced</th></tr></thead>
      <tbody class="[&_td]:p-4 [&_td]:text-center [&_th]:p-4 [&_th]:font-medium [&_tr]:border-b [&_tr]:border-sand-2">
        <tr><th scope="row">Fatture incluse</th><td class="font-semibold">130</td><td class="bg-honey-50 font-semibold">260</td><td class="font-semibold">800</td></tr>
        <tr><th scope="row">Preventivi, ordini, proforma, DDT</th><td>✓</td><td class="bg-honey-50">✓</td><td>✓</td></tr>
        <tr><th scope="row">Clienti, fornitori, catalogo</th><td>✓</td><td class="bg-honey-50">✓</td><td>✓</td></tr>
        <tr><th scope="row">Report e simulazione imposte</th><td>✓</td><td class="bg-honey-50">✓</td><td>✓</td></tr>
        <tr><th scope="row">Personalizzazione documenti</th><td>✓</td><td class="bg-honey-50">✓</td><td>✓</td></tr>
        <tr><th scope="row">[Funzione da differenziare]</th><td class="text-muted">—</td><td class="bg-honey-50">✓</td><td>✓</td></tr>
      </tbody>
    </table>
  </div>
  <p class="mt-4 text-sm text-muted">Prezzi IVA esclusa. Visure e bilanci si pagano a consumo con il wallet.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="mx-auto max-w-5xl px-6 py-20">
  <h2 class="text-3xl font-bold md:text-4xl">Servizi a consumo</h2>
  <p class="mt-3 text-stone-text">Li paghi solo quando ti servono, con il credito del wallet (ricarica tramite Stripe).</p>
  <ul class="mt-8 divide-y divide-line rounded-2xl border border-line bg-white">
    <li class="flex flex-wrap items-center justify-between gap-4 p-5"><div><p class="font-bold">Visura camerale</p><p class="text-sm text-muted">Ordinaria, in PDF</p></div><p class="font-semibold whitespace-nowrap">[x,xx €]</p></li>
    <li class="flex flex-wrap items-center justify-between gap-4 p-5"><div><p class="font-bold">Visura camerale storica</p><p class="text-sm text-muted">Con le variazioni nel tempo</p></div><p class="font-semibold whitespace-nowrap">[x,xx €]</p></li>
    <li class="flex flex-wrap items-center justify-between gap-4 p-5"><div><p class="font-bold">Bilancio aziendale</p><p class="text-sm text-muted">Ultimo bilancio depositato</p></div><p class="font-semibold whitespace-nowrap">[x,xx €]</p></li>
    <li class="flex flex-wrap items-center justify-between gap-4 p-5"><div><p class="font-bold">Migrazione dati</p><p class="text-sm text-muted">Fatta a mano dal nostro team</p></div><p class="font-semibold whitespace-nowrap">[Gratis / x €]</p></li>
  </ul>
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
<section class="mx-auto grid max-w-7xl gap-4 px-6 py-24 md:grid-cols-2">
  <div data-brut class="flex flex-col rounded-[24px] bg-ink p-8 text-paper md:p-10">
    <h2 class="text-3xl font-bold">Prova da solo</h2>
    <p class="mt-3 flex-1 text-lg text-muted-dark">Ti registri in un minuto, 30 giorni gratis, nessuna carta.</p>
    <a href="https://app.feesbee.com/register" class="btn-primary mt-8 self-start">Inizia gratis</a>
  </div>
  <div data-brut class="flex flex-col rounded-[24px] border border-line bg-white p-8 md:p-10">
    <h2 class="text-3xl font-bold">Parla con noi</h2>
    <p class="mt-3 flex-1 text-lg text-stone-text">Hai dubbi o arrivi da un altro software? Ti spieghiamo tutto e ti aiutiamo col passaggio.</p>
    <a href="/contatti/" class="btn-outline mt-8 self-start">Scrivici</a>
  </div>
</section>
<!-- /wp:html -->
